<?php require_once("res/x5engine.php"); ?>
<!DOCTYPE html><!-- HTML5 -->
<html prefix="og: http://ogp.me/ns#" lang="tr-TR" dir="ltr">
	<head>
		<title>Arama -  BAKIM MODULU v.10</title>
		<meta charset="utf-8" />
		<!--[if IE]><meta http-equiv="ImageToolbar" content="False" /><![endif]-->
		<meta name="author" content="IT" />
		<meta name="generator" content="Incomedia WebSite X5 Pro 2023.2.8 - www.websitex5.com" />
		<meta property="og:locale" content="tr" />
		<meta property="og:type" content="website" />
		<meta property="og:url" content="http://localhost/imsearch.php" />
		<meta property="og:title" content="Arama" />
		<meta property="og:site_name" content=" BAKIM MODULU v.10" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		
		<link rel="stylesheet" href="style/reset.css?2023-2-8-0" media="screen,print" />
		<link rel="stylesheet" href="style/print.css?2023-2-8-0" media="print" />
		<link rel="stylesheet" href="style/style.css?2023-2-8-0" media="screen,print" />
		<link rel="stylesheet" href="style/template.css?2023-2-8-0" media="screen" />
		<link rel="stylesheet" href="pcss/imsearch.css?2023-2-8-0-639325972342462611" media="screen,print" />
		<script src="res/jquery.js?2023-2-8-0"></script>
		<script src="res/x5engine.js?2023-2-8-0" data-files-version="2023-2-8-0"></script>
		<script>
			window.onload = function(){ checkBrowserCompatibility('Tarayıcınız, bu web sitesini görüntülemek için gerekli olan özellikleri desteklemiyor.','Tarayıcınız, bu web sitesini görüntülemek için gereken özellikleri desteklemiyor olabilir.','[1]Tarayıcınızı güncelleyin[/1] veya [2]güncellemeden devam edin[/2].','http://outdatedbrowser.com/'); };
			x5engine.utils.currentPagePath = 'imsearch.php';
			x5engine.boot.push(function () { x5engine.imPageToTop.initializeButton({}); });
		</script>
		<link rel="icon" href="favicon.png?2023-2-8-0-639325972342432626" type="image/png" />
	</head>
	<body>
		<div id="imPageExtContainer">
			<div id="imPageIntContainer">
				<div id="imHeaderBg"></div>
				<div id="imFooterBg"></div>
				<div id="imPage">
					<header id="imHeader">
						<h1 class="imHidden">Arama -  BAKIM MODULU v.10</h1>
						<div id="imHeaderObjects"><div id="imHeader_imMenuObject_03_wrapper" class="template-object-wrapper"><!-- UNSEARCHABLE --><div id="imHeader_imMenuObject_03"><div id="imHeader_imMenuObject_03_container"><div class="hamburger-button hamburger-component"><div><div><div class="hamburger-bar"></div><div class="hamburger-bar"></div><div class="hamburger-bar"></div></div></div></div><div class="hamburger-menu-background-container hamburger-component">
	<div class="hamburger-menu-background menu-mobile menu-mobile-animated hidden">
		<div class="hamburger-menu-close-button"><span>&times;</span></div>
	</div>
</div>
<ul class="menu-mobile-animated hidden">
	<li class="imMnMnFirst imPage" data-link-paths=",/index.html,/">
<div class="label-wrapper">
<div class="label-inner-wrapper">
		<a class="label" href="index.html">
DASHBOARD		</a>
</div>
</div>
	</li><li class="imMnMnLast imPage" data-link-paths=",/qr.html">
<div class="label-wrapper">
<div class="label-inner-wrapper">
		<a class="label" href="qr.html">
QR		</a>
</div>
</div>
	</li></ul></div></div><!-- UNSEARCHABLE END --><script>
var imHeader_imMenuObject_03_settings = {
	'menuId': 'imHeader_imMenuObject_03',
	'responsiveMenuEffect': 'slide',
	'responsiveMenuLevelOpenEvent': 'mouseover',
	'animationDuration': 1000,
}
x5engine.boot.push(function(){x5engine.initMenu(imHeader_imMenuObject_03_settings)});
$(function () {$('#imHeader_imMenuObject_03_container ul li').not('.imMnMnSeparator').each(function () {    var $this = $(this), timeout = 0;    $this.on('mouseenter', function () {        if($(this).parents('#imHeader_imMenuObject_03_container-menu-opened').length > 0) return;         clearTimeout(timeout);        setTimeout(function () { $this.children('ul, .multiple-column').stop(false, false).fadeIn(); }, 250);    }).on('mouseleave', function () {        if($(this).parents('#imHeader_imMenuObject_03_container-menu-opened').length > 0) return;         timeout = setTimeout(function () { $this.children('ul, .multiple-column').stop(false, false).fadeOut(); }, 250);    });});});

</script>
</div><div id="imHeader_imObjectImage_04_wrapper" class="template-object-wrapper"><div id="imHeader_imObjectImage_04"><div id="imHeader_imObjectImage_04_container"><img src="images/divider_header.png" title="" alt="" width="1150" height="10" />
</div></div></div><div id="imHeader_imObjectImage_07_wrapper" class="template-object-wrapper"><div id="imHeader_imObjectImage_07"><div id="imHeader_imObjectImage_07_container"><a href="index.html" onclick="return x5engine.utils.location('index.html', null, false)"><img src="images/Hamelin_logo.png" title="" alt="" width="240" height="58" />
</a></div></div></div><div id="imHeader_imObjectImage_08_wrapper" class="template-object-wrapper"><div id="imHeader_imObjectImage_08"><div id="imHeader_imObjectImage_08_container"><a href="qr.html" onclick="return x5engine.utils.location('qr.html', null, false)"><img src="images/Derya-yeni-Logo.png" title="" alt="" width="210" height="58" />
</a></div></div></div><div id="imHeader_imHTMLObject_09_wrapper" class="template-object-wrapper"><div id="imHeader_imHTMLObject_09" class="imHTMLObject" style="text-align: center; overflow: hidden;"><!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Canlı Tarih ve Saat</title>
</head>
<body>

  <!-- Tarih ve saatin görüneceği alan -->
  <div id="tarih-saat" style="font-family: sans-serif; font-size: 20px; font-weight: bold;"></div>

  <script>
    function zamaniGuncelle() {
      const simdi = new Date();
      // Türkiye formatında tarih ve saat alır (Örn: 02.12.2026 09:52:10)
      const formatliZaman = simdi.toLocaleString('tr-TR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
      });
      
      document.getElementById('tarih-saat').textContent = formatliZaman;
    }

    // Sayfa açılır açılmaz çalıştır ve her 1 saniyede (1000 ms) bir yenile
    zamaniGuncelle();
    setInterval(zamaniGuncelle, 1000);
  </script>

</body>
</html></div></div></div>
					</header>
					<div id="imStickyBarContainer">
						<div id="imStickyBarGraphics"></div>
						<div id="imStickyBar">
							<div id="imStickyBarObjects"><div id="imStickyBar_imObjectImage_01_wrapper" class="template-object-wrapper"><div id="imStickyBar_imObjectImage_01"><div id="imStickyBar_imObjectImage_01_container"><a href="index.html" onclick="return x5engine.utils.location('index.html', null, false)"><img src="images/Derya-yeni-Logo_d2wd1wu1.png" title="" alt="" width="219" height="60" />
</a></div></div></div><div id="imStickyBar_imMenuObject_02_wrapper" class="template-object-wrapper"><!-- UNSEARCHABLE --><div id="imStickyBar_imMenuObject_02"><div id="imStickyBar_imMenuObject_02_container"><div class="hamburger-button hamburger-component"><div><div><div class="hamburger-bar"></div><div class="hamburger-bar"></div><div class="hamburger-bar"></div></div></div></div><div class="hamburger-menu-background-container hamburger-component">
	<div class="hamburger-menu-background menu-mobile menu-mobile-animated hidden">
		<div class="hamburger-menu-close-button"><span>&times;</span></div>
	</div>
</div>
<ul class="menu-mobile-animated hidden">
	<li class="imMnMnFirst imPage" data-link-paths=",/index.html,/">
<div class="label-wrapper">
<div class="label-inner-wrapper">
		<a class="label" href="index.html">
DASHBOARD		</a>
</div>
</div>
	</li><li class="imMnMnLast imPage" data-link-paths=",/qr.html">
<div class="label-wrapper">
<div class="label-inner-wrapper">
		<a class="label" href="qr.html">
QR		</a>
</div>
</div>
	</li></ul></div></div><!-- UNSEARCHABLE END --><script>
var imStickyBar_imMenuObject_02_settings = {
	'menuId': 'imStickyBar_imMenuObject_02',
	'responsiveMenuEffect': 'slide',
	'responsiveMenuLevelOpenEvent': 'mouseover',
	'animationDuration': 1000,
}
x5engine.boot.push(function(){x5engine.initMenu(imStickyBar_imMenuObject_02_settings)});
$(function () {$('#imStickyBar_imMenuObject_02_container ul li').not('.imMnMnSeparator').each(function () {    var $this = $(this), timeout = 0;    $this.on('mouseenter', function () {        if($(this).parents('#imStickyBar_imMenuObject_02_container-menu-opened').length > 0) return;         clearTimeout(timeout);        setTimeout(function () { $this.children('ul, .multiple-column').stop(false, false).fadeIn(); }, 250);    }).on('mouseleave', function () {        if($(this).parents('#imStickyBar_imMenuObject_02_container-menu-opened').length > 0) return;         timeout = setTimeout(function () { $this.children('ul, .multiple-column').stop(false, false).fadeOut(); }, 250);    });});});

</script>
</div></div>
						</div>
					</div>
					<a class="imHidden" href="#imGoToCont" title="Ana menüyü atla">İçeriğe git</a>
					<div id="imSideBar">
						<div id="imSideBarObjects"><div id="imSideBar_imObjectImage_01_wrapper" class="template-object-wrapper"><div id="imSideBar_imObjectImage_01"><div id="imSideBar_imObjectImage_01_container"><img src="images/empty-GT_imagea-1-.png" title="" alt="" width="140" height="140" />
</div></div></div></div>
					</div>
					<div id="imContentGraphics"></div>
					<main id="imContent">
						<a id="imGoToCont"></a>
						<div id="imSearchPage">
						<h2 id="imPgTitle">Arama sonuçları</h2>
						<?php
						$search = new imSearch();
						$keys = isset($_GET['search']) ? @htmlspecialchars($_GET['search'], ENT_COMPAT) : "";
						$page = isset($_GET['page']) ? @htmlspecialchars($_GET['page']) : 0;
						$type = isset($_GET['type']) ? @htmlspecialchars($_GET['type']) : "pages"; ?>
						<div class="searchPageContainer">
						<?php echo $search->search($keys, $page, $type); ?>
						</div>
						</div>
						
					</main>
					<footer id="imFooter">
						<div id="imFooterObjects"><div id="imFooter_imTextObject_02_wrapper" class="template-object-wrapper"><div id="imFooter_imTextObject_02">
	<div data-index="0"  class="text-tab-content grid-prop current-tab "  id="imFooter_imTextObject_02_tab0" style="opacity: 1; ">
		<div class="text-inner">
			<div class="imTACenter"><div><span class="fs14lh1-5 cf1 ff1">© DERYA BÜRO A.Ş &nbsp;&nbsp;&nbsp;2026</span></div><div><br></div></div>
		</div>
	</div>

</div>
</div></div>
					</footer>
				</div>
				<span class="imHidden"><a href="#imGoToCont" title="Bu sayfayı tekrar okuyun">İçeriğe dön</a></span>
			</div>
		</div>
		
		<noscript class="imNoScript"><div class="alert alert-red">Bu web sitesini kullanmak için JavaScript'i etkinleştirmeniz gerekir.</div></noscript>
	</body>
</html>
