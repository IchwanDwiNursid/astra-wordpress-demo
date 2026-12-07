<?php
/**
 * Widget Elementor: Footer.
 * Footer perusahaan: kolom profil + badge, Navigasi, Butuh bantuan, dan baris bawah
 * berisi copyright + ikon sosial.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Widget_Base;

class WCE_Footer extends Widget_Base {

	public function get_name() {
		return 'wce_footer';
	}

	public function get_title() {
		return esc_html__( 'Footer', 'widget-custom-elementor' );
	}

	public function get_icon() {
		return 'eicon-footer';
	}

	public function get_categories() {
		return array( 'widget-custom' );
	}

	public function get_keywords() {
		return array( 'footer', 'kaki', 'bawah', 'sosial', 'kontak' );
	}

	public function get_style_depends() {
		return array( 'wce-footer' );
	}

	protected function register_controls() {

		/* ========== KOLOM 1: PROFIL ========== */
		$this->start_controls_section(
			'section_profil',
			array(
				'label' => esc_html__( 'Profil', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'logo',
			array(
				'label'   => esc_html__( 'Logo', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => Utils::get_placeholder_image_src() ),
			)
		);

		$this->add_control(
			'lebar_logo',
			array(
				'label'      => esc_html__( 'Lebar Logo', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 60, 'max' => 320 ) ),
				'default'    => array( 'size' => 160, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-ft__logo img' => 'width: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'nama',
			array(
				'label'   => esc_html__( 'Nama Perusahaan', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'PT FRESH GALANG MANDIRI', 'widget-custom-elementor' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'alamat',
			array(
				'label'   => esc_html__( 'Alamat', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => esc_html__( 'Perum Hiliran Jaya Residence Jl. Hiliran Baru, Soropaten, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'label_terdaftar',
			array(
				'label'     => esc_html__( 'Label Grup Badge 1', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Terdaftar di', 'widget-custom-elementor' ),
				'separator' => 'before',
			)
		);

		$rep_badge1 = new Repeater();
		$rep_badge1->add_control(
			'gambar',
			array(
				'label'   => esc_html__( 'Logo', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => Utils::get_placeholder_image_src() ),
			)
		);

		$this->add_control(
			'badge_terdaftar',
			array(
				'label'       => esc_html__( 'Badge Grup 1', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep_badge1->get_controls(),
				'default'     => array( array() ),
				'title_field' => esc_html__( 'Logo', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'label_sertifikasi',
			array(
				'label'     => esc_html__( 'Label Grup Badge 2', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Tersertifikasi', 'widget-custom-elementor' ),
				'separator' => 'before',
			)
		);

		$rep_badge2 = new Repeater();
		$rep_badge2->add_control(
			'gambar',
			array(
				'label'   => esc_html__( 'Logo', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => Utils::get_placeholder_image_src() ),
			)
		);

		$this->add_control(
			'badge_sertifikasi',
			array(
				'label'       => esc_html__( 'Badge Grup 2', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep_badge2->get_controls(),
				'default'     => array( array(), array() ),
				'title_field' => esc_html__( 'Logo', 'widget-custom-elementor' ),
			)
		);

		$this->end_controls_section();

		/* ========== KOLOM 2: NAVIGASI ========== */
		$this->start_controls_section(
			'section_navigasi',
			array(
				'label' => esc_html__( 'Navigasi', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'judul_navigasi',
			array(
				'label'   => esc_html__( 'Judul', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Navigasi', 'widget-custom-elementor' ),
			)
		);

		$rep_nav = new Repeater();
		$rep_nav->add_control(
			'teks',
			array(
				'label'   => esc_html__( 'Teks', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Menu', 'widget-custom-elementor' ),
			)
		);
		$rep_nav->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://',
				'default'     => array( 'url' => '#' ),
			)
		);

		$this->add_control(
			'menu',
			array(
				'label'       => esc_html__( 'Menu', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep_nav->get_controls(),
				'title_field' => '{{{ teks }}}',
				'default'     => array(
					array( 'teks' => 'Beranda', 'link' => array( 'url' => '#' ) ),
					array( 'teks' => 'Tentang Kami', 'link' => array( 'url' => '#' ) ),
					array( 'teks' => 'Kontak', 'link' => array( 'url' => '#' ) ),
					array( 'teks' => 'Artikel', 'link' => array( 'url' => '#' ) ),
					array( 'teks' => 'Struktur', 'link' => array( 'url' => '#' ) ),
				),
			)
		);

		$this->end_controls_section();

		/* ========== KOLOM 3: BANTUAN ========== */
		$this->start_controls_section(
			'section_bantuan',
			array(
				'label' => esc_html__( 'Butuh Bantuan', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'judul_bantuan',
			array(
				'label'   => esc_html__( 'Judul', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Butuh bantuan?', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'label_telepon',
			array(
				'label'   => esc_html__( 'Label Telepon', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Kontak', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'telepon',
			array(
				'label'   => esc_html__( 'Nomor Telepon', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( '0812-3456-7890', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'label_email',
			array(
				'label'     => esc_html__( 'Label Email', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Email', 'widget-custom-elementor' ),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'email',
			array(
				'label'   => esc_html__( 'Alamat Email', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'fresh_consultant@yahoo.com', 'widget-custom-elementor' ),
			)
		);

		$this->end_controls_section();

		/* ========== BARIS BAWAH ========== */
		$this->start_controls_section(
			'section_bawah',
			array(
				'label' => esc_html__( 'Baris Bawah', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'copyright',
			array(
				'label'       => esc_html__( 'Teks Copyright', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Copyright 2026. PT FRESH GALANG MANDIRI', 'widget-custom-elementor' ),
				'label_block' => true,
			)
		);

		$rep_sosial = new Repeater();
		$rep_sosial->add_control(
			'ikon',
			array(
				'label'   => esc_html__( 'Ikon', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array( 'value' => 'fab fa-facebook-f', 'library' => 'fa-brands' ),
			)
		);
		$rep_sosial->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://',
				'default'     => array( 'url' => '#', 'is_external' => true ),
			)
		);

		$this->add_control(
			'sosial',
			array(
				'label'       => esc_html__( 'Ikon Sosial', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep_sosial->get_controls(),
				'default'     => array(
					array( 'ikon' => array( 'value' => 'fab fa-linkedin-in', 'library' => 'fa-brands' ) ),
					array( 'ikon' => array( 'value' => 'fab fa-instagram', 'library' => 'fa-brands' ) ),
					array( 'ikon' => array( 'value' => 'fab fa-facebook-f', 'library' => 'fa-brands' ) ),
					array( 'ikon' => array( 'value' => 'fab fa-youtube', 'library' => 'fa-brands' ) ),
					array( 'ikon' => array( 'value' => 'fab fa-tiktok', 'library' => 'fa-brands' ) ),
				),
			)
		);

		$this->end_controls_section();

		/* ========== GAYA ========== */
		$this->start_controls_section(
			'section_gaya',
			array(
				'label' => esc_html__( 'Gaya', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'warna_latar',
			array(
				'label'     => esc_html__( 'Warna Latar', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#0a1a3f',
				'selectors' => array( '{{WRAPPER}} .wce-ft' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_judul',
			array(
				'label'     => esc_html__( 'Warna Judul Kolom', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#cdd5e6',
				'selectors' => array( '{{WRAPPER}} .wce-ft__judul' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_teks',
			array(
				'label'     => esc_html__( 'Warna Teks', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#aeb6c7',
				'selectors' => array(
					'{{WRAPPER}} .wce-ft' => 'color: {{VALUE}};',
					'{{WRAPPER}} .wce-ft__teks' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'warna_nama',
			array(
				'label'     => esc_html__( 'Warna Nama Perusahaan', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .wce-ft__nama' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_link',
			array(
				'label'     => esc_html__( 'Warna Link', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#aeb6c7',
				'selectors' => array( '{{WRAPPER}} .wce-ft__nav a, {{WRAPPER}} .wce-ft__bantuan a' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_link_hover',
			array(
				'label'     => esc_html__( 'Warna Link (hover)', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .wce-ft__nav a:hover, {{WRAPPER}} .wce-ft__bantuan a:hover' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_sosial',
			array(
				'label'     => esc_html__( 'Warna Ikon Sosial', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#2558b6',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .wce-ft__sosial a' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .wce-ft__bantuan-ikon' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'padding',
			array(
				'label'      => esc_html__( 'Padding', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px' ),
				'default'    => array( 'top' => 60, 'right' => 40, 'bottom' => 30, 'left' => 40, 'unit' => 'px', 'isLinked' => false ),
				'selectors'  => array(
					'{{WRAPPER}} .wce-ft' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi_judul',
				'label'    => esc_html__( 'Tipografi Judul Kolom', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-ft__judul',
			)
		);

		$this->end_controls_section();
	}

	private function badge_html( $items ) {
		if ( empty( $items ) ) {
			return;
		}
		echo '<div class="wce-ft__badge-row">';
		foreach ( $items as $it ) {
			if ( empty( $it['gambar']['url'] ) ) {
				continue;
			}
			echo '<span class="wce-ft__badge"><img src="' . esc_url( $it['gambar']['url'] ) . '" alt="" loading="lazy"></span>';
		}
		echo '</div>';
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<div class="wce-ft">
			<div class="wce-ft__grid">

				<div class="wce-ft__col wce-ft__profil">
					<?php if ( ! empty( $s['logo']['url'] ) ) : ?>
						<div class="wce-ft__logo"><img src="<?php echo esc_url( $s['logo']['url'] ); ?>" alt="<?php echo esc_attr( $s['nama'] ); ?>"></div>
					<?php endif; ?>

					<?php if ( '' !== $s['nama'] ) : ?>
						<div class="wce-ft__nama"><?php echo esc_html( $s['nama'] ); ?></div>
					<?php endif; ?>

					<?php if ( '' !== $s['alamat'] ) : ?>
						<div class="wce-ft__teks wce-ft__alamat"><?php echo nl2br( esc_html( $s['alamat'] ) ); ?></div>
					<?php endif; ?>

					<?php if ( ! empty( $s['badge_terdaftar'] ) || ! empty( $s['badge_sertifikasi'] ) ) : ?>
						<div class="wce-ft__badges">
							<?php if ( ! empty( $s['badge_terdaftar'] ) ) : ?>
								<div class="wce-ft__badge-grup">
									<div class="wce-ft__badge-label wce-ft__teks"><?php echo esc_html( $s['label_terdaftar'] ); ?></div>
									<?php $this->badge_html( $s['badge_terdaftar'] ); ?>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $s['badge_sertifikasi'] ) ) : ?>
								<div class="wce-ft__badge-grup">
									<div class="wce-ft__badge-label wce-ft__teks"><?php echo esc_html( $s['label_sertifikasi'] ); ?></div>
									<?php $this->badge_html( $s['badge_sertifikasi'] ); ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="wce-ft__col wce-ft__nav">
					<?php if ( '' !== $s['judul_navigasi'] ) : ?>
						<div class="wce-ft__judul"><?php echo esc_html( $s['judul_navigasi'] ); ?></div>
					<?php endif; ?>
					<?php if ( ! empty( $s['menu'] ) ) : ?>
						<ul>
							<?php
							foreach ( $s['menu'] as $i => $m ) :
								$key = 'navlink_' . $i;
								if ( ! empty( $m['link']['url'] ) ) {
									$this->add_link_attributes( $key, $m['link'] );
								}
								?>
								<li><a <?php $this->print_render_attribute_string( $key ); ?>><?php echo esc_html( $m['teks'] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>

				<div class="wce-ft__col wce-ft__bantuan">
					<?php if ( '' !== $s['judul_bantuan'] ) : ?>
						<div class="wce-ft__judul"><?php echo esc_html( $s['judul_bantuan'] ); ?></div>
					<?php endif; ?>

					<?php if ( '' !== $s['telepon'] ) : ?>
						<a class="wce-ft__kontak" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $s['telepon'] ) ); ?>">
							<span class="wce-ft__bantuan-ikon">
								<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.6c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.4 0 .8-.3 1z"/></svg>
							</span>
							<span class="wce-ft__kontak-teks">
								<span class="wce-ft__kontak-label"><?php echo esc_html( $s['label_telepon'] ); ?></span>
								<span class="wce-ft__kontak-nilai"><?php echo esc_html( $s['telepon'] ); ?></span>
							</span>
						</a>
					<?php endif; ?>

					<?php if ( '' !== $s['email'] ) : ?>
						<a class="wce-ft__kontak" href="mailto:<?php echo esc_attr( $s['email'] ); ?>">
							<span class="wce-ft__bantuan-ikon">
								<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2zm8 7 8-5H4l8 5zm0 2.2L4 8.2V18h16V8.2l-8 5z"/></svg>
							</span>
							<span class="wce-ft__kontak-teks">
								<span class="wce-ft__kontak-label"><?php echo esc_html( $s['label_email'] ); ?></span>
								<span class="wce-ft__kontak-nilai"><?php echo esc_html( $s['email'] ); ?></span>
							</span>
						</a>
					<?php endif; ?>
				</div>

			</div>

			<div class="wce-ft__bawah">
				<?php if ( '' !== $s['copyright'] ) : ?>
					<div class="wce-ft__copyright wce-ft__teks"><?php echo esc_html( $s['copyright'] ); ?></div>
				<?php endif; ?>
				<?php if ( ! empty( $s['sosial'] ) ) : ?>
					<div class="wce-ft__sosial">
						<?php
						foreach ( $s['sosial'] as $i => $so ) :
							$key = 'sosial_' . $i;
							if ( ! empty( $so['link']['url'] ) ) {
								$this->add_link_attributes( $key, $so['link'] );
							}
							?>
							<a <?php $this->print_render_attribute_string( $key ); ?>><?php Icons_Manager::render_icon( $so['ikon'], array( 'aria-hidden' => 'true' ) ); ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
