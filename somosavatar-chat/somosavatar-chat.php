<?php
/**
 * Plugin Name: SomosAvatar Chat
 * Description: Chatbot flotante integrado con n8n para SomosAvatarAI.
 * Version: 1.0
 * Author: SomosAvatarAI
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Enqueue scripts and styles
function somosavatar_chat_scripts() {
    wp_enqueue_style('somosavatar-chat-style', plugin_dir_url(__FILE__) . 'assets/css/style.css', array(), '1.0');
    wp_enqueue_script('somosavatar-chat-script', plugin_dir_url(__FILE__) . 'assets/js/script.js', array('jquery'), '1.0', true);

    // Pass PHP data to JS
    wp_localize_script('somosavatar-chat-script', 'somosavatarChatData', array(
        'webhookUrl' => get_option('somosavatar_n8n_webhook', ''),
        'logoUrl' => plugin_dir_url(__FILE__) . 'assets/img/logo.png' // Placeholder if needed
    ));
}
add_action('wp_enqueue_scripts', 'somosavatar_chat_scripts');

// Add chat HTML to footer
function somosavatar_chat_footer() {
    ?>
    <div id="somosavatar-chat-widget" class="sac-widget closed">
        <div class="sac-header">
            <div class="sac-header-info">
                <span class="sac-avatar">🤖</span>
                <div class="sac-title">
                    <h3>Asistente SomosAvatar</h3>
                    <span class="sac-status">En línea</span>
                </div>
            </div>
            <button id="sac-close-btn" class="sac-icon-btn">&times;</button>
        </div>
        <div id="sac-messages" class="sac-messages">
            <div class="sac-message bot">
                <div class="sac-bubble">
                    Hola, soy el asistente de SomosAvatarAI. ¿En qué puedo ayudarte hoy?
                </div>
            </div>
        </div>
        <div class="sac-input-area">
            <input type="text" id="sac-input" placeholder="Escribe tu consulta..." autocomplete="off">
            <button id="sac-send-btn">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"></path></svg>
            </button>
        </div>
    </div>
    <button id="sac-toggle-btn" class="sac-toggle-btn">
        <span class="sac-toggle-icon">💬</span>
    </button>
    <?php
}
add_action('wp_footer', 'somosavatar_chat_footer');

// Simple Settings Page for Webhook URL
function somosavatar_chat_menu() {
    add_options_page('SomosAvatar Chat', 'SomosAvatar Chat', 'manage_options', 'somosavatar-chat', 'somosavatar_chat_options_page');
}
add_action('admin_menu', 'somosavatar_chat_menu');

function somosavatar_chat_register_settings() {
    register_setting('somosavatar-chat-group', 'somosavatar_n8n_webhook');
}
add_action('admin_init', 'somosavatar_chat_register_settings');

function somosavatar_chat_options_page() {
    ?>
    <div class="wrap">
        <h1>Configuración de SomosAvatar Chat</h1>
        <form method="post" action="options.php">
            <?php settings_fields('somosavatar-chat-group'); ?>
            <?php do_settings_sections('somosavatar-chat-group'); ?>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">n8n Webhook URL (POST)</th>
                    <td><input type="text" name="somosavatar_n8n_webhook" value="<?php echo esc_attr(get_option('somosavatar_n8n_webhook')); ?>" class="regular-text" /></td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}
