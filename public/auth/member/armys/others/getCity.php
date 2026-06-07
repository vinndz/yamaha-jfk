<?php
@session_start(); 
require "../../../../../app/function.php";
isLoggedInPublic(); 

   $stmtSelect = executeQuery("SELECT city_name, city_code FROM global_city WHERE province_name = ? GROUP BY city_name", array($_POST["province_name"]));
   foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) 
   {
?>
           <option value="<?php echo strtoupper($valuestmtSelect['city_code']); ?>" ><?php echo strtoupper($valuestmtSelect['city_name']); ?></option>
<?php
   }
?>
