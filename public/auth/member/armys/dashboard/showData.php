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
    <button type="button" id="refreshDashboardReport" class="btn btn-primary shadow-sm">Reload Page</button>
  </div>
</div>

<div class="row">
  <div class="col-md-12 mb-4">
    <div class="whoami_generateWrap d-sm-flex justify-content-end">
      <!--
      <a href="<?php //echo basedomain . "/public/auth/member/armys/dashboard/action.php?forAction=actionForExportRawDataDaily&exportFor=dpack" ?>" target="_blank" class="btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Dpack (Daily)</a>
      <a href="<?php //echo basedomain . "/public/auth/member/armys/dashboard/action.php?forAction=actionForExportRawDataAll&exportFor=dpack" ?>" target="_blank" class="btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Dpack</a>
      -->
      <a href="<?php echo basedomain . "/public/auth/member/armys/dashboard/action.php?forAction=actionForExportRawDataDaily&exportType=ExportRawData" ?>" target="_blank" class="btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Export (Daily)</a>
      <a href="<?php echo basedomain . "/public/auth/member/armys/dashboard/action.php?forAction=actionForExportRawDataAll&exportType=ExportRawData" ?>" target="_blank" class="btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Export</a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12 mb-4">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary" style="margin-top:10px !important;">Copy to chat</h6> <button type="button" style="margin-top: -30px;" class="btn btn-md btn-primary btn-copy float-right">Copy</button>
        </div>
        <div class="card-body">
          <code id="copyToChat">
         <p>All</p>
          <p>
            Total SPK: 
            <?php 
              $Query = executeRowCount("SELECT id FROM master_spk", array()); 
              if ($Query > 1)
              {
                echo $Query;
              }
              else
              {
                echo "No data for all today";
              }
            ?>
          </p>
          <p>
            SPK Type <br/>
            <?php
              $Query = executeQuery("SELECT spkType, count(spkType) AS countSpkType FROM master_spk GROUP BY spkType", array());                      
              
                foreach ($Query as $key => $value) 
                { 
                  echo "- " . $value["spkType"] . ' => ' . $value["countSpkType"] . "<br/>";
                }
                            

            ?>
          </p>       
          <p>
            Purchace Method: <br/>
            <?php
              $Query = executeQuery("SELECT purchaseMethod, count(purchaseMethod) AS countPurchaseMethod FROM master_spk GROUP BY purchaseMethod", array());                      
              
                foreach ($Query as $key => $value) 
                { 
                  echo "- " . $value["purchaseMethod"] . ' => ' . $value["countPurchaseMethod"] . "<br/>";
                }
                            

            ?>
          </p>
          <p>
            Leasing: <br/>
            <?php

              $Query = executeQuery("SELECT leasingName, count(master_spk.leasingName) AS countLeasingName FROM master_spk WHERE leasingName != ? GROUP BY leasingName", array(""));
              foreach ($Query as $key => $value) 
              { 

                echo "- " . $value["leasingName"] . ' => ' . $value["countLeasingName"] . "<br/>";

              }

            ?>
          </p>
          <p>
            Motorcycle: <br/>
            <?php
              $Query = executeQuery("SELECT modelName, count(modelName) AS countModelName  FROM master_spk GROUP BY modelName", array());

                foreach ($Query as $key => $value)
                {
                  echo "- " . $value["modelName"] . ' => ' . $value["countModelName"] . "<br/>";
                }

            ?>
          </p>

          <p>
            Dealer: <br/>
            <?php
              $Query = executeQuery("SELECT master_dealer.dealerGroupName AS dealerGroupName, 
                                      count(master_dealer.dealerGroupName) AS countdealerGroupName
                                      FROM master_dealer
                                    INNER JOIN master_spk ON master_spk.dealerCode = master_dealer.dealerCode 
                                    GROUP BY master_dealer.dealerGroupName
                                    ", array());

                foreach ($Query as $key => $value) 
                {
                  echo "- " . $value["dealerGroupName"] . ' => ' . $value["countdealerGroupName"] . "<br/>";
                }

            ?>
          </p>

          <p>
            Customer Available: <br/>
            <?php
              $Query = executeQuery("SELECT customerAvailable, count(customerAvailable) AS countCustomerAvailable FROM master_spk GROUP BY customerAvailable", array());                      
              
                foreach ($Query as $key => $value) 
                { 
                  echo "- " . $value["customerAvailable"] . ' => ' . $value["countCustomerAvailable"] . "<br/>";
                }

            ?> 
          </p>

          <br/>
          <br/>
          /*******************************************/
          <br/>
          <br/>
          <br/>
          <br/>
          <p>Today</p>
          <p>
            Total SPK: 
            <?php 
              $Query = executeRowCount("SELECT id FROM master_spk WHERE DATE_FORMAT(postingDateTime, '%d/%m/%Y') = ?", array(date("d/m/Y"))); 
                echo $Query;
            ?>
          </p>
          <p>
            SPK Type <br/>
            <?php
              $Query = executeQuery("SELECT spkType, count(spkType) AS countSpkType FROM master_spk WHERE DATE_FORMAT(postingDateTime, '%d/%m/%Y') = ? GROUP BY spkType", array(date("d/m/Y")));                      
                foreach ($Query as $key => $value) 
                { 
                  echo "- " . $value["spkType"] . ' => ' . $value["countSpkType"] . "<br/>";
                }
                            

            ?>
          </p>
          <p>
            Purchace Method: <br/>
            <?php
              $Query = executeQuery("SELECT purchaseMethod, count(purchaseMethod) AS countPurchaseMethod FROM master_spk WHERE DATE_FORMAT(postingDateTime, '%d/%m/%Y') = ? GROUP BY purchaseMethod", array(date("d/m/Y")));                      
              
                foreach ($Query as $key => $value) 
                { 
                  echo "- " . $value["purchaseMethod"] . ' => ' . $value["countPurchaseMethod"] . "<br/>";
                }
                            
            ?>
          </p>
          <p>
            Leasing: <br/>
            <?php

              $Query = executeQuery("SELECT leasingName, count(master_spk.leasingName) AS countLeasingName FROM master_spk WHERE leasingName != ? AND  DATE_FORMAT(postingDateTime, '%d/%m/%Y') = ? GROUP BY leasingName", array("", date("d/m/Y")));
                foreach ($Query as $key => $value) 
                { 

                  echo "- " . $value["leasingName"] . ' => ' . $value["countLeasingName"] . "<br/>";

                }

            ?>
          </p>
          <p>
            Motorcycle: <br/>
            <?php
              $Query = executeQuery("SELECT modelName, count(modelName) AS countModelName  FROM master_spk WHERE DATE_FORMAT(postingDateTime, '%d/%m/%Y') = ? GROUP BY modelName", array(date("d/m/Y")));

                foreach ($Query as $key => $value)
                {
                  echo "- " . $value["modelName"] . ' => ' . $value["countModelName"] . "<br/>";
                }

            ?>
          </p>

          <p>
            Dealer: <br/>
            <?php
              $Query = executeQuery("SELECT master_dealer.dealerGroupName AS dealerGroupName, 
                                      count(master_dealer.dealerGroupName) AS countdealerGroupName
                                      FROM master_dealer
                                    INNER JOIN master_spk ON master_spk.dealerCode = master_dealer.dealerCode 
                                    WHERE DATE_FORMAT(master_spk.postingDateTime, '%d/%m/%Y') = ? 
                                    GROUP BY master_dealer.dealerGroupName
                                    ", array(date("d/m/Y")));

                foreach ($Query as $key => $value) 
                {
                  echo "- " . $value["dealerGroupName"] . ' => ' . $value["countdealerGroupName"] . "<br/>";
                }
                


            ?>
          </p>
          
          <p>
            Customer Available: <br/>
            <?php
              $Query = executeQuery("SELECT customerAvailable, count(customerAvailable) AS countCustomerAvailable FROM master_spk WHERE DATE_FORMAT(postingDateTime, '%d/%m/%Y') = ? GROUP BY customerAvailable", array(date("d/m/Y")));                      
              
                foreach ($Query as $key => $value) 
                { 
                  echo "- " . $value["customerAvailable"] . ' => ' . $value["countCustomerAvailable"] . "<br/>";
                }

            ?> 
          </p>

          </code>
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

