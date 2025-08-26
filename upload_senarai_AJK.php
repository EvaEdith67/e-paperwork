<?php

$id3 = $_POST['id2'];
echo "vv";
echo $id3;
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kertas_kerja";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}


if (isset($_POST['upload'])) {
  
	$namaFail = $_FILES['document']['name'];
	echo $namaFail;
    $tmpFail = $_FILES['document']['tmp_name'];
    $folder = "Senarai-AJK/" . $namaFail;
	echo $folder;
if (move_uploaded_file($namaFail, $folder)) {
	$sql = "UPDATE tblkertas_kerja SET AJK = '$namaFail' WHERE id = '$id3'";
if ($conn->query($sql)) {
    echo "Fail berjaya di-upload dan disimpan.";
} else {
    echo "Fail gagal di-upload dan disimpan." . $conn->error;
}

$conn->close();
}
}
?>