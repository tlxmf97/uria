<?
	include_once("_common.php");

	$sql = "select * from g1_cust_member where 1=1 and addr like '{$sido} {$gugun}%' and st_tp = '1' ";
	$result = sql_query($sql);
	for($i=0; $row = sql_fetch_array($result); $i++){
?>
<option value="<?=$row['code']?>|<?=$row['name']?>" required><label for="area_rdo_state_<?=$i?>"><?=$row['name']?></option>
<?
	}
?>