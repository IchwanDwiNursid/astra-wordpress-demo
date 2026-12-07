<?php
/**
 * Widget Elementor: Pencarian + Filter.
 * Kolom cari, tombol, dan baris dropdown filter berbentuk pill.
 * Form dikirim dengan metode GET ke URL tujuan, setiap filter jadi parameter URL.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class WCE_Pencarian_Filter extends Widget_Base {

	public function get_name() {
		return 'wce_pencarian_filter';
	}

	public function get_title() {
		return esc_html__( 'Pencarian + Filter', 'widget-custom-elementor' );
	}

	public function get_icon() {
		return 'eicon-search';
	}

	public function get_categories() {
		return array( 'widget-custom' );
	}

	public function get_keywords() {
		return array( 'cari', 'search', 'filter', 'pelatihan' );
	}

	public function get_style_depends() {
		return array( 'wce-pencarian-filter' );
	}

	protected function register_controls() {

		/* ---------- PENCARIAN ---------- */
		$this->start_controls_section(
			'section_cari',
			array(
				'label' => esc_html__( 'Pencarian', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'placeholder',
			array(
				'label'       => esc_html__( 'Placeholder', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Cari pelatihan atau kompetensi...', 'widget-custom-elementor' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'teks_tombol',
			array(
				'label'   => esc_html__( 'Teks Tombol', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Cari Pelatihan', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'url_tujuan',
			array(
				'label'       => esc_html__( 'URL Halaman Hasil', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => home_url( '/' ),
				'description' => esc_html__( 'Kosongkan untuk memakai pencarian bawaan WordPress.', 'widget-custom-elementor' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'param_cari',
			array(
				'label'       => esc_html__( 'Nama Parameter Cari', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 's',
				'description' => esc_html__( '"s" = pencarian bawaan WordPress.', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'kirim_otomatis',
			array(
				'label'        => esc_html__( 'Cari otomatis saat filter dipilih', 'widget-custom-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->end_controls_section();

		/* ---------- FILTER ---------- */
		$this->start_controls_section(
			'section_filter',
			array(
				'label' => esc_html__( 'Filter', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'label',
			array(
				'label'   => esc_html__( 'Label', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Filter', 'widget-custom-elementor' ),
			)
		);

		$repeater->add_control(
			'param',
			array(
				'label'       => esc_html__( 'Nama Parameter URL', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'filter',
				'description' => esc_html__( 'Huruf kecil tanpa spasi, misalnya: kategori', 'widget-custom-elementor' ),
			)
		);

		$repeater->add_control(
			'opsi',
			array(
				'label'       => esc_html__( 'Pilihan', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 5,
				'description' => esc_html__( 'Satu pilihan per baris. Format: nilai|Teks Tampil (atau cukup Teks Tampil).', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'filter',
			array(
				'label'       => esc_html__( 'Daftar Filter', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => array(
					array(
						'label' => 'Kategori',
						'param' => 'kategori',
						'opsi'  => "k3|K3 & Keselamatan\nteknik|Teknik & Mesin\nmanajemen|Manajemen",
					),
					array(
						'label' => 'Metode',
						'param' => 'metode',
						'opsi'  => "online|Online\noffline|Offline\nhybrid|Hybrid",
					),
					array(
						'label' => 'Sertifikasi',
						'param' => 'sertifikasi',
						'opsi'  => "bnsp|BNSP\nkemnaker|Kemnaker\ninternal|Internal",
					),
					array(
						'label' => 'Lokasi',
						'param' => 'lokasi',
						'opsi'  => "jakarta|Jakarta\nsurabaya|Surabaya\nbandung|Bandung",
					),
					array(
						'label' => 'Urutkan',
						'param' => 'urutkan',
						'opsi'  => "terbaru|Terbaru\npopuler|Terpopuler\nharga-rendah|Harga Terendah",
					),
				),
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA ---------- */
		$this->start_controls_section(
			'section_gaya',
			array(
				'label' => esc_html__( 'Gaya', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'warna_utama',
			array(
				'label'     => esc_html__( 'Warna Tombol', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .wce-cari' => '--wce-utama: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_teks_tombol',
			array(
				'label'     => esc_html__( 'Warna Teks Tombol', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .wce-cari__tombol' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_garis',
			array(
				'label'     => esc_html__( 'Warna Garis', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .wce-cari' => '--wce-garis: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_latar',
			array(
				'label'     => esc_html__( 'Warna Latar Kolom', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .wce-cari' => '--wce-latar: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'tinggi',
			array(
				'label'      => esc_html__( 'Tinggi Kolom Cari', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 36, 'max' => 80 ) ),
				'selectors'  => array( '{{WRAPPER}} .wce-cari' => '--wce-tinggi: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi',
				'label'    => esc_html__( 'Tipografi', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-cari, {{WRAPPER}} .wce-cari input, {{WRAPPER}} .wce-cari select, {{WRAPPER}} .wce-cari button',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Ubah teks pilihan ("nilai|Teks" per baris) menjadi array nilai => teks.
	 */
	private function parse_opsi( $teks ) {
		$hasil = array();
		foreach ( preg_split( '/\r\n|\r|\n/', (string) $teks ) as $baris ) {
			$baris = trim( $baris );
			if ( '' === $baris ) {
				continue;
			}
			if ( false !== strpos( $baris, '|' ) ) {
				list( $nilai, $label ) = array_map( 'trim', explode( '|', $baris, 2 ) );
			} else {
				$label = $baris;
				$nilai = sanitize_title( $baris );
			}
			$hasil[ $nilai ] = $label;
		}
		return $hasil;
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$action     = ! empty( $s['url_tujuan'] ) ? $s['url_tujuan'] : home_url( '/' );
		$param_cari = ! empty( $s['param_cari'] ) ? sanitize_key( $s['param_cari'] ) : 's';
		$nilai_cari = isset( $_GET[ $param_cari ] ) ? sanitize_text_field( wp_unslash( $_GET[ $param_cari ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$otomatis   = 'yes' === $s['kirim_otomatis'];
		$id_input   = 'wce-cari-' . $this->get_id();
		?>
		<form class="wce-cari" role="search" method="get" action="<?php echo esc_url( $action ); ?>">
			<div class="wce-cari__baris">
				<label class="wce-cari__kolom" for="<?php echo esc_attr( $id_input ); ?>">
					<svg class="wce-cari__ikon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
						<circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/>
						<line x1="16.5" y1="16.5" x2="21" y2="21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
					</svg>
					<span class="screen-reader-text"><?php echo esc_html( $s['placeholder'] ); ?></span>
					<input
						id="<?php echo esc_attr( $id_input ); ?>"
						type="search"
						name="<?php echo esc_attr( $param_cari ); ?>"
						value="<?php echo esc_attr( $nilai_cari ); ?>"
						placeholder="<?php echo esc_attr( $s['placeholder'] ); ?>"
					>
				</label>
				<button type="submit" class="wce-cari__tombol"><?php echo esc_html( $s['teks_tombol'] ); ?></button>
			</div>

			<?php if ( ! empty( $s['filter'] ) ) : ?>
				<div class="wce-cari__filter">
					<?php
					foreach ( $s['filter'] as $f ) :
						$param = sanitize_key( $f['param'] );
						if ( '' === $param ) {
							continue;
						}
						$opsi    = $this->parse_opsi( $f['opsi'] );
						$terpilih = isset( $_GET[ $param ] ) ? sanitize_text_field( wp_unslash( $_GET[ $param ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
						?>
						<span class="wce-cari__pill">
							<select
								name="<?php echo esc_attr( $param ); ?>"
								aria-label="<?php echo esc_attr( $f['label'] ); ?>"
								<?php echo $otomatis ? 'onchange="this.form.submit()"' : ''; ?>
							>
								<option value=""><?php echo esc_html( $f['label'] ); ?></option>
								<?php foreach ( $opsi as $nilai => $label ) : ?>
									<option value="<?php echo esc_attr( $nilai ); ?>" <?php selected( $terpilih, (string) $nilai ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</form>
		<?php
	}
}
