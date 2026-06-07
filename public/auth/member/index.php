<?php
@session_start();
require "../../../app/function.php";
isLoggedInPublic();  
header("location:pages.php?page=dashboard&level=" . md5("Member") . "&status=4d3d769b812b6faa6b76e1a8abaece2d&public_status=93cba07454f06a4a960172bbd6e2a435");	
?>