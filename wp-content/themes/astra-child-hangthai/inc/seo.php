<?php
/**
 * SEO cho BB Shop: thẻ mô tả, thẻ chia sẻ mạng xã hội (Open Graph)
 * và dữ liệu có cấu trúc cho Google.
 *
 * Viết thẳng trong theme nên không cần cài thêm plugin.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Rút gọn văn bản thành một đoạn mô tả sạch, dài tối đa $limit ký tự.
 */
function hangthai_trim_desc( $text, $limit = 158 ) {
	$text = wp_strip_all_tags( strip_shortcodes( (string) $text ) );
	$text = preg_replace( '/\s+/u', ' ', $text );
	$text = trim( $text );

	if ( '' === $text ) {
		return '';
	}
	if ( mb_strlen( $text, 'UTF-8' ) <= $limit ) {
		return $text;
	}

	$cut = mb_substr( $text, 0, $limit, 'UTF-8' );
	$sp  = mb_strrpos( $cut, ' ', 0, 'UTF-8' );

	return rtrim( $sp ? mb_substr( $cut, 0, $sp, 'UTF-8' ) : $cut, ' ,.;:-' ) . '…';
}

/**
 * Mô tả của trang đang xem. Ưu tiên mô tả quản trị viên tự nhập.
 */
function hangthai_meta_description() {
	$shop = get_bloginfo( 'name' );

	if ( is_front_page() ) {
		return hangthai_trim_desc(
			get_bloginfo( 'description' ) . '. ' . hangthai_opt( 'footer_desc' )
		);
	}

	if ( is_singular() ) {
		$custom = get_post_meta( get_the_ID(), '_hangthai_seo_desc', true );
		if ( $custom ) {
			return hangthai_trim_desc( $custom );
		}

		$post = get_post();
		if ( $post && $post->post_excerpt ) {
			return hangthai_trim_desc( $post->post_excerpt );
		}
		if ( $post && $post->post_content ) {
			return hangthai_trim_desc( $post->post_content );
		}

		return hangthai_trim_desc( get_the_title() . ' — ' . $shop );
	}

	if ( is_product_category() || is_tax() ) {
		$term = get_queried_object();
		if ( $term && ! empty( $term->description ) ) {
			return hangthai_trim_desc( $term->description );
		}
		if ( $term ) {
			return hangthai_trim_desc( $term->name . ' nhập khẩu Thái Lan, giá tốt tại ' . $shop . '. Gọi ' . hangthai_hotline_display() . ' để được tư vấn.' );
		}
	}

	if ( is_search() ) {
		return hangthai_trim_desc( 'Kết quả tìm kiếm cho "' . get_search_query() . '" tại ' . $shop . '.' );
	}

	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return hangthai_trim_desc( 'Toàn bộ sản phẩm Thái Lan nhập khẩu tại ' . $shop . '. ' . hangthai_opt( 'footer_desc' ) );
	}

	return hangthai_trim_desc( get_bloginfo( 'description' ) . '. ' . hangthai_opt( 'footer_desc' ) );
}

/** Ảnh đại diện khi chia sẻ lên Facebook / Zalo. */
function hangthai_share_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		$img = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
		if ( $img ) {
			return $img[0];
		}
	}

	$logo_id = get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$img = wp_get_attachment_image_src( $logo_id, 'full' );
		if ( $img ) {
			return $img[0];
		}
	}

	return '';
}

/** Địa chỉ URL chuẩn của trang đang xem. */
function hangthai_canonical_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return get_permalink();
	}
	if ( is_product_category() || is_tax() || is_category() || is_tag() ) {
		$link = get_term_link( get_queried_object() );
		return is_wp_error( $link ) ? '' : $link;
	}
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return hangthai_shop_url();
	}
	return '';
}

/**
 * In các thẻ SEO vào <head>.
 */
function hangthai_output_head_tags() {
	$desc  = hangthai_meta_description();
	$title = wp_get_document_title();
	$image = hangthai_share_image();
	$url   = hangthai_canonical_url();
	$shop  = get_bloginfo( 'name' );

	echo "\n<!-- SEO BB Shop -->\n";

	if ( $desc ) {
		printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $desc ) );
	}

	// Trang tìm kiếm và 404 không nên vào chỉ mục của Google.
	if ( is_search() || is_404() ) {
		echo '<meta name="robots" content="noindex,follow" />' . "\n";
	}

	if ( $url && ! is_singular() ) {
		printf( '<link rel="canonical" href="%s" />' . "\n", esc_url( $url ) );
	}

	/* Open Graph — dùng cho Facebook, Zalo, Messenger */
	printf( '<meta property="og:site_name" content="%s" />' . "\n", esc_attr( $shop ) );
	printf( '<meta property="og:locale" content="vi_VN" />' . "\n" );
	printf( '<meta property="og:type" content="%s" />' . "\n", is_singular() ? 'article' : 'website' );
	printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( $title ) );
	if ( $desc ) {
		printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $desc ) );
	}
	if ( $url ) {
		printf( '<meta property="og:url" content="%s" />' . "\n", esc_url( $url ) );
	}
	if ( $image ) {
		printf( '<meta property="og:image" content="%s" />' . "\n", esc_url( $image ) );
		printf( '<meta property="og:image:alt" content="%s" />' . "\n", esc_attr( $shop ) );
	}

	/* Twitter / X */
	echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
	printf( '<meta name="twitter:title" content="%s" />' . "\n", esc_attr( $title ) );
	if ( $desc ) {
		printf( '<meta name="twitter:description" content="%s" />' . "\n", esc_attr( $desc ) );
	}
	if ( $image ) {
		printf( '<meta name="twitter:image" content="%s" />' . "\n", esc_url( $image ) );
	}
}
add_action( 'wp_head', 'hangthai_output_head_tags', 2 );

/**
 * Dữ liệu có cấu trúc: giúp Google hiểu đây là cửa hàng nào, ở đâu,
 * và hiển thị đường dẫn phân cấp trong kết quả tìm kiếm.
 */
function hangthai_output_schema() {
	$shop    = get_bloginfo( 'name' );
	$home    = home_url( '/' );
	$logo_id = get_theme_mod( 'custom_logo' );
	$logo    = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';

	$graph = [];

	/* Cửa hàng */
	$store = [
		'@type'       => 'Store',
		'@id'         => $home . '#store',
		'name'        => $shop,
		'url'         => $home,
		'telephone'   => hangthai_hotline_display(),
		'description' => hangthai_opt( 'footer_desc' ),
		'address'     => [
			'@type'           => 'PostalAddress',
			'streetAddress'   => hangthai_opt( 'address' ),
			'addressLocality' => 'Thành phố Hồ Chí Minh',
			'addressCountry'  => 'VN',
		],
		'openingHoursSpecification' => [
			[
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ],
				'opens'     => '08:00',
				'closes'    => '22:00',
			],
		],
	];
	if ( $logo ) {
		$store['image'] = $logo;
		$store['logo']  = $logo;
	}
	$graph[] = $store;

	/* Website + ô tìm kiếm hiện trong kết quả Google */
	$graph[] = [
		'@type'           => 'WebSite',
		'@id'             => $home . '#website',
		'url'             => $home,
		'name'            => $shop,
		'inLanguage'      => 'vi-VN',
		'publisher'       => [ '@id' => $home . '#store' ],
		'potentialAction' => [
			'@type'       => 'SearchAction',
			'target'      => [
				'@type'       => 'EntryPoint',
				'urlTemplate' => $home . '?s={search_term_string}&post_type=product',
			],
			'query-input' => 'required name=search_term_string',
		],
	];

	/* Đường dẫn phân cấp */
	$crumbs = [ [ 'name' => 'Trang Chủ', 'url' => $home ] ];

	if ( is_product_category() || is_tax() ) {
		$term = get_queried_object();
		if ( $term ) {
			$link = get_term_link( $term );
			$crumbs[] = [ 'name' => $term->name, 'url' => is_wp_error( $link ) ? '' : $link ];
		}
	} elseif ( is_singular( 'product' ) ) {
		$terms = get_the_terms( get_the_ID(), 'product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$first = reset( $terms );
			$link  = get_term_link( $first );
			$crumbs[] = [ 'name' => $first->name, 'url' => is_wp_error( $link ) ? '' : $link ];
		}
		$crumbs[] = [ 'name' => get_the_title(), 'url' => get_permalink() ];
	} elseif ( is_singular() ) {
		$crumbs[] = [ 'name' => get_the_title(), 'url' => get_permalink() ];
	}

	if ( count( $crumbs ) > 1 ) {
		$items = [];
		foreach ( $crumbs as $i => $c ) {
			$items[] = [
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $c['name'],
				'item'     => $c['url'],
			];
		}
		$graph[] = [
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $items,
		];
	}

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode(
			[ '@context' => 'https://schema.org', '@graph' => $graph ],
			JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
		)
	);
}
add_action( 'wp_head', 'hangthai_output_schema', 3 );

/**
 * Loại giỏ hàng, thanh toán và tài khoản khỏi sitemap.
 * Ở chế độ trưng bày, ba trang này chuyển hướng về trang sản phẩm
 * nên không có lý do để Google lập chỉ mục.
 */
function hangthai_sitemap_exclude( $args ) {
	if ( ! function_exists( 'wc_get_page_id' ) ) {
		return $args;
	}

	$exclude = array_filter( [
		wc_get_page_id( 'cart' ),
		wc_get_page_id( 'checkout' ),
		wc_get_page_id( 'myaccount' ),
	] );

	if ( $exclude ) {
		$args['post__not_in'] = array_merge(
			isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : [],
			$exclude
		);
	}

	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'hangthai_sitemap_exclude' );

/** Các trang giao dịch cũng không nên vào chỉ mục. */
function hangthai_noindex_shop_pages() {
	if ( ! function_exists( 'is_cart' ) ) {
		return;
	}
	if ( is_cart() || is_checkout() || is_account_page() ) {
		echo '<meta name="robots" content="noindex,nofollow" />' . "\n";
	}
}
add_action( 'wp_head', 'hangthai_noindex_shop_pages', 2 );

/**
 * Bỏ sitemap tác giả — website bán hàng không cần trang tác giả,
 * và nó chỉ làm lộ tên đăng nhập quản trị.
 */
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return ( 'users' === $name ) ? false : $provider;
}, 10, 2 );
