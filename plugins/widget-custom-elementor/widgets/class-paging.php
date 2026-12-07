<?php
/**
 * Widget Elementor: Paging.
 * Tombol halaman bulat: ‹ 1 2 3 4 5 ›
 *
 * Mode "kartu": membagi widget Kartu Pelatihan di halaman yang sama per N kartu (JavaScript).
 * Mode "url"  : membuat link ?halaman=N untuk halaman hasil di server.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

class WCE_Paging extends Widget_Base {

	public function get_name() {
		return 'wce_paging';
	}

	public function get_title() {
		return esc_html__( 'Paging', 'widget-custom-elementor' );
	}

	public function get_icon() {
		return 'eicon-post-navigation';
	}

	public function get_categories() {
		return array( 'widget-custom' );
	}

	public function get_keywords() {
		return array( 'paging', 'pagination', 'halaman', 'nomor' );
	}

	public function get_style_depends() {
		return array( 'wce-paging' );
	}

	public function get_script_depends() {
		return array( 'wce-paging' );
	}

	protected function register_controls() {

		/* ---------- PENGATURAN ---------- */
		$this->start_controls_section(
			'section_pengaturan',
			array(
				'label' => esc_html__( 'Pengaturan', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'mode',
			array(
				'label'   => esc_html__( 'Mode', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'kartu',
				'options' => array(
					'kartu' => esc_html__( 'Bagi Kartu Pelatihan di halaman ini', 'widget-custom-elementor' ),
					'url'   => esc_html__( 'Link URL (manual)', 'widget-custom-elementor' ),
				),
			)
		);

		$this->add_control(
			'per_halaman',
			array(
				'label'     => esc_html__( 'Kartu per Halaman', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 100,
				'default'   => 6,
				'condition' => array( 'mode' => 'kartu' ),
			)
		);

		$this->add_control(
			'target',
			array(
				'label'       => esc_html__( 'Elemen yang Dibagi (CSS selector)', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '.elementor-widget-wce_kartu_pelatihan',
				'label_block' => true,
				'description' => esc_html__( 'Biarkan default untuk membagi widget Kartu Pelatihan.', 'widget-custom-elementor' ),
				'condition'   => array( 'mode' => 'kartu' ),
			)
		);

		$this->add_control(
			'gulir_ke_atas',
			array(
				'label'        => esc_html__( 'Gulir ke kartu pertama saat ganti halaman', 'widget-custom-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'mode' => 'kartu' ),
			)
		);

		$this->add_control(
			'total_halaman',
			array(
				'label'     => esc_html__( 'Total Halaman', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'default'   => 5,
				'condition' => array( 'mode' => 'url' ),
			)
		);

		$this->add_control(
			'param',
			array(
				'label'       => esc_html__( 'Nama Parameter URL', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'halaman',
				'description' => esc_html__( 'Link jadi ?halaman=2. Parameter lain (cari, filter) tetap dibawa.', 'widget-custom-elementor' ),
				'condition'   => array( 'mode' => 'url' ),
			)
		);

		$this->add_responsive_control(
			'perataan',
			array(
				'label'     => esc_html__( 'Perataan', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::CHOOSE,
				'separator' => 'before',
				'options'   => array(
					'flex-start' => array( 'title' => esc_html__( 'Kiri', 'widget-custom-elementor' ), 'icon' => 'eicon-text-align-left' ),
					'center'     => array( 'title' => esc_html__( 'Tengah', 'widget-custom-elementor' ), 'icon' => 'eicon-text-align-center' ),
					'flex-end'   => array( 'title' => esc_html__( 'Kanan', 'widget-custom-elementor' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default'   => 'flex-start',
				'selectors' => array( '{{WRAPPER}} .wce-paging' => 'justify-content: {{VALUE}};' ),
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
				'label'     => esc_html__( 'Warna Aktif & Panah', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .wce-paging' => '--wce-pg-utama: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_teks',
			array(
				'label'     => esc_html__( 'Warna Angka', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .wce-paging' => '--wce-pg-teks: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_garis',
			array(
				'label'     => esc_html__( 'Warna Garis', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .wce-paging' => '--wce-pg-garis: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'ukuran',
			array(
				'label'      => esc_html__( 'Ukuran Tombol', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 24, 'max' => 64 ) ),
				'selectors'  => array( '{{WRAPPER}} .wce-paging' => '--wce-pg-ukuran: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'jarak',
			array(
				'label'      => esc_html__( 'Jarak Antar Tombol', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 24 ) ),
				'selectors'  => array( '{{WRAPPER}} .wce-paging' => 'gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi',
				'selector' => '{{WRAPPER}} .wce-paging__item',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Daftar halaman yang ditampilkan, dengan "…" bila halaman banyak.
	 * Contoh (12 halaman, aktif 6): 1 … 5 6 7 … 12
	 */
	public static function daftar_halaman( $aktif, $total ) {
		if ( $total <= 7 ) {
			return range( 1, $total );
		}
		$hasil = array( 1 );
		$mulai = max( 2, $aktif - 1 );
		$akhir = min( $total - 1, $aktif + 1 );
		if ( $aktif <= 3 ) {
			$mulai = 2;
			$akhir = 4;
		} elseif ( $aktif >= $total - 2 ) {
			$mulai = $total - 3;
			$akhir = $total - 1;
		}
		if ( $mulai > 2 ) {
			$hasil[] = '…';
		}
		for ( $i = $mulai; $i <= $akhir; $i++ ) {
			$hasil[] = $i;
		}
		if ( $akhir < $total - 1 ) {
			$hasil[] = '…';
		}
		$hasil[] = $total;
		return $hasil;
	}

	private function panah( $arah ) {
		$d = 'kiri' === $arah ? 'M15 6l-6 6 6 6' : 'M9 6l6 6-6 6';
		return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' . $d . '" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	}

	protected function render() {
		$s    = $this->get_settings_for_display();
		$mode = 'url' === $s['mode'] ? 'url' : 'kartu';

		if ( 'kartu' === $mode ) {
			$per = max( 1, (int) $s['per_halaman'] );
			?>
			<nav class="wce-paging" aria-label="<?php esc_attr_e( 'Navigasi halaman', 'widget-custom-elementor' ); ?>"
				data-mode="kartu"
				data-per="<?php echo esc_attr( $per ); ?>"
				data-target="<?php echo esc_attr( $s['target'] ); ?>"
				data-gulir="<?php echo 'yes' === $s['gulir_ke_atas'] ? '1' : '0'; ?>">
				<?php // Pratinjau di editor; di situs, isi ini dibuat ulang oleh JavaScript. ?>
				<span class="wce-paging__item wce-paging__panah is-nonaktif"><?php echo $this->panah( 'kiri' ); // phpcs:ignore ?></span>
				<span class="wce-paging__item is-aktif">1</span>
				<span class="wce-paging__item">2</span>
				<span class="wce-paging__item">3</span>
				<span class="wce-paging__item wce-paging__panah"><?php echo $this->panah( 'kanan' ); // phpcs:ignore ?></span>
			</nav>
			<?php
			return;
		}

		/* ---- Mode URL ---- */
		$param = ! empty( $s['param'] ) ? sanitize_key( $s['param'] ) : 'halaman';
		$total = max( 1, (int) $s['total_halaman'] );
		$aktif = isset( $_GET[ $param ] ) ? absint( $_GET[ $param ] ) : 1; // phpcs:ignore WordPress.Security.NonceVerification
		$aktif = min( max( 1, $aktif ), $total );

		$link = function ( $n ) use ( $param ) {
			return esc_url( 1 === $n ? remove_query_arg( $param ) : add_query_arg( $param, $n ) );
		};
		?>
		<nav class="wce-paging" aria-label="<?php esc_attr_e( 'Navigasi halaman', 'widget-custom-elementor' ); ?>" data-mode="url">
			<?php if ( $aktif > 1 ) : ?>
				<a class="wce-paging__item wce-paging__panah" href="<?php echo $link( $aktif - 1 ); // phpcs:ignore ?>" aria-label="<?php esc_attr_e( 'Sebelumnya', 'widget-custom-elementor' ); ?>"><?php echo $this->panah( 'kiri' ); // phpcs:ignore ?></a>
			<?php else : ?>
				<span class="wce-paging__item wce-paging__panah is-nonaktif" aria-hidden="true"><?php echo $this->panah( 'kiri' ); // phpcs:ignore ?></span>
			<?php endif; ?>

			<?php foreach ( self::daftar_halaman( $aktif, $total ) as $n ) : ?>
				<?php if ( '…' === $n ) : ?>
					<span class="wce-paging__titik" aria-hidden="true">…</span>
				<?php elseif ( $n === $aktif ) : ?>
					<span class="wce-paging__item is-aktif" aria-current="page"><?php echo (int) $n; ?></span>
				<?php else : ?>
					<a class="wce-paging__item" href="<?php echo $link( $n ); // phpcs:ignore ?>"><?php echo (int) $n; ?></a>
				<?php endif; ?>
			<?php endforeach; ?>

			<?php if ( $aktif < $total ) : ?>
				<a class="wce-paging__item wce-paging__panah" href="<?php echo $link( $aktif + 1 ); // phpcs:ignore ?>" aria-label="<?php esc_attr_e( 'Berikutnya', 'widget-custom-elementor' ); ?>"><?php echo $this->panah( 'kanan' ); // phpcs:ignore ?></a>
			<?php else : ?>
				<span class="wce-paging__item wce-paging__panah is-nonaktif" aria-hidden="true"><?php echo $this->panah( 'kanan' ); // phpcs:ignore ?></span>
			<?php endif; ?>
		</nav>
		<?php
	}
}
