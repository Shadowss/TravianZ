<?php
#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : search.tpl 		                                       ##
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

$types = [
    'player' => [ADM_LOOKUP_PLAYERS,'<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#user"/></svg>'],
    'alliances' => [ADM_LOOKUP_ALLIANCES,'<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#shield"/></svg>'],
    'villages' => [ADM_LOOKUP_VILLAGES,'<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#house-line"/></svg>'],
    'email' => [ADM_LOOKUP_EMAILS,'<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#envelope"/></svg>'],
    'ip' => [ADM_LOOKUP_IPS,'<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#globe"/></svg>'],
    'deleted_players' => [ADM_LOOKUP_DELETED,'<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#trash"/></svg>']
];
$current = $_POST['p']?? 'player';
$search = stripslashes($_POST['s']?? '');
?>
<style>
.search-wrap{max-width:900px;margin:20px auto;font-family:inherit;color:var(--ink)}
.search-head{display:flex;align-items:center;gap:8px;margin-bottom:16px}
.search-head svg{width:24px;height:24px;fill:var(--ink)}
.search-head h2{margin:0;font-size:18px;color:var(--ink)}
.search-card{background:var(--card);border:1px solid var(--line);border-radius:8px;padding:16px;box-shadow:none;color:var(--ink)}
.search-form{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.search-form select,.search-form input{padding:8px 10px;border:1px solid var(--line);border-radius:6px;font-size:14px;background:var(--card);color:var(--ink)}
.search-form select{min-width:180px}
.search-form input[type="text"]{flex:1;min-width:200px}
.search-form input[type="submit"]{background:var(--accent);color:#fff;border:0;padding:8px 16px;border-radius:6px;cursor:pointer;font-weight:bold}
.search-form input[type="submit"]:hover{background:var(--accent)}
.quick-types{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:8px;margin-top:14px}
.qtype{border:1px solid var(--line);border-radius:6px;padding:10px;text-align:center;cursor:pointer;background:var(--sub);transition:.15s;font-size:14px;color:var(--ink)}
.qtype:hover{background:var(--sub);transform:translateY(-1px)}
.qtype.active{background:var(--accent);color:#fff;border-color:var(--accent)}
.qtype span{display:block;font-size:18px;margin-bottom:4px}
.msg-box{margin-top:20px;padding:12px;background:var(--sub);border:1px solid var(--accent);border-radius:6px;text-align:center;color:var(--accent);font-weight:bold}
</style>

<div class="search-wrap">
  <div class="search-head">
    <!-- ICON INLINE -->
    <svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#magnifying-glass"/></svg>
    <h2><?php echo ADM_ADMIN_SEARCH; ?></h2>
  </div>

  <div class="search-card">
    <form action="" method="post" class="search-form" id="searchForm">
      <?php echo csrf_field(); ?>
      <select name="p" id="searchType">
        <?php foreach($types as $k=>$v){?>
          <option value="<?php echo $k;?>" <?php echo $current==$k?'selected':'';?>><?php echo sprintf(ADM_LOOKUP_KIND,$v[0]);?></option>
        <?php }?>
      </select>
      <input type="text" name="s" placeholder="<?php echo ADM_SEARCH_HINT; ?>" value="<?php echo htmlspecialchars($search);?>" autofocus>
      <input type="submit" value="<?php echo ADM_SEARCH_BTN; ?>">
    </form>

    <div class="quick-types">
      <?php foreach($types as $k=>$v){?>
        <div class="qtype <?php echo $current==$k?'active':'';?>" onclick="setType('<?php echo $k;?>')">
          <span><?php echo $v[1];?></span>
          <?php echo $v[0];?>
        </div>
      <?php }?>
    </div>
  </div>

  <?php if(!empty($_GET['msg'])){?>
    <div class="msg-box">
      <?php echo $_GET['msg']=='ursdel'? '<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#check-circle"/></svg> '.ADM_LOOKUP_REMOVED : htmlspecialchars($_GET['msg']);?>
    </div>
  <?php }?>
</div>

<script>
function setType(t){
  document.getElementById('searchType').value = t;
  document.getElementById('searchForm').querySelector('input[name="s"]').focus();
  document.querySelectorAll('.qtype').forEach(el=>el.classList.remove('active'));
  event.currentTarget.classList.add('active');
}
</script>