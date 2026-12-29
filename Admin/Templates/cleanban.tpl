<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : cleanban.tpl                                              ##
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
.clean-card{max-width:480px;margin:12px auto;background:var(--card);border:1px solid var(--line);border-radius:10px;overflow:hidden;font-family:inherit}
.clean-head{background:var(--sub);color:var(--ink);padding:10px 14px;font-weight:600;font-size:14px}
.clean-body{display:flex;justify-content:space-between;align-items:center;padding:14px}
.clean-desc{font-size:14px;color:var(--ink)}
.clean-desc strong{color:var(--danger)}
.clean-btn{padding:8px 14px;background:var(--danger);color:#fff;border:0;border-radius:6px;font-size:14px;font-weight:500;cursor:pointer;display:flex;align-items:center;gap:6px}
.clean-btn:hover{background:var(--danger)}
.clean-btn svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2}
</style>

<form action="../GameEngine/Admin/Mods/mainteneceCleanBanData.php" method="POST" onsubmit="return confirm('TRUNCATE banlist? This cannot be undone!')">
<?php echo csrf_field(); ?>
<input type="hidden" name="admid" value="<?=$_SESSION['id']?>">
<div class="clean-card">
  <div class="clean-head"><?php echo ADM_CLEAR_BANLIST_DATA; ?></div>
  <div class="clean-body">
    <div class="clean-desc"><?php echo ADMIN_CLEAN_BANLIST_DATA; ?><strong><?php echo ADM_TRUNCATE; ?></strong></div>
    <button type="submit" class="clean-btn">
      <svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#trash"/></svg><?php echo ADM_CLEAN; ?></button>
  </div>
</div>
</form>