<style>
#member{width:100%;border-collapse:separate;border-spacing:0;background:var(--card);border:1px solid var(--line);border-radius:10px;overflow:hidden;box-shadow:none;margin-top:10px;font-family:inherit}
#member thead th{background:var(--sub) !important;color:var(--ink);padding:6px 10px;font-weight:600;text-align:left;font-size:14px;position:relative}
#member thead th .edit-icon{float:right;display:inline-flex;opacity:.9;transition:.15s}
#member thead th .edit-icon:hover{opacity:1}
#member thead th .edit-icon svg{width:14px;height:14px;stroke:var(--ink);stroke-width:2;fill:none;stroke-linecap:round;stroke-linejoin:round}
#member thead th .edit-icon:hover svg{stroke:var(--ink)}
#member tbody td{padding:3px 8px;border-bottom:1px solid var(--line);font-size:14px;color:var(--ink);vertical-align:middle;line-height:1.2}
#member tbody tr:last-child td{border-bottom:0}
#member tbody tr:hover td{background:var(--sub)}
#member td:first-child{width:35%;color:var(--soft);font-weight:500}

.badge{display:inline-block;padding:1px 6px;border-radius:5px;font-size:13px;font-weight:600;line-height:1.1}
.badge-banned{background:var(--danger-soft);color:var(--danger)}
.badge-user{background:var(--sub);color:var(--ink)}
.badge-mh{background:var(--warn-soft);color:var(--warn)}
.badge-admin{background:var(--accent-soft);color:var(--accent);font-weight:700}
.badge-on{background:var(--accent-soft);color:var(--accent)}
.badge-off{background:var(--sub);color:var(--soft)}

.gold-val{display:flex;align-items:center;gap:5px;font-weight:600;color:var(--warn)}
.gold-val img{width:14px;height:14px}

.status-icon{display:inline-flex;vertical-align:middle;margin-right:4px}
.status-icon svg{width:14px;height:14px;stroke-width:2;fill:none;stroke-linecap:round;stroke-linejoin:round}
.status-ok svg{stroke:var(--accent)}
.status-no svg{stroke:var(--danger)}
</style>

<table id="member">
<thead>
	<tr>
		<th colspan="2">
			Additional Information 

			<?php if($_SESSION['access'] == ADMIN) { ?>
				<a href='admin.php?p=editAdditional&uid=<?php echo $id; ?>' class="edit-icon" title="<?php echo ADM_EDIT_PLAYER_ADDITIONAL_INFO; ?>">
					<svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
				</a>
			<?php } ?>

		</th>
	</tr>
</thead>
	<tbody>
		<tr>
			<td><?php echo ADM_ACCESS; ?></td>
			<td>
				<?php
				if($user['access'] == 0) echo '<span class="badge badge-banned">Banned</span>';
				else if($user['access'] == 2) echo '<span class="badge badge-user">Normal user</span>';
				else if($user['access'] == 8) echo '<span class="badge badge-mh">Multihunter</span>';
				else if($user['access'] == 9) echo '<span class="badge badge-admin">Administrator</span>';
				?>
			</td>
		</tr>
		<tr>
			<td><?php echo ADM_VACATION_MODE; ?></td>
			<td><?php echo $user['vac_mode'] ? '<span class="badge badge-on">Enabled</span>' : '<span class="badge badge-off">Disabled</span>'; ?></td>
		</tr>
		<tr>
			<td><?php echo ADMIN_GOLD; ?></td>
			<td><span class="gold-val"><img src="../img/admin/gold.gif"> <?php echo $user['gold']; ?></span></td>
		</tr>
		<tr>
			<td><?php echo ADM_SITTER_1_2; ?></td>
			<td><?php echo $user['sit1'] >= 1 ? '<a href="admin.php?p=player&uid='.$user['sit1'].'">'.htmlspecialchars($database->getUserField($user['sit1'],"username",0)).'</a>' : '<span style="color:var(--soft)">No Sitter</span>'; ?></td>
		</tr>
		<tr>
			<td><?php echo ADM_SITTER_2_2; ?></td>
			<td><?php echo $user['sit2'] >= 1 ? '<a href="admin.php?p=player&uid='.$user['sit2'].'">'.htmlspecialchars($database->getUserField($user['sit2'],"username",0)).'</a>' : '<span style="color:var(--soft)">No Sitter</span>'; ?></td>
		</tr>
		<tr>
			<td><?php echo ADM_BEGINNERS_PROTECTION; ?></td>
			<td>
				<?php
				$datetime = $user['protect']; $now = time();
				if($datetime==0 || $datetime <= $now){
					echo '<span class="status-icon status-no"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6M9 9l6 6"/></svg></span> <span style="color:var(--danger);font-weight:600">No Protection</span>';
				}else{
					$tsdiffact = $datetime - $now;
					$timetoecho = \App\Utils\DateTime::getTimeFormat($tsdiffact);
					echo '<span class="status-icon status-ok" title="Ends: '.date('d.m.Y H:i',$user['protect']+3600*2).'"><svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg></span> <span style="color:var(--accent);font-weight:600">'.$timetoecho.'</span>';
				}
				?>
			</td>
		</tr>
		<tr><td><?php echo ADM_CULTURE_POINTS_2; ?></td><td><?php echo number_format($user['cp'],0,',','.');?></td></tr>
		<tr><td><?php echo ADM_LAST_ACTIVITY; ?></td><td><?php echo date('d.m.Y H:i',$user['timestamp']+3600*2);?></td></tr>
		<tr><td><?php echo ADM_ATTACK_POINTS_THIS_WEEK; ?></td><td><?php echo $user['ap'];?></td></tr>
		<tr><td><?php echo ADM_DEFENCE_POINTS_THIS_WEEK; ?></td><td><?php echo $user['dp'];?></td></tr>
		<tr><td><?php echo ADM_RESOURCES_RAIDED_THIS_WEEK; ?></td><td><?php echo number_format($user['RR'],0,',','.');?></td></tr>
		<tr><td><?php echo ADM_TOTAL_ATTACK_POINTS; ?></td><td><b><?php echo number_format($user['apall'],0,',','.');?></b></td></tr>
		<tr><td><?php echo ADM_TOTAL_DEFENCE_POINTS; ?></td><td><b><?php echo number_format($user['dpall'],0,',','.');?></b></td></tr>
	</tbody>
</table>