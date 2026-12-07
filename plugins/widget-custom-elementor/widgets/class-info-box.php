<?php
/**
 * Widget Elementor: Info Box.
 * Kotak info berwarna dengan ikon dan teks, mirip alert/notice.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Widget_Base;

class WCE_Info_Box extends Widget_Base {

	public function get_name() {
		return 'wce_info_box';
	}

	public function get_title() {
		return esc_html__( 'Info Box', 'widget-custom-elementor' );
	}

	public function get_icon() {
		return 'eicon-alert';
	}

	public function get_categories() {
		return array( 'widget-custom' );
	}

	public function get_keywords() {
		return array( 'info', 'box', 'alert', 'notice', 'catatan', 'sertifikat' );
	}

	public function get_style_depends() {
		return array( 'wce-info-box' );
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
				'default' => array( 'value' => 'fas fa-check-circle', 'library' => 'fa-solid' ),
			)
		);

		$this->add_control(
			'teks',
			array(
				'label'       => esc_html__( 'Teks', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => esc_html__( 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)', 'widget-custom-elementor' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link (opsional)', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://',
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: PRESET ---------- */
		$this->start_controls_section(
			'section_gaya',
			array(
				'label' => esc_html__( 'Gaya', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'preset',
			array(
				'label'   => esc_html__( 'Preset Warna', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'biru',
				'options' => array(
					'biru'   => esc_html__( 'Biru', 'widget-custom-elementor' ),
					'hijau'  => esc_html__( 'Hijau (sukses)', 'widget-custom-elementor' ),
					'kuning' => esc_html__( 'Kuning (peringatan)', 'widget-custom-elementor' ),
					'merah'  => esc_html__( 'Merah (penting)', 'widget-custom-elementor' ),
					'abu'    => esc_html__( 'Abu-abu (netral)', 'widget-custom-elementor' ),
					'custom' => esc_html__( 'Custom', 'widget-custom-elementor' ),
				),
			)
		);

		$this->add_control(
			'warna_latar',
			array(
				'label'     => esc_html__( 'Warna Latar', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .wce-ib' => '--wce-ib-bg: {{VALUE}};' ),
				'condition' => array( 'preset' => 'custom' ),
			)
		);

		$this->add_control(
			'warna_teks',
			array(
				'label'     => esc_html__( 'Warna Teks & Ikon', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .wce-ib' => '--wce-ib-color: {{VALUE}};' ),
				'condition' => array( 'preset' => 'custom' ),
			)
		);

		$this->add_control(
			'radius',
			array(
				'label'      => esc_html__( 'Sudut Melengkung', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'size' => 12, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-ib' => 'border-radius: {{SIZE}}{{UNIT}};' ),
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'padding',
			array(
				'label'      => esc_html__( 'Padding', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px' ),
				'default'    => array( 'top' => 20, 'right' => 24, 'bottom' => 20, 'left' => 24, 'unit' => 'px', 'isLinked' => true ),
				'selectors'  => array(
					'{{WRAPPER}} .wce-ib' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'ukuran_ikon',
			array(
				'label'      => esc_html__( 'Ukuran Ikon', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 12, 'max' => 48 ) ),
				'default'    => array( 'size' => 22, 'unit' => 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .wce-ib__ikon'     => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .wce-ib__ikon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi',
				'label'    => esc_html__( 'Tipografi', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-ib__teks',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$preset = $s['preset'];
		$ada_link = ! empty( $s['link']['url'] );

		$this->add_render_attribute( 'wrap', 'class', 'wce-ib wce-ib--' . esc_attr( $preset ) );

		if ( $ada_link ) {
			$tag = 'a';
			$this->add_link_attributes( 'wrap', $s['link'] );
		} else {
			$tag = 'div';
		}
		?>
		<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( 'wrap' ); ?>>
			<?php if ( ! empty( $s['ikon']['value'] ) ) : ?>
				<span class="wce-ib__ikon">
					<?php Icons_Manager::render_icon( $s['ikon'], array( 'aria-hidden' => 'true' ) ); ?>
				</span>
			<?php endif; ?>
			<span class="wce-ib__teks"><?php echo wp_kses_post( $s['teks'] ); ?></span>
		</<?php echo esc_attr( $tag ); ?>>
		<?php
	}
}
