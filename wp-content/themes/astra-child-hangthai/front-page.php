<?php
/**
 * Trang chủ BB Shop.
 *
 * Danh mục lấy từ database; banner và các khối sản phẩm cấu hình trong
 * Giao diện > Tuỳ biến > Hàng Thái – Cài đặt website.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$th_banner_image = hangthai_opt( 'banner_image' );
$th_banner_url   = hangthai_opt( 'banner_cta_url' );
if ( ! $th_banner_url ) {
	$th_banner_url = hangthai_shop_url();
}

$th_banner_style = $th_banner_image
	? ' style="background-image:url(' . esc_url( $th_banner_image ) . ');background-size:cover;background-position:center;"'
	: '';
?>

<div id="primary" class="content-area primary">
    <main id="main" class="site-main">

        <!-- ================= HERO: DANH MỤC + BANNER ================= -->
        <div class="th-layout-container th-hero-container">
            <div class="th-hero-layout-grid">

                <aside class="th-vertical-menu">
                    <?php hangthai_category_menu(); ?>
                </aside>

                <div class="th-hero-banners-col">

                    <div class="th-big-promo-banner"<?php echo $th_banner_style; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
                        <div class="th-banner-top-badge">
                            <span class="th-banner-logo-ico">THAILAND</span>
                        </div>
                        <div class="th-promo-content">
                            <div class="th-promo-sub"><?php echo esc_html( hangthai_opt( 'banner_eyebrow' ) ); ?></div>
                            <h2 class="th-promo-title"><?php echo esc_html( hangthai_opt( 'banner_title' ) ); ?></h2>

                            <?php if ( hangthai_opt( 'banner_condition' ) ) : ?>
                                <div class="th-promo-gift-badge"><?php echo esc_html( hangthai_opt( 'banner_condition' ) ); ?></div>
                            <?php endif; ?>

                            <?php if ( hangthai_opt( 'banner_gift_text' ) ) : ?>
                                <div class="th-promo-gift-value">
                                    <?php echo esc_html( hangthai_opt( 'banner_gift_text' ) ); ?>
                                    <span><?php echo esc_html( hangthai_opt( 'banner_gift_value' ) ); ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="th-promo-action-row">
                                <a href="<?php echo esc_url( $th_banner_url ); ?>" class="th-buy-now-red-btn">
                                    <?php echo esc_html( hangthai_opt( 'banner_cta_text' ) ); ?>
                                </a>
                            </div>
                        </div>
                        <div class="th-banner-bot-bar">
                            <span><?php echo esc_html( hangthai_opt( 'website_label' ) ); ?></span>
                            <span><?php hangthai_icon( 'phone', 15 ); ?><?php echo esc_html( hangthai_hotline_display() ); ?></span>
                        </div>
                    </div>

                    <!-- 3 ô nhỏ, mỗi ô là một danh mục chọn trong Tuỳ biến -->
                    <?php
                    $th_sub_colors = [ 1 => 'th-sub-green', 2 => 'th-sub-yellow', 3 => 'th-sub-blue' ];
                    $th_sub_terms  = [];

                    for ( $i = 1; $i <= 3; $i++ ) {
                        $slug = hangthai_opt( 'subbanner_' . $i );
                        if ( ! $slug ) {
                            continue;
                        }
                        $term = get_term_by( 'slug', $slug, 'product_cat' );
                        if ( $term && ! is_wp_error( $term ) ) {
                            $th_sub_terms[ $i ] = $term;
                        }
                    }

                    if ( ! empty( $th_sub_terms ) ) :
                        ?>
                        <div class="th-sub-banners-row">
                            <?php foreach ( $th_sub_terms as $i => $term ) : ?>
                                <a href="<?php echo esc_url( get_term_link( $term ) ); ?>"
                                   class="th-sub-ban-item <?php echo esc_attr( $th_sub_colors[ $i ] ); ?>">
                                    <div class="th-sub-info">
                                        <h4><?php echo esc_html( $term->name ); ?></h4>
                                        <?php if ( $term->description ) : ?>
                                            <small><?php echo esc_html( wp_trim_words( $term->description, 14 ) ); ?></small>
                                        <?php endif; ?>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>

        <!-- ================= CÁC KHỐI SẢN PHẨM ================= -->
        <?php
        for ( $th_i = 1; $th_i <= 3; $th_i++ ) :

            $th_slug = hangthai_opt( 'section' . $th_i . '_cat' );
            if ( ! $th_slug ) {
                continue;
            }

            $th_term = get_term_by( 'slug', $th_slug, 'product_cat' );
            if ( ! $th_term || is_wp_error( $th_term ) ) {
                continue;
            }

            $th_count = (int) hangthai_opt( 'section' . $th_i . '_count' );
            $th_count = $th_count > 0 ? $th_count : 5;

            $th_query = new WP_Query( [
                'post_type'           => 'product',
                'post_status'         => 'publish',
                'posts_per_page'      => $th_count,
                'ignore_sticky_posts' => true,
                'tax_query'           => [
                    [
                        'taxonomy'         => 'product_cat',
                        'field'            => 'slug',
                        'terms'            => $th_slug,
                        'include_children' => true,
                    ],
                ],
            ] );

            if ( ! $th_query->have_posts() ) {
                wp_reset_postdata();
                continue;
            }

            $th_title = hangthai_opt( 'section' . $th_i . '_title' );
            if ( ! $th_title ) {
                $th_title = $th_term->name;
            }

            $th_grid = ( $th_count >= 5 ) ? 'th-grid-5-cols' : 'th-grid-4-cols';
            ?>
            <section class="th-layout-container th-section-block">
                <div class="th-section-tabs-bar">
                    <div class="th-tabs-group">
                        <h2 class="th-section-heading">
                            <?php echo esc_html( $th_title ); ?>
                        </h2>
                    </div>
                    <a href="<?php echo esc_url( get_term_link( $th_term ) ); ?>" class="th-view-all-green-btn">
                        Xem tất cả ›
                    </a>
                </div>

                <div class="<?php echo esc_attr( $th_grid ); ?>">
                    <?php
                    while ( $th_query->have_posts() ) :
                        $th_query->the_post();
                        hangthai_product_card( wc_get_product( get_the_ID() ) );
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            </section>
            <?php
        endfor;
        ?>

    </main>
</div>

<?php
get_footer();
