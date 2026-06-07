<?php
@session_start(); 
require "../../../../../app/function.php";
isLoggedInPublic(); 

  $stmtSelect = executeQuery("SELECT installmentPayment FROM master_price_list WHERE modelName = ? AND downPayment = ? AND tenor = ? ", array($_POST["modelName"], $_POST["downPayment"], $_POST["tenor"]));
  foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) 
  {

    echo $valuestmtSelect['installmentPayment'];

  }
        

?>