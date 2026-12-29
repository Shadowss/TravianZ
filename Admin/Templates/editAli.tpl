<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : editAli.tpl                                               ##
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

$aid = isset($_GET['aid']) ? (int)$_GET['aid'] : 0;
if($aid) {
    $alidata = $database->getAlliance($aid);
    $members = $database->getAllMember($aid);
    if(!$alidata){ echo "<div style='padding:30px'>Alliance not found</div>"; return; }
    
    // calculeaza max dupa ambasada ca fallback
    $embLevel = 0;
    $embQ = mysqli_query($GLOBALS["link"], "SELECT MAX(level) as lvl FROM ".TB_PREFIX."bdata b JOIN ".TB_PREFIX."vdata v ON v.wref=b.wid WHERE v.owner=".(int)$alidata['leader']." AND b.type=18");
    if($r = mysqli_fetch_assoc($embQ)) $embLevel = (int)$r['lvl'];
    $calcMax = max(3, $embLevel * 3);
?>
<style>
.editAli-wrap{max-width:900px;margin:0 auto;font-family:inherit;}
.editAli-head{background:var(--card);border:1px solid var(--line);border-radius:5px;padding:14px 16px;margin-bottom:12px;}
.editAli-head h2{margin:0;font-size:20px;color:var(--ink);}
.editAli-head h2 span{color:var(--accent);}
.card{background:var(--card);border:1px solid var(--line);border-radius:4px;margin-bottom:12px;overflow:hidden;}
.card h3{margin:0;padding:8px 12px;background:var(--sub);border-bottom:1px solid var(--line);font-size:14px;text-transform:none;color:var(--ink);}
.card .body{padding:14px;}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
@media(max-width:700px){.form-grid{grid-template-columns:1fr;}}
.form-row{margin-bottom:12px;}
.form-row label{display:block;font-size:14px;font-weight:bold;color:var(--ink);margin-bottom:4px;}
.form-row input[type=text], .form-row select, .form-row input[type=number]{
    width:100%;box-sizing:border-box;padding:7px 8px;border:1px solid var(--line);border-radius:3px;font-size:14px;
}
.form-row input:focus, select:focus, textarea:focus{border-color:var(--accent);outline:none;box-shadow:none;}
textarea{width:100%;box-sizing:border-box;min-height:120px;padding:8px;border:1px solid var(--line);border-radius:3px;font-family:inherit;font-size:14px;resize:vertical;}
.btn-save{background:var(--accent);border:1px solid var(--accent);color:#fff;padding:9px 26px;font-size:14px;font-weight:bold;border-radius:4px;cursor:pointer;}
.btn-save:hover{filter:brightness(1.05);}
.actions{text-align:center;margin-top:16px;}
.hint{font-size:13px;color:var(--soft);margin-top:3px;}
</style>

<div class="editAli-wrap">
    <div class="editAli-head">
        <h2><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#pencil-simple"/></svg> <?php echo ADM_EDIT_ALLIANCE_2; ?><span><?php echo htmlspecialchars($alidata['tag']); ?></span> - <?php echo htmlspecialchars($alidata['name']); ?></h2>
    </div>

    <form action="../GameEngine/Admin/Mods/editAli.php" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="aid" value="<?php echo $aid; ?>">
        <input type="hidden" name="admid" value="<?php echo $_SESSION['id']; ?>">

        <div class="card">
            <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#gear"/></svg> <?php echo ADM_BASIC_SETTINGS; ?></h3>
            <div class="body">
                <div class="form-grid">
                    <div class="form-row">
                        <label><?php echo ADM_ALLIANCE_TAG_MAX_8; ?></label>
                        <input type="text" name="tag" maxlength="8" value="<?php echo htmlspecialchars($alidata['tag']); ?>" required>
                    </div>
                    <div class="form-row">
                        <label><?php echo ADM_ALLIANCE_NAME; ?></label>
                        <input type="text" name="name" maxlength="25" value="<?php echo htmlspecialchars($alidata['name']); ?>" required>
                    </div>
                    <div class="form-row">
                        <label><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#crown"/></svg> <?php echo ADM_LEADER_FOUNDER; ?></label>
                        <select name="leader">
                            <?php foreach($members as $m){
                                $sel = $m['id']==$alidata['leader'] ? 'selected' : '';
                                echo '<option value="'.$m['id'].'" '.$sel.'>'.htmlspecialchars($m['username']).'</option>';
                            } ?>
                        </select>
                        <div class="hint"><?php echo ADM_SCHIMB_FONDATORUL_ALIAN_EI; ?></div>
                    </div>
                    <div class="form-row">
                        <label><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#users"/></svg> <?php echo ADM_MAX_MEMBERS; ?></label>
                        <input type="number" name="max" min="3" max="60" value="<?php echo (int)($alidata['max'] ? $alidata['max'] : $calcMax); ?>">
                        <div class="hint">Calculat automat: <?php echo $calcMax; ?> (Ambasada lvl <?php echo $embLevel; ?> × 3)</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#megaphone"/></svg> <?php echo ADM_ALLIANCE_NOTICE_APARE_SUS; ?></h3>
            <div class="body">
                <textarea name="notice" placeholder="<?php echo ADM_MESAJ_SCURT_PENTRU_MEMBRI; ?>"><?php echo htmlspecialchars($alidata['notice']); ?></textarea>
            </div>
        </div>

        <div class="card">
            <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#book-open"/></svg> <?php echo ADM_ALLIANCE_DESCRIPTION_PAGINA_PUBLIC; ?></h3>
            <div class="body">
                <textarea name="desc" style="min-height:200px;" placeholder="<?php echo ADM_DESCRIERE_LUNG_BBCODE_PERMIS; ?>"><?php echo htmlspecialchars($alidata['desc']); ?></textarea>
            </div>
        </div>

        <?php
        require_once __DIR__ . '/../../GameEngine/AllianceBonus.php';
        $bonusesEnabled = AllianceBonus::enabled();
        ?>
        <div class="card">
            <h3><?php echo ADM_ALLIANCE_BONUSES; ?></h3>
            <div class="body">
                <?php if ($bonusesEnabled): ?>
                <p class="hint">Select the bonuses to update. Changing a level cancels its current upgrade and preserves accumulated resources. Level 5 clears remaining resources.</p>
                <div class="form-grid">
                <?php foreach ((new AllianceBonus())->getState($aid) as $btype => $bonus):
                    $bonusType = AllianceBonus::types()[$btype];
                ?>
                    <div class="form-row">
                        <label for="bonus-level-<?php echo $btype; ?>"><?php echo htmlspecialchars(constant($bonusType['lang'])); ?></label>
                        <label><input type="checkbox" name="bonus_apply[<?php echo $btype; ?>]" value="1"> Update this bonus</label>
                        <input id="bonus-level-<?php echo $btype; ?>" type="number" name="bonus_levels[<?php echo $btype; ?>]" min="0" max="<?php echo AllianceBonus::MAX_LEVEL; ?>" step="1" value="<?php echo $bonus['level']; ?>">
                        <div class="hint">
                            <?php echo ALLYBONUS_LEVEL . ': ' . $bonus['level'] . ' (' . AllianceBonus::percentFor($btype, $bonus['level']) . '%)'; ?><br>
                            Resources in pool: <?php echo number_format($bonus['pool']); ?>
                            <?php if ($bonus['upgrade_end'] > 0): ?><br>
                                <?php echo ALLYBONUS_UNLOCKING . ' ' . ($bonus['level'] + 1) . ' — ' . date('d.m.Y H:i:s', $bonus['upgrade_end']); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
                <?php else: ?>
                    <p class="hint">Alliance bonuses are disabled or their database table is unavailable.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="actions">
            <button type="submit" class="btn-save"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#floppy-disk"/></svg> <?php echo ADM_SAVE_ALLIANCE; ?></button>
            <a href="admin.php?p=alliance&aid=<?php echo $aid; ?>" style="margin-left:12px;color:var(--ink);text-decoration:none;"><?php echo ADM_CANCEL_2; ?></a>
        </div>
    </form>
</div>
<?php
} // <- închide if($aid)
?>
