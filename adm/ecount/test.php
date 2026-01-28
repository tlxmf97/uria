<?
	include_once("_common.php");
	include_once("./config.php");
	
	$code = array('테스트EG-4.00');
	$qty = array('2');
	$cust = array('01047962928');
	$cust_des = array('테스트 상점');
	$price = array('32000');
	fnSetOrder($code, '', $qty, $cust, $cust_des, $price);
?>