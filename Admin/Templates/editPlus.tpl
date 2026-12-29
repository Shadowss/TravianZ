<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : editPlus.tpl                                              ##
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

$id = (int)($_GET['uid']?? 0);
$uid = $id;
if($id){
?>
<style>
.plus-wrap{max-width:900px;margin:0 auto;font-family:inherit;}
.plus-head{background:var(--sub);color:var(--ink);border-radius:6px;padding:16px 20px;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;}
.plus-head h2{margin:0;font-size:20px;}
.plus-head h2 a{color:var(--ink);}
.card{background:var(--card);border:1px solid var(--line);border-radius:6px;margin-bottom:14px;box-shadow:none;color:var(--ink);}
.card *{color:var(--ink) !important;}
.card h3{margin:0;padding:10px 14px;background:var(--sub);border-bottom:1px solid var(--line);font-size:14px;text-transform:none;}
.card.body{padding:14px;}
.info-box{background:var(--sub);border:1px solid var(--warn);border-radius:4px;padding:10px;font-size:14px;color:var(--ink) !important;margin-bottom:12px;}
/* NOU: grid frumos pentru bonusuri active */
.active-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:10px;}
.active-item{background:var(--sub);border:1px solid var(--line);border-radius:6px;padding:10px;text-align:center;}
.active-item *{color:var(--ink) !important;}
.active-item.name{font-size:14px;font-weight:600;margin-bottom:4px;}
.active-item.time{font-size:14px;font-weight:bold;}
.active-item.icon{font-size:20px;margin-bottom:4px;}
.active-item.plus{border-color:var(--warn);background:var(--sub);}
.active-item.wood{border-color:var(--accent);background:var(--sub);}
.active-item.clay{border-color:var(--warn);background:var(--sub);}
.active-item.iron{border-color:var(--line);background:var(--sub);}
.active-item.crop{border-color:var(--warn);background:var(--sub);}
.active-item.none{opacity:.5;}
.bonus-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;}
.bonus-item{background:var(--sub);border:1px solid var(--line);border-radius:6px;padding:12px;text-align:center;transition:.2s;color:var(--ink);}
.bonus-item *{color:var(--ink) !important;}
.bonus-item.icon{font-size:26px;}
.bonus-item input{width:70px;text-align:center;padding:5px;margin-top:6px;border:1px solid var(--line);border-radius:4px;font-weight:bold;color:var(--ink) !important;}
.bonus-item input:focus{border-color:var(--warn);outline:none;box-shadow:0 0 0 3px var(--ring);}
/* BUTOANE CA LA HERO */
.actions{display:flex;justify-content:space-between;align-items:center;margin-top:18px;padding-top:14px;border-top:1px solid var(--line);}
.btn-back{background:var(--sub);border:1px solid var(--line);color:var(--accent) !important;padding:9px 18px;border-radius:5px;font-size:14px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}
.btn-back:hover{background:var(--sub);}
.btn-save{background:var(--accent);border:1px solid var(--accent);color:#fff !important;padding:9px 20px;border-radius:5px;font-size:14px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;box-shadow:none;}
.btn-save:hover{filter:brightness(1.05);}
</style>

<div class="plus-wrap">
    <div class="plus-head">
        <h2><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#star"/></svg> <?php echo ADM_PLUS_BONUSES; ?><a href="admin.php?p=player&uid=<?php echo $user['id'];?>"><?php echo htmlspecialchars($user['username']);?></a></h2>
        <div>UID: <?php echo $uid;?></div>
    </div>

    <form action="../GameEngine/Admin/Mods/editPlus.php" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="admid" value="<?php echo $_SESSION['id'];?>">
        <input type="hidden" name="uid" value="<?php echo $uid;?>">
        <input type="hidden" name="id" value="<?php echo $id;?>">

        <div class="info-box"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#info"/></svg> <?php echo ADM_THE_VALUES_ADD_UP_PUT_5_TO_ADD_5_DAYS_5_TO_R; ?></div>

        <div class="card">
            <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#chart-bar"/></svg> <?php echo ADM_CURRENT_ACTIVE_BONUSES; ?></h3>
            <div class="body">
                <div class="active-grid">
                <?php
                // Citim datele direct din DB ca să nu mai depindem de playerplusbonus.tpl urât
                $p = $database->getUserField($uid, 'plus', 0);
                $b = [
                    'plus' => ['Plus','<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#star"/></svg>',$p],
                    'b1' => ['Wood','<img src="../img/admin/r/1.gif" alt="">',$database->getUserField($uid,'b1',0)],
                    'b2' => ['Clay','<img src="../img/admin/r/2.gif" alt="">',$database->getUserField($uid,'b2',0)],
                    'b3' => ['Iron','<img src="../img/admin/r/3.gif" alt="">',$database->getUserField($uid,'b3',0)],
                    'b4' => ['Crop','<img src="../img/admin/r/4.gif" alt="">',$database->getUserField($uid,'b4',0)],
                ];
                foreach($b as $k=>$v){
                    $end = (int)$v[2];
                    $left = $end - time();
                    $cls = strtolower($v[0]);
                    if($left > 0){
                        $d = floor($left/86400); $h = floor(($left%86400)/3600); $m = floor(($left%3600)/60);
                        echo "<div class='active-item $cls'><div class='icon'>{$v[1]}</div><div class='name'>{$v[0]}</div><div class='time'>{$d}d {$h}h {$m}m</div></div>";
                    } else {
                        echo "<div class='active-item $cls none'><div class='icon'>{$v[1]}</div><div class='name'>{$v[0]}</div><div class='time'>—</div></div>";
                    }
                }
               ?>
                </div>
            </div>
        </div>

        <div class="card">
            <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#plus"/></svg> <?php echo ADM_ADD_REMOVE_DAYS; ?></h3>
            <div class="body">
                <div class="bonus-grid">
                    <?php $items=['plus'=>['<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#star"/></svg>','Travian Plus'],'wood'=>['<img src="../img/admin/r/1.gif" alt="">','+25% Wood'],'clay'=>['<img src="../img/admin/r/2.gif" alt="">','+25% Clay'],'iron'=>['<img src="../img/admin/r/3.gif" alt="">','+25% Iron'],'crop'=>['<img src="../img/admin/r/4.gif" alt="">','+25% Crop']];
                    foreach($items as $k=>$v){ echo "<div class='bonus-item'><div class='icon'>{$v[0]}</div><div>{$v[1]}</div><input type='number' name='$k' value='0'><div style='font-size:11px;color:#666'>days</div></div>"; }?>
                </div>
            </div>
        </div>

                <div class="actions">
            <a href="admin.php?p=player&uid=<?php echo $uid;?>" class="btn-back"><?php echo ADM_BACK; ?></a>
            <button type="submit" class="btn-save"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#floppy-disk"/></svg> <?php echo ADM_APPLY_BONUSES; ?></button>
        </div>
    </form>
</div>
<?php } else { include("404.tpl"); }?>