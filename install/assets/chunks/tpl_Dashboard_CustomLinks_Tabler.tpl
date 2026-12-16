/**
 * tpl_Dashboard_CustomLinks_Tabler
 *
 * Example shortcut links for the DashboardLinks widget - Tabler icons (Evo 3.x)
 *
 * @category	chunk
 * @version 	4.0
 * @license 	http://www.gnu.org/copyleft/gpl.html GNU Public License (GPL)
 * @internal	@modx_category Dashboard
 * @internal    @installset base
 */
<!-- Icons: use class "tabler-NAME" on an empty i tag - any icon from https://tabler.io/icons -->
<div class="wm_buttons card-body">
<!-- Create a resource in a folder: replace "2" with your blog folder id -->
<span class="wm_button">
	<a target="main" href="index.php?a=4&pid=2"><i class="tabler-pencil"></i><span>New Blog Post</span></a>
</span>
<!-- Edit a resource: replace "1" with your resource id -->
<span class="wm_button">
	<a target="main" href="index.php?a=27&id=1"><i class="tabler-home"></i><span>Edit HomePage</span></a>
</span>
<span class="wm_button">
	<a target="main" href="index.php?a=4"><i class="tabler-file-plus"></i><span>[%add_resource%]</span></a>
</span>
<span class="wm_button">
	<a target="main" href="index.php?a=72"><i class="tabler-link"></i><span>[%add_weblink%]</span></a>
</span>
<span class="wm_button">
	<a target="main" href="index.php?a=71"><i class="tabler-search"></i><span>Search</span></a>
</span>
<span class="wm_button">
	<a target="main" href="media/browser/[+browser+]/browse.php?filemanager=media/browser/[+browser+]/browse.php&type=files"><i class="tabler-folder-open"></i><span>[%files_management%]</span></a>
</span>
<span class="wm_button">
	<a target="main" href="media/browser/[+browser+]/browse.php?filemanager=media/browser/[+browser+]/browse.php&type=images"><i class="tabler-photo"></i><span>[%images_management%]</span></a>
</span>
<!-- horizontal separator -->
<div class="dashSeparator"></div>
<!-- Doc Manager: "id=1" is the module id, check the one on your site -->
<span class="wm_button">
	<a target="main" href="index.php?a=112&id=1"><i class="tabler-files"></i><span>Doc Manager</span></a>
</span>
<span class="wm_button">
	<a target="main" href="index.php?a=17"><i class="tabler-settings"></i><span>Settings</span></a>
</span>
<span class="wm_button">
	<a target="main" href="index.php?a=75"><i class="tabler-users"></i><span>Manager Users</span></a>
</span>
<span class="wm_button">
	<a target="main" href="index.php?a=114"><i class="tabler-list-details"></i><span>Error Log</span></a>
</span>
<span class="wm_button">
	<a target="main" href="index.php?a=93"><i class="tabler-database"></i><span>[%backup%]</span></a>
</span>
<span class="wm_button">
	<a target="_blank" href="[+site_url+]"><i class="tabler-eye"></i><span>Preview</span></a>
</span>
<span class="wm_button">
	<a target="_top" href="index.php?a=8"><i class="tabler-logout"></i><span>[%logout%]</span></a>
</span>
</div>
