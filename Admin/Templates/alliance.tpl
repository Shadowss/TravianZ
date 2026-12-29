<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : alliance.tpl                                              ##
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

if($_GET['aid']) {
    $aid = (int)$_GET['aid'];
    $alidata = $database->getAlliance($aid);
    $aliusers = $database->getAllMember($aid);
    
    if($alidata) {
        $aliusers = $aliusers ?: array();
        $memberIDs = array_column($aliusers, 'id');
        $data = $database->getVSumField($memberIDs,"pop");
        $totalpop = 0;
        if(count($data)) {
            foreach($data as $row) { $totalpop += $row['Total']; }
        }
        $founder = $database->getUserField($alidata['leader'],"username",0);

		// --- FIX 1: calculeaza max membri dupa Ambasada (lvl 20 = 60) ---
		$embassyLevel = 0;
		$leaderId = (int)$alidata['leader'];

		// 1. ia toate satele liderului din vdata
		$villages = [];
		$vq = mysqli_query($GLOBALS["link"], "SELECT wref FROM ".TB_PREFIX."vdata WHERE owner = $leaderId");
		while($v = mysqli_fetch_assoc($vq)) {
		$villages[] = (int)$v['wref'];
	}

		if(!empty($villages)) {
		$in = implode(',', $villages);
    
		// 2. cauta in fdata, in TOATE coloanele *t, unde tipul = 18
		// MODIFICARE: punem MAX in jurul GREATEST ca sa luam cel mai mare nivel din TOATE orasele
		$sql = "SELECT MAX(
        GREATEST(
            IF(f1t=18,IFNULL(f1,0),0), IF(f2t=18,IFNULL(f2,0),0), IF(f3t=18,IFNULL(f3,0),0), IF(f4t=18,IFNULL(f4,0),0), IF(f5t=18,IFNULL(f5,0),0),
            IF(f6t=18,IFNULL(f6,0),0), IF(f7t=18,IFNULL(f7,0),0), IF(f8t=18,IFNULL(f8,0),0), IF(f9t=18,IFNULL(f9,0),0), IF(f10t=18,IFNULL(f10,0),0),
            IF(f11t=18,IFNULL(f11,0),0), IF(f12t=18,IFNULL(f12,0),0), IF(f13t=18,IFNULL(f13,0),0), IF(f14t=18,IFNULL(f14,0),0), IF(f15t=18,IFNULL(f15,0),0),
            IF(f16t=18,IFNULL(f16,0),0), IF(f17t=18,IFNULL(f17,0),0), IF(f18t=18,IFNULL(f18,0),0), IF(f19t=18,IFNULL(f19,0),0), IF(f20t=18,IFNULL(f20,0),0),
            IF(f21t=18,IFNULL(f21,0),0), IF(f22t=18,IFNULL(f22,0),0), IF(f23t=18,IFNULL(f23,0),0), IF(f24t=18,IFNULL(f24,0),0), IF(f25t=18,IFNULL(f25,0),0),
            IF(f26t=18,IFNULL(f26,0),0), IF(f27t=18,IFNULL(f27,0),0), IF(f28t=18,IFNULL(f28,0),0), IF(f29t=18,IFNULL(f29,0),0), IF(f30t=18,IFNULL(f30,0),0),
            IF(f31t=18,IFNULL(f31,0),0), IF(f32t=18,IFNULL(f32,0),0), IF(f33t=18,IFNULL(f33,0),0), IF(f34t=18,IFNULL(f34,0),0), IF(f35t=18,IFNULL(f35,0),0),
            IF(f36t=18,IFNULL(f36,0),0), IF(f37t=18,IFNULL(f37,0),0), IF(f38t=18,IFNULL(f38,0),0), IF(f39t=18,IFNULL(f39,0),0), IF(f40t=18,IFNULL(f40,0),0),
            IF(f99t=18,IFNULL(f99,0),0)
        )
		) as emb_lvl
		FROM ".TB_PREFIX."fdata WHERE vref IN ($in)";

    $embQ = mysqli_query($GLOBALS["link"], $sql);
    if($er = mysqli_fetch_assoc($embQ)) {
        $embassyLevel = (int)$er['emb_lvl'];
    }
	}

		$maxMembers = $embassyLevel * 3;
		if($maxMembers < 3) $maxMembers = 3;

        // --- FIX 3: calculeaza rank real dupa puncte ---
        $allianceRank = 1;
        $rankSql = "SELECT a.id, COALESCE(SUM(v.pop),0) as pts FROM ".TB_PREFIX."alidata a LEFT JOIN ".TB_PREFIX."users u ON u.alliance=a.id LEFT JOIN ".TB_PREFIX."vdata v ON v.owner=u.id GROUP BY a.id ORDER BY pts DESC";
        $rankRes = mysqli_query($GLOBALS["link"], $rankSql);
        while($rr = mysqli_fetch_assoc($rankRes)){ if((int)$rr['id'] == $aid) break; $allianceRank++; }
?>
<style>
.ali-wrap{max-width:1200px;margin:0 auto;font-family:inherit;}
.ali-head{background:var(--card);border:1px solid var(--line);border-radius:5px;padding:14px 16px;margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;}
.ali-head h1{margin:0;font-size:22px;color:var(--ink);}
.ali-head h1 span.tag{background:var(--accent);color:#fff;padding:2px 8px;border-radius:3px;font-size:14px;margin-right:8px;}
.ali-head .stats{display:flex;gap:16px;font-size:14px;color:var(--ink);}
.ali-head .stats b{color:var(--ink);font-size:14px;}

.grid-2{display:grid;grid-template-columns:380px 1fr;gap:12px;}
@media(max-width:950px){.grid-2{grid-template-columns:1fr;}}

.card{background:var(--card);border:1px solid var(--line);border-radius:4px;overflow:hidden;box-shadow:none;margin-bottom:12px;}
.card h3{margin:0;padding:8px 12px;background:var(--sub);border-bottom:1px solid var(--line);font-size:14px;text-transform:none;color:var(--ink);letter-spacing:normal;}
.card .body{padding:12px;}

/* --- FIX 2: fundal alb, text negru lizibil --- */
.info-list{width:100%;font-size:14px;border-collapse:collapse;}
.info-list th{width:130px;text-align:left;color:var(--ink);font-weight:600;padding:8px;background:var(--sub);border-bottom:1px solid var(--line);vertical-align:top;}
.info-list td{padding:8px;color:var(--ink);background:var(--card);border-bottom:1px solid var(--line);}
.info-list td a{color:var(--accent);text-decoration:none;}
.info-list td a:hover{text-decoration:underline;}

.positions{display:flex;flex-direction:column;gap:8px;max-height:220px;overflow:auto;padding-right:4px;}
.pos-item{border:1px solid var(--line);border-radius:3px;padding:6px 8px;background:var(--sub);}
.pos-item .name{font-weight:bold;color:var(--ink);}
.pos-item .rank{font-size:13px;color:var(--accent);margin-left:4px;}
.pos-item .perms{font-size:13px;color:var(--soft);margin-top:3px;}

.desc-box{background:var(--card);border:1px solid var(--line);border-radius:3px;padding:10px;min-height:120px;font-size:14px;line-height:1.5;white-space:pre-wrap;}

.members-table,.mini-table{width:100%;border-collapse:collapse;font-size:14px;}
.members-table th,.mini-table th{background:var(--sub);padding:7px;border:1px solid var(--line);text-align:left;font-weight:bold;color:var(--ink);}
/* Culoarea era mostenita din tema intunecata a panoului - gri deschis pe
   fundalul alb al cardului, practic ilizibil. O fixam explicit. */
.members-table td,.mini-table td{padding:6px;border:1px solid var(--line);color:var(--ink);}
.mini-table td a{color:var(--accent);}
.mini-table tr:hover td{background:var(--sub);}
.members-table tr:hover{background:var(--sub);}
.members-table td.ra{width:30px;text-align:center;color:var(--soft);}
.members-table td.on{width:24px;text-align:center;}

.badge-cap{padding:2px 6px;border-radius:3px;font-weight:bold;color:#fff;}
.badge-cap.ok{background:var(--accent);}.badge-cap.full{background:var(--danger);}

.btn-row{display:flex;gap:8px;margin-top:10px;flex-wrap:wrap;}
.btn{padding:6px 12px;border-radius:3px;font-size:14px;text-decoration:none;border:1px solid var(--line);background:var(--sub);color:var(--ink);}
.btn:hover{background:var(--card);}
.btn.edit{border-color:var(--accent);background:var(--accent-soft);color:var(--accent);}
.btn.del{border-color:var(--danger);background:var(--sub);color:var(--danger);}

.diplo-type{font-size:13px;padding:2px 5px;border-radius:2px;color:var(--ink);}
.diplo-1{background:var(--accent);}.diplo-2{background:var(--accent);}.diplo-3{background:var(--danger);}
</style>

<div class="ali-wrap">
    <!-- HEADER -->
    <div class="ali-head">
        <h1><span class="tag"><?php echo htmlspecialchars($alidata['tag']); ?></span> <?php echo htmlspecialchars($alidata['name']); ?></h1>
        <div class="stats">
            <div><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#crown"/></svg> <?php echo ADM_FOUNDER; ?><b><a href="?p=player&uid=<?php echo $alidata['leader']; ?>"><?php echo htmlspecialchars($founder); ?></a></b></div>
            <div><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#users"/></svg> <?php echo ADM_MEMBERS; ?><b><?php echo count($aliusers); ?>/<?php echo $maxMembers; ?></b></div>
            <div><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#trophy"/></svg> <?php echo ADM_POINTS; ?><b><?php echo number_format($totalpop); ?></b></div>
        </div>
    </div>

<!-- ALLIANCE DETAILS -->
<div class="card">
    <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#clipboard-text"/></svg> <?php echo ADM_ALLIANCE_DETAILS; ?></h3>
    <div class="body">
        <table class="info-list">
            <tr><th><?php echo ADM_TAG; ?></th><td><?php echo htmlspecialchars($alidata['tag']); ?></td></tr>
            <tr><th><?php echo ADM_NAME; ?></th><td><?php echo htmlspecialchars($alidata['name']); ?></td></tr>
            <tr><th><?php echo ADM_RANK; ?></th><td><b>#<?php echo $allianceRank; ?></b></td></tr>
            <tr><th><?php echo ADM_POINTS_2; ?></th><td><?php echo number_format($totalpop); ?></td></tr>
            <tr><th><?php echo ADM_CAPACITY; ?></th><td>
                <?php $now=count($aliusers); $cls=$now>=$maxMembers?'full':'ok'; ?>
                <span class="badge-cap <?php echo $cls; ?>"><?php echo "$now/$maxMembers"; ?></span>
            </td></tr>
        </table>

        <div style="margin-top:12px;">
            <b style="font-size:14px;"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#shield"/></svg> <?php echo ADM_ALLIANCE_POSITIONS; ?></b>
            <div class="positions">
            <?php
            $sql = "SELECT * FROM ".TB_PREFIX."ali_permission WHERE alliance = $aid";
            $result = mysqli_query($GLOBALS["link"], $sql);
            while($row = mysqli_fetch_assoc($result)){
                $player = mysqli_fetch_assoc(mysqli_query($GLOBALS["link"], "SELECT username FROM ".TB_PREFIX."users WHERE id = ".(int)$row['uid']));
                $perms = [];
                if($row['opt1']) $perms[]="Assign"; if($row['opt2']) $perms[]="Kick";
                if($row['opt3']) $perms[]="Edit Desc"; if($row['opt4']) $perms[]="Invite";
                if($row['opt5']) $perms[]="Forum"; if($row['opt6']) $perms[]="Diplomacy";
                if($row['opt7']) $perms[]="MM";
                echo '<div class="pos-item"><span class="name"><a href="admin.php?p=player&uid='.$row['uid'].'">'.htmlspecialchars($player['username']).'</a></span> <span class="rank">'.htmlspecialchars($row['rank']).'</span><div class="perms">'.implode(' • ', $perms).'</div></div>';
            }
            ?>
            </div>
        </div>

        <div class="btn-row">
            <a class="btn edit" href="?p=editAli&aid=<?php echo $alidata['id'];?>"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#pencil-simple"/></svg> <?php echo ADM_EDIT_ALLIANCE; ?></a>
            <a class="btn del" href="?p=delAli&aid=<?php echo $alidata['id'];?>" onclick="return confirm('Delete alliance?')"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#trash"/></svg> <?php echo ADM_DELETE_2; ?></a>
        </div>
    </div>
</div>

<div class="card">
    <h3><?php echo ADM_ALLIANCE_BONUSES; ?></h3>
    <div class="body" style="overflow-x:auto;">
        <?php require_once __DIR__ . '/../../GameEngine/AllianceBonus.php'; ?>
        <?php if (AllianceBonus::enabled()): ?>
        <table class="mini-table">
            <thead><tr><th><?php echo ALLYBONUS_TAB; ?></th><th><?php echo ALLYBONUS_LEVEL; ?></th><th><?= ADM_BONUS ?></th><th><?= ADM_TAB_POOL ?></th><th><?php echo ADM_STATUS; ?></th></tr></thead>
            <tbody>
            <?php foreach ((new AllianceBonus())->getState($aid) as $btype => $bonus):
                $bonusType = AllianceBonus::types()[$btype];
            ?>
                <tr>
                    <td><?php echo htmlspecialchars(constant($bonusType['lang'])); ?></td>
                    <td><?php echo $bonus['level'] . '/' . AllianceBonus::MAX_LEVEL; ?></td>
                    <td><?php echo AllianceBonus::percentFor($btype, $bonus['level']); ?>%</td>
                    <td><?php echo number_format($bonus['pool']); ?></td>
                    <td><?php
                        if ($bonus['level'] >= AllianceBonus::MAX_LEVEL) {
                            echo ALLYBONUS_MAXED;
                        } elseif ($bonus['upgrade_end'] > 0) {
                            echo ALLYBONUS_UNLOCKING . ' ' . ($bonus['level'] + 1) . ' — ' . date('d.m.Y H:i:s', $bonus['upgrade_end']);
                        } else {
                            echo ALLYBONUS_NEXT . ': ' . number_format(AllianceBonus::costFor($bonus['level']));
                        }
                    ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <div class="btn-row"><a class="btn edit" href="?p=editAli&amp;aid=<?php echo $aid; ?>"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#pencil-simple"/></svg> <?php echo ADM_EDIT_ALLIANCE; ?></a></div>
        <?php else: ?>
            <p>Alliance bonuses are disabled or their database table is unavailable.</p>
        <?php endif; ?>
    </div>
</div>

<!-- ALLIANCE DESCRIPTION - ACUM SUB DETAILS -->
<div class="card">
    <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#book-open"/></svg> <?php echo ADM_ALLIANCE_DESCRIPTION; ?></h3>
    <div class="body"><div class="desc-box" style="min-height:120px;"><?php echo nl2br(htmlspecialchars($alidata['desc'])); ?></div></div>
</div>

<!-- ALLIANCE NOTICE - ACUM SUB DESCRIPTION -->
<div class="card">
    <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#megaphone"/></svg> <?php echo ADM_ALLIANCE_NOTICE; ?></h3>
    <div class="body"><div class="desc-box"><?php echo nl2br(htmlspecialchars($alidata['notice'])); ?></div></div>
</div>

    <!-- MEMBERS -->
    <div class="card">
        <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#users"/></svg> Members (<?php echo count($aliusers); ?>)</h3>
        <div class="body" style="padding:0;">
            <table class="members-table">
                <thead><tr><th>#</th><th><?php echo ADM_PLAYER_2; ?></th><th><?php echo ADM_POPULATION; ?></th><th><?php echo ADM_VILLAGES; ?></th><th></th></tr></thead>
                <tbody>
                <?php
                $rank=0;
                $database->getProfileVillages($memberIDs);
                foreach($aliusers as $user){
                    $rank++;
                    $TotalUserPop = $database->getVSumField($user['id'],"pop");
                    $TotalVillages = $database->getProfileVillages($user['id']);
                    echo "<tr>";
                    echo "<td class='ra'>$rank.</td>";
                    echo "<td><a href='admin.php?p=player&uid=".$user['id']."'>".htmlspecialchars($user['username'])."</a></td>";
                    echo "<td>".(int)$TotalUserPop."</td>";
                    echo "<td>".count($TotalVillages)."</td>";
                    echo "<td class='on'>";
                    if((time()-600) < $user['timestamp']) echo "<img class='online1' src='img/x.gif' title='Online now'>";
                    elseif((time()-86400) < $user['timestamp']) echo "<img class='online2' src='img/x.gif' title='<1 day'>";
                    elseif((time()-259200) < $user['timestamp']) echo "<img class='online3' src='img/x.gif' title='<3 days'>";
                    elseif((time()-604800) < $user['timestamp']) echo "<img class='online4' src='img/x.gif' title='<7 days'>";
                    else echo "<img class='online5' src='img/x.gif' title='Offline'>";
                    echo "</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

<!-- NEWS - FULL WIDTH -->
<div class="card">
    <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#newspaper"/></svg> <?php echo ADM_ALLIANCE_NEWS; ?></h3>
    <div class="body" style="padding:0;max-height:300px;overflow:auto;">
        <table class="mini-table">
            <thead><tr><th><?php echo ADM_EVENT; ?></th><th style="width:130px;"><?php echo ADM_TIME; ?></th></tr></thead>
            <tbody>
            <?php
            $sql = "SELECT * FROM ".TB_PREFIX."ali_log WHERE aid = $aid ORDER BY date DESC LIMIT 50";
            $result = mysqli_query($GLOBALS["link"], $sql);
            while($row = mysqli_fetch_assoc($result)){
                /**
                 * Noutatile se pastreaza in baza de date ca simboluri, nu ca text:
                 *     {{MSG_NEWS_JOINED|%3Ca%20href%3D...}}
                 * ca sa poata fi afisate in limba fiecarui cititor.
                 *
                 * BUG REPARAT: aici lipsea extinderea, deci se afisa simbolul brut.
                 * Iar rescrierea linkurilor se facea INAINTE de extindere, cand ele
                 * erau inca ascunse (codificate URL) in argumentele simbolului -
                 * deci nu prindea nimic.
                 *
                 * Ordinea corecta: intai extindem, apoi rescriem linkurile.
                 */
                $comment = html_entity_decode($row['comment']);

                if (function_exists('tz_expand_report')) {
                    $comment = tz_expand_report($comment);
                }

                $comment = preg_replace('/<a href="spieler\.php\?uid=(\d+)">([^<]+)<\/a>/i', '<a href="admin.php?p=player&uid=$1">$2</a>', $comment);
                $comment = strip_tags($comment, '<a>');
                echo '<tr><td>'.$comment.'</td><td>'.date('d.m.Y H:i', $row['date']).'</td></tr>';
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<!-- DIPLOMACY - FULL WIDTH -->
<div class="card">
    <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#handshake"/></svg> <?php echo ADM_DIPLOMACY; ?></h3>
    <div class="body" style="padding:0;">
        <table class="mini-table">
            <thead><tr><th><?php echo ADMIN_ALLIANCE; ?></th><th><?php echo ADM_TYPE; ?></th><th style="width:60px;"><?php echo ADM_STATUS; ?></th></tr></thead>
            <tbody>
            <?php
            $sql = "SELECT * FROM ".TB_PREFIX."diplomacy WHERE alli1 = $aid OR alli2 = $aid ORDER BY accepted DESC";
            $result = mysqli_query($GLOBALS["link"], $sql);
            while($row = mysqli_fetch_assoc($result)){
                $other = ($row['alli1']==$aid) ? $row['alli2'] : $row['alli1'];
                $ally = mysqli_fetch_assoc(mysqli_query($GLOBALS["link"], "SELECT tag FROM ".TB_PREFIX."alidata WHERE id = ".(int)$other));
                $type = $row['type']==1?'Confederation':($row['type']==2?'NAP':'War');
                $cls = 'diplo-'.$row['type'];
                $acc = $row['accepted'] ? '<img src="../../gpack/travian_default/img/a/acc.gif">' : '<img src="../../gpack/travian_default/img/a/del.gif">';
                echo '<tr><td><a href="admin.php?p=alliance&aid='.$other.'">'.htmlspecialchars($ally['tag']).'</a></td><span class="diplo-type '.$cls.'">'.$type.'</span></td><td>'.$acc.'</td></tr>';
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

    <?php include("allymedals.tpl"); ?>
</div>

<?php
    } else {
        echo "<div style='padding:30px;text-align:center;'>Alliance not found... <a href='javascript:history.go(-1)'>Back</a></div>";
    }
}
?>
