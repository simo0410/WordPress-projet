<?php
if (!defined('ABSPATH')) exit;

// 1) Ajouter le bloc "Informations de l'acteur" dans la page d'édition
function acteur_ajouter_metabox() {
    add_meta_box(
        'acteur_infos',                // identifiant
        "Informations de l'acteur",    // titre affiché
        'acteur_afficher_metabox',     // fonction qui affiche le formulaire
        'acteur',                      // sur quel type
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'acteur_ajouter_metabox');


// 2) Afficher le formulaire
function acteur_afficher_metabox($post) {
    $prenom      = get_post_meta($post->ID, '_acteur_prenom', true);
    $nom         = get_post_meta($post->ID, '_acteur_nom', true);
    $naissance   = get_post_meta($post->ID, '_acteur_naissance', true);
    $nationalite = get_post_meta($post->ID, '_acteur_nationalite', true);
    $email       = get_post_meta($post->ID, '_acteur_email', true);
    $telephone   = get_post_meta($post->ID, '_acteur_telephone', true);

    // Sécurité : jeton pour vérifier que le formulaire vient bien de l'admin
    wp_nonce_field('acteur_sauver', 'acteur_nonce');
    ?>
    <p>
        <label for="acteur_prenom"><strong>Prénom</strong></label><br>
        <input type="text" id="acteur_prenom" name="acteur_prenom" value="<?php echo esc_attr($prenom); ?>" class="widefat" required>
    </p>
    <p>
        <label for="acteur_nom"><strong>Nom</strong></label><br>
        <input type="text" id="acteur_nom" name="acteur_nom" value="<?php echo esc_attr($nom); ?>" class="widefat" required>
    </p>
    <p>
        <label for="acteur_naissance"><strong>Date de naissance</strong></label><br>
        <input type="date" id="acteur_naissance" name="acteur_naissance" value="<?php echo esc_attr($naissance); ?>">
    </p>
    <p>
        <label for="acteur_nationalite"><strong>Nationalité</strong></label><br>
        <input type="text" id="acteur_nationalite" name="acteur_nationalite" value="<?php echo esc_attr($nationalite); ?>" class="widefat">
    </p>
    <p>
        <label for="acteur_email"><strong>Email</strong></label><br>
        <input type="email" id="acteur_email" name="acteur_email" value="<?php echo esc_attr($email); ?>" class="widefat">
    </p>
    <p>
        <label for="acteur_telephone"><strong>Téléphone</strong></label><br>
        <input type="text" id="acteur_telephone" name="acteur_telephone" value="<?php echo esc_attr($telephone); ?>" class="widefat">
    </p>
    <?php
}


// 3) Enregistrer les champs quand on clique sur "Publier" / "Mettre à jour"
function acteur_sauver_metabox($post_id) {
    if (!isset($_POST['acteur_nonce']) || !wp_verify_nonce($_POST['acteur_nonce'], 'acteur_sauver')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    update_post_meta($post_id, '_acteur_prenom',      sanitize_text_field($_POST['acteur_prenom']));
    update_post_meta($post_id, '_acteur_nom',         sanitize_text_field($_POST['acteur_nom']));
    update_post_meta($post_id, '_acteur_naissance',   sanitize_text_field($_POST['acteur_naissance']));
    update_post_meta($post_id, '_acteur_nationalite', sanitize_text_field($_POST['acteur_nationalite']));
    update_post_meta($post_id, '_acteur_email',       sanitize_email($_POST['acteur_email']));
    update_post_meta($post_id, '_acteur_telephone',   sanitize_text_field($_POST['acteur_telephone']));
}
add_action('save_post_acteur', 'acteur_sauver_metabox');


// 4) Le titre de l'acteur = "Prénom Nom" (automatique)
function acteur_creer_titre($data) {
    if ($data['post_type'] === 'acteur' && isset($_POST['acteur_prenom'], $_POST['acteur_nom'])) {
        $titre = sanitize_text_field($_POST['acteur_prenom']) . ' ' . sanitize_text_field($_POST['acteur_nom']);
        $data['post_title'] = $titre;
        $data['post_name']  = sanitize_title($titre); // l'URL : /acteurs/prenom-nom
    }
    return $data;
}
add_filter('wp_insert_post_data', 'acteur_creer_titre');