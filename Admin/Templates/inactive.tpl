<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : inactive.tpl 		                                       ##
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
global $database;

function inactiveRange($daysMin, $daysMax = null){
    global $database;
    $now = time();
    $from = $now - ($daysMin * 86400);
    $to = $daysMax ? $now - ($daysMax * 86400) : 0;
    if($daysMax === null){
        $q = "SELECT * FROM ".TB_PREFIX."users WHERE timestamp < $from AND id>5 AND tribe BETWEEN 1 AND 3 ORDER BY timestamp ASC LIMIT 200";
    } else {
        $q = "SELECT * FROM ".TB_PREFIX."users WHERE timestamp <= $from AND timestamp > $to AND id>5 AND tribe BETWEEN 1 AND 3 ORDER BY timestamp ASC LIMIT 200";
    }
    $res = $database->query($q);
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

$ranges = [
    sprintf(ADM_TAB_RANGE,'1–3') => inactiveRange(1,3),
    sprintf(ADM_TAB_RANGE,'3–7') => inactiveRange(3,7),
    sprintf(ADM_TAB_RANGE,'7+') => inactiveRange(7,null)
];

$tribeImg = [1=>'',2=>'1',3=>'2'];
$tribeName = [1=>TRIBE1,2=>TRIBE2,3=>TRIBE3];
?>
<style>
.inactive-wrap{max-width:1100px;margin:20px auto;font-family:inherit}
.inactive-head{display:flex;align-items:center;gap:8px;margin-bottom:12px}
.inactive-head h2{margin:0;font-size:18px}
.inactive-tabs{display:flex;gap:8px;margin-bottom:12px}
.inactive-tabs button{padding:8px 14px;border:1px solid var(--line);background:#f7f7;border-radius:6px 6px 0 0;cursor:pointer;font-size:14px}
.inactive-tabs button.active{background:var(--card);border-bottom:1px solid var(--line);font-weight:bold}
.inactive-panel{background:var(--card);border:1px solid var(--line);border-radius:0 6px 6px 6px;padding:12px;display:none}
.inactive-panel.active{display:block}
.inactive-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:10px;align-items:stretch}
.user-card{border:1px solid var(--line);border-radius:6px;padding:8px;background:var(--sub);display:flex;flex-direction:column;justify-content:space-between;height:100%;box-sizing:border-box}
.user-card .top{display:flex;justify-content:space-between;align-items:center}
.user-card .name{font-weight:bold;font-size:14px}
.user-card .name a{text-decoration:none;color:var(--ink)}
.user-card .meta{font-size:13px;color:var(--soft);display:flex;gap:10px;flex-wrap:wrap;margin:4px 0}
.user-card .stats{display:flex;justify-content:space-between;font-size:13px;margin-top:6px;padding-top:4px;border-top:1px dotted var(--line)}
.badge{font-size:13px;padding:2px 5px;border-radius:3px;background:var(--sub)}
.badge.gold{background:var(--warn-soft)}
</style>

<div class="inactive-wrap">
  <div class="inactive-head">
    <svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#user-minus"/></svg>
    <h2><?php echo ADM_INACTIVE_USERS; ?></h2>
  </div>
  
  <div class="inactive-tabs">
    <?php $i=0; foreach($ranges as $label=>$list){ $i++; ?>
      <button class="<?php echo $i==1?'active':''; ?>" onclick="showTab(<?php echo $i; ?>)"><?php echo $label; ?> (<?php echo count($list); ?>)</button>
    <?php } ?>
  </div>

  <?php $i=0; foreach($ranges as $label=>$users){ $i++; ?>
  <div class="inactive-panel <?php echo $i==1?'active':''; ?>" id="tab<?php echo $i; ?>">
    <?php if(empty($users)){ echo "<div style='color:#999;padding:20px;text-align:center'>".ADM_TAB_EMPTY_RANGE."</div>"; } else { ?>
    <div class="inactive-grid">
      <?php foreach($users as $u){
        $uid = $u['id'];
        $varray = $database->getProfileVillages($uid);
        $totalpop = 0; foreach($varray as $v) $totalpop += $v['pop'];
        $days = floor((time()-$u['timestamp'])/86400);
        $hours = floor(((time()-$u['timestamp'])%86400)/3600);
        $tribe = $u['tribe'];
      ?>
      <div class="user-card">
        <div>
          <div class="top">
            <div class="name"><a href="?p=player&uid=<?php echo $uid; ?>"><?php echo htmlspecialchars($u['username']); ?></a> <span style="color:#999">[<?php echo $u['access']; ?>]</span></div>
            <img src="../gpack/travian_default/img/u/<?php echo $tribeImg[$tribe]; ?>9.gif" title="<?php echo $tribeName[$tribe]; ?>" width="16">
          </div>
          <div class="meta">
            <span><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#clock"/></svg> <?= sprintf(ADM_TAB_AGO,$days,$hours) ?></span>
            <span><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#users"/></svg> <?php echo $totalpop; ?> pop</span>
            <span><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#house-line"/></svg> <?php echo count($varray); ?> vil</span>
          </div>
        </div>
        <div class="stats">
          <span class="badge gold"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#coins"/></svg> <?php echo $u['gold']; ?></span>
          <span><a href="?p=player&uid=<?php echo $uid; ?>&action=delete" onclick="return confirm('Delete?')" style="color:var(--danger);text-decoration:none"><?php echo ADM_DELETE_L; ?></a></span>
        </div>
      </div>
      <?php } ?>
    </div>
    <?php } ?>
  </div>
  <?php } ?>
</div>

<script>
function showTab(n){
  document.querySelectorAll('.inactive-tabs button').forEach((b,i)=>b.classList.toggle('active', i==n-1));
  document.querySelectorAll('.inactive-panel').forEach((p,i)=>p.classList.toggle('active', i==n-1));
}
</script>