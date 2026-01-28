<?
	include_once("_common.php");
	
	include_once(G5_ADMIN_PATH.'/ecount/config.php');

//$json = "{'COM_CODE' : '".E_COM_CODE."', 'ZONE' : '".E_ZONE."', 'USER_ID' : '".E_USER_ID."', 'API_CERT_KEY': '".E_API_CERT_KEY."'}";
//echo $json;
	if(!$chk){
		if(!$_SESSION['E_SESSION']){
			fnELogin();
		}

		echo fnReOrder($el_ix);
	}else{
		$sql = "update ecount_log set chk = 'Y' where 1=1 and el_ix = '{$el_ix}'";
		sql_query($sql);

		alert("정상적으로 처리되었습니다.");
	}
?>