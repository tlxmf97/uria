<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

// 제대로된 include 시에만 실행
if (!defined("_ORDERALIMTALK_")) exit;

// 주문자님께 발송 체크를 했다면
if ($od_send_alimtalk2)
{
    $od = sql_fetch(" select * from {$g5['g5_shop_order_table']} where od_id = '$od_id' ");

    // 입금내역이 있다면 알림톡 발송
    if ($od['od_hp'] && $od['od_invoice'])
    {
        
        include_once(G5_PLUGIN_PATH.'/wz_alimtalk_bizm/config.php');
        include_once(G5_PLUGIN_PATH.'/wz_alimtalk_bizm/bizmsg.class.php');
        $bizmsg = new bizmsg();
        $bizmsg->phn                = $od['od_hp'];
        $bizmsg->at_type            = '배송안내'; // 회원가입, 제품주문, 입금확인, 배송안내
        $bizmsg->usr_name           = $od['od_name'];
        $bizmsg->usr_shipping_corp  = $od['od_delivery_company']; // 택배회사명
        $bizmsg->usr_shipping_num   = $od['od_invoice']; // 운송장번호
        $bizmsg->btn_name           = '바로가기';
        $bizmsg->btn_url            = G5_SHOP_URL.'/mypage.php'; // 바로가기 버튼 클릭시 이동하는 주소.
        $res = $bizmsg->send();    

    } 

}
?>
