<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/vendor/autoload.php';
// Ensure the Google Client Library is loaded

use Google\Client;
use Google\Service\Drive;


$CLIENT_ID = 'YOUR_CLIENT_ID';
$CLIENT_SECRET = 'YOUR_SECRET';
$REFRESH_TOKEN = 'YOUR_REFRESH_TOKEN';
$REDIRECT_URI = 'https://developers.google.com/oauthplayground';


$client = new Client();
$client->setClientId($CLIENT_ID);
$client->setClientSecret($CLIENT_SECRET);
$client->setRedirectUri($REDIRECT_URI);
$client->refreshToken($REFRESH_TOKEN);

//$driveService = new Drive($client);
// Create the Drive service
$driveService = new Google_Service_Drive($client);

if ($driveService === null) {
    echo 'Service not initialized!';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['files'])) {
    $files = $_FILES['files'];
    $uploadedFiles = [];

    // Check for file upload errors
    for ($i = 0; $i < count($files['name']); $i++) {
        if ($files['error'][$i] != UPLOAD_ERR_OK) {
            echo json_encode(['message' => 'File upload error: ' . $files['error'][$i]]);
            exit;
        }

        $filePath = $files['tmp_name'][$i];
        $fileName = $files['name'][$i];
        $mimeType = mime_content_type($filePath) ?: 'application/octet-stream';

        try {
            // Upload to Google Drive
            $fileMetadata = new Drive\DriveFile([
                'name' => $fileName
            ]);

            $content = file_get_contents($filePath);
            $driveFile = $driveService->files->create($fileMetadata, [
                'data' => $content,
                'mimeType' => $mimeType,
                'uploadType' => 'multipart',
            ]);

            // Add uploaded file info
            $uploadedFiles[] = [
                'fileName' => $fileName,
                'fileId' => $driveFile->id
            ];

            // Optionally delete the file from the server after upload
            unlink($filePath);
        } catch (Exception $e) {
            echo json_encode(['message' => 'Error uploading to Google Drive: ' . $e->getMessage()]);
            exit;
        }
    }

    echo json_encode([
        'message' => 'Successfully uploaded ' . count($files['name']) . ' files.',
        'uploadedFiles' => $uploadedFiles
    ]);
    exit;
}

// List files from Google Drive
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['list'])) {
    try {
        $response = $driveService->files->listFiles([
            'pageSize' => 10,
            'fields' => 'files(id, name)'
        ]);
        $files = $response->files;

        if (empty($files)) {
            echo json_encode(['message' => 'No files found.']);
        } else {
            echo json_encode(['files' => $files]);
        }
    } catch (Exception $e) {
        echo json_encode(['message' => 'Error retrieving files.']);
    }
    exit;
}

// Download a file by its fileId
if (isset($_GET['download'])) {
    $fileId = $_GET['download'];

    try {
        // Get the file metadata (like name) from Google Drive
        $file = $driveService->files->get($fileId, array('fields' => 'name'));

        // Get the file content
        $response = $driveService->files->get($fileId, array('alt' => 'media'));
        $content = $response->getBody()->getContents();

        // Set the correct headers to trigger download with the original filename
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $file->name . '"');
        header('Content-Length: ' . strlen($content));

        // Output the file content
        echo $content;
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
    exit;
}