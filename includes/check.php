<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/*
 * Sichtbarkeits-Check: prüft eine öffentliche Website auf die technischen Grundlagen
 * für Google und KI-Suchen. Ruft nur öffentliche Adressen ab (wp_safe_remote_get),
 * speichert keine Eingaben, nur einen gehashten IP-Zähler für die Begrenzung (1 Stunde).
 */

function mmc_check_txt( $key ) {
	$de = array(
		'https'    => array( 'Sichere Verbindung (HTTPS)', 'Die Seite sollte nur über https:// erreichbar sein. Google bevorzugt sichere Seiten.' ),
		'title'    => array( 'Seitentitel', 'Ein klarer Titel mit 20 bis 65 Zeichen, der sagt, was du anbietest und wo.' ),
		'desc'     => array( 'Meta-Beschreibung', 'Eine Beschreibung mit 70 bis 160 Zeichen. Sie erscheint als Text unter dem Link bei Google.' ),
		'h1'       => array( 'Eine Hauptüberschrift (H1)', 'Jede Seite braucht genau eine H1, die das Thema der Seite nennt.' ),
		'viewport' => array( 'Für Handys eingerichtet', 'Ohne Viewport-Angabe wird die Seite auf dem Handy verkleinert angezeigt.' ),
		'lang'     => array( 'Sprache angegeben', 'Das lang-Attribut sagt Google und KI-Tools, in welcher Sprache die Seite ist.' ),
		'canonical'=> array( 'Hauptadresse festgelegt (Canonical)', 'Verhindert, dass Google dieselbe Seite unter mehreren Adressen doppelt sieht.' ),
		'og'       => array( 'Vorschau für Social Media', 'Open-Graph-Titel und -Bild bestimmen, wie dein Link auf WhatsApp, LinkedIn & Co. aussieht.' ),
		'schema'   => array( 'Strukturierte Daten (Schema)', 'Maschinenlesbare Angaben zu Firma, Adresse und Leistungen. KI-Suchen und Google lesen sie direkt.' ),
		'business' => array( 'Firma als Unternehmen erkennbar', 'Schema vom Typ LocalBusiness oder Organization mit Name und Adresse fehlt.' ),
		'contact'  => array( 'Kontaktdaten auf der Seite', 'E-Mail oder Telefon als klickbaren Link anbieten, damit Menschen und KI dich erreichen.' ),
		'alt'      => array( 'Bildbeschreibungen (Alt-Text)', 'Mindestens 80 % der Bilder sollten beschreibende Alt-Texte haben.' ),
		'words'    => array( 'Genug Text', 'Mindestens 300 Wörter. Ohne Text wissen Google und KI nicht, wofür du stehst.' ),
		'faq'      => array( 'Fragen und Antworten', 'Häufige Fragen mit klaren Antworten werden von KI-Suchen gerne zitiert.' ),
		'index'    => array( 'Darf bei Google erscheinen', 'Die Seite ist auf «noindex» gestellt und wird deshalb nicht angezeigt.' ),
		'robots'   => array( 'robots.txt vorhanden', 'Eine robots.txt, die Suchmaschinen nicht aussperrt.' ),
		'sitemap'  => array( 'Sitemap vorhanden', 'Eine XML-Sitemap zeigt Google alle Seiten auf einen Blick.' ),
		'llms'     => array( 'llms.txt für KI-Tools', 'Eine kurze Textdatei, die KI-Tools erklärt, was deine Firma macht. Noch selten, aber ein Vorsprung.' ),
		'speed'    => array( 'Schnelle Antwort', 'Der Server sollte in unter 1,5 Sekunden antworten.' ),
	);
	$en = array(
		'https'    => array( 'Secure connection (HTTPS)', 'The site should only be reachable via https://. Google prefers secure sites.' ),
		'title'    => array( 'Page title', 'A clear title of 20 to 65 characters that says what you offer and where.' ),
		'desc'     => array( 'Meta description', 'A description of 70 to 160 characters. It appears under your link on Google.' ),
		'h1'       => array( 'One main heading (H1)', 'Every page needs exactly one H1 that names its topic.' ),
		'viewport' => array( 'Set up for mobile', 'Without a viewport tag the page is shown shrunk on phones.' ),
		'lang'     => array( 'Language set', 'The lang attribute tells Google and AI tools which language the page is in.' ),
		'canonical'=> array( 'Main address set (canonical)', 'Stops Google from seeing the same page twice under several addresses.' ),
		'og'       => array( 'Social media preview', 'Open Graph title and image decide how your link looks on WhatsApp, LinkedIn and others.' ),
		'schema'   => array( 'Structured data (schema)', 'Machine-readable facts about your business. AI search and Google read them directly.' ),
		'business' => array( 'Recognisable as a business', 'Schema of type LocalBusiness or Organization with name and address is missing.' ),
		'contact'  => array( 'Contact details on the page', 'Offer e-mail or phone as a clickable link so people and AI can reach you.' ),
		'alt'      => array( 'Image descriptions (alt text)', 'At least 80% of images should have descriptive alt text.' ),
		'words'    => array( 'Enough text', 'At least 300 words. Without text, Google and AI do not know what you stand for.' ),
		'faq'      => array( 'Questions and answers', 'Frequent questions with clear answers are often quoted by AI search.' ),
		'index'    => array( 'Allowed on Google', 'The page is set to noindex and will not be shown.' ),
		'robots'   => array( 'robots.txt present', 'A robots.txt that does not lock out search engines.' ),
		'sitemap'  => array( 'Sitemap present', 'An XML sitemap shows Google all pages at once.' ),
		'llms'     => array( 'llms.txt for AI tools', 'A short text file that tells AI tools what your business does. Still rare, so a head start.' ),
		'speed'    => array( 'Fast response', 'The server should answer in under 1.5 seconds.' ),
	);
	$set = 'en' === mm_lang() ? $en : $de;
	return $set[ $key ];
}

function mmc_check_msg( $key ) {
	$en = 'en' === mm_lang();
	$m = array(
		'invalid' => $en ? 'Please enter a valid web address, e.g. example.ch.' : 'Bitte eine gültige Webadresse eingeben, z. B. beispiel.ch.',
		'limit'   => $en ? 'You have reached the limit of checks for this hour. Please try again later.' : 'Du hast die Anzahl Checks für diese Stunde erreicht. Bitte später nochmals versuchen.',
		'fail'    => $en ? 'This website could not be loaded. Is the address correct and the site online?' : 'Diese Website konnte nicht geladen werden. Stimmt die Adresse und ist die Seite online?',
	);
	return $m[ $key ];
}

/** Adresse aus der Eingabe machen (nur http/https, öffentliche Domains) */
function mmc_check_normalize( $raw ) {
	$raw = trim( wp_unslash( (string) $raw ) );
	if ( '' === $raw || strlen( $raw ) > 300 ) return '';
	if ( ! preg_match( '#^https?://#i', $raw ) ) $raw = 'https://' . $raw;
	$url = esc_url_raw( $raw, array( 'http', 'https' ) );
	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( ! $url || ! $host || false === strpos( $host, '.' ) || filter_var( $host, FILTER_VALIDATE_IP ) ) return '';
	return $url;
}

function mmc_check_get( $url, $limit = 2097152 ) {
	return wp_safe_remote_get( $url, array(
		'timeout'             => 8,
		'redirection'         => 3,
		'limit_response_size' => $limit,
		'user-agent'          => 'MaarsenMedia-Check/1.0 (+' . home_url( '/' ) . ')',
	) );
}

function mmc_check_run( $url ) {
	$t0  = microtime( true );
	$res = mmc_check_get( $url );
	// Ohne https probieren, falls https nicht antwortet
	if ( is_wp_error( $res ) && 0 === strpos( $url, 'https://' ) ) {
		$url = 'http://' . substr( $url, 8 );
		$t0  = microtime( true );
		$res = mmc_check_get( $url );
	}
	$time = microtime( true ) - $t0;
	if ( is_wp_error( $res ) || (int) wp_remote_retrieve_response_code( $res ) >= 400 ) return null;

	$html  = (string) wp_remote_retrieve_body( $res );
	$final = $url;
	if ( isset( $res['http_response'] ) && is_object( $res['http_response'] ) && method_exists( $res['http_response'], 'get_response_object' ) ) {
		$final = (string) $res['http_response']->get_response_object()->url ?: $url;
	}
	$base = wp_parse_url( $final, PHP_URL_SCHEME ) . '://' . wp_parse_url( $final, PHP_URL_HOST );

	libxml_use_internal_errors( true );
	$doc = new DOMDocument();
	$doc->loadHTML( '<?xml encoding="UTF-8">' . $html, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR );
	libxml_clear_errors();
	$xp = new DOMXPath( $doc );
	$meta = function ( $q ) use ( $xp ) { $n = $xp->query( $q ); return $n->length ? trim( (string) $n->item( 0 )->getAttribute( 'content' ) ) : ''; };

	$title = $xp->query( '//title' );
	$title = $title->length ? trim( preg_replace( '/\s+/', ' ', $title->item( 0 )->textContent ) ) : '';
	$desc  = $meta( '//meta[translate(@name,"DESCRIPTON","descripton")="description"]' );
	$h1    = $xp->query( '//h1' )->length;
	$vp    = $xp->query( '//meta[@name="viewport"]' )->length > 0;
	$langA = $xp->query( '//html[@lang]' )->length > 0;
	$canon = $xp->query( '//link[@rel="canonical"]' )->length > 0;
	$og    = $meta( '//meta[@property="og:title"]' ) && $meta( '//meta[@property="og:image"]' );
	$robotsMeta = strtolower( $meta( '//meta[@name="robots"]' ) . ' ' . wp_remote_retrieve_header( $res, 'x-robots-tag' ) );
	$noindex = false !== strpos( $robotsMeta, 'noindex' );

	// Schema
	$types = array();
	foreach ( $xp->query( '//script[@type="application/ld+json"]' ) as $s ) {
		$j = json_decode( trim( $s->textContent ), true );
		if ( ! is_array( $j ) ) continue;
		$walk = function ( $node ) use ( &$walk, &$types ) {
			if ( ! is_array( $node ) ) return;
			foreach ( $node as $k => $v ) {
				if ( '@type' === $k ) { foreach ( (array) $v as $t ) if ( is_string( $t ) ) $types[] = strtolower( $t ); }
				elseif ( is_array( $v ) ) $walk( $v );
			}
		};
		$walk( $j );
	}
	$microdata = $xp->query( '//*[@itemtype]' )->length > 0;
	$hasSchema = $types || $microdata;
	$bizTypes  = array( 'organization', 'localbusiness', 'professionalservice', 'corporation', 'store', 'restaurant', 'medicalbusiness', 'homeandconstructionbusiness', 'automotivebusiness', 'legalservice', 'financialservice', 'lodgingbusiness', 'foodestablishment', 'healthandbeautybusiness', 'sportsactivitylocation' );
	$isBiz = (bool) array_intersect( $types, $bizTypes );
	$hasFaq = in_array( 'faqpage', $types, true );

	// Text (ohne Skripte, Styles, Navigation)
	foreach ( array( 'script', 'style', 'noscript', 'svg', 'template' ) as $tag ) {
		foreach ( iterator_to_array( $doc->getElementsByTagName( $tag ) ) as $n ) $n->parentNode->removeChild( $n );
	}
	$body  = $doc->getElementsByTagName( 'body' );
	$text  = $body->length ? preg_replace( '/\s+/u', ' ', $body->item( 0 )->textContent ) : '';
	$words = count( preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY ) );
	if ( ! $hasFaq ) {
		foreach ( $xp->query( '//h2|//h3|//h4|//summary|//dt|//button' ) as $h ) { if ( false !== strpos( $h->textContent, '?' ) ) { $hasFaq = true; break; } }
	}
	$contact = $xp->query( '//a[starts-with(@href,"mailto:") or starts-with(@href,"tel:")]' )->length > 0;

	$imgs = $xp->query( '//img' ); $withAlt = 0;
	foreach ( $imgs as $i ) { if ( trim( (string) $i->getAttribute( 'alt' ) ) !== '' || 'presentation' === $i->getAttribute( 'role' ) ) $withAlt++; }
	$altOk = 0 === $imgs->length || $withAlt / $imgs->length >= 0.8;

	// Dateien auf dem Server
	$rob = mmc_check_get( $base . '/robots.txt', 102400 );
	$robTxt = ( ! is_wp_error( $rob ) && 200 === (int) wp_remote_retrieve_response_code( $rob ) ) ? (string) wp_remote_retrieve_body( $rob ) : '';
	$robOk = '' !== $robTxt;
	$star = false; $prevAgent = false;
	foreach ( preg_split( '/\r\n|\r|\n/', $robTxt ) as $line ) {
		$line = strtolower( trim( preg_replace( '/#.*/', '', $line ) ) );
		if ( '' === $line ) continue;
		if ( 0 === strpos( $line, 'user-agent:' ) ) { $a = trim( substr( $line, 11 ) ); $star = $prevAgent ? ( $star || '*' === $a ) : '*' === $a; $prevAgent = true; continue; }
		$prevAgent = false;
		if ( $star && preg_match( '#^disallow:\s*/$#', $line ) ) { $robOk = false; break; }
	}
	$sitemap = (bool) preg_match( '/^\s*sitemap:/im', $robTxt );
	if ( ! $sitemap ) {
		foreach ( array( '/sitemap.xml', '/sitemap_index.xml', '/wp-sitemap.xml' ) as $p ) {
			$r = mmc_check_get( $base . $p, 204800 );
			if ( ! is_wp_error( $r ) && 200 === (int) wp_remote_retrieve_response_code( $r ) && false !== stripos( (string) wp_remote_retrieve_body( $r ), '<' ) ) { $sitemap = true; break; }
		}
	}
	$ll = mmc_check_get( $base . '/llms.txt', 102400 );
	$llms = ! is_wp_error( $ll ) && 200 === (int) wp_remote_retrieve_response_code( $ll ) && false === stripos( (string) wp_remote_retrieve_header( $ll, 'content-type' ), 'html' );

	$tl = function_exists( 'mb_strlen' ) ? mb_strlen( $title ) : strlen( $title );
	$dl = function_exists( 'mb_strlen' ) ? mb_strlen( $desc ) : strlen( $desc );

	// key => array( Gewicht, Status: 2 gut, 1 teilweise, 0 fehlt )
	$r = array(
		'index'    => array( 8, $noindex ? 0 : 2 ),
		'https'    => array( 5, 0 === strpos( $final, 'https://' ) ? 2 : 0 ),
		'title'    => array( 8, '' === $title ? 0 : ( $tl >= 20 && $tl <= 65 ? 2 : 1 ) ),
		'desc'     => array( 8, '' === $desc ? 0 : ( $dl >= 70 && $dl <= 160 ? 2 : 1 ) ),
		'h1'       => array( 6, 1 === $h1 ? 2 : ( $h1 > 1 ? 1 : 0 ) ),
		'words'    => array( 8, $words >= 300 ? 2 : ( $words >= 120 ? 1 : 0 ) ),
		'viewport' => array( 5, $vp ? 2 : 0 ),
		'schema'   => array( 9, $hasSchema ? 2 : 0 ),
		'business' => array( 8, $isBiz ? 2 : 0 ),
		'contact'  => array( 5, $contact ? 2 : 0 ),
		'faq'      => array( 5, $hasFaq ? 2 : 0 ),
		'alt'      => array( 4, $altOk ? 2 : 1 ),
		'sitemap'  => array( 5, $sitemap ? 2 : 0 ),
		'robots'   => array( 3, $robOk ? 2 : ( $robTxt ? 0 : 1 ) ),
		'canonical'=> array( 3, $canon ? 2 : 0 ),
		'og'       => array( 4, $og ? 2 : 0 ),
		'lang'     => array( 2, $langA ? 2 : 0 ),
		'speed'    => array( 3, $time < 1.5 ? 2 : ( $time < 3 ? 1 : 0 ) ),
		'llms'     => array( 1, $llms ? 2 : 0 ),
	);
	$sum = 0; $max = 0; $items = array();
	foreach ( $r as $k => $v ) {
		$max += $v[0]; $sum += $v[0] * $v[1] / 2;
		$t = mmc_check_txt( $k );
		$items[] = array( 'key' => $k, 'state' => $v[1], 'label' => $t[0], 'tip' => $t[1] );
	}
	usort( $items, function ( $a, $b ) { return $a['state'] <=> $b['state']; } );
	return array( 'score' => (int) round( 100 * $sum / $max ), 'url' => $final, 'items' => $items );
}

function mmc_check_ajax() {
	if ( ! check_ajax_referer( 'mmc_check', 'nonce', false ) ) wp_send_json_error( array( 'msg' => mmc_check_msg( 'fail' ) ), 403 );
	$url = mmc_check_normalize( $_POST['url'] ?? '' );
	if ( ! $url ) wp_send_json_error( array( 'msg' => mmc_check_msg( 'invalid' ) ), 400 );

	$cache = 'mmc_chk_' . md5( strtolower( $url ) . mm_lang() );
	$hit = get_transient( $cache );
	if ( is_array( $hit ) ) wp_send_json_success( $hit );

	$ip  = (string) ( $_SERVER['REMOTE_ADDR'] ?? '' );
	$rl  = 'mmc_chk_rl_' . md5( wp_salt( 'nonce' ) . $ip );
	$cnt = (int) get_transient( $rl );
	if ( $cnt >= 10 ) wp_send_json_error( array( 'msg' => mmc_check_msg( 'limit' ) ), 429 );
	set_transient( $rl, $cnt + 1, HOUR_IN_SECONDS );

	$out = mmc_check_run( $url );
	if ( ! $out ) wp_send_json_error( array( 'msg' => mmc_check_msg( 'fail' ) ), 422 );
	set_transient( $cache, $out, 30 * MINUTE_IN_SECONDS );
	wp_send_json_success( $out );
}
add_action( 'wp_ajax_mmc_check', 'mmc_check_ajax' );
add_action( 'wp_ajax_nopriv_mmc_check', 'mmc_check_ajax' );
