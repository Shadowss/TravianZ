<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : addUsers.tpl                                              ##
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

if($_SESSION['access'] < ADMIN) die("Access Denied!");
$id = $_SESSION['id'];

$baseName = "Farm"; $amount = 20; $villages = 5; $mode = "many_accounts";
$errorMsg = ""; $successMsg = "";

if(isset($_GET['e'])) {
    $baseName = $_GET['bn']??$baseName;
    $amount   = $_GET['am']??$amount;
    $villages = $_GET['vi']??$villages;
    $mode     = $_GET['mo']??$mode;
    switch ($_GET['e']) {
        case 'BN2S': $errorMsg = "Base Name too short (minimum 4 characters)"; break;
        case 'BN2L': $errorMsg = "Base Name too long (maximum 20 characters)"; break;
        case 'AMLO': $errorMsg = "Minimum 1 account"; break;
        case 'AMHI': $errorMsg = "Maximum 200 accounts"; break;
        case 'VILO': $errorMsg = "Minimum 1 village"; break;
        case 'VIHI': $errorMsg = "Maximum 200 villages"; break;
        default: $errorMsg = "Unknown error";
    }
}
elseif(isset($_GET['g']) && $_GET['g']=='OK'){
    $baseName = $_GET['bn']; $mode = $_GET['mo']; $skipped=(int)$_GET['sk']; $bp=(int)$_GET['bp'];
    $tribe = [0=>RANDOM,1=>TRIBE1,2=>TRIBE2,3=>TRIBE3,6=>TRIBE6,7=>TRIBE7,8=>TRIBE8,9=>TRIBE9][$_GET['tr']]??'Unknown';
    
    if($mode==='many_accounts'){
        $amount=(int)$_GET['am'];
        $successMsg = "Created <b>$amount</b> accounts with base <b>$baseName</b>";
    } else {
        $villages=(int)$_GET['vi'];
        $successMsg = "Created account <b>$baseName</b> with <b>$villages</b> villages";
    }
    $successMsg .= "<br>Protection: ".($bp?"<span style='color:#27ae60'>YES</span>":"<span style='color:#c0392b'>NO</span>")." | Tribe: <b>$tribe</b>";
    if($skipped>0) $successMsg .= "<br><span style='color:#e67e22'>$skipped existing names - skipped</span>";
}
?>
<style>
.add-wrap{max-width:520px;margin:14px auto;font-family:inherit;color:var(--ink)}
.add-head h2{margin:0 0 8px;font-size:15px;display:flex;align-items:center;gap:5px;color:var(--ink)}
.add-card{background:var(--card);border:1px solid var(--line);border-radius:5px;overflow:hidden;color:var(--ink)}
.add-top{padding:10px;background:var(--sub);border-bottom:1px solid var(--line);text-align:center;color:var(--ink)}
.warn-red{color:var(--danger);font-weight:bold;font-size:13px;margin:2px 0}
.warn-blue{color:var(--accent);font-size:13px;line-height:1.2}
.add-form{padding:14px;background:var(--card);color:var(--ink)}
.mode-box{display:flex;gap:5px;margin-bottom:10px}
.mode-box label{flex:1;cursor:pointer}
.mode-box input{display:none}
.mode-box span{display:block;text-align:center;padding:5px;border:1px solid var(--line);border-radius:3px;background:var(--sub);font-size:13px;font-weight:bold;color:var(--ink)}
.mode-box input:checked+span{background:var(--sub);color:var(--ink);border-color:var(--line)}
.examples{font-size:13px;color:var(--ink);background:var(--sub);border:1px dashed var(--line);padding:5px;margin:6px 0 10px;border-radius:3px;line-height:1.25}
.row{display:flex;align-items:center;margin-bottom:8px;gap:8px}
.row label{width:110px;font-size:13px;font-weight:bold;color:var(--ink)}
.row input[type=text]{width:150px;padding:4px;border:1px solid var(--line);border-radius:3px;font-size:14px;background:var(--card);color:var(--ink)}
.hint{font-size:13px;color:var(--ink);margin-left:118px;margin-top:-5px;margin-bottom:6px}
.check{margin:10px 0 12px;font-size:13px;color:var(--ink)}
.check label{display:flex;align-items:center;gap:5px}

/* TRIBES VERTICAL */
.tribe-wrap{margin-top:8px;}
.tribe-title{font-size:13px;font-weight:bold;margin-bottom:4px;color:var(--ink)}
.tribe-grid{display:flex;flex-direction:column;gap:4px;width:140px;}
.tribe-grid label{display:flex;align-items:center;gap:6px;padding:4px 6px;border:1px solid var(--line);border-radius:3px;background:var(--card);cursor:pointer;min-height:24px;font-size:13px;color:var(--ink)}
.tribe-grid label:hover{background:var(--sub);}
.tribe-grid input{width:12px;height:12px;margin:0;}
.tribe-icon{font-size:14px;line-height:1;}
.tribe-text{font-size:13px;color:var(--ink);line-height:1;}

.submit{text-align:center;margin-top:12px}
.submit button{background:var(--accent);color:#fff;border:0;padding:7px 22px;border-radius:4px;font-weight:bold;cursor:pointer;font-size:14px}
.submit button:hover{background:var(--accent)}
.alert{padding:6px 8px;border-radius:3px;margin-bottom:8px;font-size:13px}
.alert-err{background:var(--sub);border:1px solid var(--danger);color:var(--danger)}
.alert-ok{background:var(--sub);border:1px solid var(--accent);color:var(--accent)}
.block-off{opacity:.4;pointer-events:none}
</style>

<div class="add-wrap">
  <div class="add-head"><h2><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#user"/></svg> <?php echo ADM_CREATE_USERS; ?></h2></div>
  
  <div class="add-card">
    <div class="add-top">
      <div class="warn-red"><?php echo ADM_SUBMITTING_THIS_FORM_WILL_CREATE_NEW_USERS_A; ?></div>
      <div class="warn-blue"><?php echo ADM_INCLUDES_RESOURCES_MAIN_BUILDING_RALLY_POINT; ?></div>
    </div>

    <form action="../GameEngine/Admin/Mods/addUsers.php" method="POST" class="add-form">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="id" value="<?php echo $id;?>">

      <?php if($errorMsg){?><div class="alert alert-err"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#x-circle"/></svg> <?php echo $errorMsg;?></div><?php }?>
      <?php if($successMsg){?><div class="alert alert-ok"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#check-circle"/></svg> <?php echo $successMsg;?></div><?php }?>

      <div class="mode-box">
        <label><input type="radio" name="mode" value="many_accounts" <?php echo $mode=='many_accounts'?'checked':'';?>><span><?php echo ADM_MANY_ACCOUNTS_1_VILLAGE; ?></span></label>
        <label><input type="radio" name="mode" value="single_with_villages" <?php echo $mode=='single_with_villages'?'checked':'';?>><span><?php echo ADM_1_ACCOUNT_MANY_VILLAGES; ?></span></label>
      </div>

      <div class="examples">
        <b><?php echo ADM_BASE_NAME; ?></b><?php echo ADM_4_20_CHARACTERS_EX_FARM_5_FARM1_FARM5_SINGLE; ?><br>
        <b><?php echo ADM_WARNING_2; ?></b><?php echo ADM_LARGE_VALUES_MAY_FREEZE_THE_SERVER; ?></div>

      <div class="row">
        <label><?php echo ADM_BASE_NAME; ?></label>
        <input type="text" name="users_base_name" value="<?php echo htmlspecialchars($baseName);?>" maxlength="20">
      </div>

      <div class="row" id="accRow">
        <label><?php echo ADM_HOW_MANY_ACCOUNTS; ?></label>
        <input type="text" name="users_amount" value="<?php echo htmlspecialchars($amount);?>" maxlength="4">
      </div>
      <div class="hint">1 - 200</div>

      <div class="row" id="vilRow">
        <label><?php echo ADM_HOW_MANY_VILLAGES; ?></label>
        <input type="text" name="villages_amount" value="<?php echo htmlspecialchars($villages);?>" maxlength="4">
      </div>
      <div class="hint"><?php echo ADM_1_200_SINGLE_ONLY; ?></div>

      <div class="check">
        <label><input type="checkbox" name="users_protection" checked><?php echo ADM_ENABLE_BEGINNER_PROTECTION; ?></label>
      </div>

      <div class="tribe-wrap">
        <div class="tribe-title"><?php echo ADM_TRIBE; ?></div>
        <div class="tribe-grid">
          <label><input type="radio" name="tribe" value="0" checked><span class="tribe-icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#dice-five"/></svg></span><span class="tribe-text"><?php echo RANDOM;?></span></label>
          <label><input type="radio" name="tribe" value="1"><span class="tribe-icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#columns"/></svg></span><span class="tribe-text"><?php echo TRIBE1;?></span></label>
          <label><input type="radio" name="tribe" value="2"><span class="tribe-icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#axe"/></svg></span><span class="tribe-text"><?php echo TRIBE2;?></span></label>
          <label><input type="radio" name="tribe" value="3"><span class="tribe-icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#grains"/></svg></span><span class="tribe-text"><?php echo TRIBE3;?></span></label>
		  <label><input type="radio" name="tribe" value="6"><span class="tribe-icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#horse"/></svg></span><span class="tribe-text"><?php echo TRIBE6;?></span></label>
		  <label><input type="radio" name="tribe" value="7"><span class="tribe-icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#sun"/></svg></span><span class="tribe-text"><?php echo TRIBE7;?></span></label>
		  <label><input type="radio" name="tribe" value="8"><span class="tribe-icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#shield"/></svg></span><span class="tribe-text"><?php echo TRIBE8;?></span></label>
		  <label><input type="radio" name="tribe" value="9"><span class="tribe-icon"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#boat"/></svg></span><span class="tribe-text"><?php echo TRIBE9;?></span></label>
        </div>
      </div>

      <div class="submit"><button type="submit"><?php echo ADM_CREATE_2; ?></button></div>
    </form>
  </div>
</div>

<script>
(function(){
 function sync(){
   var m=document.querySelector('input[name="mode"]:checked').value;
   document.getElementById('accRow').className='row'+(m==='many_accounts'?'':' block-off');
   document.getElementById('vilRow').className='row'+(m==='single_with_villages'?'':' block-off');
 }
 document.querySelectorAll('input[name="mode"]').forEach(r=>r.onchange=sync);
 sync();
})();
</script>