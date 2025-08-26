<?php
include '../assets/layouts/header.php';
check_verified();
adminLevel();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "paperwork_hep"; // Gantikan dengan nama database yang sesuai



$successMessage = "";
$errorMessage = "";


$nama_kursus_x         = "";
$kod_aktiviti_x        = "";
$tarikh_aktiviti_x     = "";
$tempoh_aktiviti_x     = "";
$tempat_aktiviti_x     = "";
$kumpulan_sasaran_x    = "";
$bilangan_peserta_x    = "";
$penceramah_x          = "";
$rasional_aktiviti_x   = "";
$tujuan_aktiviti_x     = "";
$kandungan_aktiviti_x  = "";

if ( $_SERVER ['REQUEST_METHOD'] == 'POST') {
$nama_kursus_x        = $_POST['nama_kursus'];
$kod_aktiviti_x       = $_POST['kod_aktiviti'];
$tarikh_aktiviti_x    = $_POST['tarikh_aktiviti'];
$tempoh_aktiviti_x    = $_POST ['tempoh_aktiviti'];
$tempat_aktiviti_x    = $_POST['tempat_aktiviti'];
$kumpulan_sasaran_x   = $_POST ['kumpulan_sasaran'];
$bilangan_peserta_x   = $_POST ['bilangan_peserta'];
$penceramah_x         = $_POST ['penceramah']; 
$rasional_aktiviti_x  = $_POST ['rasional_aktiviti'];  
$tujuan_aktiviti_x    = $_POST ['tujuan'];
$kandungan_aktiviti_x = $_POST ['kandungan']; 

$tarikh_aktiviti_x = date('Y-m-d', strtotime($_POST['tarikh_aktiviti']));
							
$conn = new mysqli($servername, $username, $password, $dbname);

// Semak sambungan
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("INSERT INTO tblkertas_kerja 
(nama_kursus, kod_aktiviti, tarikh_aktiviti, tempoh_aktiviti, tempat_aktiviti, kumpulan_sasaran, bilangan_peserta, 
penceramah, rasional_aktiviti, tujuan_aktiviti, kandungan_aktiviti)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sissssissss", $nama_kursus_x, $kod_aktiviti_x, $tarikh_aktiviti_x, $tempoh_aktiviti_x, 
	$tempat_aktiviti_x, $kumpulan_sasaran_x, $bilangan_peserta_x, $penceramah_x, $rasional_aktiviti_x, 
	$tujuan_aktiviti_x, $kandungan_aktiviti_x);

      if ($stmt->execute()) {
        echo "<script>alert('Data berjaya disimpan!');</script>";
    } else {
        echo "Ralat: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
	<head>
		<!-- Basic Page Info -->
		<meta charset="utf-8" />
			<title>ePaperwork - HEP POLIMAS</title>

		<!-- Site favicon -->
		<link
			rel="apple-touch-icon"
			sizes="180x180"
			href="../vendors/images/apple-touch-icon.png"
		/>
		<link
			rel="icon"
			type="image/png"
			sizes="32x32"
			href="../vendors/images/favicon-32x32.png"
		/>
		<link
			rel="icon"
			type="image/png"
			sizes="16x16"
			href="../vendors/images/favicon-16x16.png"
		/>

		<!-- Mobile Specific Metas -->
		<meta
			name="viewport"
			content="width=device-width, initial-scale=1, maximum-scale=1"
		/>

		<!-- Google Font -->
		<link
			href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
			rel="stylesheet"
		/>
		<!-- CSS -->
		<link rel="stylesheet" type="text/css" href="../vendors/styles/core.css" />
		<link
			rel="stylesheet"
			type="text/css"
			href="../vendors/styles/icon-font.min.css"
		/>
		<link rel="stylesheet" type="text/css" href="../vendors/styles/style.css" />

		<!-- Global site tag (gtag.js) - Google Analytics -->
	
		<!-- End Google Tag Manager -->
	</head>
	<body>
		<div class="pre-loader">
			<div class="pre-loader-box">
				<div class="loader-logo">
					<img src="../vendors/images/deskapp-logo.png" alt="" />
				</div>
				<div class="loader-progress" id="progress_div">
					<div class="bar" id="bar1"></div>
				</div>
				<div class="percent" id="percent1">0%</div>
				<div class="loading-text">Memuatkan...</div>
			</div>
		</div>

		<div class="header">
			<div class="header-left">
				<div class="menu-icon bi bi-list"></div>
				<div
					class="search-toggle-icon bi bi-search"
					data-toggle="header_search"
				></div>
				<div class="header-search">
					
				</div>
			</div>
			<div class="header-right">
				<div class="dashboard-setting user-notification">
					<div class="dropdown">
						<a
							class="dropdown-toggle no-arrow"
							href="javascript:;"
							data-toggle="right-sidebar"
						>
							<i class="dw dw-settings2"></i>
						</a>
					</div>
				</div>
			
			
				
			</div>
		</div>

		<?php include "sidebar.html"; ?>
		<?php include "menu.html"; ?>
		
		<div class="mobile-menu-overlay"></div>

		<div class="main-container">
			<div class="pd-ltr-20 xs-pd-20-10">
				<div class="min-height-200px">
					<div class="page-header">
						<div class="row">
							<div class="col-md-6 col-sm-12">
								<div class="title">
									<h4>eKERTAS KERJA</h4>
								</div>
								
							</div>
							<div class="col-md-6 col-sm-12 text-right">
								<div class="dropdown">
									<a
										class="btn btn-secondary dropdown-toggle"
										href="#"
										role="button"
										data-toggle="dropdown"
									>
										January 2018
									</a>
									<div class="dropdown-menu dropdown-menu-right">
										<a class="dropdown-item" href="#">Export List</a>
										<a class="dropdown-item" href="#">Policies</a>
										<a class="dropdown-item" href="#">View Assets</a>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- Default Basic Forms Start -->
					<div class="pd-20 card-box mb-30">
						<div class="clearfix">
							
						</div>
						<form name="form1" id="form1" method="post" action="">
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">NAMA AKTIVITI / KURSUS</label>
								<div class="col-sm-12 col-md-10">
									<input
										class="form-control"
										type="text"
										placeholder=""
										name="nama_kursus"
										required
										oninvalid="this.setCustomValidity('Sila isi ruangan ini')"
        								oninput="this.setCustomValidity('')"
										>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">KOD AKTIVITI / KURSUS</label>
								<div class="col-sm-12 col-md-10">
									<select class="custom-select col-12" name="kod_aktiviti" 
									required oninvalid="this.setCustomValidity('Sila Pilih')"
        							oninput="this.setCustomValidity('')">
										<option value =""selected> Sila Pilih</option>
										<option value="1">01</option>
										<option value="2">02</option>
										<option value="3">03</option>
										<option value="4">04</option>
										<option value="5">05</option>
										<option value="6">06</option>
										<option value="7">07</option>
										<option value="8">08</option>
										<option value="9">09</option> 
									</select>
									
									
								</div>
							</div>
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">TARIKH AKTIVITI / KURSUS</label>
								<div class="col-sm-12 col-md-10">
									<input
										class="form-control date-picker"
										placeholder="Pilih Tarikh"
										type="text"
										name="tarikh_aktiviti"
										required
										oninvalid="this.setCustomValidity('Sila Pilih Tarikh')"
        								oninput="this.setCustomValidity('')"
									>
								</div>
							</div>	
							
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">TEMPOH AKTIVITI / KURSUS</label>
								<div class="col-sm-12 col-md-10">
									<input
										class="form-control"
										type="text"
										placeholder=""
										name="tempoh_aktiviti"
										required
										oninvalid="this.setCustomValidity('Sila isi ruangan ini')"
        								oninput="this.setCustomValidity('')"  
									>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">TEMPAT AKTIVITI / KURSUS</label>
								<div class="col-sm-12 col-md-10">
									<input
										class="form-control"
										type="text"
										placeholder=""
										name="tempat_aktiviti"
										required
										oninvalid="this.setCustomValidity('Sila isi ruangan ini')"
        								oninput="this.setCustomValidity('')"   
									>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">KUMP.SASARAN</label>
								<div class="col-sm-12 col-md-10">
									<input
										class="form-control"
										type="text"
										placeholder=""
										name="kumpulan_sasaran"   
									    required
										oninvalid="this.setCustomValidity('Sila isi ruangan ini')"
        								oninput="this.setCustomValidity('')"
										>
								</div>
							</div>	
							
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">BILANGAN PESERTA</label>
								<div class="col-sm-12 col-md-10">
									<input
										class="form-control"
										type="text"
										placeholder=""
										name="bilangan_peserta"    
									 required
									 oninvalid="this.setCustomValidity('Sila isi ruangan ini')"
        							 oninput="this.setCustomValidity('')"
									 >
								</div>
							</div>
						
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">PENCERAMAH LUAR/DALAM/PEMBEKAL</label>
								<div class="col-sm-12 col-md-10">
									<input
										class="form-control"
										type="text"
										placeholder=""
										name="penceramah"
										required 
										oninvalid="this.setCustomValidity('Sila isi ruangan ini')"
        								oninput="this.setCustomValidity('')"   
									>
								</div>
							</div>

							<div class="form-group">
								<label>RASIONAL AKTIVITI / KURSUS</label>
								<textarea class="form-control" name="rasional_aktiviti"
								required
        						oninvalid="this.setCustomValidity('Sila isi ruangan ini')"
        						oninput="this.setCustomValidity('')"
								></textarea>
							</div>
							
							<div class="form-group">
								<label>TUJUAN AKTIVITI / KURSUS</label>
								<textarea class="form-control" name="tujuan" 
								required
								oninvalid="this.setCustomValidity('Sila isi ruangan ini')"
        						oninput="this.setCustomValidity('')"
								></textarea>
							</div>
							
							<div class="form-group">
								<label>kandungan AKTIVITI / KURSUS</label>
								<textarea class="form-control" name="kandungan" required
								oninvalid="this.setCustomValidity('Sila isi ruangan ini')"
        						oninput="this.setCustomValidity('')"
								></textarea>
							</div>
							
							<div class="pd-10 card-box mb-10">
						
						<input class="btn-primary btn-lg btn-block" type="submit" name="Hantar" value="Hantar" />		
					    </form>
					</div>

				</code></pre>
							</div>
						</div>
					</div>
					<!-- Input Validation End -->
				</div>
			
			</div>
		</div>
		<!-- welcome modal start -->
		
			
		<!-- welcome modal end -->
		<!-- js -->
		<script src="../vendors/scripts/core.js"></script>
		<script src="../vendors/scripts/script.min.js"></script>
		<script src="../vendors/scripts/process.js"></script>
		<script src="../vendors/scripts/layout-settings.js"></script>
		<!-- Google Tag Manager (noscript) -->
	
		<!-- End Google Tag Manager (noscript) -->

	<script>
	$(document).ready(function() {
    $('.date-picker').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        todayHighlight: true
    });
	});
	</script>

	</body>
</html>
