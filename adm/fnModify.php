<?
include_once("_common.php");

$sql = "update {$table} set {$mocol} = '{$val}' where 1=1  and {$col} = '{$keyid}'";
sql_query($sql);

alert("정상적으로 처리되었습니다.");
?>
