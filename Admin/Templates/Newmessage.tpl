<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : Newmessage.tpl 	    	                               ##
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
error_reporting(E_ALL ^ E_NOTICE);
$id = (int)$_GET['uid'];
if($id){
$user = $database->getUserArray($id,1);
?>
<style>
.msg-wrap{font-family:inherit;max-width:720px;margin:12px auto}
.msg-card{background:var(--card);border:1px solid var(--line);border-radius:12px;box-shadow:none;overflow:hidden}
.msg-head{background:var(--sub);color:var(--ink);padding:14px 18px;display:flex;align-items:center;justify-content:space-between}
.msg-head h4{margin:0;font-size:15px;font-weight:600}
.msg-head a{color:var(--accent);text-decoration:none}
.msg-head a:hover{color:var(--ink)}
.msg-body{padding:18px}
.msg-row{display:grid;grid-template-columns:120px 1fr;gap:12px;align-items:center;margin-bottom:12px}
.msg-label{font-size:14px;color:var(--soft);text-transform:none;font-weight:600}
.msg-input,.msg-text{width:100%;padding:9px 12px;border:1px solid var(--line);border-radius:8px;font-size:14px;font-family:inherit;box-sizing:border-box;transition:.15s}
.msg-input:focus,.msg-text:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px var(--ring)}
.msg-text{min-height:220px;resize:vertical;line-height:1.5}
.msg-meta{display:flex;gap:16px;font-size:14px;color:var(--soft);margin:-4px 0 14px 132px}
.msg-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:16px;padding-top:14px;border-top:1px solid var(--line)}
.btn-primary{background:var(--accent);color:#fff;border:0;padding:9px 18px;border-radius:8px;font-weight:600;cursor:pointer;font-size:14px}
.btn-primary:hover{background:var(--accent)}
.btn-ghost{background:var(--sub);color:var(--ink);border:0;padding:9px 14px;border-radius:8px;text-decoration:none;font-size:14px}
.alert-ok{background:var(--sub);color:var(--accent);padding:10px 12px;border-radius:8px;margin-bottom:12px;font-size:14px;border:1px solid var(--accent)}
@media(max-width:600px){.msg-row{grid-template-columns:1fr}.msg-meta{margin-left:0}}
</style>

<div class="msg-wrap">
  <?php if(isset($_GET['msg'])){ echo '<div class="alert-ok"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#check-circle"/></svg> Message sent successfully</div>'; } ?>
  
  <div class="msg-card">
    <div class="msg-head">
      <h4><?php echo ADM_NEW_MESSAGE; ?></h4>
      <div><?php echo ADM_TO; ?><a href="admin.php?p=player&uid=<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['username']); ?></a></div>
    </div>
    
    <form method="post" action="../GameEngine/Admin/Mods/sendMessage.php" name="msg">
      <?php echo csrf_field(); ?>
      <div class="msg-body">
        <input type="hidden" name="uid" value="<?php echo $id; ?>">
        
        <div class="msg-row">
          <div class="msg-label"><?php echo ADM_RECIPIENT; ?></div>
          <div><strong style="color:var(--ink)"><?php echo htmlspecialchars($user['username']); ?></strong> (UID <?php echo $id; ?>)</div>
        </div>
        
        <div class="msg-row">
          <div class="msg-label"><?php echo ADM_SUBJECT_2; ?></div>
          <input class="msg-input" type="text" name="topic" maxlength="35" value="Message From Admin" required>
        </div>
        
        <div class="msg-meta">
          <span><?php echo date('d.m.Y'); ?></span>
          <span><?php echo date('H:i:s'); ?></span>
        </div>
        
        <div class="msg-row" style="align-items:start">
          <div class="msg-label" style="padding-top:8px"><?php echo ADM_MESSAGE; ?></div>
          <textarea class="msg-text" name="message" required placeholder="<?php echo ADM_WRITE_YOUR_MESSAGE_HERE; ?>"></textarea>
        </div>
        
        <div class="msg-actions">
          <a href="javascript:history.go(-1)" class="btn-ghost"><?php echo ADM_CANCEL; ?></a>
          <button type="submit" name="s1" class="btn-primary"><?php echo ADM_SEND_MESSAGE; ?></button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php } else { ?>
<div style="font-family:inherit;padding:30px;text-align:center;color:var(--soft)"><?php echo ADM_PLAYER_NOT_FOUND; ?><a href="javascript:history.go(-1)" style="color:var(--accent)"><?php echo ADM_GO_BACK; ?></a>
</div>
<?php } ?>