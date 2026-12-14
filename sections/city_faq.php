<?php if ( ! defined( 'ABSPATH' ) ) exit;
$items = array_merge( mm_city_faq_items(), (array) ( $d['items'] ?? array() ) );
$d2 = array( 'title' => $d['title'] ?? '', 'items' => $items );
$d = $d2; include __DIR__ . '/faq.php';
