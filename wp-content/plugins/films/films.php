<?php
/*
Plugin Name: Films
Description: Ajoute les entités Acteur et Film
Version: 1.0
*/

if (!defined('ABSPATH')) exit;

// On charge les fichiers qui gèrent les champs (nom, prénom, etc.)
require_once plugin_dir_path(__FILE__) . 'inc/acteur-champs.php';
require_once plugin_dir_path(__FILE__) . 'inc/film-champs.php';


// 1) Créer les types "acteur" et "film" + la taxonomie "catégorie"
function films_creer_types() {

    // ----- ACTEUR -----
    register_post_type('acteur', [
        'labels' => [
            'name'                  => 'Acteurs',
            'singular_name'         => 'Acteur',
            'add_new'               => 'Ajouter un acteur',
            'add_new_item'          => 'Ajouter un acteur',
            'edit_item'             => "Modifier l'acteur",
            'featured_image'        => "Photo de l'acteur",
            'set_featured_image'    => 'Choisir la photo',
            'remove_featured_image' => 'Retirer la photo',
        ],
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-groups',
        'supports'     => ['editor', 'thumbnail'], // pas de 'title' : il est créé avec prénom + nom
        'show_in_rest' => false, // éditeur classique, plus simple pour nos champs
        'rewrite'      => ['slug' => 'acteurs'],
    ]);

    // ----- FILM -----
    register_post_type('film', [
        'labels' => [
            'name'                  => 'Films',
            'singular_name'         => 'Film',
            'add_new'               => 'Ajouter un film',
            'add_new_item'          => 'Ajouter un film',
            'edit_item'             => 'Modifier le film',
            'featured_image'        => 'Affiche du film',
            'set_featured_image'    => "Choisir l'affiche",
            'remove_featured_image' => "Retirer l'affiche",
        ],
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-video-alt2',
        'supports'     => ['title', 'editor', 'thumbnail'],
        'show_in_rest' => false,
        'rewrite'      => ['slug' => 'films'],
    ]);

    // ----- CATÉGORIE DE FILM -----
    register_taxonomy('categorie_film', 'film', [
        'labels' => [
            'name'          => 'Catégories',
            'singular_name' => 'Catégorie',
            'add_new_item'  => 'Ajouter une catégorie',
        ],
        'hierarchical'      => true,
        'show_admin_column' => true,
        'rewrite'           => ['slug' => 'categorie-film'],
    ]);
}
add_action('init', 'films_creer_types');


// 2) Activer les images mises en avant (photo / affiche)
function films_activer_images() {
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'films_activer_images');


// 3) Utiliser NOS fichiers d'affichage pour un acteur et un film
function films_choisir_template($template) {
    if (is_singular('acteur')) {
        return plugin_dir_path(__FILE__) . 'templates/single-acteur.php';
    }
    if (is_singular('film')) {
        return plugin_dir_path(__FILE__) . 'templates/single-film.php';
    }
        if (is_post_type_archive('acteur')) {
        return plugin_dir_path(__FILE__) . 'templates/archive-acteur.php';
    }
    if (is_post_type_archive('film')) {
        return plugin_dir_path(__FILE__) . 'templates/archive-film.php';
    }
    return $template;
}
add_filter('template_include', 'films_choisir_template');


// 4) Charger le CSS
function films_charger_css() {
        if (is_singular(['acteur', 'film']) || is_post_type_archive(['acteur', 'film'])) {
        wp_enqueue_style('films-style', plugin_dir_url(__FILE__) . 'css/films.css');
    }
}
add_action('wp_enqueue_scripts', 'films_charger_css');


// 5) Haut et bas de page : marche avec un thème classique ET un thème "blocs" (Twenty Twenty-Four/Five)
function films_header() {
    if (!wp_is_block_theme()) {
        get_header();
        return;
    }
    $header = do_blocks('<!-- wp:template-part {"slug":"header","tagName":"header"} /-->');
    ?>
    <!DOCTYPE html>
    <html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?php wp_head(); ?>
    </head>
    <body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <div class="wp-site-blocks">
    <?php
    echo $header;
}

function films_footer() {
    if (!wp_is_block_theme()) {
        get_footer();
        return;
    }
    echo do_blocks('<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->');
    ?>
    </div>
    <?php wp_footer(); ?>
    </body>
    </html>
    <?php
}

// 6) Sur /acteurs et /films : tout afficher, trié par ordre alphabétique
function films_tout_afficher($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_post_type_archive(['acteur', 'film'])) {
        $query->set('posts_per_page', -1);
        $query->set('orderby', 'title');
        $query->set('order', 'ASC');
    }
}
add_action('pre_get_posts', 'films_tout_afficher');

// 7) Petit menu "Acteurs | Films" affiché en haut de nos pages
function films_navigation() {
    $page_acteurs = is_post_type_archive('acteur') || is_singular('acteur');
    $page_films   = is_post_type_archive('film') || is_singular('film');
    ?>
    <nav class="films-nav">
        <a href="<?php echo esc_url(get_post_type_archive_link('acteur')); ?>" class="<?php echo $page_acteurs ? 'actif' : ''; ?>">👥 Acteurs</a>
        <a href="<?php echo esc_url(get_post_type_archive_link('film')); ?>" class="<?php echo $page_films ? 'actif' : ''; ?>">🎬 Films</a>
    </nav>
    <?php
}

// 8) Shortcode [derniers_films] : affiche les 4 derniers films ajoutés
function films_shortcode_derniers() {
    $films = get_posts([
        'post_type'   => 'film',
        'numberposts' => 4,
        'orderby'     => 'date',
        'order'       => 'DESC',
    ]);

    if (empty($films)) {
        return '<p>Aucun film pour l\'instant.</p>';
    }

    // On charge le CSS du plugin sur cette page aussi
    wp_enqueue_style('films-style', plugin_dir_url(__FILE__) . 'css/films.css');

    ob_start(); // on "enregistre" le HTML au lieu de l'afficher directement
    ?>
    <div class="grille-films">
        <?php foreach ($films as $film) : ?>
            <a class="carte-film" href="<?php echo get_permalink($film->ID); ?>">
                <?php if (has_post_thumbnail($film->ID)) : ?>
                    <?php echo get_the_post_thumbnail($film->ID, 'medium'); ?>
                <?php else : ?>
                    <div class="sans-photo">Pas d'affiche</div>
                <?php endif; ?>
                <span><?php echo esc_html($film->post_title); ?></span>
                <small><?php echo esc_html(get_post_meta($film->ID, '_film_annee', true)); ?></small>
            </a>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean(); // un shortcode doit RENVOYER le HTML
}
add_shortcode('derniers_films', 'films_shortcode_derniers');