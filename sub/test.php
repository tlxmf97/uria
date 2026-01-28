<?
	include_once("_common.php");
	include_once(G5_PATH."/_head.php");
?>
<script>
var tmp = new Array();
var tmp2 = new Array();
var tmpText = new Array();

l1 = 1;
l2 = 2;
l3 = 3;
l4 = 4;
l5 = 5;
l6 = 6;

tmp_cnt = 0;

$(function(){
	

	
	for(a=l1; a <= 45; a++){
		tmp[0] = a; 
		tmp[1] = l2; 
		tmp[2] = l3; 
		tmp[3] = l4; 
		tmp[4] = l5; 
		tmp[5] = l6; 
		
		fnChkAry(tmp, a);
		tmp = new Array();
		
		for(b=l2; b <= 45; b++){
			tmp[0] = l1; 
			tmp[1] = b; 
			tmp[2] = l3; 
			tmp[3] = l4; 
			tmp[4] = l5; 
			tmp[5] = l6; 

			fnChkAry(tmp, b);
			tmp = new Array();

			for(c=l3; c <= 45; c++){
				tmp[0] = l1; 
				tmp[1] = l2; 
				tmp[2] = c; 
				tmp[3] = l4; 
				tmp[4] = l5; 
				tmp[5] = l6; 

				fnChkAry(tmp, c);
				tmp = new Array();

				for(d=l4; d <= 45; d++){
					tmp[0] = l1; 
					tmp[1] = l2; 
					tmp[2] = l3; 
					tmp[3] = d; 
					tmp[4] = l5; 
					tmp[5] = l6; 

					fnChkAry(tmp, d);
					tmp = new Array();
				}
			}
		}

	}
	
	console.log(tmpText);
	
});

function fnChkAry(tmp, v){
	// 정렬 및 배열에 추가
	/*tmp.sort(function(z,x){
		return z-x;
	});*/
	tmpTextchk = "|"+tmp[0]+"|"+"|"+tmp[1]+"|"+"|"+tmp[2]+"|"+"|"+tmp[3]+"|"+"|"+tmp[4]+"|"+"|"+tmp[5]+"|";
	var final_data = [];
	$.each(tmp,function(i,tmp){
		if(final_data.indexOf(tmp) == -1 ) {
			final_data.push(tmp);
		};
	});

	if(final_data.length == 6){
		 if (tmpText.indexOf(tmpTextchk) !== -1) {         
			//중복
		 } else{
			tmpText[tmp_cnt] = tmpTextchk;
			//tmp2[tmp_cnt] = tmp;
			tmp_cnt++;
		 }
	}

	// 정렬 및 배열에 추가
}

</script>
<?
	include_once(G5_PATH."/_tail.php");
?>