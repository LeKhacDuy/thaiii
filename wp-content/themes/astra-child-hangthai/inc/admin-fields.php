<?php
/**
 * Bổ sung ô nhập liệu trong wp-admin:
 *  - Tab "Hướng dẫn sử dụng" trong màn hình sửa sản phẩm.
 *  - Cột nhắc việc trong danh sách sản phẩm.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============ 2. TAB "HƯỚNG DẪN SỬ DỤNG" CỦA SẢN PHẨM ============ */

/** Thêm tab vào hộp "Dữ liệu sản phẩm". */
function hangthai_product_data_tab( $tabs ) {
	$tabs['hangthai_usage'] = [
		'label'    => 'Hướng dẫn sử dụng',
		'target'   => 'hangthai_usage_panel',
		'class'    => [],
		'priority' => 65,
	];
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'hangthai_product_data_tab' );

/** Nội dung tab: một ô soạn thảo lưu vào meta _hangthai_usage. */
function hangthai_product_data_panel() {
	global $post;
	$value = get_post_meta( $post->ID, '_hangthai_usage', true );
	?>
	<div id="hangthai_usage_panel" class="panel woocommerce_options_panel">
		<div style="padding:12px;">
			<p style="margin-top:0;">
				<strong>Hướng dẫn sử dụng / liều dùng</strong> — hiển thị thành một tab riêng ở trang sản phẩm.
				Để trống thì tab đó tự ẩn.
			</p>
			<?php
			wp_editor(
				$value,
				'hangthai_usage_editor',
				[
					'textarea_name' => 'hangthai_usage',
					'textarea_rows' => 10,
					'media_buttons' => false,
					'teeny'         => true,
				]
			);
			?>
		</div>
	</div>
	<?php
}
add_action( 'woocommerce_product_data_panels', 'hangthai_product_data_panel' );

/** Lưu nội dung hướng dẫn sử dụng. */
function hangthai_save_product_usage( $post_id ) {
	if ( ! isset( $_POST['hangthai_usage'] ) ) {
		return;
	}

	$usage = wp_kses_post( wp_unslash( $_POST['hangthai_usage'] ) );

	if ( '' === trim( wp_strip_all_tags( $usage ) ) ) {
		delete_post_meta( $post_id, '_hangthai_usage' );
	} else {
		update_post_meta( $post_id, '_hangthai_usage', $usage );
	}
}
add_action( 'woocommerce_process_product_meta', 'hangthai_save_product_usage' );

/* ============ 3. NHẮC VIỆC TRONG ADMIN ============ */

/**
 * Cảnh báo nhẹ khi sản phẩm còn thiếu ảnh hoặc mô tả, để biết
 * cần bổ sung gì mà không phải mở từng sản phẩm.
 */
function hangthai_product_todo_column( $columns ) {
	$columns['hangthai_todo'] = 'Cần bổ sung';
	return $columns;
}
add_filter( 'manage_edit-product_columns', 'hangthai_product_todo_column', 20 );

function hangthai_product_todo_content( $column, $post_id ) {
	if ( 'hangthai_todo' !== $column ) {
		return;
	}

	$missing = [];
	if ( ! has_post_thumbnail( $post_id ) ) {
		$missing[] = 'ảnh';
	}
	if ( '' === trim( get_post_field( 'post_content', $post_id ) ) ) {
		$missing[] = 'mô tả chi tiết';
	}
	if ( '' === trim( get_post_field( 'post_excerpt', $post_id ) ) ) {
		$missing[] = 'mô tả ngắn';
	}

	if ( empty( $missing ) ) {
		echo '<span style="color:#1e7e34">Đầy đủ</span>';
	} else {
		echo '<span style="color:#b32d2e">Thiếu ' . esc_html( implode( ', ', $missing ) ) . '</span>';
	}
}
add_action( 'manage_product_posts_custom_column', 'hangthai_product_todo_content', 20, 2 );

/* ============ 4. Ô MÔ TẢ SEO CHO TRANG & SẢN PHẨM ============ */

/**
 * Hộp nhập mô tả SEO. Đây là đoạn chữ hiện dưới tiêu đề khi khách
 * tìm thấy trang trên Google. Để trống thì tự lấy từ mô tả ngắn.
 */
function hangthai_seo_metabox() {
	foreach ( [ 'page', 'post', 'product' ] as $screen ) {
		add_meta_box(
			'hangthai_seo',
			'Mô tả hiển thị trên Google',
			'hangthai_seo_metabox_html',
			$screen,
			'normal',
			'default'
		);
	}
}
add_action( 'add_meta_boxes', 'hangthai_seo_metabox' );

function hangthai_seo_metabox_html( $post ) {
	$value = get_post_meta( $post->ID, '_hangthai_seo_desc', true );
	wp_nonce_field( 'hangthai_seo_save', 'hangthai_seo_nonce' );
	?>
	<p style="margin-top:0;">
		Đoạn mô tả ngắn hiện bên dưới tiêu đề khi khách tìm thấy trang này trên Google.
		Nên viết <strong>khoảng 120–158 ký tự</strong>. Để trống thì hệ thống tự lấy từ mô tả ngắn hoặc nội dung.
	</p>
	<textarea name="hangthai_seo_desc" id="hangthai_seo_desc" rows="3"
		style="width:100%;" maxlength="300"><?php echo esc_textarea( $value ); ?></textarea>
	<p class="description">
		Đã nhập: <strong id="hangthai_seo_count"><?php echo (int) mb_strlen( $value ); ?></strong> ký tự
	</p>
	<script>
	( function () {
		var box = document.getElementById( 'hangthai_seo_desc' );
		var out = document.getElementById( 'hangthai_seo_count' );
		if ( box && out ) {
			box.addEventListener( 'input', function () {
				out.textContent = box.value.length;
				out.style.color = ( box.value.length > 158 ) ? '#b32d2e' : '';
			} );
		}
	} )();
	</script>
	<?php
}

function hangthai_seo_metabox_save( $post_id ) {
	if ( ! isset( $_POST['hangthai_seo_nonce'] ) ||
		! wp_verify_nonce( sanitize_key( $_POST['hangthai_seo_nonce'] ), 'hangthai_seo_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$desc = isset( $_POST['hangthai_seo_desc'] )
		? sanitize_textarea_field( wp_unslash( $_POST['hangthai_seo_desc'] ) )
		: '';

	if ( '' === $desc ) {
		delete_post_meta( $post_id, '_hangthai_seo_desc' );
	} else {
		update_post_meta( $post_id, '_hangthai_seo_desc', $desc );
	}
}
add_action( 'save_post', 'hangthai_seo_metabox_save' );
