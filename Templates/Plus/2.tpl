<?php

#################################################################################
##                -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-               ##
## --------------------------------------------------------------------------- ##
##  Filename       : 2.tpl                                                     ##
##  Type           : Plus - Gold Purchase Packages                             ##
## --------------------------------------------------------------------------- ##
##  Developed by   : Shadow                                                    ##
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

include("Templates/Plus/pmenu.tpl");

$plusFeatures = [
    ['title'=>PF_01, 'img'=>'p1', 'text'=>PF_01_T],
    ['title'=>PF_02, 'img'=>'xxl_map', 'text'=>PF_02_T],
    ['title'=>PF_03, 'img'=>'p5', 'text'=>PF_03_T],
    ['title'=>PF_04, 'img'=>'sort', 'text'=>PF_04_T],
    ['title'=>PF_05, 'img'=>'p6', 'text'=>PF_05_T],
    ['title'=>PF_06, 'img'=>'autovv', 'text'=>PF_06_T],
    ['title'=>PF_07, 'img'=>'bfilter', 'text'=>PF_07_T],
    ['title'=>PF_08, 'img'=>'p7', 'text'=>PF_08_T],
    ['title'=>PF_09, 'img'=>'st1', 'text'=>PF_09_T],
    ['title'=>PF_10, 'img'=>'dorf3', 'text'=>PF_10_T],
    ['title'=>PF_11, 'img'=>'p8', 'text'=>PF_11_T],
];

$goldFeatures = [
    ['title'=>GF_01, 'img'=>'p1_25', 'text'=>GF_01_T],
    ['title'=>GF_02, 'img'=>'p2_25', 'text'=>GF_02_T],
    ['title'=>GF_03, 'img'=>'p3_25', 'text'=>GF_03_T],
    ['title'=>GF_04, 'img'=>'p4_25', 'text'=>GF_04_T],
    ['title'=>GF_05, 'img'=>'bau0', 'text'=>GF_05_T],
    ['title'=>GF_06, 'img'=>'npc', 'text'=>GF_06_T],
];
?>
<table id="plus_features" class="features" cellpadding="1" cellspacing="1">
<thead><tr><th colspan="2"><?php echo TZ_FEATURES_OF_TRAVIAN; ?> <span class="plus_g">P</span><span class="plus_o">l</span><span class="plus_g">u</span><span class="plus_o">s</span></th></tr></thead>
<tbody>
<tr><td colspan="2" class="empty"></td></tr>
<?php foreach($plusFeatures as $f): ?>
<tr><th colspan="2"><?= $f['title'] ?></th></tr>
<tr>
    <td class="preview"><a href="plus.php?id=3"><img class="<?= $f['img'] ?>" src="img/x.gif" alt="<?= $f['title'] ?>" /></a></td>
    <td class="text"><?= $f['text'] ?></td>
</tr>
<tr><td colspan="2" class="empty"></td></tr>
<?php endforeach; ?>
</tbody></table>

<table id="gold_features" class="features" cellpadding="1" cellspacing="1">
<thead><tr><th colspan="2"><?php echo TZ_FEATURES_OF_TRAVIAN; ?> <font color="#71D000">G</font><font color="#FF6F0F">o</font><font color="#71D000">l</font><font color="#FF6F0F">d</font></th></tr></thead>
<tbody>
<tr><td colspan="2" class="empty"></td></tr>
<?php foreach($goldFeatures as $f): ?>
<tr><th colspan="2"><?= $f['title'] ?></th></tr>
<tr>
    <td class="preview"><a href="plus.php?id=3"><img class="<?= $f['img'] ?>" src="img/x.gif" alt="<?= $f['title'] ?>" /></a></td>
    <td class="text"><?= $f['text'] ?><br><br><span style="color:#F00"><?php echo TZ_THIS_FEATURE_IS_NOT_INCLUDED_IN_TH; ?></span></td>
</tr>
<tr><td colspan="2" class="empty"></td></tr>
<?php endforeach; ?>
</tbody></table>
</div>