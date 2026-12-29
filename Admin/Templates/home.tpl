<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : home.tpl                                                  ##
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

// ---- STATS ----
$totalUsers = $database->query("SELECT COUNT(*) as c FROM ".TB_PREFIX."users WHERE id > 5")->fetch_assoc()['c'];
$active24h = $database->query("SELECT COUNT(*) as c FROM ".TB_PREFIX."users WHERE timestamp > ".(time()-86400)." AND id > 5")->fetch_assoc()['c'];
$onlineNow = $database->query("SELECT COUNT(*) as c FROM ".TB_PREFIX."users WHERE timestamp > ".(time()-300)." AND id > 5")->fetch_assoc()['c'];
$totalVillages = $database->query("SELECT COUNT(*) as c FROM ".TB_PREFIX."vdata")->fetch_assoc()['c'];
$totalGold = $database->query("SELECT SUM(gold) as s FROM ".TB_PREFIX."users")->fetch_assoc()['s'];
$activePlus = $database->query("SELECT COUNT(*) as c FROM ".TB_PREFIX."users WHERE plus > ".time())->fetch_assoc()['c'];
$activeBans = $database->query("SELECT COUNT(*) as c FROM ".TB_PREFIX."banlist WHERE active=1")->fetch_assoc()['c'];
$lastReg = $database->query("SELECT username, id FROM ".TB_PREFIX."users WHERE id>5 ORDER BY id DESC LIMIT 1")->fetch_assoc();

// ---- TIMELINE ----
$startTime = strtotime(START_DATE . ' ' . START_TIME);
$serverStart = $startTime ? date('d.m.Y H:i', $startTime) : '-';

$natarsVillages = $database->query("SELECT COUNT(*) as c FROM ".TB_PREFIX."vdata WHERE owner=3")->fetch_assoc()['c'];
$natarsStatus = $natarsVillages > 0 ? sprintf(ADM_UI_LAUNCHED,$natarsVillages) : ADM_UI_NOT_LAUNCHED;

$arteCount = 0; $arteDate = null;
if($database->dblink->query("SHOW TABLES LIKE '".TB_PREFIX."artefacts'")->num_rows){
    $a = $database->query("SELECT COUNT(*) as c, MIN(conquered) as d FROM ".TB_PREFIX."artefacts")->fetch_assoc();
    $arteCount = $a['c']; $arteDate = $a['d'];
}
$arteStatus = $arteCount > 0 ? sprintf(ADM_UI_LAUNCHED,$arteCount)." - ".date('d.m.Y',$arteDate) : ADM_UI_NOT_LAUNCHED;

$plans = 0; $plansDate = null;
if($database->dblink->query("SHOW TABLES LIKE '".TB_PREFIX."artefacts'")->num_rows){
    $p = $database->query("SELECT COUNT(*) as c, MIN(conquered) as d FROM ".TB_PREFIX."artefacts WHERE type=11")->fetch_assoc();
    $plans = $p['c']; $plansDate = $p['d'];
}
$plansStatus = $plans > 0 ? sprintf(ADM_UI_LAUNCHED,$plans)." - ".($plansDate ? date('d.m.Y',$plansDate) : '') : ADM_UI_NOT_LAUNCHED;

$role = $_SESSION['access'] == ADMIN ? ADM_UI_ROLE_ADMIN : ADM_UI_ROLE_MH;

// ---- AUTOMATION ----
// cron.php writes the time of every run; Village.php takes over after 90 seconds.
$cronTime = (int) @file_get_contents(__DIR__ . '/../../GameEngine/Prevention/cron_active.txt');
$cronAge  = $cronTime > 0 ? max(0, time() - $cronTime) : null;
$cronRuns = $cronAge !== null && $cronAge < 90;
?>
<div class="page-head">
  <div>
    <h1><?= ADM_NAV_OVERVIEW ?></h1>
    <p><?php echo htmlspecialchars(SERVER_NAME, ENT_QUOTES, 'UTF-8'); ?>, <?= ADM_UI_SERVER_TIME ?> <?php echo date('d.m.Y H:i'); ?></p>
  </div>
  <?php if ($_SESSION['access'] == ADMIN) { ?><a class="btn" href="admin.php?p=config"><?= admin_icon('gear') ?> <?= ADMIN_SERVER_SETTINGS ?></a><?php } ?>
</div>

<section class="box kpi">
  <div><b><?php echo number_format($totalUsers); ?></b><span><?php echo ADM_TOTAL_PLAYERS; ?>, <?php echo $active24h; ?> <?= ADM_UI_ACTIVE24 ?></span></div>
  <div><b><?php echo $onlineNow; ?></b><span><?php echo ADM_ONLINE_NOW; ?></span></div>
  <div><b><?php echo number_format($totalVillages); ?></b><span><?php echo ADM_VILLAGES; ?></span></div>
  <div><b><?php echo number_format((int) $totalGold); ?></b><span><?php echo ADM_GOLD_IN_GAME; ?>, <?php echo $activePlus; ?> <?= ADM_UI_PLUS_ACTIVE ?></span></div>
  <div><b><?php echo $activeBans; ?></b><span><?php echo ADM_ACTIVE_BANS; ?>. <a href="admin.php?p=ban"><?php echo ADM_MANAGE; ?></a></span></div>
</section>

<section class="box">
  <header><h2><?php echo ADM_SERVER_TIMELINE; ?></h2></header>
  <div class="pad steps">
    <div<?php echo $startTime && $startTime <= time() ? ' class="done"' : ''; ?>><b><?php echo rtrim(ADM_START_DATE, ':'); ?></b><span><?php echo $serverStart; ?></span></div>
    <div<?php echo $natarsVillages > 0 ? ' class="done"' : ''; ?>><b><?php echo rtrim(ADM_NATARS_C, ':'); ?></b><span><?php echo $natarsStatus; ?></span></div>
    <div<?php echo $arteCount > 0 ? ' class="done"' : ''; ?>><b><?php echo rtrim(ADM_ARTEFACTS_C, ':'); ?></b><span><?php echo $arteStatus; ?></span></div>
    <div<?php echo $plans > 0 ? ' class="done"' : ''; ?>><b><?php echo rtrim(ADM_WW_PLANS_C, ':'); ?></b><span><?php echo $plansStatus; ?></span></div>
  </div>
</section>

<div class="two">
  <section class="box">
    <header><h2><?php echo ADM_LAST_5_ACTIONS; ?></h2><?php if ($_SESSION['access'] == ADMIN) { ?><a href="admin.php?p=admin_log"><?php echo ADM_VIEW_FULL_LOG; ?></a><?php } ?></header>
    <div class="scroll"><table class="list"><tbody>
    <?php
    $logs = $database->query("SELECT * FROM ".TB_PREFIX."admin_log ORDER BY id DESC LIMIT 5");
    while($l = $logs->fetch_assoc()){
      $u = (string) $database->getUserField($l['user'],'username',0);
      echo '<tr><td class="n" style="width:1%">'.date('H:i',$l['time']).'</td><td><b>'.htmlspecialchars($u, ENT_QUOTES, 'UTF-8').'</b></td><td style="white-space:normal">'.htmlspecialchars(html_entity_decode(strip_tags($l['log']), ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8').'</td></tr>';
    }
    ?>
    </tbody></table></div>
  </section>

  <div>
    <section class="box">
      <header><h2><?php echo ADM_QUICK_ACTIONS; ?></h2></header>
      <div class="pad quick-links">
        <a class="btn" href="admin.php?p=search"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#magnifying-glass"/></svg> <?php echo ADM_QA_SEARCH; ?></a>
        <a class="btn" href="admin.php?p=ban"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#gavel"/></svg> <?php echo ADM_QA_BAN; ?></a>
        <?php if ($_SESSION['access'] == ADMIN) { ?>
        <a class="btn" href="admin.php?p=map"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#map-trifold"/></svg> <?php echo ADM_QA_MAP; ?></a>
        <a class="btn" href="admin.php?p=natars"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#castle-turret"/></svg> <?php echo ADM_QA_NATARS; ?></a>
        <a class="btn" href="admin.php?p=addUsers"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#user"/></svg> <?php echo ADM_QA_ADD_USER; ?></a>
        <?php } ?>
        <a class="btn" href="admin.php?p=server_info"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#gear"/></svg> <?php echo ADM_QA_SERVER_INFO; ?></a>
      </div>
    </section>
    <section class="box">
      <header><h2><?= ADM_NAV_SERVER ?></h2></header>
      <dl class="facts">
        <dt><?= ADM_NAV_AUTOMATION ?></dt><dd><span class="dot<?php echo $cronRuns ? '' : ' off'; ?>"></span><?php echo $cronRuns ? sprintf(ADM_NAV_SECONDS_AGO, $cronAge) : ADM_NAV_NOT_RUNNING; ?></dd>
        <dt><?php echo ADM_LAST_REGISTRATION; ?></dt><dd><?php if ($lastReg) { ?><a href="admin.php?p=player&uid=<?php echo (int) $lastReg['id']; ?>"><?php echo htmlspecialchars($lastReg['username']); ?></a><?php } else { echo '-'; } ?></dd>
        <dt>PHP</dt><dd><?php echo PHP_VERSION; ?></dd>
        <dt>MySQL</dt><dd><?php echo htmlspecialchars($database->dblink->server_info); ?></dd>
      </dl>
    </section>
  </div>
</div>
