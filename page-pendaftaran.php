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
    <p>Langkah 1 dari 3</p>

    <form>
        <fieldset>
            <legend>Informasi Pelatihan</legend>

            <p>
                <label for="training-title">Judul Pelatihan</label><br>
                <input type="text" id="training-title" name="training_title"
    value="<?php echo esc_attr( $judul_pelatihan ); ?>" required>
            </p>

            <p>
                <label for="participant-count">Jumlah Peserta</label><br>
                <input type="number" id="participant-count" name="participant_count" min="1" required>
            </p>

            <p>
                <label for="company-name">Nama Perusahaan</label><br>
                <input type="text" id="company-name" name="company_name" required>
            </p>
        </fieldset>
    </form>
</main>

<?php get_footer(); ?>