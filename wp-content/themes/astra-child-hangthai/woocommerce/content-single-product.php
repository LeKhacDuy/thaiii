<?php
/**
 * Trang chi tiết sản phẩm.
 *
 * Toàn bộ nội dung (ảnh, giá, mô tả ngắn, mô tả chi tiết, hướng dẫn sử dụng,
 * đánh giá) lấy từ dữ liệu nhập trong wp-admin.
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product instanceof WC_Product ) {
	$product = wc_get_product( get_the_ID() );
}
if ( ! $product ) {
	return;
}

$th_id       = $product->get_id();
$th_discount = hangthai_discount_percent( $product );
$th_reviews  = (int) $product->get_review_count();
$th_rating   = (float) $product->get_average_rating();
$th_regular  = (float) $product->get_regular_price();
$th_sale     = (float) $product->get_price();
$th_saving   = ( $th_regular > $th_sale ) ? ( $th_regular - $th_sale ) : 0;
$th_usage    = get_post_meta( $th_id, '_hangthai_usage', true );
$th_terms    = get_the_terms( $th_id, 'product_cat' );
$th_cat      = ( $th_terms && ! is_wp_error( $th_terms ) ) ? reset( $th_terms ) : null;
$th_gallery  = $product->get_gallery_image_ids();
?>

<div class="th-layout-container th-single-product-container">

    <!-- 1. ĐƯỜNG DẪN -->
    <nav class="th-product-breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang Chủ</a>
        <span class="th-bc-sep">/</span>
        <?php if ( $th_cat ) : ?>
            <a href="<?php echo esc_url( get_term_link( $th_cat ) ); ?>"><?php echo esc_html( $th_cat->name ); ?></a>
            <span class="th-bc-sep">/</span>
        <?php endif; ?>
        <span class="th-bc-current"><?php the_title(); ?></span>
    </nav>

    <!-- 2. KHỐI THÔNG TIN CHÍNH -->
    <div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'th-single-product-card', $product ); ?>>

        <!-- Cột trái: ảnh -->
        <div class="th-single-media-col">
            <div class="th-single-image-box">
                <?php if ( $th_discount > 0 ) : ?>
                    <span class="th-single-discount-badge">-<?php echo esc_html( $th_discount ); ?>%</span>
                <?php endif; ?>

                <?php if ( has_post_thumbnail( $th_id ) ) : ?>
                    <?php echo get_the_post_thumbnail( $th_id, 'woocommerce_single', [ 'class' => 'th-single-main-img' ] ); ?>
                <?php else : ?>
                    <div class="th-single-icon-placeholder"><?php echo wp_kses_post( wc_placeholder_img( 'woocommerce_single' ) ); ?></div>
                <?php endif; ?>
            </div>

            <?php
            // Anh dai dien dung dau, roi toi anh trong thu vien.
            // Bam vao anh nho se doi anh lon tai cho, khong mo tab moi.
            $th_thumbs = [];
            if ( has_post_thumbnail( $th_id ) ) {
                $th_thumbs[] = get_post_thumbnail_id( $th_id );
            }
            $th_thumbs = array_merge( $th_thumbs, $th_gallery );

            if ( count( $th_thumbs ) > 1 ) :
                ?>
                <div class="th-single-gallery">
                    <?php foreach ( $th_thumbs as $th_i => $th_img_id ) : ?>
                        <button type="button"
                                class="th-gallery-thumb<?php echo 0 === $th_i ? ' active' : ''; ?>"
                                data-anh-lon="<?php echo esc_url( wp_get_attachment_image_url( $th_img_id, 'woocommerce_single' ) ); ?>"
                                aria-label="Xem ảnh <?php echo esc_attr( $th_i + 1 ); ?>">
                            <?php echo wp_get_attachment_image( $th_img_id, 'woocommerce_gallery_thumbnail' ); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="th-single-under-media-trust">
                <div class="th-under-item"><?php hangthai_icon( 'shield', 16 ); ?>100% Chính Hãng</div>
                <div class="th-under-item"><?php hangthai_icon( 'refresh', 16 ); ?>Đổi trả 3 ngày</div>
                <div class="th-under-item"><?php hangthai_icon( 'truck', 16 ); ?>Kiểm tra COD</div>
            </div>
        </div>

        <!-- Cột phải: thông tin & đặt hàng -->
        <div class="th-single-summary-col">

            <?php if ( $th_cat ) : ?>
                <div class="th-single-cat-name">
                    <a href="<?php echo esc_url( get_term_link( $th_cat ) ); ?>"><?php echo esc_html( $th_cat->name ); ?></a>
                </div>
            <?php endif; ?>

            <h1 class="th-single-product-heading"><?php the_title(); ?></h1>

            <div class="th-single-rating-row">
                <?php if ( $th_reviews > 0 ) : ?>
                    <div class="th-single-stars"><?php echo wp_kses_post( wc_get_rating_html( $th_rating, $th_reviews ) ); ?></div>
                    <span class="th-single-rating-text">(<?php echo esc_html( $th_reviews ); ?> đánh giá từ khách hàng)</span>
                <?php else : ?>
                    <span class="th-single-rating-text">Chưa có đánh giá</span>
                <?php endif; ?>

                <?php if ( $product->is_in_stock() ) : ?>
                    <span class="th-stock-status"><?php hangthai_icon( 'check', 15 ); ?>Còn hàng</span>
                <?php else : ?>
                    <span class="th-stock-status th-out-of-stock">Tạm hết hàng</span>
                <?php endif; ?>

                <?php if ( $product->get_sku() ) : ?>
                    <span class="th-single-sku">Mã: <?php echo esc_html( $product->get_sku() ); ?></span>
                <?php endif; ?>
            </div>

            <div class="th-single-price-box" data-o-gia>
                <div class="th-price-main-row">
                    <span class="th-single-price-current" data-gia-hien>
                        <?php
                        if ( $product->is_type( 'variable' ) ) {
                            echo wp_kses_post( $product->get_price_html() );
                        } else {
                            echo wp_kses_post( wc_price( $th_sale ) );
                        }
                        ?>
                    </span>
                    <span class="th-single-price-old" data-gia-goc <?php echo $th_saving > 0 ? '' : 'hidden'; ?>>
                        <?php echo $th_saving > 0 ? wp_kses_post( wc_price( $th_regular ) ) : ''; ?>
                    </span>
                    <span class="th-single-sale-tag" data-tiet-kiem <?php echo $th_saving > 0 ? '' : 'hidden'; ?>>
                        <?php echo $th_saving > 0 ? 'Tiết kiệm: ' . wp_kses_post( wc_price( $th_saving ) ) : ''; ?>
                    </span>
                </div>
            </div>

            <?php if ( $product->get_short_description() ) : ?>
                <div class="th-single-short-desc">
                    <?php echo wp_kses_post( apply_filters( 'woocommerce_short_description', $product->get_short_description() ) ); ?>
                </div>
            <?php endif; ?>

            <?php
            // Thuoc tinh chi de xem (khong dung tao bien the).
            // San pham co bien the se hien bo chon ben duoi thay vi khoi nay.
            $th_attrs = array_filter(
                $product->get_attributes(),
                function ( $a ) {
                    return $a->get_visible() && ! $a->get_variation();
                }
            );
            if ( ! empty( $th_attrs ) ) :
                ?>
                <div class="th-single-attrs">
                    <?php foreach ( $th_attrs as $th_attr ) : ?>
                        <?php
                        $th_ten = wc_attribute_label( $th_attr->get_name() );
                        if ( $th_attr->is_taxonomy() ) {
                            $th_giatri = wc_get_product_terms(
                                $product->get_id(),
                                $th_attr->get_name(),
                                [ 'fields' => 'names' ]
                            );
                        } else {
                            $th_giatri = $th_attr->get_options();
                        }
                        if ( empty( $th_giatri ) ) {
                            continue;
                        }
                        ?>
                        <div class="th-attr-row">
                            <span class="th-attr-label"><?php echo esc_html( $th_ten ); ?></span>
                            <span class="th-attr-values">
                                <?php foreach ( $th_giatri as $th_v ) : ?>
                                    <span class="th-attr-chip"><?php echo esc_html( $th_v ); ?></span>
                                <?php endforeach; ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php
            /*
             * Bo chon bien the tu viet.
             * Che do trung bay tat chuc nang mua hang, ma bo chon mac dinh cua
             * WooCommerce nam trong form them-vao-gio nen khong dung duoc.
             */
            if ( $product->is_type( 'variable' ) ) :
                $th_bien_the = [];
                foreach ( $product->get_available_variations() as $v ) {
                    $th_bien_the[] = [
                        'id'        => $v['variation_id'],
                        'thuoctinh' => $v['attributes'],
                        'gia'       => (float) $v['display_price'],
                        'gia_goc'   => (float) $v['display_regular_price'],
                        'gia_html'  => $v['price_html'],
                        'con_hang'  => (bool) $v['is_in_stock'],
                        'anh'       => $v['image']['src'] ?? '',
                    ];
                }
                $th_bt_attrs = array_filter(
                    $product->get_attributes(),
                    function ( $a ) {
                        return $a->get_variation();
                    }
                );
                if ( ! empty( $th_bien_the ) && ! empty( $th_bt_attrs ) ) :
                    ?>
                    <div class="th-variations"
                         data-bienthe="<?php echo esc_attr( wp_json_encode( $th_bien_the ) ); ?>">

                        <?php foreach ( $th_bt_attrs as $th_key => $th_a ) : ?>
                            <?php
                            $th_ten  = wc_attribute_label( $th_a->get_name() );
                            $th_slug = 'attribute_' . sanitize_title( $th_a->get_name() );
                            $th_opts = $th_a->is_taxonomy()
                                ? wc_get_product_terms( $product->get_id(), $th_a->get_name(), [ 'fields' => 'all' ] )
                                : $th_a->get_options();
                            ?>
                            <div class="th-var-row">
                                <span class="th-var-label"><?php echo esc_html( $th_ten ); ?></span>
                                <div class="th-var-options" data-thuoctinh="<?php echo esc_attr( $th_slug ); ?>">
                                    <?php foreach ( $th_opts as $th_o ) : ?>
                                        <?php
                                        $th_val   = is_object( $th_o ) ? $th_o->slug : $th_o;
                                        $th_nhan  = is_object( $th_o ) ? $th_o->name : $th_o;
                                        ?>
                                        <button type="button" class="th-var-chip"
                                                data-gia-tri="<?php echo esc_attr( $th_val ); ?>">
                                            <?php echo esc_html( $th_nhan ); ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="th-var-chon" hidden>
                            <span class="th-var-chon-nhan">Bạn đang chọn:</span>
                            <strong class="th-var-chon-gt"></strong>
                        </div>
                        <div class="th-var-nhac">Chọn đủ các mục trên để xem giá chính xác.</div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Đặt hàng -->
            <div class="th-single-add-to-cart-wrap">
                <?php if ( hangthai_is_catalog_mode() ) : ?>
                    <div class="th-order-hint">Gọi hoặc nhắn Zalo để được tư vấn và đặt hàng giao tận nơi:</div>
                    <?php hangthai_order_buttons( 'single' ); ?>
                <?php else : ?>
                    <?php woocommerce_template_single_add_to_cart(); ?>
                <?php endif; ?>
            </div>

            <div class="th-single-commitments-box">
                <div class="th-commit-title"><?php hangthai_icon( 'shield', 16 ); ?>CAM KẾT MUA HÀNG TẠI <?php echo esc_html( mb_strtoupper( get_bloginfo( 'name' ), 'UTF-8' ) ); ?>:</div>
                <ul class="th-commit-list">
                    <li><strong>Hàng nhập khẩu, nguồn rõ ràng:</strong> Sản phẩm có tem nhãn và thông tin xuất xứ đầy đủ.</li>
                    <li><strong>Giao hàng toàn quốc (COD):</strong> Quý khách được mở hộp kiểm tra hàng kỹ lưỡng trước khi trả tiền.</li>
                    <li><strong>Đổi trả trong 3 ngày:</strong> Đổi mới ngay lập tức nếu sản phẩm có lỗi từ nhà sản xuất.</li>
                    <li><strong>Tư vấn miễn phí:</strong> Hỗ trợ giải đáp liều dùng và hướng dẫn sử dụng tận tình.</li>
                </ul>
            </div>

        </div>

    </div>

    <!-- 3. TAB CHI TIẾT — nội dung lấy từ dữ liệu nhập trong admin -->
    <div class="th-single-details-tabs-block" data-th-tabs>
        <div class="th-details-tab-nav" role="tablist">
            <button type="button" class="th-tab-item active" role="tab" aria-selected="true" data-th-tab="desc">
                Thông Tin Chi Tiết
            </button>
            <?php if ( $th_usage ) : ?>
                <button type="button" class="th-tab-item" role="tab" aria-selected="false" data-th-tab="usage">
                    Hướng Dẫn Sử Dụng
                </button>
            <?php endif; ?>
            <button type="button" class="th-tab-item" role="tab" aria-selected="false" data-th-tab="reviews">
                Đánh Giá<?php echo $th_reviews > 0 ? ' (' . esc_html( $th_reviews ) . ')' : ''; ?>
            </button>
        </div>

        <div class="th-details-tab-content" data-th-panel="desc">
            <?php if ( trim( get_the_content() ) ) : ?>
                <?php the_content(); ?>
            <?php else : ?>
                <p class="th-empty-note">
                    Sản phẩm này chưa có mô tả chi tiết. Vui lòng liên hệ hotline
                    <a href="tel:<?php echo esc_attr( hangthai_hotline_raw() ); ?>"><?php echo esc_html( hangthai_hotline_display() ); ?></a>
                    để được tư vấn.
                </p>
            <?php endif; ?>
        </div>

        <?php if ( $th_usage ) : ?>
            <div class="th-details-tab-content" data-th-panel="usage" hidden>
                <?php echo wp_kses_post( wpautop( $th_usage ) ); ?>
            </div>
        <?php endif; ?>

        <div class="th-details-tab-content" data-th-panel="reviews" hidden>
            <?php comments_template(); ?>
        </div>
    </div>

    <!-- 4. SẢN PHẨM CÙNG DANH MỤC -->
    <?php
    $th_related_ids = wc_get_related_products( $th_id, 5 );
    if ( ! empty( $th_related_ids ) ) :
        ?>
        <div class="th-related-products-block">
            <div class="th-related-header">
                <h3 class="th-related-title">Sản Phẩm Cùng Chuyên Mục</h3>
                <a href="<?php echo esc_url( $th_cat ? get_term_link( $th_cat ) : hangthai_shop_url() ); ?>" class="th-view-all-green-btn">Xem tất cả ›</a>
            </div>

            <div class="th-grid-5-cols">
                <?php
                foreach ( $th_related_ids as $th_rel_id ) {
                    $th_rel = wc_get_product( $th_rel_id );
                    if ( $th_rel ) {
                        hangthai_product_card( $th_rel );
                    }
                }
                ?>
            </div>
        </div>
    <?php endif; ?>

</div>
