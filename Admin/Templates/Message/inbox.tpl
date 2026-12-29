
<style>
.msg-card{background:var(--card);border:1px solid var(--line);border-radius:10px;overflow:hidden;font-family:inherit}
.msg-table{width:100%;border-collapse:collapse}
.msg-table thead th{background:var(--sub);color:var(--ink);padding:8px 10px;font-size:14px;font-weight:600;text-align:left}
.msg-table thead th.sent{text-align:right}
.msg-table thead a{color:var(--accent);text-decoration:none}
.msg-table thead a:hover{text-decoration:underline}
.msg-table tbody td{padding:9px 10px;font-size:14px;border-bottom:1px solid var(--line);vertical-align:middle}
.msg-table tbody tr:hover{background:var(--sub)}
.msg-table tbody tr.sup td{background:var(--warn-soft)}
.msg-table tbody tr.multihunterMsg td{background:var(--sub)}
.msg-table tbody tr.multihunterMsg td.sel{background:var(--warn)!important;color:#fff}
.msg-table.top a{color:var(--ink);text-decoration:none;font-weight:500}
.msg-table.top a:hover{color:var(--accent);text-decoration:underline}
.msg-table.send a{color:var(--ink);text-decoration:none}
.msg-table.send a:hover{text-decoration:underline}
.msg-table.dat{font-family:monospace;font-size:14px;color:var(--soft);text-align:right;white-space:nowrap}
.msg-table.none{padding:20px;text-align:center;color:var(--soft)}
.msg-foot{display:flex;justify-content:space-between;align-items:center;padding:8px 12px;background:var(--sub);border-top:1px solid var(--line)}
.msg-foot.navi a{padding:4px 8px;margin:0 2px;background:var(--card);border:1px solid var(--line);border-radius:4px;color:var(--ink);text-decoration:none;font-size:14px}
.msg-foot.navi a:hover{background:var(--sub)}
</style>

<div class="msg-card">
<table class="msg-table" cellpadding="0" cellspacing="0">
	<thead>
		<tr>
			<th colspan="2"><?= SUBJECT ?></th>
			<th><?= SENDER ?></th>
			<th class="sent"><a href="nachrichten.php?o=1"><?= SENT ?></a></th>
		</tr>
	</thead>
	<tbody>
<?php
$s = $_GET['s']?? 0;
for ($i = 1+$s; $i <= 10+$s; $i++) {
    if (count($allMessages) >= $i) {
        $m = $allMessages[$i-1];
        $cls = $m['owner']<=1? 'sup' : ($m['owner']==5? 'multihunterMsg' : '');
        echo "<tr class=\"$cls\">";
        echo "<td class=\"top\" colspan=\"2\"><a href=\"admin.php?p=msg&nid={$m['id']}\">".htmlspecialchars($m['topic'])."</a></td>";
        $date = $generator->procMtime($m['time']);
        $uname = $database->getUserField($m['owner'],'username',0);
        $link = ($m['owner']!=2 && $m['owner']!=4);
        echo "<td class=\"send\">".($link?"<a href=\"admin.php?p=player&uid={$m['owner']}\">":"<b>").htmlspecialchars($uname).($link?"</a>":"</b>")."</td>";
        echo "<td class=\"dat\">{$date[0]} {$date[1]}</td></tr>";
    }
}
if (count($allMessages)==0) echo "<tr><td colspan=\"4\" class=\"none\">There are no messages available.</td></tr>";
?>
	</tbody>
</table>
<div class="msg-foot">
  <div></div>
  <div class="navi"><?php
if (!isset($_GET['s']) && count($allMessages)<10) echo "&laquo;&raquo;";
elseif (!isset($_GET['s']) && count($allMessages)>10) echo "&laquo;<a href=\"?p=msg&".(!empty($_GET['t'])?'t='.$_GET['t'].'&amp;':'')."s=10&o=".($_GET['o']??0)."\">&raquo;</a>";
elseif (isset($_GET['s']) && count($allMessages)>$_GET['s']) {
    if (count($allMessages)>($_GET['s']+10) && $_GET['s']!=0) echo "<a href=\"?p=msg&".(!empty($_GET['t'])?'t='.$_GET['t'].'&amp;':'')."s=".($_GET['s']-10)."&o=0\">&laquo;</a><a href=\"?p=msg&".(!empty($_GET['t'])?'t='.$_GET['t'].'&amp;':'')."s=".($_GET['s']+10)."&o=0\">&raquo;</a>";
    elseif (count($allMessages)>$_GET['s']+10) echo "&laquo;<a href=\"?p=msg&".(!empty($_GET['t'])?'t='.$_GET['t'].'&amp;':'')."s=".($_GET['s']+10)."&o=0\">&raquo;</a>";
    else echo "<a href=\"?p=msg&".(!empty($_GET['t'])?'t='.$_GET['t'].'&amp;':'')."s=".($_GET['s']-10)."&o=0\">&laquo;</a>&raquo;";
}
?></div>
</div>
</div>