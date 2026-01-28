<?php
$sub_menu = "600400";
include_once('./_common.php');

auth_check($auth[$sub_menu], 'r');

$listall = '<a href="'.$_SERVER['SCRIPT_NAME'].'" class="ov_listall">전체목록</a>';

$g5['title'] = '이카운트 로그';
include_once('./admin.head.php');


$sql_common = " from ecount_log ";
$sql_search = " where 1=1 and fail_cnt != '0' ";
$sql_order = " order by el_datetime desc ";

if ($stx) {
    $sql_search .= " and ( ";
    switch ($sfl) {
        default :
            $sql_search .= " ($sfl like '%$stx%') ";
            break;
    }
    $sql_search .= " ) ";
}

$sql = " select count(distinct el_ix) as cnt {$sql_common} {$sql_search} {$sql_order} ";

$row = sql_fetch($sql);
$total_count = $row['cnt'];


$rows = 15;
$total_page  = ceil($total_count / $rows);  // 전체 페이지 계산
if ($page < 1) $page = 1; // 페이지가 없으면 첫 페이지 (1 페이지)
$from_record = ($page - 1) * $rows; // 시작 열을 구함'


$limit = " limit {$from_record}, {$rows} ";

$sql = "select * {$sql_common} {$sql_search} {$sql_order} {$limit}";
$result = sql_query($sql);


$colspan = 15;

include_once(G5_ADMIN_PATH.'/ecount/config.php');
if(!$_SESSION['E_SESSION']){
	fnELogin();
}
?>


<form name="fsearch" id="fsearch" class="local_sch01 local_sch" method="get">

<label for="sfl" class="sound_only">검색대상</label>
<select name="sfl" id="sfl">
    <option value="OD_REMARKS"<?php echo get_selected($_GET['sfl'], "OD_REMARKS"); ?>>고객명</option>
	<option value="OD_CUST_DES"<?php echo get_selected($_GET['sfl'], "OD_CUST_DES"); ?>>지점명</option>
</select>
<label for="stx" class="sound_only">검색어<strong class="sound_only"> 필수</strong></label>
<input type="text" name="stx" value="<?php echo $stx ?>" id="stx" class="frm_input">
<input type="submit" value="검색" class="btn_submit">

</form>





<form name="fboardlist" id="fboardlist" action="./board_list_update.php" onsubmit="return fboardlist_submit(this);" method="post">
<input type="hidden" name="sst" value="<?php echo $sst ?>">
<input type="hidden" name="sod" value="<?php echo $sod ?>">
<input type="hidden" name="sfl" value="<?php echo $sfl ?>">
<input type="hidden" name="stx" value="<?php echo $stx ?>">
<input type="hidden" name="page" value="<?php echo $page ?>">
<input type="hidden" name="token" value="<?php echo $token ?>">

<div class="tbl_head01 tbl_wrap">
    <table>
    <caption><?php echo $g5['title']; ?> 목록</caption>
    <thead>
    <tr>
        <th scope="col">NO</th>
		<th scope="col">에러코드</th>
        <th scope="col">메세지</th>
        <th scope="col">성공여부</th>
		<th scope="col">정보</th>
		<th scope="col">호출시간</th>
		<th scope="col" style="width:200px;">주문제품</th>
		<th scope="col">수량</th>
		<th scope="col">요청매장</th>
		<th scope="col">고객정보</th>
		<!--th scope="col">재전송</th-->
		<th scope="col">체크</th>
    </tr>
    </thead>
    <tbody>
    <?php
    for ($i=0; $row=sql_fetch_array($result); $i++) {
        $one_update = '<a href="./board_form.php?w=u&amp;bo_table='.$row['bo_table'].'&amp;'.$qstr.'" class="btn btn_03">수정</a>';
        $one_copy = '<a href="./board_copy.php?bo_table='.$row['bo_table'].'" class="board_copy btn btn_02" target="win_board_copy">복사</a>';

        $bg = 'bg'.($i%2);
    ?>

    <tr class="<?php echo $bg; ?> ynClass<?=$row['chk']?>">
        <td>
            <?=$total_count-($page-1)*$rows-$i?>
        </td>
		<td><?=$row['status']?></td>
		<td><?=$row['message']?></td>
		<td><?=$row['suc_cnt']?></td>
		<td><?=$row['qty']?></td>
		<td><?=$row['el_datetime']?></td>
		<td style="text-align:left;">
			<?
				$OD_PROD_CD_tmp = explode(",",$row['OD_PROD_CD']);
				$OD_QTY_tmp = explode(",",$row['OD_QTY']);
			?>
			<?//=$row['OD_PROD_CD']?>
			<?
				for($k=0; $k < count($OD_QTY_tmp); $k++)	{
			?>
			<?=$OD_PROD_CD_tmp[$k]?> (<?=$OD_QTY_tmp[$k]?>)<br>
			<?
				}
			?>
		</td>
		<td><?=$row['OD_QTY']?></td>
		<td><?=$row['OD_CUST_DES']?></td>
		<td><?=$row['OD_REMARKS']?></td>
		<!--td><a class="btn btn_01" href="./ecount_log.update.php?el_ix=<?=$row['el_ix']?>">재전송</a></td-->
		<td style="width:100px"><a class="btn btn_01" href="./ecount_log.update.php?el_ix=<?=$row['el_ix']?>&chk=y">완료</a></td>
    </tr>
    <?php
    }
    if ($i == 0)
        echo '<tr><td colspan="'.$colspan.'" class="empty_table">자료가 없습니다.</td></tr>';
    ?>
    </tbody>
    </table>

</div>
</form>


<?php echo get_paging(G5_IS_MOBILE ? $config['cf_mobile_pages'] : $config['cf_write_pages'], $page, $total_page, $_SERVER['SCRIPT_NAME'].'?'.$qstr.'&amp;page='); ?>

<script>
function fnModifyData(table, col, keyid, mocol, val){
if(confirm("삭제하시겠습니까?")==true){
location.href="<?=G5_ADMIN_URL?>/fnModify.php?table="+table+"&col="+col+"&keyid="+keyid+"&mocol="+mocol+"&val="+val;
}
}

function fnAddrSave(iidx){
	addr = $("#addr_"+iidx).val();
	$.ajax({
		type: "POST",
		url: "./ajax.cust_member_addr.php",
		data: {idx : iidx, addr : addr}, 
		cache: false,
		async: false,
		contentType : "application/x-www-form-urlencoded; charset=UTF-8",
		success: function(data) {
			alert("정상적으로 저장되었습니다.");		
		}
	});
	return false;
}
</script>
<?php
include_once('./admin.tail.php');
?>
