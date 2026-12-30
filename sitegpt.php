<?php
/**
 * Plugin Name: SiteGPT - AI Chatbot
 * Plugin URI: https://sitegpt.ai/wordpress-plugin
 * Description: Add an intelligent AI chatbot to your WordPress site. Boost customer engagement and support with advanced conversational AI that learns from your content.
 * Version: 1.0.1
 * Author: SiteGPT
 * Author URI: https://sitegpt.ai
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: sitegpt-ai-chatbot
 * Requires at least: 4.0
 * Tested up to: 7.2
 * Requires PHP: 7.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class SiteGPTChatbot {
    
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'settings_init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_chatbot_script'));
    }
    
    public function add_admin_menu() {
        add_options_page(
            'SiteGPT Settings',
            'SiteGPT',
            'manage_options',
            'sitegpt',
            array($this, 'options_page')
        );
    }
    
    public function settings_init() {
        register_setting('sitegpt_chatbot', 'sitegpt_chatbot_id', array(
            'sanitize_callback' => 'sanitize_text_field'
        ));
        
        add_settings_section(
            'sitegpt_chatbot_section',
            'Chatbot Configuration',
            array($this, 'settings_section_callback'),
            'sitegpt_chatbot'
        );
        
        add_settings_field(
            'sitegpt_chatbot_id',
            'Chatbot ID',
            array($this, 'chatbot_id_render'),
            'sitegpt_chatbot',
            'sitegpt_chatbot_section'
        );
    }
    
    public function chatbot_id_render() {
        $chatbot_id = get_option('sitegpt_chatbot_id');
        ?>
        <input type="text" name="sitegpt_chatbot_id" value="<?php echo esc_attr($chatbot_id); ?>" class="regular-text" placeholder="e.g., 12345678-abcd-1234-abcd-123456789abc" />
        <p class="description">Enter your SiteGPT chatbot ID. You can find this in your SiteGPT dashboard - look for the "Chatbot ID" section.</p>
        <?php
    }
    
    public function settings_section_callback() {
        echo '<p>Configure your SiteGPT chatbot settings below.</p>';
        echo '<p><strong>Note:</strong> You need a SiteGPT account to use this plugin. <a href="https://sitegpt.ai" target="_blank">Start a 7-day free trial</a> to create your chatbot.</p>';
        echo '<p><strong>Privacy Notice:</strong> This plugin loads external scripts from SiteGPT.ai and may collect visitor data for chat functionality. Please review your privacy policy accordingly.</p>';
        echo '<p><strong>External Service:</strong> By using this plugin, you agree to SiteGPT\'s <a href="https://sitegpt.ai/terms" target="_blank">Terms of Service</a> and <a href="https://sitegpt.ai/privacy" target="_blank">Privacy Policy</a>.</p>';
    }
    
    public function options_page() {
        ?>
        <div class="wrap">
            <h1>SiteGPT Settings</h1>
            <form action="options.php" method="post">
                <?php
                settings_fields('sitegpt_chatbot');
                do_settings_sections('sitegpt_chatbot');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
    
    public function enqueue_chatbot_script() {
        $chatbot_id = get_option('sitegpt_chatbot_id');
        
        if (!empty($chatbot_id)) {
            $chatbot_id = sanitize_text_field($chatbot_id);
            
            // Register and enqueue the external SiteGPT script
            wp_register_script(
                'sitegpt-widget',
                'https://sitegpt.ai/widget/' . esc_attr($chatbot_id) . '.js',
                array(),
                '1.0.0',
                array(
                    'strategy' => 'async',
                    'in_footer' => false
                )
            );
            
            // Add inline script to initialize SiteGPT
            wp_add_inline_script(
                'sitegpt-widget',
                'window.$sitegpt = window.$sitegpt || [];',
                'before'
            );
            
            wp_enqueue_script('sitegpt-widget');
        }
    }
}

// Initialize the plugin
new SiteGPTChatbot();

// Uninstall hook
register_uninstall_hook(__FILE__, 'sitegpt_uninstall');

function sitegpt_uninstall() {
    delete_option('sitegpt_chatbot_id');
}