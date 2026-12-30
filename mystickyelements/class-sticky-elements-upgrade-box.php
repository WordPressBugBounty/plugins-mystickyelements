<?php
/**
 * Class upgrade box for My Sticky Elements.
 *
 * @package MyStickyElements
 */

defined( 'ABSPATH' ) || exit;

/**
 * Manage the upgrade reminder.
 */
class Sticky_Elements_Upgrade_Box {

	/**
	 * Plugin display name.
	 *
	 * @var string
	 */
	public $plugin_name = 'myStickyElements';
	/**
	 * Plugin identifier.
	 *
	 * @var string
	 */
	public $plugin_slug = 'mystickyelements';

	/**
	 * Register WordPress hooks.
	 */
	public function __construct() {
		add_action( 'wp_ajax_' . $this->plugin_slug . '_upgrade_box', array( $this, 'mystickyelement_upgradetopro' ) );
		add_action( 'admin_notices', array( $this, 'admin_notices' ) );
	}

	/**
	 * Save the selected upgrade reminder interval.
	 */
	public function mystickyelement_upgradetopro() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( null, 403 );
		}

		check_ajax_referer( $this->plugin_slug . '_upgrade_box', 'nonce' );
		$days = isset( $_POST['days'] ) ? sanitize_text_field( wp_unslash( $_POST['days'] ) ) : '';
		if ( ! in_array( $days, array( '-1', '7', '30' ), true ) ) {
			wp_send_json_error( null, 400 );
		}

		if ( '-1' === $days ) {
			add_option( $this->plugin_slug . '_hide_upgrade_box', '1' );
		} else {
			$date = gmdate( 'Y-m-d', strtotime( '+' . $days . ' days' ) );
			update_option( $this->plugin_slug . '_show_upgrade_box_after', $date );
		}
		die;
	}

	/**
	 * Render the reminder when it is due.
	 */
	public function admin_notices() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$is_hidden = get_option( $this->plugin_slug . '_hide_upgrade_box' );
		if ( false !== $is_hidden ) {
			return;
		}
		$current_count = get_option( $this->plugin_slug . '_show_upgrade_box_after' );
		if ( false === $current_count ) {
			$date = gmdate( 'Y-m-d', strtotime( '+15 days' ) );
			add_option( $this->plugin_slug . '_show_upgrade_box_after', $date );
			return;
		} elseif ( $current_count < 35 ) {
			return;
		}
		$date_to_show = get_option( $this->plugin_slug . '_show_upgrade_box_after' );
		if ( false !== $date_to_show ) {
			$current_date = gmdate( 'Y-m-d' );
			if ( $current_date < $date_to_show ) {
				return;
			}
		}
		?>
		<style>
			.mystickyelement-tab-integration-action{
				padding: 0 10px;
				float: right;
			}
			.<?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-box .mystickyelement-tab-integration-action a {
				display: inline-block;
				float: right;
				text-decoration: none;
				position: unset;
				padding: 0px;
				font-size: 13px;
				right: 50px;
				top: 7px;
				color: #3C85F7;
				background-color: #fff;
				border-radius: 5px;
				border: 2px solid #3C85F7;
				min-width: 110px;
				text-align: center;
				line-height: 25px;
			}
			.<?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-box .mystickyelement-tab-integration-action a:hover{
				background-color:#fff
			}
			.<?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-box p a {
				display: inline-block;
				float: right;
				text-decoration: none;
				color: #999999;
				position: absolute;
				right: 12px;
				top: 12px;
			}
			.<?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-box p a:hover, .<?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-box p a:focus {
				color: #333333;
			}
			.<?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-box .button span {
				display: inline-block;
				line-height: 27px;
				font-size: 16px;
			}
			.<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-popup {
				position: fixed;
				width: 100%;
				height: 100%;
				z-index: 10001;
				background: rgba(0,0,0,0.65);
				top: 0;
				left: 0;
				display: none;
			}
			.<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-popup-content {
				background: #ffffff;
				padding: 20px;
				position: absolute;
				max-width: 450px;
				width: 100%;
				margin: 0 auto;
				top: 45%;
				left: 0;
				right: 0;
				-webkit-border-radius: 5px;
				-moz-border-radius: 5px;
				border-radius: 5px;: ;
			}
			.<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-title {
				padding: 0 0 10px 0;
				font-weight: bold;
			}
			.<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-options a {
				display: block;
				margin: 5px 0 5px 0;
				color: #333;
				text-decoration: none;
			}
			.<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-options a.dismiss {
				color: #999;
			}
			.<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-options a:hover, .affiliate-options a:focus {
				color: #0073aa;
			}
			button.<?php echo esc_attr( $this->plugin_slug ); ?>-close-upgrade-box-popup {
				position: absolute;
				top: 5px;
				right: 0;
				border: none;
				background: transparent;
				cursor: pointer;
			}
			a.button.button-primary.<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-btn {
				font-size: 14px;
				background: #F51366;
				color: #fff;
				border: solid 1px #F51366;
				border-radius: 3px;
				line-height: 24px;
				-webkit-box-shadow: 0 3px 5px -3px #333333;
				-moz-box-shadow: 0 3px 5px -3px #333333;
				box-shadow: 0 3px 5px -3px #333333;
				text-shadow: none;
			}
			.notice.notice-info.premio-notice {
				position: relative;
				padding: 1px 30px 1px 12px;
			}
			.notice.notice-info.premio-notice ul li {
				margin: 0;
			}
			.notice.notice-info.premio-notice ul li a {
				color: #0073aa;
				font-size: 14px;
				text-decoration: underline;
			}
			.<?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-box p {
				line-height: 30px;
				vertical-align: middle;
				padding: 0 10px 0 0;
				font-size: 14px;
			}
			.<?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-box p img {
				width: 30px;
				height: 30px;
				display: inline-block;
				margin: 0 10px;
				vertical-align: middle;
				border-radius: 15px;
			}
			.review-thanks-img img {
				width: 100%;
				height: auto;
				max-width: 200px;
			}
			.review-thanks-msg {
				padding: 5px 0 0 10px;
				display: inline-block;
				text-align: left;
			}
			.review-thanks-box {
				padding: 10px 0 10px 0;
				position: relative;
				text-align: center;
				display: none;
			}
			.upgrade-box-default {
			}
			.review-thanks-btn {
				border: 0;
				background: transparent;
				position: absolute;
				right: -30px;
				top: 5px;
			}
			.review-thanks-img {
				display: inline-block;
				vertical-align: top;
				width: 200px;
			}
			.thanks-msg-title {
				font-weight: bold;
				font-size: 18px;
			}
			.thanks-msg-desc {
				padding: 24px 0;
			}
			.thanks-msg-footer {
				font-weight: bold;
			}
		</style>
		<div class="notice notice-info premio-notice <?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-box <?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-box">
			<div class="upgrade-box-default" id="default-upgrade-box-<?php echo esc_attr( $this->plugin_slug ); ?>">
				<p>
					<strong>Upgrade to MyStickyElements Pro</strong> ‍🚀 for unlimited channels, custom fields, syncing leads to Email/MailChimp/MailPoet with more triggers & targeting rules
					<span class="mystickyelement-tab-integration-action">
						<a class="upgradenow-box-btn" data-days="-1" href="<?php echo esc_url( admin_url( 'admin.php?page=my-sticky-elements-upgrade' ) ); ?>" target="_blank" class="btn">Upgrade Now</a>
					</span>
					<a href="#" class="dismiss-btn <?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-dismiss-btn"><span class="dashicons dashicons-no-alt"></span></a>
				</p>
				<div class="clear clearfix"></div>
			</div>
		</div>
		<div class="<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-popup">
			<div class="<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-popup-content">
				<button class="<?php echo esc_attr( $this->plugin_slug ); ?>-close-upgrade-box-popup"><span class="dashicons dashicons-no-alt"></span></button>
				<div class="<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-title">Would you like us to remind you about this later?</div>
				<div class="<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-options">
					<a href="#" data-days="7">Remind me in 7 days</a>
					<a href="#" data-days="30">Remind me in 30 days</a>
					<a href="#" data-days="-1" class="dismiss">Don't remind me about this</a>
				</div>
			</div>
		</div>
		<script>
			jQuery(document).ready(function(){
				jQuery("body").addClass("has-premio-box");

				jQuery(document).on("click",".upgradenow-box-btn",function(){
					jQuery(".notice.notice-info.premio-notice").hide();

					var dataDays = jQuery(this).attr("data-days");

					jQuery(".<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-popup").remove();
					jQuery(".<?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-box").remove();
					jQuery("body").removeClass("has-premio-box");

					jQuery.ajax({
						url: <?php echo wp_json_encode( esc_url_raw( admin_url( 'admin-ajax.php' ) ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>,
						data: "action=<?php echo esc_attr( $this->plugin_slug ); ?>_upgrade_box&days="+dataDays+"&nonce=<?php echo esc_attr( wp_create_nonce( $this->plugin_slug . '_upgrade_box' ) ); ?>",
						type: "post",
						success: function() {
							jQuery(".<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-popup").remove();
							jQuery(".<?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-box").remove();
						}
					});
				});
				jQuery(document).on("click", ".<?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-dismiss-btn, .<?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-box-future-btn", function(){
					jQuery(".<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-popup").show();
				});
				jQuery(document).on("click", ".<?php echo esc_attr( $this->plugin_slug ); ?>-close-upgrade-box-popup", function(){
					jQuery(".<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-popup").hide();
				});

				jQuery(document).on("click", ".<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-options a", function(){
					var dataDays = jQuery(this).attr("data-days");
					jQuery(".<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-popup").remove();
					jQuery(".<?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-box").remove();
					jQuery("body").removeClass("has-premio-box");
					jQuery.ajax({
						url: <?php echo wp_json_encode( esc_url_raw( admin_url( 'admin-ajax.php' ) ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>,
						data: "action=<?php echo esc_attr( $this->plugin_slug ); ?>_upgrade_box&days="+dataDays+"&nonce=<?php echo esc_attr( wp_create_nonce( $this->plugin_slug . '_upgrade_box' ) ); ?>",
						type: "post",
						success: function() {
							jQuery(".<?php echo esc_attr( $this->plugin_slug ); ?>-upgrade-box-popup").remove();
							jQuery(".<?php echo esc_attr( $this->plugin_slug ); ?>-premio-upgrade-box").remove();
						}
					});
				});
			});
		</script>
		<?php
		defined( 'ABSPATH' ) || exit;
	}
}
$sticky_elements_upgrade_box = new Sticky_Elements_Upgrade_Box();
