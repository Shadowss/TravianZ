<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : login.tpl 		                                           ##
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

?>
<div class="login">
  <aside><img src="img/travianz_admin_logo.png" alt="TravianZ <?= ADM_UI_PANEL ?>"></aside>
  <form method="post" action="admin.php">
    <input type="hidden" name="action" value="login">
    <div>
      <h1><?php echo ADM_SERVER_ADMINISTRATION; ?></h1>
      <p><?php echo ADM_SECURE_ACCESS_TO_TRAVIANZ_PANEL; ?></p>
    </div>
    <?php if (($_POST['action'] ?? '') === 'login') { ?>
    <div class="error" role="alert"><?= ADM_UI_LOGIN_FAILED ?></div>
    <?php } ?>
    <label><?php echo ADM_USERNAME; ?>
      <input type="text" name="name" value="<?php echo htmlspecialchars($_SESSION['admin_username'] ?? '', ENT_QUOTES, 'UTF-8')?>" maxlength="20" autocomplete="username" required>
    </label>
    <label><?php echo ADM_PASSWORD; ?>
      <input type="password" name="pw" value="" maxlength="20" autocomplete="current-password" required>
    </label>
    <button type="submit" class="btn main"><?php echo ADM_ACCESS_PANEL; ?></button>
    <small>© 2010-2026 TravianZ Project. Admin panel by Shadow, based on work by Akakori &amp; Elmar, Dzoki and aggenkeech.</small>
  </form>
</div>
