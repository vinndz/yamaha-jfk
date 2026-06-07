<?php
@session_start(); 
require "../../../../../app/function.php";
isLoggedInPublic();
$fullNameSession = $_SESSION["signIn"]["full_name"];
  if ($fullNameSession == "yozzeemos") 
  {

    $stmtSelect = executeQuery("SELECT * FROM master_spk WHERE id = ? LIMIT 1", array($_POST["id"]));
          
          foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) 
          {

            $dataFromMenu           = strtoupper($valuestmtSelect["dataFromMenu"]);
            $id                     = strtoupper($valuestmtSelect["id"]);
            $spkNo                  = strtoupper($valuestmtSelect["spkNo"]);
            $customerAvailable      = strtoupper($valuestmtSelect["customerAvailable"]);
            $customerGender         = strtoupper($valuestmtSelect["customerGender"]);
            $customerKtp            = strtoupper($valuestmtSelect["customerKtp"]);
            $customerName           = strtoupper($valuestmtSelect["customerName"]);
            $customerMobilePhone    = strtoupper($valuestmtSelect["customerMobilePhone"]);
            $customerBirthday       = strtoupper($valuestmtSelect["customerBirthday"]);
            $customerProvince       = strtoupper($valuestmtSelect["customerProvince"]);
            $customerCity           = strtoupper($valuestmtSelect["customerCity"]);
            $customerDistrict       = strtoupper($valuestmtSelect["customerDistrict"]);
            $customerSubDistrict    = strtoupper($valuestmtSelect["customerSubDistrict"]);
            $customerDomicile       = strtoupper($valuestmtSelect["customerDomicile"]);
            $customerOccupation     = strtoupper($valuestmtSelect["customerOccupation"]);
            $customerEmail          = strtoupper($valuestmtSelect["customerEmail"]);
            $boothType              = strtoupper($valuestmtSelect["boothType"]);
            $dealerCode             = strtoupper($valuestmtSelect["dealerCode"]);
            $dealerName             = strtoupper($valuestmtSelect["dealerName"]);
            $spkType                = strtoupper($valuestmtSelect["spkType"]);
            $manPowerId             = strtoupper($valuestmtSelect["manPowerId"]);
            $manPowerName           = strtoupper($valuestmtSelect["manPowerName"]);
            $modelName              = strtoupper($valuestmtSelect["modelName"]);
            $modelColor             = strtoupper($valuestmtSelect["modelColor"]);
            $purchaseMethod         = strtoupper($valuestmtSelect["purchaseMethod"]);
            $leasingName            = strtoupper($valuestmtSelect["leasingName"]);
            $downPayment            = strtoupper($valuestmtSelect["downPayment"]);
            $tenor                  = strtoupper($valuestmtSelect["tenor"]);
            $installmentPayment     = strtoupper($valuestmtSelect["installmentPayment"]);
            $spreadsheetsTimestamps = strtoupper($valuestmtSelect["spreadsheetsTimestamps"]);
            $postingName            = strtoupper($valuestmtSelect["postingName"]);
            $postingDateTime        = strtoupper($valuestmtSelect["postingDateTime"]);

          }//$label, $extension, $class, $type, $value
?>
          <?php  if (isset($_POST["button"]) && AntiSqlInjection($_POST["button"]) == "View") { ?>

                  <div class="row">

                    <div class="col-md-3 mb-4">
                      <?php 
                        echo viewFormWithLabel("Data From Menu", "", "form-control", "text", $valuestmtSelect["dataFromMenu"]); 
                        echo viewFormWithLabel("SPK Type", "", "form-control", "text", $valuestmtSelect["spkType"]);
                        echo viewFormWithLabel("Id", "", "form-control", "text", $valuestmtSelect["id"]);
                        echo viewFormWithLabel("Spk No", "", "form-control", "text", $valuestmtSelect["spkNo"]);
                      ?>
                    </div>
                    <div class="col-md-3 mb-4">
                      <?php 
                          echo viewFormWithLabel("Customer Available", "", "form-control", "text", $valuestmtSelect["customerAvailable"]); 
                          echo viewFormWithLabel("Customer Gender", "", "form-control", "text", $valuestmtSelect["customerGender"]); 
                          echo viewFormWithLabel("Customer KTP", "", "form-control", "text", $valuestmtSelect["customerKtp"]); 
                          echo viewFormWithLabel("Customer Email", "", "form-control", "text", $valuestmtSelect["customerEmail"]);
                        ?>
                    </div>

                    <div class="col-md-3 mb-4">
                      <?php 
                          echo viewFormWithLabel("Customer Name", "", "form-control", "text", $valuestmtSelect["customerName"]); 
                          echo viewFormWithLabel("Customer Mobile Phone", "", "form-control", "text", $valuestmtSelect["customerMobilePhone"]); 
                          echo viewFormWithLabel("Customer Birthday", "", "form-control", "text", $valuestmtSelect["customerBirthday"]);
                          echo viewFormWithLabel("Customer Occupation", "", "form-control", "text", $valuestmtSelect["customerOccupation"]);
                      ?>
                    </div>

                    <div class="col-md-3 mb-4">
                      <?php 
                        echo viewFormWithLabel("Customer Province", "", "form-control", "text", $valuestmtSelect["customerProvince"]);
                        echo viewFormWithLabel("Customer City", "", "form-control", "text", $valuestmtSelect["customerCity"]); 
                        echo viewFormWithLabel("Customer District", "", "form-control", "text", $valuestmtSelect["customerDistrict"]);
                        echo viewFormWithLabel("Customer Sub District", "", "form-control", "text", $valuestmtSelect["customerSubDistrict"]);
                      ?>
                    </div>

                  </div>

                  <div class="row">
                    <div class="col-md-12 mb-4">
                        <?php echo viewFormWithLabel("Customer Domicile", "", "form-control", "textarea", $valuestmtSelect["customerDomicile"]); ?>
                    </div>
                  </div>
                
                  <div class="row">
                    <div class="col-md-4 mb-4">
                        <?php 
                          
                          echo viewFormWithLabel("Booth Type", "", "form-control", "text", $valuestmtSelect["boothType"]);
                          echo viewFormWithLabel("Dealer Code", "", "form-control", "text", $valuestmtSelect["dealerCode"]);
                          echo viewFormWithLabel("Dealer Name", "", "form-control", "text", $valuestmtSelect["dealerName"]);
                          echo viewFormWithLabel("Man Power Id", "", "form-control", "text", $valuestmtSelect["manPowerId"]);
                          echo viewFormWithLabel("Man Power Name", "", "form-control", "text", $valuestmtSelect["manPowerName"]);
                        ?>
                    </div>

                    <div class="col-md-4 mb-4">
                        <?php 
                          echo viewFormWithLabel("Model Name", "", "form-control", "text", $valuestmtSelect["modelName"]);
                          echo viewFormWithLabel("Model Color", "", "form-control", "text", $valuestmtSelect["modelColor"]);
                          echo viewFormWithLabel("Purchase Method", "", "form-control", "text", $valuestmtSelect["purchaseMethod"]);
                          echo viewFormWithLabel("Leasing Name", "", "form-control", "text", $valuestmtSelect["leasingName"]);
                          echo viewFormWithLabel("Down Payment", "", "form-control", "text", $valuestmtSelect["downPayment"]);

                        ?> 
                    </div>

                    <div class="col-md-4 mb-4">
                        <?php 
                          echo viewFormWithLabel("Tenor", "", "form-control", "text", $valuestmtSelect["tenor"]); 
                          echo viewFormWithLabel("Installment Payment", "", "form-control", "text", $valuestmtSelect["installmentPayment"]);
                          echo viewFormWithLabel("Spreadsheets Timestamps", "", "form-control", "text", $valuestmtSelect["spreadsheetsTimestamps"]);
                          echo viewFormWithLabel("Posting Name", "", "form-control", "text", $valuestmtSelect["postingName"]);
                          echo viewFormWithLabel("Posting Date Time", "", "form-control", "text", $valuestmtSelect["postingDateTime"]);
                        ?> 
                    </div>
                  </div>

          <?php } elseif (isset($_POST["button"]) && AntiSqlInjection($_POST["button"]) == "Update") { ?>
                      
                      <form id="formCreateSpk">
                      
                        <div class="row">

                          <div class="col-md-3 mb-4">
                            <?php 
                              echo addUpdateFormWithLabel("Data From Menu", "text", "readonly",  "", "form-control", "dataFromMenu", $dataFromMenu, "", ""); 
                              echo addUpdateFormWithLabel("SPK Type", "text", "readonly",  "", "form-control", "spkType", $spkType, "", "");
                              echo addUpdateFormWithLabel("Id", "text", "readonly",  "", "form-control", "", $id, "", "");  
                              echo addUpdateFormWithLabel("Spk No", "text", "readonly",  "", "form-control", "spkNo", $spkNo, "", ""); 
                            ?>
                          </div>

                          <div class="col-md-3 mb-4">
                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Customer Available", "select", "", "", "form-control", "customerAvailable", "", ""); ?>
                                <option disabled selected class="customerAvailableDisabled"></option>
                                <option value="YES" <?php if ($customerAvailable == "YES") { ?> selected <?php } ?> >Yes</option>
                                <option value="NO" <?php if ($customerAvailable == "NO") { ?> selected <?php } ?> >No</option>
                              </select>
                            </div> 

                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Customer Gender", "select",  "", "", "form-control", "customerGender", "", ""); ?>
                                <option disabled selected></option>
                                <option value="LAKI-LAKI" <?php if ($customerGender == "LAKI-LAKI") { ?> selected <?php } ?> >LAKI-LAKI</option>
                                <option value="PEREMPUAN" <?php if ($customerGender == "PEREMPUAN") { ?> selected <?php } ?> >PEREMPUAN</option>
                              </select>
                            </div> 

                            <?php
                                echo addUpdateFormWithLabel("Customer KTP",  "text", "",  "", "form-control", "customerKtp", $customerKtp, "", "");
                                echo addUpdateFormWithLabel("Customer Email", "text", "",  "", "form-control", "customerEmail", $customerEmail, "", "");
                            ?>
                          </div>

                          <div class="col-md-3 mb-4">
                            <?php
                                echo addUpdateFormWithLabel("Customer Name", "text", "",  "", "form-control", "customerName", $customerName, "", "");
                                echo addUpdateFormWithLabel("Customer Mobile Phone", "text", "",  "", "form-control", "customerMobilePhone", $customerMobilePhone, "", ""); 
                                echo addUpdateFormWithLabel("Customer Birthday", "text", "",  "", "form-control", "customerBirthday", $customerBirthday, "", ""); 
                                echo addUpdateFormWithLabel("Customer Occupation", "text", "",  "", "form-control", "customerOccupation", $customerName, "", "");
                            ?>
                          </div>

                          <div class="col-md-3 mb-4">
                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Customer Province", "select", "",  "", "form-control", "customerProvince", "", ""); ?>
                              <option disabled selected></option>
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
                              <?php echo addUpdateFormWithLabel("Customer City", "select", "",  "", "form-control", "customerCity", "", ""); ?>
                              <option disabled selected class="customerCityDisabled"></option>
                              <?php
                                $stmtSelect = executeQuery("SELECT city_name, city_code FROM global_city WHERE province_name = ? AND status = 'Enable' GROUP BY city_name", array($customerProvince));
                                foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {
                              ?>
                                  <option value="<?php echo strtoupper($valuestmtSelect["city_code"]); ?>" <?php if ($customerCity == strtoupper($valuestmtSelect["city_code"])) { ?> selected <?php } ?>><?php echo strtoupper($valuestmtSelect["city_name"]); ?></option>
                                <?php
                                }
                              ?>
                            </select>
                            </div>
                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Customer District", "select", "",  "", "form-control", "customerDistrict", "", ""); ?>
                              <option disabled selected class="customerDistrictDisabled"></option>
                              <?php
                                $stmtSelect = executeQuery("SELECT district_name, district_code FROM global_city WHERE province_name = ? AND city_code = ? AND status = 'Enable' ", array($customerProvince, $customerCity));
                                foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {
                              ?>
                                  <option value="<?php echo strtoupper($valuestmtSelect["district_code"]); ?>" <?php if ($customerDistrict == strtoupper($valuestmtSelect["district_code"])) { ?> selected <?php } ?>><?php echo strtoupper($valuestmtSelect["district_name"]); ?></option>
                                <?php
                                }
                              ?>
                              </select>
                            </div>
                            <?php echo addUpdateFormWithLabel("Customer Sub District", "text", "",  "", "form-control", "customerSubDistrict", $customerSubDistrict, "", ""); ?>
                          </div>

                        </div>

                        <div class="row">

                          <div class="col-md-12 mb-4">
                            <?php echo addUpdateFormWithLabel("Customer Domicile", "textarea", "",  "", "form-control", "customerDomicile", $customerDomicile, "", ""); ?>
                          </div>

                        </div>

                        <div class="row">

                          <div class="col-md-4 mb-4">
                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Booth Type", "select", "",  "", "form-control", "boothType", "", ""); ?>
                                <option disabled selected></option>
                                <option value="MAIN BOOTH" <?php if ($boothType == "MAIN BOOTH") { ?> selected <?php } ?> >MAIN BOOTH</option>
                                <option value="MINI BOOTH 1" <?php if ($boothType == "MINI BOOTH 1") { ?> selected <?php } ?> >MINI BOOTH 1</option>
                                <option value="MINI BOOTH 2" <?php if ($boothType == "MINI BOOTH 2") { ?> selected <?php } ?> >MINI BOOTH 2</option>
                                <option value="MINI BOOTH 3" <?php if ($boothType == "MINI BOOTH 3") { ?> selected <?php } ?> >MINI BOOTH 3</option>
                                <option value="MINI BOOTH 4" <?php if ($boothType == "MINI BOOTH 4") { ?> selected <?php } ?> >MINI BOOTH 4</option>
                                <option value="MINI BOOTH 5" <?php if ($boothType == "MINI BOOTH 5") { ?> selected <?php } ?> >MINI BOOTH 5</option>
                              </select>
                            </div>
                            <?php 
                              echo addUpdateFormWithLabel("Dealer Code", "text", "readonly",  "", "form-control", "dealerName", $dealerCode, "", ""); 
                              echo addUpdateFormWithLabel("Dealer Name", "text", "readonly",  "", "form-control", "dealerName", $dealerName, "", "");
                              echo addUpdateFormWithLabel("Man Power Id", "text", "",  "", "form-control", "manPowerId", $manPowerId, "", "");  
                              echo addUpdateFormWithLabel("Man Power Name", "text", "readonly",  "", "form-control", "manPowerName", $manPowerName, "", ""); 
                            ?>
                          </div>

                          <div class="col-md-4 mb-4">

                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Model Name", "select", "",  "", "form-control", "modelName", "", ""); ?>
                              <option disabled selected></option>
                              <?php
                                $stmtSelect = executeQuery("SELECT * FROM master_model GROUP BY modelName", array());
                                foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {
                                ?>
                                  <option value="<?php echo strtoupper($valuestmtSelect["modelName"]); ?>" <?php if ($modelName == strtoupper($valuestmtSelect["modelName"])) { ?> selected <?php } ?>><?php echo strtoupper($valuestmtSelect["modelName"]); ?></option>
                              <?php  
                                }
                              ?>
                              </select>
                            </div>

                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Model Color", "select", "",  "", "form-control", "modelColor", "", ""); ?>
                              <option disabled selected class="modelColorDisabled"></option>
                              <?php
                                $stmtSelect = executeQuery("SELECT modelColorName FROM master_model WHERE modelName = ? ", array($modelName));
                                foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {
                                ?>
                                  <option value="<?php echo $valuestmtSelect['modelColorName']; ?>" <?php if ($modelColor == $valuestmtSelect["modelColorName"]) { ?> selected="true" selected <?php } ?>><?php echo $valuestmtSelect["modelColorName"]; ?></option>
                              <?php  
                                }
                              ?>
                              </select>  
                            </div>

                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Purchase Method", "select", "",  "", "form-control", "purchaseMethod", "", ""); ?>
                              <option disabled selected></option>
                              <option value="CASH" <?php if ($purchaseMethod == "CASH") { ?> selected <?php } ?> >CASH</option>
                              <option value="CREDIT" <?php if ($purchaseMethod == "CREDIT") { ?> selected <?php } ?> >CREDIT</option>
                              </select>
                            </div>

                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Leasing Name", "select", "",  "", "form-control", "leasingName", "", ""); ?>
                              <option disabled selected></option>
                              <?php
                                $stmtSelect = executeQuery("SELECT leasingName FROM master_leasing", array());
                                foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {
                              ?>
                                  <option value="<?php echo strtoupper($valuestmtSelect["leasingName"]); ?>" <?php if ($leasingName == strtoupper($valuestmtSelect["leasingName"])) { ?> selected <?php } ?>><?php echo strtoupper($valuestmtSelect["leasingName"]); ?></option>
                                <?php
                                }
                              ?>
                              </select>
                            </div>

                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Down Payment", "text", "",  "", "form-control", "downPayment", $downPayment, "", ""); ?>                    
                            </div>

                          </div>
                                
                          <div class="col-md-4 mb-4">
                                
                            <?php 
                              echo addUpdateFormWithLabel("Tenor", "text", "",  "", "form-control", "tenor", $tenor, "", ""); 
                              echo addUpdateFormWithLabel("Installment Payment", "text", "",  "", "form-control", "installmentPayment", $installmentPayment, "", "");
                              echo addUpdateFormWithLabel("Spreadsheets Timestamps", "text", "readonly",  "", "form-control", "spreadsheetsTimestamps", $spreadsheetsTimestamps, "", "");
                              echo addUpdateFormWithLabel("Posting Name", "text", "readonly",  "", "form-control", "postingName", $postingName, "", "");
                              echo addUpdateFormWithLabel("Posting Date Time", "text", "readonly",  "", "form-control", "postingDate", $postingDateTime, "", "");
                              ?>

                              <?php  ?>

                          </div>

                        </div>

                        <div class="row">

                          <div class="col-md-12 mb-4">

                            <div class="form-group">
                              <?php echo addUpdateFormWithoutLabel("hidden", "", "", "action", "actionUpdateSpk", ""); ?>
                              <?php echo addUpdateFormWithoutLabel("hidden", "", "", "id", $id, ""); ?>
                              <button type="button" class="btn btn-primary buttonSubmitSpk" buttonAlias="buttonSubmitSpk">Submit</button>
                            </div>

                          </div>

                        </div>
                        
                      </form>

          <?php } else {  } ?>


<?php
  }
  else
  {

  }
?>