<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "paperwork_hep";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

	$no_dokumen =0;
	$id2 ='';

	$nama_kursus_         = '';
	$kod_aktiviti_        = '';
	$tarikh_aktiviti_     = '';
	$tempoh_aktiviti_     = 0;
	$tempat_aktiviti_     = '';
	$kumpulan_sasaran_    = '';
	$bilangan_peserta_    = 0;
	$penceramah_x          = '';
	$rasional_aktiviti_x   = '';
	$tujuan_aktiviti_x     = '';
	$kandungan_aktiviti_x  = '';

// Get record ID from GET or POST
$no_dokumen = intval($_POST['id'] ?? $_GET['id'] ?? 0);
$tempoh_aktiviti_x    = intval($_POST['Tempoh_Aktiviti'] ?? 0);
$bilangan_peserta_x   = intval($_POST['Bilangan_Peserta'] ?? 0);

// If POST, update the record
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $no_dokumen > 0) {
    $nama_kursus_x        = $_POST['Nama_Kursus'] ?? '';
    $kod_aktiviti_x       = $_POST['Kod_Aktiviti'] ?? '';
    $tarikh_aktiviti_x    = $_POST['Tarikh_Aktiviti'] ?? '';
    $tempoh_aktiviti_x    = $_POST['Tempoh_Aktiviti'] ?? 0;
    $tempat_aktiviti_x    = $_POST['Tempat_Aktiviti'] ?? '';
    $kumpulan_sasaran_x   = $_POST['Kumpulan_Sasaran'] ?? '';
    $bilangan_peserta_x   = $_POST['Bilangan_Peserta'] ?? 0;
    $penceramah_x         = $_POST['Penceramah'] ?? '';
    $rasional_aktiviti_x  = $_POST['Rasional_Aktiviti'] ?? '';
    $tujuan_aktiviti_x    = $_POST['Tujuan_Aktiviti'] ?? '';
    $kandungan_aktiviti_x = $_POST['Kandungan_Aktiviti'] ?? '';
	
    $stmt = $conn->prepare("UPDATE tblkertas_kerja SET 
        Nama_Kursus=?, Kod_Aktiviti=?, Tarikh_Aktiviti=?, Tempoh_Aktiviti=?, Tempat_Aktiviti=?, 
        Kumpulan_Sasaran=?, Bilangan_Peserta=?, Penceramah=?, Rasional_Aktiviti=?, Tujuan_Aktiviti=?, 
        Kandungan_Aktiviti=? WHERE id=?");

    $stmt->bind_param(
        "sssisssisssi",
        $nama_kursus_x, $kod_aktiviti_x, $tarikh_aktiviti_x, $tempoh_aktiviti_x, $tempat_aktiviti_x,
        $kumpulan_sasaran_x, $bilangan_peserta_x, $penceramah_x, $rasional_aktiviti_x,
        $tujuan_aktiviti_x, $kandungan_aktiviti_x, $no_dokumen
    );

    if ($stmt->execute()) {
		   header("Location: Senarai_Kertas_Kerja.php");
    exit();
    echo " Update failed: " . $stmt->error;
	}
    $stmt->close();
}

if ($no_dokumen > 0) {
    $stmt = $conn->prepare("SELECT * FROM tblkertas_kerja WHERE id = ?");
    $stmt->bind_param("i", $no_dokumen);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $nama_kursus_x = $row['Nama_Kursus'];
        $kod_aktiviti_x = $row['Kod_Aktiviti'];
        $tarikh_aktiviti_x = $row['Tarikh_Aktiviti'];
        $tempoh_aktiviti_x =(int) $row['Tempoh_Aktiviti'];
        $tempat_aktiviti_x = $row['Tempat_Aktiviti'];
        $kumpulan_sasaran_x = $row['Kumpulan_Sasaran'];
        $bilangan_peserta_x =(int) $row['Bilangan_Peserta'];
        $penceramah_x = $row['Penceramah'];
        $rasional_aktiviti_x = $row['Rasional_Aktiviti'];
        $tujuan_aktiviti_x = $row['Tujuan_Aktiviti'];
        $kandungan_aktiviti_x = $row['Kandungan_Aktiviti'];
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html>
	<head>
		<!-- Basic Page Info -->
		<meta charset="utf-8" />
		<title>ePaperwork - Kemaskini-ekertas_kerja</title>

		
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
		<script
			async
			src="https://www.googletagmanager.com/gtag/js?id=G-GBZ3SGGX85"
		></script>
		<script
			async
			src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2973766580778258"
			crossorigin="anonymous"
		></script>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag() {
				dataLayer.push(arguments);
			}
			gtag("js", new Date());

			gtag("config", "G-GBZ3SGGX85");
		</script>
		<!-- Google Tag Manager -->
		<script>
			(function (w, d, s, l, i) {
				w[l] = w[l] || [];
				w[l].push({ "gtm.start": new Date().getTime(), event: "gtm.js" });
				var f = d.getElementsByTagName(s)[0],
					j = d.createElement(s),
					dl = l != "dataLayer" ? "&l=" + l : "";
				j.async = true;
				j.src = "https://www.googletagmanager.com/gtm.js?id=" + i + dl;
				f.parentNode.insertBefore(j, f);
			})(window, document, "script", "dataLayer", "GTM-NXZMQSS");
		</script>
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
				<div class="loading-text">Loading...</div>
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
					<form>
						<div class="form-group mb-0">
							<i class="dw dw-search2 search-icon"></i>
							<input
								type="text"
								class="form-control search-input"
								placeholder="Cari Disini"
							/>
							<div class="dropdown">
								<a
									class="dropdown-toggle no-arrow"
									href="#"
									role="button"
									data-toggle="dropdown"
								>
									<i class="ion-arrow-down-c"></i>
								</a>
								<div class="dropdown-menu dropdown-menu-right">
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label"
											>From</label
										>
										<div class="col-sm-12 col-md-10">
											<input
												class="form-control form-control-sm form-control-line"
												type="text"
											/>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label">To</label>
										<div class="col-sm-12 col-md-10">
											<input
												class="form-control form-control-sm form-control-line"
												type="text"
											/>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label"
											>Subject</label
										>
										<div class="col-sm-12 col-md-10">
											<input
												class="form-control form-control-sm form-control-line"
												type="text"
											/>
										</div>
									</div>
									<div class="text-right">
										<button class="btn btn-primary">Cari</button>
									</div>
								</div>
							</div>
						</div>
					</form>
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
				<div class="user-notification">
					<div class="dropdown">
						<a
							class="dropdown-toggle no-arrow"
							href="#"
							role="button"
							data-toggle="dropdown"
						>
							<i class="icon-copy dw dw-notification"></i>
							<span class="badge notification-active"></span>
						</a>
						<div class="dropdown-menu dropdown-menu-right">
							<div class="notification-list mx-h-350 customscroll">
								<ul>
									<li>
										<a href="#">
											<img src="../vendors/images/img.jpg" alt="" />
											<h3>John Doe</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
									<li>
										<a href="#">
											<img src="../vendors/images/photo1.jpg" alt="" />
											<h3>Lea R. Frith</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
									<li>
										<a href="#">
											<img src="../vendors/images/photo2.jpg" alt="" />
											<h3>Erik L. Richards</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
									<li>
										<a href="#">
											<img src="../vendors/images/photo3.jpg" alt="" />
											<h3>John Doe</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
									<li>
										<a href="#">
											<img src="../vendors/images/photo4.jpg" alt="" />
											<h3>Renee I. Hansen</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
									<li>
										<a href="#">
											<img src="../vendors/images/img.jpg" alt="" />
											<h3>Vicki M. Coleman</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
				<div class="user-info-dropdown">
					<div class="dropdown">
						<a
							class="dropdown-toggle"
							href="#"
							role="button"
							data-toggle="dropdown"
						>
							<span class="user-icon">
								<img src="../vendors/images/photo1.jpg" alt="" />
							</span>
							<span class="user-name">Ross C. Lopez</span>
						</a>
						<div
							class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list"
						>
							<a class="dropdown-item" href="profile.html"
								><i class="dw dw-user1"></i> Profile</a
							>
							<a class="dropdown-item" href="profile.html"
								><i class="dw dw-settings2"></i> Setting</a
							>
							<a class="dropdown-item" href="faq.html"
								><i class="dw dw-help"></i> Help</a
							>
							<a class="dropdown-item" href="login.php"
								><i class="dw dw-logout"></i> Log Out</a
							>
						</div>
					</div>
				</div>
				<div class="github-link">
					<a href="https://github.com/dropways/deskapp" target="_blank"
						><img src="../vendors/images/github.svg" alt=""
					/></a>
				</div>
			</div>
		</div>

		<div class="right-sidebar">
			<div class="sidebar-title">
				<h3 class="weight-600 font-16 text-blue">
					Layout Settings
					<span class="btn-block font-weight-400 font-12"
						>User Interface Settings</span
					>
				</h3>
				<div class="close-sidebar" data-toggle="right-sidebar-close">
					<i class="icon-copy ion-close-round"></i>
				</div>
			</div>
			<div class="right-sidebar-body customscroll">
				<div class="right-sidebar-body-content">
					<h4 class="weight-600 font-18 pb-10">Header Background</h4>
					<div class="sidebar-btn-group pb-30 mb-10">
						<a
							href="javascript:void(0);"
							class="btn btn-outline-primary header-white active"
							>White</a
						>
						<a
							href="javascript:void(0);"
							class="btn btn-outline-primary header-dark"
							>Dark</a
						>
					</div>

					<h4 class="weight-600 font-18 pb-10">Sidebar Background</h4>
					<div class="sidebar-btn-group pb-30 mb-10">
						<a
							href="javascript:void(0);"
							class="btn btn-outline-primary sidebar-light"
							>White</a
						>
						<a
							href="javascript:void(0);"
							class="btn btn-outline-primary sidebar-dark active"
							>Dark</a
						>
					</div>

					<h4 class="weight-600 font-18 pb-10">Menu Dropdown Icon</h4>
					<div class="sidebar-radio-group pb-10 mb-10">
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebaricon-1"
								name="menu-dropdown-icon"
								class="custom-control-input"
								value="icon-style-1"
								checked=""
							/>
							<label class="custom-control-label" for="sidebaricon-1"
								><i class="fa fa-angle-down"></i
							></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebaricon-2"
								name="menu-dropdown-icon"
								class="custom-control-input"
								value="icon-style-2"
							/>
							<label class="custom-control-label" for="sidebaricon-2"
								><i class="ion-plus-round"></i
							></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebaricon-3"
								name="menu-dropdown-icon"
								class="custom-control-input"
								value="icon-style-3"
							/>
							<label class="custom-control-label" for="sidebaricon-3"
								><i class="fa fa-angle-double-right"></i
							></label>
						</div>
					</div>

					<h4 class="weight-600 font-18 pb-10">Menu List Icon</h4>
					<div class="sidebar-radio-group pb-30 mb-10">
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebariconlist-1"
								name="menu-list-icon"
								class="custom-control-input"
								value="icon-list-style-1"
								checked=""
							/>
							<label class="custom-control-label" for="sidebariconlist-1"
								><i class="ion-minus-round"></i
							></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebariconlist-2"
								name="menu-list-icon"
								class="custom-control-input"
								value="icon-list-style-2"
							/>
							<label class="custom-control-label" for="sidebariconlist-2"
								><i class="fa fa-circle-o" aria-hidden="true"></i
							></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebariconlist-3"
								name="menu-list-icon"
								class="custom-control-input"
								value="icon-list-style-3"
							/>
							<label class="custom-control-label" for="sidebariconlist-3"
								><i class="dw dw-check"></i
							></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebariconlist-4"
								name="menu-list-icon"
								class="custom-control-input"
								value="icon-list-style-4"
								checked=""
							/>
							<label class="custom-control-label" for="sidebariconlist-4"
								><i class="icon-copy dw dw-next-2"></i
							></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebariconlist-5"
								name="menu-list-icon"
								class="custom-control-input"
								value="icon-list-style-5"
							/>
							<label class="custom-control-label" for="sidebariconlist-5"
								><i class="dw dw-fast-forward-1"></i
							></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebariconlist-6"
								name="menu-list-icon"
								class="custom-control-input"
								value="icon-list-style-6"
							/>
							<label class="custom-control-label" for="sidebariconlist-6"
								><i class="dw dw-next"></i
							></label>
						</div>
					</div>

					<div class="reset-options pt-30 text-center">
						<button class="btn btn-danger" id="reset-settings">
							Reset Settings
						</button>
					</div>
				</div>
			</div>
		</div>

		<div class="left-side-bar">
			<div class="brand-logo">
				<a href="index.html">
					<img src="../vendors/images/deskapp-logo.png" alt="" class="dark-logo" />
					<img
						src="../vendors/images/deskapp-logo.png"
						alt=""
						class="light-logo"
					/>
				</a>
				<div class="close-sidebar" data-toggle="left-sidebar-close">
					<i class="ion-close-round"></i>
				</div>
			</div>
			<div class="menu-block customscroll">
				<div class="sidebar-menu">
					<ul id="accordion-menu">
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon bi bi-house"></span
								><span class="mtext">Home</span>
							</a>
							<ul class="submenu">
								<li><a href="index.php"> Halaman Utama</a></li>
								<li><a href="../admin/users.php">Users</a></li>
							</ul>
						</li>
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon bi bi-textarea-resize"></span
								><span class="mtext">Forum</span>
							</a>
							
							<ul class="submenu">
								<li><a href="form-basic.html">Daftar Kertas Kerja</a></li>
								<li>
									<a href="upload_dokumen_eKertas_Kerja.html">Upload Dokumen Sokongan -eKertas Kerja</a>
								</li>
								<li><a href="kemaskini-ekertas_kerja.php">Kemaskini Kertas Kerja</a></li>
							</ul>
								
								
							</ul>
						</li>
						</ul>
				</div>
			</div>
		</div>
		<div class="mobile-menu-overlay"></div>

		<div class="main-container">
			<div class="pd-ltr-20 xs-pd-20-10">
				<div class="min-height-200px">
					<div class="page-header">
						<div class="row">
							<div class="col-md-6 col-sm-12">
								<div class="title">
									<h4>UPDATE eKERTAS KERJA</h4>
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
							<input type="hidden" name="id" value="<?php echo $no_dokumen; ?>">
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">NAMA AKTIVITI / KURSUS</label>
								<div class="col-sm-12 col-md-10">
									<input
										class="form-control"
										type="text"
										placeholder=""
										name="Nama_Kursus"   
										value="<?php echo htmlspecialchars ($nama_kursus_x);?>"   
									/>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">KOD AKTIVITI / KURSUS</label>
								<div class="col-sm-12 col-md-10">
									<input
										class="form-control"
										type="text"
										placeholder=""
										name="Kod_Aktiviti"   
										value="<?php echo htmlspecialchars ($kod_aktiviti_x); ?>"   
									/>
								</div>
							</div>
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">TARIKH AKTIVITI / KURSUS</label>
								<div class="col-sm-12 col-md-10">
									<input
										class="form-control"
										type="text"
										placeholder=""
										name="Tarikh_Aktiviti"   
										value="<?php echo $tarikh_aktiviti_x ?>"   
									/>
								</div>
							</div>	
							
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">TEMPOH AKTIVITI / KURSUS</label>
								<div class="col-sm-12 col-md-10">
									<input
										class="form-control"
										type="text"
										placeholder=""
										name="Tempoh_Aktiviti"   
										value="<?php echo $tempoh_aktiviti_x ?>"   
									/>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">TEMPAT AKTIVITI / KURSUS</label>
								<div class="col-sm-12 col-md-10">
									<input
										class="form-control"
										type="text"
										placeholder=""
										name="Tempat_Aktiviti" 
										value="<?php echo $tempat_aktiviti_x ?>"   
									/>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">KUMP.SASARAN</label>
								<div class="col-sm-12 col-md-10">
									<input
										class="form-control"
										type="text"
										placeholder=""
										name="Kumpulan_Sasaran"
										value="<?php echo $kumpulan_sasaran_x ?>" 
									/>
								</div>
							</div>	
							
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">BILANGAN PESERTA</label>
								<div class="col-sm-12 col-md-10">
									<input
										class="form-control"
										type="text"
										placeholder=""
										name="Bilangan_Peserta"   
										value="<?php echo $bilangan_peserta_x ?>"     
									/>
								</div>
							</div>
						
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">PENCERAMAH LUAR/DALAM/PEMBEKAL</label>
								<div class="col-sm-12 col-md-10">
									<input
										class="form-control"
										type="text"
										placeholder=""
										name="Penceramah"    
										value="<?php echo $penceramah_x ?>"   
									/>
								</div>
							</div>
							
							<div class="form-group">
								<label>RASIONAL AKTIVITI / KURSUS</label>
								<textarea class="form-control" name="Rasional_Aktiviti"><?php echo htmlspecialchars($rasional_aktiviti_x); ?></textarea><br>
							</div>
							
							<div class="form-group">
								<label>TUJUAN AKTIVITI / KURSUS</label>
								<textarea class="form-control" name="Tujuan_Aktiviti"><?php echo htmlspecialchars($tujuan_aktiviti_x); ?></textarea><br>
							</div>
							
							<div class="form-group">
								<label>KANDUNGAN AKTIVITI / KURSUS</label>
								<textarea class="form-control" name="Kandungan_Aktiviti"><?php echo htmlspecialchars($kandungan_aktiviti_x); ?></textarea><br>
							</div>
							
							<div class="pd-20 card-box mb-30">
						
						

							 

							<button type="submit" name="Kemaskini"  class= "btn-primary btn-lg btn-block"> 
							Kemaskini
							</button>						
				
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
		<script src="/hep_paperwork/vendors/scripts/core.js"></script>

		<script src="/hep_paperwork/vendors/scripts/script.min.js"></script>
		<script src="/hep_paperwork/vendors/scripts/process.js"></script>
		<script src="/hep_paperwork/vendors/scripts/layout-settings.js"></script>

		<!-- Google Tag Manager (noscript) -->
		
		
		<!-- End Google Tag Manager (noscript) -->
	</body>
</html>