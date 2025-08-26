<?php
include '../assets/layouts/header.php';
check_verified();
adminLevel();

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
				<div class="percent" id="percent70">70%</div>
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
									<h4>eKERTAS KERJA - Tambah Pengguna</h4>
								</div>
								
							</div>
							<div class="col-md-6 col-sm-12 text-right">
								<!-- <div class="dropdown">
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
								</div> -->
							</div>
						</div>
					</div>
					<!-- Default Basic Forms Start -->
					<div class="pd-20 card-box mb-30">
						<div class="clearfix">
							
							
						</div>
						<form id="demo-form2" method="post" action="include/reg_usr_inc.php" data-parsley-validate class="form-horizontal form-label-left">
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">Nama Pengguna</label>
								<div class="col-sm-12 col-md-10">
									<input type="text" id="first-name" name="first-name" required=required oninvalid="this.setCustomValidity('Sila isi ruangan ini')"
        							oninput="this.setCustomValidity('')" class="form-control " autocomplete="off">
								</div>
							</div>
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label"> Emel Pengguna</label>
								<div class="col-sm-12 col-md-10">
									<input type="email"  id="username" name="email" class="form-control" placeholder="Username" required autofocus autocomplete="off">
								</div>
								<div class="col-sm-12 col-md-10">
									<sub class="text-danger">
                        <?php
                            if (isset($_SESSION['ERRORS']['usernameerror']))
                                echo $_SESSION['ERRORS']['usernameerror'];

                        ?>
                    </sub>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">Taraf Pengguna</label>
								<div class="col-sm-12 col-md-10">
									<select class='form-control' name='user_level' required oninvalid="this.setCustomValidity('Sila pilih ')"
        							oninput="this.setCustomValidity('')">
										<option selected="">Sila Pilih</option>
										<option value="1">Admin - 01</option>
										<option value="2">KJ / KU - 02</option>
										<option value="3">Pengguna - 03</option>
										
									</select>
									
								</div>
							</div>

							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label"> Jabatan Pengguna</label>
								<div class="col-sm-12 col-md-10">
									<select class='form-control' name='gender' required oninvalid="this.setCustomValidity('Sila pilih ')"
        							oninput="this.setCustomValidity('')">
										<option selected="">Sila Pilih</option>
										<option value="USTM">Unit Sistem dan Teknologi Maklumat</option>
										<option value="JKE">Jabatan Kejuruteraan Elektrik</option>
										<option value="JKM">Jabatan Kejuruteraan Mekanikal</option>
										
									</select>
									
								</div>
							</div>
								
							
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">Kata Laluan</label>
								<div class="col-sm-12 col-md-10">
									<input type="password" id="password" name="password" class="form-control" placeholder="Kata Laluan Disini" required
									required oninvalid="this.setCustomValidity('Sila isi ruangan ini')"
        							oninput="this.setCustomValidity('')">
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">Sahkan Kata Laluan </label>
								<div class="col-sm-12 col-md-10">
									<input type="password" id="confirmpassword" name="confirmpassword" class="form-control" placeholder=" Kata Laluan Disini" 
									required oninvalid="this.setCustomValidity('Sila isi ruangan ini')"
        							oninput="this.setCustomValidity('')">
								</div>
								<div class="col-sm-12 col-md-10">
									 <sub class="text-danger mb-4">
                        <?php
                            if (isset($_SESSION['ERRORS']['passworderror']))
                                echo $_SESSION['ERRORS']['passworderror'];

                        ?>
                    </sub>
								</div>
							</div>
							
							
							
						
						
							
							
							
							
							
						
							
							<div class="pd-10 card-box mb-10">
						
						</form>
						<input class="btn-primary btn-lg btn-block" type="submit" name="reg_usr_submit" value="Hantar" />	
							<button class="btn btn-danger btn-lg btn-block" type="reset">Set Semula</button>	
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
	</body>
</html>
