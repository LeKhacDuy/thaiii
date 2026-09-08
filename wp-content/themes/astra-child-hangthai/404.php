<?php
/**
 * Trang báo không tìm thấy nội dung.
 * Thay vì ngõ cụt, đưa khách về ô tìm kiếm và danh mục sản phẩm.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="th-layout-container th-page-container">

	<div class="th-page-card th-404-card">

		<div class="th-404-code">404</div>
		<h1 class="th-page-title">Không tìm thấy trang này</h1>
		<p class="th-404-desc">
			Trang bạn tìm có thể đã được đổi tên hoặc gỡ bỏ. Bạn thử tìm sản phẩm bằng ô bên dưới,
			hoặc xem các danh mục đang có.
		</p>

		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="th-404-search">
			<input type="hidden" name="post_type" value="product" />
			<label for="th-404-field" class="screen-reader-text">Tìm sản phẩm</label>
			<input type="search" id="th-404-field" name="s" placeholder="Nhập tên sản phẩm..." class="th-search-field" />
			<button type="submit" class="th-view-all-green-btn">Tìm kiếm</button>
		</form>

		<?php
		$th_cats = hangthai_get_categories( 8 );
		if ( ! empty( $th_cats ) ) :
			?>
			<div class="th-404-cats">
				<div class="th-404-cats-title">Danh mục sản phẩm</div>
				<div class="th-404-cat-links">
					<?php foreach ( $th_cats as $th_cat ) : ?>
						<a href="<?php echo esc_url( get_term_link( $th_cat ) ); ?>"><?php echo esc_html( $th_cat->name ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="th-404-actions">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="th-btn-add-cart">Về trang chủ</a>
			<a href="tel:<?php echo esc_attr( hangthai_hotline_raw() ); ?>" class="th-btn-call-order">
				<?php hangthai_icon( 'phone' ); ?>Gọi <?php echo esc_html( hangthai_hotline_display() ); ?>
			</a>
		</div>

	</div>

</div>

<?php
get_footer();
