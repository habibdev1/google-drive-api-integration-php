<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload</title>
</head>
<body>
    <form method="POST" action="google-drive-backup.php" enctype="multipart/form-data">
        <input type="text" name="domain" placeholder="Enter domain" value="darmist.com" required><br>
        <input type="text" name="auth-code" placeholder="Enter auth code" value="DARMIST Lab" required><br>
        <input type="file" name="file" required><br>
        <button type="submit">Upload</button>
    </form>

    <div id="response">
        <?php if (!empty($_POST)) { ?>
            <script>
                fetch(window.location.href, {
                    method: 'POST',
                    body: new FormData(document.querySelector('form'))
                })
                .then(response => response.json())
                .then(data => document.getElementById('response').innerText = JSON.stringify(data, null, 2))
                .catch(error => document.getElementById('response').innerText = error);
            </script>
        <?php } ?>
    </div>
</body>
</html>