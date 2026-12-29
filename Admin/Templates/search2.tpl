<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : search2.tpl 		                                       ##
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
$array_tribe=array('-',TRIBE1,TRIBE2,TRIBE3,TRIBE4,TRIBE5,TRIBE6,TRIBE7,TRIBE8,TRIBE9);
$tribename = $array_tribe[$user['tribe']];

$searchresults = $admin->search_player($user['username']);
$numsimplayers = count($searchresults);
$id = $user['id'];
$varray = $database->getProfileVillages($id);
$totalpop = 0;
foreach($varray as $vil) $totalpop += $vil['pop'];
?>
<style>
#member.search-modern{width:100%;border-collapse:separate;border-spacing:0;background:var(--card);border:1px solid var(--line);border-radius:10px;overflow:hidden;box-shadow:none;margin-bottom:12px}
#member.search-modern th{background:var(--sub);color:var(--ink);padding:10px 12px;font-weight:600;text-align:left;font-size:14px}
#member.search-modern th font{color:var(--ink) !important;font-weight:500}

.s-info-wrap{display:flex;flex-direction:column;gap:10px;width:100%;margin:0 0 12px}
.s-card{width:100%;background:var(--card);border:1px solid var(--line);border-radius:10px;padding:12px 14px;box-shadow:none;box-sizing:border-box}
.s-card-title{font-size:13px;text-transform:none;color:var(--soft);letter-spacing:normal;margin-bottom:4px;font-weight:600}
.s-card-main{font-size:14px;font-weight:600;color:var(--ink)}
.s-card-main a{color:var(--accent);text-decoration:none}
.s-card-main a:hover{text-decoration:underline}
.s-card-sub{font-size:14px;color:var(--ink);margin-top:3px}
.s-card-sub b{color:var(--ink);font-weight:600}
</style>

<form action="" method="post">
	<?php echo csrf_field(); ?>
	<table id="member" class="search-modern">
		<thead>
			<tr>
				<th colspan="3"><?php echo ADMIN_SEARCH; ?><font>("<?php echo htmlspecialchars($user['username']); ?>" = <?php echo $numsimplayers; ?> Similar)</font></th>
			</tr>
		</thead>
	</table>

	<div class="s-info-wrap">
		<div class="s-card">
			<div class="s-card-title"><?php echo ADM_PLAYER_2; ?></div>
			<div class="s-card-main"><a href="?p=player&uid=<?php echo $user['id'];?>"><?php echo htmlspecialchars($user['username']);?></a> <span style="color:var(--soft);font-weight:500">(uid: <?php echo $user['id'];?>)</span></div>
			<div class="s-card-sub"><b><?php echo ADM_TRIBE_3; ?></b> <?php echo $tribename; ?> • <b><?php echo ADM_VILLAGES_3; ?></b> <?php echo count($varray);?> • <b><?php echo ADM_POP_3; ?></b> <?php echo number_format($totalpop,0,',','.'); ?></div>
		</div>

		<?php if(isset($_GET['did']) && isset($village)) { ?>
		<div class="s-card">
			<div class="s-card-title"><?php echo ADM_VILLAGE; ?></div>
			<div class="s-card-main"><a href="?p=village&did=<?php echo $village['wref'];?>"><?php echo htmlspecialchars($village['name']);?></a> <span style="color:var(--soft);font-weight:500">(did: <?php echo $village['wref'];?>)</span></div>
			<div class="s-card-sub"><b><?php echo ADM_COORDS_2; ?></b> (<?php echo $coor['x'];?>|<?php echo $coor['y'];?>) • <b><?php echo ADM_POP_3; ?></b> <?php echo $village['pop'];?></div>
		</div>
		<?php } ?>
	</div>
</form>