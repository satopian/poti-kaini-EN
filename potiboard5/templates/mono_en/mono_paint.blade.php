<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
	<style>
		div#appstage,
		div#chickenpaint-parent {
			letter-spacing: initial;
			word-break: initial;
			overflow-wrap: initial;
		}

		.input_disp_none {
			display: none;
		}
	</style>
	@if(!$chickenpaint)
	{{-- 動的PaletteのColorPicker --}}
	<style>
		input.gradationColorInputText {
			width: 65px;
		}

		input.gradationColorInputColorPicker {
			border: 0;
			width: 30px;
			height: 19px;
			padding: 0;
			background-color: transparent;
			cursor: pointer;
			vertical-align: middle;
		}
	</style>

	@include('parts.style-switcher')
	{{-- アプレットの幅がmax-widthを超える時はmax-widthにアプレット+パレットの幅を設定する --}}

	@isset($w)
	@if(($w+192)>1350)
	<style>
		header,
		main>section>.thread,
		main>div#catalog,
		footer>div,
		footer>div.copy {
			margin: 0 auto;
			display: block;
			max-width: calc({{$w}}px + 192px);
		}
	</style>
	@endif
	@endisset

	@endif

	@if($continue_mode)
	<style>
		/* index.cssを更新しない人がいるかもしれないためインラインでも記述 */
		#span_cont_paint_same_thread {
			display: none;
		}
	</style>
	@endif
	@if($useneo)
	<link rel="stylesheet" href="./lib/pickr/themes/monolith.min.css?{{$parameter_day}}&{{$ver}}" />
	<script src="./lib/pickr/pickr.min.js?{{$parameter_day}}&{{$ver}}"></script>
	<link rel="stylesheet" href="neo.css?{{$parameter_day}}&{{$ver}}">
	<script src="neo.js?{{$parameter_day}}&{{$ver}}"></script>
	<script nonce="{{$csp_nonce}}">
		Neo.handleExit=()=>{
			@if($rep)
			// 画像差し換えに必要なフォームデータをセット
			const formData = new FormData();
			formData.append("mode", "picrep"); 
			formData.append("no", "{{$no}}"); 
			formData.append("pwd", "{{$pwd}}"); 
			formData.append("repcode", "{{$repcode}}");

			// 画像差し換え

			fetch("{{$self}}", {
				method: 'POST',
				mode: 'same-origin',
				headers: {
					'X-Requested-With': 'PaintBBS'
					,
				},
			body: formData
			})
			.then(response => {
		// console.log("response",response);
				if (response.ok) {

					if (response.redirected) {
						return window.location.href = response.url;
						}
					response.text().then((text) => {
						//console.log(text);
						if (text.startsWith("error\n")) {
								console.log(text);
								return window.location.href = "?mode=piccom&stime={{$stime}}";
						}
					})
				}
			})
			.catch(error => {
				console.error('There was a problem with the fetch operation:', error);
				return window.location.href = "?mode=piccom&stime={{$stime}}";
			});
			@else
			return window.location.href = "?mode=piccom&stime={{$stime}}";
			@endif
			}
	</script>
	<style>
		select:focus {
			outline: none;
		}

		.pickr {
			display: inline-block;
			margin-top: 2px;
		}

		.pickr .pcr-button {
			border: 1px solid #676669;
			width: 48px;
			height: 18px;
			vertical-align: middle;
		}

		.pickr button:focus {
			box-shadow: none;
		}

		/* セットした色を即座に反映 */
		.pickr .pcr-button::after {
			transition: none;
		}

		/* 色相スライダの操作でリロードのジェスチャになるのを防止 */
		.pcr-app.visible {
			touch-action: none;
		}

		/* grab */
		.pcr-app .pcr-selection .pcr-color-palette,
		.pcr-app .pcr-selection .pcr-color-chooser,
		.pcr-app .pcr-selection .pcr-color-opacity {
			cursor: default;
		}

		/* grabbing（ドラッグ中） */
		.pcr-app .pcr-selection .pcr-color-palette:active,
		.pcr-app .pcr-selection .pcr-color-chooser:active,
		.pcr-app .pcr-selection .pcr-color-opacity:active {
			cursor: default;
		}
	</style>
	@endif
	@if($paint_mode)
	@if(!$chickenpaint)
	<script src="{{$skindir}}js/visibility-change-title-rewrite.js?{{$ver}}"></script>
	<script nonce="{{$csp_nonce}}">
		//Firefoxのメニューバーが開閉するのため、Altキーのデフォルトの処理をキャンセル
				document.addEventListener('keyup', function(e) {//しぃペインター NEO共通
					// e.key を利用して特定のキーのアップイベントを検知する
					if (e.key.toLowerCase() === 'alt') {
						e.preventDefault(); // Alt キーのデフォルトの動作をキャンセル
					}
				});
				document.addEventListener('DOMContentLoaded',()=>{
					document.addEventListener('dblclick', (e)=>{ e.preventDefault()}, { passive: false });
					document.querySelector('.pickr')?.addEventListener('contextmenu', (e)=>{ e.preventDefault()}, { passive: false });	
				});
	</script>
	@endif
	@endif
	@if($pch_mode and $type_neo)
	<link rel="stylesheet" href="neo.css?{{$parameter_day}}&{{$ver}}">
	<script src="neo.js?{{$parameter_day}}&{{$ver}}"></script>
	@endif
	@if($chickenpaint)
	<style>
		:not(input),
		div#chickenpaint-parent :not(input) {
			-moz-user-select: none;
			-webkit-user-select: none;
			-ms-user-select: none;
			user-select: none;
		}
	</style>
	<script nonce="{{$csp_nonce}}">
		document.addEventListener('DOMContentLoaded',function(){
				document.addEventListener('dblclick', function (e){ e.preventDefault()}, { passive: false });
				const chicken=document.querySelector('#chickenpaint-parent');
				chicken.addEventListener('contextmenu', function(e){
					e.preventDefault();
					e.stopPropagation();
				}, { passive: false });
			});
	</script>


	<script src="chickenpaint/js/chickenpaint.min.js?{{$parameter_day}}&{{$ver}}"></script>
	<link rel="stylesheet" href="chickenpaint/css/chickenpaint.css?{{$parameter_day}}&{{$ver}}">

	@else
	@if(($paint_mode and !$useneo) or ($pch_mode and !$type_neo))
	<!-- Javaが使えるかどうか判定 -->
	<script nonce="{{$csp_nonce}}">
		document.addEventListener("DOMContentLoaded", function() {
			var jEnabled = navigator.javaEnabled();
			if(!jEnabled){
				var sN = document.createElement("script");
				sN.src = "{{$cheerpj_url}}";
				sN.integrity="{{$cheerpj_hash}}";
				sN.crossOrigin="anonymous";
				var s0 = document.getElementsByTagName("script")[0];
				s0.parentNode.insertBefore(sN, s0);
				sN.addEventListener("load", function(){ cheerpjInit({!!htmlspecialchars($cheerpj_preload,ENT_NOQUOTES)!!}); }, false);
			}
		});
	</script>
	@endif
	@endif
	@if($paint_mode)
	<style>
		body {
			overscroll-behavior-x: none !important;
		}
	</style>
	@endif

	<title>{{$title}}</title>
	<style id="for_mobile"></style>

</head>

<body id="paintmode">


	@if(!$chickenpaint)
	<header id="paintHeader">
		<h1><a href="{{$self2}}">{{$title}}</a></h1>
		<hr>
		<div>
			<p class="menu">
				@if($continue_mode||$pch_mode)
				<a href="{{$self}}?res={{$oyano}}#{{$no}}">[Back]</a>
				@else
				<a href="{{$self2}}">[Back]</a>
				@endif
			</p>
		</div>
		<hr>
		@if($paint_mode)
		<h2 class="oekaki">PAINT MODE</h2>
		@endif
		@if($continue_mode)
		<h2 class="oekaki">CONTINUE MODE</h2>
		@endif
	</header>
	@endif

	<main>
		@if($paint_mode)

		@if($chickenpaint)

		<div id="chickenpaint-parent"></div>
		<p></p>

		<script nonce="{{$csp_nonce}}">
			document.addEventListener("DOMContentLoaded", function() {
				new ChickenPaint({
					uiElem: document.getElementById("chickenpaint-parent"),
					canvasWidth: {{$picw}},
				canvasHeight: {{$pich}},
			
				@if($imgfile) loadImageUrl: "{{$imgfile}}",@endif
				@if($img_chi) loadChibiFileUrl: "{{$img_chi}}",@endif
				@if($img_aco ?? '') loadSwatchesUrl: "{{$img_aco}}",@endif
				saveUrl: "?mode=saveimage&tool=chi&usercode={!!$usercode!!}",
				postUrl: "?mode={!!$mode!!}&stime={{$stime}}",
				exitUrl: "?mode={!!$mode!!}&stime={{$stime}}",
			
					allowDownload: true,
					resourcesRoot: "chickenpaint/",
					disableBootstrapAPI: true,
					fullScreenMode: "force",
					post_max_size: {{$max_pch}}
				});
			});
			window.handleExit=()=>{
			@if($rep)
			// 画像差し換えに必要なフォームデータをセット
			const formData = new FormData();
			formData.append("mode", "picrep"); 
			formData.append("no", "{{$no}}"); 
			formData.append("pwd", "{{$pwd}}"); 
			formData.append("repcode", "{{$repcode}}");

			// 画像差し換え

			fetch("{{$self}}", {
				method: 'POST',
				mode: 'same-origin',
				headers: {
					'X-Requested-With': 'chickenpaint'
					,
				},
			body: formData
			})
			.then(response => {
			// console.log("response",response);
				if (response.ok) {

					if (response.redirected) {
						return window.location.href = response.url;
						}
					response.text().then((text) => {
						//console.log(text);
						if (text.startsWith("error\n")) {
								console.log(text);
								return window.location.href = "?mode=piccom&stime={{$stime}}";
						}
					})
				}
			})
			.catch(error => {
				console.error('There was a problem with the fetch operation:', error);
				return window.location.href = "?mode=piccom&stime={{$stime}}";
			});
			@else
			return window.location.href = "?mode=piccom&stime={{$stime}}";
			@endif
			}
		</script>
		@else
		{{-- ========== PAINT MODE(お絵かきモード) start ========== --}}
		<!--動的パレットスクリプト ここから-->
		<script nonce="{{$csp_nonce}}">
			"use strict";
				//	BBS Note 動的パレット＆マトリクス 2003/06/22
				//	(C) のらネコ WonderCatStudio http://wondercatstudio.com/
				var DynamicColor=1,Palettes=[];
				// パレット配列作成
				@if($palettes) 
				{!!htmlspecialchars($palettes,ENT_NOQUOTES)!!}
				@endif
function setPalette(){var a=document.forms.namedItem("Palette");if(a&&(a=a.elements.namedItem("select"),a instanceof HTMLSelectElement)){document.paintbbs.setColors(Palettes[a.selectedIndex]);a=document.forms.namedItem("grad");var b=a?.elements.namedItem("view");a&&b instanceof HTMLInputElement&&b.checked&&GetPalette()}}async function PaletteSave(){Palettes[0]=String(await document.paintbbs.getColors())}var cutomP=0;
async function PaletteNew(){var a=String(await document.paintbbs.getColors()),b=document.forms.namedItem("Palette");b&&(b=b.elements.namedItem("select"),b instanceof HTMLSelectElement&&(Palettes[b.length]=a,cutomP++,a=prompt("Palette name","Palette "+cutomP),a==null||a==""?cutomP--:(b.options[b.length]=new Option(a),30>b.length&&(b.size=b.length),PaletteListSetColor())))}
async function PaletteRenew(){var a=document,b=document.forms.namedItem("Palette");b&&(b=b.elements.namedItem("select"),b instanceof HTMLSelectElement&&(Palettes[Number(b.selectedIndex)]=String(await a.paintbbs.getColors()),PaletteListSetColor()))}
function PaletteDel(){var a=Palettes.length,b=document.forms.namedItem("Palette");if(b&&(b=b.elements.namedItem("select"),b instanceof HTMLSelectElement)){var c=b.selectedIndex;if(c!=-1&&confirm("Are you sure you want to delete ["+b.options[c].text+"]?")){for(b.remove(c);a>c;)Palettes[c]=Palettes[c+1],c++;30>b.length&&(b.size=b.length)}}}
async function P_Effect(a){a=parseInt(a);var b,c=1;a==255&&(c=-1);var e=document.paintbbs,d=String(await e.getColors()).split("\n"),f=d.length,h="";for(b=0;f>b;b++){let g=a+parseInt("0x"+d[b].substring(1,3))*c,k=a+parseInt("0x"+d[b].substring(3,5))*c,l=a+parseInt("0x"+d[b].substring(5,7))*c;g>255?g=255:0>g&&(g=0);k>255?k=255:0>k&&(k=0);l>255?l=255:0>l&&(l=0);h+="#"+Hex(g)+Hex(k)+Hex(l)+"\n"}e.setColors(h);PaletteListSetColor()}
async function PaletteMatrixGet(){var a=Palettes.length,b=document.forms.namedItem("Palette");if(b){var c=b.elements.namedItem("select");if(c instanceof HTMLSelectElement){var e=b.elements.namedItem("m_m");e=e instanceof HTMLSelectElement?e.selectedIndex:null;if((b=b.elements.namedItem("setr"))&&b instanceof HTMLTextAreaElement){switch(e){default:b.value="";let d=e=0;for(;a>e;)c.options[e]!=null&&(b.value=b.value+"\n!"+c.options[e].text+"\n"+Palettes[e],d++),e++;alert("Palettes: "+d+"\nGot the palette matrix.");
break;case 1:b.value="!Palette\n"+String(await document.paintbbs.getColors()),alert("Retrieved the current palette.")}b.value=b.value.trim()+"\n!Matrix"}}}}
function PalleteMatrixSet(){var a=document.forms.namedItem("Palette");if(a){var b=a.elements.namedItem("m_m");b=b instanceof HTMLSelectElement?b.selectedIndex:null;a=a.elements.namedItem("select");if(a instanceof HTMLSelectElement){switch(b){default:b=confirm("Set the palette matrix.\nAll current palette information will be lost. Are you sure you want to proceed?");break;case 1:b=confirm("Set the palette matrix.\nAre you sure you want to replace the current palette?");break;case 2:b=confirm("Set the palette matrix.\nAre you sure you want to add this to the current palette?")}b&&
(PaletteSet(),a.size=a.length<30?a.length:30,DynamicColor&&PaletteListSetColor())}}}
function PalleteMatrixHelp(){alert("\u2605 PALETTE MATRIX\nThe Palette Matrix allows you to export and import palette settings as text.\n\n\u25a1 How to export\n1) Click the [Get] button.\n2) Copy the generated text from the area below.\n3) You can save it to a file or use it immediately.\n\n\u25a1 How to import\n1) Paste the palette text into the area below.\n2) Click the [Set] button to apply the settings.\n\nNote: Ensure no extra information is included, or the palette will not load correctly.")}
function PaletteSet(){var a=document.forms.namedItem("Palette");if(a){var b=a.elements.namedItem("setr");b=b instanceof HTMLTextAreaElement?b.value:null;var c=a.elements.namedItem("select");if(c instanceof HTMLSelectElement){a=a.elements.namedItem("m_m");var e=a instanceof HTMLSelectElement?a.selectedIndex:null;a=b?.length;if(!b||!a||a<1)alert("There is no matrix information.");else{var d;switch(e){default:for(d=c.length;d>0;)d--,c.remove(d);case 2:e=c.options.length;d=b.indexOf("!",0)+1;if(d==0)return;
for(;d<a;){var f=b.indexOf("\n#",d);if(f==-1)return;let g=b.substring(d,f+1);d=b.indexOf("!",f);if(d==-1)return;var h=b.substring(f+1,d+-1);g!="Palette"?(e>=0&&(c.options[e]=new Option(g)),Palettes[e]=h,e++):document.paintbbs.setColors(h);d+=1}break;case 1:d=b.indexOf("!",0)+1;if(d==0)return;f=b.indexOf("\n#",d);d=b.indexOf("!",f);f>=0&&(h=b.substring(f+1,d-1));document.paintbbs.setColors(h)}PaletteListSetColor()}}}}
function PaletteListSetColor(){var a=document.forms.namedItem("Palette");if(a){var b=a.elements.namedItem("select");if(b instanceof HTMLSelectElement)for(a=1;b.options.length>a;a++){let c=Palettes[a].split("\n");b.options[a].style.background=c[4];b.options[a].style.color=GetBright(c[4])}}}function GetBright(a){var b=parseInt("0x"+a.substring(1,3)),c=parseInt("0x"+a.substring(3,5));a=parseInt("0x"+a.substring(5,7));return 128>(b>=c?b>=a?b:a:c>=a?c:a)?"#FFFFFF":"#000000"}
function Chenge_(){var a=document.forms.namedItem("grad");if(a){var b=a.elements.namedItem("pst");a=a.elements.namedItem("ped");a=a instanceof HTMLInputElement?a.value:null;isNaN(parseInt("0x"+(b instanceof HTMLInputElement?b.value:null)))||isNaN(parseInt("0x"+a))}}
function colorPickerChange(){var a=document.forms.namedItem("grad");if(a){var b=a.elements.namedItem("colorPickerPst"),c=b instanceof HTMLInputElement?b.value.slice(1).toLocaleUpperCase():null,e=a.elements.namedItem("pst");b=a.elements.namedItem("ped");c&&e instanceof HTMLInputElement&&(e.value=c);a=a.elements.namedItem("colorPickerPed");(a=a instanceof HTMLInputElement?a.value.slice(1).toLocaleUpperCase():null)&&b instanceof HTMLInputElement&&(b.value=a)}}
function ChengeGrad(){var a=document.forms.namedItem("grad");if(a){var b=a.elements.namedItem("pst");b=b instanceof HTMLInputElement?b.value:null;a=a.elements.namedItem("ped");var c=a instanceof HTMLInputElement?a.value:null;if(b!==null&&c!==null){Chenge_();var e=parseInt("0x"+b.substring(0,2)),d=parseInt("0x"+b.substring(2,4)),f=parseInt("0x"+b.substring(4,6));b=Math.trunc((e-parseInt("0x"+c.substring(0,2)))/15);a=Math.trunc((d-parseInt("0x"+c.substring(2,4)))/15);c=Math.trunc((f-parseInt("0x"+c.substring(4,
6)))/15);isNaN(b)&&(b=1);isNaN(a)&&(a=1);isNaN(c)&&(c=1);var h="",g;for(g=0;14>g;g++,e-=b,d-=a,f-=c){if(e>255||0>e)b*=-1,e-=b;if(d>255||0>d)a*=-1,d-=a;if(f>255||0>f)c*=-1,d-=c;h+="#"+Hex(e)+Hex(d)+Hex(f)+"\n"}document.paintbbs.setColors(h)}}}function Hex(a){a=Math.trunc(a);0>a&&(a*=-1);for(var b="",c;a>16;)c=a,a>16&&(a=Math.trunc(a/16),c-=a*16),c=Hex_(c),b=c+b;c=Hex_(a);for(b=c+b;2>b.length;)b="0"+b;return b}
function Hex_(a){isNaN(Number(a))?a="":a==10?a="A":a==11?a="B":a==12?a="C":a==13?a="D":a==14?a="E":a==15&&(a="F");return a}
async function GetPalette(){var a=String(await document.paintbbs.getColors());if(a!="null"&&a!=""){a=a.split("\n");var b=document.forms.namedItem("grad");if(b){var c=b.elements.namedItem("p_st");c=c instanceof HTMLSelectElement?c.selectedIndex:null;var e=b.elements.namedItem("p_ed");e=e instanceof HTMLSelectElement?e.selectedIndex:null;if(c!==null&&e!==null){var d=b.elements.namedItem("pst"),f=b.elements.namedItem("ped");d instanceof HTMLInputElement&&(d.value=a[c].substring(1,7));f instanceof HTMLInputElement&&
(f.value=a[e].substring(1,7));d=b.elements.namedItem("colorPickerPst");b=b.elements.namedItem("colorPickerPed");d instanceof HTMLInputElement&&b instanceof HTMLInputElement&&(d.value=a[c].substring(0,7),b.value=a[e].substring(0,7));GradSelC();PaletteListSetColor()}}}}
async function GradSelC(){var a=String(await document.paintbbs.getColors());if(a!="null"&&a!=""){a=a.split("\n");var b=document.forms.namedItem("grad");if(b){var c,e=a.length,d="";for(c=0;e>c;c++){var f=255+parseInt("0x"+a[c].substring(1,3))*-1;let h=255+parseInt("0x"+a[c].substring(3,5))*-1,g=255+parseInt("0x"+a[c].substring(5,7))*-1;f>255?f=255:0>f&&(f=0);h>255?h=255:0>h&&(h=0);g>255?g=255:0>g&&(g=0);d+="#"+Hex(f)+Hex(h)+Hex(g)+"\n"}d=d.split("\n");f=b.elements.namedItem("p_st");b=b.elements.namedItem("p_ed");
if(f instanceof HTMLSelectElement&&b instanceof HTMLSelectElement)for(c=0;e>c;c++)f.options[c].style.background=a[c],f.options[c].style.color=d[c],b.options[c].style.background=a[c],b.options[c].style.color=d[c]}}}function showHideLayer(){}document.addEventListener("DOMContentLoaded",()=>{typeof GradSelC==="function"&&document.paintbbs?.getColors&&GradSelC()});
		</script>
		<!--動的パレットスクリプト ここまで-->
		<noscript>
			<p>JavaScript isn't working</p>
		</noscript>

		<div id="appstage">
			<div class="app" style="width:{{$w}}px; height:auto">
				@if($useneo)
				<div class="neo-applet-paintbbs" data-width="{{$w}}" data-height="{{$h}}"></div>
				<script nonce="{{$csp_nonce}}">
					Neo.params ={
	paintbbs:{
	neo_max_pch:{{$max_pch}},
	neo_send_with_formdata:true,
	neo_validate_exact_ok_text_in_response:true,
	neo_confirm_layer_info_notsaved:true,
	neo_confirm_unload:true,
	neo_show_right_button:true,
	neo_animation_skip:true,
	neo_disable_grid_touch_move:true,
	neo_enable_zoom_out:true,
	neo_disable_turn_original_glitch:true,
	neo_color_picker_id:"neo-colorPicker",
	send_header_count:true,
	send_header_timer:true,
	image_width:{{$picw}},
	image_height:{{$pich}},
	thumbnail_width:"100%",
	thumbnail_height:"100%",
	url_save:"{{$self}}?mode=saveimage&tool=neo",
	@if($pchfile)
		pch_file:"{{$pchfile}}",
	@endif
	@if($imgfile)
		image_canvas:"{{$imgfile}}",
	@endif
	@if($rep)
		url_exit: "{{$self}}?res={{$oyano}}&resid={{$no}}",
	@else
		url_exit:"{{$self}}?mode=piccom&stime={{$stime}}",
	@endif
	@if($anime)
		thumbnail_type:"animation",
	@endif
	send_header:"usercode={{$usercode}}&tool={{$tool}}&rep={{$rep}}&no={{$no}}",
	}
}
				</script>
				@endif

				@if(!$useneo)
				@if($paintbbs)

				<applet code="pbbs.PaintBBS.class" archive="./PaintBBS.jar" name="paintbbs" width="{{$w}}" height="{{$h}}"
					mayscript>
					@endif
					<!--しぃペインター個別設定-->
					@if($normal)
					<applet code="c.ShiPainter.class" archive="spainter_all.jar" name="paintbbs" WIDTH="{{$w}}" HEIGHT="{{$h}}"
						mayscript>
						<param name=dir_resource value="./">
						<param name="tt.zip" value="tt_def.zip">
						<param name="res.zip" value="res.zip">
						{{-- しぃペインターv1.05_9以前を使うなら res_normal.zip に変更 --}}
						<param name=tools value="normal">
						<param name=layer_count value="{{$layer_count}}">
						@if($quality)
						<param name=quality value="{{$quality}}">
						@endif
						@endif
						<!--しぃペインターPro個別設定-->
						@if($pro)
						<applet code="c.ShiPainter.class" archive="spainter_all.jar" name="paintbbs" width="{{$w}}" height="{{$h}}"
							mayscript>
							<param name=dir_resource value="./">
							<param name="tt.zip" value="tt_def.zip">
							<param name="res.zip" value="res.zip">
							<!--(しぃペインターv1.05_9以前を使うなら res_pro.	zip に変更)-->
							<param name=tools value="pro">
							<param name=layer_count value="{{$layer_count}}">
							@if($quality)
							<param name=quality value="{{$quality}}">
							@endif
							@endif
							<!--共通設定(変更不可)-->
							<param name="send_header_count" value="true">
							<param name="send_header_timer" value="true">
							<param name="image_width" value="{{$picw}}">
							<param name="image_height" value="{{$pich}}">
							<param name="image_jpeg" value="{{$image_jpeg}}">
							<param name="image_size" value="{{$image_size}}">
							<param name="compress_level" value="{{$compress_level}}">
							<param name="undo" value="{{$undo}}">
							<param name="undo_in_mg" value="{{$undo_in_mg}}">
							<param name="poo" value="false">
							<param name="send_advance" value="true">
							<param name="tool_advance" value="true">
							<param name="thumbnail_width" value="100%">
							<param name="thumbnail_height" value="100%">

							{{-- しぃペインター --}}
							<param name="url_save" value="{{$self}}?mode=picpost">
							<param name="send_header"
								value="usercode={{$usercode}}&amp;tool={{$tool}}&amp;rep={{$rep}}&amp;no={{$no}}&amp;pwd={{$pwd}}">
							@if($rep)
							<param name="url_exit" value="{{$self}}?res={{$oyano}}&amp;resid={{$no}}">
							@else
							<param name="url_exit" value="{{$self}}?mode=piccom&amp;stime={{$stime}}">

							@endif
							@if($anime)
							<param name="thumbnail_type" value="animation">
							@endif
							@if($pchfile)
							<param name="pch_file" value="{{$pchfile}}">
							@endif
							@if($imgfile)
							<param name="image_canvas" value="{{$imgfile}}">
							@endif
						</applet>
						@endif
			</div>
			<div class="palette_wrap">
				<div class="palette">
					<form name="Palette">
						<fieldset id="neo-appletfitWrap">
							<legend>FIT</legend>
							<button class="button" type="button" id="neo-appletfit">App Fit</button>
						</fieldset>
						@if($useneo)
						<fieldset id="neo-tool-side">
							<legend>TOOL</legend>
							<input class="button" type="button" value="[L]" data-value="true">
							<input class="button" type="button" value="[R]" data-value="false">
						</fieldset>
						<fieldset>
							<legend>STABILIZER</legend>
							<select id="stabilize-level">
								<option value="0">0</option>
								<option value="1" selected>1</option>
								<option value="2">2</option>
								<option value="3">3</option>
								<option value="4">4</option>
								<option value="5">5</option>
							</select>
						</fieldset>
						@endif
						<fieldset>
							<legend>PALETTE</legend>
							<select class="form palette_select" name="select" size="{{$palsize}}" data-dn-palette-change="setPalette">
								<option>saved palette</option>
								@if($dynp)
								@foreach ($dynp as $p)
								<option>{{$p}}</option>
								@endforeach
								@endif
							</select><br>
							<input class="button" type="button" value="Save" data-dn-palette-click="PaletteSave"><br>
							<input class="button" type="button" value="New" data-dn-palette-click="PaletteNew">
							<input class="button" type="button" value="Renew" data-dn-palette-click="PaletteRenew">
							<input class="button" type="button" value="Del" data-dn-palette-click="PaletteDel"><br>
							<input class="button" type="button" value="Bright" data-dn-palette-click="P_Effect" data-dn-palette-arg="10">
							<input class="button" type="button" value="Dark" data-dn-palette-click="P_Effect" data-dn-palette-arg="-10">
							<input class="button" type="button" value="Invert" data-dn-palette-click="P_Effect" data-dn-palette-arg="255">
							<br>
							@if($useneo)
							<div id="pickr-container"></div>
							<script nonce="{{$csp_nonce}}">
								// Pickrの初期化
const pickr = Pickr.create({
    el: "#pickr-container",
    theme: 'monolith', // or 'monolith', or 'nano'
    comparison: false,
    position: 'top-start',
    components: {
        preview: true,
        opacity: false,
        hue: true,
        interaction: { input: true, save: false	 }
    }
});

let isUpdatingFromNeo = false;
// Pickrの change イベントを監視
pickr.on('change', (color, instance) => {
	 if (isUpdatingFromNeo) return;
    //Pickrから色を取得
    const hex = color.toHEXA().toString();
 Neo.setColor(hex);
});

document.addEventListener("neo:colorchange", (e) => {
    isUpdatingFromNeo = true;
    const currentH = pickr._color.h; // 現在のhueを保存
    pickr.setColor(e.detail.hex);
    if (pickr._color.v === 0 || pickr._color.s === 0) {
        pickr._color.h = currentH; // hueを復元
        pickr._components.hue.update(currentH / 360); // 色相スライダーを更新
    }
    isUpdatingFromNeo = false;
});
document.addEventListener("neo:fullscreenchange", (e) => {
	const pickr = document.querySelector(".pickr");
	if(pickr){
		if (e.detail.fullscreen) {
			pickr.style.position = 'fixed';
			pickr.style.top = '6px';
			pickr.style.right = '12px';
			pickr.style.zIndex = '99999';
		}else{
			pickr.style.position = '';
			pickr.style.top = '';
			pickr.style.right = '';
			pickr.style.zIndex = '';	
		}
	}
});
							</script>
						@endif
					</fieldset>
						<fieldset>
							<legend>MATRIX</legend>
							<select class="form" name="m_m">
								<option value="0">Overall</option>
								<option value="1">Current</option>
								<option value="2">Add</option>
							</select>
							<input type="button" class="button" name="m_g" value="Get" data-dn-palette-click="PaletteMatrixGet">
							<input type="button" class="button" name="m_h" value="Set" data-dn-palette-click="PalleteMatrixSet">
							<input type="button" class="button" name="1" value=" ? " data-dn-palette-click="PalleteMatrixHelp"><br>
							<textarea class="form" name="setr" rows="1" cols="13" data-dn-palette-mouseover="selectText"></textarea>
						</fieldset>
					</form>
					<form name="grad">
						<fieldset>
							<legend>GRADATION</legend>
							<input type="checkbox" name="view">
							<input type="button" class="button" value=" Ok " data-dn-palette-click="ChengeGrad"><br>
							<select class="form" name="p_st" data-dn-palette-change="GetPalette">
								<option>1</option>
								<option>2</option>
								<option>3</option>
								<option>4</option>
								<option>5</option>
								<option>6</option>
								<option>7</option>
								<option>8</option>
								<option>9</option>
								<option>10</option>
								<option>11</option>
								<option>12</option>
								<option>13</option>
								<option>14</option>
							</select>
							<input class="form gradationColorInputText" type="text" name="pst" size="8">
							<input class="gradationColorInputColorPicker" type="color" name="colorPickerPst"
								data-dn-palette-change="colorPickerChange" value="#ffffff"><br>
							<select class="form" name="p_ed" data-dn-palette-change="GetPalette">
								<option>1</option>
								<option>2</option>
								<option>3</option>
								<option>4</option>
								<option>5</option>
								<option>6</option>
								<option>7</option>
								<option>8</option>
								<option>9</option>
								<option>10</option>
								<option>11</option>
								<option selected>12</option>
								<option>13</option>
								<option>14</option>
							</select>
							<input class="form gradationColorInputText" type="text" name="ped" size="8">
							<input class="gradationColorInputColorPicker" type="color" name="colorPickerPed"
								data-dn-palette-change="colorPickerChange" value="#ffffff">
							<div id="psft"></div>
							<script nonce="{{$csp_nonce}}">
								if(DynamicColor) PaletteListSetColor();
							</script>
						</fieldset>
						<p class="c">DynamicPalette &copy;NoraNeko</p>
					</form>
				</div>
			</div>
		</div>
		@if($paint_mode)
		<section>
			<div class="thread">
				<hr>
				<div class="timeid">
					<form class="watch" action="index.html" name="watch">
						<p>
							PaintTime :
							<input type="text" size="24" name="count" readonly>
						</p>
						<script nonce="{{$csp_nonce}}">
							"use strict";
						document.addEventListener('DOMContentLoaded',()=>{
							let s,m,h,d;
							let timerID = 10;
								const stime = Date.now();
								function SetTimeCount() {
									const now = Date.now();
									 s = Math.floor((now - stime)/1000);
								let	disp = '';
									if(s >= 86400){
										d = Math.floor(s/86400);
										disp += d+"day ";
										s -= d*86400;
									}
									if(s >= 3600){
										h = Math.floor(s/3600);
										disp += h+"hr ";
										s -= h*3600;
									}
									if(s >= 60){
										m = Math.floor(s/60);
										disp += m+"min ";
										s -= m*60;
									}
									document.watch.count.value = disp+s+"sec";
									clearTimeout(timerID);
									timerID = setTimeout(function(){ SetTimeCount(); }, 250);
								};
							SetTimeCount();
					});
						</script>
					</form>
					<hr>
				</div>
			</div>
		</section>
		@endif
		<section>
			<div class="thread siihelp">
				<p>
					If you make a mistake and change the page or close the window, calm down and reopen the edit page with the
					same canvas width. Most of it is usually still there.
				</p>
				<h2>Basic function (At a minimum, the function you need to remember)</h2>
				<h3>Basic</h3>
				<p>
					In PaintBBS, right-click, [Ctrl + click], and [Alt + click] have the same behavior.<br>
					Basically, the operation is completed with a single click or Right-click. (Except when using Bezier or copy)
				</p>
				<h3>toolbar</h3>
				<p>
					Most buttons on the toolbar can be clicked multiple times to switch between functions.<br>
					Right-click to reverse the order of function switching.
					Use right-click to set palette colors, mask colors, and the current state of the pen tool.<br>
					You can also right-click to switch the show / hide of the layer.<br>
					Left-click to get the color and state of the palette saved in the pen save tool.
				</p>
				<h3>Canvas part</h3>
				<p>
					Right-click to pick up the color.<br>
				</p>
				<h2>Special function (Function that is not essential but useful to remember)</h2>
				<h3>toolbar</h3>
				<p>
					As you move away from the bar while dragging, the bar's values change slowly, allowing you to make subtle
					changes.
					Shift + click the palette to return the colors to their default state.
				</p>
				<h3>Keyboard shortcuts</h3>
				<ul>
					<li>Eraser with [E], Pencil with [B].</li>
					<li>Zoom in with [+], Zoom out with [-].</li>
					<li>Undo with [Ctrl + Z] or [Ctrl + U], redo with [Ctrl + Alt + Z] or [Ctrl + Y].</li>
					<li>Copy and Bezier operations can be reset with [Esc]. (Same for right-clicking)</li>
					<li>Free scrolling by dragging the canvas while holding down the [Space] key.</li>
					<li>Change the line width by [left-bracket], [right-bracket], or [Ctrl + Alt + drag].</li>
				</ul>
				<h3>Special usage of copy tool</h3>
				<p>
					Use the Copy or Merge Layers functions to move content between layers. <br> Select a rectangle on the
					original layer using the copy tool, then switch to another layer and continue the copy process. <br> This
					allows you to move content between layers. </p>
				<h2>A brief description of the toolbar buttons and special features</h2>
				<dl>
					<dt>Nib (normal pen, watercolor pen, text)</dt>
					<dd>
						Main freeline pen and text
					</dd>
					<dt>Nib 2 (halftone, blur, etc.)</dt>
					<dd>
						Freeline pen that produces special effects
					</dd>
					<dt>Shapes (circles and rectangles)</dt>
					<dd>
						Shapes such as rectangles and circles
					</dd>
					<dt>Special (copy, merge layers, flip, etc.)</dt>
					<dd>
						Copy is a tool that allows you to select, then drag, move, and copy.
					</dd>
					<dt>Mask mode specification (normal, mask, reverse mask)</dt>
					<dd>
						Masks the color set in the color mask. The reverse mask is the opposite.<br>
						Normal is no mask. You can also change the mask color by right-clicking.
					</dd>
					<dt>Eraser (white, white rect , clear)</dt>
					<dd>
						If you fill the transparent layer with white, the lower layer will not be visible, Use this tool to erase
						lines in the upper layers.<br>
						Clear is a tool that makes everything transparent pixels.<br>
						If you want to clear all, select this tool and click on the canvas.
					</dd>
					<dt>Designation of drawing method (Freehand, straight line, Bezier curve)</dt>
					<dd>
						The pen tip and drawing function are not specified.<br>
						And it applies only to freeline tools.
					</dd>
					<dt>Color palette group</dt>
					<dd>
						Click to get color. Right-click to set the color. Shift + click to default color.
					</dd>
					<dt>RGB bar and alpha bar</dt>
					<dd>
						Fine color changes and transparency changes. R is red, G is green, B is blue, and A is transparency.<br>
						The density of the halftone can be changed by changing the value with the Alpha bar.
					</dd>
					<dt>Line width change tool</dt>
					<dd>
						When the line width is changed when the watercolor pen is selected, the default value is assigned to the
						alpha value.
					</dd>
					<dt>temporary pen save tool</dt>
					<dd>
						Left-click to get the data. Right-click to set the data. (Mask value is not set)
					</dd>
					<dt>Layer tool</dt>
					<dd>
						PaintBBS has a structure in which two transparent canvases are stacked.<br>
						it is a tool that makes it possible to draw the main line on the top and the color on the bottom.<br>
						Since it is a type of thing called a normal layer, Lines like those drawn with a pencil are also
						transparent.<br>
						Click to switch layers. Right-click to switch the show / hide of the layer.
					</dd>
				</dl>
				<h2>Regarding posting</h2>
				<p>
					When the picture is completed, post it with the send button. If the picture is posted successfully, it will
					jump to the specified URL. If it fails, it just reports the failure and does not jump anywhere.
					If it was just heavy, please wait a moment and try posting again. <br>In this case, it may be posted twice.
					However, this is a web server or CGI processing issue.
				</p>
			</div>
		</section>
		<!-- (========== PAINT MODE(お絵かきモード) end ==========) -->
		@endif
		@endif
		@if($pch_mode)

		<!-- (========== 動画表示モード ==========) -->
		<div id="appstage" style="width:{{$w}}px; max-width:100%;display:block">
			<div class="app" style="width:{{$w}}px; max-width:100%; aspect-ratio:{{$w}} / {{$h}};display:block;">
				@if($type_neo)
				<div class="neo-applet-pch" data-width="{{$w}}" data-height="{{$h}}"></div>
				<script nonce="{{$csp_nonce}}">
					Neo.params ={
		pch:{
		image_width:{{$picw}},
		image_height:{{$pich}},
		pch_file:"{{$pchfile}}",
		speed:{{$speed}},
		neo_enable_zoom_out:true,
		neo_viewer_buttonswrapper_top:true,
		neo_viewer_max_width_100: true,
		}		
	}
				</script>
				@endif
				@if(!$type_neo)
				@if($paintbbs)
				<applet name="pch" code="pch.PCHViewer.class" archive="PCHViewer.jar,PaintBBS.jar" width="{{$w}}"
					height="{{$h}}" MAYSCRIPT>
					@endif
					@if($normal)
					<applet name="pch" code="pch2.PCHViewer.class" archive="PCHViewer.jar,spainter_all.jar" codebase="./"
						width="{{$w}}" height="{{$h}}">
						<param name="res.zip" value="res.zip">
						{{-- しぃペインターv1.05_9以前を使うなら res_normal.zip に変更 --}}
						<param name="tt.zip" value="tt_def.zip">
						<param name="tt_size" value="31">
						@endif
						<param name="image_width" value="{{$picw}}">
						<param name="image_height" value="{{$pich}}">
						<param name="pch_file" value="{{$pchfile}}">
						<param name="speed" value="{{$speed}}">
						<param name="buffer_progress" value="false">
						<param name="buffer_canvas" value="false">
					</applet>
					@endif
			</div>
			<p>
				<a href="{{$pchfile}}" target="_blank" rel="nofollow noopener noreferrer">Download</a> - Datasize :
				{{$datasize}} KB
			</p>
			<p>
				<a href="#" data-action="close">close</a>
			</p>
		</div>
		<!-- (========== animation view mode end ==========) -->
		@endif
		@if($continue_mode)
		<!-- (========== CONTINUE MODE start ==========) -->
		<section>
			<script src="loadcookie.js?{{$ver}}"></script>
			<div class="thread">
				<figure>
					<img src="{{$picfile}}" width="{{$picw}}" height="{{$pich}}"
						alt="@if($sub){{$sub}} @endif @if($name) by {{$name}} @endif{{$picw}} x {{$pich}}"
						title="@if($sub){{$sub}} @endif @if($name) by {{$name}} @endif{{$picw}} x {{$pich}}">

					<figcaption>{{$picfile_name}}@if($painttime) PaintTime : {{$painttime}}@endif</figcaption>
				</figure>
				<hr class="hr">
				{{-- ダウンロード --}}
				@if($download_app_dat)
				<form action="{{$self}}" method="post">
					<input type="hidden" name="mode" value="download">
					<input type="hidden" name="no" value="{{$no}}">
					<span class="input_disp_none"><input type="text" value="" autocomplete="username"></span>
					Pass <input class="form" type="password" name="pwd" value="">
					<input class="button" type="submit" value="Download {{$pch_ext}} file">
				</form>
				<hr class="hr">
				@endif
				<div class="continue_post_form">

					<form action="{{$self}}" method="post">
						<input type="hidden" name="mode" value="contpaint">
						<input type="hidden" name="anime" value="true">
						<input type="hidden" name="picw" value="{{$picw}}">
						<input type="hidden" name="pich" value="{{$pich}}">
						<input type="hidden" name="no" value="{{$no}}">
						<input type="hidden" name="pch" value="{{$pch}}">
						<input type="hidden" name="ext" value="{{$ext}}">
						<select class="form" name="ctype">
							@if($ctype_pch)<option value="pch">from animation</option>@endif
							@if($ctype_img)<option value="img">from picture</option>@endif
						</select>
						The image is a <select class="form" name="type" id="select_post">
							<option value="rep">replace</option>
							<option value="new">new post</option>
						</select>
						<span id="span_cont_paint_same_thread">
							<input type="checkbox" name="cont_paint_same_thread" id="cont_paint_same_thread" value="on"
								checked="checked"><label for="cont_paint_same_thread">Post in the same thread</label>
						</span>
						<br>
						@if($select_app)
						<select name="shi">
							@if($use_neo)<option value="neo">PaintBBS NEO</option>@endif
							@if($use_tegaki)<option value="tegaki">Tegaki</option>@endif
							@if($use_axnos)<option value="axnos">Axnos Paint</option>@endif
							@if($use_shi_painter)<option value="1" class="for_pc">Shi-Painter</option>@endif
							@if($use_chickenpaint)<option value="chicken">litaChix</option>@endif
							@if($use_klecks)<option value="klecks">Klecks</option>@endif
						</select>
						@endif
						@if($app_to_use)
						<input type="hidden" name="shi" value="{{$app_to_use}}">
						@endif

						@if($use_select_palettes)
						Palettes <select name="selected_palette_no" title="Palettes"
							class="form">{!!$palette_select_tags!!}</select>
						@endif

						<span class="input_disp_none"><input type="text" value="" autocomplete="username"></span>
						<span id="span_cont_pass">Pass <input class="form" type="password" name="pwd" value=""></span>
						<input class="button" type="submit" value="Draw more">

					</form>

					<ul>
						@if($newpost_nopassword)
						<li>If you select new post, you can draw the continuation without the password.</li>
						@else
						<li>To draw the continuation, you need the password when you drew it.</li>
						@endif
					</ul>

				</div>
			</div>
			<script nonce="{{$csp_nonce}}">
				document.addEventListener('DOMContentLoaded',()=>l(),false);
			</script>
		</section>
		<script nonce="{{$csp_nonce}}">
			// 新規投稿時にのみ、同じスレッドに投稿するボタンを表示
				document.getElementById('select_post').addEventListener('change', function() {
					const idx=document.getElementById('select_post').selectedIndex;
					// console.log(idx);
					const cont_paint_same_thread=document.getElementById('span_cont_paint_same_thread');
					const cont_pass=document.getElementById('span_cont_pass');
					if(idx === 1){
						if(cont_paint_same_thread){
							cont_paint_same_thread.style.display = "inline-block";
						}
						@if($newpost_nopassword) 
						if(cont_pass){
						cont_pass.style.display = "none";
						}
						@endif
					}else{
						if(cont_paint_same_thread){
							cont_paint_same_thread.style.display = "none";
						}
						@if($newpost_nopassword) 
						if(cont_pass){
							cont_pass.style.display = "inline-block";
						}
						@endif
					}
				});
		</script>

		{{-- (========== CONTINUE MODE(コンティニューモード) end ==========) --}}
		@endif
	</main>
	<footer>
		{{-- 著作権表示 削除しないでください --}}
		@include('parts.mono_copyright')

	</footer>
@if($paint_mode && !$chickenpaint)
<script nonce="{{$csp_nonce}}">
"use strict";
//Petit Note (c)さとぴあ @satopian 2021-2026 MIT License
//https://paintbbs.sakura.ne.jp/
class appletFit{
	constructor(){
		this.view = null;
		this.isFit=false;
		this.fitLabel = {
			on:  "Unfit",  // フィット中の表示
			off: "App Fit"  // 解除中の表示
		};
		this.neo_origAppW = {{$w}};
		this.neo_origAppH = {{$h}};
		this.resizeTicking = false;
		this.appFitBtn = document.getElementById("neo-appletfit");
		this.updateWidthHeight();
		this.hideButton();
		this.listener();
	}

	applyFit(){
		if(!this.view){
				return;
		} 

		const header = document.getElementById("paintHeader");

		if (this.isFit) {
			// ウィンドウに合わせる
			this.updateWidthHeight();
			this.view.style.width = `${this.newWidth}px`;
			this.view.style.height = `${this.newHeight}px`;
			header.style.display ="none";
			@if($useneo)
			Neo.disableGridTouchMove = screen.width>=600 ? true : false;
			@endif
		} else {
			// 元のサイズに戻す(インラインstyleを初期値にもどす)
			this.view.style.width = `${this.neo_origAppW}px`;
			this.view.style.height = `${this.neo_origAppH}px`;
			header.style.display ="";
			@if($useneo)
			Neo.disableGridTouchMove = false;
			@endif
		}
		}
	handleClick(){
		this.view = @if($useneo) document.getElementById("neo-pageView"); @else document.paintbbs; @endif
		if(!this.view){
			return;
		}
		this.isFit = !this.isFit;
		this.appFitBtn.textContent = this.isFit ? this.fitLabel.on : this.fitLabel.off;
		this.applyFit();
		@if($useneo)
		Neo.resizeCanvas();
		@endif
		requestAnimationFrame(() => {
			this.applyFit();
			@if($useneo)
			Neo.resizeCanvas();
			@endif
		});
	}
	updateWidthHeight(){
		this.newWidth =  Math.max(document.documentElement.clientWidth - 210,400);
		this.newHeight = Math.max(document.documentElement.clientHeight - 35,400);
	}
	hideButton(){
		@if(!$useneo)
		this.updateWidthHeight();
		if(this.newWidth<this.neo_origAppW||this.newHeight<this.neo_origAppH){
			document.getElementById("neo-appletfitWrap").style.display="none";
		}else{
			document.getElementById("neo-appletfitWrap").style.display="";
		}
		@endif
	}
	listener(){
		if (!this.appFitBtn) {
			console.warn("#neo-appletfit not found. The fit button is disabled.");
			return;
		}
		this.appFitBtn.addEventListener("click", () => this.handleClick());

		// 画面サイズが変わったとき(フィット中だけ追従)
		window.addEventListener("resize", () => {
			this.hideButton();
			if (!this.isFit || this.resizeTicking) return;
			this.resizeTicking = true;
			requestAnimationFrame(() => {
				this.applyFit();
				@if($useneo)
				Neo.resizeCanvas({updateDestCanvas:false});
				@endif
				this.resizeTicking = false;
			});
		});
	}
}
if (document.getElementById("neo-appletfit")) {
	const appFit = new appletFit();
}

@if($useneo)
document.addEventListener('DOMContentLoaded',()=>{

	const neo_toolSide = document.getElementById('neo-tool-side');
		if(neo_toolSide){
			neo_toolSide.addEventListener('click', (e) => {
				if(!e.target)return
				if(e.target instanceof HTMLInputElement){
					if(e.target.dataset?.value){
						Neo.setToolSide(e.target.dataset.value === 'true');
					}
				}
			});
		}
		/** 0-5の範囲で手ぶれ補正の初期値を設定する*/
		Neo.setStabilizeLevel(1);
		/** 手ぶれ補正のレベルを設定*/
		const neo_stabilizeLevel = document.getElementById('stabilize-level');
		if(neo_stabilizeLevel){
			neo_stabilizeLevel.addEventListener('input', (e) => {
				Neo.setStabilizeLevel(e.target.value);
			});
		}
	});
	@endif

/**
 *  動的パレット(Dynamic Palette)の操作を属性で受ける。値は対応表にあるものだけ実行する
 */
const dnPaletteClick = {
  PaletteSave, PaletteNew, PaletteRenew, PaletteDel,
  PaletteMatrixGet, PalleteMatrixSet, PalleteMatrixHelp, ChengeGrad,
  P_Effect: (el) => P_Effect(Number(el.dataset.dnPaletteArg)),
};
const dnPaletteChange = { setPalette, GetPalette, colorPickerChange };
const dnPaletteMouseover = { selectText: (el) => el.select() };

const dnPaletteListen = (form, type, attr, table) => {
  form.addEventListener(type, (e) => {
    const el = e.target instanceof Element ? e.target.closest(`[${attr}]`) : null;
    if (el instanceof HTMLElement) table[el.getAttribute(attr)]?.(el);
  });
};

for (const name of ["Palette", "grad"]) {
  const form = document.forms.namedItem(name);
  if (!form) continue;
  dnPaletteListen(form, "click", "data-dn-palette-click", dnPaletteClick);
  dnPaletteListen(form, "change", "data-dn-palette-change", dnPaletteChange);
  dnPaletteListen(form, "mouseover", "data-dn-palette-mouseover", dnPaletteMouseover);
}
</script>
@endif
@if(!$chickenpaint)
<script src="lib/{{$jquery}}"></script>
<script src="{{$skindir}}js/mono_common.js?{{$ver}}"></script>
@endif
</body>
</html>
