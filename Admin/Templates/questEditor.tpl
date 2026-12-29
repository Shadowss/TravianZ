<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : questEditor.tpl                                           ##
##  Type           : Admin Panel Frontend for edit Quest                       ##
## --------------------------------------------------------------------------- ##
##  Developed by   : Shadow 		                                           ##
## --------------------------------------------------------------------------- ##
##  Contact        : cata7007@gmail.com                                        ##
##  Project        : TravianZ                                                  ##
##  GitHub         : https://github.com/Shadowss/TravianZ                      ##
## --------------------------------------------------------------------------- ##
##  License        : TravianZ Project                                          ##
##  Copyright      : TravianZ (c) 2010-2026. All rights reserved.              ##
## --------------------------------------------------------------------------- ##
#################################################################################

if (!isset($_SESSION['access']) || $_SESSION['access'] < ADMIN) {
    echo '<p style="color:var(--danger);padding:16px;">Access denied.</p>';
    return;
}

$variant = (isset($_GET['variant']) && $_GET['variant'] === QuestConfig::V_EXTENDED)
    ? QuestConfig::V_EXTENDED : QuestConfig::V_STANDARD;

$rows = QuestConfig::all($variant);
$native = QuestConfig::nativeQuests($variant);
$msg  = isset($_GET['msg']) ? (string)$_GET['msg'] : '';
?>
<style>
.qe-wrap{color:var(--ink);font-family:inherit;font-size:14px;padding:6px 4px 26px;}
.qe-wrap h2{font-size:18px;margin:0 0 4px;color:var(--ink);}
.qe-wrap h2 span{color:var(--warn);}
.qe-intro{color:var(--soft);font-size:13px;margin:0 0 14px;max-width:880px;line-height:1.5;}
.qe-msg{background:var(--accent-soft);border:1px solid var(--accent);color:var(--accent);border-radius:6px;padding:8px 12px;font-size:13px;margin-bottom:14px;}
.qe-warn{background:var(--warn-soft);border:1px solid var(--warn);color:var(--warn);border-radius:6px;padding:8px 12px;font-size:13px;margin-bottom:14px;}
.qe-tabs{display:flex;gap:8px;margin-bottom:14px;}
.qe-tabs a{background:var(--sub);color:var(--ink);border:1px solid var(--line);border-radius:6px;padding:8px 18px;text-decoration:none;font-size:14px;}
.qe-tabs a.active{background:var(--accent);color:#fff;border-color:var(--accent);font-weight:bold;}
.qe-scroll{overflow-x:auto;border-radius:8px;}
.qe-table{width:100%;border-collapse:collapse;background:var(--card);border:1px solid var(--line);border-radius:8px;}
.qe-table th{background:var(--sub);text-align:left;padding:7px 6px;font-size:13px;text-transform:none;letter-spacing:normal;color:var(--soft);border-bottom:1px solid var(--line);white-space:nowrap;}
.qe-table td{padding:4px 6px;border-bottom:1px solid var(--line);vertical-align:middle;}
.qe-table tr:hover td{background:var(--sub);}
.qe-table input[type=number]{background:var(--card);border:1px solid var(--line);border-radius:5px;color:var(--ink);padding:4px 5px;width:58px;font-variant-numeric:tabular-nums;}
.qe-qname{color:var(--ink);cursor:help;border-bottom:1px dotted var(--line);white-space:nowrap;}
.qe-qname:hover{color:var(--warn);}
.qe-qid{font-weight:bold;color:var(--warn);font-family:monospace;}
.qe-bar{display:flex;gap:10px;align-items:center;margin:14px 0;flex-wrap:wrap;}
.qe-save{background:var(--warn);color:#fff;font-weight:bold;border:0;border-radius:6px;padding:10px 22px;cursor:pointer;font-size:14px;}
.qe-reset{background:var(--danger);color:#fff;border:0;border-radius:6px;padding:9px 16px;cursor:pointer;font-size:14px;}
.qe-note{color:var(--soft);font-size:13px;}
</style>

<div class="qe-wrap">
    <h2><?php echo ADM_QUEST_2; ?> <span><?php echo ADM_EDITOR; ?></span></h2>
    <p class="qe-intro"><?php echo ADM_EDIT_THE_REWARD_EACH_QUEST_GRANTS_WOOD_CLAY; ?> <code><?php echo ADM_QTYP_37; ?></code> <?php echo ADM_GET; ?> <b><?php echo ADM_EXTENDED; ?></b> <?php echo ADM_EVERYONE_ELSE; ?> <b><?php echo ADM_STANDARD; ?></b>).
    </p>

    <?php if ($msg !== ''): ?><div class="qe-msg"><?php echo e($msg); ?></div><?php endif; ?>

    <div class="qe-warn"><?php echo ADM_REWARD_VALUES_ARE_LIVE_VIA; ?> <code>QuestConfig::grantReward()</code> <?php echo ADM_IN_THE_QUEST_TEMPLATES_QUESTS_MARKED; ?> <b><?php echo ADM_FIXED; ?></b> <?php echo ADM_KEEP_THEIR_ORIGINAL_HARDCODED_LOGIC_CONDITIO; ?></div>

    <div class="qe-tabs">
        <a href="admin.php?p=questEditor&variant=standard" class="<?php echo $variant===QuestConfig::V_STANDARD?'active':''; ?>"><?php echo ADM_STANDARD_QUEST_CORE25; ?></a>
        <a href="admin.php?p=questEditor&variant=extended" class="<?php echo $variant===QuestConfig::V_EXTENDED?'active':''; ?>"><?php echo ADM_EXTENDED_QUEST_CORE; ?></a>
    </div>

    <form method="post" action="../GameEngine/Admin/Mods/questSave.php">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="do" value="save">
        <input type="hidden" name="variant" value="<?php echo e($variant); ?>">

        <div class="qe-scroll">
        <table class="qe-table">
            <thead>
                <tr>
                    <th style="width:44px;"><?php echo ADM_QUEST_2; ?></th>
                    <th style="width:44px;"><?php echo ADM_ON; ?></th>
                    <th><?php echo ADM_WOOD; ?></th><th><?php echo ADM_CLAY; ?></th><th><?php echo ADM_IRON; ?></th><th><?php echo ADM_CROP; ?></th>
                    <th><?php echo ADMIN_GOLD; ?></th><th><?php echo ADM_PLUS_DAYS; ?></th><th><?php echo ADM_REQ_LEVEL; ?></th>
                    <th><?php echo ADM_QUEST_HOVER; ?></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $qid => $r): $isNative = in_array((int)$qid, $native, true); $dis = $isNative ? 'disabled' : ''; ?>
                <tr<?php echo $isNative ? ' style="opacity:.55;"' : ''; ?>>
                    <td class="qe-qid"><?php echo (int)$qid; ?><?php if ($isNative): ?><br><span style="font-size:13px;color:var(--warn);font-family:inherit;font-weight:normal;"><?php echo ADM_FIXED; ?></span><?php endif; ?></td>
                    <td><input type="checkbox" name="q[<?php echo (int)$qid; ?>][enabled]" value="1" <?php echo ((int)$r['enabled']===1)?'checked':''; ?> <?php echo $dis; ?>></td>
                    <td><input type="number" name="q[<?php echo (int)$qid; ?>][wood]" value="<?php echo (int)$r['wood']; ?>" <?php echo $dis; ?>></td>
                    <td><input type="number" name="q[<?php echo (int)$qid; ?>][clay]" value="<?php echo (int)$r['clay']; ?>" <?php echo $dis; ?>></td>
                    <td><input type="number" name="q[<?php echo (int)$qid; ?>][iron]" value="<?php echo (int)$r['iron']; ?>" <?php echo $dis; ?>></td>
                    <td><input type="number" name="q[<?php echo (int)$qid; ?>][crop]" value="<?php echo (int)$r['crop']; ?>" <?php echo $dis; ?>></td>
                    <td><input type="number" name="q[<?php echo (int)$qid; ?>][gold]" value="<?php echo (int)$r['gold']; ?>" <?php echo $dis; ?>></td>
                    <td><input type="number" step="0.25" name="q[<?php echo (int)$qid; ?>][plus_days]" value="<?php echo rtrim(rtrim(number_format((float)$r['plus_days'],2,'.',''),'0'),'.') ?: '0'; ?>" <?php echo $dis; ?>></td>
                    <td><input type="number" name="q[<?php echo (int)$qid; ?>][req_level]" value="<?php echo (int)$r['req_level']; ?>" <?php echo $dis; ?>></td>
                    <td>
                        <?php $qi = QuestConfig::questInfo($variant, (int)$qid); ?>
                        <span class="qe-qname" title="<?php echo e($qi['name'] . ' — ' . $qi['desc']); ?>"><?php echo e($qi['name']); ?></span>
                        <input type="hidden" name="q[<?php echo (int)$qid; ?>][note]" value="<?php echo e($r['note']); ?>">
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>

        <div class="qe-bar">
            <button type="submit" class="qe-save"><?php echo ADM_SAVE_ALL_CHANGES; ?></button>
            <span class="qe-note"><?php echo ADM_SAVES_EVERY_ROW_FOR_THE; ?><b><?php echo e($variant); ?></b><?php echo ADM_VARIANT; ?></span>
        </div>
    </form>

    <form method="post" action="../GameEngine/Admin/Mods/questSave.php" onsubmit="return confirm('Reset ALL <?php echo e($variant); ?> quests to shipped defaults? Your edits for this variant will be lost.');">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="do" value="reset">
        <input type="hidden" name="variant" value="<?php echo e($variant); ?>">
        <button type="submit" class="qe-reset"><?php echo ADM_RESET_THIS_VARIANT_TO_DEFAULTS; ?></button>
    </form>
</div>
