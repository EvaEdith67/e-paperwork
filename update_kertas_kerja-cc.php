<?php
$id_11 = $_POST['id3'];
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




if(isset($_POST['Submit'])){

	$nama_kursus_x1 = $_POST['nama_kursus_x'];
	$kod_aktiviti_x1 = $_POST['kod_aktiviti_x'];
	$tarikh_aktiviti_x1 = $_POST['tarikh_aktiviti_x'];
    $dateObject1 = new DateTime($tarikh_aktiviti_x1); // convert string to DateTime
    $tarikh_aktiviti_x2 = date_format($dateObject1, 'Y-m-d');
	$tempoh_aktiviti_x1 = $_POST['tempoh_aktiviti_x'];
	$tempat_aktiviti_x1 = $_POST['tempat_aktiviti_x'];
	$kumpulan_sasaran_x1 = $_POST['kumpulan_sasaran_x'];
	$bilangan_peserta_x1 = $_POST['bilangan_peserta_x'];
	$penceramah_x1 = $_POST['penceramah_x'];
	$kumpulan_sasaran_x1 = $_POST['kumpulan_sasaran_x'];
	$rasional_aktiviti_x1 = $_POST['rasional_aktiviti_x'];
	$tujuan_aktiviti_x1 = $_POST['tujuan_aktiviti_x'];
	$kandungan_aktiviti_x1 = $_POST['kandungan_aktiviti_x'];
	
	//$row = $result->fetch_assoc();
                             
	
	$sql = "UPDATE tblkertas_kerja
    SET Nama_kursus = '$nama_kursus_x1',  Kod_Aktiviti = '$kod_aktiviti_x1', Tarikh_Aktiviti = '$tarikh_aktiviti_x2', Tempoh_Aktiviti = '$tempoh_aktiviti_x1',
	Tempat_Aktiviti = '$tempat_aktiviti_x1', 
	Kumpulan_Sasaran = '$kumpulan_sasaran_x1',
	Bilangan_Peserta = '$bilangan_peserta_x1', Penceramah = '$penceramah_x1', 
	Rasional_Aktiviti = '$rasional_aktiviti_x1', 
	Tujuan_Aktiviti = '$tujuan_aktiviti_x1', 
	Kandungan_Aktiviti = '$kandungan_aktiviti_x1'
    WHERE id = $id_11";
	
	

	// Jalankan query
if (mysqli_query($conn, $sql)) {
    echo "Rekod berjaya dikemaskini.";
} else {
    echo "Ralat: " . mysqli_error($conn);
}

mysqli_close($conn);
}
?>


