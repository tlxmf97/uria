<?
	include_once("_common.php");
	error_reporting(E_ALL);
	ini_set("display_errors", 1);
	include_once(G5_PATH."/adm/ecount/config.php");

	$SESSION_ID = $_SESSION['E_SESSION'];
	$BASE_DATE = date("Ymd");
	$WH_CD = "100";


	$url = "https://oapi".E_ZONE.".ecounterp.com/OAPI/V2/InventoryBalance/GetInventoryBalanceStatus?SESSION_ID=".$_SESSION['E_SESSION'];
	$json = "{'SESSION_ID' : '3135363237347c45594556454c59:AC-AN9xqddCyMS99', 'BASE_DATE' : '20201030', 'WH_CD' : '100', 'PROD_CD': '로제BB0.00'}";

	//$list = Curl($url, $json, $http_status);

	$list =	curl2($url, "POST", $json);

print_r($list);
	
	

	function curl2($url = null,$method = null,$body = null){

       $loginauth =  base64_encode('SECRETKEY');

       if($method == null){

           $method = 'GET';
           $headers = array(
               'Accept: application/json',
               'Content-Type: application/json'
           );

       }else{

           $method = 'POST';
           $headers = array(
               'Accept: application/json',
               'Content-Type: application/json'
           );
       }

       if($url == null){
           $url = 'https://coolapi.com/api/v1/companies';
       }

       if($body == null){
           $body = '';
       }

       $curl = curl_init();
       curl_setopt_array($curl, array(
           CURLOPT_SSL_VERIFYPEER => false,
           CURLOPT_SSL_VERIFYHOST => false,
           CURLOPT_RETURNTRANSFER => true,
           CURLOPT_URL => $url,
           CURLOPT_CUSTOMREQUEST => $method,
           CURLOPT_HTTPHEADER => $headers,
           CURLOPT_POSTFIELDS => $body
       ));

       $response = curl_exec($curl);
       $err = curl_error($curl);
       curl_close($curl);

       if($err){
           return $err;
       }else{
           return json_decode($response);
       }
}

?>
