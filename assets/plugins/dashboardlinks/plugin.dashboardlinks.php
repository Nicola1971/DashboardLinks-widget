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

// Tabler SVG icons are available on Evo 3.x (svg() helper)
$hasSvg = function_exists('svg');

// Parameters with defaults (PHP 8)
$wdgVisibility = trim((string)($wdgVisibility ?? 'All'));
$ThisRole      = trim((string)($ThisRole ?? ''));
$ThisUser      = trim((string)($ThisUser ?? ''));
$wdgTitle      = (string)($wdgTitle ?? 'Shortcuts');
$wdgicon       = trim((string)($wdgicon ?? 'fa-link'));
$wdgposition   = (int)($wdgposition ?? 1);
$wdgsizex      = (string)($wdgsizex ?? '6');
$WidgetChunk   = trim((string)($WidgetChunk ?? 'tpl_Dashboard_CustomLinks'));
$CustomStyleUrl = trim((string)($CustomStyleUrl ?? ''));
$CustomStyleChunk = trim((string)($CustomStyleChunk ?? ''));

// Manager role and user
$role = (string)($_SESSION['mgrRole'] ?? '');
$user = (string)($_SESSION['mgrShortname'] ?? '');

// Visibility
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

if (!function_exists('dashboardLinksTabler')) {
    // Tabler icon name (without "tabler-") -> SVG markup; empty string if not available
    function dashboardLinksTabler(string $name): string
    {
        if ($name === '' || !function_exists('svg')) {
            return '';
        }
        try {
            return (string)svg('tabler-' . $name)->toHtml();
        } catch (\Throwable $t) {
            return '';
        }
    }
}

switch ($e->name) {

    case 'OnManagerMainFrameHeaderHTMLBlock':
        // custom stylesheet: only if set, and only on the dashboard (a=2)
        if ($CustomStyleUrl === '' || (string)($_GET['a'] ?? '') !== '2') {
            break;
        }
        // relative path = relative to the site root
        if (!preg_match('#^(https?:)?//#i', $CustomStyleUrl) && $CustomStyleUrl[0] !== '/') {
            $CustomStyleUrl = MODX_SITE_URL . $CustomStyleUrl;
        }
        $e->output('<link rel="stylesheet" type="text/css" href="' . htmlspecialchars($CustomStyleUrl, ENT_QUOTES, 'UTF-8') . '">');
        break;

    case 'OnManagerWelcomeHome':
        // plugin id
        $pluginName = $modx->db->escape($e->activePlugin);
        $result     = $modx->db->select('id', $modx->getFullTableName('site_plugins'), "name='{$pluginName}' AND disabled=0");
        $pluginid   = (int)$modx->db->getValue($result);
        $widgetId   = 'DashboardLinks' . $pluginid;

        // Configuration button
        $button_pl_config = '';
        if ($modx->hasPermission('edit_plugin') && $pluginid > 0) {
            $cfgIcon  = dashboardLinksTabler('settings');
            $cfgIcon  = $cfgIcon !== '' ? $cfgIcon : '<i class="fa fa-cog"></i>';
            $cfgLabel = htmlspecialchars($_lang['settings_config'] ?? 'Configuration', ENT_QUOTES, 'UTF-8');
            $button_pl_config = '<a data-toggle="tooltip" href="javascript:;" title="' . $cfgLabel . '" class="text-muted pull-right float-right" onclick="parent.modx.popup({url:\'' . MODX_MANAGER_URL . '?a=102&id=' . $pluginid . '&tab=1\',title1:\'' . $cfgLabel . '\',icon:\'fa-cog\',iframe:\'iframe\',selector2:\'#tabConfig\',position:\'center center\',width:\'80%\',height:\'80%\',hide:0,hover:0,overlay:1,overlayclose:1})">' . $cfgIcon . '</a>';
        }

        // Chunk + placeholders available in the chunk
        $chunk = $WidgetChunk !== '' ? (string)$modx->getChunk($WidgetChunk) : '';
        $chunk = $modx->parseText($chunk, [
            'browser'  => $modx->getConfig('which_browser') ?: 'mcpuk',
            'site_url' => MODX_SITE_URL,
            'pluginid' => $pluginid,
        ]);

        // Icons: <i class="tabler-NAME"></i> -> Tabler SVG (Evo 3.x)
        // Font Awesome icons (fa fa-NAME) are left untouched
        $titleIcon = '';
        if ($hasSvg) {
            $chunk = preg_replace_callback('/<i\s+class="[^"]*\btabler-([a-z0-9-]+)[^"]*"[^>]*>\s*<\/i>/', function ($m) {
                $svg = dashboardLinksTabler($m[1]);
                return $svg !== '' ? $svg : $m[0];
            }, $chunk);
            // title icon: SVG in the title, empty icon field
            if (strpos($wdgicon, 'tabler-') === 0) {
                $titleIcon = dashboardLinksTabler(substr($wdgicon, 7));
                if ($titleIcon !== '') {
                    $wdgicon = '';
                }
            }
        }

        // native style: same rules as the Welcome widget, applied to this widget
        $s = '.widgets #' . $widgetId;
        $css = '<style>'
            . $s . ' .wm_buttons{display:-ms-flexbox;display:flex;-ms-flex-wrap:wrap;flex-wrap:wrap;margin-bottom:1rem;padding:0;text-align:center;border-bottom:1px solid rgba(0,0,0,.05)}'
            . $s . ' .wm_button{max-width:50%;flex:0 0 50%}'
            . $s . ' .wm_button a{display:block;height:100%;padding:1rem 1rem .5rem;text-decoration:none;color:#646b7b;box-shadow:none;transition-duration:.5s}'
            . $s . ' .wm_button a:hover{color:#373b46;background-color:rgba(93,109,202,.16)}'
            . $s . ' .wm_button a .fa{display:inline-block}'
            . $s . ' .wm_button a svg{display:block;width:2rem;height:2rem;margin:0 auto .5rem auto}'
            . $s . ' .card-header svg{width:18px;height:18px;vertical-align:middle;margin-right:.25em}'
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
        // custom styles from a chunk: printed after the native style, so they override it
        if ($CustomStyleChunk !== '') {
            $customCss = trim((string)$modx->getChunk($CustomStyleChunk));
            if ($customCss !== '') {
                $css .= stripos($customCss, '<style') === false ? '<style>' . $customCss . '</style>' : $customCss;
            }
        }
        $body = $css . $chunk;

        $widgets = [];
        $widgets['DashboardLinks'] = [
            'menuindex' => $wdgposition,
            'id'        => $widgetId,
            'cols'      => 'col-md-' . $wdgsizex,
            'icon'      => $wdgicon,
            'title'     => $titleIcon . $wdgTitle . ' ' . $button_pl_config,
            'body'      => $body,
            'hide'      => '0',
        ];
        $e->output(serialize($widgets));
        break;
}
