<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : users.tpl 		                                           ##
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
if($_SESSION['access'] < MULTIHUNTER) die("Access Denied!");

$filter = $_GET['filter']??'all';
$page = max(1, (int)($_GET['upage']??1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$where = "1=1";
if($filter=='admins') $where = "access >= 8";
elseif($filter=='normal') $where = "access = 2";
elseif($filter=='banned') $where = "access = 0";
elseif($filter=='online') $where = "timestamp > ".(time()-900);

$totalRes = mysqli_query($GLOBALS['link'], "SELECT COUNT(*) AS cnt FROM ".TB_PREFIX."users WHERE $where");
$totalUsers = (int)(mysqli_fetch_assoc($totalRes)['cnt']??0);
$totalPages = max(1, (int)ceil($totalUsers / $perPage));
if($page>$totalPages){$page=$totalPages;$offset=($page-1)*$perPage;}

$result = mysqli_query($GLOBALS['link'], "
    SELECT id, username, email, access, tribe, gold, timestamp
    FROM ".TB_PREFIX."users
    WHERE $where
    ORDER BY id DESC
    LIMIT $perPage OFFSET $offset
");

function tribeLabel($t){
    $t = (int)$t;
    switch($t){
        case 1: return array('Roman','🏛','#c0392b');
        case 2: return array('Teuton','🪓','#7f8c8d');
        case 3: return array('Gaul','🌾','#27ae60');
        case 4: return array('Nature','🌲','#16a085');
        case 5: return array('Natars','👑','#8e44ad');
        case 6: return array('Huns','🐎','#a16207');
        case 7: return array('Egyptians','🏺','#d97706');
        case 8: return array('Spartans','🛡','#7c3aed');
        case 9: return array('Vikings','🪓','#0891b2');
        default: return array('N/A','❓','#95a5a6');
    }
}
function accessBadge($a){
    $a = (int)$a;
    if($a == 9) return array('Admin','high');
    if($a == 8) return array('Multihunter','high');
    if($a == 2) return array('Normal','good');
    if($a == 0) return array('Banned','bad');
    return array('Lvl '.$a,'');
}
?>
<div class="page-head">
  <div>
    <h1><?php echo ADMIN_USERS; ?></h1>
    <p><?= sprintf(ADM_TAB_FOUND,$totalUsers) ?></p>
  </div>
  <?php if ($_SESSION['access'] == ADMIN) { ?><a class="btn main" href="admin.php?p=addUsers"><?php echo ADMIN_CREATE_USERS; ?></a><?php } ?>
</div>

<section class="box">
  <header>
    <div class="tabs">
      <?php foreach (['all'=>ADM_ALL,'admins'=>ADM_ADMINS,'normal'=>ADM_NORMAL_USER,'banned'=>ADM_BANNED,'online'=>ADM_ONLINE] as $k=>$label) { ?>
      <a href="?p=users&filter=<?php echo $k;?>"<?php echo $filter==$k?' class="on"':'';?>><?php echo $label;?></a>
      <?php } ?>
    </div>
    <input type="search" id="userSearch" style="width:240px" placeholder="<?php echo ADM_SEARCH_PH; ?>" aria-label="<?php echo ADM_SEARCH_PH; ?>" oninput="filterUsers()">
  </header>
  <div class="scroll">
    <table class="list" id="usersTable">
      <thead>
        <tr>
          <th class="n"><?php echo ADM_ID; ?></th>
          <th><?php echo ADM_USERNAME; ?></th>
          <th><?php echo ADM_EMAIL; ?></th>
          <th><?php echo ADM_ACCESS; ?></th>
          <th><?php echo ADM_TRIBE; ?></th>
          <th class="n"><?php echo ADM_GOLD; ?></th>
          <th><?php echo ADM_LAST_ACTIVITY; ?></th>
        </tr>
      </thead>
      <tbody>
        <?php while($r=mysqli_fetch_assoc($result)){
            $t=tribeLabel($r['tribe']); $a=accessBadge($r['access']);
            $last = $r['timestamp']? date('d.m H:i',$r['timestamp']) : '-';
            $isOnline = $r['timestamp'] && $r['timestamp'] > time()-900;
            $email = htmlspecialchars($r['email']??'');
     ?>
        <tr>
          <td class="n"><?php echo (int)$r['id'];?></td>
          <td><a href="?p=player&uid=<?php echo (int)$r['id'];?>"><b><?php echo htmlspecialchars($r['username']);?></b></a></td>
          <td><?php echo $email!==''? '<a href="mailto:'.$email.'">'.$email.'</a>' : '-';?></td>
          <td><span class="tag <?php echo $a[1];?>"><?php echo $a[0];?></span></td>
          <td><?php echo $t[0];?></td>
          <td class="n"><?php echo (int)$r['gold'];?></td>
          <td><?php if($isOnline) echo '<span class="dot"></span>'; echo $last;?></td>
        </tr>
        <?php }?>
      </tbody>
    </table>
  </div>
</section>

<?php if($totalPages>1){?>
<div class="tabs" style="justify-content:center">
  <?php if($page>1){?><a href="?p=users&filter=<?php echo urlencode((string) $filter);?>&upage=<?php echo $page-1;?>"><?php echo ADM_PREV; ?></a><?php }?>
  <a class="on" aria-current="page"><?php echo $page;?> / <?php echo $totalPages;?></a>
  <?php if($page<$totalPages){?><a href="?p=users&filter=<?php echo urlencode((string) $filter);?>&upage=<?php echo $page+1;?>"><?php echo ADM_NEXT; ?></a><?php }?>
</div>
<?php }?>

<script>
function filterUsers(){
  var q=document.getElementById('userSearch').value.toLowerCase();
  var rows=document.querySelectorAll('#usersTable tbody tr');
  for(var i=0;i<rows.length;i++){
    rows[i].style.display = rows[i].innerText.toLowerCase().indexOf(q)>-1? '':'none';
  }
}
</script>