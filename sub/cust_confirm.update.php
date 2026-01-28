<?
	include_once("_common.php");
	include_once(G5_ADMIN_PATH."/ecount/config.php");

	$ecountQTYAry = array();
	// 이카운트 발주서 발송
	$code = array();
	$qty = array();
	$cust2 = array();
	$cust_des2 = array();
	$price = array();
	$ser_no = array();
	$remarks = array();
	$ca_id2 = array();
	$k=1000;
	$j=0;

	if(!$member['mb_1'] || !$member['mb_1']){
		alert("회원님의 거래처 정보가 없습니다. 관리자에게 문의하세요.");
	}

	foreach($opt as $key=>$value){

		if($opt_qty[$key] > 0){
			// 재고오류가 있어서 일시중지
			//$ecountQTYAry[$key] = fnGetQty($value);
			$ecountQTYAry[$key] = 100;
			// 장바구니에 있는 갯수도 구한다.
			$sql = "select * from g1_cust_tmp where 1=1 and mb_id = '{$member['mb_id']}' and code = '{$opt[$key]}'";
			$row = sql_fetch($sql);

			if($ecountQTYAry[$key] - ($opt_qty[$key]+$row['qty']) < 0){
				$msg = $value." 의 재고수량이 부족합니다. 현재재고량 : ".$ecountQTYAry[$key]."개";
				//alert($msg);
				$qty[$j] = 0;
			}else{
				
				$qty[$j] = $opt_qty[$key];
			}
				
			$ser_no[$j] = $k;	
			$code[$j] = $opt[$key];
			$ca_id2[$j] = $ca_id[$key];
			//$qty[$j] = $opt_qty[$key];
			$cust2[$j]= $cust;
			$cust_des2[$j]= $cust_des;
			$price[$j] = "0";
			$remarks[$j] = "쇼핑몰 발주";

			$j++;
		}
	}

	for($i=0; $i < count($ecountQTYAry); $i++){
		$sql = "select count(gt_id) cnt from g1_cust_tmp where 1=1 and mb_id = '{$member['mb_id']}' and code = '{$code[$i]}' and cust = '{$cust2[$i]}' and cust_des = '{$cust_des2[$i]}' and status = '장바구니'";
		$row = sql_fetch($sql);
		if($row['cnt'] > 0){
			if($qty[$i] == 0){
				$sql = "update g1_cust_tmp set qty = 0 where 1=1 and mb_id = '{$member['mb_id']}' and code = '{$code[$i]}' and cust = '{$cust2[$i]}' and cust_des = '{$cust_des2[$i]}'";
				sql_query($sql);
			}else{
				$sql = "update g1_cust_tmp set qty = qty + {$qty[$i]} where 1=1 and mb_id = '{$member['mb_id']}' and code = '{$code[$i]}' and cust = '{$cust2[$i]}' and cust_des = '{$cust_des2[$i]}'";
				sql_query($sql);
			}
		}else{
			$sql = "insert into g1_cust_tmp set
						mb_id = '{$member['mb_id']}'
						, ca_id = '{$ca_id2[$i]}'
						, code = '{$code[$i]}'
						, cust = '{$cust2[$i]}'
						, cust_des = '{$cust_des2[$i]}'
						, qty = '{$qty[$i]}'
						, price = '{$price[$i]}'
						, remarks = '{$remarks[$i]}'
					";
			sql_query($sql);
		}
	}
	//print_r($ser_no);

	goto_url('./cust_confirm_cart.php');
?>