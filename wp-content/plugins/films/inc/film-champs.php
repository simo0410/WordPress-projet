<?php
if (!defined('ABSPATH')) exit;

// 1) Ajouter le bloc "Informations du film"
function film_ajouter_metabox() {
    add_meta_box('film_infos', 'Informations du film', 'film_afficher_metabox', 'film', 'normal', 'high');
}
add_action('add_meta_boxes', 'film_ajouter_metabox');


// 2) Afficher le formulaire : année + liste des acteurs à cocher
function film_afficher_metabox($post) {
    $annee           = get_post_meta($post->ID, '_film_annee', true);
    $acteurs_choisis = get_post_meta($post->ID, '_film_acteur'); // sans "true" = tableau de tous les acteurs

    // Récupérer tous les acteurs pour les afficher en cases à cocher
    $acteurs = get_posts([
        'post_type'   => 'acteur',
        'numberposts' => -1,
        'orderby'     => 'title',
        'order'       => 'ASC',
    ]);

    wp_nonce_field('film_sauver', 'film_nonce');
    ?>
    <p>
        <label for="film_annee"><strong>Année de sortie</strong></label><br>
        <input type="number" id="film_annee" name="film_annee" value="<?php echo esc_attr($annee); ?>" min="1890" max="2100">
    </p>

    <p><strong>Acteurs du film</strong></p>
    <?php if (empty($acteurs)) : ?>
        <p>Aucun acteur pour l'instant. Crée d'abord un acteur dans le menu « Acteurs ».</p>
    <?php else : ?>
        <?php foreach ($acteurs as $acteur) : ?>
            <label style="display:block; margin-bottom:4px;">
                <input type="checkbox" name="film_acteurs[]" value="<?php echo $acteur->ID; ?>"
                    <?php checked(in_array($acteur->ID, $acteurs_choisis)); ?>>
                <?php echo esc_html($acteur->post_title); ?>
            </label>
        <?php endforeach; ?>
    <?php endif;
}


// 3) Enregistrer
function film_sauver_metabox($post_id) {
    if (!isset($_POST['film_nonce']) || !wp_verify_nonce($_POST['film_nonce'], 'film_sauver')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    update_post_meta($post_id, '_film_annee', sanitize_text_field($_POST['film_annee']));

    // On efface les anciens acteurs puis on ajoute ceux qui sont cochés
    // (une ligne par acteur dans la base → facile de retrouver les films d'un acteur)
    delete_post_meta($post_id, '_film_acteur');
    if (!empty($_POST['film_acteurs'])) {
        foreach ($_POST['film_acteurs'] as $acteur_id) {
            add_post_meta($post_id, '_film_acteur', intval($acteur_id));
        }
    }
}
add_action('save_post_film', 'film_sauver_metabox');