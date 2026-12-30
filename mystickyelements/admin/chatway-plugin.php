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
	$recommended_plugins['chatway-live-chat']->name              = esc_html__( 'Chatway: Free Live Chat, AI Chatbot', 'mystickyelements' );
	$recommended_plugins['chatway-live-chat']->short_description = esc_html__( "Live chat with your website's visitors through your WordPress website. Chatway includes unlimited chats, an AI support agent chatbot, iOS & Android mobile apps, team collaboration, saved replies, integrations, and more.", 'mystickyelements' );
}
?>
<style>
	.recommended-chatway-plugin-content {
		display: flex;
		gap: 32px;
	}

	.plugin-card {
		margin: 0;
	}

	.recommended-plugins-wrapper {
		min-height: calc(100vh - 136px);
		display: flex;
		align-items: center;
	}

	.wp-core-ui .button {
		font-size: 16px;
		padding: 5px 16px;
	}

	.plugin-card .column-description>p.authors {
		font-style: italic;
	}

	.plugin-card.plugin-card-chatway-live-chat {
		width: 100% !important;
	}
	.recommended-chatway-plugin-container {
		max-width: 1200px;
		margin: 0 auto;
		background-color: #FFFFFF;
		border-radius: 12px;
		margin-top: 32px;
	}
	.recommended-chatway-plugin-content > div {
		flex: 1;
		width: auto !important;
	}
	.recommended-chatway-plugin-header h2 {
		padding: 32px 28px;
		border-bottom: 1px solid #ddd;
		color: #49687E;
		font-size: 24px;
		font-weight: 600;
		line-height: 100%;
		margin: 0 !important;
	}
	.recommended-chatway-plugin-content {
		padding: 28px;
		align-items: center;
	}

	.recommended-chatway-plugin-content-inner h3 {
		color: #092030;
		font-size: 24px;
		font-weight: bold;
		line-height: 100%;
		margin-top: 0;
		margin-bottom: 12px;
	}
	.recommended-chatway-plugin-content-inner p {
		color: var(--Grey-2, #49687E);
		font-size: 16px;
		font-weight: 400;
		line-height: 137%;
	}
	.recommended-chatway-plugin-content-inner ul li {
		display: flex;
		color: var(--Grey-2, #092030);
		gap: 8px;
		align-items: start;
		font-size: 14px;
		font-weight: 400;
		line-height: normal;
		justify-content: start;
		flex-direction: row;
		flex-wrap: wrap;
		margin: 0 0 12px;
		display: flex;
		align-items: center;
	}
	.recommended-chatway-plugin-content-inner ul li span {
		width: calc(100% - 60px);
	}
	@media (max-width: 900px) {
		.recommended-chatway-plugin-content{
			flex-direction: column;
		}
	}
	@media (max-width: 380px) {
		.recommended-chatway-plugin-content {
			padding: 8px;
		}
	}
</style>
<div class="wrap mystickyelement-wrap recommended-plugins-wrapper">
	<div class="recommended-chatway-plugin-container">
		<div class="recommended-chatway-plugin-content">
			<div class="wp-list-table widefat plugin-install">
				<div class="the-list">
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
											<?php echo wp_kses( $mse_plugin['name'], $plugins_allowed_tags ); ?>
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
									<p><?php echo esc_attr( $description ); ?></p>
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
						<?php
					}//end foreach
					?>
				</div>
			</div>
			<div class="recommended-chatway-plugin-content-inner">
				<h3><?php esc_html_e( 'Install Chatway: Live Chat & AI', 'mystickyelements' ); ?></h3>
				<p><?php esc_html_e( 'Offer real-time human support or automate support with AI.', 'mystickyelements' ); ?></p>
				<?php
				$chatway_feature = array(
					esc_html__( '24/7 AI support that handles repetitive questions', 'mystickyelements' ),
					esc_html__( 'All chats in one inbox (Website, Email, Messenger, Instagram)', 'mystickyelements' ),
					esc_html__( 'WooCommerce integration', 'mystickyelements' ),
					esc_html__( 'Custom automations & canned replies', 'mystickyelements' ),
					esc_html__( 'Multiple widgets & inboxes', 'mystickyelements' ),
					esc_html__( 'Live visitor insights and Multilingual support', 'mystickyelements' ),
				)
				?>
				<ul>
					<?php foreach ( $chatway_feature as $feature ) { ?>
						<li>
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
								<rect width="24" height="24" rx="12" fill="#27B836" fill-opacity="0.16"/>
								<path d="M17.3346 8L10.0013 15.3333L6.66797 12" stroke="#0C7C17" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
							<span><?php echo esc_html( $feature ); ?></span>
						</li>
					<?php } ?>
				</ul>
			</div>
		</div>
	</div>
</div>

