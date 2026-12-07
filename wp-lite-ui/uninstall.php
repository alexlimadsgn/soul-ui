<?php
/**
 * WP Lite UI — remoção de dados na exclusão do plugin.
 * Só apaga se WP_LITE_UI_REMOVE_DATA estiver definida como true no wp-config.php.
 */

defined('WP_UNINSTALL_PLUGIN') || exit;

if (!defined('WP_LITE_UI_REMOVE_DATA') || !WP_LITE_UI_REMOVE_DATA) {
    return;
}

global $wpdb;

foreach (array('user_menu_access') as $table) {
    $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}{$table}");
}

foreach (array('wp_admin_ui_access_version') as $option) {
    delete_option($option);
}
