<?php

declare(strict_types=1);
get_header();

?>

<main class="page">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

            <article class="page__content">
                <?php the_post_thumbnail(); ?>
                <?php the_content(); ?>
            </article>

    <?php endwhile;
    endif; ?>

</main>

<?php get_footer(); ?>