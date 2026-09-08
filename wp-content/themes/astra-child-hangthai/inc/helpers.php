<?php
/**
 * Hàm dùng chung: đọc thông tin liên hệ, danh mục, icon và thẻ sản phẩm.
 * Mọi template gọi qua đây thay vì viết cứng nội dung.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Giá trị mặc định của mọi tuỳ chọn. Đây là nguồn duy nhất, dùng chung
 * cho cả Customizer lẫn các template, để hai nơi không bao giờ lệch nhau.
 */
function hangthai_defaults() {
	return [
		// Thông tin liên hệ.
		'hotline'           => '0931867376',
		'hotline_display'   => '0931 867 376',
		'zalo_url'          => 'https://zalo.me/0931867376',
		'address'           => '93/8 Phạm Văn Hai, Phường Tân Sơn Hoà, TP. Hồ Chí Minh',
		'hours'             => '8:00 - 22:00 (T2 - CN)',
		'website_label'     => 'hangthaichinhhang.net',
		'top_slogan'        => '100% chính hãng | 100% chất lượng | 100% ưu đãi | Hỗ trợ tư vấn từ bác sĩ Trung tâm',
		'footer_desc'       => 'Chuyên cung cấp các sản phẩm Dược phẩm, Thuốc rắn Hoàng Gia, Dầu gió và Thực phẩm chức năng nhập khẩu chính hãng từ Thái Lan.',

		// Banner trang chủ. Đây là nội dung tạm — hãy thay bằng chương trình
		// khuyến mãi thật trong Giao diện > Tuỳ biến > Hàng Thái > Banner trang chủ.
		'banner_eyebrow'    => 'HÀNG THÁI LAN NHẬP KHẨU',
		'banner_title'      => 'CHÍNH HÃNG - GIÁ TỐT',
		'banner_condition'  => '',
		'banner_gift_text'  => '',
		'banner_gift_value' => '',
		'banner_cta_text'   => 'XEM TẤT CẢ SẢN PHẨM',
		'banner_cta_url'    => '',
		'banner_image'      => '',

		// Ba ô nhỏ dưới banner.
		'subbanner_1'       => 'tieu-dung-thai-lan',
		'subbanner_2'       => 'thuc-pham-thai-lan',
		'subbanner_3'       => 'cham-soc-toc',

		// Ba khối sản phẩm.
		'section1_cat'      => 'cham-soc-co-the',
		'section1_title'    => '',
		'section1_count'    => 5,
		'section2_cat'      => 'dau-gio-thai-lan',
		'section2_title'    => '',
		'section2_count'    => 4,
		'section3_cat'      => 'cham-soc-da-mat',
		'section3_title'    => '',
		'section3_count'    => 4,

		// Hiển thị chung.
		'hide_empty_cats'   => 1,
		'catalog_mode'      => 1,
	];
}

/**
 * Lấy một tuỳ chọn của theme (Giao diện > Tuỳ biến).
 *
 * Chỉ dùng giá trị mặc định khi quản trị viên chưa từng lưu tuỳ chọn đó.
 * Nếu đã lưu một giá trị rỗng (ví dụ chọn "Ẩn khối này") thì tôn trọng lựa chọn đó.
 */
function hangthai_opt( $key, $default = null ) {
	if ( null === $default ) {
		$defaults = hangthai_defaults();
		$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	}

	$value = get_theme_mod( 'hangthai_' . $key, null );

	return ( null === $value ) ? $default : $value;
}

/** Hotline dạng số để đặt vào link tel: */
function hangthai_hotline_raw() {
	return preg_replace( '/[^0-9+]/', '', hangthai_opt( 'hotline' ) );
}

/** Hotline dạng hiển thị, ví dụ "0931 867 376" */
function hangthai_hotline_display() {
	return hangthai_opt( 'hotline_display' );
}

/**
 * Bộ icon SVG dùng chung. Vẽ bằng nét, tự lấy màu chữ hiện tại
 * nên không cần file ảnh và không phụ thuộc phông emoji của máy khách.
 */
function hangthai_icon_svg( $name, $size = 18 ) {
	$paths = [
		'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.2-3.2"/>',
		'phone'    => '<path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.2.4 2.4.6 3.7.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.4c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.7.1.4 0 .8-.2 1z"/>',
		'chat'     => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-5.1A8 8 0 1 1 21 12z"/>',
		'location' => '<path d="M12 21s7-5.7 7-11a7 7 0 1 0-14 0c0 5.3 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.2 1.9"/>',
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'chevron'  => '<path d="m9 5 7 7-7 7"/>',
		'check'    => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
		'shield'   => '<path d="M12 3l7 3v5.5c0 4.3-3 8-7 9.5-4-1.5-7-5.2-7-9.5V6z"/>',
		'truck'    => '<path d="M3 7h10v9H3z"/><path d="M13 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.6"/><circle cx="17" cy="18" r="1.6"/>',
		'refresh'  => '<path d="M20 12a8 8 0 1 1-2.6-5.9"/><path d="M20 4v4h-4"/>',
		'store'    => '<path d="M4 9h16v11H4z"/><path d="M3 9l1.6-4h14.8L21 9"/><path d="M9 20v-6h6v6"/>',
		'cart'     => '<circle cx="9" cy="19" r="1.6"/><circle cx="17" cy="19" r="1.6"/><path d="M3 4h2l2.4 10.4h10L20 8H6"/>',
	];

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="th-ico th-ico--%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		(int) $size,
		$paths[ $name ]
	);
}

/** In trực tiếp một icon SVG. */
function hangthai_icon( $name, $size = 18 ) {
	echo hangthai_icon_svg( $name, $size ); // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Danh sách danh mục sản phẩm cấp 1 dùng cho menu dọc và footer.
 * Ẩn "Uncategorized" và, tuỳ tuỳ chọn, các danh mục chưa có sản phẩm.
 */
function hangthai_get_categories( $limit = 0 ) {
	$args = [
		'taxonomy'   => 'product_cat',
		'parent'     => 0,
		'orderby'    => 'menu_order',
		'hide_empty' => (bool) hangthai_opt( 'hide_empty_cats', 1 ),
		'exclude'    => [ (int) get_option( 'default_product_cat', 0 ) ],
	];
	if ( $limit > 0 ) {
		$args['number'] = $limit;
	}

	$terms = get_terms( $args );
	if ( is_wp_error( $terms ) ) {
		return [];
	}

	return array_filter(
		$terms,
		function ( $term ) {
			return 'uncategorized' !== $term->slug;
		}
	);
}

/**
 * Menu danh mục dọc, dùng chung cho trang chủ, trang danh mục và menu mobile.
 */
function hangthai_category_menu( $extra_class = '', $current_id = 0 ) {
	$terms = hangthai_get_categories();
	if ( empty( $terms ) ) {
		return;
	}
	?>
	<ul class="th-vert-list <?php echo esc_attr( $extra_class ); ?>">
		<?php foreach ( $terms as $term ) : ?>
			<li class="<?php echo ( $current_id === $term->term_id ) ? 'th-vert-active' : ''; ?>">
				<a href="<?php echo esc_url( get_term_link( $term ) ); ?>">
					<span class="th-menu-txt"><?php echo esc_html( $term->name ); ?></span>
					<span class="th-menu-arr" aria-hidden="true"><?php hangthai_icon( 'chevron' ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}

/**
 * Phần trăm giảm giá tính trực tiếp từ giá gốc và giá bán,
 * nên không bao giờ lệch với giá thật nhập trong admin.
 */
function hangthai_discount_percent( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return 0;
	}
	$regular = (float) $product->get_regular_price();
	$sale    = (float) $product->get_price();

	if ( $regular <= 0 || $sale <= 0 || $sale >= $regular ) {
		return 0;
	}

	return (int) round( ( $regular - $sale ) / $regular * 100 );
}

/**
 * In một thẻ sản phẩm. Dùng ở trang chủ, trang danh mục, tìm kiếm
 * và khối sản phẩm liên quan để mọi nơi hiển thị giống nhau.
 */
function hangthai_product_card( $product = null ) {
	if ( null === $product ) {
		global $product;
	}
	if ( ! $product instanceof WC_Product ) {
		$product = wc_get_product( get_the_ID() );
	}
	if ( ! $product ) {
		return;
	}
	set_query_var( 'hangthai_card_product', $product );
	get_template_part( 'template-parts/product-card' );
}

/**
 * Link trang danh sách sản phẩm (trang Shop của WooCommerce).
 */
function hangthai_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$url = wc_get_page_permalink( 'shop' );
		if ( $url ) {
			return $url;
		}
	}
	return home_url( '/' );
}
