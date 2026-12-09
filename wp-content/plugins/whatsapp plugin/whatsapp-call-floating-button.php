<?php
/**
 * Plugin Name: WhatsApp & Call Floating Button
 * Plugin URI: https://avirash.com/
 * Description: A floating WhatsApp and Call button plugin for WordPress with admin dashboard management.
 * Version: 1.0.0
 * Author: Avirash
 * Author URI: https://avirash.com/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: whatsapp-call-floating-button
 * Domain Path: /languages
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('WCFB_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WCFB_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('WCFB_VERSION', '1.0.0');

class WhatsAppCallFloatingButton {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'admin_init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('wp_footer', array($this, 'display_floating_buttons'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    public function init() {
        // Initialize plugin
        load_plugin_textdomain('whatsapp-call-floating-button', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    public function activate() {
        // Set default options
        add_option('wcfb_phone_number', '+91-7088065796');
        add_option('wcfb_whatsapp_message', 'Hello! I am interested in your services.');
        add_option('wcfb_button_position', 'bottom-right');
        add_option('wcfb_button_style', 'default');
        add_option('wcfb_show_on_mobile', '1');
        add_option('wcfb_show_on_desktop', '1');
    }
    
    public function deactivate() {
        // Clean up if needed
    }
    
    public function add_admin_menu() {
        add_options_page(
            'WhatsApp & Call Button Settings',
            'WhatsApp & Call Button',
            'manage_options',
            'whatsapp-call-floating-button',
            array($this, 'admin_page')
        );
    }
    
    public function admin_init() {
        register_setting('wcfb_settings', 'wcfb_phone_number');
        register_setting('wcfb_settings', 'wcfb_whatsapp_message');
        register_setting('wcfb_settings', 'wcfb_button_position');
        register_setting('wcfb_settings', 'wcfb_button_style');
        register_setting('wcfb_settings', 'wcfb_show_on_mobile');
        register_setting('wcfb_settings', 'wcfb_show_on_desktop');
    }
    
    public function admin_page() {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <div class="wcfb-admin-container">
                <div class="wcfb-admin-header">
                    <h2>WhatsApp & Call Floating Button Settings</h2>
                    <p>Configure your floating WhatsApp and Call buttons for your website.</p>
                </div>
                
                <form method="post" action="options.php">
                    <?php
                    settings_fields('wcfb_settings');
                    do_settings_sections('wcfb_settings');
                    ?>
                    
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="wcfb_phone_number">Phone Number</label>
                            </th>
                            <td>
                                <input type="text" id="wcfb_phone_number" name="wcfb_phone_number" 
                                       value="<?php echo esc_attr(get_option('wcfb_phone_number', '+91-7088065796')); ?>" 
                                       class="regular-text" placeholder="+91-7088065796" />
                                <p class="description">Enter your phone number with country code (e.g., +91-7088065796)</p>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="wcfb_whatsapp_message">WhatsApp Message</label>
                            </th>
                            <td>
                                <textarea id="wcfb_whatsapp_message" name="wcfb_whatsapp_message" 
                                          rows="3" cols="50" class="large-text"><?php echo esc_textarea(get_option('wcfb_whatsapp_message', 'Hello! I am interested in your services.')); ?></textarea>
                                <p class="description">Default message that will be sent when users click the WhatsApp button</p>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="wcfb_button_position">Button Position</label>
                            </th>
                            <td>
                                <select id="wcfb_button_position" name="wcfb_button_position">
                                    <option value="bottom-right" <?php selected(get_option('wcfb_button_position', 'bottom-right'), 'bottom-right'); ?>>Bottom Right</option>
                                    <option value="bottom-left" <?php selected(get_option('wcfb_button_position', 'bottom-right'), 'bottom-left'); ?>>Bottom Left</option>
                                    <option value="top-right" <?php selected(get_option('wcfb_button_position', 'bottom-right'), 'top-right'); ?>>Top Right</option>
                                    <option value="top-left" <?php selected(get_option('wcfb_button_position', 'bottom-right'), 'top-left'); ?>>Top Left</option>
                                </select>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="wcfb_button_style">Button Style</label>
                            </th>
                            <td>
                                <select id="wcfb_button_style" name="wcfb_button_style">
                                    <option value="default" <?php selected(get_option('wcfb_button_style', 'default'), 'default'); ?>>Default</option>
                                    <option value="modern" <?php selected(get_option('wcfb_button_style', 'default'), 'modern'); ?>>Modern</option>
                                    <option value="minimal" <?php selected(get_option('wcfb_button_style', 'default'), 'minimal'); ?>>Minimal</option>
                                </select>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">Display Options</th>
                            <td>
                                <fieldset>
                                    <label for="wcfb_show_on_mobile">
                                        <input type="checkbox" id="wcfb_show_on_mobile" name="wcfb_show_on_mobile" value="1" 
                                               <?php checked(get_option('wcfb_show_on_mobile', '1'), '1'); ?> />
                                        Show on Mobile Devices
                                    </label><br>
                                    <label for="wcfb_show_on_desktop">
                                        <input type="checkbox" id="wcfb_show_on_desktop" name="wcfb_show_on_desktop" value="1" 
                                               <?php checked(get_option('wcfb_show_on_desktop', '1'), '1'); ?> />
                                        Show on Desktop Devices
                                    </label>
                                </fieldset>
                            </td>
                        </tr>
                    </table>
                    
                    <?php submit_button('Save Settings'); ?>
                </form>
                
                <div class="wcfb-admin-footer">
                    <h3>Plugin Information</h3>
                    <p><strong>Plugin Name:</strong> WhatsApp & Call Floating Button</p>
                    <p><strong>Version:</strong> <?php echo WCFB_VERSION; ?></p>
                    <p><strong>Author:</strong> <a href="https://avirash.com/" target="_blank">Avirash</a></p>
                    <p><strong>Website:</strong> <a href="https://avirash.com/" target="_blank">https://avirash.com/</a></p>
                </div>
            </div>
        </div>
        
        <style>
        .wcfb-admin-container {
            max-width: 800px;
        }
        .wcfb-admin-header {
            background: #f1f1f1;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .wcfb-admin-footer {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin-top: 30px;
            border-left: 4px solid #0073aa;
        }
        .wcfb-admin-footer h3 {
            margin-top: 0;
            color: #0073aa;
        }
        </style>
        <?php
    }
    
    public function enqueue_scripts() {
        wp_enqueue_style('wcfb-style', WCFB_PLUGIN_URL . 'assets/style.css', array(), WCFB_VERSION);
        wp_enqueue_script('wcfb-script', WCFB_PLUGIN_URL . 'assets/script.js', array('jquery'), WCFB_VERSION, true);
        
        // Pass data to JavaScript
        wp_localize_script('wcfb-script', 'wcfb_data', array(
            'phone_number' => get_option('wcfb_phone_number', '+91-7088065796'),
            'whatsapp_message' => get_option('wcfb_whatsapp_message', 'Hello! I am interested in your services.'),
            'button_position' => get_option('wcfb_button_position', 'bottom-right'),
            'button_style' => get_option('wcfb_button_style', 'default'),
            'show_on_mobile' => get_option('wcfb_show_on_mobile', '1'),
            'show_on_desktop' => get_option('wcfb_show_on_desktop', '1')
        ));
    }
    
    public function display_floating_buttons() {
        $phone_number = get_option('wcfb_phone_number', '+91-7088065796');
        $whatsapp_message = get_option('wcfb_whatsapp_message', 'Hello! I am interested in your services.');
        $button_position = get_option('wcfb_button_position', 'bottom-right');
        $button_style = get_option('wcfb_button_style', 'default');
        $show_on_mobile = get_option('wcfb_show_on_mobile', '1');
        $show_on_desktop = get_option('wcfb_show_on_desktop', '1');
        
        // Clean phone number for WhatsApp link
        $clean_phone = preg_replace('/[^0-9+]/', '', $phone_number);
        $whatsapp_url = 'https://wa.me/' . $clean_phone . '?text=' . urlencode($whatsapp_message);
        $call_url = 'tel:' . $clean_phone;
        
        ?>
        <div id="wcfb-floating-buttons" class="wcfb-position-<?php echo esc_attr($button_position); ?> wcfb-style-<?php echo esc_attr($button_style); ?>" 
             data-mobile="<?php echo esc_attr($show_on_mobile); ?>" 
             data-desktop="<?php echo esc_attr($show_on_desktop); ?>">
            
            <div class="wcfb-button-container">
                <a href="<?php echo esc_url($whatsapp_url); ?>" 
                   class="wcfb-button wcfb-whatsapp" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   title="Chat on WhatsApp">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                    </svg>
                    <span class="wcfb-tooltip">WhatsApp</span>
                </a>
                
                <a href="<?php echo esc_url($call_url); ?>" 
                   class="wcfb-button wcfb-call" 
                   title="Call Now">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                    </svg>
                    <span class="wcfb-tooltip">Call</span>
                </a>
            </div>
        </div>
        <?php
    }
}

// Initialize the plugin
new WhatsAppCallFloatingButton();
