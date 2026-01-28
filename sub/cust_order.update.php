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
	$k=1000;
	$j=0;


	if(!$member['mb_1'] || !$member['mb_1']){
		alert("회원님의 거래처 정보가 없습니다. 관리자에게 문의하세요.");
	}
	foreach($opt as $key=>$value){

		if($opt_qty[$key] > 0){
			$ecountQTYAry[$key] = fnGetQty($value);
			if($ecountQTYAry[$key] - $opt_qty[$key] < 0){
				$msg = $value." 의 재고수량이 부족합니다. 현재재고량 : ".$ecountQTYAry[$key]."개";
				alert($msg);
			}
				
			$ser_no[$j] = $k;	
			$code[$j] = $opt[$key];
			$qty[$j] = $opt_qty[$key];
			$cust2[$j]= $cust;
			$cust_des2[$j]= $cust_des;
			$price[$j] = "0";
			$remarks[$j] = "쇼핑몰 발주";

			$j++;
		}
	}
	//print_r($cust2);

	$list = fnSetOrder($code, $ser_no, $qty, $cust2, $cust_des2, $price, $remarks);
	alert("정상적으로 처리되었습니다.");
?>