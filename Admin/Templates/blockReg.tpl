<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : blockReg.tpl                                              ##
##  Type           : Admin Panel Frontend for block User Names                 ##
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

if (!isset($_SESSION['access']) || $_SESSION['access'] < ADMIN) {
    echo '<p style="color:var(--danger);padding:16px;">Access denied.</p>';
    return;
}

$blocks = RegBlock::all();
$msg    = isset($_GET['msg']) ? (string)$_GET['msg'] : '';

$typeLabel = [
    RegBlock::T_USERNAME => 'Username',
    RegBlock::T_EMAIL    => 'E-mail address',
    RegBlock::T_DOMAIN   => 'E-mail domain',
];
?>
<style>
.rb-wrap{color:var(--ink);font-family:inherit;font-size:14px;padding:6px 4px 26px;}
.rb-wrap h2{font-size:18px;margin:0 0 4px;color:var(--ink);}
.rb-wrap h2 span{color:var(--warn);}
.rb-intro{color:var(--soft);font-size:13px;margin:0 0 14px;max-width:820px;line-height:1.5;}
.rb-msg{background:var(--accent-soft);border:1px solid var(--accent);color:var(--accent);border-radius:6px;padding:8px 12px;font-size:13px;margin-bottom:14px;}
.rb-card{background:var(--card);border:1px solid var(--line);border-radius:8px;padding:14px 16px;margin-bottom:18px;}
.rb-card h3{margin:0 0 10px;font-size:14px;color:var(--ink);font-weight:bold;}
.rb-add{display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;}
.rb-add label{display:block;font-size:13px;text-transform:none;letter-spacing:normal;color:var(--soft);margin-bottom:4px;}
.rb-add select,.rb-add input{background:var(--card);border:1px solid var(--line);border-radius:6px;color:var(--ink);padding:7px 9px;}
.rb-add input.val{width:230px;}
.rb-add input.note{width:180px;}
.rb-add button{background:var(--accent);color:#fff;font-weight:bold;border:0;border-radius:6px;padding:9px 18px;cursor:pointer;}
.rb-hint{color:var(--soft);font-size:13px;margin-top:8px;}
.rb-table{width:100%;border-collapse:collapse;background:var(--card);border:1px solid var(--line);border-radius:8px;overflow:hidden;}
.rb-table th{background:var(--sub);text-align:left;padding:9px 10px;font-size:13px;text-transform:none;letter-spacing:normal;color:var(--soft);border-bottom:1px solid var(--line);}
.rb-table td{padding:9px 10px;border-bottom:1px solid var(--line);vertical-align:middle;}
.rb-table tr:hover td{background:var(--sub);}
.rb-type{display:inline-block;padding:2px 8px;border-radius:10px;font-size:13px;font-weight:bold;text-transform:none;letter-spacing:normal;}
.t-username{background:var(--accent-soft);color:var(--accent);}
.t-email{background:var(--accent);color:#fff;}
.t-domain{background:var(--accent);color:#fff;}
.rb-val{font-family:monospace;color:var(--ink);}
.rb-note{color:var(--soft);font-size:13px;}
.rb-del{background:var(--danger);color:#fff;border:0;border-radius:5px;padding:5px 12px;font-size:13px;cursor:pointer;}
.rb-del:hover{background:var(--danger);color:#fff;}
.rb-empty{padding:24px;text-align:center;color:var(--soft);}
</style>

<div class="rb-wrap">
    <h2><?php echo ADM_REGISTRATION; ?> <span><?php echo ADM_BLOCKLIST; ?></span></h2>
    <p class="rb-intro"><?php echo ADM_BLOCK_NEW_REGISTRATIONS_BY_A_SPECIFIC; ?> <b><?php echo ADM_USERNAME_3; ?></b><?php echo ADM_A_SPECIFIC; ?> <b><?php echo ADM_E_MAIL_ADDRESS_2; ?></b> <?php echo ADM_OR_A_WHOLE; ?> <b><?php echo ADM_E_MAIL_DOMAIN; ?></b> <?php echo ADM_E_G_AN_OBSCENE_USERNAME_OR_THE_ENTIRE; ?> <span class="rb-val">yahoo.com</span> <?php echo ADM_DOMAIN_MATCHING_IS_EXACT_AND_CASE_INSENSITIV; ?></p>

    <?php if ($msg !== ''): ?>
        <div class="rb-msg"><?php echo e($msg); ?></div>
    <?php endif; ?>

    <div class="rb-card">
        <h3><?php echo ADM_ADD_A_BLOCK; ?></h3>
        <form method="post" action="../GameEngine/Admin/Mods/blockReg.php" class="rb-add">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="do" value="add">
            <div>
                <label><?php echo ADM_TYPE; ?></label>
                <select name="type">
                    <option value="<?php echo RegBlock::T_USERNAME; ?>"><?php echo ADM_USERNAME; ?></option>
                    <option value="<?php echo RegBlock::T_EMAIL; ?>"><?php echo ADM_E_MAIL_ADDRESS; ?></option>
                    <option value="<?php echo RegBlock::T_DOMAIN; ?>"><?php echo ADM_E_MAIL_DOMAIN_2; ?></option>
                </select>
            </div>
            <div>
                <label><?php echo ADM_VALUE; ?></label>
                <input class="val" type="text" name="value" maxlength="255" placeholder="e.g. BadName / spam@x.com / yahoo.com" required>
            </div>
            <div>
                <label><?php echo ADM_NOTE_OPTIONAL; ?></label>
                <input class="note" type="text" name="note" maxlength="255" placeholder="<?php echo ADM_REASON_2; ?>">
            </div>
            <button type="submit"><?php echo ADM_ADD_BLOCK; ?></button>
        </form>
        <div class="rb-hint"><?php echo ADM_DOMAIN_ENTER_JUST_THE_DOMAIN; ?><span class="rb-val">yahoo.com</span><?php echo ADM_WITH_OR_WITHOUT_THE_LEADING_E_MAIL_THE_FULL; ?></div>
    </div>

    <div class="rb-card" style="padding:0;overflow:hidden;">
        <?php if (empty($blocks)): ?>
            <div class="rb-empty"><?php echo ADM_NO_REGISTRATION_BLOCKS_YET; ?></div>
        <?php else: ?>
            <table class="rb-table">
                <thead>
                    <tr>
                        <th style="width:130px;"><?php echo ADM_TYPE; ?></th>
                        <th><?php echo ADM_VALUE; ?></th>
                        <th><?php echo ADM_NOTE; ?></th>
                        <th style="width:150px;"><?php echo ADM_ADDED; ?></th>
                        <th style="width:90px;"></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($blocks as $b):
                    $t = $b['type'];
                    $tClass = $t === RegBlock::T_USERNAME ? 't-username' : ($t === RegBlock::T_EMAIL ? 't-email' : 't-domain');
                ?>
                    <tr>
                        <td><span class="rb-type <?php echo $tClass; ?>"><?php echo e($typeLabel[$t] ?? $t); ?></span></td>
                        <td class="rb-val"><?php echo e($b['value']); ?></td>
                        <td class="rb-note"><?php echo $b['note'] !== '' ? e($b['note']) : '&mdash;'; ?></td>
                        <td class="rb-note"><?php echo $b['time'] ? date('Y-m-d H:i', (int)$b['time']) : '&mdash;'; ?></td>
                        <td>
                            <form method="post" action="../GameEngine/Admin/Mods/blockReg.php" onsubmit="return confirm('Remove this block?');">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="do" value="remove">
                                <input type="hidden" name="id" value="<?php echo (int)$b['id']; ?>">
                                <button type="submit" class="rb-del"><?php echo ADM_REMOVE; ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
