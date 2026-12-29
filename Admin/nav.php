<?php

/**
 * The menu of the admin panel: group => [page => label].
 * Multihunters see only the pages in admin_nav_multihunter().
 */
function admin_nav(): array
{
    return [
        ADM_NAV_PLAYERS => [
            'users'         => ADMIN_LIST_USERS,
            'search'        => ADMIN_GENERAL_SEARCH,
            'online'        => ADMIN_ONLINE_USERS,
            'inactive'      => ADMIN_PLAYERS_INACTIVATE,
            'notregistered' => ADMIN_PLAYERS_NOT_ACTIVATED,
            'addUsers'      => ADMIN_CREATE_USERS,
        ],
        ADM_NAV_MODERATION => [
            'ban'      => ADMIN_BAN_UNBAN_PLAYERS,
            'cleanban' => ADMIN_CLEAN_BANLIST_DATA,
            'multiacc' => ADMIN_MULTI_ACCOUNT_DETECTION,
            'pushprot' => ADMIN_PUSH_PROTECTION,
            'blockReg' => ADMIN_REGISTRATION_BLOCKLIST,
            'report'   => ADMIN_PLAYERS_REPORT,
            'msg'      => ADMIN_PLAYERS_MESSAGE,
            'message'  => ADMIN_SEARCH_IGMS_REPORTS,
        ],
        ADM_NAV_WORLD => [
            'map'         => ADMIN_MAP,
            'heatmap'     => ADMIN_WORLD_MAP_HEATMAP,
            'map_tile'    => ADMIN_MAP_TILE,
            'natars'      => ADMIN_NATARS_MANAGEMENT,
            'questEditor' => ADMIN_QUEST_EDITOR,
        ],
        ADM_NAV_ECONOMY => [
            'gold'                      => ADMIN_GIVE_ALL_FREE_GOLD,
            'usergold'                  => ADMIN_GIVE_FREE_GOLD_TO_SPECIFIC_USER,
            'goldShop'                  => ADMIN_GOLD_SHOP_PROMO_CODES,
            'givePlus'                  => ADMIN_GIVE_ALL_PLUS,
            'givePlusRes'               => ADMIN_GIVE_ALL_RES_BONUS,
            'maintenenceResetGold'      => ADMIN_RESET_GOLD,
            'maintenenceResetPlus'      => ADMIN_RESET_PLUS,
            'maintenenceResetPlusBonus' => ADMIN_RESET_RES_BONUS,
        ],
        ADM_NAV_ANNOUNCEMENTS => [
            'massmessage' => ADMIN_CREATE_MASS_MESSAGE,
            'sysmessage'  => ADMIN_CREATE_SYSTEM_MESSAGE,
        ],
        ADM_NAV_SERVER => [
            'config'      => ADMIN_SERVER_SETTINGS,
            'server_info' => ADMIN_SERVER_INFO,
            'maintenance' => ADMIN_SERVER_MAINTENANCE,
            'admin_log'   => ADMIN_ADMIN_LOG,
            'debug_log'   => ADMIN_DEBUG_ERROR_LOG,
            'resetServer' => ADMIN_SERVER_RESETTING,
        ],
    ];
}

function admin_nav_multihunter(): array
{
    return ['server_info', 'online', 'search', 'message', 'ban', 'multiacc', 'pushprot', 'heatmap'];
}

/** The menu entry that a page without an entry of its own belongs to. */
function admin_nav_current(string $page): string
{
    static $parents = [
        'config' => ['editServerSet', 'editPlusSet', 'editLogSet', 'editNewsboxSet', 'editCronSet',
            'editExtraSet', 'editAdminInfo', 'editNewFunctions'],
        'users'  => ['player', 'editUser', 'deletion', 'Newmessage', 'editPlus', 'editSitter', 'editPassword',
            'editProtection', 'editOverall', 'editWeek', 'userlogin', 'userillegallog', 'editHero', 'editHeroT4',
            'editAdditional', 'village', 'editResources', 'addTroops', 'addABTroops', 'editVillage', 'villagelog',
            'techlog', 'delmedal'],
        'search' => ['alliance', 'editAli', 'delAli', 'delallymedal'],
    ];

    foreach ($parents as $parent => $pages) {
        if (in_array($page, $pages, true)) {
            return $parent;
        }
    }

    return $page;
}

/** An icon of img/admin/icons.svg, which has the used part of Phosphor Icons. */
function admin_icon(string $name): string
{
    return '<svg class="i" aria-hidden="true"><use href="../img/admin/icons.svg#' . $name . '"/></svg>';
}

/** The icon of each menu group. */
function admin_nav_icons(): array
{
    return [
        ADM_NAV_PLAYERS       => 'users-three',
        ADM_NAV_MODERATION    => 'gavel',
        ADM_NAV_WORLD         => 'globe-hemisphere-west',
        ADM_NAV_ECONOMY       => 'coins',
        ADM_NAV_ANNOUNCEMENTS => 'megaphone',
        ADM_NAV_SERVER        => 'hard-drives',
    ];
}
