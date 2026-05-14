<?php
// Initialize the session
session_start();
 
// Check if the user is already logged in, if yes then redirect him to welcome page
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: index.php");
    exit;
}
// Include config file
require_once "inc/server.php";
require_once "php_login.php";
?>


<!doctype html>
<html lang="en" dir="ltr">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->
<head>
		<!-- Meta data -->
		<meta charset="UTF-8">
		<meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
		<meta content="Admin Panel – Control Panel" name="description">
		<meta content="Spruko Technologies Private Limited" name="author">
		<meta name="keywords" content="html5 template, admin panel html template,  html5 admin template, admin panel html, admin panel html template, html css admin templates, dashboard html5, html dashboard template, simple dashboard html template, html5 dashboard template, dashboard html5,  simple dashboard html, dashboard design template, bootstrap 4 admin template,  bootstrap admin template,  admin, premium admin templates, best bootstrap admin template, bootstrap dashboard template,   admin ui templates, modern admin template, admin panel template bootstrap 4 "  />
		<!--favicon -->
<link rel="icon" href="assets/images/brand/favicon.ico" type="image/x-icon"/>
<link rel="shortcut icon" href="assets/images/brand/favicon.ico" type="image/x-icon"/>
<!-- TITLE -->
<title>Admin Panel – Control Panel</title>
<!-- DASHBOARD CSS -->
<link href="assets/css/dashboard.css" rel="stylesheet"/>
<link href="assets/css/dashboard-dark.css" rel="stylesheet"/>
<link href="assets/css/style-modes.css" rel="stylesheet"/>
<!-- LEFT-MENU CSS -->
<link href="assets/plugins/sidemenu-toggle/sidemenu-toggle.css" rel="stylesheet">
<!--C3.JS CHARTS PLUGIN -->
<link href="assets/plugins/charts-c3/c3-chart.css" rel="stylesheet"/>
<!-- SINGLE-PAGE CSS -->
<link href="assets/plugins/single-page/css/main.css" rel="stylesheet" type="text/css">
<!-- PERFECT SCROLL BAR CSS-->
<link href="assets/plugins/pscrollbar/perfect-scrollbar.css" rel="stylesheet" />
<!--- FONT-ICONS CSS -->
<link href="assets/css/icons.css" rel="stylesheet"/>
<!-- SELECT2 CSS -->
<link href="assets/plugins/select2/select2.min.css" rel="stylesheet"/>
<!-- Skin css-->
<link href="assets/skins/skins-modes/color1.css"  id="theme" rel="stylesheet" type="text/css" media="all" />
<!-- SIDEBAR CSS -->
<link href="assets/plugins/sidebar/sidebar.css" rel="stylesheet">

<!-- Switcher CSS -->
<link href="assets/switcher/css/switcher.css" rel="stylesheet">
<link href="assets/switcher/demo.css" rel="stylesheet">	</head>
		
	<body class="default-header">	    
				<!-- BACKGROUND-IMAGE -->
		<div class="login-img">

			<!-- GLOABAL LOADER -->
			<div id="global-loader">
				<img src="assets/images/svgs/loader.svg" class="loader-img" alt="Loader">
			</div>

			<div class="page">
				<div class="">
				    <!-- CONTAINER OPEN -->
					<div class="col col-login mx-auto">
						<div class="text-center">
							<img src="assets/images/brand/logo-2.png" class="header-brand-img" alt="">
						</div>
					</div>








					
					<div class="container-login100">
						<div class="wrap-login100 p-6">
								


								<div class="col-lg-12">
									<form class="card" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
										<div class="card-header">
											<div class="card-title">Login to your admin account</div>
										</div>
										<div class="input-group mb-3"<?= (!empty($email_err)) ? 'has-error' : ''; ?>">
                          				
                        				</div>

										<div class="card-body">
											<div class="form-group">
												<label class="form-label">Email address</label>
												<input type="email" name="email" class="form-control" id="exampleInputEmail11"  placeholder="Enter email">
											</div>
											<span class="help-block red danger"><?= $email_err; ?></span>
											<div class="form-group">
												
												<input type="password" name="password" class="form-control" id="exampleInputPassword1" placeholder="Password">
											</div>
											<span class="help-block danger red"><?= $password_err; ?></span>
											<div class="form-group">
												<label class="custom-control custom-checkbox">
													<input type="checkbox" class="custom-control-input" />
													<span class="custom-control-label">Remember me</span>
												</label>
											</div>
											<div class="form-footer">
												<button type="submit" class="btn btn-primary btn-block">Sign in</button>
											</div>
										</div>
									</form>
									
								</div><!-- COL END -->






						</div>
					</div>
					<!-- CONTAINER CLOSED -->
				</div>
			</div>
		</div>
		<!-- BACKGROUND-IMAGE CLOSED -->
		
		<!-- JQUERY SCRIPTS -->
<script src="assets/js/vendors/jquery-3.2.1.min.js"></script>
<!-- BOOTSTRAP SCRIPTS -->
<script src="assets/js/vendors/bootstrap.bundle.min.js"></script>
<!-- SPARKLINE -->
<script src="assets/js/vendors/jquery.sparkline.min.js"></script>
<!-- CHART-CIRCLE -->
<script src="assets/js/vendors/circle-progress.min.js"></script>
<!-- RATING STAR -->
<script src="assets/plugins/rating/jquery.rating-stars.js"></script>
<!-- SELECT2 JS -->
<script src="assets/plugins/select2/select2.full.min.js"></script>
<script src="assets/js/select2.js"></script>
<!-- INPUT MASK PLUGIN-->
<script src="assets/plugins/input-mask/jquery.mask.min.js"></script>
<!-- CUSTOM SCROLL BAR JS-->
<script src="assets/plugins/scroll-bar/jquery.mCustomScrollbar.concat.min.js"></script>
<!-- CUSTOM JS-->
<script src="assets/js/custom.js"></script>	
	</body>

	</html>