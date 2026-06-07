<?php
@session_start(); 
require "../../../../../app/function.php";
isLoggedInPublic(); 

	 $stmtSelect = executeQuery("SELECT district_name, district_code FROM global_city WHERE city_code = ?", array($_POST["city_name"]));
	 foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) 
   {
?>
			     <option value="<?php echo strtoupper($valuestmtSelect['district_code']); ?>" ><?php echo strtoupper($valuestmtSelect['district_name']); ?></option>
<?php
   }   
?>
