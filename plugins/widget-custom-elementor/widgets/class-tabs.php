<?php
/**
 * Widget Elementor: Tabs.
 * Tab horizontal bergaya garis-bawah; isi berganti saat tab diklik.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class WCE_Tabs extends Widget_Base {

	public function get_name() {
		return 'wce_tabs';
	}

	public function get_title() {
		return esc_html__( 'Tabs', 'widget-custom-elementor' );
	}

	public function get_icon() {
		return 'eicon-tabs';
	}

	public function get_categories() {
		return array( 'widget-custom' );
	}

	public function get_keywords() {
		return array( 'tabs', 'tab', 'overview', 'kurikulum' );
	}

	public function get_style_depends() {
		return array( 'wce-tabs' );
	}

	public function get_script_depends() {
		return array( 'wce-tabs' );
	}

	protected function register_controls() {

		/* ---------- KONTEN ---------- */
		$this->start_controls_section(
			'section_konten',
			array(
				'label' => esc_html__( 'Tab', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$rep = new Repeater();
		$rep->add_control(
			'judul',
			array(
				'label'   => esc_html__( 'Judul Tab', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Tab', 'widget-custom-elementor' ),
				'dynamic' => array( 'active' => true ),
			)
		);
		$rep->add_control(
			'isi',
			array(
				'label'   => esc_html__( 'Isi', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'Tulis isi tab di sini.', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'tabs',
			array(
				'label'       => esc_html__( 'Daftar Tab', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ judul }}}',
				'default'     => array(
					array( 'judul' => 'Overview', 'isi' => '' ),
					array( 'judul' => 'Kurikulum', 'isi' => '' ),
					array( 'judul' => 'Persyaratan', 'isi' => '' ),
					array( 'judul' => 'Fasilitas', 'isi' => '' ),
					array( 'judul' => 'Training Method', 'isi' => '' ),
					array( 'judul' => 'Jadwal', 'isi' => '' ),
				),
			)
		);

		$this->add_responsive_control(
			'perataan_tab',
			array(
				'label'     => esc_html__( 'Perataan Tab', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start'    => array( 'title' => esc_html__( 'Kiri', 'widget-custom-elementor' ), 'icon' => 'eicon-text-align-left' ),
					'center'        => array( 'title' => esc_html__( 'Tengah', 'widget-custom-elementor' ), 'icon' => 'eicon-text-align-center' ),
					'flex-end'      => array( 'title' => esc_html__( 'Kanan', 'widget-custom-elementor' ), 'icon' => 'eicon-text-align-right' ),
					'space-between' => array( 'title' => esc_html__( 'Rata', 'widget-custom-elementor' ), 'icon' => 'eicon-justify-space-between-h' ),
				),
				'default'   => 'flex-start',
				'selectors' => array( '{{WRAPPER}} .wce-tabs__nav' => 'justify-content: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: TAB ---------- */
		$this->start_controls_section(
			'section_gaya_tab',
			array(
				'label' => esc_html__( 'Tab', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'warna_tab',
			array(
				'label'     => esc_html__( 'Warna Tab', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1a1a1a',
				'selectors' => array( '{{WRAPPER}} .wce-tabs__tab' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_tab_aktif',
			array(
				'label'     => esc_html__( 'Warna Tab Aktif', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1f4b9c',
				'selectors' => array(
					'{{WRAPPER}} .wce-tabs__tab.is-aktif'       => 'color: {{VALUE}};',
					'{{WRAPPER}} .wce-tabs__tab.is-aktif::after' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'warna_garis_bawah',
			array(
				'label'     => esc_html__( 'Warna Garis Bawah', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#e3e6eb',
				'selectors' => array( '{{WRAPPER}} .wce-tabs__nav' => 'border-bottom-color: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'jarak_tab',
			array(
				'label'      => esc_html__( 'Jarak Antar Tab', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'    => array( 'size' => 36, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-tabs__nav' => 'gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'padding_bawah_tab',
			array(
				'label'      => esc_html__( 'Jarak Teks ke Garis', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'size' => 14, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-tabs__tab' => 'padding-bottom: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'tebal_garis_aktif',
			array(
				'label'      => esc_html__( 'Tebal Garis Aktif', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 1, 'max' => 8 ) ),
				'default'    => array( 'size' => 3, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-tabs__tab::after' => 'height: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi_tab',
				'label'    => esc_html__( 'Tipografi Tab', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-tabs__tab',
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: ISI ---------- */
		$this->start_controls_section(
			'section_gaya_isi',
			array(
				'label' => esc_html__( 'Isi', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'warna_isi',
			array(
				'label'     => esc_html__( 'Warna Teks Isi', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .wce-tabs__panel' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'padding_isi',
			array(
				'label'      => esc_html__( 'Padding Isi', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px' ),
				'default'    => array( 'top' => 24, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px', 'isLinked' => false ),
				'selectors'  => array(
					'{{WRAPPER}} .wce-tabs__panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi_isi',
				'label'    => esc_html__( 'Tipografi Isi', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-tabs__panel',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['tabs'] ) ) {
			return;
		}

		$id = 'wce-tabs-' . $this->get_id();
		?>
		<div class="wce-tabs" id="<?php echo esc_attr( $id ); ?>">
			<div class="wce-tabs__nav" role="tablist">
				<?php foreach ( $s['tabs'] as $i => $t ) : ?>
					<button type="button"
						class="wce-tabs__tab<?php echo 0 === $i ? ' is-aktif' : ''; ?>"
						role="tab"
						aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
						data-index="<?php echo esc_attr( $i ); ?>">
						<?php echo esc_html( $t['judul'] ); ?>
					</button>
				<?php endforeach; ?>
			</div>
			<div class="wce-tabs__panels">
				<?php foreach ( $s['tabs'] as $i => $t ) : ?>
					<div class="wce-tabs__panel<?php echo 0 === $i ? ' is-aktif' : ''; ?>"
						role="tabpanel"
						data-index="<?php echo esc_attr( $i ); ?>"
						<?php echo 0 === $i ? '' : 'hidden'; ?>>
						<?php echo wp_kses_post( $t['isi'] ); ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
