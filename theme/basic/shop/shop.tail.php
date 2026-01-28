<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MSHOP_PATH.'/shop.tail.php');
    return;
}

$admin = get_admin("super");

// 사용자 화면 우측과 하단을 담당하는 페이지입니다.
// 우측, 하단 화면을 꾸미려면 이 파일을 수정합니다.
if($basename != "index.php") {
?>
	</div>
</div>
<?}?>

<div id="footer">
	<div class="inner">
		<div class="ft_sns">
			<p class="ft_sns_a">
				<a href="">
					<img src="<?=G5_THEME_IMG_URL?>/insta.png" class="basic">
					<img src="<?=G5_THEME_IMG_URL?>/insta_on.png" class="on">
				</a>
			</p>
			<p class="ft_sns_a">
				<a href="">
					<img src="<?=G5_THEME_IMG_URL?>/facebook.png" class="basic">
					<img src="<?=G5_THEME_IMG_URL?>/facebook_on.png" class="on">
				</a>
			</p>
			<p class="ft_sns_a">
				<a href="">
					<img src="<?=G5_THEME_IMG_URL?>/blog.png" class="basic">
					<img src="<?=G5_THEME_IMG_URL?>/blog_on.png" class="on">
				</a>
			</p>
		</div>
		<div class="ft_telbox">
		<?//echo "==".$_SESSION['E_SESSION']?>
			<p class="ft_teltxt1">032-435-8808</p>
			<p class="ft_teltxt2">
				MON~FRI - 10:00 ~ 19:00<br>
				LUNCH - 12:00 ~ 13:00<br>
				WEEKEND HOLIDAY OFF
			</p>
		</div>
		<div class="ft_conbox">
			<div class="ft_menu">
				<a href="<?=G5_URL?>">HOME</a>
				<a href="<?=G5_URL?>/sub/about.php">ABOUT US</a>
				<a href="<?=G5_URL?>/bbs/content.php?co_id=privacy">PRIVACY POLICY</a>
				<a href="<?=G5_URL?>/bbs/content.php?co_id=provision">AGREEMENT</a>
				<a href="<?=G5_URL?>/?device=mobile">모바일버전</a>
			</div>
			<div class="ft_address">
				<span>COMPANY : 아이블리(eyevely)</span>
				<span>OWNER : 박운석</span>
				<span>ADDRESS : 인천광역시 부평구 부평대로 57, 쌍봉빌딩 3층 301호 (부평동)</span><br>
				<span>WEBMASTER : <a href="mailto:eyevely@tianrun.co.kr">박운석(eyevely@tianrun.co.kr)</a></span>
				<span>BUSINESS NO : 353-81-00484</span>
				<span>MAIL-ORDER NO 2017-인천부평-1047</span>
				<span><a onclick="window.open('http://www.ftc.go.kr/bizCommPop.do?wrkr_no=3538100484', 'bizCommPop', 'width=750, height=950;');return false;">[ 사업자정보확인 ]</a></span>
			</div>
		</div>
	</div>
	<p class="pagetop"><a href="#header"><img src="<?=G5_THEME_IMG_URL?>/top.png"></a></p>
</div>



<?php
include_once(G5_THEME_PATH.'/tail.sub.php');
?>
