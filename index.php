<?php

declare(strict_types=1);
get_header();

?>

<main class="index-posts">

    <?php if (have_posts()) : ?>
        <ul class="index-posts__list">
            <?php while (have_posts()) : the_post(); ?>
                <li class="index-posts__post">
                    <article class="index-posts__card">
                        <a href="<?php the_permalink(); ?>">
                            <div class="index-posts__thumbnail">
                                <?php the_post_thumbnail(); ?>
                            </div>
                            <h2><?php the_title(); ?></h2>
                        </a>
                    </article>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php endif; ?>

</main>

<?php get_footer(); ?>