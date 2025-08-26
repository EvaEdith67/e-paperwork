<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "paperwork_hep";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}




if(isset($_POST['Submit'])){
	$nama_kursus1 = $_POST['nama_kursus1'];
	$kod_aktiviti1 = $_POST['kod_aktiviti1'];
	$tarikh_aktiviti1 = $_POST['tarikh_aktiviti1'];
	
	//$dateString = '2025-05-07';
    $dateObject = new DateTime($tarikh_aktiviti1); // convert string to DateTime
    $tarikh_aktiviti2 = date_format($dateObject, 'Y-m-d');
	
	$nama_kursus1 = $_POST['nama_kursus1'];
	$tempoh_aktiviti1 = $_POST['tempoh_aktiviti1'];
	$tempat_aktiviti1 = $_POST['tempat_aktiviti1'];
	$kumpulan_sasaran1 = $_POST['kumpulan_sasaran1'];
	$bilangan_peserta1 = $_POST['bilangan_peserta1'];
	$penceramah1  = $_POST['penceramah1'];
	$rasional_aktiviti1 = $_POST['rasional_aktiviti1'];
	$RASIONAL_aktiviti1 = $_POST['tujuan1'];
	$kandungan_aktiviti1 = $_POST['kandungan1'];
	
	
	$sql = "INSERT INTO tblkertas_kerja (Nama_kursus, Kod_Aktiviti, Tarikh_Aktiviti, Tempoh_Aktiviti, Tempat_Aktiviti, Kumpulan_Sasaran, Bilangan_Peserta, Penceramah, Rasional_Aktiviti, Tujuan_Aktiviti, Kandungan_Aktiviti)
		VALUES ('$nama_kursus1','$kod_aktiviti1','$tarikh_aktiviti2','$tempoh_aktiviti1','$tempat_aktiviti1','$kumpulan_sasaran1','$bilangan_peserta1', '$penceramah1','$rasional_aktiviti1','$RASIONAL_aktiviti1','$kandungan_aktiviti1')";

			
	
	
	$result = mysqli_query($conn, $sql);
	echo $result;
	    //$numrow = mysqli_num_rows($result);
	 if ($result){ 
			
			
				}
			else {
			 echo mysqli_error(); 
				echo 'Error in updating';
			echo "<br>";
			echo $sql;}
				
	
	mysqli_close($conn);
	echo ("<br> hello world");
}
?>


