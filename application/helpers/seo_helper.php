<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Get SEO metadata for a page key merged with custom overrides
 */
if (!function_exists('get_seo_meta')) {
    function get_seo_meta($page_key = 'home', $custom_data = array()) {
        $CI =& get_instance();
        $CI->config->load('seo_config', TRUE);
        $seo_config = $CI->config->item('seo_config');

        $site_url = rtrim($seo_config['seo']['site_url'], '/') . '/';
        $site_name = $seo_config['seo']['site_name'];
        $default_og_image = $site_url . ltrim($seo_config['seo']['default_og_image'], '/');

        $pages = $seo_config['seo']['pages'];
        $page = isset($pages[$page_key]) ? $pages[$page_key] : $pages['home'];

        $title = !empty($custom_data['metaTitle']) ? $custom_data['metaTitle'] : (
            !empty($custom_data['title']) ? $custom_data['title'] : $page['title']
        );
        $description = !empty($custom_data['metaDescription']) ? $custom_data['metaDescription'] : (
            !empty($custom_data['description']) ? $custom_data['description'] : $page['description']
        );
        $keywords = !empty($custom_data['metaKeyword']) ? $custom_data['metaKeyword'] : (
            !empty($custom_data['keywords']) ? $custom_data['keywords'] : $page['keywords']
        );
        
        $canonical_slug = isset($custom_data['canonical']) ? $custom_data['canonical'] : $page['canonical'];
        $canonical = $canonical_slug === '' ? $site_url : $site_url . ltrim($canonical_slug, '/');

        $og_image = !empty($custom_data['og_image']) ? $custom_data['og_image'] : $default_og_image;
        if (strpos($og_image, 'http') !== 0) {
            $og_image = $site_url . ltrim($og_image, '/');
        }

        $og_type = !empty($custom_data['og_type']) ? $custom_data['og_type'] : $page['og_type'];
        $schema_type = !empty($custom_data['schema_type']) ? $custom_data['schema_type'] : $page['schema_type'];
        $robots = !empty($custom_data['robots']) ? $custom_data['robots'] : 'index, follow';

        // Breadcrumbs array
        $breadcrumbs = array(
            array('name' => 'Home', 'url' => $site_url)
        );
        if ($page_key !== 'home' && !empty($page['title'])) {
            $crumb_title = isset($custom_data['crumb_title']) ? $custom_data['crumb_title'] : trim(explode('|', $page['title'])[0]);
            $breadcrumbs[] = array('name' => $crumb_title, 'url' => $canonical);
        }

        return array(
            'page_key' => $page_key,
            'site_name' => $site_name,
            'site_url' => $site_url,
            'title' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
            'description' => htmlspecialchars($description, ENT_QUOTES, 'UTF-8'),
            'keywords' => htmlspecialchars($keywords, ENT_QUOTES, 'UTF-8'),
            'canonical' => $canonical,
            'og_image' => $og_image,
            'og_type' => $og_type,
            'schema_type' => $schema_type,
            'robots' => $robots,
            'breadcrumbs' => $breadcrumbs,
            'business_info' => seo_business_info($seo_config['seo']['business_info']),
            'aeo_questions' => isset($seo_config['seo']['aeo_questions']) ? $seo_config['seo']['aeo_questions'] : array()
        );
    }
}

/**
 * Render complete HTML SEO Head elements (title, meta, canonical, open graph, twitter)
 */
if (!function_exists('render_seo_tags')) {
    function render_seo_tags($meta) {
        $html = '';
        $html .= '	<title>' . $meta['title'] . '</title>' . "\n";
        $html .= '	<meta name="title" content="' . $meta['title'] . '">' . "\n";
        $html .= '	<meta name="description" content="' . $meta['description'] . '">' . "\n";
        $html .= '	<meta name="keywords" content="' . $meta['keywords'] . '">' . "\n";
        
        // Robots & Crawlers (max-image-preview:large enables Google Discover and large search thumbnails)
        $robots = $meta['robots'];
        if (strpos($robots, 'max-image-preview') === false && strpos($robots, 'noindex') === false) {
            $robots .= ', max-snippet:-1, max-image-preview:large, max-video-preview:-1';
        }
        $html .= '	<meta name="robots" content="' . $robots . '">' . "\n";
        $html .= '	<meta name="googlebot" content="' . $robots . '">' . "\n";
        $html .= '	<meta name="bingbot" content="' . $robots . '">' . "\n";
        $html .= '	<link rel="canonical" href="' . $meta['canonical'] . '">' . "\n";
        
        // Geo-Targeting / Local SEO (Coimbatore, Tamil Nadu)
        $html .= '	<meta name="geo.region" content="IN-TN">' . "\n";
        $html .= '	<meta name="geo.placename" content="Coimbatore">' . "\n";
        $html .= '	<meta name="geo.position" content="11.016647;76.950577">' . "\n";
        $html .= '	<meta name="ICBM" content="11.016647, 76.950577">' . "\n";
        $html .= '	<meta name="language" content="English">' . "\n";

        // Google Search Console verification if configured
        if (!empty($meta['business_info']['google_site_verification'])) {
            $html .= '	<meta name="google-site-verification" content="' . $meta['business_info']['google_site_verification'] . '">' . "\n";
        }
        
        // Open Graph (WhatsApp, Facebook, LinkedIn, iMessage)
        $html .= '	<meta property="og:site_name" content="' . $meta['site_name'] . '">' . "\n";
        $html .= '	<meta property="og:type" content="' . $meta['og_type'] . '">' . "\n";
        $html .= '	<meta property="og:url" content="' . $meta['canonical'] . '">' . "\n";
        $html .= '	<meta property="og:title" content="' . $meta['title'] . '">' . "\n";
        $html .= '	<meta property="og:description" content="' . $meta['description'] . '">' . "\n";
        $html .= '	<meta property="og:image" content="' . $meta['og_image'] . '">' . "\n";
        $html .= '	<meta property="og:image:secure_url" content="' . $meta['og_image'] . '">' . "\n";
        $html .= '	<meta property="og:image:type" content="image/jpeg">' . "\n";
        $html .= '	<meta property="og:image:width" content="1200">' . "\n";
        $html .= '	<meta property="og:image:height" content="630">' . "\n";
        $html .= '	<meta property="og:locale" content="en_IN">' . "\n";
        $html .= '	<meta property="og:locale:alternate" content="ta_IN">' . "\n";

        // Twitter / X Card
        $html .= '	<meta name="twitter:card" content="summary_large_image">' . "\n";
        $html .= '	<meta name="twitter:url" content="' . $meta['canonical'] . '">' . "\n";
        $html .= '	<meta name="twitter:title" content="' . $meta['title'] . '">' . "\n";
        $html .= '	<meta name="twitter:description" content="' . $meta['description'] . '">' . "\n";
        $html .= '	<meta name="twitter:image" content="' . $meta['og_image'] . '">' . "\n";

        return $html;
    }
}

/**
 * Render structured JSON-LD Schema.org scripts (Organization, LocalBusiness, BreadcrumbList, FAQPage, Service)
 */
if (!function_exists('render_schema_jsonld')) {
    function render_schema_jsonld($meta, $faq_items = null, $testimonial_items = null) {
        $b = $meta['business_info'];
        $site_url = $meta['site_url'];

        // 1. Organization Schema
        $org_schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $b['name'],
            'url' => $site_url,
            'logo' => $site_url . 'themes/images/logo.png',
            'contactPoint' => array(
                '@type' => 'ContactPoint',
                'telephone' => $b['phone'],
                'contactType' => 'customer service',
                'areaServed' => 'IN',
                'availableLanguage' => array('en', 'ta')
            ),
            'sameAs' => array_values($b['social'])
        );

        // 2. LocalBusiness / AutomotiveBusiness Schema
        $local_schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'AutomotiveBusiness',
            'name' => $b['name'],
            'image' => $meta['og_image'],
            '@id' => $site_url . '#localbusiness',
            'url' => $site_url,
            'telephone' => $b['phone'],
            'priceRange' => $b['price_range'],
            'address' => array(
                '@type' => 'PostalAddress',
                'streetAddress' => $b['street'],
                'addressLocality' => $b['locality'],
                'addressRegion' => $b['region'],
                'postalCode' => $b['postal_code'],
                'addressCountry' => $b['country']
            ),
            'geo' => array(
                '@type' => 'GeoCoordinates',
                'latitude' => 11.016647,
                'longitude' => 76.950577
            ),
            'openingHoursSpecification' => array(
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'),
                'opens' => '09:00',
                'closes' => '22:00'
            ),
            'areaServed' => $b['area_served'],
            'brand' => array_map(function($brand) { return array('@type' => 'Brand', 'name' => $brand); }, $b['brands_offered']),
            'knowsAbout' => array(
                'Car Battery Replacement',
                'Bike Battery Sales & Service',
                'Car & Bike Jump Starter Service',
                'Genset Battery Initialization & Service',
                'Lithium-Ion Battery Initialization, Service & Maintenance',
                'Home UPS & Inverter Installation',
                'Tubular Inverter Batteries',
                'Industrial Power Back-up Systems',
                'Rooftop Solar Panel Installation'
            ),
            'currenciesAccepted' => 'INR',
            'paymentAccepted' => 'Cash, Credit Card, Debit Card, UPI, Net Banking',
            'hasMap' => $b['google_maps']
        );

        // AggregateRating must reflect real, first-party review data only — never a
        // fixed/invented number. Computed here from the actual admin-managed testimonial
        // list (same reviews already shown with star icons on the page), and only added
        // when there is at least one genuine rated review.
        if (!empty($testimonial_items)) {
            $ratings = array();
            foreach ($testimonial_items as $t) {
                $star = is_object($t) ? (isset($t->star) ? (int) $t->star : null) : (isset($t['star']) ? (int) $t['star'] : null);
                if ($star >= 1 && $star <= 5) {
                    $ratings[] = $star;
                }
            }
            if (!empty($ratings)) {
                $local_schema['aggregateRating'] = array(
                    '@type' => 'AggregateRating',
                    'ratingValue' => (string) round(array_sum($ratings) / count($ratings), 1),
                    'reviewCount' => (string) count($ratings),
                    'bestRating' => '5',
                    'worstRating' => '1'
                );
            }
        }

        // 3. WebSite Schema (with Google Sitelinks Searchbox action)
        $website_schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $b['name'],
            'url' => $site_url,
            'potentialAction' => array(
                '@type' => 'SearchAction',
                'target' => array(
                    '@type' => 'EntryPoint',
                    'urlTemplate' => $site_url . 'services?q={search_term_string}'
                ),
                'query-input' => 'required name=search_term_string'
            )
        );

        // 4. BreadcrumbList Schema
        $breadcrumb_items = array();
        foreach ($meta['breadcrumbs'] as $idx => $crumb) {
            $breadcrumb_items[] = array(
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'name' => $crumb['name'],
                'item' => $crumb['url']
            );
        }
        $breadcrumb_schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $breadcrumb_items
        );

        // 5. FAQPage Schema for AEO
        // Always mirror the FAQs actually visible on THIS page (DB-driven $faqList /
        // $faqsList passed in from the controller/view), never a generic sitewide list —
        // Google requires FAQPage schema to match on-page content exactly.
        $faq_pairs = array();
        if (!empty($faq_items)) {
            foreach ($faq_items as $item) {
                if (is_object($item)) {
                    $q = isset($item->title) ? $item->title : '';
                    $a = isset($item->description) ? $item->description : '';
                } else {
                    $q = isset($item['question']) ? $item['question'] : (isset($item['q']) ? $item['q'] : '');
                    $a = isset($item['answer']) ? $item['answer'] : (isset($item['a']) ? $item['a'] : '');
                }
                $q = trim(strip_tags((string) $q));
                $a = trim(strip_tags((string) $a));
                if ($q === '' || $a === '') {
                    continue;
                }
                $faq_pairs[] = array('question' => $q, 'answer' => $a);
            }
        } elseif (!empty($meta['aeo_questions'])) {
            // Fallback only for pages with no page-specific FAQ block of their own
            $faq_pairs = $meta['aeo_questions'];
        }

        $faq_schema = null;
        if (!empty($faq_pairs)) {
            $main_entities = array();
            foreach ($faq_pairs as $q) {
                $main_entities[] = array(
                    '@type' => 'Question',
                    'name' => $q['question'],
                    'acceptedAnswer' => array(
                        '@type' => 'Answer',
                        'text' => $q['answer']
                    )
                );
            }
            $faq_schema = array(
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $main_entities
            );
        }

        $json_flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT;

        $html = '<script type="application/ld+json">' . "\n" . json_encode($org_schema, $json_flags) . "\n" . '</script>' . "\n";
        $html .= '<script type="application/ld+json">' . "\n" . json_encode($local_schema, $json_flags) . "\n" . '</script>' . "\n";
        $html .= '<script type="application/ld+json">' . "\n" . json_encode($website_schema, $json_flags) . "\n" . '</script>' . "\n";
        if (count($breadcrumb_items) > 1) {
            $html .= '<script type="application/ld+json">' . "\n" . json_encode($breadcrumb_schema, $json_flags) . "\n" . '</script>' . "\n";
        }
        if ($faq_schema) {
            $html .= '<script type="application/ld+json">' . "\n" . json_encode($faq_schema, $json_flags) . "\n" . '</script>' . "\n";
        }

        return $html;
    }
}

/**
 * Business contact details, read from the general_info table (Admin > Settings > General Information).
 * Falls back to seo_config business_info if the table/field is empty.
 *
 * site_info('phone')      display number        site_info('phone_tel')  +91XXXXXXXXXX for tel: links
 * site_info('phone_raw')  same, for JSON-LD     site_info('email'), ('address'), ('company_name')
 * site_info('whatsapp_link'), ('map_link'), ('iframe_link'),
 * site_info('facebook_link'|'instagram_link'|'youtube_link'|'twitter_link'|'linkedin_link')
 * Output is HTML-escaped; pass $raw = TRUE for the unescaped value.
 */
if (!function_exists('site_info_all')) {
    function site_info_all() {
        static $info = null;
        if ($info !== null) {
            return $info;
        }
        $CI =& get_instance();
        $CI->config->load('seo_config', TRUE);
        $seo = $CI->config->item('seo_config');
        $b = $seo['seo']['business_info'];

        $row = array();
        $q = $CI->db->query("SELECT * FROM general_info ORDER BY id ASC LIMIT 1");
        if ($q && $q->num_rows() > 0) {
            $row = (array) $q->row();
        }
        $pick = function ($key, $fallback = '') use ($row) {
            return (isset($row[$key]) && trim((string) $row[$key]) !== '') ? trim((string) $row[$key]) : $fallback;
        };

        $phone = $pick('mobile_number', $pick('phone_number', $b['phone']));
        $digits = preg_replace('/\D+/', '', $phone);
        if (strlen($digits) === 10) {
            $digits = '91' . $digits;
        }

        $info = array(
            'company_name'   => $pick('company_name', $b['name']),
            'phone'          => $phone,
            'phone_tel'      => '+' . $digits,
            'phone_raw'      => '+' . $digits,
            'email'          => $pick('email', $b['email']),
            'address'        => $pick('address'),
            'map_link'       => $pick('map_link', $b['google_maps']),
            'iframe_link'    => $pick('iframe_link'),
            'whatsapp_link'  => $pick('whatsapp_link', isset($b['social']['whatsapp']) ? $b['social']['whatsapp'] : ''),
            'instagram_link' => $pick('instagram_link', isset($b['social']['instagram']) ? $b['social']['instagram'] : ''),
            'facebook_link'  => $pick('facebook_link'),
            'youtube_link'   => $pick('youtube_link'),
            'twitter_link'   => $pick('twitter_link'),
            'linkedin_link'  => $pick('linkedin_link'),
        );
        return $info;
    }
}

if (!function_exists('site_info')) {
    function site_info($key, $raw = FALSE) {
        $info = site_info_all();
        $val = isset($info[$key]) ? $info[$key] : '';
        return $raw ? $val : htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
    }
}

/**
 * seo_config business_info with contact fields overridden by the General Information settings.
 */
if (!function_exists('seo_business_info')) {
    function seo_business_info($b) {
        $i = site_info_all();
        $b['phone'] = $i['phone'];
        $b['phone_raw'] = $i['phone_raw'];
        $b['email'] = $i['email'];
        $b['google_maps'] = $i['map_link'];
        $social = array();
        foreach (array('whatsapp' => 'whatsapp_link', 'instagram' => 'instagram_link', 'facebook' => 'facebook_link', 'youtube' => 'youtube_link', 'twitter' => 'twitter_link', 'linkedin' => 'linkedin_link') as $name => $key) {
            if ($i[$key] !== '') {
                $social[$name] = $i[$key];
            }
        }
        $b['social'] = $social;
        return $b;
    }
}
