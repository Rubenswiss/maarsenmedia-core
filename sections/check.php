<?php if ( ! defined( 'ABSPATH' ) ) exit;
$en = 'en' === mm_lang();
?>
<section class="sec" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap split chk">
	<div data-reveal><?php echo mm_head( $d ); ?><p class="lead"><?php echo mm_txt( $d['text'] ?? '' ); ?></p>
		<form class="chk-form" data-check data-ajax="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" data-nonce="<?php echo esc_attr( wp_create_nonce( 'mmc_check' ) ); ?>" data-gauge="<?php echo esc_attr( $sid ); ?>-g" novalidate>
			<label class="sr" for="<?php echo esc_attr( $sid ); ?>-u"><?php echo $en ? 'Your website' : 'Deine Website'; ?></label>
			<input id="<?php echo esc_attr( $sid ); ?>-u" name="url" type="text" inputmode="url" autocomplete="url" placeholder="<?php echo $en ? 'your-website.ch' : 'deine-website.ch'; ?>" required>
			<button class="btn" type="submit"><?php echo esc_html( mm_fill( $d['btn_label'] ?? ( $en ? 'Check now' : 'Jetzt prüfen' ) ) ); ?></button>
		</form>
		<p class="chk-status" role="status" aria-live="polite" data-wait="<?php echo $en ? 'Checking … this takes up to 20 seconds.' : 'Wird geprüft … das dauert bis zu 20 Sekunden.'; ?>"></p>
	</div>
	<div class="chk-gauge" data-reveal><div class="gauge" id="<?php echo esc_attr( $sid ); ?>-g" style="--v:0"><strong>–</strong></div></div>
	<div class="chk-result" hidden>
		<p class="chk-url"></p>
		<ul class="chk-list" data-labels="<?php echo esc_attr( wp_json_encode( $en ? array( 'Missing', 'Partly', 'OK' ) : array( 'Fehlt', 'Teilweise', 'Gut' ) ) ); ?>"></ul>
		<?php if ( ! empty( $d['note'] ) ) : ?><p class="chk-note"><?php echo mm_txt( $d['note'] ); ?></p><?php endif; ?>
		<?php if ( ! empty( $d['cta_label'] ) ) echo mm_btn( $d['cta_label'], $d['cta_url'] ?? '' ); ?>
	</div>
</div></section>
