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
	<div class="inner">
		<div class="hd_top_box">
			<div class="login_box">
				<?
					if($member['mb_1']&&$member['mb_2']){
				?>
				<a href="<?=G5_URL?>/sub/cust_confirm.php">거래처 상품주문</a>
				<span class="line">/</span>
				<a href="<?=G5_URL?>/sub/cust_confirm_cart.php">거래처 장바구니</a>
				<span class="line">/</span>
				<a href="<?=G5_URL?>/sub/cust_confirm_list.php">거래처 주문내역</a>
				<span class="line">/</span>
				<?	}?>
				<?if ($is_member) {?>
				<a href="<?=G5_BBS_URL?>/logout.php">로그아웃</a>
				<?}else{?>
				<a href="<?=G5_BBS_URL?>/login.php">로그인</a>
				<span class="line">/</span>
				<a href="<?=G5_BBS_URL?>/register.php">회원가입</a>
				<?}?>
				<span class="line">/</span>
				<a href="<?=G5_SHOP_URL?>/cart.php">장바구니</a>
				<span class="line">/</span>
				<a href="<?=G5_BBS_URL?>/member_confirm.php?url=register_form.php">정보수정<a>
				<span class="line">/</span>
				<a href="<?=G5_SHOP_URL?>/orderinquiry.php">내주문</a>
			</div>
			<div id="hd_sch">
				<h3>쇼핑몰 검색</h3>
				<form name="frmsearch1" action="<?php echo G5_SHOP_URL; ?>/search.php" onsubmit="return search_submit(this);">

				<label for="sch_str" class="sound_only">검색어<strong class="sound_only"> 필수</strong></label>
				<input type="text" name="q" value="<?php echo stripslashes(get_text(get_search_string($q))); ?>" id="sch_str" required placeholder="상품을 검색해주세요.">
				<button type="submit" id="sch_submit"><i class="fa fa-search" aria-hidden="true"></i><span class="sound_only">검색</span></button>

				</form>
				<script>
				function search_submit(f) {
					if (f.q.value.length < 2) {
						alert("검색어는 두글자 이상 입력하십시오.");
						f.q.select();
						f.q.focus();
						return false;
					}
					return true;
				}
				</script>
			</div>
		</div>
		<!--
		<?if ($basename == "index.php") {?>
		<div class="language_box">
			<a href=""><img src="<?=G5_THEME_IMG_URL?>/kn.gif"></a>
			<a href=""><img src="<?=G5_THEME_IMG_URL?>/en.gif"></a>
			<a href=""><img src="<?=G5_THEME_IMG_URL?>/cn.gif"></a>
		</div>
		<?}?>
		-->
	</div>
	<!--div class="language_box_sub">
		<a href=""><img src="<?=G5_THEME_IMG_URL?>/ko_KR_32x24.png"></a>
		<a href=""><img src="<?=G5_THEME_IMG_URL?>/zh_CN_32x24.png"></a>
		<a href=""><img src="<?=G5_THEME_IMG_URL?>/en_US_32x24.png"></a>
		<a href=""><img src="<?=G5_THEME_IMG_URL?>/ja_JP_32x24.png"></a>
	</div-->
	<div class="cate">
		<div class="cate_wrap">
			<div class="inner">
				<ul class="gnb_ul1">
					<li class="gnb_li1">
						<a href="<?=G5_BBS_URL?>/register.php" class="gna_a">HOW TO</a>
						<div class="cate_box">
							<div class="cate_po">
								<ul class="cate_ul">
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>">예약방법</a></li>
									<!--li class="cate_li"><a href="<?=G5_SHOP_URL?>">결제방법</a></li-->
									<li class="cate_li"><a href="<?=G5_URL?>/bbs/content.php?co_id=exchange">교환/환불</a></li>
								</ul>
							</div>
						</div>
					</li>
					<li class="gnb_li1">
						<a href="<?=G5_SHOP_URL?>/search.php" class="gna_a">조건부 검색</a>
					</li>
					<li class="gnb_li1">
						<a href="<?=G5_SHOP_URL?>/list.php?ca_id=10" class="gna_a">상품</a>
						<div class="cate_box">
							<div class="cate_po">
								<ul class="cate_ul">
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=10">PRODUCT</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=1060">CANNA ROZE</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=10m0">CANNA ROZE 1DAY</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=1070">ROZE AIRY</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=10c0">NANAVIEW</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=10k0">MADE</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=10a0">DESIRE</a></li>
									<!--li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=1030">SEATTLE</a></li-->
									<!--li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=1040">SEATTLE 2</a></li-->
									<!--li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=1020">PRO 1.5</a></li-->
									<!--li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=1080">ASIAN</a></li-->
									<!--li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=1010">QUEEN</a></li-->									
									<!--li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=1050">TRENDY</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=1090">J</a></li-->
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=10o0">YURIAL</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=10q0">YURIAL 1DAY</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=10s0">EURORING</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=10u0">YURIAL MAX</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=10w0">EYEIS</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=10y0">EYEIS 1DAY</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=1000">EURORING 1DAY</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=1001">BADCAT</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/list.php?ca_id=10z1">EESLE 1DAY</a></li>
									
								</ul>
							</div>
						</div>
					</li>
				</ul>
				<div class="cate_logo">
					<a href="<?=G5_URL?>"><img src="<?=G5_THEME_IMG_URL?>/logo.png"></a>
				</div>
				<ul class="gnb_ul2">
					<li class="gnb_li2">
						<a href="<?=G5_URL?>/sub/store.php" class="gna_a">매장찾기</a>
					</li>
					<li class="gnb_li2">
						<a href="<?=G5_BBS_URL?>/board.php?bo_table=res" class="gna_a">문의하기</a>
						<!--div class="cate_box">
							<div class="cate_po">
								<ul class="cate_ul">
									<li class="cate_li"><a href="<?=G5_BBS_URL?>/board.php?bo_table=notice">NOTICE</a></li>
									<li class="cate_li"><a href="">Q & A</a></li>
									<li class="cate_li"><a href="<?=G5_SHOP_URL?>/itemuselist.php">REVIEW</a></li>
									<li class="cate_li"><a href="<?=G5_BBS_URL?>/board.php?bo_table=store">매장 찾기</a></li>
								</ul>
							</div>
						</div-->
					</li>
					<li class="gnb_li2">
						<!--a href="<?=G5_SHOP_URL?>/itemuselist.php" class="gna_a">리뷰하기</a-->
						<a href="javascript:alert('준비중입니다.');" class="gna_a">리뷰하기</a>
					</li>
				</ul>
			</div>
		</div>
	</div>
</div>

<script>
	$(function(){
		$(window).scroll(function(event){ 
			var scrollTop = $(document).scrollTop();
			var header = $('.cate_wrap').offset().top;

			if(scrollTop >= 50){
				$('.cate_wrap').addClass('on');
			}else{
				$('.cate_wrap').removeClass('on');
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
