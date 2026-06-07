<?php
  
@session_start(); 
require "../../../../../app/function.php";
isLoggedInPublic(); 

  $stmtSelect = executeQuery("SELECT dealerCode, dealerName, employeeName FROM master_man_power WHERE yamahaManPowerId = ? AND status = ? LIMIT 1 ", array($_POST["manPowerId"], "Enable"));
  foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) { }
      
    $json["dealerCode"] = $valuestmtSelect["dealerCode"];
    $json["dealerName"] = $valuestmtSelect["dealerName"];
    $json["manPowerName"] = $valuestmtSelect["employeeName"];
    echo json_encode($json);


    //print_r($json);  

?>