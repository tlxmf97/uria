<?
	include_once("_common.php");

	$sql = "delete from g1_cust_price where 1=1 and cust_code = '{$code}'";
	sql_query($sql);


	for($i=0; $i < count($ca_id); $i++){
		$sql = "insert into g1_cust_price set
					cust_code = '{$code}'
					, ca_id = '{$ca_id[$i]}'
					, price1 = '".str_replace(",","",$price1[$i])."'
				";
		sql_query($sql);
	}

	alert("정상적으로 처리되었습니다.");
?>