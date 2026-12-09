<?php
/*
Template Name: Pendaftaran Pelatihan
*/

get_header();

$judul_pelatihan = '';
$jumlah_peserta_awal = '';
$detail_fields = [];
foreach ( [ 'company_name', 'contact_name', 'contact_email', 'contact_phone', 'message' ] as $field ) {
    $value = isset( $_POST[ $field ] ) && is_string( $_POST[ $field ] ) ? wp_unslash( $_POST[ $field ] ) : '';
    $detail_fields[ $field ] = 'message' === $field ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
}

// Panel detail mengirim jumlah peserta lewat POST; parameter GET tetap didukung untuk tautan langsung.
$jumlah_peserta_input = '';
if ( isset( $_POST['participant_count'] ) && is_string( $_POST['participant_count'] ) ) {
    $jumlah_peserta_input = wp_unslash( $_POST['participant_count'] );
} elseif ( isset( $_GET['jumlah_peserta'] ) && is_string( $_GET['jumlah_peserta'] ) ) {
    $jumlah_peserta_input = wp_unslash( $_GET['jumlah_peserta'] );
}

$jumlah_peserta = filter_var( $jumlah_peserta_input, FILTER_VALIDATE_INT, [
    'options' => [ 'min_range' => 1 ],
] );

if ( false !== $jumlah_peserta ) {
    $jumlah_peserta_awal = $jumlah_peserta;
}
$berhasil = isset( $_GET['pendaftaran_berhasil'] )
    && '1' === $_GET['pendaftaran_berhasil'];

$pesan_gagal = [
    'validasi'    => 'Data belum lengkap. Pastikan semua kolom bertanda * terisi, email dan No. HP valid, serta jumlah peserta minimal 1.',
    'kedaluwarsa' => 'Sesi form sudah kedaluwarsa. Silakan isi dan kirim ulang pendaftaran.',
    'simpan'      => 'Pendaftaran gagal disimpan karena gangguan server. Silakan coba lagi.',
];
$kode_gagal = isset( $_GET['pendaftaran_gagal'] ) && is_string( $_GET['pendaftaran_gagal'] )
    ? sanitize_key( wp_unslash( $_GET['pendaftaran_gagal'] ) )
    : '';
$gagal = $pesan_gagal[ $kode_gagal ] ?? '';

// Isi ulang form dari draft yang disimpan saat kiriman gagal.
$draft_token = isset( $_GET['draft'] ) && is_string( $_GET['draft'] )
    ? preg_replace( '/[^A-Za-z0-9]/', '', wp_unslash( $_GET['draft'] ) )
    : '';
$draft = $draft_token ? get_transient( 'arena_training_draft_' . $draft_token ) : false;

if ( is_array( $draft ) ) {
    delete_transient( 'arena_training_draft_' . $draft_token );

    foreach ( $detail_fields as $field => $value ) {
        if ( isset( $draft[ $field ] ) && '' !== $draft[ $field ] ) {
            $detail_fields[ $field ] = $draft[ $field ];
        }
    }

    $judul_pelatihan     = $draft['training_title'] ?? $judul_pelatihan;
    $jumlah_peserta_awal = $draft['participant_count'] ?? $jumlah_peserta_awal;
}

if ( isset( $_GET['training_id'] ) && is_string( $_GET['training_id'] ) ) {
    $id_pelatihan = absint( wp_unslash( $_GET['training_id'] ) );
    $pelatihan = $id_pelatihan > 0 ? get_post( $id_pelatihan ) : null;

    if ( '' === $judul_pelatihan && $pelatihan && 'pelatihan' === $pelatihan->post_type && 'publish' === $pelatihan->post_status ) {
        $judul_pelatihan = get_the_title( $pelatihan );
    }
}
?>

<main class="registration-page">
<div class="site-container registration-layout">
    <div class="registration-panel">
        <h1>Pendaftaran Pelatihan</h1>
        <p>Lengkapi data secara bertahap.</p>
    </div>

    <div class="registration-content">
        <h2>Daftarkan kebutuhan pelatihan Anda</h2>

    <?php if ( $berhasil ) : ?>
        <p class="registration-notice registration-notice--success" role="status">Pendaftaran berhasil disimpan. Tim kami akan menghubungi PIC melalui email atau nomor HP yang didaftarkan.</p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Kembali ke katalog</a>
    <?php else : ?>

        <?php if ( $gagal ) : ?>
            <p class="registration-notice registration-notice--error" role="alert"><?php echo esc_html( $gagal ); ?></p>
        <?php endif; ?>

        <div class="registration-progress-bar" data-current="1" aria-hidden="true">
    <span></span>
    <span></span>
    <span></span>
</div>
        <div class="registration-progress-copy">
            <p id="registration-progress" aria-live="polite">Langkah 1 dari 3</p>
            <p id="registration-stage">Kebutuhan Pelatihan</p>
        </div>

        <form id="registration-form" method="post"
            action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="arena_training_register">
            <?php wp_nonce_field( 'arena_training_register', 'registration_nonce', false ); ?>

            <?php // Honeypot anti-spam: tersembunyi dari pengunjung, biasanya diisi otomatis oleh bot. ?>
            <div class="registration-hp" aria-hidden="true">
                <label for="registration-website">Website</label>
                <input type="text" id="registration-website" name="website" value="" tabindex="-1" autocomplete="off">
            </div>

            <fieldset data-step data-stage="Kebutuhan Pelatihan">
                <legend>Informasi Pelatihan</legend>

                <p>
                    <label for="training-title">Judul Pelatihan <span class="required-mark" aria-hidden="true">*</span></label><br>
                    <input type="text" id="training-title" name="training_title"
                        value="<?php echo esc_attr( $judul_pelatihan ); ?>" placeholder="Masukkan judul pelatihan" required>
                </p>

                <p>
                    <label for="participant-count">Jumlah Peserta <span class="required-mark" aria-hidden="true">*</span></label><br>
                    <input type="number" id="participant-count" name="participant_count"
                        min="1" step="1" value="<?php echo esc_attr( $jumlah_peserta_awal ); ?>" placeholder="Contoh: 10 peserta" required>
                </p>

                <p class="registration-wide">
                    <label for="company-name">Nama Perusahaan <span class="required-mark" aria-hidden="true">*</span></label><br>
                    <input type="text" id="company-name" name="company_name"
                        autocomplete="organization" value="<?php echo esc_attr( $detail_fields['company_name'] ); ?>" placeholder="Masukkan nama perusahaan" required>
                </p>

                <div class="registration-actions">
                    <button class="training-button" type="button" data-next>Selanjutnya <?php arena_training_icon( 'chevron-right' ); ?></button>
                </div>
            </fieldset>

            <fieldset data-step data-stage="Kontak PIC" hidden>
                <legend>Kontak PIC</legend>

                <p>
                    <label for="contact-name">Nama PIC <span class="required-mark" aria-hidden="true">*</span></label><br>
                    <input type="text" id="contact-name" name="contact_name"
                        autocomplete="name" value="<?php echo esc_attr( $detail_fields['contact_name'] ); ?>" required>
                </p>

                <p>
                    <label for="contact-email">Email PIC <span class="required-mark" aria-hidden="true">*</span></label><br>
                    <input type="email" id="contact-email" name="contact_email"
                        autocomplete="email" value="<?php echo esc_attr( $detail_fields['contact_email'] ); ?>" required>
                </p>

                <p>
                    <label for="contact-phone">No. HP <span class="required-mark" aria-hidden="true">*</span></label><br>
                    <input type="tel" id="contact-phone" name="contact_phone"
                        autocomplete="tel" inputmode="tel" value="<?php echo esc_attr( $detail_fields['contact_phone'] ); ?>" placeholder="Contoh: 081234567890" required>
                </p>
                <p class="registration-wide">
                    <label for="registration-message">Pesan <span class="optional-mark">(opsional)</span></label><br>
                    <textarea id="registration-message" name="message" rows="3"><?php echo esc_textarea( $detail_fields['message'] ); ?></textarea>
                </p>
                <div class="registration-actions">
                    <button class="training-button" type="button" data-back><?php arena_training_icon( 'chevron-left' ); ?> Kembali</button>
                    <button class="training-button" type="button" data-next>Selanjutnya <?php arena_training_icon( 'chevron-right' ); ?></button>
                </div>
            </fieldset>

            <fieldset data-step data-stage="Tinjau Data" hidden>
                <legend>Tinjau Data</legend>
                <dl id="registration-review" tabindex="-1"></dl>

                <div class="registration-actions">
                    <button class="training-button" type="button" data-back><?php arena_training_icon( 'chevron-left' ); ?> Kembali</button>
                    <button class="training-button" type="submit">Kirim Pendaftaran <?php arena_training_icon( 'send' ); ?></button>
                </div>
            </fieldset>
        </form>
    <?php endif; ?>
    </div>
</div>
</main>

<?php if ( ! $berhasil ) : ?>
    <script>
    // Dijalankan setelah DOM siap agar assets/js/form-validation.js (window.ArenaForm) sudah dimuat.
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.querySelector('#registration-form');
        const steps = [...form.querySelectorAll('[data-step]')];
        const progress = document.querySelector('#registration-progress');
        const stage = document.querySelector('#registration-stage');
        const review = document.querySelector('#registration-review');
        const lastStep = steps.length - 1;
        const validator = window.ArenaForm;
        let currentStep = 0;

        validator?.bind(form);

        // Fallback ke validasi bawaan browser jika form-validation.js tidak termuat.
        function stepIsValid(step) {
            if (validator) {
                return validator.validateFields(step);
            }

            return [...step.querySelectorAll('input, textarea')].every((input) => input.reportValidity());
        }

        function showStep(index) {
            currentStep = index;

            steps.forEach((step, position) => {
                step.hidden = position !== index;
            });

            progress.textContent = `Langkah ${index + 1} dari ${steps.length}`;
            stage.textContent = steps[index].dataset.stage;
            form.parentElement.querySelector('.registration-progress-bar').dataset.current = index + 1;
            steps[index].querySelector('input, dl')?.focus();
        }

        function renderReview() {
            review.replaceChildren();

            form.querySelectorAll('fieldset input, fieldset textarea').forEach((input) => {
                if (!input.value.trim()) {
                    return;
                }
                const label = document.createElement('dt');
                const value = document.createElement('dd');

                label.textContent = input.labels[0].textContent.replace(/\*|\(opsional\)/g, '').trim();
                value.textContent = input.value.trim();
                review.append(label, value);
            });
        }

        form.querySelectorAll('[data-next]').forEach((button) => {
            button.addEventListener('click', () => {
                if (!stepIsValid(steps[currentStep])) {
                    return;
                }

                if (currentStep + 1 === lastStep) {
                    renderReview();
                }

                showStep(currentStep + 1);
            });
        });

        form.querySelectorAll('[data-back]').forEach((button) => {
            button.addEventListener('click', () => showStep(currentStep - 1));
        });

        form.addEventListener('submit', (event) => {
            if (currentStep !== lastStep) {
                event.preventDefault();
                return;
            }

            // Periksa ulang semua langkah sebelum mengirim. Jika ada yang salah, buka langkah tersebut.
            const invalidStep = steps.findIndex((step, index) => index < lastStep && !stepIsValid(step));

            if (invalidStep !== -1) {
                event.preventDefault();
                showStep(invalidStep);
                stepIsValid(steps[invalidStep]);
                return;
            }

            validator?.setLoading(form);
        });
    });
    </script>
<?php endif; ?>

<?php get_footer(); ?>