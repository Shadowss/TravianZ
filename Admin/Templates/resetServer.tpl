<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : resetServer.tpl 			                               ##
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
?>
<style>
.reset-wrap{max-width:720px;margin:20px auto;font-family:inherit;padding:0 10px;box-sizing:border-box}
.reset-card{background:var(--card);border:1px solid var(--line);border-radius:8px;overflow:hidden;box-shadow:none}
.reset-head{background:var(--sub);color:var(--ink);padding:12px 16px;display:flex;align-items:center;gap:8px}
.reset-head h2{margin:0;font-size:16px;font-weight:bold}
.reset-body{padding:24px 20px 10px;text-align:center;color:var(--ink);font-size:14px;line-height:1.6}
.reset-warning{background:var(--sub);border:1px solid var(--danger);border-left:4px solid var(--danger);padding:14px;margin:0 auto 16px;max-width:520px;border-radius:4px;color:var(--danger);text-align:left}
.reset-warning strong{display:block;margin-bottom:4px;font-size:14px}
.reset-option{padding:0 20px 18px;text-align:left;background:var(--card)} /* DOAR ASTA E NOU */
.reset-option label{font-size:14px;color:var(--ink);cursor:pointer}
.reset-option input{margin-right:6px;vertical-align:-1px}
.reset-foot{display:flex;justify-content:space-between;align-items:center;padding:14px 16px;background:var(--sub);border-top:1px solid var(--line);gap:10px}
.btn{padding:7px 16px;border-radius:4px;font-size:14px;font-weight:bold;cursor:pointer;border:1px solid transparent;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:all 0.15s}
.btn-back{background:var(--sub);color:var(--ink);border-color:var(--line)}
.btn-back:hover{background:var(--sub)}
.btn-reset{background:var(--danger);color:#fff;border-color:var(--accent)}
.btn-reset:hover{background:var(--danger)}
.btn:disabled{opacity:0.6;cursor:not-allowed}
.reset-loader{display:none;padding:30px 20px;text-align:center}
.reset-loader .spinner{width:28px;height:28px;border:3px solid var(--line);border-top:3px solid var(--danger);border-radius:50%;animation:spin 1s linear infinite;margin:0 auto 12px}
@keyframes spin{0%{transform:rotate(0deg)}100%{transform:rotate(360deg)}}
@media (max-width:600px){
  .reset-foot{flex-direction:column-reverse}
  .btn{width:100%;justify-content:center}
}
</style>

<form action="Templates/resetServer.php" method="post" id="resetForm">
<div class="reset-wrap">
  <div class="reset-card">
    <div class="reset-head">
      <h2><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#warning"/></svg> <?php echo ADM_SERVER_RESETTING; ?></h2>
    </div>
    
    <div class="reset-body" id="txtreset">
      <div class="reset-warning">
        <strong><?php echo ADM_WARNING_IRREVERSIBLE_ACTION; ?></strong><?php echo ADM_THIS_OPERATION_WILL_DELETE_ALL_DATA_PLAYERS; ?></div>
      <p><?php echo ADM_THIS_SERVER_WILL_BE_RESET_TO_CREATE_NEW_GAME; ?><br><?php echo ADM_CLICK_BUTTON; ?><b><?php echo ADM_RESET; ?></b><?php echo ADM_TO_PROCEED; ?></p>
    </div>
<!-- BIFA MUTATA AICI, IN AFARA reset-body -->
    <div class="reset-option">
       <label>
        <input type="checkbox" name="keep_admin" value="1" checked>
Keep Admin accout (<?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?>) after reset
      </label>
    </div>
</br></br>
    <div class="reset-loader" id="resetLoader">
      <div class="spinner"></div>
      <div><?php echo ADM_PLEASE_WAIT_WHILE_THE_SERVER_IS_BEING_RESET; ?></div>
    </div>
    
    <div class="reset-foot" id="hideobj">
      <button type="button" class="btn btn-back" onclick="go_url('../Admin/admin.php')"><?php echo ADM_BACK_2; ?></button>
      <button type="button" class="btn btn-reset" onclick="go_proceed()"><?php echo ADM_RESET_SERVER; ?></button>
    </div>
  </div>
</div>
</form>

<script type="text/javascript">
function go_proceed() {
    if(!confirm('ARE YOU SURE? All data will be deleted permanently!')) return;
    
    document.getElementById("txtreset").style.display = 'none';
    document.querySelector('.reset-option').style.display = 'none';
    document.getElementById("hideobj").style.display = 'none';
    document.getElementById("resetLoader").style.display = 'block';
    
    setTimeout(function(){
        document.getElementById('resetForm').submit();
    }, 800);
}
</script>