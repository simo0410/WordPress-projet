<?php
if (!defined('ABSPATH')) exit;
films_header();
?>

<main class="fiche">
    <?php films_navigation(); ?>
    <h1>Tous les acteurs</h1>

    <?php if (have_posts()) : ?>
        <div class="grille-films">
            <?php while (have_posts()) : the_post();
                $nationalite = get_post_meta(get_the_ID(), '_acteur_nationalite', true);
            ?>
                <a class="carte-film" href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium'); ?>
                    <?php else : ?>
                        <div class="sans-photo">Pas de photo</div>
                    <?php endif; ?>
                    <span><?php the_title(); ?></span>
                    <small><?php echo esc_html($nationalite); ?></small>
                </a>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <p>Aucun acteur pour l'instant.</p>
    <?php endif; ?>
</main>

<?php films_footer(); ?>