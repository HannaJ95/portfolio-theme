<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= get_stylesheet_directory_uri(); ?>/style.css">
    <title><?php print bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>

<body>

    <header>
        <nav class="site-nav">
            <a href="<?= home_url('/') ?>">Anna De Garcia, Makeup Artist</a>
            <?php if (is_single()) : ?>
                <span class="site-nav__title"><?php the_title(); ?></span>
            <?php endif; ?>
            <a href="<?= home_url('/about-me/') ?>">About Me</a>
        </nav>
    </header>