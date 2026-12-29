<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : editPassword.tpl                                          ##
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

if(isset($_GET['uid'])) {
    $uid = (int)$_GET['uid'];
    $user = mysqli_fetch_assoc(mysqli_query($GLOBALS["link"], "SELECT id, username, email FROM ".TB_PREFIX."users WHERE id = $uid"));
    if(!$user){ include("404.tpl"); return; }
?>
<style>
.pw-wrap{max-width:600px;margin:0 auto;font-family:inherit;}
.pw-head{background:var(--sub);color:var(--ink);border-radius:6px;padding:16px 20px;margin-bottom:14px;display:flex;align-items:center;gap:12px;}
.pw-head .icon{font-size:28px;background:var(--sub);width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;}
.pw-head h2{margin:0;font-size:18px;}
.pw-head h2 a{color:var(--ink);text-decoration:none;}
.pw-head .sub{font-size:14px;opacity:.85;margin-top:2px;}

.card{background:var(--card);border:1px solid var(--line);border-radius:6px;box-shadow:none;overflow:hidden;}
.card .body{padding:20px;}
.warning{background:var(--sub);border:1px solid var(--danger);border-radius:5px;padding:10px 12px;font-size:14px;color:var(--danger);margin-bottom:16px;display:flex;gap:8px;align-items:flex-start;}

.form-group{margin-bottom:16px;}
.form-group label{display:block;font-size:14px;font-weight:600;color:var(--ink);margin-bottom:6px;}
.input-wrap{position:relative;display:flex;align-items:center;}
.input-wrap input{width:100%;padding:10px 40px 10px 12px;border:1px solid var(--line);border-radius:5px;font-size:14px;font-family:monospace;box-sizing:border-box;}
.input-wrap input:focus{border-color:var(--danger);outline:none;box-shadow:0 0 0 3px var(--ring);}
.toggle-eye{position:absolute;right:8px;background:none;border:none;cursor:pointer;font-size:18px;color:var(--soft);padding:4px;}
.btn-gen{background:var(--sub);border:1px solid var(--line);color:var(--ink);padding:6px 12px;border-radius:4px;font-size:14px;cursor:pointer;margin-top:6px;}
.btn-gen:hover{background:var(--sub);}

.actions{display:flex;justify-content:space-between;align-items:center;margin-top:20px;padding-top:14px;border-top:1px solid var(--line);}
.btn-back{background:var(--sub);border:1px solid var(--line);color:var(--accent);padding:9px 18px;border-radius:5px;font-size:14px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}
.btn-back:hover{background:var(--sub);}
.btn-save{background:var(--danger);border:1px solid var(--danger);color:#fff;padding:9px 20px;border-radius:5px;font-size:14px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;box-shadow:none;}
.btn-save:hover{filter:brightness(1.05);}
</style>
<script>
function togglePw(){
    const i = document.getElementById('newpw');
    i.type = i.type === 'password' ? 'text' : 'password';
}
function genPw(){
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789!@#';
    let pw = '';
    for(let i=0;i<12;i++) pw += chars.charAt(Math.floor(Math.random()*chars.length));
    document.getElementById('newpw').value = pw;
    document.getElementById('newpw').type = 'text';
}
</script>

<div class="pw-wrap">
    <div class="pw-head">
        <div class="icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#lock-key"/></svg></div>
        <div>
            <h2><?php echo ADM_CHANGE_PASSWORD; ?><a href="admin.php?p=player&uid=<?php echo $user['id'];?>"><?php echo htmlspecialchars($user['username']);?></a></h2>
            <div class="sub">UID: <?php echo $uid; ?> • <?php echo htmlspecialchars($user['email']); ?></div>
        </div>
    </div>

    <form action="../GameEngine/Admin/Mods/editPassword.php" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="admid" value="<?php echo $_SESSION['id']; ?>">
        <input type="hidden" name="uid" value="<?php echo $uid; ?>">

        <div class="card">
            <div class="body">
                <div class="warning">
                    <span><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#warning"/></svg></span>
                    <div><b><?php echo ADM_WARNING; ?></b><?php echo ADM_THE_PASSWORD_IS_CHANGED_INSTANTLY_THE_PLAYER; ?></div>
                </div>

                <div class="form-group">
                    <label for="newpw"><?php echo ADM_NEW_PASSWORD; ?></label>
                    <div class="input-wrap">
                        <input type="text" id="newpw" name="newpw" value="" placeholder="<?php echo ADM_INTRODU_PAROLA_NOU; ?>" autocomplete="new-password" required>
                        <button type="button" class="toggle-eye" onclick="togglePw()" title="<?php echo ADM_SHOW_HIDE; ?>"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#eye"/></svg></button>
                    </div>
                    <button type="button" class="btn-gen" onclick="genPw()"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#dice-five"/></svg> <?php echo ADM_GENERATE_SECURE_PASSWORD; ?></button>
                </div>
            </div>
        </div>

        <div class="actions">
            <a href="admin.php?p=player&uid=<?php echo $uid;?>" class="btn-back"><?php echo ADM_BACK; ?></a>
            <button type="submit" class="btn-save"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#lock-key"/></svg> <?php echo ADM_CHANGE_PASSWORD_2; ?></button>
        </div>
    </form>
</div>
<?php
} else {
    include("404.tpl");
}
?>