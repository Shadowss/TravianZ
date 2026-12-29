<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : deletion.tpl                                              ##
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
include_once("../GameEngine/Ranking.php");

if(isset($_GET['uid']) && (int)$_GET['uid'] > 0) {
    $uid = (int)$_GET['uid'];
    $target = $database->getUserArray($uid, 1);
    
    if(!$target) {
        include("404.tpl");
        exit;
    }

    $varray = $database->getProfileVillages($uid);
    $totalpop = 0;
    foreach($varray as $vil) { $totalpop += $vil['pop']; }
    
    $ranking->procRankArray();
    $rank = $ranking->getUserRank($uid);
    
    $villages = mysqli_fetch_array(mysqli_query($GLOBALS["link"], "SELECT COUNT(*) as Total FROM ".TB_PREFIX."vdata WHERE owner = $uid"), MYSQLI_ASSOC)['Total'];
?>
<style>
.del-wrap{max-width:650px;margin:0 auto;font-family:inherit;}
.del-head{background:var(--sub);color:var(--ink);border-radius:6px;padding:18px 20px;margin-bottom:14px;text-align:center;}
.del-head .icon{font-size:36px;margin-bottom:6px;}
.del-head h2{margin:0;font-size:20px;}
.del-head .warn{font-size:14px;opacity:.9;margin-top:4px;}

.card{background:var(--card);border:2px solid var(--danger);border-radius:6px;box-shadow:none;overflow:hidden;}
.card h3{margin:0;padding:10px 14px;background:var(--sub);border-bottom:1px solid var(--danger);font-size:14px;text-transform:none;color:var(--danger);}

.player-info{display:grid;grid-template-columns:1fr 1fr;gap:0;border-bottom:1px solid var(--danger);}
.info-item{padding:12px 14px;border-right:1px solid var(--danger);border-bottom:1px solid var(--danger);font-size:14px;}
.info-item:nth-child(2n){border-right:none;}
.info-item b{color:var(--soft);font-weight:normal;display:block;font-size:13px;text-transform:none;margin-bottom:2px;}
.info-item .val{font-weight:600;color:var(--ink);}
.info-item .val a{color:var(--danger);text-decoration:none;}
.info-item .val a:hover{text-decoration:underline;}

.danger-box{background:var(--sub);border:1px solid var(--danger);border-radius:5px;padding:12px;margin:14px;font-size:14px;color:var(--danger);display:flex;gap:10px;align-items:flex-start;}
.danger-box .icon{font-size:20px;flex-shrink:0;}

.confirm-area{padding:0 14px 16px;text-align:center;}
.confirm-area label{display:block;font-size:14px;font-weight:600;color:var(--ink);margin-bottom:6px;}
.confirm-area input[type=password]{width:240px;max-width:100%;padding:9px;border:2px solid var(--danger);border-radius:5px;font-size:14px;text-align:center;}
.confirm-area input[type=password]:focus{outline:none;border-color:var(--danger);box-shadow:0 0 0 3px var(--ring);}

.actions{display:flex;justify-content:space-between;align-items:center;padding:14px;background:var(--sub);border-top:1px solid var(--danger);}
.btn-cancel{background:var(--card);border:1px solid var(--line);color:var(--ink);padding:9px 18px;border-radius:5px;font-size:14px;font-weight:600;text-decoration:none;}
.btn-cancel:hover{background:var(--sub);}
.btn-delete{background:var(--danger);border:1px solid var(--danger);color:#fff;padding:9px 22px;border-radius:5px;font-size:14px;font-weight:700;cursor:pointer;box-shadow:none;}
.btn-delete:hover{filter:brightness(1.1);}
</style>

<div class="del-wrap">
    <div class="del-head">
        <div class="icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#warning"/></svg></div>
        <h2><?php echo ADM_DELETE_PLAYER_PERMANENTLY; ?></h2>
        <div class="warn"><?php echo ADM_THIS_ACTION_CANNOT_BE_UNDONE; ?></div>
    </div>

    <form action="../GameEngine/Admin/Mods/delUser.php" method="post" onsubmit="return confirm('ESTI SIGUR? Se va sterge tot: sate, trupe, rapoarte!')">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="uid" value="<?php echo $target['id']; ?>">
        <input type="hidden" name="admid" value="<?php echo $_SESSION['id']; ?>">

        <div class="card">
            <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#trash"/></svg> <?php echo ADM_PLAYER_TO_DELETE; ?></h3>
            
            <div class="player-info">
                <div class="info-item"><b><?php echo ADM_NAME; ?></b><div class="val"><a href="?p=player&uid=<?php echo $target['id']; ?>"><?php echo htmlspecialchars($target['username']); ?></a></div></div>
                <div class="info-item"><b><?php echo ADMIN_GOLD; ?></b><div class="val"><?php echo $target['gold']; ?> <img src="../img/x.gif" class="gold" style="vertical-align:-2px;"></div></div>
                <div class="info-item"><b><?php echo ADM_RANK; ?></b><div class="val">#<?php echo $rank; ?></div></div>
                <div class="info-item"><b><?php echo ADM_POPULATION; ?></b><div class="val"><?php echo number_format($totalpop); ?></div></div>
                <div class="info-item"><b><?php echo ADM_VILLAGES; ?></b><div class="val"><?php echo $villages; ?></div></div>
                <div class="info-item"><b><?php echo ADM_PLUS_ENDS; ?></b><div class="val"><?php echo $target['plus'] > time() ? date('d.m.Y H:i',$target['plus']) : '-'; ?></div></div>
                <div class="info-item" style="grid-column:1/-1;border-bottom:none;"><b><?php echo ADMIN_ALLIANCE; ?></b><div class="val"><?php echo $database->getAllianceName($target['alliance']) ?: '-'; ?></div></div>
            </div>

            <div class="danger-box">
                <div class="icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#siren"/></svg></div>
                <div><b><?php echo ADM_WARNING; ?></b> All villages (<?php echo $villages; ?>), troops, buildings, reports, messages and player statistics will be <u><?php echo ADM_PERMANENTLY; ?></u><?php echo ADM_DELETED_THERE_IS_NO_RECOVERY; ?></div>
            </div>

            <div class="confirm-area">
                <label for="pass"><?php echo ADM_CONFIRM_WITH_YOUR_ADMIN_PASSWORD; ?></label>
                <input type="password" name="pass" id="pass" placeholder="••••••••" required autocomplete="current-password">
            </div>

            <div class="actions">
                <a href="?p=player&uid=<?php echo $uid; ?>" class="btn-cancel"><?php echo ADM_CANCEL_2; ?></a>
                <button type="submit" class="btn-delete"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#trash"/></svg> <?php echo ADM_DELETE_PLAYER; ?></button>
            </div>
        </div>
    </form>
</div>
<?php
} else {
    include("404.tpl");
}
?>