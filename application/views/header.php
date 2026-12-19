<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="author" content="Kiara Battery Clinic">
<?php 
    if (!isset($meta) || empty($meta)) {
        $meta = get_seo_meta('home');
    }
    // Prefer the page's own FAQ data (service_detail's per-service $faqsList, or the
    // DB-driven $faqList every other page loads) so the schema always matches what's
    // actually visible on THIS page, instead of a generic sitewide question set.
    $schema_faq_source = null;
    if (!empty($faqsList) && is_array($faqsList)) {
        $schema_faq_source = $faqsList;
    } elseif (!empty($faqList)) {
        $schema_faq_source = $faqList;
    }
    echo render_seo_tags($meta);
    echo render_schema_jsonld($meta, $schema_faq_source, isset($testimonialList) ? $testimonialList : null);
?>
	<!-- Favicon & Touch Icons for Google SERP & Mobile Browsers -->
	<link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url(); ?>themes/images/fav-icon.png">
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo base_url(); ?>themes/images/fav-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="<?php echo base_url(); ?>themes/images/fav-icon.png">
	<link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url(); ?>themes/images/fav-icon.png">

	<!-- Mobile Browser & PWA UI Signals -->
	<meta name="theme-color" content="#d11400">
	<meta name="msapplication-TileColor" content="#d11400">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-status-bar-style" content="default">
	<meta name="apple-mobile-web-app-title" content="Kiara Battery Clinic">
	<meta name="format-detection" content="telephone=no">

	<!-- Search Engine Sitemap Discovery -->
	<link rel="sitemap" type="application/xml" title="Sitemap" href="<?php echo base_url('sitemap.xml'); ?>">
	<?php if (uri_string() === '') { ?>
	<link rel="preload" as="image" href="<?php echo base_url(); ?>themes/images/hero-bg.png" fetchpriority="high">
	<?php } ?>
	<link href="<?php echo base_url(); ?>themes/css/fonts.css" rel="stylesheet">
	<link href="<?php echo base_url(); ?>themes/css/bootstrap.min.css" rel="stylesheet" media="screen">
	<link href="<?php echo base_url(); ?>themes/css/slicknav.min.css" rel="stylesheet">
	<link rel="stylesheet" href="<?php echo base_url(); ?>themes/css/swiper-bundle.min.css">
	<link href="<?php echo base_url(); ?>themes/css/all.min.css" rel="stylesheet" media="screen">
	<link rel="stylesheet" href="<?php echo base_url(); ?>themes/css/animate.css" media="print" onload="this.media='all'">
	<noscript><link rel="stylesheet" href="<?php echo base_url(); ?>themes/css/animate.css"></noscript>
	<link rel="stylesheet" href="<?php echo base_url(); ?>themes/css/magnific-popup.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>themes/css/mousecursor.css">
	<link href="<?php echo base_url(); ?>themes/css/custom.css?v=20261107v2" rel="stylesheet" media="screen">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-49VNNWKB6M"></script>
    
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-49VNNWKB6M');
    </script>

    <!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-KB4MDJ7S');</script>
    <!-- End Google Tag Manager -->
</head>

<body>

    <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KB4MDJ7S"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
     
	<div class="preloader">
		<div class="loading-container">
			<div class="loading"></div>
			<div id="loading-icon"><img src="<?php echo base_url(); ?>themes/images/fav-icon-white.png" width="100" height="100" alt="Kiara Battery Clinic Loading"></div>
		</div>
	</div>
    <div class="topbar">
        <div class="container-fluid px-lg-5">
            <div class="row align-items-center">
                <div class="col-md-9">
                    <div class="topbar-contact-info">
                        <ul>
                            <li><a href="<?php echo site_info('map_link'); ?>" target="_blank" rel="noopener"><img src="<?php echo base_url(); ?>themes/images/icon-location.svg" width="16" height="16" alt="Kiara Battery Clinic Location - Coimbatore">Tatabad, Coimbatore - Tamil Nadu</a></li>
                            <li><a href="tel:<?php echo site_info('phone_tel'); ?>"><img src="<?php echo base_url(); ?>themes/images/icon-phone.svg" width="16" height="16" alt="Call Kiara Battery Clinic"><?php echo site_info('phone'); ?></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="topbar-social-links">
                        <ul>
                            <?php if (site_info('whatsapp_link') !== '') { ?><li><a href="<?php echo site_info('whatsapp_link'); ?>" target="_blank" rel="noopener" aria-label="WhatsApp Kiara Battery Clinic"><i class="fa-brands fa-whatsapp"></i></a></li><?php } ?>
                            <?php if (site_info('instagram_link') !== '') { ?><li><a href="<?php echo site_info('instagram_link'); ?>" target="_blank" rel="noopener" aria-label="Instagram Kiara Battery Clinic"><i class="fa-brands fa-instagram"></i></a></li><?php } ?>
                            <?php if (site_info('facebook_link') !== '') { ?><li><a href="<?php echo site_info('facebook_link'); ?>" target="_blank" rel="noopener" aria-label="Facebook Kiara Battery Clinic"><i class="fa-brands fa-facebook-f"></i></a></li><?php } ?>
                            <?php if (site_info('youtube_link') !== '') { ?><li><a href="<?php echo site_info('youtube_link'); ?>" target="_blank" rel="noopener" aria-label="YouTube Kiara Battery Clinic"><i class="fa-brands fa-youtube"></i></a></li><?php } ?>
                            <?php if (site_info('twitter_link') !== '') { ?><li><a href="<?php echo site_info('twitter_link'); ?>" target="_blank" rel="noopener" aria-label="X (Twitter) Kiara Battery Clinic"><i class="fa-brands fa-x-twitter"></i></a></li><?php } ?>
                            <?php if (site_info('linkedin_link') !== '') { ?><li><a href="<?php echo site_info('linkedin_link'); ?>" target="_blank" rel="noopener" aria-label="LinkedIn Kiara Battery Clinic"><i class="fa-brands fa-linkedin-in"></i></a></li><?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

	<header class="main-header">
		<div class="header-sticky">
			<nav class="navbar navbar-expand-lg">
				<div class="container-fluid px-lg-5">
					<a class="navbar-brand" href="<?php echo base_url(); ?>">
						<img src="<?php echo base_url(); ?>themes/images/logo.png" width="250" height="68" style="width: 250px; height: auto;" alt="Kiara Battery Clinic Logo - Battery Shop Coimbatore">
					</a>
					<div class="collapse navbar-collapse main-menu  ">
                        <div class="nav-menu-wrapper">
                            <?php 
                                if (!isset($serviceList) || empty($serviceList)) {
                                    $CI =& get_instance();
                                    if (isset($CI->webmodel)) {
                                        $serviceList = $CI->webmodel->serviceList();
                                    }
                                }

                                $curr_method = isset($this->router->method) ? $this->router->method : '';
                                $seg1 = isset($this->uri) ? $this->uri->segment(1) : '';
                                $seg2 = isset($this->uri) ? $this->uri->segment(2) : '';

                                $is_home = ($curr_method === 'index') || empty($seg1) || $seg1 === 'index' || ($seg1 === 'web' && empty($seg2));
                                $is_about = ($curr_method === 'about_us') || in_array($seg1, array('about-us', 'about_us'));
                                $is_services = in_array($curr_method, array('services', 'service_detail')) || in_array($seg1, array('services', 'service'));
                                $is_gallery = ($curr_method === 'gallery') || ($seg1 === 'gallery');
                                $is_testimonials = ($curr_method === 'testimonials') || ($seg1 === 'testimonials');
                                $is_contact = ($curr_method === 'contact_us') || in_array($seg1, array('contact-us', 'contact_us'));
                            ?>
                            <ul class="navbar-nav mr-auto" id="menu">
                                <li class="nav-item <?php echo $is_home ? 'active' : ''; ?>"><a class="nav-link <?php echo $is_home ? 'active' : ''; ?>" href="<?php echo base_url(); ?>">Home</a></li>
                                <li class="nav-item <?php echo $is_about ? 'active' : ''; ?>"><a class="nav-link <?php echo $is_about ? 'active' : ''; ?>" href="<?php echo base_url(); ?>about-us">About Us</a></li>
                                <li class="nav-item submenu <?php echo $is_services ? 'active' : ''; ?>"><a class="nav-link <?php echo $is_services ? 'active' : ''; ?>" href="<?php echo base_url(); ?>services">Our Services</a>
                                    <ul>
                                        <?php 
                                            if (!empty($serviceList)) {
                                                foreach ($serviceList as $sItem) {
                                                    $sToken = !empty($sItem->token) ? $sItem->token : $sItem->id;
                                                    $is_curr_sub = ($seg1 === 'service' && $seg2 == $sToken);
                                        ?>
                                            <li class="nav-item <?php echo $is_curr_sub ? 'active' : ''; ?>"><a class="nav-link <?php echo $is_curr_sub ? 'active' : ''; ?>" href="<?php echo base_url('service/' . $sToken); ?>"><?php echo htmlspecialchars($sItem->service_name); ?></a></li>
                                        <?php 
                                                }
                                            }
                                        ?>
                                    </ul>
                                </li>
                                <li class="nav-item <?php echo $is_gallery ? 'active' : ''; ?>"><a class="nav-link <?php echo $is_gallery ? 'active' : ''; ?>" href="<?php echo base_url(); ?>gallery">Gallery</a></li>
                                <li class="nav-item <?php echo $is_testimonials ? 'active' : ''; ?>"><a class="nav-link <?php echo $is_testimonials ? 'active' : ''; ?>" href="<?php echo base_url(); ?>testimonials">Testimonials</a></li>
                                <li class="nav-item <?php echo $is_contact ? 'active' : ''; ?>"><a class="nav-link <?php echo $is_contact ? 'active' : ''; ?>" href="<?php echo base_url(); ?>contact-us">Contact Us</a></li>
                            </ul>
                        </div>
                        <div class="header-contact-btn">
                            <a href="tel:<?php echo site_info('phone_tel'); ?>" class="header-contact-now"><img src="<?php echo base_url(); ?>themes/images/icon-phone.svg" alt="Kiara Battery Clinic Call"><?php echo site_info('phone'); ?></a>
                            <a href="javascript:void(0);" data-bs-target="#exampleModalToggle" data-bs-toggle="modal" class="btn-default">enquiry now</a>
                        </div>
					</div>
					<div class="navbar-toggle"></div>
				</div>
			</nav>
			<div class="responsive-menu"></div>
		</div>
	</header>