<?php
/**
 * Admin for My Sticky Elements.
 *
 * @package MyStickyElements
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'MyStickyElementsPage_pro' ) ) {

	/**
	 * Manage the plugin dashboard, settings and administrative requests.
	 */
	class MSE_Admin {

		/**
		 * Register WordPress hooks.
		 */
		public function __construct() {

			add_action( 'admin_menu', array( $this, 'add_mystickyelement_plugin_page' ), 9 );
			add_action( 'plugins_loaded', array( $this, 'mystickyelements_load_plugin_textdomain' ) );
			add_action( 'admin_enqueue_scripts', array( $this, 'mystickyelements_admin_enqueue_script' ), 99 );
			add_action( 'admin_head', array( $this, 'mystickyelement_inline_css_admin' ) );
			add_action( 'admin_init', array( $this, 'check_for_redirection' ) );
			add_action( 'wp_ajax_mystickyelement-social-tab', array( $this, 'mystickyelement_social_tab_add' ) );
			add_action( 'wp_ajax_mystickyelement_delete_db_record', array( $this, 'mystickyelement_delete_db_record' ) );
			add_action( 'wp_ajax_get_mse_chatway_status', array( $this, 'get_mse_chatway_status' ) );

			add_action( 'wp_ajax_myStickyelements_intro_popup_action', array( $this, 'mystickyelements_intro_popup_action' ) );
			add_action( 'wp_ajax_mystickyelement_widget_status', array( $this, 'mystickyelement_widget_status' ) );
			add_action( 'wp_ajax_mystickyelement_widget_rename', array( $this, 'mystickyelement_widget_rename' ) );
			add_action( 'wp_ajax_mystickyelement_widget_delete', array( $this, 'mystickyelement_widget_delete' ) );
			add_filter( 'plugin_action_links_' . MYSTICKYELEMENTS_BASE, array( $this, 'settings_link' ) );

			add_action( 'admin_footer', array( $this, 'mystickyelements_deactivate' ) );
			/* Send message to owner */
			add_action( 'wp_ajax_mystickyelements_admin_send_message_to_owner', array( $this, 'mystickyelements_admin_send_message_to_owner' ) );
			add_action( 'wp_ajax_mystickyelements_plugin_deactivate', array( $this, 'mystickyelements_plugin_deactivate' ) );

			add_action( 'wp_ajax_my_sticky_elements_bulks', array( $this, 'my_sticky_elements_bulks' ) );

			add_action( 'wp_ajax_mystickyelements_review_box', array( $this, 'mystickyelements_review_box' ) );
			add_action( 'wp_ajax_mystickyelements_review_box_message', array( $this, 'mystickyelements_review_box_message' ) );

			add_action( 'mse_inline_pro_button', array( $this, 'mse_inline_pro_button' ), 9 );
			add_action( 'mse_pro_button', array( $this, 'mse_pro_button' ), 9 );
		}

		/**
		 * Render the upgrade button.
		 */
		public function mse_pro_button() {
			?>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=my-sticky-elements-upgrade' ) ); ?>" class="mse-upgrade-now-button large-button" target="blank">
				<?php esc_html_e( 'Upgrade Now', 'mystickyelements' ); ?>
				<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M6 12L10 8L6 4" stroke="#092030" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"></path>
				</svg>
			</a>
			<?php
		}

		/**
		 * Render the inline upgrade link.
		 */
		public function mse_inline_pro_button() {
			$upgrade_url = admin_url( 'admin.php?page=my-sticky-elements-upgrade' );
			?>
				<div class="relative inline-flex inline-upgrade-link">
					<a href="<?php echo esc_url( $upgrade_url ); ?>" target="_blank">
						<svg width="19" height="14" viewBox="0 0 19 14" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M17.7525 3.19918C17.5738 3.04995 17.3566 2.95397 17.126 2.9222C16.8953 2.89043 16.6603 2.92414 16.4478 3.01949L12.4947 4.77731L10.1978 0.636682C10.0881 0.443367 9.929 0.282603 9.73687 0.170762C9.54474 0.0589211 9.3264 0 9.10409 0C8.88177 0 8.66343 0.0589211 8.4713 0.170762C8.27917 0.282603 8.12012 0.443367 8.01034 0.636682L5.71346 4.77731L1.76034 3.01949C1.54745 2.92428 1.31218 2.89052 1.08111 2.92203C0.850039 2.95354 0.632393 3.04906 0.452773 3.1978C0.273153 3.34653 0.138723 3.54255 0.0646786 3.76369C-0.00936533 3.98483 -0.02007 4.22228 0.0337749 4.44918L2.01815 12.9101C2.05609 13.0739 2.1269 13.2283 2.22627 13.3639C2.32565 13.4996 2.45152 13.6136 2.59627 13.6992C2.79225 13.8165 3.01631 13.8786 3.24471 13.8789C3.35574 13.8787 3.46619 13.8629 3.57284 13.832C7.18988 12.832 11.0105 12.832 14.6275 13.832C14.9578 13.9188 15.309 13.8711 15.6041 13.6992C15.7497 13.6147 15.8763 13.501 15.9758 13.3652C16.0753 13.2294 16.1456 13.0744 16.1822 12.9101L18.1744 4.44918C18.2276 4.22221 18.2163 3.98488 18.1418 3.76399C18.0672 3.54311 17.9324 3.34747 17.7525 3.19918Z" fill="url(#paint0_linear_12203_17671)"/>
						</svg>
					</a>
					<div class="mse-upgrade-box flex flex-col gap-4 items-center justify-center">
						<div class="mse-upgrade-icon">
							<svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M26.1824 8.06186C25.9315 7.85233 25.6266 7.71758 25.3027 7.67297C24.9789 7.62837 24.6489 7.6757 24.3507 7.80958L18.8005 10.2776L15.5756 4.4641C15.4215 4.19268 15.1982 3.96697 14.9284 3.80994C14.6587 3.65292 14.3521 3.57019 14.04 3.57019C13.7279 3.57019 13.4213 3.65292 13.1516 3.80994C12.8818 3.96697 12.6585 4.19268 12.5044 4.4641L9.27954 10.2776L3.72934 7.80958C3.43044 7.6759 3.10011 7.6285 2.77569 7.67274C2.45127 7.71698 2.1457 7.85109 1.89351 8.05992C1.64132 8.26874 1.45258 8.54395 1.34862 8.85443C1.24466 9.16492 1.22963 9.49829 1.30523 9.81686L4.09131 21.6961C4.14458 21.926 4.24399 22.1428 4.38351 22.3332C4.52303 22.5237 4.69976 22.6838 4.903 22.8039C5.17814 22.9686 5.49273 23.0558 5.81341 23.0562C5.96929 23.0559 6.12436 23.0337 6.27409 22.9904C11.3524 21.5863 16.7166 21.5863 21.7949 22.9904C22.2586 23.1123 22.7517 23.0452 23.166 22.8039C23.3705 22.6853 23.5482 22.5257 23.6879 22.335C23.8276 22.1443 23.9263 21.9268 23.9777 21.6961L26.7748 9.81686C26.8495 9.4982 26.8337 9.16498 26.729 8.85486C26.6243 8.54473 26.435 8.27005 26.1824 8.06186Z" fill="white"/>
							</svg>
						</div>
						<div class="text-center text-sm font-medium color-[#092030]">
							<?php esc_html_e( 'Upgrade now to enjoy awesome Pro features!', 'mystickyelements' ); ?>
						</div>
						<div class="text-center">
							<a href="<?php echo esc_url( $upgrade_url ); ?>" target="_blank" class="mse-upgrade-now-button">
								<?php esc_html_e( 'Upgrade Now', 'mystickyelements' ); ?>
								<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M6 12L10 8L6 4" stroke="#092030" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</a>
						</div>
					</div>
				</div>
			<?php
		}


		/**
		 * Add the settings link to the plugin actions.
		 *
		 * @param array $links Plugin action links.
		 */
		public function settings_link( $links ) {
			$settings_link      = '<a href="' . admin_url( 'admin.php?page=my-sticky-elements' ) . '">Settings</a>';
			$links['need_help'] = '<a href="https://premio.io/help/mystickyelements" target="_blank">' . __( 'Need help?', 'mystickyelements' ) . '</a>';

			$links['go_pro'] = '<a href="' . admin_url( 'admin.php?page=my-sticky-elements-upgrade' ) . '" style="color: #FF5983; font-weight: bold; display: inline-block; border: solid 1px #FF5983; border-radius: 4px; padding: 0 5px;">' . __( 'Upgrade', 'mystickyelements' ) . '</a>';

			array_unshift( $links, $settings_link );
			return $links;
		}

		/**
		 * Load plugin translations.
		 */
		public function mystickyelements_load_plugin_textdomain() {
			load_plugin_textdomain( 'mystickyelements', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
		}

		/**
		 * Load scripts and styles for plugin screens.
		 *
		 * @param string $page Current admin screen hook.
		 */
		public function mystickyelements_admin_enqueue_script( $page ) {
			if ( 'mystickyelements_page_my-sticky-elements-chatway-plugin' === $page ) {
				wp_enqueue_script( 'thickbox' );
				wp_enqueue_style( 'thickbox.css', '/' . WPINC . '/js/thickbox/thickbox.css', null, '1.0' );
				return;
			}
			$plugin_page = $GLOBALS['plugin_page'] ?? '';
			if ( 'my-sticky-elements-analytics' === $plugin_page ) {
				wp_enqueue_style( 'mystickyelements-lato', 'https://fonts.googleapis.com/css?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap', array(), MY_STICKY_ELEMENT_VERSION );
			}
			if ( in_array( $plugin_page, array( 'my-sticky-elements', 'my-sticky-elements-new-widget' ), true ) ) {
				$settings     = MSE_Widget_Storage::get( 'general_settings' );
				$font         = $settings['font_family'] ?? '';
				$system_fonts = array( 'Arial', 'Tahoma', 'Verdana', 'Helvetica', 'Times New Roman', 'Trebuchet MS', 'Georgia', 'Open Sans Hebrew', 'System Stack' );
				if ( '' !== $font && ! in_array( $font, $system_fonts, true ) ) {
					wp_enqueue_style( 'mystickyelements-preview-font', 'https://fonts.googleapis.com/css?family=' . rawurlencode( $font ) . ':400,500,600,700', array(), MY_STICKY_ELEMENT_VERSION );
				}
			}
			if ( in_array( $plugin_page, array( 'my-sticky-elements', 'my-sticky-elements-leads', 'my-sticky-elements-new-widget', 'recommended-plugins', 'my-sticky-elements-analytics', 'my-sticky-elements-integration', 'my-sticky-elements-upgrade', 'my-sticky-elements-chatway-plugin' ), true ) ) {
				$is_shown = MSE_SIGNUP_CLASS::check_modal_status();
				if ( $is_shown ) {
					wp_enqueue_script( 'mailcheck-js', plugins_url( '/dist/js/mailcheck.js', __FILE__ ), array( 'jquery' ), MY_STICKY_ELEMENT_VERSION, true );
					wp_enqueue_script( 'autocomplete-email-js', plugins_url( '/dist/js/email-autocomplete.js', __FILE__ ), array( 'jquery' ), MY_STICKY_ELEMENT_VERSION, true );
					wp_enqueue_style( 'mystickyelements-help-css', plugins_url( '/dist/css/mystickyelements-help.css', __FILE__ ), array(), MY_STICKY_ELEMENT_VERSION );
					wp_style_add_data( 'mystickyelements-help-css', 'rtl', 'replace' );
				} else {
					wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css?family=Poppins:400,500,600,700', array(), MY_STICKY_ELEMENT_VERSION );
					wp_enqueue_style( 'font-awesome-css', plugins_url( '/dist/css/font-awesome.css', __FILE__ ), array(), MY_STICKY_ELEMENT_VERSION );
					wp_enqueue_style( 'wp-color-picker' );
					wp_enqueue_style( 'mystickyelements-admin-css', plugins_url( '/dist/css/mystickyelements-admin.css', __FILE__ ), array(), MY_STICKY_ELEMENT_VERSION );
					wp_enqueue_style( 'mse-app', plugins_url( '/dist/css/app.css', __FILE__ ), array(), MY_STICKY_ELEMENT_VERSION );

					wp_enqueue_style( 'select2-css', plugins_url( '/dist/css/select2.css', __FILE__ ), array(), MY_STICKY_ELEMENT_VERSION );
					wp_enqueue_style( 'mystickyelements-front-css', plugins_url( '/dist/css/mystickyelements-front.css', __FILE__ ), array(), MY_STICKY_ELEMENT_VERSION );
					wp_enqueue_style( 'mystickyelements-help-css', plugins_url( '/dist/css/mystickyelements-help.css', __FILE__ ), array(), MY_STICKY_ELEMENT_VERSION );
					wp_enqueue_style( 'wp-jquery-ui-dialog' );
					wp_enqueue_script( 'jquery-ui-dialog' );
					wp_enqueue_script( 'wp-color-picker' );
					wp_enqueue_script( 'jquery-ui-sortable' );
					wp_enqueue_script( 'jquery-effects-shake' );
					wp_enqueue_media();

					wp_enqueue_script( 'thickbox' );
					wp_enqueue_style( 'thickbox.css', '/' . WPINC . '/js/thickbox/thickbox.css', null, '1.0' );

					wp_enqueue_style( 'mystickyelements-star-rating-svg', plugins_url( 'dist/css/star-rating-svg.css', __FILE__ ), array(), MY_STICKY_ELEMENT_VERSION );
					wp_enqueue_script( 'mystickyelements-star-rating-svg', plugins_url( 'dist/js/star-rating-svg.js', __FILE__ ), array( 'jquery' ), MY_STICKY_ELEMENT_VERSION, true );

					wp_enqueue_script( 'select2-js', plugins_url( 'dist/js/select2.js', __FILE__ ), array( 'jquery' ), MY_STICKY_ELEMENT_VERSION, true );
					wp_enqueue_script( 'timepicker-js', plugins_url( 'dist/js/timepicker.js', __FILE__ ), array( 'jquery' ), MY_STICKY_ELEMENT_VERSION, false );
					wp_enqueue_script( 'confetti-js', plugins_url( 'dist/js/confetti.js', __FILE__ ), array( 'jquery' ), MY_STICKY_ELEMENT_VERSION, true );

					wp_enqueue_script( 'mailcheck-js', plugins_url( 'dist/js/mailcheck.js', __FILE__ ), array( 'jquery' ), MY_STICKY_ELEMENT_VERSION, true );
					wp_enqueue_script( 'autocomplete-email-js', plugins_url( 'dist/js/email-autocomplete.js', __FILE__ ), array( 'jquery' ), MY_STICKY_ELEMENT_VERSION, true );

					wp_enqueue_script( 'mystickyelements-js', plugins_url( 'dist/js/mystickyelements-admin.js', __FILE__ ), array( 'jquery' ), MY_STICKY_ELEMENT_VERSION, true );
					wp_enqueue_script( 'mse-app', plugins_url( 'dist/js/app.js', __FILE__ ), array( 'jquery' ), MY_STICKY_ELEMENT_VERSION, true );

					$locale_settings = array(
						'ajaxurl'       => admin_url( 'admin-ajax.php' ),
						'ajax_nonce'    => wp_create_nonce( 'mystickyelements_admin' ),
						'has_js_access' => current_user_can( 'unfiltered_html' ) ? true : false,
						'js_message'    => esc_html__( "Please remove the JavaScript from the channels or ask the website's administrator to give you access to add JavaScript.", 'mystickyelements' ),
						'remove'        => esc_html__( 'Remove', 'mystickyelements' ),
						'upgrade_url'   => esc_url( admin_url( 'admin.php?page=my-sticky-elements-upgrade' ) ),
					);
					wp_localize_script( 'mystickyelements-js', 'mystickyelements', $locale_settings );
				}
			}

			if ( 'my-sticky-elements-upgrade' === ( $GLOBALS['plugin_page'] ?? '' ) ) {
				wp_enqueue_style( 'mystickyelements-pricing-table', plugins_url( 'dist/css/pricing-table.css', __FILE__ ), array(), MY_STICKY_ELEMENT_VERSION );
				$query_args = array(
					'family' => 'Poppins:wght@400;500;600;700&display=swap',
					'subset' => 'latin,latin-ext',
				);
				wp_enqueue_style( 'google-poppins-fonts', add_query_arg( $query_args, 'https://fonts.googleapis.com/css2' ), array(), MY_STICKY_ELEMENT_VERSION );

				wp_enqueue_script( 'mystickyelements-slick', plugins_url( 'dist/js/slick.js', __FILE__ ), array( 'jquery' ), MY_STICKY_ELEMENT_VERSION, true );
			}
		}

		/**
		 * Redirect away from the empty leads screen when the form is disabled.
		 */
		public function check_for_redirection() {
			$page = $GLOBALS['plugin_page'] ?? '';
			if ( 'my-sticky-elements-leads' === $page ) {
				$total_leads                 = $this->total_my_sticky_elements_widgets(); // Total number of my sticky elements contact form leads.
				$contact_form_channel_active = $this->is_contact_form_channel_active(); // True if contact form is enabled, false otherwise.
				if ( '0' === (string) $total_leads && ! $contact_form_channel_active ) {
					wp_safe_redirect( admin_url( 'admin.php?page=my-sticky-elements' ) );
					exit;
				}
			}
		}

		/**
		 * Print the admin menu styles.
		 */
		public function mystickyelement_inline_css_admin() {
			global $submenu;
			$parent_slug                 = 'my-sticky-elements';
			$elements_widgets            = MSE_Widget_Storage::get_widgets();
			$total_leads                 = $this->total_my_sticky_elements_widgets(); // Total number of my sticky elements contact form leads.
			$contact_form_channel_active = $this->is_contact_form_channel_active(); // True if contact form is enabled, false otherwise.

			if ( isset( $submenu[ $parent_slug ] ) ) {
				foreach ( $submenu[ $parent_slug ] as &$item ) {
					if ( isset( $item[2] ) && 'my-sticky-elements-leads' === $item[2] ) {
						$item[4] = 'mse-admin-menu-leads'; // add your class here.
					}
					if ( isset( $item[2] ) && 'my-sticky-elements-new-widget' === $item[2] ) {
						$item[4] = 'mse-admin-menu-upgrade'; // add your class here.
					}
					if ( isset( $item[0] ) && 'MSE upgrade' === $item[0] ) {
						$item[4] = 'mse-admin-menu-upgrade'; // add your class here.
					}
				}
			}

			?>
			<style>
				.mse-admin-menu-upgrade {
					display: none !important;
				}
				<?php
				if ( empty( $elements_widgets ) ) {
					echo '#toplevel_page_my-sticky-elements ul.wp-submenu .wp-first-item {
							display: none !important;
						}';
				}
				if ( '0' === (string) $total_leads && ! $contact_form_channel_active ) {
					echo '#toplevel_page_my-sticky-elements ul.wp-submenu .mse-admin-menu-leads {
							display: none !important;
						}';
				}
				?>
			</style>
			<?php
		}


		/**
		 * Total number of my sticky elements contact form leads
		 *
		 * @return int Total number of contact form leads
		 */
		public function total_my_sticky_elements_widgets() {
			global $wpdb;
			$table_name  = $wpdb->prefix . 'mystickyelement_contact_lists';
			$total_leads = wp_cache_get( 'lead_count', 'mystickyelements' );
			if ( false !== $total_leads ) {
				return (int) $total_leads;
			}
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Check the custom table exists before counting leads on older installations.
			if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table_name ) ) ) !== $table_name ) {
				return 0;
			}
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Read the custom table count on a cache miss.
			$total_leads = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}mystickyelement_contact_lists" );
			wp_cache_set( 'lead_count', $total_leads, 'mystickyelements', MINUTE_IN_SECONDS );
			return $total_leads;
		}


		/**
		 * Is contact Form active
		 *
		 * @return bool True if contact form is enabled, false otherwise
		 */
		public function is_contact_form_channel_active() {
			$contact_form = MSE_Widget_Storage::get( 'contact_form', '' );

			// Check if contact form exists and is enabled.
			if ( $contact_form && isset( $contact_form['enable'] ) && 1 === intval( $contact_form['enable'] ) ) {
				return true;
			}

			return false;
		}

		/**
		 * Register the dashboard and its submenus.
		 */
		public function add_mystickyelement_plugin_page() {

			$get_data = filter_input_array( INPUT_GET );
			if ( isset( $get_data['hide_mserecommended_plugin'] ) && isset( $get_data['nonce'] ) ) {
				if ( current_user_can( 'manage_options' ) ) {
					$nonce = $get_data['nonce'];
					if ( wp_verify_nonce( $nonce, 'mse_recommended_plugin' ) ) {
						update_option( 'hide_mserecommended_plugin', true );
					}
				}
			}
			$hide_mserecommended_plugin = get_option( 'hide_mserecommended_plugin' );
			$elements_widgets           = MSE_Widget_Storage::get_widgets();

			$total_leads                 = $this->total_my_sticky_elements_widgets(); // Total number of my sticky elements contact form leads.
			$contact_form_channel_active = $this->is_contact_form_channel_active(); // True if contact form is enabled, false otherwise.
			$new_widget_link             = ( ! empty( $elements_widgets ) ) ? 'my-sticky-elements-new-widget' : 'my-sticky-elements&widget=0';
			$default_widget_name         = 'Dashboard';
			add_menu_page(
				'Settings Admin',
				'My Sticky Elements',
				'manage_options',
				'my-sticky-elements',
				array( $this, 'mystickyelements_admin_settings_page' ),
				'dashicons-sticky'
			);
			if ( ! empty( $elements_widgets ) && count( $elements_widgets ) > 0 ) {
				add_submenu_page(
					'my-sticky-elements',
					'Settings Admin',
					'Dashboard',
					'manage_options',
					'my-sticky-elements',
					array( $this, 'mystickyelements_admin_settings_page' )
				);
			} else {
				add_submenu_page(
					'my-sticky-elements',
					'Settings Admin',
					'+ Create New Widget',
					'manage_options',
					$new_widget_link,
					array( $this, 'mystickyelements_admin_new_widget_page' )
				);
			}
			add_submenu_page(
				'my-sticky-elements',
				'Settings Admin',
				'MSE upgrade',
				'manage_options',
				$new_widget_link,
				array( $this, 'mystickyelements_admin_new_widget_page' )
			);

			if ( class_exists( 'Chatway' ) ) {
				add_submenu_page(
					'my-sticky-elements',
					'Settings Admin',
					'Chatway Live Chat',
					'manage_options',
					'manage-chatway-plugin',
					array( $this, 'mystickyelements_manage_chatway_plugin' )
				);
			} else {
				add_submenu_page(
					'my-sticky-elements',
					'Settings Admin',
					'Chatway Live Chat',
					'manage_options',
					'my-sticky-elements-chatway-plugin',
					array( $this, 'mystickyelements_install_chatway_plugin' )
				);
			}

			if ( $contact_form_channel_active ) {
				add_submenu_page(
					'my-sticky-elements',
					'Settings Admin',
					'Integrations',
					'manage_options',
					'my-sticky-elements-integration',
					array( $this, 'mystickyelements_admin_integration_page' )
				);
			}

			add_submenu_page(
				'my-sticky-elements',
				'Settings Admin',
				'Widget Analytics',
				'manage_options',
				'my-sticky-elements-analytics',
				array(
					$this,
					'mystickyelements_admin_widget_analytics_page',
				)
			);

			add_submenu_page(
				'my-sticky-elements',
				'Settings Admin',
				'Contact Form Leads',
				'manage_options',
				'my-sticky-elements-leads',
				array( $this, 'mystickyelements_admin_leads_page' )
			);
			if ( ! $hide_mserecommended_plugin ) {
				add_submenu_page(
					'my-sticky-elements',
					'Recommended Plugins',
					'Recommended Plugins',
					'manage_options',
					'recommended-plugins',
					array( $this, 'mystickyelements_recommended_plugins' )
				);
			}

			add_submenu_page(
				'my-sticky-elements',
				esc_html__( 'Upgrade to Pro', 'mystickyelements' ),
				'<span><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M13.0518 4.01946C12.9266 3.91499 12.7747 3.84781 12.6132 3.82557C12.4517 3.80333 12.2872 3.82693 12.1385 3.89367L9.3713 5.12414L7.76349 2.22571C7.68664 2.09039 7.5753 1.97785 7.44081 1.89956C7.30632 1.82127 7.15348 1.78003 6.99786 1.78003C6.84224 1.78003 6.6894 1.82127 6.55491 1.89956C6.42042 1.97785 6.30908 2.09039 6.23224 2.22571L4.62442 5.12414L1.85724 3.89367C1.70822 3.82703 1.54352 3.8034 1.38178 3.82545C1.22003 3.84751 1.06768 3.91437 0.941941 4.01849C0.816207 4.1226 0.722106 4.25982 0.670275 4.41461C0.618444 4.56941 0.610951 4.73562 0.648642 4.89446L2.0377 10.8171C2.06427 10.9318 2.11383 11.0399 2.18339 11.1348C2.25295 11.2297 2.34107 11.3096 2.44239 11.3695C2.57957 11.4516 2.73642 11.495 2.8963 11.4952C2.97402 11.4951 3.05133 11.484 3.12599 11.4624C5.65792 10.7624 8.33233 10.7624 10.8643 11.4624C11.0955 11.5232 11.3413 11.4898 11.5479 11.3695C11.6498 11.3103 11.7384 11.2307 11.8081 11.1357C11.8777 11.0406 11.9269 10.9321 11.9525 10.8171L13.3471 4.89446C13.3843 4.73558 13.3764 4.56945 13.3243 4.41482C13.2721 4.2602 13.1777 4.12326 13.0518 4.01946V4.01946Z" fill="white"/>
</svg></span> ' . esc_html__( 'Upgrade to Pro', 'mystickyelements' ),
				'manage_options',
				'my-sticky-elements-upgrade',
				array( $this, 'mystickyelements_admin_upgrade_to_pro' )
			);
		}

		/**
		 * Render the analytics preview.
		 */
		public function mystickyelements_admin_widget_analytics_page() {
			$is_shown = MSE_SIGNUP_CLASS::check_modal_status();
			if ( $is_shown ) {
				/* Signup Form When first time activate plugin */
				include_once MYSTICKYELEMENTS_PATH . '/admin/email-signup.php';
			} else {
				include __DIR__ . '/mystickyelements-admin-widgetanalytics.php';
			}
		}

		/**
		 * Clean a setting according to its field type.
		 *
		 * @param mixed  $value Value to process.
		 * @param string $type Field type.
		 */
		public static function sanitize_options( $value, $type = '' ) {

			if ( 'int' === $type ) {
				$value = filter_var( $value, FILTER_SANITIZE_NUMBER_INT );
			} elseif ( 'email' === $type ) {
				$value = sanitize_email( $value );
			} elseif ( 'url' === $type ) {
				$value = esc_url_raw( $value );
			} elseif ( 'sql' === $type ) {
				$value = esc_sql( $value );
			} else {
				$value = sanitize_text_field( $value );
			}
			return $value;
		}

		/**
		 * Render the upgrade or signup screen.
		 */
		public function mystickyelements_admin_upgrade_to_pro() {
			$is_shown = MSE_SIGNUP_CLASS::check_modal_status();
			if ( $is_shown ) {
				/* Signup Form When first time activate plugin */
				include_once MYSTICKYELEMENTS_PATH . '/admin/email-signup.php';
			} else {
				include_once __DIR__ . '/upgrade-to-pro.php';
			}
		}

		/**
		 * Save submitted settings and render the widget editor.
		 */
		public function mystickyelements_admin_settings_page() {
			global $wpdb;
			$is_shown = MSE_SIGNUP_CLASS::check_modal_status();
			if ( '1' !== (string) $is_shown ) {
				/* Signup Form When first time activate plugin */
				require_once MYSTICKYELEMENTS_PATH . 'admin/stickyelements-review-popup.php';
			}

			$widget_tab_index = 'mystickyelements-contact-form';
			$submit_nonce     = isset( $_POST['mystickyelement-submit'] ) ? sanitize_text_field( wp_unslash( $_POST['mystickyelement-submit'] ) ) : '';
			if ( ( isset( $_POST['mystickyelement-submit'] ) || isset( $_POST['general-settings'] ) ) && ! wp_verify_nonce( $submit_nonce, 'mystickyelement-submit' ) ) {
				echo '<div class="error settings-error notice is-dismissible "><p><strong>' . esc_html__( 'Unable to complete your request', 'mystickyelements' ) . '</p></strong></div>';
			} elseif ( ! empty( $_POST['general-settings'] ) && is_array( $_POST['general-settings'] ) && current_user_can( 'manage_options' ) ) {
				// Saving fails until existing widgets have been copied, so do not report success.
				if ( ! MSE_Widget_Post_Sync::ensure_migrated() ) {
					wp_die( esc_html__( 'Your widgets could not be saved. Please go back and try again.', 'mystickyelements' ) );
				}

				/* Save/Update Contact Form tab */
				$widget_tab_index = isset( $_POST['hide_tab_index'] ) ? sanitize_key( wp_unslash( $_POST['hide_tab_index'] ) ) : 'mystickyelements-contact-form';

				$elements_widgets[] = isset( $_POST['widget_name'] ) ? sanitize_text_field( wp_unslash( $_POST['widget_name'] ) ) : 'MyStickyElements #1';

				MSE_Widget_Storage::save_widgets( $elements_widgets );

				$contact_field = isset( $_POST['contact-field'] ) ? map_deep( wp_unslash( $_POST['contact-field'] ), 'sanitize_text_field' ) : array();
				MSE_Widget_Storage::save( 'contact_field', '', $contact_field );

				$post = array();
				if ( isset( $_POST['contact-form'] ) && is_array( $_POST['contact-form'] ) ) {
					$contact = map_deep( wp_unslash( $_POST['contact-form'] ), 'sanitize_textarea_field' );

					if ( isset( $contact['enable'] ) ) {
						$post['enable'] = self::sanitize_options( $contact['enable'], 'int' );
					}

					if ( isset( $contact['name'] ) ) {
						$post['name'] = self::sanitize_options( $contact['name'], 'int' );
					}

					if ( isset( $contact['name_require'] ) ) {
						$post['name_require'] = self::sanitize_options( $contact['name_require'], 'int' );
					}

					if ( isset( $contact['name_value'] ) ) {
						$post['name_value'] = self::sanitize_options( $contact['name_value'] );
					}

					if ( isset( $contact['phone'] ) ) {
						$post['phone'] = self::sanitize_options( $contact['phone'], 'int' );
					}

					if ( isset( $contact['phone_require'] ) ) {
						$post['phone_require'] = self::sanitize_options( $contact['phone_require'], 'int' );
					}

					if ( isset( $contact['phone_unique'] ) ) {
						$post['phone_unique'] = self::sanitize_options( $contact['phone_unique'], 'int' );
					}

					if ( isset( $contact['phone_formate'] ) ) {
						$post['phone_formate'] = self::sanitize_options( $contact['phone_formate'], 'int' );
					}

					if ( isset( $contact['phone_value'] ) ) {
						$post['phone_value'] = self::sanitize_options( $contact['phone_value'] );
					}

					if ( isset( $contact['email'] ) ) {
						$post['email'] = self::sanitize_options( $contact['email'], 'int' );
					}

					if ( isset( $contact['email_require'] ) ) {
						$post['email_require'] = self::sanitize_options( $contact['email_require'], 'int' );
					}

					if ( isset( $contact['email_unique'] ) ) {
						$post['email_unique'] = self::sanitize_options( $contact['email_unique'], 'int' );
					}

					if ( isset( $contact['email_value'] ) ) {
						$post['email_value'] = self::sanitize_options( $contact['email_value'] );
					}

					if ( isset( $contact['message'] ) ) {
						$post['message'] = self::sanitize_options( $contact['message'], 'int' );
					}

					if ( isset( $contact['message_require'] ) ) {
						$post['message_require'] = self::sanitize_options( $contact['message_require'], 'int' );
					}

					if ( isset( $contact['message_value'] ) ) {
						$post['message_value'] = self::sanitize_options( $contact['message_value'] );
					}
					if ( isset( $contact['dropdown'] ) ) {
						$post['dropdown'] = self::sanitize_options( $contact['dropdown'], 'int' );
					}

					if ( isset( $contact['dropdown_require'] ) ) {
						$post['dropdown_require'] = self::sanitize_options( $contact['dropdown_require'], 'int' );
					}

					if ( isset( $contact['submit_button_background_color'] ) ) {
						$post['submit_button_background_color'] = self::sanitize_options( $contact['submit_button_background_color'] );
					}

					if ( isset( $contact['submit_button_text_color'] ) ) {
						$post['submit_button_text_color'] = self::sanitize_options( $contact['submit_button_text_color'] );
					}

					if ( isset( $contact['submit_button_text'] ) ) {
						$post['submit_button_text'] = self::sanitize_options( $contact['submit_button_text'] );
					}

					if ( isset( $contact['tab_background_color'] ) ) {
						$post['tab_background_color'] = self::sanitize_options( $contact['tab_background_color'] );
					}

					if ( isset( $contact['tab_text_color'] ) ) {
						$post['tab_text_color'] = self::sanitize_options( $contact['tab_text_color'] );
					}
					if ( isset( $contact['form_bg_color'] ) ) {
						$post['form_bg_color'] = self::sanitize_options( $contact['form_bg_color'] );
					}
					if ( isset( $contact['headine_text_color'] ) ) {
						$post['headine_text_color'] = self::sanitize_options( $contact['headine_text_color'] );
					}

					if ( isset( $contact['text_in_tab'] ) ) {
						$post['text_in_tab'] = self::sanitize_options( $contact['text_in_tab'] );
					}

					if ( isset( $contact['contact_title_text'] ) ) {
						$post['contact_title_text'] = self::sanitize_options( $contact['contact_title_text'] );
					}

					if ( isset( $contact['input_border_radius'] ) ) {
						$post['input_border_radius'] = self::sanitize_options( $contact['input_border_radius'] );
					}

					if ( isset( $contact['send_leads'] ) && is_array( $contact['send_leads'] ) ) {
						$post['send_leads'] = array_map( array( self::class, 'sanitize_options' ), $contact['send_leads'] );
					}

					if ( isset( $contact['sent_to_mail'] ) ) {
						$post['sent_to_mail'] = self::sanitize_options( $contact['sent_to_mail'] );
					}

					if ( isset( $contact['direction'] ) ) {
						$post['direction'] = self::sanitize_options( $contact['direction'] );
					}

					if ( isset( $contact['direction'] ) ) {
						$post['direction'] = self::sanitize_options( $contact['direction'] );
					}

					if ( isset( $contact['desktop'] ) ) {
						$post['desktop'] = self::sanitize_options( $contact['desktop'], 'int' );
					}

					if ( isset( $contact['mobile'] ) ) {
						$post['mobile'] = self::sanitize_options( $contact['mobile'], 'int' );
					}
					if ( isset( $contact['dropdown-placeholder'] ) ) {
						$post['dropdown-placeholder'] = self::sanitize_options( $contact['dropdown-placeholder'] );
					}
					if ( isset( $contact['dropdown-option'] ) && is_array( $contact['dropdown-option'] ) ) {
						$post['dropdown-option'] = filter_var_array( $contact['dropdown-option'] );
					}
					if ( isset( $contact['redirect'] ) ) {
						$post['redirect'] = self::sanitize_options( $contact['redirect'], 'int' );
					}
					if ( isset( $contact['redirect_link'] ) ) {
						$post['redirect_link'] = self::sanitize_options( $contact['redirect_link'] );
					}

					if ( isset( $contact['close_form_automatic'] ) ) {
						$post['close_form_automatic'] = self::sanitize_options( $contact['close_form_automatic'], 'int' );
					}

					if ( isset( $contact['close_after'] ) ) {
						$post['close_after'] = self::sanitize_options( $contact['close_after'], 'int' );
					}
				}
				MSE_Widget_Storage::save( 'contact_form', '', $post );

				/* Save/Update Social Channels tabs */
				$social_channels = array();
				if ( isset( $_POST['social-channels'] ) ) {
					if ( ! empty( $_POST['social-channels'] ) && is_array( $_POST['social-channels'] ) ) {
						$social_channels = map_deep( wp_unslash( $_POST['social-channels'] ), 'absint' );
						foreach ( $social_channels as $key => $val ) {
							$social_channels[ $key ] = self::sanitize_options( $val, 'int' );
						}
					}
				}
				MSE_Widget_Storage::save( 'social_channels', '', $social_channels );

				$social_channels_tab = array();
				if ( isset( $_POST['social-channels-tab'] ) ) {
					if ( ! empty( $_POST['social-channels-tab'] ) && is_array( $_POST['social-channels-tab'] ) ) {
						foreach ( map_deep( wp_unslash( $_POST['social-channels-tab'] ), 'wp_kses_post' ) as $key => $option ) {
							if ( ! is_array( $option ) ) {
								continue;
							}
							if ( isset( $option['text'] ) ) {
								if ( false !== strpos( $key, 'custom_channel' ) ) {
									if ( is_super_admin() ) {
										$option['text'] = self::sanitize_options( $option['text'] );
									} else {
										$option['text'] = esc_url( $option['text'] );
									}
								} elseif ( false !== strpos( $key, 'custom_shortcode' ) ) {
									$option['text'] = $option['text'];
								} else {
									$option['text'] = self::sanitize_options( $option['text'] );
								}
							}
							if ( isset( $option['desktop'] ) ) {
								$option['desktop'] = self::sanitize_options( $option['desktop'], 'int' );
							}
							if ( isset( $option['mobile'] ) ) {
								$option['mobile'] = self::sanitize_options( $option['mobile'], 'int' );
							}
							if ( isset( $option['bg_color'] ) ) {
								$option['bg_color'] = self::sanitize_options( $option['bg_color'] );
							}
							if ( isset( $option['icon_text'] ) ) {
								$option['icon_text'] = self::sanitize_options( $option['icon_text'] );
							}
							if ( isset( $option['hover_text'] ) ) {
								$option['hover_text'] = self::sanitize_options( $option['hover_text'] );
							}
							if ( isset( $option['open_new_tab'] ) ) {
								$option['open_new_tab'] = self::sanitize_options( $option['open_new_tab'] );
							}
							if ( isset( $option['pre_set_message'] ) ) {
								$option['pre_set_message'] = self::sanitize_options( $option['pre_set_message'] );
							}

							$social_channels_tab[ $key ] = $option;
						}
					}
				}
				MSE_Widget_Storage::save( 'social_channels_tabs', '', $social_channels_tab );

				/* Save/Update General Settings */
				$general_setting = array();
				if ( isset( $_POST['general-settings'] ) ) {
					if ( ! empty( $_POST['general-settings'] ) && is_array( $_POST['general-settings'] ) ) {
						foreach ( map_deep( wp_unslash( $_POST['general-settings'] ), 'sanitize_text_field' ) as $key => $value ) {
							$general_setting[ $key ] = self::sanitize_options( $value );
						}
					}
				}
				MSE_Widget_Storage::save( 'general_settings', '', $general_setting );

				/* Send Email Afte set email */
				if ( isset( $contact['send_leads'] ) && 'mail' === $contact['send_leads'] && ! empty( $contact['sent_to_mail'] ) && ! get_option( 'mystickyelements-contact-mail-sent' ) ) {
					$send_mail = sanitize_email( $contact['sent_to_mail'] );

					$subject = 'Great job! You created your contact form successfully';
					$message = 'Thanks for using MyStickyElements! If you see this message in your spam folder, please click on "Report not spam" so you will get the next leads into your inbox.';

					$blog_name  = get_bloginfo( 'name' );
					$blog_email = get_bloginfo( 'admin_email' );

					$headers  = "MIME-Version: 1.0\r\n";
					$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
					$headers .= 'From: ' . $blog_name . ' <' . $blog_email . '>' . "\r\n";
					$headers .= 'X-Mailer: PHP/' . phpversion() . "\r\n";

					if ( wp_mail( $send_mail, $subject, $message, $headers ) ) {
						update_option( 'mystickyelements-contact-mail-sent', true );
					}
				}
				$this->mystickyelements_clear_all_caches();

				if ( isset( $_POST['save_and_view_dashboard'] ) && ! empty( $_POST['save_and_view_dashboard'] ) ) {
					echo '<script type="text/javascript"> jQuery("#loader").show(); </script>';

					if ( isset( $_POST['widgest_status'] ) && '0' === sanitize_text_field( wp_unslash( $_POST['widgest_status'] ) ) ) {
						echo '<script>window.location.href = ' . wp_json_encode( esc_url_raw( admin_url( 'admin.php?page=my-sticky-elements&first_widget=1&widget_saved=true' ) ), JSON_HEX_TAG | JSON_HEX_AMP ) . ';</script>';
						exit;
					} else {
						echo '<script>window.location.href = ' . wp_json_encode( esc_url_raw( admin_url( 'admin.php?page=my-sticky-elements&widget_saved=true' ) ), JSON_HEX_TAG | JSON_HEX_AMP ) . ';</script>';
						exit;
					}
				}
				if ( isset( $_POST['save_view'] ) && 'Save View' === $_POST['save_view'] ) {
					echo '<script type="text/javascript"> jQuery("#loader").show(); </script>';

					if ( isset( $_POST['widgest_status'] ) && '0' === sanitize_text_field( wp_unslash( $_POST['widgest_status'] ) ) ) {
						echo '<script>window.location.href = ' . wp_json_encode( esc_url_raw( admin_url( 'admin.php?page=my-sticky-elements&first_widget=1&widget_saved=true' ) ), JSON_HEX_TAG | JSON_HEX_AMP ) . ';</script>';
					} else {
						echo '<script>window.location.href = ' . wp_json_encode( esc_url_raw( admin_url( 'admin.php?page=my-sticky-elements&widget_saved=true' ) ), JSON_HEX_TAG | JSON_HEX_AMP ) . ';</script>';
					}
				}

				if ( isset( $_POST['widgest_status'] ) && '0' === sanitize_text_field( wp_unslash( $_POST['widgest_status'] ) ) ) {
					$this->show_save_popup();
				}
				echo '<script>window.location.href = ' . wp_json_encode( esc_url_raw( admin_url( 'admin.php?page=my-sticky-elements&widget=0&widget_saved=true' ) ), JSON_HEX_TAG | JSON_HEX_AMP ) . ';</script>';
				exit;
			}

			$contact_field     = MSE_Widget_Storage::get( 'contact_field' );
			$is_widgest_create = 1;
			if ( empty( $contact_field ) ) {
				$is_widgest_create = 'my-sticky-elements-new-widget';
				$contact_field     = array( 'name', 'phone', 'email', 'message', 'dropdown' );
			}
			$contact_form         = MSE_Widget_Storage::get( 'contact_form' );
			$social_channels      = MSE_Widget_Storage::get( 'social_channels' );
			$social_channels_tabs = MSE_Widget_Storage::get( 'social_channels_tabs' );
			$general_settings     = MSE_Widget_Storage::get( 'general_settings' );

			if ( ! $contact_form && ! $social_channels && ! $social_channels_tabs && ! $general_settings ) {
				$contact_form         = mystickyelement_default_settings( 'contact_form' );
				$social_channels      = mystickyelement_default_settings( 'social_channels' );
				$social_channels_tabs = mystickyelement_default_settings( 'social_channels_tabs' );
				$general_settings     = mystickyelement_default_settings( 'general_settings' );
			}
			if ( ! isset( $general_settings['position'] ) ) {
				$general_settings['position'] = 'left';
			}
			if ( ! isset( $general_settings['position_mobile'] ) ) {
				$general_settings['position_mobile'] = 'left';
			}
			$social_channels_lists = mystickyelements_social_channels();

			$upgrade_url   = admin_url( 'admin.php?page=my-sticky-elements-upgrade' );
			$is_pro_active = false;
			$is_shown      = MSE_SIGNUP_CLASS::check_modal_status();
			if ( $is_shown ) {
				/* Signup Form When first time activate plugin */
				include_once MYSTICKYELEMENTS_PATH . '/admin/email-signup.php';
			} else {

				if ( isset( $general_settings['font_family'] ) && '' !== (string) $general_settings['font_family'] ) :
					?>
				<style>
					.myStickyelements-preview-ul .mystickyelements-social-icon {
						font-family: <?php echo esc_attr( ( isset( $general_settings['font_family'] ) && 'System Stack' === $general_settings['font_family'] ) ? '-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Oxygen-Sans,Ubuntu,Cantarell,Helvetica Neue,sans-serif' : $general_settings['font_family'] ); ?>}
				</style>
					<?php
				endif;
				if ( ! filter_has_var( INPUT_GET, 'widget' ) && isset( $GLOBALS['plugin_page'] ) ) {
					include_once __DIR__ . '/admin/stickyelements-dashboard.php';
				} else {
					include_once __DIR__ . '/admin/stickyelements-settings.php';

					$mystickyelements_popup_status = get_option( 'mystickyelements_intro_popup' );
					if ( 'show' === $mystickyelements_popup_status ) {
						?>

						<div class="contactform-sendleads-upgrade-popup mystickyelements-action-popup-open mystickyelements-intro-popup mystickyelements-blue-popup" style="display:block;">
							<div class="popup-ui-widget-header">
								<span id="ui-id-1" class="ui-dialog-title"><?php esc_html_e( 'Welcome to My Sticky Elements', 'mystickyelements' ); ?></span>

								<span class="close-dialog" data-from="intro-popup">
									<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 36 36"><path fill="#31373D" d="M22.238 18.004l9.883-9.883c1.172-1.171 1.172-3.071 0-4.243-1.172-1.171-3.07-1.171-4.242 0l-9.883 9.883-9.883-9.882c-1.171-1.172-3.071-1.172-4.243 0-1.171 1.171-1.171 3.071 0 4.243l9.883 9.882-9.907 9.907c-1.171 1.171-1.171 3.071 0 4.242.585.586 1.354.879 2.121.879s1.536-.293 2.122-.879l9.906-9.906 9.882 9.882c.586.586 1.354.879 2.121.879s1.535-.293 2.121-.879c1.172-1.171 1.172-3.071 0-4.242l-9.881-9.883z"/></svg>
								</span>
							</div>
							<div class="ui-widget-content">
								<p><?php esc_html_e( 'Select your contact form fields, chat, and social channels. Need help? Visit our ', 'mystickyelements' ); ?><a href="https://premio.io/help/mystickyelements/?utm_soruce=wordpressmystickyelements" target="_blank"><?php esc_html_e( 'Help Center', 'mystickyelements' ); ?></a><?php esc_html_e( ' and check the video.', 'mystickyelements' ); ?></p>

								<iframe width="420" height="240" src="https://www.youtube.com/embed/VR9S_yuN1ko" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
								<input type="hidden" id="myStickyelements_update_popup_status" value="<?php echo esc_attr( wp_create_nonce( 'myStickyelements_update_popup_status' ) ); ?>">
							</div>
							<div class="popup-ui-dialog-buttonset">
								<a href="#" class="new-upgrade-button mystickyelement-goto-button">Go to My Sticky Elements</a>
							</div>
						</div>
						<div id="mystickyelement_intro_popup_overlay" class="stickyelement-overlay" style="display:block;"></div>
						<?php
					}
				}

				?>

				<?php

				if ( ! get_option( 'myStickyelements_show_leads' ) && $this->total_my_sticky_elements_widgets() > 0 ) {
					?>
					<div id="myStickyelements-new-lead-confirm" style="display:none;" title="<?php esc_attr_e( 'Congratulations 🎉', 'mystickyelements' ); ?>">
						<p><?php esc_html_e( 'You just got your first My Sticky Elements lead. Click on the Show Me button to display your contact form leads', 'mystickyelements' ); ?></p>
						<p>
						<?php
						/* translators: %s: Upgrade link. */
						printf( esc_html__( '%s to get leads on your email with more customization and awesome features 🚀', 'mystickyelements' ), '<a style="color: #000;" href="' . esc_url( $upgrade_url ) . '" target="_blank"><strong>' . esc_html__( 'Upgrade to Pro', 'mystickyelements' ) . '</strong></a>' );
						?>
						</p>
					</div>
					<script>
						( function( $ ) {
							"use strict";
							$(document).ready(function(){
								jQuery( "#myStickyelements-new-lead-confirm" ).dialog({
									closeText: "",
									resizable: false,
									modal: true,
									draggable: false,
									height: 'auto',
									width: 400,
									dialogClass: 'first-mse-lead',
									buttons: {
										"Show Me": {
												click: function () {
													window.location = <?php echo wp_json_encode( esc_url_raw( admin_url( 'admin.php?page=my-sticky-elements-leads' ) ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>;
													//$(this).dialog('close');
												},
												text: 'Show Me',
												class: 'mse-primary-button'
											},
											"Not Now": {
												click: function () {
													$(this).dialog('close');
												},
												text: 'Not Now',
												class: 'mse-secondary-button'
											},
									}
								});
							});
						})( jQuery );
					</script>
					<?php
					update_option( 'myStickyelements_show_leads', 1 );
				}
				?>
				<div id="mystickyelement-save-confirm" style="display:none;" title="<?php esc_attr_e( 'Icons\' text isn\'t supported in this template', 'mystickyelements' ); ?>">
					<p><?php esc_html_e( "The selected template doesn't support icons'text, please change to the Default templates. Would you like to publish it anyway?", 'mystickyelements' ); ?></p>
				</div>
				<?php
				if ( isset( $_GET['first_widget'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['first_widget'] ) ) ) {
					$this->show_save_popup();
				}
			}
		}

		/**
		 * Display the widget confirmation dialog.
		 */
		public function show_save_popup() {
			?>
			<div class="main-popup-mystickyelement-bg first-widget-popup">
				<div class="main-popup-mystickyelement-bg mystickyelement_container_popupbox">
					<div class="firstwidget-popup-contain">
						<img src="<?php echo esc_url( MYSTICKYELEMENTS_URL ); ?>/images/firstwidget_congratulations.svg">
						<h4><?php esc_html_e( 'Congratulations! 🎉', 'mystickyelements' ); ?></h4>
						<p><?php esc_html_e( 'Your first widget is now up and running on your website!', 'mystickyelements' ); ?></p>
						<div class="first-widget-popup-contant">
							<h4><?php esc_html_e( 'Upgrade to pro today', 'mystickyelements' ); ?></h4>
							<p> <?php esc_html_e( '🛠️ Show unlimited social icon such as Whatsapp,twitter,phone and so on', 'mystickyelements' ); ?> </p>
							<p> <?php esc_html_e( '📱Create multiple widgets for different devices, pages and languages.', 'mystickyelements' ); ?> </p>
							<p> <?php esc_html_e( '📈 Unlock analytics about each channel usage and different widgets ', 'mystickyelements' ); ?> </p>
							<p> <?php esc_html_e( '📩 Get contact form leads to Your email and integrate with MailChimp and MailPoet', 'mystickyelements' ); ?> </p>
						</div>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=my-sticky-elements-upgrade' ) ); ?>" class="mystickymenu btn-black btn-back-dashboard"><?php esc_html_e( 'Upgrade to Pro', 'mystickyelements' ); ?></a><br>
						<a href="#" class="mystickymenu btn-black btn-dashboard btn-close-dashboard"><?php esc_html_e( 'Close', 'mystickyelements' ); ?></a>
					</div>
					<div class="popup-modul-close-btn firstwidget-model"><a href="<?php echo esc_url( admin_url( 'admin.php?page=my-sticky-elements' ) ); ?>" class="close-chaty-maxvisitor-popup stickyelement-save-close-wrap" id="close-first-popup"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 5L5 15" stroke="#4A4A4A" stroke-width="2.08" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 5L15 15" stroke="#4A4A4A" stroke-width="2.08" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
				</div>
			</div>
			<div class="stickyelement-overlay" id="success-popup-overlay"  data-id=""></div>
			<?php
		}

		/**
		 * Render a channel tab in the editor or an authenticated AJAX response.
		 *
		 * @param string     $key Channel identifier.
		 * @param int|string $element_widget_no Widget suffix.
		 */
		public function mystickyelement_social_tab_add( $key, $element_widget_no = '' ) {
			global $social_channel_count;
			$is_ajax        = wp_doing_ajax();
			$social_channel = $key;
			$channel_key    = '';
			if ( $is_ajax ) {
				if ( ! current_user_can( 'manage_options' ) ) {
					wp_die( 0 );
				}
				check_ajax_referer( 'mystickyelements_admin', 'wpnonce' );
				$social_channel = isset( $_POST['social_channel'] ) ? sanitize_key( wp_unslash( $_POST['social_channel'] ) ) : '';
				$channel_key    = isset( $_POST['channel_key'] ) ? sanitize_key( wp_unslash( $_POST['channel_key'] ) ) : '';
			}
			$tab_widget_id = $element_widget_no;
			include MYSTICKYELEMENTS_PATH . '/admin/social-tab.php';
		}

		/**
		 * Render the integrations screen.
		 */
		public function mystickyelements_admin_integration_page() {
			$is_shown = MSE_SIGNUP_CLASS::check_modal_status();
			if ( $is_shown ) {
				/* Signup Form When first time activate plugin */
				include_once MYSTICKYELEMENTS_PATH . '/admin/email-signup.php';
			} else {
				include __DIR__ . '/mystickyelements-admin-integration.php';
			}
		}

		/**
		 * Display saved contact messages.
		 */
		public function mystickyelements_admin_leads_page() {
			global $wpdb;

			$is_shown = MSE_SIGNUP_CLASS::check_modal_status();
			if ( $is_shown ) {
				/* Signup Form When first time activate plugin */
				include_once MYSTICKYELEMENTS_PATH . '/admin/email-signup.php';
			} else {
				include MYSTICKYELEMENTS_PATH . 'admin/form-leads.php';
			}
		}

		/**
		 * Display recommended plugins.
		 */
		public function mystickyelements_recommended_plugins() {
			$is_shown = MSE_SIGNUP_CLASS::check_modal_status();
			if ( $is_shown ) {
				/* Signup Form When first time activate plugin */
				include_once MYSTICKYELEMENTS_PATH . '/admin/email-signup.php';
			} else {
				include_once __DIR__ . '/recommended-plugins.php';
			}
		}

		/**
		 * Render the Chatway integration screen.
		 */
		public function mystickyelements_manage_chatway_plugin() {
			?>
			<script>
				window.location.href= <?php echo wp_json_encode( esc_url_raw( admin_url( 'admin.php?page=chatway' ) ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>
			</script>
			<?php
			exit;
		}
		/**
		 * Display Chatway installation options.
		 */
		public function mystickyelements_install_chatway_plugin() {
			include_once __DIR__ . '/admin/chatway-plugin.php';
		}


		/**
		 * Display the new widget editor.
		 */
		public function mystickyelements_admin_new_widget_page() {
			// update 2nd time if update mail is not submited by user.
			$is_shown = MSE_SIGNUP_CLASS::check_modal_status();
			if ( $is_shown ) {
				/* Signup Form When first time activate plugin */
				include_once MYSTICKYELEMENTS_PATH . '/admin/email-signup.php';
				return;
			}

			$upgrade_url = admin_url( 'admin.php?page=my-sticky-elements-upgrade' );
			?>
			<div class="mystickyelement-new-widget-wrap">
				<?php include_once MYSTICKYELEMENTS_PATH . 'mystickyelements-widget.php'; ?>
			</div>
			<?php
		}

		/**
		 * Return the Chatway integration status.
		 */
		public function get_mse_chatway_status() {
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_send_json_error( array( 'message' => __( 'You are not allowed to perform this action.', 'mystickyelements' ) ), 403 );
			}
			check_ajax_referer( 'mystickyelements_admin', 'wpnonce' );
			$status = is_plugin_active( 'chatway-live-chat/chatway.php' ) ? 'active' : '';
			wp_send_json_success( array( 'status' => $status ) );
		}

		/**
		 * Delete a single lead or clear the contact table.
		 */
		public function mystickyelement_delete_db_record() {
			global $wpdb;
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( 0 );
			}
			check_ajax_referer( 'mystickyelements_admin', 'wpnonce' );
			check_ajax_referer( 'mysticky_elements_delete_nonce', 'delete_nonce' );
			$table = $wpdb->prefix . 'mystickyelement_contact_lists';
			if ( isset( $_POST['ID'] ) ) {
				$lead_id = filter_var( wp_unslash( $_POST['ID'] ), FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
				if ( false === $lead_id ) {
					wp_send_json_error( null, 400 );
				}
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Delete a lead from the custom table and invalidate the count.
				$wpdb->delete( $table, array( 'ID' => $lead_id ), array( '%d' ) );
				wp_cache_delete( 'lead_count', 'mystickyelements' );
			} elseif ( isset( $_POST['all_leads'] ) && '1' === $_POST['all_leads'] ) {
				$wpdb->query( "TRUNCATE TABLE {$wpdb->prefix}mystickyelement_contact_lists" );
				wp_cache_delete( 'lead_count', 'mystickyelements' );
			}
			wp_die();
		}

		/**
		 * Record the introductory dialog preference.
		 */
		public function mystickyelements_intro_popup_action() {
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( 0 );
			}

			if ( ! empty( $_REQUEST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['nonce'] ) ), 'myStickyelements_update_popup_status' ) ) {
				update_option( 'mystickyelements_intro_popup', 'hide' );
			}
			echo esc_attr( '1' );
			die;
		}

		/**
		 * Send an administrator support request.
		 */
		public function mystickyelements_admin_send_message_to_owner() {

			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( 0 );
			}
			$response            = array();
			$response['status']  = 0;
			$response['error']   = 0;
			$response['errors']  = array();
			$response['message'] = '';
			$error_array         = array();
			/* translators: %s: Required form field. */
			$error_message  = esc_html__( '%s is required', 'mystickyelements' );
			$request_fields = map_deep( wp_unslash( $_POST ), 'sanitize_textarea_field' );
			if ( ! isset( $request_fields['textarea_text'] ) || ! is_string( $request_fields['textarea_text'] ) || '' === (string) trim( $request_fields['textarea_text'] ) ) {
				$error         = array(
					'key'     => 'textarea_text',
					'message' => esc_html__( 'Please enter your message', 'mystickyelements' ),
				);
				$error_array[] = $error;
			}
			if ( ! isset( $request_fields['user_email'] ) || ! is_string( $request_fields['user_email'] ) || '' === (string) trim( $request_fields['user_email'] ) ) {
				$error         = array(
					'key'     => 'user_email',
					'message' => sprintf( $error_message, __( 'Email', 'mystickyelements' ) ),
				);
				$error_array[] = $error;
			} elseif ( ! filter_var( $request_fields['user_email'], FILTER_VALIDATE_EMAIL ) ) {
				$error         = array(
					'key'     => 'user_email',
					'message' => 'Email is not valid',
				);
				$error_array[] = $error;
			}
			if ( empty( $error_array ) ) {
				if ( ! isset( $_REQUEST['nonce'] ) || empty( $_REQUEST['nonce'] ) ) {
					$error         = array(
						'key'     => 'nonce',
						'message' => 'Your request is not valid',
					);
					$error_array[] = $error;
				} elseif ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['nonce'] ) ), 'mystickyelements_send_message_to_owner' ) ) {
					$error         = array(
						'key'     => 'nonce',
						'message' => 'Your request is not valid',
					);
					$error_array[] = $error;
				}
			}
			if ( empty( $error_array ) ) {
				global $current_user;
				$text_message = $request_fields['textarea_text'];
				$email        = $request_fields['user_email'];
				$domain       = site_url();
				$user_name    = $current_user->first_name . ' ' . $current_user->last_name;

				$response['status'] = 1;

				/* sending message to Crisp */
				$post_message = array();

				$message_data          = array();
				$message_data['key']   = 'Plugin';
				$message_data['value'] = 'My Sticky Elements';
				$post_message[]        = $message_data;

				$message_data          = array();
				$message_data['key']   = 'Domain';
				$message_data['value'] = $domain;
				$post_message[]        = $message_data;

				$message_data          = array();
				$message_data['key']   = 'Email';
				$message_data['value'] = $email;
				$post_message[]        = $message_data;

				$message_data          = array();
				$message_data['key']   = 'Message';
				$message_data['value'] = $text_message;
				$post_message[]        = $message_data;

				$api_params = array(
					'domain'  => $domain,
					'email'   => $email,
					'url'     => site_url(),
					'name'    => $user_name,
					'message' => $post_message,
					'plugin'  => 'MSE',
					'type'    => 'Need Help',
				);

				/* Sending message to Crisp API */
				wp_safe_remote_post(
					'https://premioapps.com/premio/send-message-api.php',
					array(
						'body'      => $api_params,
						'timeout'   => 15,
						'sslverify' => true,
					)
				);
			} else {
				$response['error']  = 1;
				$response['errors'] = $error_array;
			}
			wp_send_json( $response );
			wp_die();
		}

		/**
		 * Update widget visibility.
		 */
		public function mystickyelement_widget_status() {
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( 0 );
			}
			check_ajax_referer( 'mystickyelements_admin', 'wpnonce' );

			if ( isset( $_POST['widget_id'], $_POST['widget_status'] ) && ctype_digit( sanitize_text_field( wp_unslash( $_POST['widget_id'] ) ) ) && in_array( sanitize_text_field( wp_unslash( $_POST['widget_status'] ) ), array( '0', '1' ), true ) ) {
				$widget_id     = sanitize_text_field( wp_unslash( $_POST['widget_id'] ) );
				$widget_status = sanitize_text_field( wp_unslash( $_POST['widget_status'] ) );
				MSE_Widget_Storage::set_status( $widget_id, $widget_status );
			}
			wp_die();
		}

		/**
		 * Delete selected contact records.
		 */
		public function my_sticky_elements_bulks() {
			global $wpdb;

			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( 0 );
			}

			check_ajax_referer( 'mystickyelements_admin', 'wpnonce' );

			if ( isset( $_POST['wpnonce'] ) ) {
				$bulks = isset( $_POST['bulks'] ) ? map_deep( wp_unslash( $_POST['bulks'] ), 'sanitize_text_field' ) : array();
				foreach ( (array) $bulks as $bulk ) {
					if ( is_string( $bulk ) && ctype_digit( $bulk ) && (int) $bulk > 0 ) {
						// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Delete selected custom-table records and invalidate the count.
						$wpdb->delete( $wpdb->prefix . 'mystickyelement_contact_lists', array( 'ID' => (int) $bulk ), array( '%d' ) );
						wp_cache_delete( 'lead_count', 'mystickyelements' );
					}
				}
			}
			wp_die();
		}

		/**
		 * Save the widget display name.
		 */
		public function mystickyelement_widget_rename() {

			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( 0 );
			}
			check_ajax_referer( 'mystickyelements_admin', 'wpnonce' );

			if ( isset( $_POST['widget_id'] ) && ctype_digit( sanitize_text_field( wp_unslash( $_POST['widget_id'] ) ) ) && isset( $_POST['widget_rename'] ) && '' !== sanitize_text_field( wp_unslash( $_POST['widget_rename'] ) ) ) {
				$widget_id     = sanitize_text_field( wp_unslash( $_POST['widget_id'] ) );
				$widget_rename = sanitize_text_field( wp_unslash( $_POST['widget_rename'] ) );
				MSE_Widget_Storage::rename( $widget_id, $widget_rename );
			}
			wp_die();
		}

		/**
		 * Remove only the selected widget.
		 */
		public function mystickyelement_widget_delete() {

			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( 0 );
			}
			check_ajax_referer( 'mystickyelements_admin', 'wpnonce' );

			if ( isset( $_POST['widget_id'] ) && ctype_digit( sanitize_text_field( wp_unslash( $_POST['widget_id'] ) ) ) && isset( $_POST['widget_delete'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['widget_delete'] ) ) ) {
				$widget_id = absint( sanitize_text_field( wp_unslash( $_POST['widget_id'] ) ) );
				$widgets   = MSE_Widget_Storage::get_widgets();
				if ( isset( $widgets[ $widget_id ] ) ) {
					MSE_Widget_Storage::delete( $widget_id );
				}
			}
			wp_die();
		}


		/**
		 * Render the deactivation feedback form.
		 */
		public function mystickyelements_deactivate() {
			global $pagenow;

			if ( 'plugins.php' !== $pagenow ) {
				return;
			}

			include MYSTICKYELEMENTS_PATH . 'mystickyelements-deactivate-form.php';
		}

		/**
		 * Process submitted deactivation feedback.
		 */
		public function mystickyelements_plugin_deactivate() {
			global $current_user;
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( 0 );
			}
			check_ajax_referer( 'mystickyelements_deactivate_nonce', 'nonce' );

			$request_fields      = map_deep( wp_unslash( $_POST ), 'sanitize_textarea_field' );
			$error_counter       = 0;
			$response            = array();
			$response['status']  = 0;
			$response['message'] = '';
			$response['valid']   = 1;
			if ( ! isset( $request_fields['reason'] ) || empty( $request_fields['reason'] ) ) {
				++$error_counter;
				$response['message'] = 'Please provide reason';
			} elseif ( ! isset( $request_fields['reason'] ) || empty( $request_fields['reason'] ) ) {
				++$error_counter;
				$response['message'] = 'Please provide reason';
			} else {
				$nonce = $request_fields['nonce'];
				if ( ! wp_verify_nonce( $nonce, 'mystickyelements_deactivate_nonce' ) ) {
					$response['message'] = esc_html__( 'Your request is not valid', 'mystickyelements' );
					++$error_counter;
					$response['valid'] = 0;
				}
			}
			if ( '0' === (string) $error_counter ) {
				global $current_user;
				$plugin_info    = get_plugin_data( MYSTICKYELEMENTS_PATH . 'mystickyelements.php' );
				$request_fields = map_deep( wp_unslash( $_POST ), 'sanitize_textarea_field' );
				$email          = 'none@none.none';

				if ( isset( $request_fields['email_id'] ) && ! empty( $request_fields['email_id'] ) && filter_var( $request_fields['email_id'], FILTER_VALIDATE_EMAIL ) ) {
					$email = $request_fields['email_id'];
				}
				$domain    = site_url();
				$user_name = $current_user->first_name . ' ' . $current_user->last_name;

				$response['status'] = 1;

				/* sending message to Crisp */
				$post_message = array();

				$message_data          = array();
				$message_data['key']   = 'Plugin';
				$message_data['value'] = 'My Sticky Elements';
				$post_message[]        = $message_data;

				$message_data          = array();
				$message_data['key']   = 'Plugin Version';
				$message_data['value'] = $plugin_info['Version'];
				$post_message[]        = $message_data;

				$message_data          = array();
				$message_data['key']   = 'Domain';
				$message_data['value'] = $domain;
				$post_message[]        = $message_data;

				$message_data          = array();
				$message_data['key']   = 'Email';
				$message_data['value'] = $email;
				$post_message[]        = $message_data;

				$message_data          = array();
				$message_data['key']   = 'WordPress Version';
				$message_data['value'] = esc_attr( get_bloginfo( 'version' ) );
				$post_message[]        = $message_data;

				$message_data          = array();
				$message_data['key']   = 'PHP Version';
				$message_data['value'] = PHP_VERSION;
				$post_message[]        = $message_data;

				$message_data          = array();
				$message_data['key']   = 'Message';
				$message_data['value'] = $request_fields['reason'];
				$post_message[]        = $message_data;

				$api_params = array(
					'domain'  => $domain,
					'email'   => $email,
					'url'     => site_url(),
					'name'    => $user_name,
					'message' => $post_message,
					'plugin'  => 'MSE',
					'type'    => 'Uninstall',
				);

				/* Sending message to Crisp API */
				wp_safe_remote_post(
					'https://premioapps.com/premio/send-message-api.php',
					array(
						'body'      => $api_params,
						'timeout'   => 15,
						'sslverify' => true,
					)
				);
			}
			echo wp_json_encode( $response );
			wp_die();
		}

		/**
		 * Clear supported page caches after changes.
		 */
		public function mystickyelements_clear_all_caches() {

			try {
				global $wp_fastest_cache;
				// if W3 Total Cache is being used, clear the cache.
				if ( function_exists( 'w3tc_flush_all' ) ) {
					w3tc_flush_all();
				}
				/* if WP Super Cache is being used, clear the cache */
				if ( function_exists( 'wp_cache_clean_cache' ) ) {
					global $file_prefix, $supercachedir;
					if ( empty( $supercachedir ) && function_exists( 'get_supercache_dir' ) ) {
						$supercachedir = get_supercache_dir();
					}
					wp_cache_clean_cache( $file_prefix );
				}

				if ( method_exists( 'WpFastestCache', 'deleteCache' ) && ! empty( $wp_fastest_cache ) ) {
					$wp_fastest_cache->deleteCache();
				}
				if ( function_exists( 'rocket_clean_domain' ) ) {
					rocket_clean_domain();
					// Preload cache.
					if ( function_exists( 'run_rocket_sitemap_preload' ) ) {
						run_rocket_sitemap_preload();
					}
				}

				if ( class_exists( 'autoptimizeCache' ) && method_exists( 'autoptimizeCache', 'clearall' ) ) {
					autoptimizeCache::clearall();
				}

				if ( class_exists( 'LiteSpeed_Cache_API' ) && method_exists( 'autoptimizeCache', 'purge_all' ) ) {
					LiteSpeed_Cache_API::purge_all();
				}

				if ( class_exists( '\Hummingbird\Core\Utils' ) ) {
					$modules = \Hummingbird\Core\Utils::get_active_cache_modules();
					foreach ( $modules as $module => $name ) {
						$mod = \Hummingbird\Core\Utils::get_module( $module );

						if ( $mod->is_active() ) {
							if ( 'minify' === $module ) {
								$mod->clear_files();
							} else {
								$mod->clear_cache();
							}
						}
					}
				}

				/* Clear nitropack plugin cache */
				if ( function_exists( 'nitropack_purge_cache' ) && function_exists( 'nitropack_sdk_purge' ) ) {
					nitropack_sdk_purge( null, null, 'Manual purge of all pages' );
				}
			} catch ( Exception $e ) {
				return 1;
			}
		}

		/**
		 * Store the review reminder preference.
		 */
		public function mystickyelements_review_box() {

			if ( current_user_can( 'manage_options' ) ) {
				$nonce = filter_input( INPUT_POST, 'nonce' );
				$days  = filter_input( INPUT_POST, 'days' );
				if ( ! empty( $nonce ) && wp_verify_nonce( $nonce, 'mystickyelements_admin' ) ) {
					if ( '-1' === (string) $days ) {
						add_option( 'mystickyelements_hide_review_box', '1' );
						update_option( 'get_mystickyelements_page_views', -1 );
					} else {
						$date = gmdate( 'Y-m-d', strtotime( '+' . $days . ' days' ) );
						update_option( 'mystickyelements_show_review_box_after', $date );
						update_option( 'get_mystickyelements_page_views', 4 );
					}
				}
			}
			wp_die();
		}
		/**
		 * Submit review feedback.
		 */
		public function mystickyelements_review_box_message() {
			if ( current_user_can( 'manage_options' ) ) {
				$nonce = filter_input( INPUT_POST, 'nonce' );
				if ( ! empty( $nonce ) && wp_verify_nonce( $nonce, 'mystickyelements_admin' ) ) {
					add_option( 'mystickyelements_hide_review_box', '1' );
					update_option( 'get_mystickyelements_page_views', -1 );
					$rating  = filter_input( INPUT_POST, 'rating' );
					$message = filter_input( INPUT_POST, 'message' );

					if ( '' !== (string) $message ) {
						global $current_user;
						$feedback_message = array();

						$domain    = site_url();
						$user_name = $current_user->first_name . ' ' . $current_user->last_name;
						$email     = $current_user->user_email;

						$feedback_fields          = array();
						$feedback_fields['key']   = 'email';
						$feedback_fields['value'] = $email;
						$feedback_message[]       = $feedback_fields;

						$feedback_fields          = array();
						$feedback_fields['key']   = 'website';
						$feedback_fields['value'] = $domain;
						$feedback_message[]       = $feedback_fields;

						$feedback_fields          = array();
						$feedback_fields['key']   = 'message';
						$feedback_fields['value'] = $message;
						$feedback_message[]       = $feedback_fields;

						$feedback_fields          = array();
						$feedback_fields['key']   = 'rating';
						$feedback_fields['value'] = $rating;
						$feedback_message[]       = $feedback_fields;

						$api_params = array(
							'title'   => 'Review for My Sticky Elements WordPress',
							'domain'  => $domain,
							'email'   => 'contact@premio.io',
							'url'     => site_url(),
							'name'    => $user_name,
							'message' => $feedback_message,
							'plugin'  => 'My Sticky Elements',
							'type'    => 'Review',
						);

						// Sending message to Crisp API.
						wp_safe_remote_post(
							'https://premioapps.com/premio/send-feedback-api.php',
							array(
								'body'      => $api_params,
								'timeout'   => 15,
								'sslverify' => true,
							)
						);
					}
				}
				wp_die();
			}
		}
	}

	class_alias( MSE_Admin::class, 'MyStickyElementsPage_pro' );
}


if ( is_admin() ) {
	$my_settings_page = new MSE_Admin();
	require_once __DIR__ . '/class-sticky-elements-upgrade-box.php';
}
