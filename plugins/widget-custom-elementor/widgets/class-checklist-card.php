<?php
/**
 * Widget Elementor: Checklist Card.
 * Kartu daftar item berikon centang. Judul opsional; bila diisi bisa dilipat.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

class WCE_Checklist_Card extends Widget_Base {

	public function get_name() {
		return 'wce_checklist_card';
	}

	public function get_title() {
		return esc_html__( 'Checklist Card', 'widget-custom-elementor' );
	}

	public function get_icon() {
		return 'eicon-check-circle';
	}

	public function get_categories() {
		return array( 'widget-custom' );
	}

	public function get_keywords() {
		return array( 'checklist', 'daftar', 'list', 'modul', 'kelompok', 'card' );
	}

	public function get_style_depends() {
		return array( 'wce-checklist-card' );
	}

	public function get_script_depends() {
		return array( 'wce-checklist-card' );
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
			'judul',
			array(
				'label'       => esc_html__( 'Judul (opsional)', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Kelompok Dasar', 'widget-custom-elementor' ),
				'label_block' => true,
				'description' => esc_html__( 'Kosongkan jika tidak ingin ada judul.', 'widget-custom-elementor' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'dapat_dilipat',
			array(
				'label'        => esc_html__( 'Dapat Dilipat', 'widget-custom-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Klik judul untuk buka/tutup. Hanya aktif jika ada judul.', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'terbuka_awal',
			array(
				'label'        => esc_html__( 'Terbuka di Awal', 'widget-custom-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'dapat_dilipat' => 'yes' ),
			)
		);

		$this->add_control(
			'ikon',
			array(
				'label'   => esc_html__( 'Ikon Item', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array( 'value' => 'far fa-check-circle', 'library' => 'fa-regular' ),
			)
		);

		$rep = new Repeater();
		$rep->add_control(
			'teks',
			array(
				'label'       => esc_html__( 'Teks', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Item daftar', 'widget-custom-elementor' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Daftar Item', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ teks }}}',
				'default'     => array(
					array( 'teks' => 'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)' ),
					array( 'teks' => 'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)' ),
					array( 'teks' => 'Prinsip Penerapan Faktor Jatuh (1JP)' ),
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
				'default'   => '#f7f8fa',
				'selectors' => array( '{{WRAPPER}} .wce-cl' => 'background-color: {{VALUE}};' ),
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
				'selectors'  => array( '{{WRAPPER}} .wce-cl' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'padding',
			array(
				'label'      => esc_html__( 'Padding', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px' ),
				'default'    => array( 'top' => 20, 'right' => 24, 'bottom' => 20, 'left' => 24, 'unit' => 'px', 'isLinked' => false ),
				'selectors'  => array(
					'{{WRAPPER}} .wce-cl' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'bayangan',
				'selector' => '{{WRAPPER}} .wce-cl',
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: JUDUL ---------- */
		$this->start_controls_section(
			'section_gaya_judul',
			array(
				'label'     => esc_html__( 'Judul', 'widget-custom-elementor' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'judul!' => '' ),
			)
		);

		$this->add_control(
			'warna_judul',
			array(
				'label'     => esc_html__( 'Warna Judul', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1a2b4a',
				'selectors' => array( '{{WRAPPER}} .wce-cl__judul' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_chevron',
			array(
				'label'     => esc_html__( 'Warna Panah', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1a2b4a',
				'selectors' => array( '{{WRAPPER}} .wce-cl__chevron' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi_judul',
				'label'    => esc_html__( 'Tipografi Judul', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-cl__judul',
				'fields_options' => array( 'font_weight' => array( 'default' => '600' ) ),
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: ITEM ---------- */
		$this->start_controls_section(
			'section_gaya_item',
			array(
				'label' => esc_html__( 'Item', 'widget-custom-elementor' ),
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
					'{{WRAPPER}} .wce-cl__ikon'     => 'color: {{VALUE}};',
					'{{WRAPPER}} .wce-cl__ikon svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'ukuran_ikon',
			array(
				'label'      => esc_html__( 'Ukuran Ikon', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 12, 'max' => 40 ) ),
				'default'    => array( 'size' => 18, 'unit' => 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .wce-cl__ikon'     => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .wce-cl__ikon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'warna_teks',
			array(
				'label'     => esc_html__( 'Warna Teks', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#4a5568',
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .wce-cl__item span' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi_teks',
				'label'    => esc_html__( 'Tipografi Teks', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-cl__item span',
			)
		);

		$this->add_responsive_control(
			'jarak_item',
			array(
				'label'      => esc_html__( 'Jarak Antar Item', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'size' => 16, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-cl__list' => 'gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['items'] ) ) {
			return;
		}

		$ada_judul = '' !== $s['judul'];
		$dilipat   = $ada_judul && 'yes' === $s['dapat_dilipat'];
		$terbuka   = ! $dilipat || 'yes' === $s['terbuka_awal'];

		$kelas = 'wce-cl';
		if ( $dilipat ) {
			$kelas .= ' wce-cl--lipat';
		}
		if ( ! $terbuka ) {
			$kelas .= ' is-tutup';
		}
		$id = 'wce-cl-' . $this->get_id();
		?>
		<div class="<?php echo esc_attr( $kelas ); ?>" id="<?php echo esc_attr( $id ); ?>">
			<?php if ( $ada_judul ) : ?>
				<?php if ( $dilipat ) : ?>
					<button type="button" class="wce-cl__judul-wrap" aria-expanded="<?php echo $terbuka ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $id ); ?>-isi">
						<span class="wce-cl__judul"><?php echo esc_html( $s['judul'] ); ?></span>
						<span class="wce-cl__chevron" aria-hidden="true">
							<svg viewBox="0 0 24 24"><path d="M6 15l6-6 6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</span>
					</button>
				<?php else : ?>
					<div class="wce-cl__judul-wrap">
						<span class="wce-cl__judul"><?php echo esc_html( $s['judul'] ); ?></span>
					</div>
				<?php endif; ?>
			<?php endif; ?>

			<div class="wce-cl__isi" id="<?php echo esc_attr( $id ); ?>-isi"<?php echo ( $dilipat && ! $terbuka ) ? ' hidden' : ''; ?>>
				<ul class="wce-cl__list">
					<?php foreach ( $s['items'] as $it ) : ?>
						<li class="wce-cl__item">
							<?php if ( ! empty( $s['ikon']['value'] ) ) : ?>
								<span class="wce-cl__ikon"><?php Icons_Manager::render_icon( $s['ikon'], array( 'aria-hidden' => 'true' ) ); ?></span>
							<?php endif; ?>
							<span><?php echo esc_html( $it['teks'] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
		<?php
	}
}
