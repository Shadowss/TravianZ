<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : userillegallog.tpl 		                               ##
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
.illegal-wrap{max-width:900px;margin:0 auto;font-family:inherit;}
.illegal-head{background:var(--sub);color:var(--ink);border-radius:6px;padding:14px 18px;margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;}
.illegal-head h2{margin:0;font-size:17px;}
.illegal-head h2 a{color:var(--ink);text-decoration:none;}
.illegal-head .uid{font-size:14px;opacity:.85;}

.card{background:var(--card);border:1px solid var(--line);border-radius:6px;box-shadow:none;overflow:hidden;}
.card h3{margin:0;padding:10px 14px;background:var(--sub);border-bottom:1px solid var(--danger);font-size:14px;text-transform:none;color:var(--danger);display:flex;justify-content:space-between;align-items:center;}
.badge{background:var(--danger-soft);color:var(--danger);padding:2px 8px;border-radius:12px;font-size:13px;font-weight:600;}

.illegal-table{width:100%;border-collapse:collapse;font-size:14px;}
.illegal-table thead{background:var(--sub);}
.illegal-table th{padding:8px 10px;text-align:left;font-size:13px;text-transform:none;color:var(--danger);font-weight:600;border-bottom:1px solid var(--danger);}
.illegal-table td{padding:10px;border-bottom:1px solid var(--line);vertical-align:top;}
.illegal-table tr:hover{background:var(--card);}
.illegal-table td:nth-child(1){width:50px;color:var(--soft);text-align:center;font-weight:600;}
.illegal-table td:nth-child(2){width:70px;font-family:monospace;color:var(--soft);}
.illegal-table td:nth-child(3){font-family:monospace;font-size:14px;color:var(--ink);word-break:break-word;}

.empty{padding:40px;text-align:center;color:var(--accent);font-size:14px;}
.empty .icon{font-size:32px;margin-bottom:8px;}

.actions{margin-top:14px;text-align:left;}
.btn-back{background:var(--sub);border:1px solid var(--line);color:var(--accent);padding:8px 16px;border-radius:5px;font-size:14px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}
.btn-back:hover{background:var(--sub);}
</style>

<div class="illegal-wrap">
    <div class="illegal-head">
        <h2><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#siren"/></svg> <?php echo ADM_ILLEGALS_LOG; ?><a href="admin.php?p=player&uid=<?php echo $player['id'];?>"><?php echo htmlspecialchars($player['username']);?></a></h2>
        <div class="uid">UID: <?php echo $id; ?></div>
    </div>

    <div class="card">
        <h3>
            <span><?php echo ADM_DETECTED_OFFENCES; ?></span>
            <?php
            $count = mysqli_num_rows(mysqli_query($GLOBALS["link"], "SELECT id FROM ".TB_PREFIX."illegal_log WHERE user = $id"));
            echo '<span class="badge">'.$count.' records</span>';
            ?>
        </h3>
        <?php
        $sql = "SELECT * FROM ".TB_PREFIX."illegal_log WHERE user = $id ORDER BY id DESC LIMIT 200";
        $result = mysqli_query($GLOBALS["link"], $sql);
        if(mysqli_num_rows($result) > 0){
        ?>
        <table class="illegal-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th><?php echo ADM_ID; ?></th>
                    <th><?php echo ADM_DESCRIPTION; ?></th>
                </tr>
            </thead>
            <tbody>
            <?php
            $i = 0;
            while($row = mysqli_fetch_assoc($result)){
                $i++;
                echo '<tr>';
                echo '<td>'.$i.'</td>';
                echo '<td>'.$row['id'].'</td>';
                echo '<td>'.htmlspecialchars($row['log']).'</td>';
                echo '</tr>';
            }
            ?>
            </tbody>
        </table>
        <?php } else { 
            echo '<div class="empty"><div class="icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#check-circle"/></svg></div><div>No illegal activities recorded.<br><span style="font-size:14px;color:var(--soft);">Player is clean</span></div></div>'; 
        } ?>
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