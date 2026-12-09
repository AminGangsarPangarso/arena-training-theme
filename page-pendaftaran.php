<?php
/*
Template Name: Pendaftaran Pelatihan
*/

get_header();

$judul_pelatihan = '';
$jumlah_peserta_awal = '';

if ( isset( $_GET['jumlah_peserta'] ) && is_string( $_GET['jumlah_peserta'] ) ) {
    $jumlah_peserta = filter_var( wp_unslash( $_GET['jumlah_peserta'] ), FILTER_VALIDATE_INT, [
        'options' => [ 'min_range' => 1 ],
    ] );

    if ( false !== $jumlah_peserta ) {
        $jumlah_peserta_awal = $jumlah_peserta;
    }
}
$berhasil = isset( $_GET['pendaftaran_berhasil'] )
    && '1' === $_GET['pendaftaran_berhasil'];

if ( isset( $_GET['training_id'] ) && is_string( $_GET['training_id'] ) ) {
    $id_pelatihan = absint( wp_unslash( $_GET['training_id'] ) );
    $pelatihan = $id_pelatihan > 0 ? get_post( $id_pelatihan ) : null;

    if ( $pelatihan && 'pelatihan' === $pelatihan->post_type && 'publish' === $pelatihan->post_status ) {
        $judul_pelatihan = get_the_title( $pelatihan );
    }
}
?>

<main class="training-catalog registration-layout">
    <div class="registration-panel">
        <h1>Pendaftaran Pelatihan</h1>
        <p>Lengkapi data secara bertahap.</p>
    </div>

    <div class="registration-content">
        <h2>Daftarkan kebutuhan pelatihan Anda</h2>

    <?php if ( $berhasil ) : ?>
        <p role="status">Pendaftaran berhasil disimpan.</p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Kembali ke katalog</a>
    <?php else : ?>

        <div class="registration-progress-bar" data-current="1" aria-hidden="true">
    <span></span>
    <span></span>
    <span></span>
</div>
        <p id="registration-progress" aria-live="polite">Langkah 1 dari 3</p>

        <form id="registration-form" method="post"
            action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="arena_training_register">
            <?php wp_nonce_field( 'arena_training_register', 'registration_nonce', false ); ?>

            <fieldset data-step>
                <legend>Informasi Pelatihan</legend>

                <p>
                    <label for="training-title">Judul Pelatihan</label><br>
                    <input type="text" id="training-title" name="training_title"
                        value="<?php echo esc_attr( $judul_pelatihan ); ?>" required>
                </p>

                <p>
                    <label for="participant-count">Jumlah Peserta</label><br>
                    <input type="number" id="participant-count" name="participant_count"
    min="1" step="1" value="<?php echo esc_attr( $jumlah_peserta_awal ); ?>" required>
                </p>

                <p>
                    <label for="company-name">Nama Perusahaan</label><br>
                    <input type="text" id="company-name" name="company_name"
                        autocomplete="organization" required>
                </p>

                <button type="button" data-next>Selanjutnya</button>
            </fieldset>

            <fieldset data-step hidden>
                <legend>Kontak PIC</legend>

                <p>
                    <label for="contact-name">Nama PIC</label><br>
                    <input type="text" id="contact-name" name="contact_name"
                        autocomplete="name" required>
                </p>

                <p>
                    <label for="contact-email">Email PIC</label><br>
                    <input type="email" id="contact-email" name="contact_email"
                        autocomplete="email" required>
                </p>

                <button type="button" data-back>Kembali</button>
                <button type="button" data-next>Selanjutnya</button>
            </fieldset>

            <fieldset data-step hidden>
                <legend>Tinjau Data</legend>
                <dl id="registration-review" tabindex="-1"></dl>

                <button type="button" data-back>Kembali</button>
                <button type="submit">Kirim Pendaftaran</button>
            </fieldset>
        </form>
    <?php endif; ?>
    </div>
</main>

<?php if ( ! $berhasil ) : ?>
    <script>
    (() => {
        const form = document.querySelector('#registration-form');
        const steps = [...form.querySelectorAll('[data-step]')];
        const progress = document.querySelector('#registration-progress');
        const review = document.querySelector('#registration-review');
        const lastStep = steps.length - 1;
        let currentStep = 0;

        function showStep(index) {
            currentStep = index;

            steps.forEach((step, position) => {
                step.hidden = position !== index;
            });

            progress.textContent = `Langkah ${index + 1} dari ${steps.length}`;
            form.parentElement.querySelector('.registration-progress-bar').dataset.current = index + 1;
            steps[index].querySelector('input, dl')?.focus();
        }

        function renderReview() {
            review.replaceChildren();

            form.querySelectorAll('fieldset input').forEach((input) => {
                const label = document.createElement('dt');
                const value = document.createElement('dd');

                label.textContent = input.labels[0].textContent;
                value.textContent = input.value.trim();
                review.append(label, value);
            });
        }

        form.querySelectorAll('[data-next]').forEach((button) => {
            button.addEventListener('click', () => {
                for (const input of steps[currentStep].querySelectorAll('input')) {
                    if (!input.reportValidity()) {
                        return;
                    }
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
            }
        });
    })();
    </script>
<?php endif; ?>

<?php get_footer(); ?>