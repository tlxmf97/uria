<?
	include_once("_common.php");
	include_once(G5_PATH."/_head.php");
?>
<div class="sub_topbox">
	<div class="sub_top_tit">장바구니</div>
	<div class="sub_top_txt">장바구니의 상품을 확인하시고 발주를 진행하세요.</div>
</div>
<table class="cust_table">
<tr>
	<th>NO</th>
	<th>구매제품</th>
	<th>주문매장</th>
	<th>주문수량</th>
	<th>삭제</th>
</tr>
<?
	$sql = "select * from g1_cust_tmp where 1=1 and mb_id = '{$member['mb_id']}' and status = '장바구니' ";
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
	<td><?=$i+1?></td>
	<td><?=$row['code']?></td>
	<td><?=$row['cust_des']?></td>
	<td><?if($row['qty'] == 0){echo "품절";}else{echo $row['qty'];}?></td>
	<td><button class="btn btn02" type="button" onClick="fnDelData('g1_cust_tmp', 'gt_id', '<?=$row['gt_id']?>')">삭제</button></td>
</tr>
<?	}
	if($cnt < 1){
?>
<tr>
	<td style="text-align:center;" colspan="4">담긴 상품이 없습니다.</td>
</tr>
<?	}?>
</table>
<p class="cust_btn_p">
<button type="button" onClick="javascript:location.href='<?=G5_URL?>/sub/cust_confirm.php';">계속주문</button>
<?if($use_cnt > 0){?>
<button onClick="fnGetProc()">발주진행</button>
<?}?>
</p>
<script>
function fnGetProc(){
	if(confirm("주문을 진행하시겠습니까?") == true){
		location.href="./cust_confirm_proc.php"
	}
}

function fnDelData(table, col, keyid){
if(confirm("삭제하시겠습니까?")==true){
location.href="<?=G5_URL?>/sub/fnDel.php?table="+table+"&col="+col+"&keyid="+keyid;
}
}
</script>
<?
	include_once(G5_PATH."/_tail.php");
?>