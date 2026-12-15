<?php
if (!defined('ABSPATH')) exit;
films_header();
?>

<main class="fiche">
    <?php films_navigation(); ?>
    <?php while (have_posts()) : the_post();

        $id          = get_the_ID();
        $prenom      = get_post_meta($id, '_acteur_prenom', true);
        $nom         = get_post_meta($id, '_acteur_nom', true);
        $naissance   = get_post_meta($id, '_acteur_naissance', true);
        $nationalite = get_post_meta($id, '_acteur_nationalite', true);
        $email       = get_post_meta($id, '_acteur_email', true);
        $telephone   = get_post_meta($id, '_acteur_telephone', true);
        $pdf_id      = get_post_meta($id, '_acteur_pdf', true);

        // Les films où cet acteur est coché
        $films = get_posts([
            'post_type'   => 'film',
            'numberposts' => -1,
            'meta_key'    => '_film_acteur',
            'meta_value'  => $id,
        ]);
    ?>

        <div class="fiche-haut">
            <div class="fiche-photo">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('medium'); ?>
                <?php else : ?>
                    <div class="sans-photo">Pas de photo</div>
                <?php endif; ?>
            </div>

            <div class="fiche-infos">
                <h1><?php echo esc_html($prenom . ' ' . $nom); ?></h1>
                <ul>
                    <li><strong>Prénom :</strong> <?php echo esc_html($prenom); ?></li>
                    <li><strong>Nom :</strong> <?php echo esc_html($nom); ?></li>

                    <?php if ($naissance) : ?>
                        <li><strong>Date de naissance :</strong> <?php echo esc_html(date_i18n('j F Y', strtotime($naissance))); ?></li>
                    <?php endif; ?>

                    <?php if ($nationalite) : ?>
                        <li><strong>Nationalité :</strong> <?php echo esc_html($nationalite); ?></li>
                    <?php endif; ?>

                    <?php if ($email) : ?>
                        <li><strong>Email :</strong> <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></li>
                    <?php endif; ?>

                    <?php if ($telephone) : ?>
                        <li><strong>Téléphone :</strong> <?php echo esc_html($telephone); ?></li>
                    <?php endif; ?>
                </ul>
                            <?php if ($pdf_id) : ?>
                <a class="bouton-pdf" href="<?php echo esc_url(wp_get_attachment_url($pdf_id)); ?>" download>
                    📄 Télécharger le PDF
                </a>
            <?php endif; ?>
            </div>
        </div>

        <?php if (get_the_content()) : ?>
            <section>
                <h2>Biographie</h2>
                <?php the_content(); ?>
            </section>
        <?php endif; ?>

        <section>
            <h2>Ses films</h2>
            <?php if (empty($films)) : ?>
                <p>Aucun film pour cet acteur.</p>
            <?php else : ?>
                <div class="grille-films">
                    <?php foreach ($films as $film) : ?>
                        <a class="carte-film" href="<?php echo get_permalink($film->ID); ?>">
                            <?php echo get_the_post_thumbnail($film->ID, 'medium'); ?>
                            <span><?php echo esc_html($film->post_title); ?></span>
                            <small><?php echo esc_html(get_post_meta($film->ID, '_film_annee', true)); ?></small>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <?php if (!empty($films)) : ?>
            <section>
                <h2>Bandes-annonces</h2>
                <?php foreach ($films as $film) :
                    $video = get_post_meta($film->ID, '_film_bande_annonce', true);
                    if (!$video) continue; // pas de bande-annonce → on passe au film suivant
                ?>
                    <div class="bande-annonce">
                        <h3><?php echo esc_html($film->post_title); ?></h3>
                        <?php echo wp_oembed_get($video); ?>
                    </div>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>

    <?php endwhile; ?>
</main>

<?php films_footer(); ?>