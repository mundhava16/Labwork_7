<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['upload'])) {
    $fileName = basename($_FILES['upload']['name']);
    if ($_FILES['upload']['error'] === UPLOAD_ERR_OK) {

        echo "Uploaded file name: " . htmlspecialchars($fileName);
    } else {
        echo "File upload error.";
    }
}
?>

<form method="post" enctype="multipart/form-data" action="">
  Upload file: <input type="file" name="upload" required>
  <button type="submit">Upload</button>
</form>
