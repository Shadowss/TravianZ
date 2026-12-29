<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : givePlus.tpl 		                                       ##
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
$id = $_SESSION['id'];
?>
<style>
.plus-wrap{max-width:600px;margin:30px auto;font-family:inherit}
.plus-head{display:flex;align-items:center;gap:8px;margin-bottom:16px}
.plus-head svg{width:26px;height:26px}
.plus-head h2{margin:0;font-size:18px}
.plus-card{background:var(--card);border:1px solid var(--line);border-radius:10px;padding:20px;box-shadow:none;text-align:center}
.plus-card .icon-big{width:48px;height:48px;margin:0 auto 10px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:none}
.plus-card .icon-big svg{width:28px;height:28px;fill:var(--ink)}
.plus-card h3{margin:8px 0 4px;font-size:16px;color:var(--ink)}
.plus-card p{margin:0 0 16px;color:var(--soft);font-size:14px}
.plus-form{display:flex;justify-content:center;align-items:center;gap:10px;margin-top:10px;flex-wrap:wrap}
.plus-form input[type="number"]{width:90px;padding:10px;font-size:18px;text-align:center;border:2px solid var(--accent);border-radius:8px;font-weight:bold;color:var(--accent);background:var(--sub)}
.plus-form input[type="number"]:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px var(--ring)}
.plus-form span{font-size:14px;color:var(--ink);font-weight:bold}
.plus-form button{background:var(--accent);color:#fff;border:0;padding:10px 18px;border-radius:8px;font-weight:bold;cursor:pointer;font-size:14px;display:flex;align-items:center;gap:6px}
.plus-form button:hover{background:var(--accent)}
.plus-success{margin-top:20px;padding:12px;background:var(--sub);border:1px solid var(--accent);color:var(--accent);border-radius:6px;font-weight:bold;text-align:center}
</style>

<div class="plus-wrap">
  <div class="plus-head">
    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2l4 4-4 4-4-4 4-4zm0 8l4 4-4-4 4-4zm-8 4l4 4-4 4-4-4 4-4zm16 0l4 4-4 4-4-4 4-4z" fill="#8e44ad"/></svg>
    <h2><?php echo ADM_PLUS_MANAGEMENT; ?></h2>
  </div>

  <div class="plus-card">
    <div class="icon-big">
      <svg viewBox="0 0 24 24"><path d="M12 4v16M4 12h16" stroke="white" stroke-width="3" stroke-linecap="round"/></svg>
    </div>
    <h3><?php echo ADM_GIVE_EVERYONE_FREE_PLUS; ?></h3>
    <p><?php echo ADM_ACTIVATE_TRAVIAN_PLUS_FOR_ALL_PLAYERS_ON_THE; ?></p>

    <form action="../GameEngine/Admin/Mods/givePlus.php" method="POST" class="plus-form">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="admid" value="<?php echo $id; ?>">
      <input type="number" name="plus" value="1" min="1" max="365" required>
      <span><?php echo ADM_DAYS; ?></span>
      <button type="submit">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M12 5l7 7-7 7" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg><?php echo ADM_GIVE_PLUS; ?></button>
    </form>
  </div>

  <?php if(isset($_GET['g'])){ ?>
    <div class="plus-success"><?php echo ADM_PLUS_HAS_BEEN_SUCCESSFULLY_ACTIVATED_FOR_ALL; ?></div>
  <?php } ?>
</div>