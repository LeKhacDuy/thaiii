<?php
/**
 * Chế độ trưng bày: website chỉ giới thiệu sản phẩm, khách đặt hàng
 * qua hotline hoặc Zalo. Bật/tắt trong Giao diện > Tuỳ biến > Hàng Thái.
 *
 * WooCommerce vẫn hoạt động để quản lý sản phẩm, danh mục, ảnh và giá;
 * chỉ phần giỏ hàng và thanh toán bị tắt.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Chế độ trưng bày có đang bật không. */
function hangthai_is_catalog_mode() {
	return (bool) hangthai_opt( 'catalog_mode', 1 );
}

/**
 * Gỡ toàn bộ chức năng mua hàng khi chế độ trưng bày đang bật.
 */
function hangthai_setup_catalog_mode() {
	if ( ! hangthai_is_catalog_mode() || ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	// Sản phẩm không thể mua được -> WooCommerce tự ẩn mọi nút thêm vào giỏ.
	add_filter( 'woocommerce_is_purchasable', '__return_false' );

	// Gỡ nút "Thêm vào giỏ" khỏi danh sách sản phẩm.
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );

	// Ẩn thông báo và các đoạn script liên quan tới giỏ hàng.
	add_filter( 'woocommerce_product_single_add_to_cart_text', '__return_empty_string' );
	add_filter( 'woocommerce_get_script_data', 'hangthai_disable_cart_fragments', 10, 2 );
}
add_action( 'init', 'hangthai_setup_catalog_mode' );

/** Tắt cập nhật giỏ hàng qua AJAX cho nhẹ trang. */
function hangthai_disable_cart_fragments( $params, $handle ) {
	if ( 'wc-cart-fragments' === $handle ) {
		return [];
	}
	return $params;
}

/**
 * Chuyển hướng giỏ hàng / thanh toán / tài khoản về trang sản phẩm.
 * Giữ nguyên quyền truy cập cho quản trị viên để còn cấu hình WooCommerce.
 */
function hangthai_redirect_shop_pages() {
	if ( ! hangthai_is_catalog_mode() || ! function_exists( 'is_cart' ) ) {
		return;
	}
	if ( is_admin() || current_user_can( 'manage_woocommerce' ) ) {
		return;
	}

	if ( is_cart() || is_checkout() || is_account_page() ) {
		wp_safe_redirect( hangthai_shop_url(), 302 );
		exit;
	}
}
add_action( 'template_redirect', 'hangthai_redirect_shop_pages' );

/**
 * Ẩn các mục giỏ hàng / thanh toán / tài khoản khỏi mọi menu.
 */
function hangthai_filter_menu_items( $items ) {
	if ( ! hangthai_is_catalog_mode() || ! function_exists( 'wc_get_page_id' ) ) {
		return $items;
	}

	$hidden = array_filter( [
		wc_get_page_id( 'cart' ),
		wc_get_page_id( 'checkout' ),
		wc_get_page_id( 'myaccount' ),
	] );

	return array_filter(
		$items,
		function ( $item ) use ( $hidden ) {
			return ! ( 'page' === $item->object && in_array( (int) $item->object_id, $hidden, true ) );
		}
	);
}
add_filter( 'wp_nav_menu_objects', 'hangthai_filter_menu_items' );

/**
 * Nút liên hệ đặt hàng thay cho nút "Thêm vào giỏ".
 */
function hangthai_order_buttons( $context = 'single' ) {
	$hotline = hangthai_hotline_raw();
	$display = hangthai_hotline_display();
	$zalo    = hangthai_opt( 'zalo_url' );
	?>
	<div class="th-single-btn-group th-order-buttons th-order-<?php echo esc_attr( $context ); ?>">
		<a href="tel:<?php echo esc_attr( $hotline ); ?>" class="th-btn-add-cart">
			<?php hangthai_icon( 'phone' ); ?>Gọi đặt hàng: <?php echo esc_html( $display ); ?>
		</a>
		<a href="<?php echo esc_url( $zalo ); ?>" target="_blank" rel="noopener" class="th-btn-call-order">
			<?php hangthai_icon( 'chat' ); ?>Nhắn Zalo tư vấn
		</a>
	</div>
	<?php
}
