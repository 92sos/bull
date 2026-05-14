<?php
// Initialize the session
session_start();


include_once 'inc/server.php';
include_once 'inc/class.user.php'; 
$user=new User();
if(isset($_GET['q'])) 
{ 
    $user->user_logout();
 header("location:index.php"); 
} 
 
//Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>

<?php

 
 
$sql1="SELECT * FROM general_settings ORDER BY id DESC LIMIT 0,1";
$res1= $db->query($sql1);
$data=$res1->fetch_assoc();
$id=!empty($data['id'])?$data['id']:'';
$sitename=!empty($data['sitename'])?$data['sitename']:'';
$siteurl=!empty($data['siteurl'])?$data['siteurl']:'';
  $subdomain=!empty($data['subdomain'])?$data['subdomain']:'';
$email_from=!empty($data['email_from'])?$data['email_from']:'';
$cur_text=!empty($data['cur_text'])?$data['cur_text']:'';
$cur_sym=!empty($data['cur_sym'])?$data['cur_sym']:'';
$bitcoinwallet=!empty($data['bitcoinwallet'])?$data['bitcoinwallet']:'';
$footermail=!empty($data['footermail'])?$data['footermail']:'';
$headermail=!empty($data['headermail'])?$data['headermail']:'';


?>



<!doctype html>
<html lang="en" dir="ltr">
	<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
		<!-- Meta data -->
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<!--favicon -->
<link rel="icon" href="assets/images/brand/favicon.ico" type="image/x-icon"/>
<link rel="shortcut icon" href="assets/images/brand/favicon.ico" type="image/x-icon"/>
<!-- TITLE -->
<title>Admin Panel – Copy Trading</title>
<!-- DASHBOARD CSS -->
<link href="assets/css/dashboard.css" rel="stylesheet"/>
<link href="assets/css/dashboard-dark.css" rel="stylesheet"/>
<link href="assets/css/style-modes.css" rel="stylesheet"/>
<!-- LEFT-MENU CSS -->
<link href="assets/plugins/sidemenu-toggle/sidemenu-toggle.css" rel="stylesheet">
<!--C3.JS CHARTS PLUGIN -->
<link href="assets/plugins/charts-c3/c3-chart.css" rel="stylesheet"/>
<!-- TABS CSS -->
<link href="assets/plugins/tabs/style-2.css" rel="stylesheet" type="text/css">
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<!-- Switcher CSS -->
<link href="assets/switcher/css/switcher.css" rel="stylesheet">
<link href="assets/switcher/demo.css" rel="stylesheet">	</head>

	<body class="app sidebar-mini">
	
		<!-- Switcher -->
		<div class="switcher-wrapper">
		<div class="demo_changer">
			<div class="demo-icon bg_dark">
				<i class="fa fa-cog fa-spin text_primary"></i>
			</div>
			<div class="form_holder sidebar-right1">
				<div class="row">
					<div class="predefined_styles">
						<div class="skin-theme-switcher">
							
							<div class="swichermainleft">
								<h4>Theme Mode</h4>
								<div class="switch_section">
									<div class="switch-toggle d-flex">
										<span class="mr-auto">Light-Mode</span>
										<div class="onoffswitch2">
											<input class="onoffswitch2-checkbox" id="myonoffswitch9" name="onoffswitch1" type="radio"> 
											<label class="onoffswitch2-label" for="myonoffswitch9"></label>
										</div>
									</div>
									<div class="switch-toggle d-flex">
										<span class="mr-auto">Dark-Mode</span>
										<div class="onoffswitch2">
											<input class="onoffswitch2-checkbox" id="myonoffswitch10" name="onoffswitch1" type="radio"> 
											<label class="onoffswitch2-label" for="myonoffswitch10"></label>
										</div>
									</div>
								</div>
							</div>
							
							
							<div class="clearfix"></div>
							<div class="swichermainleft">
								<h4>Header Styles Mode</h4>
								<div class="switch_section">
									<div class="switch-toggle d-flex">
										<span class="mr-auto">Header Default</span>
										<div class="onoffswitch2">
											<input class="onoffswitch2-checkbox" id="myonoffswitch" name="onoffswitch3" type="radio"> 
											<label class="onoffswitch2-label" for="myonoffswitch"></label>
										</div>
									</div>
									<div class="switch-toggle d-flex">
										<span class="mr-auto">Header Style1</span>
										<div class="onoffswitch2">
											<input class="onoffswitch2-checkbox" id="myonoffswitch1" name="onoffswitch3" type="radio"> 
											<label class="onoffswitch2-label" for="myonoffswitch1"></label>
										</div>
									</div>
									<div class="switch-toggle d-flex">
										<span class="mr-auto">Header Style2</span>
										<div class="onoffswitch2">
											<input class="onoffswitch2-checkbox" id="myonoffswitch2" name="onoffswitch3" type="radio">
											<label class="onoffswitch2-label" for="myonoffswitch2"></label>
										</div>
									</div>
								</div>
							</div>
							<div class="swichermainleft">
								<h4>Left-menu Styles Mode</h4>
								<div class="switch_section">
									<div class="switch-toggle d-flex">
										<span class="mr-auto">Light-LeftMenu</span>
										<div class="onoffswitch2">
											<input class="onoffswitch2-checkbox" id="myonoffswitch5" name="onoffswitch2" type="radio"> 
											<label class="onoffswitch2-label" for="myonoffswitch5"></label>
										</div>
									</div>
									<div class="switch-toggle d-flex">
										<span class="mr-auto">Dark-LeftMenu</span>
										<div class="onoffswitch2">
											<input class="onoffswitch2-checkbox" id="myonoffswitch6" name="onoffswitch2" type="radio"> 
											<label class="onoffswitch2-label" for="myonoffswitch6"></label>
										</div>
									</div>
								</div>
							</div>
							
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Switcher -->
		
		<!-- GLOBAL-LOADER -->
		<div id="global-loader">
			<img src="assets/images/svgs/loader.svg" class="loader-img" alt="Loader">
		</div>
		<div class="page">
			<div class="page-main">
				<!-- HEADER -->
				<div class="header app-header">
					<div class="container-fluid">
						<div class="d-flex">
						   <a class="header-brand" href="index.php">
								<img src="https://cdn3.f-cdn.com/contestentries/1733723/32620615/5e43c833e49c4_thumb900.jpg" class="header-brand-img desktop-logo" alt="Admin logo">
								<img src="https://cdn3.f-cdn.com/contestentries/1733723/32620615/5e43c833e49c4_thumb900.jpg" class="header-brand-img mobile-view-logo" alt="Admin logo">
							</a><!-- LOGO -->
							<a aria-label="Hide Sidebar" class="app-sidebar__toggle " data-toggle="sidebar" href="#"><i class="fa fa-align-right"></i></a>
							<div class="d-flex order-lg-2 ml-auto header-right-icons header-search-icon">
							    <a href="#" data-toggle="search" class="nav-link nav-link-lg d-md-none navsearch"><i class="fa fa-search"></i></a>
								<div class="">
									<form class="form-inline">
										<div class="search-element">
											<input type="HIDDEN" class="form-control header-search" placeholder="Search…" aria-label="Search" tabindex="1">
											<button class="btn btn-primary-color" type="submit"><i class="fa fa-search"></i></button>
										</div>
									</form>
								</div><!-- SEARCH -->
								<div class="dropdown d-md-flex">
									<a class="nav-link icon full-screen-link nav-link-bg" id="fullscreen-button">
										<i class="fa fa-maximize" >FULL SCREEN</i>
									</a>
								</div><!-- FULL-SCREEN -->
								<div class="dropdown d-md-flex notifications">
									<a class="nav-link icon" data-toggle="dropdown">
										<i class="fa fa-bell"></i>
										<span class="pulse bg-warning"></span>
									</a>
									
								</div><!-- NOTIFICATIONS -->
								<div class="dropdown d-md-flex message">
									<a class="nav-link icon text-center" data-toggle="dropdown">
										<i class="fa fa-mail "></i>
										
									</a>
									
								</div><!-- MESSAGE-BOX -->
								<div class="dropdown d-md-flex header-settings">
									<a href="#" class="nav-link " data-toggle="dropdown">
										<span><img src="assets/images/users/male/32.jpg" alt="profile-user" class="avatar brround cover-image mb-0 ml-0"></span>
									</a>
									<div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
										<div class="drop-heading  text-center border-bottom pb-3">
											<h5 class="text-dark mb-1">Admin Control</h5>
											<small class="text-muted">Control Panel</small>
										</div>
										<a class="dropdown-item" href="allusers.php"><i class="mdi mdi-account-outline mr-2"></i> <span>All Users</span></a>
										<a class="dropdown-item" href="kycs.php"><i class="mdi mdi-settings mr-2"></i> <span>All KYC</span></a>
										<a class="dropdown-item" href="depo.php"><i class="fa fa-calendar mr-2"></i> <span>NEW DEPOSIT</span></a>
										<a class="dropdown-item" href="https://$/webmail"><i class="mdi mdi-compass-outline mr-2"></i> <span>Webmail</span></a>
										<a class="dropdown-item" href="logout.php"><i class="mdi  mdi-logout-variant mr-2"></i> <span>Logout</span></a>
									</div>
								</div><!-- SIDE-MENU -->
								<div class="sidebar-link">
									<a href="#" class="nav-link icon" data-toggle="sidebar-right" data-target=".sidebar-right">
										<i class="fa fa-align-right" ></i>
									</a>
								</div><!-- FULL-SCREEN -->
							</div>
						</div>
					</div>
				</div>
<!-- HEADER END -->



































				<!-- Sidebar menu-->
				<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
				<aside class="app-sidebar left-menu2">
					<div class="app-sidebar__user clearfix">
						<div class="dropdown user-pro-body text-center">
							<div class="user-pic">
								<img src="assets/images/users/male/32.jpg" alt="user-img" class="avatar avatar-lg brround">
							</div>
							<div class="user-info">
								<h2>Administrator</h2>
								<span>Control Panel</span>
							</div>
							<div class="sidebar-navs mt-2">
								
							</div>
						</div>
					</div>








					<ul class="side-menu">
						<li class="border-0"><h3>NAVIGATION</h3><li>
						<li >
							<a class="side-menu__item"  href="index.php"><i class="side-menu__icon  fa fa-tv">

							</i><span class="side-menu__label">Dashboard</span></a>
							
						</li>
						<li>
							<a class="side-menu__item" href="allusers.php"><i class="side-menu__icon fa fa-book"></i>
							<span class="side-menu__label">All Registered Users</span></a>
						</li> 

                        <li>
							<a class="side-menu__item" href="profit_top_up.php"><i class="side-menu__icon fa fa-book"></i>
							<span class="side-menu__label">Profit Top UP</span></a>
						</li> 
						
						
						                        <li>
							<a class="side-menu__item" href="instantaddtrade.php"><i class="side-menu__icon fa fa-book"></i>
							<span class="side-menu__label">Trade For Client Here</span></a>
						</li> 



						<li>
							<a class="side-menu__item" href="addchannel.php"><i class="side-menu__icon fa fa-book"></i>
							<span class="side-menu__label">Adding Channels</span></a>
						</li> 



						<li>
							<a class="side-menu__item" href="kycs.php"><i class="side-menu__icon fa fa-book"></i>
							<span class="side-menu__label">All KYCs</span></a>
						</li> 


						<li class="slide">
							<a class="side-menu__item" data-toggle="slide" href=""><i class="side-menu__icon fa fa-pie-chart"></i>
							<span class="side-menu__label">Deposits</span><i class="angle fa fa-angle-right"></i></a>
							<ul class="slide-menu">
								<li>
									<a href="depo.php" class="slide-item">Pending Deposit </a>
								</li>
								<li>
									<a href="depolog.php" class="slide-item"> Deposit Logs</a>
								</li>
								
							
								
							</ul>
						</li>
						
						
						<li class="slide">
							<a class="side-menu__item" data-toggle="slide" href=""><i class="side-menu__icon fa fa-car"></i>
							<span class="side-menu__label">Withdrawal</span><i class="angle fa fa-angle-right"></i></a>
							<ul class="slide-menu">
								<li>
									<a href="with.php" class="slide-item">Pending Withdrawals</a>
								</li>
								<li>
									<a href="withlog.php" class="slide-item"> Withdrawal Log</a>
								</li>
								
							</ul>
						</li>

                        
						<li class="slide">
							<a class="side-menu__item" data-toggle="slide" href=""><i class="side-menu__icon fa fa-tv"></i>
							<span class="side-menu__label">Histories </span><i class="angle fa fa-angle-right"></i></a>
							<ul class="slide-menu">
								<li>
									<a href="copytradinglog.php" class="slide-item">CopyTrading History</a>
								</li>
								

								<li>
									<a href="copytraderschannel.php" class="slide-item">Copy Traders Logs</a>
								</li>
								
							</ul>
						</li>



						



						<li><h3>Other</h3></li>



						
						<li>
							<a class="side-menu__item" href="editwallet.php"><i class="side-menu__icon fa fa-users"></i>
							<span class="side-menu__label">Wallet Address Changes</span></a>
						</li> 


                        <li>
							<a class="side-menu__item" href="loginhistory.php"><i class="side-menu__icon fa fa-book"></i>
							<span class="side-menu__label">Client Login History</span></a>
						</li> 


                            <li>
							<a class="side-menu__item" href="list_copy_traders.php"><i class="side-menu__icon fa fa-book"></i>
							<span class="side-menu__label">Copy Traders</span></a>
						</li> 


						<!-- <li class="slide">
							<a class="side-menu__item" data-toggle="slide" href=""><i class="side-menu__icon fa fa-grid"></i>
							<span class="side-menu__label">Site Changes</span><i class="angle fa fa-angle-right"></i></a>
							<ul class="slide-menu">
								<li>
									<a href="editsite.php" class="slide-item">Edit Site</a>
								</li>
							
								
							</ul>
						</li> -->

						<li class="slide">
							<a class="side-menu__item"  href="logout.php"><i class="side-menu__icon fa fa-grid"></i>
							<span class="side-menu__label">Logout</span></a>
						</li>
					</ul>
				</aside>