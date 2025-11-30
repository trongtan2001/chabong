<?php
// Add custom Theme Functions here
function enqueue_fontawesome() {
    wp_enqueue_style('fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1');
}
add_action('wp_enqueue_scripts', 'enqueue_fontawesome');

function add_category_h1_title() {
    if (is_category() || is_tax('product_cat')) {
        ?>
        <div class="category-header-title row col large-12" style="padding-bottom:0px;">
            <?php if (function_exists('rank_math_the_breadcrumbs')) rank_math_the_breadcrumbs(); ?>
            <h1 class="category-title"><?php single_cat_title(); ?></h1>
        </div>
        <?php
    }
}
add_action('flatsome_before_blog', 'add_category_h1_title', 5);

function bvlq_danh_muc()
{
    $output = '';
    if (is_single()) {
        global $post;
        $categories = get_the_category($post->ID);
        if ($categories) {
            $category_ids = array();
            foreach ($categories as $individual_category) $category_ids[] = $individual_category->term_id;
            $args = array(
                'category__in' => $category_ids,
                'post__not_in' => array($post->ID),
                'posts_per_page' => 3,
                'caller_get_posts' => 1
            );

            $my_query = new wp_query($args);
            if ($my_query->have_posts()):
                $output .= '<div class="relatedcat">';
                $output .= '<p>Bài viết liên quan</p><div class="row related-post">';
                while ($my_query->have_posts()): $my_query->the_post();
                    $output .=
                        '<div class="col large-4">
                            <a href="' . get_the_permalink() . '" title="' . get_the_title() . '">
                                <div class="feature">
                                    <div class="image" style="background-image:url(' . get_the_post_thumbnail_url() . ');"></div>
                                </div>                            
                            </a>
                            <div class="related-title"><a href="' . get_the_permalink() . '" title="' . get_the_title() . '">' . get_the_title() . '</a></div>
                        </div>';
                endwhile;
                $output .= '</div>';
                $output .= '</div>';
            endif;   //End if.
            wp_reset_query();
        }
        return $output;
    }
}
add_shortcode('bvlq_danh_muc', 'bvlq_danh_muc');

/**
 * Custom WooCommerce Product Filter
 */

// Shortcode: [custom_product_filter]
function custom_product_filter_shortcode()
{
    ob_start();
?>
    <div class="custom-product-filter-wrapper">
        <div class="filter-section">
            <h3 class="filter-title">DANH MỤC SẢN PHẨM</h3>

            <!-- Link danh mục cố định -->
            <ul class="filter-links">
                <li><a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>?filter_promo=khuyen-mai">Sản phẩm khuyến mãi</a></li>
                <li><a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>?filter_featured=1">Sản phẩm nổi bật</a></li>
                <li><a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>">Tất cả sản phẩm</a></li>
            </ul>
        </div>

        <div class="filter-section">
            <h3 class="filter-title">NGÀNH HÀNG</h3>
            <form class="filter-form" method="get">
                <?php
                // Lấy tất cả product categories
                $product_categories = get_terms(array(
                    'taxonomy' => 'product_cat',
                    'hide_empty' => true,
                    'parent' => 0 // Chỉ lấy category cha
                ));

                $selected_cats = isset($_GET['filter_category']) ? (array)$_GET['filter_category'] : array();

                if (!empty($product_categories)) {
                    foreach ($product_categories as $category) {
                        $checked = in_array($category->slug, $selected_cats) ? 'checked' : '';
                ?>
                        <label class="filter-checkbox">
                            <input type="checkbox"
                                name="filter_category[]"
                                value="<?php echo esc_attr($category->slug); ?>"
                                <?php echo $checked; ?>
                                onchange="this.form.submit()">
                            <span><?php echo esc_html($category->name); ?></span>
                        </label>
                <?php
                    }
                }
                ?>
            </form>
        </div>

        <div class="filter-section">
            <h3 class="filter-title">GIÁ SẢN PHẨM</h3>
            <form class="filter-form" method="get">
                <?php
                // Giữ lại filter category nếu có
                if (!empty($selected_cats)) {
                    foreach ($selected_cats as $cat) {
                        echo '<input type="hidden" name="filter_category[]" value="' . esc_attr($cat) . '">';
                    }
                }

                $price_ranges = array(
                    array('label' => 'Dưới 10,000đ', 'min' => 0, 'max' => 10000),
                    array('label' => '10,000đ - 50,000đ', 'min' => 10000, 'max' => 50000),
                    array('label' => '50,000đ - 100,000đ', 'min' => 50000, 'max' => 100000),
                    array('label' => '100,000đ - 200,000đ', 'min' => 100000, 'max' => 200000),
                    array('label' => 'Trên 200,000đ', 'min' => 200000, 'max' => 999999999),
                );

                $selected_prices = isset($_GET['filter_price']) ? (array)$_GET['filter_price'] : array();

                foreach ($price_ranges as $index => $range) {
                    $value = $range['min'] . '-' . $range['max'];
                    $checked = in_array($value, $selected_prices) ? 'checked' : '';
                ?>
                    <label class="filter-checkbox">
                        <input type="checkbox"
                            name="filter_price[]"
                            value="<?php echo esc_attr($value); ?>"
                            <?php echo $checked; ?>
                            onchange="this.form.submit()">
                        <span><?php echo esc_html($range['label']); ?></span>
                    </label>
                <?php
                }
                ?>
            </form>
        </div>

        <!-- <?php if (!empty($selected_cats) || !empty($selected_prices)) : ?>
        <div class="filter-section">
            <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="clear-filters">
                Xóa hết bộ lọc
            </a>
        </div>
        <?php endif; ?> -->
    </div>
<?php
    return ob_get_clean();
}
add_shortcode('custom_product_filter', 'custom_product_filter_shortcode');

// Xử lý filter trong WooCommerce query
function custom_product_filter_query($query)
{
    if (!is_admin() && $query->is_main_query() && (is_shop() || is_product_category())) {

        $meta_query = array();
        $tax_query = array();

        // Filter theo category
        if (isset($_GET['filter_category']) && !empty($_GET['filter_category'])) {
            $tax_query[] = array(
                'taxonomy' => 'product_cat',
                'field' => 'slug',
                'terms' => array_map('sanitize_text_field', $_GET['filter_category']),
                'operator' => 'IN'
            );
        }

        // Filter theo price
        if (isset($_GET['filter_price']) && !empty($_GET['filter_price'])) {
            $price_queries = array('relation' => 'OR');

            foreach ($_GET['filter_price'] as $price_range) {
                $range = explode('-', $price_range);
                if (count($range) == 2) {
                    $price_queries[] = array(
                        'key' => '_price',
                        'value' => array(floatval($range[0]), floatval($range[1])),
                        'compare' => 'BETWEEN',
                        'type' => 'NUMERIC'
                    );
                }
            }

            if (count($price_queries) > 1) {
                $meta_query[] = $price_queries;
            }
        }

        // Filter sản phẩm khuyến mãi
        if (isset($_GET['filter_promo'])) {
            $meta_query[] = array(
                'key' => '_sale_price',
                'value' => '',
                'compare' => '!='
            );
        }

        // Filter sản phẩm nổi bật
        if (isset($_GET['filter_featured'])) {
            $tax_query[] = array(
                'taxonomy' => 'product_visibility',
                'field' => 'name',
                'terms' => 'featured',
            );
        }

        if (!empty($tax_query)) {
            $query->set('tax_query', $tax_query);
        }

        if (!empty($meta_query)) {
            $query->set('meta_query', $meta_query);
        }
    }
}
add_action('pre_get_posts', 'custom_product_filter_query');

// Hiển thị các filter đang active phía trên danh sách sản phẩm
function display_active_filters()
{
    if (!is_shop() && !is_product_category()) {
        return;
    }

    $active_filters = array();

    // Lấy category filters
    if (isset($_GET['filter_category']) && !empty($_GET['filter_category'])) {
        foreach ($_GET['filter_category'] as $cat_slug) {
            $term = get_term_by('slug', $cat_slug, 'product_cat');
            if ($term) {
                $active_filters[] = array(
                    'type' => 'category',
                    'label' => $term->name,
                    'remove_url' => remove_query_arg('filter_category')
                );
            }
        }
    }

    // Lấy price filters
    if (isset($_GET['filter_price']) && !empty($_GET['filter_price'])) {
        $price_labels = array(
            '0-10000' => 'Dưới 10,000đ',
            '10000-50000' => '10,000đ - 50,000đ',
            '50000-100000' => '50,000đ - 100,000đ',
            '100000-200000' => '100,000đ - 200,000đ',
            '200000-999999999' => 'Trên 200,000đ',
        );

        foreach ($_GET['filter_price'] as $price_range) {
            if (isset($price_labels[$price_range])) {
                $active_filters[] = array(
                    'type' => 'price',
                    'label' => $price_labels[$price_range],
                    'remove_url' => remove_query_arg('filter_price')
                );
            }
        }
    }

    if (!empty($active_filters)) {
        echo '<div class="active-filters-bar">';

        // Hiển thị label
        if (isset($_GET['filter_category'])) {
            $cats = array();
            foreach ($_GET['filter_category'] as $cat_slug) {
                $term = get_term_by('slug', $cat_slug, 'product_cat');
                if ($term) $cats[] = $term->name;
            }
            if (!empty($cats)) {
                echo '<span class="filter-label">Ngành Hàng: <strong>' . implode('; ', $cats) . '</strong></span>';
            }
        }

        if (isset($_GET['filter_price'])) {
            $prices = array();
            $price_labels = array(
                '0-10000' => 'Dưới 10,000đ',
                '10000-50000' => '10,000đ - 50,000đ',
                '50000-100000' => '50,000đ - 100,000đ',
                '100000-200000' => '100,000đ - 200,000đ',
                '200000-999999999' => 'Trên 200,000đ',
            );
            foreach ($_GET['filter_price'] as $price_range) {
                if (isset($price_labels[$price_range])) {
                    $prices[] = $price_labels[$price_range];
                }
            }
            if (!empty($prices)) {
                echo '<span class="filter-label">Giá sản phẩm: <strong>' . implode('; ', $prices) . '</strong></span>';
            }
        }

        echo '<a href="' . get_permalink(wc_get_page_id('shop')) . '" class="clear-all-filters">Xóa hết</a>';
        echo '</div>';

        echo '<style>
        .active-filters-bar {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        .filter-label {
            color: #5d5d5d;
            font-size: 14px;
            border: 1px solid #dadada;
            border-radius: 12px;
            padding: 4px 10px;
        }
        .filter-label strong {
            color: #000;
        }
        .clear-all-filters {
            color: #e74c3c;
            text-decoration: none;
            font-weight: 600;
            margin-left: auto;
        }
        .clear-all-filters:hover {
            text-decoration: underline;
        }
        </style>';
    }
}
add_action('woocommerce_before_shop_loop', 'display_active_filters', 15);
?>