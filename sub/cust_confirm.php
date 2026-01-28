<?
	include_once("_common.php");
	include_once(G5_PATH."/_head.php");
?>
<div class="sub_topbox">
	<div class="sub_top_tit">주문하기</div>
	<div class="sub_top_txt">상품 카테고리를 선택하시고 주문수량을 입력하세요.</div>
</div>
<select onChange="fnCgCa(this.value)" class="cust_order_select">
	<option value="">선택</option>
	<?
		$sql = "select * from g5_shop_category where 1=1 and length(ca_id) = 4 and ca_use = '1' order by ca_name asc";
		$result = sql_query($sql);
		for($i=0; $row = sql_fetch_array($result); $i++){
	?>
	<option value="<?=$row['ca_id']?>"><?=$row['ca_name']?></option>
	<?	}?>
</select>
<form action="./cust_confirm.update.php" method="post">
	<?if (G5_IS_MOBILE) {?>
	<div class="m_sub_custbox">
	<?}?>
		거래처 코드 : <input type="text" name="cust" value="<?=$member['mb_1']?>" <?if(!$is_admin){?>readonly<?}?> class="cust_info">
	<?if (G5_IS_MOBILE) {?>
	</div>
	<?}?>
	<?if (G5_IS_MOBILE) {?>
	<div class="m_sub_custbox">
	<?}?>
	거래처 이름 : <input type="text" name="cust_des" value="<?=$member['mb_2']?>" <?if(!$is_admin){?>readonly<?}?> class="cust_info">
	<?if (G5_IS_MOBILE) {?>
	</div>
	<?}?>
	<div class="opt_list_wrap">
	<div class="opt_list">
		<div class="opt_box" style="width:100%">
			<p style="text-align:center;">제품을 선택해주세요.</p>
		</div>
	</div>
	</div>
	<p style="padding:10px;text-align:center;"><button class="btn btn_submit">장바구니 넣기</button></p>
</form>

<script>
function fnCgCa(ca_id){
	$.ajax({
		type: "POST",
		url: "/sub/ajax.cust_order2.php",
		data: {ca_id : ca_id}, 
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