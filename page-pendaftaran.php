<?php
/*
Template Name: Pendaftaran Pelatihan
*/

get_header();

$judul_pelatihan = '';

if ( isset( $_GET['training_id'] ) && is_string( $_GET['training_id'] ) ) {
    $id_pelatihan = absint( wp_unslash( $_GET['training_id'] ) );
    $pelatihan = $id_pelatihan > 0 ? get_post( $id_pelatihan ) : null;

    if ( $pelatihan && 'pelatihan' === $pelatihan->post_type && 'publish' === $pelatihan->post_status ) {
        $judul_pelatihan = get_the_title( $pelatihan );
    }
}
?>

<main class="training-catalog">
    <h1>Pendaftaran Pelatihan</h1>
    <p id="registration-progress" aria-live="polite">Langkah 1 dari 3</p>

    <form id="registration-form">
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
                    min="1" step="1" required>
            </p>

            <p>
                <label for="company-name">Nama Perusahaan</label><br>
                <input type="text" id="company-name" name="company_name" required>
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
        </fieldset>
    </form>
</main>

<script>
(() => {
    const form = document.querySelector('#registration-form');
    const steps = [...form.querySelectorAll('[data-step]')];
    const progress = document.querySelector('#registration-progress');
    const review = document.querySelector('#registration-review');
    let currentStep = 0;

    function showStep(index) {
        currentStep = index;
        steps.forEach((step, position) => {
            step.hidden = position !== index;
        });
        progress.textContent = `Langkah ${index + 1} dari ${steps.length}`;
        steps[index].querySelector('input, dl')?.focus();
    }

    function renderReview() {
        review.replaceChildren();

        form.querySelectorAll('input').forEach((input) => {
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

            if (currentStep === steps.length - 2) {
                renderReview();
            }

            showStep(currentStep + 1);
        });
    });

    form.querySelectorAll('[data-back]').forEach((button) => {
        button.addEventListener('click', () => showStep(currentStep - 1));
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
    });
})();
</script>

<?php get_footer(); ?>