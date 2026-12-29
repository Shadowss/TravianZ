<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : maintenenceResetPlus.tpl 		                           ##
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
.resetplus-wrap{max-width:600px;margin:30px auto;font-family:inherit}
.resetplus-head{display:flex;align-items:center;gap:8px;margin-bottom:16px}
.resetplus-head svg{width:26px;height:26px}
.resetplus-head h2{margin:0;font-size:18px}
.resetplus-card{background:var(--card);border:1px solid var(--accent);border-radius:10px;padding:22px;box-shadow:none;text-align:center}
.resetplus-card .warn-icon{width:60px;height:60px;margin:0 auto 12px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:none}
.resetplus-card .warn-icon svg{width:32px;height:32px;fill:var(--ink)}
.resetplus-card h3{margin:8px 0 6px;font-size:17px;color:var(--accent)}
.resetplus-card p{margin:0 0 18px;color:var(--ink);font-size:14px;line-height:1.4}
.resetplus-card .danger-box{background:var(--sub);border:1px dashed var(--accent);padding:10px;border-radius:6px;font-size:14px;color:var(--accent);margin-bottom:16px}
.resetplus-form button{background:var(--accent);color:#fff;border:0;padding:12px 24px;border-radius:8px;font-weight:bold;cursor:pointer;font-size:14px;display:inline-flex;align-items:center;gap:8px;transition:.2s}
.resetplus-form button:hover{background:var(--accent);transform:translateY(-1px)}
.resetplus-success{margin-top:18px;padding:12px;background:var(--sub);border:1px solid var(--accent);color:var(--accent);border-radius:6px;font-weight:bold;text-align:center}
</style>

<div class="resetplus-wrap">
  <div class="resetplus-head">
    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2v10l4-4" stroke="#8e44ad" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="17" r="5" fill="#6c3483"/></svg>
    <h2><?php echo ADM_RESET_ALL_PLAYERS_PLUS; ?></h2>
  </div>

  <div class="resetplus-card">
    <div class="warn-icon">
      <svg viewBox="0 0 24 24"><path d="M12 4v16M4 12h16" stroke="white" stroke-width="3" stroke-linecap="round"/></svg>
    </div>
    <h3><?php echo ADM_RESET_ALL_PLAYERS_PLUS; ?></h3>
    <p><?php echo ADM_THIS_ACTION_WILL_DISABLE_TRAVIAN_PLUS_FOR_AL; ?></p>
    
    <div class="danger-box"><?php echo ADM_PLUS_IT_WILL_BE_SET_TO_0_DAYS_FOR_EVERYONE; ?></div>

    <form action="../GameEngine/Admin/Mods/mainteneceResetPlus.php" method="POST" class="resetplus-form" onsubmit="return confirm('Are you SURE you want to reset the Plus to ALL players?');">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="admid" value="<?php echo $_SESSION['id']; ?>">
      <button type="submit">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 6h18M8 6V4h8v2m-1 0v14a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2V6h10z" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg><?php echo ADM_RESET_PLUS_NOW; ?></button>
    </form>
  </div>

  <?php if(isset($_GET['g'])){ ?>
    <div class="resetplus-success"><?php echo ADM_PLUS_ALL_THE_PLAYERS_HAVE_BEEN_RESET; ?></div>
  <?php } ?>
</div>