<?php
@session_start(); 
require "../../../../../app/function.php";
isLoggedInPublic(); 

   $stmtSelect = executeQuery("SELECT leasingName FROM master_leasing WHERE dealerName = ? GROUP BY leasingName", array($_POST["dealerName"]));
   foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) 
   {
?>
           <option value="<?php echo strtoupper($valuestmtSelect['leasingName']); ?>" ><?php echo strtoupper($valuestmtSelect['leasingName']); ?></option>
<?php
   }
?>
