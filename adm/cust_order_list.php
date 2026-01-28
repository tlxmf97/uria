<?php
$sub_menu = "600300";
include_once('./_common.php');

auth_check($auth[$sub_menu], 'r');

$listall = '<a href="'.$_SERVER['SCRIPT_NAME'].'" class="ov_listall">전체목록</a>';

$g5['title'] = '고객 주문관리';
include_once('./admin.head.php');


$sql_common = " from g5_shop_order a left join g5_member b on (a.mb_id = b.mb_id) ";
$sql_search = " where 1=1 and od_status = '배송' and del_yn = '0' ";
$sql_order = " order by od_id desc ";

if ($stx) {
    $sql_search .= " and ( ";
    switch ($sfl) {
        default :
            $sql_search .= " ($sfl like '%$stx%') ";
            break;
    }
    $sql_search .= " ) ";
}

$sql = " select count(distinct od_id) as cnt {$sql_common} {$sql_search} {$sql_order} ";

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
?>


<form name="fsearch" id="fsearch" class="local_sch01 local_sch" method="get">

<label for="sfl" class="sound_only">검색대상</label>
<select name="sfl" id="sfl">
    <option value="od_name"<?php echo get_selected($_GET['sfl'], "od_name"); ?>>주문자이름</option>
	<!--option value="code"<?php echo get_selected($_GET['sfl'], "code"); ?>>거래처코드</option-->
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
		<th scope="col">주문번호</th>
        <th scope="col">주문자</th>
		<th scope="col">연락처</th>
		<th scope="col">주문자이름</th>
		<th scope="col">주문상세</th>
		<th scope="col">주문일시</th>
		<th scope="col">관리</th>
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
            <?=$total_count-($page-1)*$rows-$i?>
        </td>
		<td>
            <?=$row['od_id']?>
        </td>        
		<td style="text-align:left">
            <?=$row['mb_id']?>
        </td>
		<td>
            <?=$row['od_hp']?>
        </td>
		<td>
            <?=$row['od_name']?>
        </td>
		<td>
			<?
				$sql2 = "select * from g5_shop_cart where 1=1 and od_id = '{$row['od_id']}' ";
				$result2 = sql_query($sql2);
				for($j=0; $row2 = sql_fetch_array($result2); $j++){
					$tmp = explode("|",$row2['area_rdo_state']);
					echo $tmp[1]."<br>";
					echo "[";
					echo $row2['dosu_left']." / ".$row2['dosu_right'];
					if($row2['dosu2_left'] || $row2['dosu2_right']){
						echo " / ".$row2['dosu2_left']." / ".$row2['dosu2_right'];
					}
					echo "]";
				}
			?>
        </td>
		<td>
            <?=$row['od_time']?>
        </td>
		<td>
			<?if($row['od_sms_send'] == 0){?>
            <button type="button" class="btn btn_03" onClick="fnSmsGo('<?=$row['od_id']?>','<?=$row['od_hp']?>')">도착완료 문자전송</button>
			<?}else{?>
			<button type="button" class="btn btn_01" onClick="fnSmsGo('<?=$row['od_id']?>','<?=$row['od_hp']?>')">도착완료 재전송</button>
			<?}?>
			<button type="button" class="btn btn_01" onClick="fnModifyData('g5_shop_order', 'od_id', '<?=$row['od_id']?>','del_yn','1')">삭제</button>
        </td>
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

function fnSmsGo(od_id, od_hp){
	if(confirm("도착완료 문자를 전송하시겠습니까?")==true){
		location.href="./cust_order_sms.php?od_id="+od_id+"&od_hp="+od_hp;
	}
}
function fnChg(od_id, v){
	$.ajax({
		type: "POST",
		url: "./ajax.confirm.php",
		data: {od_id : od_id, v: v}, 
		cache: false,
		async: false,
		contentType : "application/x-www-form-urlencoded; charset=UTF-8",
		success: function(data) {

		}
	});
	return false;
}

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
