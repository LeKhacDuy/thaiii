<?php
/**
 * Trang danh mục sản phẩm và trang "Tất cả sản phẩm".
 * Sidebar danh mục và thông tin liên hệ đều lấy từ database / Customizer.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$th_term    = is_product_category() ? get_queried_object() : null;
$th_title   = $th_term ? $th_term->name : 'Tất Cả Sản Phẩm';
$th_desc    = $th_term ? $th_term->description : 'Tổng hợp các dòng sản phẩm Thái Lan chính hãng chất lượng cao.';
$th_term_id = $th_term ? (int) $th_term->term_id : 0;
?>

<div class="th-layout-container th-archive-container">

    <!-- 1. ĐƯỜNG DẪN -->
    <nav class="th-product-breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang Chủ</a>
        <span class="th-bc-sep">/</span>
        <a href="<?php echo esc_url( hangthai_shop_url() ); ?>">Sản Phẩm</a>
        <?php if ( $th_term ) : ?>
            <span class="th-bc-sep">/</span>
            <span class="th-bc-current"><?php echo esc_html( $th_term->name ); ?></span>
        <?php endif; ?>
    </nav>

    <!-- 2. TIÊU ĐỀ DANH MỤC -->
    <div class="th-archive-header-banner">
        <div class="th-archive-header-text">
            <h1 class="th-archive-title"><?php echo esc_html( $th_title ); ?></h1>
            <?php if ( $th_desc ) : ?>
                <p class="th-archive-desc"><?php echo esc_html( wp_strip_all_tags( $th_desc ) ); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- 3. BỐ CỤC CHÍNH -->
    <div class="th-archive-layout-grid">

        <aside class="th-vertical-menu th-archive-sidebar">
            <div class="th-sidebar-heading">DANH MỤC SẢN PHẨM</div>
            <?php hangthai_category_menu( '', $th_term_id ); ?>

            <div class="th-sidebar-trust-box">
                <div class="th-side-trust-title"><?php hangthai_icon( 'shield' ); ?>CAM KẾT VÀNG</div>
                <p>Hàng nhập khẩu Thái Lan, tem nhãn và xuất xứ rõ ràng. Được kiểm tra hàng trước khi thanh toán. Đổi trả trong 3 ngày với hàng lỗi hoặc sai đơn.</p>
                <div class="th-side-hotline">
                    <?php hangthai_icon( 'phone' ); ?><a href="tel:<?php echo esc_attr( hangthai_hotline_raw() ); ?>"><strong><?php echo esc_html( hangthai_hotline_display() ); ?></strong></a>
                </div>
            </div>
        </aside>

        <div class="th-archive-main-content">

            <div class="th-archive-controls-bar">
                <div class="th-archive-count-txt">
                    <?php
                    global $wp_query;
                    printf( 'Hiển thị <strong>%d</strong> sản phẩm', (int) $wp_query->found_posts );
                    ?>
                </div>

                <div class="th-archive-sort-box">
                    <form class="woocommerce-ordering" method="get">
                        <label for="th-orderby" class="screen-reader-text">Sắp xếp</label>
                        <?php $th_orderby = isset( $_GET['orderby'] ) ? sanitize_text_field( wp_unslash( $_GET['orderby'] ) ) : ''; ?>
                        <select name="orderby" id="th-orderby" class="orderby th-custom-sort-select">
                            <option value="menu_order" <?php selected( $th_orderby, 'menu_order' ); ?>>Sắp xếp mặc định</option>
                            <option value="popularity" <?php selected( $th_orderby, 'popularity' ); ?>>Xem nhiều nhất</option>
                            <option value="date" <?php selected( $th_orderby, 'date' ); ?>>Mới nhất</option>
                            <option value="price" <?php selected( $th_orderby, 'price' ); ?>>Giá từ thấp đến cao</option>
                            <option value="price-desc" <?php selected( $th_orderby, 'price-desc' ); ?>>Giá từ cao đến thấp</option>
                        </select>
                        <noscript><button type="submit">Áp dụng</button></noscript>
                        <?php
                        // Giữ lại từ khoá tìm kiếm và các tham số khác khi đổi cách sắp xếp.
                        foreach ( $_GET as $th_key => $th_val ) {
                            if ( in_array( $th_key, [ 'orderby', 'submit', 'paged' ], true ) || is_array( $th_val ) ) {
                                continue;
                            }
                            printf(
                                '<input type="hidden" name="%s" value="%s" />',
                                esc_attr( $th_key ),
                                esc_attr( sanitize_text_field( wp_unslash( $th_val ) ) )
                            );
                        }
                        ?>
                    </form>
                </div>
            </div>

            <?php if ( have_posts() ) : ?>
                <div class="th-archive-product-grid">
                    <?php
                    while ( have_posts() ) :
                        the_post();
                        hangthai_product_card( wc_get_product( get_the_ID() ) );
                    endwhile;
                    ?>
                </div>

                <div class="th-archive-pagination">
                    <?php
                    echo wp_kses_post(
                        paginate_links( [
                            'prev_text' => '‹ Trang trước',
                            'next_text' => 'Trang sau ›',
                            'type'      => 'list',
                        ] )
                    );
                    ?>
                </div>

            <?php else : ?>
                <div class="th-archive-empty-box">
                    <p>Hiện chưa có sản phẩm nào trong danh mục này.</p>
                    <a href="<?php echo esc_url( hangthai_shop_url() ); ?>" class="th-view-all-green-btn">Xem tất cả sản phẩm</a>
                </div>
            <?php endif; ?>

        </div>

    </div>

</div>

<?php
get_footer();
