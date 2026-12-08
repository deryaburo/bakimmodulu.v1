<?php

/*
|-------------------------------
|	GENERAL SETTINGS
|-------------------------------
*/

$imSettings['general'] = array(
	'site_id' => '783AF8B18F7D7DB05F1A8AAAB8479996',
	'url' => 'http://localhost/',
	'homepage_url' => 'http://localhost/index.html',
	'icon' => '',
	'version' => '2023.2.8.0',
	'sitename' => ' BAKIM MODULU v.10',
	'lang_code' => 'tr-TR',
	'public_folder' => '',
	'salt' => '7iylxm0y16ds3yb2xo6ongjup08adii8k8vcyfifswbilbv',
	'common_email_sender_addres' => ''
);
/*
|-------------------------------
|	PASSWORD POLICY
|-------------------------------
*/

$imSettings['password_policy'] = array(
	'required_policy' => false,
	'minimum_characters' => '6',
	'include_uppercase' => false,
	'include_numeric' => false,
	'include_special' => false
);
/*
|-------------------------------
|	Captcha
|-------------------------------
*/ImTopic::$captcha_code = "		<div class=\"x5captcha-wrap\">
			<label for=\"ovqh1wx9-imCpt\">Kontrol kelimesi:</label><br />
			<input type=\"text\" id=\"ovqh1wx9-imCpt\" class=\"imCpt\" name=\"imCpt\" maxlength=\"5\" />
		</div>
";


$imSettings['admin'] = array(
	'icon' => 'admin/images/logo_7vwtu0ex.png',
	'notification_public_key' => '1eea63b7c4add5bf',
	'notification_private_key' => 'e63a96c7c4f97f0d',
	'enable_manager_notifications' => false,
	'theme' => 'orange',
	'extra-dashboard' => array(),
	'extra-links' => array()
);


/*
|--------------------------------------------------------------------------------------
|	DATABASES SETTINGS
|--------------------------------------------------------------------------------------
*/

$imSettings['databases'] = array();
$ecommerce = Configuration::getCart();
// Setup the coupon data
$couponData = array();
$couponData['products'] = array();
// Setup the cart
$ecommerce->setPublicFolder('');
$ecommerce->setCouponData($couponData);
$ecommerce->setSettings(array(
	'page_url' => 'http://localhost/',
	'force_sender' => false,
	'mail_btn_css' => 'display: inline-block; text-decoration: none; color: rgba(255, 255, 255, 1); background-color: rgba(183, 210, 70, 1); padding: 21px 60px 21px 60px; border-style: solid; border-width: 0px 0px 0px 0px; border-color: rgba(55, 71, 79, 1) rgba(55, 71, 79, 1) rgba(55, 71, 79, 1) rgba(55, 71, 79, 1); border-top-left-radius: 0px; border-top-right-radius: 0px; border-bottom-left-radius: 0px; border-bottom-right-radius: 0px;',
	'email_opening' => 'Değerli Müşterimiz,<br /><br />Siparişiniz için teşekkür ederiz. Ödemenizi beklediğimizi hatırlatırız.<br /><br />Aşağıda sipariş ettiğiniz ürünlerin listesini, fatura ve nakliye detaylarını ve ödemeyi tamamlama talimatlarını bulacaksınız.',
	'email_closing' => 'Daha fazla bilgiye ihtiyacınız varsa lütfen bize ulaşın.<br /><br />Saygılarımızla, Satış Ekibi.',
	'email_payment_opening' => 'Değerli Müşterimiz,<br /><br />Satın aldığınız için teşekkür ederiz. Ödemenizi doğru bir şekilde aldığımızı ve siparişin mümkün olan en kısa sürede işleneceğini onaylıyoruz.<br /><br />Aşağıda sipariş ettiğiniz ürünlerin listesini, fatura ve nakliye detaylarını bulabilirsiniz.',
	'email_payment_closing' => 'Daha fazla bilgi için bizimle iletişime geçebilirsiniz.<br /><br />Saygılarımızla, Satış Ekibi.',
	'email_digital_shipment_opening' => 'Değerli Müşterimiz,<br />Satın alma işleminiz için teşekkür ederiz.<br />Ekte sipariş verdiğiniz ürünler için indirme linki listesi yer almaktadır:',
	'email_digital_shipment_closing' => 'Daha fazla bilgi için bizimle iletişime geçebilirsiniz.<br /><br />Saygılarımızla, Satış Ekibi.',
	'email_physical_shipment_opening' => 'Değerli Müşterimiz,<br />Satın aldığınız için teşekkür ederiz. Siparişin doğru şekilde işlendiğini ve gönderildiğini onaylıyoruz.<br />Lütfen sipariş edilen ürünlerin listesini ekte bulabilirsiniz: ',
	'email_physical_shipment_closing' => 'Daha fazla bilgi için bizimle iletişime geçebilirsiniz.<br /><br />Saygılarımızla, Satış Ekibi.',
	'sendEmailBeforePayment' => true,
	'sendEmailAfterPayment' => false,
	'useCSV' => false,
	'header_bg_color' => 'rgba(245, 246, 250, 1)',
	'header_text_color' => 'rgba(28, 28, 25, 1)',
	'cell_bg_color' => 'rgba(255, 255, 255, 1)',
	'cell_text_color' => 'rgba(64, 64, 64, 1)',
	'availability_reduction_type' => 1,
	'border_color' => 'transparent',
	'owner_email' => 'example@example.com',
	'vat_type' => 'included',
	'availability_image' => ''
));

$ecommerce->setPriceFormatData(array(
	'decimals' => 2,
	'decimal_sep' => '.',
	'thousands_sep' => '',
	'currency_to_right' => true,
	'currency_separator' => ' ',
	'show_zero_as' => '0',
	'currency_symbol' => '$',
	'currency_code' => 'USD',
	'currency_name' => 'United States of America, Dollars',
));

$ecommerce->setDigitalProductsData(array());
$ecommerce->setProductsData(array());
$ecommerce->setSlugToProductIdMap(array());
$ecommerce->setCategoriesData(array(
	'7pumfjc8' => array(
		'id' => '7pumfjc8',
		'name' => 'Yeni Kategori',
		'containsProductsWithProductPage' => false,
		'products' => array(),
		'categories' => array()
	)
));
$ecommerce->setCommentsData(array(
	'enabled' => false,
	'type' => "websitex5",
	'db' => '',
	'table' => 'w5_ycup1ha9_products_comments',
	'prefix' => 'x5productPage_',
	'comment_type' => "commentandstars"
));
$ecommerce->setPaymentData(array(
	'8dkejfu5' => array(
		'id' => '8dkejfu5',
		'name' => 'Banka Transferi',
		'description' => 'Banka transferi ile daha sonra ödeyin.',
		'email_text' => 'Banka Havalesi ile ödeme yapmak için gerekli veriler:

 XXX YYY ZZZ

Lütfen dikkat, ödeme tamamlandıktan sonra dekontun bir kopyasını, sipariş numarası ile birlikte göndermeniz gerekmektedir.',
		'enableAfterPaymentEmail' => false
	)));
$ecommerce->setShippingData(array(
	'j48dn4la' => array(
		'id' => 'j48dn4la',
		'name' => 'Posta',
		'description' => 'Ürünler 3-5 gün içerisinde sevk edilecek.',
		'email_text' => 'Sevkiyat Posta.\\nÜrünler 3-5 gün içerisinde sevk edilecek.',
		'tracking_type' => 'none'
	),
	'hdj47dut' => array(
		'id' => 'hdj47dut',
		'name' => 'Hızlı Teslimat',
		'description' => 'Ürünler 1-2 gün içerisinde sevk edilecek.',
		'email_text' => 'Sevkiyat Hızlı Teslimat.\\nÜrünler 1-2 gün içerisinde sevk edilecek.',
		'tracking_type' => 'none'
	)));

/*
|-------------------------------------------------------------------------------------------
|	GUESTBOOK SETTINGS
|-------------------------------------------------------------------------------------------
*/

$imSettings['guestbooks'] = array();

/*
|-------------------------------------------------------------------------------------------
|	Dynamic Objects SETTINGS
|-------------------------------------------------------------------------------------------
*/

$imSettings['dynamicobjects'] = array(	'template' => array(
),
	'pages' => array(

	));


/*
|-------------------------------
|	EMAIL SETTINGS
|-------------------------------
*/

$ImMailer->emailType = 'phpmailer';
$ImMailer->exposeWsx5 = true;
$ImMailer->header = '<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">' . "\n" . '<html>' . "\n" . '<head>' . "\n" . '<meta http-equiv="content-type" content="text/html; charset=utf-8">' . "\n" . '<meta name="generator" content="Incomedia WebSite X5 Professional 2023.2.8 - www.websitex5.com">' . "\n" . '</head>' . "\n" . '<body bgcolor="#B7D246" style="background-color: #B7D246;">' . "\n\t" . '<table border="0" cellpadding="0" align="center" cellspacing="0" style="padding: 0; margin: 0 auto; width: 700px;">' . "\n\t" . '<tr><td id="imEmailContent" style="min-height: 300px; padding: 10px; font: normal normal normal 9pt \'Glegoo\'; color: #000000; background-color: #FFFFFF; text-decoration: none; text-align: left; width: 700px; border-style: solid; border-color: #F9B730; border-top-width: 6px; border-right-width: 6px; border-bottom-width: 6px; border-left-width: 6px; background-color: #FFFFFF" width="700px">' . "\n\t\t";
$ImMailer->footer = "\n\t" . '</td></tr>' . "\n\t" . '</table>' . "\n" . '<table width="100%"><tr><td id="imEmailFooter" style="font: normal normal normal 7pt \'Glegoo\'; color: #FFFFFF; background-color: transparent; text-decoration: none; text-align: center;  padding: 10px; margin-top: 5px;background-color: transparent">' . "\n\t\t" . 'Bu e-posta sadece yukarıda belirtilen adres için amaçlanan bilgileri içerir.<br>Eğer bu e-postayı yanlışlıkla aldıysanız, gönderen kişiye derhal bildiriniz ve kopyalamadan yok ediniz.' . "\n\t" . '</td></tr></table>' . "\n\t" . '</body>' . "\n" . '</html>';
$ImMailer->bodyBackground = '#FFFFFF';
$ImMailer->bodyBackgroundEven = '#FFFFFF';
$ImMailer->bodyBackgroundOdd = '#F0F0F0';
$ImMailer->bodyBackgroundBorder = '#CDCDCD';
$ImMailer->bodyTextColorOdd = '#000000';
$ImMailer->bodySeparatorBorderColor = '#000000';
$ImMailer->emailBackground = '#B7D246';
$ImMailer->emailContentStyle = 'font: normal normal normal 9pt \'Glegoo\'; color: #000000; background-color: #FFFFFF; text-decoration: none; text-align: left; ';
$ImMailer->emailContentFontFamily = 'font-family: Glegoo;';

// End of file x5settings.php