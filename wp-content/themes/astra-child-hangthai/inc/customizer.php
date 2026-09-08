<?php
/**
 * Tuỳ biến giao diện (Giao diện > Tuỳ biến > Hàng Thái).
 * Cho phép đổi thông tin liên hệ, banner và chọn danh mục cho từng
 * khối ở trang chủ mà không cần sửa code.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Danh sách danh mục sản phẩm để đổ vào ô chọn của Customizer.
 */
function hangthai_category_choices( $empty_label = '— Chọn danh mục —' ) {
	$choices = [ '' => $empty_label ];

	$terms = get_terms( [
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
	] );

	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$choices[ $term->slug ] = $term->name . ' (' . $term->count . ')';
		}
	}

	return $choices;
}

function hangthai_customize_register( $wp_customize ) {

	$defaults = hangthai_defaults();

	$wp_customize->add_panel( 'hangthai_panel', [
		'title'    => 'Hàng Thái – Cài đặt website',
		'priority' => 20,
	] );

	/* ---------------- 1. Thông tin liên hệ ---------------- */
	$wp_customize->add_section( 'hangthai_contact', [
		'title'       => 'Thông tin liên hệ',
		'panel'       => 'hangthai_panel',
		'description' => 'Hiển thị ở thanh trên cùng, header, footer và trang sản phẩm.',
	] );

	$contact_fields = [
		'hotline'         => 'Hotline (chỉ số, dùng cho nút gọi)',
		'hotline_display' => 'Hotline (dạng hiển thị)',
		'zalo_url'        => 'Link Zalo',
		'address'         => 'Địa chỉ cửa hàng',
		'hours'           => 'Giờ mở cửa',
		'website_label'   => 'Tên miền hiển thị trên banner',
		'top_slogan'      => 'Slogan thanh trên cùng',
		'footer_desc'     => 'Giới thiệu ngắn ở chân trang',
	];

	foreach ( $contact_fields as $key => $label ) {
		$wp_customize->add_setting( 'hangthai_' . $key, [
			'default'           => $defaults[ $key ],
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'refresh',
		] );
		$wp_customize->add_control( 'hangthai_' . $key, [
			'label'   => $label,
			'section' => 'hangthai_contact',
			'type'    => 'footer_desc' === $key ? 'textarea' : 'text',
		] );
	}

	/* ---------------- 2. Banner trang chủ ---------------- */
	$wp_customize->add_section( 'hangthai_banner', [
		'title'       => 'Banner trang chủ',
		'panel'       => 'hangthai_panel',
		'description' => 'Banner lớn màu xanh ở đầu trang chủ.',
	] );

	$banner_fields = [
		'banner_eyebrow'    => [ 'Dòng chữ nhỏ phía trên', 'text' ],
		'banner_title'      => [ 'Tiêu đề lớn', 'text' ],
		'banner_condition'  => [ 'Điều kiện khuyến mãi', 'text' ],
		'banner_gift_text'  => [ 'Nội dung quà tặng', 'text' ],
		'banner_gift_value' => [ 'Giá trị quà tặng', 'text' ],
		'banner_cta_text'   => [ 'Chữ trên nút bấm', 'text' ],
		'banner_cta_url'    => [ 'Link khi bấm nút (để trống = trang Tất cả sản phẩm)', 'url' ],
	];

	foreach ( $banner_fields as $key => $field ) {
		$wp_customize->add_setting( 'hangthai_' . $key, [
			'default'           => $defaults[ $key ],
			'sanitize_callback' => 'url' === $field[1] ? 'esc_url_raw' : 'wp_kses_post',
		] );
		$wp_customize->add_control( 'hangthai_' . $key, [
			'label'   => $field[0],
			'section' => 'hangthai_banner',
			'type'    => 'text',
		] );
	}

	$wp_customize->add_setting( 'hangthai_banner_image', [
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	] );
	$wp_customize->add_control(
		new WP_Customize_Image_Control( $wp_customize, 'hangthai_banner_image', [
			'label'       => 'Ảnh nền banner (không bắt buộc)',
			'description' => 'Để trống sẽ dùng nền màu xanh mặc định.',
			'section'     => 'hangthai_banner',
		] )
	);

	/* ---------------- 3. Ba ô nhỏ dưới banner ---------------- */
	$wp_customize->add_section( 'hangthai_subbanners', [
		'title'       => '3 ô nhỏ dưới banner',
		'panel'       => 'hangthai_panel',
		'description' => 'Mỗi ô trỏ về một danh mục. Tiêu đề và mô tả lấy từ danh mục đó.',
	] );

	for ( $i = 1; $i <= 3; $i++ ) {
		$wp_customize->add_setting( 'hangthai_subbanner_' . $i, [
			'default'           => $defaults[ 'subbanner_' . $i ],
			'sanitize_callback' => 'sanitize_text_field',
		] );
		$wp_customize->add_control( 'hangthai_subbanner_' . $i, [
			'label'   => 'Ô số ' . $i . ' – danh mục',
			'section' => 'hangthai_subbanners',
			'type'    => 'select',
			'choices' => hangthai_category_choices( '— Ẩn ô này —' ),
		] );
	}

	/* ---------------- 4. Các khối sản phẩm trang chủ ---------------- */
	$wp_customize->add_section( 'hangthai_sections', [
		'title'       => 'Khối sản phẩm trang chủ',
		'panel'       => 'hangthai_panel',
		'description' => 'Chọn danh mục cho từng khối. Bỏ chọn danh mục để ẩn khối đó.',
	] );

	for ( $i = 1; $i <= 3; $i++ ) {
		$wp_customize->add_setting( 'hangthai_section' . $i . '_cat', [
			'default'           => $defaults[ 'section' . $i . '_cat' ],
			'sanitize_callback' => 'sanitize_text_field',
		] );
		$wp_customize->add_control( 'hangthai_section' . $i . '_cat', [
			'label'   => 'Khối ' . $i . ' – danh mục',
			'section' => 'hangthai_sections',
			'type'    => 'select',
			'choices' => hangthai_category_choices( '— Ẩn khối này —' ),
		] );

		$wp_customize->add_setting( 'hangthai_section' . $i . '_title', [
			'default'           => $defaults[ 'section' . $i . '_title' ],
			'sanitize_callback' => 'sanitize_text_field',
		] );
		$wp_customize->add_control( 'hangthai_section' . $i . '_title', [
			'label'       => 'Khối ' . $i . ' – tiêu đề',
			'description' => 'Để trống sẽ lấy tên danh mục.',
			'section'     => 'hangthai_sections',
			'type'        => 'text',
		] );

		$wp_customize->add_setting( 'hangthai_section' . $i . '_count', [
			'default'           => $defaults[ 'section' . $i . '_count' ],
			'sanitize_callback' => 'absint',
		] );
		$wp_customize->add_control( 'hangthai_section' . $i . '_count', [
			'label'       => 'Khối ' . $i . ' – số sản phẩm',
			'section'     => 'hangthai_sections',
			'type'        => 'number',
			'input_attrs' => [ 'min' => 1, 'max' => 20 ],
		] );
	}

	/* ---------------- 5. Hiển thị chung ---------------- */
	$wp_customize->add_section( 'hangthai_display', [
		'title' => 'Tuỳ chọn hiển thị',
		'panel' => 'hangthai_panel',
	] );

	$wp_customize->add_setting( 'hangthai_hide_empty_cats', [
		'default'           => $defaults['hide_empty_cats'],
		'sanitize_callback' => 'absint',
	] );
	$wp_customize->add_control( 'hangthai_hide_empty_cats', [
		'label'       => 'Ẩn danh mục chưa có sản phẩm',
		'description' => 'Tránh việc khách bấm vào danh mục trống.',
		'section'     => 'hangthai_display',
		'type'        => 'checkbox',
	] );

	$wp_customize->add_setting( 'hangthai_catalog_mode', [
		'default'           => $defaults['catalog_mode'],
		'sanitize_callback' => 'absint',
	] );
	$wp_customize->add_control( 'hangthai_catalog_mode', [
		'label'       => 'Chế độ trưng bày (tắt giỏ hàng & thanh toán)',
		'description' => 'Khách xem sản phẩm rồi đặt hàng qua hotline / Zalo.',
		'section'     => 'hangthai_display',
		'type'        => 'checkbox',
	] );
}
add_action( 'customize_register', 'hangthai_customize_register' );
