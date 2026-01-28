<?php
include_once("_common.php");
include_once(G5_PLUGIN_PATH.'/wz_alimtalk_bizm/config.php');
include_once(G5_PLUGIN_PATH.'/wz_alimtalk_bizm/bizmsg.class.php');
$bizmsg = new bizmsg();
$bizmsg->phn                = '01046276555';
$bizmsg->at_type            = '회원가입'; // 회원가입, 제품주문, 입금확인, 배송안내
$bizmsg->usr_name           = '홍길동';
$bizmsg->usr_shipping_corp  = '택배회사명';
$bizmsg->usr_shipping_num   = '운송장번호';
$bizmsg->usr_bank_price     = '10000'; // 입금액
$bizmsg->usr_bank_num       = ''; // 계좌번호
$bizmsg->usr_od_id          = '23959595959'; // 주문번호
$bizmsg->usr_order_price    = '10000'; // 주문금액
$res = $bizmsg->send();
print_r($res);



?>