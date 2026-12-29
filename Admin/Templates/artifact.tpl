<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : artifact.tpl                                              ##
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

include_once("../GameEngine/Artifacts.php");

$artifact = reset($database->getOwnArtefactInfo($_GET['did']));
$artifactOfTheFool = !empty($artifact) && $artifact['type'] == 8;
$artifactInfo = $artifact ? Artifacts::getArtifactInfo($artifact) : null;
?>
<style>
.artifact-modern{font-family:inherit}
.artifact-table{width:100%;border-collapse:collapse;font-size:14px;table-layout:fixed}
.artifact-table th{background:var(--sub);padding:6px 4px;text-align:center;font-weight:600;color:var(--ink);border-bottom:1px solid var(--line);font-size:13px;text-transform:none;letter-spacing:normal}
.artifact-table td{padding:8px 4px;border-bottom:1px solid var(--line);text-align:center;vertical-align:middle;color:var(--ink);word-break:break-word}
.artifact-table td.icon{width:26px}
.artifact-table td.del{width:26px}
.artifact-table td.name{font-weight:600;color:var(--ink)}
.artifact-table tr:last-child td{border-bottom:0}
.artifact-empty{padding:14px;text-align:center;color:var(--soft);font-style:italic;font-size:14px}
.artifact-foot{padding:6px 2px 0;font-size:14px}
.artifact-foot a{color:var(--accent);text-decoration:none;font-weight:500}
.artifact-foot a:hover{text-decoration:underline}
</style>

<div class="artifact-modern">
<?php if(empty($artifact)): ?>
    <div class="artifact-empty"><?php echo NO_ARTEFACTS; ?></div>
<?php else: ?>
    <table class="artifact-table">
        <thead>
            <tr>
                <th class="del"></th>
                <th class="icon"></th>
                <th><?php echo ADM_NAME; ?></th>
                <th><?php echo ADM_BONUS; ?></th>
                <th><?php echo ADM_AREA_OF_EFFECT; ?></th>
                <th><?php echo ADM_TIME_OF_CONQUER; ?></th>
                <th><?php echo ADM_TIME_OF_ACTIVATION; ?></th>
                <?php if($artifactOfTheFool) echo '<th>Next activation</th>'; ?>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="del"><a href="?action=delArtifact&artid=<?php echo $artifact['id']; ?>&del=0" onclick="return del('arti',<?php echo $artifact['id']; ?>)"><img src="../img/admin/del.gif"></a></td>
                <td class="icon"><img class="artefact_icon_<?php echo $artifact['type']; ?>" src="../img/x.gif"></td>
                <td class="name"><?php echo htmlspecialchars($artifact['name']); ?></td>
                <td><?php echo $artifactInfo['bonus']; ?></td>
                <td><?php echo $artifactInfo['effectInfluence']; ?></td>
                <td><?php echo date("d.m.Y H:i:s", $artifact['conquered']); ?></td>
                <td><b><?php echo $artifactInfo['active']; ?></b></td>
                <?php if($artifactOfTheFool) echo '<td>'.$artifactInfo['nextEffect'].'</td>'; ?>
            </tr>
        </tbody>
    </table>
<?php endif; ?>

<?php if($village['owner'] != 3 && !empty($artifact)): ?>
    <div class="artifact-foot">
        <a href="admin.php?action=returnArtifact&artid=<?php echo $artifact['id']; ?>"><?php echo ADM_RETURN_TO_NATARS; ?></a>
    </div>
<?php endif; ?>
</div>