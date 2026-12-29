<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : editOverall.tpl                                           ##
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
?>
<style>
.over-wrap{max-width:700px;margin:0 auto;font-family:inherit;}
.over-head{background:var(--sub);color:var(--ink);border-radius:6px;padding:16px 20px;margin-bottom:14px;display:flex;align-items:center;gap:12px;}
.over-head .icon{font-size:28px;background:var(--sub);width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;}
.over-head h2{margin:0;font-size:18px;}
.over-head h2 a{color:var(--ink);text-decoration:none;}
.over-head .sub{font-size:14px;opacity:.85;margin-top:2px;}

.card{background:var(--card);border:1px solid var(--line);border-radius:6px;box-shadow:none;overflow:hidden;}
.card .body{padding:20px;}
.info{background:var(--sub);border:1px solid var(--accent);border-radius:5px;padding:10px 12px;font-size:14px;color:var(--accent);margin-bottom:16px;}

.stats-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
@media(max-width:600px){.stats-grid{grid-template-columns:1fr;}}
.stat-box{border:1px solid var(--line);border-radius:8px;padding:18px;text-align:center;background:var(--sub);transition:.2s;}
.stat-box:hover{transform:translateY(-2px);box-shadow:none;}
.stat-box.off{border-top:3px solid var(--danger);background:var(--sub);}
.stat-box.def{border-top:3px solid var(--accent);background:var(--sub);}
.stat-box .icon{font-size:32px;margin-bottom:8px;}
.stat-box .label{font-size:14px;font-weight:600;color:var(--ink);margin-bottom:4px;text-transform:none;letter-spacing:normal;}
.stat-box .current{font-size:13px;color:var(--soft);margin-bottom:10px;}
.stat-box input{width:140px;padding:10px;border:1px solid var(--line);border-radius:5px;font-size:18px;font-weight:bold;text-align:center;font-family:monospace;}
.stat-box input:focus{outline:none;box-shadow:0 0 0 3px var(--ring);}
.stat-box.off input:focus{border-color:var(--danger);box-shadow:0 0 0 3px var(--ring);}
.stat-box.def input:focus{border-color:var(--accent);box-shadow:0 0 0 3px var(--ring);}

.actions{display:flex;justify-content:space-between;align-items:center;margin-top:20px;padding-top:14px;border-top:1px solid var(--line);}
.btn-back{background:var(--sub);border:1px solid var(--line);color:var(--accent);padding:9px 18px;border-radius:5px;font-size:14px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}
.btn-back:hover{background:var(--sub);}
.btn-save{background:var(--accent);border:1px solid var(--accent);color:#fff;padding:9px 20px;border-radius:5px;font-size:14px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;}
.btn-save:hover{filter:brightness(1.05);}
</style>

<div class="over-wrap">
    <div class="over-head">
        <div class="icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#sword"/></svg></div>
        <div>
            <h2><?php echo ADM_OVERALL_POINTS; ?><a href="admin.php?p=player&uid=<?php echo $user['id'];?>"><?php echo htmlspecialchars($user['username']);?></a></h2>
            <div class="sub">UID: <?php echo $uid; ?> • Rank: #<?php echo (int)$user['rank']; ?></div>
        </div>
    </div>

    <form action="../GameEngine/Admin/Mods/editOverall.php" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="admid" value="<?php echo $_SESSION['id']; ?>">
        <input type="hidden" name="uid" value="<?php echo $uid; ?>">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <div class="card">
            <div class="body">
                <div class="info"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#shield"/></svg> <?php echo ADM_ACESTEA_SUNT_PUNCTELE_2; ?><b><?php echo ADM_TOTALE; ?></b><?php echo ADM_DIN_STATISTICI_NU_CELE_S_PT_M_NALE_SE_ADUN_D; ?></div>
                
                <div class="stats-grid">
                    <div class="stat-box off">
                        <div class="icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#sword"/></svg></div>
                        <div class="label"><?php echo ADM_ATTACK_POINTS; ?></div>
                        <div class="current">Current: <?php echo number_format($user['apall']); ?></div>
                        <input type="number" name="off" value="<?php echo (int)$user['apall']; ?>" min="0" step="1">
                    </div>

                    <div class="stat-box def">
                        <div class="icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#shield"/></svg></div>
                        <div class="label"><?php echo ADM_DEFENCE_POINTS; ?></div>
                        <div class="current">Current: <?php echo number_format($user['dpall']); ?></div>
                        <input type="number" name="def" value="<?php echo (int)$user['dpall']; ?>" min="0" step="1">
                    </div>
                </div>
            </div>
        </div>

        <div class="actions">
            <a href="admin.php?p=player&uid=<?php echo $uid;?>" class="btn-back"><?php echo ADM_BACK; ?></a>
            <button type="submit" class="btn-save"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#floppy-disk"/></svg> <?php echo ADM_SAVE_POINTS; ?></button>
        </div>
    </form>
</div>
<?php
} else {
    include("404.tpl");
}
?>