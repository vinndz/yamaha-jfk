<?php
session_start();
require "../../app/function.php";
cannotDirectAccessPublic();

		if (isset($_POST["action"]) && AntiSqlInjection($_POST["action"]) == "actionSignIn") 
		{

			if ($_SESSION["token_sess"] == AntiSqlInjection($_POST["token_sess"]) && $_SESSION["token_ip"] == AntiSqlInjection($_POST["token_ip"]) && $_SESSION["token_browser"] == AntiSqlInjection($_POST["token_browser"]) ) 
			{

				$email 		 = $_POST["email"];
				$password_en = md5($_POST["password"]);


				if ( isset($email) && isset($password_en) && !empty($email) && !empty($password_en) ) 
				{

					$stmt = $handler->prepare("SELECT * FROM master_users WHERE email = :email AND password_en = :password_en AND status = 'Active' LIMIT 1");
					$stmt->bindParam(":email", $email);
					$stmt->bindParam(":password_en", $password_en);
					$stmt->execute();
					
						if ($stmt->rowCount() > 0)
						{	

							$stmtResult 				= $stmt->fetch(PDO::FETCH_ASSOC);
							$signIn 					= array();

							$signIn["token_id"] 		= $stmtResult["token_id_users"];
							$signIn["email"] 			= $stmtResult["email"];
							$signIn["full_name"] 		= $stmtResult["full_name"];
							$signIn["level"] 			= $stmtResult["level"];
							$signIn["division"] 		= $stmtResult["division"];
							$signIn["department"] 		= $stmtResult["department"];
							$signIn["sub_department"] 	= $stmtResult["sub_department"];
							$signIn["for_apps"] 		= $stmtResult["for_apps"];
							$signIn["type"] 			= $stmtResult["type"];
							$signIn["status"] 			= $stmtResult["status"];
							$_SESSION["signIn"] 		= $signIn;

							if ($signIn["level"] == "Member") 
							{

								if ($signIn["for_apps"] == "Armys") 
								{

		    						echo "<meta http-equiv='refresh' content='0;URL=" . base_domain . "/public/auth/member/pages.php?page=dashboard&level=" . md5("Member") . "&status=4d3d769b812b6faa6b76e1a8abaece2d&public_status=93cba07454f06a4a960172bbd6e2a435' />"; 			    			
		    						echo "<meta http-equiv='refresh' content='0;" . base_domain . "/public/auth/member/pages.php?page=dashboard&level=" . md5("Member") . "&status=4d3d769b812b6faa6b76e1a8abaece2d&public_status=93cba07454f06a4a960172bbd6e2a435' />"; 			    			
									echo "<script type='text/javascript'>window.location.replace('".base_domain . "/public/auth/member/pages.php?page=dashboard&level=" . md5("Member") . "&status=4d3d769b812b6faa6b76e1a8abaece2d&public_status=93cba07454f06a4a960172bbd6e2a435" . "');</script>";
									ValidSuccess();

								}
								else 
								{

									InvalidCustom("wrong username or password");

								}

							} 
							else 
							{

								InvalidCustom("wrong username or password");

							}
							
						} 
						else 
						{

							InvalidCustom("wrong username or password");

						}

				}
				else
				{

				    InvalidFormRequired();	

				}

			}
			else
			{

				InvalidChangesInspectElement();	

			}

		}
		elseif (isset($_POST["action"]) && AntiSqlInjection($_POST["action"]) == "actionLeasing") 
		{

			$otp 		 		= $_POST["otpLeasing"];
			$leasingNameCrypt 	= $_POST["leasingNameCrypt"];


			if ( isset($otp) && !empty($otp) && isset($leasingNameCrypt) && !empty($leasingNameCrypt))  
			{

				$stmt = $handler->prepare("SELECT * FROM master_leasing WHERE otp = :otp AND leasingNameCrypt = :leasingNameCrypt LIMIT 1");
				$stmt->bindParam(":otp", $otp);
				$stmt->bindParam(":leasingNameCrypt", $leasingNameCrypt);
				$stmt->execute();
				
					if ($stmt->rowCount() > 0)
					{	

						$stmtResult 							= $stmt->fetch(PDO::FETCH_ASSOC);
						$sessionLeasing 						= array();

						$sessionLeasing["id"] 					= $stmtResult["id"];
						$sessionLeasing["leasingName"] 			= $stmtResult["leasingName"];
						$sessionLeasing["leasingEmail"] 		= $stmtResult["leasingEmail"];
						$sessionLeasing["leasingNameCrypt"] 	= $stmtResult["leasingNameCrypt"];
						$sessionLeasing["otp"] 					= $stmtResult["otp"];
						$_SESSION["sessionLeasing"] 			= $sessionLeasing;


						echo "<meta http-equiv='refresh' content='0;URL=" . base_domain . "/?who=". $_SESSION["sessionLeasing"]["leasingNameCrypt"]."&leasingName=" . $_SESSION["sessionLeasing"]["leasingName"] . "' />"; 			    			
						echo "<meta http-equiv='refresh' content='0;" . base_domain . "/?who=". $_SESSION["sessionLeasing"]["leasingNameCrypt"]."&leasingName=" . $_SESSION["sessionLeasing"]["leasingName"] . "' />"; 			    			
						echo "<script type='text/javascript'>window.location.replace('".base_domain . "/?who=" . $_SESSION["sessionLeasing"]["leasingNameCrypt"] . "&leasingName=" .$_SESSION["sessionLeasing"]["leasingName"]. "');</script>";
						ValidSuccess();

					} 
					else 
					{

						InvalidCustom("wrong otp, your OTP is not match");

					}

			}
			else
			{

				InvalidFormRequired();	

			}

		}

		else 
		{

			SessionDestroyPublic();

		}
?>