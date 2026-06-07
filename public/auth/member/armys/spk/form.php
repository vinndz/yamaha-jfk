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

            $id                     = strtoupper($valuestmtSelect["id"]);
            $customerGender         = strtoupper($valuestmtSelect["customerGender"]);
            $customerKtp            = strtoupper($valuestmtSelect["customerKtp"]);
            $customerName           = strtoupper($valuestmtSelect["customerName"]);
            $customerMobilePhone    = strtoupper($valuestmtSelect["customerMobilePhone"]);
            $customerDayOfBirth     = strtoupper($valuestmtSelect["customerDayOfBirth"]);
            $customerMonthOfBirth   = strtoupper($valuestmtSelect["customerMonthOfBirth"]);
            $customerYearOfBirth    = strtoupper($valuestmtSelect["customerYearOfBirth"]);
            $customerProvince       = strtoupper($valuestmtSelect["customerProvince"]);
            $customerCity           = strtoupper($valuestmtSelect["customerCity"]);
            $customerDistrict       = strtoupper($valuestmtSelect["customerDistrict"]);
            $customerSubDistrict    = strtoupper($valuestmtSelect["customerSubDistrict"]);
            $customerDomicile       = strtoupper($valuestmtSelect["customerDomicile"]);
            $customerOccupation     = strtoupper($valuestmtSelect["customerOccupation"]);
            $customerEmail          = strtoupper($valuestmtSelect["customerEmail"]);
            $boothType              = strtoupper($valuestmtSelect["boothType"]);
            $dealerName             = strtoupper($valuestmtSelect["dealerName"]);
            $spkType                = strtoupper($valuestmtSelect["spkType"]);
            $manPowerId             = strtoupper($valuestmtSelect["manPowerId"]);
            $modelName              = strtoupper($valuestmtSelect["modelName"]);
            $modelColor             = strtoupper($valuestmtSelect["modelColor"]);
            $estimationReadyStock   = strtoupper($valuestmtSelect["estimationReadyStock"]);
            $purchaseMethod         = strtoupper($valuestmtSelect["purchaseMethod"]);
            $leasingName            = strtoupper($valuestmtSelect["leasingName"]);
            $downPayment            = strtoupper($valuestmtSelect["downPayment"]);
            $tenor                  = strtoupper($valuestmtSelect["tenor"]);
            $installmentPayment     = strtoupper($valuestmtSelect["installmentPayment"]);
            $dayOfSurvey            = strtoupper($valuestmtSelect["dayOfSurvey"]);
            $monthOfSurvey          = strtoupper($valuestmtSelect["monthOfSurvey"]);
            $yearOfSurvey           = strtoupper($valuestmtSelect["yearOfSurvey"]);
            $hourOfSurvey           = strtoupper($valuestmtSelect["hourOfSurvey"]);
            $minuteOfSurvey         = strtoupper($valuestmtSelect["minuteOfSurvey"]);
            $surveyPhone            = strtoupper($valuestmtSelect["surveyPhone"]);
            $surveyAddress          = strtoupper($valuestmtSelect["surveyAddress"]);
            $postingName            = strtoupper($valuestmtSelect["postingName"]);
            $postingDateTime        = strtoupper($valuestmtSelect["postingDateTime"]);

          }//$label, $extension, $class, $type, $value
?>
          <?php  if (isset($_POST["button"]) && AntiSqlInjection($_POST["button"]) == "View") { ?>

                  <div class="row">
                    <div class="col-md-6 mb-4">
                      <?php echo viewFormWithLabel("Data From Menu", "", "form-control", "text", $valuestmtSelect["dataFromMenu"]); ?>
                    </div>
                    <div class="col-md-6 mb-4">
                      <?php echo viewFormWithLabel("Id", "", "form-control", "text", $valuestmtSelect["id"]); ?>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-3 mb-4">
                        <?php 
                          echo viewFormWithLabel("Form Type", "", "form-control", "text", $valuestmtSelect["formType"]);
                          echo viewFormWithLabel("Customer Gender", "", "form-control", "text", $valuestmtSelect["customerGender"]); 
                          echo viewFormWithLabel("Customer KTP", "", "form-control", "text", $valuestmtSelect["customerKtp"]); ?>
                    </div>

                    <div class="col-md-3 mb-4">
                        <?php                         
                          echo viewFormWithLabel("Customer Name", "", "form-control", "text", $valuestmtSelect["customerName"]); 
                          echo viewFormWithLabel("Customer Mobile Phone", "", "form-control", "text", $valuestmtSelect["customerMobilePhone"]); 
                          echo viewFormWithLabel("Customer Day Of Birth", "", "form-control", "text", $valuestmtSelect["customerDayOfBirth"]); ?>
                    </div>

                    <div class="col-md-3 mb-4">
                        <?php 
                          echo viewFormWithLabel("Customer Month Of Birth", "", "form-control", "text", $valuestmtSelect["customerMonthOfBirth"]);
                          echo viewFormWithLabel("Customer Year Of Birth", "", "form-control", "text", $valuestmtSelect["customerYearOfBirth"]); 
                          echo viewFormWithLabel("Customer Province", "", "form-control", "text", $valuestmtSelect["customerProvince"]); ?>
                    </div>
                    <div class="col-md-3 mb-4">
                        <?php
                          echo viewFormWithLabel("Customer District", "", "form-control", "text", $valuestmtSelect["customerCity"]); 
                          echo viewFormWithLabel("Customer District", "", "form-control", "text", $valuestmtSelect["customerDistrict"]);
                          echo viewFormWithLabel("Customer District", "", "form-control", "text", $valuestmtSelect["customerSubDistrict"]); ?>
                    </div>

                    
                    <div class="col-md-12 mb-4">
                        <?php echo viewFormWithLabel("Customer Domicile", "", "form-control", "textarea", $valuestmtSelect["customerDomicile"]); ?>
                    </div>
                    <!-- hidden
                    <div class="col-md-12">
                        <?php //echo viewFormWithLabel("Customer Occupation", "", "form-control", "text", $valuestmtSelect["customerOccupation"]); ?>
                    </div>
                    -->
                  </div>
                
                  <div class="row">
                    <div class="col-md-6 mb-4">
                        <?php 
                          echo viewFormWithLabel("Customer Email", "", "form-control", "text", $valuestmtSelect["customerEmail"]);
                          echo viewFormWithLabel("Booth Type", "", "form-control", "text", $valuestmtSelect["boothType"]);
                          echo viewFormWithLabel("Dealer Name", "", "form-control", "text", $valuestmtSelect["dealerName"]);
                          echo viewFormWithLabel("SPK Type", "", "form-control", "text", $valuestmtSelect["spkType"]);
                          echo viewFormWithLabel("Man Power Id", "", "form-control", "text", $valuestmtSelect["manPowerId"]);
                          echo viewFormWithLabel("Estimation Ready Stock", "", "form-control", "text", $valuestmtSelect["estimationReadyStock"]);
                          echo viewFormWithLabel("Purchase Method", "", "form-control", "text", $valuestmtSelect["purchaseMethod"]); ?>
                    </div>

                    <div class="col-md-6 mb-4">
                        <?php 
                          echo viewFormWithLabel("Model Name", "", "form-control", "text", $valuestmtSelect["modelName"]);
                          echo viewFormWithLabel("Model Color", "", "form-control", "text", $valuestmtSelect["modelColor"]);
                          echo viewFormWithLabel("Leasing Name", "", "form-control", "text", $valuestmtSelect["leasingName"]);
                          echo viewFormWithLabel("Down Payment", "", "form-control", "text", $valuestmtSelect["downPayment"]);
                          echo viewFormWithLabel("Tenor", "", "form-control", "text", $valuestmtSelect["tenor"]); 
                          echo viewFormWithLabel("Installment Payment", "", "form-control", "text", $valuestmtSelect["installmentPayment"]); 
                          echo viewFormWithLabel("Plan Survey", "", "form-control", "text", $valuestmtSelect["dayOfSurvey"] ."/". $valuestmtSelect["monthOfSurvey"] ."/". $valuestmtSelect["yearOfSurvey"] ." - ". $valuestmtSelect["hourOfSurvey"] .":". $valuestmtSelect["minuteOfSurvey"]); ?>
                    </div>
                    <div class="col-md-12 mb-4">
                        <?php echo viewFormWithLabel("Spreadsheets Timestamps", "", "form-control", "text", $valuestmtSelect["spreadsheetsTimestamps"]); ?>
                    </div>
                    <div class="col-md-6 mb-4">
                        <?php echo viewFormWithLabel("Posting Name", "", "form-control", "text", $valuestmtSelect["postingName"]); ?>
                    </div>
                    <div class="col-md-6 mb-4">
                        <?php echo viewFormWithLabel("Posting Date Time", "", "form-control", "text", $valuestmtSelect["postingDateTime"]); ?>
                    </div>
                  </div>

          <?php } elseif (isset($_POST["button"]) && AntiSqlInjection($_POST["button"]) == "Update") { ?>
                      
                      <form id="formCreateSpk">
                      
                        <div class="row">
                          <div class="col-md-12 mb-4">
                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Customer Gender", "select",  "", "", "form-control", "customerGender", "", ""); ?>
                                <option disabled selected></option>
                                <option value="LAKI-LAKI" <?php if ($customerGender == "LAKI-LAKI") { ?> selected <?php } ?> >LAKI-LAKI</option>
                                <option value="PEREMPUAN" <?php if ($customerGender == "PEREMPUAN") { ?> selected <?php } ?> >PEREMPUAN</option>
                              </select>
                            </div> 
                          </div>
                        </div>

                        <div class="row">
                          <div class="col-md-4 mb-4">
                              <?php
                                echo addUpdateFormWithLabel("Customer KTP",  "text", "",  "", "form-control", "customerKtp", $customerKtp, "", "");
                                echo addUpdateFormWithLabel("Customer Name", "text", "",  "", "form-control", "customerName", $customerName, "", "");
                                echo addUpdateFormWithLabel("Customer Mobile Phone", "text", "",  "", "form-control", "customerMobilePhone", $customerMobilePhone, "", ""); ?>
                          </div>

                          <div class="col-md-4 mb-4">
                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Customer Day Of Birth", "select", "",  "", "form-control", "customerDayOfBirth", "", ""); ?>
                                <option disabled selected></option>
                                <?php for( $i= 1 ; $i <= 31 ; $i++ ) { ?>
                                  <option value="<?php echo sprintf("%02s", $i); ?>" <?php if ($customerDayOfBirth == $i) { ?> selected <?php } ?>><?php echo sprintf("%02s", $i); ?></option>
                                <?php } ?>
                                </select>
                            </div> 
                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Customer Month Of Birth", "select", "",  "", "form-control", "customerMonthOfBirth", "", ""); ?>
                                <option disabled selected></option>
                                <?php for( $i= 1 ; $i <= 12 ; $i++ ) { ?>
                                  <option value="<?php echo str_pad($i, 2, "0", STR_PAD_LEFT); ?>" <?php if ($customerMonthOfBirth == $i) { ?> selected <?php } ?>><?php echo str_pad($i, 2, "0", STR_PAD_LEFT); ?></option>
                                <?php } ?>
                                </select>
                            </div>   
                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Customer Year Of Birth", "select", "",  "", "form-control", "customerYearOfBirth", "", ""); ?>
                                <option disabled selected></option>
                                <?php for( $i= 1940 ; $i <= date("Y") ; $i++ ) { ?>
                                  <option value="<?php echo $i; ?>" <?php if ($customerYearOfBirth == $i) { ?> selected <?php } ?>><?php echo $i; ?></option>
                                <?php } ?>
                                </select>
                            </div>
                          </div>

                          <div class="col-md-4 mb-4">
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
                                $stmtSelect = executeQuery("SELECT city_name FROM global_city WHERE province_name = ? AND status = 'Enable' GROUP BY city_name", array($customerProvince));
                                foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {
                              ?>
                                  <option value="<?php echo strtoupper($valuestmtSelect["city_name"]); ?>" <?php if ($customerCity == strtoupper($valuestmtSelect["city_name"])) { ?> selected <?php } ?>><?php echo strtoupper($valuestmtSelect["city_name"]); ?></option>
                                <?php
                                }
                              ?>
                            </select>
                            </div>
                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Customer District", "select", "",  "", "form-control", "customerDistrict", "", ""); ?>
                              <option disabled selected class="customerDistrictDisabled"></option>
                              <?php
                                $stmtSelect = executeQuery("SELECT district_name FROM global_city WHERE province_name = ? AND city_name = ? AND status = 'Enable' ", array($customerProvince, $customerCity));
                                foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {
                              ?>
                                  <option value="<?php echo strtoupper($valuestmtSelect["district_name"]); ?>" <?php if ($customerDistrict == strtoupper($valuestmtSelect["district_name"])) { ?> selected <?php } ?>><?php echo strtoupper($valuestmtSelect["district_name"]); ?></option>
                                <?php
                                }
                              ?>
                              </select>
                            </div>
                          </div>
                        </div>

                        
                          <div class="col-md-12">
                            <div class="form-group">
                              <?php //echo addUpdateFormWithLabel("Customer Domicile", "textarea", "",  "", "form-control", "customerDomicile", $customerDomicile,"", ""); ?>
                            </div>
                          </div>
                          <!--hidden
                          <div class="col-md-12">
                            <div class="form-group">
                              <?php //echo addUpdateFormWithLabel("Customer Occupation", "select", "",  "", "form-control", "customerOccupation", "", ""); ?>
                                <option disabled selected></option>
                                <option value="KARYAWAN SWASTA" <?php //if ($customerOccupation == "KARYAWAN SWASTA") { ?> selected <?php //} ?> >KARYAWAN SWASTA</option>
                                <option value="PEGAWAI NEGERI SIPIL" <?php //if ($customerOccupation == "PEGAWAI NEGERI SIPIL") { ?> selected <?php //} ?> >PEGAWAI NEGERI SIPIL</option>
                                <option value="WIRASWASTA" <?php //if ($customerOccupation == "WIRASWASTA") { ?> selected <?php //} ?> >WIRASWASTA</option>
                                <option value="TNI / POLRI" <?php //if ($customerOccupation == "TNI / POLRI") { ?> selected <?php //} ?> >TNI / POLRI</option>
                                <option value="IBU RUMAH TANGGA" <?php //if ($customerOccupation == "IBU RUMAH TANGGA") { ?> selected <?php //} ?> >IBU RUMAH TANGGA</option>
                                <option value="PELAJAR / MAHASISWA" <?php //if ($customerOccupation == "PELAJAR / MAHASISWA") { ?> selected <?php //} ?> >PELAJAR / MAHASISWA</option>
                                <option value="LAINNYA" <?php //if ($customerOccupation == "LAINNYA") { ?> selected <?php //} ?> >LAINNYA</option>
                              </select>
                            </div>
                          </div>
                        -->

                        <div class="row">
                          <div class="col-md-4 mb-4">
                             <?php echo addUpdateFormWithLabel("customer Sub District", "text", "",  "", "form-control", "customerSubDistrict", $customerSubDistrict, "", ""); ?>
                          </div>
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
                          </div>
                          <div class="col-md-4 mb-4">
                             <?php echo addUpdateFormWithLabel("customer Email", "text", "",  "", "form-control", "customerEmail", $customerEmail, "", ""); ?>
                          </div>
                        </div>

                        <div class="row">
                          <div class="col-md-12 mb-4">
                            <?php echo addUpdateFormWithLabel("Customer Address", "textarea", "",  "", "form-control", "customerDomicile", $customerDomicile, "", ""); ?>
                          </div>
                        </div>
                      
                        <div class="row">
                          <div class="col-md-6 mb-4">
                              <?php echo addUpdateFormWithLabel("Dealer Name", "text", "readonly",  "", "form-control", "dealerName", $dealerName, "", ""); ?>

                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("SPK Type", "select", "",  "", "form-control", "spkType", "", ""); ?>
                              <option disabled selected></option>
                              <option value="REGULAR" <?php if ($spkType == "REGULAR") { ?> selected <?php } ?> >REGULAR</option>
                              <option value="TRADE IN" <?php if ($spkType == "TRADE IN") { ?> selected <?php } ?> >TRADE IN</option>
                              <option value="CUSTOM" <?php if ($spkType == "CUSTOM") { ?> selected <?php } ?> >CUSTOM</option>
                              </select>
                            </div>

                              <?php echo addUpdateFormWithLabel("Man Power Id", "text", "",  "", "form-control", "manPowerId", $manPowerId, "", ""); ?>

                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Purchase Method", "select", "",  "", "form-control", "purchaseMethod", "", ""); ?>
                              <option disabled selected></option>
                              <option value="CASH" <?php if ($purchaseMethod == "CASH") { ?> selected <?php } ?> >CASH</option>
                              <option value="CREDIT" <?php if ($purchaseMethod == "CREDIT") { ?> selected <?php } ?> >CREDIT</option>
                              </select>
                            </div>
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
                              <option disabled selected class="modelColorNameDisabled"></option>
                              <?php
                                $stmtSelect = executeQuery("SELECT modelColorName FROM master_model WHERE modelName = ? GROUP BY modelName ", array($modelName));
                                foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {
                                ?>
                                  <option value="<?php echo $valuestmtSelect['modelColorName']; ?>" <?php if ($modelColor == $valuestmtSelect["modelColorName"]) { ?> selected="true" selected <?php } ?>><?php echo $valuestmtSelect["modelColorName"]; ?></option>
                              <?php  
                                }
                              ?>
                              </select>  
                            </div>

                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Estimasi Ready Stock", "select", "", "", "form-control", "estimationReadyStock", "", ""); ?>
                                <option disabled selected class="estimationReadyStockReDisabled"></option>
                                <option value="READY STOCK" <?php if ($estimationReadyStock == "READY STOCK") { ?> selected <?php } ?>>READY STOCK</option>
                                <option value="1-2 WEEKS" <?php if ($estimationReadyStock == "1-2 WEEKS") { ?> selected <?php } ?>>1-2 WEEKS</option>
                                <option value="1 BULAN" <?php if ($estimationReadyStock == "1 BULAN") { ?> selected <?php } ?>>1 BULAN</option>
                                <option value="2 BULAN" <?php if ($estimationReadyStock == "2 BULAN") { ?> selected <?php } ?>>2 BULAN</option>
                                <option value="3 BULAN" <?php if ($estimationReadyStock == "3 BULAN") { ?> selected <?php } ?>>3 BULAN</option>
                                <option value="4 BULAN" <?php if ($estimationReadyStock == "4 BULAN") { ?> selected <?php } ?>>4 BULAN</option>
                                <option value="5 BULAN" <?php if ($estimationReadyStock == "5 BULAN") { ?> selected <?php } ?>>5 BULAN</option>
                              </select>
                            </div>

                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Leasing Name", "select", "",  "", "form-control", "leasingName", "", ""); ?>
                              <option disabled selected></option>
                              <option value="BAF" <?php if ($leasingName == "BAF") { ?> selected <?php } ?> >BAF</option>
                              <option value="ADIRA" <?php if ($leasingName == "ADIRA") { ?> selected <?php } ?> >ADIRA</option>
                              <option value="OTO" <?php if ($leasingName == "OTO") { ?> selected <?php } ?> >OTO</option>
                              <option value="WOM" <?php if ($leasingName == "WOM") { ?> selected <?php } ?> >WOM</option>
                              <option value="MAF" <?php if ($leasingName == "MAF") { ?> selected <?php } ?> >MAF</option>
                              </select>
                            </div>
                          </div>

                          <div class="col-md-6 mb-4">

                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Down Payment", "select", "",  "", "form-control", "downPayment", "", ""); ?>
                              <option disabled selected class="downPaymentDisabled"></option>
                              <?php
                                $stmtSelect = executeQuery("SELECT downPayment FROM master_price_list WHERE modelName = ? GROUP BY downPayment ", array($modelName));
                                foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {
                                ?>
                                  <option value="<?php echo $valuestmtSelect['downPayment']; ?>" <?php if ($downPayment == $valuestmtSelect["downPayment"]) { ?> selected="true" selected <?php } ?>><?php echo $valuestmtSelect["downPayment"]; ?></option>
                              <?php  
                                }
                              ?>
                              </select>                      
                            </div>
                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Tenor", "select", "",  "", "form-control", "tenor", "", ""); ?>
                              <option disabled selected class="tenorDisabled"></option>
                              <?php
                                $stmtSelect = executeQuery("SELECT tenor FROM master_price_list WHERE modelName = ? AND downPayment = ? GROUP BY tenor", array($modelName, $downPayment));
                                foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {
                                ?>
                                  <option value="<?php echo $valuestmtSelect['tenor']; ?>" <?php if ($tenor == $valuestmtSelect["tenor"]) { ?> selected="true" selected <?php } ?>><?php echo $valuestmtSelect["tenor"]; ?></option>
                              <?php  
                                }
                              ?>
                              </select> 
                            </div>

                              <?php echo addUpdateFormWithLabel("Installment Payment", "text", "",  "", "form-control", "installmentPayment", $installmentPayment, "", ""); ?>

                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Day of survey", "select", "",  "", "form-control", "dayOfSurvey", "", ""); ?>
                                <option disabled selected></option>
                                <?php for( $i= 1 ; $i <= 31 ; $i++ ) { ?>
                                    <option value="<?php echo sprintf("%02s", $i); ?>" <?php if ($dayOfSurvey == $i) { ?> selected <?php } ?>><?php echo sprintf("%02s", $i); ?></option>
                                <?php } ?>
                                </select>
                            </div>
                            <div class="form-group">
                              <?php echo addUpdateFormWithLabel("Month of survey", "select", "",  "", "form-control", "monthOfSurvey", "", ""); ?>
                                <option disabled selected></option>
                                <?php for( $i= 1 ; $i <= 12 ; $i++ ) { ?>
                                    <option value="<?php echo str_pad($i, 2, "0", STR_PAD_LEFT); ?>" <?php if ($monthOfSurvey == $i) { ?> selected <?php } ?>><?php echo str_pad($i, 2, "0", STR_PAD_LEFT); ?></option>
                                <?php } ?>
                                </select>
                            </div>
                              <div class="form-group">
                                <?php echo addUpdateFormWithLabel("Year of survey", "text", "readonly",  "", "form-control", "yearOfSurvey", $yearOfSurvey, "", ""); ?>
                              </div>
                              <div class="form-group">
                                <?php echo addUpdateFormWithLabel("Hour of survey", "select", "",  "", "form-control", "hourOfSurvey", "", ""); ?>
                                  <option disabled selected></option>
                                  <?php for( $i= 1 ; $i <= 23 ; $i++ ) { ?>
                                      <option value="<?php echo sprintf("%02s", $i); ?>" <?php if ($hourOfSurvey == $i) { ?> selected <?php } ?>><?php echo sprintf("%02s", $i); ?></option>
                                  <?php } ?>
                                  </select>
                              </div>
                              <div class="form-group">
                                <?php echo addUpdateFormWithLabel("Minute of Survey", "select", "",  "", "form-control", "minuteOfSurvey", "", ""); ?>
                                  <option disabled selected></option>
                                  <?php for( $i= 1 ; $i <= 59 ; $i++ ) { ?>
                                      <option value="<?php echo str_pad($i, 2, "0", STR_PAD_LEFT); ?>" <?php if ($minuteOfSurvey == $i) { ?> selected <?php } ?>><?php echo str_pad($i, 2, "0", STR_PAD_LEFT); ?></option>
                                  <?php } ?>
                                  </select>
                              </div>

                          </div>
                        </div>

                          <!-- hidden
                            <div class="col-md-3">

                            </div>

                            <div class="col-md-3">
                              <div class="form-group">
                                <?php //echo addUpdateFormWithLabel("Survey Phone", "text", "",  "", "form-control", "surveyPhone", $surveyPhone,"", ""); ?>
                              </div>  
                            </div>
                          -->
                        <div class="row">
                          <div class="col-md-12 mb-4">
                            <!-- hidden
                              <div class="form-group">
                                <?php //echo addUpdateFormWithLabel("Survey Address", "textarea", "",  "", "form-control", "surveyAddress", $surveyAddress, "", ""); ?>
                              </div> 
                            -->
                            <div class="form-group">
                              <?php echo addUpdateFormWithoutLabel("hidden", "", "", "action", "actionUpdateSpk", ""); ?>
                              <?php echo addUpdateFormWithoutLabel("hidden", "", "", "id", $id, ""); ?>
                              <button type="button" class="btn btn-primary buttonSubmitSpk" buttonAlias="buttonSubmitSpk">Submit</button>
                            </div>
                          </div>
                        </div>
                        
                      </form>

          <?php } else { ?>

                  <form id="formCreateSpk">
                    <div class="row">
                      <div class="col-md-12 mb-4">
                        <div class="form-group">
                          <?php echo addUpdateFormWithLabel("Customer Gender", "select", "", "", "form-control", "customerGender", "", ""); ?>  
                            <option disabled selected></option>
                            <option value="MALE">MALE</option>
                            <option value="FEMALE">FEMALE</option>
                          </select>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-4 mb-4">
                          <?php echo addUpdateFormWithLabel("Customer KTP",  "text", "", "", "form-control", "customerKtp", "", ""); ?>     
                          <?php echo addUpdateFormWithLabel("Customer Name", "text", "", "", "form-control", "customerName", "", ""); ?>
                          <?php echo addUpdateFormWithLabel("Customer Mobile Phone", "text", "", "", "form-control", "customerMobilePhone", "", ""); ?>
                      </div>

                      <div class="col-md-4 mb-4">
                        <div class="form-group">
                          <?php echo addUpdateFormWithLabel("Customer Day Of Birth", "select", "", "", "form-control", "customerDayOfBirth", "", ""); ?>
                            <option disabled selected></option>
                            <?php for( $i= 1 ; $i <= 31 ; $i++ ) { ?>
                            <option value="<?php echo sprintf("%02s", $i); ?>"><?php echo sprintf("%02s", $i); ?></option>
                            <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                          <?php echo addUpdateFormWithLabel("Customer Month Of Birth", "select", "", "", "form-control", "customerMonthOfBirth", "", ""); ?>
                            <option disabled selected></option>
                            <?php for( $i= 1 ; $i <= 12 ; $i++ ) { ?>
                            <option value="<?php echo sprintf("%02s", $i); ?>"><?php echo sprintf("%02s", $i); ?></option>
                            <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                          <?php echo addUpdateFormWithLabel("Customer Year Of Birth", "select", "", "", "form-control", "customerYearOfBirth", "", ""); ?>
                            <option disabled selected></option>
                            <?php for( $i= 1940 ; $i <= date("Y") ; $i++ ) { ?>
                            <option value="<?php echo sprintf("%02s", $i); ?>"><?php echo sprintf("%02s", $i); ?></option>
                            <?php } ?>
                            </select>
                        </div>
                      </div>

                      <div class="col-md-4 mb-4">
                        <div class="form-group">
                          <?php echo addUpdateFormWithLabel("Customer Province", "select", "", "", "form-control", "customerProvince", "", ""); ?>
                          <option disabled selected></option>
                          <?php
                            $stmtSelect = executeQuery("SELECT province_name FROM global_city WHERE country_code = 'ID' AND status = 'Enable' GROUP BY province_name", array());
                            foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {
                              echo '<option value="'.strtoupper($valuestmtSelect["province_name"]).'">'.strtoupper($valuestmtSelect["province_name"]).'</option>';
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
                    </div>

                    <div class="row">
                      <div class="col-md-4 mb-4">
                          <?php echo addUpdateFormWithLabel("Customer Sub District",  "text", "", "", "form-control", "customerSubDistrict", "", ""); ?>
                      </div>
                      <div class="col-md-4 mb-4">
                        <?php echo addUpdateFormWithLabel("Customer Email", "text", "", "", "form-control", "customerEmail", "", ""); ?>   
                      </div>
                      <div class="col-md-4 mb-4">
                        <div class="form-group">
                          <?php echo addUpdateFormWithLabel("Booth Type", "select", "", "", "form-control", "boothType", "", ""); ?>
                            <option disabled selected></option>
                            <option value="MAIN BOOTH">MAIN BOOTH</option>
                            <option value="MINI BOOTH 1">MINI BOOTH 1</option>
                            <option value="MINI BOOTH 2">MINI BOOTH 2</option>
                            <option value="MINI BOOTH 3">MINI BOOTH 3</option>
                            <option value="MINI BOOTH 4">MINI BOOTH 4</option>
                            <option value="MINI BOOTH 5">MINI BOOTH 5</option>
                            </select>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <?php echo addUpdateFormWithLabel("Customer Domicile", "textarea", "", "", "form-control", "customerDomicile", "", ""); ?>
                        </div>
                    </div>

                    <div class="row">

                      <div class="col-md-6 mb-4">

                        <?php echo addUpdateFormWithLabel("Dealer Name", "text", "readonly ", "", "form-control", "dealerName", "", ""); ?>    

                        <div class="form-group">
                          <?php echo addUpdateFormWithLabel("SPK Type", "select", "", "", "form-control", "spkType", "", ""); ?>
                          <option disabled selected></option>
                          <option value="REGULAR">REGULAR</option>
                          <option value="TRADE IN">TRADE IN</option>
                          <option value="CUSTOM">CUSTOM</option>
                          </select>
                        </div>
                          <?php echo addUpdateFormWithLabel("Man Power Id", "text", "", "", "form-control", "manPowerId", "", ""); ?>
                        <div class="form-group">
                          <?php echo addUpdateFormWithLabel("Purchase Method", "select", "", "", "form-control", "purchaseMethod", "", ""); ?>
                          <option disabled selected></option>
                          <option value="CASH">CASH</option>
                          <option value="CREDIT">CREDIT</option>
                          </select>
                        </div>

                        <div class="form-group">
                          <?php echo addUpdateFormWithLabel("Model Name", "select", "", "", "form-control", "modelName", "", ""); ?>
                          <option selected value=""></option>
                          <?php
                            $stmtSelect = executeQuery("SELECT * FROM master_model GROUP BY modelName ORDER BY modelName ASC", array());
                            foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {
                              echo '<option value="'.strtoupper($valuestmtSelect["modelName"]).'">'.strtoupper($valuestmtSelect["modelName"]).'</option>';
                            }
                          ?>
                          </select>
                        </div>
                        <div class="form-group">
                          <?php echo addUpdateFormWithLabel("Model Color", "select", "", "", "form-control", "modelColor", "", ""); ?>
                          <option disabled selected class="modelColorDisabled"></option>
                          </select>
                        </div> 
                        <div class="form-group">
                          <?php echo addUpdateFormWithLabel("Estimasi Ready Stock", "select", "", "", "form-control", "estimationReadyStock", "", ""); ?>
                            <option disabled selected class="estimationReadyStockReDisabled"></option>
                            <option value="Ready Stock">Ready Stock</option>
                            <option value="1-2 WEEKS">1-2 WEEKS</option>
                            <option value="1 BULAN">1 BULAN</option>
                            <option value="2 BULAN">2 BULAN</option>
                            <option value="3 BULAN">3 BULAN</option>
                            <option value="4 BULAN">4 BULAN</option>
                            <option value="5 BULAN">5 BULAN</option>
                          </select>
                        </div> 
                        <div class="form-group">
                          <?php echo addUpdateFormWithLabel("Leasing Name", "select", "", "", "form-control", "leasingName", "", ""); ?>
                          <option disabled selected></option>
                          <option value="BAF">BAF</option>
                          <option value="ADIRA">ADIRA</option>
                          <option value="OTO">OTO</option>
                          <option value="WOM">WOM</option>
                          </select>
                        </div>
                      </div>

                      <div class="col-md-6 mb-4">
                        <div class="form-group">
                          <?php echo addUpdateFormWithLabel("Down Payment", "select", "", "", "form-control", "downPayment", "", ""); ?>
                          <option disabled selected class="downPaymentDisabled"></option>
                          </select>
                        </div>    
                        <div class="form-group">
                          <?php echo addUpdateFormWithLabel("Tenor", "select", "", "", "form-control", "tenor", "", ""); ?>
                          <option disabled selected class="tenorDisabled"></option>
                          </select> 
                        </div>
                          <?php echo addUpdateFormWithLabel("Installment Payment", "text", "", "", "form-control", "installmentPayment", "", ""); ?>   
                          <div class="form-group">
                            <?php echo addUpdateFormWithLabel("Day of survey", "select", "", "", "form-control", "dayOfSurvey", "", ""); ?>
                              <option selected value=""></option>
                              <?php for( $i= 1 ; $i <= 31 ; $i++ ) { ?>
                              <option value="<?php echo sprintf("%02s", $i); ?>"><?php echo sprintf("%02s", $i); ?></option>
                              <?php } ?>
                              </select>
                          </div> 
                          <div class="form-group">
                            <?php echo addUpdateFormWithLabel("Month of survey", "select", "", "", "form-control", "monthOfSurvey", "", ""); ?>
                              <option disabled selected class="monthOfSurveyDisabled"></option>
                              <?php for( $i= 1 ; $i <= 12 ; $i++ ) { ?>
                              <option value="<?php echo sprintf("%02s", $i); ?>"><?php echo sprintf("%02s", $i); ?></option>
                              <?php } ?>
                              </select>
                          </div> 
                          <?php echo addUpdateFormWithLabel("Year of survey", "text", "readonly", "", "form-control", "yearOfSurvey", date("Y"), ""); ?>
                          <div class="form-group">
                            <?php echo addUpdateFormWithLabel("Hour of survey", "select", "", "", "form-control", "hourOfSurvey", "", ""); ?>
                              <option disabled selected class="hourOfSurveyDisabled"></option>
                              <?php for( $i= 1 ; $i <= 23 ; $i++ ) { ?>
                              <option value="<?php echo sprintf("%02s", $i); ?>"><?php echo sprintf("%02s", $i); ?></option>
                              <?php } ?>
                              </select>
                          </div>
                          <div class="form-group">
                            <?php echo addUpdateFormWithLabel("Minute of Survey", "select", "", "", "form-control", "minuteOfSurvey", "", ""); ?>
                              <option disabled selected class="minuteOfSurveyDisabled"></option>
                              <?php for( $i= 1 ; $i <= 59 ; $i++ ) { ?>
                              <option value="<?php echo sprintf("%02s", $i); ?>"><?php echo sprintf("%02s", $i); ?></option>
                              <?php } ?>
                              </select>
                          </div>
                      </div>

                      <!-- hidden
                        <div class="col-md-3 mb-4">

                        </div>
                      -->

                      <!-- hidden
                        <div class="col-md-3 mb-4">
                          <?php //echo addUpdateFormWithLabel("Year of survey", "text", "", "", "form-control", "yearOfSurvey", date("Y"), ""); ?>

                            <?php //echo addUpdateFormWithLabel("Survey Phone", "text", "", "", "form-control", "surveyPhone", "", ""); ?>
                        </div>
                      -->
                    </div>


                    <!-- hidden 
                      <div class="row">
                        <div class="col-md-12 mb-4">
                          <div class="form-group">
                            <?php //echo addUpdateFormWithLabel("Customer Occupation", "select", "", "", "form-control", "customerOccupation", "", ""); ?>
                              <option disabled selected></option>
                              <option value="KARYAWAN SWASTA">KARYAWAN SWASTA</option>
                              <option value="PEGAWAI NEGERI SIPIL">PEGAWAI NEGERI SIPIL</option>
                              <option value="WIRASWASTA">WIRASWASTA</option>
                              <option value="TNI / POLRI">TNI / POLRI</option>
                              <option value="IBU RUMAH TANGGA">IBU RUMAH TANGGA</option>
                              <option value="PELAJAR / MAHASISWA">PELAJAR / MAHASISWA</option>
                              <option value="LAINNYA">LAINNYA</option>
                            </select>
                          </div>
                        </div>
                      </div>
                    -->

                    <div class="row">
                      <!-- hidden
                      <div class="col-md-12 mb-4">
                          <?php //echo addUpdateFormWithLabel("Survey Address", "textarea", "", "", "form-control", "surveyAddress", "", ""); ?>
                      </div>
                      <h2>It's Time To Snap</h2>
                      
                      <div class="col-md-12">
                        <h3>Snap Customer Photo</h3>

                        <div class="form-group text-center">
                          <button type="button" class="btn btn-primary" id="showCameraBuyerPhoto">Show Camera</button>
                        </div>

                        <div id="buyerPhoto"></div>
                      </div>
                      -->

                      <div class="form-group">
                        <?php echo addUpdateFormWithoutLabel("hidden", "", "", "action", "actionCreateSpk", ""); ?>
                        <?php echo addUpdateFormWithoutLabel("hidden", "", "", "id", $id, ""); ?>
                        <button type="button" class="btn btn-primary buttonSubmitSpk" buttonAlias="buttonSubmitSpk">Submit</button>
                      </div>
                    </div>
                  </form> 

          <?php } ?>


<?php
  }
  else
  {
  }
?>