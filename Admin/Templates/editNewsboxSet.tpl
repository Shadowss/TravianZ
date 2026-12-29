<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : editNewsboxSet.tpl                                        ##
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
if (!isset($_SESSION)) {
 session_start();
}
if($_SESSION['access'] < 9) die(ACCESS_DENIED_ADMIN);
?>
<style>
.config-wrap{max-width:1100px;margin:0 auto;font-family:inherit}
.config-title{text-align:center;font-size:20px;font-weight:800;margin:8px 0 12px;color:var(--ink)}
.config-card{background:var(--card);border:1px solid var(--line);border-radius:8px;margin-bottom:10px;overflow:hidden;box-shadow:none}
.config-head{display:flex;justify-content:space-between;align-items:center;padding:7px 10px;background:var(--sub);color:var(--ink);font-weight:600;font-size:14px;line-height:1}
.edit-btn{display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:4px;transition:.15s}
.edit-btn:hover{background:var(--sub)}
.edit-btn svg{width:14px;height:14px;transition:.15s}
.edit-btn:hover svg{stroke:#fff;transform:scale(1.05)}
.config-table{width:100%;border-collapse:collapse}
.config-table tr{border-top:1px solid var(--line)}
.config-table tr:first-child{border-top:0}
.config-table td{padding:5px 8px;vertical-align:middle;font-size:14px;line-height:1.25}
.config-table td.b{background:var(--sub);font-weight:700;color:var(--ink);text-transform:none;font-size:13px;letter-spacing:normal;padding:4px 8px}
.config-table td:first-child{color:var(--ink);width:60%}
.config-table td:last-child{color:var(--ink);font-weight:500}
.badge.green{background:var(--accent-soft);color:var(--accent)}
.badge.red{background:var(--danger-soft);color:var(--danger)}
.badge.blue{background:var(--accent-soft);color:var(--accent)}
.badge.gray{background:var(--sub);color:var(--ink)}
.config-table input.fm, .config-table select{padding:4px 6px;border:1px solid var(--line);border-radius:4px;font-size:14px}
.tooltip{cursor:help;margin-left:4px}
.config-actions{display:flex;justify-content:space-between;align-items:center;margin-top:12px}
.btn-back,.btn-save{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:6px;font-weight:600;font-size:14px;text-decoration:none;cursor:pointer;transition:.15s;border:1px solid transparent}
.btn-back{background:var(--sub);color:var(--ink);border-color:var(--line)}
.btn-back:hover{background:var(--sub)}
.btn-save{background:var(--accent);color:#fff;box-shadow:none}
.btn-save:hover{background:var(--accent);transform:translateY(-1px)}
.btn-save:active{transform:translateY(0)}
.btn-save svg{width:14px;height:14px}
</style>

<div class="config-wrap">
    <div class="config-title"><?php echo SERV_CONFIG ?></div>
    
    <form action="../GameEngine/Admin/Mods/editNewsboxSet.php" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" id="id" value="<?php echo $_SESSION['id']; ?>">
        
        <div class="config-card">
            <div class="config-head">
                <span><?php echo EDIT_NEWSBOX_SETT ?></span>
            </div>
            <table class="config-table">
                <tbody>
                <tr>
                    <td class="b"><?php echo EDIT_NEWSBOX1 ?> <em class="tooltip">?<span class="classic"><?php echo EDIT_NEWSBOX1_TOOLTIP ?></span></em></td>
                    <td>
                        <select name="box1">
                            <option value="true" <?php if (NEWSBOX1==true) echo "selected";?>><?php echo ADM_ENABLE; ?></option>
                            <option value="false" <?php if (NEWSBOX1==false) echo "selected";?>><?php echo ADM_DISABLE; ?></option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="b"><?php echo EDIT_NEWSBOX2 ?> <em class="tooltip">?<span class="classic"><?php echo EDIT_NEWSBOX2_TOOLTIP ?></span></em></td>
                    <td>
                        <select name="box2">
                            <option value="true" <?php if (NEWSBOX2==true) echo "selected";?>><?php echo ADM_ENABLE; ?></option>
                            <option value="false" <?php if (NEWSBOX2==false) echo "selected";?>><?php echo ADM_DISABLE; ?></option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="b"><?php echo EDIT_NEWSBOX3 ?> <em class="tooltip">?<span class="classic"><?php echo EDIT_NEWSBOX3_TOOLTIP ?></span></em></td>
                    <td>
                        <select name="box3">
                            <option value="true" <?php if (NEWSBOX3==true) echo "selected";?>><?php echo ADM_ENABLE; ?></option>
                            <option value="false" <?php if (NEWSBOX3==false) echo "selected";?>><?php echo ADM_DISABLE; ?></option>
                        </select>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    <div class="config-actions">
        <a href="../Admin/admin.php?p=config" class="btn-back">
        ‹ <?php echo EDIT_BACK ?>
        </a>
    <button type="submit" class="btn-save">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
            <polyline points="17 21 17 13 7 13 7 21"/>
        </svg><?php echo ADM_SAVE; ?></button>
</div>
    </form>
</div>
