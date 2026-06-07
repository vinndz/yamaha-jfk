<?php 
	require "app/function.php"; 
	//$currentPageUrl = 'http://' . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"];
	//$who = "?";

if (isset($_GET["who"]))
{

?>

	<!DOCTYPE html>
	<html lang="en" class="html">
		<head>
			<meta charset="utf-8">
			<meta http-equiv="X-UA-Compatible" content="IE=edge">
			<meta name="viewport" content="width=device-width, initial-scale=1">	
			<noscript><meta http-equiv="refresh" content="0;URL=<?php echo base_domain; ?>/no-js.html"></noscript>
			<title><?php echo titleDefault(); ?></title>
			<link rel="shortcut icon" href="<?php echo baseImages; ?>/favicon.png">
			<script type="text/javascript" src="<?php echo baseJs; ?>/jquery-3.6.0.js"></script>
			<script type="text/javascript" src="<?php echo baseJs; ?>/bootstrap.min.js"></script>
			<!-- yozze custom JavaScript-->
			<script src="<?php echo baseJs; ?>/customGlobal.js?ver=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . str_replace("http://serverone", "", baseJs) . "/customGlobal.js"); ?>"></script>
			<!-- Plugin for this template-->
			<link href="<?php echo baseVendorPublic; ?>/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
			<link rel="stylesheet" href="<?php echo baseCss; ?>/bootstrap.css">   
			<link rel="stylesheet" href="<?php echo baseCss; ?>/customGlobal.css?ver=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . str_replace("http://serverone", "", baseCss) . "/customGlobal.css"); ?>" rel="stylesheet"> 
		</head>

		<body>
			<?php 
				if ($_SESSION["sessionLeasing"]["leasingNameCrypt"] == "") 
				{ 
					$otp = rand(100000,999999);
					$stmtUpdateOTP = executeQueryInsertUpdateDelete("UPDATE master_leasing SET otp = ? WHERE leasingNameCrypt = ? LIMIT 1", array($otp, $_GET["who"]));
											
					$stmtSelect = executeQuery("SELECT * FROM master_leasing WHERE leasingNameCrypt = ? ", array($_GET["who"]));
					foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) {}
					$sendMailOtp = sendMailOtp($valuestmtSelect["leasingEmail"], $valuestmtSelect["leasingName"], "[OTP]", "Hello, this is your{$valuestmtSelect['otp']}", $valuestmtSelect["otp"], "");	
				?>
				<div class="col-md-12">
					<br/><div class="text-center yozzeemos-logo"></div>
					<br/>
					<h1 class="text-center">One Account. All of WhoAmI.</h1>

					<div class="col-md-12">
						<div class="col-md-4"></div>

						<div class="col-md-4 SignInForm rounded">
							<div class="text-center avatar"></div>
							<p class="show-alert"></p>
							<form id="formSignIn">	
								<input type="text" id="action" name="action" value="actionLeasing" hidden>	
								<input type="text" name="leasingNameCrypt" value="<?php echo $_GET["who"]; ?>" hidden>	
			
								<div class="form-group">
									<label>Please, put your OTP</label>
									<input type="text" class="form-control" id="otpLeasing" name="otpLeasing" value="" >	
								</div>

								<div class="form-group">
									<button type="button" id="buttonSignIn" class="btn btn-primary rounded" style="width:100%">Sign in</button>
								</div>
							</form>	
						</div><!-- col-md-3 column -->

						<div class="col-md-4"></div>
					</div><!-- col-md-12 column -->

					<div class="col-md-12">
						<footer class="text-center">
							<a href="#yozzeEmosFacebook"><img src="<?php echo baseImages; ?>/social_facebook.png" class="img-responsive rounded-circle"></a>
							<a href="#yozzeEmosTwitter"><img src="<?php echo baseImages; ?>/social_twitter.png" class="img-responsive rounded-circle"></a>
							<a href="#yozzeEmosYoutube"><img src="<?php echo baseImages; ?>/social_youtube.png" class="img-responsive rounded-circle"></a>
							<a href="#yozzeEmosGooglePlus"><img src="<?php echo baseImages; ?>/social_google+.png" class="img-responsive rounded-circle"></a>
							<p>&copy; 2017 <a href="http://www.yozzeemos.com">yozzeemos.com</a></p>
						</footer>
					</div><!-- col-md-4 column -->

				</div>
			<?php 
				}
				else
				{
			?>
					<div class="container" style="margin-top:50px;">
						<h2>Hello, <?php echo $_SESSION["sessionLeasing"]["leasingName"] ; ?></h2>
						<p>
							All Day - Total SPK: 
							<?php 
							$Query = executeRowCount("SELECT id FROM master_spk WHERE leasingName = ?", array($_SESSION["sessionLeasing"]["leasingName"] )); 
								echo $Query;
							?>
						</p>
						<p>
							All Day - Motorcycle: <br/>
							<?php
							$Query = executeQuery("SELECT modelName, count(modelName) AS countModelName FROM master_spk WHERE leasingName = ? GROUP BY modelName", array($_SESSION["sessionLeasing"]["leasingName"] ));

								foreach ($Query as $key => $value)
								{
								echo "- " . $value["modelName"] . ' => ' . $value["countModelName"] . "<br/>";
								}

							?>
						</p>
						<p>
							All Day - Dealer: <br/>
							<?php
							$Query = executeQuery("SELECT dealerName, count(dealerName) AS countDealerName FROM master_spk WHERE leasingName = ? GROUP BY dealerName", array($_SESSION["sessionLeasing"]["leasingName"] ));

								foreach ($Query as $key => $value) 
								{
								echo "- " . $value["dealerName"] . ' => ' . $value["countDealerName"] . "<br/>";
								}
								


							?>
						</p>
						<span>//////////***************************************************************/////////</span><br/><br/>
						<p>
							Today - Total SPK: 
							<?php 
							$Query = executeRowCount("SELECT id FROM master_spk WHERE leasingName = ? AND DATE_FORMAT(postingDateTime, '%d/%m/%Y') = ?", array($_SESSION["sessionLeasing"]["leasingName"], date("d/m/Y") )); 
								echo $Query;
							?>
						</p>
						<p>
							Today - Motorcycle: <br/>
							<?php
							$Query = executeQuery("SELECT modelName, count(modelName) AS countModelName FROM master_spk WHERE leasingName = ? AND DATE_FORMAT(postingDateTime, '%d/%m/%Y') = ? GROUP BY modelName", array($_SESSION["sessionLeasing"]["leasingName"], date("d/m/Y") ));

								foreach ($Query as $key => $value)
								{
								echo "- " . $value["modelName"] . ' => ' . $value["countModelName"] . "<br/>";
								}

							?>
						</p>
						<p>
							Today - Dealer: <br/>
							<?php
							$Query = executeQuery("SELECT dealerName, count(dealerName) AS countDealerName FROM master_spk WHERE leasingName = ? AND DATE_FORMAT(postingDateTime, '%d/%m/%Y') = ? GROUP BY dealerName", array($_SESSION["sessionLeasing"]["leasingName"], date("d/m/Y")));

								foreach ($Query as $key => $value) 
								{
								echo "- " . $value["dealerName"] . ' => ' . $value["countDealerName"] . "<br/>";
								}
								


							?>
						</p>
						<a href="<?php echo basedomain . "/download.php?forAction=actionForExportRawDataDaily&exportType=ExportRawData" ?>" target="_blank" class="btn btn-sm btn-primary shadow-sm rounded"><i class="fas fa-download fa-sm text-white-50"></i> Generate Export (Daily)</a>
      					<a href="<?php echo basedomain . "/download.php?forAction=actionForExportRawDataAll&exportType=ExportRawData" ?>" target="_blank" class="btn btn-sm btn-primary shadow-sm rounded"><i class="fas fa-download fa-sm text-white-50"></i> Generate Export</a>
						<br/><br/><br/>
			<?php		
					echo "<table class='table table-bordered table-hover dataTables' width='100%' cellspacing='0'>
							<thead>
								<tr>
									<th>Action</th> 
									<th>Customer Name</th>
									<th>Man Power Id</th>
									<th>Dealer Name</th>
								</tr>
							</thead>
							<tbody>";
					$stmtSelectSpk = executeQuery("SELECT * FROM master_spk WHERE leasingName = ? ", array($_SESSION["sessionLeasing"]["leasingName"]));
					foreach ($stmtSelectSpk as $keystmtSelectSpk => $valuestmtSelectSpk) 
					{
			?>
								<tr>
									<td>
										<a class="btn btn-primary btn-sm rounded shadow-sm" href="<?php echo basedomain . "/public/assets/docs/pdf/" . $valuestmtSelectSpk["spkNo"] . "." . $valuestmtSelectSpk["customerKtp"] . "." . $valuestmtSelectSpk["manPowerId"] . ".pdf"; ?>" download>Download PDF</a>
										<a class="btn btn-primary btn-sm rounded shadow-sm" href="<?php echo basedomain . "/public/assets/docs/pdf/" . $valuestmtSelectSpk["spkNo"] . "." . $valuestmtSelectSpk["customerKtp"] . "." . $valuestmtSelectSpk["manPowerId"] . ".pdf"; ?>" target="_blank">View Data With PDF</a>
									</td>
									<td><?php echo strtolower($valuestmtSelectSpk["customerName"]); ?></td>
									<td><?php echo strtolower($valuestmtSelectSpk["manPowerId"]); ?></td>
									<td><?php echo strtolower($valuestmtSelectSpk["dealerName"]); ?></td>
								</tr>
			<?php		

					}
					echo "</tbody>
						  </table>";
				} 
			?>	

					</div>
			<script src="<?php echo baseVendorPublic; ?>/datatables/jquery.dataTables.min.js"></script>
			<script src="<?php echo baseVendorPublic; ?>/datatables/dataTables.bootstrap4.min.js"></script>
		</body>
	</html>
<?php	



}else{ // if isset
?>


	<!DOCTYPE html>
	<html lang="en" class="html">
		<head>
			<meta charset="utf-8">
			<meta http-equiv="X-UA-Compatible" content="IE=edge">
			<meta name="viewport" content="width=device-width, initial-scale=1">	
			<noscript><meta http-equiv="refresh" content="0;URL=<?php echo base_domain; ?>/no-js.html"></noscript>
			<title><?php echo titleDefault(); ?></title>
			<link rel="shortcut icon" href="<?php echo baseImages; ?>/favicon.png">
			<script type="text/javascript" src="<?php echo baseJs; ?>/jquery-3.6.0.js"></script>
			<script type="text/javascript" src="<?php echo baseJs; ?>/bootstrap.min.js"></script>
			<script src="<?php echo baseJs; ?>/customGlobal.js?ver=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . str_replace("http://serverone", "", baseJs) . "/customGlobal.js"); ?>"></script>
			<link rel="stylesheet" href="<?php echo baseCss; ?>/bootstrap.css">   
			<link rel="stylesheet" href="<?php echo baseCss; ?>/customGlobal.css?ver=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . str_replace("http://serverone", "", baseCss) . "/customGlobal.css"); ?>" rel="stylesheet"> 
		</head>

		<body>
				<div class="col-md-12">
					<br/><div class="text-center yozzeemos-logo"></div>
					<br/>
					<h1 class="text-center">One Account. All of WhoAmI.</h1>
					<h4 class="text-center">Sign in to continue to Apps</h4>

					<div class="col-md-12">
						<div class="col-md-4"></div>

						<div class="col-md-4 SignInForm rounded">
							<div class="text-center avatar"></div>
							<p class="show-alert"></p>
							<form id="formSignIn">	
								<input type="text" id="action" name="action" value="actionSignIn" hidden>	
								<?php
									TokenAuthCreate();
									echo TokenFieldTokenAuth();
								?>				
								<div class="form-group">
									<?php echo addUpdateFormWithoutLabel("text", "style='padding: 22px 15px 22px 15px !important;'", "form-control", "email", "", "Email *"); ?>
									<span class="form-error" id="error_email"></span>
								</div>

								<div class="form-group">
									<?php echo addUpdateFormWithoutLabel("password", "style='padding: 22px 15px 22px 15px !important;'", "form-control", "password", "", "Password *"); ?>
									<span class="form-error" id="error_password"></span>
								</div>

								<div class="form-group">
									<button type="button" id="buttonSignIn" class="btn btn-primary rounded" style="width:100%">Sign in</button>
								</div>
							</form>	
							<p class="text-center"><strong><a href="#">Forgotten password?</a></strong></p>
							<p class="text-center"><a href="#" class="btn btn-sm btn-success rounded">Create New Account</a><p>
						</div><!-- col-md-3 column -->

						<div class="col-md-4"></div>

<!-- hide Leasing -->
						<div class="col-md-12 text-center">
							<?php

								$stmtSelect = executeQuery("SELECT leasingName FROM master_leasing ", array());

								foreach ($stmtSelect as $keystmtSelect => $valuestmtSelect) 
								{
							?>
								<a class="btn btn-primary btn-sm rounded" href="<?php echo basedomain . "?who=" . md5($valuestmtSelect["leasingName"]); ?>"><?php echo $valuestmtSelect["leasingName"]; ?></a>
							<?php } ?>
						</div>

					</div><!-- col-md-12 column -->

					<div class="col-md-12">
						<footer class="text-center">
							<a href="#yozzeEmosFacebook"><img src="<?php echo baseImages; ?>/social_facebook.png" class="img-responsive rounded-circle"></a>
							<a href="#yozzeEmosTwitter"><img src="<?php echo baseImages; ?>/social_twitter.png" class="img-responsive rounded-circle"></a>
							<a href="#yozzeEmosYoutube"><img src="<?php echo baseImages; ?>/social_youtube.png" class="img-responsive rounded-circle"></a>
							<a href="#yozzeEmosGooglePlus"><img src="<?php echo baseImages; ?>/social_google+.png" class="img-responsive rounded-circle"></a>
							<p>&copy; 2017 <a href="http://www.yozzeemos.com">yozzeemos.com</a></p>
						</footer>
					</div><!-- col-md-4 column -->

				</div>
		</body>
	</html>
<?php

}

?>