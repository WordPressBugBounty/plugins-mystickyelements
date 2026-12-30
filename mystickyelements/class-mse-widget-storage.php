<?php
/**
 * MSE Widget Storage
 *
 * The single place where widget data is read and written. The rest of the plugin
 * must not access the widget options or posts directly.
 *
 * Each widget is one post. The options used by older versions are copied
 * into posts once, by MSE_Widget_Post_Sync, and are never written again. They
 * are left in place so that going back to an older version still works.
 * Until that copy has succeeded, reads come from the options and writes fail.
 *
 * @author  : Premio <contact@premio.io>
 * @license : GPL2
 * @package MyStickyElements
 */

if ( false === defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'MSE_Widget_Storage' ) ) {
	/**
	 * Provide access to settings during and after widget migration.
	 */
	class MSE_Widget_Storage {

		/* Post type holding the widgets */
		const POST_TYPE = 'prmmse_widget';

		/* Widget number => widget name */
		const WIDGETS_OPTION = 'mystickyelements-widgets';

		/* Visibility flags indexed by widget number. */
		const STATUS_OPTION = 'stickyelements_widgets';

		/* Settings section => option name of widget 0 before the move to posts */
		const SECTIONS = array(
			'contact_field'        => 'mystickyelements-contact-field',
			'contact_form'         => 'mystickyelements-contact-form',
			'social_channels'      => 'mystickyelements-social-channels',
			'social_channels_tabs' => 'mystickyelements-social-channels-tabs',
			'general_settings'     => 'mystickyelements-general-settings',
		);


		/**
		 * Widget list
		 *
		 * @return array|false Widget number => widget name
		 */
		public static function get_widgets() {
			if ( ! MSE_Widget_Post_Sync::is_migrated() ) {
				return get_option( self::WIDGETS_OPTION );
			}

			return MSE_Widget_Post_Sync::read_widgets();
		}//end get_widgets()


		/**
		 * Replace the widget list. A widget left out keeps its settings but is no longer listed.
		 *
		 * @param array $widgets Widget number => widget name, in display order.
		 */
		public static function save_widgets( $widgets ) {
			if ( ! is_array( $widgets ) || ! MSE_Widget_Post_Sync::ensure_migrated() ) {
				return false;
			}

			return MSE_Widget_Post_Sync::write_widgets( $widgets );
		}//end save_widgets()


		/**
		 * Read widget visibility flags.
		 */
		public static function get_statuses() {
			if ( ! MSE_Widget_Post_Sync::is_migrated() ) {
				return get_option( self::STATUS_OPTION );
			}

			return MSE_Widget_Post_Sync::read_statuses();
		}//end get_statuses()


		/**
		 * Read one settings section of a widget
		 *
		 * @param string     $section   Key of self::SECTIONS.
		 * @param int|string $widget_id Widget number (2) or suffix ('-2'). 0 or '' is the first widget.
		 * @param mixed      $fallback   Returned when nothing is saved.
		 */
		public static function get( $section, $widget_id = '', $fallback = false ) {
			if ( ! MSE_Widget_Post_Sync::is_migrated() ) {
				return self::get_from_option( $section, $widget_id, $fallback );
			}

			$found = false;
			$value = MSE_Widget_Post_Sync::read_section( $section, $widget_id, $found );

			return $found ? $value : $fallback;
		}//end get()


		/**
		 * Read a settings section from the options. Only for the copy into posts.
		 *
		 * @param string     $section Settings section key.
		 * @param int|string $widget_id Widget number or suffix.
		 * @param mixed      $fallback Fallback for missing settings.
		 */
		public static function get_from_option( $section, $widget_id = '', $fallback = false ) {
			return get_option( self::option_name( $section, $widget_id ), $fallback );
		}//end get_from_option()


		/**
		 * Save a widget settings section.
		 *
		 * @param string     $section Settings section key.
		 * @param int|string $widget_id Widget number or suffix.
		 * @param mixed      $value Value to process.
		 */
		public static function save( $section, $widget_id, $value ) {
			if ( ! isset( self::SECTIONS[ $section ] ) || ! MSE_Widget_Post_Sync::ensure_migrated() ) {
				return false;
			}

			return MSE_Widget_Post_Sync::write_section( $section, $widget_id, $value );
		}//end save()


		/**
		 * Update the name of a widget.
		 *
		 * @param int|string $widget_id Widget number or suffix.
		 * @param string     $name Widget name.
		 */
		public static function rename( $widget_id, $name ) {
			return MSE_Widget_Post_Sync::ensure_migrated() && MSE_Widget_Post_Sync::write_name( $widget_id, $name );
		}//end rename()


		/**
		 * Change widget visibility.
		 *
		 * @param int|string $widget_id Widget number or suffix.
		 * @param int|string $status Visibility flag.
		 */
		public static function set_status( $widget_id, $status ) {
			return MSE_Widget_Post_Sync::ensure_migrated() && MSE_Widget_Post_Sync::write_status( $widget_id, $status );
		}//end set_status()


		/**
		 * Delete a widget: its settings, its entry in the widget list and its status
		 *
		 * @param int|string $widget_id Widget number.
		 */
		public static function delete( $widget_id ) {
			if ( MSE_Widget_Post_Sync::ensure_migrated() ) {
				MSE_Widget_Post_Sync::delete_widget( $widget_id );
			}
		}//end delete()


		/**
		 * Build the legacy option key for a widget section.
		 *
		 * @param string     $section Settings section key.
		 * @param int|string $widget_id Widget number or suffix.
		 */
		private static function option_name( $section, $widget_id ) {
			$widget_id = ltrim( (string) $widget_id, '-' );
			if ( '' === $widget_id || '0' === $widget_id ) {
				return self::SECTIONS[ $section ];
			}

			return self::SECTIONS[ $section ] . '-' . $widget_id;
		}//end option_name()
	}//end class

}//end if
