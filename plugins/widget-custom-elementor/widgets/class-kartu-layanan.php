<?php
/**
 * Widget Elementor: Kartu Layanan.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Icons_Manager;
use Elementor\Utils;
use Elementor\Widget_Base;

class WCE_Kartu_Layanan extends Widget_Base {

	public function get_name() {
		return 'wce_kartu_layanan';
	}

	public function get_title() {
		return esc_html__( 'Kartu Layanan', 'widget-custom-elementor' );
	}

	public function get_icon() {
		return 'eicon-info-box';
	}

	public function get_categories() {
		return array( 'widget-custom' );
	}

	public function get_keywords() {
		return array( 'kartu', 'layanan', 'service', 'card' );
	}

	public function get_style_depends() {
		return array( 'wce-kartu-layanan' );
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
			'jenis_media',
			array(
				'label'   => esc_html__( 'Tampilkan', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => array(
					'none'  => array( 'title' => esc_html__( 'Tidak ada', 'widget-custom-elementor' ), 'icon' => 'eicon-ban' ),
					'icon'  => array( 'title' => esc_html__( 'Ikon', 'widget-custom-elementor' ), 'icon' => 'eicon-star' ),
					'image' => array( 'title' => esc_html__( 'Gambar', 'widget-custom-elementor' ), 'icon' => 'eicon-image' ),
				),
				'default' => 'icon',
				'toggle'  => false,
			)
		);

		$this->add_control(
			'ikon',
			array(
				'label'     => esc_html__( 'Ikon', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => array( 'value' => 'fas fa-cogs', 'library' => 'fa-solid' ),
				'condition' => array( 'jenis_media' => 'icon' ),
			)
		);

		$this->add_control(
			'gambar',
			array(
				'label'     => esc_html__( 'Gambar', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::MEDIA,
				'default'   => array( 'url' => Utils::get_placeholder_image_src() ),
				'condition' => array( 'jenis_media' => 'image' ),
			)
		);

		$this->add_control(
			'judul',
			array(
				'label'       => esc_html__( 'Judul', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Maintenance Mesin', 'widget-custom-elementor' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'deskripsi',
			array(
				'label'   => esc_html__( 'Deskripsi', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Perawatan dan perbaikan mesin industri oleh teknisi berpengalaman.', 'widget-custom-elementor' ),
				'rows'    => 4,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'teks_tombol',
			array(
				'label'   => esc_html__( 'Teks Tombol', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Selengkapnya', 'widget-custom-elementor' ),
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
					'left'   => array( 'title' => esc_html__( 'Kiri', 'widget-custom-elementor' ), 'icon' => 'eicon-text-align-left' ),
					'center' => array( 'title' => esc_html__( 'Tengah', 'widget-custom-elementor' ), 'icon' => 'eicon-text-align-center' ),
					'right'  => array( 'title' => esc_html__( 'Kanan', 'widget-custom-elementor' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .wce-kartu' => 'text-align: {{VALUE}};',
				),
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
				'selectors' => array( '{{WRAPPER}} .wce-kartu' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'padding',
			array(
				'label'      => esc_html__( 'Padding', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .wce-kartu' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'radius',
			array(
				'label'      => esc_html__( 'Sudut Melengkung', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'selectors'  => array( '{{WRAPPER}} .wce-kartu' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'bayangan',
				'selector' => '{{WRAPPER}} .wce-kartu',
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: IKON ---------- */
		$this->start_controls_section(
			'section_gaya_ikon',
			array(
				'label'     => esc_html__( 'Ikon / Gambar', 'widget-custom-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'jenis_media!' => 'none' ),
			)
		);

		$this->add_control(
			'warna_ikon',
			array(
				'label'     => esc_html__( 'Warna Ikon', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .wce-kartu__ikon'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .wce-kartu__ikon svg' => 'fill: {{VALUE}};',
				),
				'condition' => array( 'jenis_media' => 'icon' ),
			)
		);

		$this->add_responsive_control(
			'ukuran_ikon',
			array(
				'label'      => esc_html__( 'Ukuran', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 16, 'max' => 400 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .wce-kartu__ikon'        => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .wce-kartu__ikon svg'    => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .wce-kartu__gambar img'  => 'width: {{SIZE}}{{UNIT}};',
				),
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
				'selectors' => array( '{{WRAPPER}} .wce-kartu__judul' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi_judul',
				'label'    => esc_html__( 'Tipografi Judul', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-kartu__judul',
			)
		);

		$this->add_control(
			'warna_deskripsi',
			array(
				'label'     => esc_html__( 'Warna Deskripsi', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .wce-kartu__deskripsi' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi_deskripsi',
				'label'    => esc_html__( 'Tipografi Deskripsi', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-kartu__deskripsi',
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: TOMBOL ---------- */
		$this->start_controls_section(
			'section_gaya_tombol',
			array(
				'label'     => esc_html__( 'Tombol', 'widget-custom-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'teks_tombol!' => '' ),
			)
		);

		$this->add_control(
			'warna_teks_tombol',
			array(
				'label'     => esc_html__( 'Warna Teks', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .wce-kartu__tombol' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_latar_tombol',
			array(
				'label'     => esc_html__( 'Warna Latar', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .wce-kartu__tombol' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi_tombol',
				'selector' => '{{WRAPPER}} .wce-kartu__tombol',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$ada_link = ! empty( $s['link']['url'] );
		if ( $ada_link ) {
			$this->add_link_attributes( 'tombol', $s['link'] );
		}
		$this->add_render_attribute( 'tombol', 'class', 'wce-kartu__tombol' );

		$this->add_inline_editing_attributes( 'judul', 'none' );
		$this->add_render_attribute( 'judul', 'class', 'wce-kartu__judul' );
		$this->add_inline_editing_attributes( 'deskripsi', 'basic' );
		$this->add_render_attribute( 'deskripsi', 'class', 'wce-kartu__deskripsi' );
		?>
		<div class="wce-kartu">
			<?php if ( 'icon' === $s['jenis_media'] && ! empty( $s['ikon']['value'] ) ) : ?>
				<div class="wce-kartu__ikon">
					<?php Icons_Manager::render_icon( $s['ikon'], array( 'aria-hidden' => 'true' ) ); ?>
				</div>
			<?php elseif ( 'image' === $s['jenis_media'] && ! empty( $s['gambar']['url'] ) ) : ?>
				<div class="wce-kartu__gambar">
					<img src="<?php echo esc_url( $s['gambar']['url'] ); ?>" alt="<?php echo esc_attr( $s['judul'] ); ?>" loading="lazy">
				</div>
			<?php endif; ?>

			<?php if ( '' !== $s['judul'] ) : ?>
				<h3 <?php $this->print_render_attribute_string( 'judul' ); ?>><?php echo esc_html( $s['judul'] ); ?></h3>
			<?php endif; ?>

			<?php if ( '' !== $s['deskripsi'] ) : ?>
				<div <?php $this->print_render_attribute_string( 'deskripsi' ); ?>><?php echo wp_kses_post( $s['deskripsi'] ); ?></div>
			<?php endif; ?>

			<?php if ( '' !== $s['teks_tombol'] ) : ?>
				<?php if ( $ada_link ) : ?>
					<a <?php $this->print_render_attribute_string( 'tombol' ); ?>><?php echo esc_html( $s['teks_tombol'] ); ?></a>
				<?php else : ?>
					<span <?php $this->print_render_attribute_string( 'tombol' ); ?>><?php echo esc_html( $s['teks_tombol'] ); ?></span>
				<?php endif; ?>
			<?php endif; ?>
		</div>
		<?php
	}
}
