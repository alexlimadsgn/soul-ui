<?php
/**
 * Soul UI — remoção de dados na exclusão do plugin.
 * Só apaga se SOUL_UI_REMOVE_DATA estiver definida como true no wp-config.php.
 */

defined('WP_UNINSTALL_PLUGIN') || exit;

if (!defined('SOUL_UI_REMOVE_DATA') || !SOUL_UI_REMOVE_DATA) {
    return;
}

global $wpdb;

wp_clear_scheduled_hook('wp_analytics_cleanup');

foreach (array('user_menu_access', 'wp_analytics_hits', 'wp_analytics_events') as $table) {
    $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}{$table}");
}

$prefixes = array('scc_', 'wpmc_');
foreach ($prefixes as $prefix) {
    $names = $wpdb->get_col($wpdb->prepare(
        "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s",
        $wpdb->esc_like($prefix) . '%'
    ));
    foreach ($names as $name) {
        delete_option($name);
    }
}

foreach (array('wp_analytics_settings', 'wp_admin_ui_access_version', 'wp_admin_ui_analytics_db_version') as $option) {
    delete_option($option);
}
