<?php
@session_start(); 
require "../../../../../app/function.php";
require_once "../../../../assets/vendor/php/dompdf/vendor/autoload.php";
isLoggedInPublic(); 
use Dompdf\Dompdf;
$dompdf = new Dompdf();

	$stmtSelect = executeQuery("SELECT * FROM master_spk WHERE spkNo = ? AND customerKtp = ? AND manPowerId = ? LIMIT 1", array($_GET["dateTime"], $_GET["customerKtp"], $_GET["manPowerId"]));
	//foreach ($stmtSelectNew as $keystmtSelectNew => $valuestmtSelectNew) {}
	foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {}

	$stmtSelectManPowerPhone = executeQuery("SELECT mobilePhone FROM master_man_power WHERE yamahaManPowerId = ? LIMIT 1", array($valuestmtSelect["manPowerId"]));
	foreach ($stmtSelectManPowerPhone as $keystmtSelectManPowerPhone => $valuestmtSelectManPowerPhone) {}

	$stmtSelectManPowerEmail = executeQuery("SELECT email FROM master_man_power WHERE yamahaManPowerId = ? LIMIT 1", array($valuestmtSelect["manPowerId"]));
	foreach ($stmtSelectManPowerEmail as $keystmtSelectManPowerEmail => $valuestmtSelectManPowerEmail) {}

	if ($valuestmtSelect["purchaseMethod"] == "CASH") 
	{
		
	}
	else if ($valuestmtSelect["purchaseMethod"] == "CREDIT") 
	{
		$getMailLeasing = executeQuery("SELECT leasingName, leasingEmail FROM master_leasing WHERE leasingName = ? LIMIT 1", array($valuestmtSelect["leasingName"]));
		foreach ($getMailLeasing as $keygetMailLeasing => $valuegetMailLeasing) {}
	}
?>



<?php
	$leasingName 			= $valuestmtSelect["purchaseMethod"] == "CASH" ? "" : $valuestmtSelect["leasingName"]; 
	$downPayment 			= $valuestmtSelect["purchaseMethod"] == "CASH" ? "" : rupiahFormat($valuestmtSelect["downPayment"]);
	$tenor 					= $valuestmtSelect["purchaseMethod"] == "CASH" ? "" : $valuestmtSelect["tenor"];
	$installmentPayment 	= $valuestmtSelect["purchaseMethod"] == "CASH" ? "" : rupiahFormat($valuestmtSelect["installmentPayment"]);

	//$identifyTandaJadi		=  $valuestmtSelect["modelName"] == "NMAX NEO" || $valuestmtSelect["modelName"] == "NMAX NEO S" || $valuestmtSelect["modelName"] == "NMAX -TURBO-" || $valuestmtSelect["modelName"] == "NMAX -TURBO- TECH MAX" || $valuestmtSelect["modelName"] == "NMAX -TURBO- TECH MAX ULTIMATE" ? "Rp 500.000, 00" : "Rp 100.000, 00" ;

	//$identifyTandaJadi		=  $valuestmtSelect["modelName"] == "NMAX NEO" || $valuestmtSelect["modelName"] == "NMAX NEO S" ? "Rp 300.000, 00" : ($valuestmtSelect["modelName"] == "NMAX -TURBO-" || $valuestmtSelect["modelName"] == "NMAX -TURBO- TECH MAX" || $valuestmtSelect["modelName"] == "NMAX -TURBO- TECH MAX ULTIMATE" ? "Rp 500.000, 00" : "Rp 100.000, 00");


	// SET 1JT ATAU 100K
	if ($valuestmtSelect["modelName"] == "NEW XMAX TECH MAX" && $valuestmtSelect["modelColor"] == "ABU-ABU") {
		$harga = "Rp 1.000.000,00";
	} else {
		$harga = "Rp 100.000,00";
	}


	$htmlPrint = '
	<!DOCTYPE html>
	<html lang="en">
		<head>
			<meta charset="utf-8">
			<meta http-equiv="X-UA-Compatible" content="IE=edge">
			<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=yes">
			<meta name="description" content="">
			<meta name="author" content="">

			<!-- Custom styles bootstrap original for this template by sb admin-->
			<link href="'. baseCssPublic .'/bootstrap.php" rel="stylesheet">

			<!-- Custom styles by yozze for this template-->
			<link href="'. baseCssPublic .'/customGlobal.php" rel="stylesheet">

			<style type="text/css">
			
				@page { 
					size: A4;
				}

				#lunas {
					width: 90%;
					padding: 50px;
					text-align: center;
					font-family: "Helvetica" !important;
					border: 12px solid #1cc88a;
					position: absolute;
					top: 50%;
					z-index: 999;
					opacity: 0.2;
					font-size: 90px;
					border-radius: 10px;
					font-weight: 700;
					color: #1cc88a;
					transform: rotate(-30deg);
					outline: 6px solid #1cc88a;
				}

				#ketentuan {
					line-height: 1.2;
				}

				.card {
					border: 1px solid #23395d;
				}

				.card-header {
					background: #23395d;
					border-bottom: none !important;
				}

				.card-header h6 {
					color: #fff;
				}

				.card-body h6 {
					font-size: 13px !important;
				}

				.heightCustom {
					padding-top: 10px;
					height: 50px;
				}

				body {
					color: #000 !important;
					line-height: 1.4 !important;
					width: 1445px !important;
					font-family: "NunitoMedium" !important;
				}

				body, table, td, th, tr, thead, tbody, p {
					font-family: "NunitoMedium" !important;
				}

				h1, h2, h3, h4, h5, h6 {
					font-family: "NunitoBold" !important;
				}

				#notes {
					font-family: "NunitoBold" !important;
					font-size: 18px;
					margin-top: 5px;
					padding: 0;
					width: 1450px !important;
				}

				h4 {
					margin-bottom: 0;
					padding-bottom: 0;
				}

				h5 {
					font-size: 30px;
				}

				h6 {
					font-size: 28px;
				}

				.container {
					margin-right: 50px;
					margin-left: 50px;
				}
				#headerLogo {
					width: 500px;
				}
				#headerDescription {
					font-size: 22px !important;
					color: #000 !important;
					line-height: 1 !important;
					width: 950px !important;
					text-align: right;
				}

				table {
					width: 1450px !important;
					margin-top: 20px; 
				}

				table.rounded-corners {
					/* Change these properties */
					border: 1px solid #23395d;
					border-radius: 10px;
				
					/* Dont change these properties */
					border-spacing: 0;
					border-collapse: separate;
					/*border: var(--border);*/
					overflow: hidden;
				}
				
				/* Apply a border to the right of all but the last column */
				table.rounded-corners th:not(:last-child),
				table.rounded-corners td:not(:last-child) {
					border-right: var(--border);
				}
				
				/* Apply a border to the bottom of all but the last row */
				table.rounded-corners>thead>tr:not(:last-child)>th,
				table.rounded-corners>thead>tr:not(:last-child)>td,
				table.rounded-corners>tbody>tr:not(:last-child)>th,
				table.rounded-corners>tbody>tr:not(:last-child)>td,
				table.rounded-corners>tfoot>tr:not(:last-child)>th,
				table.rounded-corners>tfoot>tr:not(:last-child)>td,
				table.rounded-corners>tr:not(:last-child)>td,
				table.rounded-corners>tr:not(:last-child)>th,
				table.rounded-corners>thead:not(:last-child),
				table.rounded-corners>tbody:not(:last-child),
				table.rounded-corners>tfoot:not(:last-child) {
					border-bottom: var(--border);
				}
				
				.tableText {
					font-size: 22px !important;
					color: #000 !important;
					line-height: 1.1 !important;
					padding-left: 20px;
					padding-right: 20px;
				}

				.tableKey {
					width: 370px;			
				}

				.tableDoubleDot {
					width: 3px;
				}

				.tableColumnCustom {
					width: 330px;
					height: 150px;
				}

				.tableCustomPaddingLeft20 {
					padding-left: 20px;
				}

				.tableCustomBackground23395d {
					background: #23395d;
					color: #fff;
					text-align: center;
				}

				.tableCentered {
					text-align: center;
					vertical-align: middle;
				}

				th {
					background: #23395d;
					color: #fff;
					padding-left: 20px;
					padding-right: 20px;
				}

				.row {
					position:relative;
				}
					
				.column {
					float: left;
					margin-right:13px;
					margin-left:25px;
				}
				
				/* Clearfix (clear floats) */
				.row::after {
					content: "";
					clear: both !important;
					display: block;
					position: relative;
				}

				#footer {
					margin-top: 0px;
					font-size: 14px;
					position: relative;
				}

				#footer::after {
					content: "";
					clear: both !important;
					display: block;
					position: relative;
				}

				.apps-col {
					text-align: center;
					margin-right: 20px;
					width: 100px !important;
					float: left;
					font-family: "NunitoBold" !important;
				}			

			</style>
		</head>
		<body>
			<div id="lunas">
				** Tanda Jadi Lunas
			</div>
			<div class="container">
				<div style="margin-top: -10px;">
				
					<table>
						<thead></thead>
						<tbody>
							<tr>
								<td id="headerLogo"><img width="250px" src="'. baseImagesPublic .'/yimm-logo-black.png"></td>
								<td id="headerDescription">
									<h4>Formulir Pemesanan Sepeda Motor</h4>
										Pameran: IIMS ' . date("Y") . ' &#8226; '. 'Tanggal: ' .  date("d/m/Y") . 
										'<br/> Dealer: ' . $valuestmtSelect["dealerName"] . 
										' &#8226; Sales: ' . $valuestmtSelect["manPowerId"] . ' / ' . $valuestmtSelect["manPowerName"] .
								'</td>
							</tr>
						</tbody>
					</table>

					<table class="rounded-corners" style="padding-bottom:20px">
						<thead>
							<th colspan="3"><h6>Informasi Pembeli</h6></th>
						</thead>
						<tbody>
							<tr>
								<td class="tableText tableKey">No. KTP / Email</td>
								<td class="tableText tableDoubleDot">:</td>
								<td class="tableText">' . $valuestmtSelect["customerKtp"] . " / " . $valuestmtSelect["customerEmail"] . '</td>
							</tr>
							<tr>
								<td class="tableText tableKey">Nama</td>
								<td class="tableText tableDoubleDot">:</td>
								<td class="tableText">' . $valuestmtSelect["customerName"] . '</td>
							</tr>
							<tr>
								<td class="tableText tableKey">Tanggal Lahir</td>
								<td class="tableText tableDoubleDot">:</td>
								<td class="tableText">' . $valuestmtSelect["customerBirthday"] . '</td>
							</tr>
							<tr>
								<td class="tableText tableKey">Alamat</td>
								<td class="tableText tableDoubleDot">:</td>
								<td class="tableText">' . $valuestmtSelect["customerDomicile"] . '</td>
							</tr>
							<tr>
								<td class="tableText tableKey">Provinsi / Kota</td>
								<td class="tableText tableDoubleDot">:</td>
								<td class="tableText">' . $valuestmtSelect["customerProvince"] . ' / ' .  $valuestmtSelect["customerCity"] . '</td>
							</tr>
							<tr>
								<td class="tableText tableKey">Kelurahan / Kecamatan</td>
								<td class="tableText tableDoubleDot">:</td>
								<td class="tableText">' . $valuestmtSelect["customerDistrict"] . ' / ' . $valuestmtSelect["customerSubDistrict"] . '</td>
							</tr>
							<tr>
								<td class="tableText tableKey">No. Handphone</td>
								<td class="tableText tableDoubleDot">:</td>
								<td class="tableText">' . $valuestmtSelect["customerMobilePhone"] . '</td>
							</tr>
						</tbody>
					</table>

					<table class="rounded-corners" style="padding-bottom:20px">
						<thead>
							<th colspan="3"><h6>Informasi Pembayaran</h6></th>
						</thead>
						<tbody>
							<tr>
								<td class="tableText tableKey">Tanda Jadi</td>
								<td class="tableText tableDoubleDot">:</td>
								<td class="tableText">
                                    : ' . $harga . '
                                </td>
							</tr>
							<tr>
								<td class="tableText tableKey">Type Sepeda Motor</td>
								<td class="tableText tableDoubleDot">:</td>
								<td class="tableText">' . $valuestmtSelect["modelName"] . ' / ' . $valuestmtSelect["modelColor"] . '</td>
							</tr>
							<tr>
								<td class="tableText tableKey">Type Pembelian</td>
								<td class="tableText tableDoubleDot">:</td>
								<td class="tableText">' . $valuestmtSelect["purchaseMethod"] . '</td>
							</tr>
							<tr>
								<td class="tableText tableKey">Leasing</td>
								<td class="tableText tableDoubleDot">:</td>
								<td class="tableText">' . $leasingName . '</td>
							</tr>
							<tr>
								<td class="tableText tableKey">Down Payment</td>
								<td class="tableText tableDoubleDot">:</td>
								<td class="tableText">' . $downPayment . '</td>
								</tr>
							<tr>
								<td class="tableText tableKey">Tenor</td>
								<td class="tableText">:</td>
								<td class="tableText">' . $tenor . '</td>
							</tr>
							<tr>
								<td class="tableText tableKey">Angsuran Per Bulan</td>
								<td class="tableText tableDoubleDot">:</td>
								<td class="tableText">' . $installmentPayment . '</td>
							</tr>
							<tr>
								<td class="tableText">Nama Dealer</td>
								<td class="tableText tableDoubleDot">:</td>
								<td class="tableText">' . $valuestmtSelect["dealerName"] . '</td>
							</tr>
							<tr>
								<td class="tableText tableKey">Nama Sales / No. Handphone Sales</td>
								<td class="tableText tableDoubleDot">:</td>
								<td class="tableText">' . $valuestmtSelect["manPowerName"] . ' / ' . $valuestmtSelectManPowerPhone["mobilePhone"] . '</td>
							</tr>

						</tbody>
					</table>

					<div class="row">
						<div class="column">
							<table class="rounded-corners" style="width:300px !important;">
								<thead></thead>
								<tbody>
									<tr>
										<td class="tableColumnCustom tableCentered">' . $valuestmtSelect["customerName"] . '</td>
									</tr>
									<tr>
										<td class="tableCustomBackground23395d"><h6>Konsumen</h6></td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="column">
							<table class="rounded-corners" style="width:300px !important;">
								<thead></thead>
								<tbody>
									<tr>
										<td class="tableColumnCustom tableCentered">' . $valuestmtSelect["manPowerName"] . '<br/>' . $valuestmtSelect["dealerName"] . '</td>
									</tr>
									<tr>
										<td class="tableCustomBackground23395d"><h6>Salesman &#8226; Dealer</h6></td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="column">
							<table class="rounded-corners" style="width:300px !important;">
								<thead></thead>
								<tbody>
									<tr>
										<td class="tableColumnCustom"></td>
									</tr>
									<tr>
										<td class="tableCustomBackground23395d"><h6>Stempel Dealer</h6></td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="column">
							<table class="rounded-corners" style="width:300px !important;">
								<thead></thead>
								<tbody>
									<tr>
										<td class="tableColumnCustom"></td>
									</tr>
									<tr>
										<td class="tableCustomBackground23395d"><h6>Petugas Registrasi</h6></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>

					<table class="rounded-corners">
						<thead>
							<th><h6>Ketentuan</h6></th>
						</thead>
						<tbody>
							<tr>
								<td class="tableCustomPaddingLeft20">
									<h5>Terms of service</h5>
								</td>
							</tr>
							<tr>
								<td class="tableText">
									<ol>
										<li>Tanda jadi tidak dapat di kembalikan apabila ada pembatalan dari pihak konsumen maupun kredit dari pihak leasing.</li>
										<li>Pengiriman sepeda motor dilakukan apabila sepeda motor ready stock, dan setelah ada persetujuan dari pihak leasing apabila pembelian secara kredit.</li>
										<li>Harga Discount dan spesifikasi dapat berubah sewaktu-waktu, apabila ada perubahan dari PT. Yamaha Indonesia Motor Manufacturing.</li>
									</ol>
								</td>
							</tr>
							<tr>
								<td class="tableCustomPaddingLeft20">
									<h5>Dengan ini saya menyatakan:</h5>
								</td>
							</tr>
							<tr>
								<td class="tableText">
									<ol>
										<li>Informasi & dokumen dalam Surat Pemesanan Kendaraan ini adalah benar & lengkap. Saya memahami bahwa PT. Yamaha Indonesia Motor Manufacturing berhak sepenuhnya menyetujui/menolak pemesanan sepeda motor ini dengan alasan apapun tanpa kewajiban menerangkan alasan/penjelasan penolakan kepada saya selaku calon pelanggan.</li>
										<li>Dealer resmi Yamaha telah memberikan penjelasan yang cukup tentang karakteristik & spesifikasi sepeda motor yang akan saya beli, dan saya telah memahami segala konsekuensi pemakaian sepeda motor termasuk manfaat, resiko dan biaya-biaya sesuai dengan panduan pada Buku Petunjuk Pemilik dan Buku Garansi dan Perawatan.</li>
										<li>Saya setuju bahwa PT. Yamaha Indonesia Motor Manufacturing sepenuhnya berhak atas informasi dan dokumen pribadi saya untuk digunakan sepenuhnya untuk kepentingan PT. Yamaha Indonesia Motor Manufacturing.</li>
										<li>Saya bersedia di hubungi untuk penawaran program dari leasing.</li>
									</ol> 
								</td>
							</tr>
						</tbody>
					</table>
					
					<div id="notes">*Dokumen dan Tanda Tangan Elektronik ini sah dan di proses melalui komputer. Tercetak pada tanggal: ' . date("d/m/Y") . ' - ' . date("H:i:s") .'</div>
					
					<div id="footer">
						<div class="apps-col">
							My Yamaha
							<img width="80px" src="'. baseImagesPublic .'/my-yamaha.png">
						</div>
						<div class="apps-col">
							Y-Connect
							<img width="80px" src="'. baseImagesPublic .'/y-connect.png"><br/>
						</div>
					</div>
					
					<div style="font-size: 14px;">
						<div style="margin-left:60px;margin-top:2px;">Download on :</div>
						<img width="220px" src="'. baseImagesPublic .'/download-on.png">
					</div>
				</div>
			</div>
		</body>
	</html>
	';

	// setup backend
	//$dompdf->set_option( "pdfBackend" , "gd" );

	// setup dpi
	$dompdf->set_option("dpi" , "200");

	// setup paper and orientation paper
	$dompdf->setPaper("A4", "portrait");

	// setup custom paper and orientation paper
	//$paper_size = array(0, 0, 4685, 4396);
	//$dompdf->set_paper($paper_size, "portrait");
	ob_start();
	ob_get_clean();

	$dompdf->loadHtml($htmlPrint);

	// images include
	$dompdf->set_option("isRemoteEnabled", TRUE);

	// render the html as pdf
	$dompdf->render();

	// output the generated pdf to browser
	//$dompdf->stream("print-details.pdf", ["attachment"=>true]);
	//$dompdf->stream();

	//save to disk
	$saveToDisk 	= $dompdf->output();
	$createPdf 		= file_put_contents("../../../../assets/docs/pdf/".$valuestmtSelect['spkNo'].".".$valuestmtSelect['customerKtp'].".".$valuestmtSelect['manPowerId'].".pdf", $saveToDisk);
	
	if ($valuestmtSelect["customerEmail"] == "") 
	{
	}
	else if ($valuestmtSelect["customerEmail"] !== "") 
	{
		$sendMailToCustomer = sendMail($valuestmtSelect["customerEmail"], $valuestmtSelect["customerName"], "[Yamaha] Your Booking Id {$valuestmtSelect['spkNo']}", "Hi, <b>{$valuestmtSelect['customerName']}</b><br/><br/>Ini adalah bukti pembelian Sepeda Motor Yamaha kamu di IIMS 2026.<br/><br/>Spk No: <b>{$valuestmtSelect['spkNo']}</b><br/><br/>Terima kasih telah menjadi pelanggan setia Yamaha. Salam Semakin Di Depan.<br/><br/><br/>", "altbody", "../../../../assets/docs/pdf/".$valuestmtSelect['spkNo'].".".$valuestmtSelect['customerKtp'].".".$valuestmtSelect['manPowerId'].".pdf", $valuestmtSelect['spkNo'].".".$valuestmtSelect['customerKtp'].".".$valuestmtSelect['manPowerId'].".pdf", "");
	}

	if ($valuestmtSelect["purchaseMethod"] == "CASH") 
	{
	}
	else if ($valuestmtSelect["purchaseMethod"] == "CREDIT") 
	{
		$sendMailToLeasing = sendMail($valuegetMailLeasing["leasingEmail"], $valuegetMailLeasing["leasingName"], "[Yamaha] Booking Id {$valuestmtSelect['spkNo']}", "Hello, <br/><br/>Ini adalah bukti pembelian Sepeda Motor Yamaha di IIMS 2026.<br/><br/>Spk No: <b>{$valuestmtSelect['spkNo']}</b><br/><br/>", "altbody", "../../../../assets/docs/pdf/".$valuestmtSelect['spkNo'].".".$valuestmtSelect['customerKtp'].".".$valuestmtSelect['manPowerId'].".pdf", $valuestmtSelect['spkNo'].".".$valuestmtSelect['customerKtp'].".".$valuestmtSelect['manPowerId'].".pdf", "");
	}

	if ($valuestmtSelectManPowerEmail["email"] == "") 
	{
	}
	else if ($valuestmtSelectManPowerEmail["email"] !== "") 
	{
		$sendMailToLeasing = sendMail($valuestmtSelectManPowerEmail["email"], $valuestmtSelect["manPowerName"], "[Yamaha] Booking Id {$valuestmtSelect['spkNo']}", "Hello, <br/><br/>Ini adalah bukti pembelian Sepeda Motor Yamaha di IIMS 2026.<br/><br/>Spk No: <b>{$valuestmtSelect['spkNo']}</b><br/><br/>", "altbody", "../../../../assets/docs/pdf/".$valuestmtSelect['spkNo'].".".$valuestmtSelect['customerKtp'].".".$valuestmtSelect['manPowerId'].".pdf", $valuestmtSelect['spkNo'].".".$valuestmtSelect['customerKtp'].".".$valuestmtSelect['manPowerId'].".pdf", "");
	}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title><?php echo $stmtBodyAndMetaResult["title"]; ?></title>
    <link rel="shortcut icon" href="<?php echo baseImagesPublic; ?>/favicon.png">

    <!-- Custom fonts for this template-->
    <link href="<?php echo baseVendorPublic; ?>/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

    <!-- Custom styles bootstrap original for this template by sb admin-->
    <link href="<?php echo baseCssPublic; ?>/bootstrap.css" rel="stylesheet">

    <!-- Custom styles by yozze for this template-->
    <link href="<?php echo baseCssPublic; ?>/customGlobal.css" rel="stylesheet">

    <style type="text/css">
/*	@page { margin: 0 }
	body { margin: 0 }
	.sheet {
	  margin: 0;
	  overflow: hidden;
	  position: relative;
	  box-sizing: border-box;
	  page-break-after: always;
	}


	body.A3           .sheet { width: 297mm; height: 419mm }
	body.A3.landscape .sheet { width: 420mm; height: 296mm }
	body.A4           .sheet { width: 210mm; height: 296mm }
	body.A4.landscape .sheet { width: 297mm; height: 209mm }
	body.A5           .sheet { width: 148mm; height: 209mm }
	body.A5.landscape .sheet { width: 210mm; height: 147mm }


	.sheet.padding-10mm { padding: 10mm }
	.sheet.padding-15mm { padding: 15mm }
	.sheet.padding-20mm { padding: 20mm }
	.sheet.padding-25mm { padding: 25mm }


	@media screen {
	  body { background: #e0e0e0 }
	  .sheet {
	    background: white;
	    box-shadow: 0 .5mm 2mm rgba(0,0,0,.3);
	    margin: 5mm;
	  }
	}


	@media print {
	           body.A3.landscape { width: 420mm }
	  body.A3, body.A4.landscape { width: 297mm }
	  body.A4, body.A5.landscape { width: 210mm }
	  body.A5                    { width: 148mm }
	}

    @page { size: A5 }*/

		@media print {

		  .col-sm-1, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-10, .col-sm-11, .col-sm-12 {
		    float: left;
		  }
		  .col-sm-12 {
		    width: 100%;
		  }
		  .col-sm-11 {
		    width: 91.66666667%;
		  }
		  .col-sm-10 {
		    width: 83.33333333%;
		  }
		  .col-sm-9 {
		    width: 75%;
		  }
		  .col-sm-8 {
		    width: 66.66666667%;
		  }
		  .col-sm-7 {
		    width: 58.33333333%;
		  }
		  .col-sm-6 {
		    width: 50%;
		  }
		  .col-sm-5 {
		    width: 41.66666667%;
		  }
		  .col-sm-4 {
		    width: 33.33333333%;
		  }
		  .col-sm-3 {
		    width: 25%;
		  }
		  .col-sm-2 {
		    width: 16.66666667%;
		  }
		  .col-sm-1 {
		    width: 8.33333333%;
		  }
		  .col-sm-pull-12 {
		    right: 100%;
		  }
		  .col-sm-pull-11 {
		    right: 91.66666667%;
		  }
		  .col-sm-pull-10 {
		    right: 83.33333333%;
		  }
		  .col-sm-pull-9 {
		    right: 75%;
		  }
		  .col-sm-pull-8 {
		    right: 66.66666667%;
		  }
		  .col-sm-pull-7 {
		    right: 58.33333333%;
		  }
		  .col-sm-pull-6 {
		    right: 50%;
		  }
		  .col-sm-pull-5 {
		    right: 41.66666667%;
		  }
		  .col-sm-pull-4 {
		    right: 33.33333333%;
		  }
		  .col-sm-pull-3 {
		    right: 25%;
		  }
		  .col-sm-pull-2 {
		    right: 16.66666667%;
		  }
		  .col-sm-pull-1 {
		    right: 8.33333333%;
		  }
		  .col-sm-pull-0 {
		    right: auto;
		  }
		  .col-sm-push-12 {
		    left: 100%;
		  }
		  .col-sm-push-11 {
		    left: 91.66666667%;
		  }
		  .col-sm-push-10 {
		    left: 83.33333333%;
		  }
		  .col-sm-push-9 {
		    left: 75%;
		  }
		  .col-sm-push-8 {
		    left: 66.66666667%;
		  }
		  .col-sm-push-7 {
		    left: 58.33333333%;
		  }
		  .col-sm-push-6 {
		    left: 50%;
		  }
		  .col-sm-push-5 {
		    left: 41.66666667%;
		  }
		  .col-sm-push-4 {
		    left: 33.33333333%;
		  }
		  .col-sm-push-3 {
		    left: 25%;
		  }
		  .col-sm-push-2 {
		    left: 16.66666667%;
		  }
		  .col-sm-push-1 {
		    left: 8.33333333%;
		  }
		  .col-sm-push-0 {
		    left: auto;
		  }
		  .col-sm-offset-12 {
		    margin-left: 100%;
		  }
		  .col-sm-offset-11 {
		    margin-left: 91.66666667%;
		  }
		  .col-sm-offset-10 {
		    margin-left: 83.33333333%;
		  }
		  .col-sm-offset-9 {
		    margin-left: 75%;
		  }
		  .col-sm-offset-8 {
		    margin-left: 66.66666667%;
		  }
		  .col-sm-offset-7 {
		    margin-left: 58.33333333%;
		  }
		  .col-sm-offset-6 {
		    margin-left: 50%;
		  }
		  .col-sm-offset-5 {
		    margin-left: 41.66666667%;
		  }
		  .col-sm-offset-4 {
		    margin-left: 33.33333333%;
		  }
		  .col-sm-offset-3 {
		    margin-left: 25%;
		  }
		  .col-sm-offset-2 {
		    margin-left: 16.66666667%;
		  }
		  .col-sm-offset-1 {
		    margin-left: 8.33333333%;
		  }
		  .col-sm-offset-0 {
		    margin-left: 0%;
		  }
		  .visible-xs {
		    display: none !important;
		  }
		  .hidden-xs {
		    display: block !important;
		  }
		  table.hidden-xs {
		    display: table;
		  }
		  tr.hidden-xs {
		    display: table-row !important;
		  }
		  th.hidden-xs,
		  td.hidden-xs {
		    display: table-cell !important;
		  }
		  .hidden-xs.hidden-print {
		    display: none !important;
		  }
		  .hidden-sm {
		    display: none !important;
		  }
		  .visible-sm {
		    display: block !important;
		  }
		  table.visible-sm {
		    display: table;
		  }
		  tr.visible-sm {
		    display: table-row !important;
		  }
		  th.visible-sm,
		  td.visible-sm {
		    display: table-cell !important;
		  }
		}
    
    	@page { 
			size: A6;
		}
    	
    	body {
    		font-size: 16px !important;
    		color: #000 !important;
    		line-height: 1.4 !important;
    	}

    	.col-sm-4 img {
    		width: 200px;
    	}

    	.col-sm-8 h4 {
    		margin: 0;
    		padding: 0;
    	}

    	.col-sm-3 .card-body {
    		min-height: 100px;
    		text-align: center;
    		display: flex;
    	}

    	.col-sm-3 .card-body h6 {
    		font-weight: 700;
    		text-align: center;
    	}

    	.form-group {
    		margin-bottom: 5px !important;
    	}

    	#lunas {
    		width: 80%;
    		padding: 10px;
    		text-align: center;
    		border: 12px solid #1cc88a;
    		position: absolute;
    		left:10%;
    		top: 50%;
    		z-index: 999;
    		opacity: 0.2;
    		font-size: 70px;
    		border-radius: 10px;
    		font-weight: 700;
    		color: #1cc88a;
    		transform: rotate(-30deg);
    		outline: 6px solid #1cc88a;
    	}

    	#ketentuan {
    		line-height: 1.2;
    	}

    	.card {
    		border: 1px solid #23395d;
    	}

    	.card-header {
    		background: #23395d;
    		border-bottom: none !important;
    	}

    	.card-header h6 {
    		color: #fff;
    	}

		.card-body {
			padding: 0.8rem 1.25rem 0.8rem 1.25rem;
		}

    	.card-body h6 {
    		font-size: 13px !important;
    	}

    	.heightCustom {
    		padding-top: 10px;
    		height: 50px;
    	}

    	#sudah {
    		border: 4px solid #23395d;
    		border-radius: 50%;
    		padding: 10px;
    		font-weight: 800;
    	}

    	#belum {
    		text-decoration: line-through;
    		text-decoration-thickness: 4px;
    	}

    </style>
	
    <script type="text/javascript">window.print();</script>
	
</head>
<body class="A5">
	<div id="lunas">
		**Tanda Jadi Lunas
		<?php
			if ($createPdf == TRUE) 
			{
				
				echo "*";
				
			}
			else
			{
				
			}
		?>
	</div>
	<div class="container">
		<div class="row" style="margin-top: -10px;">
			<div class="container row justify-content-center align-items-center">
				<div class="col-sm-4 mb-2">
					<img class="img-fluid" src="<?php echo baseImagesPublic; ?>/yimm-logo-black.png">
				</div>
				<div class="col-sm-8 mb-2 text-right">
					<h4><strong>Formulir Pemesanan Sepeda Motor</strong></h4>
					Pameran: IIMS <?php echo date("Y"); ?> &#8226; 
					<?php echo "Tanggal: " .  date("d/m/Y") . "<br/>"; ?>
					Dealer: <?php echo $valuestmtSelect["dealerName"]; ?>
					&#8226; Sales: <?php echo $valuestmtSelect["manPowerId"] . " / " . $valuestmtSelect["manPowerName"]; ?>
				</div>
			</div>

			<div class="col-sm-12">
                <div class="card shadow mb-2">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold">Informasi Pembeli</h6>
                    </div>
                    <div class="card-body">
                    	<div class="row">
	                    	<div class="col-sm-4">
	                    		<div class="form-group">
	                    			No. KTP / Email
	                    		</div>
	                    		<div class="form-group">
	                    			Nama
	                    		</div>
	                    		<div class="form-group">
	                    			Tanggal Lahir
	                    		</div>
	                    		<div class="form-group heightCustom justify-content-center align-items-center">
	                    			Alamat
	                    		</div>
	                    		<div class="form-group">
	                    			Provinsi / Kota
	                    		</div>
	                    		<div class="form-group">
	                    			Kelurahan / Kecamatan
	                    		</div>
	                    		<div class="form-group">
	                    			No. Handphone
	                    		</div>
	                    	</div>
	
	                    	<div class="col-sm-8">
	                			<div class="form-group font-weight-bold">
	                    			: <?php echo $valuestmtSelect["customerKtp"] . " / " . $valuestmtSelect["customerEmail"]; ?>
	                    		</div>
	                    		<div class="form-group font-weight-bold">
	                    			: <?php echo $valuestmtSelect["customerName"]; ?>
	                    		</div>
	                    		<div class="form-group font-weight-bold">
	                    			: <?php echo $valuestmtSelect["customerBirthday"]; ?>
	                    		</div>
	                    		<div class="form-group font-weight-bold heightCustom justify-content-center align-items-center">
	                    			: <?php echo $valuestmtSelect["customerDomicile"]; ?>
	                    		</div>
	                    		<div class="form-group font-weight-bold">
	                    			: <?php echo $valuestmtSelect["customerProvince"] . " / " . $valuestmtSelect["customerCity"]; ?>
	                    		</div>
	                    		<div class="form-group font-weight-bold">
	                    			: <?php echo $valuestmtSelect["customerDistrict"] . " / " . $valuestmtSelect["customerSubDistrict"]; ?>
	                    		</div>
	                    		<div class="form-group font-weight-bold">
	                    			: <?php echo $valuestmtSelect["customerMobilePhone"]; ?>
	                    		</div>
	                    	</div>
                    	</div>
                    </div>
                </div>
			</div>

			<div class="col-sm-12">
                <div class="card shadow mb-2">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold">Informasi Pembayaran</h6>
                    </div>
                    <div class="card-body">
                    	<div class="row">
                    		<div class="col-sm-4">
                    			<div class="form-group">
                    				Tanda Jadi
                    			</div>
                    			<div class="form-group">
                    				Type Sepeda Motor
                    			</div>
                    			<div class="form-group">
                    				Type Pembelian
                    			</div>
                    			<div class="form-group">
                    				Leasing
                    			</div>
                    			<div class="form-group">
                    				Down Payment
                    			</div>
                    			<div class="form-group">
                    				Tenor
                    			</div>
                    			<div class="form-group">
                    				Angsuran Per Bulan
                    			</div>
                    			<div class="form-group">
                    				Nama Dealer
                    			</div>
                    			<div class="form-group">
                    				Nama Sales / No. Handphone Sales
                    			</div>
                    		</div>
                    		<div class="col-sm-8">

                    			<div class="form-group font-weight-bold">
                    				: Rp 100.000,00
                    			</div> 

								<!-- SET TANDA JADI XMAX NEW = 1.000.000 DAN YANG BIASA = 100.000 -->
                                 <!-- <?php if ($valuestmtSelect["modelName"] == "NEW XMAX TECH MAX" && $valuestmtSelect["modelColor"] == "ABU-ABU"): ?>
                                    <div class="form-group font-weight-bold">
                                        : Rp 1.000.000,00
                                    </div>
                                <?php else: ?>
                                    <div class="form-group font-weight-bold">
                                        : Rp 100.000,00
                                    </div>
                                <?php endif; ?> -->

                    			<div class="form-group font-weight-bold">
                    				: <?php echo $valuestmtSelect["modelName"] . " / " . $valuestmtSelect["modelColor"]; ?>
                    			</div>
                    			<div class="form-group font-weight-bold">
                    				: <?php echo $valuestmtSelect["purchaseMethod"]; ?>
                    			</div>
                    			<div class="form-group font-weight-bold">
                    				: <?php echo $valuestmtSelect["purchaseMethod"] == "CASH" ? "" : $valuestmtSelect["leasingName"]; ?>

                    			</div>
                    			<div class="form-group font-weight-bold">
                    				: <?php echo $valuestmtSelect["purchaseMethod"] == "CASH" ? "" : rupiahFormat($valuestmtSelect["downPayment"]); ?>
                    			</div>
                    			<div class="form-group font-weight-bold">
                    				: <?php echo $valuestmtSelect["purchaseMethod"] == "CASH" ? "" : $valuestmtSelect["tenor"]; ?>
                    			</div>
                    			<div class="form-group font-weight-bold">
                    				: <?php echo $valuestmtSelect["purchaseMethod"] == "CASH" ? "" : rupiahFormat($valuestmtSelect["installmentPayment"]); ?>
                    			</div>
                    			<div class="form-group font-weight-bold">
                    				: <?php echo $valuestmtSelect["dealerName"]; ?>
                    			</div>
                    			<div class="form-group font-weight-bold">
                    				: <?php echo $valuestmtSelect["manPowerName"] . " / " . $valuestmtSelectManPowerPhone["mobilePhone"]; ?>
                    			</div>
                    		</div>
                    	</div>
                    </div>
                </div>
			</div>

			<div class="col-sm-3">
                <div class="card shadow">
                    <div class="card-body">
                    	<div class="d-flex align-items-center justify-content-center layout-center">
                    		<h6><?php echo $valuestmtSelect["customerName"]; ?></h6>
                    	</div>
                    </div>
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-center">Konsumen</h6>
                    </div>
                </div>
        	</div>

			<div class="col-sm-3">
                <div class="card shadow">
                    <div class="card-body">
                    	<div class="d-flex align-items-center justify-content-center layout-center">
                    		<h6>
								<?php echo $valuestmtSelect["manPowerName"]; ?><br/>
								<?php echo $valuestmtSelect["dealerName"]; ?>
                    		</h6>
                    	</div>
                    </div>
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-center">Salesman &#8226; Dealer</h6>
                    </div>
                </div>
        	</div>

			<div class="col-sm-3">
                <div class="card shadow">
                    <div class="card-body">
                    	
                    </div>
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-center">Stempel Dealer</h6>
                    </div>
                </div>
        	</div>

			<div class="col-sm-3">
                <div class="card shadow">
                    <div class="card-body">
                    	
                    </div>
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-center">Petugas Registrasi</h6>
                    </div>
                </div>
        	</div>

        	<div id="ketentuan" class="col-sm-12 mt-2 mb-2">
                <div class="card shadow">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold">Ketentuan</h6>
                    </div>                	
                    <div class="card-body">
        				<h5><strong>Terms of service</strong></h5>
        				<ol>
        					<li>Tanda jadi tidak dapat di kembalikan apabila ada pembatalan dari pihak konsumen maupun kredit dari pihak leasing.</li>
        					<li>Pengiriman sepeda motor dilakukan apabila sepeda motor ready stock, dan setelah ada persetujuan dari pihak leasing apabila pembelian secara kredit.</li>
        					<li>Harga Discount dan spesifikasi dapat berubah sewaktu-waktu, apabila ada perubahan dari PT. Yamaha Indonesia Motor Manufacturing.</li>
        				</ol>
        				<h5><strong>Dengan ini saya menyatakan:</strong></h5>
        				<ol>
							<li>Informasi & dokumen dalam Surat Pemesanan Kendaraan ini adalah benar & lengkap. Saya memahami bahwa PT. Yamaha Indonesia Motor Manufacturing berhak sepenuhnya menyetujui/menolak pemesanan sepeda motor ini dengan alasan apapun tanpa kewajiban menerangkan alasan/penjelasan penolakan kepada saya selaku calon pelanggan.</li>
							<li>Dealer resmi Yamaha telah memberikan penjelasan yang cukup tentang karakteristik & spesifikasi sepeda motor yang akan saya beli, dan saya telah memahami segala konsekuensi pemakaian sepeda motor termasuk manfaat, resiko dan biaya-biaya sesuai dengan panduan pada Buku Petunjuk Pemilik dan Buku Garansi dan Perawatan.</li>
							<li>Saya setuju bahwa PT. Yamaha Indonesia Motor Manufacturing sepenuhnya berhak atas informasi dan dokumen pribadi saya untuk digunakan sepenuhnya untuk kepentingan PT. Yamaha Indonesia Motor Manufacturing.</li>
							<li>Saya bersedia di hubungi untuk penawaran program dari leasing.</li>
        				</ol>
                    </div>
                </div>
                <p class="font-weight-bold mt-2">**Dokumen dan Tanda Tangan Elektronik ini sah dan di proses melalui komputer. <?php echo date("d/m/Y") . ' - ' . date("H:i:s"); ?></p>
        	</div>
			<div class="row col-sm-12 text-center" style="font-size: 12px; margin-top: -15px !important;">
					<div class="col-sm-2">
						<strong>My Yamaha</strong><br/>
						<img style="width: 50px !important;" src="<?php echo baseImagesPublic; ?>/my-yamaha.png">
					</div>
					<div class="col-sm-2">
						<strong>Y-Connect</strong><br/>
						<img style="width: 50px !important;" src="<?php echo baseImagesPublic; ?>/y-connect.png">
					</div>
					<div class="col-sm-8">
					</div>
					<div class="col-sm-4">
						<strong>Download on: </strong><br/>
						<img style="width: 200px;" src="<?php echo baseImagesPublic; ?>/download-on.png">
					</div>
					<div class="col-sm-8">
					</div>

			</div>
		</div>
	</div>
</body>
</html>