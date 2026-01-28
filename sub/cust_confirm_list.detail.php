<?
	include_once("_common.php");
	include_once(G5_PATH."/_head.php");
?>
<div class="sub_topbox">
	<div class="sub_top_tit">주문내역</div>
	<div class="sub_top_txt">주문내역을 확인하실 수 있습니다.</div>
</div>
<table class="cust_table">
<tr>
	<th>NO</th>
	<th>주문상품</th>
	<th>주문수량</th>
	<th>주문상태</th>
</tr>
<?
	$sql_common = " from g1_cust_tmp ";
	$sql_search = " where 1=1 and mb_id = '{$member['mb_id']}' and od_id = '{$od_id}' and qty > 0 ";
	$sql_order = " order by gt_id desc ";

	$sql = " select count(distinct gt_id) as cnt {$sql_common} {$sql_search} {$sql_order} ";

	$row = sql_fetch($sql);
	$total_count = $row['cnt'];


	$rows = 15;
	$total_page  = ceil($total_count / $rows);  // 전체 페이지 계산
	if ($page < 1) $page = 1; // 페이지가 없으면 첫 페이지 (1 페이지)
	$from_record = ($page - 1) * $rows; // 시작 열을 구함'


	$limit = " limit {$from_record}, {$rows} ";

	$sql = "select * {$sql_common} {$sql_search} {$sql_order} {$limit}";
	$result = sql_query($sql);
	$cnt = 0;
	$use_cnt = 0;
	for($i=0; $row = sql_fetch_array($result); $i++){
		$cnt++;
		if($row['qty'] > 0){
			$use_cnt++;
		}

?>
<tr>
	<td><?=$total_count-($page-1)*$rows-$i?></td>
	<td><?=$row['code']?></td>
	<td><?=$row['qty']?></td>
	<td><?=$row['status']?></td>
</tr>
<?	}
	if($cnt < 1){
?>
<tr>
	<td style="text-align:center;" colspan="4">담긴 상품이 없습니다.</td>
</tr>
<?	}?>
</table>


<?php 
	$qstr.="&od_id=".$od_id;
	echo get_paging(G5_IS_MOBILE ? $config['cf_mobile_pages'] : $config['cf_write_pages'], $page, $total_page, '?'.$qstr.'&amp;page='); 
?>

<script>
function fnGetProc(){
	if(confirm("주문을 진행하시겠습니까?") == true){
		location.href="./cust_confirm_proc.php"
	}
}
</script>
<?
	include_once(G5_PATH."/_tail.php");
?>