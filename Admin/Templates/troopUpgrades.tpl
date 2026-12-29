<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : troopUpgrades.tpl                           		       ##
##  Type           : Admin Panel Frontend                                      ##
## --------------------------------------------------------------------------- ##
##  Developed by   : ronix (Original)                                          ##
##  Refactored by  : iopietro                                                  ##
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

$tribe = (int)$user['tribe'];
$img = $tribe==1 ? "" : $tribe-1;
?>
<style>
.upg-modern{font-family:inherit;background:var(--card);border:0} /* scos border dublu */
.upg-head{display:grid;grid-template-columns:1fr 1fr;background:var(--sub);border-bottom:1px solid var(--line)}
.upg-head div{padding:6px;text-align:center;font-size:14px;font-weight:600;color:var(--ink);text-transform:none;letter-spacing:normal}
.upg-icons{display:grid;grid-template-columns:repeat(16,1fr);gap:0;background:var(--card);padding:8px 4px}
.upg-icons img{width:16px;height:16px;margin:0 auto;display:block} /* ORIGINAL, nu 20px */
.upg-levels{display:grid;grid-template-columns:repeat(16,1fr);gap:0;padding:2px 0 6px;background:var(--card)}
.upg-levels div{text-align:center;font-size:14px;font-weight:600;padding:2px 0;color:var(--ink)}
.upg-levels div.zero{color:var(--ink);font-weight:500}
.upg-foot{display:flex;justify-content:space-between;padding:8px 2px 2px;background:var(--card);font-size:14px;border-top:1px solid var(--line)}
.upg-foot a{color:var(--accent);text-decoration:none;font-weight:500}
.upg-foot a:hover{text-decoration:underline}
</style>

<div class="upg-modern">
  <div class="upg-head"><div><?php echo ADM_ARMOURY; ?></div><div><?php echo ADM_BLACKSMITH; ?></div></div>
  <div class="upg-icons">
    <?php for($i=1;$i<9;$i++) echo '<img src="../img/un/u/'.$img.$i.'.gif">'; for($i=1;$i<9;$i++) echo '<img src="../img/un/u/'.$img.$i.'.gif">'; ?>
  </div>
  <div class="upg-levels">
    <?php
      for($i=1;$i<9;$i++){
        $val = $tribe==5 ? '?' : (int)$abtech['a'.$i];
        $cls = ($val==0 || $val=='?')?'zero':'';
        echo '<div class="'.$cls.'">'.$val.'</div>';
      }
      for($i=1;$i<9;$i++){
        $val = $tribe==5 ? '?' : (int)$abtech['b'.$i];
        $cls = ($val==0 || $val=='?')?'zero':'';
        echo '<div class="'.$cls.'">'.$val.'</div>';
      }
    ?>
  </div>
    <?php if($_SESSION['access']==ADMIN){ ?>
  <div class="upg-foot">
    <?php if($tribe==5){ echo '<span style="color:var(--soft)">Upgrades Troops</span>'; } else { echo '<a href="admin.php?p=addABTroops&did='.(int) $_GET['did'].'">Upgrades Troops</a>'; } ?>
    <a href="admin.php?p=techlog&did=<?=(int)($_GET['did'] ?? 0)?>" style="color:var(--soft)"><?php echo ADMIN_RESEARCH_LOG; ?></a>
  </div>
  <?php if(isset($_GET['ab'])) echo '<div style="text-align:right;padding:0 8px 6px;color:var(--danger);font-weight:600;font-size:14px">AB Tech updated</div>'; ?>
    <?php } ?>
</div>