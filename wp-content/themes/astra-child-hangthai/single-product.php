<?php
/**
 * Custom Single Product Template for BB Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div id="primary" class="content-area primary" style="width: 100%; max-width: 100%;">
    <main id="main" class="site-main">
        <?php
        while ( have_posts() ) :
            the_post();
            wc_get_template_part( 'content', 'single-product' );
        endwhile;
        ?>
    </main>
</div>

<?php
get_footer();
