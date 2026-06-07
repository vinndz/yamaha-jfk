<?php
@session_start(); 
require "../../../../../app/function.php";
isLoggedInPublic();  

$fullNameSession = $_SESSION["signIn"]["full_name"];
  	if ($fullNameSession == "yozzeemos") 
  	{

		if (isset($_POST["action"]) && AntiSqlInjection($_POST["action"]) == "actionCreateSpk") 
		{

			if (
					isset($_POST["customerGender"]) &&
					isset($_POST["customerKtp"]) &&
					isset($_POST["customerName"]) &&
					isset($_POST["customerMobilePhone"]) &&
					isset($_POST["customerDayOfBirth"]) &&
					isset($_POST["customerMonthOfBirth"]) &&
					isset($_POST["customerYearOfBirth"]) &&
					isset($_POST["customerProvince"]) &&
					isset($_POST["customerCity"]) &&
					isset($_POST["customerDistrict"]) &&
					isset($_POST["customerSubDistrict"]) &&
					isset($_POST["customerDomicile"]) &&
					//isset($_POST["customerOccupation"]) &&
					isset($_POST["customerEmail"]) &&
					isset($_POST["boothType"]) &&
					isset($_POST["dealerName"]) &&
					isset($_POST["spkType"]) &&
					isset($_POST["manPowerId"]) &&
					isset($_POST["modelName"]) &&
					isset($_POST["modelColor"]) &&
					isset($_POST["estimationReadyStock"]) &&
					isset($_POST["purchaseMethod"]) &&
					//isset($_POST["buyerPhotoData"]) &&
					!empty($_POST["customerGender"]) &&
					!empty($_POST["customerKtp"]) &&
					!empty($_POST["customerName"]) &&
					!empty($_POST["customerMobilePhone"]) &&
					!empty($_POST["customerDayOfBirth"]) &&
					!empty($_POST["customerMonthOfBirth"]) &&
					!empty($_POST["customerYearOfBirth"]) &&
					!empty($_POST["customerProvince"]) &&
					!empty($_POST["customerCity"]) &&
					!empty($_POST["customerDistrict"]) &&
					!empty($_POST["customerSubDistrict"]) &&
					!empty($_POST["customerDomicile"]) &&
					//!empty($_POST["customerOccupation"]) &&
					!empty($_POST["customerEmail"]) &&
					!empty($_POST["boothType"]) &&
					!empty($_POST["dealerName"]) &&
					!empty($_POST["spkType"]) &&
					!empty($_POST["manPowerId"]) &&
					!empty($_POST["modelName"]) &&
					!empty($_POST["modelColor"]) &&
					!empty($_POST["estimationReadyStock"]) &&
					!empty($_POST["purchaseMethod"]) /*&&
					!empty($_POST["buyerPhotoData"])*/
				) 
			{

	            $dataFromMenu         	= "MANUAL"; //strtoupper($_POST["dataFromMenu"]);
	            $formType         		= "SPK"; //strtoupper($_POST["formType"]);
	            $customerGender         = strtoupper($_POST["customerGender"]);
	            $customerKtp            = strtoupper($_POST["customerKtp"]);
	            $customerName   		= strtoupper($_POST["customerName"]);
	            $customerMobilePhone    = strtoupper($_POST["customerMobilePhone"]);
	            $customerDayOfBirth     = strtoupper($_POST["customerDayOfBirth"]);
	            $customerMonthOfBirth 	= strtoupper($_POST["customerMonthOfBirth"]);
	            $customerYearOfBirth    = strtoupper($_POST["customerYearOfBirth"]);
	            $customerProvince       = strtoupper($_POST["customerProvince"]);
	            $customerCity           = strtoupper($_POST["customerCity"]);
	            $customerDistrict       = strtoupper($_POST["customerDistrict"]);
	            $customerSubDistrict    = strtoupper($_POST["customerSubDistrict"]);
	            $customerDomicile       = strtoupper($_POST["customerDomicile"]);
	            $customerOccupation     = "null"; //strtoupper($_POST["customerOccupation"]);
	            $customerEmail         	= strtoupper($_POST["customerEmail"]);
	            $boothType              = strtoupper($_POST["boothType"]);
	            $dealerName             = strtoupper($_POST["dealerName"]);
	            $spkType             	= strtoupper($_POST["spkType"]);
	            $manPowerId           	= strtoupper($_POST["manPowerId"]);
	            $modelName              = strtoupper($_POST["modelName"]);
	            $modelColor             = strtoupper($_POST["modelColor"]);
	            $estimationReadyStock   = strtoupper($_POST["estimationReadyStock"]);
	            $purchaseMethod        	= strtoupper($_POST["purchaseMethod"]);
	            $leasingName            = strtoupper($_POST["leasingName"]);
	            $downPayment            = strtoupper($_POST["downPayment"]);
	            $tenor     	 			= strtoupper($_POST["tenor"]);
	            $installmentPayment     = strtoupper($_POST["installmentPayment"]);
	            $dayOfSurvey     	  	= strtoupper($_POST["dayOfSurvey"]);
	            $monthOfSurvey      	= strtoupper($_POST["monthOfSurvey"]);
	            $yearOfSurvey           = date("Y");
	            $hourOfSurvey           = strtoupper($_POST["hourOfSurvey"]);
	            $minuteOfSurvey         = strtoupper($_POST["minuteOfSurvey"]);
	            $surveyPhone            = "null"; //strtoupper($_POST["surveyPhone"]);
	            $surveyAddress          = "null"; //strtoupper($_POST["surveyAddress"]);
	            $spreadsheetsTimestamps	= "null"; //strtoupper($_POST["spreadsheetsTimestamps"]);
	            $postingName          	= $_SESSION["signIn"]["full_name"];
	            $postingDateTime        = null;
	            $goToPrint 				= "<script type='text/javascript'>window.open('".base_domain . "/public/auth/member/armys/others/print.php?spreadsheetsTimestamps=".$spreadsheetsTimestamps. "&customerKtp=" . $customerKtp . "&level=" . md5("Member") . "&status=4d3d769b812b6faa6b76e1a8abaece2d&public_status=93cba07454f06a4a960172bbd6e2a435" . "', '_blank');</script>";


	            $stmtSelectSalesId = executeRowCount("SELECT * FROM master_man_power WHERE yamahaManPowerId = ?", array($manPowerId));

				if ($stmtSelectSalesId > 0) 
				{

							if ($_POST["purchaseMethod"] == "CREDIT") 
							{

								if (
										isset($_POST["leasingName"]) &&
										isset($_POST["downPayment"]) &&
										isset($_POST["tenor"]) &&
										isset($_POST["installmentPayment"]) &&
										isset($_POST["dayOfSurvey"]) &&
										isset($_POST["monthOfSurvey"]) &&
										//isset($_POST["yearOfSurvey"]) &&
										isset($_POST["hourOfSurvey"]) &&
										isset($_POST["minuteOfSurvey"]) &&
										//isset($_POST["surveyPhone"]) &&
										//isset($_POST["surveyAddress"]) && 
										!empty($_POST["leasingName"]) &&
										!empty($_POST["downPayment"]) &&
										!empty($_POST["tenor"]) &&
										!empty($_POST["installmentPayment"]) &&
										!empty($_POST["dayOfSurvey"]) &&
										!empty($_POST["monthOfSurvey"]) &&
										//!empty($_POST["yearOfSurvey"]) &&
										!empty($_POST["hourOfSurvey"]) &&
										!empty($_POST["minuteOfSurvey"])
										//!empty($_POST["surveyPhone"]) &&
										//!empty($_POST["surveyAddress"])
									) 
								{

									$stmtSelectSameValue = executeRowCount("SELECT * FROM master_spk WHERE customerGender = ? AND customerKtp = ? AND customerName = ? AND customerMobilePhone = ? AND customerDayOfBirth = ? AND customerMonthOfBirth = ? AND customerYearOfBirth = ? AND customerProvince = ? AND customerCity = ? AND customerDistrict = ? AND customerSubDistrict = ? AND customerDomicile = ? AND customerOccupation = ? AND customerEmail = ? AND boothType = ? AND dealerName = ? AND spkType = ? AND manPowerId = ? AND modelName = ? AND modelColor = ? AND estimationReadyStock = ? AND purchaseMethod = ? AND leasingName = ? AND downPayment = ? AND tenor = ? AND installmentPayment = ? AND dayOfSurvey = ? AND monthOfSurvey = ? AND yearOfSurvey = ? AND hourOfSurvey = ? AND minuteOfSurvey = ? AND surveyPhone = ? AND surveyAddress = ? LIMIT 1", array($customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerDayOfBirth, $customerMonthOfBirth, $customerYearOfBirth, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerName, $spkType, $manPowerId, $modelName, $modelColor, $estimationReadyStock, $purchaseMethod, $leasingName, $downPayment, $tenor, $installmentPayment, $dayOfSurvey, $monthOfSurvey, $yearOfSurvey, $hourOfSurvey, $minuteOfSurvey, $surveyPhone, $surveyAddress));

									if ($stmtSelectSameValue > 0) 
									{

										InvalidSameValue();

									}
									else
									{

										$stmtIdentifySalesType = executeQuery("SELECT salesType FROM master_man_power WHERE yamahaManPowerId = ? LIMIT 1", array($manPowerId));
										foreach ($stmtIdentifySalesType as $keystmtIdentifySalesType => $valuestmtIdentifySalesType) {}
										
										if ($valuestmtIdentifySalesType["salesType"] == "DBC" || $valuestmtIdentifySalesType["salesType"] == "SPG") 
										{

											$stmtSearchMasterDealerCustomOne = executeQuery("SELECT * FROM master_dealer_custom WHERE dealerCount = ? AND dealerSchedule = ? LIMIT 1", array("null", date("d/m/Y")));
											foreach ($stmtSearchMasterDealerCustomOne as $keystmtSearchMasterDealerCustomOne => $valuestmtSearchMasterDealerCustomOne) {}
											$dealerNameOne = $valuestmtSearchMasterDealerCustomOne["dealerName"];

											if ($dealerNameOne == "") 
											{

												$stmtUpdateMasterDealerCustomAll = executeQueryInsertUpdateDelete("UPDATE master_dealer_custom SET dealerCount = ?", array("null"));

												$stmtSearchMasterDealerCustomTwo = executeQuery("SELECT * FROM master_dealer_custom WHERE dealerCount = ? AND dealerSchedule = ? LIMIT 1", array("null", date("d/m/Y")));
												foreach ($stmtSearchMasterDealerCustomTwo as $keystmtSearchMasterDealerCustomTwo => $valuestmtSearchMasterDealerCustomTwo) {}
												$dealerNameTwo = $valuestmtSearchMasterDealerCustomTwo["dealerName"];
												
												$stmtUpdateMasterDealerCustomm = executeQueryInsertUpdateDelete("UPDATE master_dealer_custom SET dealerCount = ? WHERE dealerName = ? LIMIT 1", array("1", $dealerNameTwo));	
												$stmtGetPoint = executeQuery("SELECT modelPoint FROM master_point WHERE modelName = ? LIMIT 1",array($modelName));
												foreach ($stmtGetPoint as $keystmtGetPoint => $valuestmtGetPoint) {}
												$modelPoint = $valuestmtGetPoint["modelPoint"];

												$stmtInsert = executeQueryInsertUpdateDelete("INSERT INTO master_spk VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", array("", "", $dataFromMenu, $formType, $customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerDayOfBirth, $customerMonthOfBirth, $customerYearOfBirth, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerNameTwo, $spkType, $manPowerId, $modelName, $modelColor, $estimationReadyStock, $purchaseMethod, $leasingName, $downPayment, $tenor, $installmentPayment, $dayOfSurvey, $monthOfSurvey, $yearOfSurvey, $hourOfSurvey, $minuteOfSurvey, $surveyPhone, $surveyAddress, $spreadsheetsTimestamps, $postingName, $postingDateTime));
												$stmtInsertPoint = executeQueryInsertUpdateDelete("INSERT INTO master_point_calculate VALUES(?, ?, ?, ?, ?, ?)", array("", $manPowerId, $modelName, $modelPoint, $postingName, $postingDateTime));

												if ($stmtInsert == TRUE && $stmtInsertPoint == TRUE) 
												{

													echo $goToPrint;
													ValidSuccess();
													
												}
												else
												{

													InvalidCannotInsertOrUpdateOrDelete();
													
												}

											}
											else
											{

												$stmtUpdateMasterDealerCustom = executeQueryInsertUpdateDelete("UPDATE master_dealer_custom SET dealerCount = ? WHERE dealerName = ? LIMIT 1", array("1", $dealerNameOne));		
												$stmtGetPoint = executeQuery("SELECT modelPoint FROM master_point WHERE modelName = ? LIMIT 1",array($modelName));
												foreach ($stmtGetPoint as $keystmtGetPoint => $valuestmtGetPoint) {}
												$modelPoint = $valuestmtGetPoint["modelPoint"];

												$stmtInsert = executeQueryInsertUpdateDelete("INSERT INTO master_spk VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", array("", "", $dataFromMenu, $formType, $customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerDayOfBirth, $customerMonthOfBirth, $customerYearOfBirth, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerNameOne, $spkType, $manPowerId, $modelName, $modelColor, $estimationReadyStock, $purchaseMethod, $leasingName, $downPayment, $tenor, $installmentPayment, $dayOfSurvey, $monthOfSurvey, $yearOfSurvey, $hourOfSurvey, $minuteOfSurvey, $surveyPhone, $surveyAddress, $spreadsheetsTimestamps, $postingName, $postingDateTime));
												$stmtInsertPoint = executeQueryInsertUpdateDelete("INSERT INTO master_point_calculate VALUES(?, ?, ?, ?, ?, ?)", array("", $manPowerId, $modelName, $modelPoint, $postingName, $postingDateTime));

												if ($stmtInsert == TRUE && $stmtInsertPoint == TRUE) 
												{


													echo $goToPrint;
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

											$stmtGetPoint = executeQuery("SELECT modelPoint FROM master_point WHERE modelName = ? LIMIT 1",array($modelName));
											foreach ($stmtGetPoint as $keystmtGetPoint => $valuestmtGetPoint) {}
											$modelPoint = $valuestmtGetPoint["modelPoint"];

											$stmtInsert = executeQueryInsertUpdateDelete("INSERT INTO master_spk VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", array("", "", $dataFromMenu, $formType, $customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerDayOfBirth, $customerMonthOfBirth, $customerYearOfBirth, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerName, $spkType, $manPowerId, $modelName, $modelColor, $estimationReadyStock, $purchaseMethod, $leasingName, $downPayment, $tenor, $installmentPayment, $dayOfSurvey, $monthOfSurvey, $yearOfSurvey, $hourOfSurvey, $minuteOfSurvey, $surveyPhone, $surveyAddress, $spreadsheetsTimestamps, $postingName, $postingDateTime));
											$stmtInsertPoint = executeQueryInsertUpdateDelete("INSERT INTO master_point_calculate VALUES(?, ?, ?, ?, ?, ?)", array("", $manPowerId, $modelName, $modelPoint, $postingName, $postingDateTime));

											if ($stmtInsert == TRUE && $stmtInsertPoint == TRUE) 
											{

												echo $goToPrint;
												ValidSuccess();
												
											}
											else
											{

												InvalidCannotInsertOrUpdateOrDelete();
												
											}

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

								$stmtSelectSameValue = executeRowCount("SELECT * FROM master_spk WHERE customerGender = ? AND customerKtp = ? AND customerName = ? AND customerMobilePhone = ? AND customerDayOfBirth = ? AND customerMonthOfBirth = ? AND customerYearOfBirth = ? AND customerProvince = ? AND customerCity = ? AND customerDistrict = ? AND customerSubDistrict = ? AND customerDomicile = ? AND customerOccupation = ? AND customerEmail = ? AND boothType = ? AND dealerName = ? AND spkType = ? AND manPowerId = ? AND modelName = ? AND modelColor = ? AND estimationReadyStock = ? AND purchaseMethod = ? AND leasingName = ? AND downPayment = ? AND tenor = ? AND installmentPayment = ? AND dayOfSurvey = ? AND monthOfSurvey = ? AND yearOfSurvey = ? AND hourOfSurvey = ? AND minuteOfSurvey = ? AND surveyPhone = ? AND surveyAddress = ? LIMIT 1", array($customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerDayOfBirth, $customerMonthOfBirth, $customerYearOfBirth, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerName, $spkType, $manPowerId, $modelName, $modelColor, $estimationReadyStock, $purchaseMethod, "null", "null", "null", "null", "null", "null", "null", "null", "null", "null", "null"));

								if ($stmtSelectSameValue > 0) 
								{

									InvalidSameValue();

								}
								else
								{

									$stmtIdentifySalesType = executeQuery("SELECT salesType FROM master_man_power WHERE yamahaManPowerId = ? LIMIT 1", array($manPowerId));
									foreach ($stmtIdentifySalesType as $keystmtIdentifySalesType => $valuestmtIdentifySalesType) {}
									
									if ($valuestmtIdentifySalesType["salesType"] == "DBC" || $valuestmtIdentifySalesType["salesType"] == "SPG") 
									{

										$stmtSearchMasterDealerCustomOne = executeQuery("SELECT * FROM master_dealer_custom WHERE dealerCount = ? AND dealerSchedule = ? LIMIT 1", array("null", date("d/m/Y")));
										foreach ($stmtSearchMasterDealerCustomOne as $keystmtSearchMasterDealerCustomOne => $valuestmtSearchMasterDealerCustomOne) {}
										$dealerNameOne = $valuestmtSearchMasterDealerCustomOne["dealerName"];

										if ($dealerNameOne == "") 
										{

											$stmtUpdateMasterDealerCustomAll = executeQueryInsertUpdateDelete("UPDATE master_dealer_custom SET dealerCount = ?", array("null"));

											$stmtSearchMasterDealerCustomTwo = executeQuery("SELECT * FROM master_dealer_custom WHERE dealerCount = ? AND dealerSchedule = ? LIMIT 1", array("null", date("d/m/Y")));
											foreach ($stmtSearchMasterDealerCustomTwo as $keystmtSearchMasterDealerCustomTwo => $valuestmtSearchMasterDealerCustomTwo) {}
											$dealerNameTwo = $valuestmtSearchMasterDealerCustomTwo["dealerName"];
											
											$stmtUpdateMasterDealerCustomm = executeQueryInsertUpdateDelete("UPDATE master_dealer_custom SET dealerCount = ? WHERE dealerName = ? LIMIT 1", array("1", $dealerNameTwo));	
											$stmtGetPoint = executeQuery("SELECT modelPoint FROM master_point WHERE modelName = ? LIMIT 1",array($modelName));
											foreach ($stmtGetPoint as $keystmtGetPoint => $valuestmtGetPoint) {}
											$modelPoint = $valuestmtGetPoint["modelPoint"];

											$stmtInsert = executeQueryInsertUpdateDelete("INSERT INTO master_spk VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", array("", "", $dataFromMenu, $formType, $customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerDayOfBirth, $customerMonthOfBirth, $customerYearOfBirth, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerNameTwo, $spkType, $manPowerId, $modelName, $modelColor, $estimationReadyStock, $purchaseMethod, "null", "null", "null", "null", "null", "null", "null", "null", "null", "null", "null", $spreadsheetsTimestamps, $postingName, $postingDateTime));
											$stmtInsertPoint = executeQueryInsertUpdateDelete("INSERT INTO master_point_calculate VALUES(?, ?, ?, ?, ?, ?)", array("", $manPowerId, $modelName, $modelPoint, $postingName, $postingDateTime));

											if ($stmtInsert == TRUE && $stmtInsertPoint == TRUE) 
											{

												echo $goToPrint;
												ValidSuccess();
												
											}
											else
											{

												InvalidCannotInsertOrUpdateOrDelete();
												
											}

										}
										else
										{

											$stmtUpdateMasterDealerCustom = executeQueryInsertUpdateDelete("UPDATE master_dealer_custom SET dealerCount = ? WHERE dealerName = ? LIMIT 1", array("1", $dealerNameOne));		
											$stmtGetPoint = executeQuery("SELECT modelPoint FROM master_point WHERE modelName = ? LIMIT 1",array($modelName));
											foreach ($stmtGetPoint as $keystmtGetPoint => $valuestmtGetPoint) {}
											$modelPoint = $valuestmtGetPoint["modelPoint"];

											$stmtInsert = executeQueryInsertUpdateDelete("INSERT INTO master_spk VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", array("", "", $dataFromMenu, $formType, $customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerDayOfBirth, $customerMonthOfBirth, $customerYearOfBirth, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerNameOne, $spkType, $manPowerId, $modelName, $modelColor, $estimationReadyStock, $purchaseMethod, "null", "null", "null", "null", "null", "null", "null", "null", "null", "null", "null", $spreadsheetsTimestamps, $postingName, $postingDateTime));
											$stmtInsertPoint = executeQueryInsertUpdateDelete("INSERT INTO master_point_calculate VALUES(?, ?, ?, ?, ?, ?)", array("", $manPowerId, $modelName, $modelPoint, $postingName, $postingDateTime));

											if ($stmtInsert == TRUE && $stmtInsertPoint == TRUE) 
											{

												echo $goToPrint;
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

										$stmtGetPoint = executeQuery("SELECT modelPoint FROM master_point WHERE modelName = ? LIMIT 1",array($modelName));
										foreach ($stmtGetPoint as $keystmtGetPoint => $valuestmtGetPoint) {}
										$modelPoint = $valuestmtGetPoint["modelPoint"];

										$stmtInsert = executeQueryInsertUpdateDelete("INSERT INTO master_spk VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", array("", "", $dataFromMenu, $formType, $customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerDayOfBirth, $customerMonthOfBirth, $customerYearOfBirth, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerName, $spkType, $manPowerId, $modelName, $modelColor, $estimationReadyStock, $purchaseMethod, "null", "null", "null", "null", "null", "null", "null", "null", "null", "null", "null", $spreadsheetsTimestamps, $postingName, $postingDateTime));
										$stmtInsertPoint = executeQueryInsertUpdateDelete("INSERT INTO master_point_calculate VALUES(?, ?, ?, ?, ?, ?)", array("", $manPowerId, $modelName, $modelPoint, $postingName, $postingDateTime));

										if ($stmtInsert == TRUE && $stmtInsertPoint == TRUE) 
										{

											echo $goToPrint;
											ValidSuccess();
											
										}
										else
										{

											InvalidCannotInsertOrUpdateOrDelete();
											
										}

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
					isset($_POST["id"]) &&
					isset($_POST["customerGender"]) &&
					isset($_POST["customerKtp"]) &&
					isset($_POST["customerName"]) &&
					isset($_POST["customerMobilePhone"]) &&
					isset($_POST["customerDayOfBirth"]) &&
					isset($_POST["customerMonthOfBirth"]) &&
					isset($_POST["customerYearOfBirth"]) &&
					isset($_POST["customerProvince"]) &&
					isset($_POST["customerCity"]) &&
					isset($_POST["customerDistrict"]) &&
					isset($_POST["customerSubDistrict"]) &&
					isset($_POST["customerDomicile"]) &&
					//isset($_POST["customerOccupation"]) &&
					isset($_POST["customerEmail"]) &&
					isset($_POST["boothType"]) &&
					isset($_POST["dealerName"]) &&
					isset($_POST["spkType"]) &&
					isset($_POST["manPowerId"]) &&
					isset($_POST["modelName"]) &&
					isset($_POST["modelColor"]) &&
					isset($_POST["estimationReadyStock"]) &&
					isset($_POST["purchaseMethod"]) &&
					!empty($_POST["id"]) &&
					!empty($_POST["customerGender"]) &&
					!empty($_POST["customerKtp"]) &&
					!empty($_POST["customerName"]) &&
					!empty($_POST["customerMobilePhone"]) &&
					!empty($_POST["customerDayOfBirth"]) &&
					!empty($_POST["customerMonthOfBirth"]) &&
					!empty($_POST["customerYearOfBirth"]) &&
					!empty($_POST["customerProvince"]) &&
					!empty($_POST["customerCity"]) &&
					!empty($_POST["customerDistrict"]) &&
					!empty($_POST["customerSubDistrict"]) &&
					!empty($_POST["customerDomicile"]) &&
					//!empty($_POST["customerOccupation"]) &&
					!empty($_POST["customerEmail"]) &&
					!empty($_POST["boothType"]) &&
					!empty($_POST["dealerName"]) &&
					!empty($_POST["spkType"]) &&
					!empty($_POST["manPowerId"]) &&
					!empty($_POST["modelName"]) &&
					!empty($_POST["modelColor"]) &&
					!empty($_POST["estimationReadyStock"]) &&
					!empty($_POST["purchaseMethod"])
				) 
			{

				$jsonObject = $_POST["parseArrayResultHide"];
				$jsonObject = json_decode($jsonObject);
				$customerBirthdayExplode = explode("/", $jsonObject->customerBirthday);

	            $id            			= $_POST["id"];
	            $dataFromMenu         	= "ARRAY PARSE"; //strtoupper($_POST["dataFromMenu"]);
	            $formType         		= "SPK"; //strtoupper($_POST["formType"]);
	            $customerGender         = strtoupper($_POST["customerGender"]);
	            $customerKtp            = strtoupper($_POST["customerKtp"]);
	            $customerName   		= strtoupper($_POST["customerName"]);
	            $customerMobilePhone    = strtoupper($_POST["customerMobilePhone"]);
	            $customerDayOfBirth     = strtoupper($_POST["customerDayOfBirth"]);
	            $customerMonthOfBirth 	= strtoupper($_POST["customerMonthOfBirth"]);
	            $customerYearOfBirth    = strtoupper($_POST["customerYearOfBirth"]);
	            $customerProvince       = strtoupper($_POST["customerProvince"]);
	            $customerCity           = strtoupper($_POST["customerCity"]);
	            $customerDistrict       = strtoupper($_POST["customerDistrict"]);
	            $customerSubDistrict    = strtoupper($_POST["customerSubDistrict"]);;
	            $customerDomicile       = strtoupper($_POST["customerDomicile"]);;
	            $customerOccupation     = "null"; //strtoupper($_POST["customerOccupation"]);
	            $customerEmail         	= strtoupper($_POST["customerEmail"]);;
	            $boothType              = strtoupper($_POST["boothType"]);
	            $dealerName             = strtoupper($_POST["dealerName"]);
	            $spkType             	= strtoupper($_POST["spkType"]);
	            $manPowerId           	= strtoupper($_POST["manPowerId"]);
	            $modelName              = strtoupper($_POST["modelName"]);
	            $modelColor             = strtoupper($_POST["modelColor"]);
	            $estimationReadyStock   = strtoupper($_POST["estimationReadyStock"]);
	            $purchaseMethod        	= strtoupper($_POST["purchaseMethod"]);;
	            $leasingName            = strtoupper($_POST["leasingName"]);;
	            $downPayment            = strtoupper($_POST["downPayment"]);
	            $tenor     	 			= strtoupper($_POST["tenor"]);
	            $installmentPayment     = strtoupper($_POST["installmentPayment"]);
	            $dayOfSurvey     	  	= strtoupper($_POST["dayOfSurvey"]);
	            $monthOfSurvey      	= strtoupper($_POST["monthOfSurvey"]);
	            $yearOfSurvey           = date("Y");
	            $hourOfSurvey           = strtoupper($_POST["hourOfSurvey"]);
	            $minuteOfSurvey         = strtoupper($_POST["minuteOfSurvey"]);
	            $surveyPhone            = "null"; //strtoupper($_POST["surveyPhone"]);
	            $surveyAddress          = "null"; //strtoupper($_POST["surveyAddress"]);
	            $spreadsheetsTimestamps	= strtoupper($jsonObject->spreadsheetsTimestamps);
	            $postingName          	= $_SESSION["signIn"]["full_name"];
	            $postingDateTime        = null;

	            $stmtSelectSalesId = executeRowCount("SELECT * FROM master_man_power WHERE yamahaManPowerId = ?", array($manPowerId));

				if ($stmtSelectSalesId > 0) 
				{

						if ($_POST["purchaseMethod"] == "CREDIT") 
						{
								
							$stmtSelectSameValue = executeRowCount("SELECT * FROM master_spk WHERE id = ? AND customerGender = ? AND customerKtp = ? AND customerName = ? AND customerMobilePhone = ? AND customerDayOfBirth = ? AND customerMonthOfBirth = ? AND customerYearOfBirth = ? AND customerProvince = ? AND customerCity = ? AND customerDistrict = ? AND customerSubDistrict = ? AND customerDomicile = ? AND customerOccupation = ? AND customerEmail = ? AND boothType = ? AND dealerName = ? AND spkType = ? AND manPowerId = ? AND modelName = ? AND modelColor = ? AND estimationReadyStock = ? AND purchaseMethod = ? AND leasingName = ? AND downPayment = ? AND tenor = ? AND installmentPayment = ? AND dayOfSurvey = ? AND monthOfSurvey = ? AND yearOfSurvey = ? AND hourOfSurvey = ? AND minuteOfSurvey = ? AND surveyPhone = ? AND surveyAddress = ? LIMIT 1", array($id, $customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerDayOfBirth, $customerMonthOfBirth, $customerYearOfBirth, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerName, $spkType, $manPowerId, $modelName, $modelColor, $estimationReadyStock, $purchaseMethod, $leasingName, $downPayment, $tenor, $installmentPayment, $dayOfSurvey, $monthOfSurvey, $yearOfSurvey, $hourOfSurvey, $minuteOfSurvey, $surveyPhone, $surveyAddress));

							if ($stmtSelectSameValue > 0) 
							{

								InvalidSameValue();

							}
							else
							{

								$stmtInsert = executeQueryInsertUpdateDelete("UPDATE master_spk SET customerGender = ?, customerKtp = ?, customerName = ?, customerMobilePhone = ?, customerDayOfBirth = ?, customerMonthOfBirth = ?, customerYearOfBirth = ?, customerProvince = ?, customerCity = ?, customerDistrict = ?, customerSubDistrict = ?, customerDomicile = ?, customerOccupation = ?, customerEmail = ?, boothType = ?, dealerName = ?, spkType = ?, manPowerId = ?, modelName = ?, modelColor = ?, estimationReadyStock = ?, purchaseMethod = ?, leasingName = ?, downPayment = ?, tenor = ?, installmentPayment = ?, dayOfSurvey = ?, monthOfSurvey = ?, yearOfSurvey = ?, hourOfSurvey = ?, minuteOfSurvey = ?, surveyPhone = ?, surveyAddress = ? WHERE id = ? LIMIT 1", array($customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerDayOfBirth, $customerMonthOfBirth, $customerYearOfBirth, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerName, $spkType, $manPowerId, $modelName, $modelColor, $estimationReadyStock, $purchaseMethod, $leasingName, $downPayment, $tenor, $installmentPayment, $dayOfSurvey, $monthOfSurvey, $yearOfSurvey, $hourOfSurvey, $minuteOfSurvey, $surveyPhone, $surveyAddress, $id));
									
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
						else if ($_POST["purchaseMethod"] == "CASH")
						{

							$stmtSelectSameValue = executeRowCount("SELECT * FROM master_spk WHERE id = ? AND customerGender = ? AND customerKtp = ? AND customerName = ? AND customerMobilePhone = ? AND customerDayOfBirth = ? AND customerMonthOfBirth = ? AND customerYearOfBirth = ? AND customerProvince = ? AND customerCity = ? AND customerDistrict = ? AND customerSubDistrict = ? AND customerDomicile = ? AND customerOccupation = ? AND customerEmail = ? AND boothType = ? AND dealerName = ? AND spkType = ? AND manPowerId = ? AND modelName = ? AND modelColor = ? AND estimationReadyStock = ? AND purchaseMethod = ? AND leasingName = ? AND downPayment = ? AND tenor = ? AND installmentPayment = ? AND dayOfSurvey = ? AND monthOfSurvey = ? AND yearOfSurvey = ? AND hourOfSurvey = ? AND minuteOfSurvey = ? AND surveyPhone = ? AND surveyAddress = ? LIMIT 1", array($id, $customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerDayOfBirth, $customerMonthOfBirth, $customerYearOfBirth, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerName, $spkType, $manPowerId, $modelName, $modelColor, $estimationReadyStock, $purchaseMethod, "null", "null", "null", "null", "null", "null", "null", "null", "null", "null", "null"));

							if ($stmtSelectSameValue > 0) 
							{

								InvalidSameValue();
								
							}
							else
							{

								$stmtInsert = executeQueryInsertUpdateDelete("UPDATE master_spk SET customerGender = ?, customerKtp = ?, customerName = ?, customerMobilePhone = ?, customerDayOfBirth = ?, customerMonthOfBirth = ?, customerYearOfBirth = ?, customerProvince = ?, customerCity = ?, customerDistrict = ?, customerSubDistrict = ?, customerDomicile = ?, customerOccupation = ?, customerEmail = ?, boothType = ?, dealerName = ?, spkType = ?, manPowerId = ?, modelName = ?, modelColor = ?, estimationReadyStock = ?, purchaseMethod = ?, leasingName = ?, downPayment = ?, tenor = ?, installmentPayment = ?, dayOfSurvey = ?, monthOfSurvey = ?, yearOfSurvey = ?, hourOfSurvey = ?, minuteOfSurvey = ?, surveyPhone = ?, surveyAddress = ? WHERE id = ?", array($customerGender, $customerKtp, $customerName, $customerMobilePhone, $customerDayOfBirth, $customerMonthOfBirth, $customerYearOfBirth, $customerProvince, $customerCity, $customerDistrict, $customerSubDistrict, $customerDomicile, $customerOccupation, $customerEmail, $boothType, $dealerName, $spkType, $manPowerId, $modelName, $modelColor, $estimationReadyStock, $purchaseMethod, "null", "null", "null", "null", "null", "null", "null", "null", "null", "null", "null", $id));
									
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

					InvalidCustom("sales Id not Found. Please contact IT");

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