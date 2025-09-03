<?php
// Test script to debug upload issues

echo "<h1>Upload Debug Test</h1>";

// Check if upload directory exists and is writable
$uploadDir = 'public/uploads/products/';
echo "<h3>Directory Check:</h3>";
echo "Directory exists: " . (is_dir($uploadDir) ? "YES" : "NO") . "<br>";
echo "Directory writable: " . (is_writable($uploadDir) ? "YES" : "NO") . "<br>";
echo "Directory path: " . realpath($uploadDir) . "<br>";

// Check PHP settings
echo "<h3>PHP Settings:</h3>";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "post_max_size: " . ini_get('post_max_size') . "<br>";
echo "max_file_uploads: " . ini_get('max_file_uploads') . "<br>";
echo "file_uploads: " . (ini_get('file_uploads') ? "ON" : "OFF") . "<br>";

// Test file creation
echo "<h3>File Creation Test:</h3>";
$testFile = $uploadDir . 'test_' . time() . '.txt';
if (file_put_contents($testFile, 'Test content')) {
    echo "✅ Can create files in upload directory<br>";
    unlink($testFile); // Clean up
} else {
    echo "❌ Cannot create files in upload directory<br>";
}

// Check $_FILES if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['test_image'])) {
    echo "<h3>Upload Test Results:</h3>";
    echo "File error code: " . $_FILES['test_image']['error'] . "<br>";
    echo "File name: " . $_FILES['test_image']['name'] . "<br>";
    echo "File size: " . $_FILES['test_image']['size'] . "<br>";
    echo "File type: " . $_FILES['test_image']['type'] . "<br>";
    echo "File tmp_name: " . $_FILES['test_image']['tmp_name'] . "<br>";
    
    if ($_FILES['test_image']['error'] === UPLOAD_ERR_OK) {
        $uploadPath = $uploadDir . 'test_upload_' . time() . '.jpg';
        if (move_uploaded_file($_FILES['test_image']['tmp_name'], $uploadPath)) {
            echo "✅ Upload successful! File saved to: $uploadPath<br>";
        } else {
            echo "❌ Upload failed - move_uploaded_file returned false<br>";
        }
    } else {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE => 'File too large (ini_size)',
            UPLOAD_ERR_FORM_SIZE => 'File too large (form_size)',
            UPLOAD_ERR_PARTIAL => 'File partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'No temp directory',
            UPLOAD_ERR_CANT_WRITE => 'Cannot write to disk',
            UPLOAD_ERR_EXTENSION => 'Extension blocked upload'
        ];
        echo "❌ Upload error: " . ($errorMessages[$_FILES['test_image']['error']] ?? 'Unknown error') . "<br>";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <h3>Test Upload Form:</h3>
    <input type="file" name="test_image" accept="image/*" required>
    <button type="submit">Test Upload</button>
</form>
