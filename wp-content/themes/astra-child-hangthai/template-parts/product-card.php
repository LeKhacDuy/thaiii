<?php
/**
 * Thẻ sản phẩm dùng chung cho trang chủ, trang danh mục, tìm kiếm
 * và khối sản phẩm liên quan.
 *
 * Gọi qua hangthai_product_card( $product ).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$product = get_query_var( 'hangthai_card_product' );
if ( ! $product instanceof WC_Product ) {
	return;
}

$product_id  = $product->get_id();
$discount    = hangthai_discount_percent( $product );
$rating      = (float) $product->get_average_rating();
$review_nb   = (int) $product->get_review_count();
$permalink   = get_permalink( $product_id );
$regular     = (float) $product->get_regular_price();
$sale        = (float) $product->get_price();
?>
<div class="th-clean-product-card">

	<?php if ( $discount > 0 ) : ?>
		<span class="th-round-discount-badge">-<?php echo esc_html( $discount ); ?>%</span>
	<?php endif; ?>

	<a href="<?php echo esc_url( $permalink ); ?>" class="th-clean-thumb">
		<?php if ( has_post_thumbnail( $product_id ) ) : ?>
			<?php echo get_the_post_thumbnail( $product_id, 'woocommerce_thumbnail' ); ?>
		<?php else : ?>
			<span class="th-thumb-icon-placeholder"><?php echo wp_kses_post( wc_placeholder_img( 'woocommerce_thumbnail' ) ); ?></span>
		<?php endif; ?>
	</a>

	<div class="th-clean-card-body">
		<a href="<?php echo esc_url( $permalink ); ?>" class="th-clean-product-title" title="<?php echo esc_attr( $product->get_name() ); ?>">
			<?php echo esc_html( $product->get_name() ); ?>
		</a>

		<div class="th-clean-price-row">
			<span class="th-clean-price-now"><?php echo wp_kses_post( wc_price( $sale ) ); ?></span>
			<?php if ( $regular > $sale ) : ?>
				<span class="th-clean-price-was"><?php echo wp_kses_post( wc_price( $regular ) ); ?></span>
			<?php endif; ?>
		</div>

		<?php if ( $review_nb > 0 ) : ?>
			<div class="th-clean-rating-stars">
				<?php echo wp_kses_post( wc_get_rating_html( $rating, $review_nb ) ); ?>
				<span class="th-review-num">(<?php echo esc_html( $review_nb ); ?>)</span>
			</div>
		<?php endif; ?>

		<a href="<?php echo esc_url( $permalink ); ?>" class="th-card-detail-link">Xem chi tiết ›</a>
	</div>
</div>
