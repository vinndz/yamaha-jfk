<?php
@session_start(); 
require "app/function.php";
require_once 'public/assets/vendor/php/phpexcelnew/vendor/autoload.php';

//include the file that loads the PhpSpreadsheet classes
//include the classes needed to create and write .xlsx file
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$leasingNameCrypt = $_SESSION["sessionLeasing"]["leasingNameCrypt"];
$leasinngName = $_SESSION["sessionLeasing"]["leasingName"];

	if ($leasingNameCrypt !== "" && $leasinngName !== "") 
	{
 
		if (AntiSqlInjection($_GET["exportType"]) == "ExportRawData") 
		{

			//ini_set('max_execution_time', 0);//unlimited time for - Maximum execution time of 30 seconds exceeded
			//set_time_limit(0);//unlimited time for - Maximum execution time of 30 seconds exceeded

			error_reporting(E_ALL);
			//object of the Spreadsheet class to create the excel data
			$spreadsheet = new Spreadsheet();
					
			$spreadsheet->getProperties()->setCreator("@yozzeemos")
											->setLastModifiedBy("@yozzeemos")
											->setTitle("@yozzeemos")
											->setSubject("@yozzeemos")
											->setDescription("@yozzeemos")
											->setKeywords("@yozzeemos")
											->setCategory("@yozzeemos");

			$spreadsheet->getDefaultStyle()->getFont()->setName('Arial')
														->setSize(8);

			$spreadsheet->getDefaultStyle()->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT)
															->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

			$spreadsheet->getDefaultStyle()->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
														->getStartColor()->setRGB('ffffff');

			$spreadsheet->setActiveSheetIndex(0)->getStyle('A1:ZZ15')->getFont()->setBold(true);
			$spreadsheet->setActiveSheetIndex(0)->getStyle('A15:ZZ15')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
			$spreadsheet->setActiveSheetIndex(0)->getStyle('A15:ZZ15')->getFill()->getStartColor()->setRGB('cccccc');
													
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A7', 'Fullname : ' . $leasinngName);
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A8', 'Download Date : ' . date('j F Y'));                           
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A9', 'Download Time : ' . date('H:i:s')); 

			$spreadsheet->setActiveSheetIndex(0)
						->setCellValue('A15', 'Id')
						->setCellValue('B15', 'spkType')
						->setCellValue('C15', 'boothType')
						->setCellValue('D15', 'customerAvailable')
						->setCellValue('E15', 'spkNo')
						->setCellValue('F15', 'dataFromMenu')

						->setCellValue('G15', 'customerEmail')
						->setCellValue('H15', 'customerGender')
						->setCellValue('I15', 'customerKtp')
						->setCellValue('J15', 'customerName')
						->setCellValue('K15', 'customerMobilePhone')
						->setCellValue('L15', 'customerBirthday')
						->setCellValue('M15', 'customerProvince')
						->setCellValue('N15', 'customerCity')
						->setCellValue('O15', 'customerDistrict')
						->setCellValue('P15', 'customerSubDistrict')
						->setCellValue('Q15', 'customerDomicile')
						->setCellValue('R15', 'customerOccupation')

						->setCellValue('S15', 'manPowerId')
						->setCellValue('T15', 'manPowerName')
						->setCellValue('U15', 'dealerCode')
						->setCellValue('V15', 'dealerName')
						->setCellValue('W15', 'modelName')
						->setCellValue('X15', 'modelColor')

						->setCellValue('Y15', 'purchaseMethod')
						->setCellValue('Z15', 'leasingName')
						->setCellValue('AA15', 'downPayment')
						->setCellValue('AB15', 'tenor')
						->setCellValue('AC15', 'installmentPayment')
                        
						->setCellValue('AD15', 'spreadsheetsTimestamps')
						->setCellValue('AE15', 'postingDateTime');


			if (isset($_GET["forAction"]) && $_GET["forAction"] == "actionForExportRawDataDaily") 
			{

				$querySelect = executeQuery("SELECT * FROM 
                                            master_spk
											WHERE leasingName = ? AND DATE_FORMAT(postingDateTime, '%d/%m/%Y') = ?
											ORDER BY id DESC", array($leasinngName, date("d/m/Y")));

			}
			else if (isset($_GET["forAction"]) && $_GET["forAction"] == "actionForExportRawDataAll")
			{

				$querySelect = executeQuery("SELECT * FROM 
                                            master_spk
											WHERE leasingName = ?
											ORDER BY id DESC", array($leasinngName));

			} 
			else
			{

			}

			$i = 16;

			foreach ($querySelect as $key => $querySelectResult) 
			{

				$spreadsheet->setActiveSheetIndex(0)		                
							->setCellValue("A".$i, strtoupper($querySelectResult["id"]))
							->setCellValue("B".$i, strtoupper($querySelectResult["spkType"]))
							->setCellValue("C".$i, strtoupper($querySelectResult["boothType"]))
							->setCellValue("D".$i, strtoupper($querySelectResult["customerAvailable"]))
							->setCellValue("E".$i, strtoupper($querySelectResult["spkNo"]))
							->setCellValue("F".$i, strtoupper($querySelectResult["dataFromMenu"]))

							->setCellValue("G".$i, strtoupper($querySelectResult["customerEmail"]))
							->setCellValue("H".$i, strtoupper($querySelectResult["customerGender"]))
							->setCellValue("I".$i, strtoupper($querySelectResult["customerKtp"]))
							->setCellValue("J".$i, strtoupper($querySelectResult["customerName"]))
							->setCellValue("K".$i, strtoupper($querySelectResult["customerMobilePhone"]))
							->setCellValue("L".$i, strtoupper($querySelectResult["customerBirthday"]))
							->setCellValue("M".$i, strtoupper($querySelectResult["customerProvince"]))
							->setCellValue("N".$i, strtoupper($querySelectResult["customerCity"]))
							->setCellValue("O".$i, strtoupper($querySelectResult["customerDistrict"]))
							->setCellValue("P".$i, strtoupper($querySelectResult["customerSubDistrict"]))
							->setCellValue("Q".$i, strtoupper($querySelectResult["customerDomicile"]))
							->setCellValue("R".$i, strtoupper($querySelectResult["customerOccupation"]))

							->setCellValue("S".$i, strtoupper($querySelectResult["manPowerId"]))
							->setCellValue("T".$i, strtoupper($querySelectResult["manPowerName"]))
							->setCellValue("U".$i, strtoupper($querySelectResult["dealerCode"]))
							->setCellValue("V".$i, strtoupper($querySelectResult["dealerName"]))
							->setCellValue("W".$i, strtoupper($querySelectResult["modelName"]))
							->setCellValue("X".$i, strtoupper($querySelectResult["modelColor"]))

							->setCellValue("Y".$i, strtoupper($querySelectResult["purchaseMethod"]))
							->setCellValue("Z".$i, strtoupper($querySelectResult["leasingName"]))
							->setCellValue("AA".$i, strtoupper($querySelectResult["downPayment"]))
							->setCellValue("AB".$i, strtoupper($querySelectResult["tenor"]))
							->setCellValue("AC".$i, strtoupper($querySelectResult["installmentPayment"]))

							->setCellValue("AD".$i, strtoupper($querySelectResult["spreadsheetsTimestamps"]))
							->setCellValue("AE".$i, strtoupper($querySelectResult["postingDateTime"]));

				$i++;
					
			}
						
			$writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			$_GET["forAction"] == "actionForExportRawDataAll" ? header('Content-Disposition: attachment;filename=' . date("Ymd") . " - " . date("His") . '-rawAll.xlsx') : header('Content-Disposition: attachment;filename=' . date("Ymd") . " - " . date("His") . '-rawDaily.xlsx');
			//header('Content-Disposition: attachment;filename=' . date("Ymd") . " - " . date("His") . '-rawDaily.xlsx');
			header('Cache-Control: max-age=0');
			// If you're serving to IE 9, then the following may be needed
			header('Cache-Control: max-age=1');
			// If you're serving to IE over SSL, then the following may be needed
			header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
			header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
			header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
			header('Pragma: public'); // HTTP/1.0
			$writer->save("php://output");
			exit();

		}
		else
		{
			InvalidChangesInspectElement();
		}
  
	}
	else
	{
?>
		<script type='text/javascript'>
			$(document).scrollTop($(document).height());
			window.close()
		</script>

<?php

	}
  		
?>