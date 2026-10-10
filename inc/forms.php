<?php
/**
 * Forms: "Book Appointment" and "Confirm Your Order".
 *
 * Every submission is
 *   1) saved in the admin under "Form Submissions", and
 *   2) emailed to the address in Customize → Clinic Settings.
 *
 * Spam protection: WordPress nonce + hidden honeypot field + minimum fill time.
 * TIP: install an SMTP plugin (e.g. WP Mail SMTP) so the emails are delivered reliably.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Field definitions ---------- */
function ohc_form_fields( $type ) {
	if ( 'order' === $type ) {
		$kits = array( '' => 'Select the kit you ordered' );
		foreach ( ohc_kits() as $slug => $k ) {
			$kits[ $slug ] = $k['name'] . ' – ' . $k['sub'];
		}
		return array(
			'full_name' => array( 'label' => 'Full Name', 'type' => 'text', 'required' => true, 'placeholder' => 'Enter full name', 'auto' => 'name' ),
			'email'     => array( 'label' => 'Email Address', 'type' => 'email', 'required' => true, 'placeholder' => 'Enter email address', 'auto' => 'email' ),
			'phone'     => array( 'label' => 'Phone Number', 'type' => 'tel', 'required' => true, 'placeholder' => 'Enter phone number', 'auto' => 'tel' ),
			'kit'       => array( 'label' => 'Kit Ordered', 'type' => 'select', 'required' => true, 'options' => $kits ),
			'address'   => array( 'label' => 'Shipping Address', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Street, city, state, ZIP', 'auto' => 'street-address' ),
		);
	}

	$services = array( '' => 'Not sure yet' );
	foreach ( ohc_services() as $slug => $s ) {
		$services[ $slug ] = $s['title'];
	}
	return array(
		'first_name' => array( 'label' => 'First Name', 'type' => 'text', 'required' => true, 'placeholder' => 'Enter first name', 'auto' => 'given-name', 'half' => true ),
		'last_name'  => array( 'label' => 'Last Name', 'type' => 'text', 'required' => true, 'placeholder' => 'Enter last name', 'auto' => 'family-name', 'half' => true ),
		'email'      => array( 'label' => 'Email', 'type' => 'email', 'required' => true, 'placeholder' => 'Enter email', 'auto' => 'email', 'half' => true ),
		'phone'      => array( 'label' => 'Phone Number', 'type' => 'tel', 'required' => false, 'placeholder' => 'Enter phone number', 'auto' => 'tel', 'half' => true ),
		'service'    => array( 'label' => 'Service of Interest', 'type' => 'select', 'required' => false, 'options' => $services ),
	);
}

function ohc_form_title( $type ) {
	return 'order' === $type ? 'Order Confirmation' : 'Appointment Request';
}

/* ---------- Render ---------- */
function ohc_form( $type = 'appointment', $button = '' ) {
	$type    = ( 'order' === $type ) ? 'order' : 'appointment';
	$fields  = ohc_form_fields( $type );
	$button  = $button ? $button : ( 'order' === $type ? 'Confirm Order' : 'Request Appointment' );
	$status  = isset( $_GET['ohc_status'], $_GET['ohc_form'] ) && $_GET['ohc_form'] === $type ? sanitize_key( $_GET['ohc_status'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$preset  = array();
	if ( 'order' === $type && isset( $_GET['kit'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$preset['kit'] = sanitize_key( $_GET['kit'] ); // phpcs:ignore WordPress.Security.NonceVerification
	}
	if ( 'appointment' === $type && isset( $_GET['service'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$preset['service'] = sanitize_key( $_GET['service'] ); // phpcs:ignore WordPress.Security.NonceVerification
	}

	ob_start();
	?>
	<form class="ohc-form" id="ohc-form-<?php echo esc_attr( $type ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
		<?php if ( 'sent' === $status ) : ?>
			<div class="ohc-form__msg ohc-form__msg--ok" role="status">
				<?php echo ohc_icon( 'check', 20 ); // phpcs:ignore ?>
				<span><?php echo 'order' === $type ? 'Thank you! Your order details were received. We’ll email you shipping updates.' : 'Thank you! Your request was received. Our patient care team will contact you shortly.'; ?></span>
			</div>
		<?php elseif ( 'error' === $status ) : ?>
			<div class="ohc-form__msg ohc-form__msg--err" role="alert">
				<?php echo ohc_icon( 'alert', 20 ); // phpcs:ignore ?>
				<span>Something went wrong. Please check the required fields and try again, or call us at <?php echo esc_html( ohc_opt( 'phone' ) ); ?>.</span>
			</div>
		<?php endif; ?>

		<div class="ohc-form__grid">
			<?php foreach ( $fields as $name => $f ) :
				$id    = 'ohc-' . $type . '-' . $name;
				$req   = ! empty( $f['required'] );
				$value = isset( $preset[ $name ] ) ? $preset[ $name ] : '';
				?>
				<div class="ohc-form__field<?php echo ! empty( $f['half'] ) ? ' ohc-form__field--half' : ''; ?>">
					<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $f['label'] ); ?><?php if ( $req ) : ?> <span class="ohc-req" aria-hidden="true">*</span><?php endif; ?></label>
					<?php if ( 'textarea' === $f['type'] ) : ?>
						<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="3" placeholder="<?php echo esc_attr( $f['placeholder'] ); ?>" <?php echo ! empty( $f['auto'] ) ? 'autocomplete="' . esc_attr( $f['auto'] ) . '"' : ''; ?> <?php echo $req ? 'required' : ''; ?>></textarea>
					<?php elseif ( 'select' === $f['type'] ) : ?>
						<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" <?php echo $req ? 'required' : ''; ?>>
							<?php foreach ( $f['options'] as $val => $label ) : ?>
								<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $value, $val ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php else : ?>
						<input id="<?php echo esc_attr( $id ); ?>" type="<?php echo esc_attr( $f['type'] ); ?>" name="<?php echo esc_attr( $name ); ?>" placeholder="<?php echo esc_attr( $f['placeholder'] ); ?>" <?php echo ! empty( $f['auto'] ) ? 'autocomplete="' . esc_attr( $f['auto'] ) . '"' : ''; ?> <?php echo $req ? 'required' : ''; ?>>
					<?php endif; ?>
					<span class="ohc-form__error" aria-live="polite"></span>
				</div>
			<?php endforeach; ?>
		</div>

		<?php /* Spam traps – hidden from people. */ ?>
		<div class="ohc-hp" aria-hidden="true">
			<label>Leave this field empty <input type="text" name="ohc_website" tabindex="-1" autocomplete="off"></label>
		</div>
		<input type="hidden" name="ohc_ts" value="<?php echo esc_attr( time() ); ?>">
		<input type="hidden" name="action" value="ohc_submit">
		<input type="hidden" name="ohc_form" value="<?php echo esc_attr( $type ); ?>">
		<input type="hidden" name="ohc_return" value="<?php echo esc_url( is_front_page() ? home_url( '/' ) : get_permalink( get_queried_object_id() ) ); ?>">
		<?php wp_nonce_field( 'ohc_submit_' . $type, 'ohc_nonce' ); ?>

		<button type="submit" class="ohc-btn ohc-btn--primary ohc-form__submit">
			<span><?php echo esc_html( $button ); ?></span><?php echo ohc_icon( 'arrow-right', 18 ); // phpcs:ignore ?>
		</button>
		<p class="ohc-form__privacy"><?php echo ohc_icon( 'lock', 14 ); // phpcs:ignore ?> Your information is kept confidential and is only used to contact you.</p>
	</form>
	<?php
	return ob_get_clean();
}

/* ---------- Handle submit ---------- */
function ohc_handle_submit() {
	$type   = ( isset( $_POST['ohc_form'] ) && 'order' === $_POST['ohc_form'] ) ? 'order' : 'appointment';
	$return = isset( $_POST['ohc_return'] ) ? esc_url_raw( wp_unslash( $_POST['ohc_return'] ) ) : home_url( '/' );
	$return = wp_validate_redirect( $return, home_url( '/' ) );

	$back = function ( $status ) use ( $return, $type ) {
		wp_safe_redirect( add_query_arg( array( 'ohc_status' => $status, 'ohc_form' => $type ), $return ) . '#ohc-form-' . $type );
		exit;
	};

	// Nonce.
	if ( ! isset( $_POST['ohc_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ohc_nonce'] ) ), 'ohc_submit_' . $type ) ) {
		$back( 'error' );
	}
	// Honeypot + time trap: silently "succeed" for bots.
	$ts = isset( $_POST['ohc_ts'] ) ? (int) $_POST['ohc_ts'] : 0;
	if ( ! empty( $_POST['ohc_website'] ) || ( time() - $ts ) < 3 ) {
		$back( 'sent' );
	}

	$data   = array();
	$fields = ohc_form_fields( $type );
	foreach ( $fields as $name => $f ) {
		$raw = isset( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : ''; // phpcs:ignore
		if ( 'email' === $f['type'] ) {
			$val = sanitize_email( $raw );
		} elseif ( 'textarea' === $f['type'] ) {
			$val = sanitize_textarea_field( $raw );
		} else {
			$val = sanitize_text_field( $raw );
		}
		if ( 'select' === $f['type'] && '' !== $val && ! array_key_exists( $val, $f['options'] ) ) {
			$val = '';
		}
		if ( ! empty( $f['required'] ) && '' === $val ) {
			$back( 'error' );
		}
		if ( 'email' === $f['type'] && '' !== $val && ! is_email( $val ) ) {
			$back( 'error' );
		}
		$data[ $name ] = mb_substr( $val, 0, 1000 );
	}

	// Readable labels for selects.
	$readable = array();
	foreach ( $fields as $name => $f ) {
		$v = $data[ $name ];
		if ( 'select' === $f['type'] && '' !== $v ) {
			$v = $f['options'][ $v ];
		}
		$readable[ $f['label'] ] = $v;
	}

	$name = 'order' === $type ? $data['full_name'] : trim( $data['first_name'] . ' ' . $data['last_name'] );

	// 1) Save in admin.
	$post_id = wp_insert_post( array(
		'post_type'   => 'ohc_submission',
		'post_status' => 'private',
		'post_title'  => ohc_form_title( $type ) . ' – ' . $name,
	) );
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_ohc_type', $type );
		update_post_meta( $post_id, '_ohc_fields', $readable );
		update_post_meta( $post_id, '_ohc_email', $data['email'] );
		update_post_meta( $post_id, '_ohc_phone', $data['phone'] );
	}

	// 2) Email the clinic.
	$to   = ohc_opt( 'notify_email' );
	$to   = is_email( $to ) ? $to : get_option( 'admin_email' );
	$body = ohc_form_title( $type ) . " from the website\n\n";
	foreach ( $readable as $label => $v ) {
		$body .= $label . ': ' . ( '' === $v ? '—' : $v ) . "\n";
	}
	$body .= "\nSubmitted: " . wp_date( 'M j, Y g:i a' ) . "\nView all: " . admin_url( 'edit.php?post_type=ohc_submission' ) . "\n";
	$headers = array( 'Reply-To: ' . $name . ' <' . $data['email'] . '>' );
	wp_mail( $to, '[Optimize Health] New ' . strtolower( ohc_form_title( $type ) ) . ' – ' . $name, $body, $headers );

	$back( 'sent' );
}
add_action( 'admin_post_nopriv_ohc_submit', 'ohc_handle_submit' );
add_action( 'admin_post_ohc_submit', 'ohc_handle_submit' );

/* ---------- Admin: "Form Submissions" ---------- */
add_action( 'init', function () {
	register_post_type( 'ohc_submission', array(
		'labels'          => array(
			'name'          => 'Form Submissions',
			'singular_name' => 'Form Submission',
			'menu_name'     => 'Form Submissions',
			'all_items'     => 'All Submissions',
			'edit_item'     => 'Submission',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 25,
		'supports'        => array( 'title' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

add_filter( 'manage_ohc_submission_posts_columns', function () {
	return array(
		'cb'        => '<input type="checkbox">',
		'title'     => 'Submission',
		'ohc_type'  => 'Form',
		'ohc_email' => 'Email',
		'ohc_phone' => 'Phone',
		'date'      => 'Date',
	);
} );

add_action( 'manage_ohc_submission_posts_custom_column', function ( $col, $post_id ) {
	if ( 'ohc_type' === $col ) {
		echo esc_html( ohc_form_title( get_post_meta( $post_id, '_ohc_type', true ) ) );
	} elseif ( 'ohc_email' === $col ) {
		$e = get_post_meta( $post_id, '_ohc_email', true );
		echo '<a href="mailto:' . esc_attr( $e ) . '">' . esc_html( $e ) . '</a>';
	} elseif ( 'ohc_phone' === $col ) {
		echo esc_html( get_post_meta( $post_id, '_ohc_phone', true ) );
	}
}, 10, 2 );

add_action( 'add_meta_boxes_ohc_submission', function () {
	add_meta_box( 'ohc_fields', 'Details', function ( $post ) {
		$fields = get_post_meta( $post->ID, '_ohc_fields', true );
		if ( ! is_array( $fields ) ) {
			echo '<p>No data.</p>';
			return;
		}
		echo '<table class="widefat striped"><tbody>';
		foreach ( $fields as $label => $v ) {
			echo '<tr><th style="width:200px">' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( '' === $v ? '—' : $v ) ) . '</td></tr>';
		}
		echo '</tbody></table>';
	}, 'ohc_submission', 'normal', 'high' );
} );
