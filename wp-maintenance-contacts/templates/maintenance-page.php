<?php
/**
 * Template Name: Página de Manutenção
 * Description: Template simples e premium para exibir os contatos do site em modo de manutenção.
 */

if (!defined('ABSPATH')) {
    exit; // Impede acesso direto
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc_html(wpmc_text('company') . ' - ' . wpmc_text('title')); ?></title>
    
    <?php
    // Recupera opções com fallbacks
    $bg_start = wpmc_get_color('wpmc_bg_start', '#0E2E3F');
    $bg_end = wpmc_get_color('wpmc_bg_end', '#081C27');
    $text_primary = wpmc_get_color('wpmc_text_primary', '#ffffff');
    $text_secondary = wpmc_get_color('wpmc_text_secondary', '#94a3b8');
    $accent_color = wpmc_get_color('wpmc_accent_color', '#6366f1');
    $card_bg = wpmc_get_color('wpmc_card_bg', 'rgba(15, 23, 42, 0.55)');
    $font_family = wpmc_sanitize_font(get_option('wpmc_font_family', 'Outfit'));

    $font_weights = '300;400;600;800';
    if ($font_family === 'Roboto') {
        $font_weights = '300;400;500;700';
    }
    $fonts_url = "https://fonts.googleapis.com/css2?family=" . urlencode($font_family) . ":wght@" . $font_weights . "&display=swap";
    ?>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="<?php echo esc_url($fonts_url); ?>" rel="stylesheet">
    
    <!-- Variáveis de Estilo Dinâmicas -->
    <style>
        :root {
            --wpmc-bg-start: <?php echo esc_attr($bg_start); ?>;
            --wpmc-bg-end: <?php echo esc_attr($bg_end); ?>;
            --wpmc-text-primary: <?php echo esc_attr($text_primary); ?>;
            --wpmc-text-secondary: <?php echo esc_attr($text_secondary); ?>;
            --wpmc-accent-color: <?php echo esc_attr($accent_color); ?>;
            --wpmc-card-bg: <?php echo esc_attr($card_bg); ?>;
            --wpmc-font-family: '<?php echo esc_attr($font_family); ?>', sans-serif;
        }
    </style>
    
    <!-- Estilos do Plugin -->
    <link rel="stylesheet" href="<?php echo esc_url(plugins_url('../assets/css/maintenance.css', __FILE__)); ?>">
</head>
<body class="wpmc-maintenance-body">

    <div class="form-body">
        <div class="row">
            <!-- Coluna da Esquerda - Imagem SVG -->
            <div class="img-holder on-top">
                <div class="info-holder">
                    <img src="<?php echo esc_url(wpmc_illustration_url()); ?>" alt="<?php echo esc_attr(wpmc_text('title')); ?>">
                </div>
            </div>

            <!-- Coluna da Direita - Conteúdo e Contatos -->
            <div class="form-holder custom-bg">
                <div class="form-content">
                    <div class="form-items">
                        
                        <!-- Logotipo -->
                        <div class="maintenance-logo">
                            <?php 
                            if (has_custom_logo()) {
                                the_custom_logo();
                            } else {
                                echo '<span class="maintenance-logo-text">' . esc_html(wpmc_text('company')) . '</span>';
                            }
                            ?>
                        </div>

                        <!-- Mensagem de Manutenção -->
                        <div class="maintenance-content">
                            <h1><?php echo esc_html(wpmc_text('title')); ?></h1>
                            <?php 
                            $phone   = get_option('wpmc_phone');
                            $email   = get_option('wpmc_email');
                            $address = get_option('wpmc_address');
                            $has_contacts = (!empty($phone) || !empty($email) || !empty($address));
                            ?>
                            <p><?php echo nl2br(esc_html(wpmc_text($has_contacts ? 'desc' : 'desc_empty'))); ?></p>
                        </div>

                        <?php if ($has_contacts) : ?>
                        <!-- Grade de Contatos -->
                        <div class="contacts-grid">
                            
                            <?php if (!empty($phone)) : ?>
                                <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>" class="contact-card">
                                    <div class="contact-icon-wrapper">
                                        <!-- Icone Telefone SVG -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                        </svg>
                                    </div>
                                    <div class="contact-details">
                                        <span class="contact-label"><?php echo esc_html(wpmc_text('label_phone')); ?></span>
                                        <span class="contact-value"><?php echo esc_html($phone); ?></span>
                                    </div>
                                </a>
                            <?php endif; ?>

                            <?php if (!empty($email)) : ?>
                                <a href="mailto:<?php echo esc_attr($email); ?>" class="contact-card">
                                    <div class="contact-icon-wrapper">
                                        <!-- Icone Email SVG -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>
                                    </div>
                                    <div class="contact-details">
                                        <span class="contact-label"><?php echo esc_html(wpmc_text('label_email')); ?></span>
                                        <span class="contact-value"><?php echo esc_html($email); ?></span>
                                    </div>
                                </a>
                            <?php endif; ?>

                            <?php if (!empty($address)) : ?>
                                <div class="contact-card address-card">
                                    <div class="contact-icon-wrapper">
                                        <!-- Icone Endereço SVG -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                            <circle cx="12" cy="10" r="3"></circle>
                                        </svg>
                                    </div>
                                    <div class="contact-details">
                                        <span class="contact-label"><?php echo esc_html(wpmc_text('label_address')); ?></span>
                                        <span class="contact-value"><?php echo nl2br(esc_html($address)); ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>

                        </div>
                        <?php endif; ?>

                        <!-- Rodapé -->
                        <footer class="maintenance-footer">
                            <p class="footer-copy">
                                <?php 
                                echo 'Copyright &copy; ' . date('Y') . ' ' . esc_html(wpmc_text('company')) . '. ' . esc_html(wpmc_text('copyright'));
                                ?>
                            </p>
                            <p class="footer-attribution">
                                <?php echo esc_html(wpmc_text('credit_prefix')); ?> <a href="<?php echo esc_url(wpmc_text('credit_url')); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(wpmc_text('credit_name')); ?></a>
                            </p>
                        </footer>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
