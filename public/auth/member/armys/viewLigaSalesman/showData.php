<?php
@session_start(); 
require "../../../../../app/function.php";
isLoggedInPublic();
$fullNameSession = $_SESSION["signIn"]["full_name"];
?>

<?php
  if ($fullNameSession == "yozzeemos") 
  {
?>

<div class="row">
  <div class="col-md-12 mb-4">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liga Salesman</h6>
        </div>
        <div class="card-body">
              <?php
                $QueryTotal = executeQuery("SELECT SUM(modelPoint) AS modelPoint FROM master_point_calculate WHERE DATE_FORMAT(postingDateTime, '%d/%m/%Y') = ? ORDER BY modelPoint DESC LIMIT 5", array(date("d/m/Y")));
                foreach ($QueryTotal as $keyQueryTotal => $valueQueryTotal) {}
                
              $Query = executeQuery("SELECT 
                                      master_point_calculate.manPowerId,
                                      master_man_power.employeeName,
                                      master_man_power.dealerName, master_man_power.mobilePhone,
                                      SUM(master_point_calculate.modelPoint) AS modelPoint
                                    FROM 
                                      master_point_calculate
                                    LEFT JOIN 
                                      master_man_power ON master_man_power.yamahaManPowerId = master_point_calculate.manPowerId
                                    LEFT JOIN 
                                      master_spk ON master_spk.postingDateTime = master_point_calculate.postingDateTime
                                    WHERE 
                                      DATE_FORMAT(master_point_calculate.postingDateTime, '%d/%m/%Y') = ? AND
                                      master_man_power.salesType = ? AND
                                      master_spk.customerAvailable = ?
                                    GROUP BY
                                      master_point_calculate.manPowerId,
                                      master_man_power.yamahaManPowerId
                                    ORDER BY modelPoint DESC LIMIT 15", array(date("d/m/Y"), "SALES", "YES"));
                foreach ($Query as $key => $value) {
              ?>
                  <div class="justify-content-center">
                    <img width="40px" height="40px" class="img-responsive rounded-circle float-left mr-4" src="<?php echo baseImagesPublic; ?>/avatar.png">
            <h4 class="small font-weight-bold"><?php echo $value["manPowerId"] . " - " . $value["employeeName"] . " - " . $value["dealerName"] . " - " . $value["mobilePhone"]; ?><span class="float-right"><?php echo $value["modelPoint"]; ?></span></h4>
                    <div class="progress mb-4">
                        <div class="progress-bar" role="progressbar" style="width: <?php echo round($value["modelPoint"] / $valueQueryTotal["modelPoint"] * 100,2); ?>%" aria-valuenow="<?php echo round($value["modelPoint"] / $valueQueryTotal["modelPoint"] * 100,2); ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>
              <?php
                }
              ?>
        </div>
    </div>
  </div>
</div>



<?php
  }
  else
  {
  }
?>

