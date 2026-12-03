<?php
include_once("GameEngine/Generator.php");
$start_timer = $generator->pageLoadTimeStart();

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : a2b2.php                      	                           ##
##  Type           : In Game Account Gold Statement                            ##
## --------------------------------------------------------------------------- ##
##  Developed by   : Shadow						                               ##
## --------------------------------------------------------------------------- ##
##  Contact        : cata7007@gmail.com                                        ##
##  Project        : TravianZ                                                  ##
##  URLs:          : https://travianz.org                                      ##
##  GitHub         : https://github.com/Shadowss/TravianZ                      ##
## --------------------------------------------------------------------------- ##
##  License        : TravianZ Project                                          ##
##  Copyright      : TravianZ (c) 2010-2026. All rights reserved.              ##
## --------------------------------------------------------------------------- ##
#################################################################################

use App\Utils\AccessLogger;
include_once("GameEngine/Village.php");
AccessLogger::logRequest();

$uid = (int)$session->uid;
$amount = (int)($_SESSION['amount'] ?? 0);

$packages = [
    199  => 60,
    499  => 120,
    999  => 360,
    1999 => 1000,
    4999 => 2000
];

if (isset($_GET['newdid'])) {
    $_SESSION['wid'] = (int)$_GET['newdid'];
    header("Location: a2b2.php");
    exit;
}

$building->procBuild($_GET);

$transactionProcessed = false;
$oldBalance = 0;
$newBalance = 0;
$goldAdded = 0;

if (isset($packages[$amount]) && $amount > 0) {
    $goldAdded = $packages[$amount];

    $result = mysqli_query($database->dblink, "SELECT gold FROM " . TB_PREFIX . "users WHERE id = $uid LIMIT 1");
    $user = mysqli_fetch_assoc($result);
    $oldBalance = (int)$user['gold'];

    mysqli_query($database->dblink, "UPDATE " . TB_PREFIX . "users SET gold = gold + $goldAdded WHERE id = $uid");

    $result = mysqli_query($database->dblink, "SELECT gold FROM " . TB_PREFIX . "users WHERE id = $uid LIMIT 1");
    $user = mysqli_fetch_assoc($result);
    $newBalance = (int)$user['gold'];

    $transactionProcessed = true;
    $_SESSION['amount'] = 0;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
<head>
    <title><?php echo SERVER_NAME . ' - Account transactions'; ?></title>
    <link rel="shortcut icon" href="favicon.ico"/>
    <meta http-equiv="cache-control" content="max-age=0" />
    <meta http-equiv="pragma" content="no-cache" />
    <meta http-equiv="expires" content="0" />
    <meta http-equiv="imagetoolbar" content="no" />
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <script src="mt-full.js?0faab" type="text/javascript"></script>
    <script src="unx.js?f4b7h" type="text/javascript"></script>
    <script src="new.js?0faab" type="text/javascript"></script>
    <link href="<?php echo GP_LOCATE; ?>lang/en/lang.css?f4b7d" rel="stylesheet" type="text/css" />
    <link href="<?php echo GP_LOCATE; ?>lang/en/compact.css?f4b7i" rel="stylesheet" type="text/css" />
    <?php
    // GP_LOCATE contine deja pachetul efectiv: alegerea jucatorului cand
    // e permisa si valida, altfel pachetul serverului (vezi config.php).
    echo '<link href="' . GP_LOCATE . 'travian.css?e21d2" rel="stylesheet" type="text/css" />';
    echo '<link href="' . GP_LOCATE . 'lang/en/lang.css?e21d2" rel="stylesheet" type="text/css" />';
    ?>
    <script type="text/javascript">window.addEvent('domready', start);</script>
</head>
<body class="v35">
<div class="wrapper">
    <img style="filter:chroma();" src="img/x.gif" id="msfilter" alt="" />
    <div id="dynamic_header"></div>
    <?php include("Templates/header.tpl"); ?>
    <div id="mid">
        <?php include("Templates/menu.tpl"); ?>
        <?php include("Templates/Plus/pmenu.tpl"); ?>

        <h1><?php echo STMT_TITLE; ?></h1>
        
        <div id="products">
            <?php if ($transactionProcessed) { ?>
                <p><?php echo STMT_THANKS; ?><?php echo SERVER_NAME; ?>。</p>
                <p><?php echo STMT_RECORD_DESC; ?></p>
                
                <table class="plusFunctions" cellpadding="1" cellspacing="1">
                <thead>
                <tr><th colspan="5" height="20"><?php echo STMT_RECORD_OF; ?><?php echo date('d.m.Y'); ?></th></tr>
                <tr>
                    <td align="center"><?php echo STMT_DESC; ?></td>
                    <td align="center"><img src="img/x.gif" class="gold" alt="Gold" title="Gold" /></td>
                    <td align="center"><?php echo STMT_ACTION; ?></td>
                    <td align="center"><img src="img/x.gif" class="gold" alt="Gold" title="Gold" /></td>
                    <td align="center"><?php echo STMT_DATE; ?></td>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="desc"><b>&nbsp;&nbsp;<?php echo STMT_BAL_OLD; ?></b></td>
                    <td class="desc"><div style="text-align:center"><?php echo $oldBalance; ?></div></td>
                    <td class="desc"><div style="text-align:center">&nbsp;</div></td>
                    <td class="desc"><div style="text-align:center">&nbsp;</div></td>
                    <td class="act"><div style="text-align:center">&nbsp;</div></td>
                </tr>
                <tr>
                    <td class="desc"><div style="text-align:center">&nbsp;</div></td>
                    <td class="desc"><div style="text-align:center">&nbsp;</div></td>
                    <td class="desc"><div style="text-align:center"><b><font color="#71D000"><?php echo STMT_PACKAGE; ?></font></b></div></td>
                    <td class="desc"><div style="text-align:center"><?php echo $goldAdded; ?> <?php echo STMT_GOLD; ?></div></td>
                    <td class="act"><div style="text-align:center">&nbsp;</div></td>
                </tr>
                <tr>
                    <td class="desc"><b>&nbsp;&nbsp;<?php echo STMT_BAL_NEW; ?></b></td>
                    <td class="desc"><div style="text-align:center">&nbsp;</div></td>
                    <td class="desc"><div style="text-align:center">&nbsp;</div></td>
                    <td class="desc"><div style="text-align:center"><?php echo $newBalance; ?></div></td>
                    <td class="act"><div style="text-align:center"><?php echo date('d.m.Y H:i:s'); ?></div></td>
                </tr>
                </tbody>
                </table>

                <p><?php echo STMT_VERIFY; ?></p>
                <p><?php echo STMT_MAIL; ?>
                <a href="mailto:<?php echo defined('PAYPAL_EMAIL') ? PAYPAL_EMAIL : 'novgorodschi@icloud.com'; ?>"><?php echo STMT_BILLING; ?></a>。</p>

            <?php } else { 
                // --- ISTORIC NORMAL CU FILTRU ---
                $result = mysqli_query($database->dblink, "SELECT gold FROM ".TB_PREFIX."users WHERE id = $uid LIMIT 1");
                $golds = mysqli_fetch_assoc($result);

                $stats = mysqli_fetch_assoc(mysqli_query($database->dblink, "
                    SELECT 
                        SUM(CASE WHEN gold > 0 THEN gold ELSE 0 END) as received,
                        SUM(CASE WHEN gold < 0 THEN -gold ELSE 0 END) as spent 
                    FROM ".TB_PREFIX."gold_fin_log WHERE uid = $uid
                "));
                $received = (int)($stats['received'] ?? 0);
                $spent    = (int)($stats['spent'] ?? 0);

                // FILTRU + PAGINARE
                $perPage = 25;
                $page = isset($_GET['p']) ? max(1,(int)$_GET['p']) : 1;
                $offset = ($page-1)*$perPage;
                $f = $_GET['f'] ?? 'all';

                $where = "l.uid = $uid";
                if($f==='in') $where .= " AND l.gold > 0";
                elseif($f==='out') $where .= " AND l.gold < 0";
                elseif($f==='gift') $where .= " AND (l.action LIKE '%Gift%' OR l.details LIKE '%gift%' OR l.details LIKE '%Admin%')";

                $countRes = mysqli_query($database->dblink, "SELECT COUNT(*) as c FROM ".TB_PREFIX."gold_fin_log l WHERE $where");
                $totalRows = (int)mysqli_fetch_assoc($countRes)['c'];
                $totalPages = max(1, ceil($totalRows / $perPage));
            ?>
                <p><?php echo STMT_CURRENT; ?></p>
                <p><?php echo STMT_BALANCE; ?> <img src="img/x.gif" class="gold" alt="Gold" /> <b><?php echo (int)$golds['gold']; ?></b>
                &nbsp; | &nbsp; <?php echo STMT_RECEIVED; ?> <b style="color:#71D000;">+<?php echo $received; ?></b>
                &nbsp; | &nbsp; <?php echo STMT_SPENT; ?> <b style="color:#FF6F0F;">-<?php echo $spent; ?></b></p>

                <!-- BARA CU ICONITE -->
                <div style="background:#f0f0f0; border:1px solid #d0d0d0; padding:6px 8px; margin:10px 0; border-radius:3px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap;">
                    <div style="display:flex; gap:10px; align-items:center;">
                        <a href="a2b2.php?f=all" style="text-decoration:none; padding:3px 8px; <?php if($f=='all') echo 'background:#fff; border:1px solid #aaa; border-radius:3px; font-weight:bold;'; ?>">
                            <img src="img/x.gif" class="gold" style="vertical-align:-2px;"> <?php echo STMT_F_ALL; ?>
                        </a>
                        <a href="a2b2.php?f=in" style="text-decoration:none; padding:3px 8px; color:#228B22; <?php if($f=='in') echo 'background:#fff; border:1px solid #aaa; border-radius:3px; font-weight:bold;'; ?>">
                            <b style="font-size:15px;">+</b> <?php echo STMT_F_IN; ?>
                        </a>
                        <a href="a2b2.php?f=out" style="text-decoration:none; padding:3px 8px; color:#D00000; <?php if($f=='out') echo 'background:#fff; border:1px solid #aaa; border-radius:3px; font-weight:bold;'; ?>">
                            <b style="font-size:15px;">−</b> <?php echo STMT_F_OUT; ?>
                        </a>
                        <a href="a2b2.php?f=gift" style="text-decoration:none; padding:3px 8px; color:#0066cc; <?php if($f=='gift') echo 'background:#fff; border:1px solid #aaa; border-radius:3px; font-weight:bold;'; ?>">
                            🎁 <?php echo STMT_F_GIFT; ?>
                        </a>
                    </div>
                    <div>
                        <form method="get" style="margin:0;">
                            <input type="hidden" name="f" value="<?php echo htmlspecialchars($f); ?>">
                            <select name="p" onchange="this.form.submit()" style="font-size:11px; padding:2px;">
                                <?php for($i=1;$i<=$totalPages;$i++){ echo '<option value="'.$i.'"'.($i==$page?' selected':'').'>'.STMT_PAGE.$i.STMT_PAGE_OF.$totalPages.STMT_PAGE_END.'</option>'; } ?>
                            </select>
                        </form>
                    </div>
                </div>

                <table class="plusFunctions" cellpadding="1" cellspacing="1">
                <thead>
                <tr><th colspan="6" height="20"><?php echo STMT_GOLD_HISTORY; ?> (<?php echo $totalRows; ?>)</th></tr>
                <tr>
                    <td align="center"><?php echo STMT_DATE_TIME; ?></td>
                    <td align="center"><?php echo STMT_VILLAGE; ?></td>
                    <td align="center"><?php echo STMT_ACTION; ?></td>
                    <td align="center"><?php echo STMT_DETAILS; ?></td>
                    <td align="center"><img src="img/x.gif" class="gold" alt="Gold" /></td>
                    <td align="center"><?php echo STMT_BALANCE_COL; ?></td>
                </tr>
                </thead>
                <tbody>
                <?php
                $q = mysqli_query($database->dblink,
                    "SELECT l.*, v.name as vname
                     FROM ".TB_PREFIX."gold_fin_log l
                     LEFT JOIN ".TB_PREFIX."vdata v ON v.wref = l.wid
                     WHERE $where
                     ORDER BY l.time DESC
                     LIMIT $offset, $perPage");

                $sumBefore = 0;
                if($offset > 0){
                    $sumRes = mysqli_query($database->dblink,
                        "SELECT COALESCE(SUM(gold),0) as s FROM (
                            SELECT gold FROM ".TB_PREFIX."gold_fin_log l WHERE $where ORDER BY l.time DESC LIMIT $offset
                        ) t");
                    $sumBefore = (int)mysqli_fetch_assoc($sumRes)['s'];
                }
                $balance = (int)$golds['gold'] - $sumBefore;

                if(mysqli_num_rows($q) > 0){
                    while($r = mysqli_fetch_assoc($q)){
                        $date = date('d.m.Y H:i:s', $r['time']);
                        $villageName = !empty($r['vname']) ? htmlspecialchars($r['vname'], ENT_QUOTES, 'UTF-8') : '-';
                        $rawAction   = (string)$r['action'];
                        $rawDetails  = (string)($r['details'] ?? '');
                        $gold = (int)$r['gold'];

                        // 全员赠送是动态详情，先归类再拼接
                        $massGiftRest = null;
                        if(stripos($rawDetails,'Mass gift')!==false){
                            $rawAction='Admin Gift (All)';
                            $massGiftRest = preg_replace('/^Mass gift by\s*/i','',$rawDetails);
                        }
                        elseif(stripos($rawDetails,'gift by')!==false){
                            $rawAction='Admin Gift';
                        }

                        // DB 里存的是英文常量，输出时查表翻译（未收录则原样输出）
                        $ACT_MAP = array('Use 5 gold for +25% Lumber'=>'ACT_PROD_LUMBER','Use 5 gold for +25% Clay'=>'ACT_PROD_CLAY','Use 5 gold for +25% Iron'=>'ACT_PROD_IRON','Use 5 gold for +25% Crop'=>'ACT_PROD_CROP','Use 100 gold for Gold Club'=>'ACT_GOLD_CLUB','Finish all constructions'=>'ACT_FINISH_ALL','Registration bonus Gold'=>'ACT_REG_BONUS','Registration bonus'=>'ACT_REG_BONUS','Admin added Gold'=>'ACT_ADMIN_ADD','Admin Gift'=>'ACT_ADMIN_GIFT','Admin Gift (All)'=>'ACT_ADMIN_GIFT_ALL','Alliance bonus triple donation'=>'ACT_TRIPLE_DONATE','NPC merchant'=>'ACT_NPC','Extend trade route'=>'ACT_EXTEND_ROUTE');
                        $DET_MAP = array('+25% Production: Lumber'=>'DET_PROD_LUMBER','+25% Production: Clay'=>'DET_PROD_CLAY','+25% Production: Iron'=>'DET_PROD_IRON','+25% Production: Crop'=>'DET_PROD_CROP','Gold Club activated'=>'DET_GOLD_CLUB','Finish construction and research with gold'=>'DET_FINISH','Registration bonus'=>'DET_REG_BONUS');

                        $aKey = isset($ACT_MAP[$rawAction]) ? $ACT_MAP[$rawAction] : null;
                        $action = ($aKey !== null && defined($aKey))
                            ? constant($aKey)
                            : htmlspecialchars($rawAction, ENT_QUOTES, 'UTF-8');

                        if ($massGiftRest !== null) {
                            $dKey = 'DET_MASS_GIFT';
                            $details = (defined($dKey) ? constant($dKey) : 'Mass gift by ')
                                     . $massGiftRest;
                        } else {
                            $dKey = isset($DET_MAP[$rawDetails]) ? $DET_MAP[$rawDetails] : null;
                            $details = ($dKey !== null && defined($dKey))
                                ? constant($dKey)
                                : htmlspecialchars($rawDetails, ENT_QUOTES, 'UTF-8');
                        }

                        $color = $gold < 0 ? '#FF6F0F' : '#71D000';
                        $sign = $gold > 0 ? '+' : '';

                        echo '<tr>';
                        echo '<td class="desc"><div style="text-align:center">'.$date.'</div></td>';
                        echo '<td class="desc"><div style="text-align:center">'.$villageName.'</div></td>';
                        echo '<td class="desc"><div style="text-align:center"><b>'.$action.'</b></div></td>';
                        echo '<td class="desc"><div style="text-align:center"><span style="color:#666;font-size:11px">'.$details.'</span></div></td>';
                        echo '<td class="desc"><div style="text-align:center"><font color="'.$color.'"><b>'.$sign.$gold.'</b></font></div></td>';
                        echo '<td class="act"><div style="text-align:center">'.$balance.'</div></td>';
                        echo '</tr>';
                        $balance -= $gold;
                    }
                } else {
                    echo '<tr><td colspan="6" class="desc"><div style="text-align:center;padding:8px;"><?php echo STMT_NO_TX; ?></div></td></tr>';
                }
                ?>
                </tbody>
                </table>

                <p><?php echo STMT_VERIFY; ?></p>
                <p>Please mail your username, package, order time and email used to 
                <a href="mailto:<?php echo defined('PAYPAL_EMAIL') ? PAYPAL_EMAIL : 'cata7007@gmail.com'; ?>">our billing address</a>.</p>
            <?php } ?>
        </div>
    </div>

    <br /><br /><br /><br />
    <div id="side_info">
        <?php
        include("Templates/multivillage.tpl");
        include("Templates/quest.tpl");
        include("Templates/news.tpl");
        if (!NEW_FUNCTIONS_DISPLAY_LINKS) {
            echo "<br><br><br><br>";
            include("Templates/links.tpl");
        }
        ?>
    </div>
    <div class="clear"></div>
</div>

<div class="footer-stopper"></div>
<div class="clear"></div>
<?php
include("Templates/footer.tpl");
include("Templates/res.tpl");
?>
<div id="stime">
    <div id="ltime">
        <div id="ltimeWrap">
            <?php echo CALCULATED_IN; ?> <b><?php echo round(($generator->pageLoadTimeEnd() - $start_timer) * 1000); ?></b> ms
            <br /><?php echo SERVER_TIME; ?> <span id="tp1" class="b"><?php echo date('H:i:s'); ?></span>
        </div>
    </div>
</div>
<div id="ce"></div>
</body>
</html>