<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : editCronSet.tpl                                           ##
##  Type           : Admin Panel Frontend                                      ##
## --------------------------------------------------------------------------- ##
##  Contact        : cata7007@gmail.com                                        ##
##  Project        : TravianZ                                                  ##
##  GitHub         : https://github.com/Shadowss/TravianZ                      ##
## --------------------------------------------------------------------------- ##
##  License        : TravianZ Project                                          ##
##  Copyright      : TravianZ (c) 2010-2026. All rights reserved.              ##
## --------------------------------------------------------------------------- ##
#################################################################################
if (!isset($_SESSION)) {
    session_start();
}
if ($_SESSION['access'] < 9) die(ACCESS_DENIED_ADMIN);

$cronMarkerFile = __DIR__ . '/../../GameEngine/Prevention/cron_active.txt';
$cronLastRun    = @is_file($cronMarkerFile) ? (int) @file_get_contents($cronMarkerFile) : 0;
$cronAge        = $cronLastRun > 0 ? (time() - $cronLastRun) : -1;
$cronActive     = ($cronAge >= 0 && $cronAge < 90);

$cronLoop = defined('CRON_LOOP_SECONDS') ? (int) CRON_LOOP_SECONDS : 300;
$cronTick = defined('CRON_TICK_SECONDS') ? (int) CRON_TICK_SECONDS : 60;
$cronKey  = defined('CRON_KEY') ? (string) CRON_KEY : '';

$cleanReports  = defined('CLEANUP_REPORTS_DAYS')  ? (int) CLEANUP_REPORTS_DAYS  : 14;
$cleanChat     = defined('CLEANUP_CHAT_DAYS')     ? (int) CLEANUP_CHAT_DAYS     : 7;
$cleanMessages = defined('CLEANUP_MESSAGES_DAYS') ? (int) CLEANUP_MESSAGES_DAYS : 0;

$cleanupMarker = __DIR__ . '/../../GameEngine/Prevention/cleanup_last.txt';
$cleanupInfo   = @is_file($cleanupMarker) ? @json_decode((string) @file_get_contents($cleanupMarker), true) : null;

$cronPath = realpath(__DIR__ . '/../../cron.php');
$cronCmd  = $cronPath ? '*/5 * * * * /usr/local/bin/php ' . $cronPath . ' >> ' . dirname(dirname($cronPath)) . '/cron.log 2>&1' : '';
?>
<style>
.config-wrap{max-width:1100px;margin:0 auto;font-family:inherit}
.config-title{text-align:center;font-size:20px;font-weight:800;margin:8px 0 12px;color:var(--ink)}
.config-card{background:var(--card);border:1px solid var(--line);border-radius:8px;margin-bottom:10px;overflow:hidden;box-shadow:none}
.config-head{display:flex;justify-content:space-between;align-items:center;padding:7px 10px;background:var(--sub);color:var(--ink);font-weight:600;font-size:14px;line-height:1}
.config-table{width:100%;border-collapse:collapse}
.config-table tr{border-top:1px solid var(--line)}
.config-table tr:first-child{border-top:0}
.config-table td{padding:6px 8px;vertical-align:middle;font-size:14px;line-height:1.3}
.config-table td.b{background:var(--sub);font-weight:700;color:var(--ink);width:45%}
.config-table td:last-child{color:var(--ink)}
.fm{border:1px solid var(--line);border-radius:5px;padding:5px 7px;font-size:14px}
.hint{display:block;color:var(--soft);font-size:13px;margin-top:3px;font-weight:400}
.badge{display:inline-block;padding:2px 7px;border-radius:10px;font-size:13px;font-weight:700}
.badge.green{background:var(--accent-soft);color:var(--accent)}
.badge.red{background:var(--danger-soft);color:var(--danger)}
.badge.blue{background:var(--accent-soft);color:var(--accent)}
.tooltip{position:relative;cursor:help;color:var(--soft);border:1px solid var(--line);border-radius:50%;padding:0 5px;font-size:13px;font-style:normal}
.tooltip span{display:none;position:absolute;left:20px;top:-4px;width:280px;background:var(--card);color:var(--ink);padding:7px 9px;border-radius:6px;font-size:13px;z-index:9;line-height:1.4}
.tooltip:hover span{display:block}
.config-actions{display:flex;justify-content:space-between;align-items:center;margin-top:12px}
.btn-back,.btn-save{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:6px;font-weight:600;font-size:14px;text-decoration:none;cursor:pointer;transition:.15s;border:1px solid transparent}
.btn-back{background:var(--sub);color:var(--ink);border-color:var(--line)}
.btn-back:hover{background:var(--sub)}
.btn-save{background:var(--accent);color:#fff;box-shadow:none}
.btn-save:hover{background:var(--accent);transform:translateY(-1px)}
.btn-save svg{width:14px;height:14px}
code{background:var(--sub);padding:2px 5px;border-radius:4px;font-size:13px;word-break:break-all}
</style>

<div class="config-wrap">
    <div class="config-title"><?php echo ADM_CRON_AUTOMATION; ?></div>

    <form action="../GameEngine/Admin/Mods/editCronSet.php" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" id="id" value="<?php echo $_SESSION['id']; ?>">

        <div class="config-card">
            <div class="config-head"><span><?php echo ADM_CURRENT_STATUS; ?></span></div>
            <table class="config-table">
                <tr>
                    <td class="b"><?php echo ADM_AUTOMATION_SOURCE; ?></td>
                    <td><?php echo $cronActive
                            ? "<span class='badge green'>" . ADM_UI_CRON . "</span>"
                            : "<span class='badge red'>" . ADM_UI_FALLBACK . "</span>"; ?>
                        <span class="hint"><?php echo ADM_WHEN_THE_CRON_JOB_IS_NOT_RUNNING_THE_GAME_ST; ?></span></td>
                </tr>
                <tr>
                    <td class="b"><?php echo ADM_LAST_CRON_TICK; ?></td>
                    <td><?php
                        if ($cronLastRun > 0) {
                            echo date('d.m.Y H:i:s', $cronLastRun) . ' <span style="color:#777">(' . $cronAge . ADM_UI_AGO . ')</span>';
                        } else {
                            echo "<span class='badge red'>" . ADM_UI_NEVER . "</span>";
                        }
                        ?></td>
                </tr>
                <?php if ($cronCmd !== '') { ?>
                <tr>
                    <td class="b"><?php echo ADM_CRON_JOB_COMMAND; ?></td>
                    <td><code><?php echo htmlspecialchars($cronCmd, ENT_QUOTES, 'UTF-8'); ?></code>
                        <span class="hint"><?php echo ADM_ADD_THIS_IN_CPANEL_CRON_JOBS_WRITING_TO_CRON; ?></span></td>
                </tr>
                <?php } ?>
            </table>
        </div>

        <div class="config-card">
            <div class="config-head"><span><?php echo ADM_SETTINGS; ?></span></div>
            <table class="config-table">
                <tr>
                    <td class="b"><?php echo ADM_INVOCATION_LENGTH_SECONDS; ?><em class="tooltip">?<span><?php echo ADM_HOW_LONG_ONE_CRON_PHP_INVOCATION_KEEPS_WORKI; ?></span></em>
                    </td>
                    <td><input class="fm" type="number" name="cron_loop" min="0" max="3300" value="<?php echo $cronLoop; ?>" style="width:120px">
                        <span class="hint"><?php echo ADM_0_A_SINGLE_TICK_PER_INVOCATION_MAXIMUM_3300; ?></span></td>
                </tr>
                <tr>
                    <td class="b"><?php echo ADM_TICK_INTERVAL_SECONDS; ?><em class="tooltip">?<span><?php echo ADM_HOW_OFTEN_AUTOMATION_RUNS_INSIDE_ONE_INVOCAT; ?></span></em>
                    </td>
                    <td><input class="fm" type="number" name="cron_tick" min="15" max="900" value="<?php echo $cronTick; ?>" style="width:120px">
                        <span class="hint"><?php echo ADM_RECOMMENDED_60_ALLOWED_RANGE_15_900; ?></span></td>
                </tr>
                <tr>
                    <td class="b"><?php echo ADM_HTTP_TRIGGER_KEY; ?><em class="tooltip">?<span><?php echo ADM_ONLY_NEEDED_WHEN_CALLING_CRON_PHP_OVER_HTTP; ?></span></em>
                    </td>
                    <td>
                        <?php if ($cronKey === '') { ?>
                            <span class="badge red"><?php echo ADM_NOT_SET; ?></span> &ndash; <?= ADM_UI_GEN ?>
                        <?php } else { ?>
                            <span id="k1"><?php echo htmlspecialchars(substr($cronKey, 0, 6), ENT_QUOTES, 'UTF-8'); ?>&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;<?php echo htmlspecialchars(substr($cronKey, -4), ENT_QUOTES, 'UTF-8'); ?></span>
                            <span id="k2" style="display:none;word-break:break-all"><?php echo htmlspecialchars($cronKey, ENT_QUOTES, 'UTF-8'); ?></span>
                            <a href="#" style="margin-left:6px" data-hide="<?= e(ADM_UI_HIDE) ?>" data-show="<?= e(ADM_SHOW) ?>" onclick="var a=document.getElementById('k1'),b=document.getElementById('k2');var h=(b.style.display==='none');a.style.display=h?'none':'';b.style.display=h?'':'none';this.textContent=h?this.dataset.hide:this.dataset.show;return false;"><?php echo ADM_SHOW; ?></a>
                        <?php } ?>
                        <span class="hint"><label><input type="checkbox" name="regenerate_key" value="1"><?php echo ADM_GENERATE_A_NEW_KEY_ON_SAVE; ?></label></span>
                    </td>
                </tr>
            </table>
        </div>

        <div class="config-card">
            <div class="config-head"><span><?php echo ADM_DATABASE_CLEANUP; ?></span></div>
            <table class="config-table">
                <tr>
                    <td class="b"><?php echo ADM_LAST_CLEANUP_RUN; ?></td>
                    <td><?php
                        if (is_array($cleanupInfo) && !empty($cleanupInfo['time'])) {
                            $r = isset($cleanupInfo['removed']) ? $cleanupInfo['removed'] : array();
                            echo date('d.m.Y H:i:s', (int) $cleanupInfo['time']);
                            echo ' <span style="color:var(--soft)">(removed: '
                               . (int) ($r['reports'] ?? 0) . ' ' . ADM_UI_REPORTS . ', '
                               . (int) ($r['chat'] ?? 0) . ' ' . ADM_UI_CHAT . ', '
                               . (int) ($r['messages'] ?? 0) . ' ' . ADM_UI_MESSAGES . ')</span>';
                        } else {
                            echo "<span class='badge blue'>" . ADM_UI_NOT_RUN . "</span>";
                        }
                        ?>
                        <span class="hint"><?php echo ADM_RUNS_FROM_AUTOMATION_ONCE_PER_HOUR_ROWS_ARE; ?></span></td>
                </tr>
                <tr>
                    <td class="b"><?php echo ADM_BATTLE_REPORTS_DAYS; ?><em class="tooltip">?<span><?php echo ADM_UNARCHIVED_REPORTS_OLDER_THAN_THIS_ARE_DELET; ?></span></em>
                    </td>
                    <td><input class="fm" type="number" name="cleanup_reports" min="0" max="3650" value="<?php echo $cleanReports; ?>" style="width:100px">
                        <span class="hint"><?php echo ADM_0_KEEP_FOREVER; ?></span></td>
                </tr>
                <tr>
                    <td class="b"><?php echo ADM_CHAT_MESSAGES_DAYS; ?><em class="tooltip">?<span><?php echo ADM_THE_CHAT_WINDOW_ONLY_EVER_SHOWS_THE_LAST_13; ?></span></em>
                    </td>
                    <td><input class="fm" type="number" name="cleanup_chat" min="0" max="3650" value="<?php echo $cleanChat; ?>" style="width:100px">
                        <span class="hint"><?php echo ADM_0_KEEP_FOREVER; ?></span></td>
                </tr>
                <tr>
                    <td class="b"><?php echo ADM_DELETED_MESSAGES_DAYS; ?><em class="tooltip">?<span><?php echo ADM_ONLY_MESSAGES_DELETED_BY_BOTH_THE_SENDER_AND; ?></span></em>
                    </td>
                    <td><input class="fm" type="number" name="cleanup_messages" min="0" max="3650" value="<?php echo $cleanMessages; ?>" style="width:100px">
                        <span class="hint"><?php echo ADM_0_DISABLED_DEFAULT; ?></span></td>
                </tr>
            </table>
        </div>

        <div class="config-actions">
            <a href="../Admin/admin.php?p=config" class="btn-back">&lsaquo; <?php echo EDIT_BACK ?></a>
            <button type="submit" class="btn-save">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                </svg><?php echo ADM_SAVE; ?></button>
        </div>
    </form>
</div>
