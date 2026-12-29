<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<head>
  <link rel="shortcut icon" href="favicon.ico"/>
  <title><?php echo ($_SESSION['access'] == ADMIN ? 'Admin Control Panel' : 'Multihunter Control Panel'); ?> - TravianZ</title>
  <link rel="stylesheet" type="text/css" href="../img/admin/admin.css">
  <link rel="stylesheet" type="text/css" href="../img/admin/acp.css">
  <link rel="stylesheet" type="text/css" href="../img/../img.css">
  <script src="mt-full.js?423cb" type="text/javascript"></script>
  <script src="ajax.js" type="text/javascript"></script>
  <meta http-equiv="content-type" content="text/html; charset=UTF-8">
  <meta http-equiv="imagetoolbar" content="no">
<style>
 .log-wrap{max-width:100%;margin:12px;font-family:inherit;color:var(--ink)}
.log-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
.log-head h2{margin:0;font-size:16px;display:flex;align-items:center;gap:6px;color:var(--ink)}
.log-filters{display:flex;gap:5px;flex-wrap:wrap;margin-bottom:10px}
.log-filters a{padding:4px 11px;font-size:13px;border:1px solid var(--line);border-radius:14px;background:var(--card);cursor:pointer;color:var(--ink);text-decoration:none;line-height:15px}
.log-filters a:hover{border-color:var(--warn);color:var(--warn)}
.log-filters a.active{background:var(--accent);color:#fff;border-color:var(--accent);font-weight:bold}
.log-card{background:var(--card);border:1px solid var(--line);border-radius:8px;overflow:hidden;color:var(--ink)}
.log-scroll{overflow-x:auto}
.logTable{width:100%;border-collapse:collapse;font-size:13px;color:var(--ink)}
.logTable th{background:var(--sub);color:var(--soft);padding:7px 8px;text-align:left;font-weight:bold;font-size:13px;white-space:nowrap;text-transform:none;letter-spacing:normal;border-bottom:1px solid var(--line)}
.logTable td{padding:6px 8px;border-bottom:1px solid var(--line);vertical-align:top;line-height:16px;color:var(--ink)}
.logTable tr:hover td{background:var(--sub)}
.logTable a{color:var(--accent);text-decoration:none}
.logTable a:hover{text-decoration:underline}
.logCat{font-weight:bold;padding:2px 7px;border-radius:4px;color:var(--ink);font-size:13px;white-space:nowrap}
.cat-ban{background:var(--danger)}
.cat-unban{background:var(--accent)}
.cat-gold{background:var(--warn);color:#fff}
.cat-plus{background:var(--accent);color:#fff}
.cat-maint{background:var(--sub)}
.cat-village{background:var(--accent);color:#fff}
.cat-msg{background:var(--warn)}
.cat-other{background:var(--sub);color:var(--ink)}
.log-page a{padding:3px 9px;border:1px solid var(--line);background:var(--card);color:var(--ink);text-decoration:none;margin:0 2px;border-radius:4px}
.log-page a:hover{border-color:var(--warn);color:var(--warn)}
.log-page .cur{padding:3px 9px;background:var(--accent);color:#fff;margin:0 2px;border-radius:4px;font-weight:bold}
</style>
</head>
<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : ademin_log.tpl                                            ##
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

if($_SESSION['access'] < ADMIN) die("Access Denied: You are not Admin!");

$adminLogs = $database->getAdminLog();
$unified = [];

foreach($adminLogs as $l) {
    // FIX: sărim peste unban-urile din log-ul vechi, le luăm doar din banlist
    if(stripos($l['log'], 'unbanned') !== false || stripos($l['log'], 'unban') !== false) {
        continue;
    }
    $unified[] = [
        'id' => $l['id'],
        'time' => $l['time'],
        'user' => $l['user'],
        'type' => 'admin',
        'text' => $l['log']
    ];
}

// Ban-uri și Unban-uri din banlist
$banQ = mysqli_query($GLOBALS["link"], "
    SELECT id, uid, name, reason, time, end, admin, active 
    FROM ".TB_PREFIX."banlist 
    ORDER BY time DESC 
    LIMIT 300
");
while($b = mysqli_fetch_assoc($banQ)) {
    // BAN
    $unified[] = [
        'id' => 1000000 + $b['id'],
        'time' => $b['time'],
        'user' => $b['admin'] ?: 1,
        'type' => 'ban',
        'text' => "Banned user <a href='admin.php?p=player&uid={$b['uid']}'>{$b['name']}</a> (Reason: {$b['reason']})",
        'active' => $b['active']
    ];
    // UNBAN
    if($b['active'] == 0 && $b['end'] > $b['time']) {
        $unified[] = [
            'id' => 2000000 + $b['id'],
            'time' => $b['end'],
            'user' => $b['admin'] ?: 1,
            'type' => 'unban',
            'text' => "Unbanned user <a href='admin.php?p=player&uid={$b['uid']}'>{$b['name']}</a>",
            'active' => 0
        ];
    }
}

usort($unified, function($a,$b){ return $b['time'] <=> $a['time']; });
$unified = array_slice($unified, 0, 300);

// Server-side category filter (applies across ALL entries, not just current page)
$catFilter = isset($_GET['cat']) ? strtoupper(preg_replace('/[^A-Za-z]/','',$_GET['cat'])) : 'ALL';
if ($catFilter !== '' && $catFilter !== 'ALL') {
    $unified = array_values(array_filter($unified, function($e) use ($catFilter) {
        $c = logCategory($e); return $c[0] === $catFilter;
    }));
}

$perPage = 20;
$page = isset($_GET['pg']) ? max(1,intval($_GET['pg'])) : 1;
$total = count($unified);
$totalPages = ceil($total / $perPage);
$offset = ($page-1) * $perPage;
$paged = array_slice($unified, $offset, $perPage);

function logCategory($entry) {
    if($entry['type']=='ban') return ['BAN','cat-ban','<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#gavel"/></svg>'];
    if($entry['type']=='unban') return ['UNBAN','cat-unban','<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#lock-open"/></svg>'];
    $t = strtolower(strip_tags($entry['text']));
    // FIX: prinde orice unban din text
    if (strpos($t,'unban')!==false) return ['UNBAN','cat-unban','<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#lock-open"/></svg>'];
    if (strpos($t,'mass ban')!==false) return ['BAN','cat-ban','<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#gavel"/></svg>'];
    if (strpos($t,'gold')!==false) return ['GOLD','cat-gold','<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#coins"/></svg>'];
    if (strpos($t,'plus')!==false && strpos($t,'bonus')===false) return ['PLUS','cat-plus','<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#star"/></svg>'];
    if (strpos($t,'bonus')!==false) return ['BONUS','cat-plus','<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#chart-line-up"/></svg>'];
    if (strpos($t,'reset')!==false) return ['RESET','cat-maint','<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#gear"/></svg>'];
    if (strpos($t,'village')!==false || strpos($t,'buildings')!==false || strpos($t,'renamed')!==false) return ['VILLAGE','cat-village','<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#house-line"/></svg>'];
    if (strpos($t,'message')!==false) return ['MESSAGE','cat-msg','<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#envelope"/></svg>'];
    return ['OTHER','cat-other','<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#note-pencil"/></svg>'];
}
?>
<div class="log-wrap">
  <div class="log-head">
    <h2><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#clipboard-text"/></svg> <?php echo ADM_UNIFIED_ADMIN_LOG_LAST_300_ACTIONS; ?></h2>
  </div>

  <div class="log-filters" id="logFilters">
    <?php
    $cats = [
        'all'=>ADM_ALL,'BAN'=>'<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#gavel"/></svg> '.ADMIN_BAN,'UNBAN'=>'<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#lock-open"/></svg> '.ADM_TAB_UNBAN,'GOLD'=>'<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#coins"/></svg> '.ADMIN_GOLD,
        'PLUS'=>'<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#star"/></svg> Plus','BONUS'=>'<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#chart-line-up"/></svg> '.ADM_BONUS,'VILLAGE'=>'<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#house-line"/></svg> '.ADM_VILLAGE,
        'MESSAGE'=>'<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#envelope"/></svg> '.ADM_MESSAGE,'RESET'=>'<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#gear"/></svg> '.ADM_RESET,'OTHER'=>'<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#note-pencil"/></svg> '.TZ_OTHER
    ];
    $curCat = ($catFilter === '' ? 'ALL' : $catFilter);
    foreach ($cats as $key=>$label):
        $isAll = ($key === 'all');
        $active = ($isAll && $curCat === 'ALL') || (!$isAll && $curCat === $key);
        $href = 'admin.php?p=admin_log' . ($isAll ? '' : '&cat=' . $key);
    ?>
        <a href="<?php echo $href; ?>" class="<?php echo $active ? 'active' : ''; ?>"><?php echo $label; ?></a>
    <?php endforeach; ?>
  </div>

<div class="log-card">
<div class="log-scroll">
<table class="logTable" id="logTable">
<thead>
<tr>
  <th width="50"><?php echo ADM_ID; ?></th>
  <th width="120"><?php echo ADMIN_ADMIN; ?></th>
  <th width="100"><?php echo ADM_CATEGORIE; ?></th>
  <th><?php echo ADM_DETALII; ?></th>
  <th width="140"><?php echo ADM_DATA; ?></th>
</tr>
</thead>
<tbody>
<?php
foreach($paged as $e) {
    $admid = (int)$e['user'];
    $username = $database->getUserField($admid, "username", 0);
    $adminLink = $username ? '<a href="admin.php?p=player&uid='.$admid.'">'.htmlspecialchars($username).'</a>' : '<b>SYSTEM</b>';
    if($username == 'Multihunter') $adminLink = '<b style="color:var(--danger)">CONTROL PANEL</b>';
    
    list($cat,$class,$icon) = logCategory($e);
    $date = date("d.m.Y H:i:s", $e['time'] + 3600*2);
    $details = $e['text'];
?>
<tr data-cat="<?php echo $cat; ?>">
  <td>#<?php echo $e['id'] % 1000000; ?></td>
  <td><?php echo $adminLink; ?></td>
  <td><span class="logCat <?php echo $class; ?>"><?php echo $cats[$cat]; ?></span></td>
  <td><?php echo $details; ?></td>
  <td><?php echo $date; ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
<?php $catQS = ($catFilter !== '' && $catFilter !== 'ALL') ? '&cat='.$catFilter : ''; ?>
<div class="log-page" style="text-align:center;margin:10px 0;font-size:13px">
<?php if($page>1){ ?><a href="admin.php?p=admin_log&pg=<?php echo $page-1;?><?php echo $catQS;?>"><?php echo ADM_PREV; ?></a><?php } ?>
<span class="cur"><?php echo $page;?> / <?php echo max(1,$totalPages);?></span>
<?php if($page<$totalPages){ ?><a href="admin.php?p=admin_log&pg=<?php echo $page+1;?><?php echo $catQS;?>"><?php echo ADM_NEXT; ?></a><?php } ?>
</div>
</div>
</div>
