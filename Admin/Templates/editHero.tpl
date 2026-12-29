<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : editHero.tpl                                              ##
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
if(isset($_GET['uid'])){
    $id = (int)$_GET['uid'];
    $hid = (int)$_GET['hid'];
    include_once("../GameEngine/Data/hero_full.php");
    include_once("../GameEngine/Units.php");
    $heroes = $units->Hero($id,1);

    foreach ($heroes as $hdata) {
        if ($hdata['heroid'] == $hid) { $hero = $hdata; break; }
    }

    $unarray = array(1=>U1,U2,U3,U4,U5,U6,U7,U8,U9,U10,U11,U12,U13,U14,U15,U16,U17,U18,U19,U20,U21,U22,U23,U24,U25,U26,U27,U28,U29,U30,U31,U32,U33,U34,U35,U36,U37,U38,U39,U40,U41,U42,U43,U44,U45,U46,U47,U48,U49,U50,U51,U52,U53,U54,U55,U56,U57,U58,U59,U60,U61,U62,U63,U64,U65,U66,U67,U68,U69,U70,U71,U72,U73,U74,U75,U76,U77,U78,U79,U80,U81,U82,U83,U84,U85,U86,U87,U88,U89,U90,U99,U0);
    $utribe = ($user['tribe']-1)*10;
	
    $expPct = 0;
    if($hero['level'] >= 99 || $hero['experience'] >= 495000){
        $expPct = 100;
    } elseif(isset($hero_levels[$hero['level']]) && isset($hero_levels[$hero['level']+1])){
        $next = $hero_levels[$hero['level']+1] - $hero_levels[$hero['level']];
        if($next > 0){
            $expPct = (int)(($hero['experience'] - $hero_levels[$hero['level']]) / $next * 100);
        }
    }
    $expPct = max(0, min(100, $expPct));
    $isMax = $hero['level'] >= 99; // <-- nou
?>
<style>
.hero-wrap{width:100%;margin:0;font-family:inherit;}
.hero-head{background:var(--sub);color:var(--ink);border-radius:10px;padding:14px 18px;margin-bottom:12px;display:flex;align-items:center;justify-content:space-between;box-shadow:none;}
.hero-head.left{display:flex;align-items:center;gap:14px;}
.hero-head.avatar{width:46px;height:46px;border-radius:50%;background:var(--sub);display:flex;align-items:center;justify-content:center;border:2px solid var(--line);}
.hero-head.avatar img{width:32px;height:32px;image-rendering:pixelated;}
.hero-head h2{margin:0;font-size:20px;font-weight:800;display:flex;align-items:center;gap:10px;flex-wrap:wrap;}
.hero-head.lvl{background:var(--card);color:var(--accent);padding:4px 12px;border-radius:20px;font-size:14px;font-weight:700;letter-spacing:normal;box-shadow:none;border:1px solid var(--line);}
.hero-head.hero-meta{font-size:14px;opacity:.9;margin-top:3px;}
.hero-head a{color:var(--accent);text-decoration:none;font-weight:600;}
.hero-head a:hover{text-decoration:underline;}

.card{background:var(--card);border:1px solid var(--line);border-radius:10px;overflow:hidden;box-shadow:none;margin-bottom:12px;}
/* FIX: pe tema inchisa a panoului (admin_dark.css, incarcat ultimul) cardurile
   albe mosteneau text deschis si deveneau ilizibile. Fortam culori inchise pe
   tot ce e in interiorul lor. */
.card, .card .body, .card .body div, .card .body b, .card .body span,
.card .form-row, .card .form-row .field, .card table, .card td, .card th{color:var(--ink);}
.card .body{color:var(--ink);}
.card .body b{color:var(--ink);}
.card h3{margin:0;padding:9px 14px;background:var(--sub);border-bottom:1px solid var(--line);font-size:14px;text-transform:none;color:var(--ink);letter-spacing:normal;font-weight:600;display:flex;align-items:center;gap:6px;}
.card.body{padding:14px;}

.form-row{display:flex;align-items:center;margin-bottom:10px;gap:10px;}
.form-row:last-child{margin-bottom:0;}
.form-row label{width:120px;font-size:14px;color:var(--ink);font-weight:600;}
.form-row.field{flex:1;}
.form-row input[type=text],.form-row select{width:100%;padding:7px 9px;border:1px solid var(--line);border-radius:6px;font-size:14px;background:var(--card);box-sizing:border-box;}
.form-row input:focus,.form-row select:focus{border-color:var(--accent);outline:none;box-shadow:0 0 0 3px var(--ring);}

.stat-table{width:100%;border-collapse:collapse;}
.stat-table th{background:var(--sub);padding:8px 10px;font-size:13px;text-transform:none;color:var(--soft);text-align:left;border-bottom:1px solid var(--line);font-weight:600;}
.stat-table td{padding:10px;border-bottom:1px solid var(--line);vertical-align:middle;font-size:14px;}
.stat-table tr:last-child td{border-bottom:0;}
.stat-table td:first-child{font-weight:600;color:var(--ink);}

.ctrl{display:flex;align-items:center;justify-content:center;gap:8px;}
.btn-step{width:26px;height:26px;border-radius:6px;border:1px solid var(--line);background:var(--card);cursor:pointer;font-weight:700;font-size:15px;line-height:1;display:flex;align-items:center;justify-content:center;transition:.15s;color:var(--ink);}
.btn-step:hover{background:var(--accent);color:#fff;border-color:var(--accent);}
.btn-step:disabled{opacity:.4;cursor:not-allowed;background:var(--sub);}
.val-box{min-width:32px;text-align:center;font-weight:700;font-size:14px;color:var(--ink);}

.unit-preview{display:flex;align-items:center;gap:8px;padding:6px 10px;background:var(--sub);border:1px solid var(--line);border-radius:6px;}

.actions{display:flex;justify-content:space-between;margin-top:14px;gap:10px;}
.btn{padding:8px 16px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;border:1px solid;text-decoration:none;display:inline-flex;align-items:center;gap:6px;}
.btn-save{background:var(--accent);border-color:var(--accent);color:#fff;box-shadow:none;}
.btn-save:hover{background:var(--accent);}
.btn-back{background:var(--card);border-color:var(--line);color:var(--ink);}
.btn-back:hover{background:var(--sub);}
</style>
<script>
var isMaxHero = <?php echo $isMax? 'true' : 'false';?>;
function changeValue(u,c) {
    if(isMaxHero) return false; // blocat la level 99
    var objv=document.getElementById(c);
    var objd=document.getElementById(c+'2');
    var obje=document.getElementById('exp1');
    var n=parseInt(objv.value)||0;
    var l=parseInt(document.frmHero.hlvl.value)||0;
    var e=parseInt(document.frmHero.exp.value)||0;
    var v=n;
    if(u==0){ v = n<5?0:n-5; if(l>0 && n>=5) l--; else if(v==0 && l==0){ obje.innerHTML='5'; document.frmHero.exp.value='5'; } }
    if(u==1){ v = n>95?100:n+5; if(e!=0){ obje.innerHTML='0'; document.frmHero.exp.value='0'; } else if(l<99) l++; }

    document.getElementById(c+'0').innerHTML = v>0? "<button type='button' class='btn-step' onclick=\"return changeValue(0,'"+c+"')\">−</button>" : "<button type='button' class='btn-step' disabled>−</button>";
    document.getElementById(c+'1').innerHTML = v<99? "<button type='button' class='btn-step' onclick=\"return changeValue(1,'"+c+"')\">+</button>" : "<button type='button' class='btn-step' disabled>+</button>";

    document.getElementById("hlvl").innerHTML=l;
    objd.innerHTML=v;
    objv.value=v;
    document.frmHero.hlvl.value=l;
    return false;
}
function check_unit(el){
    var uname=el.options[el.selectedIndex].text;
    document.getElementById("unt").innerHTML="<img class=\"unit u"+el.value+"\" src=\"img/x.gif\" alt=\""+uname+"\" title=\""+uname+"\" />";
}
function go_url(url){ location=url; return false; }
</script>

<div class="hero-wrap">
    <div class="hero-head">
        <div class="left">
            <div>
                <h2>
                    <span class="hero-name"><?php echo htmlspecialchars($hero['name']);?></span>
                    <span class="lvl">Level <?php echo $hero['level'];?></span>
                </h2>
                <div class="hero-meta"><?php echo ADM_PLAYER; ?><a href="admin.php?p=player&uid=<?php echo $id;?>"><?php echo htmlspecialchars($user['username']);?></a></div>
            </div>
        </div>
        <div><img class="unit u<?php echo $hero['unit'];?>" src="img/x.gif" alt=""></div>
    </div>

<form name="frmHero" action="../GameEngine/Admin/Mods/editHero.php" method="POST">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="admid" value="<?php echo $_SESSION['id'];?>">
    <input type="hidden" name="id" value="<?php echo $id;?>" />
    <input type="hidden" name="hid" value="<?php echo $hid;?>" />
    <input name="hlvl" type="hidden" value="0">

    <div class="card">
        <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#note-pencil"/></svg> <?php echo ADM_BASIC_INFO; ?></h3>
        <div class="body">
            <div class="form-row"><label><?php echo ADM_HERO_NAME; ?></label><div class="field"><input name="hname" type="text" value="<?php echo htmlspecialchars($hero['name']);?>"></div></div>
            <div class="form-row"><label><?php echo ADM_HERO_UNIT; ?></label><div class="field">
                <div class="unit-preview"><span id="unt"><img class="unit u<?php echo $hero['unit'];?>" src="img/x.gif"></span>
                <select name="hunit" onchange="check_unit(this)" style="flex:1;padding:6px 8px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;color:#0f172a;font-size:13px;">
                    <?php
                    /**
                     * Unitatile care pot fi erou pentru tribul jucatorului.
                     *
                     * Inainte se citeau prin variabile dinamice (${'h'.$v}), ceea ce
                     * facea greu de vazut ce se intampla si ascundea erorile daca
                     * lipsea o definitie. Acum construim o lista explicita: un slot
                     * intra doar daca are si datele de erou (hN), si un nume.
                     */
                    $eHeroUnits = [];

                    for ($i = 1; $i < 7; $i++) {
                        $eUnitId = $utribe + $i;

                        if (!isset($GLOBALS['h' . $eUnitId]) || !isset($unarray[$eUnitId])) {
                            continue;
                        }

                        $eHeroUnits[$eUnitId] = $unarray[$eUnitId];
                    }

                    if (!$eHeroUnits) {
                        echo "<option value='" . (int) $hero['unit'] . "'>#" . (int) $hero['unit'] . "</option>";
                    }

                    foreach ($eHeroUnits as $eUnitId => $eUnitName) {
                        echo "<option value='" . $eUnitId . "'"
                           . ((int) $hero['unit'] === $eUnitId ? " selected" : "") . ">"
                           . $eUnitName . "</option>";
                    }
                    ?>
                </select></div>
            </div></div>
            <div class="form-row"><label><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#heart"/></svg> <?php echo ADM_HEALTH; ?></label><div class="field"><input name="hhealth" type="text" value="<?php echo round($hero['health']);?>" style="width:80px;"> %</div></div>
            <div class="form-row"><label><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#sparkle"/></svg> <?php echo ADM_EXPERIENCE; ?></label><div class="field"><b><span id="exp1"><?php echo $expPct;?></span>%</b> <input id="exp" name="exp" type="hidden" value="<?php echo $expPct;?>"></div></div>
        </div>
    </div>

    <div class="card">
        <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#chart-line-up"/></svg> <?php echo ADM_CURRENT_STATS; ?></h3>
        <div class="body" style="font-size:14px;line-height:1.8;">
            <?php
                // punctele nefolosite, nu suma statisticilor calculate (era gresit)
                $eMaxLevel  = isset($hero_levels) ? max(array_keys($hero_levels)) - 1 : 120;
                $eUsed      = (int)$hero['attack'] + (int)$hero['defence'] + (int)$hero['attackbonus']
                            + (int)$hero['defencebonus'] + (int)$hero['regeneration'] + (int)($hero['resources'] ?? 0);
                $eTotal     = 5 + ($hero['level'] * 5);
                $eFree      = max(0, $eTotal - $eUsed);
            ?>
            <div><?php echo ADM_LEVEL; ?><b><?php echo $hero['level'];?></b> / <?php echo $eMaxLevel; ?>
                 | Points used: <b><?php echo $eUsed; ?></b><?php echo ADM_OF; ?><b><?php echo $eTotal; ?></b><?php echo ADM_FREE; ?><b><?php echo $eFree; ?></b>)</div>
            <div><?php echo ADM_OFFENCE; ?><b><?php echo $hero['atk'];?></b> (Lv <?php echo $hero['attack'];?>)</div>
            <div><?php echo ADM_DEFENCE; ?><b><?php echo $hero['di']."/".$hero['dc'];?></b> (Lv <?php echo $hero['defence'];?>)</div>
            <div><?php echo ADM_OFF_BONUS; ?><b><?php echo round(($hero['ob']-1)*100, 1);?>%</b><?php echo ADM_DEF_BONUS; ?><b><?php echo round(($hero['db']-1)*100, 1);?>%</b></div>
            <div><?php echo ADM_REGEN; ?><b><?php echo $hero['regeneration']*5*SPEED;?>/day</b></div>
            <?php if (defined('NEW_FUNCTIONS_HERO_T4') && NEW_FUNCTIONS_HERO_T4) {
                $eResPts  = (int)($hero['resources'] ?? 0);
                $eResType = (int)($hero['res_type'] ?? 0);
                $ePerAll  = defined('HERO_RES_PER_POINT_ALL') ? (int) HERO_RES_PER_POINT_ALL : 3;
                $ePerOne  = defined('HERO_RES_PER_POINT_ONE') ? (int) HERO_RES_PER_POINT_ONE : 10;
                $eNames   = [0=>'all resources',1=>'lumber',2=>'clay',3=>'iron',4=>'crop'];
                $eAmount  = ($eResType>=1 && $eResType<=4)
                    ? (int) round($eResPts * $ePerOne * SPEED)
                    : (int) round($eResPts * $ePerAll * SPEED);
            ?>
            <div><?php echo ADM_RESOURCES; ?><b><?php echo $eAmount; ?>/h</b> (<?php echo $eNames[$eResType] ?? 'all resources'; ?>, Lv <?php echo $eResPts; ?>)</div>
            <?php } ?>
        </div>
    </div>

    <div class="card">
        <h3><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#sword"/></svg> <?php echo ADM_ADD_POINTS; ?></h3>
        <div class="body">
            <?php if($isMax):?>
            <div style="text-align:center;padding:8px;background:var(--warn-soft);border:1px solid var(--warn);border-radius:6px;color:var(--warn);font-size:14px;margin-bottom:10px;">
                <svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#warning"/></svg> Hero is at the maximum level (<?php echo isset($hero_levels) ? max(array_keys($hero_levels)) - 1 : 119; ?>) — no more points can be added.
            </div>
            <?php endif;?>
            <table class="stat-table">
                <thead><tr><th><?php echo ADM_ATTRIBUTE; ?></th><th style="width:80px;text-align:center;"><?php echo ADM_CURRENT; ?></th><th style="width:120px;text-align:center;"><?php echo ADM_ADD; ?></th><th style="width:60px;text-align:center;"><?php echo ADM_NEW; ?></th></tr></thead>
                <tbody>
                <?php
                $attrs = [
                    ['hatk',  'Offence',      $hero['attack']],
                    ['hdef',  'Defence',      $hero['defence']],
                    ['hob',   'Off-Bonus',    $hero['attackbonus']],
                    ['hdb',   'Def-Bonus',    $hero['defencebonus']],
                    ['hrege', 'Regeneration', $hero['regeneration']],
                ];

                // al 6-lea atribut exista doar cu functiile T4 pornite
                if (defined('NEW_FUNCTIONS_HERO_T4') && NEW_FUNCTIONS_HERO_T4) {
                    $attrs[] = ['hres', 'Resources', (int)($hero['resources'] ?? 0)];
                }
                foreach($attrs as $a){
                    $plusBtn = $isMax? "<button type='button' class='btn-step' disabled>+</button>" : "<button type='button' class='btn-step' onclick=\"return changeValue(1,'{$a[0]}')\">+</button>";
                    echo '<tr><td>'.$a[1].'</td><td style="text-align:center;">'.$a[2].'</td><td><div class="ctrl"><span id="'.$a[0].'0"><button type="button" class="btn-step" disabled>−</button></span><div class="val-box" id="'.$a[0].'2">0</div><span id="'.$a[0].'1">'.$plusBtn.'</span></div></td><td><input id="'.$a[0].'" name="'.$a[0].'" type="hidden" value="0"><span id="'.$a[0].'2v">0</span></td></tr>';
                }
               ?>
                </tbody>
            </table>
            <?php if (defined('NEW_FUNCTIONS_HERO_T4') && NEW_FUNCTIONS_HERO_T4) { ?>
            <div class="form-row" style="margin-top:10px;">
                <label><?php echo ADM_PRODUCED_RESOURCE; ?></label>
                <div class="field">
                    <select name="hrestype" style="padding:6px 8px;border:1px solid var(--line);border-radius:6px;background:var(--card);color:var(--ink);font-size:14px;">
                        <?php
                            $eResOpts = [0=>'All resources',1=>'Lumber',2=>'Clay',3=>'Iron',4=>'Crop'];
                            $eCur     = (int)($hero['res_type'] ?? 0);
                            foreach ($eResOpts as $eVal => $eLabel) {
                                echo "<option value='" . $eVal . "'" . ($eCur === $eVal ? " selected" : "") . ">" . $eLabel . "</option>";
                            }
                        ?>
                    </select>
                </div>
            </div>
            <?php } ?>
            <div style="text-align:center;margin-top:10px;font-size:14px;"><?php echo ADM_LEVEL_NOU; ?><b><span id="hlvl">0</span></b></div>
        </div>
    </div>

    <div class="actions">
        <a href="admin.php?p=player&uid=<?php echo $id;?>" class="btn btn-back" onclick="return go_url(this.href)"><?php echo ADM_BACK; ?></a>
        <button type="submit" class="btn btn-save"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#floppy-disk"/></svg> <?php echo ADM_SAVE_HERO; ?></button>
    </div>
</form>
</div>
<?php
}
if(isset($_GET['e'])){ echo '<div style="text-align:center;color:var(--danger);margin-top:10px;"><b>Please fill hero name</b></div>'; }
?>