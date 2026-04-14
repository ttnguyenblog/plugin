<?php
/*
Plugin Name: Categories List Grid
Description: Plugin cung cấp shortcode để hiển thị danh sách các chuyên mục (categories). Shortcode: [categories_grid slugs="tin-tuc,su-kien"]
Version: 1.5
Author: Your Name
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function ttn_categories_list_grid_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'slugs' => '', // Danh sách các slug danh mục muốn hiển thị, cách nhau bằng dấu phẩy
        ),
        $atts,
        'categories_grid'
    );

    // Chuẩn bị tham số truy vấn danh mục
    $args = array(
        'taxonomy'   => 'category',
        'hide_empty' => false, // Hiển thị cả những danh mục chưa có bài viết
    );

    if ( ! empty( $atts['slugs'] ) ) {
        // Tách chuỗi thành mảng các slug nếu có điền tham số
        $slugs_array = array_map( 'trim', explode( ',', $atts['slugs'] ) );
        $args['slug'] = $slugs_array;
    }

    // Truy vấn danh mục
    $categories = get_terms( $args );

    ob_start();

    if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
        ?>
        <!-- Categories Grid -->
        <div class="not-prose grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            <?php foreach ( $categories as $category ) : 
                // Lấy đường dẫn url của danh mục
                $cat_link = get_category_link( $category->term_id );
            ?>

                <div class="bg-white border border-[#eeeeee] p-6 rounded-xl flex flex-col h-full group hover:border-primary/30 hover:shadow-md transition-all">
                    <!-- Category Title -->
                    <h2 class="text-xl font-semibold mb-3 group-hover:text-primary transition-colors line-clamp-2">
                        <a href="<?php echo esc_url( $cat_link ); ?>"><?php echo esc_html( $category->name ); ?></a>
                    </h2>

                    <!-- Category Description -->
                    <div class="text-on-surface-variant text-sm leading-relaxed mb-6 flex-grow line-clamp-3">
                        <?php 
                        if ( ! empty( $category->description ) ) {
                            echo wp_trim_words( $category->description, 25, '...' ); 
                        } else {
                            echo 'Đang cập nhật...';
                        }
                        ?>
                    </div>

                    <!-- Category Meta Info -->
                    <div class="flex items-center justify-between text-xs text-outline mt-auto pt-4 border-t border-[#eeeeee]">
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">article</span>
                            <?php echo number_format_i18n( $category->count ) . ' bài viết'; ?>
                        </span>

                        <a class="text-primary font-bold flex items-center gap-1 group-hover:underline" href="<?php echo esc_url( $cat_link ); ?>">
                            Chi tiết <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                        </a>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>
        <?php
    else :
        ?>
        <p class="not-prose text-gray-500">Không tìm thấy danh mục nào.</p>
        <?php
    endif;

    return ob_get_clean();
}
// Đăng ký shortcode với hệ thống
add_shortcode( 'categories_grid', 'ttn_categories_list_grid_shortcode' );
