<?
	include_once("_common.php");

	$sql = "update g1_cust_order set status = '{$v}' where od_id = '{$od_id}'";
	sql_query($sql);
?>