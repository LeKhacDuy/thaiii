<?php
/**
 * Header của BB Shop.
 * Thông tin liên hệ lấy từ Customizer, danh mục lấy từ database.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$th_hotline      = hangthai_hotline_raw();
$th_hotline_show = hangthai_hotline_display();
$th_categories   = hangthai_get_categories();
$th_quick_tags   = array_slice( $th_categories, 0, 5 );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="hfeed site">

    <!-- 1. TOPMOST BAR -->
    <div class="th-top-banner-bar">
        <div class="th-layout-container th-top-banner-flex">
            <div class="th-top-left-slogan">
                <span class="th-brand-green"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
                <span class="th-slogan-text">| <?php echo esc_html( hangthai_opt( 'top_slogan' ) ); ?></span>
            </div>
            <div class="th-top-right-links">
                <?php
                if ( has_nav_menu( 'th_top_bar' ) ) {
                    wp_nav_menu( [
                        'theme_location' => 'th_top_bar',
                        'container'      => false,
                        'menu_class'     => 'th-top-menu',
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    ] );
                }
                ?>
            </div>
        </div>
    </div>

    <!-- 2. LOGO -->
    <div class="th-middle-header">
        <div class="th-layout-container th-middle-flex">
            <?php if ( has_custom_logo() ) : ?>
                <?php // the_custom_logo() tu sinh the <a>, nen khong boc them the <a> ben ngoai. ?>
                <div class="th-logo-box th-logo-box--image">
                    <?php the_custom_logo(); ?>
                </div>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="th-logo-box">
                    <div class="th-logo-circle">
                        <span class="th-logo-temple">BB</span>
                    </div>
                    <div class="th-logo-title-group">
                        <span class="th-logo-wordmark">THAILAND</span>
                        <span class="th-logo-sub"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
                    </div>
                </a>
            <?php endif; ?>

        </div>
    </div>

    <!-- 3. ORANGE NAVIGATION & SEARCH BAR -->
    <div class="th-nav-bar">
        <div class="th-layout-container th-nav-flex">

            <!-- Nút danh mục: bấm để mở danh sách (dùng cả trên mobile) -->
            <button type="button" class="th-cat-btn-main" id="th-cat-toggle"
                    aria-expanded="false" aria-controls="th-cat-dropdown">
                <span class="th-hamburger"><?php hangthai_icon( 'menu', 20 ); ?></span>
                <span class="th-cat-btn-title">Danh mục sản phẩm</span>
            </button>

            <div class="th-cat-dropdown" id="th-cat-dropdown" hidden>
                <?php hangthai_category_menu( 'th-dropdown-list' ); ?>
            </div>

            <div class="th-search-wrapper">
                <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="th-search-form-clean">
                    <input type="hidden" name="post_type" value="product" />
                    <label for="th-search-field" class="screen-reader-text">Tìm sản phẩm</label>
                    <input type="search" id="th-search-field" name="s" placeholder="Nhập từ khóa..."
                           value="<?php echo esc_attr( get_search_query() ); ?>" class="th-search-field" />
                    <button type="submit" class="th-search-submit" aria-label="Tìm kiếm"><?php hangthai_icon( 'search', 20 ); ?></button>
                </form>

                <?php if ( ! empty( $th_quick_tags ) ) : ?>
                    <div class="th-quick-search-tags">
                        <?php foreach ( $th_quick_tags as $th_tag ) : ?>
                            <a href="<?php echo esc_url( get_term_link( $th_tag ) ); ?>"><?php echo esc_html( $th_tag->name ); ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="th-nav-actions">
                <a href="<?php echo esc_url( hangthai_shop_url() ); ?>" class="th-order-track-btn">
                    <?php hangthai_icon( 'store' ); ?><span>Tất cả sản phẩm</span>
                </a>

                <a href="tel:<?php echo esc_attr( $th_hotline ); ?>" class="th-header-phone">
                    <?php hangthai_icon( 'phone' ); ?><span><?php echo esc_html( $th_hotline_show ); ?></span>
                </a>
            </div>
        </div>
    </div>

	<div id="content" class="site-content">
		<div class="ast-container">
