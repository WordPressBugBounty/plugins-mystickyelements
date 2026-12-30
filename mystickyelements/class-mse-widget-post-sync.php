<?php
/**
 * MSE Widget Post Sync
 *
 * The prmmse_widget posts behind MSE_Widget_Storage, and the one-time copy of
 * the widgets that older versions saved in options.
 *
 * @author  : Premio <contact@premio.io>
 * @license : GPL2
 * @package MyStickyElements
 */

if ( false === defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'MSE_Widget_Post_Sync' ) ) {
	/**
	 * Migrate legacy widget options and maintain widget posts.
	 */
	class MSE_Widget_Post_Sync {

		/* Stored in FLAG once the options have been copied. Do not bump: a second copy would undo later changes. */
		const VERSION = '2';

		const FLAG = 'prmmse_widget_sync_version';

		const RETRY_TRANSIENT = 'prmmse_widget_sync_retry';

		/* Post meta keys. Settings use META_PREFIX + section name */
		const META_PREFIX = '_prmmse_';

		const META_ID = '_prmmse_widget_id';

		const META_NAME = '_prmmse_widget_name';

		/* Set on widget 0 when it has settings but is not in the widget list */
		const META_UNLISTED = '_prmmse_unlisted';

		/* Set once a post holds data that must not be copied over again */
		const META_LIVE = '_prmmse_live';

		/**
		 * Widget post data for the current request.
		 *
		 * @var array|null
		 */
		private static $index = null;


		/**
		 * Register widget post and migration hooks.
		 */
		public static function init() {
			add_action( 'init', array( __CLASS__, 'register_post_type' ), 5 );
			add_action( 'init', array( __CLASS__, 'maybe_migrate' ), 20 );
		}//end init()


		/**
		 * Register the private widget post type.
		 */
		public static function register_post_type() {
			$capabilities = array_fill_keys(
				array(
					'edit_post',
					'read_post',
					'delete_post',
					'edit_posts',
					'edit_others_posts',
					'publish_posts',
					'read_private_posts',
					'delete_posts',
					'create_posts',
				),
				'manage_options'
			);

			register_post_type(
				MSE_Widget_Storage::POST_TYPE,
				array(
					'label'               => 'My Sticky Elements Widgets',
					'public'              => false,
					'publicly_queryable'  => false,
					'exclude_from_search' => true,
					'show_ui'             => false,
					'show_in_rest'        => false,
					'rewrite'             => false,
					'query_var'           => false,
					// Settings hold secret keys and email addresses.
					'can_export'          => false,
					'supports'            => array( 'title' ),
					'capabilities'        => $capabilities,
					'map_meta_cap'        => false,
				)
			);
		}//end register_post_type()


		/**
		 * Copy existing widgets once, after install or update
		 */
		public static function maybe_migrate() {
			if ( self::is_migrated() || get_transient( self::RETRY_TRANSIENT ) ) {
				return;
			}

			if ( ! self::migrate( 0 ) ) {
				set_transient( self::RETRY_TRANSIENT, 1, 5 * MINUTE_IN_SECONDS );
			}
		}//end maybe_migrate()


		/**
		 * Check the completed migration version.
		 */
		public static function is_migrated() {
			return get_option( self::FLAG ) === self::VERSION;
		}//end is_migrated()


		/**
		 * Called before every write, so that the copy can never overwrite a newer change
		 */
		public static function ensure_migrated() {
			return self::is_migrated() || self::migrate( 5 );
		}//end ensure_migrated()


		/**
		 * Copy widget options while holding the migration lock.
		 *
		 * @param int $lock_wait Maximum wait in seconds.
		 */
		private static function migrate( $lock_wait ) {
			if ( ! self::sync_all( $lock_wait ) ) {
				return false;
			}

			update_option( self::FLAG, self::VERSION );
			self::$index = null;

			return true;
		}//end migrate()


		/**
		 * Check whether posts already contain authoritative widget data.
		 */
		private static function has_live_posts() {
			global $wpdb;

			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Migration must see live metadata across all post statuses, independent of query filters.
			return (bool) $wpdb->get_var(
				$wpdb->prepare(
					"SELECT p.ID FROM {$wpdb->posts} p
                    INNER JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = %s
                    WHERE p.post_type = %s LIMIT 1",
					self::META_LIVE,
					MSE_Widget_Storage::POST_TYPE
				)
			);
		}//end has_live_posts()


		/**
		 * Read names in widget order.
		 *
		 * @return array Widget number => name
		 */
		public static function read_widgets() {
			$widgets = array();
			foreach ( self::index() as $widget_id => $post ) {
				if ( ! metadata_exists( 'post', $post['id'], self::META_UNLISTED ) ) {
					$widgets[ $widget_id ] = get_post_meta( $post['id'], self::META_NAME, true );
				}
			}

			return $widgets;
		}//end read_widgets()


		/**
		 * Read visibility flags by widget number.
		 *
		 * @return array Widget number => ['status' => 0|1]
		 */
		public static function read_statuses() {
			$statuses = array();
			foreach ( self::index() as $widget_id => $post ) {
				$statuses[ $widget_id ] = array( 'status' => 'draft' === $post['status'] ? 0 : 1 );
			}

			return $statuses;
		}//end read_statuses()


		/**
		 * Read a settings section from the widget post.
		 *
		 * @param string     $section Settings section key.
		 * @param int|string $widget_id Widget number or suffix.
		 * @param bool       $found Set to true when the value comes from a post.
		 */
		public static function read_section( $section, $widget_id, &$found ) {
			$index     = self::index();
			$widget_id = self::normalize_id( $widget_id );
			$key       = self::META_PREFIX . $section;

			if ( ! isset( $index[ $widget_id ] ) || ! metadata_exists( 'post', $index[ $widget_id ]['id'], $key ) ) {
				return null;
			}

			$found = true;

			return get_post_meta( $index[ $widget_id ]['id'], $key, true );
		}//end read_section()


		/**
		 * Save the ordered widget list.
		 *
		 * @param array $widgets Ordered widget names.
		 */
		public static function write_widgets( $widgets ) {
			$success = true;
			$order   = 0;
			$listed  = array();

			foreach ( $widgets as $widget_id => $name ) {
				$widget_id = self::normalize_id( $widget_id );
				if ( self::write_name( $widget_id, $name, $order++ ) ) {
					$listed[ $widget_id ] = true;
				} else {
					$success = false;
				}
			}

			foreach ( self::index() as $widget_id => $post ) {
				if ( ! isset( $listed[ $widget_id ] ) && $success ) {
					update_post_meta( $post['id'], self::META_UNLISTED, '1' );
				}
			}

			return $success;
		}//end write_widgets()


		/**
		 * Name a widget and put it in the list
		 *
		 * @param int|string $widget_id Widget number or suffix.
		 * @param string     $name Widget name.
		 * @param int|null   $order Position in the list, null to keep the current one.
		 */
		public static function write_name( $widget_id, $name, $order = null ) {
			$post_id = self::require_post( $widget_id );
			if ( ! $post_id ) {
				return false;
			}

			$post   = get_post( $post_id );
			$update = array( 'ID' => $post_id );
			if ( $post->post_title !== (string) $name ) {
				$update['post_title'] = (string) $name;
			}

			if ( null !== $order && (int) $post->menu_order !== $order ) {
				$update['menu_order'] = $order;
			}

			if ( count( $update ) > 1 ) {
				wp_update_post( wp_slash( $update ) );
			}

			// The title is filtered by WordPress, so the exact name is kept in meta.
			update_post_meta( $post_id, self::META_NAME, wp_slash( $name ) );
			delete_post_meta( $post_id, self::META_UNLISTED );
			self::$index = null;

			return true;
		}//end write_name()


		/**
		 * Store the widget visibility flag.
		 *
		 * @param int|string $widget_id Widget number or suffix.
		 * @param int|string $status Visibility flag.
		 */
		public static function write_status( $widget_id, $status ) {
			$post_id = self::require_post( $widget_id );
			if ( ! $post_id ) {
				return false;
			}

			$result      = wp_update_post(
				array(
					'ID'          => $post_id,
					'post_status' => '0' === (string) $status ? 'draft' : 'publish',
				)
			);
			self::$index = null;

			return (bool) $result;
		}//end write_status()


		/**
		 * Save one widget settings section.
		 *
		 * @param string     $section Settings section key.
		 * @param int|string $widget_id Widget number or suffix.
		 * @param mixed      $value Value to process.
		 */
		public static function write_section( $section, $widget_id, $value ) {
			$post_id = self::require_post( $widget_id );
			if ( ! $post_id ) {
				return false;
			}

			// Post meta functions strip slashes, which would damage CSS and shortcodes.
			update_post_meta( $post_id, self::META_PREFIX . $section, wp_slash( $value ) );

			return true;
		}//end write_section()


		/**
		 * Remove the widget post.
		 *
		 * @param int|string $widget_id Widget number or suffix.
		 */
		public static function delete_widget( $widget_id ) {
			$widget_id = self::normalize_id( $widget_id );
			$posts     = self::find_posts();

			foreach ( isset( $posts[ $widget_id ] ) ? $posts[ $widget_id ] : array() as $post_id ) {
				wp_delete_post( $post_id, true );
			}

			self::$index = null;
		}//end delete_widget()


		/**
		 * Find or create the backing widget post.
		 *
		 * @param int|string $widget_id Widget number or suffix.
		 * @return int Post of the widget, created unlisted if there is none. 0 on failure.
		 */
		private static function require_post( $widget_id ) {
			$widget_id = self::normalize_id( $widget_id );
			$index     = self::index();

			if ( isset( $index[ $widget_id ] ) ) {
				$post_id = $index[ $widget_id ]['id'];
			} else {
				if ( ! post_type_exists( MSE_Widget_Storage::POST_TYPE ) ) {
					self::register_post_type();
				}

				$last        = end( $index );
				$post_id     = wp_insert_post(
					array(
						'post_type'   => MSE_Widget_Storage::POST_TYPE,
						'post_status' => 'publish',
						'menu_order'  => $last ? $last['order'] + 1 : 0,
						'meta_input'  => array(
							self::META_ID       => (string) $widget_id,
							self::META_UNLISTED => '1',
							self::META_LIVE     => '1',
						),
					)
				);
				self::$index = null;
			}//end if

			if ( ! $post_id ) {
				return 0;
			}

			update_post_meta( $post_id, self::META_LIVE, '1' );

			return (int) $post_id;
		}//end require_post()


		/**
		 * Convert the widget suffix to its numeric identifier.
		 *
		 * @param int|string $widget_id Widget number or suffix.
		 */
		private static function normalize_id( $widget_id ) {
			$widget_id = ltrim( (string) $widget_id, '-' );

			return '' === $widget_id ? '0' : $widget_id;
		}//end normalize_id()


		/**
		 * Build the widget index for this request.
		 *
		 * @return array Widget number => post id, status and order, in list order
		 */
		private static function index() {
			if ( null === self::$index ) {
				$index = array();
				$ids   = array();
				foreach ( self::query_posts() as $row ) {
					if ( ! isset( $index[ $row->meta_value ] ) ) {
						$index[ $row->meta_value ] = array(
							'id'     => (int) $row->ID,
							'status' => $row->post_status,
							'order'  => (int) $row->menu_order,
						);
						$ids[]                     = (int) $row->ID;
					}
				}

				update_meta_cache( 'post', $ids );
				self::$index = $index;
			}

			return self::$index;
		}//end index()


		/**
		 * The one-time copy: make the posts match the options
		 *
		 * @param int $lock_wait Seconds to wait for another sync to finish.
		 *
		 * @return bool False if anything could not be copied
		 */
		public static function sync_all( $lock_wait = 5 ) {
			global $wpdb;

			// Two requests syncing together would create duplicate posts.
			$lock = 'prmmse_sync_' . md5( DB_NAME . $wpdb->prefix );
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- MySQL advisory locks are connection-specific and cannot be cached.
			if ( '0' === $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, %d)', $lock, $lock_wait ) ) ) {
				return false;
			}

			// Checked inside the lock. Live posts are newer than the options, even if the flag was lost.
			if ( self::has_live_posts() ) {
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- MySQL advisory locks are connection-specific and cannot be cached.
				$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );

				return true;
			}

			if ( ! post_type_exists( MSE_Widget_Storage::POST_TYPE ) ) {
				self::register_post_type();
			}

			$widgets  = self::widgets_to_copy();
			$existing = self::find_posts();
			$success  = true;
			$order    = 0;

			foreach ( $widgets as $widget_id => $name ) {
				$post_ids = isset( $existing[ $widget_id ] ) ? $existing[ $widget_id ] : array();
				$post_id  = (int) array_shift( $post_ids );
				if ( ! self::sync_widget( $post_id, $widget_id, $name, $order++ ) ) {
					$success = false;
				}

				$existing[ $widget_id ] = $post_ids;
			}

			// Whatever is left belongs to a deleted widget or is a duplicate.
			foreach ( $existing as $post_ids ) {
				foreach ( $post_ids as $post_id ) {
					wp_delete_post( $post_id, true );
				}
			}

			// Marked before the lock is released, so a waiting request does not copy again.
			if ( $success ) {
				foreach ( self::query_posts() as $row ) {
					update_post_meta( $row->ID, self::META_LIVE, '1' );
				}
			}

			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- MySQL advisory locks are connection-specific and cannot be cached.
			$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );

			self::$index = null;

			return $success;
		}//end sync_all()


		/**
		 * Collect the legacy widget names.
		 *
		 * @return array Widget number => widget name
		 */
		private static function widgets_to_copy() {
			$widgets = get_option( MSE_Widget_Storage::WIDGETS_OPTION );
			if ( ! empty( $widgets ) && is_array( $widgets ) ) {
				return $widgets;
			}

			// With an empty list the front end still shows widget 0.
			foreach ( array_keys( MSE_Widget_Storage::SECTIONS ) as $section ) {
				if ( null !== MSE_Widget_Storage::get_from_option( $section, 0, null ) ) {
					return array( 0 => 'default' );
				}
			}

			return array();
		}//end widgets_to_copy()


		/**
		 * Group existing widget posts by widget number.
		 *
		 * @return array Widget number => post IDs, oldest first
		 */
		private static function find_posts() {
			$posts = array();
			foreach ( self::query_posts() as $row ) {
				$posts[ (string) $row->meta_value ][] = (int) $row->ID;
			}

			return $posts;
		}//end find_posts()


		/**
		 * Queried directly so that other plugins cannot filter the result
		 */
		private static function query_posts() {
			global $wpdb;

			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Read every widget including unlisted posts in migration order. The request index handles reuse.
			return $wpdb->get_results(
				$wpdb->prepare(
					"SELECT p.ID, p.post_status, p.menu_order, m.meta_value FROM {$wpdb->posts} p
                    LEFT JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = %s
                    WHERE p.post_type = %s ORDER BY p.menu_order ASC, p.ID ASC",
					self::META_ID,
					MSE_Widget_Storage::POST_TYPE
				)
			);
		}//end query_posts()


		/**
		 * Copy one legacy widget to its post.
		 *
		 * @param int        $post_id Widget post ID.
		 * @param int|string $widget_id Widget number or suffix.
		 * @param string     $name Widget name.
		 * @param int|null   $order Widget position.
		 */
		private static function sync_widget( $post_id, $widget_id, $name, $order ) {
			$statuses = get_option( MSE_Widget_Storage::STATUS_OPTION );
			$disabled = isset( $statuses[ $widget_id ]['status'] ) && '0' === (string) $statuses[ $widget_id ]['status'];
			$status   = $disabled ? 'draft' : 'publish';
			$title    = (string) $name;

			$post = $post_id ? get_post( $post_id ) : null;
			if ( ! $post ) {
				$post_id = wp_insert_post(
					wp_slash(
						array(
							'post_type'   => MSE_Widget_Storage::POST_TYPE,
							'post_title'  => $title,
							'post_status' => $status,
							'menu_order'  => $order,
							'meta_input'  => array( self::META_ID => (string) $widget_id ),
						)
					),
					true
				);
			} elseif ( $post->post_title !== $title || $post->post_status !== $status || (int) $post->menu_order !== $order ) {
				$post_id = wp_update_post(
					wp_slash(
						array(
							'ID'          => $post_id,
							'post_title'  => $title,
							'post_status' => $status,
							'menu_order'  => $order,
						)
					),
					true
				);
			}//end if

			if ( is_wp_error( $post_id ) || ! $post_id ) {
				return false;
			}

			// The title is filtered by WordPress, so the exact name is kept in meta.
			update_post_meta( $post_id, self::META_NAME, wp_slash( $name ) );

			$widgets = get_option( MSE_Widget_Storage::WIDGETS_OPTION );
			if ( empty( $widgets ) ) {
				update_post_meta( $post_id, self::META_UNLISTED, '1' );
			} else {
				delete_post_meta( $post_id, self::META_UNLISTED );
			}

			foreach ( array_keys( MSE_Widget_Storage::SECTIONS ) as $section ) {
				$value = MSE_Widget_Storage::get_from_option( $section, $widget_id, null );
				if ( null === $value ) {
					delete_post_meta( $post_id, self::META_PREFIX . $section );
				} else {
					// Post meta functions strip slashes, which would damage CSS and shortcodes.
					update_post_meta( $post_id, self::META_PREFIX . $section, wp_slash( $value ) );
				}
			}

			return true;
		}//end sync_widget()
	}//end class

}//end if
