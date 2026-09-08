<?php
/**
 * Trang tĩnh: Giới thiệu, Liên hệ, các trang chính sách.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="th-layout-container th-page-container">

	<?php while ( have_posts() ) : the_post(); ?>

		<nav class="th-product-breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang Chủ</a>
			<span class="th-bc-sep">/</span>
			<span class="th-bc-current"><?php the_title(); ?></span>
		</nav>

		<article id="page-<?php the_ID(); ?>" <?php post_class( 'th-page-card' ); ?>>

			<header class="th-page-header">
				<h1 class="th-page-title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="th-page-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="th-page-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>

			<div class="th-page-content">
				<?php
				the_content();

				wp_link_pages( [
					'before' => '<div class="th-page-links">Trang: ',
					'after'  => '</div>',
				] );
				?>
			</div>

			<footer class="th-page-help">
				<div class="th-page-help-text">
					<strong>Cần hỗ trợ thêm?</strong>
					Gọi hotline hoặc nhắn Zalo, <?php echo esc_html( get_bloginfo( 'name' ) ); ?> tư vấn trực tiếp trong giờ mở cửa
					<?php echo esc_html( hangthai_opt( 'hours' ) ); ?>.
				</div>
				<?php hangthai_order_buttons( 'page' ); ?>
			</footer>

		</article>

	<?php endwhile; ?>

</div>

<?php
get_footer();
