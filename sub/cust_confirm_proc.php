<?
	error_reporting(E_ALL);
    ini_set('display_errors', '0');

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
	$dan = array();

	$k=mt_rand(1000, 9999);;
	$j=0;

	if(!$member['mb_1'] || !$member['mb_1']){
		alert("회원님의 거래처 정보가 없습니다. 관리자에게 문의하세요.");
	}

	$sql = "select * from g1_cust_tmp where mb_id = '{$member['mb_id']}' and qty > 0 and status = '장바구니' ";
	$result = sql_query($sql);
	for($i=0;$row=sql_fetch_array($result); $i++){
		// 가격 계산
		$sql2 = "select * from g1_cust_price where 1=1 and ca_id = '{$row[ca_id]}' and cust_code = '{$row['cust']}'";
		$row2 = sql_fetch($sql2);

				
		$ser_no[$j] = $k;	
		$code[$j] = $row['code'];
		$qty[$j] = $row['qty'];
		$cust2[$j]= $row['cust'];
		$cust_des2[$j]= $row['cust_des'];
		$price[$j] = $row2['price1'] * $qty[$j];
		$remarks[$j] = "쇼핑몰 발주";
		$dan[$j] = $row2['price1'];

		$j++;
	}


	$list = fnSetOrder($code, $ser_no, $qty, $cust2, $cust_des2, $price, $remarks,$dan);
	//$sql = "delete from g1_cust_tmp where mb_id = '{$member['mb_id']}' ";
	//sql_query($sql);
	$od_id = date("YmdHisB");

	$sql = "update g1_cust_tmp set status = '주문', od_id = '{$od_id}' where mb_id = '{$member['mb_id']}' and status = '장바구니' ";
	sql_query($sql);
	
	$sql = "insert into g1_cust_order set od_id = '{$od_id}', mb_id = '{$member[mb_id]}', od_datetime = now() ";
	sql_query($sql);

	alert("정상적으로 처리되었습니다.");
?>
