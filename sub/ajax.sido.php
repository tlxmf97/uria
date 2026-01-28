<?
	include_once("_common.php");

	$sql = "select distinct(replace(SUBSTRING_INDEX(addr, ' ', 2),'{$sido} ','')) gugun from g1_cust_member where 1=1 and addr like '{$sido}%'";
	$result = sql_query($sql);
	for($i=0; $row = sql_fetch_array($result); $i++){
?>
<li><input type="radio" id="area_rdo_gugun_<?=$i?>" name="area_rdo_gugun" value="<?=$row['gugun']?>" required><label for="area_rdo_gugun_<?=$i?>"><?=$row['gugun']?></label></li>
<?
	}
?>

<script src="<?php echo G5_JS_URL ?>/jquery-1.8.3.min.js"></script>
<script>
$(function(){
	$("input:radio[name='area_rdo_gugun']").change(function(){
		var sido = $("input:radio[name='area_rdo_sido']:checked").val();
		var gugun = $(this).val();
		$.ajax({
			type: "POST",
			url: "/sub/ajax.gugun.php",
			data: {sido : sido, gugun : gugun}, 
			cache: false,
			async: false,
			contentType : "application/x-www-form-urlencoded; charset=UTF-8",
			success: function(data) {
				$("#item_area_state").empty();
				$("#item_area_state").append("<option value=''>방문수령지를 선택하세요.</option>");
				$("#item_area_state").append(data);
				
			}
		});
		return false;
	});
});
</script>