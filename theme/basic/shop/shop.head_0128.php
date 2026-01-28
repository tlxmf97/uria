<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

if(G5_IS_MOBILE) {
    include_once(G5_THEME_MSHOP_PATH.'/shop.head.php');
    return;
}

include_once(G5_THEME_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');
include_once(G5_LIB_PATH.'/latest.lib.php');

$basename=basename($_SERVER["PHP_SELF"]);
include_once(G5_PATH."/sub/head.tit.php");
?>

<link rel="stylesheet" type="text/css" href="https://cdn.rawgit.com/moonspam/NanumSquare/master/nanumsquare.css">
<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/earlyaccess/notosanskr.css">
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.2.0/css/all.css" integrity="sha384-hWVjflwFxL6sNzntih27bfxkr27PmbbK/iSvJ+a4+0owXq79v+lsFkW54bOGbiDQ" crossorigin="anonymous">
<link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Montserrat&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Nanum+Gothic&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?=G5_CSS_URL?>/swiper.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/4.5.0/js/swiper.min.js"></script>

<?php if(defined('_INDEX_')) { // index에서만 실행
	include G5_BBS_PATH.'/newwin.inc.php'; // 팝업레이어
 } ?>

<div id="header" <?if ($basename != "index.php" && $basename != "index2.php") {?>class="sub_hd"<?}?>>
	<div class="cate">
		<div class="cate_wrap">

			<div class="left_cate">
				<div class="cate_logo">
					<a href="<?=G5_URL?>"><img src="<?=G5_THEME_IMG_URL?>/logo.png"></a>
				</div>
				<ul class="gnb_ul">
					<li class="gnb_li">
						<a href="<?=G5_URL?>/sub/store.php" class="gna_a">상품보기</a>
						<ul class="sub_cate">
							<li class="cate_li tit"><a href="<?=G5_SHOP_URL?>/">1+1 이벤트</a></li>
						</ul>
					</li>
					<li class="gnb_li">
						<a href="<?=G5_BBS_URL?>" class="gna_a">원데이</a>
						<ul class="sub_cate">
							<li class="cate_li tit">1+1 이벤트</li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">배드캣</a></li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">이슬</a></li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">아이즈</a></li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">유로링</a></li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">유리알</a></li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">칸나로제</a></li>
						</ul>
					</li>
					<li class="gnb_li">
						<a href="<?=G5_URL?>/sub/store.php" class="gna_a">매장찾기</a>
						<ul class="sub_cate">
							<li class="cate_li tit">한달용</li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">아이즈 플러스</a></li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">유리알 맥스</a></li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">로제 에어리</a></li>
						</ul>
					</li>
					<li class="gnb_li">
						<a href="<?=G5_BBS_URL?>/board.php?bo_table=res" class="gna_a">문의하기</a>
						<ul class="sub_cate">
							<li class="cate_li tit">6~12개월</li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">배드캣</a></li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">유리알</a></li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">아이즈</a></li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">칸나로제</a></li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">유로링</a></li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">나나뷰</a></li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">메이드</a></li>
							<li class="cate_li"><a href="<?=G5_SHOP_URL?>/">디자이</a></li>
						</ul>
					</li>
				</ul>
			</div>
			
			<ul class="gnb_ul">
				<?php if ($is_member) { // 로그인 했을 때 ?>
					<li class="gnb_li">
						<a href="<?=G5_BBS_URL?>/logout.php">로그아웃</a>
					</li>
					<li class="gnb_li">
						<a href="<?=G5_BBS_URL?>/member_confirm.php?url=register_form.php">정보수정</a>
					</li>
				<?php } else { // 로그인 안 했을 때 ?>
					<li class="gnb_li">
						<a href="<?=G5_BBS_URL?>/login.php">로그인</a>
					</li>
					<li class="gnb_li">
						<a href="<?=G5_BBS_URL?>/register.php">회원가입</a>
					</li>
				<?php } ?>

				<li class="gnb_li">
					<a href="<?=G5_SHOP_URL?>/cart.php">장바구니</a>
				</li>
				<li class="gnb_li">
					<a href="<?=G5_SHOP_URL?>/orderinquiry.php">내주문</a>
				</li>
			</ul>

		</div>

		<div class="cate_bg"></div>
	</div>
</div>

<script>
	$(function(){
		$(window).scroll(function(event){ 
			var scrollTop = $(document).scrollTop();
			var header = $('.cate').offset().top;

			if(scrollTop >= 50){
				$('.cate').addClass('on');
			}else{
				$('.cate').removeClass('on');
			}
		});
	});
</script>

<div id="box_today">
	<div class="box_today_wrap">
	<?php include(G5_PATH.'/theme/basic/skin/shop/basic/boxtodayview.skin.php'); // 오늘 본 상품 ?>
	</div>
	<p class="box_today_icon box_today_icon1"><a href="<?=G5_SHOP_URL?>/item.php?it_id=1593157165"><img src="<?=G5_THEME_IMG_URL?>/qui_icon1.png"></a></p>
	<!--p class="box_today_icon"><a href="<?=G5_SHOP_URL?>/item.php?it_id=1593157137"><img src="<?=G5_THEME_IMG_URL?>/qui_icon2.png"></a></p-->
</div>


<script>
$(document).ready(function() {
 /*
	// 기존 css에서 플로팅 배너 위치(top)값을 가져와 저장한다.
	var floatPosition = parseInt($("#box_today").css('top'));
	// 250px 이런식으로 가져오므로 여기서 숫자만 가져온다. parseInt( 값 );
	
	$(window).scroll(function() {
		// 현재 스크롤 위치를 가져온다.
		var scrollTop = $(window).scrollTop()+140;
		var newPosition = scrollTop + "px";
 

		if($(document).scrollTop() >= 300){
			$("#box_today").stop().animate({
				"top" : newPosition
			}, 500);
		}
			if($(document).scrollTop() < 300){
				$("#box_today").stop().animate({
					"top" : "300px"
				}, 500);
			}
 
	}).scroll();
 */
});
</script>

<?if($basename != "index.php" && $basename != "index2.php") {?>
<div id="sub_div">
	<div class="inner">
	<?if ($bo_table ){?>
	<div class="sub_topbox">
		<div class="sub_top_tit"><?=$sub_top_tit?></div>
		<?if ($sub_top_txt) {?>
		<div class="sub_top_txt"><?=$sub_top_txt?></div>
		<?}?>
	</div>
	<?}?>
<?}?>
