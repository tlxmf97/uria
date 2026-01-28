<?
	include_once("_common.php");
	include_once(G5_PATH."/_head.php");
?>
<select onChange="fnCgCa(this.value)" class="cust_order_select">
	<option value="">선택</option>
	<?
		$sql = "select * from g5_shop_item where 1=1 order by it_name asc";
		$result = sql_query($sql);
		for($i=0; $row = sql_fetch_array($result); $i++){
	?>
	<option value="<?=$row['it_id']?>"><?=$row['it_name']?></option>
	<?	}?>
</select>
<form action="./cust_order.update.php" method="post">
	거래처 코드 : <input type="text" name="cust" value="<?=$member['mb_1']?>" <?if(!$is_admin){?>readonly<?}?> class="cust_info">
	거래처 이름 : <input type="text" name="cust_des" value="<?=$member['mb_2']?>" <?if(!$is_admin){?>readonly<?}?> class="cust_info">
	<div class="opt_list">
		<div class="opt_box">
			<p style="text-align:center;">제품을 선택해주세요.</p>
		</div>
	</div>
	<p style="padding:10px;text-align:center;"><button class="btn btn_submit">발주완료</button></p>
</form>

<script>
function fnCgCa(it_id){
	$.ajax({
		type: "POST",
		url: "/sub/ajax.cust_order.php",
		data: {it_id : it_id}, 
		cache: false,
		async: false,
		contentType : "application/x-www-form-urlencoded; charset=UTF-8",
		success: function(data) {
			$(".opt_list").empty();
			$(".opt_list").append(data);
		}
	});
	return false;
}
</script>
<?
	include_once(G5_PATH."/_tail.php");
?>