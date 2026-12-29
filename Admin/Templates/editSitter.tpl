<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : editSitter.tpl                                            ##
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
$id = (int)($_GET['uid'] ?? 0);
$uid = $id;
if($id){
    $sitter1 = $user['sit1'] ? $database->getUserArray($user['sit1'], 1) : null;
    $sitter2 = $user['sit2'] ? $database->getUserArray($user['sit2'], 1) : null;
?>
<style>
.sit-wrap{max-width:700px;margin:0 auto;font-family:inherit;}
.sit-head{background:var(--sub);color:var(--ink);border-radius:6px;padding:16px 20px;margin-bottom:14px;display:flex;align-items:center;gap:12px;}
.sit-head .icon{font-size:28px;background:var(--sub);width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;}
.sit-head h2{margin:0;font-size:18px;}
.sit-head h2 a{color:var(--ink);text-decoration:none;}
.sit-head .sub{font-size:14px;opacity:.85;margin-top:2px;}

.card{background:var(--card);border:1px solid var(--line);border-radius:6px;box-shadow:none;margin-bottom:14px;overflow:hidden;}
.card h3{margin:0;padding:10px 14px;background:var(--sub);border-bottom:1px solid var(--line);font-size:14px;text-transform:none;color:var(--ink);}
.card .body{padding:16px;}
.info{background:var(--sub);border:1px solid var(--accent);border-radius:5px;padding:10px 12px;font-size:14px;color:var(--accent);margin-bottom:14px;}

.sitter-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
@media(max-width:600px){.sitter-grid{grid-template-columns:1fr;}}
.sitter-box{border:1px solid var(--line);border-radius:6px;padding:14px;background:var(--sub);}
.sitter-box h4{margin:0 0 10px;font-size:14px;color:var(--ink);display:flex;align-items:center;gap:6px;}
.sitter-box input{width:100%;padding:8px;border:1px solid var(--line);border-radius:4px;font-size:14px;text-align:center;font-weight:bold;box-sizing:border-box;}
.sitter-box input:focus{border-color:var(--accent);outline:none;box-shadow:0 0 0 3px var(--ring);}
.sitter-current{margin-top:8px;font-size:14px;text-align:center;min-height:20px;}
.sitter-current a{color:var(--accent);text-decoration:none;font-weight:600;}
.sitter-current a:hover{text-decoration:underline;}
.sitter-current.none{color:var(--soft);font-style:italic;}
.btn-clear{background:var(--danger-soft);border:1px solid var(--danger);color:var(--danger);padding:4px 8px;border-radius:3px;font-size:13px;cursor:pointer;margin-top:6px;}
.btn-clear:hover{background:var(--danger-soft);}

.actions{display:flex;justify-content:space-between;align-items:center;margin-top:18px;padding-top:14px;border-top:1px solid var(--line);}
.btn-back{background:var(--sub);border:1px solid var(--line);color:var(--accent);padding:9px 18px;border-radius:5px;font-size:14px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}
.btn-back:hover{background:var(--sub);}
.btn-save{background:var(--accent);border:1px solid var(--accent);color:#fff;padding:9px 20px;border-radius:5px;font-size:14px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;}
.btn-save:hover{filter:brightness(1.05);}
</style>
<script>
function clearSitter(n){ document.getElementById('sit'+n).value = '0'; }
</script>

<div class="sit-wrap">
    <div class="sit-head">
        <div class="icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#users"/></svg></div>
        <div>
            <h2><?php echo ADM_EDIT_SITTERS; ?><a href="admin.php?p=player&uid=<?php echo $user['id'];?>"><?php echo htmlspecialchars($user['username']);?></a></h2>
            <div class="sub">UID: <?php echo $uid; ?></div>
        </div>
    </div>

    <form action="../GameEngine/Admin/Mods/editSitter.php" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="admid" value="<?php echo $_SESSION['id']; ?>">
        <input type="hidden" name="uid" value="<?php echo $uid; ?>">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <div class="card">
            <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#gear"/></svg> <?php echo ADM_SITTER_SETTINGS; ?></h3>
            <div class="body">
                <div class="info"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#lightbulb"/></svg> <?php echo ADM_USE_THE_PLAYER_S_UID_ENTER; ?><b>0</b><?php echo ADM_TO_DELETE_THE_SITTER_YOU_CAN_FIND_THE_UID_IN; ?></div>
                
                <div class="sitter-grid">
                    <div class="sitter-box">
                        <h4><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#user"/></svg> <?php echo ADM_SITTER_1; ?></h4>
                        <input type="number" id="sit1" name="sitter1" value="<?php echo (int)$user['sit1']; ?>" min="0">
                        <div class="sitter-current <?php echo $sitter1 ? '' : 'none'; ?>">
                            <?php if($sitter1){ echo '→ <a href="admin.php?p=player&uid='.$sitter1['id'].'">'.htmlspecialchars($sitter1['username']).'</a> (UID '.$sitter1['id'].')'; } else { echo 'No Sitter'; } ?>
                        </div>
                        <?php if($sitter1){ echo '<div style="text-align:center"><button type="button" class="btn-clear" onclick="clearSitter(1)"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#x"/></svg> Remove</button></div>'; } ?>
                    </div>

                    <div class="sitter-box">
                        <h4><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#user"/></svg> <?php echo ADM_SITTER_2; ?></h4>
                        <input type="number" id="sit2" name="sitter2" value="<?php echo (int)$user['sit2']; ?>" min="0">
                        <div class="sitter-current <?php echo $sitter2 ? '' : 'none'; ?>">
                            <?php if($sitter2){ echo '→ <a href="admin.php?p=player&uid='.$sitter2['id'].'">'.htmlspecialchars($sitter2['username']).'</a> (UID '.$sitter2['id'].')'; } else { echo 'No Sitter'; } ?>
                        </div>
                        <?php if($sitter2){ echo '<div style="text-align:center"><button type="button" class="btn-clear" onclick="clearSitter(2)"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#x"/></svg> Remove</button></div>'; } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="actions">
            <a href="admin.php?p=player&uid=<?php echo $uid;?>" class="btn-back"><?php echo ADM_BACK; ?></a>
            <button type="submit" class="btn-save"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#floppy-disk"/></svg> <?php echo ADM_SAVE_SITTERS; ?></button>
        </div>
    </form>
</div>
<?php
} else {
    include("404.tpl");
}
?>