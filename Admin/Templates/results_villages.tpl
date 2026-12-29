<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : results_villages.tpl 		                               ##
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
?>
<?php $result = $admin->search_village($_POST['s']); ?>
<style>
.search-wrap{font-family:inherit;margin-top:10px}
.search-head{width:100%;background:var(--sub);color:var(--ink);padding:10px 12px;font-weight:600;text-align:center;font-size:14px;border-radius:10px 10px 0 0;box-shadow:none;box-sizing:border-box}
.search-table{width:100%;border-collapse:separate;border-spacing:0;background:var(--card);border:1px solid var(--line);border-top:0;border-radius:0 0 10px 10px;overflow:hidden;box-shadow:none;margin-bottom:12px}
.search-table tr:first-child td{background:var(--sub);color:var(--soft);font-size:13px;text-transform:none;padding:7px 8px;font-weight:600;border-bottom:1px solid var(--line);text-align:center}
.search-table td{padding:7px 8px;border-bottom:1px solid var(--line);font-size:14px;color:var(--ink);text-align:center}
.search-table tr:last-child td{border-bottom:0}
.search-table tr:hover td{background:var(--sub)}
.search-table a{color:var(--accent);text-decoration:none;font-weight:500}
.search-table a:hover{text-decoration:underline}
.search-table .del{width:12px;height:12px;vertical-align:middle;opacity:.7}
.search-table .del:hover{opacity:1}
.search-foot{padding:8px;text-align:center;font-size:14px;color:var(--soft);background:var(--sub);border-top:1px solid var(--line)}
.search-foot font{color:var(--danger) !important;font-weight:600}
.no-res{padding:20px;text-align:center;color:var(--soft);font-style:italic}
</style>

<div class="search-wrap">
  <div class="search-head"><?= sprintf(ADM_LOOKUP_FOUND, ADM_LOOKUP_VILLAGES, count($result)) ?></div>

  <table class="search-table">
	<tr>
		<td><?php echo ADM_ID; ?></td>
		<td><?php echo ADM_VILLAGE_NAME; ?></td>
		<td><?php echo ADM_OWNER_2; ?></td>
		<td><?php echo ADM_POP_2; ?></td>
		<td style="width:30px"></td>
	</tr>
<?php if($result){
    foreach($result as $v){
        $owner = $database->getUserField($v['owner'],'username',0);
        $delLink = '<a href="?action=delVil&did='.$v['wref'].'" onclick="return del(\'did\','.$v['wref'].');"><img src="../img/admin/del.gif" class="del"></a>';
        echo '
	<tr>
		<td>'.$v['wref'].'</td>
		<td><a href="?p=village&did='.$v['wref'].'">'.$v['name'].'</a></td>
		<td><a href="?p=player&uid='.$v['owner'].'">'.$owner.'</a></td>
		<td>'.$v['pop'].'</td>
		<td>'.$delLink.'</td>
	</tr>';
    }
    echo '</table><div class="search-foot">'.sprintf(ADM_LOOKUP_VILLAGE_QUERY,e($_POST['s'] ?? '')).'</div>';
} else {
    echo '<tr><td colspan="5" class="no-res">'.ADM_LOOKUP_NO_MATCHES.'</td></tr></table>';
    echo '<div class="search-foot">'.sprintf(ADM_LOOKUP_VILLAGE_QUERY,e($_POST['s'] ?? '')).'</div>';
}
?>
</div>