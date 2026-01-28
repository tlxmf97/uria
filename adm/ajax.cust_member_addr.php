<?
	include_once("_common.php");

	$sql = "update g1_cust_member set addr = '{$addr}' where 1=1 and idx = '{$idx}'";
	sql_query($sql);
?>