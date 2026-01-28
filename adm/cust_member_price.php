<?php
$sub_menu = "600100";
include_once('./_common.php');

auth_check($auth[$sub_menu], 'r');

$listall = '<a href="'.$_SERVER['SCRIPT_NAME'].'" class="ov_listall">전체목록</a>';

$g5['title'] = '거래처관리';
include_once('./admin.head.php');


$sql_common = " from g5_shop_category ";
$sql_search = " where 1=1 and length(ca_id) = 4 ";
$sql_order = " order by ca_id asc ";

if ($stx) {
    $sql_search .= " and ( ";
    switch ($sfl) {
        default :
            $sql_search .= " ($sfl like '%$stx%') ";
            break;
    }
    $sql_search .= " ) ";
}

$sql = " select count(distinct ca_id) as cnt {$sql_common} {$sql_search} {$sql_order} ";

$row = sql_fetch($sql);
$total_count = $row['cnt'];


$rows = 200;
$total_page  = ceil($total_count / $rows);  // 전체 페이지 계산
if ($page < 1) $page = 1; // 페이지가 없으면 첫 페이지 (1 페이지)
$from_record = ($page - 1) * $rows; // 시작 열을 구함'


$limit = " limit {$from_record}, {$rows} ";

$sql = "select * {$sql_common} {$sql_search} {$sql_order} {$limit}";
$result = sql_query($sql);


$colspan = 20;

$sql2 = "select * from g1_cust_price where 1=1 and cust_code = '{$code}' order by ca_id asc";
$result2 = sql_query($sql2);
$ary = array();
for($i=0; $row2 = sql_fetch_array($result2); $i++){
	$ary[$row2['ca_id']]['price1'] = $row2['price1'];
}
?>

<div class="tbl_head01 tbl_wrap">
	<form id="frm" name="frm" action="cust_member_price.update.php" method="post">
	<input type="hidden" name="code" id="" value="<?=$code?>" class="frm_input">
    <table>
    <caption><?php echo $g5['title']; ?> 목록</caption>
    <thead>
    <tr>
        <th scope="col">NO</th>
		<th scope="col">상품명</th>
        <th scope="col">적용금액</th>
		<!--th scope="col">금액A</th>
		<th scope="col">금액B</th>
		<th scope="col">금액C</th-->
    </tr>
    </thead>
    <tbody>
    <?php
    for ($i=0; $row=sql_fetch_array($result); $i++) {
        $one_update = '<a href="./board_form.php?w=u&amp;bo_table='.$row['bo_table'].'&amp;'.$qstr.'" class="btn btn_03">수정</a>';
        $one_copy = '<a href="./board_copy.php?bo_table='.$row['bo_table'].'" class="board_copy btn btn_02" target="win_board_copy">복사</a>';

        $bg = 'bg'.($i%2);
    ?>

    <tr class="<?php echo $bg; ?>">
        <td>
            <?=$i+1?>
        </td>
		<td>
            <?=$row['ca_name']?>
			<input type="hidden" name="ca_id[]" id="" value="<?=$row['ca_id']?>" class="frm_input">
        </td>        
		
		<td>
            <input type="text" name="price1[]" id="" value="<?=number_format($ary[$row['ca_id']]['price1'])?>" class="frm_input" onkeyup="inputNumberFormat(this)">
        </td>
		<!--td>
            <input type="text" name="price2[]" id="" value="" class="frm_input">
        </td>
		<td>
            <input type="text" name="price3[]" id="" value="" class="frm_input">
        </td>
		<td>
            <input type="text" name="price4[]" id="" value="" class="frm_input">
        </td-->
    </tr>
    <?php
    }
    if ($i == 0)
        echo '<tr><td colspan="'.$colspan.'" class="empty_table">자료가 없습니다.</td></tr>';
    ?>
    </tbody>
    </table>
	</form>

</div>

<div class="btn_fixed_top">
	<input type="submit" value="저장" class="btn btn_01" onClick="fnSave()">
</div>

<?php echo get_paging(G5_IS_MOBILE ? $config['cf_mobile_pages'] : $config['cf_write_pages'], $page, $total_page, $_SERVER['SCRIPT_NAME'].'?'.$qstr.'&amp;page='); ?>

<script>

 function inputNumberFormat(obj) {
    obj.value = comma(uncomma(obj.value));
}

function comma(str) {
    str = String(str);
    return str.replace(/(\d)(?=(?:\d{3})+(?!\d))/g, '$1,');
}

function uncomma(str) {
    str = String(str);
    return str.replace(/[^\d]+/g, '');
}

function fnSave(){
	$("#frm").submit();
}
</script>
<?php
include_once('./admin.tail.php');
?>
