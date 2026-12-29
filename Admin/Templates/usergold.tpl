<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : usergold.tpl 		                                       ##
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
.usergold-wrap{max-width:600px;margin:30px auto;font-family:inherit}
.usergold-head{display:flex;align-items:center;gap:8px;margin-bottom:16px}
.usergold-head svg{width:26px;height:26px}
.usergold-head h2{margin:0;font-size:18px}
.usergold-card{background:var(--card);border:1px solid var(--line);border-radius:10px;padding:20px;box-shadow:none}
.usergold-card .top{display:flex;align-items:center;gap:12px;margin-bottom16px}
.usergold-card .icon{background:var(--accent);width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center}
.usergold-card .icon svg{width:24px;height:24px;fill:var(--ink)}
.usergold-card h3{margin:0;font-size:15px}
.usergold-card p{margin:2px 0 0;color:var(--soft);font-size:14px}
.usergold-form{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:14px}
.usergold-form .field{display:flex;flex-direction:column;gap:4px}
.usergold-form label{font-size:13px;color:var(--ink);font-weight:bold}
.usergold-form input{padding:9px 10px;border:1px solid var(--line);border-radius:6px;font-size:14px}
.usergold-form input:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px var(--ring)}
.usergold-form .full{grid-column:1/-1}
.usergold-form button{grid-column:1/-1;background:var(--accent);color:#fff;border:0;padding:10px;border-radius:6px;font-weight:bold;cursor:pointer;font-size:14px;display:flex;align-items:center;justify-content:center;gap:6px}
.usergold-form button:hover{background:var(--accent)}
.usergold-success{margin-top:16px;padding:10px;background:var(--sub);border:1px solid var(--accent);color:var(--accent);border-radius:6px;text-align:center;font-weight:bold}
</style>

<div class="usergold-wrap">
  <div class="usergold-head">
    <svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#coins"/></svg>
    <h2><?php echo ADM_USER_GOLD; ?></h2>
  </div>

  <div class="usergold-card">
    <div class="top">
      <div class="icon">
        <svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#coins"/></svg>
      </div>
      <div>
        <h3><?php echo ADM_GIVE_GOLD_TO_SPECIFIC_PLAYER; ?></h3>
        <p><?php echo ADM_ADD_GOLD_ONLY_FOR_SINGLE_ACCOUNT_AFTER_ID; ?></p>
      </div>
    </div>

    <form action="../GameEngine/Admin/Mods/gold_1.php" method="POST" class="usergold-form">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="admid" value="<?php echo $id; ?>">
      
      <div class="field">
        <label><?php echo ADM_USER_ID; ?></label>
        <input type="number" name="id" placeholder="ex: 123" required min="1">
      </div>
      
      <div class="field">
        <label><?php echo ADM_AMOUNT_GOLD; ?></label>
        <input type="number" name="gold" value="20" min="1" max="999999" required>
      </div>
      
      <button type="submit">
        <svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#plus"/></svg><?php echo ADM_GIVE_GOLD; ?></button>
    </form>
  </div>

  <?php if(isset($_GET['g'])){ ?>
    <div class="usergold-success"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#check-circle"/></svg> <?php echo ADM_GOLD_SUCCESSFULLY_ADDED_FOR_USER; ?></div>
  <?php } ?>
</div>