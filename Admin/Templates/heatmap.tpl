<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : heatmap.tpl                                               ##
##  Type           : Admin Panel Frontend for heatmap              	           ##
## --------------------------------------------------------------------------- ##
##  Developed by   : Shadow 		                                           ##
## --------------------------------------------------------------------------- ##
##  Contact        : cata7007@gmail.com                                        ##
##  Project        : TravianZ                                                  ##
##  GitHub         : https://github.com/Shadowss/TravianZ                      ##
## --------------------------------------------------------------------------- ##
##  License        : TravianZ Project                                          ##
##  Copyright      : TravianZ (c) 2010-2026. All rights reserved.              ##
## --------------------------------------------------------------------------- ##
#################################################################################

if (!isset($_SESSION['access']) || $_SESSION['access'] < MULTIHUNTER) {
    echo '<p style="color:#f87171;padding:16px;">Access denied.</p>';
    return;
}

$res  = isset($_GET['res'])  && ctype_digit((string)$_GET['res'])  ? (int)$_GET['res']  : Heatmap::DEFAULT_RES;
$days = isset($_GET['days']) && ctype_digit((string)$_GET['days']) ? (int)$_GET['days'] : Heatmap::DEFAULT_INACTIVE_DAYS;

$data       = Heatmap::grid(['res' => $res, 'inactive_days' => $days]);
$tribeNames = Heatmap::tribeNames();

// Compact payload for the client: [cx,cy,villages,inactive,attacks,pop,dom,x0,y0,x1,y1]
$payload = [];
foreach ($data['cells'] as $c) {
    $payload[] = [$c['cx'], $c['cy'], $c['villages'], $c['inactive'], $c['attacks'], $c['pop'], $c['dom'], $c['x0'], $c['y0'], $c['x1'], $c['y1']];
}
$js = [
    'res'   => $data['res'],
    'max'   => $data['max'],
    'cells' => $payload,
    'tribeNames' => $tribeNames,
];
?>
<style>
.hm-wrap{color:var(--ink);font-family:inherit;font-size:14px;padding:6px 4px 26px;}
.hm-wrap h2{font-size:18px;margin:0 0 4px;color:var(--ink);}
.hm-wrap h2 span{color:var(--warn);}
.hm-intro{color:var(--soft);font-size:13px;margin:0 0 14px;max-width:860px;line-height:1.5;}
.hm-filter{background:var(--card);border:1px solid var(--line);border-radius:8px;padding:12px 14px;display:flex;flex-wrap:wrap;gap:14px;align-items:flex-end;margin-bottom:14px;}
.hm-filter label{display:block;font-size:13px;text-transform:none;letter-spacing:normal;color:var(--soft);margin-bottom:4px;}
.hm-filter input{background:var(--card);border:1px solid var(--line);border-radius:6px;color:var(--ink);padding:6px 8px;width:90px;}
.hm-filter button{background:var(--accent);color:#fff;font-weight:bold;border:0;border-radius:6px;padding:8px 16px;cursor:pointer;}
.hm-layers{display:flex;gap:8px;margin-bottom:12px;flex-wrap:wrap;}
.hm-layers button{background:var(--card);color:var(--ink);border:1px solid var(--field);border-radius:6px;padding:8px 16px;cursor:pointer;font-size:14px;}
.hm-layers button.active{background:var(--accent);color:#fff;border-color:var(--accent);font-weight:bold;}
.hm-stage{display:block;}
.hm-map{position:relative;background:var(--card);border:1px solid var(--line);border-radius:8px;padding:8px;text-align:center;}
.hm-map svg{display:inline-block;background:#0a0f1c;border-radius:4px;width:100%;height:auto;max-width:600px;}
.hm-below{display:flex;gap:14px;align-items:flex-start;margin-top:14px;}
.hm-below .hm-card{flex:1 1 0;min-width:0;margin-bottom:0;}
.hm-tip{position:absolute;pointer-events:none;background:var(--card);border:1px solid var(--line);border-radius:6px;padding:7px 9px;font-size:13px;color:var(--ink);display:none;z-index:10;white-space:nowrap;box-shadow:none;}
.hm-side{flex:0 0 186px;min-width:0;}
.hm-card{background:var(--card);border:1px solid var(--line);border-radius:8px;padding:12px 14px;margin-bottom:14px;}
.hm-card h3{margin:0 0 8px;font-size:14px;color:var(--ink);text-transform:none;letter-spacing:normal;}
.hm-stat{display:flex;justify-content:space-between;padding:3px 0;color:var(--ink);}
.hm-stat b{color:var(--ink);}
.hm-legend{display:flex;flex-direction:column;gap:5px;}
.hm-legend .row{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--ink);}
.hm-legend .sw{width:16px;height:12px;border-radius:3px;display:inline-block;}
.hm-scale{height:12px;border-radius:3px;margin:4px 0;}
.hm-note{color:var(--soft);font-size:13px;margin-top:6px;line-height:1.4;}
.tribebar{display:flex;height:16px;border-radius:4px;overflow:hidden;margin-top:6px;}
.tribebar span{display:block;height:100%;}
</style>

<div class="hm-wrap">
    <h2><?php echo ADM_WORLD_MAP; ?> <span><?php echo ADM_HEATMAP; ?></span></h2>
    <p class="hm-intro"><?php echo ADM_DENSITY_OVERLAYS_ON_THE_WORLD_GRID_TO_HELP_W; ?></p>

    <form method="get" action="admin.php" class="hm-filter">
        <input type="hidden" name="p" value="heatmap">
        <div>
            <label><?php echo ADM_GRID_RESOLUTION; ?></label>
            <input type="number" name="res" min="<?php echo Heatmap::MIN_RES; ?>" max="<?php echo Heatmap::MAX_RES; ?>" value="<?php echo (int)$data['res']; ?>">
        </div>
        <div>
            <label><?php echo ADM_INACTIVE_AFTER_DAYS; ?></label>
            <input type="number" name="days" min="1" max="365" value="<?php echo (int)$data['inactive_days']; ?>">
        </div>
        <button type="submit"><?php echo ADM_REBUILD; ?></button>
    </form>

    <div class="hm-layers">
        <button data-layer="density" class="active"><?php echo ADM_VILLAGE_DENSITY; ?></button>
        <button data-layer="tribe"><?php echo ADM_TRIBE_DENSITY; ?></button>
        <button data-layer="inactive"><?php echo ADM_INACTIVITY; ?></button>
        <button data-layer="attacks"><?php echo ADM_ATTACKS; ?></button>
    </div>

    <div class="hm-stage">
        <div class="hm-map">
            <svg id="hm-svg" viewBox="0 0 600 600" preserveAspectRatio="xMidYMid meet"></svg>
            <div class="hm-tip" id="hm-tip"></div>
        </div>

        <div class="hm-below">
            <div class="hm-card">
                <h3><?php echo ADM_SUMMARY; ?></h3>
                <div class="hm-stat"><span><?php echo ADM_PLAYER_VILLAGES; ?></span><b><?php echo number_format($data['totals']['villages']); ?></b></div>
                <div class="hm-stat"><span><?php echo ADM_PLAYERS; ?></span><b><?php echo number_format($data['totals']['players']); ?></b></div>
                <div class="hm-stat"><span><?php echo ADM_INACTIVE_VILLAGES; ?></span><b><?php echo number_format($data['totals']['inactive']); ?></b></div>
                <div class="hm-stat"><span><?php echo ADM_ATTACKS_IN_FLIGHT; ?></span><b><?php echo number_format($data['totals']['attacks']); ?></b></div>
                <div class="hm-note">Map <?php echo (int)$data['world_max']; ?>&times;<?php echo (int)$data['world_max']; ?> radius, <?php echo (int)$data['res']; ?>&times;<?php echo (int)$data['res']; ?> grid (&asymp;<?php echo (int)round($data['cell_span']); ?> tiles/cell).</div>
            </div>

            <div class="hm-card">
                <h3 id="hm-legend-title"><?php echo ADM_LEGEND; ?></h3>
                <div class="hm-legend" id="hm-legend"></div>
            </div>

            <div class="hm-card">
                <h3><?php echo ADM_TRIBE_TOTALS; ?></h3>
                <?php
                $tt = $data['tribe_totals'];
                $sum = array_sum($tt);
                $tribeColors = [1=>'#dc2626',2=>'#2563eb',3=>'#16a34a',6=>'#a16207',7=>'#d97706',8=>'#7c3aed',9=>'#0891b2'];
                if ($sum > 0):
                ?>
                    <div class="tribebar">
                        <?php foreach ($tt as $t => $n): if ($n<=0) continue; ?>
                            <span style="width:<?php echo round($n/$sum*100,2); ?>%;background:<?php echo $tribeColors[$t]??'#64748b'; ?>;" title="<?php echo e(($tribeNames[$t]??('Tribe '.$t)).': '.$n); ?>"></span>
                        <?php endforeach; ?>
                    </div>
                    <?php foreach ($tt as $t => $n): if ($n<=0) continue; ?>
                        <div class="hm-stat"><span><span class="sw" style="background:<?php echo $tribeColors[$t]??'#64748b'; ?>;display:inline-block;width:10px;height:10px;border-radius:2px;margin-right:6px;"></span><?php echo e($tribeNames[$t]??('Tribe '.$t)); ?></span><b><?php echo number_format($n); ?></b></div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="hm-note"><?php echo ADM_NO_PLAYER_VILLAGES_FOUND; ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
(function(){
    var HM = <?php echo json_encode($js); ?>;
    var SIZE = 600, res = HM.res, px = SIZE / res;
    var svg = document.getElementById('hm-svg');
    var tip = document.getElementById('hm-tip');
    var legend = document.getElementById('hm-legend');
    var legendTitle = document.getElementById('hm-legend-title');
    var SVGNS = 'http://www.w3.org/2000/svg';
    var layer = 'density';

    var tribeColors = {1:'#dc2626',2:'#2563eb',3:'#16a34a',6:'#a16207',7:'#d97706',8:'#7c3aed',9:'#0891b2'};

    // Idx map: cx,cy -> cell array. cell = [cx,cy,vil,inact,atk,pop,dom,x0,y0,x1,y1]
    var rects = [];
    function mix(a,b,t){ // hex lerp
        function h(x){return parseInt(x,16);}
        var ar=h(a.substr(1,2)),ag=h(a.substr(3,2)),ab=h(a.substr(5,2));
        var br=h(b.substr(1,2)),bg=h(b.substr(3,2)),bb=h(b.substr(5,2));
        var r=Math.round(ar+(br-ar)*t),g=Math.round(ag+(bg-ag)*t),bl=Math.round(ab+(bb-ab)*t);
        return 'rgb('+r+','+g+','+bl+')';
    }
    function colorFor(cell){
        var v=cell[2],inact=cell[3],atk=cell[4],dom=cell[6];
        if(layer==='density'){
            if(v<=0) return null;
            var t=HM.max.villages? v/HM.max.villages:0;
            return mix('#1e293b','#f97316',Math.pow(t,0.6));
        }
        if(layer==='inactive'){
            if(inact<=0) return null;
            var t=HM.max.inactive? inact/HM.max.inactive:0;
            return mix('#1e293b','#a855f7',Math.pow(t,0.6));
        }
        if(layer==='attacks'){
            if(atk<=0) return null;
            var t=HM.max.attacks? atk/HM.max.attacks:0;
            return mix('#1e293b','#ef4444',Math.pow(t,0.5));
        }
        if(layer==='tribe'){
            if(!dom||v<=0) return null;
            var base=tribeColors[dom]||'#64748b';
            var t=HM.max.villages? v/HM.max.villages:0;
            return mix('#111827',base,0.35+0.65*Math.pow(t,0.5));
        }
        return null;
    }

    // build rects once
    HM.cells.forEach(function(cell){
        var r=document.createElementNS(SVGNS,'rect');
        r.setAttribute('x',cell[0]*px);
        r.setAttribute('y',cell[1]*px);
        r.setAttribute('width',Math.ceil(px));
        r.setAttribute('height',Math.ceil(px));
        r.setAttribute('shape-rendering','crispEdges');
        r.style.cursor='crosshair';
        r._cell=cell;
        r.addEventListener('mousemove',function(e){ showTip(e,cell); });
        r.addEventListener('mouseleave',function(){ tip.style.display='none'; });
        svg.appendChild(r);
        rects.push(r);
    });

    function showTip(e,cell){
        var names=HM.tribeNames||{};
        var domName = cell[6]? (names[cell[6]]||('Tribe '+cell[6])) : '-';
        tip.innerHTML =
            '<b>x '+cell[7]+'..'+cell[9]+' , y '+cell[8]+'..'+cell[10]+'</b><br>'+
            'villages: '+cell[2]+' &nbsp; pop: '+cell[5].toLocaleString()+'<br>'+
            'inactive: '+cell[3]+' &nbsp; attacks: '+cell[4]+'<br>'+
            'dominant: '+domName;
        var host=svg.parentNode.getBoundingClientRect();
        tip.style.left=(e.clientX-host.left+12)+'px';
        tip.style.top=(e.clientY-host.top+12)+'px';
        tip.style.display='block';
    }

    function paint(){
        rects.forEach(function(r){
            var c=colorFor(r._cell);
            if(c===null){ r.setAttribute('fill','#0a0f1c'); r.setAttribute('fill-opacity','0'); }
            else { r.setAttribute('fill',c); r.setAttribute('fill-opacity','1'); }
        });
        drawLegend();
    }

    function drawLegend(){
        var titles={density:'Village density',tribe:'Tribe density',inactive:'Inactivity',attacks:'Attacks'};
        legendTitle.textContent=titles[layer]||'Legend';
        if(layer==='tribe'){
            var html=''; var names=HM.tribeNames||{};
            Object.keys(tribeColors).forEach(function(t){
                if(names[t]) html+='<div class="row"><span class="sw" style="background:'+tribeColors[t]+'"></span>'+names[t]+'</div>';
            });
            legend.innerHTML=html+'<div class="hm-note">Cell shows the dominant tribe; brighter = more villages.</div>';
            return;
        }
        var grad={density:['#1e293b','#f97316'],inactive:['#1e293b','#a855f7'],attacks:['#1e293b','#ef4444']}[layer];
        var maxKey={density:'villages',inactive:'inactive',attacks:'attacks'}[layer];
        var mx=HM.max[maxKey]||0;
        legend.innerHTML=
            '<div class="hm-scale" style="background:linear-gradient(90deg,'+grad[0]+','+grad[1]+')"></div>'+
            '<div class="row"><span>0</span><span style="margin-left:auto">'+mx+'</span></div>'+
            '<div class="hm-note">Darker/brighter cells = higher count in that region.</div>';
    }

    var btns=document.querySelectorAll('.hm-layers button');
    btns.forEach(function(b){
        b.addEventListener('click',function(){
            btns.forEach(function(x){x.classList.remove('active');});
            b.classList.add('active');
            layer=b.getAttribute('data-layer');
            paint();
        });
    });

    paint();
})();
</script>
