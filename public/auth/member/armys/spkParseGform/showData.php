<?php
@session_start(); 
require "../../../../../app/function.php";
isLoggedInPublic();
$fullNameSession = $_SESSION["signIn"]["full_name"];
  if ($fullNameSession == "yozzeemos") 
  {
    $stmt = executeRowCount("SELECT * FROM master_spk ORDER BY id DESC", array());
?>
  <div class="row">
    <div class="col-md-12 mb-4">
      <button type="button" id="refreshSpkParseGformData" class="btn btn-primary shadow-sm">Reload Page</button>
    </div>
  </div>

  <div class="row justify-content-center align-items-center">

    <div class="col-md-5 mb-4">
      <div class="form-group"> 
        <?php echo addUpdateFormWithLabel("Paste Array Data", "textarea", "style='height:400px;'" , "parseArrayPaste", "", "parseArrayPaste", "", "Paste your row data in here."); ?>
      </div>
    </div>

    <div class="col-md-2 mb-4">
      <div class="form-group text-center">

        <button type="button" id="buttonArrayParseGform" class="btn btn-sm btn-primary shadow-sm"><i class="fas fa-arrow-right fa-sm text-white-50"></i> Array Parse</button>
        
        <br/><br/><br/>
        <hr class="sidebar-divider">
        <br/><br/>

        <button type="button" id="resetSpkParse" class="btn btn-sm btn-danger shadow-sm"><i class="fas fa-exclamation-triangle fa-sm text-white-50"></i> Reset Parse</button>

      </div>
    </div>

    <div class="col-md-5 mb-4">
      <div class="form-group">
        <?php echo addUpdateFormWithLabel("Result of Array Parse", "textarea", "style='height:400px;'", "parseArrayResult", "", "parseArrayResult", "", "Your result Array Parse in here.");
              echo addUpdateFormWithoutLabel("hidden", "", "", "parseArrayResultHide", "", ""); ?>
      </div>
    </div>

  </div>

  <div class="row">

    <div class="col-md-2 mb-4">
      
      <?php echo addUpdateFormWithoutLabel("hidden", "", "", "dataFromMenu", "ARRAY PARSE GFORM", ""); ?>
      <div class="form-group">
        <?php echo addUpdateFormWithLabel("Booth Type *", "select", "", "", "form-control", "boothType", "", ""); ?>
          <option disabled selected></option>
          <option selected value="MAIN BOOTH">MAIN BOOTH</option>
        </select>
      </div>
      
      <div class="form-group">
        <?php echo addUpdateFormWithLabel("SPK Type *", "select", "", "", "form-control", "spkType", "", ""); ?>
        <option disabled selected></option>
        <option selected value="REGULAR">REGULAR</option>
        <option value="TRADE IN">TRADE IN</option>
        <option value="FLEET">FLEET</option>
        </select>
      </div>
      <?php echo addUpdateFormWithLabel("Man Power Id *",  "text", "", "", "form-control", "manPowerId", "", ""); ?>
    
    </div>

    <div class="col-md-2 mb-4">
      
      <?php 
        echo addUpdateFormWithLabel("Man Power Name *",  "text", "readonly", "", "form-control", "manPowerName", "", "");
        echo addUpdateFormWithLabel("Dealer Code *",  "text", "readonly ", "", "form-control", "dealerCode", "", ""); 
        echo addUpdateFormWithLabel("Dealer Name *",  "text", "readonly ", "", "form-control", "dealerName", "", ""); 
      ?>
    
    </div>

    <div class="col-md-2 mb-4">
    
      <div class="form-group">
          <?php echo addUpdateFormWithLabel("Model Name", "select", "",  "", "form-control", "modelName", "", ""); ?>
          <option disabled selected class="modelNameDisabled"></option>
          <?php
            $stmtSelect = executeQuery("SELECT modelName FROM master_model GROUP BY modelName", array());
            foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {
            ?>
              <option value="<?php echo strtoupper($valuestmtSelect["modelName"]); ?>" <?php if ($modelName == strtoupper($valuestmtSelect["modelName"])) { ?> selected <?php } ?>><?php echo strtoupper($valuestmtSelect["modelName"]); ?></option>
          <?php  
            }
          ?>
          </select>
      </div>

      <div class="form-group">
        <?php echo addUpdateFormWithLabel("Model Color Name", "select", "", "", "form-control", "modelColor", "", ""); ?>
        <option disabled selected class="modelColorNameDisabled"></option>
        </select>
      </div>

      <div class="form-group">
        <?php echo addUpdateFormWithLabel("Customer Available *", "select", "", "", "form-control", "customerAvailable", "", ""); ?>
          <option disabled selected class="customerAvailableDisabled"></option>
          <option value="Yes">Yes</option>
          <option value="No">No</option>
        </select>
      </div> 
    
    </div>

    <div class="col-md-2 mb-4">
      <div class="form-group">
        <?php echo addUpdateFormWithLabel("Customer Province", "select", "",  "", "form-control", "customerProvince", "", ""); ?>
          <option disabled selected class="customerProvinceDisabled"></option>
          <?php
            $stmtSelect = executeQuery("SELECT province_name FROM global_city WHERE country_code = 'ID' AND status = 'Enable' GROUP BY province_name", array());
            foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {
          ?>
              <option value="<?php echo strtoupper($valuestmtSelect["province_name"]); ?>" <?php if ($customerProvince == strtoupper($valuestmtSelect["province_name"])) { ?> selected <?php } ?>><?php echo strtoupper($valuestmtSelect["province_name"]); ?></option>
            <?php
            }
          ?>
          </select>
      </div>

      <div class="form-group">
        <?php echo addUpdateFormWithLabel("Customer City", "select", "", "", "form-control", "customerCity", "", ""); ?>
        <option disabled selected class="customerCityDisabled"></option>
        </select>
      </div>

      <div class="form-group">
        <?php echo addUpdateFormWithLabel("Customer District", "select", "", "", "form-control", "customerDistrict", "", ""); ?>
        <option disabled selected class="customerDistrictDisabled"></option>
        </select>
      </div>
    </div>

    <div class="col-md-2 mb-4">

      <div class="form-group">
        <?php echo addUpdateFormWithLabel("Purchase Method *", "select", "", "", "form-control", "purchaseMethod", "", ""); ?>
        <option disabled selected class="purchaseMethodDisabled"></option>
        <option value="CASH">CASH</option>
        <option value="CREDIT">CREDIT</option>
        </select>
      </div>

      <div class="form-group">
        <?php echo addUpdateFormWithLabel("Leasing Name", "select", "",  "", "form-control", "leasingName", "", ""); ?>
        <option disabled selected class="leasingNameDisabled"></option>
        <?php
          $stmtSelect = executeQuery("SELECT leasingName FROM master_leasing GROUP BY leasingName", array());
          foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {
          ?>
            <option value="<?php echo strtoupper($valuestmtSelect["leasingName"]); ?>" <?php if ($modelName == strtoupper($valuestmtSelect["leasingName"])) { ?> selected <?php } ?>><?php echo strtoupper($valuestmtSelect["leasingName"]); ?></option>
        <?php  
          }
        ?>
        </select>
      </div>  

      <?php echo addUpdateFormWithLabel("Down Payment *", "text", "", "", "form-control", "downPayment", "", ""); ?>
    
    </div>

    <div class="col-md-2 mb-4">
      
      <?php 
        echo addUpdateFormWithLabel("Tenor *", "text", "", "", "form-control", "tenor", "", "");
        echo addUpdateFormWithLabel("Installment Payment *", "text", "", "", "form-control", "installmentPayment", "", "");
      ?>

      <div class="form-group">
        <?php echo addUpdateFormWithoutLabel("hidden", "", "", "action", "actionCreateSpk", ""); ?>
        <button type="button" class="btn btn-primary buttonSubmitSpk float-right btn-block" style="margin-top:27px !important;" data-target="#modalAlert" data-toggle="modal" buttonAlias="buttonSubmitSpk">Submit</button>
      </div>

    </div>

  </div>

<?php if ($stmt > 0) { ?>  
  
  <div class="card shadow mb-4">
      <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">DataTables</h6>
      </div>
      <div class="card-body">
          <div class="table-responsive">
            <form id="formSpkDeleteCheckbox">
            <input type="hidden" name="action" value="deleteSpk" hidden>    
            <table class="table table-bordered table-hover dataTables" width="100%" cellspacing="0">
              <thead>
              <tr>
                <th>Action</th> 
                <th>Customer Name</th>
                <th>Man Power Id</th>
                <th>Dealer Name</th>
              </tr>
              </thead>
              </tbody>

<?php 
    $stmtSelect = executeQuery("SELECT id, spkNo, customerMobilePhone, customerName, manPowerId, dealerName, spreadsheetsTimestamps, customerKtp FROM master_spk WHERE DATE_FORMAT(postingDateTime, '%d/%m/%Y') = ? ORDER BY id DESC", array(date("d/m/Y")));

    foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) 
    {
      $customerMobilePhone  = substr($valuestmtSelect["customerMobilePhone"], 1);
      $customerMobilePhone  = "62".$customerMobilePhone;
      $customerName         = $valuestmtSelect["customerName"];
      $spkNo                = $valuestmtSelect["spkNo"];
      $string = "https://wa.me/{$customerMobilePhone}?text=Hi, {$customerName}. \n Ini bukti pembelian Sepeda Motor Yamaha kamu di Jakarta Fair 2023. \n No Spk: {$spkNo}. \n\n\n Terima kasih telah menjadi pelanggan setia Yamaha. Salam semakin Di Depan.";
?>

<tr>
                <td>
                    <button type="button" dataSend="<?php echo $valuestmtSelect["id"]; ?>" id="View" class="View btn btn-primary btn-sm btn-circle shadow-sm" data-target="#ModalFullScreen" data-toggle="modal"><i class="fas fa-eye fa-sm text-white-50"></i></button>                    
                    <button type="button" dataSend="<?php echo $valuestmtSelect["id"]; ?>" id="Update" class="Update btn btn-primary btn-sm btn-circle shadow-sm" data-target="#ModalFullScreen" data-toggle="modal"><i class="fas fa-pencil-alt fa-sm text-white-50"></i></button>
                    <button type="button" dataSend="<?php echo $valuestmtSelect["id"]; ?>" id="Delete" dataAction="actionDelete" class="Delete btn btn-primary btn-sm btn-circle shadow-sm" data-target="#modalAlert" data-toggle="modal"><i class="fas fa-trash fa-sm text-white-50"></i></button>


                    <a class="Print btn btn-primary btn-sm btn-circle shadow-sm" dataSend="<?php echo $valuestmtSelect["id"]; ?>" id="Print" href="<?php echo base_domain . "/public/auth/member/armys/others/print.php?dateTime=".$valuestmtSelect["spkNo"]."&manPowerId=".$valuestmtSelect["manPowerId"]."&customerKtp=".$valuestmtSelect["customerKtp"]."&level=" . md5("Member") . "&status=4d3d769b812b6faa6b76e1a8abaece2d&public_status=93cba07454f06a4a960172bbd6e2a435"; ?>" target="_blank">
                      <i class="fas fa-print fa-sm text-white-50"></i>
                    </a>
                    <a class="btn btn-primary btn-sm btn-circle shadow-sm" href="<?php echo "../../assets/docs/pdf/" . $valuestmtSelect["spkNo"] . "." . $valuestmtSelect["customerKtp"] . "." . $valuestmtSelect["manPowerId"] . ".pdf"; ?>" download><i class="fas fa-fw fa-paperclip text-white-50"></i></a>
                    <a class="btn btn-primary btn-sm btn-circle shadow-sm" href="<?php echo "../../assets/docs/pdf/" . $valuestmtSelect["spkNo"] . "." . $valuestmtSelect["customerKtp"] . "." . $valuestmtSelect["manPowerId"] . ".pdf"; ?>" target="_blank"><i class="fas fa-fw fa-file-pdf text-white-50" ></i></a>
                    <a class="btn btn-primary btn-sm btn-circle shadow-sm" href="<?php echo urldecode($string); ?>" target="_blank"><i class="fa-fw fab fa-whatsapp fa-sm text-white-50"></i></a>

                    <!-- hidden 
                    <button type="button" dataSend="<?php //echo $valuestmtSelect["id"]; ?>" class="Email btn btn-primary btn-sm btn-circle shadow-sm" data-target="#ModalFullScreen" data-toggle="modal"><i class="fas fa-paper-plane fa-sm text-white-50"></i></button>
                    <button type="button" dataSend="<?php //echo $valuestmtSelect["id"]; ?>" class="Whatsapp btn btn-primary btn-sm btn-circle shadow-sm" data-target="#ModalFullScreen" data-toggle="modal"><i class="fas fa-whatapp fa-sm text-white-50"></i></button>
                    <button type="button" dataSend="<?php //echo $valuestmtSelect["id"]; ?>" class="Sms btn btn-primary btn-sm btn-circle shadow-sm" data-target="#ModalFullScreen" data-toggle="modal"><i class="fas fa-sms fa-sm text-white-50"></i></button>
                    -->
                </td>
                <td><?php echo strtolower($valuestmtSelect["customerName"]); ?></td>
                <td><?php echo strtolower($valuestmtSelect["manPowerId"]); ?></td>
                <td><?php echo strtolower($valuestmtSelect["dealerName"]); ?></td>
              </tr>

<?php 
    }// end foreach
?>
            </tbody>
            </table>
            </form>
          </div>
      </div>
  </div>
  
<?php 
      } 
      else 
      {

        youDontHaveDataNow();

      }
  }
  else
  {
  
  }
?>