




<script type="text/javascript">
var pagina = 1;
var filas = 10;
var filter = "";
let tWait;

function loadTable(){
	document.getElementById("ajaxTable_loading").style.display = "none";
    var data = JSON.parse(this.responseText);
    
    pagina = data.pagina;

	var tbl = document.getElementById("ajaxTable");
    var tbody = tbl.getElementsByTagName("tbody");
	var pag = document.getElementById("ajaxTable_pag");
	
	var max_sides = 3;
	var pags = Math.ceil(data.total / filas);
	var active =pagina;
	var num_pages = "";
	var tml="";
	var num=0;

	tbody[0].innerHTML="";

	for (var i = 0; i < data.filas; i++) {
	    var keys = [];
	    var tds = "";
	    for(var mKey in data.data[i]) tds = tds + "<td>"+data.data[i][mKey]+"</td>";
		tml = tml+'<tr>'+tds+'</tr>';
	}
	tbody[0].innerHTML=tml;
	
	num_pages=num_pages+(1==active?" &nbsp; <b>1</b>":'<div class="btn btn-sm" id="table_prev" onClick="prevTbl()">&lt;</div>'+" &nbsp; <a href='javascript:setPag(1);'>1</a>"+((parseInt(active)-(parseInt(max_sides)))>2 ? " &nbsp; ..." : ''));
	
	for (ix=0; ix < max_sides; ix++) { 
		num = (parseInt(active)-(parseInt(max_sides))+parseInt(ix));
		if(num>1) num_pages=num_pages+" &nbsp; <a href='javascript:setPag("+num+");'>"+num+"</a> ";
	}
	if(active>1 && active<pags) num_pages=num_pages+" &nbsp; <b>"+active+"</b> ";
	for (iy=(parseInt(active)+1); iy < (parseInt(active)+parseInt(max_sides)+1); iy++) { 
		num = iy;	
		if(num<pags) num_pages=num_pages+" &nbsp; <a href='javascript:setPag("+num+");'>"+num+"</a> ";
	}

	if(pags>1)num_pages=num_pages+(pags==active?" &nbsp; "+(num<pags-1 ? "..." : '')+" &nbsp; <b>"+pags+"</b> ":" &nbsp; "+(num<(pags-1) ? "... &nbsp; " : '')+"<a href='javascript:setPag("+pags+");'>"+pags+"</a> &nbsp; "+'<div class="btn btn-sm" id="table_next" onClick="nextTbl()">&gt;</div>');

	pag.innerHTML=num_pages;

}

	function nextTbl(){
	 
	 	var mReq = new XMLHttpRequest();
        mReq.addEventListener("load", loadTable);
        mReq.open("GET", "?ajax_table&tableid=ajaxTable&filas="+filas+"&filter="+filter+"&pagina="+parseInt(parseInt(pagina)+1));
        mReq.send();
	}

	function prevTbl(){
	 	var mReq = new XMLHttpRequest();
        mReq.addEventListener("load", loadTable);
		mReq.open("GET", "?ajax_table&tableid=ajaxTable&filas="+filas+"&filter="+filter+"&pagina="+parseInt(parseInt(pagina)-1));
        mReq.send();
	}

	function setPag(np){
	 	var mReq = new XMLHttpRequest();
        mReq.addEventListener("load", loadTable);
		mReq.open("GET", "?ajax_table&tableid=ajaxTable&filas="+filas+"&filter="+filter+"&pagina="+np);
        mReq.send();
	}
	function setFilas(mfilas){
		filas = mfilas;
		pagina=1;
		setFilter(filter);
	}
	function setFilter(mfilt){
		pagina = (filter != mfilt ? 1 : pagina);
		filter = mfilt;
		clearTimeout(tWait);
		tWait=setTimeout(function() {
			document.getElementById("ajaxTable_loading").style.display = "block";
			var mReq = new XMLHttpRequest();
	        mReq.addEventListener("load", loadTable);
			mReq.open("GET", "?ajax_table&tableid=ajaxTable&filas="+filas+"&filter="+filter+"&pagina="+pagina);
	        mReq.send();
		}, 350);


	}


	var mReq = new XMLHttpRequest();
        mReq.addEventListener("load", loadTable);
		mReq.open("GET", "?ajax_table&tableid=ajaxTable&filas="+filas+"&filter="+filter+"&pagina="+1);
        mReq.send();

</script>


<?php
/*
$max_sides = 3;
$pags = 15;
$active =3;

echo (1==$active?"<a href='#'>&lt;</a> &nbsp; <b>1</b>":"<a href='#'>&lt;</a> &nbsp; <a href='#'>1</a>".(($active-$max_sides+1)>1 ? " &nbsp; ..." : ''));
$num=0;
for ($i=0; $i < $max_sides; $i++) { 
	$num = ($active-$max_sides+$i);
	if($num>1) echo " &nbsp; <a href='#'>".$num."</a> ";
}

if($active>1 && $active<$pags) echo " &nbsp; <b>$active</b> ";

for ($i=$active+1; $i < $active+$max_sides+1; $i++) { 
	$num = $i;	
	if($num<$pags) echo " &nbsp; <a href='#'>".$num."</a> ";
}

echo ($pags==$active?" &nbsp; ".($num<$pags-1 ? "..." : '')." &nbsp; <b>$pags</b> <a href='#'>&gt;</a>":" &nbsp; ".($num<$pags-1 ? "... &nbsp; " : '')."<a href='#'>$pags</a> &nbsp; <a href='#'>&gt;</a>");
*/
?>