<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : maintenance.tpl 		                                   ##
##  Type           : Admin Panel Frontend                                      ##
## --------------------------------------------------------------------------- ##
##  Developed by   : Shadow (Original)                                         ##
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

global $database;

$uid = 0;
if(isset($_SESSION['id'])) {
    $uid = (int)$_SESSION['id'];
} elseif(isset($GLOBALS['session']->uid)) {
    $uid = (int)$GLOBALS['session']->uid;
}

if(isset($_POST['startMaint'])) {
    $database->setMaintenance(1, $uid);
    $error = "Maintenance ON";
}
if(isset($_POST['removeMaint'])) {
    $database->setMaintenance(0, $uid);
    $error = "Maintenance OFF";
}
$maint = $database->getMaintenance();

$starterName = 'Unknow';
if($maint['started_by'] > 0){
    $u = $database->getUserArray($maint['started_by'], 1);
    $starterName = $u['username'] ?? 'UID '.$maint['started_by'];
}
?>
<style>
.maint-card{max-width:520px;margin:12px auto;background:var(--card);border:1px solid var(--line);border-radius:10px;overflow:hidden;font-family:inherit;color:var(--ink)}
.maint-head{background:var(--sub);color:var(--ink);padding:10px 14px;font-weight:600}
.maint-status{padding:14px;text-align:center;font-weight:600}
.maint-status.on{color:var(--danger);background:var(--sub)}
.maint-status.off{color:var(--accent);background:var(--sub)}
.maint-row{display:grid;grid-template-columns:1fr 120px;padding:12px 14px;border-top:1px solid var(--line);align-items:center;color:var(--ink);background:var(--card)}
.maint-btn{padding:8px;border:0;border-radius:6px;color:#fff;font-weight:500;cursor:pointer;width:100%}
.start{background:var(--accent)}.stop{background:var(--card);color:var(--danger);border:1px solid var(--danger)}
.maint-info{font-size:14px;color:var(--ink);padding:0 14px 10px;background:var(--card)}
.msg{padding:8px 12px;margin:8px auto;max-width:520px;background:var(--sub);border:1px solid var(--accent);color:var(--accent);border-radius:6px;font-weight:600}
</style>

<?php if(!empty($error)) echo '<div class="msg">'.$error.'</div>'; ?>

<form method="POST">
<?php echo csrf_field(); ?>
<div class="maint-card">
  <div class="maint-head"><?php echo ADMIN_SERVER_MAINTENANCE; ?></div>
  <div class="maint-status <?= $maint['active'] ? 'on' : 'off' ?>">
    <?= $maint['active'] ? 'ACTIVE since '.($maint['started_at'] ? date('H:i d.m.Y',$maint['started_at']) : '-') : 'INACTIVE – server open' ?>
  </div>
  <?php if($maint['active']){ ?>
    <div class="maint-info"><?php echo ADM_STARTED_BY; ?><b><?= htmlspecialchars($starterName) ?></b> (UID: <?= (int)$maint['started_by'] ?>)</div>
  <?php } ?>
  <div class="maint-row">
    <div><?php echo ADM_ENABLE_MAINTENANCE; ?></div>
    <button type="submit" name="startMaint" class="maint-btn start"><?php echo ADM_START; ?></button>
  </div>
  <div class="maint-row">
    <div><?php echo ADM_DISABLE_MAINTENANCE; ?></div>
    <button type="submit" name="removeMaint" class="maint-btn stop"><?php echo ADM_STOP; ?></button>
  </div>
</div>
</form>