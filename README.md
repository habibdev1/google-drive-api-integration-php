# Google Drive API Integration with PHP

This project demonstrates various integrations with the Google Drive API using PHP, offering functionalities for file management, automated backups, and handling different upload scenarios (e.g., resumable uploads, shared drives). It serves as a comprehensive example for interacting with Google Drive programmatically from a PHP backend.

## Table of Contents

- [Project Title](#google-drive-api-integration-with-php)
- [Description](#description)
- [Features](#features)
- [Technologies Used](#technologies-used)
- [Setup](#setup)
  - [Prerequisites](#prerequisites)
  - [Google API Project Setup](#google-api-project-setup)
  - [Installation](#installation)
  - [Configuration](#configuration)
- [Usage](#usage)
  - [Web-based File Manager (`index.html` & `api.php`)](#web-based-file-manager-indexhtml--apiphp)
  - [Automated Server Backup (`deploy_to_drive.php`)](#automated-server-backup-deploy_to_drivephp)
  - [Shared Drive Upload with Authentication (`upload.php` & `google-drive-backup.php`)](#shared-drive-upload-with-authentication-uploadphp--google-drive-backupphp)
- [Future Improvements](#future-improvements)

## Description

This project comprises several PHP scripts and a web interface that collectively provide robust interaction with the Google Drive API. It showcases different approaches to common Google Drive operations, such as uploading single or multiple files, listing existing files, downloading content, and performing structured backups to specific folders, including shared drives. The aim is to provide a versatile toolkit for developers looking to integrate Google Drive functionality into their PHP applications.

## Features

*   **File Uploads**:
    *   Upload single or multiple files via a web interface.
    *   Support for resumable uploads for large files.
*   **File Management**:
    *   List files stored on Google Drive.
    *   Download files from Google Drive by their ID.
*   **Automated Server Backups**:
    *   Script to scan a local directory and upload its contents to a dedicated "Server Backups" folder on Google Drive.
    *   Organizes backups into date-time stamped subfolders.
*   **Shared Drive Integration**:
    *   Ability to upload files to a specified Google Shared Drive.
    *   Creates domain-specific folders within the shared drive.
    *   Includes a simple authentication mechanism for uploads.
*   **PHP Google Client Library**: Utilizes the official Google API Client Library for PHP for all interactions.
*   **Basic Web Interfaces**: Simple HTML forms and an interactive file manager for user interaction.

## Technologies Used

*   **PHP**: Core programming language.
*   **Google API Client Library for PHP**: For all Google Drive API interactions.
*   **HTML5**: For web interfaces.
*   **CSS (Bootstrap)**: For basic styling in `index.html`.
*   **JavaScript**: For asynchronous operations in `index.html`.

## Setup

### Prerequisites

*   A web server with PHP (e.g., Apache, Nginx).
*   Composer for managing PHP dependencies.
*   A Google Account.

### Google API Project Setup

1.  **Create a Google Cloud Project**:
    *   Go to the [Google Cloud Console](https://console.cloud.google.com/).
    *   Create a new project or select an existing one.
2.  **Enable Google Drive API**:
    *   In the Cloud Console, navigate to "APIs & Services" > "Library".
    *   Search for "Google Drive API" and enable it.
3.  **Create Credentials**:
    *   Go to "APIs & Services" > "Credentials".
    *   Click "Create Credentials" and choose "OAuth client ID".
    *   Select "Web application" as the application type.
    *   Add `https://developers.google.com/oauthplayground` to "Authorized redirect URIs".
    *   Note down your `CLIENT_ID` and `CLIENT_SECRET`.
4.  **Obtain a Refresh Token**:
    *   Go to [OAuth 2.0 Playground](https://developers.google.com/oauthplayground/).
    *   In "Step 1 Select & Authorize APIs", search for and select "Drive API v3" (all scopes if you need full access, or specific scopes like `https://www.googleapis.com/auth/drive` for file management and `https://www.googleapis.com/auth/drive.appdata` for app data).
    *   Click "Authorize APIs".
    *   Grant access to your Google Account.
    *   In "Step 2 Exchange authorization code for tokens", click "Exchange authorization code for tokens".
    *   Copy your `Refresh token`.

### Installation

1.  **Clone the Repository**:
    ```bash
    git clone git@github.com:habibdev1/google-drive-api-integration-php.git
    cd google-drive-api-integration-php
    ```
2.  **Install PHP Dependencies**:
    ```bash
    composer install
    ```

### Configuration

**IMPORTANT**: For security and maintainability, it is highly recommended to move your `CLIENT_ID`, `CLIENT_SECRET`, `REDIRECT_URI`, and `REFRESH_TOKEN` out of the source code and into environment variables or a secure configuration file (e.g., `.env` file).

For a quick setup, you can replace the placeholder values in `api.php`, `deploy_to_drive.php`, and `google-drive-backup.php` with your obtained credentials:

*   `$CLIENT_ID = 'YOUR_CLIENT_ID';`
*   `$CLIENT_SECRET = 'YOUR_CLIENT_SECRET';`
*   `$REDIRECT_URI = 'https://developers.google.com/oauthplayground';`
*   `$REFRESH_TOKEN = 'YOUR_REFRESH_TOKEN';`

Additionally, in `deploy_to_drive.php`:
*   Update `$directoryPath` to the local directory you wish to back up:
    ```php
    $directoryPath = '/path/to/your/local/directory'; // e.g., '/var/www/html/my_website_data'
    ```

And in `google-drive-backup.php`:
*   Update `$sharedDriveId` to the ID of your Google Shared Drive if you are using that functionality.
    ```php
    $sharedDriveId = 'YOUR_SHARED_DRIVE_ID';
    ```
*   The `$authCode` (`DARMIST Lab` by default) in `google-drive-backup.php` is a simple security measure for the `upload.php` interface. Change it to a more secure value if used in production.

## Usage

### Web-based File Manager (`index.html` & `api.php`)

1.  **Access the Interface**: Open `index.html` in your web browser (e.g., `http://localhost/your-project/index.html`).
2.  **Upload Files**: Select one or more files using the "Choose Files" button and click "Upload Files". The progress and result will be displayed.
3.  **List Files**: Click "Show Uploaded Files" to see a list of files currently on your Google Drive.
4.  **Download Files**: Click on the file name in the list to download it.

### Automated Server Backup (`deploy_to_drive.php`)

This script is designed to be run via a cron job or similar scheduling mechanism.

1.  **Set up Cron Job (Example)**:
    ```bash
    # Edit crontab
    crontab -e

    # Add a line to run the backup script daily at 2 AM
    0 2 * * * php /path/to/your-project/deploy_to_drive.php >> /var/log/google_drive_backup.log 2>&1
    ```
    *Make sure the PHP path and script path are correct for your environment.*

2.  Upon execution, the script will:
    *   Scan the configured `$directoryPath`.
    *   Create a `Server Backups` folder (if it doesn't exist) in your Google Drive.
    *   Create a subfolder named with the current date and time (e.g., `2026-02-11 14:30:00`) within `Server Backups`.
    *   Upload all files from the local directory into this date-stamped subfolder.

### Shared Drive Upload with Authentication (`upload.php` & `google-drive-backup.php`)

1.  **Access the Interface**: Open `upload.php` in your web browser (e.g., `http://localhost/your-project/upload.php`).
2.  **Enter Details**:
    *   **Domain**: Enter the domain name for which you are uploading the file. A corresponding folder will be created in the shared drive.
    *   **Auth Code**: Enter the predefined authorization code (default: `DARMIST Lab`).
    *   **File**: Select the file to upload.
3.  **Upload**: Click the "Upload" button. The file will be uploaded to the specified shared drive within a folder named after the domain. If a file with the same name already exists in that domain folder, it will be replaced.

## Future Improvements

*   **Externalize Credentials**: Move API keys and tokens to environment variables or a `.env` file using a library like `phpdotenv` for enhanced security and easier deployment.
*   **Refactor Redundancy**: Consolidate common Google Drive API interaction logic into a single class or set of functions to reduce code duplication across `api.php`, `deploy_to_drive.php`, and `google-drive-backup.php`.
*   **Improved Error Handling**: Implement more user-friendly error messages and logging for all operations.
*   **User Authentication**: For `index.html` and `upload.php`, consider implementing a more robust user authentication system instead of relying solely on API keys for broader deployment scenarios.
*   **Progress Indicators**: Enhance the UI in `index.html` with real-time upload progress indicators.
*   **Folder Creation/Selection**: Allow users to specify target folders for uploads via the web interface.
*   **Delete Functionality**: Add an option to delete files from Google Drive via the `index.html` interface.
*   **Testing**: Implement unit and integration tests for the PHP scripts.
