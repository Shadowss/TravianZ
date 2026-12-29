<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : editProtection.tpl                                        ##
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
$id = (int)($_GET['uid'] ?? 0);
$uid = $id;
$user = $database->getUserArray($id,1);
if($id && $user){
    $now = time();
    $prot = (int)$user['protect'];
    $isActive = $prot > $now;
    $ends = $isActive ? date('d.m.Y H:i', $prot) : 'Expired';
    $left = $isActive ? ceil(($prot - $now)/86400) : 0;
?>
<style>
.prot-wrap{max-width:550px;margin:0 auto;font-family:inherit;}
.prot-head{background:var(--sub);color:var(--ink);border-radius:6px;padding:16px 20px;margin-bottom:14px;display:flex;align-items:center;gap:12px;}
.prot-head .icon{font-size:28px;background:var(--sub);width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;}
.prot-head h2{margin:0;font-size:18px;}
.prot-head h2 a{color:var(--ink);text-decoration:none;}
.prot-head .sub{font-size:14px;opacity:.85;margin-top:2px;}

.card{background:var(--card);border:1px solid var(--line);border-radius:6px;box-shadow:none;overflow:hidden;}
.card .body{padding:20px;}

.status-box{text-align:center;padding:16px;border-radius:6px;margin-bottom:18px;border:1px solid;}
.status-box.active{background:var(--sub);border-color:var(--accent);color:var(--accent);}
.status-box.expired{background:var(--sub);border-color:var(--danger);color:var(--danger);}
.status-box .label{font-size:14px;text-transform:none;font-weight:600;opacity:.8;}
.status-box .date{font-size:18px;font-weight:bold;margin:4px 0;}
.status-box .left{font-size:14px;}

.input-group{display:flex;align-items:center;justify-content:center;gap:10px;margin:18px 0;}
.input-group input{width:100px;padding:10px;border:2px solid var(--line);border-radius:5px;font-size:18px;font-weight:bold;text-align:center;}
.input-group input:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px var(--ring);}
.input-group span{font-size:14px;color:var(--ink);font-weight:600;}

.quick-btns{display:flex;justify-content:center;gap:8px;flex-wrap:wrap;margin-bottom:10px;}
.quick-btns button{background:var(--sub);border:1px solid var(--line);padding:5px 10px;border-radius:4px;font-size:14px;cursor:pointer;}
.quick-btns button:hover{background:var(--sub);}

.info{background:var(--sub);border:1px solid var(--accent);border-radius:5px;padding:10px;font-size:14px;color:var(--accent);text-align:center;}

.actions{display:flex;justify-content:space-between;align-items:center;margin-top:20px;padding-top:14px;border-top:1px solid var(--line);}
.btn-back{background:var(--sub);border:1px solid var(--line);color:var(--accent);padding:9px 18px;border-radius:5px;font-size:14px;font-weight:600;text-decoration:none;}
.btn-save{background:var(--accent);border:1px solid var(--accent);color:#fff;padding:9px 20px;border-radius:5px;font-size:14px;font-weight:600;cursor:pointer;}
</style>
<script>
function setDays(d){ document.getElementById('protect').value = d; }
</script>

<div class="prot-wrap">
    <div class="prot-head">
        <div class="icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#shield"/></svg></div>
        <div>
            <h2><?php echo ADM_PROTECTION; ?><a href="admin.php?p=player&uid=<?php echo $user['id'];?>"><?php echo htmlspecialchars($user['username']);?></a></h2>
            <div class="sub">UID: <?php echo $uid; ?></div>
        </div>
    </div>

    <form action="../GameEngine/Admin/Mods/editProtection.php" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="admid" value="<?php echo $_SESSION['id']; ?>">
        <input type="hidden" name="uid" value="<?php echo $uid; ?>">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <div class="card">
            <div class="body">
                <div class="status-box <?php echo $isActive ? 'active' : 'expired'; ?>">
                    <div class="label"><?php echo ADM_CURRENT_STATUS_2; ?></div>
                    <div class="date"><?php echo $isActive ? 'ACTIVE' : 'EXPIRED'; ?></div>
                    <div class="left">Ends: <?php echo $ends; ?><?php if($isActive) echo " ($left days left)"; ?></div>
                </div>

                <div class="input-group">
                    <input type="number" id="protect" name="protect" value="0" min="0" max="365">
                    <span><?php echo ADM_DAYS; ?></span>
                </div>

                <div class="quick-btns">
                    <button type="button" onclick="setDays(1)"><?php echo ADM_1_DAY_2; ?></button>
                    <button type="button" onclick="setDays(3)"><?php echo ADM_3_DAYS_2; ?></button>
                    <button type="button" onclick="setDays(7)"><?php echo ADM_7_DAYS_2; ?></button>
                    <button type="button" onclick="setDays(0)"><?php echo ADM_REMOVE; ?></button>
                </div>

                <div class="info"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#lightbulb"/></svg> <?php echo ADM_SET_TO_0_TO_REMOVE_PROTECTION_PROTECTION_IS; ?></div>
            </div>
        </div>

        <div class="actions">
            <a href="admin.php?p=player&uid=<?php echo $uid;?>" class="btn-back"><?php echo ADM_BACK; ?></a>
            <button type="submit" class="btn-save"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#floppy-disk"/></svg> <?php echo ADM_SAVE_PROTECTION; ?></button>
        </div>
    </form>
</div>
<?php
} else {
    include("404.tpl");
}
?>