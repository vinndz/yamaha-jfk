<?php

	define("basedomain", "http://localhost/iims2026");

	if (!isset($_SERVER["HTTP_REFERER"]) && count(get_included_files()) == 1) 
	{
		header("location:" . basedomain);
		exit();
	}
	else
	{

		try 
		{
		
		    $handler = new PDO('mysql:host=localhost;dbname=iims_2026', 'root' , "", array(PDO::MYSQL_ATTR_LOCAL_INFILE => true));
		    $handler->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

			date_default_timezone_set('Asia/Jakarta');
			// General start 
			define("base_server_name", $_SERVER['SERVER_NAME']);
			define("base_domain", "http://" . $_SERVER['HTTP_HOST'] . "/iims2026");
			define("root_path", $_SERVER["DOCUMENT_ROOT"]);
			define("app_root", __DIR__);
			define("view_root", app_root);
			// General start

			// Ui start
			define("baseCss", "http://" . $_SERVER['HTTP_HOST'] . "/iims2026/assets/css");
			define("baseJs", "http://" . $_SERVER['HTTP_HOST'] . "/iims2026/assets/js");
			define("baseImages", "http://" . $_SERVER['HTTP_HOST'] . "/iims2026/assets/images");
			// Ui start

			// public start
			define("baseCssPublic",  base_domain . "/public/assets/css");
			define("baseJsPublic", base_domain .  "/public/assets/js");
			define("baseImagesPublic", base_domain . "/public/assets/images");
			define("baseVendorPublic", base_domain . "/public/assets/vendor");
			// public start

			// yozzeemos start
			define("baseCssPrivate",  base_domain . "/just_me/assets/css");
			define("baseJsPrivate", base_domain .  "/just_me/assets/js");
			define("baseImagesPrivate", base_domain . "/just_me/assets/images");

		} 
		catch (PDOException $e) 
		{
		
		    echo  "Error!: " . $e->getMessage() . "<br/>";
		    die();
		
		}

	}

?>