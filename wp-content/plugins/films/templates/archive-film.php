<?php
if (!defined('ABSPATH')) exit;
films_header();
?>

<main class="fiche">
    <?php films_navigation(); ?>
    <h1>Tous les films</h1>

    <?php if (have_posts()) : ?>
        <div class="grille-films">
            <?php while (have_posts()) : the_post();
                $annee      = get_post_meta(get_the_ID(), '_film_annee', true);
                $categories = get_the_terms(get_the_ID(), 'categorie_film');
            ?>
                <a class="carte-film" href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium'); ?>
                    <?php else : ?>
                        <div class="sans-photo">Pas d'affiche</div>
                    <?php endif; ?>
                    <span><?php the_title(); ?></span>
                    <small>
                        <?php echo esc_html($annee); ?>
                        <?php if ($categories && !is_wp_error($categories)) : ?>
                            · <?php echo esc_html($categories[0]->name); ?>
                        <?php endif; ?>
                    </small>
                </a>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <p>Aucun film pour l'instant.</p>
    <?php endif; ?>
</main>

<?php films_footer(); ?>