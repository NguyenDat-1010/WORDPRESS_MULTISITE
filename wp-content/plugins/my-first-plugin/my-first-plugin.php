<?php
/**
 * Plugin Name: My First Plugin
 * Plugin URI:  https://example.com/my-first-plugin
 * Description: Plugin WordPress cơ bản để demonstration.
 * Version:     1.0.0
 * Author:      Your Name
 * Author URI:  https://example.com
 * License:     GPLv2 or later
 * Text Domain: my-first-plugin
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class MyFirstPlugin {
    public function __construct() {
        add_action('init', array($this, 'register_shortcodes'));
        add_action('admin_notices', array($this, 'admin_notice_hello'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }

    public function register_shortcodes() {
        add_shortcode('hello_plugin', array($this, 'hello_shortcode'));
    }

    public function hello_shortcode($atts = array()) {
        $atts = shortcode_atts(array(
            'name' => 'World',
        ), $atts, 'hello_plugin');

        return '<div class="my-first-plugin">Xin chào, ' . esc_html($atts['name']) . '! Đây là plugin đầu tiên.</div>';
    }

    public function admin_notice_hello() {
        if (!current_user_can('manage_options')) {
            return;
        }
        echo '<div class="notice notice-success is-dismissible"><p>My First Plugin đã được kích hoạt! Dùng shortcode <code>[hello_plugin name="Tên bạn"]</code>.</p></div>';
    }

    public function activate() {
        // Kích hoạt plugin: tạo option demo
        add_option('my_first_plugin_installed', time());
    }

    public function deactivate() {
        // Hủy kích hoạt plugin: xóa option demo nếu muốn
        delete_option('my_first_plugin_installed');
    }
}

new MyFirstPlugin();
