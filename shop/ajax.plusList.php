<?
	include_once("_common.php");
	include_once(G5_ADMIN_PATH."/ecount/config.php");

	$sql = "select * from g5_shop_item where 1=1 and it_id = '{$v}'";
	$it = sql_fetch($sql);
	$dosuAry = getDosuList();		
	$dosuQty = array();
	// 이카운트 일시 정지
	//$dosuQty[$dosuAry[0]]['qty'] = fnGetQty($it['it_dosu_0']);
	for($i=0; $i < count($dosuAry); $i++){
		if($it['it_dosu_'.$i]){
			// 이카운트 일시 정지
			//$dosuQty[$dosuAry[$i]]['qty'] = fnGetQty($it['it_dosu_'.$i]);
			$dosuQty[$dosuAry[$i]]['qty'] = 1000;
		}
	}					
	?>
	<option value="">선택</option>
	<?
	//for($i=0; $i < count($dosuQty); $i++){
	for($i=0; $i < 30; $i++){
	?>
	<option value="<?=$it['it_dosu_'.$i]?>" <?if($dosuQty[$dosuAry[$i]]['qty'] < 1){echo "disabled";}?>>
		<?=$dosuAry[$i]?> <?if($dosuQty[$dosuAry[$i]]['qty'] < 1){?>[품절]<?}?>
	</option>
	<?
	}
	?>