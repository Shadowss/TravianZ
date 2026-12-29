<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : message.tpl 		 		                               ##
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
if($_SESSION['access'] < MULTIHUNTER) die("Access Denied!");

$nid = $_GET['nid']?? '';
$bid = $_GET['bid']?? '';
?>
<style>
.message-wrap{max-width:900px;margin:20px auto;font-family:inherit}
.message-head{display:flex;align-items:center;gap:8px;margin-bottom:16px}
.message-head svg{width:24px;height:24px}
.message-head h2{margin:0;font-size:18px}
.message-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:12px}
.msg-card{background:var(--card);border:1px solid var(--line);border-radius:8px;padding:14px;box-shadow:none}
.msg-card h3{margin:0 0 10px;font-size:14px;display:flex;align-items:center;gap:6px;color:var(--ink)}
.msg-card form{display:flex;gap:6px}
.msg-card input[type="text"]{flex:1;padding:8px 10px;border:1px solid var(--line);border-radius:6px;font-size:14px}
.msg-card button{background:var(--accent);color:#fff;border:0;padding:8px 12px;border-radius:6px;cursor:pointer;font-weight:bold}
.msg-card button:hover{background:var(--accent)}
.msg-card.igm{border-left:4px solid var(--accent)}
.msg-card.report{border-left:4px solid var(--warn)}
.result-wrap{margin-top:20px}
</style>

<div class="message-wrap">
  <div class="message-head">
    <!-- ICON INLINE -->
    <svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#chat-text"/></svg>
    <h2><?php echo ADM_IGM_REPORTS_LOOKUP; ?></h2>
  </div>

  <div class="message-grid">
    <div class="msg-card igm">
      <h3>
        <svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#envelope"/></svg><?php echo ADM_IGM_BY_ID; ?></h3>
      <form action="" method="get">
        <input type="hidden" name="p" value="message">
        <input type="text" name="nid" placeholder="<?php echo ADM_ENTER_MESSAGE_ID; ?>" value="<?php echo htmlspecialchars($nid);?>" autofocus>
        <button type="submit"><?php echo ADM_GO; ?></button>
      </form>
    </div>

    <div class="msg-card report">
      <h3>
        <svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#file-text"/></svg><?php echo ADM_REPORT_BY_ID; ?></h3>
      <form action="" method="get">
        <input type="hidden" name="p" value="message">
        <input type="text" name="bid" placeholder="<?php echo ADM_ENTER_REPORT_ID; ?>" value="<?php echo htmlspecialchars($bid);?>">
        <button type="submit"><?php echo ADM_GO; ?></button>
      </form>
    </div>
  </div>

  <div class="result-wrap">
    <?php
    if($nid && is_numeric($nid)) include('msg.tpl');
    elseif($bid && is_numeric($bid)) include('report.tpl');
    ?>
  </div>
</div>