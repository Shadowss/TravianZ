<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : gold.tpl 		                     	                   ##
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
.gold-wrap{max-width:600px;margin:30px auto;font-family:inherit}
.gold-head{display:flex;align-items:center;gap:8px;margin-bottom:16px}
.gold-head svg{width:26px;height:26px}
.gold-head h2{margin:0;font-size:18px}
.gold-card{background:var(--card);border:1px solid var(--line);border-radius:10px;padding:20px;box-shadow:none;text-align:center}
.gold-card .icon-big{width:48px;height:48px;margin:0 auto 10px;background:var(--warn);border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:none}
.gold-card .icon-big svg{width:28px;height:28px;fill:var(--ink)}
.gold-card h3{margin:8px 0 4px;font-size:16px;color:var(--ink)}
.gold-card p{margin:0 0 16px;color:var(--soft);font-size:14px}
.gold-form{display:flex;justify-content:center;align-items:center;gap:10px;margin-top:10px}
.gold-form input[type="number"]{width:100px;padding:10px;font-size:18px;text-align:center;border:2px solid var(--warn);border-radius:8px;font-weight:bold;color:var(--warn);background:var(--sub)}
.gold-form input[type="number"]:focus{outline:none;border-color:var(--warn);box-shadow:0 0 0 3px var(--ring)}
.gold-form button{background:var(--accent);color:#fff;border:0;padding:10px 18px;border-radius:8px;font-weight:bold;cursor:pointer;font-size:14px;display:flex;align-items:center;gap:6px}
.gold-form button:hover{background:var(--accent)}
.gold-success{margin-top:20px;padding:12px;background:var(--sub);border:1px solid var(--accent);color:var(--accent);border-radius:6px;font-weight:bold;text-align:center}
</style>

<div class="gold-wrap">
  <div class="gold-head">
    <svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#coins"/></svg>
    <h2><?php echo ADM_GOLD_MANAGEMENT; ?></h2>
  </div>

  <div class="gold-card">
    <div class="icon-big">
      <svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#coins"/></svg>
    </div>
    <h3><?php echo ADM_GIVE_EVERYONE_FREE_GOLD; ?></h3>
    <p><?php echo ADM_THIS_GOLD_WILL_BE_ADDED_TO_ALL_ACTIVE_PLAYER; ?></p>

    <form action="../GameEngine/Admin/Mods/gold.php" method="POST" class="gold-form">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="admid" value="<?php echo $id; ?>">
      <input type="number" name="gold" value="20" min="1" max="9999" required>
      <button type="submit">
        <svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#arrow-right"/></svg><?php echo ADM_GIVE_GOLD; ?></button>
    </form>
  </div>

  <?php if(isset($_GET['g'])){ ?>
    <div class="gold-success"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#check-circle"/></svg> <?php echo ADM_GOLD_HAS_BEEN_SUCCESSFULLY_ADDED_TO_ALL_PLAY; ?></div>
  <?php } ?>
</div>