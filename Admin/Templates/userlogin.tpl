<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : userlogin.tpl 		                                       ##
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
if($id){
    $player = $database->getUserArray($id,1);
?>
<style>
.log-wrap{max-width:800px;margin:0 auto;font-family:inherit;}
.log-head{background:var(--sub);color:var(--ink);border-radius:6px;padding:14px 18px;margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;}
.log-head h2{margin:0;font-size:17px;}
.log-head h2 a{color:var(--ink);text-decoration:none;}
.log-head .uid{font-size:14px;opacity:.85;}

.card{background:var(--card);border:1px solid var(--line);border-radius:6px;box-shadow:none;overflow:hidden;}
.card h3{margin:0;padding:10px 14px;background:var(--sub);border-bottom:1px solid var(--line);font-size:14px;text-transform:none;color:var(--ink);display:flex;justify-content:space-between;align-items:center;}
.badge{background:var(--accent-soft);color:var(--accent);padding:2px 8px;border-radius:12px;font-size:13px;font-weight:600;}

.log-table{width:100%;border-collapse:collapse;font-size:14px;}
.log-table thead{background:var(--sub);}
.log-table th{padding:8px 10px;text-align:left;font-size:13px;text-transform:none;color:var(--soft);font-weight:600;border-bottom:1px solid var(--line);}
.log-table td{padding:9px 10px;border-bottom:1px solid var(--line);}
.log-table tr:hover{background:var(--sub);}
.log-table td:nth-child(1){width:60px;color:var(--soft);}
.log-table td:nth-child(2){width:80px;font-family:monospace;}
.ip-link{color:var(--accent);text-decoration:none;font-family:monospace;font-weight:600;}
.ip-link:hover{text-decoration:underline;}
.empty{padding:30px;text-align:center;color:var(--soft);font-size:14px;}

.actions{margin-top:14px;text-align:left;}
.btn-back{background:var(--sub);border:1px solid var(--line);color:var(--accent);padding:8px 16px;border-radius:5px;font-size:14px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}
.btn-back:hover{background:var(--sub);}
</style>

<div class="log-wrap">
    <div class="log-head">
        <h2><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#lock-key"/></svg> <?php echo ADM_LOGIN_LOG_2; ?><a href="admin.php?p=player&uid=<?php echo $player['id'];?>"><?php echo htmlspecialchars($player['username']);?></a></h2>
        <div class="uid">UID: <?php echo $id; ?></div>
    </div>

    <div class="card">
        <h3>
            <span><?php echo ADM_RECENT_LOGIN_ATTEMPTS; ?></span>
            <?php
            $count = mysqli_num_rows(mysqli_query($GLOBALS["link"], "SELECT id FROM ".TB_PREFIX."login_log WHERE uid = $id"));
            echo '<span class="badge">'.$count.' total</span>';
            ?>
        </h3>
        <?php
        $sql = "SELECT * FROM ".TB_PREFIX."login_log WHERE uid = $id ORDER BY id DESC LIMIT 100";
        $result = mysqli_query($GLOBALS["link"], $sql);
        if(mysqli_num_rows($result) > 0){
        ?>
        <table class="log-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th><?php echo ADM_LOG_ID; ?></th>
                    <th><?php echo ADM_IP_ADDRESS; ?></th>
                    <th><?php echo ADM_INFO; ?></th>
                </tr>
            </thead>
            <tbody>
            <?php
            $i = 0;
            while($row = mysqli_fetch_assoc($result)){
                $i++;
                $ip = htmlspecialchars($row['ip']);
                echo '<tr>';
                echo '<td>'.$i.'</td>';
                echo '<td>'.$row['id'].'</td>';
                echo '<td><a class="ip-link" href="https://ipinfo.io/'.$ip.'" target="_blank">'.$ip.'</a></td>';
                echo '<td><span style="color:var(--soft);font-size:13px;">—</span></td>';
                echo '</tr>';
            }
            ?>
            </tbody>
        </table>
        <?php } else { echo '<div class="empty">No login records found.</div>'; } ?>
    </div>

    <div class="actions">
        <a href="admin.php?p=player&uid=<?php echo $id;?>" class="btn-back"><?php echo ADM_BACK_TO_PLAYER; ?></a>
    </div>
</div>
<?php
} else {
    include("404.tpl");
}
?>