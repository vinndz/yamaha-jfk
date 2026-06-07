<?php
@session_start(); 
require "../../../../../app/function.php";
isLoggedInPublic(); 
  
  if (isset($_POST["arrayParse"]) && !empty(AntiSqlInjection($_POST["arrayParse"])) || isset($_POST["arrayParse"]) && AntiSqlInjection($_POST["arrayParse"]) !== "") 
  {
    //echo $_POST["arrayParse"];
    /*
    echo "2 array data into key and val array<br/>";
    $key = ["t1","t2","t3","t4"];
    $val = ["a","b","c","d"];
    $array = array_combine($key, $val);
    print_r($array);
    */

    // echo "2 string data into key and val array<br/>";
    // oldPerfect $string_key = "customerName|ktpNo|customerStatus|prospectDate|dataType|prospectType|walkInfo|statusAddress|eventType|companyName|pointCode|pointName|interestMotorType|interestMotorColor|previousMotorBrand|previousMotorType|gender|occupation|education|province|city|district|subDistrict|address|mobilePhone|email|expendingRange|birthday|age|followUpTimes|assignUpdateDatetime|reminderFollowUpDate|salesMan|importFlag|comment|";

    $string_key = "customerName|ktpNo|customerStatus|prospectDate|dataType|prospectType|subProspectType|pointCode|pointName|interestMotorType|interestMotorColor|previousMotorBrand|previousMotorType|gender|occupation|education|province|city|district|subDistrict|address|mobilePhone|email|expendingRange|birthday|age|followUpTimes|assignUpdateDatetime|reminderFollowUpDate|salesMan|importFlag|comment|";


    $string_key = explode("|", $string_key);
    $string_val = explode("|", $_POST["arrayParse"]);

    if (count($string_key) == count($string_val)) 
    {

      $string_array = array_combine($string_key, $string_val);
      
      //$string_array_filter = array_filter($string_array); //remove array key and array val if array val is empty
          
      //unset($string_array_filter["spreadsheetsTimestamps"], $string_array_filter["formType"]);

      //$getDealerName = executeQuery("SELECT dealerCode, employeeName FROM master_man_power WHERE yamahaManPowerId = ? AND status = ? LIMIT 1 ", array($string_array_filter["manPowerId"], "Enable"));
      //foreach ($getDealerName as $keysgetDealerName => $valuegetDealerName) {}

      //$string_array_filter["dealerName"]    = $valuegetDealerName["dealerCode"];
      //$string_array_filter["manPowerName"]  = $valuegetDealerName["employeeName"];

      //$string_array_filter["leasingName"]    = "ADIRA";

      array_pop($string_array);

      print_r($string_array);

      //echo json_encode($string_array_filter);

    }
    else
    {

      //echo count($string_key) . "<br/>";
      //echo count($string_val) . "<br/>";
      echo "Wrong array parse.";

    }
  
  }
  else
  {

    echo "No data parsed.";

  }
?>
