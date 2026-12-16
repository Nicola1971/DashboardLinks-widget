<?php
/**
 * DashboardLinks 4.0
 * Dashboard Shortcut Links widget plugin for Evolution CMS
 * @author Nicola Lambathakis http://www.tattoocms.it/
 * @license http://www.gnu.org/copyleft/gpl.html GNU Public License (GPL)
 */
if (!defined('MODX_BASE_PATH')) {
    die('What are you doing? Get out of here!');
}

global $_lang;

$e = &$modx->event;

// Parametri con default (PHP 8)
$wdgVisibility = trim((string)($wdgVisibility ?? 'All'));
$ThisRole      = trim((string)($ThisRole ?? ''));
$ThisUser      = trim((string)($ThisUser ?? ''));
$wdgTitle      = (string)($wdgTitle ?? 'Shortcuts');
$wdgicon       = trim((string)($wdgicon ?? 'fa-link'));
$wdgposition   = (int)($wdgposition ?? 1);
$wdgsizex      = (string)($wdgsizex ?? '6');
$WidgetChunk   = trim((string)($WidgetChunk ?? 'tpl_Dashboard_CustomLinks'));

// Ruolo e utente del manager
$role = (string)($_SESSION['mgrRole'] ?? '');
$user = (string)($_SESSION['mgrShortname'] ?? '');

// Visibilità
$show = true;
switch ($wdgVisibility) {
    case 'AdminOnly':     $show = ($role === '1'); break;
    case 'AdminExcluded': $show = ($role !== '1'); break;
    case 'ThisRoleOnly':  $show = ($ThisRole !== '' && $role === $ThisRole); break;
    case 'ThisUserOnly':  $show = ($ThisUser !== '' && $user === $ThisUser); break;
}
if (!$show) {
    return;
}

/*
 * Evo 3.6+ non carica più Font Awesome: usa le icone "evo-icon" (Tabler).
 * In quel caso le classi fa-* del chunk vengono convertite in evo-icon-*.
 */
$useEvoIcons = is_file(MODX_MANAGER_PATH . 'media/style/common/icons/manager-icons.css');

if (!function_exists('dashboardLinksFaToEvo')) {
    function dashboardLinksFaToEvo(string $classes): string
    {
        // nomi Font Awesome 4 senza equivalente diretto in evo-icon
        static $alias = [
            'cog' => 'settings', 'cogs' => 'settings', 'gear' => 'settings', 'gears' => 'settings',
            'wrench' => 'tool', 'magic' => 'tool', 'tachometer' => 'dashboard',
            'picture-o' => 'photo-scan', 'image' => 'photo-scan', 'photo' => 'photo-scan', 'file-image-o' => 'photo-scan',
            'list-alt' => 'list-details', 'power-off' => 'logout', 'sign-out' => 'logout', 'sign-in' => 'login',
            'file-o' => 'file', 'file-text' => 'file', 'file-text-o' => 'file', 'files-o' => 'files',
            'folder-o' => 'folder', 'folder-open-o' => 'folder-open',
            'pencil-square-o' => 'edit', 'pencil-square' => 'edit',
            'th' => 'layout-grid', 'th-large' => 'layout-grid', 'cubes' => 'packages', 'cube' => 'cube',
            'key' => 'lock', 'unlock' => 'lock-open', 'envelope' => 'mail', 'envelope-o' => 'mail',
            'globe' => 'world', 'question-circle' => 'help-circle', 'shopping-cart' => 'building-store',
            'bar-chart' => 'chart-bar', 'line-chart' => 'chart-line', 'newspaper-o' => 'news',
            'comments' => 'messages', 'comment' => 'messages', 'times' => 'x', 'close' => 'x',
            'trash-o' => 'trash', 'user-circle-o' => 'user-circle', 'user-secret' => 'user-shield',
            'floppy-o' => 'device-floppy', 'save' => 'device-floppy', 'clock-o' => 'clock',
            'calendar-o' => 'calendar', 'star-o' => 'star', 'external-link-square' => 'external-link',
        ];
        $out = [];
        foreach (preg_split('/\s+/', trim($classes)) as $c) {
            if ($c === 'fa' || $c === 'fas' || $c === 'far' || $c === 'fab') {
                $out[] = 'evo-icon';
            } elseif (strpos($c, 'fa-') === 0) {
                $name  = substr($c, 3);
                $out[] = 'evo-icon-' . ($alias[$name] ?? $name);
            } else {
                $out[] = $c;
            }
        }
        return implode(' ', array_unique($out));
    }
}

switch ($e->name) {

    case 'OnManagerWelcomeHome':
        // id del plugin
        $pluginName = $modx->db->escape($e->activePlugin);
        $result     = $modx->db->select('id', $modx->getFullTableName('site_plugins'), "name='{$pluginName}' AND disabled=0");
        $pluginid   = (int)$modx->db->getValue($result);
        $widgetId   = 'DashboardLinks' . $pluginid;

        // Pulsante configurazione
        $cfgIcon = $useEvoIcons ? 'evo-icon evo-icon-settings' : 'fa fa-cog';
        $button_pl_config = '';
        if ($modx->hasPermission('edit_plugin') && $pluginid > 0) {
            $cfgLabel = htmlspecialchars($_lang['settings_config'] ?? 'Configuration', ENT_QUOTES, 'UTF-8');
            $button_pl_config = '<a data-toggle="tooltip" href="javascript:;" title="' . $cfgLabel . '" class="text-muted pull-right float-right" onclick="parent.modx.popup({url:\'' . MODX_MANAGER_URL . '?a=102&id=' . $pluginid . '&tab=1\',title1:\'' . $cfgLabel . '\',icon:\'fa-cog\',iframe:\'iframe\',selector2:\'#tabConfig\',position:\'center center\',width:\'80%\',height:\'80%\',hide:0,hover:0,overlay:1,overlayclose:1})"><i class="' . $cfgIcon . '"></i></a>';
        }

        // Chunk + segnaposto disponibili nel chunk
        $chunk = $WidgetChunk !== '' ? (string)$modx->getChunk($WidgetChunk) : '';
        $chunk = $modx->parseText($chunk, [
            'browser'  => $modx->getConfig('which_browser') ?: 'mcpuk',
            'site_url' => MODX_SITE_URL,
            'pluginid' => $pluginid,
        ]);

        // Icone: conversione per Evo 3.6+
        if ($useEvoIcons) {
            $chunk = preg_replace_callback('/class="([^"]*)"/', function ($m) {
                return 'class="' . dashboardLinksFaToEvo($m[1]) . '"';
            }, $chunk);
            // il template di Evo 3.6 aggiunge già "evo-icon" davanti all'icona del titolo
            if (strpos($wdgicon, 'tabler-') !== 0) {
                $wdgicon = implode(' ', array_diff(explode(' ', dashboardLinksFaToEvo($wdgicon)), ['evo-icon']));
            }
        }

        // stile nativo: stesse regole del widget Welcome, applicate a questo widget
        $s = '.widgets #' . $widgetId;
        $css = '<style>'
            . $s . ' .wm_buttons{display:-ms-flexbox;display:flex;-ms-flex-wrap:wrap;flex-wrap:wrap;margin-bottom:1rem;padding:0;text-align:center;border-bottom:1px solid rgba(0,0,0,.05)}'
            . $s . ' .wm_button{max-width:50%;flex:0 0 50%}'
            . $s . ' .wm_button a{display:block;height:100%;padding:1rem 1rem .5rem;text-decoration:none;color:#646b7b;box-shadow:none;transition-duration:.5s}'
            . $s . ' .wm_button a:hover{color:#373b46;background-color:rgba(93,109,202,.16)}'
            . $s . ' .wm_button a .fa,' . $s . ' .wm_button a .evo-icon{display:inline-block}'
            . $s . ' .wm_button a svg{display:block;width:2rem;height:2rem;margin:0 auto .5rem auto}'
            . $s . ' .wm_button a span{display:block;padding:.5em 0;line-height:1.1;font-size:12px;word-break:normal;overflow-wrap:normal;hyphens:none}'
            . $s . ' .dashSeparator{flex:0 0 100%;max-width:100%;height:0;border-top:1px solid rgba(0,0,0,.05)}'
            . '@media (min-width:568px){' . $s . ' .wm_button{max-width:25%;flex:0 0 25%}}'
            . '@media (min-width:768px){' . $s . ' .wm_button{max-width:12.5%;flex:0 0 12.5%}}'
            . '@media (min-width:992px){' . $s . ' .wm_button{max-width:25%;flex:0 0 25%}}'
            . '@media (min-width:1400px){' . $s . ' .wm_button{max-width:12.5%;flex:0 0 12.5%}}'
            . '.darkness ' . $s . ' .wm_button a{color:#aaa}'
            . '.darkness ' . $s . ' .wm_button a:hover{background-color:rgba(255,255,255,.08);color:#e8e8e8}'
            . '.darkness ' . $s . ' .wm_buttons,.darkness ' . $s . ' .dashSeparator{border-color:#2b2e34}'
            . '</style>';
        $body = $css . $chunk;

        $widgets = [];
        $widgets['DashboardLinks'] = [
            'menuindex' => $wdgposition,
            'id'        => $widgetId,
            'cols'      => 'col-md-' . $wdgsizex,
            'icon'      => $wdgicon,
            'title'     => $wdgTitle . ' ' . $button_pl_config,
            'body'      => $body,
            'hide'      => '0',
        ];
        $e->output(serialize($widgets));
        break;
}
