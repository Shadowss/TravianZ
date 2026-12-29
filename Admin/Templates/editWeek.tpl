<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : editWeek.tpl                                              ##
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
.week-wrap{max-width:800px;margin:0 auto;font-family:inherit;}
.week-head{background:var(--sub);color:var(--ink);border-radius:6px;padding:16px 20px;margin-bottom:14px;display:flex;align-items:center;gap:12px;}
.week-head .icon{font-size:28px;background:var(--sub);width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;}
.week-head h2{margin:0;font-size:18px;}
.week-head h2 a{color:var(--ink);text-decoration:none;}
.week-head .sub{font-size:14px;opacity:.85;margin-top:2px;}

.card{background:var(--card);border:1px solid var(--line);border-radius:6px;box-shadow:none;overflow:hidden;}
.card .body{padding:20px;}
.info{background:var(--sub);border:1px solid var(--accent);border-radius:5px;padding:10px 12px;font-size:14px;color:var(--accent);margin-bottom:16px;}

.stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;}
@media(max-width:700px){.stats-grid{grid-template-columns:1fr;}}
.stat-box{border:1px solid var(--line);border-radius:8px;padding:16px;text-align:center;background:var(--sub);transition:.2s;}
.stat-box:hover{transform:translateY(-2px);box-shadow:none;}
.stat-box.off{border-top:3px solid var(--danger);background:var(--sub);}
.stat-box.def{border-top:3px solid var(--accent);background:var(--sub);}
.stat-box.raid{border-top:3px solid var(--warn);background:var(--sub);}
.stat-box .icon{font-size:28px;margin-bottom:6px;}
.stat-box .label{font-size:14px;font-weight:600;color:var(--ink);margin-bottom:3px;text-transform:none;}
.stat-box .current{font-size:13px;color:var(--soft);margin-bottom:8px;}
.stat-box input{width:120px;padding:8px;border:1px solid var(--line);border-radius:5px;font-size:16px;font-weight:bold;text-align:center;font-family:monospace;}
.stat-box input:focus{outline:none;}
.stat-box.off input:focus{border-color:var(--danger);box-shadow:0 0 0 3px var(--ring);}
.stat-box.def input:focus{border-color:var(--accent);box-shadow:0 0 0 3px var(--ring);}
.stat-box.raid input:focus{border-color:var(--warn);box-shadow:0 0 0 3px var(--ring);}

.actions{display:flex;justify-content:space-between;align-items:center;margin-top:20px;padding-top:14px;border-top:1px solid var(--line);}
.btn-back{background:var(--sub);border:1px solid var(--line);color:var(--accent);padding:9px 18px;border-radius:5px;font-size:14px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}
.btn-back:hover{background:var(--sub);}
.btn-save{background:var(--accent);border:1px solid var(--accent);color:#fff;padding:9px 20px;border-radius:5px;font-size:14px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;}
.btn-save:hover{filter:brightness(1.05);}
</style>

<div class="week-wrap">
    <div class="week-head">
        <div class="icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#calendar"/></svg></div>
        <div>
            <h2><?php echo ADM_WEEKLY_STATS; ?><a href="admin.php?p=player&uid=<?php echo $user['id'];?>"><?php echo htmlspecialchars($user['username']);?></a></h2>
            <div class="sub">UID: <?php echo $uid; ?> • Reset săptămânal</div>
        </div>
    </div>

    <form action="../GameEngine/Admin/Mods/editWeek.php" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="admid" value="<?php echo $_SESSION['id']; ?>">
        <input type="hidden" name="uid" value="<?php echo $uid; ?>">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <div class="card">
            <div class="body">
                <div class="info"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#chart-bar"/></svg> <?php echo ADM_ACESTEA_SUNT_PUNCTELE; ?><b><?php echo ADM_DIN_S_PT_M_NA_CURENT; ?></b><?php echo ADM_PENTRU_TOP_10_SE_RESETEAZ_AUTOMAT; ?></div>
                
                <div class="stats-grid">
                    <div class="stat-box off">
                        <div class="icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#sword"/></svg></div>
                        <div class="label"><?php echo ADM_ATTACK; ?></div>
                        <div class="current">Now: <?php echo number_format($user['ap']); ?></div>
                        <input type="number" name="off" value="<?php echo (int)$user['ap']; ?>" min="0">
                    </div>

                    <div class="stat-box def">
                        <div class="icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#shield"/></svg></div>
                        <div class="label"><?php echo ADM_DEFENCE_2; ?></div>
                        <div class="current">Now: <?php echo number_format($user['dp']); ?></div>
                        <input type="number" name="def" value="<?php echo (int)$user['dp']; ?>" min="0">
                    </div>

                    <div class="stat-box raid">
                        <div class="icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#coins"/></svg></div>
                        <div class="label"><?php echo ADM_RAID; ?></div>
                        <div class="current">Now: <?php echo number_format($user['RR']); ?></div>
                        <input type="number" name="res" value="<?php echo (int)$user['RR']; ?>" min="0">
                    </div>
                </div>
            </div>
        </div>

        <div class="actions">
            <a href="admin.php?p=player&uid=<?php echo $uid;?>" class="btn-back"><?php echo ADM_BACK; ?></a>
            <button type="submit" class="btn-save"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#floppy-disk"/></svg> <?php echo ADM_SAVE_WEEK; ?></button>
        </div>
    </form>
</div>
<?php
} else {
    include("404.tpl");
}
?>