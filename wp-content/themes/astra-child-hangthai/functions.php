<?php
/**
 * Astra Child Theme "BB Shop"
 *
 * Toàn bộ nội dung hiển thị (danh mục, sản phẩm, thông tin liên hệ, banner)
 * được lấy từ database hoặc Customizer để quản trị hoàn toàn trong wp-admin.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HANGTHAI_VERSION', '3.0.0' );
define( 'HANGTHAI_DIR', get_stylesheet_directory() );

require_once HANGTHAI_DIR . '/inc/helpers.php';
require_once HANGTHAI_DIR . '/inc/customizer.php';
require_once HANGTHAI_DIR . '/inc/admin-fields.php';
require_once HANGTHAI_DIR . '/inc/catalog-mode.php';
require_once HANGTHAI_DIR . '/inc/seo.php';

/**
 * Nạp CSS / JS. Dùng filemtime làm version để trình duyệt tự cập nhật
 * khi file thay đổi, nhưng vẫn cache được giữa các lần tải trang.
 */
function hangthai_enqueue_assets() {
	$css = HANGTHAI_DIR . '/style.css';
	$js  = HANGTHAI_DIR . '/assets/js/theme.js';

	wp_enqueue_style( 'astra-parent-style', get_template_directory_uri() . '/style.css', [], HANGTHAI_VERSION );
	wp_enqueue_style(
		'astra-child-style',
		get_stylesheet_uri(),
		[ 'astra-parent-style' ],
		file_exists( $css ) ? filemtime( $css ) : HANGTHAI_VERSION
	);
	wp_enqueue_script(
		'hangthai-theme',
		get_stylesheet_directory_uri() . '/assets/js/theme.js',
		[],
		file_exists( $js ) ? filemtime( $js ) : HANGTHAI_VERSION,
		true
	);

	if ( is_singular( 'product' ) && comments_open() ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'hangthai_enqueue_assets' );

/**
 * Khai báo vị trí menu để quản trị link ở thanh trên cùng bằng
 * Giao diện > Menu thay vì sửa code.
 */
function hangthai_register_menus() {
	register_nav_menus( [
		'th_top_bar'       => 'Thanh trên cùng (Tin tức, Giới thiệu...)',
		'th_footer_policy' => 'Chân trang – Chính sách',
	] );
}
add_action( 'after_setup_theme', 'hangthai_register_menus' );

/**
 * Bật hỗ trợ gallery ảnh sản phẩm của WooCommerce (zoom, lightbox, slider)
 * để ảnh thêm từ admin hiển thị đầy đủ.
 */
function hangthai_woocommerce_support() {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'hangthai_woocommerce_support' );

/**
 * Bản dịch chính thức của WooCommerce dịch cả "Your rating" (chấm sao) và
 * "Your review" (ô nhận xét) thành "Đánh giá của bạn", khiến hai ô khác nhau
 * trùng nhãn. Đổi nhãn ô nhận xét cho rõ nghĩa.
 */
function hangthai_fix_review_labels( $translated, $text, $domain ) {
	if ( 'woocommerce' !== $domain ) {
		return $translated;
	}

	if ( 'Your review' === $text ) {
		return 'Nhận xét của bạn';
	}

	return $translated;
}
add_filter( 'gettext', 'hangthai_fix_review_labels', 20, 3 );
