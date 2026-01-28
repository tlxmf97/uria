<?
	include_once("_common.php");
	include_once(G5_ADMIN_PATH."/ecount/config.php");

	$sql = "select * 
			from g5_shop_item 
			where 1=1
				and it_id = '{$it_id}'
			";
	$result = sql_query($sql);
	$uniq = 0;
	for($i=0; $row = sql_fetch_array($result); $i++){
?>
<div class="opt_box">
	<p><?=$row['it_name']?></p>
	<ul>
		<?
			for($j=0; $j <= 27; $j++){
				
		?>
		<li>
			<?
				if($row['it_dosu_'.$j]){
				$it_qty = fnGetQty($row['it_dosu_'.$j]);
			?>
			<table style="width:100%">
			<tr>
				<th style="width:20%"><?=$row['it_dosu_'.$j]?></th>
				<td style="width:80%">
					<input type="hidden" name="opt[<?=$uniq?>]" value="<?=$row['it_dosu_'.$j]?>">
					<input type="number" name="opt_qty[<?=$uniq?>]" value="" placeholder="<?if($it_qty < 1){echo "품절";}else{?>최대 <?=$it_qty?>개<?}?>" <?if($it_qty < 1){echo "disabled";}?> min="0" max="<?=$it_qty?>">
				</td>
			</tr>
			</table>
			<?
				$uniq++;
				}
			?>
		</li>
		<?}?>
	</ul>
</div>
<?	}?>