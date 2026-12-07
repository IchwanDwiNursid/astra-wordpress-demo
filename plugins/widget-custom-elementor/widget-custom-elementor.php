<?php
/**
 * Plugin Name: Widget Custom Elementor
 * Description: Widget custom untuk Elementor: "Kartu Layanan", "Kartu Pelatihan", "Pencarian + Filter", "Paging", "Footer", "Info Box", "Button with Icon", "Icon Text", "Tabs", "Checklist Card", "Schedule", "Field Input", "Step Progress" dan "Typing Text".
 * Version:     1.18.0
 * Requires Plugins: elementor
 * Text Domain: widget-custom-elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WCE_PATH', plugin_dir_path( __FILE__ ) );
define( 'WCE_URL', plugin_dir_url( __FILE__ ) );
define( 'WCE_VERSION', '1.18.0' );

/**
 * Tampilkan peringatan kalau Elementor belum aktif.
 */
add_action( 'plugins_loaded', function () {
	if ( ! did_action( 'elementor/loaded' ) ) {
		add_action( 'admin_notices', function () {
			echo '<div class="notice notice-warning"><p>';
			echo esc_html__( 'Widget Custom Elementor membutuhkan plugin Elementor yang aktif.', 'widget-custom-elementor' );
			echo '</p></div>';
		} );
	}
} );

/**
 * Kategori widget sendiri di panel Elementor.
 */
add_action( 'elementor/elements/categories_registered', function ( $elements_manager ) {
	$elements_manager->add_category(
		'widget-custom',
		array(
			'title' => esc_html__( 'Widget Custom', 'widget-custom-elementor' ),
			'icon'  => 'fa fa-plug',
		)
	);
} );

/**
 * Daftarkan CSS widget (dimuat hanya bila widget dipakai).
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_register_style( 'wce-kartu-layanan', WCE_URL . 'assets/kartu-layanan.css', array(), WCE_VERSION );
	wp_register_style( 'wce-pencarian-filter', WCE_URL . 'assets/pencarian-filter.css', array(), WCE_VERSION );
	wp_register_style( 'wce-kartu-pelatihan', WCE_URL . 'assets/kartu-pelatihan.css', array(), WCE_VERSION );
	wp_register_style( 'wce-paging', WCE_URL . 'assets/paging.css', array(), WCE_VERSION );
	wp_register_style( 'wce-footer', WCE_URL . 'assets/footer.css', array(), WCE_VERSION );
	wp_register_style( 'wce-info-box', WCE_URL . 'assets/info-box.css', array(), WCE_VERSION );
	wp_register_style( 'wce-tombol-ikon', WCE_URL . 'assets/tombol-ikon.css', array(), WCE_VERSION );
	wp_register_style( 'wce-ikon-teks', WCE_URL . 'assets/ikon-teks.css', array(), WCE_VERSION );
	wp_register_style( 'wce-tabs', WCE_URL . 'assets/tabs.css', array(), WCE_VERSION );
	wp_register_script( 'wce-tabs', WCE_URL . 'assets/tabs.js', array(), WCE_VERSION, true );
	wp_register_style( 'wce-checklist-card', WCE_URL . 'assets/checklist-card.css', array(), WCE_VERSION );
	wp_register_script( 'wce-checklist-card', WCE_URL . 'assets/checklist-card.js', array(), WCE_VERSION, true );
	wp_register_style( 'wce-schedule', WCE_URL . 'assets/schedule.css', array(), WCE_VERSION );
	wp_register_style( 'wce-field-input', WCE_URL . 'assets/field-input.css', array(), WCE_VERSION );
	wp_register_script( 'wce-field-input', WCE_URL . 'assets/field-input.js', array(), WCE_VERSION, true );
	wp_register_style( 'wce-step-progress', WCE_URL . 'assets/step-progress.css', array(), WCE_VERSION );
	wp_register_style( 'wce-typing-text', WCE_URL . 'assets/typing-text.css', array(), WCE_VERSION );
	wp_register_script( 'wce-typing-text', WCE_URL . 'assets/typing-text.js', array(), WCE_VERSION, true );
	wp_register_script( 'wce-paging', WCE_URL . 'assets/paging.js', array(), WCE_VERSION, true );
} );

/**
 * Daftarkan widget ke Elementor.
 */
add_action( 'elementor/widgets/register', function ( $widgets_manager ) {
	require_once WCE_PATH . 'widgets/class-kartu-layanan.php';
	require_once WCE_PATH . 'widgets/class-pencarian-filter.php';
	require_once WCE_PATH . 'widgets/class-kartu-pelatihan.php';
	require_once WCE_PATH . 'widgets/class-paging.php';
	require_once WCE_PATH . 'widgets/class-footer.php';
	require_once WCE_PATH . 'widgets/class-info-box.php';
	require_once WCE_PATH . 'widgets/class-tombol-ikon.php';
	require_once WCE_PATH . 'widgets/class-ikon-teks.php';
	require_once WCE_PATH . 'widgets/class-tabs.php';
	require_once WCE_PATH . 'widgets/class-checklist-card.php';
	require_once WCE_PATH . 'widgets/class-schedule.php';
	require_once WCE_PATH . 'widgets/class-field-input.php';
	require_once WCE_PATH . 'widgets/class-step-progress.php';
	require_once WCE_PATH . 'widgets/class-typing-text.php';
	$widgets_manager->register( new \WCE_Kartu_Layanan() );
	$widgets_manager->register( new \WCE_Pencarian_Filter() );
	$widgets_manager->register( new \WCE_Kartu_Pelatihan() );
	$widgets_manager->register( new \WCE_Paging() );
	$widgets_manager->register( new \WCE_Footer() );
	$widgets_manager->register( new \WCE_Info_Box() );
	$widgets_manager->register( new \WCE_Tombol_Ikon() );
	$widgets_manager->register( new \WCE_Ikon_Teks() );
	$widgets_manager->register( new \WCE_Tabs() );
	$widgets_manager->register( new \WCE_Checklist_Card() );
	$widgets_manager->register( new \WCE_Schedule() );
	$widgets_manager->register( new \WCE_Field_Input() );
	$widgets_manager->register( new \WCE_Step_Progress() );
	$widgets_manager->register( new \WCE_Typing_Text() );
} );
