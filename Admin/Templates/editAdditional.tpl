<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : editAdditional.tpl                                        ##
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
if (!isset($_SESSION)) { session_start(); }
if($_SESSION['access'] < ADMIN) die("Access Denied: You are not Admin!");
$id = (int)$_GET['uid'];
$dur = $user['protect'] - time();
$protect = 0;
if($dur > 43200) { $protect = intval($dur/86400) + 1; }

if(isset($id)) {
    $sitter1 = $user['sit1'] ? $database->getUserArray($user['sit1'], 1) : null;
    $sitter2 = $user['sit2'] ? $database->getUserArray($user['sit2'], 1) : null;
?>
<style>
.editAdd-wrap{max-width:950px;margin:0 auto;font-family:inherit;}
.editAdd-head{background:var(--card);border:1px solid var(--line);border-radius:5px;padding:12px 16px;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;}
.editAdd-head h2{margin:0;font-size:18px;color:var(--ink);}
.editAdd-head h2 a{color:var(--accent);text-decoration:none;}
.editAdd-head .uid{font-size:14px;color:var(--soft);}

.grid-2{display:grid;grid-template-columns:1fr;gap:12px;}
@media(max-width:800px){.grid-2{grid-template-columns:1fr;}}

.card{background:var(--card);border:1px solid var(--line);border-radius:4px;overflow:hidden;margin-bottom:12px;box-shadow:none;}
.card h3{margin:0;padding:8px 12px;background:var(--sub);border-bottom:1px solid var(--line);font-size:14px;text-transform:none;color:var(--ink);letter-spacing:normal;}
.card .body{padding:14px;}

.form-row{display:flex;align-items:center;margin-bottom:12px;gap:10px;}
.form-row label{width:160px;font-size:14px;color:var(--ink);font-weight:bold;}
.form-row .field{flex:1;}
.form-row input[type=text], .form-row input[type=number], .form-row select{
    width:100%;box-sizing:border-box;padding:6px 8px;border:1px solid var(--line);border-radius:3px;font-size:14px;
}
.form-row input:focus, select:focus{border-color:var(--accent);outline:none;box-shadow:none;}
.input-icon{display:flex;align-items:center;gap:6px;}
.input-icon img{vertical-align:middle;}

.badge{display:inline-block;padding:2px 6px;border-radius:3px;font-size:13px;color:#fff;margin-left:6px;}
.badge.banned{background:var(--danger);} .badge.user{background:var(--accent);} .badge.mh{background:var(--accent);} .badge.admin{background:var(--warn);}

.sitter-link{font-size:13px;margin-top:3px;display:block;}
.sitter-link a{color:var(--accent);text-decoration:none;}

.actions{display:flex;justify-content:space-between;margin-top:16px;padding-top:12px;border-top:1px solid var(--line);}
.btn{padding:8px 18px;border-radius:4px;font-size:14px;font-weight:bold;cursor:pointer;border:1px solid;text-decoration:none;display:inline-block;}
.btn-save{background:var(--accent);border-color:var(--accent);color:#fff;}
.btn-back{background:var(--sub);border-color:var(--line);color:var(--ink);}
.btn-save:hover{filter:brightness(1.05);}
</style>

<div class="editAdd-wrap">
    <div class="editAdd-head">
        <h2><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#gear"/></svg> <?php echo ADM_EDIT_ADDITIONAL; ?><a href="admin.php?p=player&uid=<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['username']); ?></a></h2>
        <div class="uid">UID: <?php echo $id; ?> | Gold: <?php echo $user['gold']; ?> <img src="../img/admin/gold.gif" style="vertical-align:-2px;"></div>
    </div>

    <form action="../GameEngine/Admin/Mods/additional.php" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="admid" value="<?php echo $_SESSION['id']; ?>">
        <input type="hidden" name="id" value="<?php echo $id; ?>" />

        <div class="grid-2">
            <!-- LEFT: ACCOUNT CONTROL -->
            <div class="card">
                <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#lock-key"/></svg> <?php echo ADM_ACCOUNT_CONTROL; ?></h3>
                <div class="body">
                    <div class="form-row">
                        <label><?php echo ADM_ACCESS_LEVEL; ?></label>
                        <div class="field">
                        <?php if($id != $_SESSION['id']) { ?>
                            <select name="access">
                                <option value="0" <?php if($user['access']==0)echo'selected'; ?>><?php echo ADM_0_BANNED; ?></option>
                                <option value="2" <?php if($user['access']==2)echo'selected'; ?>><?php echo ADM_2_NORMAL_USER; ?></option>
                                <option value="8" <?php if($user['access']==8)echo'selected'; ?>><?php echo ADM_8_MULTIHUNTER; ?></option>
                                <option value="9" <?php if($user['access']==9)echo'selected'; ?>><?php echo ADM_9_ADMIN; ?></option>
                            </select>
                        <?php } else {
                            $names=[0=>'Banned',2=>'Normal',8=>'Multihunter',9=>'Admin'];
                            $cls=[0=>'banned',2=>'user',8=>'mh',9=>'admin'];
                            echo '<input type="hidden" name="access" value="'.$user['access'].'">';
                            echo '<span class="badge '.$cls[$user['access']].'">'.$names[$user['access']].'</span> <span style="font-size:13px;color:var(--danger);">(you cannot change your own access)</span>';
                        } ?>
                        </div>
                    </div>
	
			<div class="form-row">
				<label><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#island"/></svg> <?php echo ADM_VACATION_MODE_2; ?></label>
				<div class="field">
						<select name="vac_mode">
							<option value="0" <?php if(!$user['vac_mode']) echo 'selected'; ?>><?php echo ADM_0_DISABLED; ?></option>
							<option value="1" <?php if($user['vac_mode']) echo 'selected'; ?>><?php echo ADM_1_ENABLED; ?></option>
						</select>
					</div>
			</div>
                    <div class="form-row">
                        <label><?php echo ADM_GOLD; ?></label>
                        <div class="field input-icon">
                            <input type="number" name="gold" value="<?php echo (int)$user['gold']; ?>">
                            <img src="../img/admin/gold.gif" alt="<?php echo ADM_GOLD_2; ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <label><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#shield"/></svg> <?php echo ADM_PROTECTION_2; ?></label>
                        <div class="field input-icon">
                            <input type="number" name="protect" value="<?php echo $protect; ?>" min="0" max="30">
                            <span style="font-size:14px;color:var(--soft);"><?php echo ADM_ZILE; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: SITTERS -->
            <div class="card">
                <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#users"/></svg> <?php echo ADM_SITTERS; ?></h3>
                <div class="body">
                    <div class="form-row">
                        <label><?php echo ADM_SITTER_1_UID; ?></label>
                        <div class="field">
                            <input type="number" name="sitter1" value="<?php echo (int)$user['sit1']; ?>">
                            <span class="sitter-link"><?php echo $sitter1 ? '→ <a href="admin.php?p=player&uid='.$sitter1['id'].'">'.htmlspecialchars($sitter1['username']).'</a>' : 'No Sitter'; ?></span>
                        </div>
                    </div>
                    <div class="form-row">
                        <label><?php echo ADM_SITTER_2_UID; ?></label>
                        <div class="field">
                            <input type="number" name="sitter2" value="<?php echo (int)$user['sit2']; ?>">
                            <span class="sitter-link"><?php echo $sitter2 ? '→ <a href="admin.php?p=player&uid='.$sitter2['id'].'">'.htmlspecialchars($sitter2['username']).'</a>' : 'No Sitter'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- STATISTICS -->
        <div class="card">
            <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#chart-bar"/></svg> <?php echo ADM_STATISTICS_POINTS; ?></h3>
            <div class="body">
                <div class="grid-2">
                    <div class="form-row"><label><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#columns"/></svg> <?php echo ADM_CULTURE_POINTS; ?></label><div class="field"><input type="number" name="cp" value="<?php echo round($user['cp']); ?>"></div></div>
                    <div class="form-row"><label><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#sword"/></svg> <?php echo ADM_ATTACK_POINTS_2; ?></label><div class="field"><input type="number" name="off" value="<?php echo (int)$user['ap']; ?>"></div></div>
                    <div class="form-row"><label><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#shield"/></svg> <?php echo ADM_DEFENCE_POINTS_2; ?></label><div class="field"><input type="number" name="def" value="<?php echo (int)$user['dp']; ?>"></div></div>
                    <div class="form-row"><label><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#diamond"/></svg> <?php echo ADM_RESOURCES_RAIDED; ?></label><div class="field"><input type="number" name="res" value="<?php echo (int)$user['RR']; ?>"></div></div>
                    <div class="form-row"><label><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#sword"/></svg> <?php echo ADM_TOTAL_ATTACK; ?></label><div class="field"><input type="number" name="ooff" value="<?php echo (int)$user['apall']; ?>"></div></div>
                    <div class="form-row"><label><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#shield"/></svg> <?php echo ADM_TOTAL_DEFENCE; ?></label><div class="field"><input type="number" name="odef" value="<?php echo (int)$user['dpall']; ?>"></div></div>
                </div>
            </div>
        </div>

        <div class="actions">
            <a href="admin.php?p=player&uid=<?php echo $id; ?>" class="btn btn-back"><?php echo ADM_BACK; ?></a>
            <button type="submit" name="save" class="btn btn-save"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#floppy-disk"/></svg> <?php echo ADM_SAVE_CHANGES_2; ?></button>
        </div>
    </form>
</div>
<?php
} else {
    include("404.tpl");
}
?>