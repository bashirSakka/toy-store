<?php
/**
 * Contact form and newsletter signup.
 *
 * Both forms post to admin-post.php. Contact messages are saved as private
 * "Messages" in WP admin and emailed to the site admin; newsletter signups are
 * saved as "Subscribers". Saving them means nothing is lost when the host
 * can't send mail (a local Laragon install, for example).
 *
 * @package toyshop
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin-only post types for messages and subscribers.
 */
function toyshop_register_form_post_types() {
	$common = array(
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ), // Created by the forms only.
		'map_meta_cap'    => true,
		'supports'        => array( 'title', 'editor' ),
	);

	register_post_type(
		'toyshop_message',
		$common + array(
			'labels'    => array(
				'name'          => __( 'Messages', 'toyshop' ),
				'singular_name' => __( 'Message', 'toyshop' ),
				'edit_item'     => __( 'Message', 'toyshop' ),
			),
			'menu_icon' => 'dashicons-email-alt',
		)
	);

	register_post_type(
		'toyshop_subscriber',
		$common + array(
			'labels'    => array(
				'name'          => __( 'Subscribers', 'toyshop' ),
				'singular_name' => __( 'Subscriber', 'toyshop' ),
				'edit_item'     => __( 'Subscriber', 'toyshop' ),
			),
			'menu_icon' => 'dashicons-groups',
			'supports'  => array( 'title' ),
		)
	);
}
add_action( 'init', 'toyshop_register_form_post_types' );

/**
 * Sends the visitor back to the page the form was on, with a status flag.
 *
 * @param string $key    Query arg name.
 * @param string $value  Status.
 * @param string $anchor Element id to scroll to.
 */
function toyshop_form_redirect( $key, $value, $anchor ) {
	$back = wp_get_referer() ?: home_url( '/' );
	$back = remove_query_arg( array( 'contact', 'subscribed' ), $back );
	wp_safe_redirect( add_query_arg( $key, $value, $back ) . '#' . $anchor );
	exit;
}

/**
 * Handles the contact form.
 */
function toyshop_handle_contact() {
	if ( ! isset( $_POST['toyshop_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['toyshop_contact_nonce'] ), 'toyshop_contact' ) ) {
		toyshop_form_redirect( 'contact', 'error', 'contact-form' );
	}

	// Honeypot: people leave this hidden field empty, bots fill it in.
	if ( ! empty( $_POST['website'] ) ) {
		toyshop_form_redirect( 'contact', 'sent', 'contact-form' );
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$subject = sanitize_text_field( wp_unslash( $_POST['subject'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		toyshop_form_redirect( 'contact', 'invalid', 'contact-form' );
	}

	$subject = $subject ?: __( 'New message', 'toyshop' );
	$body    = sprintf( "%s: %s\n%s: %s\n%s: %s\n\n%s", __( 'Name', 'toyshop' ), $name, __( 'Email', 'toyshop' ), $email, __( 'Phone', 'toyshop' ), $phone ?: '-', $message );

	wp_insert_post(
		array(
			'post_type'    => 'toyshop_message',
			'post_status'  => 'private',
			'post_title'   => sprintf( '%s — %s', $subject, $name ),
			'post_content' => $body,
		)
	);

	wp_mail(
		get_option( 'admin_email' ),
		sprintf( '[%s] %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $subject ),
		$body,
		array( 'Reply-To: ' . $name . ' <' . $email . '>' )
	);

	toyshop_form_redirect( 'contact', 'sent', 'contact-form' );
}
add_action( 'admin_post_toyshop_contact', 'toyshop_handle_contact' );
add_action( 'admin_post_nopriv_toyshop_contact', 'toyshop_handle_contact' );

/**
 * Handles the newsletter signup.
 */
function toyshop_handle_subscribe() {
	if ( ! isset( $_POST['toyshop_subscribe_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['toyshop_subscribe_nonce'] ), 'toyshop_subscribe' ) ) {
		toyshop_form_redirect( 'subscribed', 'error', 'newsletter' );
	}

	$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	if ( ! is_email( $email ) ) {
		toyshop_form_redirect( 'subscribed', 'invalid', 'newsletter' );
	}

	$known = get_posts(
		array(
			'post_type'   => 'toyshop_subscriber',
			'post_status' => 'private',
			'title'       => $email,
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	if ( ! $known ) {
		wp_insert_post(
			array(
				'post_type'   => 'toyshop_subscriber',
				'post_status' => 'private',
				'post_title'  => $email,
			)
		);
	}

	toyshop_form_redirect( 'subscribed', 'yes', 'newsletter' );
}
add_action( 'admin_post_toyshop_subscribe', 'toyshop_handle_subscribe' );
add_action( 'admin_post_nopriv_toyshop_subscribe', 'toyshop_handle_subscribe' );

/**
 * Status message after a form was sent.
 *
 * @param string $key Query arg the handler set: contact or subscribed.
 */
function toyshop_form_notice( $key ) {
	$status = isset( $_GET[ $key ] ) ? sanitize_key( $_GET[ $key ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! $status ) {
		return;
	}

	$messages = array(
		'contact'    => array(
			'sent'    => array( 'success', __( 'Thanks! Your message was sent. We will get back to you soon.', 'toyshop' ) ),
			'invalid' => array( 'warning', __( 'Please fill in your name, a valid email address and a message.', 'toyshop' ) ),
			'error'   => array( 'danger', __( 'Something went wrong. Please reload the page and try again.', 'toyshop' ) ),
		),
		'subscribed' => array(
			'yes'     => array( 'success', __( 'Thanks for subscribing!', 'toyshop' ) ),
			'invalid' => array( 'warning', __( 'Please enter a valid email address.', 'toyshop' ) ),
			'error'   => array( 'danger', __( 'Something went wrong. Please reload the page and try again.', 'toyshop' ) ),
		),
	);

	if ( isset( $messages[ $key ][ $status ] ) ) {
		list( $type, $text ) = $messages[ $key ][ $status ];
		printf( '<div class="alert alert-%s rounded-4" role="status">%s</div>', esc_attr( $type ), esc_html( $text ) );
	}
}

/**
 * Newsletter signup form (shown in the dark band above the footer).
 */
function toyshop_newsletter_form() {
	toyshop_form_notice( 'subscribed' );
	?>
	<form class="input-group mb-3 position-relative" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="toyshop_subscribe">
		<?php wp_nonce_field( 'toyshop_subscribe', 'toyshop_subscribe_nonce' ); ?>
		<input type="email" name="email" required class="form-control subscirbe_input rounded-5 bg-transparent"
			placeholder="<?php esc_attr_e( 'Your Email Address', 'toyshop' ); ?>" aria-label="<?php esc_attr_e( 'Your Email Address', 'toyshop' ); ?>"
			autocomplete="email">
		<button class="btn bg-custom-primary subscribe_btn text-white hover-bg-orange rounded-5 position-absolute" type="submit">
			<?php esc_html_e( 'Subscribe Now', 'toyshop' ); ?>
		</button>
	</form>
	<?php
}
