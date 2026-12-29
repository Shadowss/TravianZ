<?php 

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : results_alliances.tpl 		                               ##
##  Type           : Admin Panel Frontend                                      ##
## --------------------------------------------------------------------------- ##
##  Developed by   : Dzoki (Original)                                          ##
##  Refactored by  : Shadow                                                    ##
##  Redesign by    : Shadow                                                    ##
## --------------------------------------------------------------------------- ##
##  Contact        : cata7007@gmail.com                                        ##
##  Project        : TravianZ                                                  ##
##  GitHub         : https://github.com/Shadowss/TravianZ                      ##
## --------------------------------------------------------------------------- ##
##  License        : TravianZ Project                                          ##
##  Copyright      : TravianZ (c) 2010-2025. All rights reserved.              ##
## --------------------------------------------------------------------------- ##
#################################################################################

$result = $admin->search_alliance($_POST['s']); ?>
<style>
.search-wrap{font-family:inherit;margin-top:10px}
.search-head{width:100%;background:var(--sub);color:var(--ink);padding:10px 12px;font-weight:600;text-align:center;font-size:14px;border-radius:10px 10px 0 0;box-shadow:none;box-sizing:border-box}
.search-table{width:100%;border-collapse:separate;border-spacing:0;background:var(--card);border:1px solid var(--line);border-top:0;border-radius:0 0 10px 10px;overflow:hidden;box-shadow:none;margin-bottom:12px}
.search-table tr:first-child td{background:var(--sub);color:var(--soft);font-size:13px;text-transform:none;padding:7px 10px;font-weight:600;border-bottom:1px solid var(--line);text-align:center}
.search-table td{padding:7px 10px;border-bottom:1px solid var(--line);font-size:14px;color:var(--ink);text-align:center}
.search-table tr:last-child td{border-bottom:0}
.search-table tr:hover td{background:var(--sub)}
.search-table a{color:var(--accent);text-decoration:none;font-weight:500}
.search-table a:hover{text-decoration:underline}
.no-res{padding:20px;text-align:center;color:var(--soft);font-style:italic}
</style>

<div class="search-wrap">
  <div class="search-head"><?= sprintf(ADM_LOOKUP_FOUND, ADM_LOOKUP_ALLIANCES, count($result)) ?></div>

  <table class="search-table">
	<tr>
		<td><?php echo ADM_AID; ?></td>
		<td><?php echo ADM_NAME_2; ?></td>
		<td><?php echo ADM_TAG_2; ?></td>
		<td><?php echo ADM_FOUNDER_2; ?></td>
	</tr>
<?php if($result){
for ($i = 0; $i <= count($result)-1; $i++) {
$founder = $database->getUserField($result[$i]["leader"],'username',0);
echo '
	<tr>
		<td>'.$result[$i]["id"].'</td>
		<td><a href="?p=alliance&aid='.$result[$i]["id"].'">'.$result[$i]["name"].'</a></td>
		<td><a href="?p=alliance&aid='.$result[$i]["id"].'">'.$result[$i]["tag"].'</a></td>
		<td><a href="?p=player&uid='.$result[$i]["leader"].'">'.$founder.'</a></td>
	</tr>
';
}} else {
echo '<tr><td colspan="4" class="no-res">'.ADM_LOOKUP_NO_MATCHES.'</td></tr>';
}
?>
  </table>
</div>