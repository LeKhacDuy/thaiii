<?php
/**
 * Bài viết đơn lẻ (tin tức, chia sẻ kinh nghiệm).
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

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'th-page-card' ); ?>>

			<header class="th-page-header">
				<h1 class="th-page-title"><?php the_title(); ?></h1>
				<div class="th-post-meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
						<?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?>
					</time>
					<?php
					$th_cats = get_the_category_list( ', ' );
					if ( $th_cats ) :
						?>
						<span class="th-bc-sep">•</span>
						<span><?php echo wp_kses_post( $th_cats ); ?></span>
					<?php endif; ?>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="th-page-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>

			<div class="th-page-content">
				<?php the_content(); ?>
			</div>

			<footer class="th-page-help">
				<div class="th-page-help-text">
					<strong>Cần tư vấn sản phẩm?</strong>
					Gọi hotline hoặc nhắn Zalo để được hỗ trợ trực tiếp.
				</div>
				<?php hangthai_order_buttons( 'post' ); ?>
			</footer>

		</article>

		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>

	<?php endwhile; ?>

</div>

<?php
get_footer();
