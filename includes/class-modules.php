<?php
defined('ABSPATH') || exit;

/**
 * Módulos opcionais do Soul UI, ativáveis em Definições → Módulos.
 */
class WP_Admin_UI_Modules
{
    const OPTION = 'soul_ui_modules';

    /** Lista de módulos: chave => [rótulo, descrição, ícone dashicons] */
    public static function all(): array
    {
        return array(
            'analytics'   => array('Analytics', 'Estatísticas de visitas do site e gráfico no Painel.', 'dashicons-chart-area'),
            'cookie'      => array('Cookies', 'Aviso de consentimento de cookies (RGPD) no site.', 'dashicons-shield'),
            'maintenance' => array('Manutenção', 'Página de manutenção com contactos para os visitantes.', 'dashicons-hammer'),
            'access'      => array('Gerir Acessos', 'Restringe os menus do painel por utilizador.', 'dashicons-groups'),
        );
    }

    /** Estado guardado; módulos sem valor guardado ficam ativos (comportamento anterior). */
    public static function states(): array
    {
        $saved  = get_option(self::OPTION, array());
        $saved  = is_array($saved) ? $saved : array();
        $states = array();
        foreach (array_keys(self::all()) as $key) {
            $states[$key] = isset($saved[$key]) ? (bool) $saved[$key] : true;
        }
        return $states;
    }

    public static function is_enabled(string $key): bool
    {
        $states = self::states();
        return !empty($states[$key]);
    }

    public static function init(): void
    {
        add_action('admin_menu', array(__CLASS__, 'add_page'));
        add_action('admin_post_soul_ui_save_modules', array(__CLASS__, 'save'));
        add_action('admin_enqueue_scripts', array(__CLASS__, 'enqueue'));
    }

    public static function add_page(): void
    {
        add_submenu_page(
            'options-general.php',
            'Módulos',
            'Módulos',
            'manage_options',
            'soul-ui-modules',
            array(__CLASS__, 'render_page')
        );
    }

    public static function save(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Sem permissão.', 'soul-ui'), 403);
        }
        check_admin_referer('soul_ui_modules');

        $posted = isset($_POST['modules']) && is_array($_POST['modules']) ? wp_unslash($_POST['modules']) : array();
        $states = array();
        foreach (array_keys(self::all()) as $key) {
            $states[$key] = !empty($posted[$key]) ? 1 : 0;
        }
        update_option(self::OPTION, $states);

        // Analytics desligado: remove a tarefa agendada de limpeza
        if (empty($states['analytics'])) {
            wp_clear_scheduled_hook('wp_analytics_cleanup');
        }

        wp_safe_redirect(add_query_arg(array('page' => 'soul-ui-modules', 'updated' => '1'), admin_url('options-general.php')));
        exit;
    }

    public static function enqueue($hook): void
    {
        if ('settings_page_soul-ui-modules' !== $hook) {
            return;
        }
        wp_enqueue_style('ga-admin-style', WP_ADMIN_UI_URL . 'assets/admin-style.css', array(), WP_ADMIN_UI_ASSET_VER);
    }

    public static function render_page(): void
    {
        $states = self::states();
        $active = count(array_filter($states));
        ?>
        <div class="wrap ga-wrap soul-ui-modules">
            <div class="ga-head">
                <div class="ga-head-text">
                    <h1>Módulos</h1>
                    <p class="ga-head-sub">Ative apenas as funcionalidades que vai usar. As definições de cada módulo mantêm-se ao desativar.</p>
                </div>
                <button type="submit" form="soul-ui-modules-form" class="button button-primary ga-save-btn">Salvar alterações</button>
            </div>

            <?php if (!empty($_GET['updated'])) : ?>
                <div class="notice notice-success is-dismissible"><p>Módulos atualizados.</p></div>
            <?php endif; ?>

            <div class="ga-container">
                <form id="soul-ui-modules-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <input type="hidden" name="action" value="soul_ui_save_modules">
                    <?php wp_nonce_field('soul_ui_modules'); ?>

                    <div class="ga-toolbar">
                        <div class="ga-toolbar-left">
                            <span class="ga-section-title">Funcionalidades</span>
                            <span class="ga-badge"><?php echo (int) $active; ?> ativos</span>
                        </div>
                    </div>

                    <div class="ga-groups">
                    <?php foreach (self::all() as $key => $module) : list($label, $desc, $icon) = $module; ?>
                        <div class="ga-group">
                            <div class="ga-group-header">
                                <span class="ga-parent-icon"><span class="dashicons <?php echo esc_attr($icon); ?>"></span></span>
                                <span class="ga-parent-text">
                                    <span class="ga-parent-title"><?php echo esc_html($label); ?></span>
                                    <span class="ga-submenu-count"><?php echo esc_html($desc); ?></span>
                                </span>
                                <label class="ga-switch" title="Ativar módulo">
                                    <input type="checkbox" role="switch" name="modules[<?php echo esc_attr($key); ?>]" value="1" <?php checked($states[$key]); ?>>
                                    <span class="ga-switch-track"><span class="ga-switch-thumb"></span></span>
                                    <span class="screen-reader-text"><?php echo esc_html($label); ?></span>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    </div>
                </form>
            </div>
        </div>
        <?php
    }
}
