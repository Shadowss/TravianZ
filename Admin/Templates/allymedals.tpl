<?php 

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : allymedal.tpl                                             ##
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

$varmedal = $database->getProfileMedalAlly($_GET['aid']); 

?>
<style>
.medal-card{background:var(--card);border:1px solid var(--line);border-radius:10px;overflow:hidden;font-family:inherit;margin-bottom:12px;}
.medal-head{background:var(--sub) !important;color:var(--ink) !important;padding:6px 10px !important;font-size:14px;}
.medal-table{width:100%;border-collapse:collapse;}
.medal-table th{background:var(--sub);padding:7px 6px;font-size:13px;color:var(--ink) !important;text-transform:none;font-weight:600;border-bottom:1px solid var(--line);text-align:center;}
.medal-table td{padding:8px 6px;font-size:14px;text-align:center;border-bottom:1px solid var(--line);vertical-align:middle;color:var(--ink) !important;}
.medal-table td a{color:var(--ink) !important;}
.medal-table tr:last-child td{border-bottom:0;}
.medal-table img{width:28px;height:36px;display:block;margin:0 auto;border-radius:3px;}
.medal-del{width:22px;height:22px;display:inline-flex;align-items:center;justify-content:center;background:var(--sub);border-radius:5px;color:var(--danger);border:0;cursor:pointer;}
.medal-del:hover{background:var(--danger-soft);}
.medal-del svg{width:12px;height:12px;stroke:currentColor;fill:none;stroke-width:2;}
.medal-empty{padding:20px;text-align:center;color:var(--ink) !important;font-size:14px;}
.medal-avg{background:var(--sub);font-weight:600;color:var(--ink) !important;}
.medal-avg td{color:var(--ink) !important;}
</style>

<div class="medal-card">
  <div class="medal-head">Alliance Medals (<?=sizeof($varmedal)?>)</div>
  <table class="medal-table">
    <thead>
      <tr>
        <th><?php echo ADM_CATEGORY; ?></th><th><?php echo ADM_RANK; ?></th><th><?php echo ADM_WEEK; ?></th><th><?php echo ADM_POINTS_2; ?></th><th><?php echo ADM_MEDAL; ?></th><th style="width:32px"></th>
      </tr>
    </thead>
    <tbody>
    <?php if(sizeof($varmedal)==0){ ?>
      <tr><td colspan="6" class="medal-empty"><?php echo ADM_THIS_ALLIANCE_HAS_NO_MEDALS_YET; ?></td></tr>
    <?php } else {
      $i=0;$averagerank=0;
      foreach($varmedal as $medal){
        switch($medal['categorie']){case "1":$t="Attackers";break;case "2":$t="Defenders";break;case "3":$t="Climbers";break;case "4":$t="Robbers";break;default:$t="Bonus";}
        $rank=$medal['plaats']; if($rank=='0') $rank='Bonus'; else {$i++; $averagerank+=$medal['plaats'];}
        $points=$medal['points']; if($points=='') $points='Bonus';
    ?>
      <tr>
        <td><?=$t?></td>
        <td><?=$rank?></td>
        <td><?=$medal['week']?></td>
        <td><?=$points?></td>
        <td><img src="../gpack/travian_default/img/t/<?=$medal['img']?>.jpg"></td>
        <td>
          <form action="../GameEngine/Admin/Mods/delallymedal.php" method="POST" style="margin:0">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="aid" value="<?=(int)($_GET['aid'] ?? 0)?>">
            <input type="hidden" name="admid" value="<?=$_SESSION['id']?>">
            <button type="submit" name="medalid" value="<?=$medal['id']?>" class="medal-del" title="<?php echo ADM_DELETE; ?>">
              <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
            </button>
          </form>
        </td>
      </tr>
    <?php }
      $average = $i>0 ? round($averagerank/$i,2) : 0;
    ?>
      <tr class="medal-avg">
        <td><?php echo ADM_AVERAGE_RANK; ?></td>
        <td><?=$average?></td>
        <td></td><td></td>
        <td><?php echo ADM_DELETE_ALL; ?></td>
        <td>
          <form action="../GameEngine/Admin/Mods/delallymedalbyaid.php" method="POST" style="margin:0">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="admid" value="<?=$_SESSION['id']?>">
            <input type="hidden" name="aid" value="<?=(int)($_GET['aid'] ?? 0)?>">
            <button type="submit" class="medal-del" title="<?php echo ADM_DELETE_ALL; ?>">
              <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
            </button>
          </form>
        </td>
      </tr>
    <?php } ?>
    </tbody>
  </table>
</div>