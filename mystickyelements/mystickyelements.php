<?php
/**
 * My Sticky Elements plugin bootstrap.
 *
 * @package MyStickyElements
 *
 * Plugin Name: My Sticky Elements
 * Plugin URI: https://premio.io/
 * Description: My Sticky Elements is simple yet very effective plugin. It is perfect to fill out usually unused side space on webpages with some additional messages, videos, social widgets ...
 * Version: 2.4.3
 * Author: Premio
 * Author URI: https://premio.io/
 * Domain Path: /languages
 * License: GPLv3
 */

defined( 'ABSPATH' ) || die( 'Cannot access pages directly.' );

define( 'MYSTICKYELEMENTS_URL', plugins_url( '/', __FILE__ ) );  // Define Plugin URL.
define( 'MYSTICKYELEMENTS_PATH', plugin_dir_path( __FILE__ ) );  // Define Plugin Directory Path.
define( 'MYSTICKYELEMENTS_BASE', plugin_basename( __FILE__ ) );
define( 'MY_STICKY_ELEMENT_VERSION', '2.4.3' );

require_once MYSTICKYELEMENTS_PATH . 'class-mse-widget-storage.php';
require_once MYSTICKYELEMENTS_PATH . 'class-mse-widget-post-sync.php';
MSE_Widget_Post_Sync::init();

/*
 * redirect my sticky element setting page after plugin activated
 */
add_action( 'activated_plugin', 'mystickyelement_activation_redirect' );
/**
 * Queue the settings redirect after activation.
 *
 * @param string $plugin Activated plugin basename.
 */
function mystickyelement_activation_redirect( $plugin ) {

	if ( plugin_basename( __FILE__ ) === $plugin ) {
		if ( ! defined( 'DOING_AJAX' ) ) {
			add_option( 'mse_redirect', 1 );
		}
	}
}

if ( ! function_exists( 'check_for_mse_redirect' ) ) {
	/**
	 * Open the dashboard or first widget editor after activation.
	 */
	function check_for_mse_redirect() {
		if ( ! defined( 'DOING_AJAX' ) ) {
			if ( get_option( 'mse_redirect' ) ) {
				delete_option( 'mse_redirect' );
				$mystickyelements_contact_form = MSE_Widget_Storage::get( 'contact_form' );
				$mystickyelements_widgets      = MSE_Widget_Storage::get_widgets();
				if ( $mystickyelements_widgets && $mystickyelements_contact_form ) {
					wp_safe_redirect( admin_url( 'admin.php?page=my-sticky-elements' ) );
				} else {
					wp_safe_redirect( admin_url( 'admin.php?page=my-sticky-elements&widget=0' ) );
				}
				exit;
			}
		}
	}

	add_action( 'admin_init', 'check_for_mse_redirect' );
}


require_once MYSTICKYELEMENTS_PATH . 'class-mse-legacy-settings.php';


// end plugin admin settings.

/**
 * Print the saved CSS and small-screen visibility rules.
 */
function mysticky_element_build_stylesheet_content() {

	$mysticky_options = get_option( 'mysticky_elements_options' );

	echo '<style type="text/css">';
	if ( '' === (string) $mysticky_options['myfixed_cssstyle'] ) {
		echo '';
	}
	echo esc_html( $mysticky_options['myfixed_cssstyle'] );

	if ( $mysticky_options['myfixed_disable_small_screen'] > 0 ) {
		echo '
		@media only screen and (max-width: ' . esc_attr( $mysticky_options['myfixed_disable_small_screen'] ) . 'px) { .mysticky-block-left, .mysticky-block-right { display: none; } }
	';
	}
	echo '</style>
	';
}

/**
 * Render enabled legacy elements in the footer.
 */
function insert_my_footerrr() {

	$mysticky_options0 = get_option( 'mysticky_elements_options0' );
	$mysticky_options1 = get_option( 'mysticky_elements_options1' );
	$mysticky_options2 = get_option( 'mysticky_elements_options2' );
	$mysticky_options3 = get_option( 'mysticky_elements_options3' );
	$mysticky_options4 = get_option( 'mysticky_elements_options4' );
	$mysticky_options5 = get_option( 'mysticky_elements_options5' );
	$mysticky_options6 = get_option( 'mysticky_elements_options6' );
	$mysticky_options7 = get_option( 'mysticky_elements_options7' );
	$mysticky_options8 = get_option( 'mysticky_elements_options8' );
	$mysticky_options9 = get_option( 'mysticky_elements_options9' );

	$mysticky_options_arr = array( $mysticky_options0, $mysticky_options1, $mysticky_options2, $mysticky_options3, $mysticky_options4, $mysticky_options5, $mysticky_options6, $mysticky_options7, $mysticky_options8, $mysticky_options9 );

	foreach ( $mysticky_options_arr as &$mysticky_option ) {
		// $mysticky_option
		if ( 'enable' === $mysticky_option['myfixed_element_enable'] ) {
			$plugins_url = plugins_url();

			echo '
	<div class="mysticky-block-' . esc_attr( $mysticky_option['myfixed_element_side_position'] ) . '" style="width: ' . esc_attr( $mysticky_option['myfixed_element_content_width'] ) . 'px; ' . esc_attr( $mysticky_option['myfixed_element_side_position'] ) . ': -' . esc_attr( $mysticky_option['myfixed_element_content_width'] ) . 'px; top: ' . esc_attr( $mysticky_option['myfixed_element_top_position'] ) . 'px; position: fixed; background:' . esc_attr( $mysticky_option['myfixed_element_content_bg_color'] ) . ';">
	<div class="mysticky-block-icon" style="background-color:' . esc_attr( $mysticky_option['myfixed_element_icon_bg_color'] ) . '; background-image: url(' . esc_url( plugins_url( $mysticky_option['myfixed_element_icon_bg_img'], __FILE__ ) ) . ');"></div>
	 <div class="mysticky-block-content" style="min-height: 50px; color:' . esc_attr( $mysticky_option['myfixed_element_content_txt_color'] ) . '; padding: ' . esc_attr( $mysticky_option['myfixed_element_content_padding'] ) . 'px;">' . do_shortcode( $mysticky_option['myfixed_element_content'] ) . '</div>

	</div>
';
		} // endif

		if ( 'disable' === $mysticky_option['myfixed_element_enable'] ) {
			echo '';
		} // endif
	}

	unset( $mysticky_options_arr ); // break the reference with the last element.
}

/**
 * Load the legacy widget script and its configuration.
 */
function mystickyelements_script() {

	$mysticky_options = get_option( 'mysticky_elements_options' );

	if ( ! wp_script_is( 'jquery' ) ) {
		wp_enqueue_script( 'jquery' );
	}
	wp_register_script( 'mystickyelements', plugins_url( 'dist/js/mystickyelements.js', __FILE__ ), false, MY_STICKY_ELEMENT_VERSION, true );
	wp_enqueue_script( 'mystickyelements' );

	// Localize mystickyelements.js script with myStickyElements options.
	$mysticky_translation_array = array(
		'myfixed_click_string'             => $mysticky_options['myfixed_click'],
		'mysticky_disable_at_width_string' => $mysticky_options['myfixed_disable_small_screen'],

	);

	wp_localize_script( 'mystickyelements', 'mysticky_element', $mysticky_translation_array );
}

if ( ! function_exists( 'mystickyelement_activate' ) ) {
	/**
	 * Create the contact table and initialize plugin settings.
	 *
	 * @param bool $network_wide Whether activation applies to the network.
	 * @param bool $upgrading Whether the legacy upgrade initiated setup.
	 */
	function mystickyelement_activate( $network_wide = false, $upgrading = false ) {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$charset_collate = $wpdb->get_charset_collate();

		$contact_lists_table = $wpdb->prefix . 'mystickyelement_contact_lists';
		maybe_create_table(
			$contact_lists_table,
			"CREATE TABLE $contact_lists_table (
				ID int(11) NOT NULL AUTO_INCREMENT,
				contact_name varchar(255) NULL,
				contact_phone varchar(255) NULL,
				contact_email varchar(255) NULL,
				contact_message text NULL,
				contact_option varchar(255) NULL,
				message_date datetime NULL DEFAULT NULL,
				widget_element_name varchar(255) NULL DEFAULT 'default',
				custom_fields longtext,
				page_link text NULL,
				consent_checkbox boolean NULL DEFAULT false,
				ip_address text NULL,
				PRIMARY KEY  (ID)
			) $charset_collate;"
		);

		if ( false === (bool) MSE_Widget_Storage::get( 'contact_form' ) ) {
			$contact_form = array(
				'enable'                         => 1,
				'name'                           => 1,
				'name_require'                   => '',
				'name_value'                     => '',
				'phone'                          => 1,
				'phone_require'                  => 1,
				'phone_value'                    => '',
				'email'                          => 1,
				'email_require'                  => 1,
				'email_value'                    => '',
				'message'                        => 1,
				'message_value'                  => '',
				'dropdown'                       => '',
				'dropdown_require'               => '',
				'submit_button_background_color' => '#7761DF',
				'submit_button_text_color'       => '#FFFFFF',
				'submit_button_text'             => 'Submit',
				'desktop'                        => 1,
				'mobile'                         => 1,
				'direction'                      => 'LTR',
				'tab_background_color'           => '#7761DF',
				'tab_text_color'                 => '#FFFFFF',
				'headine_text_color'             => '#7761DF',
				'text_in_tab'                    => 'Contact Us',
				'send_leads'                     => 'database',
				'sent_to_mail'                   => '',
				'form_css'                       => '',
				'contact_title_text'             => 'Contact Form',
			);

		}

		if ( false === (bool) MSE_Widget_Storage::get( 'social_channels' ) ) {
			$social_channels = array(
				'enable'   => 1,
				'whatsapp' => 1,
			);

		}
		if ( false === (bool) MSE_Widget_Storage::get( 'social_channels_tabs' ) ) {
			$social_channels_tabs['whatsapp'] = array(
				'text'       => '',
				'hover_text' => 'WhatsApp',
				'bg_color'   => '#26D367',
				'desktop'    => 1,
				'mobile'     => 1,
			);
		}

		if ( false === (bool) MSE_Widget_Storage::get( 'general_settings' ) ) {
			$general_settings = array(
				'position'                      => 'left',
				'position_mobile'               => 'left',
				'open_tabs_when'                => 'hover',
				'mobile_behavior'               => 'disable',
				'flyout'                        => 'disable',
				'custom_position'               => '',
				'tabs_css'                      => '',
				'minimize_tab'                  => '1',
				'on_load_when'                  => 'open',
				'minimize_tab_background_color' => '#000000',
				'page_settings'                 => '',
				'placeholder_color'             => '#4F4F4F',
			);

		}

		$mystickyelements_popup_status = get_option( 'mystickyelements_intro_popup' );
		if ( ( false === $mystickyelements_popup_status || empty( $mystickyelements_popup_status ) ) && ! $upgrading ) {
			add_option( 'mystickyelements_intro_popup', 'show' );
		}

		update_option( 'mystickyelements-update_2_0', true );
	}
}

register_activation_hook( __FILE__, 'mystickyelement_activate' );


/**
 * Allow only the SVG geometry and presentation attributes used by bundled icons.
 *
 * @return array Allowed elements and attributes for wp_kses().
 */
function mystickyelements_icon_markup() {
	return array(
		'svg'  => array_fill_keys( array( 'xmlns', 'viewbox', 'width', 'height', 'class', 'aria-hidden', 'fill', 'version', 'x', 'y' ), true ),
		'g'    => array( 'class' => true ),
		'path' => array_fill_keys( array( 'd', 'class', 'fill', 'fill-rule', 'clip-rule', 'style' ), true ),
	);
}

if ( ! function_exists( 'mystickyelements_social_channels' ) ) {

	/**
	 * Return the built-in channel definitions.
	 */
	function mystickyelements_social_channels() {
		require_once ABSPATH . 'wp-admin/includes/class-wp-filesystem-base.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-filesystem-direct.php';
		$filesystem      = new WP_Filesystem_Direct( null );
		$social_channels = array(
			'whatsapp'           => array(
				'text'               => 'WhatsApp',
				'icon_text'          => '',
				'hover_text'         => 'WhatsApp',
				'background_color'   => '#26D367',
				'placeholder'        => 'Example: +18006927753',
				'class'              => 'fab fa-whatsapp',
				'tooltip'            => 'Add your full WhatsApp number with country code. E.g., +18006927753',
				'is_pre_set_message' => 1,
				'use_whatsapp_web'   => 1,
				'number_validation'  => 1,
				'icon_color'         => 1,
			),
			'facebook_messenger' => array(
				'text'             => 'Facebook Messenger',
				'icon_text'        => '',
				'hover_text'       => 'Facebook Messenger',
				'background_color' => '#0365FE',
				'placeholder'      => 'Example: Coca-Cola',
				'class'            => 'fab fa-facebook-messenger',
				'tooltip'          => '<ul><li>1. Go to <a href="" target="_blank">Facebook.com</a></li><li>2. Click on your name tab</li><li>3. Copy the last part of the URL <img src="' . MYSTICKYELEMENTS_URL . 'images/facebook-image.png" /></li><li>4. Add your Messenger username. If your page\'s username is "cocacola" add only the username part. E.g., cocacola</li></ul>',
				'icon_color'       => 1,
			),
			'facebook'           => array(
				'text'             => 'Facebook',
				'icon_text'        => '',
				'hover_text'       => 'Facebook',
				'background_color' => '#4267B2',
				'placeholder'      => 'Example: https://facebook.com/coca-cola/',
				'class'            => 'fab fa-facebook-f',
				'tooltip'          => 'Add the link of of your Facebook page or URL. E.g., <a href="https://facebook.com/cocacola" target="_blank">https://facebook.com/cocacola</a>',
				'icon_color'       => 1,
			),
			'SMS'                => array(
				'text'               => 'SMS',
				'icon_text'          => '',
				'hover_text'         => 'SMS',
				'background_color'   => '#ff549c',
				'placeholder'        => 'Example: +1507854875',
				'class'              => 'fas fa-sms',
				'tooltip'            => 'Add your full phone number with country code. E.g., +18006927753',
				'number_validation'  => 1,
				'is_pre_set_message' => 1,
				'icon_color'         => 1,
			),
			'phone'              => array(
				'text'              => 'Phone',
				'icon_text'         => '',
				'hover_text'        => 'Phone',
				'background_color'  => '#26D37C',
				'placeholder'       => 'Example: +18006927753',
				'class'             => 'fa fa-phone',
				'tooltip'           => 'Add your full phone number with country code. E.g., +18006927753',
				'number_validation' => 1,
				'icon_color'        => 1,
			),
			'email'              => array(
				'text'               => 'Email',
				'icon_text'          => '',
				'hover_text'         => 'Email',
				'background_color'   => '#DC483C',
				'placeholder'        => 'Example: john@example.com',
				'class'              => 'far fa-envelope',
				'tooltip'            => 'Add your email address. E.g., support@premio.io',
				'is_pre_set_message' => 1,
				'icon_color'         => 1,
			),
			'insagram'           => array(
				'text'             => 'Instagram Page',
				'icon_text'        => '',
				'hover_text'       => 'Instagram Page',
				'background_color' => '',
				'placeholder'      => 'Example: https://instagram.com/cocacola',
				'class'            => 'fab fa-instagram',
				'tooltip'          => 'Add the link of of your Instagram profile E.g., <a href="https://instagram.com/cocacola" target="_blank">https://instagram.com/cocacola</a>',
				'icon_color'       => 1,
			),
			'insagram_dm'        => array(
				'text'             => 'Instagram DM',
				'icon_text'        => '',
				'hover_text'       => 'Instagram DM',
				'background_color' => '',
				'placeholder'      => 'Instagram DM Example: Instagram_handle',
				'channel_class'    => 'social-insagram',
				'class'            => 'mystickyelement_insagramdm_icon',
				'tooltip'          => 'Add the link to your Instagram profile, e.g. <a href="https://instagram.com/cocacola" target="_blank">https://instagram.com/cocacola</a> or directly add the Instagram handle, e.g. cocacola',
				'custom_svg_icon'  => $filesystem->get_contents( MYSTICKYELEMENTS_PATH . '/images/instagramdm-logo.svg' ),
				'icon_color'       => 1,
			),
			'threads'            => array(
				'text'             => 'Threads',
				'icon_text'        => '',
				'hover_text'       => 'Threads',
				'background_color' => '#000000',
				'placeholder'      => 'Example: https://www.threads.net/@demo_link',
				'class'            => 'fa-brands fa-threads',
				'tooltip'          => 'Add a link to your Threads profile here. For example: <a href="https://www.threads.net/@demo_link" target="_blank">https://www.threads.net/@demo_link</a>',
				'icon_color'       => 1,
			),
			'telegram'           => array(
				'text'             => 'Telegram',
				'icon_text'        => '',
				'hover_text'       => 'Telegram',
				'background_color' => '#2CA5E0',
				'placeholder'      => 'Enter Telegram username of channel or personal profile',
				'class'            => 'fab fa-telegram-plane',
				'tooltip'          => 'Enter the username of your Telegram profile or  channel. You can find your username by going into the Telegram profile. E.g., TelegramTips',
				'icon_color'       => 1,
			),
			'address'            => array(
				'text'             => 'Address',
				'icon_text'        => '',
				'icon_label'       => 'Address',
				'icon_new_tab'     => '0',
				'hover_text'       => 'Address',
				'background_color' => '#23D28C',
				'placeholder'      => 'Example: 3229, Royalway, Houston, TX 77058, US',
				'class'            => 'fas fa-map-marker-alt',
				'tooltip'          => 'Add your full address. E.g., 3229, Royalway, Houston, TX 77058, US',
				'icon_color'       => 1,
			),
			'business_hours'     => array(
				'text'             => 'Open Hours',
				'icon_text'        => '',
				'icon_label'       => 'Opening Hours',
				'icon_new_tab'     => '0',
				'hover_text'       => 'Open Hours',
				'background_color' => '#E85F65',
				'placeholder'      => 'Example: 9:00 - 5:00',
				'class'            => 'fas fa-calendar-alt',
				'tooltip'          => 'Write your opening hours. E.g, 9:00am - 5:00pm or 9:00 - 5:00 or 9:00 - 15:30',
				'icon_color'       => 1,
			),
			'youtube'            => array(
				'text'             => 'YouTube',
				'icon_text'        => '',
				'hover_text'       => 'YouTube',
				'background_color' => '#F54E4E',
				'placeholder'      => 'Example: https://youtube.com/username',
				'class'            => 'fab fa-youtube',
				'tooltip'          => 'Add your YouTube channel link. E.g., <a href="https://youtube.com/username" target="_blank">https://youtube.com/username</a>',
				'icon_color'       => 1,
			),
			'poptin_popups'      => array(
				'text'             => 'Poptin Popups',
				'icon_text'        => '',
				'icon_label'       => 'Popup link',
				'hover_text'       => 'Poptin Popups',
				'background_color' => '#47a2b1',
				'placeholder'      => 'Example: https://app.popt.in/APIRequest/click/96Y4a02XXa15e',
				'class'            => 'mystickyelement_poptin_icon',
				'tooltip'          => 'Copy your Poptin popup link from "On-click", from Display Rules. Check the <a href="https://premio.io/help/mystickyelements/how-to-launch-a-poptin-pop-up-in-my-sticky-elements/" target="_blank">documentation</a> for more. E.g., <a href="https://app.popt.in/APIRequest/click/96Y4a02XXa15e" target="_blank">https://app.popt.in/APIRequest/click/96Y4a02XXa15e</a>',
				'icon_color'       => 1,
			),
			'wechat'             => array(
				'text'             => 'WeChat',
				'icon_text'        => '',
				'hover_text'       => 'WeChat',
				'background_color' => '#00AD19',
				'placeholder'      => 'Enter weChat ID. E.g., cocacola',
				'class'            => 'fab fa-weixin',
				'tooltip'          => "Enter the weChat ID of the profile you want to add. You will usually find the 'WeChat ID' written next to the avatar photo of the profile.Unfortunately, WeChat doesn't have a click-to-chat API, therefore we can only show your username on-click so visitors can look-up for it",
				'icon_color'       => 1,
			),
			'snapchat'           => array(
				'text'             => 'Snapchat',
				'icon_text'        => '',
				'hover_text'       => 'Snapchat',
				'background_color' => '#fffc00',
				'placeholder'      => 'Example: Enter your Snapchat Username',
				'class'            => 'fab fa-snapchat-ghost',
				'tooltip'          => 'Enter your Snapchat username. E.g., snapchat_username',
				'icon_color'       => 1,
			),

			'twitter'            => array(
				'text'             => 'X',
				'icon_text'        => '',
				'hover_text'       => 'X',
				'search_class'     => 'X',
				'background_color' => '#000000',
				'placeholder'      => 'Example: https://x.com/cocacola',
				'class'            => 'fa-brands fa-x-twitter',
				'tooltip'          => 'Add the link of your X profile E.g., <a href="https://x.com/cocacola" target="_blank">https://x.com/cocacola</a>',
				'icon_color'       => 1,
			),
			'linkedin'           => array(
				'text'             => 'LinkedIn',
				'icon_text'        => '',
				'hover_text'       => 'LinkedIn',
				'background_color' => '#0077b5',
				'placeholder'      => 'Example: https://linkedin.com/in/username',
				'class'            => 'fab fa-linkedin-in',
				'tooltip'          => 'Enter the full link of your LinkedIn profile. E.g., <a href="https://linkedin.com/in/username" target="_blank">https://linkedin.com/in/username</a>',
				'icon_color'       => 1,
			),
			'viber'              => array(
				'text'              => 'Viber',
				'icon_text'         => '',
				'hover_text'        => 'Viber',
				'background_color'  => '#59267c',
				'placeholder'       => 'Example: +1507854875',
				'class'             => 'fab fa-viber',
				'tooltip'           => 'Enter your full phone number that you registered with Viber. E.g., +1507854875',
				'number_validation' => 1,
				'icon_color'        => 1,
			),
			'tiktok'             => array(
				'text'             => 'TikTok',
				'icon_text'        => '',
				'hover_text'       => 'TikTok',
				'background_color' => '#000',
				'placeholder'      => 'Example: @TikTok_username',
				'class'            => 'fab fa-tiktok',
				'tooltip'          => '',
				'icon_color'       => 1,
			),
			'vimeo'              => array(
				'text'             => 'Vimeo',
				'icon_text'        => '',
				'hover_text'       => 'Vimeo',
				'background_color' => '#1ab7ea',
				'placeholder'      => 'Example: https://vimeo.com/channel-name',
				'class'            => 'fab fa-vimeo-v',
				'tooltip'          => 'Add your Vimeo channel link. E.g., <a href="https://vimeo.com/channel-name" target="_blank">https://vimeo.com/channel-name</a>',
				'icon_color'       => 1,
			),
			'pinterest'          => array(
				'text'             => 'Pinterest',
				'icon_text'        => '',
				'hover_text'       => 'Pinterest',
				'background_color' => '#E85F65',
				'placeholder'      => 'Example: https://pinterest.com/username',
				'class'            => 'fab fa-pinterest-p',
				'tooltip'          => 'Add the link of of your Pinterest profile E.g., <a href="https://pinterest.com/username" target="_blank">https://pinterest.com/username</a>',
				'icon_color'       => 1,
			),
			'line'               => array(
				'text'             => 'Line',
				'icon_text'        => '',
				'hover_text'       => 'Line',
				'background_color' => '#00c300',
				'placeholder'      => 'Example: http://line.me/ti/p/2a-s5A2B8B',
				'class'            => 'mystickyelement_line_icon',
				'tooltip'          => 'Add your full profile link of Line. E.g., <a href="http://line.me/ti/p/2a-s5A2B8B" target="_blank">http://line.me/ti/p/2a-s5A2B8B</a>',
				'icon_color'       => 1,
				'custom_svg_icon'  => $filesystem->get_contents( MYSTICKYELEMENTS_PATH . '/images/line-logo.svg' ),
			),
			'itunes'             => array(
				'text'             => 'iTunes',
				'icon_text'        => '',
				'hover_text'       => 'iTunes',
				'background_color' => '#495057',
				'placeholder'      => 'Example: https://www.apple.com/us/itunes/channel-link',
				'class'            => 'fab fa-itunes-note',
				'tooltip'          => 'Add your iTunes channel link. E.g., <a href="https://www.apple.com/us/itunes/channel-link" target="_blank">https://www.apple.com/us/itunes/channel-link</a>',
				'icon_color'       => 1,
			),
			'SoundCloud'         => array(
				'text'             => 'SoundCloud',
				'icon_text'        => '',
				'hover_text'       => 'SoundCloud',
				'background_color' => '#ff5500',
				'placeholder'      => 'Example: https://soundcloud.com/channel-link',
				'class'            => 'fab fa-soundcloud',
				'tooltip'          => 'Add your SoundCloud channel link. E.g., <a href="https://soundcloud.com/channel-link" target="_blank">https://soundcloud.com/channel-link</a>',
				'icon_color'       => 1,
			),
			'vk'                 => array(
				'text'             => 'Vkontakte',
				'icon_text'        => '',
				'hover_text'       => 'Vkontakte',
				'background_color' => '#4a76a8',
				'placeholder'      => 'Enter your Vk username. If "vk.com/example" is the URL, username is "example"',
				'class'            => 'fab fa-vk',
				'tooltip'          => 'Username for the VK account part of the web page address, for "vk.com/example" the username is "example". Only enter the username',
				'icon_color'       => 1,
			),
			'spotify'            => array(
				'text'             => 'Spotify',
				'icon_text'        => '',
				'hover_text'       => 'Spotify',
				'background_color' => '#ff5500',
				'placeholder'      => 'Example: https://www.spotify.com/channel-link',
				'class'            => 'fab fa-spotify',
				'tooltip'          => 'Add your Spotify channel link. E.g., <a href="https://www.spotify.com/channel-link" target="_blank">https://www.spotify.com/channel-link</a>',
				'icon_color'       => 1,
			),
			'tumblr'             => array(
				'text'             => 'Tumblr',
				'icon_text'        => '',
				'hover_text'       => 'Tumblr',
				'background_color' => '#35465d',
				'placeholder'      => 'Example: https://www.tumblr.com/channel-link',
				'class'            => 'fab fa-tumblr',
				'tooltip'          => 'Add your full profile link of Tumblr. E.g, <a href="https://www.tumblr.com/channel-link" target="_blank">https://www.tumblr.com/channel-link</a>',
				'icon_color'       => 1,
			),
			'qzone'              => array(
				'text'             => 'Qzone',
				'icon_text'        => '',
				'hover_text'       => 'Qzone',
				'background_color' => '#1a87da',
				'placeholder'      => 'Example: https://qzone.qq.com/channel-link',
				'class'            => 'mystickyelement_qzone_icon',
				'tooltip'          => 'Add your full profile link of Qzone. E.g, <a href="https://qzone.qq.com/channel-link" target="_blank">https://qzone.qq.com/channel-link</a>',
				'icon_color'       => 1,
				'custom_svg_icon'  => $filesystem->get_contents( MYSTICKYELEMENTS_PATH . '/images/qzone-logo.svg' ),
			),
			'qq'                 => array(
				'text'             => 'QQ',
				'icon_text'        => '',
				'hover_text'       => 'QQ',
				'background_color' => '#212529',
				'placeholder'      => 'Example: Enter your QQ Username',
				'class'            => 'fab fa-qq',
				'tooltip'          => 'Enter your QQ username. E.g., username',
				'icon_color'       => 1,
			),
			'behance'            => array(
				'text'             => 'Behance',
				'icon_text'        => '',
				'hover_text'       => 'Behance',
				'background_color' => '#131418',
				'placeholder'      => 'Example: https://www.behance.net/channel-link',
				'class'            => 'fab fa-behance',
				'tooltip'          => 'Add your full profile link of Behance. E.g, <a href="https://www.behance.net/channel-link" target="_blank">https://www.behance.net/channel-link</a>',
				'icon_color'       => 1,
			),
			'dribbble'           => array(
				'text'             => 'Dribbble',
				'icon_text'        => '',
				'hover_text'       => 'Dribbble',
				'background_color' => '#ea4c89',
				'placeholder'      => 'Example: https://dribbble.com/channel-link',
				'class'            => 'fab fa-dribbble',
				'tooltip'          => 'Add your full profile link of Dribble. E.g, <a href="https://dribbble.com/channel-link" target="_blank">https://dribbble.com/channel-link</a>',
				'icon_color'       => 1,
			),
			'quora'              => array(
				'text'             => 'Quora',
				'icon_text'        => '',
				'hover_text'       => 'Quora',
				'background_color' => '#aa2200',
				'placeholder'      => 'Example: https://www.quora.com/channel-link',
				'class'            => 'fab fa-quora',
				'tooltip'          => 'Add your full profile link of Quora. E.g, <a href="https://www.quora.com/channel-link" target="_blank">https://www.quora.com/channel-link</a>',
				'icon_color'       => 1,
			),
			'yelp'               => array(
				'text'             => 'yelp',
				'icon_text'        => '',
				'hover_text'       => 'yelp',
				'background_color' => '#c41200',
				'placeholder'      => 'Example: https://www.yelp.com/biz/your_business_here',
				'class'            => 'fab fa-yelp',
				'tooltip'          => 'Add your Yelp business link. E.g, <a href="https://www.yelp.com/biz/your_business_here" target="_blank">https://www.yelp.com/biz/your_business_here</a>',
				'icon_color'       => 1,
			),
			'amazon'             => array(
				'text'             => 'Amazon',
				'icon_text'        => '',
				'hover_text'       => 'Amazon',
				'background_color' => '#3b7a57',
				'placeholder'      => 'Example: https://www.amazon.com/your_store_or_product',
				'class'            => 'mystickyelement_amazon_icon',
				'tooltip'          => 'Add your Amazon product link. E.g, <a href="https://www.amazon.com/your_store_or_product" target="_blank">https://www.amazon.com/your_store_or_product</a>',
				'icon_color'       => 1,
			),
			'reddit'             => array(
				'text'             => 'Reddit',
				'icon_text'        => '',
				'hover_text'       => 'Reddit',
				'background_color' => '#FF4301',
				'placeholder'      => 'Example: https://www.reddit.com/r/your_community',
				'class'            => 'fab fa-reddit-alien',
				'tooltip'          => 'Add your Reddit community or profile link. E.g, <a href="https://www.reddit.com/r/your_community" target="_blank">https://www.reddit.com/r/your_community</a>',
				'icon_color'       => 1,
			),
			'RSS'                => array(
				'text'             => 'RSS',
				'icon_text'        => '',
				'hover_text'       => 'RSS',
				'background_color' => '#ee802f',
				'placeholder'      => 'Example: https://www.example.com/your_rss_feed',
				'class'            => 'fa fa-rss',
				'tooltip'          => 'Add your RSS feed link. E.g, <a href="https://www.example.com/your_rss_feed" target="_blank">https://www.example.com/your_rss_feed</a>',
				'icon_color'       => 1,
			),
			'flickr'             => array(
				'text'             => 'Flickr',
				'icon_text'        => '',
				'hover_text'       => 'Flickr',
				'background_color' => '#ff0084',
				'placeholder'      => 'Example: https://www.flickr.com/photos/your_profile',
				'class'            => 'mystickyelement_flickr_icon',
				'tooltip'          => 'Add your full profile link of Flickr E.g, <a href="https://www.flickr.com/photos/your_profile" target="_blank">https://www.flickr.com/photos/your_profile</a>',
				'icon_color'       => 1,
			),
			'ebay'               => array(
				'text'             => 'eBay',
				'icon_text'        => '',
				'hover_text'       => 'eBay',
				'background_color' => '#000000',
				'placeholder'      => 'Example: https://www.ebay.com/str/your_store',
				'class'            => 'mystickyelement_ebay_icon',
				'tooltip'          => 'Add your eBay profile/product link. E.g, <a href="https://www.ebay.com/str/your_store" target="_blank">https://www.ebay.com/str/your_store</a>',
				'icon_color'       => 1,
			),
			'etsy'               => array(
				'text'             => 'Etsy',
				'icon_text'        => '',
				'hover_text'       => 'Etsy',
				'background_color' => '#eb6d20',
				'placeholder'      => 'Example: https://www.etsy.com/shop/your_shop',
				'class'            => 'fab fa-etsy',
				'tooltip'          => 'Add your full shop link of Etsy. E.g, <a href="https://www.etsy.com/shop/your_shop" target="_blank">https://www.etsy.com/shop/your_shop</a>',
				'icon_color'       => 1,
			),
			'slack'              => array(
				'text'             => 'Slack',
				'icon_text'        => '',
				'hover_text'       => 'Slack',
				'background_color' => '#3f0e40',
				'placeholder'      => 'Example: https://your_workspace.slack.com/',
				'class'            => 'mystickyelement_slack_icon',
				'tooltip'          => 'Add your Slack workspace link. E.g, <a href="https://your_workspace.slack.com/" target="">https://your_workspace.slack.com/</a>',
				'icon_color'       => 1,
			),
			'trip_advisor'       => array(
				'text'             => 'Trip Advisor',
				'icon_text'        => '',
				'hover_text'       => 'Trip Advisor',
				'background_color' => '#00EB5B',
				'placeholder'      => 'Example: https://www.tripadvisor.com/your_place',
				'class'            => 'mse-tripadvisor-icon',
				'tooltip'          => 'Add your place link of TripAdvisor E.g, <a href="https://www.tripadvisor.com/your_place" target="_blank">https://www.tripadvisor.com/your_place</a>',
				'icon_color'       => 1,
				'custom_svg_icon'  => $filesystem->get_contents( MYSTICKYELEMENTS_PATH . '/images/tripadvisor-icon.svg' ),
			),
			'medium'             => array(
				'text'             => 'Medium',
				'icon_text'        => '',
				'hover_text'       => 'Medium',
				'background_color' => '#0000cd',
				'placeholder'      => 'Example: https://medium.com/your_publication',
				'class'            => 'fab fa-medium',
				'tooltip'          => 'Add your full profile link of Medium. E.g, <a href="https://medium.com/your_publication" target="">https://medium.com/your_publication</a>',
				'icon_color'       => 1,
			),
			'google_play'        => array(
				'text'             => 'Google Play',
				'icon_text'        => '',
				'hover_text'       => 'Google Play',
				'background_color' => '#747474',
				'placeholder'      => 'Example: https://play.google.com/store/apps/details?id=your_app',
				'class'            => 'mystickyelement_google_play_icon',
				'tooltip'          => 'Add your Google Play link. E.g, <a href="https://play.google.com/store/apps/details?id=your_app" target="_blank">https://play.google.com/store/apps/details?id=your_app</a>',
				'icon_color'       => 1,
			),
			'app_store'          => array(
				'text'             => 'App Store (apple)',
				'icon_text'        => '',
				'hover_text'       => 'App Store (apple)',
				'background_color' => '#1d77f2',
				'placeholder'      => 'Example: https://apps.apple.com/app/your_app',
				'class'            => 'fab fa-app-store',
				'tooltip'          => 'Add your Apple Appstore link. E.g, <a href="https://apps.apple.com/app/your_app" target="_blank">https://apps.apple.com/app/your_app</a>',
				'icon_color'       => 1,
			),
			'fiverr'             => array(
				'text'             => 'Fiverr',
				'icon_text'        => '',
				'hover_text'       => 'Fiverr',
				'background_color' => '#00b22d',
				'placeholder'      => 'Example: https://www.fiverr.com/your_profile',
				'class'            => 'mystickyelement_fiverr_icon',
				'tooltip'          => 'Add your Fiverr profile link. E.g, <a href="https://www.fiverr.com/your_profile" target="_blank">https://www.fiverr.com/your_profile</a>',
				'icon_color'       => 1,
			),
			'shopify'            => array(
				'text'             => 'Shopify',
				'icon_text'        => '',
				'hover_text'       => 'Shopify',
				'background_color' => '#96BF47',
				'placeholder'      => 'Example: http://your_storemyshopify.com/',
				'class'            => 'mystickyelement_shopify_icon',
				'tooltip'          => 'Add your Shopify store or product link. E.g, <a href="http://your_storemyshopify.com/" target="_blank">http://your_storemyshopify.com/</a>',
				'icon_color'       => 1,
			),
			'printful'           => array(
				'text'             => 'Printful',
				'icon_text'        => '',
				'hover_text'       => 'Printful',
				'background_color' => '#000',
				'placeholder'      => 'Example: https://www.printful.com/your_product',
				'class'            => 'mystickyelement_printful_icon',
				'tooltip'          => 'Add your Printful product link. E.g, <a href="https://www.printful.com/your_product" target="_blank">https://www.printful.com/your_product</a>',
				'icon_color'       => 1,
			),
			'gumroad'            => array(
				'text'             => 'Gumroad',
				'icon_text'        => '',
				'hover_text'       => 'Gumroad',
				'background_color' => '#36a9ae',
				'placeholder'      => 'Example: https://gumroad.com/your_profile',
				'class'            => 'mystickyelement_gumroad_icon',
				'tooltip'          => 'Add your Gumroad product link. E.g, <a href="https://gumroad.com/your_profile" target="_blank">https://gumroad.com/your_profile</a>',
				'icon_color'       => 1,
			),
			'ok'                 => array(
				'text'             => 'OK.ru',
				'icon_text'        => '',
				'hover_text'       => 'OK.ru',
				'background_color' => '#F6902C',
				'placeholder'      => 'Example: https://ok.ru/your_profile',
				'class'            => 'fab fa-odnoklassniki',
				'tooltip'          => 'Add your full profile link of Ok.ru. E.g, <a href="https://ok.ru/your_profile" target="_blank">https://ok.ru/your_profile</a>',
				'icon_color'       => 1,
			),

			'custom_one'         => array(
				'text'             => 'Custom Link 1',
				'custom_tooltip'   => 'Custom Link 1',
				'icon_text'        => '',
				'hover_text'       => 'Custom Link 1',
				'background_color' => '#7761DF',
				'placeholder'      => 'Enter your custom social link',
				'class'            => 'fas fa-cloud-upload-alt',
				'custom'           => 1,
				'tooltip'          => '',
				'icon_color'       => 1,
			),
			'custom_two'         => array(
				'text'             => 'Custom Link 2',
				'custom_tooltip'   => 'Custom Link 2',
				'hover_text'       => 'Custom Link 2',
				'background_color' => '#7761DF',
				'placeholder'      => 'Enter your custom social link',
				'class'            => 'fas fa-cloud-upload-alt',
				'is_locked'        => 1,
				'custom'           => 1,
				'tooltip'          => '',
				'icon_color'       => 1,
			),
			'custom_three'       => array(
				'text'             => 'Custom Link 3',
				'custom_tooltip'   => 'Custom Link 3',
				'icon_text'        => '',
				'hover_text'       => 'Custom Link 3',
				'background_color' => '#7761DF',
				'placeholder'      => 'Enter your custom social link',
				'class'            => 'fas fa-cloud-upload-alt',
				'is_locked'        => 1,
				'custom'           => 1,
				'tooltip'          => '',
				'icon_color'       => 1,
			),
			'custom_four'        => array(
				'text'             => 'Custom Link 4',
				'custom_tooltip'   => 'Custom Link 4',
				'icon_text'        => '',
				'hover_text'       => 'Custom Link 4',
				'background_color' => '#7761DF',
				'placeholder'      => 'Enter your custom social link',
				'class'            => 'fas fa-cloud-upload-alt',
				'is_locked'        => 1,
				'custom'           => 1,
				'tooltip'          => '',
				'icon_color'       => 1,
			),
			'custom_five'        => array(
				'text'             => 'Custom Link 5',
				'custom_tooltip'   => 'Custom Link 5',
				'icon_text'        => '',
				'hover_text'       => 'Custom Link 5',
				'background_color' => '#7761DF',
				'placeholder'      => 'Enter your custom social link',
				'class'            => 'fas fa-cloud-upload-alt',
				'is_locked'        => 1,
				'custom'           => 1,
				'tooltip'          => '',
				'icon_color'       => 1,
			),
			'custom_six'         => array(
				'text'             => 'Custom Link 6',
				'custom_tooltip'   => 'Custom Link 6',
				'icon_text'        => '',
				'hover_text'       => 'Custom Link 6',
				'background_color' => '#7761DF',
				'placeholder'      => 'Enter your custom social link',
				'class'            => 'fas fa-cloud-upload-alt',
				'is_locked'        => 1,
				'custom'           => 1,
				'tooltip'          => '',
				'icon_color'       => 1,
			),
			'custom_seven'       => array(
				'text'             => 'Custom Shortcode/HTML 1',
				'custom_tooltip'   => 'Custom Shortcode/HTML 1',
				'icon_text'        => '',
				'hover_text'       => 'Custom Shortcode/HTML 1',
				'background_color' => '#7761DF',
				'placeholder'      => 'Enter your shortcode or custom IFRAME/HTML code',
				'class'            => 'fas fa-code',
				'custom'           => 1,
				'custom_html'      => 1,
				'tooltip'          => '',
				'icon_color'       => 1,
			),
			'custom_eight'       => array(
				'text'             => 'Custom Shortcode/HTML 2',
				'custom_tooltip'   => 'Custom Shortcode/HTML 2',
				'icon_text'        => '',
				'hover_text'       => 'Custom Shortcode/HTML 2',
				'background_color' => '#7761DF',
				'placeholder'      => 'Enter your shortcode or custom IFRAME/HTML code',
				'class'            => 'fas fa-code',
				'is_locked'        => 1,
				'custom'           => 1,
				'custom_html'      => 1,
				'icon_color'       => 1,
				'tooltip'          => '',
			),
			'custom_nine'        => array(
				'text'             => 'Custom Shortcode/HTML 3',
				'custom_tooltip'   => 'Custom Shortcode/HTML 3',
				'icon_text'        => '',
				'hover_text'       => 'Custom Shortcode/HTML 3',
				'background_color' => '#7761DF',
				'placeholder'      => 'Enter your shortcode or custom IFRAME/HTML code',
				'class'            => 'fas fa-code',
				'is_locked'        => 1,
				'custom'           => 1,
				'custom_html'      => 1,
				'tooltip'          => '',
				'icon_color'       => 1,
			),
			'custom_ten'         => array(
				'text'             => 'Custom Shortcode/HTML 4',
				'custom_tooltip'   => 'Custom Shortcode/HTML 4',
				'icon_text'        => '',
				'hover_text'       => 'Custom Shortcode/HTML 4',
				'background_color' => '#7761DF',
				'placeholder'      => 'Enter your shortcode or custom IFRAME/HTML code',
				'class'            => 'fas fa-code',
				'is_locked'        => 1,
				'custom'           => 1,
				'custom_html'      => 1,
				'tooltip'          => '',
				'icon_color'       => 1,
			),
			'custom_eleven'      => array(
				'text'             => 'Custom Shortcode/HTML 5',
				'custom_tooltip'   => 'Custom Shortcode/HTML 5',
				'icon_text'        => '',
				'hover_text'       => 'Custom Shortcode/HTML 5',
				'background_color' => '#7761DF',
				'placeholder'      => 'Enter your shortcode or custom IFRAME/HTML code',
				'class'            => 'fas fa-code',
				'is_locked'        => 1,
				'custom'           => 1,
				'custom_html'      => 1,
				'tooltip'          => '',
				'icon_color'       => 1,
			),
			'custom_twelve'      => array(
				'text'             => 'Custom Shortcode/HTML 6',
				'custom_tooltip'   => 'Custom Shortcode/HTML 6',
				'icon_text'        => '',
				'hover_text'       => 'Custom Shortcode/HTML 6',
				'background_color' => '#7761DF',
				'placeholder'      => 'Enter your shortcode or custom IFRAME/HTML code',
				'class'            => 'fas fa-code',
				'is_locked'        => 1,
				'custom'           => 1,
				'custom_html'      => 1,
				'tooltip'          => '',
				'icon_color'       => 1,
			),
		);

		return apply_filters( 'mystickyelements_social_channels_info', $social_channels );
	}
}

/**
 * Return custom channel definitions.
 */
function mystickyelements_custom_social_channels() {
	$social_channels = array(
		'custom_channel'   => array(
			'text'             => 'Custom Link',
			'custom_tooltip'   => 'Custom Link',
			'icon_text'        => '',
			'hover_text'       => 'Custom Link',
			'background_color' => '#7761DF',
			'placeholder'      => 'Enter your custom social link',
			'class'            => 'fas fa-cloud-upload-alt',
			'is_locked'        => 0,
			'custom'           => 1,
			'tooltip'          => '',
			'icon_color'       => 1,
		),
		'custom_shortcode' => array(
			'text'             => 'Custom Shortcode/HTML',
			'custom_tooltip'   => 'Custom Shortcode/HTML',
			'icon_text'        => '',
			'hover_text'       => 'Custom Shortcode/HTML',
			'background_color' => '#7761DF',
			'placeholder'      => 'Enter your shortcode or custom IFRAME/HTML code',
			'class'            => 'fas fa-code',
			'custom'           => 1,
			'custom_html'      => 1,
			'tooltip'          => '',
			'icon_color'       => 1,
		),

	);
	return $social_channels;
}
/**
 * Offer the legacy settings upgrade.
 */
function mystickyelements_admin_notices() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( 'my-sticky-elements-settings' === ( $GLOBALS['plugin_page'] ?? '' ) ) {
		$activation_url = wp_nonce_url( 'options-general.php?page=my-sticky-elements-settings&update_version=1', 'mystickyelement_new_version', 'update_nonce' );
		$admin_message  = '<p>' . sprintf( '<a href="%s" id="mystickyelement-update" class="button-primary">%s</a>', $activation_url, esc_html__( 'Move to the new version', 'mystickyelements' ) ) . '</p>';

		echo '<div class="updated settings-error notice is-dismissible">' . wp_kses_post( $admin_message ) . '</div>';
	}
}

/**
 * Migrate legacy settings after administrator confirmation.
 */
function mystickyelements_admin_init_update_version() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_GET['update_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['update_nonce'] ) ), 'mystickyelement_new_version' ) ) {
		if ( isset( $_GET['update_version'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['update_version'] ) ) ) {
			delete_option( 'mysticky_elements_options' );
			delete_option( 'mysticky_elements_options0' );
			delete_option( 'mysticky_elements_options1' );
			delete_option( 'mysticky_elements_options2' );
			delete_option( 'mysticky_elements_options3' );
			delete_option( 'mysticky_elements_options4' );
			delete_option( 'mysticky_elements_options5' );
			delete_option( 'mysticky_elements_options6' );
			delete_option( 'mysticky_elements_options7' );
			delete_option( 'mysticky_elements_options8' );
			delete_option( 'mysticky_elements_options9' );
			mystickyelement_activate( false, true );
			wp_safe_redirect( admin_url( 'admin.php?page=my-sticky-elements-settings' ) );
			exit;
		}
	}
}
add_action( 'admin_init', 'mystickyelements_admin_init_update_version' );

/*
 * Check condition for older user
 *
 */
$mysticky_elements_options = get_option( 'mysticky_elements_options' );
if ( ! empty( $mysticky_elements_options ) ) {
	if ( is_admin() ) {
		$my_settings_page = new MyStickyElementsPage();
	}

	add_action( 'wp_head', 'mysticky_element_build_stylesheet_content' );
	add_action( 'wp_enqueue_scripts', 'mystickyelements_script' );
	add_action( 'wp_footer', 'insert_my_footerrr' );

	add_action( 'admin_notices', 'mystickyelements_admin_notices' );
} else {
	add_action( 'admin_init', 'mystickyelements_admin_init' );

	require_once MYSTICKYELEMENTS_PATH . 'mystickyelements-fonts.php';
	require_once MYSTICKYELEMENTS_PATH . 'mystickyelements-fontawesome-icons.php';
	require_once MYSTICKYELEMENTS_PATH . 'class-mse-signup-class.php';
	require_once MYSTICKYELEMENTS_PATH . 'class-mse-help.php';
	require_once MYSTICKYELEMENTS_PATH . 'class-mse-admin.php';
	require_once MYSTICKYELEMENTS_PATH . 'class-mse-front.php';
}

/**
 * Neutralize spreadsheet formula triggers in a CSV cell (CWE-1236 / OWASP CSV Injection).
 *
 * Any cell whose first non-whitespace character is =, +, -, @, tab or carriage return
 * is prefixed with a single quote so spreadsheet applications treat it as text.
 *
 * @param mixed $value Cell value.
 * @return string
 */
if ( ! function_exists( 'mystickyelements_csv_escape_cell' ) ) {
	/**
	 * Prevent spreadsheet applications from treating a lead value as a formula.
	 *
	 * @param mixed $value Value to process.
	 */
	function mystickyelements_csv_escape_cell( $value ) {
		$value = (string) $value;
		if ( '' === $value ) {
			return $value;
		}

		if ( in_array( $value[0], array( "\t", "\r" ), true ) ) {
			return "'" . $value;
		}

		$trimmed = ltrim( $value, " \n\x0B\0" );
		if ( '' !== $trimmed && in_array( $trimmed[0], array( '=', '+', '-', '@', "\t", "\r" ), true ) ) {
			return "'" . $value;
		}

		return $value;
	}
}

/**
 * Handle lead exports and database upgrades.
 */
function mystickyelements_admin_init() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	global $wpdb, $pagenow;

	$chatway_action = isset( $_GET['mse_action'] ) ? sanitize_text_field( wp_unslash( $_GET['mse_action'] ) ) : null;
	$nonce          = isset( $_GET['nonce'] ) ? sanitize_text_field( wp_unslash( $_GET['nonce'] ) ) : null;
	if ( 'download_csv_file' === $chatway_action && ! empty( $nonce ) && wp_verify_nonce( $nonce, 'stickyelement-download-csv-file' ) ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Export fresh records from the custom table without persisting contact details in cache.
		$result = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}mystickyelement_contact_lists ORDER BY ID DESC" );

		// Stream directly to the browser; never write lead data to a file on disk.
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="mystickyelements-contact-leads.csv"' );
		header( 'X-Content-Type-Options: nosniff' );

		$fp     = fopen( 'php://output', 'w' );
		$fields = array( 'ID', 'Widget Name', 'Name', 'Phone', 'Email', 'Message', 'Page Link', 'Message Date' );
		fputcsv( $fp, $fields, ',', '"', '\\' );
		foreach ( $result as $res ) {
			$fields = array(
				$res->ID,
				$res->widget_element_name,
				$res->contact_name,
				$res->contact_phone,
				$res->contact_email,
				$res->contact_message,
				$res->page_link,
				$res->message_date,
			);

			fputcsv( $fp, array_map( 'mystickyelements_csv_escape_cell', $fields ), ',', '"', '\\' );
		}

		// PHP closes the output stream at request shutdown.
		exit;
	}

	if ( 'plugins.php' === $pagenow || 'my-sticky-elements' === ( $GLOBALS['plugin_page'] ?? '' ) ) {
		if ( '1' !== get_option( 'mystickyelements_leads_schema' ) ) {
			require_once ABSPATH . 'wp-admin/includes/upgrade.php';
			$table_name = $wpdb->prefix . 'mystickyelement_contact_lists';
			$columns    = array(
				'contact_option'      => 'varchar(255) NULL',
				'message_date'        => 'datetime NULL DEFAULT NULL',
				'widget_element_name' => "varchar(255) NULL DEFAULT 'default'",
				'custom_fields'       => 'longtext',
				'page_link'           => 'text NULL',
				'consent_checkbox'    => 'boolean NULL DEFAULT false',
				'ip_address'          => 'text NULL',
			);
			$complete   = true;
			foreach ( $columns as $column => $definition ) {
				if ( ! maybe_add_column( $table_name, $column, "ALTER TABLE $table_name ADD $column $definition" ) ) {
					$complete = false;
					break;
				}
			}
			if ( $complete ) {
				update_option( 'mystickyelements_leads_schema', '1', false );
			}
		}
	}

	if ( 'plugins.php' === $pagenow || 'my-sticky-elements-analytics' === ( $GLOBALS['plugin_page'] ?? '' ) ) {
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$charset_collate = $wpdb->get_charset_collate();
		$analytics_table = $wpdb->prefix . 'mystickyelement_widget_analysis';
		maybe_create_table(
			$analytics_table,
			"CREATE TABLE $analytics_table (
				id bigint(11) NOT NULL AUTO_INCREMENT,
				widget_id int(11) NULL,
				channel_slug varchar(50) NULL,
				no_of_views int(11) NOT NULL DEFAULT '0',
				no_of_clicks int(11) NOT NULL DEFAULT '0',
				analysis_date bigint(20) NOT NULL DEFAULT '0',
				PRIMARY KEY  (id)
			) $charset_collate;"
		);
	}

	if ( ! MSE_Widget_Storage::get_widgets() && ! get_option( 'mystickyelements-update_2_0' ) ) {
		MSE_Widget_Storage::save_widgets( array( 'MyStickyElements #1' ) );
		update_option( 'mystickyelements-update_2_0', true );
	}
}

/**
 * Return defaults for a widget settings section.
 *
 * @param string $section Settings section key.
 */
function mystickyelement_default_settings( $section ) {

	$contact_form = array(
		'enable'                         => 1,
		'name'                           => 1,
		'name_require'                   => '',
		'name_value'                     => '',
		'phone'                          => 1,
		'phone_require'                  => 1,
		'phone_value'                    => '',
		'email'                          => 1,
		'email_require'                  => 1,
		'email_value'                    => '',
		'message'                        => 1,
		'message_value'                  => '',
		'dropdown'                       => '',
		'dropdown_require'               => '',
		'submit_button_background_color' => '#7761DF',
		'submit_button_text_color'       => '#FFFFFF',
		'submit_button_text'             => 'Submit',
		'desktop'                        => 1,
		'mobile'                         => 1,
		'direction'                      => 'LTR',
		'tab_background_color'           => '#7761DF',
		'tab_text_color'                 => '#FFFFFF',
		'headine_text_color'             => '#7761DF',
		'text_in_tab'                    => 'Contact Us',
		'send_leads'                     => 'database',
		'sent_to_mail'                   => '',
		'form_css'                       => '',
		'placeholder_color'              => '#4F4F4F',
		'contact_title_text'             => 'Contact Form',
	);

	$social_channels = array(
		'enable'   => 1,
		'whatsapp' => 1,
	);

	$social_channels_tabs['whatsapp'] = array(
		'text'       => '',
		'hover_text' => 'WhatsApp',
		'bg_color'   => '#26D367',
		'desktop'    => 1,
		'mobile'     => 1,
	);

	$general_settings = array(
		'position'                      => 'left',
		'position_mobile'               => 'left',
		'open_tabs_when'                => 'hover',
		'mobile_behavior'               => 'disable',
		'flyout'                        => 'disable',
		'custom_position'               => '',
		'tabs_css'                      => '',
		'minimize_tab'                  => '1',
		'on_load_when'                  => 'open',
		'minimize_tab_background_color' => '#000000',
		'page_settings'                 => '',
		'placeholder_color'             => '#4F4F4F',
	);

	return $$section;
}

add_action( 'admin_footer', 'mystickyelements_admin_footer_style' );
/**
 * Print the admin footer styles.
 */
function mystickyelements_admin_footer_style() {
	?>
	<style>
	#adminmenu .toplevel_page_my-sticky-elements > ul > li:last-child {
		padding: 5px 10px;
	}
	#adminmenu .toplevel_page_my-sticky-elements > ul > li:last-child a {
		display: flex;
		background-color: #B78DEB;
		border-radius: 6px;
		font-size: 12px;
		gap: 4px;
		padding: 4px 8px;
		color: #ffffff;
		align-items: center;
		transition: all 0.2s linear;
		font-weight: normal;
		box-shadow: 0px 6px 8px 0px #B78DEB3D;
		justify-content: center;
	}
	#adminmenu .toplevel_page_my-sticky-elements > ul > li:last-child a:hover, #adminmenu .toplevel_page_my-sticky-elements > ul > li:last-child a.current {
		box-shadow: 0px 6px 8px 0px #B78DEB3D;
		color: #ffffff;
		background-color: #9565d0;
		font-weight: normal;
	}
	#adminmenu .toplevel_page_my-sticky-elements > ul > li:last-child a span {
		flex: 0 0 16px;
		height: 16px;
		background-color: #c5a4ef;
		border-radius: 4px;
		padding: 2px;
		display: inline-flex;
		transition: all 0.2s linear;
	}
	#adminmenu .toplevel_page_my-sticky-elements > ul > li:last-child a:hover span {
		background-color: #B78DEB;
	}
	#adminmenu .toplevel_page_my-sticky-elements > ul > li:last-child a span svg {
		width: 100%;
		height: 100%;
	}
	</style>
	<?php
}
