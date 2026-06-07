<?php
@session_start(); 
require "../../../../../app/function.php";
isLoggedInPublic(); 

  $stmtSelect = executeQuery("SELECT tenor FROM master_price_list WHERE modelName = ? AND downPayment = ? GROUP BY tenor ", array($_POST["modelName"], $_POST["downPayment"]));
  foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) 
  {

    echo '<option value="' . $valuestmtSelect['tenor'] . '" >' . $valuestmtSelect['tenor'] . '</option>';

  }
        

?>