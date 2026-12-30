<?php
/**
 * Front for My Sticky Elements.
 *
 * @package MyStickyElements
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'MyStickyElementsFrontPage_pro' ) ) {

	/**
	 * Display widgets and handle public contact forms.
	 */
	class MSE_Front {

		/**
		 * Register WordPress hooks.
		 */
		public function __construct() {
			if ( filter_has_var( INPUT_GET, 'page_id' ) || filter_has_var( INPUT_GET, 'et_fb' ) || filter_has_var( INPUT_GET, 'so_live_editor' ) || filter_has_var( INPUT_GET, 'siteorigin_panels_live_editor' ) ) {
				return;
			}
			add_action( 'wp_enqueue_scripts', array( $this, 'mystickyelements_enqueue_script' ), 9999 );
			add_action( 'wp_footer', array( $this, 'mystickyelement_element_footer' ), 999 );

			add_action( 'wp_ajax_mystickyelements_contact_form', array( $this, 'mystickyelements_contact_form' ) );
			add_action( 'wp_ajax_nopriv_mystickyelements_contact_form', array( $this, 'mystickyelements_contact_form' ) );
		}

		/**
		 * Enqueue public widget scripts and styles.
		 */
		public function mystickyelements_enqueue_script() {
			$contact_form     = MSE_Widget_Storage::get( 'contact_form' );
			$general_settings = MSE_Widget_Storage::get( 'general_settings' );
			$social_channels  = MSE_Widget_Storage::get( 'social_channels' );
			$default_fonts    = array( 'System Stack', 'Arial', 'Tahoma', 'Verdana', 'Helvetica', 'Times New Roman', 'Trebuchet MS', 'Georgia', 'Open Sans Hebrew' );

			if ( isset( $general_settings['load_google_fonts'], $general_settings['font_family'] ) && '' !== (string) $general_settings['font_family'] ) {
				if ( isset( $general_settings['font_family'] ) && '' !== (string) $general_settings['font_family'] && ! in_array( $general_settings['font_family'], $default_fonts, true ) ) {
					wp_enqueue_style( 'mystickyelements-google-fonts', 'https://fonts.googleapis.com/css?family=' . esc_attr( $general_settings['font_family'] ) . ':400,500,600,700', array(), MY_STICKY_ELEMENT_VERSION );
				}
			}

			if ( ! isset( $general_settings['font_family'] ) || '' === (string) $general_settings['font_family'] ) {
				wp_enqueue_style( 'mystickyelements-google-fonts', 'https://fonts.googleapis.com/css?family=Poppins:400,500,600,700', array(), MY_STICKY_ELEMENT_VERSION );
			}

			wp_enqueue_style( 'font-awesome-css', plugins_url( '/dist/css/font-awesome.css', __FILE__ ), array(), MY_STICKY_ELEMENT_VERSION );
			wp_enqueue_style( 'mystickyelements-front-css', plugins_url( '/dist/css/mystickyelements-front.css', __FILE__ ), array(), MY_STICKY_ELEMENT_VERSION );
			$custom_css = '';

			// Add Themme custom CSS.
			if ( ( isset( $contact_form['direction'] ) && 'RTL' === $contact_form['direction'] ) || isset( $contact_form['form_css'] ) || isset( $general_settings['tabs_css'] ) || ( isset( $general_settings['font_family'] ) && '' !== (string) $general_settings['font_family'] ) ) {
				/*
				 * Call Open Sans Hebrew font file called one when the user choose direction RTL
				 */
				$custom_css .= "@font-face {
					font-family: 'Open Sans Hebrew';
					src: url('" . plugins_url( '/fonts/OpenSansHebrew-Regular.woff', __FILE__ ) . "') format('woff');
					font-weight: normal;
					font-style: normal;
					font-display: swap;
				}
				
				.mystickyelements-contact-form[dir='rtl'],
				.mystickyelements-contact-form[dir='rtl'] .element-contact-form .contact-form-heading,
				.mystickyelements-contact-form[dir='rtl'] form.stickyelements-form input,
				.mystickyelements-contact-form[dir='rtl'] form.stickyelements-form textarea,
				.mystickyelements-fixed[dir='rtl'] .mystickyelements-social-icon,
				.mystickyelements-fixed[dir='rtl'] .mystickyelements-social-text,
				html[dir='rtl'] .mystickyelements-contact-form,
				html[dir='rtl'] .mystickyelements-contact-form .element-contact-form .contact-form-heading,
				html[dir='rtl'] .mystickyelements-contact-form form.stickyelements-form input,
				html[dir='rtl'] .mystickyelements-contact-form form.stickyelements-form textarea,
				html[dir='rtl'] .mystickyelements-fixed .mystickyelements-social-icon,
				html[dir='rtl'] .mystickyelements-fixed .mystickyelements-social-text  {
					font-family: 'Open Sans Hebrew';
				}
				";

				if ( isset( $general_settings['font_family'] ) && '' !== (string) $general_settings['font_family'] ) {
					if ( isset( $general_settings['font_family'] ) && 'System Stack' === $general_settings['font_family'] ) {
						$general_settings['font_family'] = '-apple-system, system-ui, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol"';
					}
					$custom_css .= '.mystickyelements-fixed,
									.mystickyelements-fixed ul,
									form#stickyelements-form select,
									form#stickyelements-form input,
									form#stickyelements-form textarea,
									.element-contact-form .contact-form-heading {
										font-family: ' . esc_attr( $general_settings['font_family'] ) . ';
									}';
					$custom_css .= '.mystickyelements-contact-form[dir="rtl"],
									.mystickyelements-contact-form[dir="rtl"] .element-contact-form .contact-form-heading,
									.mystickyelements-contact-form[dir="rtl"] form#stickyelements-form input,
									.mystickyelements-contact-form[dir="rtl"] form#stickyelements-form textarea,
									.mystickyelements-fixed[dir="rtl"] .mystickyelements-social-icon,
									.mystickyelements-fixed[dir="rtl"] .mystickyelements-social-text,
									html[dir="rtl"] .mystickyelements-contact-form,
									html[dir="rtl"] .mystickyelements-contact-form .element-contact-form .contact-form-heading,
									html[dir="rtl"] .mystickyelements-contact-form form#stickyelements-form input,
									html[dir="rtl"] .mystickyelements-contact-form form#stickyelements-form textarea,
									html[dir="rtl"] .mystickyelements-fixed .mystickyelements-social-icon,
									html[dir="rtl"] .mystickyelements-fixed .mystickyelements-social-text {
										font-family: ' . esc_attr( $general_settings['font_family'] ) . ';
									}';
				}

				if ( isset( $general_settings['custom_position'] ) && '' !== (string) $general_settings['custom_position'] ) {
					$custom_css .= '.mystickyelements-fixed {
									bottom: -' . esc_attr( $general_settings['custom_position'] ) . 'px;
									-webkit-transform: translateY(-' . esc_attr( $general_settings['custom_position'] ) . 'px);
									-moz-transform: translateY(-' . esc_attr( $general_settings['custom_position'] ) . 'px);
									transform: translateY(-' . esc_attr( $general_settings['custom_position'] ) . 'px);
								}';
				}
				if ( isset( $contact_form['form_css'] ) && '' !== (string) $contact_form['form_css'] ) {
					$custom_css .= trim( wp_strip_all_tags( $contact_form['form_css'] ) );
				}
				if ( isset( $general_settings['tabs_css'] ) && '' !== (string) $general_settings['tabs_css'] ) {
					$custom_css .= trim( wp_strip_all_tags( $general_settings['tabs_css'] ) );
				}

				if ( ! empty( $custom_css ) ) {
					wp_add_inline_style( 'mystickyelements-front-css', $custom_css );
				}
			}
			$placeholder_color = sanitize_hex_color( $general_settings['placeholder_color'] ?? '' );
			if ( ! $placeholder_color ) {
				$placeholder_color = '#4F4F4F';
			}
			$placeholder_css = '';
			foreach ( array( 'input::-moz-placeholder', 'input::-ms-input-placeholder', 'input::-webkit-input-placeholder', 'input::placeholder', 'textarea::placeholder', 'textarea::-moz-placeholder' ) as $selector ) {
				$placeholder_css .= "form#stickyelements-form {$selector}{color:{$placeholder_color};}";
			}
			wp_add_inline_style( 'mystickyelements-front-css', $placeholder_css );

			wp_enqueue_script(
				'mailcheck-js',
				plugins_url( 'dist/js/mailcheck.js', __FILE__ ),
				array( 'jquery' ),
				MY_STICKY_ELEMENT_VERSION,
				array(
					'strategy'  => 'defer',
					'in_footer' => true,
				)
			);
			wp_enqueue_script(
				'autocomplete-email-js',
				plugins_url( 'dist/js/email-autocomplete.js', __FILE__ ),
				array( 'jquery' ),
				MY_STICKY_ELEMENT_VERSION,
				array(
					'strategy'  => 'defer',
					'in_footer' => true,
				)
			);

			$enable_phone_library = apply_filters_deprecated(
				'mystickyelements_enable_intlTelInput_library',
				array( true ),
				MY_STICKY_ELEMENT_VERSION,
				'mystickyelements_enable_intl_tel_input_library'
			);
			if ( apply_filters( 'mystickyelements_enable_intl_tel_input_library', $enable_phone_library ) ) {
				wp_enqueue_style( 'intl-tel-input', plugins_url( '/intl-tel-input-src/build/css/intlTelInput.css', __FILE__ ), array(), MY_STICKY_ELEMENT_VERSION );
				wp_enqueue_script(
					'intl-tel-input-js',
					plugins_url( '/intl-tel-input-src/build/js/intlTelInput.js', __FILE__ ),
					array( 'jquery' ),
					MY_STICKY_ELEMENT_VERSION,
					array(
						'strategy'  => 'defer',
						'in_footer' => true,
					)
				);
			}

			wp_enqueue_script(
				'mystickyelements-fronted-js',
				plugins_url( 'dist/js/mystickyelements-fronted.js', __FILE__ ),
				array( 'jquery' ),
				MY_STICKY_ELEMENT_VERSION,
				array(
					'strategy'  => 'defer',
					'in_footer' => true,
				)
			);

			$locale_settings = array(
				'ajaxurl'    => admin_url( 'admin-ajax.php' ),
				'ajax_nonce' => wp_create_nonce( 'mystickyelements' ),
				'plugin_url' => MYSTICKYELEMENTS_URL,
			);
			wp_localize_script( 'mystickyelements-fronted-js', 'mystickyelements', $locale_settings );
		}

		/**
		 * Print visible widgets in the page footer.
		 */
		public function mystickyelement_element_footer() {
			global $wp;

			$contact_form           = MSE_Widget_Storage::get( 'contact_form' );
			$social_channels        = MSE_Widget_Storage::get( 'social_channels' );
			$social_channels_tabs   = MSE_Widget_Storage::get( 'social_channels_tabs' );
			$general_settings       = MSE_Widget_Storage::get( 'general_settings' );
			$stickyelements_widgets = MSE_Widget_Storage::get_statuses();

			if ( ! isset( $stickyelements_widgets[0]['status'] ) ) {
				$widget_status = 1;
			}
			if ( isset( $stickyelements_widgets[0]['status'] ) ) {
				$widget_status = $stickyelements_widgets[0]['status'];
			}

			if ( '0' === (string) $widget_status ) {
				return;
			}
			$social_channels_lists = mystickyelements_social_channels();
			if ( ! isset( $contact_form['enable'] ) && ! isset( $social_channels['enable'] ) ) {
				return;
			}

			$contact_field = MSE_Widget_Storage::get( 'contact_field' );
			if ( empty( $contact_field ) ) {
				$contact_field = array( 'name', 'phone', 'email', 'message', 'dropdown' );
			}
			$contact_form_class = '';
			if ( isset( $contact_form['desktop'] ) && '1' === (string) $contact_form['desktop'] ) {
				$contact_form_class .= ' element-desktop-on';
			}
			if ( isset( $contact_form['mobile'] ) && '1' === (string) $contact_form['mobile'] ) {
				$contact_form_class .= ' element-mobile-on';
			}
			$form_open_delay_sec = 0;
			if ( isset( $general_settings['form_open_automatic'] ) && '1' === (string) $general_settings['form_open_automatic'] ) {
				$contact_form_class .= ' elements-open-form-active';

				if ( isset( $general_settings['form_open_delay_sec'] ) && '' !== (string) $general_settings['form_open_delay_sec'] ) {
					$form_open_delay_sec = $general_settings['form_open_delay_sec'];
				}
			}

			$close_after = '';
			if ( isset( $contact_form['close_form_automatic'] ) && '1' === (string) $contact_form['close_form_automatic'] && isset( $contact_form['close_after'] ) ) {
				$close_after = $contact_form['close_after'];
			}

			if ( ! isset( $general_settings['position_mobile'] ) ) {
				$general_settings['position_mobile'] = 'left';
			}

			$minimize_class = '';
			if ( isset( $general_settings['minimize_tab'] ) && '1' === (string) $general_settings['minimize_tab'] ) {
				if ( isset( $general_settings['minimize_desktop'] ) && 'desktop' === $general_settings['minimize_desktop'] && ! wp_is_mobile() ) {
					$minimize_class = 'element-minimize';
				} elseif ( isset( $general_settings['minimize_mobile'] ) && 'mobile' === $general_settings['minimize_mobile'] && wp_is_mobile() ) {
					$minimize_class = 'element-minimize';
				}
			} else {
				$minimize_class = 'no-minimize';
			}

			/* Change Open Tabs click to hover on Mobile device */

			$general_settings['widget-size']        = ( isset( $general_settings['widget-size'] ) && '' !== (string) $general_settings['widget-size'] ) ? $general_settings['widget-size'] : 'medium';
			$general_settings['mobile-widget-size'] = ( isset( $general_settings['mobile-widget-size'] ) && '' !== (string) $general_settings['mobile-widget-size'] ) ? $general_settings['mobile-widget-size'] : 'medium';
			$general_settings['entry-effect']       = ( isset( $general_settings['entry-effect'] ) && '' !== (string) $general_settings['entry-effect'] ) ? $general_settings['entry-effect'] : 'slide-in';
			$general_settings['templates']          = ( isset( $general_settings['templates'] ) && '' !== (string) $general_settings['templates'] ) ? $general_settings['templates'] : 'default';

			$form_open_automatic = ( isset( $general_settings['form_open_automatic'] ) && '1' === (string) $general_settings['form_open_automatic'] ) ? $general_settings['form_open_automatic'] : '';

			$general_settings['open_tab_default'] = ( isset( $general_settings['open_tab_default'] ) && '1' === (string) $general_settings['open_tab_default'] ) ? $general_settings['open_tab_default'] : '';
			if ( '1' === (string) $general_settings['open_tab_default'] ) {
				$general_settings['opentab-channel'] = ( isset( $general_settings['opentab-channel'] ) && '' !== (string) $general_settings['opentab-channel'] ) ? $general_settings['opentab-channel'] : '';
			} else {
				$general_settings['opentab-channel'] = '';
			}
			$mystickyelements_class[] = 'mystickyelements-fixed';
			$mystickyelements_class[] = 'mse-wrap';
			$mystickyelements_class[] = 'mystickyelements-wrap';
			$mystickyelements_class[] = 'mystickyelements-position-' . $general_settings['position'];
			// Bar position when opening the flyout: a class is needed only when the bar has to move.
			$bar_position = isset( $general_settings['flyout_bar_position'] ) ? $general_settings['flyout_bar_position'] : '';
			if ( ! empty( $contact_form['enable'] )
				&& in_array( $general_settings['position'], array( 'left', 'right' ), true )
				&& in_array( $bar_position, array( 'left', 'right' ), true )
				&& $bar_position !== $general_settings['position']
			) {
				$mystickyelements_class[] = 'mse-bar-swap';
			}
			$mystickyelements_class[] = 'mystickyelements-position-screen-' . $general_settings['position_on_screen'];
			$mystickyelements_class[] = 'mystickyelements-position-mobile-' . $general_settings['position_mobile'];
			$mystickyelements_class[] = 'mystickyelements-on-' . $general_settings['open_tabs_when'];
			$mystickyelements_class[] = 'mystickyelements-size-' . $general_settings['widget-size'];
			$mystickyelements_class[] = 'mystickyelements-mobile-size-' . $general_settings['mobile-widget-size'];
			$mystickyelements_class[] = 'mystickyelements-entry-effect-' . $general_settings['entry-effect'];
			$mystickyelements_class[] = 'mystickyelements-templates-' . $general_settings['templates'];
			$border_width             = 0;
			$border_color             = '';

			if ( isset( $general_settings['separator_between_channels'] ) && intval( $general_settings['separator_between_channels'] ) ) {
				$mystickyelements_class[] = 'mse-has-separator';

				$border_color = isset( $general_settings['separator_color'] ) ? $general_settings['separator_color'] : '#000000';
				$border_width = isset( $general_settings['separator_width'] ) ? $general_settings['separator_width'] : 1;

				if ( in_array( $general_settings['templates'], array( 'default', 'arrow', 'sharp' ), true ) ) {
					if ( 'bottom' === $general_settings['position'] ) {
						$mystickyelements_class[] = 'mse-border-right';
					} else {
						$mystickyelements_class[] = 'mse-border-bottom';
					}
				}

				if ( in_array( $general_settings['position_mobile'], array( 'top', 'bottom' ), true ) ) {
					$mystickyelements_class[] = 'mse-mobile-border-right';
				} else {
					$mystickyelements_class[] = 'mse-mobile-border-bottom';
				}
			}

			$mystickyelements_classes = join( ' ', $mystickyelements_class );

			$plugins_allowedtags = array(
				'a'       => array(
					'href'   => array(),
					'title'  => array(),
					'target' => array(),
				),
				'abbr'    => array( 'title' => array() ),
				'acronym' => array( 'title' => array() ),
				'code'    => array(),
				'pre'     => array(),
				'em'      => array(),
				'strong'  => array(),
				'ul'      => array(),
				'ol'      => array(),
				'li'      => array(),
				'p'       => array(),
				'br'      => array(),
				'svg'     => array(),
			);

			if ( ! get_option( 'get_mystickyelements_page_views' ) ) {
				update_option( 'get_mystickyelements_page_views', 1 );
			}
			$input_border_radius = isset( $contact_form['input_border_radius'] ) ? intval( $contact_form['input_border_radius'] ) : 24;
			?>
			<div 
			<?php
			if ( isset( $contact_form['direction'] ) && 'RTL' === $contact_form['direction'] ) :
				?>
				dir="rtl" <?php endif; ?>
				class="<?php echo esc_attr( $mystickyelements_classes ); ?>"
				style="--mse-input-border-radius: <?php echo esc_attr( $input_border_radius ); ?>px;"
			>
				<div class="mystickyelement-lists-wrap">
					<ul class="mystickyelements-lists <?php echo esc_attr( 'mysticky' . $minimize_class ); ?>">
						<?php if ( isset( $general_settings['minimize_tab'] ) && '1' === (string) $general_settings['minimize_tab'] ) : ?>
							<li class="mystickyelements-minimize <?php echo esc_attr( $minimize_class ); ?>">
								<span class="mystickyelements-minimize minimize-position-<?php echo esc_attr( $general_settings['position'] ); ?> minimize-position-mobile-<?php echo esc_attr( $general_settings['position_mobile'] ); ?>" 
								<?php
								if ( isset( $general_settings['minimize_tab_background_color'] ) && '' !== (string) $general_settings['minimize_tab_background_color'] ) :
									?>
									style="background: <?php echo esc_attr( $general_settings['minimize_tab_background_color'] ); ?>" 
									<?php
								endif;
								?>
																							>
								<?php
								if ( isset( $general_settings['minimize_desktop'] ) && 'desktop' === $general_settings['minimize_desktop'] && ! wp_is_mobile() ) :
									echo "<i class='fas fa-envelope'></i>";
							elseif ( isset( $general_settings['minimize_mobile'] ) && 'mobile' === $general_settings['minimize_mobile'] && wp_is_mobile() ) :
								echo "<i class='fas fa-envelope'></i>";
							elseif ( 'left' === $general_settings['position'] && ! wp_is_mobile() ) :
								echo esc_attr( ( '' === (string) $minimize_class ) ? '&larr;' : '&rarr;' );
							elseif ( 'right' === $general_settings['position'] && ! wp_is_mobile() ) :
								echo esc_attr( ( '' === (string) $minimize_class ) ? '&rarr;' : '&larr;' );
							elseif ( 'bottom' === $general_settings['position'] && ! wp_is_mobile() ) :
								echo esc_attr( ( '' === (string) $minimize_class ) ? '&darr;' : '&uarr;' );
							elseif ( 'left' === $general_settings['position_mobile'] && wp_is_mobile() ) :
								echo esc_attr( ( '' === (string) $minimize_class ) ? '&larr;' : '&rarr;' );
							elseif ( 'right' === $general_settings['position_mobile'] && wp_is_mobile() ) :
								echo esc_attr( ( '' === (string) $minimize_class ) ? '&rarr;' : '&larr;' );
							elseif ( 'bottom' === $general_settings['position_mobile'] && wp_is_mobile() ) :
								echo esc_attr( ( '' === (string) $minimize_class ) ? '&darr;' : '&uarr;' );
							elseif ( 'top' === $general_settings['position_mobile'] && wp_is_mobile() ) :
								echo esc_attr( ( '' === (string) $minimize_class ) ? '&uarr;' : '&darr;' );
							endif;
							?>
								</span>
							</li>
						<?php endif; ?>

						<?php
						if ( isset( $contact_form['enable'] ) && '1' === (string) $contact_form['enable'] ) :
							if ( 'contact-form' === $general_settings['opentab-channel'] ) {
								$contact_form_class .= ' elements-default-active';
							}
							?>

							<li id="mystickyelements-contact-form"
								style="border-color: <?php echo esc_attr( $border_color ); ?>; border-width: <?php echo esc_attr( $border_width ); ?>px"
								class="mystickyelements-contact-form <?php echo esc_attr( $contact_form_class ); ?>"  
								<?php
								if ( isset( $contact_form['direction'] ) && 'RTL' === $contact_form['direction'] ) :
									?>
									dir="rtl" <?php endif; ?> data-tab-opt="<?php echo esc_attr( $general_settings['open_tabs_when'] ); ?>" data-time-delay="<?php echo esc_attr( $form_open_delay_sec ); ?>" >
								<?php
									$contact_form_text_class = '';
								if ( '' === (string) $contact_form['text_in_tab'] ) {
									$contact_form_text_class = 'mystickyelements-contact-notext';
								}
								?>
								<span class="mystickyelements-social-icon <?php echo esc_attr( $contact_form_text_class ); ?>"
										style="background-color: <?php echo esc_attr( $contact_form['tab_background_color'] ); ?>; color: <?php echo esc_attr( $contact_form['tab_text_color'] ); ?>;"><i
										class="far fa-envelope"></i><?php echo esc_attr( $contact_form['text_in_tab'] ); ?></span>
								<?php
								$submit_button_text   = ( '' !== (string) $contact_form['submit_button_text'] ) ? esc_attr( $contact_form['submit_button_text'] ) : 'Submit';
								$submit_button_style  = ( '' !== (string) $contact_form['submit_button_background_color'] ) ? 'background-color: ' . esc_attr( $contact_form['submit_button_background_color'] ) . ';' : '';
								$submit_button_style .= ( '' !== (string) $contact_form['submit_button_text_color'] ) ? 'color:' . esc_attr( $contact_form['submit_button_text_color'] ) . ';' : '';

								$heading_color = ( isset( $contact_form['headine_text_color'] ) && '' !== (string) $contact_form['headine_text_color'] ) ? 'color: ' . esc_attr( $contact_form['headine_text_color'] ) . ';' : ( ( '' !== (string) $contact_form['submit_button_background_color'] ) ? 'color: ' . esc_attr( $contact_form['submit_button_background_color'] ) . ';' : 'color:#7761DF;' );

								$heading_color .= ( isset( $contact_form['form_bg_color'] ) && '' !== (string) $contact_form['form_bg_color'] ) ? 'background-color:' . esc_attr( $contact_form['form_bg_color'] ) : '';

								$contact_form['name_value']    = ( '' !== (string) $contact_form['name_value'] ) ? esc_attr( $contact_form['name_value'] ) : esc_html__( 'Name', 'mystickyelements' );
								$contact_form['phone_value']   = ( '' !== (string) $contact_form['phone_value'] ) ? esc_attr( $contact_form['phone_value'] ) : esc_html__( 'Phone', 'mystickyelements' );
								$contact_form['email_value']   = ( '' !== (string) $contact_form['email_value'] ) ? esc_attr( $contact_form['email_value'] ) : esc_html__( 'Email', 'mystickyelements' );
								$contact_form['message_value'] = ( '' !== (string) $contact_form['message_value'] ) ? esc_attr( $contact_form['message_value'] ) : esc_html__( 'Message', 'mystickyelements' );
								?>
								<div class="element-contact-form" style="background-color: <?php echo esc_attr( ( isset( $contact_form['form_bg_color'] ) ) ? $contact_form['form_bg_color'] : '#ffffff' ); ?>">
									<?php
									if ( isset( $contact_form['contact_title_text'] ) && '' !== (string) $contact_form['contact_title_text'] ) {
										$contact_title_text = $contact_form['contact_title_text'];
									} else {
										$contact_title_text = 'Contact Form';
									}
									?>
									<div class="contact-form-heading" style="<?php echo esc_attr( $heading_color ); ?>">
										<?php echo esc_html( $contact_title_text ); ?>
										<span href="#" class="element-contact-close"><i class="fas fa-times"></i></span>
									</div>

									<form id="stickyelements-form" class="stickyelements-form" action="" method="post" autocomplete="off" data-close-after="<?php echo esc_attr( $close_after ); ?>">
										<?php
										foreach ( $contact_field as $value ) :
											switch ( $value ) {
												case 'name':
													if ( isset( $contact_form['name'] ) && '1' === (string) $contact_form['name'] ) :
														?>
											<label>
												<span class="sr-only"><?php echo esc_html( $contact_form['name_value'] ); ?></span>
												<input
													class="
														<?php
														if ( isset( $contact_form['name_require'] ) && '1' === (string) $contact_form['name_require'] ) :
															?>
														required<?php endif; ?>"
													type="text" id="contact-form-name" name="contact-form-name" value=""
													placeholder="<?php echo esc_attr( $contact_form['name_value'] . ( isset( $contact_form['name_require'] ) && '1' === (string) $contact_form['name_require'] ? '*' : '' ) ); ?>"
													autocomplete="off"
												/>
											</label>
														<?php
											endif;
													break;
												case 'phone':
													if ( isset( $contact_form['phone'] ) && '1' === (string) $contact_form['phone'] ) :
														?>
											<label>
												<span class="sr-only"><?php echo esc_html( $contact_form['phone_value'] ); ?></span>
												<input
													class="
														<?php
														if ( isset( $contact_form['phone_require'] ) && '1' === (string) $contact_form['phone_require'] ) :
															?>
														required<?php endif; ?>"
													type="tel" id="contact-form-phone" name="contact-form-phone" value="" oninput="this.value = this.value.replace(/[^0-9+]/g, '');"
													placeholder="<?php echo esc_attr( $contact_form['phone_value'] . ( isset( $contact_form['phone_require'] ) && '1' === (string) $contact_form['phone_require'] ? '*' : '' ) ); ?>"
													autocomplete="off"
												/>
												<input type="hidden" id="phone_formate" value="<?php echo esc_attr( ( isset( $contact_form['phone_formate'] ) && '1' === (string) $contact_form['phone_formate'] ) ? 1 : 0 ); ?>">
											</label>

														<?php
											endif;
													break;
												case 'email':
													if ( isset( $contact_form['email'] ) && '1' === (string) $contact_form['email'] ) :
														?>
											<label>
												<span class="sr-only"><?php echo esc_html( $contact_form['email_value'] ); ?></span>
												<input
													class="email 
														<?php
														if ( isset( $contact_form['email_require'] ) && '1' === (string) $contact_form['email_require'] ) :
															?>
														required<?php endif; ?>"
													type="text" id="contact-form-email" name="contact-form-email" value=""
													placeholder="<?php echo esc_attr( $contact_form['email_value'] . ( isset( $contact_form['email_require'] ) && '1' === (string) $contact_form['email_require'] ? '*' : '' ) ); ?>" autocomplete="off"
												/>
											</label>
														<?php
											endif;
													break;
												case 'message':
													if ( isset( $contact_form['message'] ) && '1' === (string) $contact_form['message'] ) :
														?>
											<label>
												<span class="sr-only"><?php echo esc_html( $contact_form['message_value'] ); ?></span>
												<textarea
													class="
														<?php
														if ( isset( $contact_form['message_require'] ) && '1' === (string) $contact_form['message_require'] ) :
															?>
														required<?php endif; ?>"
													id="contact-form-message" name="contact-form-message"
													placeholder="<?php echo esc_attr( $contact_form['message_value'] . ( isset( $contact_form['message_require'] ) && '1' === (string) $contact_form['message_require'] ? '*' : '' ) ); ?>"></textarea>
											</label>
														<?php
											endif;
													break;
												case 'dropdown':
													if ( isset( $contact_form['dropdown'] ) && '1' === (string) $contact_form['dropdown'] ) :
														?>
												<label>
													<span class="sr-only"><?php echo esc_html( $contact_form['dropdown-placeholder'] ); ?></span>
													<select id="contact-form-dropdown" name="contact-form-dropdown" class="
														<?php
														if ( isset( $contact_form['dropdown_require'] ) && '1' === (string) $contact_form['dropdown_require'] ) :
															?>
														required<?php endif; ?>" 
														<?php
														if ( isset( $contact_form['dropdown_require'] ) && '1' === (string) $contact_form['dropdown_require'] ) :
															?>
														required <?php endif; ?>>

														<option value="" disabled selected><?php echo 'Select ' . esc_attr( $contact_form['dropdown-placeholder'] ); ?>
														<?php
														if ( isset( $contact_form['dropdown_require'] ) && '1' === (string) $contact_form['dropdown_require'] ) :
															esc_html_e( '*', 'mystickyelements' );
endif;
														?>
														</option>
														<?php
														foreach ( $contact_form['dropdown-option'] as $option ) :
															if ( '' === (string) $option ) {
																continue;
															}
															?>
															<option value="<?php echo esc_attr( $option ); ?>"><?php echo esc_attr( $option ); ?></option>
														<?php endforeach; ?>
													</select>
												</label>

														<?php
											endif;
													break;
											} /* End Switch case */
										endforeach;
										?>
										<p class="mse-form-success-message" id="mse-form-error" style="display:none;"></p>
										<input id="stickyelements-submit-form" type="submit" name="contact-form-submit"
												value="<?php echo esc_attr( $submit_button_text ); ?>"
												style="<?php echo esc_attr( $submit_button_style ); ?>"/>
										<?php $unique_id = uniqid() . time() . uniqid(); ?>
										<input type="hidden" name="nonce" value="<?php echo esc_attr( $unique_id ); ?>">
										<input type="hidden" name="form_id"
												value="<?php echo esc_attr( wp_create_nonce( $unique_id ) ); ?>">
										<input type="hidden" id="stickyelements-page-link" name="stickyelements-page-link" value="<?php echo esc_url( home_url( $wp->request . '/' ) ); ?>" />

									</form>
								</div>
							</li>
							<?php
						endif; /* Contact Form */

						if ( ! empty( $social_channels_tabs ) && isset( $social_channels['enable'] ) && '1' === (string) $social_channels['enable'] ) :
							$protocols = apply_filters( 'mystickyelements_esc_js_protocols', array( 'http', 'https', 'mailto', 'tel', 'sms', 'viber', 'skype', 'javascript' ) );
							foreach ( $social_channels_tabs as $key => $value ) :
								if ( 'is_empty' === $key ) {
									continue;
								}
								if ( empty( $value['text'] ) ) {
									continue;
								}
								$link_target = isset( $value['open_new_tab'] ) ? 1 : 0;
								if ( false !== strpos( $key, 'custom_channel' ) || false !== strpos( $key, 'custom_shortcode' ) ) {
									$custom_channel_key_temp = '';
									if ( false !== strpos( $key, 'custom_channel' ) ) {
										$custom_channel_key_temp = $key;
										$key                     = 'custom_channel';
									}
									if ( false !== strpos( $key, 'custom_shortcode' ) ) {
										$custom_channel_key_temp = $key;
										$key                     = 'custom_shortcode';
									}

									$social_channels_lists = mystickyelements_custom_social_channels();
									$social_channels_list  = $social_channels_lists[ $key ];
									if ( isset( $value['channel_type'] ) && '' !== (string) $value['channel_type'] && 'custom' !== $value['channel_type'] ) {
										$custom_social_channels_lists             = mystickyelements_social_channels();
										$social_channels_list['class']            = $custom_social_channels_lists[ $value['channel_type'] ]['class'];
										$social_channels_list['fontawesome_icon'] = $custom_social_channels_lists[ $value['channel_type'] ]['class'];
									}

									if ( '' !== (string) $custom_channel_key_temp ) {
										$key = $custom_channel_key_temp;
									}
								} else {
									$social_channels_lists = mystickyelements_social_channels();
									$social_channels_list  = ( isset( $social_channels_lists[ $key ] ) ) ? $social_channels_lists[ $key ] : '';
									if ( empty( $social_channels_list ) ) {
										return;
									}
								}

								$element_class = '';
								if ( isset( $value['desktop'] ) && '1' === (string) $value['desktop'] ) {
									$element_class .= ' element-desktop-on';
								}
								if ( isset( $value['mobile'] ) && '1' === (string) $value['mobile'] ) {
									$element_class .= ' element-mobile-on';
								}

								$hover_text   = ( '' !== (string) $value['hover_text'] ) ? $value['hover_text'] : '';
								$social_link  = '';
								$channel_type = ( isset( $value['channel_type'] ) ) ? $value['channel_type'] : '';
								switch ( $key ) {
									case 'whatsapp':
										if ( is_front_page() || is_home() ) {
											$title = get_bloginfo( 'name' );
										} else {
											$title = get_the_title();
										}
										$value['text'] = str_replace( array( 'http://', 'https://', '+', ' ', '-' ), array( '' ), $value['text'] );
										$value['text'] = '+' . $value['text'];
										if ( isset( $value['use_whatsapp_web'] ) && '1' === (string) $value['use_whatsapp_web'] ) {
											$social_link = 'https://wa.me/' . $value['text'];
										} else {
											$social_link = 'https://web.whatsapp.com/send?phone=' . $value['text'];
										}
										if ( wp_is_mobile() ) {
											$social_link = 'https://wa.me/' . $value['text'];
											$link_target = 0;
										}
										break;
									case 'phone':
										$value['text'] = str_replace( array( 'http://', 'https://' ), array( '', '' ), $value['text'] );

										if ( 0 !== stripos( $value['text'], 'tel:' ) ) {
											$social_link = 'tel:' . esc_attr( $value['text'] );
										} else {
											$social_link = esc_attr( $value['text'] );
										}
										$link_target = 0;
										break;
									case 'email':
										$title = wp_get_document_title();
										if ( 0 !== stripos( $value['text'], 'mailto:' ) ) {
											$social_link = 'mailto:' . $value['text'];
										} else {
											$social_link = $value['text'];
										}
										$link_target = 0;
										break;
									case 'wechat':
										$social_link = '';
										break;
									case 'facebook_messenger':
										$value['text']    = str_replace( array( 'http://', 'https://' ), array( '', '' ), $value['text'] );
										$value_dash_count = substr_count( $value['text'], '-' );
										if ( $value_dash_count > 0 ) {
											$split_value = explode( '-', $value['text'] );
											$value_final = $split_value[ count( $split_value ) - 1 ];
										} else {
											$value_final = $value['text'];
										}
										$social_link = 'https://m.me/' . esc_attr( $value_final );
										if ( wp_is_mobile() ) {
											$link_target = 0;
										}
										break;
									case 'address':
										$social_link   = '';
										$value['text'] = str_replace( array( 'http://', 'https://' ), array( '', '' ), $value['text'] );
										if ( '' !== (string) $value['text'] ) {
											$hover_text .= ': ' . esc_attr( $value['text'] );
										}
										break;
									case 'business_hours':
										$social_link   = '';
										$value['text'] = str_replace( array( 'http://', 'https://' ), array( '', '' ), $value['text'] );
										if ( '' !== (string) $value['text'] ) {
											$hover_text .= ': ' . esc_attr( $value['text'] );
										}
										break;
									case 'telegram':
										if ( false === strpos( $value['text'], '//t.me' ) ) {
											$social_link = 'https://t.me/' . str_replace( '@', '', $value['text'] );
										} else {
											$social_link = $value['text'];
										}
										break;
									case 'vk':
										$social_link = 'https://vk.me/' . esc_attr( $value['text'] );
										break;
									case 'viber':
										$value['text'] = str_replace( '+', '', $value['text'] );
										$user_agent    = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
										$i_pod         = stripos( $user_agent, 'iPod' );
										$i_phone       = stripos( $user_agent, 'iPhone' );
										$i_pad         = stripos( $user_agent, 'iPad' );
										if ( $i_pod || $i_phone ) {
											$value['text'] = '+' . $value['text'];
										} elseif ( $i_pad ) {
											$value['text'] = '+' . $value['text'];
										}
										$social_link = 'viber://chat?number=' . esc_attr( $value['text'] );
										if ( wp_is_mobile() ) {
											$link_target = 0;
										}
										break;
									case 'snapchat':
										$social_link = 'https://www.snapchat.com/add/' . esc_attr( $value['text'] );
										break;
									case 'skype':
										$social_link = 'skype:' . esc_attr( $value['text'] ) . '?chat';
										$link_target = 0;
										break;
									case 'SMS':
										$title       = wp_get_document_title();
										$social_link = 'sms:' . esc_attr( $value['text'] );
										$link_target = 0;
										break;
									case 'qq':
										$social_link   = '';
										$value['text'] = str_replace( array( 'http://', 'https://' ), array( '', '' ), $value['text'] );
										if ( '' !== (string) $value['text'] ) {
											$hover_text .= ': ' . esc_attr( $value['text'] );
										}
										break;
									case 'tiktok':
										$pos = strpos( $value['text'], '@' );
										if ( false === $pos ) {
											$value['text'] = '@' . $value['text'];
										}
										$social_link = 'https://www.tiktok.com/' . $value['text'];
										break;
									case 'insagram_dm':
										$value['text'] = str_replace( array( 'https://www.instagram.com/', 'https://ig.me/m/', 'https://instagram.com/', '@' ), array( '', '', '', '' ), $value['text'] );
										$social_link   = 'https://ig.me/m/' . esc_attr( $value['text'] );
										$social_link   = esc_url( $social_link );
										break;
									default:
										if ( 'whatsapp' === $channel_type ) {
											$value['text'] = str_replace( array( 'http://', 'https://', '+', ' ', '-' ), array( '' ), $value['text'] );
											$value['text'] = '+' . $value['text'];
											if ( isset( $value['use_whatsapp_web'] ) && '1' === (string) $value['use_whatsapp_web'] ) {
												$social_link = 'https://wa.me/' . $value['text'];
											} else {
												$social_link = 'https://web.whatsapp.com/send?phone=' . $value['text'];
											}

											if ( wp_is_mobile() ) {
												$social_link = 'https://wa.me/' . $value['text'];
												$link_target = 0;
											}
										} else {
											$social_link = $value['text'];
										}
										break;
								}
								if ( isset( $social_channels_list['custom_html'] ) && '1' === (string) $social_channels_list['custom_html'] ) {
									$social_link    = '';
									$element_class .= ' mystickyelements-custom-html-main';
								}
								if ( preg_match( '/^<iframe /', $value['text'] ) ) {
									$element_class .= ' mystickyelements-custom-html-iframe';
								}

								if ( $general_settings['opentab-channel'] === $key ) {
									$element_class .= ' elements-default-active';
								}
								if ( isset( $social_channels_list['custom'] ) && '1' === (string) $social_channels_list['custom'] ) {
									if ( isset( $value['open_new_tab'] ) && '1' === (string) $value['open_new_tab'] ) {
										$link_target = 1;
									} else {
										$link_target = 0;
									}
								}
								$channel_class = ( isset( $social_channels_list['channel_class'] ) ) ? $social_channels_list['channel_class'] : '';
								?>
								<li id="mystickyelements-social-<?php echo esc_attr( $key ); ?>"
									style="border-color: <?php echo esc_attr( $border_color ); ?>; border-width: <?php echo esc_attr( $border_width ); ?>px"
									class="mystickyelements-social-icon-li mystickyelements-<?php echo esc_attr( $channel_class ); ?> mystickyelements-social-<?php echo esc_attr( $key ); ?> <?php echo esc_attr( $element_class ); ?>">
									<?php
									/*diamond template css*/
									if ( isset( $value['bg_color'] ) && '' !== (string) $value['bg_color'] ) {
										?>
										<style>
											<?php
											if ( 'diamond' === $general_settings['templates'] ) {
												?>
												.mystickyelements-templates-diamond li:not(.mystickyelements-contact-form) span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::before {
													background: <?php echo esc_attr( $value['bg_color'] ); ?>;
												}
												@media only screen and (min-width: 1025px) {
													.mystickyelements-position-left.mystickyelements-on-click.mystickyelements-templates-diamond li:not(.mystickyelements-contact-form).elements-active span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::after,
													.mystickyelements-position-left.mystickyelements-on-hover.mystickyelements-templates-diamond li:not(.mystickyelements-contact-form):hover span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::after  {
														background-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
													.mystickyelements-position-right.mystickyelements-on-click.mystickyelements-templates-diamond li:not(.mystickyelements-contact-form).elements-active span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::after,
													.mystickyelements-position-right.mystickyelements-on-hover.mystickyelements-templates-diamond li:not(.mystickyelements-contact-form):hover span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::after {
														background-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
													.mystickyelements-position-left.mystickyelements-templates-diamond .social-<?php echo esc_attr( $key ); ?> +  span.mystickyelements-social-text:before {
														border-left-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
													.mystickyelements-position-right.mystickyelements-templates-diamond .social-<?php echo esc_attr( $key ); ?> +  span.mystickyelements-social-text:before {
														border-right-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
												}
												@media only screen and (max-width: 1024px) {
													.mystickyelements-position-mobile-left.mystickyelements-on-click.mystickyelements-templates-diamond li:not(.mystickyelements-contact-form).elements-active span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::after,
													.mystickyelements-position-mobile-left.mystickyelements-on-hover.mystickyelements-templates-diamond li:not(.mystickyelements-contact-form):hover span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::after   {
														background-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
													.mystickyelements-position-mobile-right.mystickyelements-on-click.mystickyelements-templates-diamond li:not(.mystickyelements-contact-form).elements-active span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::after,
													.mystickyelements-position-mobile-right.mystickyelements-on-hover.mystickyelements-templates-diamond li:not(.mystickyelements-contact-form):hover span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::after {
														background-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
													.mystickyelements-position-mobile-left.mystickyelements-templates-diamond .social-<?php echo esc_attr( $key ); ?> +  span.mystickyelements-social-text:before {
														border-left-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
													.mystickyelements-position-mobile-right.mystickyelements-templates-diamond .social-<?php echo esc_attr( $key ); ?> +  span.mystickyelements-social-text:before {
														border-right-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
												}
												<?php
											}
											if ( 'arrow' === $general_settings['templates'] ) {
												?>
												<?php if ( 'insagram' === $key ) { ?>
												.mystickyelements-position-left.mystickyelements-templates-arrow li:not(.mystickyelements-contact-form) span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::before,
												.mystickyelements-position-left.mystickyelements-templates-arrow .social-<?php echo esc_attr( $key ); ?> +  span.mystickyelements-social-text:before {
													background: <?php echo esc_attr( $value['bg_color'] ); ?>;
												}
												<?php } ?>
												@media only screen and (min-width: 1025px) {
													.mystickyelements-position-left.mystickyelements-templates-arrow li:not(.mystickyelements-contact-form) span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::before,
													.mystickyelements-position-left.mystickyelements-templates-arrow .social-<?php echo esc_attr( $key ); ?> +  span.mystickyelements-social-text:before {
														border-left-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
													.mystickyelements-position-right.mystickyelements-templates-arrow li:not(.mystickyelements-contact-form) span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::before,
													.mystickyelements-position-right.mystickyelements-templates-arrow .social-<?php echo esc_attr( $key ); ?> +  span.mystickyelements-social-text:before {
														border-right-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
													.mystickyelements-position-bottom.mystickyelements-templates-arrow li:not(.mystickyelements-contact-form) span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::before,
													.mystickyelements-position-bottom.mystickyelements-templates-arrow .social-<?php echo esc_attr( $key ); ?> +  span.mystickyelements-social-text:before {
														border-bottom-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
												}
												@media only screen and (max-width: 1024px) {
													.mystickyelements-position-mobile-left.mystickyelements-templates-arrow li:not(.mystickyelements-contact-form) span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::before,
													.mystickyelements-position-mobile-left.mystickyelements-templates-arrow .social-<?php echo esc_attr( $key ); ?> +  span.mystickyelements-social-text:before {
														border-left-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
													.mystickyelements-position-mobile-right.mystickyelements-templates-arrow li:not(.mystickyelements-contact-form) span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::before,
													.mystickyelements-position-mobile-right.mystickyelements-templates-arrow .social-<?php echo esc_attr( $key ); ?> +  span.mystickyelements-social-text:before {
														border-right-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
												}
												<?php
											}
											if ( 'triangle' === $general_settings['templates'] ) {
												?>
												.mystickyelements-templates-triangle li:not(.mystickyelements-contact-form) span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::before,
												.mystickyelements-templates-triangle li:not(.mystickyelements-contact-form) span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::after {
													background: <?php echo esc_attr( $value['bg_color'] ); ?>;
												}
												@media only screen and (min-width: 1025px) {
													.mystickyelements-position-left.mystickyelements-templates-triangle li:not(.mystickyelements-contact-form) .social-<?php echo esc_attr( $key ); ?> + span.mystickyelements-social-text::before {
														border-left-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
													.mystickyelements-position-right.mystickyelements-templates-triangle li:not(.mystickyelements-contact-form) .social-<?php echo esc_attr( $key ); ?> + span.mystickyelements-social-text::before {
														border-right-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
													.mystickyelements-position-bottom.mystickyelements-templates-triangle li:not(.mystickyelements-contact-form) span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::before,
													.mystickyelements-position-bottom.mystickyelements-templates-triangle li:not(.mystickyelements-contact-form) .social-<?php echo esc_attr( $key ); ?> + span.mystickyelements-social-text::before {
														border-bottom-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
													.mystickyelements-position-bottom.mystickyelements-on-click.mystickyelements-templates-triangle li:not(.mystickyelements-contact-form).elements-active span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::before,
													.mystickyelements-position-bottom.mystickyelements-on-hover.mystickyelements-templates-triangle li:not(.mystickyelements-contact-form):hover span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::before {
														background-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
												}
												@media only screen and (max-width: 1024px) {
													.mystickyelements-position-mobile-left.mystickyelements-templates-triangle li:not(.mystickyelements-contact-form) .social-<?php echo esc_attr( $key ); ?> + span.mystickyelements-social-text::before {
														border-left-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
													.mystickyelements-position-mobile-right.mystickyelements-templates-triangle li:not(.mystickyelements-contact-form) .social-<?php echo esc_attr( $key ); ?> + span.mystickyelements-social-text::before {
														border-right-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
													.mystickyelements-position-mobile-left.mystickyelements-on-click.mystickyelements-templates-triangle li:not(.mystickyelements-contact-form).elements-active span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::before,
													.mystickyelements-position-mobile-left.mystickyelements-on-hover.mystickyelements-templates-triangle li:not(.mystickyelements-contact-form):hover span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::before {
														background-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
													.mystickyelements-position-mobile-right.mystickyelements-on-click.mystickyelements-templates-triangle li:not(.mystickyelements-contact-form).elements-active span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::before,
													.mystickyelements-position-mobile-right.mystickyelements-on-hover.mystickyelements-templates-triangle li:not(.mystickyelements-contact-form):hover span.mystickyelements-social-icon.social-<?php echo esc_attr( $key ); ?>::before {
														background-color: <?php echo esc_attr( $value['bg_color'] ); ?>;
													}
												}
												<?php
											}
											?>
										</style>
										<?php
									}
									?>
									<span class="mystickyelements-social-icon <?php echo esc_attr( $channel_class ); ?> social-<?php echo esc_attr( $key ); ?> social-<?php echo esc_attr( $channel_type ); ?>" data-tab-setting = '<?php echo esc_attr( ( isset( $general_settings['open_tabs_when'] ) && '' !== (string) $general_settings['open_tabs_when'] ) ? $general_settings['open_tabs_when'] : '' ); ?>' data-click = "0"data-mobile-behavior="<?php echo esc_attr( ( isset( $general_settings['mobile_behavior'] ) && '' !== (string) $general_settings['mobile_behavior'] ) ? $general_settings['mobile_behavior'] : '' ); ?>" data-flyout="<?php echo esc_attr( ( isset( $general_settings['flyout'] ) && '' !== (string) $general_settings['flyout'] ) ? $general_settings['flyout'] : '' ); ?>"
											<?php
											if ( isset( $value['bg_color'] ) && '' !== (string) $value['bg_color'] ) :
												?>
												style="background: <?php echo esc_attr( $value['bg_color'] ); ?>" 
												<?php
											endif;
											?>
											>

										<?php if ( '' !== (string) $social_link ) : ?>
											<a class="social-link-<?php echo esc_attr( $key ); ?>" href="<?php echo esc_url( $social_link, $protocols ); ?>"  
											<?php
											if ( '1' === (string) $link_target ) :
												?>
												target="_blank" rel="noopener nofollow" <?php endif; ?> data-url="<?php echo esc_url( $social_link, $protocols ); ?>" data-tab-setting = '<?php echo esc_attr( ( isset( $general_settings['open_tabs_when'] ) && '' !== (string) $general_settings['open_tabs_when'] ) ? $general_settings['open_tabs_when'] : '' ); ?>'  data-mobile-behavior="<?php echo esc_attr( ( isset( $general_settings['mobile_behavior'] ) && '' !== (string) $general_settings['mobile_behavior'] ) ? $general_settings['mobile_behavior'] : '' ); ?>" data-flyout="<?php echo esc_attr( ( isset( $general_settings['flyout'] ) && '' !== (string) $general_settings['flyout'] ) ? $general_settings['flyout'] : '' ); ?>" title="<?php echo ( isset( $value['icon_text'] ) && '' !== (string) $value['icon_text'] ) ? esc_attr( $value['icon_text'] ) : esc_attr( stripslashes( $hover_text ) ); ?>">
											<?php
										endif;

										if ( isset( $social_channels_list['custom'] ) && '1' === (string) $social_channels_list['custom'] && '' !== (string) $value['custom_icon'] && '' === (string) $value['fontawesome_icon'] ) :
											?>
											<img class="<?php echo esc_attr( ( isset( $value['stretch_custom_icon'] ) && '1' === (string) $value['stretch_custom_icon'] ) ? 'mystickyelements-stretch-custom-img' : '' ); ?>" src="<?php echo esc_url( $value['custom_icon'] ); ?>"alt="<?php echo esc_attr( apply_filters( 'mystickyelements_custom_channel_alt', esc_html__( 'Custom channel', 'mystickyelements' ), $value ) ); ?>"/>
											<?php
										else :
											if ( isset( $social_channels_list['custom'] ) && '1' === (string) $social_channels_list['custom'] && '' !== (string) $value['fontawesome_icon'] ) {
												$social_channels_list['class'] = $value['fontawesome_icon'];
											}

											if ( isset( $social_channels_list['custom_svg_icon'] ) && '' !== (string) $social_channels_list['custom_svg_icon'] ) :
												echo wp_kses( $social_channels_list['custom_svg_icon'], mystickyelements_icon_markup() );
											else :
												?>
											<i class="<?php echo esc_attr( $social_channels_list['class'] ); ?>" 
												<?php
												if ( isset( $value['icon_color'] ) && '' !== (string) $value['icon_color'] ) :
													echo "style='color:" . esc_attr( $value['icon_color'] ) . "'";
endif;
												?>
											></i>
												<?php
										endif;
								endif;
										if ( isset( $value['icon_text'] ) && '' !== (string) $value['icon_text'] && isset( $general_settings['templates'] ) && 'default' === $general_settings['templates'] ) {
												$icon_text_size = '';
											if ( isset( $value['icon_text_size'] ) && '' !== (string) $value['icon_text_size'] ) {
												$icon_text_size = 'font-size: ' . esc_attr( $value['icon_text_size'] ) . 'px;';
											}
											if ( isset( $value['icon_text_color'] ) && '' !== (string) $value['icon_text_color'] ) {
												$icon_text_size .= 'color: ' . $value['icon_text_color'];
											}
											echo "<span class='mystickyelements-icon-below-text' style='" . esc_attr( $icon_text_size ) . "'>" . esc_attr( $value['icon_text'] ) . '</span>';
										}
										if ( '' !== (string) $social_link ) :
											?>
											</a>
											<?php
										endif;

										if ( 'line' === $key ) {
											echo '<style>.mystickyelements-social-icon.social-' . esc_attr( $key ) . ' svg .fil1{ fill:' . esc_attr( $value['icon_color'] ) . '}</style>';
										}
										if ( 'qzone' === $key ) {
											echo '<style>.mystickyelements-social-icon.social-' . esc_attr( $key ) . ' svg .qzone-fill{ fill:' . esc_attr( $value['icon_color'] ) . '}</style>';
										}
										if ( 'insagram_dm' === $key ) {
											echo '<style>.mystickyelements-social-icon.social-' . esc_attr( sanitize_html_class( $key ) ) . ' svg .fil2{ fill:' . esc_attr( sanitize_hex_color( $value['icon_color'] ) ) . '}</style>';
										}
										?>
									</span>
								<?php if ( isset( $social_channels_list['custom_html'] ) && '1' === (string) $social_channels_list['custom_html'] ) : ?>
									<div class="mystickyelements-custom-html" 
									<?php
									if ( isset( $value['bg_color'] ) && '' !== (string) $value['bg_color'] ) :
										?>
										style="background: <?php echo esc_attr( $value['bg_color'] ); ?>" <?php endif; ?>>
										<div class="mystickyelements-custom-html-wrap">
											<?php echo do_shortcode( str_replace( '\"', '"', stripslashes( $value['text'] ) ) ); ?>
										</div>
									</div>
									<?php
								else :
									$icon_bg_color       = '';
										$icon_text_color = '';
									if ( isset( $value['bg_color'] ) && '' !== (string) $value['bg_color'] ) {
										$icon_bg_color = 'background: ' . esc_attr( $value['bg_color'] ) . ';';
									}
									if ( isset( $value['icon_color'] ) && '' !== (string) $value['icon_color'] ) {
										$icon_text_color = 'color: ' . esc_attr( $value['icon_color'] ) . ';';
									}
									if ( '' !== (string) $hover_text ) :
										?>
									<span class="mystickyelements-social-text <?php echo esc_attr( ( '' === (string) $social_link ) ? 'mystickyelements-social-no-link' : '' ); ?>" style= "<?php echo esc_attr( $icon_bg_color . $icon_text_color ); ?>" >
										<?php if ( '' !== (string) $social_link ) : ?>
										<a class="social-link-<?php echo esc_attr( $key ); ?>" href="<?php echo esc_url( $social_link, $protocols ); ?>"  
											<?php
											if ( '1' === (string) $link_target ) :
												?>
											target="_blank" rel="noopener nofollow" <?php endif; ?>
											<?php
											if ( isset( $value['icon_color'] ) && '' !== (string) $value['icon_color'] ) :
																						echo "style='color:" . esc_attr( $value['icon_color'] ) . "'";
endif;
											?>
data-tab-setting = '<?php echo esc_attr( ( isset( $general_settings['open_tabs_when'] ) && '' !== (string) $general_settings['open_tabs_when'] ) ? $general_settings['open_tabs_when'] : '' ); ?>' data-flyout="<?php echo esc_attr( ( isset( $general_settings['flyout'] ) && '' !== (string) $general_settings['flyout'] ) ? $general_settings['flyout'] : '' ); ?>" title="<?php echo ( isset( $value['icon_text'] ) && '' !== (string) $value['icon_text'] ) ? esc_attr( $value['icon_text'] ) : esc_attr( stripslashes( $hover_text ) ); ?>"
										data-url="<?php echo esc_url( $social_link, $protocols ); ?>"

										>
											<?php
											endif;
										?>
											<?php
											if ( 'wechat' === $key ) {
												echo esc_attr( $hover_text . ': ' . $value['text'] );
											} else {
												echo esc_attr( stripslashes( $hover_text ) );
											}
											?>
											<?php if ( '' !== (string) $social_link ) : ?>
										</a>
									<?php endif; ?>
									</span>
										<?php
								endif; /* Hover Text Not equal to blank */
								endif;
								?>
								</li>
								<?php
							endforeach;
			endif;
						?>
					</ul>
				</div>
			</div>
			<?php
		}

		/**
		 * Validate a contact submission and deliver or store the lead.
		 */
		public function mystickyelements_contact_form() {

			global $wpdb;
			check_ajax_referer( 'mystickyelements', 'security' );
			foreach ( array( 'contact-form-email', 'contact-form-name', 'contact-form-message', 'contact-form-phone', 'contact-form-dropdown', 'contact_code' ) as $field ) {
				if ( isset( $_POST[ $field ] ) && ! is_string( $_POST[ $field ] ) ) {
					wp_send_json_error( null, 400 );
				}
			}

			$errors = array();

			$stickyelements_widgets = MSE_Widget_Storage::get_statuses();

			if ( isset( $stickyelements_widgets[0]['status'] ) && '0' === (string) $stickyelements_widgets[0]['status'] ) {
				$message = esc_html__( 'Something went wrong. Please contact site administrator', 'mystickyelements' );
				echo wp_json_encode(
					array(
						'status'  => 0,
						'error'   => 0,
						'errors'  => array(),
						'message' => $message,
					)
				);
				die;
			}

			$contact_form = MSE_Widget_Storage::get( 'contact_form' );

			if ( isset( $contact_form['name'] ) && '1' === (string) $contact_form['name'] ) {
				if ( isset( $contact_form['name_require'] ) && '1' === (string) $contact_form['name_require'] && ( ! isset( $_POST['contact-form-name'] ) || empty( $_POST['contact-form-name'] ) ) ) {
					$error    = array(
						'key'     => 'contact-form-name',
						'message' => 'This field is required',
					);
					$errors[] = $error;
				}
			}

			if ( isset( $contact_form['email'] ) && '1' === (string) $contact_form['email'] ) {
				if ( isset( $contact_form['email_require'] ) && '1' === (string) $contact_form['email_require'] && ( ! isset( $_POST['contact-form-email'] ) || empty( $_POST['contact-form-email'] ) ) ) {
					$error    = array(
						'key'     => 'contact-form-email',
						'message' => 'This field is required',
					);
					$errors[] = $error;
				} elseif ( isset( $_POST['contact-form-email'] ) && '' !== $_POST['contact-form-email'] && ! is_email( wp_unslash( $_POST['contact-form-email'] ) ) ) {
					$error    = array(
						'key'     => 'contact-form-email',
						'message' => 'Email address is not valid',
					);
					$errors[] = $error;
				}
			}

			if ( isset( $contact_form['message'] ) && '1' === (string) $contact_form['message'] ) {
				if ( isset( $contact_form['message_require'] ) && '1' === (string) $contact_form['message_require'] && ( ! isset( $_POST['contact-form-message'] ) || empty( $_POST['contact-form-message'] ) ) ) {
					$error    = array(
						'key'     => 'contact-form-message',
						'message' => 'This field is required',
					);
					$errors[] = $error;
				}
			}

			if ( isset( $contact_form['phone'] ) && '1' === (string) $contact_form['phone'] ) {
				if ( isset( $contact_form['phone_require'] ) && '1' === (string) $contact_form['phone_require'] && ( ! isset( $_POST['contact-form-phone'] ) || empty( $_POST['contact-form-phone'] ) ) ) {
					$error    = array(
						'key'     => 'contact-form-phone',
						'message' => 'This field is required',
					);
					$errors[] = $error;
				}
			}
			if ( isset( $contact_form['dropdown'] ) && '1' === (string) $contact_form['dropdown'] ) {
				if ( isset( $contact_form['dropdown_require'] ) && '1' === (string) $contact_form['dropdown_require'] && ( ! isset( $_POST['contact-form-dropdown'] ) || empty( $_POST['contact-form-dropdown'] ) ) ) {
					$error    = array(
						'key'     => 'contact-form-dropdown',
						'message' => 'This field is required',
					);
					$errors[] = $error;
				}
			}
			$message = 'There is error. We are not able to complete your request';

			if ( empty( $errors ) ) {
				if ( ! isset( $_POST['nonce'] ) || empty( $_POST['nonce'] ) ) {
					$error    = array(
						'key'     => 'mse-form-error',
						'message' => 'There is error. We are not able to complete your request',
					);
					$errors[] = $error;
				} elseif ( ! isset( $_POST['form_id'] ) || empty( $_POST['form_id'] ) ) {
					$error    = array(
						'key'     => 'mse-form-error',
						'message' => 'There is error. We are not able to complete your request',
					);
					$errors[] = $error;
				} elseif ( ! is_string( $_POST['form_id'] ) || ! is_string( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['form_id'] ) ), sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) ) ) {
					$error    = array(
						'key'     => 'mse-form-error',
						'message' => 'There is error. We are not able to complete your request',
					);
					$errors[] = $error;
				}
				if ( ! empty( $errors ) ) {
					echo wp_json_encode(
						array(
							'status'  => 0,
							'error'   => 1,
							'errors'  => $errors,
							'message' => $message,
						)
					);
					die;
				}
			} else {
				echo wp_json_encode(
					array(
						'status'  => 0,
						'error'   => 1,
						'errors'  => $errors,
						'message' => $message,
					)
				);
				die;
			}

			/* Reject a phone number or email address that already has a lead */
			$send_leads = isset( $contact_form['send_leads'] ) ? $contact_form['send_leads'] : array();
			if ( ! is_array( $send_leads ) ) {
				$send_leads = array_map( 'trim', explode( ',', $send_leads ) );
			}
			$submitted_phone = isset( $_POST['contact-form-phone'] ) ? sanitize_text_field( wp_unslash( $_POST['contact-form-phone'] ) ) : '';
			if ( '' !== $submitted_phone && ! empty( $_POST['contact_code'] ) && '+' !== substr( $submitted_phone, 0, 1 ) ) {
				$code = preg_replace( '/[^0-9]/', '', sanitize_text_field( wp_unslash( $_POST['contact_code'] ) ) );
				if ( '' !== $code ) {
					$submitted_phone = '+' . $code . ' ' . $submitted_phone;
				}
			}
			$check_phone    = ! empty( $contact_form['phone'] ) && ! empty( $contact_form['phone_unique'] );
			$check_email    = ! empty( $contact_form['email'] ) && ! empty( $contact_form['email_unique'] );
			$duplicate_keys = array();
			if ( $check_phone || $check_email ) {
				$phone = $check_phone ? $submitted_phone : '';
				$phone = $this->normalize_phone( $phone );
				$email = $check_email && isset( $_POST['contact-form-email'] ) ? strtolower( sanitize_email( wp_unslash( $_POST['contact-form-email'] ) ) ) : '';

				// Serialize matching submissions through delivery and storage, always locking phone first.
				$busy = false;
				foreach ( array(
					'phone' => $phone,
					'email' => $email,
				) as $field => $value ) {
					if ( '' === $value ) {
						continue;
					}
					$digest                   = hash_hmac( 'sha256', $wpdb->prefix . '|0|' . $field . '|' . $value, wp_salt() );
					$duplicate_keys[ $field ] = 'mse_seen_0_' . $digest;
					$lock                     = 'mse_' . substr( $digest, 0, 60 );
					// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- MySQL advisory locks are connection-specific and cannot be cached.
					if ( ! $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', $lock ) ) ) {
						$busy = true;
						break;
					}
					register_shutdown_function(
						static function () use ( $wpdb, $lock ) {
							// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- MySQL advisory locks are connection-specific and cannot be cached.
							$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
						}
					);
				}

				$phone_exists = ! $busy && '' !== $phone && ( get_option( $duplicate_keys['phone'] ) || $this->lead_phone_exists( $phone ) );
				$email_exists = ! $busy && '' !== $email && ( get_option( $duplicate_keys['email'] ) || $this->lead_email_exists( $email ) );

				if ( $busy || $phone_exists || $email_exists ) {
					if ( $busy ) {
						$key           = 'mse-form-error';
						$error_message = __( 'Please try submitting the form again in a moment.', 'mystickyelements' );
					} elseif ( $phone_exists && $email_exists ) {
						$key           = 'mse-form-error';
						$error_message = __( 'You have already submitted this form using these details.', 'mystickyelements' );
					} elseif ( $phone_exists ) {
						$key           = 'contact-form-phone';
						$error_message = __( 'This mobile number has already been used to submit the form.', 'mystickyelements' );
					} else {
						$key           = 'contact-form-email';
						$error_message = __( 'This email address has already been used to submit the form.', 'mystickyelements' );
					}

					echo wp_json_encode(
						array(
							'status'  => 0,
							'error'   => 1,
							'errors'  => array(
								array(
									'key'     => $key,
									'message' => $error_message,
								),
							),
							'message' => $error_message,
						)
					);
					die;
				}
			}

			/* Check redirct Link set */
			$redirect_link = '';
			if ( ( isset( $contact_form['redirect'] ) && '1' === (string) $contact_form['redirect'] ) && ( isset( $contact_form['redirect_link'] ) && '' !== (string) $contact_form['redirect_link'] ) ) {
				$redirect_link = $contact_form['redirect_link'];
			}

			if ( isset( $_POST['contact-form-email'] ) || isset( $_POST['contact-form-name'] ) || isset( $_POST['contact-form-phone'] ) || isset( $_POST['contact-form-message'] ) ) {

				if ( in_array( 'mail', $send_leads, true ) ) {
					$send_mail = ( isset( $contact_form['sent_to_mail'] ) && '' !== (string) $contact_form['sent_to_mail'] ) ? $contact_form['sent_to_mail'] : get_option( 'admin_email' );

					$subject = 'New lead from MyStickyElements - ' . ( isset( $_POST['contact-form-name'] ) ? sanitize_text_field( wp_unslash( $_POST['contact-form-name'] ) ) : '' );
					$message = "You got a new lead via your 'MyStickyElements' contact form:\r\n\r\n";

					if ( isset( $_POST['contact-form-name'] ) && '' !== sanitize_text_field( wp_unslash( $_POST['contact-form-name'] ) ) ) {
						$message .= '<p>Name: ' . sanitize_text_field( wp_unslash( $_POST['contact-form-name'] ) ) . "<p>\r\n";
					}
					if ( isset( $_POST['contact-form-phone'] ) && '' !== sanitize_text_field( wp_unslash( $_POST['contact-form-phone'] ) ) ) {
						$message .= '<p>Phone: ' . esc_html( $submitted_phone ) . "</p>\r\n";
					}
					if ( isset( $_POST['contact-form-email'] ) && '' !== sanitize_text_field( wp_unslash( $_POST['contact-form-email'] ) ) ) {
						$message .= '<p>Email: ' . sanitize_email( wp_unslash( $_POST['contact-form-email'] ) ) . "</p>\r\n";
					}
					if ( isset( $_POST['contact-form-dropdown'] ) && '' !== sanitize_text_field( wp_unslash( $_POST['contact-form-dropdown'] ) ) ) {
						$message .= '<p>' . esc_attr( $contact_form['dropdown-placeholder'] ) . ': ' . sanitize_text_field( wp_unslash( $_POST['contact-form-dropdown'] ) ) . "</p>\r\n";
					}
					if ( isset( $_POST['contact-form-message'] ) && '' !== sanitize_text_field( wp_unslash( $_POST['contact-form-message'] ) ) ) {
						$message .= '<p>Message: ' . sanitize_text_field( wp_unslash( $_POST['contact-form-message'] ) ) . "</p>\r\n \r\n";
					}

					$message .= '<p>Thank You' . "</p>\r\n";
					$message .= '<p>' . get_bloginfo( 'name' ) . "</p>\r\n";

					$blog_name  = get_bloginfo( 'name' );
					$blog_email = get_bloginfo( 'admin_email' );

					$headers  = "MIME-Version: 1.0\r\n";
					$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
					$headers .= 'From: ' . $blog_name . ' <' . $blog_email . '>' . "\r\n";
					$headers .= 'X-Mailer: PHP/' . phpversion() . "\r\n";

					if ( wp_mail( $send_mail, $subject, $message, $headers ) ) {
						// Mail-only forms have no local lead to check on the next submission.
						foreach ( $duplicate_keys as $option ) {
							add_option( $option, 1, '', false );
						}
						$message = esc_html__( 'Your request is submitted successfully', 'mystickyelements' );
						echo wp_json_encode(
							array(
								'status'        => 1,
								'error'         => 0,
								'errors'        => array(),
								'message'       => $message,
								'redirect_link' => $redirect_link,
							)
						);
						die;
					} else {
						$message = esc_html__( 'Something went wrong. Please contact site administrator', 'mystickyelements' );
						echo wp_json_encode(
							array(
								'status'  => 0,
								'error'   => 0,
								'errors'  => array(),
								'message' => $message,
							)
						);
					}
				} else {
					// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Store a submission in the custom leads table and invalidate its count.
					$inserted = $wpdb->insert(
						$wpdb->prefix . 'mystickyelement_contact_lists',
						array(
							'contact_name'    => isset( $_POST['contact-form-name'] ) ? sanitize_text_field( wp_unslash( $_POST['contact-form-name'] ) ) : '',
							'contact_phone'   => $submitted_phone,
							'contact_email'   => isset( $_POST['contact-form-email'] ) ? sanitize_email( wp_unslash( $_POST['contact-form-email'] ) ) : '',
							'contact_message' => isset( $_POST['contact-form-message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['contact-form-message'] ) ) : '',
							'contact_option'  => ( isset( $_POST['contact-form-dropdown'] ) ) ? sanitize_textarea_field( wp_unslash( $_POST['contact-form-dropdown'] ) ) : '',
							'message_date'    => gmdate( 'Y-m-d H:i:s' ),
							'page_link'       => isset( $_POST['stickyelements-page-link'] ) && is_string( $_POST['stickyelements-page-link'] ) ? esc_url_raw( wp_unslash( $_POST['stickyelements-page-link'] ), array( 'http', 'https' ) ) : '',
						)
					);
					if ( false === $inserted ) {
						$message = esc_html__( 'Your message could not be saved. Please try again.', 'mystickyelements' );
						echo wp_json_encode(
							array(
								'status'  => 0,
								'error'   => 1,
								'errors'  => array(
									array(
										'key'     => 'mse-form-error',
										'message' => $message,
									),
								),
								'message' => $message,
							)
						);
						die;
					}
					wp_cache_delete( 'lead_count', 'mystickyelements' );

					$message = esc_html__( 'Your message was sent successfully', 'mystickyelements' );
					echo wp_json_encode(
						array(
							'status'        => 1,
							'error'         => 0,
							'errors'        => array(),
							'message'       => $message,
							'redirect_link' => $redirect_link,
						)
					);
					die;
				}
			}
			wp_die();
		}

		/**
		 * Reduce a phone number to its national digits: no country code, no leading zeros
		 *
		 * @param string $phone Submitted or stored phone number.
		 */
		private function normalize_phone( $phone ) {
			$phone = trim( $phone );
			$plus  = strrpos( $phone, '+' );
			if ( false !== $plus ) {
				// "+91 +91 98765" happens when the visitor typed the code next to the country picker.
				$phone = substr( $phone, $plus );
			}

			$digits = preg_replace( '/\D/', '', $phone );
			if ( false === $plus && 0 !== strpos( $digits, '00' ) ) {
				return ltrim( $digits, '0' );
			}

			// Country calling codes never prefix each other: 1 and 7 have one digit, these have two, the rest three.
			$digits = ltrim( $digits, '0' );
			$length = 3;
			if ( preg_match( '/^[17]/', $digits ) ) {
				$length = 1;
			} elseif ( preg_match( '/^(2[07]|3[0-469]|4[013-9]|5[1-8]|6[0-6]|8[1246]|9[0-58])/', $digits ) ) {
				$length = 2;
			}

			return ltrim( (string) substr( $digits, $length ), '0' );
		}//end normalize_phone()


		/**
		 * Check stored leads for the normalized phone number.
		 *
		 * @param string $phone Submitted phone number.
		 */
		private function lead_phone_exists( $phone ) {
			global $wpdb;

			// Match the suffix across separators, then compare the entire normalized number.
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Compare current phone numbers while holding the submission lock.
			$stored = $wpdb->get_col(
				$wpdb->prepare(
					"SELECT contact_phone FROM {$wpdb->prefix}mystickyelement_contact_lists
                WHERE contact_phone REGEXP %s",
					implode( '[^0-9]*', str_split( substr( $phone, -6 ) ) ) . '[^0-9]*$'
				)
			);

			foreach ( $stored as $number ) {
				if ( $this->normalize_phone( $number ) === $phone ) {
					return true;
				}
			}

			return false;
		}//end lead_phone_exists()


		/**
		 * Check stored leads for the submitted email address.
		 *
		 * @param string $email Submitted email address.
		 */
		private function lead_email_exists( $email ) {
			global $wpdb;

			if ( '' === (string) $email ) {
				return false;
			}

			// Older leads were saved through esc_sql(), so an apostrophe may be stored with a backslash.
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Check current email records while holding the submission lock.
			return (bool) $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(*) FROM {$wpdb->prefix}mystickyelement_contact_lists
                WHERE LOWER(contact_email) IN (LOWER(%s), LOWER(%s))",
					$email,
					esc_sql( $email )
				)
			);
		}//end lead_email_exists()


		/**
		 * Read the visitor address from the request.
		 */
		public function get_user_ipaddress() {
			if ( ! empty( $_SERVER['HTTP_CLIENT_IP'] ) ) {
				// ip from share internet.
				$ip = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CLIENT_IP'] ) );
			} elseif ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
				// ip pass from proxy.
				$ip = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) );
			} else {
				$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
			}
			return $ip;
		}
	}


	class_alias( MSE_Front::class, 'MyStickyElementsFrontPage_pro' );
}
global $front_settings_page;
$front_settings_page = new MSE_Front();
