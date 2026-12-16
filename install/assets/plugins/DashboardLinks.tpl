//<?php
/**
 * DashboardLinks
 *
 * Dashboard Shortcut Links widget <strong>4.0</strong>
 * @author    Nicola Lambathakis
 * @category    plugin
 * @version    4.0
 * @license	   http://www.gnu.org/copyleft/gpl.html GNU Public License (GPL)
 * @internal    @events OnManagerWelcomeHome,OnManagerMainFrameHeaderHTMLBlock
 * @internal    @installset base
 * @internal    @modx_category Dashboard
 * @author      Nicola Lambathakis http://www.tattoocms.it/
 * @documentation Requirements: Evolution 1.4.x, 3.5.x, 3.6.x
 * @reportissues https://github.com/Nicola1971/DashboardLinks-widget/issues
 * @link
 * @lastupdate  16/12/2026
 * @internal    @properties &wdgVisibility=Show widget for:;menu;All,AdminOnly,AdminExcluded,ThisRoleOnly,ThisUserOnly;All &ThisRole=Run only for this role:;string;;;(role id) &ThisUser=Run only for this user:;string;;;(username) &wdgTitle= Widget Title:;string;Shortcuts  &wdgicon= widget icon:;string;fa-link;;(fa-NAME for Font Awesome, tabler-NAME for Tabler icons on Evo 3.x)  &wdgposition=widget position:;text;1 &wdgsizex=widget width:;list;12,6,4,3;6 &WidgetChunk= Widget chunk:;string;tpl_Dashboard_CustomLinks;;(examples: tpl_Dashboard_CustomLinks with Font Awesome icons, tpl_Dashboard_CustomLinks_Tabler with Tabler icons for Evo 3.x) &CustomStyleUrl=Custom Style Url:;string;;;(optional css file loaded on the dashboard, e.g. assets/templates/mytheme/css/dashboard.css or a full url) &CustomStyleChunk=Custom Style Chunk:;string;;;(optional chunk with css rules, with or without the style tag)
*/

include(MODX_BASE_PATH . 'assets/plugins/dashboardlinks/plugin.dashboardlinks.php');
