<?php
#################################################################################
## MaintenenceResetPlusBonus.tpl - REDESIGN 2025 ##
#################################################################################

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : maintenenceResetPlusBonus.tpl 		                       ##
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

if($_SESSION['access'] < ADMIN) die("Access Denied: You are not Admin!");
?>
<style>
.resetres-wrap{max-width:600px;margin:30px auto;font-family:inherit}
.resetres-head{display:flex;align-items:center;gap:8px;margin-bottom:16px}
.resetres-head svg{width:26px;height:26px}
.resetres-head h2{margin:0;font-size:18px}
.resetres-card{background:var(--card);border:1px solid var(--accent);border-radius:10px;padding:22px;box-shadow:none;text-align:center}
.resetres-card .warn-icon{width:60px;height:60px;margin:0 auto 12px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:none}
.resetres-card .warn-icon svg{width:32px;height:32px;fill:var(--ink)}
.resetres-card h3{margin:8px 0 6px;font-size:17px;color:var(--accent)}
.resetres-card p{margin:0 0 18px;color:var(--ink);font-size:14px;line-height:1.4}
.resetres-card .danger-box{background:var(--sub);border:1px dashed var(--accent);padding:10px;border-radius:6px;font-size:14px;color:var(--accent);margin-bottom:16px}
.res-icons{display:flex;justify-content:center;gap:12px;margin-bottom:12px}
.res-icons img{width:24px;height:24px;opacity:.8}
.resetres-form button{background:var(--accent);color:#fff;border:0;padding:12px 24px;border-radius:8px;font-weight:bold;cursor:pointer;font-size:14px;display:inline-flex;align-items:center;gap:8px;transition:.2s}
.resetres-form button:hover{background:var(--accent);transform:translateY(-1px)}
.resetres-success{margin-top:18px;padding:12px;background:var(--sub);border:1px solid var(--accent);color:var(--accent);border-radius:6px;font-weight:bold;text-align:center}
</style>

<div class="resetres-wrap">
  <div class="resetres-head">
    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 7h16v10H4z" fill="#27ae60"/><path d="M8 3v4M16 3v4" stroke="#16a085" stroke-width="2"/></svg>
    <h2><?php echo ADM_RESET_ALL_RESOURCE_BONUSES; ?></h2>
  </div>

  <div class="resetres-card">
    <div class="warn-icon">
      <svg viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
    </div>
    <h3><?php echo ADM_RESET_ALL_RESOURCE_BONUSES; ?></h3>
    <p><?php echo ADM_THIS_ACTION_WILL_DISABLE_THE_25_BONUS_FOR_AL; ?></p>
    
    <div class="res-icons">
      <img src="../img/admin/r/1.gif" title="<?php echo ADM_WOOD; ?>">
      <img src="../img/admin/r/2.gif" title="<?php echo ADM_CLAY; ?>">
      <img src="../img/admin/r/3.gif" title="<?php echo ADM_IRON; ?>">
      <img src="../img/admin/r/4.gif" title="<?php echo ADM_CROP; ?>">
    </div>

    <div class="danger-box"><?php echo ADM_ALL_RESOURCE_BONUSES_WILL_BE_SET_TO_0_DAYS; ?></div>

    <form action="../GameEngine/Admin/Mods/mainteneceResetPlusBonus.php" method="POST" class="resetres-form" onsubmit="return confirm('Are you SURE you want to reset resource bonuses?');">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="admid" value="<?php echo $_SESSION['id']; ?>">
      <button type="submit">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 6h18M8 6V4h8v2m-1 0v14a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2V6h10z" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg><?php echo ADM_RESET_RESOURCE_BONUS; ?></button>
    </form>
  </div>

  <?php if(isset($_GET['g'])){ ?>
    <div class="resetres-success"><?php echo ADM_RESOURCE_BONUSES_HAVE_BEEN_RESET_FOR_ALL_PLA; ?></div>
  <?php } ?>
</div>