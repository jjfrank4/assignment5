<?php
require_once 'classes/Directories.php';

$message = "";
$link = "";

if(isset($_POST['submit'])){

    $directoryName = $_POST['foldername'];
    $fileContent = $_POST['filecontent'];

    $dir = new Directories();
    $result = $dir->createDirectory($directoryName, $fileContent);

    if($result['success']){
        $link = $result['path'];
    } else {
        $message = $result['message'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>File and Directory Assignment</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body class="container mt-5">

<h2 class="mb-4">File and Directory Assignment</h2>

<?php
if($link != ""){
    echo "<div class='alert alert-success'>
    <a href='$link' target='_blank'>Path where the file is located</a>
    </div>";
}

if($message != ""){
    echo "<div class='alert alert-danger'>$message</div>";
}
?>

<form method="post">

<div class="mb-3">
<label class="form-label">Folder Name</label>
<input type="text" name="foldername" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">File Content</label>
<textarea name="filecontent" class="form-control" rows="5"></textarea>
</div>

<button type="submit" name="submit" class="btn btn-primary">Submit</button>

</form>

</body>
</html>
