<?php
/**
 * Trang kết quả tìm kiếm, dùng lại bố cục và thẻ sản phẩm của trang danh mục.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$th_keyword = get_search_query();
?>

<div class="th-layout-container th-archive-container">

    <nav class="th-product-breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang Chủ</a>
        <span class="th-bc-sep">/</span>
        <span class="th-bc-current">Kết quả tìm kiếm</span>
    </nav>

    <div class="th-archive-header-banner">
        <div class="th-archive-header-text">
            <h1 class="th-archive-title">Kết quả cho "<?php echo esc_html( $th_keyword ); ?>"</h1>
            <p class="th-archive-desc">
                <?php printf( 'Tìm thấy %d kết quả.', (int) $GLOBALS['wp_query']->found_posts ); ?>
            </p>
        </div>
    </div>

    <div class="th-archive-layout-grid">

        <aside class="th-vertical-menu th-archive-sidebar">
            <div class="th-sidebar-heading">DANH MỤC SẢN PHẨM</div>
            <?php hangthai_category_menu(); ?>
        </aside>

        <div class="th-archive-main-content">
            <?php if ( have_posts() ) : ?>
                <div class="th-archive-product-grid">
                    <?php
                    while ( have_posts() ) :
                        the_post();

                        $th_item = function_exists( 'wc_get_product' ) ? wc_get_product( get_the_ID() ) : null;

                        if ( $th_item ) {
                            hangthai_product_card( $th_item );
                        } else {
                            ?>
                            <div class="th-clean-product-card">
                                <div class="th-clean-card-body">
                                    <a href="<?php the_permalink(); ?>" class="th-clean-product-title"><?php the_title(); ?></a>
                                    <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
                                </div>
                            </div>
                            <?php
                        }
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
                    <p>Không tìm thấy sản phẩm nào khớp với "<strong><?php echo esc_html( $th_keyword ); ?></strong>".</p>
                    <p>Bạn có thể gọi hotline
                        <a href="tel:<?php echo esc_attr( hangthai_hotline_raw() ); ?>"><?php echo esc_html( hangthai_hotline_display() ); ?></a>
                        để được tư vấn trực tiếp.
                    </p>
                    <a href="<?php echo esc_url( hangthai_shop_url() ); ?>" class="th-view-all-green-btn">Xem tất cả sản phẩm</a>
                </div>
            <?php endif; ?>
        </div>

    </div>

</div>

<?php
get_footer();
