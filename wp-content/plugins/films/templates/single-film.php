<?php
if (!defined('ABSPATH')) exit;
films_header();
?>

<main class="fiche">
    <?php films_navigation(); ?> 
    <?php while (have_posts()) : the_post();

        $id          = get_the_ID();
        $annee       = get_post_meta($id, '_film_annee', true);
        $acteurs_ids = get_post_meta($id, '_film_acteur'); // tableau d'ID
        $categories  = get_the_term_list($id, 'categorie_film', '', ', ');
    ?>

        <div class="fiche-haut">
            <div class="fiche-photo">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('medium'); ?>
                <?php else : ?>
                    <div class="sans-photo">Pas d'affiche</div>
                <?php endif; ?>
            </div>

            <div class="fiche-infos">
                <h1><?php the_title(); ?></h1>
                <ul>
                    <?php if ($annee) : ?>
                        <li><strong>Année :</strong> <?php echo esc_html($annee); ?></li>
                    <?php endif; ?>

                    <?php if ($categories && !is_wp_error($categories)) : ?>
                        <li><strong>Catégorie :</strong> <?php echo $categories; ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <?php if (get_the_content()) : ?>
            <section>
                <h2>Synopsis</h2>
                <?php the_content(); ?>
            </section>
        <?php endif; ?>

        <?php $video = get_post_meta($id, '_film_bande_annonce', true); ?>
        <?php if ($video) : ?>
            <section>
                <h2>Bande-annonce</h2>
                <div class="bande-annonce">
                    <?php echo wp_oembed_get($video); ?>
                </div>
            </section>
        <?php endif; ?>

        <section>
            <h2>Acteurs</h2>
            <?php if (empty($acteurs_ids)) : ?>
                <p>Aucun acteur pour ce film.</p>
            <?php else : ?>
                <div class="grille-films">
                    <?php foreach ($acteurs_ids as $acteur_id) : ?>
                        <a class="carte-film" href="<?php echo get_permalink($acteur_id); ?>">
                            <?php echo get_the_post_thumbnail($acteur_id, 'medium'); ?>
                            <span><?php echo esc_html(get_the_title($acteur_id)); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

    <?php endwhile; ?>
</main>

<?php films_footer(); ?>