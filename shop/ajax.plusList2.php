<?
	include_once("_common.php");
	include_once(G5_ADMIN_PATH."/ecount/config.php");

	$sql = "select * from g5_shop_item where 1=1 and it_id = '{$v}'";
	$it = sql_fetch($sql);
	$dosuAry = getDosuList();		




	$dosuQty = array();
	
	$qty = 0;
	for($j=0; $j <= 29; $j++){
		$qty = fnGetDBQty($it['it_dosu_'.$j]);

		// 문제가 발생되어 세팅
		if($config['cf_1'] == "1"){
			if($it['it_dosu_'.$j]){
				$qty = 100;
			}
		}
		// 문제가 발생되어 세팅

		if($qty <= 10){
			$qty = 0;
		}
		$dosuQty[$dosuAry[$j]]['qty'] = $qty;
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