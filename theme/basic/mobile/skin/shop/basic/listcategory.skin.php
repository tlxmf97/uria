<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

$str = '';
$exists = false;

$ca_id_len = strlen($ca_id);
$r_ca_id = $ca_id;
$t_ca_id = $ca_id;
if($ca_id_len > 3){


	$ca_id = substr($ca_id,0,2);
}

$ca_id2 = $ca_id;

$ca_id_len = strlen($ca_id);
$len2 = $ca_id_len + 2;
$len4 = $ca_id_len + 4;

$ori_len = strlen($r_ca_id);
$ori_len_dt = $r_ca_id;
$r_ca_id = substr($r_ca_id,0,4);
//echo $len2;
$sql = "select * from g5_shop_category where 1=1 and substr(ca_id,1,2) = substr('{$r_ca_id}',1,2) and length(ca_id) = 4 and ca_use = '1' order by ca_id asc";
//echo $sql;

$result = sql_query($sql);
//echo $row[cnt];

?>
<div class="is_cate_wrap">
<?
	$sql_tit = "select * from g5_shop_category where 1=1 and ca_id='{$r_ca_id}'";
	$row_tit = sql_fetch($sql_tit); 
?>
<p class="is_cate_tit"><?=$row_tit['ca_name']?></p>
<ul class="is_cate">
	<?
		for($i=0; $row = sql_fetch_array($result);$i++){
			 $row2 = sql_fetch(" select count(*) as cnt from {$g5['g5_shop_item_table']} where (ca_id like '{$row['ca_id']}%' or ca_id2 like '{$row['ca_id']}%' or ca_id3 like '{$row['ca_id']}%') and it_use = '1'  desc" );
	?>
	<li><a href="./list.php?ca_id=<?=$row['ca_id']?>" <?if(substr($row['ca_id'],0,4) == $r_ca_id){?>class="active"<?}?>><?=$row['ca_name']?></a></li>
	<?}?>
</ul>
</div>
<?

$sql = " select ca_id, ca_name from {$g5['g5_shop_category_table']} where ca_id like '$r_ca_id%' and length(ca_id) = $len4 and ca_use = '1' order by ca_order, ca_id ";

$result = sql_query($sql);
while ($row=sql_fetch_array($result)) {

    $row2 = sql_fetch(" select count(*) as cnt from {$g5['g5_shop_item_table']} where (ca_id like '{$row['ca_id']}%' or ca_id2 like '{$row['ca_id']}%' or ca_id3 like '{$row['ca_id']}%') and it_use = '1'  ");
	if($row['ca_id'] == $ori_len_dt){
		$str .= '<li class="on"><a href="./list.php?ca_id='.$row['ca_id'].'&ca_id2='.$ca_id.'"><strong>'.$row['ca_name'].' </strong></a></li>';
	}else{
		$str .= '<li><a href="./list.php?ca_id='.$row['ca_id'].'&ca_id2='.$ca_id.'">'.$row['ca_name'].' </a></li>';
	}
    $exists = true;
}

if ($exists) {

    // add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
    add_stylesheet('<link rel="stylesheet" href="'.G5_SHOP_CSS_URL.'/style.css">', 0);
?>

<!-- 상품분류 1 시작 { -->
<aside id="sct_ct_1" class="sct_ct">
	<?
		$strong = "600";
	?>
    <h2>현재 상품 분류와 관련된 분류</h2>
    <ul>
		<?//echo '<li style="font-weight:'.$strong.'"><a href="./list.php?ca_id='.$ca_id.'">전체보기</a></li>';?>
        <?php echo $str; ?>
    </ul>
</aside>
<!-- } 상품분류 1 끝 -->

<?php } ?>

<!--<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

$str = '';
$exists = false;

$ca_id_len = strlen($ca_id);
$len2 = $ca_id_len + 2;
$len4 = $ca_id_len + 4;

$sql = " select ca_id, ca_name from {$g5['g5_shop_category_table']} where ca_id like '$ca_id%' and length(ca_id) = $len2 and ca_use = '1' order by ca_order, ca_id ";
$result = sql_query($sql);
while ($row=sql_fetch_array($result)) {

    $row2 = sql_fetch(" select count(*) as cnt from {$g5['g5_shop_item_table']} where (ca_id like '{$row['ca_id']}%' or ca_id2 like '{$row['ca_id']}%' or ca_id3 like '{$row['ca_id']}%') and it_use = '1'  ");

    $str .= '<li><a href="./list.php?ca_id='.$row['ca_id'].'">'.$row['ca_name'].' ('.$row2['cnt'].')</a></li>';
    $exists = true;
}

if ($exists) {

    // add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
    add_stylesheet('<link rel="stylesheet" href="'.G5_SHOP_CSS_URL.'/style.css">', 0);
?>


<aside id="sct_ct_1" class="sct_ct">
    <h2>현재 상품 분류와 관련된 분류</h2>
    <ul>
        <?php echo $str; ?>
    </ul>
</aside>


<?php } ?>-->
<?

		$ca_id = $t_ca_id;

?>