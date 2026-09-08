<?php
/**
 * Footer của BB Shop.
 * Danh mục lấy từ database, thông tin liên hệ lấy từ Customizer,
 * cột chính sách lấy từ menu "Chân trang" nếu có.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$th_hotline      = hangthai_hotline_raw();
$th_hotline_show = hangthai_hotline_display();
$th_foot_cats    = array_slice( hangthai_get_categories(), 0, 6 );
?>
	</div> <!-- .ast-container -->
	</div><!-- #content -->

    <footer class="th-site-footer">
        <div class="th-layout-container">
            <div class="th-footer-grid">

                <!-- Cột 1: Giới thiệu cửa hàng -->
                <div class="th-footer-col">
                    <div class="th-footer-brand">
                        <div class="th-footer-brand-title"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></div>
                    </div>
                    <p class="th-footer-desc">
                        <?php
                        echo esc_html(
                            hangthai_opt(
                                'footer_desc',
                                'BB Shop chuyên hàng tiêu dùng Thái Lan nhập khẩu: dầu gió, chăm sóc da, chăm sóc tóc, gia dụng, thực phẩm và bánh kẹo.'
                            )
                        );
                        ?>
                    </p>
                    <div class="th-footer-info-line"><?php hangthai_icon( 'location', 16 ); ?><strong>Địa chỉ:</strong> <?php echo esc_html( hangthai_opt( 'address' ) ); ?></div>
                    <div class="th-footer-info-line"><?php hangthai_icon( 'phone', 16 ); ?><strong>Hotline:</strong> <a href="tel:<?php echo esc_attr( $th_hotline ); ?>"><?php echo esc_html( $th_hotline_show ); ?></a></div>
                    <div class="th-footer-info-line"><?php hangthai_icon( 'clock', 16 ); ?><strong>Giờ mở cửa:</strong> <?php echo esc_html( hangthai_opt( 'hours' ) ); ?></div>
                </div>

                <!-- Cột 2: Danh mục lấy trực tiếp từ database -->
                <div class="th-footer-col">
                    <h4 class="th-footer-heading">Danh Mục Sản Phẩm</h4>
                    <?php if ( ! empty( $th_foot_cats ) ) : ?>
                        <ul class="th-footer-links">
                            <?php foreach ( $th_foot_cats as $th_cat ) : ?>
                                <li>
                                    <a href="<?php echo esc_url( get_term_link( $th_cat ) ); ?>">
                                        <?php echo esc_html( $th_cat->name ); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else : ?>
                        <p class="th-footer-desc">Chưa có danh mục nào.</p>
                    <?php endif; ?>
                </div>

                <!-- Cột 3: Chính sách, quản lý bằng Giao diện > Menu -->
                <div class="th-footer-col">
                    <h4 class="th-footer-heading">Chính Sách & Quy Định</h4>
                    <?php if ( has_nav_menu( 'th_footer_policy' ) ) : ?>
                        <?php
                        wp_nav_menu( [
                            'theme_location' => 'th_footer_policy',
                            'container'      => false,
                            'menu_class'     => 'th-footer-links',
                            'depth'          => 1,
                            'fallback_cb'    => false,
                        ] );
                        ?>
                    <?php else : ?>
                        <p class="th-footer-desc">
                            Tạo menu "Chính sách" trong <strong>Giao diện &rsaquo; Menu</strong> và gán vào vị trí
                            <em>Chân trang – Chính sách</em> để hiển thị ở đây.
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Cột 4: Đặt hàng & cam kết -->
                <div class="th-footer-col">
                    <h4 class="th-footer-heading">Đặt Hàng & Hỗ Trợ</h4>
                    <div class="th-footer-pay-tags">
                        <span class="th-pay-badge">Gọi hotline</span>
                        <span class="th-pay-badge">Nhắn Zalo</span>
                        <span class="th-pay-badge">Mua tại cửa hàng</span>
                    </div>

                    <div class="th-footer-trust-box">
                        <?php hangthai_icon( 'shield', 16 ); ?><strong>Hàng Nhập Khẩu Thái Lan</strong><br>
                        <small>Hàng nhập khẩu, có tem nhãn và thông tin xuất xứ.</small>
                    </div>
                </div>

            </div>

            <div class="th-footer-bottom-bar">
                <div>
                    © <?php echo esc_html( gmdate( 'Y' ) ); ?> <strong><?php echo esc_html( get_bloginfo( 'name' ) ); ?></strong> - Cam kết chất lượng hàng đầu.
                </div>
                <div>
                    Hotline tư vấn: <a href="tel:<?php echo esc_attr( $th_hotline ); ?>"><?php echo esc_html( $th_hotline_show ); ?></a> • Giao hàng tận nơi toàn quốc
                </div>
            </div>
        </div>
    </footer>

    <!-- Nút liên hệ nổi -->
    <div class="th-floating-contact">
        <a href="<?php echo esc_url( hangthai_opt( 'zalo_url' ) ); ?>" target="_blank" rel="noopener" class="th-float-btn th-float-zalo" title="Chat Zalo tư vấn">
            <?php hangthai_icon( 'chat', 20 ); ?><span>Chat Zalo</span>
        </a>
        <a href="tel:<?php echo esc_attr( $th_hotline ); ?>" class="th-float-btn th-float-phone" title="Gọi Hotline tư vấn">
            <?php hangthai_icon( 'phone', 20 ); ?><span><?php echo esc_html( $th_hotline_show ); ?></span>
        </a>
    </div>

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
