<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : techlog.tpl 		                                       ##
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

$id = (int)($_GET['did'] ?? 0);
if(!$id){ include("404.tpl"); return; }

$logs = $database->query("SELECT * FROM ".TB_PREFIX."tech_log WHERE wid = $id ORDER BY id DESC LIMIT 200");
?>
<style>
.back-btn{display:inline-flex;align-items:center;gap:6px;background:var(--card);border:1px solid var(--line);padding:8px 14px;border-radius:8px;color:var(--ink);text-decoration:none;font-size:14px;font-weight:500;margin-bottom:12px;box-shadow:none}
.back-btn:hover{background:var(--sub)}
.tlog-wrap{max-width:900px;margin:20px auto;font-family:inherit}
.tlog-head{background:var(--sub);color:var(--ink);padding:16px 20px;border-radius:12px 12px 0 0;display:flex;align-items:center;gap:12px}
.tlog-head .icon{width:36px;height:36px;background:var(--card);border-radius:8px;display:grid;place-items:center;font-size:20px}
.tlog-head h2{margin:0;font-size:18px;font-weight:600}
.tlog-head span{opacity:.8;font-size:14px}
.tlog-card{background:var(--card);border:1px solid var(--line);border-radius:0 0 12px 12px;overflow:hidden;box-shadow:none}
.tlog-table{width:100%;border-collapse:collapse}
.tlog-table th{background:var(--sub);color:var(--soft);font-size:14px;text-transform:none;letter-spacing:normal;padding:12px 16px;text-align:left;border-bottom:1px solid var(--line)}
.tlog-table td{padding:14px 16px;border-bottom:1px solid var(--line);font-size:14px;color:var(--ink)}
.tlog-table tr:hover td{background:var(--sub)}
.tlog-table tr:last-child td{border-bottom:0}
.badge{display:inline-block;padding:3px 8px;border-radius:6px;font-size:13px;font-weight:600;margin-right:6px}
.badge-research{background:var(--accent-soft);color:var(--accent)}
.badge-academy{background:var(--warn-soft);color:var(--warn)}
.badge-complete{background:var(--accent-soft);color:var(--accent)}
.tlog-num{width:50px;color:var(--soft);font-variant-numeric:tabular-nums}
.tlog-date{white-space:nowrap;color:var(--soft);font-size:14px;width:160px}
.empty{padding:40px;text-align:center;color:var(--soft)}
</style>

<div class="tlog-wrap">
    <a href="admin.php?p=village&did=<?php echo $id; ?>" class="back-btn"><?php echo ADM_BACK_TO_VILLAGE; ?></a>
    
    <div class="tlog-head">
        <div class="icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#flask"/></svg></div>
        <div>
            <h2><?php echo htmlspecialchars($village['name']); ?> <span style="opacity:.7"><?php echo ADM_RESEARCH_LOG; ?></span></h2>
            <span><?php echo ADM_LATEST_200_SEARCHES; ?></span>
        </div>
    </div>
    
    <div class="tlog-card">
        <?php if(mysqli_num_rows($logs) == 0): ?>
            <div class="empty"><?php echo ADM_NO_REGISTERED_SEARCHES; ?></div>
        <?php else: ?>
        <table class="tlog-table">
            <thead>
                <tr>
                    <th class="tlog-num">#</th>
                    <th><?php echo ADM_EVENT; ?></th>
                    <th class="tlog-date"><?php echo ADM_DATA; ?></th>
                </tr>
            </thead>
            <tbody>
            <?php 
            $i = mysqli_num_rows($logs);
            while($row = mysqli_fetch_assoc($logs)):
                $log = htmlspecialchars($row['log']);
                $badge = 'badge-research';
                if(stripos($log,'academy')!==false) $badge='badge-academy';
                if(stripos($log,'completed')!==false || stripos($log,'finished')!==false) $badge='badge-complete';
                $date = date('d.m.Y H:i', strtotime($row['date']));
            ?>
                <tr>
                    <td class="tlog-num"><?php echo $i--; ?></td>
                    <td><span class="badge <?php echo $badge; ?>"><?php echo ADM_TECH; ?></span> <?php echo $log; ?></td>
                    <td class="tlog-date"><?php echo $date; ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>