<?
	include_once("_common.php");
	include_once(G5_PATH."/head.sub.php");

	
?>
<script src="<?=G5_JS_URL?>/jquery-1.12.4.min.js"></script>
<script>
function fnSetBoard(txt){
	$("#greenboard").append("<p>"+txt+"</p>");
}
</script>

<style>
body {padding:0;margin:0;}
.process_board {width:100%;padding:20px;}
.process_tit {font-size:27px;margin-bottom:10px}
.process_board .greenboard {background:#0C371F;border-radius:5px;padding:20px;height:50vh;overflow-y:auto;}
.process_board .greenboard p {color:#FFF766}
</style>
<div class="process_board">
	<h1 class="process_tit">LT Process v0.01</h1>
	<div class="greenboard" id="greenboard">
		<p>Ready!</p>
	</div>
	<button type="button" onClick="fnBtn('01');">매일 번호발송 수동 시작</button>
</div>

<script>
// 분 세팅
var bun = 1440; // 24시간마다 실행
function fnBtn(type){
	// 자동번호발송 프로그램 실행
	fnSetBoard(type+" Process Start ...");
	$("#frame"+type).attr("src","<?=G5_URL?>/auto/auto.php");
}

$(function(){
	fnBtn("01");
	setInterval(function(){
		fnBtn("01");	
	},60000*bun);
	
});


</script>


<iframe id="frame01" src="" style="width:100%;height:30px"></iframe>
