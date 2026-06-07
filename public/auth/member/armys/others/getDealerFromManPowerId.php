<?php
@session_start(); 
require "../../../../../app/function.php";
isLoggedInPublic(); 

  $stmtSelect = executeQuery("SELECT dealerCode FROM master_man_power WHERE yamahaManPowerId = ? AND status = ? LIMIT 1 ", array($_POST["manPowerId"], "Enable"));
  foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) 
  {

  	echo $valuestmtSelect["dealerCode"];

  }
?>