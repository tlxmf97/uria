<?php
include_once('./_common.php');

define("_INDEX_", TRUE);

include_once(G5_THEME_MSHOP_PATH.'/shop.head.php');
?>

<script src="<?php echo G5_JS_URL; ?>/swipe.js"></script>
<script src="<?php echo G5_JS_URL; ?>/shop.mobile.main.js"></script>



<!--스위퍼 시작-->
<div id="visual">
	<div class="swiper-container visual_swiper">
		<ul class="swiper-wrapper">
			<!--
			<?for($i=0; $i <= 4; $i++){?>
			<li class="swiper-slide main_slide main_slide_img_<?=$i?>">
			-->
				<!--a href="">
					<div class="main_txtbox">
						<p class="main_txt1">새로나온 데일리 시리즈</p>
						<p class="main_txt2">i-DOL LENS111</p>
						<p class="main_txt3">
							타고난 듯 자연스럽게 크고<br>
							아름다운 눈빛 
						</p>
					</div>
				</a-->
			<!--
			</li>
			<?}?>
			-->
			<li class="swiper-slide main_slide main_slide_img_77"></li>
			<li class="swiper-slide main_slide main_slide_img_11"></li>
			<li class="swiper-slide main_slide main_slide_img_22"></li>
			<li class="swiper-slide main_slide main_slide_img_33"></li>
			<li class="swiper-slide main_slide main_slide_img_44"></li>
			<li class="swiper-slide main_slide main_slide_img_55"></li>
			<li class="swiper-slide main_slide main_slide_img_89"></li>
			
		</ul>
		<div class="swiper-button-next swiper-button-next1"></div>
		<div class="swiper-button-prev swiper-button-prev1"></div>
		<div class="swiper-pagination"></div>
	</div>
</div>

<script>
var swiper = new Swiper('.visual_swiper', {
	pagination: {
		mode: 'horizontal',
		el: '.swiper-pagination',
		clickable: true,
		
	},
	autoplay: {
		delay: 5000,
		disableOnInteraction: false,
	},
	loop: true,
	navigation: {
		nextEl: '.swiper-button-next',
		prevEl: '.swiper-button-prev',
	},
});
</script>
<!--스위퍼 끝-->

<div class="mid01" style="display:none">
	<div class="inner">
		<ul class="mid01_ul">
			<li class="mid01_li">
				<a href="">
					<img src="<?=G5_THEME_IMG_URL?>/mid01_icon1.png">
					<span>FREE SHIPPING</span>
				</a>
			</li>
			<li class="mid01_li">
				<a href="">
					<img src="<?=G5_THEME_IMG_URL?>/mid01_icon2.png">
					<span>NEW 5% DISCOUNT</span>
				</a>
			</li>
			<li class="mid01_li">
				<a href="">
					<img src="<?=G5_THEME_IMG_URL?>/mid01_icon2.png">
					<span>MEMBERSHIP POINT</span>
				</a>
			</li>
		</ul>
	</div>
</div>

<div class="mid02">
	<div class="inner">
		<p class="mid02_tit">NEW ARRIVALS</p>
		<ul class="mid02_ul">
			<?
				$sql = " select * from g5_shop_item where 1=1 and it_type3 = '1' and it_use = '1' order by it_order asc limit 4";
				$result = sql_query($sql);
				for ($i=0; $row=sql_fetch_array($result); $i ++ ) {
			?>
			<li class="mid02_li">
				<div class="mid02_box">
					<a href="<?=G5_SHOP_URL?>/item.php?it_id=<?=$row['it_id']?>">
						<?
						$img = get_it_thumbnail($row['it_img1'], 160, 160,'',true);
						echo $img;
					?>
					</a>
					<div class="mid02_icon">
						<?if ($row['it_type2']==1){?>
						<img src="<?=G5_THEME_IMG_URL?>/mid02_icon1.gif">
						<?}?>
						<?if ($row['it_type3']==1){?>
						<img src="<?=G5_THEME_IMG_URL?>/mid02_icon2.gif">
						<?}?>
					</div>
					<p class="mid02_name">
						<a href="<?=G5_SHOP_URL?>/item.php?it_id=<?=$row['it_id']?>"><?php echo $row['it_name']; ?></a>
					</p>
					<p class="mid02_price"><?=display_price(get_price($row));?></p>
					<p class="mid02_cont">
						<?php echo $row['it_basic']; ?>
					</p>
				</div>
			</li>
			<?}?>
		</ul>
	</div>
</div>

<div class="mid03" style="display:none">
	<div class="inner">
		<div class="swiper-container review_swiper">
			<ul class="swiper-wrapper">
				<li class="swiper-slide review_slide">	
					<ul class="review_slide_ul">
						<li class="review_slide_li">
							<div class="review_slide_li_img"><img src="<?=G5_THEME_IMG_URL?>/review_img1.png"></div>
						</li>
						<li class="review_slide_li">
							<p class="review_slide_tit">BEST REVIEW</p>
							<div class="review_slide_sm">
								<div class="review_slide_sm_img"><img src="<?=G5_THEME_IMG_URL?>/review_img2.png"></div>
								<div class="review_slide_sm_txtbox">
									<p class="review_slide_sm_sbj">스칸디 그레이</p>
									<div class="review_slide_sm_star">
										<p><img src="<?=G5_THEME_IMG_URL?>/star.png"></p>
										<p><img src="<?=G5_THEME_IMG_URL?>/star.png"></p>
										<p><img src="<?=G5_THEME_IMG_URL?>/star.png"></p>
										<p><img src="<?=G5_THEME_IMG_URL?>/star.png"></p>
										<p><img src="<?=G5_THEME_IMG_URL?>/star.png"></p>
									</div>
									<p class="review_slide_sm_name">soFIa</p>
								</div>
							</div>
							<p class="review_slide_sm_content">
								스타일리쉬하고 세련된 그레이컬러 스칸디 3컬러 중 가장 화려해요. 저는 그레이컬러가 제일 예뻐서
								자주 이용하고 있어요. 렌즈 비교하고 살때 항상 착용감 건조함 이런거 제일 중요한데 스칸디라인들
								은 촉촉하고 착용감이 좋아요~^^ 쪄죽스쪄 죽어도 스칸디♥
							</p>
							<p class="review_slide_sm_date">2020.05.01</p>
						</li>
					</ul>
				</li>
			</ul>
		</div>
		<div class="swiper-button-next swiper-button-next2"></div>
		<div class="swiper-button-prev swiper-button-prev2"></div>
	</div>
</div>

<script>
var swiper = new Swiper('.review_swiper', {
	
	autoplay: {
		delay: 5000,
		disableOnInteraction: false,
	},
	loop: true,
	navigation: {
		nextEl: '.swiper-button-next2',
		prevEl: '.swiper-button-prev2',
	},
});
</script>
<!--스위퍼 끝-->

<!--div class="mid04">
	<div class="inner">
		<p class="mid04_tit">영상보기</p>
		<ul class="mid04_ul">
			<li class="mid04_li">
				<div class="mid04_video">
					<a href="">
					<div class="mid04_video_img">
						<img src="<?=G5_THEME_IMG_URL?>/video_img.png" class="video">
						<div class="mid04_video_bg">
							<div class="mid04_video_bg_icon"><img src="<?=G5_THEME_IMG_URL?>/video_icon.png"></div>
						</div>
					</div>
					</a>
				</div>
				<div class="mid04_colorbox">
					<p class="mid04_color mid04_color1"></p>
					<p class="mid04_color mid04_color2"></p>
					<p class="mid04_color mid04_color3"></p>
				</div>
				<div class="mid04_li_tit">
					스칸디 <span>HOT</span>
				</div>
			</li>
			<li class="mid04_li">
				<div class="mid04_video">
					<a href="">
					<div class="mid04_video_img">
						<img src="<?=G5_THEME_IMG_URL?>/video_img.png" class="video">
						<div class="mid04_video_bg">
							<div class="mid04_video_bg_icon"><img src="<?=G5_THEME_IMG_URL?>/video_icon.png"></div>
						</div>
					</div>
					</a>
				</div>
				<div class="mid04_colorbox">
					<p class="mid04_color mid04_color1"></p>
					<p class="mid04_color mid04_color2"></p>
					<p class="mid04_color mid04_color3"></p>
				</div>
				<div class="mid04_li_tit">
					스칸디 <span>HOT</span>
				</div>
			</li>
			<li class="mid04_li">
				<div class="mid04_video">
					<a href="">
					<div class="mid04_video_img">
						<img src="<?=G5_THEME_IMG_URL?>/video_img.png" class="video">
						<div class="mid04_video_bg">
							<div class="mid04_video_bg_icon"><img src="<?=G5_THEME_IMG_URL?>/video_icon.png"></div>
						</div>
					</div>
					</a>
				</div>
				<div class="mid04_colorbox">
					<p class="mid04_color mid04_color1"></p>
					<p class="mid04_color mid04_color2"></p>
					<p class="mid04_color mid04_color3"></p>
				</div>
				<div class="mid04_li_tit">
					스칸디 <span>HOT</span>
				</div>
			</li>
			<li class="mid04_li">
				<div class="mid04_video">
					<a href="">
					<div class="mid04_video_img">
						<img src="<?=G5_THEME_IMG_URL?>/video_img.png" class="video">
						<div class="mid04_video_bg">
							<div class="mid04_video_bg_icon"><img src="<?=G5_THEME_IMG_URL?>/video_icon.png"></div>
						</div>
					</div>
					</a>
				</div>
				<div class="mid04_colorbox">
					<p class="mid04_color mid04_color1"></p>
					<p class="mid04_color mid04_color2"></p>
					<p class="mid04_color mid04_color3"></p>
				</div>
				<div class="mid04_li_tit">
					스칸디 <span>HOT</span>
				</div>
			</li>

		</ul>
	</div>
</div-->


<?php
include_once(G5_THEME_MSHOP_PATH.'/shop.tail.php');
?>