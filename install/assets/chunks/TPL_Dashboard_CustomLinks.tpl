/**
 * tpl_Dashboard_CustomLinks
 *
 * Shortcut links chunk for the DashboardLinks widget
 *
 * @category	chunk
 * @version 	4.0
 * @license 	http://www.gnu.org/copyleft/gpl.html GNU Public License (GPL)
 * @internal	@modx_category Dashboard
 * @internal    @installset base
 */
<div class="wm_buttons card-body">
<!-- Nuovo articolo in una cartella: sostituisci "2" con l'id della cartella del blog -->
<span class="wm_button">
	<a target="main" href="index.php?a=4&pid=2"><i class="fa fa-pencil fa-2x fa-fw"></i><span>New Blog Post</span></a>
</span>
<!-- Modifica una risorsa: sostituisci "1" con l'id della risorsa -->
<span class="wm_button">
	<a target="main" href="index.php?a=27&id=1"><i class="fa fa-home fa-2x fa-fw"></i><span>Edit HomePage</span></a>
</span>
<span class="wm_button">
	<a target="main" href="index.php?a=4"><i class="fa fa-file fa-2x fa-fw"></i><span>[%add_resource%]</span></a>
</span>
<span class="wm_button">
	<a target="main" href="index.php?a=72"><i class="fa fa-link fa-2x fa-fw"></i><span>[%add_weblink%]</span></a>
</span>
<span class="wm_button">
	<a target="main" href="index.php?a=71"><i class="fa fa-search fa-2x fa-fw"></i><span>Search</span></a>
</span>
<span class="wm_button">
	<a target="main" href="media/browser/[+browser+]/browse.php?filemanager=media/browser/[+browser+]/browse.php&type=files"><i class="fa fa-folder-open fa-2x fa-fw"></i><span>[%files_management%]</span></a>
</span>
<span class="wm_button">
	<a target="main" href="media/browser/[+browser+]/browse.php?filemanager=media/browser/[+browser+]/browse.php&type=images"><i class="fa fa-picture-o fa-2x fa-fw"></i><span>[%images_management%]</span></a>
</span>
<!-- separatore orizzontale -->
<div class="dashSeparator"></div>
<!-- Doc Manager: "id=1" è l'id del modulo, controlla quello del tuo sito -->
<span class="wm_button">
	<a target="main" href="index.php?a=112&id=1"><i class="fa fa-magic fa-2x fa-fw"></i><span>Doc Manager</span></a>
</span>
<span class="wm_button">
	<a target="main" href="index.php?a=17"><i class="fa fa-wrench fa-2x fa-fw"></i><span>Settings</span></a>
</span>
<span class="wm_button">
	<a target="main" href="index.php?a=75"><i class="fa fa-user fa-2x fa-fw"></i><span>Manager Users</span></a>
</span>
<span class="wm_button">
	<a target="main" href="index.php?a=114"><i class="fa fa-list-alt fa-2x fa-fw"></i><span>Error Log</span></a>
</span>
<span class="wm_button">
	<a target="main" href="index.php?a=93"><i class="fa fa-database fa-2x fa-fw"></i><span>[%backup%]</span></a>
</span>
<span class="wm_button">
	<a target="_blank" href="[+site_url+]"><i class="fa fa-eye fa-2x fa-fw"></i><span>Preview</span></a>
</span>
<span class="wm_button">
	<a target="_top" href="index.php?a=8"><i class="fa fa-power-off fa-2x fa-fw"></i><span>[%logout%]</span></a>
</span>
</div>
