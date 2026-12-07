<?php
/**
 * Widget Elementor: Field Input.
 * Satu field form: label (opsional tanda wajib) + input / textarea.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

class WCE_Field_Input extends Widget_Base {

	public function get_name() {
		return 'wce_field_input';
	}

	public function get_title() {
		return esc_html__( 'Field Input', 'widget-custom-elementor' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	public function get_categories() {
		return array( 'widget-custom' );
	}

	public function get_keywords() {
		return array( 'field', 'input', 'form', 'isian', 'teks' );
	}

	public function get_style_depends() {
		return array( 'wce-field-input' );
	}

	public function get_script_depends() {
		return array( 'wce-field-input' );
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
			'label',
			array(
				'label'       => esc_html__( 'Label', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Nama Lengkap', 'widget-custom-elementor' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'wajib',
			array(
				'label'        => esc_html__( 'Wajib Diisi', 'widget-custom-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Menampilkan tanda * dan mewajibkan field saat dikirim.', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'tipe',
			array(
				'label'   => esc_html__( 'Tipe Field', 'widget-custom-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'text',
				'options' => array(
					'text'     => esc_html__( 'Teks', 'widget-custom-elementor' ),
					'email'    => esc_html__( 'Email', 'widget-custom-elementor' ),
					'tel'      => esc_html__( 'Nomor HP / Telepon', 'widget-custom-elementor' ),
					'number'   => esc_html__( 'Angka', 'widget-custom-elementor' ),
					'url'      => esc_html__( 'URL', 'widget-custom-elementor' ),
					'textarea' => esc_html__( 'Area Teks (pesan)', 'widget-custom-elementor' ),
				),
			)
		);

		$this->add_control(
			'placeholder',
			array(
				'label'       => esc_html__( 'Placeholder', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Masukkan nama lengkap Anda', 'widget-custom-elementor' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'nama_field',
			array(
				'label'       => esc_html__( 'Nama Field (name)', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'nama_lengkap',
				'description' => esc_html__( 'Huruf kecil tanpa spasi. Dipakai saat form dikirim.', 'widget-custom-elementor' ),
			)
		);

		$this->add_control(
			'baris_textarea',
			array(
				'label'     => esc_html__( 'Jumlah Baris', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 4,
				'min'       => 2,
				'max'       => 12,
				'condition' => array( 'tipe' => 'textarea' ),
			)
		);

		$this->add_control(
			'pesan_error',
			array(
				'label'       => esc_html__( 'Pesan Error Format', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => '',
				'description' => esc_html__( 'Kosongkan untuk memakai pesan bawaan sesuai tipe field.', 'widget-custom-elementor' ),
				'condition'   => array( 'tipe' => array( 'email', 'tel' ) ),
			)
		);

		$this->add_control(
			'pesan_wajib',
			array(
				'label'       => esc_html__( 'Pesan Jika Kosong', 'widget-custom-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => '',
				'description' => esc_html__( 'Muncul bila field wajib tapi dibiarkan kosong. Kosongkan untuk pesan bawaan.', 'widget-custom-elementor' ),
				'condition'   => array( 'wajib' => 'yes' ),
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: LABEL ---------- */
		$this->start_controls_section(
			'section_gaya_label',
			array(
				'label' => esc_html__( 'Label', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'warna_label',
			array(
				'label'     => esc_html__( 'Warna Label', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1a1a1a',
				'selectors' => array( '{{WRAPPER}} .wce-fi__label' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_wajib',
			array(
				'label'     => esc_html__( 'Warna Tanda *', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#e53e3e',
				'selectors' => array( '{{WRAPPER}} .wce-fi__wajib' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'           => 'tipografi_label',
				'label'          => esc_html__( 'Tipografi Label', 'widget-custom-elementor' ),
				'selector'       => '{{WRAPPER}} .wce-fi__label',
				'fields_options' => array( 'font_weight' => array( 'default' => '600' ) ),
			)
		);

		$this->add_responsive_control(
			'jarak_label',
			array(
				'label'      => esc_html__( 'Jarak Label ke Input', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 30 ) ),
				'default'    => array( 'size' => 10, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-fi__label' => 'margin-bottom: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();

		/* ---------- GAYA: INPUT ---------- */
		$this->start_controls_section(
			'section_gaya_input',
			array(
				'label' => esc_html__( 'Input', 'widget-custom-elementor' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'warna_input',
			array(
				'label'     => esc_html__( 'Warna Latar', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .wce-fi__input' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_teks_input',
			array(
				'label'     => esc_html__( 'Warna Teks', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1a1a1a',
				'selectors' => array( '{{WRAPPER}} .wce-fi__input' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_placeholder',
			array(
				'label'     => esc_html__( 'Warna Placeholder', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#9aa0a8',
				'selectors' => array( '{{WRAPPER}} .wce-fi__input::placeholder' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_garis',
			array(
				'label'     => esc_html__( 'Warna Garis', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#d8dce1',
				'selectors' => array( '{{WRAPPER}} .wce-fi__input' => 'border-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'warna_garis_fokus',
			array(
				'label'     => esc_html__( 'Warna Garis (fokus)', 'widget-custom-elementor' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1f4b9c',
				'selectors' => array( '{{WRAPPER}} .wce-fi__input:focus' => 'border-color: {{VALUE}}; box-shadow: 0 0 0 3px rgba(31,75,156,0.12);' ),
			)
		);

		$this->add_control(
			'radius',
			array(
				'label'      => esc_html__( 'Sudut Melengkung', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 50 ) ),
				'default'    => array( 'size' => 30, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} .wce-fi__input' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'tinggi',
			array(
				'label'      => esc_html__( 'Tinggi Input', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 36, 'max' => 80 ) ),
				'default'    => array( 'size' => 52, 'unit' => 'px' ),
				'selectors'  => array( '{{WRAPPER}} input.wce-fi__input' => 'height: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'padding',
			array(
				'label'      => esc_html__( 'Padding Dalam', 'widget-custom-elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px' ),
				'default'    => array( 'top' => 0, 'right' => 22, 'bottom' => 0, 'left' => 22, 'unit' => 'px', 'isLinked' => false ),
				'selectors'  => array(
					'{{WRAPPER}} input.wce-fi__input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} textarea.wce-fi__input' => 'padding: 14px {{RIGHT}}{{UNIT}} 14px {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'tipografi_input',
				'label'    => esc_html__( 'Tipografi', 'widget-custom-elementor' ),
				'selector' => '{{WRAPPER}} .wce-fi__input',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$wajib = 'yes' === $s['wajib'];
		$nama  = '' !== $s['nama_field'] ? sanitize_key( $s['nama_field'] ) : '';
		$id    = 'wce-fi-' . $this->get_id();
		$ta    = 'textarea' === $s['tipe'];

		// Validasi format untuk email / nomor HP.
		$validasi = '';
		$pesan    = '';
		if ( 'email' === $s['tipe'] ) {
			$validasi = 'email';
			$pesan    = '' !== $s['pesan_error'] ? $s['pesan_error'] : esc_html__( 'Masukkan alamat email yang valid, contoh: nama@email.com', 'widget-custom-elementor' );
		} elseif ( 'tel' === $s['tipe'] ) {
			$validasi = 'tel';
			$pesan    = '' !== $s['pesan_error'] ? $s['pesan_error'] : esc_html__( 'Masukkan nomor HP yang valid (8–15 digit), contoh: 08123456789', 'widget-custom-elementor' );
		}

		// Pesan bila field wajib dikosongkan.
		$pesan_wajib = '' !== $s['pesan_wajib'] ? $s['pesan_wajib'] : esc_html__( 'Field ini wajib diisi.', 'widget-custom-elementor' );

		// Tampilkan area error & aktifkan pengecekan JS bila wajib ATAU ada validasi format.
		$pakai_cek = $wajib || $validasi;
		?>
		<div class="wce-fi">
			<?php if ( '' !== $s['label'] ) : ?>
				<label class="wce-fi__label" for="<?php echo esc_attr( $id ); ?>">
					<?php echo esc_html( $s['label'] ); ?>
					<?php if ( $wajib ) : ?>
						<span class="wce-fi__wajib" aria-hidden="true">*</span>
					<?php endif; ?>
				</label>
			<?php endif; ?>

			<?php if ( $ta ) : ?>
				<textarea
					id="<?php echo esc_attr( $id ); ?>"
					class="wce-fi__input"
					<?php echo $nama ? 'name="' . esc_attr( $nama ) . '"' : ''; ?>
					placeholder="<?php echo esc_attr( $s['placeholder'] ); ?>"
					rows="<?php echo esc_attr( ! empty( $s['baris_textarea'] ) ? (int) $s['baris_textarea'] : 4 ); ?>"
					<?php echo $pakai_cek ? 'data-wce-cek="1" aria-describedby="' . esc_attr( $id ) . '-err"' : ''; ?>
					<?php echo $wajib ? 'data-wce-wajib="1" required' : ''; ?>
				></textarea>
			<?php else : ?>
				<input
					id="<?php echo esc_attr( $id ); ?>"
					class="wce-fi__input"
					type="<?php echo esc_attr( $s['tipe'] ); ?>"
					<?php echo $nama ? 'name="' . esc_attr( $nama ) . '"' : ''; ?>
					placeholder="<?php echo esc_attr( $s['placeholder'] ); ?>"
					<?php if ( 'email' === $s['tipe'] ) : ?>inputmode="email" autocomplete="email"<?php endif; ?>
					<?php if ( 'tel' === $s['tipe'] ) : ?>inputmode="tel" autocomplete="tel"<?php endif; ?>
					<?php echo $validasi ? 'data-wce-validasi="' . esc_attr( $validasi ) . '"' : ''; ?>
					<?php echo $pakai_cek ? 'data-wce-cek="1" aria-describedby="' . esc_attr( $id ) . '-err"' : ''; ?>
					<?php echo $wajib ? 'data-wce-wajib="1" required' : ''; ?>
				>
			<?php endif; ?>

			<?php if ( $pakai_cek ) : ?>
				<span class="wce-fi__error" id="<?php echo esc_attr( $id ); ?>-err"
					data-pesan="<?php echo esc_attr( $pesan ); ?>"
					data-pesan-wajib="<?php echo esc_attr( $pesan_wajib ); ?>"
					role="alert" hidden></span>
			<?php endif; ?>
		</div>
		<?php
	}
}
