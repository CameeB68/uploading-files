<!DOCTYPE html>
<html>
<head>
    <title>File Upload</title>
</head>
<body>

<h2>Upload a File</h2>

<form action="upload1.php" method="post" enctype="multipart/form-data">
    Select file to upload:
    <input type="file" name="myfile">
    <br><br>
    <input type="submit" name="submit" value="Upload File">
</form>

<?php

if (isset($_POST['submit'])) {

    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["myfile"]["name"]);

    // Move uploaded file to uploads directory
    if (move_uploaded_file($_FILES["myfile"]["tmp_name"], $target_file)) {
        echo "<p>File uploaded successfully.</p>";
    } else {
        echo "<p>Error uploading file.</p>";
    }
}

?>

</body>
</html>