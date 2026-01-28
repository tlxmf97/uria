<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

// 제대로된 include 시에만 실행
if (!defined("_ORDERALIMTALK_")) exit;

// 주문자님께 발송 체크를 했다면
if ($od_send_alimtalk)
{
    $od = sql_fetch(" select * from {$g5['g5_shop_order_table']} where od_id = '$od_id' ");

    $is_receipt = false;

    // 신용카드 입금
    if ($od['od_receipt_price'] > 0 && $od['od_settle_case'] == '신용카드') {
        $is_receipt = true;
    }

    // 무통장 입금
    if ($od['od_receipt_price'] > 0 && $od['od_settle_case'] == '무통장') {
        $is_receipt = true;
    }

    // 포인트 입금
    if ($od['od_receipt_point'] > 0) {
        $is_receipt = true;
    }

    // 입금내역이 있다면 알림톡 발송
    if ($is_receipt && $od['od_hp'])
    {
        
        include_once(G5_PLUGIN_PATH.'/wz_alimtalk_bizm/config.php');
        include_once(G5_PLUGIN_PATH.'/wz_alimtalk_bizm/bizmsg.class.php');
        $bizmsg = new bizmsg();
        $bizmsg->phn                = $od['od_hp'];
        $bizmsg->at_type            = '입금확인'; // 회원가입, 제품주문, 입금확인, 배송안내
        $bizmsg->usr_name           = $od['od_name'];
        $bizmsg->usr_od_id          = $od['od_id']; // 주문번호
        $bizmsg->usr_bank_price     = '입금액 : '.number_format($od['od_receipt_price']); // 주문금액
        $bizmsg->btn_name           = '바로가기';
        $bizmsg->btn_url            = G5_SHOP_URL.'/mypage.php'; // 바로가기 버튼 클릭시 이동하는 주소.
        $res = $bizmsg->send();    

        // 메일 보낸 내역 상점메모에 update
        $od_shop_memo = G5_TIME_YMDHIS.' - 결제내역 알림톡발송\n' . $od['od_shop_memo'];

        sql_query(" update {$g5['g5_shop_order_table']} set od_shop_memo = '$od_shop_memo' where od_id = '$od_id' ");

    } 

}
?>
