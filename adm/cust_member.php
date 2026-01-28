<?php
$sub_menu = "600100";
include_once('./_common.php');

auth_check($auth[$sub_menu], 'r');

$listall = '<a href="'.$_SERVER['SCRIPT_NAME'].'" class="ov_listall">전체목록</a>';

$g5['title'] = '거래처관리';
include_once('./admin.head.php');


$sql_common = " from g1_cust_member ";
$sql_search = " where 1=1 and st_tp = '1' ";
$sql_order = " order by idx desc ";

if ($stx) {
    $sql_search .= " and ( ";
    switch ($sfl) {
        default :
            $sql_search .= " ($sfl like '%$stx%') ";
            break;
    }
    $sql_search .= " ) ";
}

$sql = " select count(distinct idx) as cnt {$sql_common} {$sql_search} {$sql_order} ";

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
    <option value="name"<?php echo get_selected($_GET['sfl'], "name"); ?>>거래처명</option>
	<option value="code"<?php echo get_selected($_GET['sfl'], "code"); ?>>거래처코드</option>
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
		<th scope="col">거래처코드</th>
        <th scope="col">거래처명</th>
        <th scope="col">대표자명</th>
		<th scope="col">전화번호</th>
		<th scope="col">핸드폰번호</th>
		<th scope="col">Email</th>
		<th scope="col" style="width:400px">주소</th>
		<th scope="col">사용구분</th>
        <th>관리</th>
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
            <?=$row['code']?>
        </td>
		<td style="text-align:left">
            <a href="./cust_member_price.php?code=<?=$row['code']?>"><?=$row['name']?></a>
        </td>
		<td>
            <?=$row['ceo']?>
        </td>
		<td>
            <?=$row['tel']?>
        </td>
		<td>
            <?=$row['hp']?>
        </td>
		<td>
            <?=$row['email']?>
        </td>
		<td>
            <input type="text" name="" id="addr_<?=$row['idx']?>" value="<?=$row['addr']?>" class="frm_input">
        </td>
		<td>
            <?=$row['etc2']?>
        </td>

		<td>
            <button type="button" class="btn btn_03" onClick="fnAddrSave('<?=$row['idx']?>')">적용</button>
			<button type="button" class="btn btn_01" onClick="fnModifyData('g1_cust_member','idx','<?=$row['idx']?>','st_tp','0')">삭제</button>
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

<div class="btn_fixed_top">
    <form name="fsearch2" id="fsearch2" class="local_sch01 local_sch" method="post" action="cust_member.excel.upload.php" enctype="MULTIPART/FORM-DATA" autocomplete="off">
	<input type="file" name="exl_file" value="" id="exl_file" required class="required frm_input">
	<input type="submit" value="엑셀 업로드" class="btn btn_01">
	<a href="./cust_sample.xls" class="btn btn_01">샘플 다운</a>
	</form>
</div>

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
