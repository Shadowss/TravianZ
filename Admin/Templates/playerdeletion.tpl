<div style="background:var(--sub); border:1px solid var(--warn); color:var(--ink); padding:12px 16px; margin:12px 0; border-radius:10px; display:flex; justify-content:space-between; align-items:center; font-size:14px;">
    <div>
        <i class="fa fa-exclamation-triangle" style="color:var(--warn); margin-right:6px;"></i><?php echo ADM_THE_ACCOUNT_WILL_BE_DELETED_IN; ?><strong style="color:var(--warn);"><?php echo $delTime; ?></strong>
    </div>
    <a href="?p=player&uid=<?php echo $user['id']; ?>&action=StopDel" 
       onclick="return confirm('Cancel deletion for <?php echo htmlspecialchars(addslashes($user['username'])); ?>?');"
       title="<?php echo ADM_CANCEL_DELETION; ?>"
       style="background:var(--danger); color:#fff; text-decoration:none; padding:6px 10px; border-radius:6px; font-weight:bold;"><svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#x"/></svg> <?php echo ADM_CANCEL_3; ?></a>
</div>