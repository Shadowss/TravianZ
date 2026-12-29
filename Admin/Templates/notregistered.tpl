<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : notregistered.tpl 	    	                               ##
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

if(!isset($_SESSION)) session_start();
if($_SESSION['access'] < ADMIN) die("Access Denied");
?>
<style>
.notreg-wrap{max-width:100%;margin:12px auto;font-family:inherit;padding:0 10px;box-sizing:border-box}
.notreg-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;flex-wrap:wrap;gap:8px}
.notreg-head h2{margin:0;font-size:16px;color:var(--danger);display:flex;align-items:center;gap:6px}
.notreg-search input{padding:6px 12px;border:1px solid var(--line);border-radius:14px;font-size:14px;width:200px;box-sizing:border-box}
.notreg-card{background:var(--card);border:1px solid var(--line);border-radius:6px;overflow-x:auto;-webkit-overflow-scrolling:touch}
.notreg-table{width:100%;border-collapse:collapse;font-size:14px;min-width:720px}
.notreg-table th{background:var(--sub);color:var(--ink);padding:8px 6px;text-align:left;font-weight:bold;font-size:13px;white-space:nowrap;position:sticky;top:0;z-index:1}
.notreg-table td{padding:7px 6px;border-bottom:1px solid var(--line);vertical-align:middle}
.notreg-table tr:hover{background:var(--sub)}
.notreg-table a{color:var(--accent);text-decoration:none;word-break:break-all}
.notreg-table a:hover{text-decoration:underline}
.badge-tribe{padding:3px 6px;border-radius:3px;color:#fff;font-size:13px;font-weight:bold;white-space:nowrap;display:inline-block}
.tribe-1{background:var(--danger)} .tribe-2{background:var(--sub)} .tribe-3{background:var(--accent)}
.code{font-family:monospace;background:var(--sub);padding:2px 5px;border-radius:3px;font-size:13px;word-break:break-all}
.time{color:var(--soft);font-size:13px;white-space:nowrap}

/* MOBILE FIX */
@media (max-width:768px){
  .notreg-wrap{padding:0 5px}
  .notreg-head{flex-direction:column;align-items:stretch}
  .notreg-search input{width:100%}
  .notreg-table{font-size:13px;min-width:650px}
  .notreg-table th,.notreg-table td{padding:6px 4px}
}
</style>

<div class="notreg-wrap">
  <div class="notreg-head">
    <h2><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#envelope"/></svg> <?php echo ADM_NOT_ACTIVATED_H; ?></h2>
    <div class="notreg-search"><input type="text" id="notregSearch" placeholder="<?php echo ADM_SEARCH_USER_EMAIL; ?>"></div>
  </div>

  <div class="notreg-card">
    <table class="notreg-table" id="notregTable">
      <thead>
        <tr>
          <th width="30">#</th>
          <th width="40"><?php echo ADM_ID; ?></th>
          <th><?php echo ADM_USERNAME; ?></th>
          <th><?php echo ADM_EMAIL; ?></th>
          <th width="70"><?php echo ADM_TRIBE; ?></th>
          <th><?php echo ADM_ACTIVATION_CODE; ?></th>
          <th width="60"><?php echo ADM_ACT2; ?></th>
          <th width="110"><?php echo ADM_TIME; ?></th>
        </tr>
      </thead>
      <tbody>
<?php
$sql = "SELECT * FROM ".TB_PREFIX."activate ORDER BY timestamp DESC";
$result = mysqli_query($GLOBALS["link"], $sql);
$i = 0;
while($row = mysqli_fetch_assoc($result)) {
    $i++;
    $tribe = $row['tribe']==1?'Roman':($row['tribe']==2?'Teuton':'Gaul');
    $tclass = 'tribe-'.$row['tribe'];
    $time = date('d.m.Y H:i', $row['timestamp']);
    echo "<tr>
      <td>{$i}</td>
      <td>{$row['id']}</td>
      <td><b>".htmlspecialchars($row['username'])."</b></td>
      <td><a href=\"mailto:{$row['email']}\">".htmlspecialchars($row['email'])."</a></td>
      <td><span class='badge-tribe {$tclass}'>{$tribe}</span></td>
      <td><span class='code'>".htmlspecialchars($row['act'])."</span></td>
      <td>".htmlspecialchars($row['act2'])."</td>
      <td class='time'>{$time}</td>
    </tr>";
}
if($i==0) echo "<tr><td colspan='8' style='text-align:center;padding:20px;color:#777'>Niciun jucător neactivat</td></tr>";
?>
      </tbody>
    </table>
  </div>
</div>

<script>
(function(){
  const search = document.getElementById('notregSearch');
  const rows = document.querySelectorAll('#notregTable tbody tr');
  search.onkeyup = function(){
    const q = this.value.toLowerCase();
    rows.forEach(r=>{
      const txt = r.innerText.toLowerCase();
      r.style.display = txt.includes(q) ? '' : 'none';
    });
  };
})();
</script>