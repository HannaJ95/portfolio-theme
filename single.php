<?php

declare(strict_types=1);
get_header();
?>

<main class="single-post">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

            <article class="single-post__content">
                <div class="single-post__thumbnail">
                    <?php the_post_thumbnail(); ?>
                </div>
                <?php the_content(); ?>
            </article>

    <?php endwhile;
    endif; ?>

</main>

<?php get_footer(); ?>