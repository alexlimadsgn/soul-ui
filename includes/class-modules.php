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

    public static function render_page(): void
    {
        $states = self::states();
        ?>
        <div class="wrap soul-ui-modules">
            <h1 class="wp-heading-inline">Módulos</h1>
            <hr class="wp-header-end">

            <?php if (!empty($_GET['updated'])) : ?>
                <div class="notice notice-success is-dismissible"><p>Módulos atualizados.</p></div>
            <?php endif; ?>

            <p class="description">Ative apenas as funcionalidades que vai usar. Ao desativar um módulo, o menu e as funções dele deixam de ser carregados; as definições guardadas mantêm-se.</p>

            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="soul_ui_save_modules">
                <?php wp_nonce_field('soul_ui_modules'); ?>

                <div id="poststuff">
                    <div class="postbox">
                        <div class="postbox-header">
                            <h2 class="hndle"><span>Funcionalidades</span></h2>
                        </div>
                        <div class="inside">
                            <table class="form-table" role="presentation">
                                <tbody>
                                <?php foreach (self::all() as $key => $module) : list($label, $desc, $icon) = $module; ?>
                                    <tr>
                                        <th scope="row">
                                            <label for="soul-ui-module-<?php echo esc_attr($key); ?>">
                                                <span class="dashicons <?php echo esc_attr($icon); ?>" aria-hidden="true"></span>
                                                <?php echo esc_html($label); ?>
                                            </label>
                                        </th>
                                        <td>
                                            <label>
                                                <input type="checkbox" id="soul-ui-module-<?php echo esc_attr($key); ?>" name="modules[<?php echo esc_attr($key); ?>]" value="1" <?php checked($states[$key]); ?>>
                                                Ativo
                                            </label>
                                            <p class="description"><?php echo esc_html($desc); ?></p>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <?php submit_button('Guardar alterações'); ?>
            </form>
        </div>
        <?php
    }
}
