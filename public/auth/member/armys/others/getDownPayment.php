<?php
@session_start(); 
require "../../../../../app/function.php";
isLoggedInPublic(); 

  $stmtSelect = executeQuery("SELECT downPayment FROM master_price_list WHERE modelName = ? GROUP BY downPayment ORDER BY downPayment ASC", array($_POST["modelName"]));
  foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) 
  {

    echo '<option value="' . $valuestmtSelect['downPayment'] . '" >' . $valuestmtSelect['downPayment'] . '</option>';

  }
        

?>