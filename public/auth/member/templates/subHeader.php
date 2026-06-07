<?php
@session_start(); 
//include "../../../../app/function.php";
isLoggedInPublic();  
?>

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="whoami_bgDark navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
            	<!-- original
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">SB Admin <sup>2</sup></div>
           	    -->
                <div class="sidebar-brand-icon">
                	<img src="<?php echo baseImagesPublic; ?>/logo-yozzeemos-black.png">
                </div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <div class="nav-link text-center">
                    <i class="fas fa-fw fa-code"></i>
                    <span>WhoAmI</span></div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <li class="nav-item activeYozzee">
	            <?php
	                $stmtNavigation = executeQuery("SELECT * FROM pages WHERE slug LIKE ? OR slug LIKE ? AND type = ? AND status = ?", array("%dashboard%", "%master-spk%", "NAV-HEADER-GENERAL", md5("Active")));

	                foreach ($stmtNavigation as $keystmtNavigation => $valuestmtNavigation)
	                {

	                    $apps_name      = $valuestmtNavigation["apps_name"]; 
	                    $label          = $valuestmtNavigation["label"];
	                    $title          = $valuestmtNavigation["title"];
	                    $slug           = $valuestmtNavigation["slug"];
	                    $status         = $valuestmtNavigation["status"];
	                    $public_status  = $valuestmtNavigation["public_status"];
	            ?>
	                <a class="nav-link" href="pages.php?apps_name=<?php echo $apps_name; ?>&page=<?php echo $slug; ?>&level=<?php echo md5('Member'); ?>&status=<?php echo $status; ?>&public_status=<?php echo $public_status; ?>">
	                    <i class="fas fa-fw fa-chart-line"></i>
	                    <span><?php echo $label; ?></span>
	                </a>
                <?php } ?>
            </li>

            <!-- Heading -->
            <div class="sidebar-heading">
                Point of Sales
            </div>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-file-import"></i>
                    <span>POS</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Main Menu:</h6>
                        <?php
                            $stmtNavigation = executeQuery("SELECT * FROM pages WHERE for_apps_name = ? AND status = ?", array("pos", md5("Active")));
                            
                            foreach ($stmtNavigation as $keystmtNavigation => $valuestmtNavigation)
                            {

                                $apps_name      = $valuestmtNavigation["apps_name"]; 
                                $label          = $valuestmtNavigation["label"];
                                $title          = $valuestmtNavigation["title"];
                                $slug           = $valuestmtNavigation["slug"];
                                $status         = $valuestmtNavigation["status"];
                                $public_status  = $valuestmtNavigation["public_status"];

                                if ($slug == "scan-with-scanner" || $slug == "scan-with-camera" || $slug == "scan-with-data-&-scanner" || $slug == "scan-with-data-&-camera") 
                                {
                        ?>
                        			<a class="collapse-item" href="pages.php?apps_name=<?php echo $apps_name; ?>&page=<?php echo $slug; ?>&level=<?php echo md5('Member'); ?>&status=<?php echo $status; ?>&public_status=<?php echo $public_status; ?>"><?php echo $label; ?></a>

                            <?php
                                } 
                                else 
                                {
                            ?>

                        			<a class="collapse-item" href="pages.php?apps_name=<?php echo $apps_name; ?>&page=<?php echo $slug; ?>&level=<?php echo md5('Member'); ?>&status=<?php echo $status; ?>&public_status=<?php echo $public_status; ?>"><?php echo $label; ?></a>

                        <?php
                                }
                            }
                        ?>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

            <!-- Sidebar Message -->
            <div class="sidebar-card d-none d-lg-flex">
            	<h5 class="text-center">...</h5>
				<p class="text-center">Have a problem in this apps? Contact me!<br/>
				<a href="tel:+628119333228">(+62) 811 9333 228</a><br/><a href="mailto:me@yozzeemos.com" target="_top">me@yozzeemos.com</a></p>
            	<p class="text-center">
            		<a href="#yozzeEmosFacebook"><img src="<?php echo baseImages; ?>/social_facebook.png" class="img-responsive rounded-circle"></a>
					<a href="#yozzeEmosTwitter"><img src="<?php echo baseImages; ?>/social_twitter.png" class="img-responsive rounded-circle"></a>
					<a href="#yozzeEmosYoutube"><img src="<?php echo baseImages; ?>/social_youtube.png" class="img-responsive rounded-circle"></a>
					<a href="#yozzeEmosGooglePlus"><img src="<?php echo baseImages; ?>/social_google+.png" class="img-responsive rounded-circle"></a>
            	</p>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search hidden">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small rounded" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary rounded" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">


                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none hidden">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <!-- Nav Item - Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1 hidden">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                <!-- Counter - Alerts -->
                                <span class="badge badge-danger badge-counter">3+</span>
                            </a>
                            <!-- Dropdown - Alerts -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">
                                    Alerts Center
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-file-alt text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 12, 2019</div>
                                        <span class="font-weight-bold">A new monthly report is ready to download!</span>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-donate text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 7, 2019</div>
                                        $290.29 has been deposited into your account!
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 2, 2019</div>
                                        Spending Alert: We've noticed unusually high spending for your account.
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
                            </div>
                        </li>

                        <!-- Nav Item - Messages -->
                        <li class="nav-item dropdown no-arrow mx-1 hidden">
                            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-envelope fa-fw"></i>
                                <!-- Counter - Messages -->
                                <span class="badge badge-danger badge-counter">7</span>
                            </a>
                            <!-- Dropdown - Messages -->
                            <!-- 
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="messagesDropdown">
                                <h6 class="dropdown-header">
                                    Message Center
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_1.svg"
                                            alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div class="font-weight-bold">
                                        <div class="text-truncate">Hi there! I am wondering if you can help me with a
                                            problem I've been having.</div>
                                        <div class="small text-gray-500">Emily Fowler · 58m</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_2.svg"
                                            alt="...">
                                        <div class="status-indicator"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">I have the photos that you ordered last month, how
                                            would you like them sent to you?</div>
                                        <div class="small text-gray-500">Jae Chun · 1d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_3.svg"
                                            alt="...">
                                        <div class="status-indicator bg-warning"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Last month's report looks great, I am very happy with
                                            the progress so far, keep up the good work!</div>
                                        <div class="small text-gray-500">Morgan Alvarez · 2d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="https://source.unsplash.com/Mv9hjnEUHR4/60x60"
                                            alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Am I a good boy? The reason I ask is because someone
                                            told me that people say this to all dogs, even if they aren't good...</div>
                                        <div class="small text-gray-500">Chicken the Dog · 2w</div>
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Read More Messages</a>
                            </div>
                             -->
                        </li>


                        <div class="topbar-divider d-none d-sm-block" hidden></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Howdy, <?php echo $_SESSION["signIn"]["full_name"]; ?></span>
                                <img class="img-profile" src="<?php echo baseImagesPublic; ?>./logo-yozzeemos-black.png">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item hidden" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item hidden" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Settings
                                </a>
                                <a class="dropdown-item hidden" href="#">
                                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Activity Log
                                </a>
                                <div class="dropdown-divider hidden"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="whoami_headingPages d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?php echo $stmtBodyAndMetaResult["sub_header_title"]; ?></h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm hidden"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div>

                    <div class="row">
                    	<div class="col-md-12" id="dataBodyPages"></div>
                    </div>
                	