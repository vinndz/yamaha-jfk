<?php
@session_start(); 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

	if (!isset($_SERVER["HTTP_REFERER"]) && count(get_included_files()) == 1) 
	{

		define("basedomain", "http://localhost/iims2026");
		header("location:" . basedomain);
		exit();

	}
	else
	{

		require "start.php";

		require root_path . "/iims2026/public/assets/vendor/php/phpmailer/src/Exception.php";
		require root_path . "/iims2026/public/assets/vendor/php/phpmailer/src/PHPMailer.php";
		require root_path . "/iims2026/public/assets/vendor/php/phpmailer/src/SMTP.php";

		function titleDefault() 
		{
			echo "WhoAmI";	
		}

		function Connect() 
		{
			$handler;
			error_reporting(1);
		}

		function GetAge($string)
		{
			# PHP >= 5.3.0
			$date_of_birth 	= new DateTime($string);
			$date_now   	= new DateTime('today');
			return $date_of_birth->diff($date_now)->y;
			# procedural
			# echo date_diff(date_create('1970-02-01'), date_create('today'))->y;
		}

		function rupiahFormat($string)
		{
			
			$result = "Rp " . number_format($string,2,', ','.');
			return $result;
		 
		}

		function CountWord($string) 
		{
			$count = count(explode(" ",$string));
			return $count;
		}

		function LimitWord($string, $word_limit) 
		{
	        $words = explode(" ", $string);
	        $words = implode(" ", array_slice($words, 0, $word_limit));
	        return $words; 
	    }

	    function LimitCharacter($string)
	    {
			$string = substr($string, 0, 50);
			return $string;
	    }

		function AntiSqlInjection($sql) 
		{
			Connect();
			//$sql = mysql_real_escape_string($sql);
			$sql = strip_tags($sql);
			$sql = trim($sql);
			$sql = stripslashes($sql);
			$sql = filter_var($sql, FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_HIGH);
			$sql = isset($sql) ? $sql : "";
			//$sql = htmlentities($sql);
			return $sql; 
		}

	    function Encrypt($text) 
	    {  
	    	$key = "y_o-z_z-e_e-m_o-s_crypt+";
	    	$iv = mcrypt_create_iv(mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB), MCRYPT_RAND);
	    	$encode = trim(base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, $key, $text, MCRYPT_MODE_ECB, $iv)));
	        return $encode;
	    }

		function GetRealIp() 
		{
		    $clientip      = isset($_SERVER["HTTP_CLIENT_IP"]) && $_SERVER["HTTP_CLIENT_IP"] ? $_SERVER["HTTP_CLIENT_IP"] : false;
		    $xforwarderfor = isset($_SERVER["HTTP_X_FORWARDED_FOR"]) && $_SERVER["HTTP_X_FORWARDED_FOR"] ? $_SERVER["HTTP_X_FORWARDED_FOR"] : false;
		    $xforwarded    = isset($_SERVER["HTTP_X_FORWARDED"]) && $_SERVER["HTTP_X_FORWARDED"] ? $_SERVER["HTTP_X_FORWARDED"] : false;
		    $forwardedfor  = isset($_SERVER["HTTP_FORWARDED_FOR"]) && $_SERVER["HTTP_FORWARDED_FOR"] ? $_SERVER["HTTP_FORWARDED_FOR"] : false;
		    $forwarded     = isset($_SERVER["HTTP_FORWARDED"]) && $_SERVER["HTTP_FORWARDED"] ? $_SERVER["HTTP_FORWARDED"] : false;
		    $remoteadd     = isset($_SERVER["REMOTE_ADDR"]) && $_SERVER["REMOTE_ADDR"] ? $_SERVER["REMOTE_ADDR"] : false;
		    
		    // Function to get the client ip address
		    if ($clientip !== false) 
		    {
		        $ipaddress = $clientip;
		    } 
		    elseif($xforwarderfor !== false) 
		    {
		        $ipaddress = $xforwarderfor;
		    } 
		    elseif($xforwarded !== false) 
		    {
		        $ipaddress = $xforwarded;
		    } 
		    elseif($forwardedfor !== false) 
		    {
		        $ipaddress = $forwardedfor;
		    } 
		    elseif($forwarded !== false) 
		    {
		        $ipaddress = $forwarded;
		    } 
		    elseif($remoteadd !== false) 
		    {
		        $ipaddress = $remoteadd;
		    } 
		    else 
		    {
		        $ipaddress = false; # unknown
		    }
		    return $ipaddress;
		}

		function TokenAuthCreate()
		{
			unset($_SESSION['token_sess']);
			unset($_SESSION['token_ip']);
			unset($_SESSION['token_browser']);

	        if (!isset($_SESSION["token_sess"]) || !isset($_SESSION["token_ip"]) || !isset($_SESSION["token_browser"]) || empty($_SESSION["token_sess"]) || empty($_SESSION["token_ip"]) || empty($_SESSION["token_browser"])) 
	        {
	        	$key = "y_o-z_z-e_e-m_o-s_c-r_y-p_t";
	        	// token ses
				$ip             		= GetRealIp();
		        $date_now  				= date("d/m/Y");
		        $time_now   			= date("H:i:s");
		        $milliseconds   		= round(microtime(true) * 1000);
		        $_SESSION["token_sess"] = md5($ip . "-" . $date_now . "-" . $time_now . "-" . $milliseconds  . $key); 
	        	// token ip
				$ip_detect             	= GetRealIp();
		        $_SESSION["token_ip"]   = $ip_detect; 
	        	// token browser
				$browser_detect             = $_SERVER["HTTP_USER_AGENT"];
		        $_SESSION["token_browser"]  = $browser_detect; 
	        }
		}

	    function TokenFieldTokenAuth() 
	    {
	    	$token_sess 	= "<input type='hidden' name='token_sess' value='" . $_SESSION["token_sess"] . "'>";
	    	$token_ip 		= "<input type='hidden' name='token_ip' value='" . $_SESSION["token_ip"] . "'>";
	    	$token_browser 	= "<input type='hidden' name='token_browser' value='" . $_SESSION["token_browser"] . "'>";
	    	return $token_sess . $token_ip . $token_browser;
	    }

		function SessionDestroyPublic() 
		{
			unset($_SESSION["token_sess"]);
			unset($_SESSION["token_ip"]);
			unset($_SESSION["token_browser"]);
	    	unset($_SESSION["signIn"]);
	    	unset($_SESSION["access"]);
	        session_destroy();
			header("location:" . basedomain);
			echo "<meta http-equiv='refresh' content='0;URL=" . base_domain . " />"; 			    			
			echo "<meta http-equiv='refresh' content='0;" . base_domain . "' />"; 	
	        exit();
		}

		function SessionDestroyPrivate() 
		{
			unset($_SESSION["token_sess"]);
			unset($_SESSION["token_ip"]);
			unset($_SESSION["token_browser"]);
	    	unset($_SESSION["signIn"]);
	    	unset($_SESSION["access"]);
	        session_destroy();
			header("location:" . basedomain . "/just_me/auth/");
			echo "<meta http-equiv='refresh' content='0;URL=" . base_domain . "/just_me/auth/' />"; 			    			
			echo "<meta http-equiv='refresh' content='0;" . base_domain . "/just_me/auth/' />"; 			    			
	        exit();
		}

		function RedirectToAuth() 
		{
			header("location:" . basedomain);
	        exit();
		}	

		Connect();

		function cannotDirectAccessPrivate() 
		{
			$cannotDirectAccessPrivate = ( (!isset($_SERVER["HTTP_REFERER"]) || count(get_included_files()) == 1) )  ? SessionDestroyPrivate() : false;
			return $cannotDirectAccessPrivate;
		}

	    function isLoggedInPrivate() 
	    {
	    	cannotDirectAccessPrivate();
			
			$isLoggedInPrivate =	
								(
									$_SESSION["token_browser"] === $_SERVER["HTTP_USER_AGENT"]  ?
			  		  				(
			  		  					$_SESSION["token_ip"] === GetRealIp() ? 
										( 
											isset($_SESSION["token_sess"]) && !empty($_SESSION["token_sess"]) && 
											isset($_SESSION["token_ip"]) && !empty($_SESSION["token_ip"]) && 
											isset($_SESSION["token_browser"]) && !empty($_SESSION["token_browser"]) &&
				    						isset($_SESSION["signIn"]) && !empty($_SESSION["signIn"]) &&
				    						//isset($_SESSION["access"]) && !empty($_SESSION["access"]) &&
				    						$_SESSION["signIn"]["level"] == "Administrator" && 
				    						$_SESSION["signIn"]["status"] == "Active"
				    						? true : SessionDestroyPrivate() 
				    					) : SessionDestroyPrivate()
			  						) : SessionDestroyPrivate() 
			  		  			);

			return $isLoggedInPrivate;	
	    }

		function cannotDirectAccessPublic() 
		{
			$cannotDirectAccessPublic = ( (!isset($_SERVER["HTTP_REFERER"]) || count(get_included_files()) == 1) )  ? SessionDestroyPrivate() : false;
			return $cannotDirectAccessPublic;
		}

	    function isLoggedInPublic() 
	    {
	    	//cannotDirectAccessPublic();
			
			$isLoggedInPublic =	
								(
									$_SESSION["token_browser"] === $_SERVER["HTTP_USER_AGENT"]  ?
			  		  				(
			  		  					$_SESSION["token_ip"] === GetRealIp() ? 
										( 
											isset($_SESSION["token_sess"]) && !empty($_SESSION["token_sess"]) && 
											isset($_SESSION["token_ip"]) && !empty($_SESSION["token_ip"]) && 
											isset($_SESSION["token_browser"]) && !empty($_SESSION["token_browser"]) &&
				    						isset($_SESSION["signIn"]) && !empty($_SESSION["signIn"]) &&
				    						//isset($_SESSION["access"]) && !empty($_SESSION["access"]) &&
				    						$_SESSION["signIn"]["level"] == "Member" && 
				    						$_SESSION["signIn"]["status"] == "Active"
				    						? true : SessionDestroyPublic() 
				    					) : SessionDestroyPublic()
			  						) : SessionDestroyPublic() 
			  		  			);

			return $isLoggedInPublic;	
	    }

	    function permissionAccess() 
	    {

            for ($i=0; $i < $c = is_countable($_SESSION["access"]) && count($_SESSION["access"]); $i++) 
            { 
                $accessRoleUserLevel    = array($_SESSION["access"][$i]["role_user_level"]);
                $accessRoleUserType     = array($_SESSION["access"][$i]["role_user_type"]);
                $accessSlug             = array($_SESSION["access"][$i]["role_slug"]);
                $accessSlugCrypt        = array($_SESSION["access"][$i]["role_slug_crypt"]);
                $accessRoleCreateData   = array($_SESSION["access"][$i]["role_create_data"]);
                $accessRoleUpdateData   = array($_SESSION["access"][$i]["role_update_data"]);
                $accessRoleDeleteData   = array($_SESSION["access"][$i]["role_delete_data"]);
                $accessRoleViewData     = array($_SESSION["access"][$i]["role_view_data"]);

                if (
                	implode(",", $accessRoleUserLevel) == "Administrator" &&
                	implode(",", $accessRoleUserType) == "Administrator" &&          	
                	AntiSqlInjection($_GET["page"]) == implode(",",  $accessSlugCrypt) && 
                	implode(",", $accessRoleCreateData) == "No" &&
                	implode(",", $accessRoleUpdateData) == "No" &&
                	implode(",", $accessRoleDeleteData) == "No" &&
                	implode(",", $accessRoleViewData) == "No"
                	) 
                {

                    // Dont have permission
                    header ("location:pages.php?page=" . md5("dont-have-permission") . "&level=" . md5("Administrator") . "&status=" . md5("Active"));
                    exit();

                } 
                else
                {

					SessionDestroyPrivate();

                }

            }
	    }

		function executeQuery($query, $params) 
		{
		    global $handler;
		    $stmt = $handler->prepare($query);
		    $stmt->execute($params);
		    return $stmt = $stmt->fetchAll();
		}

		function executeQueryInsertUpdateDelete($query, $params) 
		{
		    global $handler;
		    $stmt = $handler->prepare($query);
		    return $stmt->execute($params);
		}

		function executeRowCount($query, $params) 
		{
		    global $handler;
		    $stmt = $handler->prepare($query);
		    $stmt->execute($params);
		    return $stmt = $stmt->rowCount();
		}

	    function TheAuthenticate($level_string, $for_apps_string) 
	    {
			if( $_SESSION["token_browser"] === $_SERVER["HTTP_USER_AGENT"] )
			{

			 	if( $_SESSION["token_ip"] === GetRealIp() )
			  	{

			    	if (!empty($_SESSION["token_sess"]) && !empty($_SESSION["token_ip"]) && !empty($_SESSION["token_browser"]) ) 
			    	{

			    		if ($_SESSION["signIn"]["level"] == $level_string AND $_SESSION["signIn"]["for_apps"] == $for_apps_string AND $_SESSION["signIn"]["status"] == "Active")
			      		{
			      			return true;
			      		} 
			      		else 
			      		{
			      			return false;
			      		}

			    	} 
			    	else 
			    	{
			      		return false;
			    	}
			  	}
			  	else
			  	{
			  		return false;
			  	}

			}
			else
			{
				return false;
			}

			//return $string;
	    }

		function DeleteAllFiles($target) 
		{
		    if (is_dir($target))
		    {

		        $allFilesInFolder = glob($target . "*"); //GLOB_MARK adds a slash to directories returned

				chmod($allFilesInFolder, 0777);

		        foreach($allFilesInFolder as $file)
		        {
		    
		       		unlink($file);
		    
		        }
		    
		    } 
		    else
		    {
		    
		    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, there is not a directory.</p>";
				exit();
		    
		    }
		}

		function MultipleDeleteFiles($target, $filename) 
		{
		    if (is_dir($target))
		    {

		        $files = glob($target . $filename); //GLOB_MARK adds a slash to directories returned

				chmod($files, 0777);

		        foreach($files as $file)
		        {
		    		if (is_file($file)) 
		    		{
		    		
		    			unlink($file);
		    		
		    		} 
		    		else 
		    		{

		    		}

		    
		        }
		    
		    } 
		    else
		    {
		    
		    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, there is not a directory.</p>";
				exit();
		    
		    }
		}

		function addUpdateFormWithLabel($label, $type, $extension, $id, $class, $name, $value, $placeholder) 
		{
		    if ($type == "text")
		    {
		        $form = '<div class="form-group">
		        			<label>'.$label.'</label>
		        		 	<input type="' . $type . '" ' . $extension . ' id="' . $id . '"class="' . $class . '" name="' . $name . '" value="' . $value . '" placeholder="'.$placeholder.'">
		        		 </div>
		        		 ';
		    }
		    else if ($type == "password")
		    {
		        $form = '<div class="form-group">
		        			<label>'.$label.'</label>
		        		<input type="' . $type . '" ' . $extension . ' id="' . $id .  'class="' . $class . '" name="' . $name . '" value="' . $value . '" placeholder="'.$placeholder.'">
		        		</div>';
		    }
		    else if ($type == "color")
		    {
		        $form = '<div class="form-group">
		        			<label>'.$label.'</label>
		        		<input type="' . $type . '" ' . $extension . ' id="' . $id .  'class="' . $class . '" name="' . $name . '" value="' . $value . '" placeholder="'.$placeholder.'">
		        		</div>';
		    }
		    else if ($type == "search")
		    {
		        $form = '<div class="form-group">
		        			<label>'.$label.'</label>
		        		<input type="' . $type . '" ' . $extension . ' id="' . $id .  'class="' . $class . '" name="' . $name . '" value="' . $value . '" placeholder="'.$placeholder.'">
		        		</div>';
		    }
		    else if ($type == "number")
		    {
		        $form = '<div class="form-group">
		        			<label>'.$label.'</label>
		        		<input type="' . $type . '" ' . $extension . ' id="' . $id .  'class="' . $class . '" name="' . $name . '" value="' . $value . '" placeholder="'.$placeholder.'">
		        		</div>';
		    }
		    else if ($type == "file")
		    {
		        $form = '<div class="form-group">
		        			<label>'.$label.'</label>
		        		<input type="' . $type . '" ' . $extension . ' id="' . $id .  'class="' . $class . '" name="' . $name . '" value="' . $value . '" placeholder="'.$placeholder.'">
		        		</div>';
		    }
		    else if ($type == "email")
		    {
		        $form = '<div class="form-group">
		        			<label>'.$label.'</label>
		        		<input type="' . $type . '" ' . $extension . ' id="' . $id .  'class="' . $class . '" name="' . $name . '" value="' . $value . '" placeholder="'.$placeholder.'">
		        		</div>';
		    }
		    else if ($type == "textarea")
		    {
		        $form = '<div class="form-group">
		        			<label>'.$label.'</label>
				        <textarea class="form-control no-resize'.$class.'"' . $extension . ' id="' . $id . '" name="'.$name.'" placeholder="'.$placeholder.'">'.$value.'</textarea>
				        </div>';
		    }
		    else if ($type == "hidden")
		    {
		        $form = '<label>'.$label.'</label><input type="' . $type . '" ' . $extension . ' id="' . $id . 'class="' . $class . '" name="' . $name . '" value="' . $value . '" placeholder="'.$placeholder.'">';
			}	        
		    else if ($type == "select")
		    {
		        $form = '<label>' . $label . '</label><select type="' . $type . '" ' . $extension. ' id="' . $id . '"class="'.$class.'" name="'.$name.'" value="' . $value . '" placeholder="'.$placeholder.'">';
		    }
		    else if ($type == "checkbox")
		    {
		        $form = '<label>' . $label . '</label><input type="checkbox" '.$extension. ' id="' . $id . 'class="'.$class.'" name="'.$name.'" value="'.$value.'" >';
		    }
		    else if ($type == "radio")
		    {
		        $form = '<label>' . $label . '</label>input type="radio" name="'.$name.'" value="'.$value.'" >';
		    }
		    else if ($type == "submit")
		    {
		        $form = '<label>' . $label . '</label><input type="submit" '.$extension.' class="rounded '.$class.'" name="'.$name.'" value="'.$value.'">';
		    }
		    else if ($type == "reset")
		    {
		        $form = '<label>' . $label . '</label><input type="reset" '.$extension.' class="rounded '.$class.'" name="'.$name.'" value="'.$value.'">';
		    }
		    else
		    {
		        $form = 'Others';
		    }

		    return $form;
		}

		function viewFormWithLabel($label, $extension, $class, $type, $value) 
		{
		    if ($type == "text")
		    {
		        $form = '<div class="form-group"><label>' . $label . '</label><input type="text" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled></div>';
		    }
		    else if ($type == "password")
		    {
		        $form = '<div class="form-group"><label>' . $label . '</label><input type="password" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled></div>';
		    }
		    else if ($type == "select")
		    {
		        $form = '<div class="form-group"><label>' . $label . '</label><select '.$extension.' class="rounded '.$class.'" disabled></div>';
		    }
		    else if ($type == "checkbox")
		    {
		        $form = '<div class="form-group"><label>' . $label . '</label><input type="checkbox" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled></div>';
		    }
		    else if ($type == "radio")
		    {
		        $form = '<div class="form-group"><label>' . $label . '</label><input type="radio" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled></div>';
		    }
		    else if ($type == "color")
		    {
		        $form = '<div class="form-group"><label>' . $label . '</label><input type="color" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled></div>';
		    }
		    else if ($type == "search")
		    {
		        $form = '<div class="form-group"><label>' . $label . '</label><input type="search" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled></div>';
		    }
		    else if ($type == "number")
		    {
		        $form = '<div class="form-group"><label>' . $label . '</label><input type="number" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled></div>';
		    }
		    else if ($type == "hidden")
		    {
		        $form = '<div class="form-group"><label>' . $label . '</label><input type="hidden" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled></div>';
		    }
		    else if ($type == "file")
		    {
		        $form = '<div class="form-group"><label>' . $label . '</label><input type="file" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled></div>';
		    }
		    else if ($type == "email")
		    {
		        $form = '<div class="form-group"><label>' . $label . '</label><input type="email" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled></div>';
		    }
		    else if ($type == "textarea")
		    {
		        $form = '<div class="form-group"><label>' . $label . '</label><textarea class="form-control no-resize" rows="10" disabled>'.$value.'</textarea></div>';
		    }
		    else if ($type == "submit")
		    {
		        $form = '<div class="form-group"><label>' . $label . '</label><input type="submit" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled></div>';
		    }
		    else if ($type == "reset")
		    {
		        $form = '<div class="form-group"><label>' . $label . '</label><input type="reset" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled></div>';
		    }
		    else
		    {
		        $form = 'Others';
		    }
		    
		    return $form;
		}

		function addUpdateFormWithoutLabel($type, $extension, $class, $name, $value, $placeholder) 
		{
		    if ($type == "text")
		    {
		        $form = '<input type="text" '.$extension.' class="rounded '.$class.'" name="'.$name.'" value="'.$value.'" placeholder="'.$placeholder.'">';
		    }
		    else if ($type == "password")
		    {
		        $form = '<input type="password" '.$extension.' class="rounded '.$class.'" name="'.$name.'" value="'.$value.'" placeholder="'.$placeholder.'">';
		    }
		    else if ($type == "select")
		    {
		        $form = '<select '.$extension.' class="rounded '.$class.'" name="'.$name.'" >';
		    }
		    else if ($type == "checkbox")
		    {
		        $form = '<input type="checkbox" '.$extension.' class="rounded '.$class.'" name="'.$name.'" value="'.$value.'" >';
		    }
		    else if ($type == "radio")
		    {
		        $form = '<input type="radio" name="'.$name.'" value="'.$value.'" >';
		    }
		    else if ($type == "color")
		    {
		        $form = '<input type="color" '.$extension.' class="rounded '.$class.'" name="'.$name.'" value="'.$value.'" placeholder="'.$placeholder.'">';
		    }
		    else if ($type == "search")
		    {
		        $form = '<input type="search" '.$extension.' class="rounded '.$class.'" name="'.$name.'" value="'.$value.'" placeholder="'.$placeholder.'">';
		    }
		    else if ($type == "number")
		    {
		        $form = '<input type="number" '.$extension.' class="rounded '.$class.'" name="'.$name.'" value="'.$value.'" placeholder="'.$placeholder.'">';
		    }
		    else if ($type == "hidden")
		    {
		        $form = '<input type="hidden" '.$extension.' class="rounded '.$class.'" name="'.$name.'" value="'.$value.'" placeholder="'.$placeholder.'">';
		    }
		    else if ($type == "file")
		    {
		        $form = '<input type="file" '.$extension.' class="rounded '.$class.'" name="'.$name.'" value="'.$value.'" placeholder="'.$placeholder.'">';
		    }
		    else if ($type == "email")
		    {
		        $form = '<input type="email" '.$extension.' class="rounded '.$class.'" name="'.$name.'" value="'.$value.'" placeholder="'.$placeholder.'">';
		    }
		    else if ($type == "textarea")
		    {
		        $form = '<textarea '.$extension.' class="rounded '.$class.'" name="'.$name.'" placeholder="'.$placeholder.'">'.$value.'</textarea>';
		    }
		    else if ($type == "submit")
		    {
		        $form = '<input type="submit" '.$extension.' class="rounded '.$class.'" name="'.$name.'" value="'.$value.'">';
		    }
		    else if ($type == "reset")
		    {
		        $form = '<input type="reset" '.$extension.' class="rounded '.$class.'" name="'.$name.'" value="'.$value.'">';
		    }
		    else
		    {
		        $form = 'Others';
		    }

		    return $form;
		}

		function viewFormWithoutLabel($type, $extension, $class, $value) 
		{
		    if ($type == "text")
		    {
		        $form = '<input type="text" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled>';
		    }
		    else if ($type == "password")
		    {
		        $form = '<input type="password" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled>';
		    }
		    else if ($type == "select")
		    {
		        $form = '<select '.$extension.' class="rounded '.$class.'" disabled>';
		    }
		    else if ($type == "checkbox")
		    {
		        $form = '<input type="checkbox" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled>';
		    }
		    else if ($type == "radio")
		    {
		        $form = '<input type="radio" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled>';
		    }
		    else if ($type == "color")
		    {
		        $form = '<input type="color" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled>';
		    }
		    else if ($type == "search")
		    {
		        $form = '<input type="search" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled>';
		    }
		    else if ($type == "number")
		    {
		        $form = '<input type="number" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled>';
		    }
		    else if ($type == "hidden")
		    {
		        $form = '<input type="hidden" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled>';
		    }
		    else if ($type == "file")
		    {
		        $form = '<input type="file" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled>';
		    }
		    else if ($type == "email")
		    {
		        $form = '<input type="email" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled>';
		    }
		    else if ($type == "textarea")
		    {
		        $form = '<textarea '.$extension.' class="rounded '.$class.'" rows="10" disabled>'.$value.'</textarea>';
		    }
		    else if ($type == "submit")
		    {
		        $form = '<input type="submit" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled>';
		    }
		    else if ($type == "reset")
		    {
		        $form = '<input type="reset" '.$extension.' class="rounded '.$class.'" value="'.$value.'" disabled>';
		    }
		    else
		    {
		        $form = 'Others';
		    }
		    
		    return $form;
		}

	    function MustRequired()
	    {
			require_once __DIR__ . '/../assets/php/phpexcelnew/vendor/autoload.php';
			require_once __DIR__ . '/../assets/php/phpmailer/PHPMailerAutoload.php';
	    }

		function DirectToDontChangesAnyVariable($level) 
		{
            header ('location:pages.php?apps_name=all&page=dont-changes-any-variables&level='.md5($level).'&status='.md5("Active").'&public_status='.md5("Yes").'');
            return $level;
		}

		function DirectTo404($level)
		{
            header ('location:pages.php?apps_name=all&page=404s&level='.md5($level).'&status='.md5("Active").'&public_status='.md5("Yes").'');
            return $level;
		}		

	    function PleaseBackToYourDashboard($string)
	    {
            echo "<div class='container-fluid text-center'>
                    <div class='welcome'>
                    	<h1>Hi, " . $string . "</h1>
                        <h3 class='lead'>Please, fill out the form in your dashboard.<br/><a href='" .  base_domain . "/public/auth/member/pages.php?page=dc7161be3dbf2250c8954e560cc35060&level=77e6cb59f088a2937324f798be141b4b&status=18ff74f43da410c5529f7d6fca84f115'>Click here</a></h3>
                     </div>
                  </div>";

            return $string;
	    }

	    function ValidSuccess() 
	    {
	    	echo "<p class='rounded alert alert-success'>Successfully.</p>";
			//exit();
	    }

	    function InvalidChangesInspectElement() 
	    {
            echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, don't changes anything in inspect element.</p>";
            //exit();
	    }

	    function InvalidFormRequired() 
	    {
        	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, the form with * can't leave empty.</p>";
            //exit();
	    }

	    function InvalidCannotInsertOrUpdateOrDelete() 
	    {
	    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, please check your connection.</p>";
			//exit();
	    }

	    function InvalidCannotChangesAnything() 
	    {
	    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, you cannot changes anything.</p>";
			//exit();
	    }

	    function InvalidSameValue() 
	    {
	    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, the all value on this form already exist in DB.</p>";
			//exit();
	    }

	    function InvalidMustUnique() 
	    {
	    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, some form already exist in DB, must be unique.</p>";
			//exit();
	    }

	    function InvalidDontHaveDataForDelete() 
	    {
	    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, you cannot changes anything.</p>";
			//exit();
	    }

	    function InvalidJustOneClick() 
	    {
	    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, please just one click.</p>";
			//exit();
	    }

	    function ValidCustom($string) 
	    {
	    	echo "<p class='rounded alert alert-success'>Successfully. " . $string . ".</p>";
			//exit();

			return $string;
	    }

	    function InvalidCustom($string) 
	    {
	    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, " . $string . ".</p>";
			//exit();

			return $string;
	    }

	    function youDontHaveDataNow() {
	    	echo "<h1 class='text-center'>Sorry, you don't have a data now.</h1>";
	    	//exit();
	    }

	    function dataNotFound() {
	    	echo "<h1 class='text-center'>Sorry, data not found.</h1>";
	    	//exit();
	    }

	    function ValidSuccessNoExit() 
	    {
	    	echo "<p class='rounded alert alert-success'>Successfully.</p>";
	    }

	    function InvalidChangesInspectElementNoExit() 
	    {
            echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, don't changes anything in inspect element.</p>";
	    }

	    function InvalidFormRequiredNoExit() 
	    {
        	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, the form with * can't leave empty.</p>";
	    }

	    function InvalidCannotInsertOrUpdateOrDeleteNoExit() 
	    {
	    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, please check your connection.</p>";
	    }

	    function InvalidCannotChangesAnythingNoExit() 
	    {
	    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, you cannot changes anything.</p>";
	    }

	    function InvalidSameValueNoExit() 
	    {
	    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, the all value on this form already exist in DB.</p>";
	    }

	    function InvalidMustUniqueNoExit() 
	    {
	    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, some form already exist in DB, must be unique.</p>";
	    }

	    function InvalidJustOneClickNoExit() 
	    {
	    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, please just one click.</p>";
	    }

	    function InvalidDontHaveDataForDeleteNoExit() 
	    {
	    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, you cannot changes anything.</p>";
	    }

	    function InvalidCustomNoExit($string) 
	    {
	    	echo "<p class='rounded alert alert-danger'>Upss.. Something wrong, " . $string . ".</p>";
			return $string;
	    }

		function sendMail($setToMail, $setToName, $setMailSubject, $setMailBody, $setMailAltBody, $setAttachmentFile, $setAttachmentFileName, $ifMailSuccessMessage)
		{

			//Create an instance; passing `true` enables exceptions
			$mail = new PHPMailer(true);

			try {
			    //Server settings
			    //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
			    $mail->isSMTP();                                            //Send using SMTP
			    $mail->SMTPSecure = 'tls';
			    $mail->Host       = "kanigoro.idweb.host";                     //Set the SMTP server to send through
			    $mail->SetLanguage("en", "phpmailer/language");
                $mail->CharSet ="utf-8";
			    $mail->SMTPAutoTLS = true;
			    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
			    $mail->Username   = "no-reply@yamaha-jfk.com";                     //SMTP username
			    $mail->Password   = "_--ajkt#0213--_";                               //SMTP password
			    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
			    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

			    //Recipients
			    $mail->setFrom("no-reply@yamaha-jfk.com", "no-reply - yamaha-jfk.com");
			    $mail->addAddress($setToMail, $setToName);     //Add a recipient
			    //$mail->addAddress($setToMail);               //Name is optional
			    $mail->addReplyTo("no-reply@yamaha-jfk.com", "no-reply - yamaha-jfk.com");
			    //$mail->addCC($setToCc);
			    //$mail->addBCC($setToBcc);

			    //Attachments
			    //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
			    $mail->addAttachment($setAttachmentFile, $setAttachmentFileName);   

			    //Content
			    $mail->isHTML(true);                                  //Set email format to HTML
			    $mail->Subject = $setMailSubject;
			    $mail->Body    = $setMailBody;
			    $mail->AltBody = $setMailAltBody;

			    $mail->send();

			    //echo validCustom($ifMailSuccessMessage);
				echo $ifMailSuccessMessage;
			
			} 
			catch (Exception $e) 
			{
			
			    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
			
			}

			//return $mail . $setToMail . $setToName . $setToCc . $setToBcc . $setMailSubject . $setMailBody . $setMailAltBody . $ifMailSuccessMessage;

		}

		function sendMailOtp($setToMail, $setToName, $setMailSubject, $setMailBody, $setMailAltBody, $ifMailSuccessMessage)
		{

			//Create an instance; passing `true` enables exceptions
			$mail = new PHPMailer(true);

			try {
			    //Server settings
			    //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
			    $mail->isSMTP();                                            //Send using SMTP
			    $mail->SMTPSecure = 'tls';
			    $mail->Host       = "kanigoro.idweb.host";                     //Set the SMTP server to send through
			    $mail->SetLanguage("en", "phpmailer/language");
                $mail->CharSet ="utf-8";
			    $mail->SMTPAutoTLS = true;
			    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
			    $mail->Username   = "no-reply@yamaha-jfk.com";                     //SMTP username
			    $mail->Password   = "_--ajkt#0213--_";                               //SMTP password
			    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
			    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

			    //Recipients
			    $mail->setFrom("no-reply@yamaha-jfk.com", "no-reply - yamahainjfk.com");
			    $mail->addAddress($setToMail, $setToName);     //Add a recipient
			    //$mail->addAddress($setToMail);               //Name is optional
			    $mail->addReplyTo("no-reply@yamaha-jfk.com", "no-reply - yamahainjfk.com");
			    //$mail->addCC($setToCc);
			    //$mail->addBCC($setToBcc);

			    //Attachments
			    //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
			    //$mail->addAttachment($setAttachmentFile, $setAttachmentFileName);   

			    //Content
			    $mail->isHTML(true);                                  //Set email format to HTML
			    $mail->Subject = $setMailSubject;
			    $mail->Body    = $setMailBody;
			    $mail->AltBody = $setMailAltBody;

			    $mail->send();

			    //echo validCustom($ifMailSuccessMessage);
				echo $ifMailSuccessMessage;
			
			} 
			catch (Exception $e) 
			{
			
			    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
			
			}

			//return $mail . $setToMail . $setToName . $setToCc . $setToBcc . $setMailSubject . $setMailBody . $setMailAltBody . $ifMailSuccessMessage;

		}
	}

?>