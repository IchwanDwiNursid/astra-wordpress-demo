<?php
/**
 * Widget Elementor: Kartu Pelatihan.
 * Kartu horizontal: gambar kiri + badge, judul, kategori | lokasi, tanggal.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Utils;
use Elementor\Widget_Base;

class WCE_Kartu_Pelatihan extends Widget_Base {

	public function get_name() {
		return 'wce_kartu_pelatihan';
	}

	public function get_title() {
		return esc_html__( 'Kartu Pelatihan', 'widget-custom-elementor' );
	}

	public function get_icon() {
		return 'eicon-image-box';
	}

	public function get_categories() {
		return array( 'widget-custom' );
	}

	public function get_keywords() {
		return array( 'kartu', 'pelatihan', 'training', 'card', 'kursus' );
	}

	public function get_style_depends() {
		return array( 'wce-kartu-pelatihan' );
	}

	protected function register_controls() {

		/* ---------- KONTEN ---------- */
		$this->start_controls_section(
			'section_konten',
			array(
				'label' => esc_html__( 'Konten', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'gambar',
			array(
				'label'   => esc_html__( 'Gambar', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => Utils::get_placeholder_image_src() ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'badge',
			array(
				'label'       => esc_html__( 'Teks Badge', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Online', 'widget-custom-elementor' ),
				'description' => esc_html__( 'Kosongkan untuk menyembunyikan badge.', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'judul',
			array(
				'label'       => esc_html__( 'Judul', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => esc_html__( 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi', 'widget-custom-elementor' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'batas_baris_judul',
			array(
				'label'       => esc_html__( 'Maks. Baris Judul', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'max'         => 5,
				'default'     => 2,
				'description' => esc_html__( 'Teks lebih panjang dipotong dengan "...".', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'kategori',
			array(
				'label'   => esc_html__( 'Kategori', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'K3 & Safety', 'widget-custom-elementor' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'lokasi',
			array(
				'label'   => esc_html__( 'Lokasi', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Yogyakarta', 'widget-custom-elementor' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'tanggal',
			array(
				'label'   => esc_html__( 'Tanggal', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( '12 September 2026', 'widget-custom-elementor' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link (seluruh kartu)', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://',
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: KARTU ---------- */
		$this->start_controls_section(
			'section_gaya_kartu',
			array(
				'label' => esc_html__( 'Kartu', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'warna_latar',
			array(
				'label'     => esc_html__( 'Warna Latar', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .wce-kp' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'radius',
			array(
				'label'      => esc_html__( 'Sudut Melengkung', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 48 ) ),
				'default'    => array( 'size' => 18, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-kp' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'padding',
			array(
				'label'      => esc_html__( 'Padding', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px' ),
				'default'    => array( 'top' => 16, 'right' => 16, 'bottom' => 16, 'left' => 16, 'unit' => 'px', 'isLinked' => true ),
				'selectors'  => array(
					'{{WRAPPER}} .wce-kp' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'bayangan',
				'selector' => '{{WRAPPER}} .wce-kp',
				'fields_options' => array(
					'box_shadow_type' => array( 'default' => 'yes' ),
					'box_shadow'      => array(
						'default' => array(
							'horizontal' => 0,
							'vertical'   => 10,
							'blur'       => 30,
							'spread'     => 0,
							'color'      => 'rgba(0,0,0,0.08)',
						),
					),
				),
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: GAMBAR ---------- */
		$this->start_controls_section(
			'section_gaya_gambar',
			array(
				'label' => esc_html__( 'Gambar', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'lebar_gambar',
			array(
				'label'      => esc_html__( 'Lebar Gambar', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array( 'px' => array( 'min' => 80, 'max' => 400 ), '%' => array( 'min' => 20, 'max' => 60 ) ),
				'default'    => array( 'size' => 150, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-kp__media' => 'flex: 0 0 {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'tinggi_gambar',
			array(
				'label'      => esc_html__( 'Tinggi Gambar', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 80, 'max' => 400 ) ),
				'default'    => array( 'size' => 130, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-kp__media' => 'height: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'radius_gambar',
			array(
				'label'      => esc_html__( 'Sudut Gambar', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'size' => 12, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-kp__media' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'warna_badge',
			array(
				'label'     => esc_html__( 'Warna Badge', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1f4b9c',
				'selectors' => array( '{{WRAPPER}} .wce-kp__badge' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_teks_badge',
			array(
				'label'     => esc_html__( 'Warna Teks Badge', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .wce-kp__badge' => 'color: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: TEKS ---------- */
		$this->start_controls_section(
			'section_gaya_teks',
			array(
				'label' => esc_html__( 'Teks', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'warna_judul',
			array(
				'label'     => esc_html__( 'Warna Judul', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1a1a1a',
				'selectors' => array( '{{WRAPPER}} .wce-kp__judul' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi_judul',
				'label'    => esc_html__( 'Tipografi Judul', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-kp__judul',
				'fields_options' => array(
					'font_weight' => array( 'default' => '700' ),
				),
			)
		);

		$this->add_control(
			'warna_meta',
			array(
				'label'     => esc_html__( 'Warna Meta (kategori/tanggal)', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#8a8f98',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .wce-kp__meta' => 'color: {{VALUE}};',
					'{{WRAPPER}} .wce-kp__tanggal' => 'color: {{VALUE}};',
					'{{WRAPPER}} .wce-kp__tanggal svg' => 'stroke: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi_meta',
				'label'    => esc_html__( 'Tipografi Meta', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-kp__meta, {{WRAPPER}} .wce-kp__tanggal',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$ada_link = ! empty( $s['link']['url'] );
		$tag      = $ada_link ? 'a' : 'div';

		$this->add_render_attribute( 'wrap', 'class', 'wce-kp' );
		if ( $ada_link ) {
			$this->add_link_attributes( 'wrap', $s['link'] );
			$this->add_render_attribute( 'wrap', 'class', 'wce-kp--link' );
		}

		$baris = ! empty( $s['batas_baris_judul'] ) ? (int) $s['batas_baris_judul'] : 2;
		$this->add_render_attribute( 'judul', 'class', 'wce-kp__judul' );
		$this->add_render_attribute( 'judul', 'style', '-webkit-line-clamp:' . $baris . ';' );

		$punya_meta = ( '' !== $s['kategori'] || '' !== $s['lokasi'] );
		?>
		<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( 'wrap' ); ?>>
			<div class="wce-kp__media">
				<?php if ( ! empty( $s['gambar']['url'] ) ) : ?>
					<img src="<?php echo esc_url( $s['gambar']['url'] ); ?>" alt="<?php echo esc_attr( $s['judul'] ); ?>" loading="lazy">
				<?php endif; ?>
				<?php if ( '' !== $s['badge'] ) : ?>
					<span class="wce-kp__badge"><?php echo esc_html( $s['badge'] ); ?></span>
				<?php endif; ?>
			</div>

			<div class="wce-kp__isi">
				<?php if ( '' !== $s['judul'] ) : ?>
					<h3 <?php $this->print_render_attribute_string( 'judul' ); ?>><?php echo esc_html( $s['judul'] ); ?></h3>
				<?php endif; ?>

				<?php if ( $punya_meta ) : ?>
					<div class="wce-kp__meta">
						<?php
						$bagian = array_filter( array( $s['kategori'], $s['lokasi'] ), 'strlen' );
						echo esc_html( implode( '  |  ', $bagian ) );
						?>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $s['tanggal'] ) : ?>
					<div class="wce-kp__tanggal">
						<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
							<rect x="3" y="4.5" width="18" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/>
							<line x1="3" y1="9" x2="21" y2="9" stroke="currentColor" stroke-width="1.8"/>
							<line x1="8" y1="2.5" x2="8" y2="6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
							<line x1="16" y1="2.5" x2="16" y2="6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
						</svg>
						<span><?php echo esc_html( $s['tanggal'] ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		</<?php echo esc_attr( $tag ); ?>>
		<?php
	}
}
