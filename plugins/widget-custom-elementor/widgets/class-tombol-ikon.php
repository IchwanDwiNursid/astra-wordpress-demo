<?php
/**
 * Widget Elementor: Tombol Ikon.
 * Tombol vertikal: ikon di atas, keterangan di bawah.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Icons_Manager;
use Elementor\Widget_Base;

class WCE_Tombol_Ikon extends Widget_Base {

	public function get_name() {
		return 'wce_tombol_ikon';
	}

	public function get_title() {
		return esc_html__( 'Button with Icon', 'widget-custom-elementor' );
	}

	public function get_icon() {
		return 'eicon-button';
	}

	public function get_categories() {
		return array( 'widget-custom' );
	}

	public function get_keywords() {
		return array( 'tombol', 'button', 'ikon', 'icon', 'fitur', 'feature' );
	}

	public function get_style_depends() {
		return array( 'wce-tombol-ikon' );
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
			'ikon',
			array(
				'label'   => esc_html__( 'Ikon', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array( 'value' => 'fas fa-file-alt', 'library' => 'fa-solid' ),
			)
		);

		$this->add_control(
			'judul',
			array(
				'label'       => esc_html__( 'Judul', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Silabus', 'widget-custom-elementor' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'keterangan',
			array(
				'label'   => esc_html__( 'Keterangan', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => esc_html__( 'Unduh silabus pelatihan', 'widget-custom-elementor' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://',
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_responsive_control(
			'perataan',
			array(
				'label'     => esc_html__( 'Perataan', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array( 'title' => esc_html__( 'Kiri', 'widget-custom-elementor' ), 'icon' => 'eicon-text-align-left' ),
					'center'     => array( 'title' => esc_html__( 'Tengah', 'widget-custom-elementor' ), 'icon' => 'eicon-text-align-center' ),
					'flex-end'   => array( 'title' => esc_html__( 'Kanan', 'widget-custom-elementor' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default'   => 'center',
				'selectors' => array( '{{WRAPPER}} .wce-ti-wrap' => 'justify-content: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: TOMBOL ---------- */
		$this->start_controls_section(
			'section_gaya_tombol',
			array(
				'label' => esc_html__( 'Tombol', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'warna_latar',
			array(
				'label'     => esc_html__( 'Warna Latar', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .wce-ti' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_latar_hover',
			array(
				'label'     => esc_html__( 'Warna Latar (hover)', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#f0f4ff',
				'selectors' => array( '{{WRAPPER}} .wce-ti:hover' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_border',
			array(
				'label'     => esc_html__( 'Warna Garis', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#e3e6eb',
				'selectors' => array( '{{WRAPPER}} .wce-ti' => 'border-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'radius',
			array(
				'label'      => esc_html__( 'Sudut Melengkung', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'size' => 14, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-ti' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'lebar',
			array(
				'label'      => esc_html__( 'Lebar', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array( 'px' => array( 'min' => 80, 'max' => 400 ), '%' => array( 'min' => 10, 'max' => 100 ) ),
				'selectors'  => array( '{{WRAPPER}} .wce-ti' => 'width: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'padding',
			array(
				'label'      => esc_html__( 'Padding', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px' ),
				'default'    => array( 'top' => 24, 'right' => 20, 'bottom' => 24, 'left' => 20, 'unit' => 'px', 'isLinked' => false ),
				'selectors'  => array(
					'{{WRAPPER}} .wce-ti' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'bayangan',
				'selector' => '{{WRAPPER}} .wce-ti',
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: IKON ---------- */
		$this->start_controls_section(
			'section_gaya_ikon',
			array(
				'label' => esc_html__( 'Ikon', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'warna_ikon',
			array(
				'label'     => esc_html__( 'Warna Ikon', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1f4b9c',
				'selectors' => array(
					'{{WRAPPER}} .wce-ti__ikon'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .wce-ti__ikon svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'warna_bg_ikon',
			array(
				'label'     => esc_html__( 'Warna Latar Ikon', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .wce-ti__ikon' => 'background-color: {{VALUE}};' ),
				'description' => esc_html__( 'Kosongkan untuk tanpa latar.', 'widget-custom-elementor' ),
			)
		);

		$this->add_responsive_control(
			'ukuran_ikon',
			array(
				'label'      => esc_html__( 'Ukuran Ikon', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 16, 'max' => 80 ) ),
				'default'    => array( 'size' => 36, 'unit' => 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .wce-ti__ikon'     => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .wce-ti__ikon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'padding_ikon',
			array(
				'label'      => esc_html__( 'Padding Ikon', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'size' => 14, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-ti__ikon' => 'padding: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'radius_ikon',
			array(
				'label'      => esc_html__( 'Sudut Ikon', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ), '%' => array( 'min' => 0, 'max' => 50 ) ),
				'default'    => array( 'size' => 50, 'unit' => '%' ),
				'selectors'  => array( '{{WRAPPER}} .wce-ti__ikon' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'jarak_ikon',
			array(
				'label'      => esc_html__( 'Jarak ke Judul', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'size' => 14, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-ti__ikon' => 'margin-bottom: {{SIZE}}{{UNIT}};' ),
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
				'selectors' => array( '{{WRAPPER}} .wce-ti__judul' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi_judul',
				'label'    => esc_html__( 'Tipografi Judul', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-ti__judul',
			)
		);

		$this->add_control(
			'warna_keterangan',
			array(
				'label'     => esc_html__( 'Warna Keterangan', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#8a8f98',
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .wce-ti__ket' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi_ket',
				'label'    => esc_html__( 'Tipografi Keterangan', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-ti__ket',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$ada_link = ! empty( $s['link']['url'] );
		$tag      = $ada_link ? 'a' : 'div';

		$this->add_render_attribute( 'wrap', 'class', 'wce-ti' );
		if ( $ada_link ) {
			$this->add_link_attributes( 'wrap', $s['link'] );
		}
		?>
		<div class="wce-ti-wrap">
			<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( 'wrap' ); ?>>
				<?php if ( ! empty( $s['ikon']['value'] ) ) : ?>
					<span class="wce-ti__ikon">
						<?php Icons_Manager::render_icon( $s['ikon'], array( 'aria-hidden' => 'true' ) ); ?>
					</span>
				<?php endif; ?>

				<?php if ( '' !== $s['judul'] ) : ?>
					<span class="wce-ti__judul"><?php echo esc_html( $s['judul'] ); ?></span>
				<?php endif; ?>

				<?php if ( '' !== $s['keterangan'] ) : ?>
					<span class="wce-ti__ket"><?php echo esc_html( $s['keterangan'] ); ?></span>
				<?php endif; ?>
			</<?php echo esc_attr( $tag ); ?>>
		</div>
		<?php
	}
}
