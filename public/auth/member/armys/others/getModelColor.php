<?php
@session_start(); 
require "../../../../../app/function.php";
isLoggedInPublic(); 

  $stmtSelect = executeQuery("SELECT modelColorName FROM master_model WHERE modelName = ? AND status = ?", array($_POST["modelName"], "Enable"));
  foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) 
  {
?>

    <option value="<?php echo strtoupper($valuestmtSelect['modelColorName']); ?>"><?php echo strtoupper($valuestmtSelect['modelColorName']); ?></option>

<?php
  }
?>