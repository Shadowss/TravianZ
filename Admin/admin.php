<?php

#################################################################################
##              -= YOU MAY NOT REMOVE OR CHANGE THIS NOTICE =-                 ##
## --------------------------------------------------------------------------- ##
##  Filename       : admin.php                      	                       ##
##  Type           : Admin Main Page (engine)                                  ##
## --------------------------------------------------------------------------- ##
##  Developed by   : Dzoki 						                               ##
##  Refactored by  : Shadow                                                    ##
##  Redesign by    : Shadow                                                    ##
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

// ─── SESSION ─────────────────────────────────────────────────────────────────
// Harden session cookie before session_start() — has no effect after.
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

// ─── CSRF PROTECTION ──────────────────────────────────────────────────────────
// Token init + csrf_token()/csrf_field()/csrf_verify() helpers, shared with the
// admin Mods (which are POSTed to directly). See GameEngine/Admin/csrf.php.
include_once("../GameEngine/Admin/csrf.php");

// ─── CORE INCLUDES ───────────────────────────────────────────────────────────
include_once("../GameEngine/config.php");
include_once("../GameEngine/Database.php");
require_once __DIR__ . "/../GameEngine/Lang/loader.php";
tz_load_language(LANG);
include_once("../GameEngine/Admin/database.php");

// Helperul care descopera pachetele grafice din gpack/ (tz_available_gpacks).
// Sabloanele panoului il folosesc pentru selectorul de pachet; fara acest
// include, functia nu exista la randare si lista arata doar pachetul curent.
include_once("../GameEngine/Admin/Mods/config_template.php");
include_once("../GameEngine/Data/buidata.php");
include_once("../GameEngine/Artifacts.php");
include_once("../GameEngine/MultiAccount.php");
include_once("../GameEngine/PushProtection.php");
include_once("../GameEngine/RegBlock.php");
include_once("../GameEngine/Heatmap.php");
include_once("../GameEngine/GoldShop.php");
include_once("../GameEngine/QuestConfig.php");
require_once __DIR__ . "/nav.php";

// ─── SECURITY HELPERS ────────────────────────────────────────────────────────

/**
 * Return a sanitised integer from a superglobal key, or null if missing/invalid.
 * Replaces direct (int) casts on $_GET inside switch — ensures 0 is treated as
 * absent (IDs are always >= 1 in TravianZ).
 */
function admin_input_id(array $source, string $key): ?int
{
    if (!isset($source[$key]) || !ctype_digit((string)$source[$key])) {
        return null;
    }
    $v = (int)$source[$key];
    return $v > 0 ? $v : null;
}

/**
 * HTML-escape a value for safe output inside HTML attributes or text nodes.
 */
function e(string $value): string
{
    // decode first prevents &amp;#39; / &#39; double encoding
    return htmlspecialchars(html_entity_decode($value, ENT_QUOTES, 'UTF-8'),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}
/**
 * Whitelist-validate the ?p= parameter.
 * Returns the validated page string, or '' if not in the whitelist.
 *
 * SECURITY: This is the primary defence against path-traversal in the
 * include('Templates/'.$p.'.tpl') call below. Only values present in this
 * array are ever passed to include().
 */
function admin_validated_page(string $raw): string
{
    static $whitelist = [
        'server_info', 'online', 'notregistered', 'inactive', 'report',
        'message', 'massmessage', 'sysmessage', 'map', 'map_tile', 'natars',
        'search', 'ban', 'maintenance', 'cleanban', 'gold', 'usergold',
        'maintenenceResetGold', 'delmedal', 'delallymedal', 'givePlus',
        'maintenenceResetPlus', 'givePlusRes', 'maintenenceResetPlusBonus',
        'addUsers', 'users', 'admin_log', 'config', 'debug_log',
        'editServerSet', 'editPlusSet', 'editLogSet', 'editNewsboxSet',
        'editCronSet',
        'editExtraSet', 'editAdminInfo', 'resetServer', 'player', 'editUser',
        'deletion', 'Newmessage', 'editPlus', 'editSitter', 'editPassword',
        'editProtection', 'editOverall',
        'editWeek', 'userlogin', 'userillegallog', 'editHero', 'editHeroT4', 'editAdditional',
        'village', 'editResources', 'addTroops', 'addABTroops', 'editVillage',
        'villagelog', 'techlog', 'msg',
        'alliance', 'editAli', 'delAli','editNewFunctions',
        'multiacc',
        'pushprot',
        'blockReg',
        'heatmap',
        'goldShop',
        'questEditor',
    ];

    return in_array($raw, $whitelist, true) ? $raw : '';
}

// CSRF helpers — csrf_token() / csrf_field() / csrf_verify() — are defined in
// GameEngine/Admin/csrf.php (included above), shared with the admin Mods.

/**
 * Look up a user row by ID using a prepared statement.
 * Replaces the two raw mysqli_query() calls for userlogin / userillegallog.
 *
 * Returns the associative row, or null on failure / not found.
 */
function admin_get_user_by_id(int $uid): ?array
{
    $link = $GLOBALS['link'];
    $stmt = mysqli_prepare($link, "SELECT * FROM `" . TB_PREFIX . "users` WHERE `id` = ?");
    if (!$stmt) {
        return null;
    }
    mysqli_stmt_bind_param($stmt, 'i', $uid);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row    = $result ? mysqli_fetch_assoc($result) : null;
    mysqli_stmt_close($stmt);
    return $row ?: null;
}

// ─── PAGE ROUTING ─────────────────────────────────────────────────────────────
// Read and whitelist the ?p= parameter once; all branching below uses $page.
$rawPage = isset($_GET['p']) ? trim((string)$_GET['p']) : '';
$page    = admin_validated_page($rawPage);

$subpage               = $funct->CheckLogin() ? ADMIN_CONTROL_PANEL_HOME : LOGIN;
$not_include_mootools_js = false;

if ($page !== '') {
    switch ($page) {

        // ── Simple label-only pages ──────────────────────────────────────────
        case 'server_info':
            $subpage = ADMIN_SERVER_INFO;
            break;

        case 'online':
            $subpage = ADMIN_ONLINE_USERS;
            break;

        case 'notregistered':
            $subpage = ADMIN_PLAYERS_NOT_ACTIVATED;
            break;

        case 'inactive':
            $subpage = ADMIN_PLAYERS_INACTIVATE;
            break;

        case 'report':
            $subpage = ADMIN_PLAYERS_REPORT;
            break;

        case 'message':
            $subpage = ADMIN_PLAYERS_MESSAGE;
            break;

        case 'msg':
            $subpage = ADMIN_SEARCH_IGMS_REPORTS;
            break;

        case 'multiacc':
            $subpage = ADMIN_MULTI_ACCOUNT_DETECTION;
            break;

        case 'pushprot':
            $subpage = ADMIN_PUSH_PROTECTION;
            break;

        case 'blockReg':
            $subpage = ADMIN_REGISTRATION_BLOCKLIST;
            break;

        case 'heatmap':
            $subpage = ADMIN_WORLD_MAP_HEATMAP;
            break;

        case 'goldShop':
            $subpage = ADMIN_GOLD_SHOP_PROMO_CODES;
            break;

        case 'questEditor':
            $subpage = ADMIN_QUEST_EDITOR;
            break;

        case 'massmessage':
            $subpage = ADMIN_MASS_MESSAGE;
            break;

        case 'sysmessage':
            $subpage = ADMIN_SYSTEM_MESSAGE;
            break;

        case 'map':
            $subpage = ADMIN_MAP;
            break;

        case 'map_tile':
            $subpage                 = ADMIN_MAP_TILE;
            $not_include_mootools_js = true;
            break;

        case 'natars':
            $subpage = ADMIN_NATARS_MANAGEMENT;
            break;

        case 'search':
            $subpage = ADMIN_GENERAL_SEARCH;
            break;

        case 'ban':
            $subpage = ADMIN_BAN_UNBAN_PLAYERS;
            break;

        case 'maintenance':
            $subpage = ADMIN_SERVER_MAINTENANCE;
            break;

        case 'cleanban':
            $subpage = ADMIN_CLEAN_BANLIST_DATA;
            break;

        case 'gold':
            $subpage = ADMIN_GIVE_ALL_FREE_GOLD;
            break;

        case 'usergold':
            $subpage = ADMIN_GIVE_FREE_GOLD_TO_SPECIFIC_USER;
            break;

        case 'maintenenceResetGold':
            $subpage = ADMIN_RESET_GOLD;
            break;

        case 'delmedal':
            $subpage = ADMIN_DELETE_PLAYER_MEDALS;
            break;

        case 'delallymedal':
            $subpage = ADMIN_DELETE_ALLY_MEDALS;
            break;

        case 'givePlus':
            $subpage = ADMIN_GIVE_ALL_PLUS;
            break;

        case 'maintenenceResetPlus':
            $subpage = ADMIN_RESET_PLUS;
            break;

        case 'givePlusRes':
            $subpage = ADMIN_GIVE_ALL_RES_BONUS;
            break;

        case 'maintenenceResetPlusBonus':
            $subpage = ADMIN_RESET_RES_BONUS;
            break;

        case 'addUsers':
            $subpage = ADMIN_CREATE_USERS;
            break;

        case 'users':
            $subpage = ADMIN_USERS_LIST;
            break;

        case 'admin_log':
            $subpage = ADMIN_ADMIN_LOG;
            break;

        case 'config':
            $subpage = ADMIN_SERVER_SETTINGS;
            break;

        case 'debug_log':
            $subpage = ADMIN_DEBUG_ERROR_LOG;
            break;

        case 'editServerSet':
            $subpage = ADMIN_SERVER_CONFIGURATION;
            break;

        case 'editCronSet':
            $subpage = ADMIN_CRON_AUTOMATION;
            break;

        case 'editPlusSet':
            $subpage = ADMIN_PLUS_SETTINGS;
            break;

        case 'editLogSet':
            $subpage = ADMIN_LOG_SETTINGS;
            break;

        case 'editNewsboxSet':
            $subpage = ADMIN_NEWSBOX_SETTINGS;
            break;
			
		case 'editNewFunctions':
            $subpage = ADMIN_NEW_FUNCTIONS_SETTINGS;
            break;

        case 'editExtraSet':
            $subpage = ADMIN_EXTRA_SETTINGS;
            break;

        case 'editAdminInfo':
            $subpage = ADMIN_EDIT_ADMIN_INFORMATION;
            break;

        case 'resetServer':
            $subpage = ADMIN_SERVER_RESETTING;
            break;

        // ── User-context pages (require a valid ?uid=) ───────────────────────
        case 'player':
            $uid = admin_input_id($_GET, 'uid');
            if ($uid !== null) {
                $displayarray = $database->getUserArray($uid, 1);
                $user         = $displayarray;
                $subpage      = ADMIN_PLAYER_DETAILS . ' (' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_PLAYER_DETAILS . ' (' . ADMIN_NO_PLAYER . ')';
            }
            break;

        case 'editUser':
            $uid = admin_input_id($_GET, 'uid');
            if ($uid !== null) {
                $user    = $database->getUserArray($uid, 1);
                $subpage = ADMIN_EDIT_PLAYER . ' (' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_EDIT_PLAYER . ' (' . ADMIN_NO_PLAYER . ')';
            }
            break;

        case 'deletion':
            $uid = admin_input_id($_GET, 'uid');
            if ($uid !== null) {
                $user    = $database->getUserArray($uid, 1);
                $subpage = ADMIN_DELETE_PLAYER . ' (' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_DELETE_PLAYER . ' (' . ADMIN_NO_PLAYER . ')';
            }
            break;

        case 'Newmessage':
            $uid = admin_input_id($_GET, 'uid');
            if ($uid !== null) {
                $user    = $database->getUserArray($uid, 1);
                $subpage = ADMIN_COMPOSE_MESSAGE . ' (' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_COMPOSE_MESSAGE;
            }
            break;

        case 'editPlus':
            $uid = admin_input_id($_GET, 'uid');
            if ($uid !== null) {
                $user    = $database->getUserArray($uid, 1);
                $subpage = ADMIN_EDIT_PLUS_RESOURCES . ' (' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_EDIT_PLUS_RESOURCES;
            }
            break;

        case 'editSitter':
            $uid = admin_input_id($_GET, 'uid');
            if ($uid !== null) {
                $user    = $database->getUserArray($uid, 1);
                $subpage = ADMIN_EDIT_SITTERS . ' (' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_EDIT_SITTERS;
            }
            break;

        case 'editPassword':
            $uid = admin_input_id($_GET, 'uid');
            if ($uid !== null) {
                $user    = $database->getUserArray($uid, 1);
                $subpage = ADMIN_EDIT_PASSWORD . ' (' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_EDIT_PASSWORD;
            }
            break;

        case 'editProtection':
            $uid = admin_input_id($_GET, 'uid');
            if ($uid !== null) {
                $user    = $database->getUserArray($uid, 1);
                $subpage = ADMIN_EDIT_PROTECTION . ' (' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_EDIT_PROTECTION;
            }
            break;

        case 'editOverall':
            $uid = admin_input_id($_GET, 'uid');
            if ($uid !== null) {
                $user    = $database->getUserArray($uid, 1);
                $subpage = ADMIN_EDIT_OFF_DEF . ' (' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_EDIT_OFF_DEF;
            }
            break;

        case 'editWeek':
            $uid = admin_input_id($_GET, 'uid');
            if ($uid !== null) {
                $user    = $database->getUserArray($uid, 1);
                $subpage = ADMIN_EDIT_WEEKLY_OFF_DEF . ' (' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_EDIT_WEEKLY_OFF_DEF;
            }
            break;

        case 'userlogin':
            $uid = admin_input_id($_GET, 'uid');
            if ($uid !== null) {
                $player  = admin_get_user_by_id($uid);
                $subpage = $player
                    ? ADMIN_USER_LOGINS . ' (' . e($player['username']) . ')'
                    : ADMIN_USER_LOGINS . ' (' . ADMIN_NO_PLAYER . ')';
            } else {
                $subpage = ADMIN_USER_LOGINS . ' (' . ADMIN_NO_PLAYER . ')';
            }
            break;

        case 'userillegallog':
            $uid = admin_input_id($_GET, 'uid');
            if ($uid !== null) {
                $player  = admin_get_user_by_id($uid);
                $subpage = $player
                    ? ADMIN_USER_ILLEGALS_LOG . ' (' . e($player['username']) . ')'
                    : ADMIN_USER_ILLEGALS_LOG . ' (' . ADMIN_NO_PLAYER . ')';
            } else {
                $subpage = ADMIN_USER_ILLEGALS_LOG . ' (' . ADMIN_NO_PLAYER . ')';
            }
            break;

        case 'editHero':
            $uid = admin_input_id($_GET, 'uid');
            if ($uid !== null) {
                $user    = $database->getUserArray($uid, 1);
                $subpage = ADMIN_EDIT_HERO . ' (' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_EDIT_HERO;
            }
            break;

        case 'editHeroT4':
            $uid = admin_input_id($_GET, 'uid');
            if ($uid !== null) {
                $user    = $database->getUserArray($uid, 1);
                $subpage = ADMIN_T4_HERO_CONTROLS . ' (' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_T4_HERO_CONTROLS;
            }
            break;

        case 'editAdditional':
            $uid = admin_input_id($_GET, 'uid');
            if ($uid !== null) {
                $user    = $database->getUserArray($uid, 1);
                $subpage = ADMIN_EDIT_ADDITIONAL_INFO . ' (' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_EDIT_ADDITIONAL_INFO;
            }
            break;

        case 'village':
            $did = admin_input_id($_GET, 'did');
            if ($did !== null) {
                $village = $database->getVillage($did);
                if ($village) {
                    $user    = $database->getUserArray($village['owner'], 1);
                    $subpage = ADMIN_EDIT_VILLAGE . ' (' . e($village['name']) . ' » ' . e($user['username'] ?? '?') . ')';
                } else {
                    $subpage = ADMIN_EDIT_VILLAGE . $did . ' not found)';
                    $village = null;
                }
            } else {
                $subpage = ADMIN_EDIT_VILLAGE . ' (' . ADMIN_NO_VILLAGE . ')';
            }
            break;

        case 'editResources':
            $did = admin_input_id($_GET, 'did');
            if ($did !== null) {
                $village = $database->getVillage($did);
                if ($village) {
                    $user    = $database->getUserArray($village['owner'], 1);
                    $subpage = ADMIN_EDIT_RESOURCES . ' (' . e($village['name']) . ' » ' . e($user['username']) . ')';
                } else {
                    $subpage = ADMIN_EDIT_RESOURCES . $did . ' not found)';
                    $village = null;
                }
            } else {
                $subpage = ADMIN_EDIT_RESOURCES . ' (' . ADMIN_NO_VILLAGE . ')';
            }
            break;

        case 'addTroops':
            $did = admin_input_id($_GET, 'did');
            if ($did !== null) {
                $village = $database->getVillage($did);
                $user    = $database->getUserArray($village['owner'], 1);
                $subpage = ADMIN_EDIT_TROOPS . ' (' . e($village['name']) . ' » ' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_EDIT_TROOPS . ' (' . ADMIN_NO_VILLAGE . ')';
            }
            break;

        case 'addABTroops':
            $did = admin_input_id($_GET, 'did');
            if ($did !== null) {
                $village = $database->getVillage($did);
                $user    = $database->getUserArray($village['owner'], 1);
                $subpage = ADMIN_UPGRADE_TROOPS . ' (' . e($village['name']) . ' » ' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_UPGRADE_TROOPS . ' (' . ADMIN_NO_VILLAGE . ')';
            }
            break;

        case 'editVillage':
            $did = admin_input_id($_GET, 'did');
            if ($did !== null) {
                $village = $database->getVillage($did);
                $user    = $database->getUserArray($village['owner'], 1);
                $subpage = ADMIN_EDIT_VILLAGE . ' (' . e($village['name']) . ' » ' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_EDIT_VILLAGE . ' (' . ADMIN_NO_VILLAGE . ')';
            }
            break;

        case 'alliance':
            $aid = admin_input_id($_GET, 'aid');
            if ($aid !== null) {
                $alidata = $database->getAlliance($aid);
                $subpage = $alidata ? ADMIN_ALLIANCE . ' (' . e($alidata['tag']) . ')' : sprintf(ADM_TAB_ALLY_MISSING,$aid);
            } else {
                $subpage = ADMIN_ALLIANCE;
            }
            break;

        case 'editAli':
            $aid = admin_input_id($_GET, 'aid');
            if ($aid !== null) {
                $alidata = $database->getAlliance($aid);
                $subpage = $alidata ? ADMIN_EDIT_ALLIANCE . ' (' . e($alidata['tag']) . ')' : ADMIN_EDIT_ALLIANCE;
            } else {
                $subpage = ADMIN_EDIT_ALLIANCE;
            }
            break;

        case 'delAli':
            $aid = admin_input_id($_GET, 'aid');
            if ($aid !== null) {
                $alidata = $database->getAlliance($aid);
                $subpage = $alidata ? ADMIN_DELETE_ALLIANCE . ' (' . e($alidata['tag']) . ')' : ADMIN_DELETE_ALLIANCE;
            } else {
                $subpage = ADMIN_DELETE_ALLIANCE;
            }
            break;

        case 'villagelog':
            $did = admin_input_id($_GET, 'did');
            if ($did !== null) {
                $village = $database->getVillage($did);
                $user    = $database->getUserArray($village['owner'], 1);
                $subpage = ADMIN_BUILD_LOG . ' (' . e($village['name']) . ' » ' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_BUILD_LOG . ' (' . ADMIN_NO_VILLAGE . ')';
            }
            break;

        case 'techlog':
            $did = admin_input_id($_GET, 'did');
            if ($did !== null) {
                $village = $database->getVillage($did);
                $user    = $database->getUserArray($village['owner'], 1);
                $subpage = ADMIN_RESEARCH_LOG . ' (' . e($village['name']) . ' » ' . e($user['username']) . ')';
            } else {
                $subpage = ADMIN_RESEARCH_LOG . ' (' . ADMIN_NO_VILLAGE . ')';
            }
            break;
    }
}

// ─── SECURITY HEADERS ─────────────────────────────────────────────────────────
// Send headers before ANY output. These protect against common web attacks.
// Intentionally NOT using header_remove() to avoid stripping headers set by
// other TravianZ bootstrap code — we only add, never remove.
if (!headers_sent()) {
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; "
        . "script-src 'self' 'unsafe-inline' https://ajax.googleapis.com; "
        . "style-src 'self' 'unsafe-inline'; "
        . "img-src 'self' data:; "
        . "font-src 'self'; "
        . "connect-src 'self'; "
        . "frame-ancestors 'none';");
}

$loggedIn = $funct->CheckLogin();
if (!$loggedIn) {
    // The title of a page can name a player or a village.
    $subpage = LOGIN;
} elseif ($page === '' && isset($_POST['p'])) {
    $page    = 'search';
    $subpage = ADMIN_SEARCH;
}
$isAdmin = $loggedIn && $_SESSION['access'] == ADMIN;
$current = admin_nav_current($page);

?><!DOCTYPE html>
<html lang="<?php echo e(LANG); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <link rel="shortcut icon" href="favicon.ico"/>
        <title><?= ADM_UI_PANEL ?> - <?php echo e($subpage); ?></title>
        <link rel="stylesheet" type="text/css" href="../img/admin/admin.css">
        <link rel="stylesheet" type="text/css" href="../img/admin/acp.css">
        <link rel="stylesheet" type="text/css" href="../img/img.css">
        <link rel="stylesheet" type="text/css" href="../img/admin/panel.css?<?php echo (int) @filemtime(__DIR__ . '/../img/admin/panel.css'); ?>">

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script type="text/javascript" src="jquery.cookie.js"></script>
        <?php if (!$not_include_mootools_js) { ?>
        <script type="text/javascript" src="/mt-full.js?423cb"></script>
        <script type="text/javascript" src="ajax.js"></script>
        <script type="text/javascript" src="../new.js?0faab"></script>
        <?php } ?>
    </head>
    <body>

    <script type="text/javascript">
        init_local();

        function getMouseCoords(e) {
            var coords = {};
            e = e || window.event;
            if (e.pageX || e.pageY) {
                coords.x = e.pageX;
                coords.y = e.pageY;
            } else if (e.clientX || e.clientY) {
                coords.x = e.clientX + document.body.scrollLeft + document.documentElement.scrollLeft;
                coords.y = e.clientY + document.body.scrollTop  + document.documentElement.scrollTop;
            }
            return coords;
        }

        function med_mouseMoveHandler(e, desc_string) {
            var coords = getMouseCoords(e);
            med_showDescription(coords, desc_string);
        }

        function med_closeDescription() {
            document.getElementById('medal_mouseover').className = 'hide';
        }

        function init_local() {
            med_init();
        }

        function med_init() {
            var layer    = document.createElement('div');
            layer.id        = 'medal_mouseover';
            layer.className = 'hide';
            document.body.appendChild(layer);
        }

        function med_showDescription(coords, desc_string) {
            var layer       = document.getElementById('medal_mouseover');
            layer.style.top  = (coords.y + 25) + 'px';
            layer.style.left = (coords.x - 20) + 'px';
            layer.className  = '';
            layer.innerHTML  = desc_string;
        }
    </script>

    <script type="text/javascript">
        // FIXED: removed IE-only language="javascript" attribute and
        // event.srcElement references — replaced with standard DOM API.
        function aktiv(el)   { el.className = 'fl1'; }
        function inaktiv(el) { el.className = 'fl2'; }

        function del(type, id) {
            var messages = {
                arti    : 'Do you really want to delete artifact id '   + id + '?',
                did     : 'Do you really want to delete village id '    + id + '?',
                unban   : 'Do you really want to unban player '         + id + '?',
                stopDel : 'Do you really want to stop deleting user '   + id + '?',
                oas     : 'Do you really want to delete oasis id '      + id + '?'
            };
            var msg = messages[type];
            return msg ? confirm(msg) : false;
        }

        function showStuff(id) { document.getElementById(id).style.display = 'block'; }
        function hideStuff(id) { document.getElementById(id).style.display = 'none';  }
        function go_url(url)   { location = url; return false; }
    </script>

    <?php if ($loggedIn) { ?>
    <div class="app">
        <div class="side" id="side">
            <img src="img/travianz_admin_logo.png" alt="TravianZ <?= ADM_UI_PANEL ?>">
            <nav>
                <a href="admin.php"<?php echo $current === '' ? ' class="on" aria-current="page"' : ''; ?>><?= admin_icon('house') ?><?= ADM_NAV_OVERVIEW ?></a>
                <?php
                foreach (admin_nav() as $group => $entries) {
                    if (!$isAdmin) {
                        $entries = array_intersect_key($entries, array_flip(admin_nav_multihunter()));
                    }
                    if (!$entries) {
                        continue;
                    }
                    $open = isset($entries[$current]) || !$isAdmin ? ' open' : '';
                    echo '<details' . $open . '><summary>' . admin_icon(admin_nav_icons()[$group]) . '<span>' . e($group) . '</span></summary>';
                    foreach ($entries as $entry => $label) {
                        $class = $entry === $current ? 'on' : ($entry === 'resetServer' ? 'bad' : '');
                        echo '<a href="admin.php?p=' . $entry . '"' . ($class !== '' ? ' class="' . $class . '"' : '')
                            . ($class === 'on' ? ' aria-current="page"' : '') . '>' . e($label) . '</a>';
                    }
                    echo '</details>';
                }
                ?>
            </nav>
        </div>
        <div>
            <div class="top">
                <button type="button" class="btn menu-btn" onclick="document.getElementById('side').classList.toggle('open')"><?= admin_icon('list') ?> <?= ADM_NAV_MENU ?></button>
                <form action="admin.php" method="post" role="search">
                    <?php echo csrf_field(); ?>
                    <select name="p" aria-label="<?= ADMIN_SEARCH ?>">
                        <?php
                        foreach (['player' => ADM_LOOKUP_PLAYERS, 'villages' => ADM_LOOKUP_VILLAGES, 'alliances' => ADM_LOOKUP_ALLIANCES,
                            'email' => ADM_LOOKUP_EMAILS, 'ip' => ADM_LOOKUP_IPS] as $type => $label) {
                            echo '<option value="' . $type . '"' . (($_POST['p'] ?? '') === $type ? ' selected' : '') . '>' . e($label) . '</option>';
                        }
                        ?>
                    </select>
                    <input type="search" name="s" required placeholder="<?php echo e(ADM_SEARCH_HINT); ?>" aria-label="<?php echo e(ADM_SEARCH_HINT); ?>">
                </form>
                <div class="who">
                    <a href="<?php echo e(rtrim(SERVER, '/')); ?>/<?php echo $isAdmin ? 'dorf1.php' : 'nachrichten.php'; ?>"><?= admin_icon('arrow-square-out') ?> <?php echo ADM_NAV_OPEN_GAME; ?></a>
                    <span><b><?php echo e((string) $database->getUserField($_SESSION['id'], 'username', 0)); ?></b>, <?php echo e($isAdmin ? ADM_UI_ROLE_ADMIN : ADM_UI_ROLE_MH); ?></span>
                    <a class="btn" href="?action=logout"><?= admin_icon('sign-out') ?> <?php echo ADMIN_LOGOUT; ?></a>
                </div>
            </div>
            <div class="content">
    <?php } ?>
                    <?php
                    if ($loggedIn) {
                        // CSRF: verifică token-ul pe ORICE request POST înainte de a
                        // include orice template. GET-urile nu modifică starea serverului
                        // (sunt doar citiri), deci nu necesită verificare CSRF.
                        if ($_POST) {
                            csrf_verify();
                        }

                        if ($_POST || $_GET) {
                            // SECURITY: $page is already whitelist-validated above.
                            // Direct string concat with include() is now safe.
                            if ($page !== '' && $page !== 'search') {
                                $filename = 'Templates/' . $page . '.tpl';
                                if (file_exists($filename)) {
                                    include($filename);
                                } else {
                                    include('Templates/404.tpl');
                                }
                            } else {
                                include('Templates/search.tpl');
                            }

                            // Handle POST-based results template.
                            $postPage = isset($_POST['p']) ? trim((string)$_POST['p']) : '';
                            $postSub  = isset($_POST['s']) ? trim((string)$_POST['s']) : '';
                            $postPage = admin_validated_page($postPage); // whitelist POST too
                            if ($postPage !== '' && $postSub !== '') {
                                $filename = 'Templates/results_' . $postPage . '.tpl';
                                if (file_exists($filename)) {
                                    include($filename);
                                } else {
                                    include('Templates/404.tpl');
                                }
                            }
                        } else {
                            include('Templates/home.tpl');
                        }
                    } else {
                        include('Templates/login.tpl');
                    }
                    ?>
    <?php if ($loggedIn) { ?>
            </div>
        </div>
    </div>
    <?php } ?>

    </body>
</html>
