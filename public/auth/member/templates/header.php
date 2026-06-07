<?php
@session_start(); 
//require "../../../../app/function.php";
isLoggedInPublic(); 

        if ($stmtBodyAndMetaResult["slug"] == "scan-with-scanner" || $stmtBodyAndMetaResult["slug"] == "scan-with-camera" || $stmtBodyAndMetaResult["slug"] == "scan-with-data-and-scanner" || $stmtBodyAndMetaResult["slug"] == "scan-with-data-and-camera") 
        {
                   
?>

                <!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="utf-8">
                    <meta http-equiv="X-UA-Compatible" content="IE=edge">
                    <meta name="viewport" content="width=device-width, initial-scale=1">    
                    <noscript><meta http-equiv="refresh" content="0;URL=<?php echo base_domain; ?>/no-js.html"></noscript>
                    <title><?php echo $stmtBodyAndMetaResult["title"]; ?></title>
                    <link rel="shortcut icon" href="<?php echo baseImagesPublic; ?>/favicon.png">
                    <script type="text/javascript" src="<?php echo baseJsPublic; ?>/jquery-1.11.2.js"></script>
                    <script type="text/javascript" src="<?php echo baseJsPublic; ?>/bootstrap.min.js"></script>
                    <script src="<?php echo baseJsPublic; ?>/datatables.min.js"></script>
                    <script src="<?php echo baseJsPublic; ?>/jquery.dataTables.min.js"></script>
                    <script src="<?php echo baseJsPublic; ?>/dataTables.bootstrap.min.js"></script>
                    <script src="<?php echo baseJsPublic; ?>/dataTables.fixedColumns.min.js"></script>
                    <script src="<?php echo baseJsPublic; ?>/dataTables.fixedHeader.min.js"></script>
                    <script type="text/javascript" src="<?php echo baseJsPublic; ?>/customGlobal.js"></script>
                    <script type="text/javascript" src="<?php echo baseJsPublic; ?>/jquery.cropit.js"></script>
                    <script type="text/javascript" src="<?php echo baseJsPublic; ?>/scriptcam.js"></script>
                    <script type="text/javascript" src="<?php echo baseJsPublic; ?>/swf-object.js"></script>
                    <link rel="stylesheet" href="<?php echo baseCssPublic; ?>/bootstrap.css">
                    <link rel="stylesheet" href="<?php echo baseCssPublic; ?>/datatables.min.css">  
                    <link rel="stylesheet" href="<?php echo baseCssPublic; ?>/dataTables.bootstrap.css">  
                    <link rel="stylesheet" href="<?php echo baseCssPublic; ?>/jquery.dataTables.min.css"> 
                    <link rel="stylesheet" href="<?php echo baseCssPublic; ?>/customGlobal.css">
                </head>

                <body class="no-overflow"> 
                <div class="loading"></div>
                <nav class="navbar navbar-inverse" style="background: <?php echo $stmtBodyAndMetaResult["navigation_background_color"] . "; color:" . $stmtBodyAndMetaResult["navigation_text_color"]; ?>">
                    <div class="container-fluid">
                        <div class="navbar-header">
                          <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbarPublic">
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>                        
                          </button>
                          <div class="navbar-header"><img src="<?php echo baseImagesPublic . "/" . $stmtBodyAndMetaResult["logo_image"]; ?>"></div>
                        </div>

                        <div class="collapse navbar-collapse" id="navbarPublic">
                            <ul class="nav navbar-nav navbar-right">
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
                                <li><a style="background: <?php echo $stmtBodyAndMetaResult["navigation_background_color"] . "; color:" . $stmtBodyAndMetaResult["navigation_text_color"]; ?>" href="pages.php?apps_name=<?php echo $apps_name; ?>&page=<?php echo $slug; ?>&level=<?php echo md5('Member'); ?>&status=<?php echo $status; ?>&public_status=<?php echo $public_status; ?>"><?php echo $label; ?></a></li>  
                            <?php } ?>

                                <li class="dropdown"><a style="background: <?php echo $stmtBodyAndMetaResult["navigation_background_color"] . "; color:" . $stmtBodyAndMetaResult["navigation_text_color"]; ?>" href="#" class="dropdown-toggle" data-toggle="dropdown">Armys <span class="caret"></span></a>
                                    <ul class="dropdown-menu">
                                        <?php
                                            $stmtNavigation = executeQuery("SELECT * FROM pages WHERE apps_name = ? AND for_apps_name = ? AND status = ?", array("armys", "Armys", md5("Active")));
                                            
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
                                                    <li><a style="background: <?php echo $stmtBodyAndMetaResult["navigation_background_color"] . "; color:" . $stmtBodyAndMetaResult["navigation_text_color"]; ?>" href="pages.php?apps_name=<?php echo $apps_name; ?>&page=<?php echo $slug; ?>&level=<?php echo md5('Member'); ?>&status=<?php echo $status; ?>&public_status=<?php echo $public_status; ?>"><?php echo $label; ?></a></li>  

                                            <?php
                                                } 
                                                else 
                                                {
                                            ?>

                                                    <li><a style="background: <?php echo $stmtBodyAndMetaResult["navigation_background_color"] . "; color:" . $stmtBodyAndMetaResult["navigation_text_color"]; ?>" href="pages.php?apps_name=<?php echo $apps_name; ?>&page=<?php echo $slug; ?>&level=<?php echo md5('Member'); ?>&status=<?php echo $status; ?>&public_status=<?php echo $public_status; ?>"><?php echo $label; ?></a></li>  
                                        
                                        <?php
                                                }
                                            } 
                                        ?>                         
                                    </ul>
                                </li> 
                                
                                <li class="dropdown"><a style="background: <?php echo $stmtBodyAndMetaResult["navigation_background_color"] . "; color:" . $stmtBodyAndMetaResult["navigation_text_color"]; ?>" href="#" class="dropdown-toggle" data-toggle="dropdown">Howdy, <?php echo $_SESSION["signIn"]["full_name"]; ?> <span class="caret"></span></a>
                                    <ul class="dropdown-menu">
                                        <?php
                                            $stmtNavigation = executeQuery("SELECT * FROM pages WHERE slug LIKE ? OR slug LIKE ? AND status = ? ORDER BY title", array("%sign-out%", "%export%", md5("Active")));

                                            foreach ($stmtNavigation as $keystmtNavigation => $valuestmtNavigation)
                                            {

                                                $apps_name      = $valuestmtNavigation["apps_name"]; 
                                                $label          = $valuestmtNavigation["label"];
                                                $title          = $valuestmtNavigation["title"];
                                                $slug           = $valuestmtNavigation["slug"];
                                                $status         = $valuestmtNavigation["status"];
                                                $public_status  = $valuestmtNavigation["public_status"];

                                        ?>
                                        <li><a style="background: <?php echo $stmtBodyAndMetaResult["navigation_background_color"] . "; color:" . $stmtBodyAndMetaResult["navigation_text_color"]; ?>" href="pages.php?apps_name=<?php echo $apps_name; ?>&page=<?php echo $slug; ?>&level=<?php echo md5('Member'); ?>&status=<?php echo $status; ?>&public_status=<?php echo $public_status; ?>"><?php echo $label; ?></a></li>  
                                        <?php } ?>                      
                                    </ul>
                                </li>    
                            </ul>
                        </div>
                    </div>
                </nav>
<?php
        }
        else 
        {
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title><?php echo $stmtBodyAndMetaResult["title"]; ?></title>
    <link rel="shortcut icon" href="<?php echo baseImagesPublic; ?>/favicon.png">

    <!-- Custom fonts for this template-->
    <link href="<?php echo baseVendorPublic; ?>/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

    <!-- Custom styles bootstrap original for this template by sb admin-->
    <link href="<?php echo baseCssPublic; ?>/bootstrap.css" rel="stylesheet">

    <!-- Plugin for this template-->
    <link href="<?php echo baseVendorPublic; ?>/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

    <!-- Custom styles by yozze for this template-->
    <link href="<?php echo baseCssPublic; ?>/customGlobal.css?ver=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . str_replace("http://serverone", "", baseCssPublic) . "/customGlobal.css"); ?>" rel="stylesheet">


</head>

<body id="page-top">

<?php 
        }
?>