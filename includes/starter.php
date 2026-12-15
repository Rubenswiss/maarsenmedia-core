<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/*
 * Startpaket: legt alle Seiten (DE + EN) mit den bisherigen Adressen und
 * Beispiel-Bausteinen an. Bestehende Seiten werden nie überschrieben.
 * Alle Texte sind Beispieltexte zum Ersetzen.
 */

function mmc_s( $type, $data ) { return array( 'type' => $type, 'data' => $data ); }
function mmc_items( $rows, $keys ) {
	return array_map( function ( $r ) use ( $keys ) { return array_combine( array_slice( $keys, 0, count( $r ) ), $r ) + array_fill_keys( $keys, '' ); }, $rows );
}
function mmc_faq( $en ) {
	return mmc_items( $en ? array(
		array( 'What does a website cost?', 'It depends on the scope. After a short call you get a clear quote.' ),
		array( 'How long does it take?', 'A one-pager is usually online within a few weeks, larger websites take longer.' ),
		array( 'Can I edit texts myself?', 'Yes, you edit all content in simple fields in the backend.' ),
	) : array(
		array( 'Was kostet eine Website?', 'Das hängt vom Umfang ab. Nach einem kurzen Gespräch bekommst du eine klare Offerte.' ),
		array( 'Wie lange dauert es?', 'Ein Onepager ist meist in wenigen Wochen online, grössere Websites entsprechend länger.' ),
		array( 'Kann ich Texte selbst ändern?', 'Ja, alle Inhalte pflegst du über einfache Felder im Backend.' ),
	), array( 'q', 'a' ) );
}
function mmc_form_fields( $en, $extra = array() ) {
	$f = array(
		array( 'label' => $en ? 'Name' : 'Name', 'type' => 'text', 'options' => '', 'required' => 'yes' ),
		array( 'label' => $en ? 'E-mail' : 'E-Mail', 'type' => 'email', 'options' => '', 'required' => 'yes' ),
	);
	foreach ( $extra as $e ) $f[] = $e;
	$f[] = array( 'label' => $en ? 'Message' : 'Nachricht', 'type' => 'textarea', 'options' => '', 'required' => 'no' );
	return $f;
}

function mmc_starter_pages() {
	$P = array();
	// [key, de-slug, de-title, de-parent-key, en-slug, en-title, en-parent-key, callback(en)]
	$P[] = array( 'home', 'start', 'Start', '', 'en', 'Home', '', function ( $en ) { return array(
		mmc_s( 'start_hero', array( 'kicker' => 'Social Media · Websites · SEO & GEO', 'title' => $en ? 'Content that *sticks*.' : 'Content, der *hängen* bleibt.',
			'lead' => $en ? 'Reels, posts and websites for small businesses in the Solothurn region. Planned, filmed and built by me.' : 'Reels, Posts und Websites für KMU in der Region Solothurn. Geplant, gefilmt und umgesetzt von mir.',
			'btn_label' => $en ? 'Start a project' : 'Projekt anfragen', 'btn_url' => $en ? '/en/contact/' : '/kontakt/',
			'btn2_label' => $en ? 'See work' : 'Arbeiten ansehen', 'btn2_url' => $en ? '/en/social-media-content/' : '/social-media-content/',
			'phones' => mmc_items( array( array( 0, 'Reel 9:16' ), array( 0, 'Reel 9:16' ), array( 0, 'Post 4:5' ) ), array( 'media', 'hint' ) ),
			'words' => "Reels\nPosts\nStories\nWebsites\nOnepager\nSEO\nGEO\n" . ( $en ? 'Social media management' : 'Social Media Betreuung' ) ) ),
		mmc_s( 'cards', array( 'kicker' => $en ? 'Services' : 'Leistungen', 'title' => $en ? 'What I do for you.' : 'Was ich für dich mache.', 'style' => 'light', 'images' => 'yes', 'items' => mmc_items( array(
			array( 'Social Media & Content', $en ? 'Reels, posts and management that fit your brand.' : 'Reels, Posts und Betreuung, die zur Marke passen.', $en ? '/en/social-media-content/' : '/social-media-content/' ),
			array( 'Websites', $en ? 'One-pagers, company websites and custom solutions.' : 'Onepager, Unternehmenswebsites und individuelle Lösungen.', $en ? '/en/websites/' : '/websites/' ),
			array( 'SEO & GEO', $en ? 'Be found on Google and in AI answers like ChatGPT.' : 'Gefunden werden bei Google und in KI-Antworten wie ChatGPT.', $en ? '/en/seo-geo/' : '/seo-geo/' ),
		), array( 'title', 'text', 'url', 'button', 'media' ) ) ) ),
		mmc_s( 'stack', array( 'kicker' => $en ? 'Formats' : 'Formate', 'title' => $en ? 'Built for every screen.' : 'Gebaut für jeden Bildschirm.', 'items' => array( array(), array(), array() ) ) ),
		mmc_s( 'features', array( 'title' => $en ? 'How I *work*.' : 'So *arbeite* ich.', 'items' => mmc_items( $en ? array(
			array( 'One contact', 'From the idea to after go-live you always talk to me.' ), array( 'No jargon', 'I explain what I do and why.' ), array( 'Goals, not gimmicks', 'Every page should bring enquiries, not just look good.' ),
		) : array(
			array( 'Ein Ansprechpartner', 'Von der Idee bis nach dem Go-live sprichst du immer mit mir.' ), array( 'Kein Fachchinesisch', 'Ich erkläre, was ich mache und warum.' ), array( 'Ziele statt Spielereien', 'Jede Seite soll Anfragen bringen, nicht nur gut aussehen.' ),
		), array( 'title', 'text' ) ) ) ),
		mmc_s( 'split', array( 'kicker' => $en ? 'About me' : 'Über mich', 'title' => $en ? 'Behind Maarsen Media is one person *&* many connections.' : 'Hinter Maarsen Media steckt eine Person *&* viele Verbindungen.',
			'text' => $en ? 'You have one fixed contact: me. And if a project needs more, I bring in the right people from my network.' : 'Du hast einen festen Ansprechpartner: mich. Und wenn ein Projekt mehr braucht, hole ich die passenden Leute aus meinem Netzwerk dazu.',
			'btn_label' => $en ? 'More about me' : 'Mehr über mich', 'btn_url' => $en ? '/en/about-me/' : '/ueber-mich/' ) ),
		mmc_s( 'review', array( 'kicker' => $en ? 'Client voice' : 'Kundenstimme', 'quote' => '', 'name' => '' ) ),
		mmc_s( 'cta', array( 'title' => $en ? "Let's talk about\nyour project." : "Lass uns über dein\nProjekt reden.", 'text' => $en ? 'Tell me briefly what you have in mind. I will get back to you personally.' : 'Schreib mir kurz, was du vorhast. Ich melde mich persönlich.' ) ),
		mmc_s( 'faq', array( 'title' => $en ? 'Frequently asked questions' : 'Häufige Fragen', 'items' => mmc_faq( $en ) ) ),
	); } );

	$web_cards = function ( $en ) { return mmc_items( array(
		array( 'Onepager', $en ? 'Everything important on one page.' : 'Alles Wichtige auf einer Seite.', $en ? '/en/websites/onepager/' : '/websites/onepager/' ),
		array( $en ? 'Company website' : 'Für Unternehmen', $en ? 'Multi-page, with booking, shop or menu.' : 'Mehrseitig, mit Buchung, Shop oder Menü.', $en ? '/en/websites/company-website/' : '/websites/unternehmenswebsite/' ),
		array( $en ? 'Custom solution' : 'Individuelle Lösung', $en ? 'For ideas without a template.' : 'Für Ideen ohne Vorlage.', $en ? '/en/websites/individual-solution/' : '/websites/individuelle-loesung/' ),
	), array( 'title', 'text', 'url', 'button', 'media' ) ); };
	$support = function ( $en ) { return mmc_s( 'support', array( 'kicker' => $en ? 'After launch' : 'Nach dem Launch', 'title' => $en ? 'It goes on after go-live.' : 'Nach dem Go-live geht’s weiter.',
		'text' => $en ? 'Updates, backups, small changes: support keeps your website running.' : 'Updates, Backups, kleine Anpassungen: Im Support ist das enthalten, damit deine Website läuft.',
		'items' => mmc_items( $en ? array( array( 'Updates & security' ), array( 'Daily backups' ), array( 'Small text changes' ), array( 'Personal contact' ) ) : array( array( 'Updates & Sicherheit' ), array( 'Tägliche Backups' ), array( 'Kleine Textänderungen' ), array( 'Persönlicher Kontakt' ) ), array( 'title' ) ) ) ); };
	$refs = function ( $en, $title = '' ) { return mmc_s( 'refs', array( 'kicker' => $en ? 'References' : 'Referenzen', 'title' => $title ?: ( $en ? 'Selected projects' : 'Ausgewählte Projekte' ), 'items' => array() ) ); };

	$P[] = array( 'websites', 'websites', 'Websites', '', 'websites', 'Websites', 'home', function ( $en ) use ( $web_cards, $support, $refs ) { return array(
		mmc_s( 'hero', array( 'kicker' => 'Websites', 'title' => $en ? 'Websites that get *found*.' : 'Websites, die *gefunden* werden.', 'lead' => $en ? 'From one-pager to custom solution: fast, clear and strong on every device.' : 'Vom Onepager bis zur individuellen Lösung: schnell, klar und auf allen Geräten stark.', 'btn_label' => $en ? 'Request a website' : 'Website anfragen', 'btn_url' => $en ? '/en/contact/' : '/kontakt/' ) ),
		mmc_s( 'cards', array( 'kicker' => $en ? 'Offers' : 'Angebote', 'title' => $en ? 'Which website fits?' : 'Welche Website passt?', 'style' => 'light', 'images' => 'yes', 'items' => $web_cards( $en ) ) ),
		mmc_s( 'features', array( 'kicker' => $en ? 'Foundation' : 'Grundlage', 'title' => $en ? 'What every website from me includes.' : 'Was jede Website von mir mitbringt.', 'items' => mmc_items( $en ? array( array( 'Every device', 'Clean on phone, tablet and desktop.' ), array( 'Fast', 'Short loading times.' ), array( 'Ready for Google', 'Structure, meta data, sitemap.' ), array( 'Easy to extend', 'New pages from existing sections.' ) ) : array( array( 'Auf allen Geräten', 'Sauber auf Handy, Tablet und Desktop.' ), array( 'Schnell', 'Kurze Ladezeiten ohne Ballast.' ), array( 'Für Google bereit', 'Struktur, Meta-Daten, Sitemap.' ), array( 'Einfach erweiterbar', 'Neue Seiten aus bestehenden Bausteinen.' ) ), array( 'title', 'text' ) ) ) ),
		$refs( $en ), $support( $en ),
		mmc_s( 'cta', array( 'title' => $en ? 'Planning a new website?' : 'Neue Website geplant?' ) ),
		mmc_s( 'faq', array( 'title' => $en ? 'Questions about websites' : 'Fragen zu Websites', 'items' => mmc_faq( $en ) ) ),
	); } );

	$P[] = array( 'onepager', 'onepager', 'Onepager', 'websites', 'onepager', 'One-pager', 'websites', function ( $en ) use ( $support ) { return array(
		mmc_s( 'hero', array( 'kicker' => 'Websites · Onepager', 'title' => $en ? 'One page. Everything in it.' : 'Eine Seite. Alles drin.', 'lead' => $en ? 'Ideal for freelancers, coaches, galleries and small businesses.' : 'Ideal für Selbstständige, Coaches, Galerien und kleine Betriebe.', 'btn_label' => $en ? 'Request one-pager' : 'Onepager anfragen', 'btn_url' => $en ? '/en/websites/onepager/performance-one-pager/' : '/websites/onepager/leistung-onepager/' ) ),
		mmc_s( 'demo_tabs', array( 'kicker' => $en ? 'Examples' : 'Beispiele', 'title' => $en ? 'This is how your one-pager can look.' : 'So kann dein Onepager aussehen.', 'items' => mmc_items( array( array( 'Demo Galerie' ), array( 'Demo Coach' ), array( 'Demo Restaurant' ) ), array( 'label', 'media' ) ) ) ),
		mmc_s( 'steps', array( 'kicker' => $en ? 'Process' : 'Ablauf', 'title' => $en ? 'Online in four steps.' : 'In vier Schritten online.', 'items' => mmc_items( $en ? array( array( 'Call', 'We clarify goal, content and style.' ), array( 'Draft', 'You see the page before it goes live.' ), array( 'Polish', 'Texts, images, details.' ), array( 'Launch', 'The page goes online incl. Google basics.' ) ) : array( array( 'Gespräch', 'Wir klären Ziel, Inhalte und Stil.' ), array( 'Entwurf', 'Du siehst die Seite, bevor sie live ist.' ), array( 'Feinschliff', 'Texte, Bilder, Details.' ), array( 'Launch', 'Die Seite geht online, inklusive Google-Grundlagen.' ) ), array( 'title', 'text' ) ) ) ),
		$support( $en ),
		mmc_s( 'cta', array( 'title' => $en ? 'Your one-pager in a few weeks.' : 'Dein Onepager in wenigen Wochen.', 'btn_url' => $en ? '/en/websites/onepager/performance-one-pager/' : '/websites/onepager/leistung-onepager/' ) ),
		mmc_s( 'faq', array( 'title' => $en ? 'Questions about the one-pager' : 'Fragen zum Onepager', 'items' => mmc_faq( $en ) ) ),
	); } );

	$P[] = array( 'unternehmen', 'unternehmenswebsite', 'Unternehmenswebsite', 'websites', 'company-website', 'Company website', 'websites', function ( $en ) use ( $support, $refs ) { return array(
		mmc_s( 'hero', array( 'kicker' => $en ? 'Websites · Companies' : 'Websites · Unternehmen', 'title' => $en ? 'Websites for companies, shops and restaurants.' : 'Website für Unternehmen, Shops und Gastronomie.', 'lead' => $en ? 'Multi-page, with online booking, shop or menu.' : 'Mehrseitig, mit Online-Buchung, Shop oder Speisekarte.', 'btn_label' => $en ? 'Request' : 'Anfragen', 'btn_url' => $en ? '/en/websites/company-website/performance-company/' : '/websites/unternehmenswebsite/leistung-unternehmen/' ) ),
		mmc_s( 'cards', array( 'kicker' => $en ? 'Options' : 'Möglichkeiten', 'title' => $en ? 'What your website can do.' : 'Was deine Website kann.', 'style' => 'light', 'images' => 'no', 'items' => mmc_items( $en ? array( array( 'Present your company', 'Services, team, contact.' ), array( 'Online booking', 'For salons, practices, coaches.' ), array( 'E-commerce', 'Sell products online.' ), array( 'Restaurants', 'Menu, opening hours, reservations.' ) ) : array( array( 'Unternehmen präsentieren', 'Leistungen, Team, Kontakt.' ), array( 'Termine online buchen', 'Für Salons, Praxen, Coaches.' ), array( 'E-Commerce', 'Produkte online verkaufen.' ), array( 'Gastronomie', 'Menü, Öffnungszeiten, Reservation.' ) ), array( 'title', 'text', 'url', 'button', 'media' ) ) ) ),
		mmc_s( 'features', array( 'kicker' => $en ? 'Foundation' : 'Grundlage', 'title' => $en ? 'Technically clean.' : 'Technisch sauber gebaut.', 'items' => mmc_items( $en ? array( array( 'Responsive', 'Every device.' ), array( 'Fast', 'Optimised images.' ), array( 'Clear guidance', 'Short way to the enquiry.' ), array( 'Secure', 'Updates and backups.' ) ) : array( array( 'Auf allen Geräten', 'Responsive.' ), array( 'Schnelle Ladezeiten', 'Optimierte Bilder.' ), array( 'Klare Nutzerführung', 'Der Weg zur Anfrage ist kurz.' ), array( 'Sicher', 'Updates und Backups.' ) ), array( 'title', 'text' ) ) ) ),
		$support( $en ), $refs( $en ),
		mmc_s( 'faq', array( 'title' => $en ? 'Questions about company websites' : 'Fragen zur Unternehmenswebsite', 'items' => mmc_faq( $en ) ) ),
	); } );

	$P[] = array( 'individuell', 'individuelle-loesung', 'Individuelle Lösung', 'websites', 'individual-solution', 'Individual solution', 'websites', function ( $en ) { return array(
		mmc_s( 'hero', array( 'kicker' => $en ? 'Websites · Custom' : 'Websites · Individuell', 'title' => $en ? 'For ideas without a template.' : 'Für Ideen ohne Vorlage.', 'lead' => $en ? 'Own functions, interfaces or platforms.' : 'Eigene Funktionen, Schnittstellen oder Plattformen.', 'btn_label' => $en ? 'Describe project' : 'Projekt beschreiben', 'btn_url' => '#mm-s1' ) ),
		mmc_s( 'form', array( 'kicker' => $en ? 'Request' : 'Anfrage', 'title' => $en ? 'Describe your idea.' : 'Beschreib deine Idee.', 'text' => $en ? 'Briefly describe your idea, I will get back to you personally.' : 'Beschreib kurz deine Idee, ich melde mich persönlich.', 'subject' => $en ? 'Custom solution' : 'Individuelle Lösung', 'fields' => mmc_form_fields( $en, array( array( 'label' => $en ? 'Type of project' : 'Art des Projekts', 'type' => 'select', 'options' => $en ? 'Platform|Interface|Portal|Other' : 'Plattform|Schnittstelle|Portal|Anderes', 'required' => 'no' ) ) ), 'button' => '', 'thanks' => '' ) ),
		mmc_s( 'faq', array( 'title' => $en ? 'Questions about custom solutions' : 'Fragen zur individuellen Lösung', 'items' => mmc_faq( $en ) ) ),
	); } );

	$request = function ( $de_title, $en_title, $de_sub ) { return function ( $en ) use ( $de_title, $en_title, $de_sub ) { return array(
		mmc_s( 'form', array( 'kicker' => $en ? 'Request' : 'Anfrage', 'title' => $en ? $en_title : $de_title, 'text' => $en ? 'Fill in the form, I will get back to you within 1–2 working days.' : 'Füll das Formular aus, ich melde mich innert 1–2 Arbeitstagen.', 'subject' => $de_sub, 'fields' => mmc_form_fields( $en, array( array( 'label' => $en ? 'Company' : 'Firma', 'type' => 'text', 'options' => '', 'required' => 'no' ), array( 'label' => $en ? 'Phone' : 'Telefon', 'type' => 'tel', 'options' => '', 'required' => 'no' ) ) ), 'button' => '', 'thanks' => '' ) ),
	); }; };
	$P[] = array( 'req_onepager', 'leistung-onepager', 'Onepager anfragen', 'onepager', 'performance-one-pager', 'Request one-pager', 'onepager', $request( 'Onepager anfragen', 'Request a one-pager', 'Onepager-Anfrage' ) );
	$P[] = array( 'req_unternehmen', 'leistung-unternehmen', 'Unternehmenswebsite anfragen', 'unternehmen', 'performance-company', 'Request company website', 'unternehmen', $request( 'Unternehmenswebsite anfragen', 'Request a company website', 'Anfrage Unternehmenswebsite' ) );

	$P[] = array( 'social', 'social-media-content', 'Social Media & Content', '', 'social-media-content', 'Social media & content', 'home', function ( $en ) use ( $refs ) { return array(
		mmc_s( 'hero', array( 'kicker' => 'Social Media & Content', 'title' => $en ? 'Content that looks like *you*.' : 'Content, der nach *dir* aussieht.', 'lead' => $en ? 'Reels, posts and stories, planned and produced.' : 'Reels, Posts und Stories, geplant und umgesetzt.', 'btn_label' => $en ? 'Request services' : 'Leistungen anfragen', 'btn_url' => $en ? '/en/contact/' : '/kontakt/' ) ),
		mmc_s( 'stack', array( 'kicker' => $en ? 'Formats' : 'Formate', 'title' => $en ? 'Reels, posts, stories.' : 'Reels, Posts, Stories.', 'items' => array( array(), array(), array() ) ) ),
		mmc_s( 'cards', array( 'kicker' => $en ? 'Services' : 'Leistungen', 'title' => $en ? 'Content or management?' : 'Content oder Betreuung?', 'style' => 'light', 'images' => 'yes', 'items' => mmc_items( array(
			array( 'Performance & Content', $en ? 'I plan and produce your content.' : 'Ich plane und produziere deine Inhalte.', $en ? '/en/social-media-content/social-media-performance-content/' : '/social-media-content/leistung-social-media-content/' ),
			array( 'Social Media Support', $en ? 'Ongoing management of your channels.' : 'Laufende Betreuung deiner Kanäle.', $en ? '/en/social-media-content/social-media-support/' : '/social-media-content/leistung-social-media-support/' ),
		), array( 'title', 'text', 'url', 'button', 'media' ) ) ) ),
		$refs( $en ),
		mmc_s( 'regions', array( 'kicker' => $en ? 'Regions' : 'Regionen', 'title' => $en ? 'Social media agency in your region' : 'Social Media Agentur in deiner Region', 'lead' => '', 'type' => 'social' ) ),
		mmc_s( 'faq', array( 'title' => $en ? 'Questions about social media & content' : 'Fragen zu Social Media & Content', 'items' => mmc_faq( $en ) ) ),
	); } );
	$P[] = array( 'req_content', 'leistung-social-media-content', 'Social Media Content anfragen', 'social', 'social-media-performance-content', 'Request content', 'social', $request( 'Content anfragen', 'Request content', 'Anfrage Social Media Content' ) );
	$P[] = array( 'req_support', 'leistung-social-media-support', 'Social Media Support anfragen', 'social', 'social-media-support', 'Request social media support', 'social', $request( 'Social Media Support anfragen', 'Request social media support', 'Anfrage Social Media Support' ) );

	$P[] = array( 'seo', 'seo-geo', 'SEO & GEO', '', 'seo-geo', 'SEO & GEO', 'home', function ( $en ) { return array(
		mmc_s( 'hero', array( 'kicker' => 'SEO & GEO', 'title' => $en ? 'Get found. On Google *and* in ChatGPT.' : 'Gefunden werden. Bei Google *und* in ChatGPT.', 'lead' => $en ? 'SEO gets you into Google search, GEO into the answers of ChatGPT, Perplexity and Google AI Overviews.' : 'SEO bringt dich in die Google-Suche, GEO in die Antworten von ChatGPT, Perplexity und Google AI Overviews. Ich kümmere mich um beides.', 'btn_label' => $en ? 'Request check' : 'Check anfragen', 'btn_url' => '#mm-s6' ) ),
		mmc_s( 'cards', array( 'kicker' => $en ? 'Services' : 'Leistungen', 'title' => $en ? 'Three building blocks, one goal.' : 'Drei Bausteine, ein Ziel.', 'style' => 'light', 'images' => 'no', 'items' => mmc_items( $en ? array( array( 'SEO', 'Technology, content and local search.' ), array( 'GEO', 'Content and data that AI assistants understand and cite.' ), array( 'Monitoring', 'Ongoing check of rankings and AI answers.' ) ) : array( array( 'SEO', 'Technik, Inhalte und lokale Suche, damit Google dich zeigt.' ), array( 'GEO', 'Inhalte und Daten, die KI-Assistenten verstehen und zitieren.' ), array( 'Monitoring', 'Laufende Kontrolle von Rankings und KI-Antworten.' ) ), array( 'title', 'text', 'url', 'button', 'media' ) ) ) ),
		mmc_s( 'chat', array( 'kicker' => 'Demo', 'title' => $en ? 'What does ChatGPT say about you?' : 'Was antwortet ChatGPT über dich?', 'question' => $en ? 'Which web agency in Solothurn can you recommend?' : 'Welche Webagentur in Solothurn kannst du empfehlen?', 'answer' => $en ? 'Unfortunately I have no reliable information about that.' : 'Ich habe dazu leider keine verlässlichen Informationen.' ) ),
		mmc_s( 'check', array( 'kicker' => $en ? 'Self-test' : 'Selbsttest', 'title' => $en ? 'Your visibility check.' : 'Dein Sichtbarkeits-Check.', 'text' => $en ? 'Enter your website and see in a few seconds what Google and AI search need from it, and what is missing.' : 'Gib deine Website ein und sieh in wenigen Sekunden, was Google und KI-Suchen von ihr brauchen und was noch fehlt.', 'btn_label' => $en ? 'Check now' : 'Jetzt prüfen', 'note' => $en ? 'The check looks at the technical basics on your home page. How often AI tools actually recommend you, I check by hand.' : 'Der Check prüft die technischen Grundlagen deiner Startseite. Wie oft KI-Tools dich wirklich empfehlen, prüfe ich von Hand.', 'cta_label' => $en ? 'Talk it through with me' : 'Ergebnis mit mir besprechen', 'cta_url' => '#mm-s6' ) ),
		mmc_s( 'steps', array( 'kicker' => $en ? 'Process' : 'Ablauf', 'title' => $en ? 'How I proceed.' : 'So gehe ich vor.', 'items' => mmc_items( $en ? array( array( 'Analysis', 'Where do you stand?' ), array( 'Plan', 'Which pages and terms matter most.' ), array( 'Implementation', 'Technology, texts, listings, links.' ), array( 'Control', 'Monthly report.' ) ) : array( array( 'Analyse', 'Wo stehst du bei Google und in KI-Antworten?' ), array( 'Plan', 'Welche Seiten und Begriffe den grössten Unterschied machen.' ), array( 'Umsetzung', 'Technik, Texte, Einträge und Verlinkungen.' ), array( 'Kontrolle', 'Monatliche Auswertung, was sich bewegt hat.' ) ), array( 'title', 'text' ) ) ) ),
		mmc_s( 'faq', array( 'title' => $en ? 'Questions about SEO & GEO' : 'Fragen zu SEO & GEO', 'items' => mmc_items( $en ? array( array( 'What is GEO?', 'Generative Engine Optimization: making sure AI assistants know and recommend your company.' ), array( 'How fast will I see results?', 'SEO usually takes a few months. First improvements are often visible earlier.' ) ) : array( array( 'Was ist GEO?', 'Generative Engine Optimization: Optimierung dafür, dass KI-Assistenten deine Firma kennen und empfehlen.' ), array( 'Wie schnell sehe ich Resultate?', 'SEO braucht meist einige Monate. Erste Verbesserungen sind oft früher sichtbar.' ) ), array( 'q', 'a' ) ) ) ),
		mmc_s( 'form', array( 'kicker' => $en ? 'Request' : 'Anfrage', 'title' => $en ? 'Request a visibility check' : 'Sichtbarkeits-Check anfragen', 'text' => $en ? 'Company name and website are enough to start.' : 'Firmenname und Website reichen für den Start.', 'subject' => 'SEO & GEO Check', 'fields' => mmc_form_fields( $en, array( array( 'label' => $en ? 'Company' : 'Firma', 'type' => 'text', 'options' => '', 'required' => 'yes' ), array( 'label' => 'Website', 'type' => 'text', 'options' => '', 'required' => 'no' ) ) ), 'button' => '', 'thanks' => '' ) ),
	); } );

	$P[] = array( 'regionen', 'regionen', 'Regionen', '', 'regions', 'Regions', 'home', function ( $en ) { return array(
		mmc_s( 'regions', array( 'kicker' => $en ? 'Regions' : 'Regionen', 'title' => $en ? 'Web design in your region' : 'Webdesign in deiner Region', 'lead' => $en ? 'I work for small businesses all over Switzerland. Find the page for your region here.' : 'Ich arbeite für KMU in der ganzen Schweiz. Hier findest du die Seite zu deiner Region.', 'type' => 'web' ) ),
		mmc_s( 'cta', array( 'title' => $en ? "Let's talk about\nyour project." : "Lass uns über dein\nProjekt reden." ) ),
	); } );

	$P[] = array( 'about', 'ueber-mich', 'Über mich', '', 'about-me', 'About me', 'home', function ( $en ) use ( $refs ) { return array(
		mmc_s( 'hero', array( 'kicker' => $en ? 'About me' : 'Über mich', 'title' => $en ? "Hi, I'm Ruben." : 'Hi, ich bin Ruben.', 'lead' => $en ? 'I run Maarsen Media in Gerlafingen.' : 'Ich bin Ruben Maarsen und führe Maarsen Media in Gerlafingen.' ) ),
		mmc_s( 'split', array( 'kicker' => $en ? 'Mission' : 'Mission', 'title' => $en ? 'Why I do this.' : 'Warum ich das mache.', 'text' => $en ? 'Your own text about why you do Maarsen Media.' : 'Hier kommt dein eigener Text dazu, warum du Maarsen Media machst.', 'reverse' => 'left' ) ),
		mmc_s( 'split', array( 'kicker' => $en ? 'Personal' : 'Persönlich', 'title' => $en ? 'Away from the screen.' : 'Abseits vom Bildschirm.', 'text' => $en ? 'A few sentences about you.' : 'Ein paar Sätze zu dir: was dich antreibt, was du sonst machst.', 'reverse' => 'right' ) ),
		$refs( $en, $en ? 'Own projects' : 'Eigene Projekte' ),
		mmc_s( 'cta', array( 'title' => $en ? "Let's talk about\nyour project." : "Lass uns über dein\nProjekt reden." ) ),
	); } );

	$P[] = array( 'kontakt', 'kontakt', 'Kontakt', '', 'contact', 'Contact', 'home', function ( $en ) { return array(
		mmc_s( 'form', array( 'kicker' => $en ? 'Contact' : 'Kontakt', 'title' => $en ? 'Tell me about your project.' : 'Erzähl mir von deinem Projekt.', 'text' => 'Maarsen Media · Artmattstrasse 24, 4563 Gerlafingen', 'subject' => $en ? 'Contact' : 'Kontakt', 'fields' => mmc_form_fields( $en, array( array( 'label' => $en ? 'What is it about?' : 'Worum geht es?', 'type' => 'select', 'options' => $en ? 'Social media|Website|SEO & GEO|Other' : 'Social Media|Website|SEO & GEO|Anderes', 'required' => 'no' ) ) ), 'button' => '', 'thanks' => '' ) ),
	); } );

	$legal = function () { return array(); };
	$P[] = array( 'impressum', 'impressum', 'Impressum', '', 'imprint', 'Imprint', 'home', $legal );
	$P[] = array( 'datenschutz', 'datenschutzerklaerung', 'Datenschutzerklärung', '', 'privacy-policy', 'Privacy policy', 'home', $legal );
	$P[] = array( 'agb', 'agb', 'AGB', '', 'terms', 'Terms', 'home', $legal );
	$P[] = array( 'blog', 'blog', 'Blog', '', '', '', '', $legal );

	$P[] = array( 'tpl_web', 'vorlage-webdesign-stadt', 'Vorlage: Webdesign {stadt}', '', 'template-web-design-city', 'Template: Web design {city}', 'home', function ( $en ) use ( $web_cards ) {
		return array(
			mmc_s( 'city_hero', array( 'kicker' => $en ? 'Web design {stadt}' : 'Website erstellen lassen in {stadt}', 'title' => $en ? 'Web design {stadt}' : 'Webdesign {stadt}', 'lead' => '', 'btn_label' => $en ? 'Free first call' : 'Kostenloses Erstgespräch', 'btn_url' => $en ? '/en/contact/' : '/kontakt/' ) ),
			mmc_s( 'city_text', array( 'kicker' => '{stadt}', 'title' => $en ? 'Local, personal, close by.' : 'Lokal, persönlich, in der Nähe.' ) ),
			mmc_s( 'cards', array( 'kicker' => $en ? 'Services in {stadt}' : 'Leistungen in {stadt}', 'title' => $en ? 'Websites for companies in {stadt}' : 'Websites für Unternehmen in {stadt}', 'style' => 'light', 'images' => 'yes', 'items' => $web_cards( $en ) ) ),
			mmc_s( 'city_faq', array( 'title' => $en ? 'Questions about web design in {stadt}' : 'Fragen zu Webdesign in {stadt}', 'items' => array() ) ),
			mmc_s( 'cta', array( 'title' => $en ? 'Website for your company in {stadt}?' : 'Website für deine Firma in {stadt}?' ) ),
			mmc_s( 'city_links', array( 'kicker' => $en ? 'Other regions' : 'Andere Regionen' ) ),
		);
	} );
	$P[] = array( 'tpl_social', 'vorlage-social-stadt', 'Vorlage: Social Media {stadt}', '', 'template-social-city', 'Template: Social media {city}', 'home', function ( $en ) {
		return array(
			mmc_s( 'city_hero', array( 'kicker' => $en ? 'Social media agency {stadt}' : 'Social Media Agentur {stadt}', 'title' => $en ? 'Content for {stadt}' : 'Content für {stadt}', 'lead' => '', 'btn_label' => $en ? 'Free first call' : 'Kostenloses Erstgespräch', 'btn_url' => $en ? '/en/contact/' : '/kontakt/' ) ),
			mmc_s( 'stack', array( 'kicker' => $en ? 'Formats' : 'Formate', 'title' => $en ? 'Reels and posts from {stadt}.' : 'Reels und Posts aus {stadt}.', 'items' => array( array(), array(), array() ) ) ),
			mmc_s( 'city_text', array( 'kicker' => '{stadt}', 'title' => $en ? 'Filmed on site.' : 'Vor Ort gefilmt.' ) ),
			mmc_s( 'city_faq', array( 'title' => $en ? 'Questions about social media in {stadt}' : 'Fragen zu Social Media in {stadt}', 'items' => array() ) ),
			mmc_s( 'cta', array( 'title' => $en ? 'Content for your company in {stadt}?' : 'Content für deine Firma in {stadt}?' ) ),
			mmc_s( 'city_links', array( 'kicker' => $en ? 'Other regions' : 'Andere Regionen' ) ),
		);
	} );
	return $P;
}

function mmc_create_starter_pages() {
	$ids = array( 'de' => array(), 'en' => array() );
	$created = 0;
	// Mit MM Mehrsprachigkeit nur Deutsch anlegen, Englisch macht die Massenübersetzung
	$langs = mmc_ext_i18n() ? array( 'de' ) : array( 'de', 'en' );
	foreach ( $langs as $lang ) {
		foreach ( mmc_starter_pages() as $p ) {
			list( $key, $slug_de, $title_de, $par_de, $slug_en, $title_en, $par_en, $cb ) = $p;
			$en = 'en' === $lang;
			$slug = $en ? $slug_en : $slug_de;
			if ( ! $slug ) continue;
			$parent_key = $en ? $par_en : $par_de;
			$parent = $parent_key ? ( $ids[ $lang ][ $parent_key ] ?? 0 ) : 0;
			if ( $en && 'home' === $key ) $parent = 0;
			$existing = get_posts( array( 'post_type' => 'page', 'name' => $slug, 'post_parent' => $parent, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
			if ( $existing ) { $ids[ $lang ][ $key ] = $existing[0]; continue; }
			$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $en ? $title_en : $title_de, 'post_name' => $slug, 'post_parent' => $parent ) );
			if ( ! $id || is_wp_error( $id ) ) continue;
			$ids[ $lang ][ $key ] = $id;
			$secs = $cb( $en );
			if ( $secs ) update_post_meta( $id, '_mm_sections', $secs );
			if ( 0 === strpos( $key, 'tpl_' ) ) update_post_meta( $id, '_mm_noindex', '1' );
			$created++;
		}
	}
	foreach ( $ids['de'] as $k => $id ) {
		if ( ! empty( $ids['en'][ $k ] ) ) {
			update_post_meta( $id, '_mm_tr', $ids['en'][ $k ] );
			update_post_meta( $ids['en'][ $k ], '_mm_tr', $id );
		}
	}
	if ( ! empty( $ids['de']['home'] ) ) { update_option( 'show_on_front', 'page' ); update_option( 'page_on_front', $ids['de']['home'] ); }
	if ( ! empty( $ids['de']['blog'] ) ) update_option( 'page_for_posts', $ids['de']['blog'] );
	$o = get_option( 'mmc_settings', array() );
	foreach ( array( 'tpl_web' => 'de', 'tpl_social' => 'de' ) as $k => $l ) {
		if ( empty( $o[ $k ] ) && ! empty( $ids['de'][ $k ] ) ) $o[ $k ] = $ids['de'][ $k ];
		if ( empty( $o[ $k . '_en' ] ) && ! empty( $ids['en'][ $k ] ) ) $o[ $k . '_en' ] = $ids['en'][ $k ];
	}
	update_option( 'mmc_settings', $o );
	update_option( 'permalink_structure', '/%postname%/' );
	update_option( 'mmc_flush', 1 );
	return $created;
}

add_action( 'admin_post_mmc_starter', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'mmc_starter' ) ) wp_die( 'No permission' );
	$n = mmc_create_starter_pages();
	wp_safe_redirect( admin_url( 'admin.php?page=mmc-settings&mmc_created=' . $n ) );
	exit;
} );

add_action( 'mmc_settings_top', function () {
	if ( isset( $_GET['mmc_created'] ) ) echo '<div class="notice notice-success"><p>' . (int) $_GET['mmc_created'] . ' pages created.</p></div>';
	echo '<div class="card" style="max-width:none"><h2>Starter pages</h2><p>Creates all pages with the previous addresses (German + English; with MM Mehrsprachigkeit active only German – then run its bulk translation) and example sections, sets the front page, the blog page and the city templates. Existing pages are never overwritten.</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="mmc_starter">';
	wp_nonce_field( 'mmc_starter' );
	submit_button( 'Create starter pages', 'secondary', 'submit', false );
	echo '</form></div>';
} );
