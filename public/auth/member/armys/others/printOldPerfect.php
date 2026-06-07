<?php
@session_start(); 
require "../../../../../app/function.php";
isLoggedInPublic(); 

	$stmtSelect = executeQuery("SELECT * FROM master_spk 
								INNER JOIN master_man_power ON master_man_power.yamahaManPowerId = master_spk.manPowerId
								INNER JOIN global_city ON global_city.district_code = master_spk.customerDistrict
								/*INNER JOIN leasing_master ON leasing_master.leasingId = master_spk.leasingName*/
								WHERE
								spreadsheetsTimestamps = ? AND customerKtp = ? LIMIT 1", array($_GET["spreadsheetsTimestamps"], $_GET["customerKtp"]));

$stmtSelectNew = executeQuery("SELECT * FROM master_spk WHERE spreadsheetsTimestamps = ? AND customerKtp = ? LIMIT 1", array($_GET["spreadsheetsTimestamps"], $_GET["customerKtp"]));

foreach ($stmtSelectNew as $keystmtSelectNew => $valuestmtSelectNew) {}

	foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {}

	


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
	</div>
	<div class="container">
		<div class="row" style="margin-top: -10px;">
			<div class="container row justify-content-center align-items-center">
				<div class="col-sm-4 mb-2">
					<img class="img-fluid" src="<?php echo baseImagesPublic; ?>/yimm-logo-black.png">
				</div>
				<div class="col-sm-8 mb-2 text-right">
					<h4>Formulir Pemesanan Sepeda Motor</h4>
					Pameran: Jakarta Fair 2022 &#8226; Tanggal: <?php echo date("d/m/Y"); ?><br/> 
					Dealer: 		 <?php 
										if ($valuestmtSelect["salesType"] == "SPG" || $valuestmtSelect["salesType"] == "DBC") 
										{
											echo $valuestmtSelectNew["dealerName"];
										}
										else
										{
											echo $valuestmtSelect["dealerName"];
										}
									
									 ?>
					 &#8226; Sales: <?php echo $valuestmtSelect["manPowerId"] . " / " . $valuestmtSelect["employeeName"]; ?>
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
	                    			No. KTP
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
	                    			: <?php echo $valuestmtSelect["customerKtp"]; ?>
	                    		</div>
	                    		<div class="form-group font-weight-bold">
	                    			: <?php echo $valuestmtSelect["customerName"]; ?>
	                    		</div>
	                    		<div class="form-group font-weight-bold">
	                    			: <?php echo str_pad($valuestmtSelect["customerDayOfBirth"], 2, "0", STR_PAD_LEFT) . "/" . str_pad($valuestmtSelect["customerMonthOfBirth"], 2, "0", STR_PAD_LEFT) . "/". $valuestmtSelect["customerYearOfBirth"]; ?>
	                    		</div>
	                    		<div class="form-group font-weight-bold heightCustom justify-content-center align-items-center">
	                    			: <?php echo $valuestmtSelect["customerDomicile"]; ?>
	                    		</div>
	                    		<div class="form-group font-weight-bold">
	                    			: <?php echo $valuestmtSelect["customerProvince"] . " / " . $valuestmtSelect["city_name"]; ?>
	                    		</div>
	                    		<div class="form-group font-weight-bold">
	                    			: <?php echo $valuestmtSelect["district_name"] . " / " . $valuestmtSelect["customerSubDistrict"]; ?>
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
                    			<?php
                    				if ($valuestmtSelect["modelName"] == "FAZZIO LUX" || $valuestmtSelect["modelName"] == "FAZZIO NEO") 
                    				{
                    				}
                    				else
                    				{
                    			?>
                    			<div class="form-group">
                    				Tanda Jadi
                    			</div>
                    			<?php }?>
                    			<div class="form-group">
                    				Type Sepeda Motor
                    			</div>
								<!--
                    			<div class="form-group">
                    				Estimasi Ready Stock
                    			</div>
								-->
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
                    				Rencana Survey
                    			</div>
                    			<div class="form-group">
                    				Nama Dealer
                    			</div>
                    			<div class="form-group">
                    				Nama Sales<?php if ($valuestmtSelect["salesType"] == "DBC" || $valuestmtSelect["salesType"] == "SPG") {}else{echo"/ No. Handphone Sales";} ?>
                    			</div>
                    		</div>
                    		<div class="col-sm-8">
                    			<?php
                    				if ($valuestmtSelect["modelName"] == "FAZZIO LUX" || $valuestmtSelect["modelName"] == "FAZZIO NEO") 
                    				{
                    				}
                    				else
                    				{
                    			?>
                    			<!-- XMAX NEW-->
                    			<div class="form-group font-weight-bold">
                    				: Rp 100.000,00
                    			</div>
					
								<?php }?>
                    			<div class="form-group font-weight-bold">
                    				: <?php echo $valuestmtSelect["modelName"] . " (" . $valuestmtSelect["modelColor"] . ")"; ?>
                    			</div>
								<!--
                    			<div class="form-group font-weight-bold">
                    				: <?php //echo $valuestmtSelect["estimationReadyStock"]; ?>
                    			</div>
								-->
                    			<div class="form-group font-weight-bold">
                    				: <?php echo $valuestmtSelect["purchaseMethod"]; ?>
                    			</div>
                    			<div class="form-group font-weight-bold">
                    				: <?php 

                    					if ($valuestmtSelectNew["purchaseMethod"] == "CASH") 
                    					{
                    						echo "-";
                    					}
                    					else 
                    					{
                    						
											if ($valuestmtSelect["leasingName"] == 1) 
											{
												echo "BAF";
											}
											else if ($valuestmtSelect["leasingName"] == 2)
											{
												echo "ADIRA";
											}
											else if ($valuestmtSelect["leasingName"] == 3)
											{
												echo "OTO";
											}
                    					}

                    				?>
                    			</div>
                    			<div class="form-group font-weight-bold">
                    				: <?php echo $valuestmtSelect["purchaseMethod"] == "CASH" ? "-" : rupiahFormat($valuestmtSelect["downPayment"]); ?>
                    			</div>
                    			<div class="form-group font-weight-bold">
                    				: <?php echo $valuestmtSelect["purchaseMethod"] == "CASH" ? "-" : $valuestmtSelect["tenor"]; ?>
                    			</div>
                    			<div class="form-group font-weight-bold">
                    				: <?php echo $valuestmtSelect["purchaseMethod"] == "CASH" ? "-" : rupiahFormat($valuestmtSelect["installmentPayment"]); ?>
                    			</div>
                    			<div class="form-group font-weight-bold">
                    				: <?php echo $valuestmtSelect["purchaseMethod"] == "CASH" ? "-" : $valuestmtSelect["dayOfSurvey"] ."/". $valuestmtSelect["monthOfSurvey"] ."/". $valuestmtSelect["yearOfSurvey"] . " &#8226 " . $valuestmtSelect["hourOfSurvey"] . ":" . $valuestmtSelect["minuteOfSurvey"]; ?>
                    			</div>
                    			<div class="form-group font-weight-bold">
                    				: <?php 
										if ($valuestmtSelect["salesType"] == "SPG" || $valuestmtSelect["salesType"] == "DBC") 
										{
											echo $valuestmtSelectNew["dealerName"];
										}
										else
										{
											echo $valuestmtSelect["dealerName"];
										}
									
									 ?>
                    			</div>
                    			<div class="form-group font-weight-bold">
                    				: <?php echo $valuestmtSelect["employeeName"]; ?><?php if ($valuestmtSelect["salesType"] == "DBC" || $valuestmtSelect["salesType"] == "SPG") {}else{echo " &#8226; " . $valuestmtSelect["mobilePhone"];} ?>
                    			</div>
                    		</div>
                    		<div class="col-md-12">
                    			<div class="form-group">
                    				Apakah anda sudah di jelaskan <strong>My Yamaha</strong> & <strong>Y Connect</strong> oleh tim kami? <span id="sudah">Sudah</span> <span id="belum"><del>Belum</del></span>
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
                    		<h6><?php echo $valuestmtSelect["employeeName"]; ?><br/>
									<?php 
										if ($valuestmtSelect["salesType"] == "SPG" || $valuestmtSelect["salesType"] == "DBC") 
										{
											echo $valuestmtSelectNew["dealerName"];
										}
										else
										{
											echo $valuestmtSelect["dealerName"];
										}
									
									 ?>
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
                			<?php
                				if ($valuestmtSelect["modelName"] == "FAZZIO LUX" || $valuestmtSelect["modelName"] == "FAZZIO NEO") 
                				{
                				}
                				else
                				{
                			?>
        					<li>Tanda jadi pemesanan kendaraan sebesar Rp 100.000,00</li>
        					<?php } ?>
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
                <p class="font-weight-bold mt-2">**Dokumen dan Tanda Tangan Elektronik ini sah dan di proses melalui komputer. Tercetak pada tanggal:  <?php echo date("d/m/Y"); ?>. </p>
        	</div>

		</div>
	</div>
</body>
</html>