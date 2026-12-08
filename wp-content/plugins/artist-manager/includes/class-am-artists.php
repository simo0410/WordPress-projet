<?php

if (!defined('ABSPATH')) {
    exit;
}

class AM_Artists {

    public function __construct() {
        add_action('init', array($this, 'register_artist'));
    }

    /**
     * Enregistrement du type de contenu Artiste
     */
    public function register_artist() {

        $labels = array(
            'name'               => 'Artistes',
            'singular_name'      => 'Artiste',
            'add_new'            => 'Ajouter un artiste',
            'add_new_item'       => 'Ajouter un nouvel artiste',
            'edit_item'          => 'Modifier l’artiste',
            'new_item'           => 'Nouvel artiste',
            'view_item'          => 'Voir l’artiste',
            'search_items'       => 'Rechercher un artiste',
            'not_found'          => 'Aucun artiste trouvé',
            'all_items'          => 'Tous les artistes',
            'menu_name'          => 'Artistes',
        );

        $args = array(
            'labels'             => $labels,
            'public'             => false,
            'show_ui'            => true,
            'show_in_menu'       => 'artist-manager',
            'show_in_rest'       => false,
            'publicly_queryable' => false,
            'exclude_from_search'=> true,
            'has_archive'        => false,
            'rewrite'            => false,
            'menu_icon'          => 'dashicons-groups',
            'supports'           => array(
                'title',
                'editor',
                'thumbnail',
                'excerpt'
            ),
        );

        register_post_type('am_artist', $args);
    }
}