<?php
/**
 * Widget Elementor: Icon Text.
 * Ikon di atas, satu baris teks di bawah. Tanpa kotak/border.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Widget_Base;

class WCE_Ikon_Teks extends Widget_Base {

	public function get_name() {
		return 'wce_ikon_teks';
	}

	public function get_title() {
		return esc_html__( 'Icon Text', 'widget-custom-elementor' );
	}

	public function get_icon() {
		return 'eicon-icon-box';
	}

	public function get_categories() {
		return array( 'widget-custom' );
	}

	public function get_keywords() {
		return array( 'ikon', 'icon', 'teks', 'text', 'tanggal', 'date' );
	}

	public function get_style_depends() {
		return array( 'wce-ikon-teks' );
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
				'default' => array( 'value' => 'far fa-calendar', 'library' => 'fa-regular' ),
			)
		);

		$this->add_control(
			'teks',
			array(
				'label'       => esc_html__( 'Teks', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( '2 - 4 September 2026', 'widget-custom-elementor' ),
				'label_block' => true,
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
				'selectors' => array( '{{WRAPPER}} .wce-it' => 'align-items: {{VALUE}}; text-align: {{VALUE}};' ),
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
				'default'   => '#8a8f98',
				'selectors' => array(
					'{{WRAPPER}} .wce-it__ikon'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .wce-it__ikon svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'ukuran_ikon',
			array(
				'label'      => esc_html__( 'Ukuran Ikon', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 12, 'max' => 80 ) ),
				'default'    => array( 'size' => 22, 'unit' => 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .wce-it__ikon'     => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .wce-it__ikon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'jarak',
			array(
				'label'      => esc_html__( 'Jarak ke Teks', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'size' => 8, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-it' => 'gap: {{SIZE}}{{UNIT}};' ),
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
			'warna_teks',
			array(
				'label'     => esc_html__( 'Warna Teks', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#8a8f98',
				'selectors' => array( '{{WRAPPER}} .wce-it__teks' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi',
				'label'    => esc_html__( 'Tipografi', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-it__teks',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$ada_link = ! empty( $s['link']['url'] );
		$tag      = $ada_link ? 'a' : 'div';

		$this->add_render_attribute( 'wrap', 'class', 'wce-it' );
		if ( $ada_link ) {
			$this->add_link_attributes( 'wrap', $s['link'] );
		}
		?>
		<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( 'wrap' ); ?>>
			<?php if ( ! empty( $s['ikon']['value'] ) ) : ?>
				<span class="wce-it__ikon">
					<?php Icons_Manager::render_icon( $s['ikon'], array( 'aria-hidden' => 'true' ) ); ?>
				</span>
			<?php endif; ?>
			<?php if ( '' !== $s['teks'] ) : ?>
				<span class="wce-it__teks"><?php echo esc_html( $s['teks'] ); ?></span>
			<?php endif; ?>
		</<?php echo esc_attr( $tag ); ?>>
		<?php
	}
}
