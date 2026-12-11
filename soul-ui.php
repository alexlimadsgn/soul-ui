<?php
/**
 * Plugin Name:       Soul UI
 * Plugin URI:        https://alexlimadsgn.framer.ai/
 * Description:       Transforma o painel do WordPress em uma interface moderna e minimalista com controle de acessos integrado, editor Monaco e analytics.
 * Version:           2.3.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Alex Lima
 * Author URI:        https://alexlimadsgn.framer.ai/
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 * Text Domain:       soul-ui
 */

defined('ABSPATH') || exit;

if (!defined('WP_ADMIN_UI_DIR')) {
    define('WP_ADMIN_UI_DIR', plugin_dir_path(__FILE__));
    define('WP_ADMIN_UI_URL', plugin_dir_url(__FILE__));
    define('WP_ADMIN_UI_VERSION', '2.3.0');
    define('WP_ADMIN_UI_BASENAME', plugin_basename(__FILE__));

    // Versão dos CSS/JS nas URLs (?ver=): muda sempre que um arquivo do plugin muda,
    // para navegador, CDN e cache da hospedagem nunca servirem arquivos antigos.
    define('WP_ADMIN_UI_ASSET_VER', (static function () {
        $dir    = plugin_dir_path(__FILE__);
        $latest = 0;
        foreach (['assets/*.css', 'assets/*.js', '*/assets/*.css', '*/assets/*.js', '*/assets/*/*.css', '*/assets/*/*.js'] as $pattern) {
            foreach ((array) glob($dir . $pattern) as $file) {
                $latest = max($latest, (int) @filemtime($file));
            }
        }
        return WP_ADMIN_UI_VERSION . '.' . $latest;
    })());

    // Funções compartilhadas (IP do visitante, cores)
    require_once WP_ADMIN_UI_DIR . 'includes/helpers.php';

    // Módulos opcionais (Definições → Módulos)
    require_once WP_ADMIN_UI_DIR . 'includes/class-modules.php';
    WP_Admin_UI_Modules::init();

    // Lógica de gerenciamento de acessos (herdado do wp-acessos)
    require_once WP_ADMIN_UI_DIR . 'includes/class-access.php';

    // Proteção da conta do dono (ID 1): oculta e bloqueia ações de outros administradores
    require_once WP_ADMIN_UI_DIR . 'includes/class-owner-guard.php';
    WP_Admin_UI_Owner_Guard::init();

    // Componentes da interface moderna
    require_once WP_ADMIN_UI_DIR . 'includes/class-assets.php';
    require_once WP_ADMIN_UI_DIR . 'includes/class-sidebar.php';
    require_once WP_ADMIN_UI_DIR . 'includes/class-adminbar.php';
    require_once WP_ADMIN_UI_DIR . 'includes/class-options.php';
    require_once WP_ADMIN_UI_DIR . 'includes/class-login.php';
    require_once WP_ADMIN_UI_DIR . 'includes/class-security.php';
    require_once WP_ADMIN_UI_DIR . 'includes/class-dashboard.php';
    require_once WP_ADMIN_UI_DIR . 'includes/class-media-folders.php';
    require_once WP_ADMIN_UI_DIR . 'includes/class-theme-thumb.php';

    // Módulos integrados adicionais (Cookie Consent, Modo de Manutenção, Editor Monaco e WP Analytics)
    if (WP_Admin_UI_Modules::is_enabled('cookie')) {
        require_once WP_ADMIN_UI_DIR . 'simple-cookie-consent/simple-cookie-consent.php';
    }
    if (WP_Admin_UI_Modules::is_enabled('maintenance')) {
        require_once WP_ADMIN_UI_DIR . 'wp-maintenance-contacts/wp-maintenance-contacts.php';
    }
    require_once WP_ADMIN_UI_DIR . 'editor-monaco/editor-monaco.php';
    if (WP_Admin_UI_Modules::is_enabled('analytics')) {
        require_once WP_ADMIN_UI_DIR . 'wp-analitycs/wp-analitycs.php';
    }

    // Gancho de ativação para a tabela de gerenciamento de acessos e analytics
    register_activation_hook(__FILE__, function () {
        global $wpdb;
        $table_name = $wpdb->prefix . 'user_menu_access';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            menu_slug varchar(255) NOT NULL,
            menu_title varchar(255) NOT NULL,
            PRIMARY KEY (id),
            KEY user_id (user_id),
            UNIQUE KEY user_menu (user_id, menu_slug)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);

        add_option('wp_admin_ui_access_version', '1.0.0');

        // Criação de tabelas do Analytics
        if (class_exists('WP_Analytics_DB')) {
            WP_Analytics_DB::create_tables();
        }
    });

    // Remove a tarefa agendada de limpeza do analytics ao desativar
    register_deactivation_hook(__FILE__, function () {
        wp_clear_scheduled_hook('wp_analytics_cleanup');
    });

    // Inicialização dos módulos do plugin
    add_action('plugins_loaded', function () {
        if (WP_Admin_UI_Modules::is_enabled('access')) {
            WP_Admin_UI_Access::init();
        }
        WP_Admin_UI_Assets::init();
        WP_Admin_UI_Sidebar::init();
        WP_Admin_UI_Adminbar::init();
        WP_Admin_UI_Options::init();
        WP_Admin_UI_Login::init();
        WP_Admin_UI_Dashboard::init();
        WP_Admin_UI_Security::init();
        WP_Admin_UI_Media_Folders::init();
        WP_Admin_UI_Theme_Thumb::init();
    });

    // CSS/JS do plugin versionados pela data de modificação do arquivo: a versão do plugin
    // quase não muda, e com ?ver=2.2.0 fixo o navegador continuava usando cópias antigas.
    $wn_asset_version = static function ($src) {
        if (!is_string($src) || 0 !== strpos($src, WP_ADMIN_UI_URL)) {
            return $src;
        }
        $path = WP_ADMIN_UI_DIR . strtok(substr($src, strlen(WP_ADMIN_UI_URL)), '?');
        return is_file($path) ? add_query_arg('ver', (string) filemtime($path), $src) : $src;
    };
    add_filter('style_loader_src', $wn_asset_version, 20);
    add_filter('script_loader_src', $wn_asset_version, 20);

    // Garantir que as tabelas de analytics existam na inicialização do painel administrativo
    add_action('admin_init', function () {
        if (class_exists('WP_Analytics_DB') && get_option('wp_admin_ui_analytics_db_version') !== '1.0.1') {
            WP_Analytics_DB::create_tables();
            update_option('wp_admin_ui_analytics_db_version', '1.0.1');
        }
    });
}
