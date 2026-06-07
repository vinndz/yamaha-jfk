<?php
session_start();
require "../../../app/function.php";
isLoggedInPublic();

                        $apps_name      = $_GET["apps_name"];
                        $page           = $_GET["page"];
                        $level          = $_GET["level"];
                        $slug           = $_GET["slug"];
                        $status         = $_GET["status"]; 
                        $public_status  = $_GET["public_status"]; 

                        //permissionAccess();

                            if (!$page || !$level || !$status) 
                            {
                                DirectToDontChangesAnyVariable("Member");
                                exit();
                            } 
                            elseif ($page == "sign-out" && $level == md5("Member")) 
                            {
                                SessionDestroyPublic();
                            } 
                            else 
                            {

                                $stmtBodyAndMeta = $handler->prepare("SELECT * FROM pages WHERE slug = ? AND status = ? LIMIT 1");
                                $stmtBodyAndMeta->execute(array($page, md5("Active")));
                                $stmtBodyAndMetaResult = $stmtBodyAndMeta->fetch(PDO::FETCH_ASSOC);

                                    if (!$stmtBodyAndMetaResult || $_GET["level"] !== md5("Member") || $_GET["status"] !== md5("Active")) 
                                    {

                                        DirectTo404("Member");
                                        exit();

                                    } 
                                    else 
                                    {

                                        if ($page == "scan-with-scanner" || $page == "scan-with-camera" || $page == "scan-with-data-and-scanner" || $page == "scan-with-data-and-camera") 
                                        {
                                            require "templates/header.php";
                                            echo $stmtBodyAndMetaResult["content"];
                                            exit();
                                        } 
                                        else 
                                        {
                                            require "templates/header.php";
                                            require "templates/subHeader.php";
                                            echo $stmtBodyAndMetaResult["content"];
                                            require "templates/subFooter.php";
                                            require "templates/footer.php";
                                            exit(); 
                                        }

                                    }
                            }
?>