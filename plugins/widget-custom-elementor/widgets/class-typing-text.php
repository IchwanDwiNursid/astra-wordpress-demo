<?php
/**
 * Widget Elementor: Typing Text.
 * Teks dengan efek mengetik yang berganti-ganti (typewriter).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class WCE_Typing_Text extends Widget_Base {

	public function get_name() {
		return 'wce_typing_text';
	}

	public function get_title() {
		return esc_html__( 'Typing Text', 'widget-custom-elementor' );
	}

	public function get_icon() {
		return 'eicon-animation-text';
	}

	public function get_categories() {
		return array( 'widget-custom' );
	}

	public function get_keywords() {
		return array( 'typing', 'typewriter', 'mengetik', 'animasi', 'teks' );
	}

	public function get_style_depends() {
		return array( 'wce-typing-text' );
	}

	public function get_script_depends() {
		return array( 'wce-typing-text' );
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
			'teks_sebelum',
			array(
				'label'       => esc_html__( 'Teks Tetap (sebelum)', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
				'description' => esc_html__( 'Teks yang tidak berubah, muncul sebelum teks mengetik. Opsional.', 'widget-custom-elementor' ),
			)
		);

		$rep = new Repeater();
		$rep->add_control(
			'teks',
			array(
				'label'       => esc_html__( 'Frasa', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Frasa', 'widget-custom-elementor' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'frasa',
			array(
				'label'       => esc_html__( 'Daftar Frasa', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ teks }}}',
				'default'     => array(
					array( 'teks' => 'Kembangkan Kompetensi' ),
					array( 'teks' => 'Siapkan Diri untuk Tantangan Profesional' ),
					array( 'teks' => 'Raih Sertifikasi Keahlian' ),
				),
			)
		);

		$this->add_control(
			'teks_sesudah',
			array(
				'label'       => esc_html__( 'Teks Tetap (sesudah)', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
				'description' => esc_html__( 'Opsional.', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'tag',
			array(
				'label'   => esc_html__( 'Tag HTML', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => array(
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'div'  => 'div',
					'span' => 'span',
					'p'    => 'p',
				),
			)
		);

		$this->end_controls_section();

		/* ---------- PENGATURAN ANIMASI ---------- */
		$this->start_controls_section(
			'section_animasi',
			array(
				'label' => esc_html__( 'Animasi', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'kecepatan_ketik',
			array(
				'label'   => esc_html__( 'Kecepatan Ketik (ms/huruf)', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 80,
				'min'     => 10,
				'max'     => 500,
			)
		);

		$this->add_control(
			'kecepatan_hapus',
			array(
				'label'   => esc_html__( 'Kecepatan Hapus (ms/huruf)', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 40,
				'min'     => 10,
				'max'     => 500,
			)
		);

		$this->add_control(
			'jeda',
			array(
				'label'   => esc_html__( 'Jeda Setelah Selesai (ms)', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 1500,
				'min'     => 0,
				'max'     => 10000,
			)
		);

		$this->add_control(
			'ulang',
			array(
				'label'        => esc_html__( 'Ulang Terus', 'widget-custom-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'hormati_reduce',
			array(
				'label'        => esc_html__( 'Hormati "Kurangi Animasi"', 'widget-custom-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Jika ON, animasi dimatikan bagi pengunjung yang mengaktifkan Reduce Motion di perangkatnya. Biarkan OFF agar selalu beranimasi.', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'kursor',
			array(
				'label'        => esc_html__( 'Tampilkan Kursor', 'widget-custom-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'karakter_kursor',
			array(
				'label'     => esc_html__( 'Karakter Kursor', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '|',
				'condition' => array( 'kursor' => 'yes' ),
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
			'warna',
			array(
				'label'     => esc_html__( 'Warna Teks', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .wce-tt' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_dinamis',
			array(
				'label'     => esc_html__( 'Warna Teks Mengetik', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .wce-tt__dinamis' => 'color: {{VALUE}};',
					'{{WRAPPER}} .wce-tt__kursor'  => 'color: {{VALUE}};',
				),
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
				'selectors' => array( '{{WRAPPER}} .wce-tt' => 'text-align: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi',
				'label'    => esc_html__( 'Tipografi', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-tt',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['frasa'] ) ) {
			return;
		}

		$tag_diizinkan = array( 'h1', 'h2', 'h3', 'h4', 'div', 'span', 'p' );
		$tag = in_array( $s['tag'], $tag_diizinkan, true ) ? $s['tag'] : 'h2';

		$frasa = array();
		foreach ( $s['frasa'] as $f ) {
			if ( '' !== $f['teks'] ) {
				$frasa[] = $f['teks'];
			}
		}
		if ( empty( $frasa ) ) {
			return;
		}

		$data = array(
			'frasa'   => $frasa,
			'ketik'   => (int) $s['kecepatan_ketik'],
			'hapus'   => (int) $s['kecepatan_hapus'],
			'jeda'    => (int) $s['jeda'],
			'ulang'   => 'yes' === $s['ulang'],
			'hormati' => 'yes' === $s['hormati_reduce'],
		);

		$kursor = 'yes' === $s['kursor'];
		$kchar  = '' !== $s['karakter_kursor'] ? $s['karakter_kursor'] : '|';
		?>
		<<?php echo esc_attr( $tag ); ?> class="wce-tt">
			<?php if ( '' !== $s['teks_sebelum'] ) : ?>
				<span class="wce-tt__statis"><?php echo esc_html( $s['teks_sebelum'] ); ?> </span>
			<?php endif; ?>
			<span class="wce-tt__dinamis" data-wce-typing="<?php echo esc_attr( wp_json_encode( $data ) ); ?>"><?php echo esc_html( $frasa[0] ); ?></span><?php if ( $kursor ) : ?><span class="wce-tt__kursor" aria-hidden="true"><?php echo esc_html( $kchar ); ?></span><?php endif; ?>
			<?php if ( '' !== $s['teks_sesudah'] ) : ?>
				<span class="wce-tt__statis"> <?php echo esc_html( $s['teks_sesudah'] ); ?></span>
			<?php endif; ?>
		</<?php echo esc_attr( $tag ); ?>>
		<?php
	}
}
