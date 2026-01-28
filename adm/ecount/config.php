<?
	define('E_COM_CODE',		"156274");
	define('E_ZONE',			"AC");
	define('E_USER_ID',			"EYEVELY");
	define('E_API_CERT_KEY',	"5de43e3a95dc541a3abe4f58d1f288f084");

	function Curl($url, $post_data, &$http_status, &$header = null) {
		//Log::debug("Curl $url JsonData=" . $post_data);

		$ch=curl_init();
		// user credencial
		curl_setopt($ch, CURLOPT_USERPWD, "username:passwd");
		curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_URL, $url);

		// post_data
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);

		if (!is_null($header)) {
			curl_setopt($ch, CURLOPT_HEADER, true);
		}
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json', 'Content-Type: application/json'));

		curl_setopt($ch, CURLOPT_VERBOSE, true);
		
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

		$response = curl_exec($ch);
		//Log::debug('Curl exec=' . $url);
		  
		$body = null;
		// error
		if (!$response) {
			$body = curl_error($ch);
			// HostNotFound, No route to Host, etc  Network related error
			$http_status = -1;
			//Log::error("CURL Error: = " . $body);
		} else {
		   //parsing http status code
			$http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

			if (!is_null($header)) {
				$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);

				$header = substr($response, 0, $header_size);
				$body = substr($response, $header_size);
			} else {
				$body = $response;
			}
		}

		curl_close($ch);
		
		return objectToArray(json_decode($body));
		//return $body;
	}


	function objectToArray($d) {
		if (is_object($d)) {
			// Gets the properties of the given object
			// with get_object_vars function
			$d = get_object_vars($d);
		}

		if (is_array($d)) {
			/*
			* Return array converted to object
			* Using __FUNCTION__ (Magic constant)
			* for recursive call
			*/
			return array_map(__FUNCTION__, $d);
		}
		else {
			// Return array
			return $d;
		}
	}


	function fnELogin(){
		$url = "https://oapi".E_ZONE.".ecount.com/OAPI/V2/OAPILogin";
		$json = '{"COM_CODE" : "'.E_COM_CODE.'", "ZONE" : "'.E_ZONE.'", "USER_ID" : "'.E_USER_ID.'", "API_CERT_KEY": "'.E_API_CERT_KEY.'"}';
		// 로그인
		$list = Curl($url, $json, $http_status);
		
		if($list['Data']['Datas']['SESSION_ID']){
			$_SESSION['E_SESSION'] = $list['Data']['Datas']['SESSION_ID'];
		}
		
		return $list['Data']['Datas']['SESSION_ID'];
	}

	function fnGetQty($code = ""){

		$SESSION_ID = $_SESSION['E_SESSION'];
		$BASE_DATE = date("Ymd");
		$WH_CD = "100";
		$PROD_CD = $code;

		$url = "https://oapi".E_ZONE.".ecounterp.com/OAPI/V2/InventoryBalance/GetInventoryBalanceStatus?SESSION_ID=".$_SESSION['E_SESSION'];
		//$url = "https://oapi".E_ZONE.".ecounterp.com/OAPI/V2/InventoryBalance/GetInventoryBalanceStatus?SESSION_ID=1111";
		$json = "{'SESSION_ID' : '".$SESSION_ID."', 'BASE_DATE' : '".$BASE_DATE."', 'WH_CD' : '".$WH_CD."', 'PROD_CD': '".$PROD_CD."'}";
		//echo $json;
		// 로그인
		$list = Curl($url, $json, $http_status);
		//$list = Curl($url, $json, $http_status);

		print_r($list);
		echo "<br><br>";
		if($list['Status'] == "500"){
			fnELogin();
			fnGetQty($code);
			return false;
		}

		return round($list['Data']['Result']['BAL_QTY']);
	}

	function fnGetQty2($code = ""){

		$SESSION_ID = $_SESSION['E_SESSION'];
		$BASE_DATE = date("Ymd");
		$WH_CD = "100";
		$PROD_CD = $code;

		$url = "https://oapi".E_ZONE.".ecounterp.com/OAPI/V2/InventoryBalance/GetInventoryBalanceStatus?SESSION_ID=".$_SESSION['E_SESSION'];
		//$url = "https://oapi".E_ZONE.".ecounterp.com/OAPI/V2/InventoryBalance/GetInventoryBalanceStatus?SESSION_ID=1111";
		$json = "{'SESSION_ID' : '".$SESSION_ID."', 'BASE_DATE' : '".$BASE_DATE."', 'WH_CD' : '".$WH_CD."', 'PROD_CD': '".$PROD_CD."'}";
		//echo $json;
		// 로그인
		$list = Curl($url, $json, $http_status);
		//$list = Curl($url, $json, $http_status);
		echo "<pre>";
		print_r($list);
		echo "</pre>";
		echo "<br><br>";
		if($list['Status'] == "500"){
			fnELogin();
			fnGetQty($code);
			return false;
		}

		return $list;
	}

	function fnGetDBQty($code = ""){
		$sql = "select * from g1_qty where 1=1 and code = '{$code}'";
		$row = sql_fetch($sql);
		return $row['qty'];
	}

	function fnSetOrder($code, $ser_no, $qty, $cust, $cust_des, $price, $remarks, $dan){
		if(!$_SESSION['E_SESSION']){
			fnELogin();
		}
		$SESSION_ID = $_SESSION['E_SESSION'];
		//$SESSION_ID = fnELogin();
		$WH_CD = "100";
		//$PROD_CD = $code;

		$url = "https://oapi".E_ZONE.".ecount.com/OAPI/V2/SaleOrder/SaveSaleOrder?SESSION_ID=".$SESSION_ID;
		//$url = "https://oapi".E_ZONE.".ecounterp.com/OAPI/V2/InventoryBalance/GetInventoryBalanceStatus?SESSION_ID=1111";
		
		
		$json2 = "";
		$json3 = "";
		$PROD_CD = ""; 
		for($i=0; $i < count($code); $i++){
			if($json2){$json2 .= " , ";}

			$bfPrice = $price[$i];
			$vatPrice = round($price[$i]/10);
			$aftPrice = $price[$i] + $vatPrice;
			$json2 .= "{'Line':'12312', 'BulkDatas' : {'SESSION_ID' : '".$SESSION_ID."', 'UPLOAD_SER_NO' : '".$ser_no[$i]."', 'WH_CD' : '".$WH_CD."', 'PROD_CD': '".$code[$i]."', 'QTY' : '".$qty[$i]."', 'CUST':'".$cust[$i]."', 'CUST_DES': '".$cust_des[$i]."', 'TIME_DATE' : '".date("Y-m-d")."', 'SUPPLY_AMT' : '".$bfPrice."', 'VAT_AMT':'".$vatPrice."', 'REMARKS' : '".$remarks[$i]."', 'PRICE' : '".$dan[$i]."'}}";

			$json3 .= "[<Line>:<12312>, <BulkDatas> : [<SESSION_ID> : <".$SESSION_ID.">, <UPLOAD_SER_NO> : <".$ser_no[$i].">, <WH_CD> : <".$WH_CD.">, <PROD_CD>: <".$code[$i].">, <QTY> : <".$qty[$i].">, <CUST>:<".$cust[$i].">, <CUST_DES>: <".$cust_des[$i].">, <TIME_DATE> : <".date("Y-m-d").">, <SUPPLY_AMT> : <".$bfPrice.">, <VAT_AMT>:<".$vatPrice.">, <REMARKS> : <".$remarks[$i].">, <PRICE> : <".$dan[$i].">]]";

			if($OD_PROD_CD){$OD_PROD_CD .=",";}
			$OD_PROD_CD .= $code[$i];

			if($OD_QTY){$OD_QTY .=",";}
			$OD_QTY .= $qty[$i];

			if($OD_CUST_DES){$OD_CUST_DES .=",";}
			$OD_CUST_DES .= $cust_des[$i];

			if($OD_REMARKS){$OD_REMARKS .=",";}
			$OD_REMARKS .= $remarks[$i];
		}


		$json = "{'SaleOrderList':[".$json2."]}";
		//echo $json
		//die();
		

		// 로그인
		$list = Curl($url, $json, $http_status);

		$status = $list['Status'];
		$code = $list['Error']['Code'];
		$message = $list['Error']['Message'];
		$messageDetail=implode("|", $list['Error']['MessageDetail']);
		
		$slipnos = $list['Data']['SlipNos'];
		$suc_cnt = $list['Data']['SuccessCnt'];
		$fail_cnt = $list['Data']['FailCnt'];
		$QUANTITY_INFO = $list['Data']['QUANTITY_INFO'];

		$sql = "insert into ecount_log set
					status = '{$status}'
					, code = '{$code}'
					, message = '{$message}'
					, messageDetail = '{$messageDetail}'
					, slipnos = '{$slipnos}'
					, suc_cnt = '{$suc_cnt}'
					, fail_cnt = '{$fail_cnt}'
					, qty = '{$QUANTITY_INFO}'
					, etc = '{$json3}'
					, el_datetime = now()
					, OD_PROD_CD = '{$OD_PROD_CD}'
					, OD_QTY = '{$OD_QTY}'
					, OD_CUST_DES = '{$OD_CUST_DES}'
					, OD_REMARKS = '{$OD_REMARKS}'
					
				";
		sql_query($sql);

		//echo $json;
		//print_r($list);
		//die();
		/*if($list['Status'] == "500"){
			//if($list['Errors'][0]['Message'] == "로그인 하기 바랍니다."){
				fnELogin();
				fnSetOrder($code, $ser_no, $qty, $cust, $cust_des, $price, $remarks, $dan);
				return false;
			//}
		}*/
		return $list['Status'];

	}

	function fnReOrder($el_ix){
		
		$SESSION_ID = $_SESSION['E_SESSION'];
		if(!$SESSION_ID){
			$SESSION_ID = fnELogin();
		}

		$sql = "select * from ecount_log where 1=1 and el_ix = '{$el_ix}'";
		$row = sql_fetch($sql);
		$json2 = $row['etc'];
		$json2 = str_replace("[","{", $json2);
		$json2 = str_replace("]","}", $json2);
		$json2 = str_replace("<","'", $json2);
		$json2 = str_replace(">","'", $json2);
		$json2 = str_replace("'SESSION_ID' : ''","'SESSION_ID' : '".$SESSION_ID."'", $json2);
		$json2 = str_replace("'SESSION_ID':''","'SESSION_ID':'".$SESSION_ID."'", $json2);


		
		//$SESSION_ID = fnELogin();
		$WH_CD = "100";
		//$PROD_CD = $code;

		$url = "https://oapi".$E_ZONE.".ecount.com/OAPI/V2/SaleOrder/SaveSaleOrder?SESSION_ID=".$SESSION_ID;

		$json = "{'SaleOrderList':[".$json2."]}";

		echo $json2;

		// 로그인
		$list = Curl($url, $json, $http_status);
		print_r($list);

		$status = $list['Status'];
		$code = $list['Error']['Code'];
		$message = $list['Error']['Message'];
		$messageDetail=implode("|", $list['Error']['MessageDetail']);
		
		$slipnos = $list['Data']['SlipNos'];
		$suc_cnt = $list['Data']['SuccessCnt'];
		$fail_cnt = $list['Data']['FailCnt'];
		$QUANTITY_INFO = $list['Data']['QUANTITY_INFO'];
		if($status){
			$sql = "update ecount_log set 
						status = '{$status}'
						, code = '{$code}'
						, message = '{$message}'
						, messageDetail = '{$messageDetail}'
						, slipnos = '{$slipnos}'
						, suc_cnt = '{$suc_cnt}'
						, fail_cnt = '{$fail_cnt}'
						, qty = '{$QUANTITY_INFO}'
					where el_ix = '{$el_ix}' ";
			sql_query($sql);
		}


	}
?>