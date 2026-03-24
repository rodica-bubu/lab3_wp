<?php get_header(); ?>

<div class="container">

<main>
<?php
$args = array(
    'posts_per_page' => 5
);

$the_query = new WP_Query($args);

if ($the_query->have_posts()) :
    while ($the_query->have_posts()) : $the_query->the_post(); ?>

        <h2><?php the_title(); ?></h2>
        <p><?php the_excerpt(); ?></p>

    <?php endwhile;
    wp_reset_postdata();
endif;
?>
</main>

<?php get_sidebar(); ?>

</div>

<?php get_footer(); ?>
