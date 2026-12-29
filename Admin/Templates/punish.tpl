<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : punish.tpl 		                       			       ##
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

$active = $admin->getUserActive();
?>
<style>
.punish-box{
  width:100%;
  max-width:none; /* asta era problema */
  border-collapse:separate;
  border-spacing:0;
  background:var(--card);
  border:1px solid var(--line);
  border-radius:10px;
  overflow:hidden;
  box-shadow:none;
  font-family:inherit;
  margin-bottom:12px; /* spațiu între ele */
}
.punish-box th{
  background:var(--sub) !important;
  color:var(--ink);
  padding:8px 12px;
  font-weight:600;
  text-align:center;
  font-size:14px
}
.punish-box td{padding:8px 10px;border-bottom:1px solid var(--line);font-size:14px}
.punish-box tr:last-child td{border-bottom:0}
.punish-row{display:flex;align-items:center;justify-content:space-between;gap:8px}
.punish-box select{padding:4px 8px;font-size:14px;border:1px solid var(--line);border-radius:6px;background:var(--card);flex:1}
.punish-box label{display:flex;align-items:center;gap:6px;cursor:pointer;flex:1}
.btn-ok{padding:4px 12px;font-size:14px;font-weight:600;color:#fff;background:var(--accent);border:0;border-radius:6px;cursor:pointer;box-shadow:none;text-transform:none}
.btn-ok:hover{filter:brightness(1.05)}
</style>

<table class="punish-box">
	<thead><tr><th><?php echo ADM_PUNISH_PLAYER; ?></th></tr></thead>
	<tbody>
		<tr><td>
			<form method="post" action="admin.php" style="margin:0">
				<?php echo csrf_field(); ?>
				<input type="hidden" name="action" value="punish">
				<input type="hidden" name="uid" value="<?php echo $user['id'];?>">
				<input type="hidden" name="admid" value="<?php echo $_SESSION['id']; ?>">
				<div class="punish-row">
					<select name="punish">
						<option value="10" selected>10%</option>
						<option value="20">20%</option>
						<option value="30">30%</option>
						<option value="40">40%</option>
						<option value="50">50%</option>
						<option value="60">60%</option>
						<option value="70">70%</option>
						<option value="80">80%</option>
						<option value="90">90%</option>
						<option value="100">100%</option>
					</select>
					<button type="submit" class="btn-ok"><?php echo ADM_OK; ?></button>
				</div>
			</form>
		</td></tr>
		
		<tr><td>
			<form method="post" action="admin.php" style="margin:0">
				<?php echo csrf_field(); ?>
				<input type="hidden" name="action" value="punish">
				<input type="hidden" name="uid" value="<?php echo $user['id'];?>">
				<input type="hidden" name="admid" value="<?php echo $_SESSION['id']; ?>">
				<div class="punish-row">
					<label><input type="checkbox" name="del_troop" value="1"> <span style="text-decoration:line-through;color:var(--soft)"><?php echo ADM_DELETE_TROOPS; ?></span></label>
					<button type="submit" class="btn-ok"><?php echo ADM_OK; ?></button>
				</div>
			</form>
		</td></tr>
		
		<tr><td>
			<form method="post" action="admin.php" style="margin:0">
				<?php echo csrf_field(); ?>
				<input type="hidden" name="action" value="punish">
				<input type="hidden" name="uid" value="<?php echo $user['id'];?>">
				<input type="hidden" name="admid" value="<?php echo $_SESSION['id']; ?>">
				<div class="punish-row">
					<label><input type="checkbox" name="clean_ware" value="1"><?php echo ADM_EMPTY_WAREHOUSES; ?></label>
					<button type="submit" class="btn-ok"><?php echo ADM_OK; ?></button>
				</div>
			</form>
		</td></tr>
	</tbody>
</table>