<?php
$sub_menu = '102850';
include_once('./_common.php');

auth_check($auth[$sub_menu], "w");

check_admin_token();

$_POST = array_map('trim', $_POST);

$at_type1 = $_POST['at_type1']; // 회원가입
$at_type2 = $_POST['at_type2']; // 제품주문
$at_type3 = $_POST['at_type3']; // 입금확인
$at_type4 = $_POST['at_type4']; // 배송안내
$at_type5 = $_POST['at_type5']; // 입금요청

$sql = "select as_id from {$g5['wz_alimtalk_tplsel_table']} where at_type = '회원가입'";
$row = sql_fetch($sql);
if ($row['as_id']) { 
    $sql = "update {$g5['wz_alimtalk_tplsel_table']} set at_id = '{$at_type1}' where at_type = '회원가입' ";
    sql_query($sql);
} 
else {
    $sql = "insert into {$g5['wz_alimtalk_tplsel_table']} set at_type = '회원가입', at_id = '{$at_type1}' ";
    sql_query($sql);
}

$sql = "select as_id from {$g5['wz_alimtalk_tplsel_table']} where at_type = '제품주문'";
$row = sql_fetch($sql);
if ($row['as_id']) { 
    $sql = "update {$g5['wz_alimtalk_tplsel_table']} set at_id = '{$at_type2}' where at_type = '제품주문' ";
    sql_query($sql);
} 
else {
    $sql = "insert into {$g5['wz_alimtalk_tplsel_table']} set at_type = '제품주문', at_id = '{$at_type2}' ";
    sql_query($sql);
}

$sql = "select as_id from {$g5['wz_alimtalk_tplsel_table']} where at_type = '입금요청'";
$row = sql_fetch($sql);
if ($row['as_id']) { 
    $sql = "update {$g5['wz_alimtalk_tplsel_table']} set at_id = '{$at_type5}' where at_type = '입금요청' ";
    sql_query($sql);
} 
else {
    $sql = "insert into {$g5['wz_alimtalk_tplsel_table']} set at_type = '입금요청', at_id = '{$at_type5}' ";
    sql_query($sql);
}

$sql = "select as_id from {$g5['wz_alimtalk_tplsel_table']} where at_type = '입금확인'";
$row = sql_fetch($sql);
if ($row['as_id']) { 
    $sql = "update {$g5['wz_alimtalk_tplsel_table']} set at_id = '{$at_type3}' where at_type = '입금확인' ";
    sql_query($sql);
} 
else {
    $sql = "insert into {$g5['wz_alimtalk_tplsel_table']} set at_type = '입금확인', at_id = '{$at_type3}' ";
    sql_query($sql);
}

$sql = "select as_id from {$g5['wz_alimtalk_tplsel_table']} where at_type = '배송안내'";
$row = sql_fetch($sql);
if ($row['as_id']) { 
    $sql = "update {$g5['wz_alimtalk_tplsel_table']} set at_id = '{$at_type4}' where at_type = '배송안내' ";
    sql_query($sql);
} 
else {
    $sql = "insert into {$g5['wz_alimtalk_tplsel_table']} set at_type = '배송안내', at_id = '{$at_type4}' ";
    sql_query($sql);
}

goto_url('./tpl_msg_list.php');
?>