<?
	include_once("_common.php");
	include_once(G5_PATH."/adm/ecount/config.php");

	$sql = "select * from g5_shop_item where 1=1 ";
	$result= sql_query($sql);
	$ary = array();
	for($i=0; $row = sql_fetch_array($result); $i++){
		for($j=0; $j <= 29; $j++){
			if($row['it_dosu_'.$j]){
				if (in_array($row['it_dosu_'.$j], $ary)) {
				}else{
					array_push($ary, $row['it_dosu_'.$j]);
				}
			}
		}
	}
	
	fnELogin();

	for($i=0; $i < count($ary); $i++){
		$sql = "select count(*) cnt from g1_qty where 1=1 and code = '{$ary[$i]}'";
		$row = sql_fetch($sql);
		$list = fnGetQty2($ary[$i]);
		echo $list['Status'];
		if($list['Status'] != 200){
			
			$list = fnGetQty2($ary[$i]);
			usleep(5000000);
			
		}
		usleep(5000000);
		$qty = round($list['Data']['Result']['BAL_QTY']);

		if($row['cnt'] < 1){
			$sql = "insert into g1_qty set code = '{$ary[$i]}', qty = '{$qty}', gq_update = now()";
			sql_query($sql);
		}else{
			$sql = "update g1_qty set qty = '{$qty}', gq_update = now() where 1=1 and code = '{$ary[$i]}' ";
			sql_query($sql);
		}
	}
	
?>