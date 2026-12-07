# WP Lite UI

Versão leve do **Soul UI**: a mesma interface moderna para o painel do WordPress, sem os complementos.

## Inclui

- Interface completa: menu lateral em módulos, barra do topo com busca (Ctrl K), painel, listas e tabelas, avisos em toasts, calendário e seletor de horas, pastas da biblioteca de mídia, thumb e atualização de temas por .zip, tela de login.
- **Gerir Acessos** (menus liberados por usuário) e proteção da conta do dono (ID 1).
- **Editor de código** (Monaco) para temas e plugins.

## Não inclui

- Cookie Consent
- Modo de Manutenção
- WP Analytics (as seções de visitas do painel não aparecem)

## Instalação

Envie a pasta `wp-lite-ui` (compactada em .zip) em **Plugins → Adicionar plugin → Enviar plugin**.

Não ative o WP Lite UI e o Soul UI ao mesmo tempo: os dois compartilham o mesmo código base, e só o primeiro carregado funciona.

## Remoção de dados

Ao excluir o plugin, os dados (tabela de acessos) só são apagados se `WP_LITE_UI_REMOVE_DATA` estiver definida como `true` no `wp-config.php`.
