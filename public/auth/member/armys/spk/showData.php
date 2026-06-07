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
      <button type="button" id="refreshSpkData" class="btn btn-primary shadow-sm">Reload Page</button>
      <button type="button" data-target="#ModalFullScreen" data-toggle="modal" id="Create" class="Create btn btn-primary shadow-sm">Create Data</button>
    </div>
  </div>

<?php if ($stmt > 0) { ?>  
 
  <!-- hidden
  <button type="button" id="buttonDeleteCheckbox" class="btn btn-custom"><span class="glyphicon glyphicon-remove"></span> Delete check</button>
  -->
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
    $stmtSelect = executeQuery("SELECT id, customerName, manPowerId, dealerName, spreadsheetsTimestamps, customerKtp FROM master_spk WHERE DATE_FORMAT(postingDateTime, '%d/%m/%Y') = ? ORDER BY id DESC", array(date("d/m/Y")));

    foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) 
    {

?>

              <tr>
                <td>
                    <button type="button" dataSend="<?php echo $valuestmtSelect["id"]; ?>" id="View" class="View btn btn-primary btn-sm btn-circle shadow-sm" data-target="#ModalFullScreen" data-toggle="modal"><i class="fas fa-eye fa-sm text-white-50"></i></button>

                    <button type="button" dataSend="<?php echo $valuestmtSelect["id"]; ?>" id="Update" class="Update btn btn-primary btn-sm btn-circle shadow-sm" data-target="#ModalFullScreen" data-toggle="modal"><i class="fas fa-pencil-alt fa-sm text-white-50"></i></button>

                    <button type="button" dataSend="<?php echo $valuestmtSelect["id"]; ?>" id="Print" class="Print btn btn-primary btn-sm btn-circle shadow-sm">
                      <a href="<?php echo base_domain . "/public/auth/member/armys/others/print.php?spreadsheetsTimestamps=".$valuestmtSelect["spreadsheetsTimestamps"]. "&customerKtp=" . $valuestmtSelect["customerKtp"] . "&level=" . md5("Member") . "&status=4d3d769b812b6faa6b76e1a8abaece2d&public_status=93cba07454f06a4a960172bbd6e2a435"; ?>" target="_blank">
                      <i class="fas fa-print fa-sm text-white-50"></i></a></button>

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