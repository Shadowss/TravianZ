<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : editResources.tpl                                         ##
##  Type           : Admin Panel Frontend                                      ##
## --------------------------------------------------------------------------- ##
##  Developed by   : aggenkeech (Original)                                     ##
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

$id = (int)$_GET['did'];
if($id){
  $coor = $database->getCoor($village['wref']);
  include("search2.tpl"); ?>
<style>
.res-wrap{font-family:inherit;max-width:600px;margin:12px auto}
.res-card{background:var(--card);border:1px solid var(--line);border-radius:12px;overflow:hidden;box-shadow:none}
.res-head{background:var(--sub);color:var(--ink);padding:12px 16px;font-weight:600;font-size:14px}
.res-table{width:100%;border-collapse:collapse}
.res-table thead td{background:var(--sub);color:var(--soft);font-size:13px;text-transform:none;font-weight:600;padding:8px 12px;border-bottom:1px solid var(--line)}
.res-table tbody td{padding:10px 12px;border-bottom:1px solid var(--line);font-size:14px}
.res-table tbody tr:last-child td{border-bottom:0}
.res-name{display:flex;align-items:center;gap:8px;font-weight:500;color:var(--ink)}
.res-name img{width:18px;height:18px}
.res-input{width:100%;padding:7px 10px;border:1px solid var(--line);border-radius:6px;font-size:14px;box-sizing:border-box}
.res-input:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px var(--ring)}
.res-actions{display:flex;justify-content:space-between;align-items:center;padding:12px 16px;background:var(--sub);border-top:1px solid var(--line)}
.btn-back{color:var(--soft);text-decoration:none;font-size:14px}
.btn-back:hover{color:var(--ink)}
.btn-save{background:var(--accent);color:#fff;border:0;padding:8px 16px;border-radius:8px;font-weight:600;cursor:pointer;font-size:14px}
.btn-save:hover{background:var(--accent)}
</style>

<div class="res-wrap">
  <form action="../GameEngine/Admin/Mods/editResources.php" method="POST">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="admid" value="<?php echo $_SESSION['id']; ?>">
	<input type="hidden" name="did" id="did" value="<?php echo (int)($_GET['did'] ?? 0); ?>">
    
    <div class="res-card">
      <div class="res-head">Modify Resources — <?php echo htmlspecialchars($village['name']); ?> (<?php echo $coor['x']; ?>|<?php echo $coor['y']; ?>)</div>
      
      <table class="res-table">
        <thead>
          <tr>
            <td style="width:140px"><?php echo ADM_RESOURCE; ?></td>
            <td><?php echo ADM_AMOUNT; ?></td>
            <td style="width:160px"><?php echo ADM_MAXIMUM_CAPACITY; ?></td>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><div class="res-name"><img src="../img/admin/r/1.gif"><?php echo ADM_WOOD; ?></div></td>
            <td><input class="res-input" name="wood" value="<?php echo round($village['wood'],0); ?>"></td>
            <td rowspan="3"><input class="res-input" name="maxstore" value="<?php echo round($village['maxstore'],0); ?>"></td>
          </tr>
          <tr>
            <td><div class="res-name"><img src="../img/admin/r/2.gif"><?php echo ADM_CLAY; ?></div></td>
            <td><input class="res-input" name="clay" value="<?php echo round($village['clay'],0); ?>"></td>
          </tr>
          <tr>
            <td><div class="res-name"><img src="../img/admin/r/3.gif"><?php echo ADM_IRON; ?></div></td>
            <td><input class="res-input" name="iron" value="<?php echo round($village['iron'],0); ?>"></td>
          </tr>
          <tr>
            <td><div class="res-name"><img src="../img/admin/r/4.gif"><?php echo ADM_CROP; ?></div></td>
            <td><input class="res-input" name="crop" value="<?php echo round($village['crop'],0); ?>"></td>
            <td><input class="res-input" name="maxcrop" value="<?php echo round($village['maxcrop'],0); ?>"></td>
          </tr>
        </tbody>
      </table>
      
      <div class="res-actions">
        <a href="../Admin/admin.php?p=village&did=<?php echo (int)($_GET['did'] ?? 0);?>" class="btn-back"><?php echo ADM_BACK_TO_VILLAGE_2; ?></a>
        <button type="submit" class="btn-save"><?php echo ADM_SAVE_CHANGES; ?></button>
      </div>
    </div>
  </form>
</div>
<?php } else { include("404.tpl"); } ?>