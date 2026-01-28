<?
	include_once("_common.php");

	/*include_once(G5_LIB_PATH.'/icode.sms.lib.php');*/
	$sms_content = '[아이돌렌즈] 고객님께서 주문하신 상품이 지점으로 도착하였습니다.';
	/*
	// 보내는사람
	$send_number = preg_replace('/[^0-9]/', '', '0324358808');
	// 받는사람
	$recv_number = preg_replace('/[^0-9]/', '', $od_hp);

	if($recv_number) {
		$SMS = new SMS; // SMS 연결
		$SMS->SMS_con($config['cf_icode_server_ip'], $config['cf_icode_id'], $config['cf_icode_pw'], $config['cf_icode_server_port']);
		$SMS->Add($recv_number, $send_number, $config['cf_icode_id'], iconv("utf-8", "euc-kr", stripslashes($sms_content)), "");
		$SMS->Send();
	}
	*/
	$sql = "update g5_shop_order set od_sms_send = '1' where od_id = '{$od_id}'";
	sql_query($sql);

	include_once(G5_PLUGIN_PATH.'/wz_alimtalk_bizm/config.php');
	include_once(G5_PLUGIN_PATH.'/wz_alimtalk_bizm/bizmsg.class.php');

	$sql = "select * from g5_shop_order where 1=1 and od_id = '{$od_id}'";
	$row = sql_fetch($sql);

	$sql2 = "select * from g5_alimtalk_tplmsg where 1=1 and at_tplcode = 'idol_delivery3'";
	$row2 = sql_fetch($sql2);

	$tmplMsg    = $row2['at_msg'];
	$tmplMsg    = str_replace('#{이름}', $row['od_name'], $tmplMsg);
	$tmplMsg    = str_replace('#{주문번호}', $row['od_id'], $tmplMsg);
	$bizmsg = new bizmsg();
	$bizmsg->phn                = $od_hp;
	$bizmsg->tmplId             = 'idol_delivery3'; // [선택] 메시지 유형을 확인할 템플릿 코드 (사전에 승인된 템플릿의 코드)
	$bizmsg->smsKind            = 'L'; // [선택] 카카오 비즈메시지 발송이 실패했을 때 SMS 전환발송을 사용하는 경우 SMS/LMS 구분 (SMS: S, LMS: L)
	$bizmsg->msgSms             = $tmplMsg; // [선택] SMS 전환발송을 위한 메시지 
	$bizmsg->msg                = $tmplMsg; // [필수] 사용자에게 전달될 메시지 (공백포함 1,000자)
	$bizmsg->smsSender          = $od_hp; // [선택] SMS 전환발송 시 발신번호 
	$bizmsg->smsLmsTit          = $sms_content; // [선택] LMS 발송을 위한 제목 
	// name : 버튼명, type: 버튼타입, url_mobile : 버튼링크
	// 비즈엠 템플릿 등록화면에서 등록한 버튼타입과 반드시 동일하게 입력해주세요.
	// 템플릿 등록시 버튼타입에 no 항목을 보시면 번호가 있습니다. 해당 번호가 1 이라면 button1 로 등록해야합니다. 번호가 2라면 button2 로 등록.
	//$bizmsg->button1            = array('name' => '위토즈소프트바로가기', 'type' => 'WL', 'url_mobile' => 'http://www.wetoz.kr'); 
	$res = $bizmsg->send();

	//echo $res;


	alert("정상적으로 처리되었습니다.");
?>