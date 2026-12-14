<?php if ( ! defined( 'ABSPATH' ) ) exit;
$en = 'en' === mm_lang();
$sent = isset( $_GET['mm_sent'] ) && $_GET['mm_sent'] === $sid;
$err  = isset( $_GET['mm_err'] ) && $_GET['mm_err'] === $sid; ?>
<section class="sec" id="<?php echo esc_attr( $sid ); ?>"><div class="wrap split" style="align-items:start">
	<div data-reveal><?php echo mm_head( $d ); ?><?php if ( ! empty( $d['text'] ) ) : ?><p class="lead"><?php echo mm_txt( $d['text'] ); ?></p><?php endif; ?></div>
	<form class="form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-reveal>
		<?php if ( $sent ) : ?><div class="formmsg"><?php echo mm_txt( $d['thanks'] ?? ( $en ? 'Thank you! I will get back to you personally.' : 'Vielen Dank! Ich melde mich persönlich bei dir.' ) ); ?></div><?php endif; ?>
		<?php if ( $err ) : ?><div class="formmsg" style="background:#fde8e8"><?php echo $en ? 'Please fill in all required fields.' : 'Bitte fülle alle Pflichtfelder aus.'; ?></div><?php endif; ?>
		<input type="hidden" name="action" value="mm_form">
		<input type="hidden" name="mm_page" value="<?php echo (int) ( mm_is_city() ? mm_city_template_id() : get_queried_object_id() ); ?>">
		<input type="hidden" name="mm_sid" value="<?php echo esc_attr( $sid ); ?>">
		<input type="hidden" name="mm_back" value="<?php echo esc_url( mm_current_url() ); ?>">
		<input type="hidden" name="mm_subject" value="<?php echo esc_attr( mm_fill( $d['subject'] ?? 'Anfrage Website' ) ); ?>">
		<?php wp_nonce_field( 'mm_form', 'mm_nonce' ); ?>
		<label class="hp" aria-hidden="true">Website <input type="text" name="mm_hp" tabindex="-1" autocomplete="off"></label>
		<?php foreach ( (array) ( $d['fields'] ?? array() ) as $i => $f ) :
			$lab = mm_fill( $f['label'] ?? '' ); $req = 'yes' === ( $f['required'] ?? 'no' ); $nm = 'mm_f[' . $i . ']';
			$ph = esc_attr( $lab . ( $req ? ' *' : '' ) );
			switch ( $f['type'] ?? 'text' ) {
				case 'textarea': echo '<textarea name="' . esc_attr( $nm ) . '" rows="5" placeholder="' . $ph . '" aria-label="' . esc_attr( $lab ) . '"' . ( $req ? ' required' : '' ) . '></textarea>'; break;
				case 'select':
					echo '<select name="' . esc_attr( $nm ) . '" aria-label="' . esc_attr( $lab ) . '"' . ( $req ? ' required' : '' ) . '><option value="">' . esc_html( $lab ) . '</option>';
					foreach ( array_filter( array_map( 'trim', explode( '|', (string) ( $f['options'] ?? '' ) ) ) ) as $op ) echo '<option>' . esc_html( mm_fill( $op ) ) . '</option>';
					echo '</select>'; break;
				default: echo '<input type="' . esc_attr( $f['type'] ?? 'text' ) . '" name="' . esc_attr( $nm ) . '" placeholder="' . $ph . '" aria-label="' . esc_attr( $lab ) . '"' . ( $req ? ' required' : '' ) . '>';
			}
		endforeach; ?>
		<button class="btn" type="submit"><?php echo esc_html( mm_fill( $d['button'] ?? '' ) ?: ( $en ? 'Send' : 'Senden' ) ); ?></button>
	</form>
</div></section>
