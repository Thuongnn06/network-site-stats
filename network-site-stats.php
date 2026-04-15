<?php
/**
 * Plugin Name: Network Site Stats
 * Description: Giúp Super Admin theo dõi tình trạng các trang web con trong mạng lưới.
 * Version: 1.0
 * Author: [Tên của bạn]
 */

// Ngăn chặn truy cập trực tiếp vào file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Tạo trang Menu trong Network Admin Dashboard
 */
add_action('network_admin_menu', 'nss_register_network_menu');

function nss_register_network_menu() {
    add_menu_page(
        'Thống kê mạng lưới',    // Tiêu đề trang
        'Stats Mạng Lưới',       // Tên menu hiển thị
        'manage_network',        // Quyền hạn (Chỉ Super Admin mới thấy)
        'network-site-stats',    // Slug (ID của trang)
        'nss_render_admin_page', // Hàm hiển thị nội dung
        'dashicons-chart-bar',   // Icon biểu đồ
        25                       // Vị trí hiển thị
    );
}

/**
 * 2. Hàm hiển thị bảng danh sách các site con
 */
function nss_render_admin_page() {
    // Lấy danh sách tất cả các trang web trong mạng lưới
    $sites = get_sites();

    echo '<div class="wrap">';
    echo '<h1>Thống kê tình trạng các trang web con</h1>';
    echo '<p>Dưới đây là danh sách tổng hợp từ toàn bộ mạng lưới Multisite.</p>';
    
    echo '<table class="wp-list-table widefat fixed striped">';
    echo '<thead>
            <tr>
                <th style="width: 50px;">ID</th>
                <th>Tên Site (Blog Name)</th>
                <th>Số lượng bài viết</th>
                <th>Ngày đăng bài mới nhất</th>
            </tr>
          </thead>';
    echo '<tbody>';

    foreach ( $sites as $site ) {
        $blog_id = $site->blog_id;

        // --- BẮT ĐẦU CHUYỂN NGỮ CẢNH ---
        // Nhảy vào site con để lấy dữ liệu riêng của site đó
        switch_to_blog($blog_id);

        $site_name  = get_bloginfo('name');
        $post_count = wp_count_posts()->publish; // Lấy số bài viết đã xuất bản
        
        // Lấy ngày của bài viết mới nhất
        $recent_posts = get_posts(array(
            'numberposts' => 1,
            'post_status' => 'publish'
        ));
        $last_post_date = !empty($recent_posts) ? $recent_posts[0]->post_date : 'Chưa có bài';

        echo "<tr>
                <td>{$blog_id}</td>
                <td><strong>{$site_name}</strong></td>
                <td>{$post_count} bài</td>
                <td>{$last_post_date}</td>
              </tr>";

        // --- KHÔI PHỤC NGỮ CẢNH ---
        // Trả về site gốc để tránh làm hỏng luồng dữ liệu của hệ thống
        restore_current_blog();
    }

    echo '</tbody></table></div>';
}