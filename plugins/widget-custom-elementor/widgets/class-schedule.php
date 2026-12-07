<?php
/**
 * Widget Elementor: Schedule.
 * Tabel jadwal: baris header gelap + baris data. Jumlah kolom fleksibel.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class WCE_Schedule extends Widget_Base {

	public function get_name() {
		return 'wce_schedule';
	}

	public function get_title() {
		return esc_html__( 'Schedule', 'widget-custom-elementor' );
	}

	public function get_icon() {
		return 'eicon-table';
	}

	public function get_categories() {
		return array( 'widget-custom' );
	}

	public function get_keywords() {
		return array( 'schedule', 'jadwal', 'tabel', 'table', 'tanggal' );
	}

	public function get_style_depends() {
		return array( 'wce-schedule' );
	}

	protected function register_controls() {

		/* ---------- KOLOM ---------- */
		$this->start_controls_section(
			'section_kolom',
			array(
				'label' => esc_html__( 'Kolom', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$rep_kolom = new Repeater();
		$rep_kolom->add_control(
			'label',
			array(
				'label'   => esc_html__( 'Judul Kolom', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Kolom', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'kolom',
			array(
				'label'       => esc_html__( 'Daftar Kolom', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep_kolom->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => array(
					array( 'label' => 'Tanggal' ),
					array( 'label' => 'Tempat' ),
					array( 'label' => 'Kota' ),
				),
			)
		);

		$this->end_controls_section();

		/* ---------- BARIS ---------- */
		$this->start_controls_section(
			'section_baris',
			array(
				'label' => esc_html__( 'Baris Data', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$rep_baris = new Repeater();
		$rep_baris->add_control(
			'sel',
			array(
				'label'       => esc_html__( 'Isi Sel', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => '',
				'description' => esc_html__( 'Pisahkan tiap kolom dengan tanda | (pipa). Contoh: 12 - 16 Agustus 2026 | - | Yogyakarta', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'baris',
			array(
				'label'   => esc_html__( 'Daftar Baris', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::REPEATER,
				'fields'  => $rep_baris->get_controls(),
				'default' => array(
					array( 'sel' => '12 - 16 Agustus 2026 | - | Yogyakarta' ),
				),
			)
		);

		$this->add_control(
			'teks_kosong',
			array(
				'label'   => esc_html__( 'Teks untuk Sel Kosong', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '-',
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: HEADER ---------- */
		$this->start_controls_section(
			'section_gaya_header',
			array(
				'label' => esc_html__( 'Header', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'warna_header',
			array(
				'label'     => esc_html__( 'Warna Latar Header', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1a2240',
				'selectors' => array( '{{WRAPPER}} .wce-sch__head' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_teks_header',
			array(
				'label'     => esc_html__( 'Warna Teks Header', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .wce-sch__head .wce-sch__sel' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'radius_header',
			array(
				'label'      => esc_html__( 'Sudut Header', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 30 ) ),
				'default'    => array( 'size' => 10, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-sch__head' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'           => 'tipografi_header',
				'label'          => esc_html__( 'Tipografi Header', 'widget-custom-elementor' ),
				'selector'       => '{{WRAPPER}} .wce-sch__head .wce-sch__sel',
				'fields_options' => array( 'font_weight' => array( 'default' => '600' ) ),
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: BARIS ---------- */
		$this->start_controls_section(
			'section_gaya_baris',
			array(
				'label' => esc_html__( 'Baris', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'warna_baris',
			array(
				'label'     => esc_html__( 'Warna Latar Baris', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .wce-sch__row' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_baris_selang',
			array(
				'label'     => esc_html__( 'Warna Baris Selang-seling', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .wce-sch__row:nth-child(even)' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_teks_baris',
			array(
				'label'     => esc_html__( 'Warna Teks', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#5b616b',
				'selectors' => array( '{{WRAPPER}} .wce-sch__body .wce-sch__sel' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_garis',
			array(
				'label'     => esc_html__( 'Warna Garis', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#eceef1',
				'selectors' => array(
					'{{WRAPPER}} .wce-sch__body'   => 'border-color: {{VALUE}};',
					'{{WRAPPER}} .wce-sch__row + .wce-sch__row' => 'border-top-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'padding_sel',
			array(
				'label'      => esc_html__( 'Padding Sel', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px' ),
				'default'    => array( 'top' => 16, 'right' => 20, 'bottom' => 16, 'left' => 20, 'unit' => 'px', 'isLinked' => false ),
				'selectors'  => array(
					'{{WRAPPER}} .wce-sch__sel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi_baris',
				'label'    => esc_html__( 'Tipografi Baris', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-sch__body .wce-sch__sel',
			)
		);

		$this->end_controls_section();
	}

	private function pecah_sel( $teks ) {
		$bagian = explode( '|', (string) $teks );
		return array_map( 'trim', $bagian );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['kolom'] ) ) {
			return;
		}

		$jml    = count( $s['kolom'] );
		$kosong = '' !== $s['teks_kosong'] ? $s['teks_kosong'] : '';
		$gtc    = 'repeat(' . (int) $jml . ', 1fr)';
		?>
		<div class="wce-sch" style="--wce-sch-cols: <?php echo esc_attr( $gtc ); ?>;">
			<div class="wce-sch__head">
				<?php foreach ( $s['kolom'] as $k ) : ?>
					<div class="wce-sch__sel"><?php echo esc_html( $k['label'] ); ?></div>
				<?php endforeach; ?>
			</div>

			<?php if ( ! empty( $s['baris'] ) ) : ?>
				<div class="wce-sch__body">
					<?php foreach ( $s['baris'] as $b ) : ?>
						<?php $sel = $this->pecah_sel( $b['sel'] ); ?>
						<div class="wce-sch__row">
							<?php for ( $i = 0; $i < $jml; $i++ ) : ?>
								<?php $nilai = isset( $sel[ $i ] ) && '' !== $sel[ $i ] ? $sel[ $i ] : $kosong; ?>
								<div class="wce-sch__sel" data-label="<?php echo esc_attr( $s['kolom'][ $i ]['label'] ); ?>"><?php echo esc_html( $nilai ); ?></div>
							<?php endfor; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
