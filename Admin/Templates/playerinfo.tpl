<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : playerinfo.tpl                           			       ##
##  Type           : Admin Panel Frontend                                      ##
## --------------------------------------------------------------------------- ##
##  Developed by   : ronix (Original)                                          ##
##  Refactored by  : iopietro                                                  ##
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

?>

<table id="profile" cellpadding="1" cellspacing="1" >
<style>
#profile{width:100%;border-collapse:separate;border-spacing:0;background:var(--card);border:1px solid var(--line);border-radius:12px;overflow:hidden;box-shadow:none;font-family:inherit}
#profile thead tr:first-child th{background:var(--sub);color:var(--ink);padding:6px 10px;font-size:14px;font-weight:600;text-align:left}
#profile thead tr:first-child th a{color:var(--accent);text-decoration:none}
#profile thead tr:first-child th a:hover{text-decoration:underline}
#profile thead tr:nth-child(2) td{background:var(--sub);color:var(--soft);font-size:13px;text-transform:none;letter-spacing:normal;padding:4px 8px;border-bottom:1px solid var(--line);font-weight:600}
#profile tbody td.empty{height:2px;background:var(--card);border:0}
#profile td.details{width:32%;vertical-align:top;padding:0;background:var(--card)}
#profile td.details table{width:100%;border-collapse:collapse}
#profile td.details th{width:38%;text-align:left;padding:3px 8px;font-size:14px;color:var(--soft);font-weight:500;border-bottom:1px solid var(--line);background:var(--card);line-height:1.2}
#profile td.details td{padding:3px 8px;font-size:14px;color:var(--ink);border-bottom:1px solid var(--line);line-height:1.2}
#profile td.details tr:hover td,#profile td.details tr:hover th{background:var(--sub)}
#profile td.details tr:last-child th,#profile td.details tr:last-child td{border-bottom:0}
#profile td.desc1{vertical-align:top;padding:0;background:var(--card);border-left:1px solid var(--line);width:68%}
.desc-block{padding:6px 8px;border-bottom:1px solid var(--line)}
.desc-block:last-child{border-bottom:0}
.desc-title{font-size:13px;text-transform:none;color:var(--soft);font-weight:600;margin-bottom:4px;letter-spacing:normal}
.desc1div,.desc2div{min-height:0;max-height:160px;overflow:auto;font-size:14px;line-height:1.3;color:var(--ink);text-align:center}
#profile a{color:var(--accent);text-decoration:none}
#profile a:hover{text-decoration:underline}
#profile .rn3{color:var(--danger)!important}
.badge-tribe{display:inline-block;padding:1px 6px;border-radius:5px;font-size:13px;font-weight:600;background:var(--sub);color:var(--ink)}
</style>

    <thead>
        <tr>
            <th colspan="2"><?php echo ADM_PLAYER_2; ?> <a href="admin.php?p=player&uid=<?php echo $user['id'];?>"><?php echo htmlspecialchars($user['username']);?></a></th>
        </tr>
        <tr>
            <td><?php echo ADM_DETAILS; ?></td>
            <td><?php echo ADM_DESCRIPTION; ?></td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="empty"></td><td class="empty"></td>
        </tr>
        <tr>
            <td class="details">
                <table cellpadding="0" cellspacing="0">
                    <tr>
                        <th><?php echo ADM_RANK; ?></th>
                        <td><?php $ranking->procRankArray();echo $ranking->getUserRank($user['id']);?></td>
                    </tr>
                    <tr>
                        <th><?php echo ADM_TRIBE; ?></th>
                        <td>
                            <?php
                                if($user['tribe'] == 1) { echo '<span class="badge-tribe">Roman</span>'; }
                                else if($user['tribe'] == 2) { echo '<span class="badge-tribe">Teutons</span>'; }
                                else if($user['tribe'] == 3) { echo '<span class="badge-tribe">Gauls</span>'; }
                                else if($user['tribe'] == 4) { echo '<span class="badge-tribe">Nature</span>'; }
                                else if($user['tribe'] == 5) { echo '<span class="badge-tribe">Natars</span>'; }
                                else if($user['tribe'] == 6) { echo '<span class="badge-tribe">Huns</span>'; }
                                else if($user['tribe'] == 7) { echo '<span class="badge-tribe">Egyptians</span>'; }
                                else if($user['tribe'] == 8) { echo '<span class="badge-tribe">Spartans</span>'; }
                                else if($user['tribe'] == 9) { echo '<span class="badge-tribe">Vikings</span>'; }
                          ?>
                        </td>
                    </tr>
                    <tr>
                        <th><?php echo ADMIN_ALLIANCE; ?></th>
                        <td>
                            <?php
                                if($user['alliance'] == 0) { echo "-"; }
                                else { echo "<a href=\"?p=alliance&aid=".$user['alliance']."\">".$database->getAllianceName($user['alliance'])."</a>"; }
                          ?>
                        </td>
                    </tr>
                    <tr>
                        <th><?php echo ADM_VILLAGES; ?></th>
                        <td><?php echo count($varray);?></td>
                    </tr>
                    <tr>
                        <th><?php echo ADM_POPULATION; ?></th>
                        <td><?php echo number_format($totalpop,0,',','.'); ?> 
						<a href="?action=recountPopUsr&uid=<?php echo $user['id'];?>" title="<?php echo ADM_RECOUNT_POPULATION; ?>" style="margin-left:6px;vertical-align:middle;display:inline-flex">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M21 12a9 9 0 1 1-3-6.7"/>
						<path d="M21 3v6h-6"/>
					</svg>
					</a>
					</td>
                    </tr>
                    <tr>
                        <th><?php echo ADM_AGE; ?></th>
                        <td>
                            <?php
                                if(isset($user['birthday']) && $user['birthday']!= 0) {
                                    $age = date("Y")-substr($user['birthday'],0,4);
                                    echo $age;
                                } else {
                                    echo "<span style='color:#dc2626'>Not Available</span>";
                                }
                          ?>
                        </td>
                    </tr>
                    <tr>
                        <th><?php echo ADM_GENDER; ?></th>
                        <td>
                            <?php
                                if(isset($user['gender']) && $user['gender']!= 0) {
                                    $gender = ($user['gender']== 1)? "Male" : "Female";
                                    echo $gender;
                                } else {
                                    echo "<span style='color:#dc2626'>Not Available</span>";
                                }
                          ?>
                        </td>
                    </tr>

					<tr>
						<th><?php echo ADM_USERNAME; ?></th>
						<td><?php echo htmlspecialchars($user['username']?? '');?></td>
					</tr>

					<tr>
						<th><?php echo ADM_LOCATION_2; ?></th>
						<td><?php echo htmlspecialchars($user['location']?? '');?></td>
					</tr>

					<tr>
						<th><?php echo ADM_PASSWORD; ?></th>
						<td>•••••••</td>
					</tr>
					<tr>
						<th><?php echo ADM_LAST_IP; ?></th>
						<td>
						<?php
						$uid = (int)$user['id'];
						$ipResult = mysqli_query($GLOBALS["link"], "SELECT ip FROM ".TB_PREFIX."login_log WHERE uid = $uid ORDER BY id DESC LIMIT 1");
						if($ipResult && mysqli_num_rows($ipResult) > 0){
						$ipRow = mysqli_fetch_assoc($ipResult);
						$lastIp = htmlspecialchars($ipRow['ip']);
					echo '<a href="https://ipinfo.io/'.$lastIp.'" target="_blank" style="font-family:monospace;color:var(--accent);font-weight:600;">'.$lastIp.'</a>';
						} else {
					echo '<span style="color:var(--danger)">Not Available</span>';
						}
						?>
					</td>
					</tr>
					<tr>
						<th><?php echo ADM_LANGUAGE; ?></th>
						<td>
					<?php
					// map language
					$langMap = [
					'en' => 'English',
					'ro' => 'Romanian',
					'zh' => 'Chinese',
					'fr' => 'French',
					'it' => 'Italian',
					];
					$userLang = $user['lang'] ?? 'en';
						echo htmlspecialchars($langMap[$userLang] ?? strtoupper($userLang));
					?>
					</td>
					</tr>

					<tr>
						<?php include("playerplusbonus.tpl");?>
					</tr>
						<th><?php echo ADM_EMAIL; ?></th>
						<td><?php echo htmlspecialchars($user['email']?? '');?></td>
					</tr>

                    <tr>
                        <th><?php echo ADM_QUEST_2; ?></th>
                        <td>
                            <?php
                                $quest = $user['quest'];
                                if($quest == 1) { $questname = "Woodcutter"; }
                                elseif($quest ==2) {$questname = "Crop"; }
                                elseif($quest ==3) {$questname = "Your Villages Name"; }
                                elseif($quest ==4) {$questname = "Other Players"; }
                                elseif($quest ==5) {$questname = "Two Building Order"; }
                                elseif($quest ==6) {$questname = "Messages"; }
                                elseif($quest ==7) {$questname = "Huge Army!"; }
                                elseif($quest ==8) {$questname = "Everything to 1!"; }
                                elseif($quest ==9) {$questname = "Dove of Peace"; }
                                elseif($quest ==10) {$questname = "Cranny"; }
                                elseif($quest ==11) {$questname = "To Two!"; }
                                elseif($quest ==12) {$questname = "Instruction"; }
                                elseif($quest ==13) {$questname = "Main Building"; }
                                elseif($quest ==14) {$questname = "Advanced!" ;}
                                elseif($quest ==15) {$questname = "Weapons or Dough"; }
                                elseif($quest ==16) {$questname = "Military: Rally Point"; }
                                elseif($quest ==17) {$questname = "Military: Barracks"; }
                                elseif($quest ==18) {$questname = "Military: Train 2 Troops"; }
                                elseif($quest ==19) {$questname = "Economy: Granary"; }
                                elseif($quest ==20) {$questname = "Economy: Warehouse"; }
                                elseif($quest ==21) {$questname = "Economy: Marketplace"; }
                                elseif($quest ==22) {$questname = "Everything to 2!"; }
                                elseif($quest ==28) {$questname = "Alliance : Join to one"; }
                                elseif($quest ==29) {$questname = "Main Building to 5"; }
                                elseif($quest ==30) {$questname = "Granary to Level 3"; }
                                elseif($quest ==31) {$questname = "Warehouse to Level 7"; }
                                elseif($quest ==32) {$questname = "Everything to 5!"; }
                                elseif($quest ==33) {$questname = "Palace or Residence"; }
                                elseif($quest ==34) {$questname = "3 settlers"; }
                                elseif($quest ==35) {$questname = "New Village"; }
                                elseif($quest ==36) {$questname = "Build a Wall/Palisade"; }
                                elseif($quest >=37) {$questname = "Finish"; }
                                else { $questname = "Unknown"; }
                                echo $quest." - ".$questname;
                          ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" class="empty"></td>
                    </tr>

                    <?php
                        if($_SESSION['access'] == ADMIN) {
                            echo '<tr><td colspan="2"><a href="?p=editUser&uid='.$user['id'].'">&raquo; Edit User</a></td></tr>';
                        }
                        if($_SESSION['access'] == ADMIN) {
                            echo '<tr><td colspan="2"><a class="rn3" href="?p=deletion&uid='.$user['id'].'">&raquo; Delete User</a></td></tr>';
                        }
                  ?>

                    <tr><td colspan="2"><a href="?p=ban&uid=<?php echo $user['id'];?>"><?php echo ADM_BAN_USER_2; ?></a></td></tr>
					<tr><td colspan="2"><a href="?p=Newmessage&uid=<?php echo $user['id'];?>"><?php echo ADM_SEND_MESSAGE_2; ?></a></td></tr>
					<?php if($_SESSION['access'] == ADMIN) { ?>
					<tr><td colspan="2"><a href="?p=editPlus&uid=<?php echo $user['id'];?>"><?php echo ADM_EDIT_PLUS_RES_BONUS; ?></a></td></tr>
					<tr><td colspan="2"><a href="?p=editSitter&uid=<?php echo $user['id'];?>"><?php echo ADM_EDIT_SITTERS_2; ?></a></td></tr>
					<tr><td colspan="2"><a href="?p=editProtection&uid=<?php echo $user['id'];?>"><?php echo ADM_EDIT_PROTECTION; ?></a></td></tr>
					<tr><td colspan="2"><a href="?p=editPassword&uid=<?php echo $user['id'];?>"><?php echo ADM_EDIT_PASSWORD; ?></a></td></tr>
					<tr><td colspan="2"><a href="?p=editOverall&uid=<?php echo $user['id'];?>"><?php echo ADM_EDIT_OVERALL_OFF_DEF; ?></a></td></tr>
					<tr><td colspan="2"><a href="?p=editWeek&uid=<?php echo $user['id'];?>"><?php echo ADM_EDIT_WEEKLY_OFF_DEF_RAID; ?></a></td></tr>
					<?php } ?>
					<tr><td colspan="2"><a href="?p=userlogin&uid=<?php echo $user['id'];?>"><?php echo ADM_USER_LOGIN_LOG; ?></a></td></tr>
					<tr><td colspan="2"><a href="?p=userillegallog&uid=<?php echo $user['id'];?>"><?php echo ADM_USER_ILLEGAL_LOG; ?></a></td></tr>
                    <tr>
                        <td colspan="2" class="desc2">
                            <div class="desc2div">
								<center><?php echo nl2br($profiel[0]?? '');?></center>
						    </div>
                        </td>
                    </tr>
                </table>
            <td class="desc1"><div class="desc1div">
                <center><?php echo nl2br($profiel[1]?? '');?></center>
            </div></td>
        </tr>
    </tbody>
</table>