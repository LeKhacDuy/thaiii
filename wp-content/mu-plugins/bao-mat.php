<?php
/**
 * Plugin Name: BB Shop - Bao mat co ban
 * Description: Chan cac cach do ten dang nhap va giam thong tin lo ra ngoai.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// 1. Chan /?author=1 - cach pho bien nhat de do ten dang nhap
add_action( 'template_redirect', function () {
	if ( is_author() || ( ! is_admin() && isset( $_GET['author'] ) ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );

// 2. Chan REST API liet ke nguoi dung
add_filter( 'rest_endpoints', function ( $endpoints ) {
	unset( $endpoints['/wp/v2/users'] );
	unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	return $endpoints;
} );

// 3. Gop thong bao dang nhap sai lam mot, khong noi ro sai ten hay sai mat khau
add_filter( 'login_errors', function () {
	return 'Thông tin đăng nhập không đúng.';
} );

// 4. Bo so phien ban WordPress khoi ma nguon trang
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// 5. Bo link XML-RPC va RSD khong dung toi
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
add_filter( 'xmlrpc_enabled', '__return_false' );
