<?php
/**
 * Update Popup Class
 *
 * @author  : Premio <contact@premio.io>
 * @license : GPL2
 * @package MyStickyElements
 */

if ( false === defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class MSE_SIGNUP_CLASS
 *
 * Handles signup modal status, update actions, and manages display configurations
 * for the My Sticky Elements plugin update-related content.
 */
class MSE_SIGNUP_CLASS {

	/**
	 * Option name used to store the update message for the "mysticky_element" feature.
	 *
	 * @var string
	 */
	private static $update_message_option = 'mysticky_element_update_message';

	/**
	 * Option name used to store the date for the next signup related to the "mysticky_element" feature.
	 *
	 * @var string
	 */
	private static $next_signup_date = 'mysticky_element_next_signup_date';

	/**
	 * Stores the status of the modal to be shown.
	 *
	 * @var string
	 */
	private static $show_modal_name = 'mysticky_element_show_signup_modal';

	/**
	 * Constructor method for the class.
	 *
	 * Initializes the MSE_UPDATE_POPUP_CONTENT constant with predefined array values
	 * containing plugin metadata, asset URLs, and visual elements.
	 * Also registers the WordPress AJAX callback for updating status.
	 *
	 * @return void
	 */
	public function __construct() {
		// ajax callback.
		add_action( 'wp_ajax_sticky_element_update_status', array( $this, 'update_status' ) );
	}//end __construct()


	/**
	 * Prepare signup dialog content and assets.
	 */
	public static function load_signup_settings() {
		if ( defined( 'MSE_UPDATE_POPUP_CONTENT' ) ) {
			return;
		}

		define(
			'MSE_UPDATE_POPUP_CONTENT',
			array(
				'plugin_name'        => esc_html__( 'My Sticky Elements', 'mystickyelements' ),
				'trust_user'         => esc_html__( 'Join the list 40,000+ users trust', 'mystickyelements' ),
				'website_owners'     => esc_html__( '40,000+', 'mystickyelements' ),
				'rating'             => esc_html__( '4.9/5 Rating', 'mystickyelements' ),
				'review'             => esc_html__( 'Based on 500+ Reviews', 'mystickyelements' ),
				'trust_user_img'     => MYSTICKYELEMENTS_URL . 'images/signup/user-trust.svg',
				'font_url'           => MYSTICKYELEMENTS_URL . 'fonts/Lato-Regular.woff',
				'background_image'   => MYSTICKYELEMENTS_URL . 'images/signup/premio-update-bg.svg',
				'shape_bottom'       => MYSTICKYELEMENTS_URL . 'images/signup/premio-update-bg-btm.png',
				'shape_bottom_right' => MYSTICKYELEMENTS_URL . 'images/signup/premio-update-bg-right.png',
				'mail_icon'          => MYSTICKYELEMENTS_URL . 'images/signup/mail-icon.svg',
				'user_icon'          => MYSTICKYELEMENTS_URL . 'images/signup/users.svg',
				'slash_icon'         => MYSTICKYELEMENTS_URL . 'images/signup/slash.svg',
				'star_icon'          => MYSTICKYELEMENTS_URL . 'images/signup/star.svg',
				'arrow_right'        => MYSTICKYELEMENTS_URL . 'images/signup/arrow-right.svg',
				'check_circle'       => MYSTICKYELEMENTS_URL . 'images/signup/check-circle.svg',
				'pre_loader'         => MYSTICKYELEMENTS_URL . 'images/signup/pre-loader.svg',
			)
		);
	}


	/**
	 * Checks the status of a modal and determines whether it should be displayed.
	 *
	 * This method evaluates various conditions, such as predefined options and the HTTP referrer,
	 * to decide if the modal should be shown. It may also update specific modal-related options
	 * based on the results of these checks.
	 *
	 * @return bool Returns true if the modal should be displayed; otherwise, false.
	 */
	public static function check_modal_status() {
		if ( '-1' === (string) get_option( self::$update_message_option ) || '2' === (string) get_option( self::$update_message_option ) ) {
			return false;
		}

		$referer = isset( $_SERVER['HTTP_REFERER'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_REFERER'] ) ) : '';

		if ( ! str_contains( $referer, 'my-sticky-elements' ) ) {
			$elements_widgets = MSE_Widget_Storage::get_widgets();

			if ( ! empty( $elements_widgets ) && false !== (bool) $elements_widgets ) {
				add_option( self::$show_modal_name, 1 );
			}
		}

		if ( get_option( self::$show_modal_name ) ) {
			$next_signup_date = get_option( self::$next_signup_date );
			if ( false === $next_signup_date ) {
				self::load_signup_settings();
				return true;
			} elseif ( $next_signup_date < gmdate( 'Y-m-d' ) ) {
					self::load_signup_settings();
					return true;
			}
		}

		return false;
	}

	/**
	 * Handles the AJAX request to update the status of the plugin.
	 *
	 * Verifies the nonce for security, processes the provided status and email,
	 * and executes specific actions based on the status, including sending data
	 * to an external API or updating WordPress options.
	 *
	 * @return void
	 */
	public function update_status() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( null, 403 );
		}

		check_ajax_referer( 'my_sticky_elements_update_nonce', 'nonce' );
		$status = isset( $_POST['status'] ) ? sanitize_text_field( wp_unslash( $_POST['status'] ) ) : '';
		if ( ! in_array( $status, array( '0', '1' ), true ) ) {
			wp_send_json_error( null, 400 );
		}

		if ( '1' === $status ) {
			$email = isset( $_POST['email'] ) && is_string( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
			if ( ! is_email( $email ) ) {
				wp_send_json_error( null, 400 );
			}
			update_option( self::$update_message_option, -1 );
			$url        = 'https://premioapps.com/premio/signup/email.php';
			$api_params = array(
				'plugin' => 'elements',
				'email'  => $email,
			);

			wp_safe_remote_post(
				$url,
				array(
					'body'      => $api_params,
					'timeout'   => 15,
					'sslverify' => true,
				)
			);
		} else {
			$next_date        = gmdate( 'Y-m-d', strtotime( '+7 days' ) );
			$next_signup_date = get_option( self::$next_signup_date );
			if ( false === $next_signup_date ) {
				add_option( self::$next_signup_date, $next_date );
			} else {
				update_option( self::$update_message_option, -1 );
			}
		}
		echo '1';
		die;
	}
}
new MSE_SIGNUP_CLASS();
