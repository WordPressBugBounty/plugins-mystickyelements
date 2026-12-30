<?php
/**
 * Recommended Plugins
 *
 * @author  : Premio <contact@premio.io>
 * @license : GPL2
 * @package MyStickyElements
 */

if ( false === defined( 'ABSPATH' ) ) {
	exit;
}

?>
<style>
	.ui-dialog-titlebar {
		background: none !important;
	}
	.ui-widget-content {
		border: 1px solid #ddd !important;

		padding: 16px !important;
	}
	.ui-dialog {
		z-index: 999999;
		text-align: center;
	}
	.ui-dialog-buttonpane {
		border: none !important;
		background: transparent;
		padding: 16px !important;
	}

	.ui-dialog .ui-dialog-buttonset{
		float:none;
		text-align: center;
	}
	.ui-dialog .ui-dialog-buttonpane .ui-button {
		margin: 0 10px;
	}
	.ui-dialog{
		padding: 0 !important;
	}
	.ui-dialog-buttonpane .ui-dialog-buttonset .red-btn,
	.ui-dialog-buttonpane .ui-dialog-buttonset .purple-btn,
	.ui-dialog-buttonpane .ui-dialog-buttonset .gray-btn {
		background-color: #ffffff;
		color: #fff;
		border-color: #1da1f4;
		line-height: 1.4;
		padding: 5px 0;
		height: auto;
		display: inline-block;
		vertical-align: top;
		font-size: 16px;
		min-width: 150px;
		color: #1da1f4;
		border-radius: 0 !important;
		font-weight: 400;
	}
	.ui-dialog-buttonpane .ui-dialog-buttonset .red-btn {
		background-color: #1da1f4;
		border-color: #1da1f4;
		color: #ffffff;
	}
	.ui-widget-overlay {
		position: fixed;
		top: 0;
		left: 0;
		right: 0;
		bottom: 0;
		min-height: 360px;
		background: #000 !important;
		opacity: .7;
		z-index: 100101;
	}
	.ui-dialog-titlebar-close {
		display: inline-grid !important;
	}
	.ui-dialog-titlebar-close:hover {

		background: transparent !important;
		border: none;
	}
</style>
<?php
wp_enqueue_style( 'wp-jquery-ui-dialog' );
wp_enqueue_script( 'jquery-ui-dialog' );
// You may comment this out IF you're sure the function exists.
require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
remove_all_filters( 'plugins_api' );
$plugins_allowed_tags = array(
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
);

$recommended_plugins = array();
/* Poptin Plugins */
$args = array(
	'slug'   => 'poptin',
	'fields' => array(
		'short_description' => true,
		'icons'             => true,
		'reviews'           => false, // excludes all reviews.
	),
);
$data = plugins_api( 'plugin_information', $args );
if ( $data && ! is_wp_error( $data ) ) {
	$recommended_plugins['poptin']                    = $data;
	$recommended_plugins['poptin']->name              = 'Poptin: Beautiful Pop Ups and Embedded Inline Contact Forms for Your Website';
	$recommended_plugins['poptin']->short_description = 'Pop ups and contact forms builder for your website. Get more sales, leads, and subscribers with beautiful popups & inline forms templates, no coding skills required';
}


/* Chatway Plugin */
$args = array(
	'slug'   => 'chatway-live-chat',
	'fields' => array(
		'short_description' => true,
		'icons'             => true,
		'reviews'           => false, // excludes all reviews.
	),
);
$data = plugins_api( 'plugin_information', $args );
if ( $data && ! is_wp_error( $data ) ) {
	$recommended_plugins['chatway-live-chat']                    = $data;
	$recommended_plugins['chatway-live-chat']->name              = 'Free Live Chat, WordPress Website Chat Plugin, Support Chat App: Chatway';
	$recommended_plugins['chatway-live-chat']->short_description = 'Live chat with your website’s visitors through your WordPress website. With Chatway – live chat app, you can do just that and much more!';
}


/* Chaty Plugins */
$args = array(
	'slug'   => 'chaty',
	'fields' => array(
		'short_description' => true,
		'icons'             => true,
		'reviews'           => false, // excludes all reviews.
	),
);
$data = plugins_api( 'plugin_information', $args );
if ( $data && ! is_wp_error( $data ) ) {
	$recommended_plugins['chaty']                    = $data;
	$recommended_plugins['chaty']->name              = 'Chaty: WhatsApp, Facebook Messenger, and Many Other Chat Buttons For Your Website';
	$recommended_plugins['chaty']->short_description = 'Let your visitors contact you via Facebook Messenger, Whatsapp, Telegram, Viber, Email, Phone call, SMS and more with customizable chat & call bututons';
}

/* Folders Plugins */
$args = array(
	'slug'   => 'folders',
	'fields' => array(
		'short_description' => true,
		'icons'             => true,
		'reviews'           => false, // excludes all reviews.
	),
);
$data = plugins_api( 'plugin_information', $args );
if ( $data && ! is_wp_error( $data ) ) {
	$recommended_plugins['folders']                    = $data;
	$recommended_plugins['folders']->name              = 'Folders: Organize Your Media Library, Posts, Pages, and Custom posts Using Drag and Drop';
	$recommended_plugins['folders']->short_description = 'Folders is a powerful WordPress plugin that will help you quickly and easily organize and manage your Media library files, Pages, Posts, and Custom Posts in folders';
}
?>
<div class="wrap mse-wrap mystickyelement-wrap recommended-plugins">
	<h2 class="pt-6! flex! gap-5 justify-between items-center px-2! pb-0!">
		<?php esc_html_e( 'Try out our recommended plugins', 'mystickyelements' ); ?>
		<a class="mse-primary-button hide-recommended-btn" href="#" class=""><?php esc_html_e( 'Hide From Menu', 'mystickyelements' ); ?></a>
	</h2>

	<div class="wp-list-table widefat plugin-install">
		<div class="the-list mse-plugin-list flex flex-col md:flex-row">
			<?php
			foreach ( (array) $recommended_plugins as $mse_plugin ) {
				if ( is_object( $mse_plugin ) ) {
					$mse_plugin = (array) $mse_plugin;
				}

				// Display the group heading if there is one.
				if ( isset( $mse_plugin['group'] ) && $mse_plugin['group'] !== $group ) {
					if ( isset( $this->groups[ $mse_plugin['group'] ] ) ) {
						$group_name = $this->groups[ $mse_plugin['group'] ];
						if ( isset( $plugins_group_titles[ $group_name ] ) ) {
							$group_name = $plugins_group_titles[ $group_name ];
						}
					} else {
						$group_name = $mse_plugin['group'];
					}

					// Starting a new group, close off the divs of the last one.
					if ( ! empty( $group ) ) {
						echo '</div></div>';
					}

					echo '<div class="plugin-group"><h3>' . esc_html( $group_name ) . '</h3>';
					// Needs an extra wrapping div for nth-child selectors to work.
					echo '<div class="plugin-items">';

					$group = $mse_plugin['group'];
				}//end if

				$mse_title = wp_kses( $mse_plugin['name'], $plugins_allowed_tags );

				// Remove any HTML from the description.
				$description = wp_strip_all_tags( $mse_plugin['short_description'] );
				$version     = wp_kses( $mse_plugin['version'], $plugins_allowed_tags );

				$name = wp_strip_all_tags( $mse_title . ' ' . $version );

				$author = wp_kses( $mse_plugin['author'], $plugins_allowed_tags );
				if ( ! empty( $author ) ) {
					// translators: %s: Plugin author.
					$author = ' <cite>' . sprintf( esc_html__( 'By %s', 'mystickyelements' ), $author ) . '</cite>';
				}

				$requires_php = isset( $mse_plugin['requires_php'] ) ? $mse_plugin['requires_php'] : null;
				$requires_wp  = isset( $mse_plugin['requires'] ) ? $mse_plugin['requires'] : null;

				$compatible_php = is_php_version_compatible( $requires_php );
				$compatible_wp  = is_wp_version_compatible( $requires_wp );
				$tested_wp      = ( empty( $mse_plugin['tested'] ) || version_compare( get_bloginfo( 'version' ), $mse_plugin['tested'], '<=' ) );

				$action_links = array();

				if ( current_user_can( 'install_plugins' ) || current_user_can( 'update_plugins' ) ) {
					$mse_status = install_plugin_install_status( $mse_plugin );

					switch ( $mse_status['status'] ) {
						case 'install':
							if ( $mse_status['url'] ) {
								if ( $compatible_php && $compatible_wp ) {
									$action_links[] = sprintf(
										'<a class="install-now button" data-slug="%s" href="%s" aria-label="%s" data-name="%s">%s</a>',
										esc_attr( $mse_plugin['slug'] ),
										esc_url( $mse_status['url'] ),
										// translators: %s: Plugin name and version.
										esc_attr( sprintf( esc_html__( 'Install %s now', 'mystickyelements' ), $name ) ),
										esc_attr( $name ),
										esc_html__( 'Install Now', 'mystickyelements' )
									);
								} else {
									$action_links[] = sprintf(
										'<button type="button" class="button button-disabled" disabled="disabled">%s</button>',
										esc_html__( 'Cannot Install', 'mystickyelements' )
									);
								}
							}
							break;

						case 'update_available':
							if ( $mse_status['url'] ) {
								if ( $compatible_php && $compatible_wp ) {
									$action_links[] = sprintf(
										'<a class="update-now button aria-button-if-js" data-plugin="%s" data-slug="%s" href="%s" aria-label="%s" data-name="%s">%s</a>',
										esc_attr( $mse_status['file'] ),
										esc_attr( $mse_plugin['slug'] ),
										esc_url( $mse_status['url'] ),
										// translators: %s: Plugin name and version.
										esc_attr( sprintf( esc_html__( 'Update %s now', 'mystickyelements' ), $name ) ),
										esc_attr( $name ),
										esc_html__( 'Update Now', 'mystickyelements' )
									);
								} else {
									$action_links[] = sprintf(
										'<button type="button" class="button button-disabled" disabled="disabled">%s</button>',
										esc_html__( 'Cannot Update', 'mystickyelements' )
									);
								}
							}
							break;

						case 'latest_installed':
						case 'newer_installed':
							if ( is_plugin_active( $mse_status['file'] ) ) {
								$action_links[] = sprintf(
									'<button type="button" class="button button-disabled" disabled="disabled">%s</button>',
									esc_html__( 'Active', 'mystickyelements' )
								);
							} elseif ( current_user_can( 'activate_plugin', $mse_status['file'] ) ) {
								$button_text = esc_html__( 'Activate', 'mystickyelements' );
								// translators: %s: Plugin name.
								$button_label = esc_html__( 'Activate %s', 'mystickyelements' );
								$activate_url = add_query_arg(
									array(
										'_wpnonce' => wp_create_nonce( 'activate-plugin_' . $mse_status['file'] ),
										'action'   => 'activate',
										'plugin'   => $mse_status['file'],
									),
									network_admin_url( 'plugins.php' )
								);

								if ( is_network_admin() ) {
									$button_text = esc_html__( 'Network Activate', 'mystickyelements' );
									// translators: %s: Plugin name.
									$button_label = esc_html__( 'Network Activate %s', 'mystickyelements' );
									$activate_url = add_query_arg( array( 'networkwide' => 1 ), $activate_url );
								}

								$action_links[] = sprintf(
									'<a href="%1$s" class="button activate-now" aria-label="%2$s">%3$s</a>',
									esc_url( $activate_url ),
									esc_attr( sprintf( $button_label, $mse_plugin['name'] ) ),
									$button_text
								);
							} else {
								$action_links[] = sprintf(
									'<button type="button" class="button button-disabled" disabled="disabled">%s</button>',
									esc_html__( 'Installed', 'mystickyelements' )
								);
							}//end if
							break;
					}//end switch
				}//end if

				$details_link = self_admin_url(
					'plugin-install.php?tab=plugin-information&amp;plugin=' . $mse_plugin['slug'] . '&amp;TB_iframe=true&amp;width=600&amp;height=550'
				);

				$action_links[] = sprintf(
					'<a href="%s" class="thickbox open-plugin-details-modal" aria-label="%s" data-title="%s">%s</a>',
					esc_url( $details_link ),
					// translators: %s: Plugin name and version.
					esc_attr( sprintf( esc_html__( 'More information about %s', 'mystickyelements' ), $name ) ),
					esc_attr( $name ),
					esc_html__( 'More Details', 'mystickyelements' )
				);

				if ( ! empty( $mse_plugin['icons']['svg'] ) ) {
					$plugin_icon_url = $mse_plugin['icons']['svg'];
				} elseif ( ! empty( $mse_plugin['icons']['2x'] ) ) {
					$plugin_icon_url = $mse_plugin['icons']['2x'];
				} elseif ( ! empty( $mse_plugin['icons']['1x'] ) ) {
					$plugin_icon_url = $mse_plugin['icons']['1x'];
				} else {
					$plugin_icon_url = $mse_plugin['icons']['default'];
				}

				/*
				 * Filters the install action links for a plugin.
				 *
				 * @since 2.7.0
				 *
				 * @param string[] $action_links An array of plugin action links. Defaults are links to Details and Install Now.
				 * @param array    $mse_plugin       The plugin currently being listed.
				 */
				$action_links = apply_filters( 'plugin_install_action_links', $action_links, $mse_plugin );

				$last_updated_timestamp = strtotime( $mse_plugin['last_updated'] );
				?>
				<div class="plugin-flex flex-1 md:flex-1/2">
					<div class="plugin-card plugin-card-<?php echo sanitize_html_class( $mse_plugin['slug'] ); ?>">
						<?php
						if ( ! $compatible_php || ! $compatible_wp ) {
							echo '<div class="notice inline notice-error notice-alt"><p>';
							if ( ! $compatible_php && ! $compatible_wp ) {
								esc_html_e( 'This plugin doesn&#8217;t work with your versions of WordPress and PHP.', 'mystickyelements' );
								if ( current_user_can( 'update_core' ) && current_user_can( 'update_php' ) ) {
									printf(
										// translators: 1: URL to WordPress Updates screen, 2: URL to Update PHP page.
										' ' . esc_html__( '<a href="%1$s">Please update WordPress</a>, and then <a href="%2$s">learn more about updating PHP</a>.', 'mystickyelements' ),
										esc_url( self_admin_url( 'update-core.php' ) ),
										esc_url( wp_get_update_php_url() )
									);
									wp_update_php_annotation( '</p><p><em>', '</em>' );
								} elseif ( current_user_can( 'update_core' ) ) {
									printf(
										// translators: %s: URL to WordPress Updates screen.
										' ' . esc_html__( '<a href="%s">Please update WordPress</a>.', 'mystickyelements' ),
										esc_url( self_admin_url( 'update-core.php' ) )
									);
								} elseif ( current_user_can( 'update_php' ) ) {
									printf(
										// translators: %s: URL to Update PHP page.
										' ' . esc_html__( '<a href="%s">Learn more about updating PHP</a>.', 'mystickyelements' ),
										esc_url( wp_get_update_php_url() )
									);
									wp_update_php_annotation( '</p><p><em>', '</em>' );
								}//end if
							} elseif ( ! $compatible_wp ) {
								esc_html_e( 'This plugin doesn&#8217;t work with your version of WordPress.', 'mystickyelements' );
								if ( current_user_can( 'update_core' ) ) {
									printf(
										// translators: %s: URL to WordPress Updates screen.
										' ' . esc_html__( '<a href="%s">Please update WordPress</a>.', 'mystickyelements' ),
										esc_url( self_admin_url( 'update-core.php' ) )
									);
								}
							} elseif ( ! $compatible_php ) {
								esc_html_e( 'This plugin doesn&#8217;t work with your version of PHP.', 'mystickyelements' );
								if ( current_user_can( 'update_php' ) ) {
									printf(
										// translators: %s: URL to Update PHP page.
										' ' . esc_html__( '<a href="%s">Learn more about updating PHP</a>.', 'mystickyelements' ),
										esc_url( wp_get_update_php_url() )
									);
									wp_update_php_annotation( '</p><p><em>', '</em>' );
								}
							}//end if

							echo '</p></div>';
						}//end if
						?>
						<div class="plugin-card-top">
							<div class="name column-name">
								<h3>
									<a href="<?php echo esc_url( $details_link ); ?>" class="thickbox open-plugin-details-modal">
										<?php echo esc_attr( $mse_title ); ?>
										<img src="<?php echo esc_attr( $plugin_icon_url ); ?>" class="plugin-icon" alt="" />
									</a>
								</h3>
							</div>
							<div class="action-links">
								<?php
								if ( $action_links ) {
									echo '<ul class="plugin-action-buttons"><li>' . wp_kses_post( implode( '</li><li>', $action_links ) ) . '</li></ul>';
								}
								?>
							</div>
							<div class="desc column-description">
								<p><?php echo esc_html( $description ); ?></p>
								<p class="authors"><?php echo wp_kses( $author, $plugins_allowed_tags ); ?></p>
							</div>
						</div>
						<div class="plugin-card-bottom">
							<div class="vers column-rating">
								<?php
								wp_star_rating(
									array(
										'rating' => $mse_plugin['rating'],
										'type'   => 'percent',
										'number' => $mse_plugin['num_ratings'],
									)
								);
								?>
								<span class="num-ratings" aria-hidden="true">(<?php echo esc_attr( number_format_i18n( $mse_plugin['num_ratings'] ) ); ?>)</span>
							</div>
							<div class="column-updated">
								<strong><?php esc_html_e( 'Last Updated:', 'mystickyelements' ); ?></strong>
								<?php
								// translators: %s: Human-readable time difference.
								printf( esc_html__( '%s ago', 'mystickyelements' ), esc_attr( human_time_diff( $last_updated_timestamp ) ) );
								?>
							</div>
							<div class="column-downloaded">
								<?php
								if ( $mse_plugin['active_installs'] >= 1000000 ) {
									$active_installs_millions = floor( ( $mse_plugin['active_installs'] / 1000000 ) );
									$active_installs_text     = sprintf(
										// translators: %s: Number of millions.
										_nx( '%s+ Million', '%s+ Million', $active_installs_millions, 'Active plugin installations', 'mystickyelements' ),
										number_format_i18n( $active_installs_millions )
									);
								} elseif ( 0 === (int) $mse_plugin['active_installs'] ) {
									$active_installs_text = esc_html__( 'Less Than 10', 'mystickyelements' );
								} else {
									$active_installs_text = number_format_i18n( $mse_plugin['active_installs'] ) . '+';
								}

								// translators: %s: Number of installations.
								printf( esc_html__( '%s Active Installations', 'mystickyelements' ), esc_attr( $active_installs_text ) );
								?>
							</div>
							<div class="column-compatibility">
								<?php
								if ( ! $tested_wp ) {
									echo '<span class="compatibility-untested">' . esc_html__( 'Untested with your version of WordPress', 'mystickyelements' ) . '</span>';
								} elseif ( ! $compatible_wp ) {
									echo '<span class="compatibility-incompatible">' . wp_kses( '<strong>Incompatible</strong> with your version of WordPress', $plugins_allowed_tags ) . '</span>';
								} else {
									echo '<span class="compatibility-compatible">' . wp_kses( '<strong>Compatible</strong> with your version of WordPress', $plugins_allowed_tags ) . '</span>';
								}
								?>
							</div>
						</div>
					</div>
				</div>
				<?php
			}//end foreach
			?>
		</div>
	</div>
	<div id="hide-recommeded-plugins" style="display:none;" title="<?php esc_html_e( 'Are you sure?', 'mystickyelements' ); ?>">
		<p><?php esc_html_e( "If you hide the recommended plugins page from your menu, it won't appear there again. Are you sure you'd like to do it?", 'mystickyelements' ); ?></p>
	</div>

</div>

<script>
	( function( $ ) {
		"use strict";
		$(document).ready(function(){
			$('a.hide-recommended-btn').on('click',function(event){
				event.preventDefault();
				$( "#hide-recommeded-plugins" ).dialog({
					closeText: "",
					resizable: false,
					modal: true,
					draggable: false,
					height: 'auto',
					width: 400,
					dialogClass: 'hide-plugins-modal',
					open: function (event, ui) {
						$(".ui-widget-overlay").click(function () {
							$('#hide-recommeded-plugins').dialog('close');
						});
					},
					buttons: {
						"Hide it": {
							click: function () {
								window.location = <?php echo wp_json_encode( esc_url_raw( admin_url( 'admin.php?page=my-sticky-elements&hide_mserecommended_plugin=1&nonce=' . wp_create_nonce( 'mse_recommended_plugin' ) ) ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>;
							},
							text: 'Hide it',
							class: 'mse-secondary-button'
						},
						"Keep it": {
							click: function () {
								$(this).dialog('close');
							},
							text: 'Keep it',
							class: 'mse-primary-button'
						},
					}
				});
			});
		});
	})( jQuery );
</script>

