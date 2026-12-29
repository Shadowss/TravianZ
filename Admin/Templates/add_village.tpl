<?php 
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : add_village.tpl                                           ##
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
<style>
.punish-box{
  width:100%;
  max-width:none;
  border-collapse:separate;
  border-spacing:0;
  background:var(--card);
  border:1px solid var(--line);
  border-radius:10px;
  overflow:hidden;
  box-shadow:none;
  font-family:inherit;
  margin-bottom:12px;
}
.punish-box th{
  background:var(--sub) !important;
  color:var(--ink);
  padding:8px 12px;
  font-weight:600;
  text-align:center;
  font-size:14px
}
.punish-box td{padding:8px 10px;border-bottom:1px solid var(--line);font-size:14px}
.punish-box tr:last-child td{border-bottom:0}
.punish-row{display:flex;align-items:center;justify-content:space-between;gap:8px}
.fm{padding:4px 8px;font-size:14px;border:1px solid var(--line);border-radius:6px;background:var(--card);width:100%}
.fm:disabled{background:var(--sub);color:var(--soft)}
.btn-add{
  padding:4px 14px;font-size:14px;font-weight:600;color:#fff;
  background:var(--accent);
  border:0;border-radius:6px;cursor:pointer;
  box-shadow:none;text-transform:none}
.btn-add:hover{filter:brightness(1.05)}
.btn-add:disabled{opacity:.6;cursor:not-allowed}
.addv-label{color:var(--soft);font-size:14px;text-align:center;display:block;margin-bottom:2px}
</style>

<form method="post" action="admin.php" style="margin:0">
<?php echo csrf_field(); ?>
<input name="action" type="hidden" value="addVillage">
<input name="uid" type="hidden" value="<?php echo $user['id'];?>">
<table class="punish-box">
  <thead>
    <tr><th><?php echo ADM_ADD_VILLAGE; ?></th></tr>
  </thead>
  <tbody>
    <tr>
      <td style="padding-bottom:4px;border-bottom:0">
        <span class="addv-label"><?php echo ADM_COORDINATES_X_Y; ?></span>
      </td>
    </tr>
    <tr>
      <td style="border-bottom:0;padding-top:0;padding-bottom:4px">
        <div class="punish-row">
          <label style="width:18px">X:</label>
          <input name="x" class="fm" type="text" <?php if($_SESSION['access'] != ADMIN){ echo 'disabled'; } ?>>
        </div>
      </td>
    </tr>
    <tr>
      <td style="border-bottom:0;padding-top:0">
        <div class="punish-row">
          <label style="width:18px">Y:</label>
          <input name="y" class="fm" type="text" <?php if($_SESSION['access'] != ADMIN){ echo 'disabled'; } ?>>
        </div>
      </td>
    </tr>
    <tr>
      <td style="padding-top:8px">
        <div class="punish-row" style="justify-content:center">
          <button type="submit" class="btn-add" <?php if($_SESSION['access'] != ADMIN){ echo 'disabled'; } ?>><?php echo ADM_ADD_VILLAGE_2; ?></button>
        </div>
      </td>
    </tr>
  </tbody>
</table>
</form>