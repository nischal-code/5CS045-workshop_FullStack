<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['files'])) {
    $file = $_FILES['files'];

    if ($file['error'] === UPLOAD_ERR_OK) {
        // Information about the file
        $name = $file['name'];
        $type = mime_content_type($file['tmp_name']);
        $size = $file['size'];

        // The actual contents of the file
        $data = file_get_contents($file['tmp_name']);

        echo "Name: " . htmlspecialchars($name) . "<br>";
        echo "Type: " . htmlspecialchars($type) . "<br>";
        echo "Size: " . $size . " bytes<br>";

        // Show the contents
        if (str_starts_with($type, 'text/')) {
            echo "<pre>" . htmlspecialchars($data) . "</pre>";
        } elseif (str_starts_with($type, 'image/')) {
            echo '<img src="data:' . $type . ';base64,' . base64_encode($data) . '" width="300">';
        } else {
            echo "Binary file, received " . strlen($data) . " bytes";
        }
    } else {
        echo "Upload failed. Error code: " . $file['error'];
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="files" required>
    <button type="submit">Upload</button>
</form>