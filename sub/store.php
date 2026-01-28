<?
	include_once("_common.php");
	include_once(G5_PATH."/_head.php");

	$sql_common = " from g1_cust_member ";
	$sql_search = " where 1=1 and st_tp = '1' ";
	$sql_order = " order by idx desc ";
	$qstr .= "&area_rdo_sido={$area_rdo_sido}&area_rdo2_sido={$area_rdo2_sido}";

	if($area_rdo_sido){
		$sql_search .= " and addr like '{$area_rdo_sido}%' ";
	}
	if($area_rdo2_sido){
		$sql_search .= " and addr like '%{$area_rdo2_sido}%' ";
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

?>

<div class="sub_topbox">
	<div class="sub_top_tit">매장 찾기</div>
	<div class="sub_top_txt">아이돌렌즈의 매장을 확인하세요!</div>
</div>

<form id="frm">
<ul class="item_area item_area2">
	<li><input type="radio" id="area_rdo_9999" name="area_rdo_sido" value="" required onChange="fnSch('all')" <?if($area_rdo_sido == ''){echo "checked";}?>><label for="area_rdo_9999">전체</label></li>
<?
	$sql_a = "select distinct(SUBSTRING_INDEX(addr, ' ', 1)) sido from g1_cust_member where 1=1 and st_tp = '1' and addr != '' order by sido asc";
	$result_a = sql_query($sql_a);
	for($i=0; $row_a = sql_fetch_array($result_a); $i++){
?>
	<li><input type="radio" id="area_rdo_<?=$i?>" name="area_rdo_sido" value="<?=$row_a['sido']?>" required onChange="fnSch('all')" <?if($area_rdo_sido == $row_a['sido']){echo "checked";}?>><label for="area_rdo_<?=$i?>"><?=$row_a['sido']?></label></li>
<?
	}
?>
</ul>
<?if($area_rdo_sido){?>
<ul class="item_area item_area2">
	<li><input type="radio" id="area_rdo2_9999" name="area_rdo2_sido" value="" required onChange="fnSch()" <?if($area_rdo2_sido == ''){echo "checked";}?>><label for="area_rdo2_9999">전체</label></li>
<?
	
	$sql_a = "select distinct(replace(SUBSTRING_INDEX(addr, ' ', 2),'".$area_rdo_sido." ','')) sido from g1_cust_member where 1=1 and st_tp = '1' and addr like '{$area_rdo_sido}%' order by sido asc";
	$result_a = sql_query($sql_a);
	for($i=0; $row_a = sql_fetch_array($result_a); $i++){
?>
	<li><input type="radio" id="area_rdo2_<?=$i?>" name="area_rdo2_sido" value="<?=$row_a['sido']?>" required onChange="fnSch()" <?if($area_rdo2_sido == $row_a['sido']){echo "checked";}?>><label for="area_rdo2_<?=$i?>"><?=$row_a['sido']?></label></li>
<?
	}
?>
</ul>
<?}?>

</form>
<script>
function fnSch(all){

	if(all){
		$("input:radio[name='area_rdo2_sido']:radio[value='']").prop('checked', true); 
	}
	$("#frm").submit();
}
</script>

<div class="tbl_head01 tbl_wrap">
<table>
	<caption>매장 찾기 목록</caption>
	<thead>
	<tr>
		<th scope="col"></th>
		<th scope="col">지역</th>
		<th scope="col">매장명</th>
		<th scope="col">매장전화번호</th>
		<th scope="col">매장주소</th>
	</tr>
	</thead>
	<tbody>
	<?
	for($i=0; $row = sql_fetch_array($result); $i++){
	?>
	<tr class="">
		<td class="td_num2"><?=$total_count-($page-1)*$rows-$i?></td>
		<td class="td_name">
			<?
				$addrExp = explode(" ", $row['addr']);
				echo $addrExp[0];
			?>
		</td>
		<td class="td_subject" ><?=$row['name']?></td>
		<td class="td_subject" ><?=$row['tel']?></td>
		<td class="td_subject" style="text-align:left;"><?=$row['addr']?></td>
	</tr>
	<?	}?>
</table>


<?php echo get_paging(G5_IS_MOBILE ? $config['cf_mobile_pages'] : $config['cf_write_pages'], $page, $total_page, '?'.$qstr.'&amp;page='); ?>
</div>
<?
	include_once(G5_PATH."/_tail.php");
?>