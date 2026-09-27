<?php
/**
 * Plugin Name: BB Shop - Tu xoa cache
 * Description: Xoa cache nginx moi khi noi dung thay doi, de sua xong la
 *              thay ngay thay vi doi 10 phut cho cache het han.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'HANGTHAI_CACHE_DIR', '/var/cache/nginx/bbshop' );

function hangthai_xoa_cache_nginx() {
	$dir = HANGTHAI_CACHE_DIR;
	if ( ! is_dir( $dir ) || ! is_writable( $dir ) ) {
		return;
	}

	$it = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $dir, RecursiveDirectoryIterator::SKIP_DOTS ),
		RecursiveIteratorIterator::CHILD_FIRST
	);
	foreach ( $it as $f ) {
		$f->isDir() ? @rmdir( $f->getPathname() ) : @unlink( $f->getPathname() );
	}
}

// Khi dang, sua, xoa bai viet hoac san pham
add_action( 'save_post',    'hangthai_xoa_cache_nginx', 20 );
add_action( 'deleted_post', 'hangthai_xoa_cache_nginx', 20 );
add_action( 'trashed_post', 'hangthai_xoa_cache_nginx', 20 );

// Khi them, sua, xoa danh muc
add_action( 'created_term', 'hangthai_xoa_cache_nginx', 20 );
add_action( 'edited_term',  'hangthai_xoa_cache_nginx', 20 );
add_action( 'delete_term',  'hangthai_xoa_cache_nginx', 20 );

// Khi doi tuy chon giao dien hoac menu
add_action( 'customize_save_after', 'hangthai_xoa_cache_nginx', 20 );
add_action( 'wp_update_nav_menu',   'hangthai_xoa_cache_nginx', 20 );

// Khi kho hang thay doi
add_action( 'woocommerce_product_set_stock',   'hangthai_xoa_cache_nginx', 20 );
add_action( 'woocommerce_variation_set_stock', 'hangthai_xoa_cache_nginx', 20 );

// Nut xoa cache thu cong tren thanh quan tri
add_action( 'admin_bar_menu', function ( $bar ) {
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	$bar->add_node( [
		'id'    => 'hangthai-xoa-cache',
		'title' => 'Xoá cache',
		'href'  => wp_nonce_url( admin_url( '?hangthai_xoa_cache=1' ), 'hangthai_xoa_cache' ),
	] );
}, 100 );

add_action( 'admin_init', function () {
	if ( isset( $_GET['hangthai_xoa_cache'] )
		&& current_user_can( 'manage_options' )
		&& check_admin_referer( 'hangthai_xoa_cache' ) ) {
		hangthai_xoa_cache_nginx();
		wp_cache_flush();
		wp_safe_redirect( admin_url() );
		exit;
	}
} );
