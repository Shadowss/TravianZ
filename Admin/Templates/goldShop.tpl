<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : goldShop.tpl                                              ##
##  Type           : Admin Panel Frontend for redeem Gold Codes                ##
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

$codes   = GoldShop::listCodes();
$redeems = GoldShop::recentRedemptions(25);
$msg     = isset($_GET['msg']) ? (string)$_GET['msg'] : '';
?>
<style>
.gs-wrap{color:var(--ink);font-family:inherit;font-size:14px;padding:6px 4px 26px;}
.gs-wrap h2{font-size:18px;margin:0 0 4px;color:var(--ink);}
.gs-wrap h2 span{color:var(--warn);}
.gs-intro{color:var(--soft);font-size:13px;margin:0 0 14px;max-width:860px;line-height:1.5;}
.gs-msg{background:var(--accent-soft);border:1px solid var(--accent);color:var(--accent);border-radius:6px;padding:8px 12px;font-size:13px;margin-bottom:14px;}
.gs-card{background:var(--card);border:1px solid var(--line);border-radius:8px;padding:14px 16px;margin-bottom:18px;}
.gs-card h3{margin:0 0 10px;font-size:14px;color:var(--ink);}
.gs-add{display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;}
.gs-add label{display:block;font-size:13px;text-transform:none;letter-spacing:normal;color:var(--soft);margin-bottom:4px;}
.gs-add input[type=text],.gs-add input[type=number]{background:var(--card);border:1px solid var(--line);border-radius:6px;color:var(--ink);padding:7px 9px;}
.gs-add input.code{width:150px;text-transform:none;}
.gs-add input.num{width:90px;}
.gs-add input.note{width:170px;}
.gs-add .chk{display:flex;align-items:center;gap:6px;color:var(--ink);font-size:13px;padding-bottom:7px;}
.gs-add button{background:var(--accent);color:#fff;font-weight:bold;border:0;border-radius:6px;padding:9px 18px;cursor:pointer;}
.gs-hint{color:var(--soft);font-size:13px;margin-top:8px;}
.gs-table{width:100%;border-collapse:collapse;background:var(--card);border:1px solid var(--line);border-radius:8px;}
.gs-table th{background:var(--sub);text-align:left;padding:7px 7px;font-size:13px;text-transform:none;letter-spacing:normal;color:var(--soft);border-bottom:1px solid var(--line);white-space:nowrap;}
.gs-table td{padding:6px 7px;border-bottom:1px solid var(--line);vertical-align:middle;font-size:13px;}
.gs-table tr:hover td{background:var(--sub);}
.gs-table td.note-col{max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
.gs-scroll{overflow-x:auto;}
.gs-code{font-family:monospace;font-weight:bold;color:var(--warn);}
.badge{display:inline-block;padding:2px 8px;border-radius:10px;font-size:13px;font-weight:bold;text-transform:none;letter-spacing:normal;}
.st-active{background:var(--accent);color:#fff;}
.st-disabled{background:var(--sub);color:var(--ink);}
.st-expired{background:var(--danger);color:#fff;}
.st-usedup{background:var(--warn-soft);color:var(--warn);}
.gs-actions{display:flex;gap:6px;}
.gs-actions button{border:0;border-radius:5px;padding:5px 10px;font-size:13px;cursor:pointer;}
.b-toggle{background:var(--sub);color:var(--ink);}
.b-toggle:hover{background:var(--accent);color:#fff;}
.b-del{background:var(--danger);color:#fff;}
.b-del:hover{background:var(--danger);color:#fff;}
.gs-empty{padding:22px;text-align:center;color:var(--soft);}
.num{font-variant-numeric:tabular-nums;}
.gs-side-note{color:var(--soft);font-size:13px;margin-top:4px;}
</style>

<div class="gs-wrap">
    <h2><?php echo ADMIN_GOLD; ?><span><?php echo ADM_SHOP_PROMO_CODES; ?></span></h2>
    <p class="gs-intro"><?php echo ADM_CREATE_PROMO_VOUCHER_CODES_PLAYERS_REDEEM_FO; ?><a href="admin.php?p=usergold" style="color:var(--accent);"><?php echo ADMIN_GIVE_FREE_GOLD_TO_SPECIFIC_USER; ?></a><?php echo ADM_DIRECTLY; ?></p>

    <?php if ($msg !== ''): ?>
        <div class="gs-msg"><?php echo e($msg); ?></div>
    <?php endif; ?>

    <div class="gs-card">
        <h3><?php echo ADM_CREATE_A_CODE; ?></h3>
        <form method="post" action="../GameEngine/Admin/Mods/goldPromo.php" class="gs-add">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="do" value="create">
            <div>
                <label><?php echo ADM_CODE; ?></label>
                <input class="code" type="text" name="code" maxlength="64" placeholder="BUGHUNT2026" required>
            </div>
            <div>
                <label><?php echo ADMIN_GOLD; ?></label>
                <input class="num" type="number" name="gold" min="1" value="100" required>
            </div>
            <div>
                <label><?php echo ADM_MAX_USES_0; ?></label>
                <input class="num" type="number" name="max_uses" min="0" value="0">
            </div>
            <div>
                <label><?php echo ADM_EXPIRES_IN_DAYS_0_NEVER; ?></label>
                <input class="num" type="number" name="expires_days" min="0" value="0">
            </div>
            <div class="chk">
                <input type="checkbox" name="per_user" id="per_user" checked>
                <label for="per_user" style="margin:0;text-transform:none;letter-spacing:normal;"><?php echo ADM_ONCE_PER_PLAYER; ?></label>
            </div>
            <div>
                <label><?php echo ADM_NOTE_OPTIONAL; ?></label>
                <input class="note" type="text" name="note" maxlength="255" placeholder="<?php echo ADM_REASON_CAMPAIGN; ?>">
            </div>
            <button type="submit"><?php echo ADM_CREATE; ?></button>
        </form>
        <div class="gs-hint"><?php echo ADM_CODES_ARE_CASE_INSENSITIVE_ALLOWED_CHARACTER; ?></div>
    </div>

    <div class="gs-card" style="padding:0;">
        <?php if (empty($codes)): ?>
            <div class="gs-empty"><?php echo ADM_NO_PROMO_CODES_YET; ?></div>
        <?php else: ?>
            <div class="gs-scroll">
            <table class="gs-table">
                <thead>
                    <tr>
                        <th><?php echo ADM_CODE; ?></th>
                        <th><?php echo ADMIN_GOLD; ?></th>
                        <th><?php echo ADM_USES; ?></th>
                        <th><?php echo ADM_SCOPE; ?></th>
                        <th><?php echo ADM_EXPIRES; ?></th>
                        <th><?php echo ADM_STATUS; ?></th>
                        <th><?php echo ADM_NOTE; ?></th>
                        <th style="width:150px;"></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($codes as $cd):
                    $sc = strtolower(str_replace(' ', '', $cd['status']));
                    $sClass = 'st-active';
                    if ($cd['status'] === 'Disabled') $sClass = 'st-disabled';
                    elseif ($cd['status'] === 'Expired') $sClass = 'st-expired';
                    elseif ($cd['status'] === 'Used up') $sClass = 'st-usedup';
                ?>
                    <tr>
                        <td class="gs-code"><?php echo e($cd['code']); ?></td>
                        <td class="num"><?php echo number_format((int)$cd['gold']); ?></td>
                        <td class="num"><?php echo (int)$cd['uses']; ?><?php echo ((int)$cd['max_uses'] > 0) ? ' / ' . (int)$cd['max_uses'] : ''; ?></td>
                        <td><?php echo ((int)$cd['per_user'] === 1) ? 'once/player' : 'repeatable'; ?></td>
                        <td class="num"><?php echo ((int)$cd['expires'] > 0) ? date('Y-m-d', (int)$cd['expires']) : '&ndash;'; ?></td>
                        <td><span class="badge <?php echo $sClass; ?>"><?php echo e($cd['status']); ?></span></td>
                        <td class="note-col" style="color:#94a3b8;"><?php echo $cd['note'] !== '' ? e($cd['note']) : '&ndash;'; ?></td>
                        <td>
                            <div class="gs-actions">
                                <form method="post" action="../GameEngine/Admin/Mods/goldPromo.php">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="do" value="toggle">
                                    <input type="hidden" name="id" value="<?php echo (int)$cd['id']; ?>">
                                    <input type="hidden" name="active" value="<?php echo ((int)$cd['active'] === 1) ? 0 : 1; ?>">
                                    <button type="submit" class="b-toggle"><?php echo ((int)$cd['active'] === 1) ? 'Disable' : 'Enable'; ?></button>
                                </form>
                                <form method="post" action="../GameEngine/Admin/Mods/goldPromo.php" onsubmit="return confirm('Delete this code?');">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="do" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int)$cd['id']; ?>">
                                    <button type="submit" class="b-del"><?php echo ADM_DELETE; ?></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="gs-card">
        <h3><?php echo ADM_RECENT_REDEMPTIONS; ?></h3>
        <?php if (empty($redeems)): ?>
            <div class="gs-side-note"><?php echo ADM_NO_REDEMPTIONS_YET; ?></div>
        <?php else: ?>
            <div class="gs-scroll">
            <table class="gs-table">
                <thead>
                    <tr><th><?php echo ADM_WHEN; ?></th><th><?php echo ADM_PLAYER_2; ?></th><th><?php echo ADM_CODE; ?></th><th><?php echo ADMIN_GOLD; ?></th></tr>
                </thead>
                <tbody>
                <?php foreach ($redeems as $rd): ?>
                    <tr>
                        <td class="num" style="color:#94a3b8;"><?php echo $rd['time'] ? date('Y-m-d H:i', (int)$rd['time']) : '&ndash;'; ?></td>
                        <td>
                            <?php if (!empty($rd['uid'])): ?>
                                <a href="admin.php?p=player&uid=<?php echo (int)$rd['uid']; ?>" style="color:var(--ink);text-decoration:none;"><?php echo e($rd['username'] ?? ('#' . $rd['uid'])); ?></a>
                            <?php else: ?>&ndash;<?php endif; ?>
                        </td>
                        <td class="gs-code"><?php echo e($rd['code'] ?? '(deleted)'); ?></td>
                        <td class="num"><?php echo number_format((int)$rd['gold']); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    </div>
</div>
