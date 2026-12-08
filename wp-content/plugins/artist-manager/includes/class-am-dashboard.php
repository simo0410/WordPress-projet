<?php

if (!defined('ABSPATH')) {
    exit;
}

class AM_Dashboard {

    public function __construct() {
        add_action('admin_menu', array($this, 'register_menu'));
        add_action('admin_enqueue_scripts', array($this, 'load_assets'));
    }

    /**
     * Création du menu principal
     */
    public function register_menu() {

        add_menu_page(
            'Artist Manager',
            'Artist Manager',
            'manage_options',
            'artist-manager',
            array($this, 'dashboard_page'),
            'dashicons-groups',
            25
        );
    }

    /**
     * Chargement des fichiers CSS
     */
    public function load_assets($hook) {

        if ($hook !== 'toplevel_page_artist-manager') {
            return;
        }

        wp_enqueue_style(
            'am-admin-style',
            AM_URL . 'admin/css/admin.css',
            array(),
            AM_VERSION
        );
    }

    /**
     * Affichage du tableau de bord
     */
    public function dashboard_page() {

        $counts = wp_count_posts('am_artist');

        $total = isset($counts->publish) ? $counts->publish : 0;
        $draft = isset($counts->draft) ? $counts->draft : 0;

        ?>

        <div class="wrap am-dashboard">

            <h1>Artist Manager</h1>

            <p class="am-subtitle">
                Bienvenue dans votre espace de gestion des artistes.
            </p>

            <div class="am-stats">

                <div class="am-card">
                    <span class="am-card-label">Artistes publiés</span>
                    <strong><?php echo esc_html($total); ?></strong>
                </div>

                <div class="am-card">
                    <span class="am-card-label">Brouillons</span>
                    <strong><?php echo esc_html($draft); ?></strong>
                </div>

            </div>

            <div class="am-panel">

                <h2>Gestion des artistes</h2>

                <p>
                    Gérez les fiches de vos artistes depuis cet espace.
                </p>

                <a href="<?php echo esc_url(admin_url('edit.php?post_type=am_artist')); ?>"
                   class="button button-primary">
                    Voir les artistes
                </a>

                <a href="<?php echo esc_url(admin_url('post-new.php?post_type=am_artist')); ?>"
                   class="button button-secondary">
                    Ajouter un artiste
                </a>

            </div>

        </div>

        <?php
    }
}