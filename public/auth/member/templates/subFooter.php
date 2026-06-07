<?php
@session_start();
//include "../../../../app/function.php";
isLoggedInPublic();   
?>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; yozzeemos.com. All Rights Reserved.</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- modal start -->                   
    <div id="ModalFullScreen" class="modal fade" tabindex="-1">                     
      <div class="modal-dialog modal-xl modal-dialog-centered">                       
        <div class="modal-content">                         
          <div class="modal-header">                      
            <h5 class="modal-title"></h5> 
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>                
          </div>                           
          <div class="modal-body"></div>   
          <div class="container show-alert"></div>   
        </div>                     
      </div>                   
    </div>           
    <!-- modal end --> 

    <!-- modal start -->
    <div id="modalAlert" class="modal fade" tabindex="-1">                     
      <div class="modal-dialog modal-md modal-dialog-centered">                       
        <div class="modal-content">                 
          <div class="modal-header">                      
            <h4 class="modal-title">Alert</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>                         
          </div>                             
          <div class="modal-body">
            <div class="show-alert"></div>
          </div>             
        </div>                     
      </div>                   
    </div>
    <!-- modal end -->

    <!-- modal start -->                   
    <div id="ModalPopUp" class="modal fade" tabindex="-1">                     
      <div class="modal-dialog modal-lg">                       
        <div class="modal-content" style="background: <?php echo $stmtBodyAndMetaResult["modal_content_background_color"]; ?>">                       
          <div class="modal-header" style="background: <?php echo $stmtBodyAndMetaResult["modal_header_background_color"] . "; color:" . $stmtBodyAndMetaResult["modal_color_text_color"]; ?>">                      
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title"></h4>                         
          </div>                           
          <div class="col-md-12 show-alert"></div>   
          <div class="modal-body"></div>                       
        </div>                     
      </div>                   
    </div>           
    <!-- modal end --> 

    <!-- modal start -->
    <div id="ModalTruncate" class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false">                     
    <div class="modal-dialog modal-md">                       
      <div class="modal-content modal-content-md" style="background: <?php echo $stmtBodyAndMetaResult["modal_content_background_color"]; ?>">                                              
        <div class="modal-header" style="background: <?php echo $stmtBodyAndMetaResult["modal_header_background_color"] . "; color:" . $stmtBodyAndMetaResult["modal_header_text_color"]; ?>">                      
          <h4 class="modal-title modal-title-md modal-title-truncate">Need Password For Truncate</h4>                         
        </div>                             
        <div class="modal-body modal-body-md modal-body-truncate">
          <div class="show-alert"></div>
          <form id="formNeedPasswordTruncate">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Truncate For ? *</label>
                  <select class="form-control" name="action">
                    <option></option>
                    <option value="buttonTruncateMasterItem">Truncate Master Item</option>
                    <option value="buttonTruncateGiftIn">Truncate Gift In</option>
                    <option value="buttonTruncateGiftOut">Truncate Gift Out</option>
                  </select>                       
                </div>
              </div>
              <div class="col-md-6">
                <div class="fom-group">
                  <label>Password *</label>
                  <input type="password" class="form-control" name="password_confirmation">
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <button type="button" class="btn btn-danger button-form" id="buttonTruncate">Submit</button>                         
                  <button type="button" class="btn btn-danger button-form modal-management buttonCloseTruncate" data-dimdiss="modal">Close</button>
                </div>
              </div>
          </div>
          </form>
        </div>                       
      </div>                     
    </div>                   
    </div>    
    <!-- modal end -->     

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href='<?php echo basedomain . "/public/auth/member/pages.php?page=sign-out&level=" . md5("Member") . "&status=4d3d769b812b6faa6b76e1a8abaece2d&publicStatus=93cba07454f06a4a960172bbd6e2a435"; ?>'>Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>