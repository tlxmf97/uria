<?
	include_once("_common.php");

	$sql = "select * 
			from g5_shop_item
			where 1=1 
				and (it_name like '%{$txt}%' or it_id like '%{$txt}%')

			";
	$result = sql_query($sql);
	$cnt = 0;
	for($i=0; $row = sql_fetch_array($result); $i++){
		$cnt++;
?>
<li>
	<?=$row['it_name']?>
	<span><button type="button" class="btn btn_03" onClick="fnSetItem('<?=$row['it_id']?>','<?=$row['it_name']?>')">선택</button></span>
</li>
<?	}?>
<?if($cnt < 1){?>
<li style="text-align:center;">
	검색된 상품이 없습니다.
</li>
<?}?>