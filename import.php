<?php

	require_once "app/function.php";
    ini_set('max_execution_time', 0);//unlimited time for - Maximum execution time of 30 seconds exceeded
    set_time_limit(0);//unlimited time for - Maximum execution time of 30 seconds exceeded

	//stmtq = handler->prepare("LOAD DATA LOCAL INFILE 'C:/Users/yozzeemos/Desktop/pros/ed/2201--------------------.txt' INTO TABLE it_dpack_mobile FIELDS TERMINATED BY '\t' LINES TERMINATED BY '\n'");
	//stmtq->execute();



	// $stmtq = $handler->prepare("LOAD DATA LOCAL INFILE 'C:/Users/yozzeemos/Desktop/gift.txt' INTO TABLE gift FIELDS TERMINATED BY '\t' LINES TERMINATED BY '\n' (id, giftName, giftDescription, giftQuantity, giftPictures, postingDateTime) SET postingDateTime = NULL");
	// $stmtq->execute();


	$stmtq = $handler->prepare("LOAD DATA LOCAL INFILE 'C:/Users/yozzeemos/Desktop/mastermanpower.txt' INTO TABLE master_man_power FIELDS TERMINATED BY '\t' LINES TERMINATED BY '\n' (masterManPowerId, salesType, dealerCode, dealerName, yamahaManPowerId, employeeCode, employeeName, specificPosition, workingStatus, email, mobilePhone, status)");
	$stmtq->execute();