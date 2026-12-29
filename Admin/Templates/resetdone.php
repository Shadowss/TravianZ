<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : resetdone.tpl                                             ##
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
unset($_SESSION['admin_username'], $_SESSION['sessid']);

// Set this to match the password you set in resetServer.php
$mh_password = '123456';
?>
<style>
.reset-wrap{max-width:720px;margin:20px auto;font-family:inherit;padding:0 10px;box-sizing:border-box}
.reset-card{background:var(--card);border:1px solid var(--line);border-radius:8px;overflow:hidden;box-shadow:none}
.reset-head{background:var(--sub);color:var(--ink);padding:12px 16px;display:flex;align-items:center;gap:8px}
.reset-head h2{margin:0;font-size:16px;font-weight:bold}
.reset-body{padding:24px 20px 18px;text-align:center;color:var(--ink);font-size:14px;line-height:1.6}
.reset-success{background:var(--sub);border:1px solid var(--accent);border-left:4px solid var(--accent);padding:14px;margin:0 auto 16px;max-width:520px;border-radius:4px;color:var(--accent);text-align:left}
.reset-success strong{display:block;margin-bottom:4px;font-size:14px}
.reset-info{background:var(--sub);border:1px solid var(--line);border-radius:6px;display:inline-block;padding:12px 20px;margin:15px 0}
.reset-info code{font-size:18px;font-weight:bold;color:var(--danger);letter-spacing:normal}
.reset-foot{display:flex;justify-content:center;align-items:center;padding:14px 16px;background:var(--sub);border-top:1px solid var(--line);gap:10px}
.btn{padding:7px 16px;border-radius:4px;font-size:14px;font-weight:bold;cursor:pointer;border:1px solid transparent;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:all 0.15s}
.btn-login{background:var(--accent);color:#fff;border-color:var(--accent)}
.btn-login:hover{background:var(--accent)}
.btn-back{background:var(--sub);color:var(--ink);border-color:var(--line)}
.btn-back:hover{background:var(--sub)}
@media (max-width:600px){
  .reset-foot{flex-direction:column}
  .btn{width:100%;justify-content:center}
}
</style>

<div class="reset-wrap">
  <div class="reset-card">
    <div class="reset-head">
      <h2><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#check-circle"/></svg> Server Reset Complete</h2>
    </div>
    
    <div class="reset-body">
      <div class="reset-success">
        <strong>SUCCESS!</strong>
        The server has been reset and is ready for a new round.
      </div>
      
      <p>All game data has been deleted: players, villages, alliances, reports, and messages.<br>
      Admin sessions have been terminated automatically.</p>

      <div class="reset-info">
        <span style="color:var(--ink);">Multihunter account password:</span><br>
        <code><?php echo htmlspecialchars($mh_password); ?></code>
      </div>

      <p style="color:var(--danger);font-size:14px;margin-top:10px;">
        IMPORTANT: Change this password immediately after your first login!
      </p>
    </div>
    
    <div class="reset-foot">
      <a href="../login.php" class="btn btn-login">Go to Login »</a>
      <a href="admin.php" class="btn btn-back">« Back to Admin</a>
    </div>
  </div>
</div>