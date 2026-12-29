<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : report.tpl 		                      			       ##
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
if($_SESSION['access'] < MULTIHUNTER) die("Access Denied!");
include_once("../GameEngine/Generator.php");
include_once("../GameEngine/Technology.php");
include_once("../GameEngine/Message.php");

$bid = isset($_GET['bid'])? (int)$_GET['bid'] : 0;
$search = (string)($_GET['q'] ?? '');
$filter = isset($_GET['f'])? $_GET['f'] : 'all';
$page = max(1, (int)($_GET['page']?? 1));
$limit = 50;
$offset = ($page-1)*$limit;

// ---- SINGLE REPORT - PĂSTRĂM VIZUALIZAREA CLASICĂ ----
if($bid > 0){
    $rep = $database->getNotice2($bid);
    if(!$rep) die(sprintf(ADM_LOOKUP_REPORT_MISSING,$bid));
    $isAdmin = true;
    // Archived entries retain their original notice type in the archive column.
    if ((int)$rep['ntype'] === 9) $rep['ntype'] = (int)$rep['archive'];
    $message = new Message($rep);
   ?>
    <link href="../<?php echo GP_LOCATE;?>lang/en/lang.css?f4b7d" rel="stylesheet" type="text/css">
    <link href="../<?php echo GP_LOCATE;?>lang/en/compact.css?f4b7i" rel="stylesheet" type="text/css">
    <link href="../<?php echo GP_LOCATE;?>travian.css?e21d2" rel="stylesheet" type="text/css">
    <style>
    /* FIX: cifre negre - forteaza vizibilitate */
    #content.reports { background:var(--card); padding:15px; border-radius:6px; color:var(--ink); }
    #content.reports h1 { color:var(--ink) !important; }
    #content.reports table td,
    #content.reports table th,
    #content.reports div,
    #content.reports span {
        color:var(--ink) !important;
        opacity:1 !important;
    }
    #content.reports td { font-weight:600 !important; }
    </style>
    <div style="max-width:900px;margin:20px auto">
      <a href="?p=report" style="font-size:12px"><?php echo ADM_BACK_TO_REPORTS; ?></a>
      <div id="content" class="reports" style="margin-top:10px">
        <h1><?php echo ADM_REPORT; ?></h1>
        <?php include("../Templates/Notice/".$message->getReportType($rep['ntype']).".tpl");?>
      </div>
    </div>
    <?php
    return;
}

// ---- LISTA RAPOARTE CU FILTRE ----
$groups = [
    'attacks'=>[1,2,3], 'defences'=>[4,5,6,7,15,16,17], 'scouts'=>[18,19,20,21], 'trades'=>[10,11,12,13,14]
];
$badges = [8=>['reinforcement',REINFORCEMENT],24=>['settlement',ADM_TAB_SETTLE],25=>['settlement',ADM_TAB_SETTLE],
    26=>['adventure',HERO_ADV_MOV_SHORT],27=>['auction',ADM_AUCTION]];
$groupBadges = ['attacks'=>['attack',ATTACK],'defences'=>['defence',ADM_DEFENCE_2],
    'scouts'=>['scout',SCOUTING],'trades'=>['trade',ADM_TAB_TRADES]];
foreach ($groups as $group=>$types) foreach ($types as $type) $badges[$type]=$groupBadges[$group];

$where = '1';
$params = [];
if ($search !== '') {
    $where .= ' AND topic LIKE ?';
    $params[] = '%'.$search.'%';
}
if (isset($groups[$filter])) {
    $where .= ' AND (CASE WHEN ntype=9 THEN archive ELSE ntype END) IN ('.implode(',',$groups[$filter]).')';
}
$table = TB_PREFIX.'ndata';
$total = $database->dblink->execute_query("SELECT COUNT(*) FROM $table WHERE $where",$params)->fetch_row()[0];
$reps = $database->dblink->execute_query("SELECT * FROM $table WHERE $where ORDER BY time DESC,id DESC LIMIT $offset,$limit",$params)->fetch_all(MYSQLI_ASSOC);
?>
<style>
.reports-wrap{max-width:1100px;margin:20px auto;font-family:inherit;color:var(--ink)}
.reports-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:8px}
.reports-head h1{margin:0;font-size:18px;color:var(--ink)}
.filters{display:flex;gap:6px}
.filters a{padding:6px 10px;border:1px solid var(--line);background:var(--sub);border-radius:4px;font-size:14px;text-decoration:none;color:var(--ink)}
.filters a.active{background:var(--accent);color:#fff;border-color:var(--accent)}
.search-box input{padding:6px 8px;border:1px solid var(--line);border-radius:4px;font-size:14px;width:200px;background:var(--card);color:var(--ink)}
.reports-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:10px}
.rep-card{background:var(--card);border:1px solid var(--line);border-radius:6px;padding:10px;font-size:14px;box-shadow:none;transition:.15s;color:var(--ink)}
.rep-card:hover{box-shadow:none;transform:translateY(-1px)}
.rep-top{display:flex;justify-content:space-between;margin-bottom:6px}
.rep-id{font-weight:bold;color:var(--ink)}
.rep-time{color:var(--soft);font-size:13px}
.rep-body{color:var(--ink);line-height:1.4;max-height:38px;overflow:hidden}
.rep-foot{display:flex;justify-content:space-between;margin-top:8px;font-size:13px;color:var(--ink)}
.badge{padding:2px 6px;border-radius:3px;background:var(--sub);font-size:13px;text-transform:none;color:var(--ink)}
.badge.attack{background:var(--danger-soft);color:var(--danger)}.badge.defence{background:var(--accent-soft);color:var(--accent)}
.badge.scout{background:var(--warn-soft);color:var(--warn)}.badge.trade{background:var(--sub);color:var(--accent)}
.pagination{margin-top:14px;text-align:center}
.pagination a{padding:5px 9px;margin:0 2px;border:1px solid var(--line);text-decoration:none;color:var(--ink);font-size:14px;border-radius:3px;background:var(--card)}
.pagination a.active{background:var(--accent);color:#fff}
</style>

<div class="reports-wrap">
  <div class="reports-head">
    <h1><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#scroll"/></svg> <?= ADMIN_PLAYERS_REPORT ?> (<?php echo number_format($total);?>)</h1>
    <div class="filters">
      <?php foreach(['all'=>ADM_ALL,'attacks'=>ATTACK,'defences'=>ADM_DEFENCE_2,'scouts'=>SCOUTING,'trades'=>ADM_TAB_TRADES] as $k=>$v){?>
        <a href="?p=report&f=<?php echo $k;?>&q=<?php echo urlencode($search);?>" class="<?php echo $filter==$k?'active':'';?>"><?php echo $v;?></a>
      <?php }?>
    </div>
    <form class="search-box" method="get">
      <input type="hidden" name="p" value="report">
      <input type="hidden" name="f" value="<?php echo htmlspecialchars($filter);?>">
      <input type="text" name="q" placeholder="<?php echo ADM_SEARCH_PH; ?>" value="<?php echo htmlspecialchars($search);?>">
    </form>
  </div>

  <div class="reports-grid">
    <?php foreach($reps as $r){
        $kind = (int)$r['ntype'] === 9 ? (int)$r['archive'] : (int)$r['ntype'];
        [$type,$label] = $badges[$kind] ?? ['report',ADM_REPORT];
        $user = $database->getUserField($r['uid'],'username',0);
        $time = date('d.m H:i',$r['time']);
        $preview = strip_tags(tz_loc_topic($r['topic'] ?? ''));
        $preview = mb_substr($preview,0,80);
  ?>
    <a href="?p=report&bid=<?php echo $r['id'];?>" style="text-decoration:none;color:inherit">
      <div class="rep-card">
        <div class="rep-top">
          <span class="rep-id">#<?php echo $r['id'];?> — <?php echo htmlspecialchars($user);?></span>
          <span class="rep-time"><?php echo $time;?></span>
        </div>
        <div class="rep-body"><?php echo htmlspecialchars($preview);?>...</div>
        <div class="rep-foot">
          <span class="badge <?php echo $type;?>"><?= $label ?></span>
          <span style="color:var(--soft)"><?php echo ADM_VIEW_ARROW; ?></span>
        </div>
      </div>
    </a>
    <?php }?>
  </div>

  <?php if($total > $limit){ $pages = ceil($total/$limit);?>
  <div class="pagination">
    <?php for($p=1;$p<=$pages && $p<=15;$p++){?>
      <a href="?p=report&page=<?php echo $p;?>&f=<?php echo urlencode($filter);?>&q=<?php echo urlencode($search);?>" class="<?php echo $p==$page?'active':'';?>"><?php echo $p;?></a>
    <?php }?>
  </div>
  <?php }?>
</div>