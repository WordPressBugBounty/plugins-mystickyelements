<?php
/**
 * Legacy settings screen.
 *
 * @package MyStickyElements
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register and render the original sticky element settings.
 */
class MSE_Legacy_Settings {

	/**
	 * Legacy settings.
	 *
	 * @var array
	 */
	private $options;
	/**
	 * Legacy settings for element 0.
	 *
	 * @var array
	 */
	private $options0;
	/**
	 * Legacy settings for element 1.
	 *
	 * @var array
	 */
	private $options1;
	/**
	 * Legacy settings for element 2.
	 *
	 * @var array
	 */
	private $options2;
	/**
	 * Legacy settings for element 3.
	 *
	 * @var array
	 */
	private $options3;
	/**
	 * Legacy settings for element 4.
	 *
	 * @var array
	 */
	private $options4;
	/**
	 * Legacy settings for element 5.
	 *
	 * @var array
	 */
	private $options5;
	/**
	 * Legacy settings for element 6.
	 *
	 * @var array
	 */
	private $options6;
	/**
	 * Legacy settings for element 7.
	 *
	 * @var array
	 */
	private $options7;
	/**
	 * Legacy settings for element 8.
	 *
	 * @var array
	 */
	private $options8;
	/**
	 * Legacy settings for element 9.
	 *
	 * @var array
	 */
	private $options9;
	/**
	 * Register WordPress hooks.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_plugin_page' ) );
		add_action( 'admin_init', array( $this, 'page_init' ) );
		add_action( 'admin_init', array( $this, 'mystickysideelement_load_transl' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'mw_enqueue_color_picker' ) );
	}

	/**
	 * Load plugin translations.
	 */
	public function mystickysideelement_load_transl() {
		load_plugin_textdomain( 'mystickyelements', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
	}

	/**
	 * Register the legacy settings screen.
	 */
	public function add_plugin_page() {
		add_options_page(
			'Settings Admin',
			'myStickyelements',
			'manage_options',
			'my-sticky-elements-settings',
			array( $this, 'create_admin_page' )
		);
	}

	/**
	 * Render the legacy settings tabs.
	 */
	public function create_admin_page() {

		// Set class property
		// $all_options = array (.
		$this->options  = get_option( 'mysticky_elements_options' );
		$this->options0 = get_option( 'mysticky_elements_options0' );
		$this->options1 = get_option( 'mysticky_elements_options1' );
		$this->options2 = get_option( 'mysticky_elements_options2' );
		$this->options3 = get_option( 'mysticky_elements_options3' );
		$this->options4 = get_option( 'mysticky_elements_options4' );
		$this->options5 = get_option( 'mysticky_elements_options5' );
		$this->options6 = get_option( 'mysticky_elements_options6' );
		$this->options7 = get_option( 'mysticky_elements_options7' );
		$this->options8 = get_option( 'mysticky_elements_options8' );
		$this->options9 = get_option( 'mysticky_elements_options9' );
		?>
		<div class="wrap">
			
			<h2><?php esc_html_e( 'myStickylements Settings', 'mystickyelements' ); ?></h2>

			<?php $active_tab = filter_has_var( INPUT_GET, 'tab' ) ? sanitize_key( (string) filter_input( INPUT_GET, 'tab' ) ) : 'general'; ?>

			<h2 class="nav-tab-wrapper">
				<a href="?page=my-sticky-elements-settings&tab=general" class="nav-tab <?php echo esc_attr( 'general' === $active_tab ? 'nav-tab-active' : '' ); ?>">General Settings</a>
				<a href="?page=my-sticky-elements-settings&tab=element_1" class="nav-tab <?php echo esc_attr( 'element_1' === $active_tab ? 'nav-tab-active' : '' ); ?>">E1</a>
				<a href="?page=my-sticky-elements-settings&tab=element_2" class="nav-tab <?php echo esc_attr( 'element_2' === $active_tab ? 'nav-tab-active' : '' ); ?>">E2</a>
				<a href="?page=my-sticky-elements-settings&tab=element_3" class="nav-tab <?php echo esc_attr( 'element_3' === $active_tab ? 'nav-tab-active' : '' ); ?>">E3</a>
				<a href="?page=my-sticky-elements-settings&tab=element_4" class="nav-tab <?php echo esc_attr( 'element_4' === $active_tab ? 'nav-tab-active' : '' ); ?>">E4</a>
				<a href="?page=my-sticky-elements-settings&tab=element_5" class="nav-tab <?php echo esc_attr( 'element_5' === $active_tab ? 'nav-tab-active' : '' ); ?>">E5</a>
				<a href="?page=my-sticky-elements-settings&tab=element_6" class="nav-tab <?php echo esc_attr( 'element_6' === $active_tab ? 'nav-tab-active' : '' ); ?>">E6</a>
				<a href="?page=my-sticky-elements-settings&tab=element_7" class="nav-tab <?php echo esc_attr( 'element_7' === $active_tab ? 'nav-tab-active' : '' ); ?>">E7</a>
				<a href="?page=my-sticky-elements-settings&tab=element_8" class="nav-tab <?php echo esc_attr( 'element_8' === $active_tab ? 'nav-tab-active' : '' ); ?>">E8</a>
				<a href="?page=my-sticky-elements-settings&tab=element_9" class="nav-tab <?php echo esc_attr( 'element_9' === $active_tab ? 'nav-tab-active' : '' ); ?>">E9</a>
				<a href="?page=my-sticky-elements-settings&tab=element_10" class="nav-tab <?php echo esc_attr( 'element_10' === $active_tab ? 'nav-tab-active' : '' ); ?>">E10</a>
			</h2>
			<form method="post" action="options.php">
			<?php
			if ( 'general' === $active_tab ) {
				settings_fields( 'mysticky_elements_option_group' );
				do_settings_sections( 'my-sticky-elements-settings' );
			} elseif ( 'element_1' === $active_tab ) {
				settings_fields( 'mysticky_elements_option_group9' );
				do_settings_sections( 'my-sticky-elements-settings9' );
			} elseif ( 'element_2' === $active_tab ) {
				settings_fields( 'mysticky_elements_option_group8' );
				do_settings_sections( 'my-sticky-elements-settings8' );
			} elseif ( 'element_3' === $active_tab ) {
				settings_fields( 'mysticky_elements_option_group7' );
				do_settings_sections( 'my-sticky-elements-settings7' );
			} elseif ( 'element_4' === $active_tab ) {
				settings_fields( 'mysticky_elements_option_group6' );
				do_settings_sections( 'my-sticky-elements-settings6' );
			} elseif ( 'element_5' === $active_tab ) {
				settings_fields( 'mysticky_elements_option_group5' );
				do_settings_sections( 'my-sticky-elements-settings5' );
			} elseif ( 'element_6' === $active_tab ) {
				settings_fields( 'mysticky_elements_option_group4' );
				do_settings_sections( 'my-sticky-elements-settings4' );
			} elseif ( 'element_7' === $active_tab ) {
				settings_fields( 'mysticky_elements_option_group3' );
				do_settings_sections( 'my-sticky-elements-settings3' );
			} elseif ( 'element_8' === $active_tab ) {
				settings_fields( 'mysticky_elements_option_group2' );
				do_settings_sections( 'my-sticky-elements-settings2' );
			} elseif ( 'element_9' === $active_tab ) {
				settings_fields( 'mysticky_elements_option_group1' );
				do_settings_sections( 'my-sticky-elements-settings1' );
			} elseif ( 'element_10' === $active_tab ) {
				settings_fields( 'mysticky_elements_option_group0' );
				do_settings_sections( 'my-sticky-elements-settings0' );
			}

				// This prints out all hidden setting fields
				// settings_fields( 'mysticky_elements_option_group' );
				// do_settings_sections( 'my-sticky-elements-settings' );.
				submit_button();
			?>
			</form>
		</div>
		<?php
	}

	/**
	 * Register and add settings
	 */
	public function page_init() {
		global $id, $title, $callback, $page;
		register_setting(
			'mysticky_elements_option_group', // Option group.
			'mysticky_elements_options', // Option name.
			array( $this, 'sanitize' ) // Sanitize.
		);
		register_setting(
			'mysticky_elements_option_group9',
			'mysticky_elements_options9',
			array( $this, 'sanitize' )
		);

		register_setting(
			'mysticky_elements_option_group8',
			'mysticky_elements_options8',
			array( $this, 'sanitize' )
		);
		register_setting(
			'mysticky_elements_option_group7',
			'mysticky_elements_options7',
			array( $this, 'sanitize' )
		);
		register_setting(
			'mysticky_elements_option_group6',
			'mysticky_elements_options6',
			array( $this, 'sanitize' )
		);
		register_setting(
			'mysticky_elements_option_group5',
			'mysticky_elements_options5',
			array( $this, 'sanitize' )
		);
		register_setting(
			'mysticky_elements_option_group4',
			'mysticky_elements_options4',
			array( $this, 'sanitize' )
		);
		register_setting(
			'mysticky_elements_option_group3',
			'mysticky_elements_options3',
			array( $this, 'sanitize' )
		);
		register_setting(
			'mysticky_elements_option_group2',
			'mysticky_elements_options2',
			array( $this, 'sanitize' )
		);
		register_setting(
			'mysticky_elements_option_group1',
			'mysticky_elements_options1',
			array( $this, 'sanitize' )
		);
		register_setting(
			'mysticky_elements_option_group0',
			'mysticky_elements_options0',
			array( $this, 'sanitize' )
		);

		add_settings_field( $id, $title, $callback, $page, $section = 'default', $args = array() );

		// ** General Settings **//
		add_settings_section(
			'setting_section_id', // ID.
			esc_html__( 'myStickyElements Options', 'mystickyelements' ), // Title.
			array( $this, 'print_section_info' ), // Callback.
			'my-sticky-elements-settings' // Page.
		);

		add_settings_field(
			'myfixed_disable_small_screen',
			esc_html__( 'Disable at Small Screen Sizes', 'mystickyelements' ),
			array( $this, 'myfixed_disable_small_screen_callback' ),
			'my-sticky-elements-settings',
			'setting_section_id'
		);

		add_settings_field(
			'myfixed_click',
			esc_html__( 'Change on Event', 'mystickyelements' ),
			array( $this, 'myfixed_click_callback' ),
			'my-sticky-elements-settings',
			'setting_section_id'
		);

		add_settings_field(
			'myfixed_cssstyle',
			esc_html__( 'CSS style', 'mystickyelements' ),
			array( $this, 'myfixed_cssstyle_callback' ),
			'my-sticky-elements-settings',
			'setting_section_id'
		);

		// ** First element 9  **//

		add_settings_section(
			'setting_section_id', // ID.
			esc_html__( 'myStickyElements Options', 'mystickyelements' ), // Title.
			array( $this, 'print_section_info9' ), // Callback.
			'my-sticky-elements-settings9' // Page.
		);
		add_settings_field(
			'myfixed_element_enable',
			esc_html__( 'Enable Element', 'mystickyelements' ),
			array( $this, 'myfixed_element9_enable_callback' ),
			'my-sticky-elements-settings9',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_side_position',
			esc_html__( 'Horizontal Position', 'mystickyelements' ),
			array( $this, 'myfixed_element9_side_position_callback' ),
			'my-sticky-elements-settings9',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_top_position',
			esc_html__( 'Vertical Position', 'mystickyelements' ),
			array( $this, 'myfixed_element9_top_position_callback' ),
			'my-sticky-elements-settings9',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_color',
			esc_html__( 'Icon bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element9_icon_bg_color_callback' ),
			'my-sticky-elements-settings9',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_img',
			esc_html__( 'Icon bg Image', 'mystickyelements' ),
			array( $this, 'myfixed_element9_icon_bg_img_callback' ),
			'my-sticky-elements-settings9',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_bg_color',
			esc_html__( 'Content bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element9_content_bg_color_callback' ),
			'my-sticky-elements-settings9',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_txt_color',
			esc_html__( 'Content Text Color', 'mystickyelements' ),
			array( $this, 'myfixed_element9_content_txt_color_callback' ),
			'my-sticky-elements-settings9',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_width',
			esc_html__( 'Content Width', 'mystickyelements' ),
			array( $this, 'myfixed_element9_content_width_callback' ),
			'my-sticky-elements-settings9',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_padding',
			esc_html__( 'Content Padding', 'mystickyelements' ),
			array( $this, 'myfixed_element9_content_padding_callback' ),
			'my-sticky-elements-settings9',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content',
			esc_html__( 'Content', 'mystickyelements' ),
			array( $this, 'myfixed_element9_content_callback' ),
			'my-sticky-elements-settings9',
			'setting_section_id'
		);

		// ** Second element 8  **//
		add_settings_section(
			'setting_section_id',
			esc_html__( 'myStickyElements Options', 'mystickyelements' ),
			array( $this, 'print_section_info8' ),
			'my-sticky-elements-settings8'
		);
		add_settings_field(
			'myfixed_element_enable',
			esc_html__( 'Enable Element', 'mystickyelements' ),
			array( $this, 'myfixed_element8_enable_callback' ),
			'my-sticky-elements-settings8',
			'setting_section_id'
		);

		add_settings_field(
			'myfixed_element_side_position',
			esc_html__( 'Horizontal Position', 'mystickyelements' ),
			array( $this, 'myfixed_element8_side_position_callback' ),
			'my-sticky-elements-settings8',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_top_position',
			esc_html__( 'Vertical Position', 'mystickyelements' ),
			array( $this, 'myfixed_element8_top_position_callback' ),
			'my-sticky-elements-settings8',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_color',
			esc_html__( 'Icon bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element8_icon_bg_color_callback' ),
			'my-sticky-elements-settings8',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_img',
			esc_html__( 'Icon bg Image', 'mystickyelements' ),
			array( $this, 'myfixed_element8_icon_bg_img_callback' ),
			'my-sticky-elements-settings8',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_bg_color',
			esc_html__( 'Content bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element8_content_bg_color_callback' ),
			'my-sticky-elements-settings8',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_txt_color',
			esc_html__( 'Content Text Color', 'mystickyelements' ),
			array( $this, 'myfixed_element8_content_txt_color_callback' ),
			'my-sticky-elements-settings8',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_width',
			esc_html__( 'Content Width', 'mystickyelements' ),
			array( $this, 'myfixed_element8_content_width_callback' ),
			'my-sticky-elements-settings8',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_padding',
			esc_html__( 'Content Padding', 'mystickyelements' ),
			array( $this, 'myfixed_element8_content_padding_callback' ),
			'my-sticky-elements-settings8',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content',
			esc_html__( 'Content', 'mystickyelements' ),
			array( $this, 'myfixed_element8_content_callback' ),
			'my-sticky-elements-settings8',
			'setting_section_id'
		);

		// ** Third element 7  **//

		add_settings_section(
			'setting_section_id',
			esc_html__( 'myStickyElements Options', 'mystickyelements' ),
			array( $this, 'print_section_info7' ),
			'my-sticky-elements-settings7'
		);
		add_settings_field(
			'myfixed_element_enable',
			esc_html__( 'Enable Element', 'mystickyelements' ),
			array( $this, 'myfixed_element7_enable_callback' ),
			'my-sticky-elements-settings7',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_side_position',
			esc_html__( 'Horizontal Position', 'mystickyelements' ),
			array( $this, 'myfixed_element7_side_position_callback' ),
			'my-sticky-elements-settings7',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_top_position',
			esc_html__( 'Vertical Position', 'mystickyelements' ),
			array( $this, 'myfixed_element7_top_position_callback' ),
			'my-sticky-elements-settings7',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_color',
			esc_html__( 'Icon bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element7_icon_bg_color_callback' ),
			'my-sticky-elements-settings7',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_img',
			esc_html__( 'Icon bg Image', 'mystickyelements' ),
			array( $this, 'myfixed_element7_icon_bg_img_callback' ),
			'my-sticky-elements-settings7',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_bg_color',
			esc_html__( 'Content bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element7_content_bg_color_callback' ),
			'my-sticky-elements-settings7',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_txt_color',
			esc_html__( 'Content Text Color', 'mystickyelements' ),
			array( $this, 'myfixed_element7_content_txt_color_callback' ),
			'my-sticky-elements-settings7',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_width',
			esc_html__( 'Content Width', 'mystickyelements' ),
			array( $this, 'myfixed_element7_content_width_callback' ),
			'my-sticky-elements-settings7',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_padding',
			esc_html__( 'Content Padding', 'mystickyelements' ),
			array( $this, 'myfixed_element7_content_padding_callback' ),
			'my-sticky-elements-settings7',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content',
			esc_html__( 'Content', 'mystickyelements' ),
			array( $this, 'myfixed_element7_content_callback' ),
			'my-sticky-elements-settings7',
			'setting_section_id'
		);

		// ** Fourth element 6  **//

		add_settings_section(
			'setting_section_id',
			esc_html__( 'myStickyElements Options', 'mystickyelements' ),
			array( $this, 'print_section_info6' ),
			'my-sticky-elements-settings6'
		);
		add_settings_field(
			'myfixed_element_enable',
			esc_html__( 'Enable Element', 'mystickyelements' ),
			array( $this, 'myfixed_element6_enable_callback' ),
			'my-sticky-elements-settings6',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_side_position',
			esc_html__( 'Horizontal Position', 'mystickyelements' ),
			array( $this, 'myfixed_element6_side_position_callback' ),
			'my-sticky-elements-settings6',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_top_position',
			esc_html__( 'Vertical Position', 'mystickyelements' ),
			array( $this, 'myfixed_element6_top_position_callback' ),
			'my-sticky-elements-settings6',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_color',
			esc_html__( 'Icon bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element6_icon_bg_color_callback' ),
			'my-sticky-elements-settings6',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_img',
			esc_html__( 'Icon bg Image', 'mystickyelements' ),
			array( $this, 'myfixed_element6_icon_bg_img_callback' ),
			'my-sticky-elements-settings6',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_bg_color',
			esc_html__( 'Content bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element6_content_bg_color_callback' ),
			'my-sticky-elements-settings6',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_txt_color',
			esc_html__( 'Content Text Color', 'mystickyelements' ),
			array( $this, 'myfixed_element6_content_txt_color_callback' ),
			'my-sticky-elements-settings6',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_width',
			esc_html__( 'Content Width', 'mystickyelements' ),
			array( $this, 'myfixed_element6_content_width_callback' ),
			'my-sticky-elements-settings6',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_padding',
			esc_html__( 'Content Padding', 'mystickyelements' ),
			array( $this, 'myfixed_element6_content_padding_callback' ),
			'my-sticky-elements-settings6',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content',
			esc_html__( 'Content', 'mystickyelements' ),
			array( $this, 'myfixed_element6_content_callback' ),
			'my-sticky-elements-settings6',
			'setting_section_id'
		);

		// ** Fifth element 5  **//

		add_settings_section(
			'setting_section_id',
			esc_html__( 'myStickyElements Options', 'mystickyelements' ),
			array( $this, 'print_section_info5' ),
			'my-sticky-elements-settings5'
		);
		add_settings_field(
			'myfixed_element_enable',
			esc_html__( 'Enable Element', 'mystickyelements' ),
			array( $this, 'myfixed_element5_enable_callback' ),
			'my-sticky-elements-settings5',
			'setting_section_id'
		);

		add_settings_field(
			'myfixed_element_side_position',
			esc_html__( 'Horizontal Position', 'mystickyelements' ),
			array( $this, 'myfixed_element5_side_position_callback' ),
			'my-sticky-elements-settings5',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_top_position',
			esc_html__( 'Vertical Position', 'mystickyelements' ),
			array( $this, 'myfixed_element5_top_position_callback' ),
			'my-sticky-elements-settings5',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_color',
			esc_html__( 'Icon bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element5_icon_bg_color_callback' ),
			'my-sticky-elements-settings5',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_img',
			esc_html__( 'Icon bg Image', 'mystickyelements' ),
			array( $this, 'myfixed_element5_icon_bg_img_callback' ),
			'my-sticky-elements-settings5',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_bg_color',
			esc_html__( 'Content bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element5_content_bg_color_callback' ),
			'my-sticky-elements-settings5',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_txt_color',
			esc_html__( 'Content Text Color', 'mystickyelements' ),
			array( $this, 'myfixed_element5_content_txt_color_callback' ),
			'my-sticky-elements-settings5',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_width',
			esc_html__( 'Content Width', 'mystickyelements' ),
			array( $this, 'myfixed_element5_content_width_callback' ),
			'my-sticky-elements-settings5',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_padding',
			esc_html__( 'Content Padding', 'mystickyelements' ),
			array( $this, 'myfixed_element5_content_padding_callback' ),
			'my-sticky-elements-settings5',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content',
			esc_html__( 'Content', 'mystickyelements' ),
			array( $this, 'myfixed_element5_content_callback' ),
			'my-sticky-elements-settings5',
			'setting_section_id'
		);

		// ** Sixth element 4  **//

		add_settings_section(
			'setting_section_id',
			esc_html__( 'myStickyElements Options', 'mystickyelements' ),
			array( $this, 'print_section_info4' ),
			'my-sticky-elements-settings4'
		);
		add_settings_field(
			'myfixed_element_enable',
			esc_html__( 'Enable Element', 'mystickyelements' ),
			array( $this, 'myfixed_element4_enable_callback' ),
			'my-sticky-elements-settings4',
			'setting_section_id'
		);

		add_settings_field(
			'myfixed_element_side_position',
			esc_html__( 'Horizontal Position', 'mystickyelements' ),
			array( $this, 'myfixed_element4_side_position_callback' ),
			'my-sticky-elements-settings4',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_top_position',
			esc_html__( 'Vertical Position', 'mystickyelements' ),
			array( $this, 'myfixed_element4_top_position_callback' ),
			'my-sticky-elements-settings4',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_color',
			esc_html__( 'Icon bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element4_icon_bg_color_callback' ),
			'my-sticky-elements-settings4',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_img',
			esc_html__( 'Icon bg Image', 'mystickyelements' ),
			array( $this, 'myfixed_element4_icon_bg_img_callback' ),
			'my-sticky-elements-settings4',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_bg_color',
			esc_html__( 'Content bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element4_content_bg_color_callback' ),
			'my-sticky-elements-settings4',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_txt_color',
			esc_html__( 'Content Text Color', 'mystickyelements' ),
			array( $this, 'myfixed_element4_content_txt_color_callback' ),
			'my-sticky-elements-settings4',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_width',
			esc_html__( 'Content Width', 'mystickyelements' ),
			array( $this, 'myfixed_element4_content_width_callback' ),
			'my-sticky-elements-settings4',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_padding',
			esc_html__( 'Content Padding', 'mystickyelements' ),
			array( $this, 'myfixed_element4_content_padding_callback' ),
			'my-sticky-elements-settings4',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content',
			esc_html__( 'Content', 'mystickyelements' ),
			array( $this, 'myfixed_element4_content_callback' ),
			'my-sticky-elements-settings4',
			'setting_section_id'
		);

		// ** Sevnth element 3  **//

		add_settings_section(
			'setting_section_id',
			esc_html__( 'myStickyElements Options', 'mystickyelements' ),
			array( $this, 'print_section_info3' ),
			'my-sticky-elements-settings3'
		);
		add_settings_field(
			'myfixed_element_enable',
			esc_html__( 'Enable Element', 'mystickyelements' ),
			array( $this, 'myfixed_element3_enable_callback' ),
			'my-sticky-elements-settings3',
			'setting_section_id'
		);

		add_settings_field(
			'myfixed_element_side_position',
			esc_html__( 'Horizontal Position', 'mystickyelements' ),
			array( $this, 'myfixed_element3_side_position_callback' ),
			'my-sticky-elements-settings3',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_top_position',
			esc_html__( 'Vertical Position', 'mystickyelements' ),
			array( $this, 'myfixed_element3_top_position_callback' ),
			'my-sticky-elements-settings3',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_color',
			esc_html__( 'Icon bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element3_icon_bg_color_callback' ),
			'my-sticky-elements-settings3',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_img',
			esc_html__( 'Icon bg Image', 'mystickyelements' ),
			array( $this, 'myfixed_element3_icon_bg_img_callback' ),
			'my-sticky-elements-settings3',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_bg_color',
			esc_html__( 'Content bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element3_content_bg_color_callback' ),
			'my-sticky-elements-settings3',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_txt_color',
			esc_html__( 'Content Text Color', 'mystickyelements' ),
			array( $this, 'myfixed_element3_content_txt_color_callback' ),
			'my-sticky-elements-settings3',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_width',
			esc_html__( 'Content Width', 'mystickyelements' ),
			array( $this, 'myfixed_element3_content_width_callback' ),
			'my-sticky-elements-settings3',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_padding',
			esc_html__( 'Content Padding', 'mystickyelements' ),
			array( $this, 'myfixed_element3_content_padding_callback' ),
			'my-sticky-elements-settings3',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content',
			esc_html__( 'Content', 'mystickyelements' ),
			array( $this, 'myfixed_element3_content_callback' ),
			'my-sticky-elements-settings3',
			'setting_section_id'
		);

		// ** Eight element 2  **//

		add_settings_section(
			'setting_section_id',
			esc_html__( 'myStickyElements Options', 'mystickyelements' ),
			array( $this, 'print_section_info2' ),
			'my-sticky-elements-settings2'
		);
		add_settings_field(
			'myfixed_element_enable',
			esc_html__( 'Enable Element', 'mystickyelements' ),
			array( $this, 'myfixed_element2_enable_callback' ),
			'my-sticky-elements-settings2',
			'setting_section_id'
		);

		add_settings_field(
			'myfixed_element_side_position',
			esc_html__( 'Horizontal Position', 'mystickyelements' ),
			array( $this, 'myfixed_element2_side_position_callback' ),
			'my-sticky-elements-settings2',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_top_position',
			esc_html__( 'Vertical Position', 'mystickyelements' ),
			array( $this, 'myfixed_element2_top_position_callback' ),
			'my-sticky-elements-settings2',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_color',
			esc_html__( 'Icon bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element2_icon_bg_color_callback' ),
			'my-sticky-elements-settings2',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_img',
			esc_html__( 'Icon bg Image', 'mystickyelements' ),
			array( $this, 'myfixed_element2_icon_bg_img_callback' ),
			'my-sticky-elements-settings2',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_bg_color',
			esc_html__( 'Content bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element2_content_bg_color_callback' ),
			'my-sticky-elements-settings2',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_txt_color',
			esc_html__( 'Content Text Color', 'mystickyelements' ),
			array( $this, 'myfixed_element2_content_txt_color_callback' ),
			'my-sticky-elements-settings2',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_width',
			esc_html__( 'Content Width', 'mystickyelements' ),
			array( $this, 'myfixed_element2_content_width_callback' ),
			'my-sticky-elements-settings2',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_padding',
			esc_html__( 'Content Padding', 'mystickyelements' ),
			array( $this, 'myfixed_element2_content_padding_callback' ),
			'my-sticky-elements-settings2',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content',
			esc_html__( 'Content', 'mystickyelements' ),
			array( $this, 'myfixed_element2_content_callback' ),
			'my-sticky-elements-settings2',
			'setting_section_id'
		);

		// ** Ninth element 1  **//

		add_settings_section(
			'setting_section_id',
			esc_html__( 'myStickyElements Options', 'mystickyelements' ),
			array( $this, 'print_section_info1' ),
			'my-sticky-elements-settings1'
		);
		add_settings_field(
			'myfixed_element_enable',
			esc_html__( 'Enable Element', 'mystickyelements' ),
			array( $this, 'myfixed_element1_enable_callback' ),
			'my-sticky-elements-settings1',
			'setting_section_id'
		);

		add_settings_field(
			'myfixed_element_side_position',
			esc_html__( 'Horizontal Position', 'mystickyelements' ),
			array( $this, 'myfixed_element1_side_position_callback' ),
			'my-sticky-elements-settings1',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_top_position',
			esc_html__( 'Vertical Position', 'mystickyelements' ),
			array( $this, 'myfixed_element1_top_position_callback' ),
			'my-sticky-elements-settings1',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_color',
			esc_html__( 'Icon bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element1_icon_bg_color_callback' ),
			'my-sticky-elements-settings1',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_img',
			esc_html__( 'Icon bg Image', 'mystickyelements' ),
			array( $this, 'myfixed_element1_icon_bg_img_callback' ),
			'my-sticky-elements-settings1',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_bg_color',
			esc_html__( 'Content bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element1_content_bg_color_callback' ),
			'my-sticky-elements-settings1',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_txt_color',
			esc_html__( 'Content Text Color', 'mystickyelements' ),
			array( $this, 'myfixed_element1_content_txt_color_callback' ),
			'my-sticky-elements-settings1',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_width',
			esc_html__( 'Content Width', 'mystickyelements' ),
			array( $this, 'myfixed_element1_content_width_callback' ),
			'my-sticky-elements-settings1',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_padding',
			esc_html__( 'Content Padding', 'mystickyelements' ),
			array( $this, 'myfixed_element1_content_padding_callback' ),
			'my-sticky-elements-settings1',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content',
			esc_html__( 'Content', 'mystickyelements' ),
			array( $this, 'myfixed_element1_content_callback' ),
			'my-sticky-elements-settings1',
			'setting_section_id'
		);

		// ** Tenth element 0  **//

		add_settings_section(
			'setting_section_id',
			esc_html__( 'myStickyElements Options', 'mystickyelements' ),
			array( $this, 'print_section_info0' ),
			'my-sticky-elements-settings0'
		);
		add_settings_field(
			'myfixed_element_enable',
			esc_html__( 'Enable Element', 'mystickyelements' ),
			array( $this, 'myfixed_element0_enable_callback' ),
			'my-sticky-elements-settings0',
			'setting_section_id'
		);

		add_settings_field(
			'myfixed_element_side_position',
			esc_html__( 'Horizontal Position', 'mystickyelements' ),
			array( $this, 'myfixed_element0_side_position_callback' ),
			'my-sticky-elements-settings0',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_top_position',
			esc_html__( 'Vertical Position', 'mystickyelements' ),
			array( $this, 'myfixed_element0_top_position_callback' ),
			'my-sticky-elements-settings0',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_color',
			esc_html__( 'Icon bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element0_icon_bg_color_callback' ),
			'my-sticky-elements-settings0',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_icon_bg_img',
			esc_html__( 'Icon bg Image', 'mystickyelements' ),
			array( $this, 'myfixed_element0_icon_bg_img_callback' ),
			'my-sticky-elements-settings0',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_bg_color',
			esc_html__( 'Content bg Color', 'mystickyelements' ),
			array( $this, 'myfixed_element0_content_bg_color_callback' ),
			'my-sticky-elements-settings0',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_txt_color',
			esc_html__( 'Content Text Color', 'mystickyelements' ),
			array( $this, 'myfixed_element0_content_txt_color_callback' ),
			'my-sticky-elements-settings0',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_width',
			esc_html__( 'Content Width', 'mystickyelements' ),
			array( $this, 'myfixed_element0_content_width_callback' ),
			'my-sticky-elements-settings0',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content_padding',
			esc_html__( 'Content Padding', 'mystickyelements' ),
			array( $this, 'myfixed_element0_content_padding_callback' ),
			'my-sticky-elements-settings0',
			'setting_section_id'
		);
		add_settings_field(
			'myfixed_element_content',
			esc_html__( 'Content', 'mystickyelements' ),
			array( $this, 'myfixed_element0_content_callback' ),
			'my-sticky-elements-settings0',
			'setting_section_id'
		);
	}



	/**
	 * Sanitize each setting field as needed
	 *
	 * @param array $input Contains all settings fields as array keys.
	 */
	public function sanitize( $input ) {

		$new_input = array();
		if ( isset( $input['myfixed_element_enable'] ) ) {
			$new_input['myfixed_element_enable'] = sanitize_text_field( $input['myfixed_element_enable'] );
		}

		if ( isset( $input['myfixed_element_side_position'] ) ) {
			$new_input['myfixed_element_side_position'] = sanitize_text_field( $input['myfixed_element_side_position'] );
		}

		if ( isset( $input['myfixed_element_top_position'] ) ) {
			$new_input['myfixed_element_top_position'] = absint( $input['myfixed_element_top_position'] );
		}

		if ( isset( $input['myfixed_element_icon_bg_color'] ) ) {
			$new_input['myfixed_element_icon_bg_color'] = sanitize_text_field( $input['myfixed_element_icon_bg_color'] );
		}

		if ( isset( $input['myfixed_element_icon_bg_img'] ) ) {
			$new_input['myfixed_element_icon_bg_img'] = sanitize_text_field( $input['myfixed_element_icon_bg_img'] );
		}

		if ( isset( $input['myfixed_element_content_bg_color'] ) ) {
			$new_input['myfixed_element_content_bg_color'] = sanitize_text_field( $input['myfixed_element_content_bg_color'] );
		}

		if ( isset( $input['myfixed_element_content_txt_color'] ) ) {
			$new_input['myfixed_element_content_txt_color'] = sanitize_text_field( $input['myfixed_element_content_txt_color'] );
		}

		if ( isset( $input['myfixed_element_content_width'] ) ) {
			$new_input['myfixed_element_content_width'] = absint( $input['myfixed_element_content_width'] );
		}

		if ( isset( $input['myfixed_element_content_padding'] ) ) {
			$new_input['myfixed_element_content_padding'] = absint( $input['myfixed_element_content_padding'] );
		}

		if ( isset( $input['myfixed_element_content'] ) ) {
			$new_input['myfixed_element_content'] = wp_kses(
				$input['myfixed_element_content'],
				array(
					'a'          => array(
						'href'   => array(),
						'title'  => array(),
						'target' => array(),
						'rel'    => array(),
					),
					'br'         => array(),
					'h1'         => array(),
					'h2'         => array(),
					'h3'         => array(),
					'h4'         => array(),
					'h5'         => array(),
					'h6'         => array(),
					'&nbsp;'     => array(),
					'hr'         => array(),
					'p'          => array(),
					'em'         => array(),
					'strong'     => array(),
					'ul'         => array(),
					'ol'         => array(),
					'li'         => array(),
					'blockquote' => array(),
					'iframe'     => array(
						'src'               => array(),
						'width'             => array(),
						'height'            => array(),
						'frameborder'       => array(),
						'allowfullscreen'   => array(),
						'scrolling'         => array(),
						'style'             => array(),
						'allowtransparency' => array(),
					),
					'img'        => array(
						'src'    => array(),
						'alt'    => array(),
						'class'  => array(),
						'width'  => array(),
						'height' => array(),
						'rel'    => array(),
					),
					'span'       => array(
						'style' => array(),
						'class' => array(),
					),

				)
			);
		}

		if ( isset( $input['myfixed_zindex'] ) ) {
			$new_input['myfixed_zindex'] = absint( $input['myfixed_zindex'] );
		}

		if ( isset( $input['myfixed_disable_small_screen'] ) ) {
			$new_input['myfixed_disable_small_screen'] = absint( $input['myfixed_disable_small_screen'] );
		}

		if ( isset( $input['myfixed_click'] ) ) {
			$new_input['myfixed_click'] = sanitize_text_field( $input['myfixed_click'] );
		}

		if ( isset( $input['myfixed_cssstyle'] ) ) {
			$new_input['myfixed_cssstyle'] = sanitize_text_field( $input['myfixed_cssstyle'] );
		}

		return $new_input;
	}

	/**
	 * Load the WordPress color picker and its initialization script.
	 */
	public function mw_enqueue_color_picker() {
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'my-script-handle', plugins_url( 'dist/js/iris-script.js', __FILE__ ), array( 'wp-color-picker' ), MY_STICKY_ELEMENT_VERSION, true );
	}



	/**
	 * Introduce the settings for legacy widgets.
	 */
	public function print_section_info() {
		esc_html_e( 'Add sticky elements to your blog.', 'mystickyelements' );
	}
	/**
	 * Get the settings option array and print one of its values
	 */
	public function myfixed_disable_small_screen_callback() {
		printf(
			'<p class="description">' . esc_html__( 'less than ', 'mystickyelements' ) . '<input type="text" size="4" id="myfixed_disable_small_screen" name="mysticky_elements_options[myfixed_disable_small_screen]" value="%s" />' . esc_html__( 'px width, 0 to disable.', 'mystickyelements' ) . '</p>',
			isset( $this->options['myfixed_disable_small_screen'] ) ? esc_attr( $this->options['myfixed_disable_small_screen'] ) : ''
		);
	}



	/**
	 * Render the click behavior control.
	 */
	public function myfixed_click_callback() {
		printf(
			'<select id="myfixed_click" name="mysticky_elements_options[myfixed_click]" selected="%s">',
			isset( $this->options['myfixed_click'] ) ? esc_attr( $this->options['myfixed_click'] ) : ''
		);
		if ( 'click' === $this->options['myfixed_click'] ) {
			printf(
				'<option name="click" value="click" selected>' . esc_html__( 'click', 'mystickyelements' ) . '</option>
		<option name="hover" value="hover">' . esc_html__( 'hover', 'mystickyelements' ) . '</option>
		</select>'
			);
		}
		if ( 'hover' === $this->options['myfixed_click'] ) {
			printf(
				'<option name="click" value="click">' . esc_html__( 'click', 'mystickyelements' ) . '</option>
		<option name="hover" value="hover" selected >' . esc_html__( 'hover', 'mystickyelements' ) . '</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options['myfixed_click'] ) {
			printf(
				'<option name="click" value="click" selected>' . esc_html__( 'click', 'mystickyelements' ) . '</option>
		<option name="hover" value="hover">' . esc_html__( 'hover', 'mystickyelements' ) . '</option>
		</select>'
			);
		}
	}

	/**
	 * Render the custom CSS editor.
	 */
	public function myfixed_cssstyle_callback() {
		printf(
			'
			<p class="description">' . esc_html__( 'Add/Edit css to manage advanced elements style.', 'mystickyelements' ) . '</p>  <textarea type="text" rows="4" cols="60" id="myfixed_cssstyle" name="mysticky_elements_options[myfixed_cssstyle]">%s</textarea> <br />
		',
			isset( $this->options['myfixed_cssstyle'] ) ? esc_attr( $this->options['myfixed_cssstyle'] ) : ''
		);
		echo '</p>';
	}


	/**
	 * Introduce the settings for element 9.
	 */
	public function print_section_info9() {
		esc_html_e( 'Element 1 Settings.', 'mystickyelements' );
	}


	/**
	 * Render the enable control for element 9.
	 */
	public function myfixed_element9_enable_callback() {
		printf(
			'<select id="myfixed_element_enable" name="mysticky_elements_options9[myfixed_element_enable]" selected="%s">',
			isset( $this->options9['myfixed_element_enable'] ) ? esc_attr( $this->options9['myfixed_element_enable'] ) : ''
		);
		if ( 'enable' === $this->options9['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" selected>enable</option>
		<option name="disable" value="disable">disable</option>
		</select>'
			);
		}
		if ( 'disable' === $this->options9['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable">enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options9['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" >enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
	}





	/**
	 * Render the side position control for element 9.
	 */
	public function myfixed_element9_side_position_callback() {
		printf(
			'<select id="myfixed_element_side_position" name="mysticky_elements_options9[myfixed_element_side_position]" selected="%s">',
			isset( $this->options9['myfixed_element_side_position'] ) ? esc_attr( $this->options9['myfixed_element_side_position'] ) : ''
		);
		if ( 'left' === $this->options9['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
		if ( 'right' === $this->options9['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left">left</option>
		<option name="right" value="right" selected >right</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options9['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
	}

	/**
	 * Render the top position control for element 9.
	 */
	public function myfixed_element9_top_position_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_top_position" name="mysticky_elements_options9[myfixed_element_top_position]" value="%s" /> px (top position of an element). Please note that Element 1 must be on top of element 2 and so on, otherwise elements will overlap...</p>',
			isset( $this->options9['myfixed_element_top_position'] ) ? esc_attr( $this->options9['myfixed_element_top_position'] ) : ''
		);
	}
	/**
	 * Render the icon bg color control for element 9.
	 */
	public function myfixed_element9_icon_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_icon_bg_color" name="mysticky_elements_options9[myfixed_element_icon_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options9['myfixed_element_icon_bg_color'] ) ? esc_attr( $this->options9['myfixed_element_icon_bg_color'] ) : ''
		);
	}
	/**
	 * Render the icon bg img control for element 9.
	 */
	public function myfixed_element9_icon_bg_img_callback() {
		printf(
			'<p class="description"><input type="text" size="28" id="myfixed_element_icon_bg_img" name="mysticky_elements_options9[myfixed_element_icon_bg_img]" value="%s" />  Icon Image.</p>',
			isset( $this->options9['myfixed_element_icon_bg_img'] ) ? esc_attr( $this->options9['myfixed_element_icon_bg_img'] ) : ''
		);
	}
	/**
	 * Render the content bg color control for element 9.
	 */
	public function myfixed_element9_content_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_bg_color" name="mysticky_elements_options9[myfixed_element_content_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options9['myfixed_element_content_bg_color'] ) ? esc_attr( $this->options9['myfixed_element_content_bg_color'] ) : ''
		);
	}
	/**
	 * Render the content txt color control for element 9.
	 */
	public function myfixed_element9_content_txt_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_txt_color" name="mysticky_elements_options9[myfixed_element_content_txt_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options9['myfixed_element_content_txt_color'] ) ? esc_attr( $this->options9['myfixed_element_content_txt_color'] ) : ''
		);
	}
	/**
	 * Render the content width control for element 9.
	 */
	public function myfixed_element9_content_width_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_width" name="mysticky_elements_options9[myfixed_element_content_width]" value="%s" />px</p>',
			isset( $this->options9['myfixed_element_content_width'] ) ? esc_attr( $this->options9['myfixed_element_content_width'] ) : ''
		);
	}


	/**
	 * Render the content padding control for element 9.
	 */
	public function myfixed_element9_content_padding_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_padding" name="mysticky_elements_options9[myfixed_element_content_padding]" value="%s" />px</p>',
			isset( $this->options9['myfixed_element_content_padding'] ) ? esc_attr( $this->options9['myfixed_element_content_padding'] ) : ''
		);
	}



	/**
	 * Render the content control for element 9.
	 */
	public function myfixed_element9_content_callback() {
		$content_id = 'myfixed_element_content';
		$content    = ( isset( $this->options9['myfixed_element_content'] ) ? esc_textarea( $this->options9['myfixed_element_content'] ) : '' );

		wp_editor(
			html_entity_decode( $content ),
			$content_id,
			array(
				'textarea_name' => 'mysticky_elements_options9[myfixed_element_content]',

				'textarea_rows' => get_option( 'default_post_edit_rows', 8 ),
			)
		);
	}


	/**
	 * Introduce the settings for element 8.
	 */
	public function print_section_info8() {
		esc_html_e( 'Element 2 Settings.', 'mystickyelements' );
	}

	/**
	 * Render the enable control for element 8.
	 */
	public function myfixed_element8_enable_callback() {
		printf(
			'<select id="myfixed_element_enable" name="mysticky_elements_options8[myfixed_element_enable]" selected="%s">',
			isset( $this->options8['myfixed_element_enable'] ) ? esc_attr( $this->options8['myfixed_element_enable'] ) : ''
		);
		if ( 'enable' === $this->options8['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" selected>enable</option>
		<option name="disable" value="disable">disable</option>
		</select>'
			);
		}
		if ( 'disable' === $this->options8['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable">enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options8['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" >enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
	}


	/**
	 * Render the side position control for element 8.
	 */
	public function myfixed_element8_side_position_callback() {

		printf(
			'<select id="myfixed_element_side_position" name="mysticky_elements_options8[myfixed_element_side_position]" selected="%s">',
			isset( $this->options8['myfixed_element_side_position'] ) ? esc_attr( $this->options8['myfixed_element_side_position'] ) : ''
		);
		if ( 'left' === $this->options8['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
		if ( 'right' === $this->options8['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left">left</option>
		<option name="right" value="right" selected >right</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options8['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
	}

	/**
	 * Render the top position control for element 8.
	 */
	public function myfixed_element8_top_position_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_top_position" name="mysticky_elements_options8[myfixed_element_top_position]" value="%s" /> px (top position of an element). Please note that Element 1 must be on top of element 2 and so on, otherwise elements will overlap...</p>',
			isset( $this->options8['myfixed_element_top_position'] ) ? esc_attr( $this->options8['myfixed_element_top_position'] ) : ''
		);
	}
	/**
	 * Render the icon bg color control for element 8.
	 */
	public function myfixed_element8_icon_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_icon_bg_color" name="mysticky_elements_options8[myfixed_element_icon_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options8['myfixed_element_icon_bg_color'] ) ? esc_attr( $this->options8['myfixed_element_icon_bg_color'] ) : ''
		);
	}
	/**
	 * Render the icon bg img control for element 8.
	 */
	public function myfixed_element8_icon_bg_img_callback() {
		printf(
			'<p class="description"><input type="text" size="28" id="myfixed_element_icon_bg_img" name="mysticky_elements_options8[myfixed_element_icon_bg_img]" value="%s" />  Icon Image.</p>',
			isset( $this->options8['myfixed_element_icon_bg_img'] ) ? esc_attr( $this->options8['myfixed_element_icon_bg_img'] ) : ''
		);
	}
	/**
	 * Render the content bg color control for element 8.
	 */
	public function myfixed_element8_content_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_bg_color" name="mysticky_elements_options8[myfixed_element_content_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options8['myfixed_element_content_bg_color'] ) ? esc_attr( $this->options8['myfixed_element_content_bg_color'] ) : ''
		);
	}
	/**
	 * Render the content txt color control for element 8.
	 */
	public function myfixed_element8_content_txt_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_txt_color" name="mysticky_elements_options8[myfixed_element_content_txt_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options8['myfixed_element_content_txt_color'] ) ? esc_attr( $this->options8['myfixed_element_content_txt_color'] ) : ''
		);
	}
	/**
	 * Render the content width control for element 8.
	 */
	public function myfixed_element8_content_width_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_width" name="mysticky_elements_options8[myfixed_element_content_width]" value="%s" />px</p>',
			isset( $this->options8['myfixed_element_content_width'] ) ? esc_attr( $this->options8['myfixed_element_content_width'] ) : ''
		);
	}
	/**
	 * Render the content padding control for element 8.
	 */
	public function myfixed_element8_content_padding_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_padding" name="mysticky_elements_options8[myfixed_element_content_padding]" value="%s" />px</p>',
			isset( $this->options8['myfixed_element_content_padding'] ) ? esc_attr( $this->options8['myfixed_element_content_padding'] ) : ''
		);
	}


	/**
	 * Render the content control for element 8.
	 */
	public function myfixed_element8_content_callback() {
		$content_id = 'myfixed_element_content';
		$content    = ( isset( $this->options8['myfixed_element_content'] ) ? esc_textarea( $this->options8['myfixed_element_content'] ) : '' );

		wp_editor(
			html_entity_decode( $content ),
			$content_id,
			array(
				'textarea_name' => 'mysticky_elements_options8[myfixed_element_content]',

				'textarea_rows' => get_option( 'default_post_edit_rows', 8 ),
			)
		);
	}


	/**
	 * Introduce the settings for element 7.
	 */
	public function print_section_info7() {
		esc_html_e( 'Element 3 Settings.', 'mystickyelements' );
	}


	/**
	 * Render the enable control for element 7.
	 */
	public function myfixed_element7_enable_callback() {
		printf(
			'<select id="myfixed_element_enable" name="mysticky_elements_options7[myfixed_element_enable]" selected="%s">',
			isset( $this->options7['myfixed_element_enable'] ) ? esc_attr( $this->options7['myfixed_element_enable'] ) : ''
		);
		if ( 'enable' === $this->options7['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" selected>enable</option>
		<option name="disable" value="disable">disable</option>
		</select>'
			);
		}
		if ( 'disable' === $this->options7['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable">enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options7['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" >enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
	}



	/**
	 * Render the side position control for element 7.
	 */
	public function myfixed_element7_side_position_callback() {
		printf(
			'<select id="myfixed_element_side_position" name="mysticky_elements_options7[myfixed_element_side_position]" selected="%s">',
			isset( $this->options7['myfixed_element_side_position'] ) ? esc_attr( $this->options7['myfixed_element_side_position'] ) : ''
		);
		if ( 'left' === $this->options7['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
		if ( 'right' === $this->options7['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left">left</option>
		<option name="right" value="right" selected >right</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options7['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
	}
	/**
	 * Render the top position control for element 7.
	 */
	public function myfixed_element7_top_position_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_top_position" name="mysticky_elements_options7[myfixed_element_top_position]" value="%s" /> px (top position of an element). Please note that Element 1 must be on top of element 2 and so on, otherwise elements will overlap...</p>',
			isset( $this->options7['myfixed_element_top_position'] ) ? esc_attr( $this->options7['myfixed_element_top_position'] ) : ''
		);
	}
	/**
	 * Render the icon bg color control for element 7.
	 */
	public function myfixed_element7_icon_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_icon_bg_color" name="mysticky_elements_options7[myfixed_element_icon_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options7['myfixed_element_icon_bg_color'] ) ? esc_attr( $this->options7['myfixed_element_icon_bg_color'] ) : ''
		);
	}
	/**
	 * Render the icon bg img control for element 7.
	 */
	public function myfixed_element7_icon_bg_img_callback() {
		printf(
			'<p class="description"><input type="text" size="28" id="myfixed_element_icon_bg_img" name="mysticky_elements_options7[myfixed_element_icon_bg_img]" value="%s" />  Icon Image.</p>',
			isset( $this->options7['myfixed_element_icon_bg_img'] ) ? esc_attr( $this->options7['myfixed_element_icon_bg_img'] ) : ''
		);
	}
	/**
	 * Render the content bg color control for element 7.
	 */
	public function myfixed_element7_content_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_bg_color" name="mysticky_elements_options7[myfixed_element_content_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options7['myfixed_element_content_bg_color'] ) ? esc_attr( $this->options7['myfixed_element_content_bg_color'] ) : ''
		);
	}
	/**
	 * Render the content txt color control for element 7.
	 */
	public function myfixed_element7_content_txt_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_txt_color" name="mysticky_elements_options7[myfixed_element_content_txt_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options7['myfixed_element_content_txt_color'] ) ? esc_attr( $this->options7['myfixed_element_content_txt_color'] ) : ''
		);
	}
	/**
	 * Render the content width control for element 7.
	 */
	public function myfixed_element7_content_width_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_width" name="mysticky_elements_options7[myfixed_element_content_width]" value="%s" />px</p>',
			isset( $this->options7['myfixed_element_content_width'] ) ? esc_attr( $this->options7['myfixed_element_content_width'] ) : ''
		);
	}
	/**
	 * Render the content padding control for element 7.
	 */
	public function myfixed_element7_content_padding_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_padding" name="mysticky_elements_options7[myfixed_element_content_padding]" value="%s" />px</p>',
			isset( $this->options7['myfixed_element_content_padding'] ) ? esc_attr( $this->options7['myfixed_element_content_padding'] ) : ''
		);
	}


	/**
	 * Render the content control for element 7.
	 */
	public function myfixed_element7_content_callback() {
		$content_id = 'myfixed_element_content';
		$content    = ( isset( $this->options7['myfixed_element_content'] ) ? esc_textarea( $this->options7['myfixed_element_content'] ) : '' );

		wp_editor(
			html_entity_decode( $content ),
			$content_id,
			array(
				'textarea_name' => 'mysticky_elements_options7[myfixed_element_content]',

				'textarea_rows' => get_option( 'default_post_edit_rows', 8 ),
			)
		);
	}




	/**
	 * Introduce the settings for element 6.
	 */
	public function print_section_info6() {
		esc_html_e( 'Element 4 Settings.', 'mystickyelements' );
	}


	/**
	 * Render the enable control for element 6.
	 */
	public function myfixed_element6_enable_callback() {
		printf(
			'<select id="myfixed_element_enable" name="mysticky_elements_options6[myfixed_element_enable]" selected="%s">',
			isset( $this->options6['myfixed_element_enable'] ) ? esc_attr( $this->options6['myfixed_element_enable'] ) : ''
		);
		if ( 'enable' === $this->options6['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" selected>enable</option>
		<option name="disable" value="disable">disable</option>
		</select>'
			);
		}
		if ( 'disable' === $this->options6['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable">enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options6['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" >enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
	}



	/**
	 * Render the side position control for element 6.
	 */
	public function myfixed_element6_side_position_callback() {
		printf(
			'<select id="myfixed_element_side_position" name="mysticky_elements_options6[myfixed_element_side_position]" selected="%s">',
			isset( $this->options6['myfixed_element_side_position'] ) ? esc_attr( $this->options6['myfixed_element_side_position'] ) : ''
		);
		if ( 'left' === $this->options6['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
		if ( 'right' === $this->options6['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left">left</option>
		<option name="right" value="right" selected >right</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options6['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
	}
	/**
	 * Render the top position control for element 6.
	 */
	public function myfixed_element6_top_position_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_top_position" name="mysticky_elements_options6[myfixed_element_top_position]" value="%s" /> px (top position of an element). Please note that Element 1 must be on top of element 2 and so on, otherwise elements will overlap...</p>',
			isset( $this->options6['myfixed_element_top_position'] ) ? esc_attr( $this->options6['myfixed_element_top_position'] ) : ''
		);
	}
	/**
	 * Render the icon bg color control for element 6.
	 */
	public function myfixed_element6_icon_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_icon_bg_color" name="mysticky_elements_options6[myfixed_element_icon_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options6['myfixed_element_icon_bg_color'] ) ? esc_attr( $this->options6['myfixed_element_icon_bg_color'] ) : ''
		);
	}
	/**
	 * Render the icon bg img control for element 6.
	 */
	public function myfixed_element6_icon_bg_img_callback() {
		printf(
			'<p class="description"><input type="text" size="28" id="myfixed_element_icon_bg_img" name="mysticky_elements_options6[myfixed_element_icon_bg_img]" value="%s" />  Icon Image.</p>',
			isset( $this->options6['myfixed_element_icon_bg_img'] ) ? esc_attr( $this->options6['myfixed_element_icon_bg_img'] ) : ''
		);
	}
	/**
	 * Render the content bg color control for element 6.
	 */
	public function myfixed_element6_content_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_bg_color" name="mysticky_elements_options6[myfixed_element_content_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options6['myfixed_element_content_bg_color'] ) ? esc_attr( $this->options6['myfixed_element_content_bg_color'] ) : ''
		);
	}
	/**
	 * Render the content txt color control for element 6.
	 */
	public function myfixed_element6_content_txt_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_txt_color" name="mysticky_elements_options6[myfixed_element_content_txt_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options6['myfixed_element_content_txt_color'] ) ? esc_attr( $this->options6['myfixed_element_content_txt_color'] ) : ''
		);
	}
	/**
	 * Render the content width control for element 6.
	 */
	public function myfixed_element6_content_width_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_width" name="mysticky_elements_options6[myfixed_element_content_width]" value="%s" />px</p>',
			isset( $this->options6['myfixed_element_content_width'] ) ? esc_attr( $this->options6['myfixed_element_content_width'] ) : ''
		);
	}
	/**
	 * Render the content padding control for element 6.
	 */
	public function myfixed_element6_content_padding_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_padding" name="mysticky_elements_options6[myfixed_element_content_padding]" value="%s" />px</p>',
			isset( $this->options6['myfixed_element_content_padding'] ) ? esc_attr( $this->options6['myfixed_element_content_padding'] ) : ''
		);
	}


	/**
	 * Render the content control for element 6.
	 */
	public function myfixed_element6_content_callback() {
		$content_id = 'myfixed_element_content';
		$content    = ( isset( $this->options6['myfixed_element_content'] ) ? esc_textarea( $this->options6['myfixed_element_content'] ) : '' );

		wp_editor(
			html_entity_decode( $content ),
			$content_id,
			array(
				'textarea_name' => 'mysticky_elements_options6[myfixed_element_content]',

				'textarea_rows' => get_option( 'default_post_edit_rows', 8 ),
			)
		);
	}



	/**
	 * Introduce the settings for element 5.
	 */
	public function print_section_info5() {
		esc_html_e( 'Element 5 Settings.', 'mystickyelements' );
	}


	/**
	 * Render the enable control for element 5.
	 */
	public function myfixed_element5_enable_callback() {
		printf(
			'<select id="myfixed_element_enable" name="mysticky_elements_options5[myfixed_element_enable]" selected="%s">',
			isset( $this->options5['myfixed_element_enable'] ) ? esc_attr( $this->options5['myfixed_element_enable'] ) : ''
		);
		if ( 'enable' === $this->options5['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" selected>enable</option>
		<option name="disable" value="disable">disable</option>
		</select>'
			);
		}
		if ( 'disable' === $this->options5['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable">enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options5['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" >enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
	}



	/**
	 * Render the side position control for element 5.
	 */
	public function myfixed_element5_side_position_callback() {
		printf(
			'<select id="myfixed_element_side_position" name="mysticky_elements_options5[myfixed_element_side_position]" selected="%s">',
			isset( $this->options5['myfixed_element_side_position'] ) ? esc_attr( $this->options5['myfixed_element_side_position'] ) : ''
		);
		if ( 'left' === $this->options5['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
		if ( 'right' === $this->options5['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left">left</option>
		<option name="right" value="right" selected >right</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options5['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
	}
	/**
	 * Render the top position control for element 5.
	 */
	public function myfixed_element5_top_position_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_top_position" name="mysticky_elements_options5[myfixed_element_top_position]" value="%s" /> px (top position of an element). Please note that Element 1 must be on top of element 2 and so on, otherwise elements will overlap...</p>',
			isset( $this->options5['myfixed_element_top_position'] ) ? esc_attr( $this->options5['myfixed_element_top_position'] ) : ''
		);
	}
	/**
	 * Render the icon bg color control for element 5.
	 */
	public function myfixed_element5_icon_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_icon_bg_color" name="mysticky_elements_options5[myfixed_element_icon_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options5['myfixed_element_icon_bg_color'] ) ? esc_attr( $this->options5['myfixed_element_icon_bg_color'] ) : ''
		);
	}
	/**
	 * Render the icon bg img control for element 5.
	 */
	public function myfixed_element5_icon_bg_img_callback() {
		printf(
			'<p class="description"><input type="text" size="28" id="myfixed_element_icon_bg_img" name="mysticky_elements_options5[myfixed_element_icon_bg_img]" value="%s" />  Icon Image.</p>',
			isset( $this->options5['myfixed_element_icon_bg_img'] ) ? esc_attr( $this->options5['myfixed_element_icon_bg_img'] ) : ''
		);
	}
	/**
	 * Render the content bg color control for element 5.
	 */
	public function myfixed_element5_content_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_bg_color" name="mysticky_elements_options5[myfixed_element_content_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options5['myfixed_element_content_bg_color'] ) ? esc_attr( $this->options5['myfixed_element_content_bg_color'] ) : ''
		);
	}
	/**
	 * Render the content txt color control for element 5.
	 */
	public function myfixed_element5_content_txt_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_txt_color" name="mysticky_elements_options5[myfixed_element_content_txt_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options5['myfixed_element_content_txt_color'] ) ? esc_attr( $this->options5['myfixed_element_content_txt_color'] ) : ''
		);
	}
	/**
	 * Render the content width control for element 5.
	 */
	public function myfixed_element5_content_width_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_width" name="mysticky_elements_options5[myfixed_element_content_width]" value="%s" />px</p>',
			isset( $this->options5['myfixed_element_content_width'] ) ? esc_attr( $this->options5['myfixed_element_content_width'] ) : ''
		);
	}
	/**
	 * Render the content padding control for element 5.
	 */
	public function myfixed_element5_content_padding_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_padding" name="mysticky_elements_options5[myfixed_element_content_padding]" value="%s" />px</p>',
			isset( $this->options5['myfixed_element_content_padding'] ) ? esc_attr( $this->options5['myfixed_element_content_padding'] ) : ''
		);
	}


	/**
	 * Render the content control for element 5.
	 */
	public function myfixed_element5_content_callback() {
		$content_id = 'myfixed_element_content';
		$content    = ( isset( $this->options5['myfixed_element_content'] ) ? esc_textarea( $this->options5['myfixed_element_content'] ) : '' );

		wp_editor(
			html_entity_decode( $content ),
			$content_id,
			array(
				'textarea_name' => 'mysticky_elements_options5[myfixed_element_content]',

				'textarea_rows' => get_option( 'default_post_edit_rows', 8 ),
			)
		);
	}




	/**
	 * Introduce the settings for element 4.
	 */
	public function print_section_info4() {
		esc_html_e( 'Element 6 Settings.', 'mystickyelements' );
	}


	/**
	 * Render the enable control for element 4.
	 */
	public function myfixed_element4_enable_callback() {
		printf(
			'<select id="myfixed_element_enable" name="mysticky_elements_options4[myfixed_element_enable]" selected="%s">',
			isset( $this->options4['myfixed_element_enable'] ) ? esc_attr( $this->options4['myfixed_element_enable'] ) : ''
		);
		if ( 'enable' === $this->options4['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" selected>enable</option>
		<option name="disable" value="disable">disable</option>
		</select>'
			);
		}
		if ( 'disable' === $this->options4['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable">enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options4['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" >enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
	}



	/**
	 * Render the side position control for element 4.
	 */
	public function myfixed_element4_side_position_callback() {
		printf(
			'<select id="myfixed_element_side_position" name="mysticky_elements_options4[myfixed_element_side_position]" selected="%s">',
			isset( $this->options4['myfixed_element_side_position'] ) ? esc_attr( $this->options4['myfixed_element_side_position'] ) : ''
		);
		if ( 'left' === $this->options4['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
		if ( 'right' === $this->options4['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left">left</option>
		<option name="right" value="right" selected >right</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options4['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
	}
	/**
	 * Render the top position control for element 4.
	 */
	public function myfixed_element4_top_position_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_top_position" name="mysticky_elements_options4[myfixed_element_top_position]" value="%s" /> px (top position of an element). Please note that Element 1 must be on top of element 2 and so on, otherwise elements will overlap...</p>',
			isset( $this->options4['myfixed_element_top_position'] ) ? esc_attr( $this->options4['myfixed_element_top_position'] ) : ''
		);
	}
	/**
	 * Render the icon bg color control for element 4.
	 */
	public function myfixed_element4_icon_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_icon_bg_color" name="mysticky_elements_options4[myfixed_element_icon_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options4['myfixed_element_icon_bg_color'] ) ? esc_attr( $this->options4['myfixed_element_icon_bg_color'] ) : ''
		);
	}
	/**
	 * Render the icon bg img control for element 4.
	 */
	public function myfixed_element4_icon_bg_img_callback() {
		printf(
			'<p class="description"><input type="text" size="28" id="myfixed_element_icon_bg_img" name="mysticky_elements_options4[myfixed_element_icon_bg_img]" value="%s" />  Icon Image.</p>',
			isset( $this->options4['myfixed_element_icon_bg_img'] ) ? esc_attr( $this->options4['myfixed_element_icon_bg_img'] ) : ''
		);
	}
	/**
	 * Render the content bg color control for element 4.
	 */
	public function myfixed_element4_content_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_bg_color" name="mysticky_elements_options4[myfixed_element_content_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options4['myfixed_element_content_bg_color'] ) ? esc_attr( $this->options4['myfixed_element_content_bg_color'] ) : ''
		);
	}
	/**
	 * Render the content txt color control for element 4.
	 */
	public function myfixed_element4_content_txt_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_txt_color" name="mysticky_elements_options4[myfixed_element_content_txt_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options4['myfixed_element_content_txt_color'] ) ? esc_attr( $this->options4['myfixed_element_content_txt_color'] ) : ''
		);
	}
	/**
	 * Render the content width control for element 4.
	 */
	public function myfixed_element4_content_width_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_width" name="mysticky_elements_options4[myfixed_element_content_width]" value="%s" />px</p>',
			isset( $this->options4['myfixed_element_content_width'] ) ? esc_attr( $this->options4['myfixed_element_content_width'] ) : ''
		);
	}
	/**
	 * Render the content padding control for element 4.
	 */
	public function myfixed_element4_content_padding_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_padding" name="mysticky_elements_options4[myfixed_element_content_padding]" value="%s" />px</p>',
			isset( $this->options4['myfixed_element_content_padding'] ) ? esc_attr( $this->options4['myfixed_element_content_padding'] ) : ''
		);
	}


	/**
	 * Render the content control for element 4.
	 */
	public function myfixed_element4_content_callback() {
		$content_id = 'myfixed_element_content';
		$content    = ( isset( $this->options4['myfixed_element_content'] ) ? esc_textarea( $this->options4['myfixed_element_content'] ) : '' );

		wp_editor(
			html_entity_decode( $content ),
			$content_id,
			array(
				'textarea_name' => 'mysticky_elements_options4[myfixed_element_content]',

				'textarea_rows' => get_option( 'default_post_edit_rows', 8 ),
			)
		);
	}


	/**
	 * Introduce the settings for element 3.
	 */
	public function print_section_info3() {
		esc_html_e( 'Element 7 Settings.', 'mystickyelements' );
	}


	/**
	 * Render the enable control for element 3.
	 */
	public function myfixed_element3_enable_callback() {
		printf(
			'<select id="myfixed_element_enable" name="mysticky_elements_options3[myfixed_element_enable]" selected="%s">',
			isset( $this->options3['myfixed_element_enable'] ) ? esc_attr( $this->options3['myfixed_element_enable'] ) : ''
		);
		if ( 'enable' === $this->options3['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" selected>enable</option>
		<option name="disable" value="disable">disable</option>
		</select>'
			);
		}
		if ( 'disable' === $this->options3['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable">enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options3['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" >enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
	}



	/**
	 * Render the side position control for element 3.
	 */
	public function myfixed_element3_side_position_callback() {
		printf(
			'<select id="myfixed_element_side_position" name="mysticky_elements_options3[myfixed_element_side_position]" selected="%s">',
			isset( $this->options3['myfixed_element_side_position'] ) ? esc_attr( $this->options3['myfixed_element_side_position'] ) : ''
		);
		if ( 'left' === $this->options3['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
		if ( 'right' === $this->options3['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left">left</option>
		<option name="right" value="right" selected >right</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options3['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
	}
	/**
	 * Render the top position control for element 3.
	 */
	public function myfixed_element3_top_position_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_top_position" name="mysticky_elements_options3[myfixed_element_top_position]" value="%s" /> px (top position of an element). Please note that Element 1 must be on top of element 2 and so on, otherwise elements will overlap...</p>',
			isset( $this->options3['myfixed_element_top_position'] ) ? esc_attr( $this->options3['myfixed_element_top_position'] ) : ''
		);
	}
	/**
	 * Render the icon bg color control for element 3.
	 */
	public function myfixed_element3_icon_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_icon_bg_color" name="mysticky_elements_options3[myfixed_element_icon_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options3['myfixed_element_icon_bg_color'] ) ? esc_attr( $this->options3['myfixed_element_icon_bg_color'] ) : ''
		);
	}
	/**
	 * Render the icon bg img control for element 3.
	 */
	public function myfixed_element3_icon_bg_img_callback() {
		printf(
			'<p class="description"><input type="text" size="28" id="myfixed_element_icon_bg_img" name="mysticky_elements_options3[myfixed_element_icon_bg_img]" value="%s" />  Icon Image.</p>',
			isset( $this->options3['myfixed_element_icon_bg_img'] ) ? esc_attr( $this->options3['myfixed_element_icon_bg_img'] ) : ''
		);
	}
	/**
	 * Render the content bg color control for element 3.
	 */
	public function myfixed_element3_content_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_bg_color" name="mysticky_elements_options3[myfixed_element_content_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options3['myfixed_element_content_bg_color'] ) ? esc_attr( $this->options3['myfixed_element_content_bg_color'] ) : ''
		);
	}
	/**
	 * Render the content txt color control for element 3.
	 */
	public function myfixed_element3_content_txt_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_txt_color" name="mysticky_elements_options3[myfixed_element_content_txt_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options3['myfixed_element_content_txt_color'] ) ? esc_attr( $this->options3['myfixed_element_content_txt_color'] ) : ''
		);
	}
	/**
	 * Render the content width control for element 3.
	 */
	public function myfixed_element3_content_width_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_width" name="mysticky_elements_options3[myfixed_element_content_width]" value="%s" />px</p>',
			isset( $this->options3['myfixed_element_content_width'] ) ? esc_attr( $this->options3['myfixed_element_content_width'] ) : ''
		);
	}
	/**
	 * Render the content padding control for element 3.
	 */
	public function myfixed_element3_content_padding_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_padding" name="mysticky_elements_options3[myfixed_element_content_padding]" value="%s" />px</p>',
			isset( $this->options3['myfixed_element_content_padding'] ) ? esc_attr( $this->options3['myfixed_element_content_padding'] ) : ''
		);
	}


	/**
	 * Render the content control for element 3.
	 */
	public function myfixed_element3_content_callback() {
		$content_id = 'myfixed_element_content';
		$content    = ( isset( $this->options3['myfixed_element_content'] ) ? esc_textarea( $this->options3['myfixed_element_content'] ) : '' );

		wp_editor(
			html_entity_decode( $content ),
			$content_id,
			array(
				'textarea_name' => 'mysticky_elements_options3[myfixed_element_content]',

				'textarea_rows' => get_option( 'default_post_edit_rows', 8 ),
			)
		);
	}


	/**
	 * Introduce the settings for element 2.
	 */
	public function print_section_info2() {
		esc_html_e( 'Element 8 Settings.', 'mystickyelements' );
	}


	/**
	 * Render the enable control for element 2.
	 */
	public function myfixed_element2_enable_callback() {
		printf(
			'<select id="myfixed_element_enable" name="mysticky_elements_options2[myfixed_element_enable]" selected="%s">',
			isset( $this->options2['myfixed_element_enable'] ) ? esc_attr( $this->options2['myfixed_element_enable'] ) : ''
		);
		if ( 'enable' === $this->options2['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" selected>enable</option>
		<option name="disable" value="disable">disable</option>
		</select>'
			);
		}
		if ( 'disable' === $this->options2['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable">enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options2['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" >enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
	}



	/**
	 * Render the side position control for element 2.
	 */
	public function myfixed_element2_side_position_callback() {
		printf(
			'<select id="myfixed_element_side_position" name="mysticky_elements_options2[myfixed_element_side_position]" selected="%s">',
			isset( $this->options2['myfixed_element_side_position'] ) ? esc_attr( $this->options2['myfixed_element_side_position'] ) : ''
		);
		if ( 'left' === $this->options2['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
		if ( 'right' === $this->options2['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left">left</option>
		<option name="right" value="right" selected >right</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options2['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
	}
	/**
	 * Render the top position control for element 2.
	 */
	public function myfixed_element2_top_position_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_top_position" name="mysticky_elements_options2[myfixed_element_top_position]" value="%s" /> px (top position of an element). Please note that Element 1 must be on top of element 2 and so on, otherwise elements will overlap...</p>',
			isset( $this->options2['myfixed_element_top_position'] ) ? esc_attr( $this->options2['myfixed_element_top_position'] ) : ''
		);
	}
	/**
	 * Render the icon bg color control for element 2.
	 */
	public function myfixed_element2_icon_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_icon_bg_color" name="mysticky_elements_options2[myfixed_element_icon_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options2['myfixed_element_icon_bg_color'] ) ? esc_attr( $this->options2['myfixed_element_icon_bg_color'] ) : ''
		);
	}
	/**
	 * Render the icon bg img control for element 2.
	 */
	public function myfixed_element2_icon_bg_img_callback() {
		printf(
			'<p class="description"><input type="text" size="28" id="myfixed_element_icon_bg_img" name="mysticky_elements_options2[myfixed_element_icon_bg_img]" value="%s" />  Icon Image.</p>',
			isset( $this->options2['myfixed_element_icon_bg_img'] ) ? esc_attr( $this->options2['myfixed_element_icon_bg_img'] ) : ''
		);
	}
	/**
	 * Render the content bg color control for element 2.
	 */
	public function myfixed_element2_content_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_bg_color" name="mysticky_elements_options2[myfixed_element_content_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options2['myfixed_element_content_bg_color'] ) ? esc_attr( $this->options2['myfixed_element_content_bg_color'] ) : ''
		);
	}
	/**
	 * Render the content txt color control for element 2.
	 */
	public function myfixed_element2_content_txt_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_txt_color" name="mysticky_elements_options2[myfixed_element_content_txt_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options2['myfixed_element_content_txt_color'] ) ? esc_attr( $this->options2['myfixed_element_content_txt_color'] ) : ''
		);
	}
	/**
	 * Render the content width control for element 2.
	 */
	public function myfixed_element2_content_width_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_width" name="mysticky_elements_options2[myfixed_element_content_width]" value="%s" />px</p>',
			isset( $this->options2['myfixed_element_content_width'] ) ? esc_attr( $this->options2['myfixed_element_content_width'] ) : ''
		);
	}
	/**
	 * Render the content padding control for element 2.
	 */
	public function myfixed_element2_content_padding_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_padding" name="mysticky_elements_options2[myfixed_element_content_padding]" value="%s" />px</p>',
			isset( $this->options2['myfixed_element_content_padding'] ) ? esc_attr( $this->options2['myfixed_element_content_padding'] ) : ''
		);
	}


	/**
	 * Render the content control for element 2.
	 */
	public function myfixed_element2_content_callback() {
		$content_id = 'myfixed_element_content';
		$content    = ( isset( $this->options2['myfixed_element_content'] ) ? esc_textarea( $this->options2['myfixed_element_content'] ) : '' );

		wp_editor(
			html_entity_decode( $content ),
			$content_id,
			array(
				'textarea_name' => 'mysticky_elements_options2[myfixed_element_content]',

				'textarea_rows' => get_option( 'default_post_edit_rows', 8 ),
			)
		);
	}




	/**
	 * Introduce the settings for element 1.
	 */
	public function print_section_info1() {
		esc_html_e( 'Element 9 Settings.', 'mystickyelements' );
	}


	/**
	 * Render the enable control for element 1.
	 */
	public function myfixed_element1_enable_callback() {
		printf(
			'<select id="myfixed_element_enable" name="mysticky_elements_options1[myfixed_element_enable]" selected="%s">',
			isset( $this->options1['myfixed_element_enable'] ) ? esc_attr( $this->options1['myfixed_element_enable'] ) : ''
		);
		if ( 'enable' === $this->options1['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" selected>enable</option>
		<option name="disable" value="disable">disable</option>
		</select>'
			);
		}
		if ( 'disable' === $this->options1['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable">enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options1['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" >enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
	}



	/**
	 * Render the side position control for element 1.
	 */
	public function myfixed_element1_side_position_callback() {
		printf(
			'<select id="myfixed_element_side_position" name="mysticky_elements_options1[myfixed_element_side_position]" selected="%s">',
			isset( $this->options1['myfixed_element_side_position'] ) ? esc_attr( $this->options1['myfixed_element_side_position'] ) : ''
		);
		if ( 'left' === $this->options1['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
		if ( 'right' === $this->options1['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left">left</option>
		<option name="right" value="right" selected >right</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options1['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
	}
	/**
	 * Render the top position control for element 1.
	 */
	public function myfixed_element1_top_position_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_top_position" name="mysticky_elements_options1[myfixed_element_top_position]" value="%s" /> px (top position of an element). Please note that Element 1 must be on top of element 2 and so on, otherwise elements will overlap...</p>',
			isset( $this->options1['myfixed_element_top_position'] ) ? esc_attr( $this->options1['myfixed_element_top_position'] ) : ''
		);
	}
	/**
	 * Render the icon bg color control for element 1.
	 */
	public function myfixed_element1_icon_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_icon_bg_color" name="mysticky_elements_options1[myfixed_element_icon_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options1['myfixed_element_icon_bg_color'] ) ? esc_attr( $this->options1['myfixed_element_icon_bg_color'] ) : ''
		);
	}
	/**
	 * Render the icon bg img control for element 1.
	 */
	public function myfixed_element1_icon_bg_img_callback() {
		printf(
			'<p class="description"><input type="text" size="28" id="myfixed_element_icon_bg_img" name="mysticky_elements_options1[myfixed_element_icon_bg_img]" value="%s" />  Icon Image.</p>',
			isset( $this->options1['myfixed_element_icon_bg_img'] ) ? esc_attr( $this->options1['myfixed_element_icon_bg_img'] ) : ''
		);
	}
	/**
	 * Render the content bg color control for element 1.
	 */
	public function myfixed_element1_content_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_bg_color" name="mysticky_elements_options1[myfixed_element_content_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options1['myfixed_element_content_bg_color'] ) ? esc_attr( $this->options1['myfixed_element_content_bg_color'] ) : ''
		);
	}
	/**
	 * Render the content txt color control for element 1.
	 */
	public function myfixed_element1_content_txt_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_txt_color" name="mysticky_elements_options1[myfixed_element_content_txt_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options1['myfixed_element_content_txt_color'] ) ? esc_attr( $this->options1['myfixed_element_content_txt_color'] ) : ''
		);
	}
	/**
	 * Render the content width control for element 1.
	 */
	public function myfixed_element1_content_width_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_width" name="mysticky_elements_options1[myfixed_element_content_width]" value="%s" />px</p>',
			isset( $this->options1['myfixed_element_content_width'] ) ? esc_attr( $this->options1['myfixed_element_content_width'] ) : ''
		);
	}
	/**
	 * Render the content padding control for element 1.
	 */
	public function myfixed_element1_content_padding_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_padding" name="mysticky_elements_options1[myfixed_element_content_padding]" value="%s" />px</p>',
			isset( $this->options1['myfixed_element_content_padding'] ) ? esc_attr( $this->options1['myfixed_element_content_padding'] ) : ''
		);
	}


	/**
	 * Render the content control for element 1.
	 */
	public function myfixed_element1_content_callback() {
		$content_id = 'myfixed_element_content';
		$content    = ( isset( $this->options1['myfixed_element_content'] ) ? esc_textarea( $this->options1['myfixed_element_content'] ) : '' );

		wp_editor(
			html_entity_decode( $content ),
			$content_id,
			array(
				'textarea_name' => 'mysticky_elements_options1[myfixed_element_content]',

				'textarea_rows' => get_option( 'default_post_edit_rows', 8 ),
			)
		);
	}



	/**
	 * Introduce the settings for element 0.
	 */
	public function print_section_info0() {
		esc_html_e( 'Element 10 Settings.', 'mystickyelements' );
	}


	/**
	 * Render the enable control for element 0.
	 */
	public function myfixed_element0_enable_callback() {
		printf(
			'<select id="myfixed_element_enable" name="mysticky_elements_options0[myfixed_element_enable]" selected="%s">',
			isset( $this->options0['myfixed_element_enable'] ) ? esc_attr( $this->options0['myfixed_element_enable'] ) : ''
		);
		if ( 'enable' === $this->options0['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" selected>enable</option>
		<option name="disable" value="disable">disable</option>
		</select>'
			);
		}
		if ( 'disable' === $this->options0['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable">enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options0['myfixed_element_enable'] ) {
			printf(
				'<option name="enable" value="enable" >enable</option>
		<option name="disable" value="disable" selected >disable</option>
		</select>'
			);
		}
	}



	/**
	 * Render the side position control for element 0.
	 */
	public function myfixed_element0_side_position_callback() {
		printf(
			'<select id="myfixed_element_side_position" name="mysticky_elements_options0[myfixed_element_side_position]" selected="%s">',
			isset( $this->options0['myfixed_element_side_position'] ) ? esc_attr( $this->options0['myfixed_element_side_position'] ) : ''
		);
		if ( 'left' === $this->options0['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
		if ( 'right' === $this->options0['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left">left</option>
		<option name="right" value="right" selected >right</option>
		</select>'
			);
		}
		if ( '' === (string) $this->options0['myfixed_element_side_position'] ) {
			printf(
				'<option name="left" value="left" selected>left</option>
		<option name="right" value="right">right</option>
		</select>'
			);
		}
	}
	/**
	 * Render the top position control for element 0.
	 */
	public function myfixed_element0_top_position_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_top_position" name="mysticky_elements_options0[myfixed_element_top_position]" value="%s" /> px (top position of an element). Please note that Element 1 must be on top of element 2 and so on, otherwise elements will overlap...</p>',
			isset( $this->options0['myfixed_element_top_position'] ) ? esc_attr( $this->options0['myfixed_element_top_position'] ) : ''
		);
	}
	/**
	 * Render the icon bg color control for element 0.
	 */
	public function myfixed_element0_icon_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_icon_bg_color" name="mysticky_elements_options0[myfixed_element_icon_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options0['myfixed_element_icon_bg_color'] ) ? esc_attr( $this->options0['myfixed_element_icon_bg_color'] ) : ''
		);
	}
	/**
	 * Render the icon bg img control for element 0.
	 */
	public function myfixed_element0_icon_bg_img_callback() {
		printf(
			'<p class="description"><input type="text" size="28" id="myfixed_element_icon_bg_img" name="mysticky_elements_options0[myfixed_element_icon_bg_img]" value="%s" />  Icon Image.</p>',
			isset( $this->options0['myfixed_element_icon_bg_img'] ) ? esc_attr( $this->options0['myfixed_element_icon_bg_img'] ) : ''
		);
	}
	/**
	 * Render the content bg color control for element 0.
	 */
	public function myfixed_element0_content_bg_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_bg_color" name="mysticky_elements_options0[myfixed_element_content_bg_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options0['myfixed_element_content_bg_color'] ) ? esc_attr( $this->options0['myfixed_element_content_bg_color'] ) : ''
		);
	}
	/**
	 * Render the content txt color control for element 0.
	 */
	public function myfixed_element0_content_txt_color_callback() {
		printf(
			'<p class="description"><input type="text" size="8" id="myfixed_element_content_txt_color" name="mysticky_elements_options0[myfixed_element_content_txt_color]" value="%s" class="my-color-field" /></p>',
			isset( $this->options0['myfixed_element_content_txt_color'] ) ? esc_attr( $this->options0['myfixed_element_content_txt_color'] ) : ''
		);
	}
	/**
	 * Render the content width control for element 0.
	 */
	public function myfixed_element0_content_width_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_width" name="mysticky_elements_options0[myfixed_element_content_width]" value="%s" />px</p>',
			isset( $this->options0['myfixed_element_content_width'] ) ? esc_attr( $this->options0['myfixed_element_content_width'] ) : ''
		);
	}
	/**
	 * Render the content padding control for element 0.
	 */
	public function myfixed_element0_content_padding_callback() {
		printf(
			'<p class="description"><input type="text" size="4" id="myfixed_element_content_padding" name="mysticky_elements_options0[myfixed_element_content_padding]" value="%s" />px</p>',
			isset( $this->options0['myfixed_element_content_padding'] ) ? esc_attr( $this->options0['myfixed_element_content_padding'] ) : ''
		);
	}


	/**
	 * Render the content control for element 0.
	 */
	public function myfixed_element0_content_callback() {
		$content_id = 'myfixed_element_content';
		$content    = ( isset( $this->options0['myfixed_element_content'] ) ? esc_textarea( $this->options0['myfixed_element_content'] ) : '' );

		wp_editor(
			html_entity_decode( $content ),
			$content_id,
			array(
				'textarea_name' => 'mysticky_elements_options0[myfixed_element_content]',

				'textarea_rows' => get_option( 'default_post_edit_rows', 8 ),
			)
		);
	}
}

class_alias( MSE_Legacy_Settings::class, 'MyStickyElementsPage' );
