<?php
/**
 * Widget Elementor: Step Progress.
 * Progress bar bertahap (segmen) + label kiri & kanan.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class WCE_Step_Progress extends Widget_Base {

	public function get_name() {
		return 'wce_step_progress';
	}

	public function get_title() {
		return esc_html__( 'Step Progress', 'widget-custom-elementor' );
	}

	public function get_icon() {
		return 'eicon-skill-bar';
	}

	public function get_categories() {
		return array( 'widget-custom' );
	}

	public function get_keywords() {
		return array( 'progress', 'step', 'langkah', 'bar', 'tahap' );
	}

	public function get_style_depends() {
		return array( 'wce-step-progress' );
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

		$rep = new Repeater();
		$rep->add_control(
			'nama',
			array(
				'label'   => esc_html__( 'Nama Langkah', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Langkah', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'langkah',
			array(
				'label'       => esc_html__( 'Daftar Langkah', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ nama }}}',
				'default'     => array(
					array( 'nama' => 'Kebutuhan Pelatihan' ),
					array( 'nama' => 'Data Peserta' ),
					array( 'nama' => 'Konfirmasi' ),
				),
			)
		);

		$this->add_control(
			'aktif',
			array(
				'label'       => esc_html__( 'Langkah Aktif', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'default'     => 1,
				'description' => esc_html__( 'Langkah ke berapa yang sedang berjalan.', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'tampil_label',
			array(
				'label'        => esc_html__( 'Tampilkan Label', 'widget-custom-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'template_kiri',
			array(
				'label'       => esc_html__( 'Teks Kiri', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Langkah {current} dari {total}', 'widget-custom-elementor' ),
				'label_block' => true,
				'description' => esc_html__( '{current} = langkah aktif, {total} = jumlah langkah.', 'widget-custom-elementor' ),
				'condition'   => array( 'tampil_label' => 'yes' ),
			)
		);

		$this->add_control(
			'teks_kanan',
			array(
				'label'       => esc_html__( 'Teks Kanan', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
				'description' => esc_html__( 'Kosongkan untuk memakai nama langkah aktif.', 'widget-custom-elementor' ),
				'condition'   => array( 'tampil_label' => 'yes' ),
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: BAR ---------- */
		$this->start_controls_section(
			'section_gaya_bar',
			array(
				'label' => esc_html__( 'Bar', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'warna_selesai',
			array(
				'label'     => esc_html__( 'Warna Segmen Selesai', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#4caf50',
				'selectors' => array( '{{WRAPPER}} .wce-sp__seg.is-selesai' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_sisa',
			array(
				'label'     => esc_html__( 'Warna Segmen Sisa', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#e3e6eb',
				'selectors' => array( '{{WRAPPER}} .wce-sp__seg' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'tinggi',
			array(
				'label'      => esc_html__( 'Tinggi Bar', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 4, 'max' => 30 ) ),
				'default'    => array( 'size' => 8, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-sp__seg' => 'height: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'radius',
			array(
				'label'      => esc_html__( 'Sudut Segmen', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 20 ) ),
				'default'    => array( 'size' => 8, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-sp__seg' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'jarak_segmen',
			array(
				'label'      => esc_html__( 'Jarak Antar Segmen', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 24 ) ),
				'default'    => array( 'size' => 10, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-sp__bar' => 'gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: LABEL ---------- */
		$this->start_controls_section(
			'section_gaya_label',
			array(
				'label'     => esc_html__( 'Label', 'widget-custom-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'tampil_label' => 'yes' ),
			)
		);

		$this->add_control(
			'warna_label',
			array(
				'label'     => esc_html__( 'Warna Teks', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#8a8f98',
				'selectors' => array( '{{WRAPPER}} .wce-sp__labels' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'jarak_label',
			array(
				'label'      => esc_html__( 'Jarak Bar ke Label', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'size' => 12, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-sp__labels' => 'margin-top: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi_label',
				'label'    => esc_html__( 'Tipografi', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-sp__labels',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['langkah'] ) ) {
			return;
		}

		$total = count( $s['langkah'] );
		$aktif = max( 1, min( (int) $s['aktif'], $total ) );

		$teks_kiri = str_replace(
			array( '{current}', '{total}' ),
			array( $aktif, $total ),
			$s['template_kiri']
		);

		$teks_kanan = '' !== $s['teks_kanan']
			? $s['teks_kanan']
			: $s['langkah'][ $aktif - 1 ]['nama'];
		?>
		<div class="wce-sp">
			<div class="wce-sp__bar">
				<?php for ( $i = 1; $i <= $total; $i++ ) : ?>
					<span class="wce-sp__seg<?php echo $i <= $aktif ? ' is-selesai' : ''; ?>"></span>
				<?php endfor; ?>
			</div>

			<?php if ( 'yes' === $s['tampil_label'] ) : ?>
				<div class="wce-sp__labels">
					<span class="wce-sp__kiri"><?php echo esc_html( $teks_kiri ); ?></span>
					<span class="wce-sp__kanan"><?php echo esc_html( $teks_kanan ); ?></span>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
