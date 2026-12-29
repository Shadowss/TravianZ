<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : result_players.tpl 		                               ##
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
<?php $result = $admin->search_player($_POST['s']); ?>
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
  <div class="search-head"><?= sprintf(ADM_LOOKUP_FOUND, ADM_LOOKUP_PLAYERS, count($result)) ?></div>

  <table class="search-table">
	<tr>
		<td><?php echo ADM_UID_2; ?></td>
		<td><?php echo ADM_PLAYER_3; ?></td>
		<td><?php echo ADM_VILLAGES_2; ?></td>
		<td><?php echo ADM_POP_2; ?></td>
	</tr>
<?php
if($result){
    $userIDs = array_column($result, 'id');
    $database->getProfileVillages($userIDs);

    foreach($result as $p){
        $varray = $database->getProfileVillages($p['id']);
        $totalpop = 0;
        foreach($varray as $vil){ $totalpop += $vil['pop']; }
        echo '
	<tr>
		<td>'.$p['id'].'</td>
		<td><a href="?p=player&uid='.$p['id'].'">'.$p['username'].'</a></td>
		<td>'.count($varray).'</td>
		<td>'.$totalpop.'</td>
	</tr>
';
    }
} else {
    echo '<tr><td colspan="4" class="no-res">'.ADM_LOOKUP_NO_MATCHES.'</td></tr>';
}
?>
  </table>
</div>