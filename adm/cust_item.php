<?php
$sub_menu = "600200";
include_once('./_common.php');
include_once(G5_ADMIN_PATH."/ecount/config.php");

error_reporting(E_ALL);
ini_set("display_errors", 0);


auth_check($auth[$sub_menu], 'r');

$listall = '<a href="'.$_SERVER['SCRIPT_NAME'].'" class="ov_listall">전체목록</a>';

$g5['title'] = '거래처관리';
include_once('./admin.head.php');


$sql_common = " from g1_cust_item ";
$sql_search = " where 1=1 ";
$sql_order = " order by idx desc ";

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
    <option value="bo_subject"<?php echo get_selected($_GET['sfl'], "bo_subject"); ?>>제목</option>
    <option value="a.gr_id"<?php echo get_selected($_GET['sfl'], "a.gr_id"); ?>>그룹ID</option>
</select>
<label for="stx" class="sound_only">검색어<strong class="sound_only"> 필수</strong></label>
<input type="text" name="stx" value="<?php echo $stx ?>" id="stx" required class="required frm_input">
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
		<th scope="col">품목코드</th>
        <th scope="col" style="width:400px">품목명</th>
        <th scope="col">품목구분</th>
		<th scope="col">규격정보</th>
		<th scope="col">품목그룹1명</th>
		<th scope="col">안전재고수량</th>
		<th scope="col">재고수량</th>
		<th scope="col">검색창내용</th>
		<th scope="col">사용</th>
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
		<td>
            <?=$row['name']?>
        </td>
		<td>
            <?=$row['etc1']?>
        </td>
		<td>
            <?=$row['etc2']?>
        </td>
		<td>
            <?=$row['etc3']?>
        </td>
		<td>
            <?=$row['etc4']?>
        </td>
		<td>
            <?=fnGetQty($row['code']);?>
        </td>
		<td>
            <?=$row['etc5']?>
        </td>
		<td>
            <?=$row['use_yn']?>
        </td>
		<td>
            <button type="button" class="btn btn_03">적용</button>
			<button type="button" class="btn btn_01">삭제</button>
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
    <form name="fsearch2" id="fsearch2" class="local_sch01 local_sch" method="post" action="cust_item.excel.upload.php" enctype="MULTIPART/FORM-DATA" autocomplete="off">
	<input type="file" name="exl_file" value="" id="exl_file" required class="required frm_input">
	<input type="submit" value="엑셀 업로드" class="btn btn_01">
	</form>
</div>

<?php echo get_paging(G5_IS_MOBILE ? $config['cf_mobile_pages'] : $config['cf_write_pages'], $page, $total_page, $_SERVER['SCRIPT_NAME'].'?'.$qstr.'&amp;page='); ?>


<?php
include_once('./admin.tail.php');
?>
