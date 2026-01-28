<?
	include_once("_common.php");
	include_once(G5_ADMIN_PATH."/ecount/config.php");

	$sql = "select * 
			from g5_shop_item 
			where 1=1
				and (ca_id = '{$ca_id}' or ca_id2 = '{$ca_id}')
				and ca_id not in ('10d0', '10e0', '10f0', '10g0', '10h0', '10i0', '10j0', '10l0', '10n0','10p0','10v0','10r0','10t0','10x0','10z0') 
				and it_id not in ('1622515238','1622511863')
			";
	$result = sql_query($sql);
	$uniq = 0;
	for($i=0; $row = sql_fetch_array($result); $i++){
?>
<div class="opt_box">
	<p><?=$row['it_name_ko']?></p>
	<ul>
		<?
			$dosuList = getDosuList();
			for($j=0; $j <= 29; $j++){
				
		?>
		<li>
			<?
				if($row['it_dosu_'.$j]){
				//$it_qty = fnGetQty($row['it_dosu_'.$j]);
			?>
			<table>
			<tr>
				<th style="width:30%">
					<?//=$row['it_dosu_'.$j]?>
					<?=$dosuList[$j]?>
				</th>
				<td style="width:60%">
					<input type="hidden" name="ca_id[<?=$uniq?>]" value="<?=$row['ca_id']?>">
					<input type="hidden" name="opt[<?=$uniq?>]" value="<?=$row['it_dosu_'.$j]?>">
					<input type="number" name="opt_qty[<?=$uniq?>]" value="" placeholder="수량 입력">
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