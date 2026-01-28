<?php
include_once('./_common.php');

// 상품이 많을 경우 대비 설정변경
set_time_limit ( 0 );
ini_set('memory_limit', '50M');

/*error_reporting(E_ALL);

ini_set("display_errors", 1);*/




if($_FILES['exl_file']['tmp_name']) {
    $file = $_FILES['exl_file']['tmp_name'];

    include_once(G5_LIB_PATH.'/Excel/reader.php');

    $data = new Spreadsheet_Excel_Reader();

    // Set output Encoding.
    $data->setOutputEncoding('UTF-8');

    $data->read($file);

    //error_reporting(E_ALL ^ E_NOTICE);
	$ins = 0;
	$upd = 0;
    for ($i = 3; $i <= $data->sheets[0]['numRows']; $i++) {
		$j = 1;
		$code              = addslashes($data->sheets[0]['cells'][$i][$j++]);
        $name              = addslashes($data->sheets[0]['cells'][$i][$j++]);
		$etc1             = addslashes($data->sheets[0]['cells'][$i][$j++]);
		$etc2              = addslashes($data->sheets[0]['cells'][$i][$j++]);
		$etc3              = addslashes($data->sheets[0]['cells'][$i][$j++]);
		$etc4              = addslashes($data->sheets[0]['cells'][$i][$j++]);
		$etc5              = addslashes($data->sheets[0]['cells'][$i][$j++]);
		$use_yn              = addslashes($data->sheets[0]['cells'][$i][$j++]);
		$etc6              = addslashes($data->sheets[0]['cells'][$i][$j++]);
		
		$sql = "select count(idx) cnt from g1_cust_item where 1=1 and code = '{$code}'";
		$row = sql_fetch($sql);


		if($name){
		
			if($row[cnt] < 1){
				$ins++;
				$sql = "insert into g1_cust_item set
							code = '{$code}'
							, name = '{$name}'
							, etc1 = '{$etc1}'
							, etc2 = '{$etc2}'
							, etc3 = '{$etc3}'
							, etc4 = '{$etc4}'
							, etc5 = '{$etc5}'
							, etc6 = '{$etc6}'
							, use_yn = '{$use_yn}'
						";
				sql_query($sql);
				echo $sql."<br>";
			}else{
				$upd++;
				$sql = "update g1_cust_item set
							  code = '{$code}'
							, name = '{$name}'
							, etc1 = '{$etc1}'
							, etc2 = '{$etc2}'
							, etc3 = '{$etc3}'
							, etc4 = '{$etc4}'
							, etc5 = '{$etc5}'
							, etc6 = '{$etc6}'
							, use_yn = '{$use_yn}'
						where 1=1
							and code = '{$code}'
						";
				sql_query($sql);
			}
		}

		//usleep(100000); // 0.1초 지연
	}
	
	alert("인서트 : ".$ins." / 업데이트 : ".$upd);
	//alert("정상적으로 처리되었습니다.");
}else{
	//alert("등록된 파일이 없습니다.");
}

?>
