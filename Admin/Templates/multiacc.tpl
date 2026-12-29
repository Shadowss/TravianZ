<?php
#################################################################################
##  Filename       : Admin/Templates/multiacc.tpl                             ##
##  Type           : Admin page - Multi-Account Detection                     ##
##  Project        : TravianZ                                                 ##
##  License        : TravianZ Project                                         ##
#################################################################################

// Access: admins (9) and multihunters (8) only.
if (!isset($_SESSION['access']) || $_SESSION['access'] < MULTIHUNTER) {
    echo '<p style="color:var(--danger);padding:16px;">Access denied.</p>';
    return;
}

// Filters (GET). All optional.
$days     = isset($_GET['days'])     && ctype_digit((string)$_GET['days'])     ? max(1, min(365, (int)$_GET['days']))     : MultiAccount::WINDOW_DAYS;
$minScore = isset($_GET['min'])      && ctype_digit((string)$_GET['min'])      ? max(0, min(100, (int)$_GET['min']))      : MultiAccount::MIN_REPORT_SCORE;
$focusUid = isset($_GET['focus'])    && ctype_digit((string)$_GET['focus'])    ? (int)$_GET['focus']                       : 0;

$data  = MultiAccount::riskPairs(['days' => $days, 'min_score' => $minScore, 'focus_uid' => $focusUid]);
$pairs = $data['pairs'];
?>
<style>
.mad-wrap{color:var(--ink);font-family:inherit;font-size:14px;padding:6px 4px 26px;}
.mad-wrap h2{font-size:18px;margin:0 0 4px;color:var(--ink);}
.mad-wrap h2 span{color:var(--warn);}
.mad-intro{color:var(--soft);font-size:13px;margin:0 0 14px;max-width:820px;line-height:1.5;}
.mad-filter{background:var(--card);border:1px solid var(--line);border-radius:8px;padding:12px 14px;display:flex;flex-wrap:wrap;gap:14px;align-items:flex-end;margin-bottom:16px;}
.mad-filter label{display:block;font-size:13px;text-transform:none;letter-spacing:normal;color:var(--soft);margin-bottom:4px;}
.mad-filter input{background:var(--card);border:1px solid var(--line);border-radius:6px;color:var(--ink);padding:6px 8px;width:110px;}
.mad-filter button{background:var(--accent);color:#fff;font-weight:bold;border:0;border-radius:6px;padding:8px 16px;cursor:pointer;}
.mad-filter a.reset{color:var(--soft);font-size:13px;text-decoration:none;padding:8px 4px;}
.mad-meta{color:var(--soft);font-size:13px;margin-bottom:10px;}
.mad-warn{background:var(--warn-soft);border:1px solid var(--warn);color:var(--warn);border-radius:6px;padding:8px 12px;font-size:13px;margin-bottom:12px;}
.mad-table{width:100%;border-collapse:collapse;background:var(--card);border:1px solid var(--line);border-radius:8px;overflow:hidden;}
.mad-table th{background:var(--sub);text-align:left;padding:9px 10px;font-size:13px;text-transform:none;letter-spacing:normal;color:var(--soft);border-bottom:1px solid var(--line);}
.mad-table td{padding:9px 10px;border-bottom:1px solid var(--line);vertical-align:top;}
.mad-table tr:hover td{background:var(--sub);}
.mad-acc a{color:var(--ink);text-decoration:none;font-weight:bold;}
.mad-acc a:hover{color:var(--warn);}
.mad-acc .uid{color:var(--ink);font-weight:normal;font-size:13px;}
.mad-acc .sub{display:block;margin-top:2px;}
.mad-acc .sub a{font-size:13px;color:var(--soft);font-weight:normal;margin-right:8px;}
.mad-score{font-weight:bold;font-size:14px;}
.badge{display:inline-block;padding:2px 8px;border-radius:10px;font-size:13px;font-weight:bold;text-transform:none;letter-spacing:normal;}
.b-high{background:var(--danger);color:#fff;}
.b-med{background:var(--warn-soft);color:var(--warn);}
.b-low{background:var(--accent-soft);color:var(--accent);}
.chips span{display:inline-block;background:var(--accent);color:#fff;border-radius:4px;padding:2px 7px;margin:2px 3px 0 0;font-size:13px;}
.mad-empty{padding:26px;text-align:center;color:var(--soft);}
.mad-bar{height:6px;background:var(--accent);border-radius:3px;margin-top:4px;overflow:hidden;}
.mad-bar i{display:block;height:100%;}
</style>

<div class="mad-wrap">
    <h2><?php echo ADM_MULTI_ACCOUNT; ?> <span><?php echo ADM_DETECTION; ?></span></h2>
    <p class="mad-intro"><?php echo ADM_HEURISTIC_CORRELATION_OF_ACCOUNT_PAIRS_BY_SH; ?> <b><?php echo ADM_RISK_SCORE_NOT_PROOF; ?></b><?php echo ADM_USE_IT_TO_PRIORITISE_WHICH_PAIRS_A_HUMAN_SHO; ?></p>

    <form method="get" action="admin.php" class="mad-filter">
        <input type="hidden" name="p" value="multiacc">
        <div>
            <label><?php echo ADM_WINDOW_DAYS; ?></label>
            <input type="number" name="days" min="1" max="365" value="<?php echo (int)$days; ?>">
        </div>
        <div>
            <label><?php echo ADM_MIN_SCORE; ?></label>
            <input type="number" name="min" min="0" max="100" value="<?php echo (int)$minScore; ?>">
        </div>
        <div>
            <label><?php echo ADM_FOCUS_ON_UID_OPTIONAL; ?></label>
            <input type="number" name="focus" min="0" value="<?php echo $focusUid ?: ''; ?>">
        </div>
        <button type="submit"><?php echo ADM_ANALYSE; ?></button>
        <?php if ($focusUid || $days != MultiAccount::WINDOW_DAYS || $minScore != MultiAccount::MIN_REPORT_SCORE): ?>
            <a class="reset" href="admin.php?p=multiacc"><?php echo ADM_RESET_2; ?></a>
        <?php endif; ?>
    </form>

    <?php if ($data['truncated']): ?>
        <div class="mad-warn"><?php echo ADM_ROW_CAP_REACHED_WHILE_SCANNING_LOGIN_HISTORY; ?></div>
    <?php endif; ?>

    <div class="mad-meta">
        Window: last <?php echo (int)$data['window_days']; ?> days &nbsp;|&nbsp;
        scanned <?php echo (int)$data['scanned']['login_log']; ?> login-log +
        <?php echo (int)$data['scanned']['mad_session']; ?> fingerprint rows &nbsp;|&nbsp;
        <?php echo count($pairs); ?> suspicious pair<?php echo count($pairs) == 1 ? '' : 's'; ?>
        <?php if ($focusUid): ?>&nbsp;|&nbsp;focused on UID <?php echo (int)$focusUid; ?><?php endif; ?>
    </div>

    <?php if (empty($pairs)): ?>
        <div class="mad-table"><div class="mad-empty"><?php echo ADM_NO_ACCOUNT_PAIRS_AT_OR_ABOVE_THE_CURRENT_SCO; ?><br>
            <?php if ((int)$data['scanned']['mad_session'] === 0): ?>
                Tip: the User-Agent signal starts filling in only after players log in
                once with this feature deployed. IP &amp; login-time signals work on
                existing history immediately.
            <?php else: ?>
                Try lowering the minimum score or widening the window.
            <?php endif; ?>
        </div></div>
    <?php else: ?>
        <table class="mad-table">
            <thead>
                <tr>
                    <th style="width:80px;"><?php echo ADM_RISK; ?></th>
                    <th><?php echo ADM_ACCOUNT_A; ?></th>
                    <th><?php echo ADM_ACCOUNT_B; ?></th>
                    <th style="width:44%;"><?php echo ADM_WHY; ?></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($pairs as $p):
                $cls = $p['label'] === 'High' ? 'b-high' : ($p['label'] === 'Medium' ? 'b-med' : 'b-low');
                $barColor = $p['label'] === 'High' ? '#ef4444' : ($p['label'] === 'Medium' ? '#f59e0b' : '#3b82f6');
            ?>
                <tr>
                    <td>
                        <div class="mad-score" style="color:<?php echo $barColor; ?>;"><?php echo (int)$p['score']; ?></div>
                        <span class="badge <?php echo $cls; ?>"><?php echo e($p['label']); ?></span>
                        <div class="mad-bar"><i style="width:<?php echo (int)$p['score']; ?>%;background:<?php echo $barColor; ?>;"></i></div>
                    </td>
                    <td class="mad-acc">
                        <a href="admin.php?p=player&uid=<?php echo (int)$p['uid_a']; ?>"><?php echo e($p['name_a']); ?></a>
                        <span class="uid">#<?php echo (int)$p['uid_a']; ?></span>
                        <span class="sub">
                            <a href="admin.php?p=userlogin&uid=<?php echo (int)$p['uid_a']; ?>"><?php echo ADM_LOGIN_LOG; ?></a>
                            <a href="admin.php?p=multiacc&focus=<?php echo (int)$p['uid_a']; ?>"><?php echo ADM_FOCUS; ?></a>
                        </span>
                    </td>
                    <td class="mad-acc">
                        <a href="admin.php?p=player&uid=<?php echo (int)$p['uid_b']; ?>"><?php echo e($p['name_b']); ?></a>
                        <span class="uid">#<?php echo (int)$p['uid_b']; ?></span>
                        <span class="sub">
                            <a href="admin.php?p=userlogin&uid=<?php echo (int)$p['uid_b']; ?>"><?php echo ADM_LOGIN_LOG; ?></a>
                            <a href="admin.php?p=multiacc&focus=<?php echo (int)$p['uid_b']; ?>"><?php echo ADM_FOCUS; ?></a>
                        </span>
                    </td>
                    <td class="chips">
                        <?php foreach ($p['reasons'] as $r): ?>
                            <span><?php echo e($r); ?></span>
                        <?php endforeach; ?>
                        <?php if (!empty($p['shared_ip_list'])): ?>
                            <div style="margin-top:5px;color:var(--ink);font-size:13px;">
                                IPs: <?php echo e(implode(', ', $p['shared_ip_list'])); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($p['trade_gross'] > 0): ?>
                            <div style="margin-top:3px;color:var(--ink);font-size:13px;">
                                transfer volume: <?php echo number_format((int)$p['trade_gross']); ?> res
                                <?php echo $p['trade_dir'] ? '(one-directional)' : '(two-way)'; ?>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
