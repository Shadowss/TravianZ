<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : server_info.tpl 		                                   ##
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

if($_SESSION['access'] < MULTIHUNTER) die("Access Denied!");

function formatNum($n) {
    $n = (int)$n;
    if ($n >= 1000000000) return round($n / 1000000000, 2).'B';
    if ($n >= 1000000) return round($n / 1000000, 2).'M';
    if ($n >= 1000) return round($n / 1000, 1).'K';
    return $n;
}
function q1($sql){ global $database; $r=$database->query($sql); return $r ? $r->fetch_assoc() : []; }

// ---- DATE ----
$users = (int)(q1("SELECT COUNT(*) c FROM ".TB_PREFIX."users WHERE tribe IN (1,2,3,6,7,8,9)")['c'] ?? 0);
// Jucatori online: se numara din users.timestamp, ca in home.tpl si in pagina
// Online Players - aceeasi fereastra de 5 minute, aceeasi sursa.
// Tabela separata "active" a fost eliminata: dubla exact aceasta informatie.
$active = (int)(q1("SELECT COUNT(*) c FROM ".TB_PREFIX."users WHERE timestamp > ".(time()-300)." AND id > 5")['c'] ?? 0);
$online = (int)(q1("SELECT COUNT(*) c FROM ".TB_PREFIX."users WHERE timestamp > ".(time()-300)." AND tribe>0")['c'] ?? 0);
$banned = (int)(q1("SELECT COUNT(*) c FROM ".TB_PREFIX."users WHERE access=0")['c'] ?? 0);
$villages = (int)(q1("SELECT COUNT(*) c FROM ".TB_PREFIX."vdata")['c'] ?? 0);
$pop = (int)(q1("SELECT SUM(pop) s FROM ".TB_PREFIX."vdata")['s'] ?? 0);

$tribes = [1=>0,2=>0,3=>0,6=>0,7=>0,8=>0,9=>0];
foreach([1,2,3,6,7,8,9] as $t){ $tribes[$t] = (int)(q1("SELECT COUNT(*) c FROM ".TB_PREFIX."users WHERE tribe=$t")['c'] ?? 0); }

$gold = (int)(q1("SELECT SUM(gold) s FROM ".TB_PREFIX."users")['s'] ?? 0);

// ---- TRUPE ----
$cells = ['SUM(hero) as hero'];
for($i=1;$i<=90;$i++) $cells[] = "SUM(u$i) AS u$i";
$uv = q1("SELECT ".implode(',',$cells)." FROM ".TB_PREFIX."units");
$ue = q1("SELECT ".implode(',',$cells)." FROM ".TB_PREFIX."enforcement");
?>
<style>
.sinfo-wrap{max-width:1100px;margin:20px auto;font-family:inherit;color:var(--ink)}
.sinfo-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:18px}
.scard{background:var(--card);border:1px solid var(--line);border-radius:8px;padding:14px;box-shadow:none;color:var(--ink)}
.scard h3{margin:0 0 8px;font-size:14px;color:var(--ink);border-bottom:1px solid var(--line);padding-bottom:6px}
.scard .row{display:flex;justify-content:space-between;padding:4px 0;font-size:14px;border-bottom:1px dotted var(--line);color:var(--ink)}
.scard .row:last-child{border:0}
.scard .val{font-weight:bold;color:var(--ink)}
.tribe-bar{height:8px;background:var(--sub);border-radius:4px;overflow:hidden;margin:4px 0}
.tribe-bar span{display:block;height:100%}
.romans{background:var(--danger)}.teutons{background:var(--accent)}.gauls{background:var(--accent)}.huns{background:var(--accent)}.egyptians{background:var(--warn)}.spartans{background:var(--danger)}.vikings{background:var(--accent)}
.troops-wrap{background:var(--card);border:1px solid var(--line);border-radius:8px;padding:14px;color:var(--ink)}
.troops-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:10px}
.tribe-box{border:1px solid var(--line);border-radius:6px;padding:8px;background:var(--card)}
.tribe-box h4{margin:0 0 6px;font-size:14px;text-align:center;color:var(--ink)}
.unit{display:flex;align-items:center;justify-content:space-between;padding:3px 0;font-size:13px;border-bottom:1px dotted var(--line);color:var(--ink)}
.unit img{width:16px;height:16px;margin-right:4px}
.unit .cnt{font-weight:bold;color:var(--ink)}
.unit svg{width:16px;height:16px;margin-right:4px;vertical-align:-3px}
@media(max-width:900px){.sinfo-grid{grid-template-columns:1fr}.troops-grid{grid-template-columns:repeat(2,1fr)}}
</style>

<div class="sinfo-wrap">

<div class="sinfo-grid">
  <div class="scard">
    <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#globe-hemisphere-west"/></svg> <?php echo ADM_WORLD_INFO; ?></h3>
    <div class="row"><span><?php echo ADM_REGISTERED_PLAYERS; ?></span><span class="val"><?php echo number_format($users); ?></span></div>
    <div class="row"><span><?php echo ADM_ACTIVE_PLAYERS; ?></span><span class="val"><?php echo $active; ?></span></div>
    <div class="row"><span><?php echo ADM_PLAYERS_ONLINE; ?></span><span class="val" style="color:var(--accent)"><?php echo $online; ?></span></div>
    <div class="row"><span><?php echo ADM_PLAYERS_BANNED; ?></span><span class="val" style="color:var(--danger)"><?php echo $banned; ?></span></div>
    <div class="row"><span><?php echo ADM_VILLAGES_SETTLED; ?></span><span class="val"><?php echo number_format($villages); ?></span></div>
    <div class="row"><span><?php echo ADM_TOTAL_POPULATION; ?></span><span class="val"><?php echo number_format($pop); ?></span></div>
  </div>

  <div class="scard">
    <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#users"/></svg> <?php echo ADM_PLAYER_DISTRIBUTION; ?></h3>
    <?php $names=[1=>TRIBE1,2=>TRIBE2,3=>TRIBE3,6=>TRIBE6,7=>TRIBE7,8=>TRIBE8,9=>TRIBE9]; $colors=[1=>'romans',2=>'teutons',3=>'gauls',6=>'huns',7=>'egyptians',8=>'spartans',9=>'vikings'];
    foreach($names as $id=>$name){
        $pct = $users ? round($tribes[$id]/$users*100,1) : 0;
        echo "<div class='row'><span>$name</span><span class='val'>{$tribes[$id]} ($pct%)</span></div>";
        echo "<div class='tribe-bar'><span class='$colors[$id]' style='width:$pct%'></span></div>";
    } ?>
  </div>

  <div class="scard">
    <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#coins"/></svg> <?php echo ADM_SERVER_ECONOMY; ?></h3>
    <div class="row"><span><img src="../<?php echo GP_LOCATE; ?>img/a/gold.gif"><?php echo ADM_TOTAL_GOLD; ?></span><span class="val"><?php echo number_format($gold); ?></span></div>
    <div class="row"><span><?php echo ADM_AVG_GOLD; ?></span><span class="val"><?php echo $users ? number_format($gold/$users,0) : 0; ?></span></div>
    <div class="row"><span><?php echo ADM_SERVER_STARTED; ?></span><span class="val"><?php echo defined('START_DATE') ? date('d.m.Y', strtotime(START_DATE)) : '-'; ?></span></div>
    <div class="row"><span><?php echo ADM_UPTIME; ?></span><span class="val"><?php echo defined('START_DATE') ? floor((time()-strtotime(START_DATE))/86400).' days' : '-'; ?></span></div>
  </div>
</div>

<div class="troops-wrap">
  <h3 style="margin:0 0 10px;font-size:14px"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#sword"/></svg> <?php echo ADM_TROOPS_ON_SERVER; ?></h3>
  <div class="troops-grid">
    <?php
    $tribesUnits = [
        'Romans' => range(1,10),
        'Teutons' => range(11,20),
        'Gauls' => range(21,30),
        'Nature' => range(31,40),
        'Natars' => range(41,50),
        'Huns' => range(51,60),
        'Egyptians' => range(61,70),
        'Spartans' => range(71,80),
        'Vikings' => range(81,90)
    ];
    foreach($tribesUnits as $tribe=>$ids){
        echo "<div class='tribe-box'><h4>$tribe</h4>";
        $has=false;
        foreach($ids as $u){
            $total = (int)($uv["u$u"] ?? 0) + (int)($ue["u$u"] ?? 0);
            if($total>0){ $has=true;
                echo "<div class='unit'><span><img src='../".GP_LOCATE."img/u/$u.gif'> u$u</span><span class='cnt' title='$total'>".formatNum($total)."</span></div>";
            }
        }
        if(!$has) echo "<div class='unit'><span style='color:#999'>No troops</span></div>";
        echo "</div>";
    }
	$heroTotal = (int)($uv['hero'] ?? 0) + (int)($ue['hero'] ?? 0);
	echo "<div class='tribe-box'><h4>Heroes</h4><div class='unit'><span><svg class='i' aria-hidden='true'><use href='../img/admin/icons.svg#star'/></svg> Hero</span><span class='cnt'>".formatNum($heroTotal)."</span></div></div>";
    ?>
  </div>
</div>

</div>