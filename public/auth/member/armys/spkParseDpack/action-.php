<?php
@session_start(); 
require "../../../../../app/function.php";
//require_once "../../../../assets/vendor/php/dompdf/vendor/autoload.php";
isLoggedInPublic();  
//use Dompdf\Dompdf;
$fullNameSession = $_SESSION["signIn"]["full_name"];

  	if ($fullNameSession == "yozzeemos") 
  	{

		if (isset($_POST["action"]) && AntiSqlInjection($_POST["action"]) == "actionCreateSpk") 
		{

			if (	
					
					isset($_POST["parseArrayResultHide"]) &&
					isset($_POST["dataFromMenu"]) &&
					isset($_POST["boothType"]) &&
					isset($_POST["spkType"]) &&
					isset($_POST["manPowerId"]) &&
					isset($_POST["manPowerName"]) &&
					isset($_POST["dealerCode"]) &&
					isset($_POST["dealerName"]) &&
					isset($_POST["interestMotorType"]) &&
					isset($_POST["interestMotorColor"]) &&
					isset($_POST["purchaseMethod"]) &&
					isset($_POST["leasingName"]) &&
					isset($_POST["downPayment"]) &&
					isset($_POST["tenor"]) &&
					isset($_POST["installmentPayment"]) &&
					isset($_POST["customerAvailable"]) &&
					!empty($_POST["parseArrayResultHide"]) &&
					!empty($_POST["dataFromMenu"]) &&
					!empty($_POST["boothType"]) &&
					!empty($_POST["spkType"]) &&
					!empty($_POST["manPowerId"]) &&
					!empty($_POST["manPowerName"]) &&
					!empty($_POST["dealerCode"]) &&
					!empty($_POST["dealerName"]) &&
					!empty($_POST["interestMotorType"]) &&
					!empty($_POST["interestMotorColor"]) &&
					!empty($_POST["purchaseMethod"]) &&
					//!empty($_POST["leasingName"]) &&
					//!empty($_POST["downPayment"]) &&
					//!empty($_POST["tenor"]) &&
					//!empty($_POST["installmentPayment"]) &&
					!empty($_POST["customerAvailable"])
				) 
			{


				$jsonObject = $_POST["parseArrayResultHide"];

				$jsonObject = json_decode($jsonObject);

				$customerBirthdayExplode = explode("/", $jsonObject->customerBirthday);


				//work print $jsonObject->{"manPowerId"};
				//echo "<br/>";
				//echo $jsonObject->dealerName;
				//echo "<br/>";
				//echo $_POST["spkType"];
				//work if json_decode($string, true) echo $b["manPowerId"];

				$spkType             	= strtoupper($_POST["spkType"]);
	            $boothType              = strtoupper($_POST["boothType"]);
				$customerAvailable 		= strtoupper($_POST["customerAvailable"]);
	            $dataFromMenu         	= strtoupper($_POST["dataFromMenu"]);

	            $customerEmail         	= strtoupper($jsonObject->email);
	            $customerGender         = strtoupper($jsonObject->gender);

	            $customerKtp            = strtoupper($jsonObject->ktpNo);
	            $customerName   		= strtoupper($jsonObject->customerName);
	            $customerMobilePhone    = strtoupper($jsonObject->mobilePhone);
	            $customerBirthday     	= strtoupper($jsonObject->birthday);
	            $customerProvince       = strtoupper($jsonObject->province);
	            $customerCity           = strtoupper($jsonObject->city);
	            $customerDistrict       = strtoupper($jsonObject->district);
	            $customerSubDistrict    = strtoupper($jsonObject->subDistrict);
	            $customerDomicile       = strtoupper($jsonObject->address);
	            $customerOccupation     = strtoupper($jsonObject->occupation);

				$manPowerId           	= strtoupper($_POST["manPowerId"]);
	            $manPowerName           = strtoupper($_POST["manPowerName"]);
				$dealerCode             = strtoupper($_POST["dealerCode"]);
	            $dealerName             = strtoupper($_POST["dealerName"]);
	            
				$interestMotorType      = strtoupper($_POST["interestMotorType"]);
	            $interestMotorColor     = strtoupper($_POST["interestMotorColor"]);

	            $purchaseMethod        	= strtoupper($_POST["purchaseMethod"]);
	            $leasingName            = strtoupper($_POST["leasingName"]);
	            $downPayment            = strtoupper($_POST["downPayment"]);
	            $tenor     	 			= strtoupper($_POST["tenor"]);
	            $installmentPayment     = strtoupper($_POST["installmentPayment"]);

	            $spreadsheetsTimestamps	= strtoupper($jsonObject->spreadsheetsTimestamps);
	            $postingName          	= $_SESSION["signIn"]["full_name"];
	            $postingDateTime        = null;
				$microtime 				= microtime();
				$microtimeFloat 		= preg_replace('/(0)\.(\d+) (\d+)/', '$3$1$2', $microtime);
				$customId 				= date("YmdHis").$microtimeFloat;
	            $goToPrint 				= "<script type='text/javascript'>window.open('".base_domain . "/public/auth/member/armys/others/print.php?dateTime=".$customId. "&manPowerId=" . $manPowerId . "&customerKtp=" . $customerKtp . "&level=" . md5("Member") . "&status=4d3d769b812b6faa6b76e1a8abaece2d&public_status=93cba07454f06a4a960172bbd6e2a435" . "', '_blank');</script>";

	            $stmtSelectSalesId = executeRowCount("SELECT * FROM master_man_power WHERE yamahaManPowerId = ?", array($manPowerId));

				if ($stmtSelectSalesId > 0) 
				{

					if ($jsonObject->dataType == "Deal prospect") 
					{

						if ($purchaseMethod == "CREDIT") 
						{

							if (
									isset($_POST["leasingName"]) &&
									isset($_POST["downPayment"]) &&
									isset($_POST["tenor"]) &&
									isset($_POST["installmentPayment"]) &&

									!empty($_POST["leasingName"]) &&
									!empty($_POST["downPayment"]) &&
									!empty($_POST["tenor"]) &&
									!empty($_POST["installmentPayment"])

								) 
							{

								//$stmtSelectSameValue = executeRowCount("SELECT * FROM master_spk WHERE customerGender = ? AND customerKtp = ? AND customerName = ? AND customerMobilePhone = ? AND customerIdMyYamahaMember = ? AND customerDayOfBirth = ? AND customerMonthOfBirth = ? AND customerYearOfBirth = ? AND customerProvince = ? AND customerCity = ? AND customerDistrict = ? AND customerSubDistrict = ? AND customerDomicile = ? AND customerOccupation = ? AND customerEmail = ? AND boothType = ? AND dealerName = ? AND spkType = ? AND manPowerId = ? AND modelName = ? AND modelColor = ? AND estimationReadyStock = ? AND purchaseMethod = ? AND leasingName = ? AND downPayment = ? AND tenor = ? AND installmentPayment = ? AND dayOfSurvey = ? AND monthOfSurvey = ? AND yearOfSurvey = ? AND hourOfSurvey = ? AND minuteOfSurvey = ? AND surveyPhone = ? AND surveyAddress = ? LIMIT 1", array($customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerIdMyYamahaMember, $customerDayOfBirth, $customerMonthOfBirth, $customerYearOfBirth, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerName, $spkType, $manPowerId, $modelName, $modelColor, $estimationReadyStock, $purchaseMethod, $leasingName, $downPayment, $tenor, $installmentPayment, $dayOfSurvey, $monthOfSurvey, $yearOfSurvey, $hourOfSurvey, $minuteOfSurvey, $surveyPhone, $surveyAddress));

								// if ($stmtSelectSameValue > 0) 
								// {

								// 	InvalidSameValue();

								// }
								// else
								// {
									// $stmtGetPoint = executeQuery("SELECT modelPoint FROM master_point WHERE modelName = ? LIMIT 1",array($interestMotorType));
									// foreach ($stmtGetPoint as $keystmtGetPoint => $valuestmtGetPoint) {}
									// $modelPoint = $valuestmtGetPoint["modelPoint"];

									$stmtInsert = executeQueryInsertUpdateDelete("INSERT INTO master_spk VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", array("", $spkType, $boothType, $customerAvailable, $customId, $dataFromMenu, $customerEmail, $customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerBirthday, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $manPowerId, $manPowerName, $dealerCode, $dealerName, $interestMotorType, $interestMotorColor, $purchaseMethod, $leasingName, $downPayment, $tenor, $installmentPayment, $spreadsheetsTimestamps, $postingName, $postingDateTime));
									//$stmtInsertPoint = executeQueryInsertUpdateDelete("INSERT INTO master_point_calculate VALUES(?, ?, ?, ?, ?, ?)", array("", $manPowerId, $interestMotorType, $modelPoint, $postingName, $postingDateTime));
									
									if ($stmtInsert == TRUE) 
									{

										//echo $goToPrint;
										ValidCustom("Data has been recorded");
										echo '
												<a id="createPdfSendMail" class="btn btn-primary" href="'.base_domain . '/public/auth/member/armys/others/print.php?dateTime='.$customId. '&manPowerId=' . $manPowerId . '&customerKtp=' . $customerKtp . '&level=' . md5("Member") . '&status=4d3d769b812b6faa6b76e1a8abaece2d&public_status=93cba07454f06a4a960172bbd6e2a435'.'" target="_blank">
													Create PDF & Send Email
												</a>';
												

										/* create pdf
											// instantiate and use the dompdf class
											$dompdf = new Dompdf();

											ob_start();
											require("../others/print.php");
											$htmlPrint = ob_get_contents();
											ob_get_clean();

											$htmlPrint = file_get_contents(base_domain . "/public/auth/member/armys/others/print.php");
											$dompdf->loadHtml($htmlPrint);

											// images include
											$dompdf->set_option("isRemoteEnabled", TRUE);

											// setup paper and orientation paper
											$dompdf->setPaper("A4", "portrait");

											// render the html as pdf
											$dompdf->render();

											// output the generated pdf to browser
											//$dompdf->stream("print-details.pdf", ["attathment"=>true]);

											//save to disk
											$saveToDisk = $dompdf->output();
											file_put_contents("testSave.pdf", $saveToDisk);
										*/
										
										
									}
									else
									{

										InvalidCannotInsertOrUpdateOrDelete();
										
									}

								//}

							}
							else
							{

								InvalidFormRequired();							

							}

						}
						else if ($purchaseMethod == "CASH")
						{

							// $stmtSelectSameValue = executeRowCount("SELECT * FROM master_spk WHERE customerGender = ? AND customerKtp = ? AND customerName = ? AND customerMobilePhone = ? AND customerIdMyYamahaMember = ? AND customerDayOfBirth = ? AND customerMonthOfBirth = ? AND customerYearOfBirth = ? AND customerProvince = ? AND customerCity = ? AND customerDistrict = ? AND customerDomicile = ? AND customerOccupation = ? AND customerEmail = ? AND boothType = ? AND dealerName = ? AND spkType = ? AND manPowerId = ? AND modelName = ? AND modelColor = ? AND estimationReadyStock = ? AND purchaseMethod = ? AND leasingName = ? AND downPayment = ? AND tenor = ? AND installmentPayment = ? AND dayOfSurvey = ? AND monthOfSurvey = ? AND yearOfSurvey = ? AND hourOfSurvey = ? AND minuteOfSurvey = ? AND surveyPhone = ? AND surveyAddress = ? LIMIT 1", array($customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerIdMyYamahaMember, $customerDayOfBirth, $customerMonthOfBirth, $customerYearOfBirth, $customerProvince, $customerCity, $customerDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerName, $spkType, $manPowerId, $modelName, $modelColor, $estimationReadyStock, $purchaseMethod, "null", "null", "null", "null", "null", "null", "null", "null", "null", "null", "null"));

							// if ($stmtSelectSameValue > 0) 
							// {

							// 	InvalidSameValue();

							// }
							// else
							// {

								// $stmtGetPoint = executeQuery("SELECT modelPoint FROM master_point WHERE modelName = ? LIMIT 1",array($interestMotorType));
								// foreach ($stmtGetPoint as $keystmtGetPoint => $valuestmtGetPoint) {}
								// $modelPoint = $valuestmtGetPoint["modelPoint"];
								
								$stmtInsert = executeQueryInsertUpdateDelete("INSERT INTO master_spk VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", array("", $spkType, $boothType, $customerAvailable, $customId, $dataFromMenu, $customerEmail, $customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerBirthday, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $manPowerId, $manPowerName, $dealerCode, $dealerName, $interestMotorType, $interestMotorColor, $purchaseMethod, $leasingName, $downPayment, $tenor, $installmentPayment, $spreadsheetsTimestamps, $postingName, $postingDateTime));
								//$stmtInsertPoint = executeQueryInsertUpdateDelete("INSERT INTO master_point_calculate VALUES(?, ?, ?, ?, ?, ?)", array("", $manPowerId, $interestMotorType, $modelPoint, $postingName, $postingDateTime));

								if ($stmtInsert == TRUE) 
								{

									//echo $goToPrint;
									ValidCustom("Data has been recorded");
									echo '
											<a id="createPdfSendMail" class="btn btn-primary" href="'.base_domain . '/public/auth/member/armys/others/print.php?dateTime='.$customId. '&manPowerId=' . $manPowerId . '&customerKtp=' . $customerKtp . '&level=' . md5("Member") . '&status=4d3d769b812b6faa6b76e1a8abaece2d&public_status=93cba07454f06a4a960172bbd6e2a435'.'" target="_blank">
												Create PDF & Send Email
											</a>';
									
								}
								else
								{

									InvalidCannotInsertOrUpdateOrDelete();
									
								}

							// }

						}
						else
						{

							InvalidChangesInspectElement();

						}

					}
					else
					{

						InvalidCustom("dpack mobile data must be Deal prospect (closing)");

					}

				}
				else
				{

					InvalidCustom("sales Id not Found. Please contact IT");

				}

			} 
			else 
			{

				InvalidFormRequired();

			}

		} 
		else if (isset($_POST["action"]) && AntiSqlInjection($_POST["action"]) == "actionUpdateSpk") 
		{

			if (


					!empty($_POST["id"]) &&
					!empty($_POST["customerGender"]) &&
					!empty($_POST["customerKtp"]) &&
					!empty($_POST["customerName"]) &&
					!empty($_POST["customerMobilePhone"]) &&
					!empty($_POST["customerBirthday"]) &&
					!empty($_POST["customerProvince"]) &&
					!empty($_POST["customerCity"]) &&
					!empty($_POST["customerDistrict"]) &&
					!empty($_POST["customerSubDistrict"]) &&
					!empty($_POST["customerDomicile"]) &&
					!empty($_POST["customerEmail"]) &&
					!empty($_POST["customerOccupation"]) &&
					!empty($_POST["boothType"]) &&
					!empty($_POST["dealerName"]) &&
					!empty($_POST["spkType"]) &&
					!empty($_POST["manPowerId"]) &&
					!empty($_POST["modelName"]) &&
					!empty($_POST["modelColor"]) &&
					!empty($_POST["purchaseMethod"]) &&
					!empty($_POST["customerAvailable"]) ) 
			{

	            $id            			= $_POST["id"];
	            $customerGender         = strtoupper($_POST["customerGender"]);
	            $customerKtp            = strtoupper($_POST["customerKtp"]);
	            $customerName   		= strtoupper($_POST["customerName"]);
	            $customerMobilePhone    = strtoupper($_POST["customerMobilePhone"]);
	            $customerBirthday     	= strtoupper($_POST["customerBirthday"]);
	            $customerProvince       = strtoupper($_POST["customerProvince"]);
	            $customerCity           = strtoupper($_POST["customerCity"]);
	            $customerDistrict       = strtoupper($_POST["customerDistrict"]);
	            $customerSubDistrict    = strtoupper($_POST["customerSubDistrict"]);
	            $customerDomicile       = strtoupper($_POST["customerDomicile"]);
	            $customerOccupation     = strtoupper($_POST["customerOccupation"]);
	            $customerEmail         	= strtoupper($_POST["customerEmail"]);
	            $boothType              = strtoupper($_POST["boothType"]);
	            $dealerName             = strtoupper($_POST["dealerName"]);
	            $spkType             	= strtoupper($_POST["spkType"]);
	            $manPowerId           	= strtoupper($_POST["manPowerId"]);
	            $modelName              = strtoupper($_POST["modelName"]);
	            $modelColor             = strtoupper($_POST["modelColor"]);
	            $purchaseMethod        	= strtoupper($_POST["purchaseMethod"]);
	            $leasingName            = strtoupper($_POST["leasingName"]);
	            $downPayment            = strtoupper($_POST["downPayment"]);
	            $tenor     	 			= strtoupper($_POST["tenor"]);
	            $installmentPayment     = strtoupper($_POST["installmentPayment"]);
	            $postingDateTime        = null;

				$customerAvailable 		= strtoupper($_POST["customerAvailable"]);

				if ($_POST["purchaseMethod"] == "CREDIT") 
				{

					if (
						isset($leasingName) &&
						isset($downPayment) &&
						isset($tenor) &&
						isset($installmentPayment) &&
						!empty($leasingName) &&
						!empty($downPayment) &&
						!empty($tenor) &&
						!empty($installmentPayment)
					) 
					{
						
						$stmtSelectSameValue = executeRowCount("SELECT * FROM master_spk WHERE id = ? AND customerGender = ? AND customerKtp = ? AND customerName = ? AND customerMobilePhone = ? AND customerBirthday = ? AND customerProvince = ? AND customerCity = ? AND customerDistrict = ? AND customerDomicile = ? AND customerOccupation = ? AND customerEmail = ? AND boothType = ? AND dealerName = ? AND spkType = ? AND modelName = ? AND modelColor = ? AND purchaseMethod = ? AND leasingName = ? AND downPayment = ? AND tenor = ? AND installmentPayment = ? AND customerAvailable = ? LIMIT 1", array($id, $customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerBirthday, $customerProvince, $customerCity, $customerDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerName, $spkType, $modelName, $modelColor, $purchaseMethod, $leasingName, $downPayment, $tenor, $installmentPayment, $customerAvailable));

						if ($stmtSelectSameValue > 0) 
						{

							InvalidSameValue();

						}
						else
						{

							$stmtInsert = executeQueryInsertUpdateDelete("UPDATE master_spk SET customerGender = ?, customerKtp = ?, customerName = ?, customerMobilePhone = ?, customerBirthday = ?, customerProvince = ?, customerCity = ?, customerDistrict = ?, customerSubDistrict = ?, customerDomicile = ?, customerOccupation = ?, customerEmail = ?, boothType = ?, spkType = ?, modelName = ?, modelColor = ?, purchaseMethod = ?, leasingName = ?, downPayment = ?, tenor = ?, installmentPayment = ?, customerAvailable = ? WHERE id = ? LIMIT 1", array($customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerBirthday, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $spkType, $modelName, $modelColor, $purchaseMethod, $leasingName, $downPayment, $tenor, $installmentPayment, $customerAvailable, $id));
								
							if ($stmtInsert == TRUE) 
							{

								ValidSuccess();
								
							}
							else
							{

								InvalidCannotInsertOrUpdateOrDelete();
								
							}

						}

					}
					else
					{

						InvalidFormRequired();							

					}

				}
				else if ($_POST["purchaseMethod"] == "CASH")
				{

					$stmtSelectSameValue = executeRowCount("SELECT * FROM master_spk WHERE id = ? AND customerGender = ? AND customerKtp = ? AND customerName = ? AND customerMobilePhone = ? AND customerBirthday = ? AND customerProvince = ? AND customerCity = ? AND customerDistrict = ? AND customerDomicile = ? AND customerOccupation = ? AND customerEmail = ? AND boothType = ? AND dealerName = ? AND spkType = ? AND modelName = ? AND modelColor = ? AND purchaseMethod = ? AND leasingName = ? AND downPayment = ? AND tenor = ? AND installmentPayment = ? AND customerAvailable = ? LIMIT 1", array($id, $customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerBirthday, $customerProvince, $customerCity, $customerDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerName, $spkType, $modelName, $modelColor, $purchaseMethod, $leasingName, $downPayment, $tenor, $installmentPayment, $customerAvailable));

					if ($stmtSelectSameValue > 0) 
					{

						InvalidSameValue();
						
					}
					else
					{

						$stmtInsert = executeQueryInsertUpdateDelete("UPDATE master_spk SET customerGender = ?, customerKtp = ?, customerName = ?, customerMobilePhone = ?, customerBirthday = ?, customerProvince = ?, customerCity = ?, customerDistrict = ?, customerSubDistrict = ?, customerDomicile = ?, customerOccupation = ?, customerEmail = ?, boothType = ?, spkType = ?, modelName = ?, modelColor = ?, purchaseMethod = ?, leasingName = ?, downPayment = ?, tenor = ?, installmentPayment = ?, customerAvailable = ? WHERE id = ?", array($customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerBirthday, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $spkType, $modelName, $modelColor, $purchaseMethod, "", "", "", "", $customerAvailable, $id));
							
						if ($stmtInsert == TRUE) 
						{

							ValidSuccess();
							
						}
						else
						{

							InvalidCannotInsertOrUpdateOrDelete();
							
						}

					}

				}
				else
				{

					InvalidChangesInspectElement();

				}

			} 
			else 
			{
				InvalidFormRequired();
			}

		} 
		else if (isset($_POST["action"]) && AntiSqlInjection($_POST["action"]) == "actionDelete") 
		{

			if (isset($_POST["id"]) && !empty($_POST["id"])) 
			{

				$stmtCheck = executeRowCount("SELECT id FROM master_spk WHERE id = ? ", array($_POST["id"]));

				if ($stmtCheck > 0) 
				{

					$stmtDelete = executeQueryInsertUpdateDelete("DELETE FROM master_spk WHERE id = ? LIMIT 1", array($_POST["id"]));

					if ($stmtDelete == TRUE) 
					{
						
						ValidSuccess();

					}
					else
					{

						InvalidCannotInsertOrUpdateOrDelete();

					}

				}
				else
				{

					InvalidChangesInspectElement();
				
				}

			}
			else
			{

				InvalidFormRequired();
			
			}

		} 
		else 
		{

			InvalidFormRequired();
		
		}
	
	}
	else
	{

	}

?>