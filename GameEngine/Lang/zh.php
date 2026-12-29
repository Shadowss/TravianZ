<?php

// tz_def(): define cu gard - nu redefineste o constanta deja setata, deci nu mai
// arunca "Constant X already defined" (warning pe fiecare request, fatal pe PHP 9).
// Gardul function_exists face fisierul auto-suficient indiferent de ordinea de
// incarcare a limbilor (LANG apoi en.php ca fallback in Session.php).
if (!function_exists('tz_def')) {
    function tz_def($k, $v) { if (!defined($k)) { define($k, $v); } }
}

// Administration pages and filters
tz_def('ADM_LOOKUP_NOW_COUNT', '当前在线 %d 人');
tz_def('ADM_LOOKUP_LAST_ACTION', '最后操作');
tz_def('ADM_LOOKUP_JUST_NOW', '刚刚');
tz_def('ADM_LOOKUP_MIN_AGO', '%d 分钟前');
tz_def('ADM_LOOKUP_ACCESS_LEVEL', '权限等级 %d');
tz_def('ADM_LOOKUP_KIND', '搜索%s');
tz_def('ADM_LOOKUP_PLAYERS', '玩家');
tz_def('ADM_LOOKUP_ALLIANCES', '联盟');
tz_def('ADM_LOOKUP_VILLAGES', '村庄');
tz_def('ADM_LOOKUP_EMAILS', '邮箱');
tz_def('ADM_LOOKUP_IPS', 'IP 地址');
tz_def('ADM_LOOKUP_DELETED', '已删除玩家');
tz_def('ADM_LOOKUP_REMOVED', '玩家已删除。');
tz_def('ADM_LOOKUP_FOUND', '%s搜索结果：%d 条');
tz_def('ADM_LOOKUP_NO_MATCHES', '没有找到匹配结果。');
tz_def('ADM_LOOKUP_VILLAGE_QUERY', '村庄名称：%s');
tz_def('ADM_LOOKUP_REPORT_MISSING', '未找到编号为 %d 的报告。');
tz_def('ADM_TAB_SETTLE', '开拓新村');
tz_def('ADM_TAB_SPY', '间谍侦察');
tz_def('ADM_TAB_INVENTORY', '物品栏');
tz_def('ADM_TAB_AUCTIONS', '正在拍卖');
tz_def('ADM_TAB_BIDS', '出价');
tz_def('ADM_TAB_NO_OASES', '暂无绿洲');
tz_def('ADM_TAB_REASON_PUSH', '违规输送资源');
tz_def('ADM_TAB_REASON_CHEAT', '作弊');
tz_def('ADM_TAB_REASON_HACK', '非法入侵');
tz_def('ADM_TAB_REASON_BUG', '利用漏洞');
tz_def('ADM_TAB_REASON_NAME', '违规用户名');
tz_def('ADM_TAB_REASON_MULTI', '多账号');
tz_def('ADM_TAB_REASON_SWEAR', '辱骂');
tz_def('ADM_404_FILE_NOT_FOUND', '404：找不到文件');
tz_def('ADM_NOT_FOUND', '未找到');
tz_def('ADM_WE_LOOKED_404_TIMES_ALREADY_BUT_CAN_T_FIND_A', '已经找了 404 遍，还是没有发现这处地点的标记。');
tz_def('ADM_THIS_SYSTEM_IS_NOT_COMPLETE_YET_SO_THE_PAGE', '此页面可能尚未实现。');
tz_def('ADM_NEW_MESSAGE', '新消息');
tz_def('ADM_TO', '发给');
tz_def('ADM_RECIPIENT', '收件人');
tz_def('ADM_SUBJECT_2', '主题');
tz_def('ADM_MESSAGE', '消息');
tz_def('ADM_WRITE_YOUR_MESSAGE_HERE', '在此输入消息……');
tz_def('ADM_CANCEL', '取消');
tz_def('ADM_SEND_MESSAGE', '发送消息');
tz_def('ADM_PLAYER_NOT_FOUND', '未找到玩家。');
tz_def('ADM_GO_BACK', '返回');
tz_def('ADM_TROOP', '兵种');
tz_def('ADM_ARMOURY', '军械库');
tz_def('ADM_BLACKSMITH', '铁匠铺');
tz_def('ADM_BACK_3', '返回');
tz_def('ADM_SAVE_3', '保存');
tz_def('ADM_NOW', '当前：');
tz_def('ADM_CREATE_USERS', '👤 创建玩家账号');
tz_def('ADM_SUBMITTING_THIS_FORM_WILL_CREATE_NEW_USERS_A', '提交后将在服务器上创建玩家账号或村庄！');
tz_def('ADM_INCLUDES_RESOURCES_MAIN_BUILDING_RALLY_POINT', '包含资源、主建筑、集结点、仓库、粮仓、城墙、市场、官邸、供英雄升级用的部队和一座地窖。');
tz_def('ADM_MANY_ACCOUNTS_1_VILLAGE', '多个账号（每个一座村庄）');
tz_def('ADM_1_ACCOUNT_MANY_VILLAGES', '单个账号（多座村庄）');
tz_def('ADM_BASE_NAME', '基础名称');
tz_def('ADM_4_20_CHARACTERS_EX_FARM_5_FARM1_FARM5_SINGLE', '4～20 个字符。例如 Farm，数量为 5 时生成 Farm1 至 Farm5；单账号示例为 FarmLord，拥有 5 座村庄。');
tz_def('ADM_WARNING_2', '注意：');
tz_def('ADM_LARGE_VALUES_MAY_FREEZE_THE_SERVER', '数值过大可能导致服务器无响应！');
tz_def('ADM_HOW_MANY_ACCOUNTS', '账号数量');
tz_def('ADM_HOW_MANY_VILLAGES', '村庄数量');
tz_def('ADM_1_200_SINGLE_ONLY', '1～200（仅单账号模式）');
tz_def('ADM_ENABLE_BEGINNER_PROTECTION', '启用新手保护');
tz_def('ADM_TRIBE', '部族');
tz_def('ADM_CREATE_2', '创建');
tz_def('ADM_ADD_VILLAGE', '添加村庄');
tz_def('ADM_COORDINATES_X_Y', '坐标（X／Y）');
tz_def('ADM_ADD_VILLAGE_2', '添加村庄');
tz_def('ADM_UNIFIED_ADMIN_LOG_LAST_300_ACTIONS', '📋 管理日志（最近 300 条操作）');
tz_def('ADM_ID', '编号');
tz_def('ADM_CATEGORIE', '类别');
tz_def('ADM_DETALII', '详情');
tz_def('ADM_DATA', '日期');
tz_def('ADM_PREV', '« 上一页');
tz_def('ADM_NEXT', '下一页 »');
tz_def('ADM_FOUNDER', '👑 创始人：');
tz_def('ADM_MEMBERS', '👥 成员：');
tz_def('ADM_POINTS', '🏆 积分：');
tz_def('ADM_ALLIANCE_DETAILS', '📋 联盟详情');
tz_def('ADM_TAG', '简称');
tz_def('ADM_NAME', '名称');
tz_def('ADM_RANK', '排名');
tz_def('ADM_POINTS_2', '积分');
tz_def('ADM_CAPACITY', '成员上限');
tz_def('ADM_ALLIANCE_POSITIONS', '🛡 联盟职位');
tz_def('ADM_EDIT_ALLIANCE', '编辑联盟');
tz_def('ADM_DELETE_2', '删除');
tz_def('ADM_STATUS', '状态');
tz_def('ADM_ALLIANCE_DESCRIPTION', '联盟介绍');
tz_def('ADM_ALLIANCE_NOTICE', '联盟公告');
tz_def('ADM_PLAYER_2', '玩家');
tz_def('ADM_POPULATION', '人口');
tz_def('ADM_ALLIANCE_NEWS', '联盟动态');
tz_def('ADM_EVENT', '事件');
tz_def('ADM_TIME', '时间');
tz_def('ADM_DIPLOMACY', '外交关系');
tz_def('ADM_TYPE', '类型');
tz_def('ADM_CATEGORY', '类别');
tz_def('ADM_WEEK', '周次');
tz_def('ADM_MEDAL', '勋章');
tz_def('ADM_THIS_ALLIANCE_HAS_NO_MEDALS_YET', '此联盟暂无勋章');
tz_def('ADM_DELETE', '删除');
tz_def('ADM_AVERAGE_RANK', '平均排名');
tz_def('ADM_DELETE_ALL', '全部删除');
tz_def('ADM_BONUS', '加成');
tz_def('ADM_AREA_OF_EFFECT', '作用范围');
tz_def('ADM_TIME_OF_CONQUER', '占领时间');
tz_def('ADM_TIME_OF_ACTIVATION', '激活时间');
tz_def('ADM_RETURN_TO_NATARS', '归还纳塔');
tz_def('ADM_BAN_MANAGEMENT', '封禁管理');
tz_def('ADM_ACTIVE_USER_BANS', '已封禁玩家');
tz_def('ADM_ACTIVE_IP_BANS', '已封禁 IP');
tz_def('ADM_HISTORY_50', '封禁历史（最近 50 条）');
tz_def('ADM_ADD_NEW_BAN', '新增封禁');
tz_def('ADM_USER_ID', '玩家编号');
tz_def('ADM_FOREVER', '永久');
tz_def('ADM_BAN_USER', '封禁玩家');
tz_def('ADM_BAN_IP_ADDRESS', '封禁 IP 地址');
tz_def('ADM_IPV4_OR_IPV6', 'IPv4 或 IPv6 地址');
tz_def('ADM_BAN_IP', '封禁 IP');
tz_def('ADM_BAN_HISTORY', '封禁历史');
tz_def('ADM_TO_ENSURE_THAT_YOU_WON_T_GET_BANNED_AGAIN_IN', '为避免再次受到封禁，请仔细阅读规则：');
tz_def('ADM_GAME_RULES', '» 游戏规则');
tz_def('ADM_TO_CONTINUE_PLAYING_CONTACT_THE_MULTIHUNTER', '请联系游戏监察员说明情况，以便继续游戏。');
tz_def('ADM_WRITE_MESSAGE', '» 写消息');
tz_def('ADM_HEED_THE_FOLLOWING_ADVICE_WHEN_WRITING_YOUR', '写消息时请注意：');
tz_def('ADM_THERE_IS_ALWAYS_A_REASON_FOR_A_BAN', '● 每次封禁都有原因。');
tz_def('ADM_TRY_TO_THINK_ABOUT_POSSIBLE_REASONS_FOR_THIS', '请回想可能触犯的规则，');
tz_def('ADM_AND_PUT_THINGS_STRAIGHT_WITH_THE_MULTIHUNTER', '并向监察员说明情况。');
tz_def('ADM_MULTIHUNTERS_CAN_REVIEW_ENORMOUS_AMOUNTS_OF', '● 监察员可以查阅账号的详细记录。');
tz_def('ADM_STICK_TO_THE_TRUTH', '请如实说明，');
tz_def('ADM_AND_DO_NOT_MAKE_EXCUSES_TO_JUSTIFY_YOUR_VIOL', '不要为违反规则的行为找借口。');
tz_def('ADM_BE_COOPERATIVE_AND_INSIGHTFUL_THIS_MIGHT_RED', '● 配合调查有助于减轻处罚。');
tz_def('ADM_IF_THE_MULTIHUNTER_DOES_NOT_ANSWER_IMMEDIATE', '● 如果监察员没有立即回复，可能是暂时离线。重复发送消息不会加快处理。');
tz_def('ADM_IF_YOU_HAVE_REALLY_BEEN_BANNED_UNJUSTLY_TRY', '● 如果你认为自己被误封，请保持');
tz_def('ADM_CALM_AND_POLITE', '冷静和礼貌，');
tz_def('ADM_WHILE_TALKING_TO_THE_MULTIHUNTER_AND_TELLING', '向监察员说明你的看法。');
tz_def('ADM_REGISTRATION', '注册');
tz_def('ADM_BLOCKLIST', '黑名单');
tz_def('ADM_BLOCK_NEW_REGISTRATIONS_BY_A_SPECIFIC', '可按以下条件阻止新账号注册：指定');
tz_def('ADM_USERNAME_3', '用户名');
tz_def('ADM_A_SPECIFIC', '、指定');
tz_def('ADM_E_MAIL_ADDRESS_2', '邮箱地址');
tz_def('ADM_OR_A_WHOLE', '或整个');
tz_def('ADM_E_MAIL_DOMAIN', '邮箱域名');
tz_def('ADM_E_G_AN_OBSCENE_USERNAME_OR_THE_ENTIRE', '（例如违规用户名或整个');
tz_def('ADM_DOMAIN_MATCHING_IS_EXACT_AND_CASE_INSENSITIV', '域名）。完全匹配且不区分大小写，仅影响新注册账号。');
tz_def('ADM_ADD_A_BLOCK', '添加限制');
tz_def('ADM_E_MAIL_ADDRESS', '邮箱地址');
tz_def('ADM_E_MAIL_DOMAIN_2', '邮箱域名');
tz_def('ADM_VALUE', '匹配值');
tz_def('ADM_NOTE_OPTIONAL', '备注（选填）');
tz_def('ADM_REASON_2', '原因');
tz_def('ADM_ADD_BLOCK', '添加限制');
tz_def('ADM_DOMAIN_ENTER_JUST_THE_DOMAIN', '域名只需填写域名本身（');
tz_def('ADM_WITH_OR_WITHOUT_THE_LEADING_E_MAIL_THE_FULL', '），开头可带 @。邮箱需填写完整地址，用户名需完全一致。');
tz_def('ADM_NO_REGISTRATION_BLOCKS_YET', '暂无注册限制。');
tz_def('ADM_NOTE', '备注');
tz_def('ADM_ADDED', '添加时间');
tz_def('ADM_REMOVE', '移除');
tz_def('ADM_CLEAR_BANLIST_DATA', '清空封禁记录');
tz_def('ADM_TRUNCATE', '（清空整张表）');
tz_def('ADM_CLEAN', '清空');
tz_def('ADM_DEBUG_ERROR_LOG', '🐞 调试错误日志');
tz_def('ADM_CAPTURE_IS', '日志记录状态');
tz_def('ADM_AUTO_OFF', '自动关闭时间：');
tz_def('ADM_LOG_SIZE', '日志大小：');
tz_def('ADM_TRANSPARENT_TO_PLAYERS_ERRORS_ARE_ONLY_WRITT', '错误只写入日志文件，玩家在游戏中看不到错误信息。');
tz_def('ADM_CAPTURE_SETTINGS', '记录设置');
tz_def('ADM_WARNINGS', '警告');
tz_def('ADM_NOTICES', '提示');
tz_def('ADM_DEPRECATED', '弃用警告');
tz_def('ADM_FATAL_ERRORS', '致命错误');
tz_def('ADM_MAX_FILE_SIZE_MB', '文件大小上限（MB）：');
tz_def('ADM_AUTO_OFF_AFTER_HOURS_0_NEVER', '自动关闭（小时，0 表示永不关闭）：');
tz_def('ADM_SAVE_SETTINGS', '保存设置');
tz_def('ADM_BEYOND_THE_SIZE_CAP_THE_FILE_IS_ROTATED_TO_A', '达到大小上限后，仅保留一份');
tz_def('ADM_BACKUP_SO_THE_TOTAL_VOLUME_STAYS_BOUNDED', '备份以限制总占用空间。');
tz_def('ADM_DOWNLOAD_FULL_LOG', '下载完整日志');
tz_def('ADM_CLEAR_LOG', '清空日志');
tz_def('ADM_REFRESH', '刷新');
tz_def('ADM_DELETE_ALLIANCE', '删除联盟');
tz_def('ADM_ARE_YOU_SURE_YOU_WANT_TO_PERMANENTLY_DELETE', '确认永久删除以下联盟？');
tz_def('ADM_MEMBERS_2', '成员数：');
tz_def('ADM_POINTS_3', '／ 积分：');
tz_def('ADM_ALL_MEMBERS_WILL_BE_REMOVED_FROM_THE_ALLIANC', '所有成员将被移出联盟，权限、外交关系、日志和联盟论坛也将删除。此操作无法撤销！');
tz_def('ADM_YES_DELETE', '确认删除');
tz_def('ADM_MEDAL_INFORMATION', '勋章信息');
tz_def('ADM_MEDALS_2', '勋章');
tz_def('ADM_MEDAL_WEEK_BY_WEEK', '每周勋章');
tz_def('ADM_BB_CODE', 'BBCode 代码');
tz_def('ADM_DELETE_PLAYER_PERMANENTLY', '永久删除玩家');
tz_def('ADM_THIS_ACTION_CANNOT_BE_UNDONE', '此操作无法撤销！');
tz_def('ADM_PLAYER_TO_DELETE', '待删除玩家');
tz_def('ADM_PLUS_ENDS', 'Plus 到期时间');
tz_def('ADM_WARNING', '警告：');
tz_def('ADM_PERMANENTLY', '永久');
tz_def('ADM_DELETED_THERE_IS_NO_RECOVERY', '删除，无法恢复！');
tz_def('ADM_CONFIRM_WITH_YOUR_ADMIN_PASSWORD', '请输入管理员密码确认：');
tz_def('ADM_CANCEL_2', '← 取消');
tz_def('ADM_DELETE_PLAYER', '删除玩家');
tz_def('ADM_CHANGE_ACCESS', '更改权限');
tz_def('ADM_BANNED', '已封禁');
tz_def('ADM_NORMAL_USER', '普通玩家');
tz_def('ADM_MULTIHUNTER', '游戏监察员');
tz_def('ADM_GIVE_PLAYERS_FREE_GOLD', '向玩家发放金币');
tz_def('ADM_EDIT_ADDITIONAL', '编辑附加信息：');
tz_def('ADM_ACCOUNT_CONTROL', '账号管理');
tz_def('ADM_ACCESS_LEVEL', '权限等级');
tz_def('ADM_0_BANNED', '0 - 已封禁');
tz_def('ADM_2_NORMAL_USER', '2 - 普通玩家');
tz_def('ADM_8_MULTIHUNTER', '8 - 游戏监察员');
tz_def('ADM_9_ADMIN', '9 - 管理员');
tz_def('ADM_VACATION_MODE_2', '休假模式');
tz_def('ADM_0_DISABLED', '0 - 关闭');
tz_def('ADM_1_ENABLED', '1 - 开启');
tz_def('ADM_GOLD', '金币');
tz_def('ADM_GOLD_2', '金币');
tz_def('ADM_PROTECTION_2', '新手保护');
tz_def('ADM_ZILE', '天');
tz_def('ADM_SITTERS', '账号代管人');
tz_def('ADM_SITTER_1_UID', '代管人 1（玩家编号）');
tz_def('ADM_SITTER_2_UID', '代管人 2（玩家编号）');
tz_def('ADM_STATISTICS_POINTS', '统计与积分');
tz_def('ADM_CULTURE_POINTS', '文化点');
tz_def('ADM_ATTACK_POINTS_2', '攻击积分');
tz_def('ADM_DEFENCE_POINTS_2', '防御积分');
tz_def('ADM_RESOURCES_RAIDED', '掠夺资源');
tz_def('ADM_TOTAL_ATTACK', '累计攻击积分');
tz_def('ADM_TOTAL_DEFENCE', '累计防御积分');
tz_def('ADM_SAVE_CHANGES_2', '保存更改');
tz_def('ADM_EDIT_ALLIANCE_2', '编辑联盟：');
tz_def('ADM_BASIC_SETTINGS', '基本设置');
tz_def('ADM_ALLIANCE_TAG_MAX_8', '联盟简称（最多 8 个字符）');
tz_def('ADM_ALLIANCE_NAME', '联盟名称');
tz_def('ADM_LEADER_FOUNDER', '盟主（创始人）');
tz_def('ADM_SCHIMB_FONDATORUL_ALIAN_EI', '更换联盟创始人');
tz_def('ADM_MAX_MEMBERS', '最大成员数');
tz_def('ADM_ALLIANCE_NOTICE_APARE_SUS', '联盟公告（显示于顶部）');
tz_def('ADM_MESAJ_SCURT_PENTRU_MEMBRI', '给成员的简短通知……');
tz_def('ADM_ALLIANCE_DESCRIPTION_PAGINA_PUBLIC', '联盟介绍（公开页面）');
tz_def('ADM_DESCRIERE_LUNG_BBCODE_PERMIS', '输入介绍，可使用 BBCode……');
tz_def('ADM_SAVE_ALLIANCE', '保存联盟');
tz_def('ADM_PLAYER', '玩家：');
tz_def('ADM_BASIC_INFO', '基本信息');
tz_def('ADM_HERO_NAME', '英雄名称');
tz_def('ADM_HERO_UNIT', '英雄兵种');
tz_def('ADM_HEALTH', '生命值');
tz_def('ADM_EXPERIENCE', '经验值');
tz_def('ADM_CURRENT_STATS', '当前属性');
tz_def('ADM_LEVEL', '等级：');
tz_def('ADM_OF', '／');
tz_def('ADM_FREE', '（可用：');
tz_def('ADM_OFFENCE', '攻击：');
tz_def('ADM_DEFENCE', '防御：');
tz_def('ADM_OFF_BONUS', '进攻加成：');
tz_def('ADM_DEF_BONUS', '／ 防御加成：');
tz_def('ADM_REGEN', '恢复：');
tz_def('ADM_RESOURCES', '资源：');
tz_def('ADM_ADD_POINTS', '分配属性点');
tz_def('ADM_ATTRIBUTE', '属性');
tz_def('ADM_CURRENT', '当前值');
tz_def('ADM_ADD', '增加');
tz_def('ADM_NEW', '新值');
tz_def('ADM_PRODUCED_RESOURCE', '生产资源');
tz_def('ADM_LEVEL_NOU', '新等级：');
tz_def('ADM_SAVE_HERO', '保存英雄');
tz_def('ADM_CLASSIC_HERO_EDITOR', '« 经典英雄编辑器');
tz_def('ADM_ACTION_COMPLETED', '操作成功。');
tz_def('ADM_ACTION_FAILED_CHECK_THE_VALUES_AND_TRY_AGAIN', '操作失败，请检查输入后重试。');
tz_def('ADM_SILVER', '银币');
tz_def('ADM_SET_BALANCE', '设置余额');
tz_def('ADM_GRANT_ITEM', '发放物品');
tz_def('ADM_QTY', '数量：');
tz_def('ADM_GRANT', '发放');
tz_def('ADM_ROW', '行');
tz_def('ADM_ITEM', '物品');
tz_def('ADM_SLOT', '装备栏');
tz_def('ADM_QTY_2', '数量');
tz_def('ADM_EQUIPPED', '已装备');
tz_def('ADM_AUCTION', '拍卖');
tz_def('ADM_ROLE', '身份');
tz_def('ADM_PRICE', '价格');
tz_def('ADM_ENDS', '结束时间');
tz_def('ADM_ADVENTURES', '冒险');
tz_def('ADM_RUNNING', '进行中：');
tz_def('ADM_OFFER', '任务');
tz_def('ADM_DIFFICULTY', '难度');
tz_def('ADM_DURATION', '持续时间');
tz_def('ADM_EXPIRES', '到期时间');
tz_def('ADM_CHANGE_PASSWORD', '修改密码：');
tz_def('ADM_THE_PASSWORD_IS_CHANGED_INSTANTLY_THE_PLAYER', '新密码立即生效，玩家将退出登录。系统不会自动发送邮件。');
tz_def('ADM_NEW_PASSWORD', '新密码');
tz_def('ADM_INTRODU_PAROLA_NOU', '输入新密码');
tz_def('ADM_SHOW_HIDE', '显示／隐藏');
tz_def('ADM_GENERATE_SECURE_PASSWORD', '生成安全密码');
tz_def('ADM_CHANGE_PASSWORD_2', '修改密码');
tz_def('ADM_PLUS_BONUSES', 'Plus 与加成：');
tz_def('ADM_THE_VALUES_ADD_UP_PUT_5_TO_ADD_5_DAYS_5_TO_R', '输入的天数会累加。填 5 增加 5 天，填 -5 减少 5 天。');
tz_def('ADM_CURRENT_ACTIVE_BONUSES', '当前生效的加成');
tz_def('ADM_ADD_REMOVE_DAYS', '增减天数');
tz_def('ADM_APPLY_BONUSES', '应用加成');
tz_def('ADM_PROTECTION', '新手保护：');
tz_def('ADM_CURRENT_STATUS_2', '当前状态');
tz_def('ADM_DAYS', '天数');
tz_def('ADM_1_DAY_2', '增加 1 天');
tz_def('ADM_3_DAYS_2', '增加 3 天');
tz_def('ADM_7_DAYS_2', '增加 7 天');
tz_def('ADM_SET_TO_0_TO_REMOVE_PROTECTION_PROTECTION_IS', '设为 0 可移除保护，保护时间从保存时开始计算。');
tz_def('ADM_SAVE_PROTECTION', '保存保护设置');
tz_def('ADM_RESOURCE', '资源');
tz_def('ADM_AMOUNT', '数量');
tz_def('ADM_MAXIMUM_CAPACITY', '容量上限');
tz_def('ADM_WOOD', '木材');
tz_def('ADM_CLAY', '黏土');
tz_def('ADM_IRON', '铁');
tz_def('ADM_CROP', '粮食');
tz_def('ADM_BACK_TO_VILLAGE_2', '← 返回村庄');
tz_def('ADM_SAVE_CHANGES', '保存更改');
tz_def('ADM_EDIT_SITTERS', '编辑代管人：');
tz_def('ADM_SITTER_SETTINGS', '代管设置');
tz_def('ADM_USE_THE_PLAYER_S_UID_ENTER', '填写玩家编号；输入');
tz_def('ADM_TO_DELETE_THE_SITTER_YOU_CAN_FIND_THE_UID_IN', '可移除代管人。玩家编号可通过搜索查找。');
tz_def('ADM_SITTER_1', '代管人 1');
tz_def('ADM_SITTER_2', '代管人 2');
tz_def('ADM_SAVE_SITTERS', '保存代管设置');
tz_def('ADM_EDIT_PLAYER', '编辑玩家：');
tz_def('ADM_ACCOUNT_DETAILS', '账号详情');
tz_def('ADM_USERNAME_2', '用户名');
tz_def('ADM_CHANGE_USERNAME', '修改用户名');
tz_def('ADM_SAVE_2', '保存');
tz_def('ADM_TRIBE_2', '部族');
tz_def('ADM_1_ROMAN', '1. 罗马');
tz_def('ADM_2_TEUTON', '2. 条顿');
tz_def('ADM_3_GAUL', '3. 高卢');
tz_def('ADM_4_NATURE', '4. 自然');
tz_def('ADM_5_NATARS', '5. 纳塔');
tz_def('ADM_6_HUN', '6. 匈人');
tz_def('ADM_7_EGYPTIAN', '7. 埃及');
tz_def('ADM_8_SPARTAN', '8. 斯巴达');
tz_def('ADM_9_VIKING', '9. 维京');
tz_def('ADM_LOCATION', '位置');
tz_def('ADM_E_MAIL', '电子邮箱');
tz_def('ADM_QUEST', '任务');
tz_def('ADM_PROFILE_DESCRIPTION_LEFT', '个人简介（左栏）');
tz_def('ADM_PROFILE_DESCRIPTION_RIGHT', '个人简介（右栏）');
tz_def('ADM_SUPORT_BBCODE_FOLOSE_TE_ENTER_PENTRU_LINII_N', '支持 BBCode，按回车换行。');
tz_def('ADM_MEDALS', '勋章');
tz_def('ADM_BEGINNERS_PROTECTION', '新手保护');
tz_def('ADM_GO_BACK_TO_PLAYER', '« 返回玩家详情');
tz_def('ADM_SHOW_INSTRUCTIONS', '查看说明');
tz_def('ADM_RESOURCE_FIELDS_1_18', '资源田（1～18 号地块）');
tz_def('ADM_VILLAGE_CENTER_19_38', '村庄中心（19～38 号地块）');
tz_def('ADM_GID', '建筑类型编号');
tz_def('ADM_MODIFY_BUILDINGS', '修改建筑');
tz_def('ADM_LEVEL_2', '等级');
tz_def('ADM_CURRENT_LAYOUT_PREVIEW', '当前布局预览');
tz_def('ADM_RESOURCE_FIELDS', '资源田');
tz_def('ADM_VILLAGE_CENTER', '村庄中心');
tz_def('ADM_WEEKLY_STATS', '每周统计：');
tz_def('ADM_ACESTEA_SUNT_PUNCTELE', '这些积分仅统计');
tz_def('ADM_DIN_S_PT_M_NA_CURENT', '本周');
tz_def('ADM_PENTRU_TOP_10_SE_RESETEAZ_AUTOMAT', '的前十名排行，每周自动重置。');
tz_def('ADM_ATTACK', '攻击');
tz_def('ADM_DEFENCE_2', '防御');
tz_def('ADM_RAID', '掠夺');
tz_def('ADM_SAVE_WEEK', '保存每周积分');
tz_def('ADM_PLUS_MANAGEMENT', 'Plus 管理');
tz_def('ADM_GIVE_EVERYONE_FREE_PLUS', '向全服赠送 Plus');
tz_def('ADM_ACTIVATE_TRAVIAN_PLUS_FOR_ALL_PLAYERS_ON_THE', '为服务器上所有玩家开通 Travian Plus。');
tz_def('ADM_GIVE_PLUS', '发放 Plus');
tz_def('ADM_PLUS_HAS_BEEN_SUCCESSFULLY_ACTIVATED_FOR_ALL', '已为所有玩家开通 Plus！');
tz_def('ADM_RESOURCE_BONUS', '资源加成');
tz_def('ADM_GIVE_EVERYONE_RESOURCE_BONUS', '向全服发放资源加成');
tz_def('ADM_ACTIVATE_A_25_BONUS_FOR_ALL_RESOURCES_FOR_AL', '为所有玩家的全部资源启用 25% 产量加成。');
tz_def('ADM_DAYS_2', '天');
tz_def('ADM_GIVE_RESOURCE_BONUS', '发放资源加成');
tz_def('ADM_RESOURCE_BONUSES_HAVE_BEEN_ACTIVATED_FOR_ALL', '已为所有玩家启用资源加成！');
tz_def('ADM_GOLD_MANAGEMENT', '金币管理');
tz_def('ADM_GIVE_EVERYONE_FREE_GOLD', '向全服发放金币');
tz_def('ADM_THIS_GOLD_WILL_BE_ADDED_TO_ALL_ACTIVE_PLAYER', '金币将发放给服务器上所有活跃玩家。');
tz_def('ADM_GIVE_GOLD', '发放金币');
tz_def('ADM_GOLD_HAS_BEEN_SUCCESSFULLY_ADDED_TO_ALL_PLAY', '金币已发放给所有玩家！');
tz_def('ADM_SHOP_PROMO_CODES', '商店和兑换码');
tz_def('ADM_CREATE_PROMO_VOUCHER_CODES_PLAYERS_REDEEM_FO', '创建可在 Plus 页面兑换金币的兑换码。可设置金币数、总使用次数、每人限领一次和到期时间。单次奖励可将使用次数设为 1，也可以直接使用');
tz_def('ADM_DIRECTLY', '功能。');
tz_def('ADM_CREATE_A_CODE', '创建兑换码');
tz_def('ADM_CODE', '兑换码');
tz_def('ADM_MAX_USES_0', '使用次数上限（0 表示不限）');
tz_def('ADM_EXPIRES_IN_DAYS_0_NEVER', '有效天数（0 表示永久）');
tz_def('ADM_ONCE_PER_PLAYER', '每人限领一次');
tz_def('ADM_REASON_CAMPAIGN', '原因或活动名称');
tz_def('ADM_CREATE', '创建');
tz_def('ADM_CODES_ARE_CASE_INSENSITIVE_ALLOWED_CHARACTER', '兑换码不区分大小写，可使用英文字母、数字、点、下划线和连字符。');
tz_def('ADM_NO_PROMO_CODES_YET', '暂无兑换码。');
tz_def('ADM_USES', '使用次数');
tz_def('ADM_SCOPE', '适用范围');
tz_def('ADM_RECENT_REDEMPTIONS', '最近兑换记录');
tz_def('ADM_NO_REDEMPTIONS_YET', '暂无兑换记录。');
tz_def('ADM_WHEN', '兑换时间');
tz_def('ADM_WORLD_MAP', '世界地图');
tz_def('ADM_HEATMAP', '热力图');
tz_def('ADM_DENSITY_OVERLAYS_ON_THE_WORLD_GRID_TO_HELP_W', '显示村庄密度、各部族分布、不活跃区域和攻击目的地，供评估出生点与地图平衡。上方为北（+y）。');
tz_def('ADM_GRID_RESOLUTION', '网格分辨率');
tz_def('ADM_INACTIVE_AFTER_DAYS', '判定不活跃的天数');
tz_def('ADM_REBUILD', '重新生成');
tz_def('ADM_VILLAGE_DENSITY', '村庄密度');
tz_def('ADM_TRIBE_DENSITY', '部族密度');
tz_def('ADM_INACTIVITY', '不活跃分布');
tz_def('ADM_ATTACKS', '攻击分布');
tz_def('ADM_SUMMARY', '摘要');
tz_def('ADM_PLAYER_VILLAGES', '玩家村庄');
tz_def('ADM_PLAYERS', '玩家数');
tz_def('ADM_INACTIVE_VILLAGES', '不活跃村庄');
tz_def('ADM_ATTACKS_IN_FLIGHT', '行军中的攻击');
tz_def('ADM_LEGEND', '图例');
tz_def('ADM_TRIBE_TOTALS', '各部族合计');
tz_def('ADM_NO_PLAYER_VILLAGES_FOUND', '没有找到玩家村庄。');
tz_def('ADM_INACTIVE_USERS', '不活跃玩家');
tz_def('ADM_DELETE_L', '删除');
tz_def('ADM_STARTED_BY', '启动者：');
tz_def('ADM_ENABLE_MAINTENANCE', '启用维护模式');
tz_def('ADM_START', '启动');
tz_def('ADM_DISABLE_MAINTENANCE', '关闭维护模式');
tz_def('ADM_STOP', '停止');
tz_def('ADM_RESET_GOLD_FOR_ALL_PLAYERS', '重置全服金币');
tz_def('ADM_RESET_ALL_PLAYERS_GOLD', '重置所有玩家的金币');
tz_def('ADM_THIS_ACTION_WILL_SET_THE_GOLD_TO', '此操作会将金币设为');
tz_def('ADM_FOR_ALL_PLAYERS_FROM_THE_SERVER', '，对全服玩家生效。');
tz_def('ADM_WARNING_THE_ACTION_IS_IRREVERSIBLE_MAKE_SURE', '警告：此操作无法撤销！请先备份。');
tz_def('ADM_RESET_GOLD_NOW', '立即重置金币');
tz_def('ADM_ALL_PLAYERS_GOLD_HAS_BEEN_RESET', '已重置全服玩家的金币！');
tz_def('ADM_RESET_ALL_PLAYERS_PLUS', '重置全服 Plus');
tz_def('ADM_THIS_ACTION_WILL_DISABLE_TRAVIAN_PLUS_FOR_AL', '此操作会关闭全服玩家的 Travian Plus。');
tz_def('ADM_PLUS_IT_WILL_BE_SET_TO_0_DAYS_FOR_EVERYONE', '所有玩家的 Plus 剩余天数都将清零。');
tz_def('ADM_RESET_PLUS_NOW', '立即重置 Plus');
tz_def('ADM_PLUS_ALL_THE_PLAYERS_HAVE_BEEN_RESET', '已重置所有玩家的 Plus！');
tz_def('ADM_RESET_ALL_RESOURCE_BONUSES', '重置全部资源加成');
tz_def('ADM_THIS_ACTION_WILL_DISABLE_THE_25_BONUS_FOR_AL', '此操作会关闭所有玩家的四种资源 25% 产量加成。');
tz_def('ADM_ALL_RESOURCE_BONUSES_WILL_BE_SET_TO_0_DAYS', '所有资源加成的剩余天数将清零。');
tz_def('ADM_RESET_RESOURCE_BONUS', '重置资源加成');
tz_def('ADM_RESOURCE_BONUSES_HAVE_BEEN_RESET_FOR_ALL_PLA', '已重置全服玩家的资源加成！');
tz_def('ADM_INTERACTIVE_WORLD_MAP_SEARCH_PLAYERS_VILLAGE', '交互式世界地图：搜索玩家、村庄和神器');
tz_def('ADM_ARTIFACTS', '神器');
tz_def('ADM_APPLY_FILTERS', '应用筛选');
tz_def('ADM_RESET', '重置');
tz_def('ADM_TRIBES', '部族');
tz_def('ADM_MULTIHUNTERS', '游戏监察员');
tz_def('ADM_CHECK_EDIT_MAP_TILE', '查看和编辑地图地块');
tz_def('ADM_CHECK_TILE', '查看地块');
tz_def('ADM_SEND_MESSAGE_TO_ALL_PLAYERS', '向所有玩家发送消息');
tz_def('ADM_CONFIRM', '确认：');
tz_def('ADM_ARE_YOU_SURE_YOU_WANT_TO_SEND', '确定要发送吗？');
tz_def('ADM_PREVIEW', '预览');
tz_def('ADM_YES_SEND', '确认发送');
tz_def('ADM_SENDING_MESSAGES', '正在发送消息……');
tz_def('ADM_EX_MAINTENANCE', '例如：服务器维护');
tz_def('ADM_MESSAGE_COLOR', '文字颜色');
tz_def('ADM_BLACK_SAU_E67E22', '黑色可填 black 或 #e67e22');
tz_def('ADM_MESSAGE_CONTENT', '消息内容');
tz_def('ADM_WRITE_THE_MESSAGE_YOU_CAN_USE_URL_IMG', '输入消息，可使用 [url] 和 [img] 标签');
tz_def('ADM_CONTINUA', '继续');
tz_def('ADM_MASS_MESSAGE_SUCCESSFULLY_SENT_TO_ALL_PLAYER', '群发消息已发送给所有玩家！');
tz_def('ADM_IGM_REPORTS_LOOKUP', '站内信和报告查询');
tz_def('ADM_IGM_BY_ID', '按编号查站内信');
tz_def('ADM_ENTER_MESSAGE_ID', '输入消息编号……');
tz_def('ADM_GO', '查询');
tz_def('ADM_REPORT_BY_ID', '按编号查报告');
tz_def('ADM_ENTER_REPORT_ID', '输入报告编号……');
tz_def('ADM_BACK_TO_MESSAGES', '← 返回消息列表');
tz_def('ADM_SENT_TO', '收件人');
tz_def('ADM_SEARCH_PH', '搜索……');
tz_def('ADM_VIEW_ARROW', '查看 →');
tz_def('ADM_MULTI_ACCOUNT', '多账号');
tz_def('ADM_DETECTION', '检测');
tz_def('ADM_HEURISTIC_CORRELATION_OF_ACCOUNT_PAIRS_BY_SH', '根据相同 IP、网段、设备或浏览器标识、登录时间重叠和资源输送记录评估账号间的关联。这是');
tz_def('ADM_RISK_SCORE_NOT_PROOF', '风险评分');
tz_def('ADM_USE_IT_TO_PRIORITISE_WHICH_PAIRS_A_HUMAN_SHO', '，供监察员确定核查顺序。系统不会自动封禁账号。');
tz_def('ADM_WINDOW_DAYS', '分析周期（天）');
tz_def('ADM_MIN_SCORE', '最低评分');
tz_def('ADM_FOCUS_ON_UID_OPTIONAL', '仅查玩家编号（选填）');
tz_def('ADM_ANALYSE', '分析');
tz_def('ADM_RESET_2', '重置');
tz_def('ADM_ROW_CAP_REACHED_WHILE_SCANNING_LOGIN_HISTORY', '登录历史记录已达到扫描上限。结果可能不完整，可缩短分析周期再试。');
tz_def('ADM_NO_ACCOUNT_PAIRS_AT_OR_ABOVE_THE_CURRENT_SCO', '没有达到当前评分门槛的账号组合。');
tz_def('ADM_RISK', '风险');
tz_def('ADM_ACCOUNT_A', '账号 A');
tz_def('ADM_ACCOUNT_B', '账号 B');
tz_def('ADM_WHY', '判定原因');
tz_def('ADM_LOGIN_LOG', '登录日志');
tz_def('ADM_FOCUS', '重点查看');
tz_def('ADM_WW_VILLAGES', '世界奇观村');
tz_def('ADM_NUMBER', '数量');
tz_def('ADM_PLAYER_ID', '玩家编号');
tz_def('ADM_ADD_ARTIFACTS', '添加神器');
tz_def('ADM_ICON', '图标');
tz_def('ADM_DELETED_ARTIFACTS', '已删除神器');
tz_def('ADM_EFFECT', '效果');
tz_def('ADM_OLD_OWNER', '原持有者');
tz_def('ADM_OLD_VILLAGE', '原村庄');
tz_def('ADM_RESTORE', '恢复');
tz_def('ADM_ARTIFACTS_OVERVIEW', '神器总览');
tz_def('ADM_NOT_ACTIVATED_H', '未激活玩家');
tz_def('ADM_SEARCH_USER_EMAIL', '搜索用户名或邮箱……');
tz_def('ADM_EMAIL', '邮箱');
tz_def('ADM_ACTIVATION_CODE', '激活码');
tz_def('ADM_ACT2', '第二激活码');
tz_def('ADM_ONLINE_USERS_H', '在线玩家');
tz_def('ADM_NO_ONLINE_USERS', '最近 5 分钟没有玩家在线');
tz_def('ADM_END', '结束时间');
tz_def('ADM_REASON', '原因');
tz_def('ADM_EDIT_PLAYER_ADDITIONAL_INFO', '编辑玩家附加信息');
tz_def('ADM_ACCESS', '权限');
tz_def('ADM_SITTER_1_2', '代管人 1');
tz_def('ADM_SITTER_2_2', '代管人 2');
tz_def('ADM_CULTURE_POINTS_2', '文化点');
tz_def('ADM_LAST_ACTIVITY', '最近活动');
tz_def('ADM_ATTACK_POINTS_THIS_WEEK', '本周攻击积分');
tz_def('ADM_DEFENCE_POINTS_THIS_WEEK', '本周防御积分');
tz_def('ADM_RESOURCES_RAIDED_THIS_WEEK', '本周掠夺资源');
tz_def('ADM_TOTAL_ATTACK_POINTS', '累计攻击积分');
tz_def('ADM_TOTAL_DEFENCE_POINTS', '累计防御积分');
tz_def('ADM_THE_ACCOUNT_WILL_BE_DELETED_IN', '账号将在以下时间后删除');
tz_def('ADM_CANCEL_DELETION', '取消删除');
tz_def('ADM_CANCEL_3', '取消');
tz_def('ADM_PLAYER_HEROES', '玩家英雄');
tz_def('ADM_NONE_3', '无　');
tz_def('ADM_ADD_HERO', '添加英雄');
tz_def('ADM_HERO_LEVEL', '英雄等级');
tz_def('ADM_ALIVE', '存活');
tz_def('ADM_EDIT', '编辑');
tz_def('ADM_T4_ITEMS_SILVER_AUCTIONS', 'T4 装备、银币与拍卖');
tz_def('ADM_KILL', '击杀');
tz_def('ADM_DEAD', '已阵亡');
tz_def('ADM_REVIVE', '复活');
tz_def('ADM_DETAILS', '详情');
tz_def('ADM_POINT', '点数');
tz_def('ADM_OFFENCE_2', '攻击');
tz_def('ADM_OFF_BONUS_2', '进攻加成');
tz_def('ADM_DEF_BONUS_2', '防御加成');
tz_def('ADM_REGENERATION', '恢复');
tz_def('ADM_RESOURCES_2', '资源');
tz_def('ADM_HEALTH_2', '生命值');
tz_def('ADM_DESCRIPTION', '简介');
tz_def('ADM_RECOUNT_POPULATION', '重新统计人口');
tz_def('ADM_AGE', '年龄');
tz_def('ADM_GENDER', '性别');
tz_def('ADM_LOCATION_2', '位置');
tz_def('ADM_LAST_IP', '最近登录 IP');
tz_def('ADM_LANGUAGE', '语言');
tz_def('ADM_QUEST_2', '任务');
tz_def('ADM_BAN_USER_2', '» 封禁玩家');
tz_def('ADM_SEND_MESSAGE_2', '» 发送消息');
tz_def('ADM_EDIT_PLUS_RES_BONUS', '» 编辑 Plus 与资源加成');
tz_def('ADM_EDIT_SITTERS_2', '» 编辑代管人');
tz_def('ADM_EDIT_PROTECTION', '» 编辑保护状态');
tz_def('ADM_EDIT_PASSWORD', '» 修改密码');
tz_def('ADM_EDIT_OVERALL_OFF_DEF', '» 编辑累计攻防积分');
tz_def('ADM_EDIT_WEEKLY_OFF_DEF_RAID', '» 编辑每周攻防与掠夺积分');
tz_def('ADM_USER_LOGIN_LOG', '» 玩家登录日志');
tz_def('ADM_USER_ILLEGAL_LOG', '» 玩家违规日志');
tz_def('ADM_CATEGORY_2', '类别');
tz_def('ADM_RANK_2', '排名');
tz_def('ADM_WEEK_2', '周次');
tz_def('ADM_POINTS_4', '积分');
tz_def('ADM_MEDAL_2', '勋章');
tz_def('ADM_THIS_PLAYER_HAS_NO_MEDALS_YET', '此玩家暂无勋章');
tz_def('ADM_PUNISH_PLAYER', '处罚玩家');
tz_def('ADM_OK', '确定');
tz_def('ADM_DELETE_TROOPS', '删除部队');
tz_def('ADM_EMPTY_WAREHOUSES', '清空仓库');
tz_def('ADM_DASHBOARD', '概览');
tz_def('ADM_PER_PLAYER', '各玩家');
tz_def('ADM_7_DAY_RESOURCE_BALANCE', '7 天资源收支');
tz_def('ADM_RECEIVED_FROM_OTHER_PLAYERS_VERSUS_AN_AUTOMA', '（从其他玩家收到的资源），与按玩家时产计算的上限对比（每个周期允许');
tz_def('ADM_OF_PRODUCTION_PER_WINDOW_WW_VILLAGES_AND_ART', '小时的产量）。奇观村和神器村按特殊补给处理。可手动设置豁免或自定义上限，供监察员核查与管理。');
tz_def('ADM_HOURS_OF_PROD_ALLOWED', '允许输送的时产小时数');
tz_def('ADM_SHOW_2', '显示');
tz_def('ADM_ALL_WITH_ACTIVITY', '所有有记录的玩家');
tz_def('ADM_OVER_LIMIT_ONLY', '仅显示超限玩家');
tz_def('ADM_WW_ARTEFACT_OVERRIDDEN', '奇观村／神器村／手动设置');
tz_def('ADM_REFRESH_2', '刷新');
tz_def('ADM_NO_INTER_PLAYER_TRANSFERS_RECORDED_IN_THIS_W', '本周期暂无玩家间资源输送记录。');
tz_def('ADM_THE_7_DAY_BALANCE_FILLS_IN_AS_MERCHANT_DELIV', '启用此功能后，商人向其他玩家送达资源时会计入 7 天收支。');
tz_def('ADM_VILLAGES_POP', '村庄数／人口');
tz_def('ADM_PROD_H', '时产');
tz_def('ADM_RECEIVED_7D', '7 天收货量');
tz_def('ADM_LIMIT', '上限');
tz_def('ADM_USAGE', '使用率');
tz_def('ADM_OVERRIDE', '手动设置');
tz_def('ADM_AUTO', '自动');
tz_def('ADM_CUSTOM_CAP', '自定义上限');
tz_def('ADM_EDITOR', '编辑器');
tz_def('ADM_EDIT_THE_REWARD_EACH_QUEST_GRANTS_WOOD_CLAY', '编辑任务奖励（木材、黏土、铁、粮食、金币、Plus 天数）和完成条件。初始值取自默认配置。两个任务版本使用不同的任务和奖励，请选择本服使用的版本（玩家的');
tz_def('ADM_QTYP_37', '任务类型为 37');
tz_def('ADM_GET', '时使用');
tz_def('ADM_EXTENDED', '扩展版');
tz_def('ADM_EVERYONE_ELSE', '，其余玩家使用');
tz_def('ADM_STANDARD', '标准版');
tz_def('ADM_REWARD_VALUES_ARE_LIVE_VIA', '。任务模板通过');
tz_def('ADM_IN_THE_QUEST_TEMPLATES_QUESTS_MARKED', '读取实际发放的奖励。标为');
tz_def('ADM_FIXED', '固定');
tz_def('ADM_KEEP_THEIR_ORIGINAL_HARDCODED_LOGIC_CONDITIO', '的任务使用原有的条件奖励、一次性里程碑或特殊规则。编辑奖励不会自动修改任务界面的说明文字，需要同步更新语言包。');
tz_def('ADM_STANDARD_QUEST_CORE25', '标准版（quest_core25）');
tz_def('ADM_EXTENDED_QUEST_CORE', '扩展版（quest_core）');
tz_def('ADM_ON', '启用');
tz_def('ADM_PLUS_DAYS', 'Plus 天数');
tz_def('ADM_REQ_LEVEL', '所需等级');
tz_def('ADM_QUEST_HOVER', '任务（悬停查看）');
tz_def('ADM_SAVE_ALL_CHANGES', '保存所有更改');
tz_def('ADM_SAVES_EVERY_ROW_FOR_THE', '保存此版本的');
tz_def('ADM_VARIANT', '全部记录。');
tz_def('ADM_RESET_THIS_VARIANT_TO_DEFAULTS', '将此版本恢复为默认设置');
tz_def('ADM_BACK_TO_REPORTS', '← 返回报告列表');
tz_def('ADM_REPORT', '报告');
tz_def('ADM_SERVER_RESETTING', '重置服务器');
tz_def('ADM_WARNING_IRREVERSIBLE_ACTION', '警告：此操作无法撤销');
tz_def('ADM_THIS_OPERATION_WILL_DELETE_ALL_DATA_PLAYERS', '此操作会删除所有玩家、相关记录、联盟和报告，并重置游戏世界。');
tz_def('ADM_THIS_SERVER_WILL_BE_RESET_TO_CREATE_NEW_GAME', '此服务器将重置为新的游戏世界。');
tz_def('ADM_CLICK_BUTTON', '点击按钮');
tz_def('ADM_TO_PROCEED', '继续操作。');
tz_def('ADM_PLEASE_WAIT_WHILE_THE_SERVER_IS_BEING_RESET', '请稍候，服务器正在重置……');
tz_def('ADM_BACK_2', '« 返回');
tz_def('ADM_RESET_SERVER', '重置服务器');
tz_def('ADM_AID', '联盟编号');
tz_def('ADM_NAME_2', '联盟名称');
tz_def('ADM_TAG_2', '简称');
tz_def('ADM_FOUNDER_2', '创始人');
tz_def('ADM_UID_2', '玩家编号');
tz_def('ADM_EMAIL_2', '电子邮箱');
tz_def('ADM_IP', 'IP 地址');
tz_def('ADM_PLAYER_3', '玩家');
tz_def('ADM_VILLAGES_2', '村庄');
tz_def('ADM_POP_2', '人口');
tz_def('ADM_VILLAGE_NAME', '村庄名称');
tz_def('ADM_OWNER_2', '所有者');
tz_def('ADM_ADMIN_SEARCH', '后台搜索');
tz_def('ADM_SEARCH_HINT', '输入名称、编号、邮箱或 IP……');
tz_def('ADM_SEARCH_BTN', '搜索');
tz_def('ADM_TRIBE_3', '部族：');
tz_def('ADM_VILLAGES_3', '村庄数：');
tz_def('ADM_POP_3', '人口：');
tz_def('ADM_VILLAGE', '村庄');
tz_def('ADM_COORDS_2', '坐标：');
tz_def('ADM_WORLD_INFO', '世界信息');
tz_def('ADM_REGISTERED_PLAYERS', '注册玩家');
tz_def('ADM_ACTIVE_PLAYERS', '活跃玩家');
tz_def('ADM_PLAYERS_ONLINE', '在线玩家');
tz_def('ADM_PLAYERS_BANNED', '已封禁玩家');
tz_def('ADM_VILLAGES_SETTLED', '已建立村庄');
tz_def('ADM_TOTAL_POPULATION', '总人口');
tz_def('ADM_PLAYER_DISTRIBUTION', '玩家分布');
tz_def('ADM_SERVER_ECONOMY', '服务器经济');
tz_def('ADM_TOTAL_GOLD', '金币总量');
tz_def('ADM_AVG_GOLD', '人均金币');
tz_def('ADM_SERVER_STARTED', '开服时间');
tz_def('ADM_UPTIME', '运行时长');
tz_def('ADM_TROOPS_ON_SERVER', '全服部队（村内驻军与增援）');
tz_def('ADM_CONFIRMARE_SYSTEM_MESSAGE', '确认系统消息');
tz_def('ADM_SEND_SYSTEM_MESSAGE', '发送系统消息');
tz_def('ADM_SENDING_SYSTEM_MESSAGE', '正在发送系统消息……');
tz_def('ADM_COLOR_2', '颜色');
tz_def('ADM_CONTINUE', '继续');
tz_def('ADM_SYSTEM_MESSAGE_SENT_SUCCESSFULLY', '系统消息发送成功');
tz_def('ADM_BACK_TO_VILLAGE', '← 返回村庄');
tz_def('ADM_RESEARCH_LOG', '— 研究日志');
tz_def('ADM_LATEST_200_SEARCHES', '最近 200 条研究记录');
tz_def('ADM_NO_REGISTERED_SEARCHES', '暂无研究记录。');
tz_def('ADM_TECH', '科技');
tz_def('ADM_USER_GOLD', '玩家金币');
tz_def('ADM_GIVE_GOLD_TO_SPECIFIC_PLAYER', '向指定玩家发放金币');
tz_def('ADM_ADD_GOLD_ONLY_FOR_SINGLE_ACCOUNT_AFTER_ID', '仅向指定编号的账号发放金币。');
tz_def('ADM_AMOUNT_GOLD', '金币数量');
tz_def('ADM_GOLD_SUCCESSFULLY_ADDED_FOR_USER', '金币已发放给该玩家！');
tz_def('ADM_ILLEGALS_LOG', '违规日志：');
tz_def('ADM_DETECTED_OFFENCES', '检测到的违规行为');
tz_def('ADM_BACK_TO_PLAYER', '← 返回玩家');
tz_def('ADM_LOGIN_LOG_2', '登录日志：');
tz_def('ADM_RECENT_LOGIN_ATTEMPTS', '最近登录尝试');
tz_def('ADM_LOG_ID', '日志编号');
tz_def('ADM_IP_ADDRESS', 'IP 地址');
tz_def('ADM_INFO', '详情');
tz_def('ADM_USERS_H', '用户');
tz_def('ADM_ALL', '全部');
tz_def('ADM_ADMINS', '管理员');
tz_def('ADM_ONLINE', '在线');
tz_def('ADM_VILLAGE_INFORMATION', '村庄信息');
tz_def('ADM_OWNER', '所有者');
tz_def('ADM_CHANGE', '更改');
tz_def('ADM_RENAME', '重命名');
tz_def('ADM_COORDS', '坐标');
tz_def('ADM_FIELD', '地块');
tz_def('ADM_RES', '资源');
tz_def('ADM_AMT', '数量');
tz_def('ADM_CAP', '容量');
tz_def('ADM_PROD', '产量');
tz_def('ADM_EXPANSION', '扩张');
tz_def('ADM_POP', '人口');
tz_def('ADM_CP', '文化点');
tz_def('ADM_OASIS', '绿洲');
tz_def('ADM_LOY', '忠诚度');
tz_def('ADM_TROOPS', '部队');
tz_def('ADM_UPGRADES', '升级');
tz_def('ADM_ARTIFACT', '神器');
tz_def('ADM_BUILDINGS', '建筑');
tz_def('ADM_LVL', '等级');
tz_def('ADM_VILLAGE_BUILD_LOG', '村庄建设日志 →');
tz_def('ADM_BUILD_LOG', '— 建设日志');
tz_def('ADM_LATEST_200_ACTION', '最近 200 条操作');
tz_def('ADM_NO_ACTION_RECORDED_YET', '暂无操作记录。');
tz_def('ADM_POPULATION_2', '人口');
tz_def('ADM_COORDINATES', '坐标');
tz_def('ADM_TROOPS_2', '部队');
tz_def('ADM_TAB_SYSTEM', '系统消息');
tz_def('ADM_TAB_TRADES', '交易');
tz_def('ADM_TAB_UNBAN', '解封');
tz_def('ADM_TAB_POOL', '资源池余额');
tz_def('ADM_TAB_RANGE', '%s 天');
tz_def('ADM_TAB_EMPTY_RANGE', '此区间内没有玩家');
tz_def('ADM_TAB_AGO', '%d 天 %d 小时前');
tz_def('ADM_TAB_FOUND', '共找到 %d 条');
tz_def('ADM_TAB_ALLY_MISSING', '联盟（未找到编号 %d）');


// Administration interface
tz_def('ADMIN_SERVER_INFO', '服务器信息');
tz_def('ADMIN_ONLINE_USERS', '在线玩家');
tz_def('ADMIN_PLAYERS_NOT_ACTIVATED', '未激活玩家');
tz_def('ADMIN_PLAYERS_INACTIVATE', '不活跃玩家');
tz_def('ADMIN_PLAYERS_REPORT', '玩家报告');
tz_def('ADMIN_PLAYERS_MESSAGE', '玩家消息');
tz_def('ADMIN_SEARCH_IGMS_REPORTS', '搜索站内信与报告');
tz_def('ADMIN_MULTI_ACCOUNT_DETECTION', '多账号检测');
tz_def('ADMIN_PUSH_PROTECTION', '资源输送保护');
tz_def('ADMIN_REGISTRATION_BLOCKLIST', '注册黑名单');
tz_def('ADMIN_WORLD_MAP_HEATMAP', '世界地图热力图');
tz_def('ADMIN_GOLD_SHOP_PROMO_CODES', '金币商店和兑换码');
tz_def('ADMIN_QUEST_EDITOR', '任务编辑器');
tz_def('ADMIN_MASS_MESSAGE', '群发消息');
tz_def('ADMIN_SYSTEM_MESSAGE', '系统消息');
tz_def('ADMIN_MAP', '地图');
tz_def('ADMIN_NATARS_MANAGEMENT', '纳塔管理');
tz_def('ADMIN_GENERAL_SEARCH', '综合搜索');
tz_def('ADMIN_BAN_UNBAN_PLAYERS', '封禁与解封玩家');
tz_def('ADMIN_SERVER_MAINTENANCE', '服务器维护');
tz_def('ADMIN_CLEAN_BANLIST_DATA', '清理封禁记录');
tz_def('ADMIN_GIVE_ALL_FREE_GOLD', '向全服发放金币');
tz_def('ADMIN_GIVE_FREE_GOLD_TO_SPECIFIC_USER', '向指定玩家发放金币');
tz_def('ADMIN_RESET_GOLD', '重置金币');
tz_def('ADMIN_DELETE_PLAYER_MEDALS', '删除玩家勋章');
tz_def('ADMIN_DELETE_ALLY_MEDALS', '删除联盟勋章');
tz_def('ADMIN_GIVE_ALL_PLUS', '向全服发放 Plus 会员');
tz_def('ADMIN_RESET_PLUS', '重置 Plus 会员');
tz_def('ADMIN_GIVE_ALL_RES_BONUS', '向全服发放资源加成');
tz_def('ADMIN_RESET_RES_BONUS', '重置资源加成');
tz_def('ADMIN_CREATE_USERS', '创建玩家账号');
tz_def('ADMIN_USERS_LIST', '玩家列表');
tz_def('ADMIN_ADMIN_LOG', '管理日志');
tz_def('ADMIN_SERVER_SETTINGS', '服务器设置');
tz_def('ADMIN_DEBUG_ERROR_LOG', '调试与错误日志');
tz_def('ADMIN_SERVER_CONFIGURATION', '服务器配置');
tz_def('ADMIN_CRON_AUTOMATION', '定时任务与自动结算');
tz_def('ADMIN_PLUS_SETTINGS', 'Plus 设置');
tz_def('ADMIN_LOG_SETTINGS', '日志设置');
tz_def('ADMIN_NEWSBOX_SETTINGS', '公告栏设置');
tz_def('ADMIN_NEW_FUNCTIONS_SETTINGS', '新功能设置');
tz_def('ADMIN_EXTRA_SETTINGS', '其他设置');
tz_def('ADMIN_EDIT_ADMIN_INFORMATION', '编辑管理员信息');
tz_def('ADMIN_SERVER_RESETTING', '重置服务器');
tz_def('ADMIN_PLAYER_DETAILS', '玩家详情');
tz_def('ADMIN_NO_PLAYER', '未找到玩家');
tz_def('ADMIN_EDIT_PLAYER', '编辑玩家');
tz_def('ADMIN_DELETE_PLAYER', '删除玩家');
tz_def('ADMIN_COMPOSE_MESSAGE', '撰写消息');
tz_def('ADMIN_EDIT_PLUS_RESOURCES', '编辑 Plus 与资源加成');
tz_def('ADMIN_EDIT_SITTERS', '编辑账号代管人');
tz_def('ADMIN_EDIT_PASSWORD', '修改密码');
tz_def('ADMIN_EDIT_PROTECTION', '编辑保护状态');
tz_def('ADMIN_EDIT_OFF_DEF', '编辑攻防积分');
tz_def('ADMIN_EDIT_WEEKLY_OFF_DEF', '编辑每周攻防积分');
tz_def('ADMIN_USER_LOGINS', '玩家登录记录');
tz_def('ADMIN_USER_ILLEGALS_LOG', '玩家违规记录');
tz_def('ADMIN_EDIT_HERO', '编辑英雄');
tz_def('ADMIN_T4_HERO_CONTROLS', 'T4 英雄管理');
tz_def('ADMIN_EDIT_ADDITIONAL_INFO', '编辑附加信息');
tz_def('ADMIN_EDIT_VILLAGE', '编辑村庄');
tz_def('ADMIN_NO_VILLAGE', '未找到村庄');
tz_def('ADMIN_EDIT_RESOURCES', '编辑资源');
tz_def('ADMIN_EDIT_TROOPS', '编辑部队');
tz_def('ADMIN_UPGRADE_TROOPS', '升级部队');
tz_def('ADMIN_ALLIANCE', '联盟');
tz_def('ADMIN_EDIT_ALLIANCE', '编辑联盟');
tz_def('ADMIN_DELETE_ALLIANCE', '解散联盟');
tz_def('ADMIN_BUILD_LOG', '建设日志');
tz_def('ADMIN_RESEARCH_LOG', '研究日志');
tz_def('ADMIN_LOGOUT', '退出登录');
tz_def('ADMIN_SERVER_HOMEPAGE', '服务器首页');
tz_def('ADMIN_CONTROL_PANEL_HOME', '管理面板首页');
tz_def('ADMIN_RETURN_TO_THE_SERVER', '返回游戏');
tz_def('ADMIN_MAP_TILE', '地图地块');
tz_def('ADMIN_SEARCH', '搜索');
tz_def('ADMIN_MESSAGES', '消息');
tz_def('ADMIN_CREATE_MASS_MESSAGE', '撰写群发消息');
tz_def('ADMIN_CREATE_SYSTEM_MESSAGE', '撰写系统消息');
tz_def('ADMIN_BAN', '封禁管理');
tz_def('ADMIN_GOLD', '金币');
tz_def('ADMIN_PLUS_RES_BONUS', 'Plus 与资源加成');
tz_def('ADMIN_USERS', '用户');
tz_def('ADMIN_LIST_USERS', '玩家列表');
tz_def('ADMIN_ADMIN', '管理');
tz_def('ADMIN_IN_GAME_MESSAGES', '站内信');
tz_def('ADMIN_MSG_REP', '消息与报告');
tz_def('CONF_SERV_NATARS_WW_START_DELAY', '纳塔开始建造奇观');
tz_def('CONF_SERV_NATARS_WW_START_DELAY_TOOLTIP', '图纸出现后，纳塔等待多少天才开始建造奇观。实际时间按服速折算，设为 0 可关闭。');
tz_def('ADM_SERVER_GRAPHIC_PACK', '服务器图像包');
tz_def('ADM_SERVER_GRAPHIC_PACK_TIP', '所有玩家默认使用的图像包，从 gpack/ 目录读取。');
tz_def('ADM_PLAYER_GRAPHIC_PACKS', '玩家自选图像包');
tz_def('ADM_PLAYER_GRAPHIC_PACKS_TIP', '开启后玩家可在「个人资料 → 图像」中指定图像包；关闭时统一使用服务器图像包。');
tz_def('ADM_HERO_BASE_REGENERATION', '英雄基础恢复量');
tz_def('ADM_HIT_POINTS_THE_HERO_RECOVERS_PER_DAY_INDEPEN', '英雄每日额外恢复的生命值，独立于恢复属性和装备。设为 0 可关闭。');
tz_def('ADM_HP_DAY', '生命值/天');
tz_def('ADM_HERO_EXCHANGE_RATES', '英雄拍卖行兑换汇率');
tz_def('ADM_RATES_OF_THE_EXCHANGE_OFFICE_IN_THE_AUCTION', '拍卖行兑换处的双向汇率。买卖差价决定往返兑换的损耗。');
tz_def('ADM_1_GOLD', '1 金币 →');
tz_def('ADM_SILVER_2', '银币　／　');
tz_def('ADM_SILVER_1_GOLD', '银币 → 1 金币');
tz_def('ADM_HERO_RESOURCE_PRODUCTION', '英雄资源产量');
tz_def('ADM_HOURLY_RESOURCES_PRODUCED_BY_EACH_POINT_THE', '英雄每投入一点资源属性，其所在村庄每小时增加的产量。玩家可以选择四种资源均分或集中生产一种。');
tz_def('ADM_OF_EACH', '每种资源　／　');
tz_def('ADM_OF_ONE_TYPE', '单一资源');
tz_def('CONF_SERV_USRNM_MIN', '用户名最短长度');
tz_def('CONF_SERV_REGRULES_TOOLTIP', '这些规则仅在注册时检查，修改后不影响现有账号。');
tz_def('CONF_SERV_USRNM_MAX', '用户名最长长度');
tz_def('CONF_SERV_PW_MIN', '密码最短长度');
tz_def('CONF_SERV_USRNM_SPECIAL', '允许用户名含点、连字符和下划线');
tz_def('CONF_SERV_USRNM_SPECIAL_TOOLTIP', '开启后允许点、连字符、下划线及词间单个空格；关闭后仅允许英文字母和数字。');
tz_def('ADM_PROTECTED_PLAYERS', '受保护的玩家');
tz_def('ADM_PROTECTED_PLAYERS_TIP', '用英文逗号分隔玩家名。这些玩家免受攻击和掠夺，但可以收到增援；留空可关闭。');
tz_def('ADM_CRON_AUTOMATION', '定时任务与自动结算');
tz_def('ADM_EDIT_CRON_AUTOMATION', '编辑定时任务与自动结算');
tz_def('ADM_AUTOMATION_SOURCE', '结算触发方式');
tz_def('ADM_WHERE_THE_GAME_TICK_BATTLES_MOVEMENTS_TRAINI', '战斗、行军、训练和建造由此触发结算。独立定时任务运行时，玩家访问页面无需再触发结算。');
tz_def('ADM_LAST_CRON_TICK', '最近一次定时结算');
tz_def('ADM_WRITTEN_BY_CRON_PHP_ON_EVERY_TICK_INTO_GAMEE', 'cron.php 每次结算时更新 GameEngine/Prevention/cron_active.txt；距上次更新不足 90 秒表示定时任务活跃。');
tz_def('ADM_INVOCATION_LENGTH', '每次运行时长');
tz_def('ADM_CRON_LOOP_SECONDS_HOW_LONG_ONE_CRON_PHP_INVO', 'CRON_LOOP_SECONDS 控制每次调用的持续时间。即使主机每 5 分钟才能启动一次，也可在一次运行中每分钟结算。设为 0 表示每次只结算一轮。');
tz_def('ADM_TICK_INTERVAL', '结算间隔');
tz_def('ADM_CRON_TICK_SECONDS_HOW_OFTEN_AUTOMATION_RUNS', 'CRON_TICK_SECONDS 控制一次运行中两轮结算的间隔，通常为 60 秒。');
tz_def('ADM_HTTP_TRIGGER_KEY', 'HTTP 触发密钥');
tz_def('ADM_CRON_KEY_ONLY_NEEDED_TO_CALL_CRON_PHP_OVER_H', 'CRON_KEY 仅供通过 HTTP 调用 cron.php 的外部服务使用。本机定时任务无需密钥。密钥在安装时自动生成。');
tz_def('ADM_NOT_SET', '未设置');
tz_def('ADM_SHOW', '显示');
tz_def('ADM_HTTP_TRIGGER_URL', 'HTTP 触发地址');
tz_def('ADM_OPTIONAL_USE_THIS_WITH_AN_EXTERNAL_CRON_SERV', '无法在主机上运行定时任务时，可由外部服务访问此地址。每次 HTTP 调用触发一轮结算。');
tz_def('ADM_HIDDEN_USE_SHOW_ABOVE', '已隐藏，可点击上方「显示」');
tz_def('ADM_DATABASE_CLEANUP', '数据库清理');
tz_def('ADM_AUTOMATION_TRIMS_TABLES_THAT_WOULD_OTHERWISE', '自动清理持续增长的数据表。已归档报告始终保留；设为 0 可关闭对应清理规则。');
tz_def('ADM_LAST_CLEANUP_RUN', '最近一次清理');
tz_def('ADM_CLEANUP_RUNS_ONCE_PER_HOUR_FROM_AUTOMATION_A', '自动结算每小时分批清理一次。旧服务器可能需要多轮才能清理完积压数据。');
tz_def('ADM_CRON_JOB_COMMAND', '定时任务命令');
tz_def('ADM_ADD_THIS_IN_CPANEL_CRON_JOBS_THE_PATH_IS_DET', '在 cPanel 的「定时任务」中添加此命令。路径根据当前安装位置生成。');
tz_def('ADM_NEW_MECHANICS_AND_FUNCTIONS', '新机制与功能');
tz_def('ADM_EDIT_NEW_MECHANICS_AND_FUNCTIONS', '编辑新机制与功能');
tz_def('ADM_DISPLAY_OASIS_IN_PROFILE', '在个人资料中显示绿洲');
tz_def('ADM_ENABLE_DISABLE_THE_DISPLAY_OF_OASES_OF_EACH', '在个人资料中列出每座村庄占领的绿洲。');
tz_def('ADM_ALLIANCE_INVITATION_MESSAGE', '联盟邀请通知');
tz_def('ADM_ENABLE_DISABLE_SENDING_AN_IN_GAME_MESSAGE_TO', '被邀请加入联盟时，向玩家发送站内信。');
tz_def('ADM_NEW_ALLIANCE_EMBASSY_MECHANICS', '联盟与大使馆新机制');
tz_def('ADM_NEW_FORUM_POST_MESSAGE', '论坛新回复通知');
tz_def('ADM_ENABLE_DISABLE_FORUM_SUBSCRIPTION_MESSAGES', '是否发送已订阅主题的新回复通知。');
tz_def('ADM_TRIBES_IMAGES_IN_PROFILE', '在个人资料中显示部族图像');
tz_def('ADM_ENABLE_DISABLE_DISPLAYING_IMAGES_OF_TRIBES', '是否显示部族图像。');
tz_def('ADM_NEW_TRIBE_HUNS', '开放匈人');
tz_def('ADM_ENABLE_DISABLE_THE_HUNS_TRIBE', '允许玩家选择匈人。');
tz_def('ADM_NEW_TRIBE_EGYPTIANS', '开放埃及人');
tz_def('ADM_ENABLE_DISABLE_THE_EGYPTIANS_TRIBE', '允许玩家选择埃及人。');
tz_def('ADM_NEW_TRIBE_SPARTANS', '开放斯巴达人');
tz_def('ADM_ENABLE_DISABLE_THE_SPARTANS_TRIBE', '允许玩家选择斯巴达人。');
tz_def('ADM_NEW_TRIBE_VIKINGS', '开放维京人');
tz_def('ADM_ENABLE_DISABLE_THE_VIKINGS_TRIBE', '允许玩家选择维京人。');
tz_def('ADM_MHS_IMAGES_IN_PROFILE', '在资料中显示监察员图像');
tz_def('ADM_ENABLE_DISABLE_DISPLAYING_IMAGES_OF_MULTIHUN', '是否显示游戏监察员的专属图像。');
tz_def('ADM_DISPLAY_ARTIFACT_IN_PROFILE', '在资料中显示神器');
tz_def('ADM_ENABLE_DISABLE_THE_DISPLAY_OF_THE_ARTIFACT', '是否在玩家资料中显示神器。');
tz_def('ADM_DISPLAY_WOW_IN_PROFILE', '在资料中显示世界奇观');
tz_def('ADM_ENABLE_DISABLE_THE_DISPLAY_OF_THE_WONDER', '是否在玩家资料中显示世界奇观。');
tz_def('ADM_VACATION_MODE', '休假模式');
tz_def('ADM_ENABLE_DISABLE_VACATION_MODE', '是否允许玩家启用休假模式。');
tz_def('ADM_CATAPULT_TARGETS', '投石车目标');
tz_def('ADM_ENABLE_DISABLE_THE_DISPLAY_OF_CATAPULT_TARGE', '是否显示投石车的攻击目标。');
tz_def('ADM_MANUAL_ON_NATURE_AND_NATARS', '自然与纳塔部队手册');
tz_def('ADM_ENABLE_DISABLE_MANUAL_INFO', '是否在手册中显示自然与纳塔部队资料。');
tz_def('ADM_DIRECT_LINKS_PLACEMENT', '快捷链接位置');
tz_def('ADM_LEFT_MENU_VS_RIGHT_MENU', '选择在左侧或右侧菜单显示快捷链接。');
tz_def('ADM_MEDAL_VETERAN_PLAYER', '三年老玩家勋章');
tz_def('ADM_3_YEARS', '3 年');
tz_def('ADM_MEDAL_VETERAN_PLAYER_5A', '五年老玩家勋章');
tz_def('ADM_5_YEARS', '5 年');
tz_def('ADM_MEDAL_VETERAN_PLAYER_10A', '十年老玩家勋章');
tz_def('ADM_10_YEARS', '10 年');
tz_def('ADM_SPECIAL_MEDALS', '特殊勋章');
tz_def('ADM_SERVER_MILESTONES', '服务器里程碑');
tz_def('ADM_SERVER_MEDAL_RESET_TIMER', '勋章重置倒计时');
tz_def('ADM_T4_HERO_ITEMS_ADVENTURES_AUCTION', 'T4 英雄系统（装备、冒险、拍卖）');
tz_def('ADM_REGISTRATION_BONUS_GOLD', '注册赠送金币');
tz_def('ADM_GIVE_EVERY_NEWLY_REGISTERED_PLAYER_A_ONE_TIM', '创建账号时向每个新玩家一次性发放金币。');
tz_def('ADM_REGISTRATION_BONUS_GOLD_AMOUNT', '注册赠送金币数量');
tz_def('ADM_HOW_MUCH_GOLD_EACH_NEW_PLAYER_RECEIVES_WHEN', '开启注册奖励后，每个新玩家可获得的金币数。');
tz_def('ADM_WW_IMAGE', '各部族专属奇观图像');
tz_def('ADM_WW_IMAGE_TIP', '在村庄地图和建筑页显示所属部族的奇观图像。未提供专属图像的部族沿用原图。');
tz_def('ADM_ALLIANCE_BONUSES', '联盟加成');
tz_def('ADM_ALLIANCE_BONUSES_TIP', '联盟成员可捐献资源，解锁征兵、哲学、冶金和商业加成。');
tz_def('ADM_PLUS_STATISTICS', 'Plus 图表统计');
tz_def('ADM_PLUS_STATISTICS_TIP', '定期记录玩家排名、人口、村庄和军力。拥有 Plus 会员的玩家可以查看发展曲线。');
tz_def('ADM_CURRENT_STATUS', '当前状态');
tz_def('ADM_WHEN_THE_CRON_JOB_IS_NOT_RUNNING_THE_GAME_ST', '没有独立定时任务时，玩家访问页面仍会触发游戏结算。');
tz_def('ADM_ADD_THIS_IN_CPANEL_CRON_JOBS_WRITING_TO_CRON', '将此命令添加到 cPanel 的「定时任务」。输出写入 cron.log 后可检查启动失败的原因。');
tz_def('ADM_SETTINGS', '设置');
tz_def('ADM_INVOCATION_LENGTH_SECONDS', '每次运行时长（秒）');
tz_def('ADM_HOW_LONG_ONE_CRON_PHP_INVOCATION_KEEPS_WORKI', '部分主机每 5 分钟才能启动一次任务，而游戏通常每分钟结算一次。使用 */5 时填 300；只有能每分钟启动一次时才建议填 0。');
tz_def('ADM_0_A_SINGLE_TICK_PER_INVOCATION_MAXIMUM_3300', '0 表示每次只结算一轮；最大值为 3300 秒（55 分钟）。');
tz_def('ADM_TICK_INTERVAL_SECONDS', '结算间隔（秒）');
tz_def('ADM_HOW_OFTEN_AUTOMATION_RUNS_INSIDE_ONE_INVOCAT', '一次运行中两轮结算之间的等待时间。结算保护机制通常按 60 秒工作，间隔太短主要会增加负载。');
tz_def('ADM_RECOMMENDED_60_ALLOWED_RANGE_15_900', '建议 60 秒，可填 15～900 秒。');
tz_def('ADM_ONLY_NEEDED_WHEN_CALLING_CRON_PHP_OVER_HTTP', '仅通过 HTTP 调用 cron.php 时需要此密钥。本机任务无需密钥。重新生成后，已配置的外部触发地址也要更新。');
tz_def('ADM_GENERATE_A_NEW_KEY_ON_SAVE', '保存时重新生成密钥');
tz_def('ADM_RUNS_FROM_AUTOMATION_ONCE_PER_HOUR_ROWS_ARE', '自动结算每小时执行一次分批清理。旧服积压数据可能需要多轮处理。');
tz_def('ADM_BATTLE_REPORTS_DAYS', '战报保留天数');
tz_def('ADM_UNARCHIVED_REPORTS_OLDER_THAN_THIS_ARE_DELET', '超过期限的未归档战报将被删除，已归档战报保留。设为 0 可关闭清理。');
tz_def('ADM_0_KEEP_FOREVER', '0 表示永久保留。');
tz_def('ADM_CHAT_MESSAGES_DAYS', '聊天记录保留天数');
tz_def('ADM_THE_CHAT_WINDOW_ONLY_EVER_SHOWS_THE_LAST_13', '每个联盟的聊天窗口仅显示最近 13 条消息，更早的记录不会在游戏中显示。');
tz_def('ADM_DELETED_MESSAGES_DAYS', '已删除消息的保留天数');
tz_def('ADM_ONLY_MESSAGES_DELETED_BY_BOTH_THE_SENDER_AND', '仅清理收发双方都已删除、在游戏里已无人可见的消息，默认关闭。');
tz_def('ADM_0_DISABLED_DEFAULT', '0 表示关闭（默认）。');
tz_def('ADM_SAVE', '保存');
tz_def('ADM_YES', '是');
tz_def('ADM_NO', '否');
tz_def('ADM_ENABLE', '启用');
tz_def('ADM_DISABLE', '禁用');
tz_def('ADM_12_HOURS', '12 小时');
tz_def('ADM_1_DAY', '1 天');
tz_def('ADM_2_DAYS', '2 天');
tz_def('ADM_3_DAYS', '3 天');
tz_def('ADM_4_DAYS', '4 天');
tz_def('ADM_5_DAYS', '5 天');
tz_def('ADM_6_DAYS', '6 天');
tz_def('ADM_7_DAYS', '7 天');
tz_def('ADM_ENGLISH', '英语');
tz_def('ADM_FRENCH', '法语');
tz_def('ADM_ITALIAN', '意大利语');
tz_def('ADM_ROMANIAN', '罗马尼亚语');
tz_def('ADM_CHINESE', '简体中文');
tz_def('ADM_SLOW', '慢速');
tz_def('ADM_FAST', '快速');
tz_def('ADM_2_HOURS', '2 小时');
tz_def('ADM_3_HOURS', '3 小时');
tz_def('ADM_5_HOURS', '5 小时');
tz_def('ADM_8_HOURS', '8 小时');
tz_def('ADM_10_HOURS', '10 小时');
tz_def('ADM_24_HOURS_1_DAY', '24 小时（1 天）');
tz_def('ADM_48_HOURS_2_DAYS', '48 小时（2 天）');
tz_def('ADM_72_HOURS_3_DAYS', '72 小时（3 天）');
tz_def('ADM_120_HOURS_5_DAYS', '120 小时（5 天）');
tz_def('ADM_TRUE', '开启');
tz_def('ADM_FALSE', '关闭');
tz_def('ADM_TRAVIAN_OFFICIAL', 'Travian 官方版');
tz_def('ADM_TRAVIANZ_EXTENDED', 'TravianZ 扩展版');
tz_def('ADM_10_DEFAULT', '10（默认）');
tz_def('ADM_16_HOURS', '16 小时');
tz_def('ADM_20_HOURS', '20 小时');
tz_def('ADM_NONE', '无');
tz_def('ADM_NONE_2', '无');
tz_def('ADM_NORMAL', '常规');
tz_def('ADM_CHRISTMAS', '圣诞节');
tz_def('ADM_NEW_YEAR', '新年');
tz_def('ADM_EASTER', '复活节');
tz_def('ADM_HIT_POINTS_THE_HERO_RECOVERS_PER_DAY_ON_TOP', '每天在恢复属性和装备之外额外恢复的生命值。若无基础恢复，未分配恢复点的英雄将无法自行疗伤。实际恢复量随服速调整，0 表示关闭。');
tz_def('ADM_EXCHANGE_OFFICE_IN_THE_AUCTION_HOUSE_KEEP_TH', '拍卖行兑换处的双向汇率。第二个值应高于第一个值，防止反复兑换产生额外金币。');
tz_def('ADM_HOURLY_RESOURCES_PER_POINT_INVESTED_IN_THE_H', '英雄每投入一点资源属性所增加的时产。第一个值用于四种资源均分，第二个值用于单种资源集中生产。两者均随服速调整。');
tz_def('ADM_FOR_THIS_SETTING_YOU_CAN_FIND_MORE_INFORMATI', '此设置的详细说明见下方链接。');
tz_def('ADM_ENABLE_DISABLE_IF_A_PLAYER_LEAVES_AT_LEAST_O', '玩家回复论坛主题后会订阅该主题，有新回复时收到站内信。');
tz_def('ADM_ENABLE_DISABLE_DISPLAYING_IMAGES_OF_TRIBES_W', '在玩家资料中显示所属部族的图像和说明。');
tz_def('ADM_ENABLE_DISABLE_DISPLAYING_IMAGES_OF_MULTIHUN_2', '在监察员资料中显示专属图像和说明。');
tz_def('ADM_ENABLE_DISABLE_THE_DISPLAY_OF_THE_ARTIFACT_I', '在玩家资料中对应村庄旁显示其持有的神器。');
tz_def('ADM_ENABLE_DISABLE_THE_DISPLAY_OF_THE_WONDER_IN', '在玩家资料中对应村庄旁显示其世界奇观。');
tz_def('ADM_ENABLE_DISABLE_VACATION_MODE_WILL_BE_DISPLAY', '在个人资料菜单中显示或隐藏休假选项。');
tz_def('ADM_ENABLE_DISABLE_THE_DISPLAY_OF_THE_TARGETS_OF', '在集结点显示己方投石车出发时选定的目标。');
tz_def('ADM_ENABLE_DISABLE_DISPLAYING_INFORMATION_IN_THE', '在手册中显示自然与纳塔部队资料。');
tz_def('ADM_IF_ENABLED_THEN_THE_DIRECT_LINKS_WILL_BE_PLA', '开启后，快捷链接显示在左侧菜单；关闭时采用原版的右侧菜单。');
tz_def('ADM_ENABLE_DISABLE_MEDAL_ACHIEVED_FOR_PLAYING_3', '向游戏满 3 年的玩家颁发勋章。');
tz_def('ADM_ENABLE_DISABLE_MEDAL_ACHIEVED_FOR_PLAYING_5', '向游戏满 5 年的玩家颁发勋章。');
tz_def('ADM_ENABLE_DISABLE_MEDAL_ACHIEVED_FOR_PLAYING_10', '向游戏满 10 年的玩家颁发勋章。');
tz_def('ADM_ENABLE_DISABLE_SPECIAL_MEDALS_ARTIFACT_HERO', '启用神器、英雄、世界奇观、城墙和大型仓库等特殊勋章。');
tz_def('ADM_ENABLE_DISABLE_THE_SERVER_MILESTONES_WIDGET', '在「统计 → 总览」顶部展示全服首个达成里程碑的玩家，包括建立分村、达到千人、夺取神器、奇观或图纸、创建联盟及征服其他玩家村庄。');
tz_def('ADM_NOT_PRESENT_IN_CONFIG_PHP_YET_SAVING_THIS_FO', 'config.php 中尚无此项。保存表单后会写入，写入前默认为关闭。');
tz_def('ADM_ENABLE_DISABLE_THE_SERVER_MEDAL_RESET_TIMER', '在玩家及联盟前十排行榜中显示勋章重置倒计时。');
tz_def('ADM_ENABLE_DISABLE_THE_T4_HERO_ITEMS_ADVENTURES', '启用 T4 英雄装备、冒险和拍卖系统。');
tz_def('ADM_PLUS_STATISTICS_INTERVAL', '统计快照间隔（小时）');
tz_def('ADM_PLUS_STATISTICS_INTERVAL_TIP', '两次统计快照之间的时间。高速服可设为数小时，以便看清发展曲线。');
tz_def('ADM_PLUS_STATISTICS_KEEP', '统计历史保留天数');
tz_def('ADM_PLUS_STATISTICS_KEEP_TIP', '0 表示保留自开始记录以来的全部历史。');
tz_def('ADM_ENABLE_DISABLE_TRIBE_HUNS', '是否开放匈人。');
tz_def('ADM_ENABLE_DISABLE_TRIBE_EGYPTIANS', '是否开放埃及人。');
tz_def('ADM_ENABLE_DISABLE_TRIBE_SPARTANS', '是否开放斯巴达人。');
tz_def('ADM_ENABLE_DISABLE_TRIBE_VIKINGS', '是否开放维京人。');
tz_def('ADM_ENABLE_DISABLE_A_ONE_TIME_GOLD_BONUS_GRANTED', '创建新账号时一次性赠送金币。编号不大于 3 的系统账号除外。赠送数量在下方设置。');
tz_def('ADM_HOW_MUCH_GOLD_EACH_NEW_PLAYER_RECEIVES_WHEN_2', '开启注册奖励后发放给每个新玩家的金币数，默认 200。');
tz_def('ADM_HELLO', '你好');
tz_def('ADM_TOTAL_PLAYERS', '玩家总数');
tz_def('ADM_ONLINE_NOW', '当前在线');
tz_def('ADM_LAST_5_MIN', '最近 5 分钟');
tz_def('ADM_VILLAGES', '村庄数');
tz_def('ADM_GOLD_IN_GAME', '全服金币');
tz_def('ADM_ACTIVE_BANS', '生效中的封禁');
tz_def('ADM_MANAGE', '管理');
tz_def('ADM_LAST_REGISTRATION', '最近注册');
tz_def('ADM_SERVER_CLOCK', '服务器时间');
tz_def('ADM_SERVER_TIMELINE', '开服进度');
tz_def('ADM_START_DATE', '开服日期');
tz_def('ADM_NATARS_C', '纳塔出现');
tz_def('ADM_ARTEFACTS_C', '神器出现');
tz_def('ADM_WW_PLANS_C', '奇观图纸出现');
tz_def('ADM_SERVER_AGE', '已开服');
tz_def('ADM_NEXT_EVENT', '下一事件');
tz_def('ADM_LAST_5_ACTIONS', '最近 5 次管理操作');
tz_def('ADM_VIEW_FULL_LOG', '查看完整日志 →');
tz_def('ADM_QUICK_ACTIONS', '快捷操作');
tz_def('ADM_QA_SEARCH', '搜索玩家');
tz_def('ADM_QA_BAN', '封禁管理');
tz_def('ADM_QA_MAP', '世界地图');
tz_def('ADM_QA_NATARS', '纳塔管理');
tz_def('ADM_QA_ADD_USER', '创建玩家');
tz_def('ADM_QA_SERVER_INFO', '服务器信息');
tz_def('ADM_ADMIN_CONTROL', '管理面板');
tz_def('ADM_SERVER_ADMINISTRATION', '服务器管理');
tz_def('ADM_SECURE_ACCESS_TO_TRAVIANZ_PANEL', '登录 TravianZ 管理面板');
tz_def('ADM_USERNAME', '用户名');
tz_def('ADM_ENTER_ADMIN_USERNAME', '输入管理员用户名');
tz_def('ADM_PASSWORD', '密码');
tz_def('ADM_ACCESS_PANEL', '登录管理面板');
tz_def('ADM_ROMANS', '罗马');
tz_def('ADM_TEUTONS', '条顿');
tz_def('ADM_GAULS', '高卢');
tz_def('ADM_OVERALL_POINTS', '总积分');
tz_def('ADM_ACESTEA_SUNT_PUNCTELE_2', '此处显示的是');
tz_def('ADM_TOTALE', '累计');
tz_def('ADM_DIN_STATISTICI_NU_CELE_S_PT_M_NALE_SE_ADUN_D', '攻防积分，统计历次攻击，不限于本周。');
tz_def('ADM_ATTACK_POINTS', '攻击积分');
tz_def('ADM_DEFENCE_POINTS', '防御积分');
tz_def('ADM_BACK', '返回');
tz_def('ADM_SAVE_POINTS', '保存积分');
tz_def('ADM_UI_ACTIVE', '已启用');
tz_def('ADM_UI_INACTIVE', '已关闭');
tz_def('ADM_UI_CRON', '定时任务');
tz_def('ADM_UI_FALLBACK', '玩家访问页面时结算（备用）');
tz_def('ADM_UI_NEVER', '从未运行');
tz_def('ADM_UI_NOT_RUN', '尚未运行');
tz_def('ADM_UI_ONCE', '单次结算');
tz_def('ADM_UI_NO_LIMIT', '信箱容量不限');
tz_def('ADM_UI_HOURS', ' 小时');
tz_def('ADM_UI_DAYS', ' 天');
tz_def('ADM_UI_AGO', ' 秒前');
tz_def('ADM_UI_TICKS', ' 轮结算/次');
tz_def('ADM_UI_HIDE', '隐藏');
tz_def('ADM_UI_GEN', '保存时将生成密钥。');
tz_def('ADM_UI_PANEL', '管理面板');
tz_def('ADM_UI_LOGGED', '当前账号');
tz_def('ADM_UI_GUEST', '未登录');
tz_def('ADM_UI_ROLE_ADMIN', '管理员');
tz_def('ADM_UI_ROLE_MH', '游戏监察员');
tz_def('ADM_UI_ROLE_USER', '玩家');
tz_def('ADM_UI_WELCOME', '欢迎进入%s面板');
tz_def('ADM_UI_SERVER_TIME', '服务器时间');
tz_def('ADM_UI_ACTIVE24', '位玩家在 24 小时内活跃');
tz_def('ADM_UI_PER_PLAYER', '人均村庄数');
tz_def('ADM_UI_PLUS_ACTIVE', '人已开通 Plus');
tz_def('ADM_UI_UPTIME', '运行时间');
tz_def('ADM_UI_NOT_LAUNCHED', '尚未出现');
tz_def('ADM_UI_LAUNCHED', '已出现（%d）');
tz_def('ADM_UI_LOGIN_FAILED', '登录失败');
tz_def('ADM_UI_REPORTS', '战报');
tz_def('ADM_UI_CHAT', '聊天');
tz_def('ADM_UI_DELETED', '已删除消息');
tz_def('ADM_UI_MESSAGES', '消息');



//////////////////////////////////////////////////////////////////////////////////////////////////////
//                                             TRAVIANZ                                             //
//            Only for advanced users, do not edit if you dont know what are you doing!             //
//                                Made by: Dzoki & Dixie (TravianZ)                                 //
//                              - TravianZ = Travian Clone Project -                                //
//                                 DO NOT REMOVE COPYRIGHT NOTICE!                                  //
//                                Adding tasks, constructions and artefact  by: Armando             //
//                                Modified , added , fixed , implementd  by: Shadow and ronix       //
//////////////////////////////////////////////////////////////////////////////////////////////////////
									//                         //
									//         Chinese         //
									//   Author: muchen.fan    //
									//                         //
									/////////////////////////////

//MAIN MENU
tz_def('TRIBE1', '罗马');
tz_def('TRIBE2', '条顿');
tz_def('TRIBE3', '高卢');
tz_def('TRIBE4', '自然');
tz_def('TRIBE5', '纳塔');
tz_def('TRIBE6', '匈人');

tz_def('HOME', '主页');
tz_def('INSTRUCT', '说明');
tz_def('ADMIN_PANEL', '管理员面板');
tz_def('MH_PANEL', 'Multihunter 面板');
tz_def('MASS_MESSAGE', '群发消息');
tz_def('LOGOUT', '登出');
tz_def('PROFILE', '档案');
tz_def('SUPPORT', '支持');
tz_def('UPDATE_T_10', '更新前十');
tz_def('SYSTEM_MESSAGE', '系统信息');
tz_def('TRAVIAN_PLUS', 'Travian <b><span class="plus_g">P</span><span class="plus_o">l</span><span class="plus_g">u</span><span class="plus_o">s</span></span></span></b>');
tz_def('CONTACT', '联系我们');
tz_def('GAME_RULES', '游戏规则');

//MENU
tz_def('REG', '注册');
tz_def('FORUM', '论坛');
tz_def('CHAT', '聊天');
tz_def('IMPRINT', '信息');
tz_def('MORE_LINKS', '更多链接');
tz_def('TOUR', '观光');


//ERRORS
tz_def('USRNM_EMPTY', '(用户名为空)');
tz_def('USRNM_TAKEN', '(用户名已被占用)');
tz_def('USRNM_SHORT', '(用户名最少 '.USRNM_MIN_LENGTH.' 个字符)');
tz_def('USRNM_CHAR', '(含有不可用字符)');
tz_def('PW_EMPTY', '(密码为空)');
tz_def('PW_SHORT', '(用户名最少 '.PW_MIN_LENGTH.' 个字符)');
tz_def('PW_INSECURE', '(密码不安全，请采用更复杂的密码)');
tz_def('EMAIL_EMPTY', '(邮箱地址为空)');
tz_def('EMAIL_INVALID', '(不可用的邮箱地址)');
tz_def('EMAIL_TAKEN', '(邮箱地址已被使用)');
tz_def('TRIBE_EMPTY', '<li>请选择一个种族。</li>');
tz_def('AGREE_ERROR', '<li>若要注册，请先同意游戏规则和T&C。</li>');
tz_def('LOGIN_USR_EMPTY', '请输入用户名。');
tz_def('LOGIN_PASS_EMPTY', '请输入密码。');
tz_def('EMAIL_ERROR', '邮箱地址未知。');
tz_def('PASS_MISMATCH', '密码不匹配。');
tz_def('ALLI_OWNER', '在删除前，请先指派新盟主。');
tz_def('SIT_ERROR', '代管人已经设置或不存在。');
tz_def('USR_NT_FOUND', '用户名不存在。');
tz_def('LOGIN_PW_ERROR', '密码错误。');
tz_def('WEL_TOPIC', '实用讯息');
tz_def('ATAG_EMPTY', '标签为空');
tz_def('ANAME_EMPTY', '名称为空');
tz_def('ATAG_EXIST', '标签已占用');
tz_def('ANAME_EXIST', '名称已占用');
tz_def('ALREADY_ALLY_MEMBER', '你已经在联盟中');
tz_def('ALLY_TOO_LOW', '你必须拥有3级或更高等级的大使馆');
tz_def('USER_NOT_IN_YOUR_ALLY', '该用户不在你的联盟中。');
tz_def('CANT_EDIT_YOUR_PERMISSIONS', '你不能更改自己的权限');
tz_def('CANT_EDIT_LEADER_PERMISSIONS', '盟主的权限不能更改。');
tz_def('NO_PERMISSION', '你的权限不够。');
tz_def('NAME_OR_DIPL_EMPTY', '名称或外交关系为空');
tz_def('ALLY_DOESNT_EXISTS', '联盟不存在');
tz_def('CANNOT_INVITE_SAME_ALLY', '你不能邀请你自己的联盟');
tz_def('WRONG_DIPLOMACY', '选择错误');
tz_def('INVITE_ALREADY_SENT', '协定邀请已发出、或对方已发出邀请、或你已经与对方存在协定关系。');
tz_def('INVITE_SENT', '邀请已发出');
tz_def('DECLARED_WAR_ON', '宣告战争，向');
tz_def('OFFERED_NON_AGGRESION_PACT_TO', '发出互不侵略协定邀请，向');
tz_def('OFFERED_CONFED_TO', '发出联合邀请，向');
tz_def('ALLY_TOO_MUCH_PACTS', '你不能发出更多此类协定的邀请、或联盟已经到达签订此种协定数量的上限。');
tz_def('ALLY_PERMISSIONS_UPDATED', '权限已更新');
tz_def('ALLY_FORUM_LINK_UPDATED', '论坛链接已更新');
tz_def('NO_FORUMS_YET', '目前还没有论坛');
tz_def('ALLY_USER_KICKED', ' 已经被踢出联盟');
tz_def('NOT_OPENED_YET', '服务器尚未启动');
tz_def('REGISTER_CLOSED', '注册已关闭，你不能在此服务器上注册。');
tz_def('NAME_EMPTY', '请输入名称');
tz_def('NAME_NO_EXIST', '该名称不存在 ');
tz_def('ID_NO_EXIST', '该ID不存在 ');
tz_def('SAME_NAME', '你不能邀请你自己');
tz_def('ALREADY_INVITED', ' 已被邀请');
tz_def('ALREADY_IN_ALLY', ' 已经在联盟中');
tz_def('ALREADY_IN_AN_ALLY', ' 已经在其他联盟中');
tz_def('NAME_OR_TAG_CHANGED', '名称或标签已被更改');
tz_def('VAC_MODE_WRONG_DAYS', '你输入了错误的天数');

//COPYRIGHT
tz_def('TRAVIAN_COPYRIGHT', 'TravianZ 100% 开源 Travian 克隆。');

//BUILD.TPL
tz_def('CUR_PROD', '当前产量');
tz_def('NEXT_PROD', '产量，等级 ');
tz_def('CONSTRUCT_BUILD', '建造建筑');

//DORF1
tz_def('LUMBER', '木材');
tz_def('CLAY', '黏土');
tz_def('IRON', '铁矿');
tz_def('CROP', '粮食');
tz_def('LEVEL', '等级');
tz_def('CROP_COM', CROP.'消耗');
tz_def('PER_HR', '每小时');
tz_def('PRODUCTION', '产量');
tz_def('CAPITAL1', '首都');
tz_def('VILLAGES', '村庄');
tz_def('ANNOUNCEMENT', '公告');
tz_def('GO2MY_VILLAGE', '返回我的村庄');
tz_def('VILLAGE_CENTER', '村庄中心');
tz_def('FINISH_GOLD', '将使用 2 金币瞬间完成本村的所有建筑和研究队列');
tz_def('WAITING_LOOP', '(队列中)');
tz_def('CROP_NEGATIVE', '你的粮食产量为负，因此不可能抵达需求的粮食数目。');
tz_def('HR', 'h.');
tz_def('HRS', '(小时)');
tz_def('DONE_AT', '完成于');
tz_def('CANCEL', '取消');
tz_def('LOYALTY', '忠诚度');
tz_def('CALCULATED_IN', '响应延迟');
tz_def('HI', '嗨');
tz_def('P_IN', '在');
tz_def('MS', 'ms');
tz_def('SERVER_TIME', '服务器时间:');
tz_def('REMAINING_GOLD', '剩余黄金');

// HEADER && MENU && Messages && Reports
tz_def('REPORTS', "战报");
tz_def('MESSAGES', '消息');
tz_def('PLUS_MENU', 'Plus 菜单');
tz_def('LINKS', '链接');
tz_def('CANCEL_PROCESS', '取消进程');
tz_def('ACCOUNT_DELETING', '账号将在以下时间后删除');
tz_def('INBOX', '收件箱');
tz_def('WRITE', '写信');
tz_def('SENT', '已发送');
tz_def('SEND', '发送');
tz_def('ARCHIVE', "存档");
tz_def('NOTES', '笔记');
tz_def('SUBJECT', "主题");
tz_def('SENDER', '发件人');
tz_def('RECIPIENT', '收件人');
tz_def('BACK', '返回');
tz_def('NEW', '新');
tz_def('UNREAD', '未读');
tz_def('NO_MESS', '没有消息');
tz_def('NO_MESS_IN_ARCHIVE', 'NO_MESS.\'，在归档中\'');
tz_def('NO_MESS_SENT', '没有已发送的消息');
tz_def('MESS_FOR_SUP', '给客服的信');
tz_def('MESS_FOR_MH', '给 Multihunter 的信');
tz_def('SEND_AS_SUP', '以客服身份发送');
tz_def('SEND_AS_MH', '以 Multihunter 身份发送');
tz_def('SAVE', '保存');
tz_def('ANSWER', '回复');
tz_def('REPLY', '回复');
tz_def('ADDRESSBOOK', '通讯录');
tz_def('CLOSE_ADDRESSBOOK', '关闭通讯录');
tz_def('ONLINE_S1', '当前在线');
tz_def('ONLINE_S2', '离线');
tz_def('ONLINE_S3', '最近 3 天');
tz_def('ONLINE_S4', '最近 7 天');
tz_def('ONLINE_S5', '不活跃');
tz_def('WAIT_FOR_CONFIRM', '等待确认');
tz_def('CONFIRM', '确认');
tz_def('WRITE_MESS_WARN', '<b>警告：</b>消息中不能使用 <b>[message]</b> 或 <b>[/message]</b>，否则会导致 bbcode 系统出错');
tz_def('NO_REPORTS', "暂无可用战报");
tz_def('ATTACKER', '攻击方');
tz_def('NATAR_COUNTERFORCE', '纳塔反击军');
tz_def('FROM_THE_VILL', "来自村庄");
tz_def('CASUALTIES', '伤亡');
tz_def('INFORMATION', '信息');
tz_def('CARRY', '载重');
tz_def('DEFENDER', '防守方');
tz_def('VISITED', '已访问');
tz_def('HIS_TROOPS', '&#39;s 的部队');
tz_def('WISHES_YOU', '祝你');
tz_def('X_MAS', '圣诞快乐');
tz_def('NEW_YEAR', '新年快乐');
tz_def('EASTER', '复活节快乐');
tz_def('PEACE', '和平');

tz_def('GOLD', '金币');
tz_def('GOLD_IMG', '<img src=\"/img/x.gif\" class=\"gold\" alt=\"'.GOLD.'\" title=\"'.GOLD.'\">');

//QUEST
tz_def('Q_CONTINUE', '继续下一个任务。');
tz_def('Q_REWARD', '你的奖励:');
tz_def('Q_BUTN', '完成任务');
tz_def('Q0', '欢迎来到');
tz_def('Q0_DESC', '嘿，看起来你就是这座小村庄的首领。在刚开始的这段时间里我来指导你如何发展你的部落。');
tz_def('Q0_OPT1', '开始任务');
tz_def('Q0_OPT2', '我想自己看看');
tz_def('Q0_OPT3', '跳过任务');

tz_def('Q1', '任务 1: 伐木场');
tz_def('Q1_DESC', '你的村庄里有四片绿色的森林。在一片森林中建造一个伐木场，因为木材是我们新聚居点的重要资源。');
tz_def('Q1_ORDER', '目标:</p>建造一个伐木场。');
tz_def('Q1_RESP', '就是这样，现在村庄能生产更多木材了。我帮点小忙，把建造瞬间完成。');
tz_def('Q1_REWARD', '伐木场瞬间建造完成。');

tz_def('Q2', '任务 2: 粮食');
tz_def('Q2_DESC', '你的人民辛勤劳作，他们的伙食保障至关重要。开发一片农田来满足粮食需求。当建筑完成了再回来。');
tz_def('Q2_ORDER', '目标:</p>开发一片农田。');
tz_def('Q2_RESP', '很好，你的人民吃得饱饭了。');
tz_def('Q2_REWARD', '你的奖励:</p>1 天 Travian');

tz_def('Q3', '任务 3: 你村庄的名字');
tz_def('Q3_DESC', '你这么有创意，可以给你的村庄取个响亮的名字。<br><br>点击左侧菜单的 &#39;个人资料&#39;，再选择 &#39;修改资料&#39;...');
tz_def('Q3_ORDER', '任务：</p>给你的村庄起个好听的名字。');
tz_def('Q3_RESP', '哇，这村庄名真棒！我都想拿来当我自己的村名了！...');

tz_def('Q4', '任务 4: 其他玩家');
tz_def('Q4_ORDER', '任务：</p>到统计里查出你的排名，填在这里。');
tz_def('Q4_BUTN', '完成任务');
tz_def('Q4_RESP', '没错！这就是你的排名。');

tz_def('Q5', '任务 5: 两个建造队列');
tz_def('Q5_DESC', '建造一座铁矿和一座黏土坑。铁和黏土永远不嫌多。');
tz_def('Q5_ORDER', '任务：</p><ul><li>升级一座铁矿。</li><li>升级一座黏土坑。</li></ul>');

tz_def('Q6', '任务 6: 消息');
tz_def('Q6_DESC', '你可以用消息系统和其他玩家交谈。我已经给你发了一封信，读完再回来。<br><br>附言：别忘了——左边是战报，右边是消息。');
tz_def('Q6_ORDER', '任务：</p>读一封你的新消息。');
tz_def('Q6_RESP', '收到了吗？非常好。<br><br>这是一些黄金。黄金可以做好多事，比如在左侧菜单点击 ');
tz_def('Q6_RESP1', '-账号，或者提升你的资源产量。');
tz_def('Q6_RESP2', '就在左侧菜单里。');
tz_def('Q6_SUBJECT', '来自任务大师的信');
tz_def('Q6_MESSAGE', '兹通知你：任务大师那里有一份不错的奖励在等你。<br><br>提示：此消息由系统自动生成，无需回复。');

tz_def('Q7', '任务 7: 各建一座！');
tz_def('Q7_DESC', '现在该提升一下资源产量了。再各建一座伐木场、黏土坑、铁矿和粮田，都升到 1 级。');
tz_def('Q7_ORDER', '任务：</p>每种资源田各再升一级，升到 1 级。');
tz_def('Q7_RESP', '非常好，资源产量大幅提升。');

tz_def('Q8', '任务 8: 大军！');
tz_def('Q8_DESC', '我现在有个特别的任务给你——我饿了。给我 200 粮食！<br><br>作为回报，我会设法组织一支大军来保护你的村庄。');
tz_def('Q8_ORDER', '任务：</p>向任务大师运送 200 粮食。');
tz_def('Q8_BUTN', '送出粮食');
tz_def('Q8_NOCROP', '粮食不足！');

tz_def('Q9', '任务 9: 全部升到 1 级');
tz_def('Q9_DESC', 'Travian 永远有事可做！在等大军到来的这段时间，先提升一下资源产量吧。把你所有的资源田都升到 1 级。');
tz_def('Q9_ORDER', '任务：</p>把所有资源田升到 1 级。');
tz_def('Q9_RESP', '非常好，你的资源产量蒸蒸日上。<br><br>很快我们就能开始在村庄里建造建筑了。');

tz_def('Q10', '任务 10: 和平之鸽');
tz_def('Q10_DESC', '注册后的头几天，其他玩家无法攻击你。把代码 <b>[#0]</b> 加进个人资料，就能看到保护还剩多久。');
tz_def('Q10_ORDER', '任务：</p>把代码 <b>[#0]</b> 写进你的个人资料，填在两个简介字段的任意一个里。');
tz_def('Q10_RESP', '干得漂亮！现在全世界都知道有一位多么英勇的战士了。');
tz_def('Q10_REWARD', '你的奖励：</p>2 天 Travian');

tz_def('Q11', '任务 11: 邻居！');
tz_def('Q11_DESC', '你的周围有许多不同的村庄，其中有一个叫 ');
tz_def('Q11_DESC1', '。点击顶部菜单的 &#39;地图&#39;，找到那个村庄。把鼠标悬停在邻居村庄上，就能看到它们的名字。');
tz_def('Q11_ORDER', '任务：</p>查出 ');
tz_def('Q11_ORDER1', '的坐标，填在这里。');
tz_def('Q11_RESP', '没错，那里有 ');
tz_def('Q11_RESP1', ' 村！你看到的资源和这座村庄一样多——好吧，几乎一样多……');
tz_def('Q11_BUTN', '完成任务');

tz_def('Q12', '任务 12: 地窖');
tz_def('Q12_ORDER', '任务：</p>建造一座地窖。');
tz_def('Q12_RESP', '干得好，现在那些坏心眼的家伙想洗劫你的村庄可难多了。<br><br>一旦遭到进攻，村民会自己把资源藏进地窖。');

tz_def('Q13', '任务 13: 升到 2 级');
tz_def('Q13_ORDER', '任务：</p>每种资源田各升到 2 级。');
tz_def('Q13_RESP', '非常好，你的村庄茁壮成长！');

tz_def('Q14', '任务 14: 新手指引');
tz_def('Q14_DESC', '游戏手册里有各种建筑和兵种的简要说明。<br><br>点击左侧的 &#39;说明&#39;，查查兵营要多少木材。');
tz_def('Q14_ORDER', '任务：</p>填出兵营需要多少木材');
tz_def('Q14_BUTN', '完成任务');
tz_def('Q14_RESP', '没错！兵营要 210 木材。');

tz_def('Q15', '任务 15: 主建筑');
tz_def('Q15_DESC', '你的建造大师需要主建筑 3 级，才能建造市场或兵营这类重要建筑。');
tz_def('Q15_ORDER', '任务：</p>把你的主建筑升到 3 级。');
tz_def('Q15_RESP', '干得好，主建筑已升到 3 级。<br><br>升级之后，建造大师不仅能造更多种类的建筑，速度也更快。');

tz_def('Q16', '任务 16: 进阶！');
tz_def('Q16_DESC', '再去玩家统计里查一次你的排名，享受成长的喜悦吧。');
tz_def('Q16_ORDER', '任务：</p>到统计里查出你的排名，填在这里。');
tz_def('Q16_RESP', '干得好！这就是你当前的排名。');

tz_def('Q17', '任务 17: 动武还是经商');
tz_def('Q17_DESC', '现在你要做个选择：要么和平通商，要么成为令人闻风丧胆的战士。<br><br>造市场需要谷仓，造兵营需要集结点。');
tz_def('Q17_BUTN', '经济');
tz_def('Q17_BUTN1', '军事');

tz_def('Q18', '任务 18: 军事');
tz_def('Q18_DESC', '勇敢的决定。要派出部队，你需要一个集结点。<br><br>集结点必须建在特定的建筑位上。那个 ');
tz_def('Q18_DESC1', ' 建筑位。');
tz_def('Q18_DESC2', ' 位于主建筑右侧、略靠下的位置，建筑位本身是弧形的。');
tz_def('Q18_ORDER', '任务：</p>建造一个集结点。');
tz_def('Q18_RESP', '你的集结点立起来了！迈向征服世界的好一步！');

tz_def('Q19', '任务 19: 兵营');
tz_def('Q19_DESC', '现在你有 3 级主建筑和一个集结点，也就是说建造兵营的所有前置条件都满足了。<br><br>你可以用兵营训练部队去作战。');
tz_def('Q19_ORDER', '任务：</p>建造一座兵营。');
tz_def('Q19_RESP', '干得不错……全国最优秀的教官都聚集于此，把你的士兵练成精锐之师。');

tz_def('Q20', '任务 20: 训练');
tz_def('Q20_DESC', '有了兵营，你就可以开始练兵了。训练两名 ');
tz_def('Q20_ORDER', '请训练 2 名 ');
tz_def('Q20_RESP', '你辉煌大军的基石已经奠定。<br><br>在派兵去劫掠之前，应该先看看');
tz_def('Q20_RESP1', '战斗模拟器');
tz_def('Q20_RESP2', '，算清楚要无损打赢一只老鼠需要多少部队。');

tz_def('Q21', '任务 18: 经济');
tz_def('Q21_DESC', '你选择了贸易与经济。黄金时代在等着你！');
tz_def('Q21_ORDER', '任务：</p>建造一座谷仓。');
tz_def('Q21_RESP', '干得好！有了谷仓，你可以储存更多小麦。');

tz_def('Q22', '任务 19: 仓库');
tz_def('Q22_DESC', '不只粮食要存好，其他资源存放不当也会浪费。建造一座仓库！');
tz_def('Q22_ORDER', '任务：</p>建造一座仓库。');
tz_def('Q22_RESP', '；干得好，你的仓库完工了……&rdquo;</i><br>现在你已满足建造市场的全部前置条件。');

tz_def('Q23', '任务 20: 市场');
tz_def('Q23_DESC', '；建造一座市场，这样你就能和其他玩家交易了。');
tz_def('Q23_ORDER', '任务：</p>请建造一座市场。');
tz_def('Q23_RESP', '；市场已完工。现在你可以发布自己的报价，也可以接受别人的报价了！发布报价时，想想其他玩家最需要什么，那样才能赚得更多。');

tz_def('Q24', '任务 21: 全部升到 2 级');
tz_def('Q24_DESC', '现在该提升一下资源产量了。再各建一座伐木场、黏土坑、铁矿和粮田，都升到 1 级。');
tz_def('Q24_ORDER', '任务：</p>把所有资源田升到 2 级。');
tz_def('Q24_RESP', '恭喜！你的村庄茁壮成长……');

tz_def('Q28', '任务 22: 联盟');
tz_def('Q28_DESC', '团队合作在 Travian 中很重要。玩家们会组织成联盟共同行动。从本地区的联盟那里收到邀请并加入它；或者你自己创建一个联盟，这需要 3 级大使馆。');
tz_def('Q28_ORDER', '任务：</p>加入一个联盟，或自建一个。');
tz_def('Q28_RESP', '很好！现在你属于一个叫');
tz_def('Q28_RESP1', '的组织，你是他们联盟的一员，成长起来会更快……');

tz_def('Q29', '任务 23: 主建筑升到 5 级');
tz_def('Q29_DESC', '要建造宫殿或官邸，你需要主建筑达到 5 级。');
tz_def('Q29_ORDER', '任务：</p>把你的主建筑升到 5 级。');
tz_def('Q29_RESP', '主建筑已到 5 级，你可以建造宫殿或官邸了……');

tz_def('Q30', '任务 24: 粮仓升到 3 级');
tz_def('Q30_DESC', '为了不浪费粮食，你应该升级谷仓。');
tz_def('Q30_ORDER', '任务：</p>把你的谷仓升到 3 级。');
tz_def('Q30_RESP', '谷仓已到 3 级……');

tz_def('Q31', '任务 25: 仓库升到 7 级');
tz_def('Q31_DESC', '为确保资源不溢出浪费，你应该升级仓库。');
tz_def('Q31_ORDER', '任务：</p>把你的仓库升到 7 级。');
tz_def('Q31_RESP', '仓库已升到 7 级……');

tz_def('Q32', '任务 26: 全部升到 5 级！');
tz_def('Q32_DESC', '你永远需要更多资源。资源田造价不菲，但长期来看一定回本。');
tz_def('Q32_ORDER', '任务：</p>把所有资源田升到 5 级。');
tz_def('Q32_RESP', '所有资源田都到 5 级了，非常好，你的村庄茁壮成长！');

tz_def('Q33', '任务 27: 宫殿还是官邸？');
tz_def('Q33_DESC', '要开拓一座新村庄，你需要拓荒者。他们可以在宫殿或官邸中训练。');
tz_def('Q33_ORDER', '任务：</p>建造一座 10 级的宫殿或官邸。');
tz_def('Q33_RESP', '已升到 10 级，现在你可以训练拓荒者、建立第二座村庄了。注意文化点数……');

tz_def('Q34', '任务 28: 3 名拓荒者');
tz_def('Q34_DESC', '要开拓一座新村庄，你需要拓荒者。他们可以在宫殿或官邸中训练。');
tz_def('Q34_ORDER', '任务：</p>训练 3 名拓荒者。');
tz_def('Q34_RESP', '3 名拓荒者已训练完成。建立新村庄至少还需要');
tz_def('Q34_RESP1', '文化点……');

tz_def('Q35', '任务 29: 新村庄');
tz_def('Q35_DESC', '地图上有许多空地。挑一块合适的，建立一座新村庄。');
tz_def('Q35_ORDER', '任务：</p>建立一座新村庄。');
tz_def('Q35_RESP', '我为你感到骄傲！现在你有两座村庄，拥有了一切建立强大帝国的可能。祝你好运。');

tz_def('Q36', ' 任务 30: 建造 ');
tz_def('Q36_DESC', '既然训练了一些士兵，你还该建一座 ');
tz_def('Q36_DESC1', '。它能提升基础防御，让你的士兵获得防御加成。');
tz_def('Q36_ORDER', '任务：</p>建造一座 ');
tz_def('Q36_RESP', '正合我意。一座 ');
tz_def('Q36_RESP1', '非常有用，它能提升村庄内部队的防御力。');

tz_def('Q37', '任务');
tz_def('Q37_DESC', '所有任务完成！');

tz_def('RESOURCES_OVERVIEW', '资源总览');
tz_def('YOUR_RES_DELIVERIES', '你的资源运送');
tz_def('DELIVERY', '运送');
tz_def('DELIVERY_TIME', '运送时间');
tz_def('STATUS', '状态');
tz_def('FETCH', '取回');
tz_def('FETCHED', '已取回');
tz_def('ON_HOLD', '暂存');
tz_def('ONE_DAY_OF_TRAVIAN', '1 天 Travian ');
tz_def('TWO_DAYS_OF_TRAVIAN', '2 天 Travian ');

//Quest 25
tz_def('Q25_7', '任务 7: 邻居！');
tz_def('Q25_7_DESC', '你的周围有许多不同的村庄，其中有一个叫 ');
tz_def('Q25_7_DESC1', '。点击顶部菜单的 &#39;地图&#39;，找到那个村庄。把鼠标悬停在邻居村庄上，就能看到它们的名字。');
tz_def('Q25_7_ORDER', '</p><b>任务：</b><br>查出 ');
tz_def('Q25_7_ORDER1', '的坐标，填在这里。');
tz_def('Q25_7_RESP', '没错，那里有 ');
tz_def('Q25_7_RESP1', ' 村！你看到的资源和这座村庄一样多——好吧，几乎一样多……');

tz_def('Q25_8', '任务 8: 大军！');
tz_def('Q25_8_DESC', '我现在有个特别的任务给你——我饿了。给我 200 粮食！<br><br>作为回报，我会设法组织一支大军来保护你的村庄。');
tz_def('Q25_8_ORDER', '任务：</p>向任务大师运送 200 粮食。');
tz_def('Q25_8_BUTN', '送出粮食');
tz_def('Q25_8_NOCROP', '粮食不足！');

tz_def('Q25_9', '任务 9: 各建一座！');
tz_def('Q25_9_ORDER', '任务：</p>每种资源田各再升一级，升到 1 级。');
tz_def('Q25_9_RESP', '非常好，资源产量大幅提升。');

tz_def('Q25_10', '任务 10: 敬请期待！');
tz_def('Q25_10_DESC', '在我派出的那支大军抵达之前，正好休息一会儿。<br><br>这期间你可以逛逛地图，或者升级几块资源田。');
tz_def('Q25_10_ORDER', '任务：</p>等待任务大师的军队抵达');
tz_def('Q25_10_RESP', '任务大师的一支大军已经抵达，来保护你的村庄');
tz_def('Q25_10_REWARD', '你的奖励：</p>再加 2 天 Travian');

tz_def('Q25_11', '任务 11: 战报');
tz_def('Q25_11_DESC', '每当你的账号发生重要事件，你都会收到一份战报。<br><br>点击从左数第 5 个按钮的左半边就能看到。读完战报再回来。');
tz_def('Q25_11_ORDER', '任务：</p>读一封你最新的战报。');
tz_def('Q25_11_RESP', '收到了吗？非常好。这是给你的奖励。');

tz_def('Q25_12', '任务 12: 全部升到 1 级');
tz_def('Q25_12_DESC', '现在该提升一下资源产量了。');
tz_def('Q25_12_ORDER', '任务：</p>把所有资源田升到 1 级。');
tz_def('Q25_12_RESP', '非常好，你的资源产量蒸蒸日上。<br><br>很快我们就能开始在村庄里建造建筑了。');

tz_def('Q25_13', '任务 13: 和平之鸽');
tz_def('Q25_13_DESC', '注册后的头几天，其他玩家无法攻击你。把代码 <b>[#0]</b> 加进个人资料，就能看到保护还剩多久。');
tz_def('Q25_13_ORDER', '任务：</p>把代码 <b>[#0]</b> 写进你的个人资料，填在两个简介字段的任意一个里。');
tz_def('Q25_13_RESP', '干得漂亮！现在全世界都知道有一位多么英勇的战士了。');

tz_def('Q25_14', '任务 14: 地窖');
tz_def('Q25_14_ORDER', '任务：</p>建造一座地窖。');
tz_def('Q25_14_RESP', '干得好，现在那些坏心眼的家伙想洗劫你的村庄可难多了。<br><br>一旦遭到进攻，村民会自己把资源藏进地窖。');

tz_def('Q25_15', '任务 15: 升到 2 级');
tz_def('Q25_15_ORDER', '任务：</p>每种资源田各升到 2 级。');
tz_def('Q25_15_RESP', '非常好，你的村庄茁壮成长！');

tz_def('Q25_16', '任务 16: 新手指引');
tz_def('Q25_16_DESC', '游戏手册里有各种建筑和兵种的简要说明。<br><br>点击左侧的 &#39;说明&#39;，查查兵营要多少木材。');
tz_def('Q25_16_ORDER', '任务：</p>填出兵营需要多少木材');
tz_def('Q25_16_BUTN', '完成任务');
tz_def('Q25_16_RESP', '没错！兵营要 210 木材。');

tz_def('Q25_17', '任务 17: 主建筑');
tz_def('Q25_17_DESC', '你的建造大师需要主建筑 3 级，才能建造市场或兵营这类重要建筑。');
tz_def('Q25_17_ORDER', '任务：</p>把你的主建筑升到 3 级。');
tz_def('Q25_17_RESP', '干得好，主建筑已升到 3 级。<br><br>升级之后，建造大师能造更多种类的建筑，速度也更快。');

tz_def('Q25_18', '任务 18: 进阶！');
tz_def('Q25_18_DESC', '再去玩家统计里查一次你的排名，享受成长的喜悦吧。');
tz_def('Q25_18_ORDER', '任务：</p>到统计里查出你的排名，填在这里。');
tz_def('Q25_18_RESP', '干得好！这就是你当前的排名。');

tz_def('Q25_19', '任务 19: 动武还是经商');
tz_def('Q25_19_DESC', '现在你要做个选择：要么和平通商，要么成为令人闻风丧胆的战士。<br><br>造市场需要谷仓，造兵营需要集结点。');
tz_def('Q25_19_BUTN', '经济');
tz_def('Q25_19_BUTN1', '军事');

tz_def('Q25_20', '任务 19: 经济');
tz_def('Q25_20_DESC', '你选择了贸易与经济。黄金时代在等着你！');
tz_def('Q25_20_ORDER', '任务：</p>建造一座谷仓。');
tz_def('Q25_20_RESP', '干得好！有了谷仓，你可以储存更多小麦。');

tz_def('Q25_21', '任务 20: 仓库');
tz_def('Q25_21_DESC', '不只粮食要存好，其他资源存放不当也会浪费。建造一座仓库！');
tz_def('Q25_21_ORDER', '任务：</p>建造一座仓库。');
tz_def('Q25_21_RESP', '；干得好，你的仓库完工了……&rdquo;</i><br>现在你已满足建造市场的全部前置条件。');

tz_def('Q25_22', '任务 21: 市场');
tz_def('Q25_22_DESC', '；建造一座市场，这样你就能和其他玩家交易了。');
tz_def('Q25_22_ORDER', '任务：</p>请建造一座市场。');
tz_def('Q25_22_RESP', '市场已完工。现在你可以发布自己的报价，也可以接受别人的报价了！发布报价时，想想其他玩家最需要什么，那样才能赚得更多。');

tz_def('Q25_23', '任务 19: 军事');
tz_def('Q25_23_DESC', '勇敢的决定。要派出部队，你需要一个集结点。<br><br>集结点必须建在特定的建筑位上。那个 ');
tz_def('Q25_23_DESC1', ' 建筑位。');
tz_def('Q25_23_DESC2', ' 位于主建筑右侧、略靠下的位置，建筑位本身是弧形的。');
tz_def('Q25_23_ORDER', '任务：</p>建造一个集结点。');
tz_def('Q25_23_RESP', '你的集结点立起来了！迈向征服世界的好一步！');

tz_def('Q25_24', '任务 20: 兵营');
tz_def('Q25_24_DESC', '现在你有 3 级主建筑和一个集结点，也就是说建造兵营的所有前置条件都满足了。<br><br>你可以用兵营训练部队去作战。');
tz_def('Q25_24_ORDER', '任务：</p>建造一座兵营。');
tz_def('Q25_24_RESP', '干得不错……全国最优秀的教官都聚集于此，把你的士兵练成精锐之师。');

tz_def('Q25_25', '任务 21: 训练');
tz_def('Q25_25_DESC', '有了兵营，你就可以开始练兵了。训练两名 ');
tz_def('Q25_25_ORDER', '请训练 2 名 ');
tz_def('Q25_25_RESP', '你辉煌大军的基石已经奠定。<br><br>在派兵去劫掠之前，应该先看看');
tz_def('Q25_25_RESP1', '战斗模拟器');
tz_def('Q25_25_RESP2', '，算清楚要无损打赢一只老鼠需要多少部队。');

tz_def('Q25_26', '任务 22: 全部升到 2 级');
tz_def('Q25_26_DESC', '又到了升级实力与财富根基的时候！这次 1 级可不够……要花上一段时间，但最终一定值得。把你所有的资源田都升到 2 级！');
tz_def('Q25_26_ORDER', '任务：</p>把所有资源田升到 2 级。');
tz_def('Q25_26_RESP', '恭喜！你的村庄茁壮成长……');

tz_def('Q25_27', '任务 23: 朋友');

tz_def('Q25_28', '任务 24: 建造大使馆');
tz_def('Q25_28_DESC', 'Travian 的世界很危险。你已经建了地窖来防备进攻者。<br><br>一个好的联盟能给你更好的保护。');
tz_def('Q25_28_ORDER', '任务：</p>要接受联盟邀请，先建造一座大使馆。');
tz_def('Q25_28_RESP', '没错！有了大使馆，你可以等待联盟的邀请，也可以在大使馆 3 级时自建一个联盟。');

tz_def('Q25_29', '任务 25: 联盟');
tz_def('Q25_29_DESC', '团队合作在 Travian 中很重要。玩家们会组织成联盟共同行动。从本地区的联盟那里收到邀请并加入它；或者你自己创建一个联盟，这需要 3 级大使馆。');
tz_def('Q25_29_ORDER', '任务：</p>加入一个联盟，或自建一个联盟。');
tz_def('Q25_29_RESP', '干得好！现在你属于一个叫');
tz_def('Q25_29_RESP1', '的组织，你是他们联盟的一员。<br>齐心协力，你们所有人都会成长得更快……');

tz_def('Q25_30', '任务');
tz_def('Q25_30_DESC', '所有任务都已经完成!');


//======================================================//
//================ UNITS - DO NOT EDIT! ================//
//======================================================//
tz_def('U0', '英雄');

//ROMAN UNITS
tz_def('U1', '古罗马步兵');
tz_def('U2', '禁卫兵');
tz_def('U3', '帝国兵');
tz_def('U4', '使节骑士');
tz_def('U5', '帝国骑士');
tz_def('U6', '将军骑士');
tz_def('U7', '攻城锤');
tz_def('U8', '火焰投石机');
tz_def('U9', '参议员');
tz_def('U10', '拓荒者');

//TEUTON UNITS
tz_def('U11', '棍棒兵');
tz_def('U12', '矛兵');
tz_def('U13', '斧头兵');
tz_def('U14', '探子');
tz_def('U15', '游骑兵');
tz_def('U16', '条顿骑士');
tz_def('U17', '冲车');
tz_def('U18', '简易投石机');
tz_def('U19', '司令官');
tz_def('U20', '拓荒者');

//GAUL UNITS
tz_def('U21', '方阵兵');
tz_def('U22', '剑客');
tz_def('U23', '寻路者');
tz_def('U24', '雷法师');
tz_def('U25', '德鲁伊骑兵');
tz_def('U26', '海顿骑士');
tz_def('U27', '冲车');
tz_def('U28', '投石机');
tz_def('U29', '族长');
tz_def('U30', '拓荒者');
tz_def('U99', '陷阱');

//NATURE UNITS
tz_def('U31', '老鼠');
tz_def('U32', '蜘蛛');
tz_def('U33', '蛇');
tz_def('U34', '蝙蝠');
tz_def('U35', '野猪');
tz_def('U36', '狼');
tz_def('U37', '熊');
tz_def('U38', '鳄鱼');
tz_def('U39', '老虎');
tz_def('U40', '大象');

//NATARS UNITS
tz_def('U41', '长枪兵');
tz_def('U42', '荆棘战士');
tz_def('U43', '禁卫兵');
tz_def('U44', '猎鹰');
tz_def('U45', '斧头骑兵');
tz_def('U46', '纳塔骑士');
tz_def('U47', '战象');
tz_def('U48', '射石机');
tz_def('U49', '纳塔帝王');
tz_def('U50', '纳塔拓荒者');

//MONSTER UNITS
tz_def('U51', '怪兽苦工');
tz_def('U52', '怪兽猎人');
tz_def('U53', '怪兽战士');
tz_def('U54', '幽灵');
tz_def('U55', '怪兽战马');
tz_def('U56', '怪兽战争坐骑');
tz_def('U57', '怪兽冲车');
tz_def('U58', '怪兽投石机');
tz_def('U59', '怪兽酋长');
tz_def('U60', '怪兽拓荒者');

//INDEX.php
tz_def('LOGIN', '登录');
tz_def('PLAYERS', '玩家');
tz_def('MODERATOR', '管理员');
tz_def('ACTIVE', '活跃');
tz_def('ONLINE', '在线');
tz_def('TUTORIAL', '教程');
tz_def('FAQ', '常见问题');
tz_def('PLAYER_STATISTICS', '玩家数据');
tz_def('TOTAL_PLAYERS', '共有 '.PLAYERS.' 名玩家');
tz_def('ACTIVE_PLAYERS', '活跃玩家');
tz_def('ONLINE_PLAYERS', PLAYERS.' 玩家在线');
tz_def('MP_STRATEGY_GAME', SERVER_NAME.' - 多人在线策略游戏');
tz_def('WHAT_IS', SERVER_NAME.' 是风靡全世界的网页游戏。 作为 '.SERVER_NAME.' 的一员，你将建立你自己的帝国、组建强大的军队、与你的盟友并肩作战并最终称霸世界。');
tz_def('REGISTER_FOR_FREE', '在此免费注册!');
tz_def('LATEST_GAME_WORLD', '最新游戏世界');
tz_def('LATEST_GAME_WORLD2', '在最新的<br>游戏世界注册，<br>抢先成为<br>最早的<br>玩家之一。');
tz_def('PLAY_NOW', '立即游玩 '.SERVER_NAME.'');
tz_def('LEARN_MORE', '了解更多 <br>有关 '.SERVER_NAME.'!');
tz_def('LEARN_MORE2', '全新革命性<br>服务器系统，<br>焕然一新的<br>画面<br>这个复刻版超赞！');
tz_def('COMUNITY', '社区');
tz_def('BECOME_COMUNITY', '现在就加入我们的社区吧！');
tz_def('BECOME_COMUNITY2', '成为全球<br>最大的<br>游戏社区<br>之一的一员。');
tz_def('NEWS', '新闻');
tz_def('SCREENSHOTS', '游戏截图');
tz_def('FAQ', '常见问题');
tz_def('SPIELREGELN', '规则');
tz_def('AGB', '条款声明');
tz_def('LEARN1', '升级你的田地和矿场来提升资源产量。建造建筑和训练士兵都需要资源。');
tz_def('LEARN2', '建造并升级村庄里的建筑。建筑能改善整体基础设施、提升资源产量，并让你研究、训练和升级部队。');
tz_def('LEARN3', '观察并与周围环境互动。你可以结交新朋友或新敌人，利用附近的绿洲，并见证你的帝国不断成长壮大。');
tz_def('LEARN4', '跟踪你的进步与成就，和其他玩家一较高下。看看 TOP 10 排名，为赢得每周勋章而战。');
tz_def('LEARN5', '接收关于你的冒险、贸易和战斗的详细战报。别忘了查看周边事件的最新战报。');
tz_def('LEARN6', '与其他玩家交换信息、开展外交。永远记住：沟通是赢得新朋友、化解旧矛盾的关键。');
tz_def('LOGIN_TO', '登录至 '.SERVER_NAME);
tz_def('REGIN_TO', '注册于 '.SERVER_NAME);
tz_def('P_ONLINE', '在线玩家: ');
tz_def('P_TOTAL', '所有玩家: ');
tz_def('CHOOSE', '请选择一个服务器');
tz_def('STARTED', ' 服务器启动于 '.round((time() - COMMENCE) / 86400).' 天前。');

//ANMELDEN.php
tz_def('NICKNAME', '昵称');
tz_def('EMAIL', '邮箱');
tz_def('PASSWORD', '密码');
tz_def('NW', '西北');
tz_def('NE', '东北');
tz_def('SW', '西南');
tz_def('SE', '东南');
tz_def('RANDOM', '随机');
tz_def('ACCEPT_RULES', ' 我接受游戏规则和条约条款。');
tz_def('ONE_PER_SERVER', '每位玩家在一个服务器上至多只能拥有1个账号。');
tz_def('BEFORE_REGISTER', '在注册账号前你应阅读 Travian <a href="/anleitung.php" target="_blank">游戏指南</a> 来了解三个种族各自的优势和劣势。');
tz_def('BUILDING_UPGRADING', '建造中:');
tz_def('HOURS', '小时');


//ATTACKS ETC.
tz_def('TROOP_MOVEMENTS', '行军中:');
tz_def('ARRIVING_REINF_TROOPS', '到来的增援部队');
tz_def('ARRIVING_ATTACKING_TROOPS', '到来的进攻部队');
tz_def('ARRIVING_REINF_TROOPS_SHORT', '增援');
tz_def('OWN_ATTACKING_TROOPS', '己方进攻部队');
tz_def('ATTACK', '进攻');
tz_def('OWN_REINFORCING_TROOPS', '己方增援部队');
tz_def('NEWVILLAGE', '新村庄');
tz_def('FOUNDNEWVILLAGE', '建立新村庄');
tz_def('UNDERATTACK', '村庄遭受攻击');
tz_def('OASISATTACK', '绿洲遭受攻击');
tz_def('OASISATTACKS', '绿洲攻击');
tz_def('RETURNFROM', '返回自');
tz_def('REINFORCEMENTFOR', '增援至');
tz_def('ATTACK_ON', '进攻至');
tz_def('RAID_ON', '掠夺至');
tz_def('SCOUTING', '侦查');
tz_def('PRISONERS', '俘虏');
tz_def('PRISONERSIN', '俘虏在');
tz_def('PRISONERSFROM', '俘虏从');
tz_def('TROOPS', '部队');
tz_def('BOUNTY', '赏金');
tz_def('ARRIVAL', '抵达');
tz_def('CATAPULT_TARGET', '攻城器目标');
tz_def('INCOMING_TROOPS', '到来的部队');
tz_def('TROOPS_ON_THEIR_WAY', '途中的部队');
tz_def('OWN_TROOPS', '己方部队');
tz_def('ON', '在');
tz_def('AT', '在');
tz_def('UPKEEP', '消耗');
tz_def('SEND_BACK', '送还');
tz_def('TROOPS_IN_THE_VILLAGE', '村庄中的部队');
tz_def('TROOPS_IN_OTHER_VILLAGE', '其他村庄的部队');
tz_def('TROOPS_IN_OASIS', '绿洲中的部队');
tz_def('KILL', '击杀');
tz_def('FROM', '从');
tz_def('SEND_TROOPS', '派遣部队');
tz_def('TASKMASTER', '任务官');
tz_def('TO_THE_TASK', '前往任务');
tz_def('VILLAGE_OF_THE_ELDERS', '长老村');
tz_def('VILLAGE_OF_THE_ELDERS_TROOPS', '旧部队的村庄');

//SEND TROOP
tz_def('REINFORCE', '增援');
tz_def('TZ_DISPATCH_TO', '%1$s：%2$s');
tz_def('TZ_DISPATCH_MILITARY', '军事设施');
tz_def('TZ_DISPATCH_ONLY', '只会');
tz_def('TZ_DISPATCH_LOSE_PROTECTION', '注意：攻击其他玩家将结束你的新手保护！');
tz_def('TZ_DISPATCH_TARGET_PROTECTED', '该玩家目前处于新手保护期。');
tz_def('NORMALATTACK', '强攻');
tz_def('RAID', '掠夺');
tz_def('OR', '或');
tz_def('SENDTROOP', '派遣部队');
tz_def('NOTROOP', '无部队');

//map
tz_def('DETAIL', '详情');
tz_def('ABANDVALLEY', '荒地');
tz_def('OCCUPIED', '已被占领的');
tz_def('UNOCCUPIED', '未被占领的');
tz_def('UNOCCUOASIS', '未被占领的绿洲');
tz_def('OCCUOASIS', '已被占领的绿洲');
tz_def('THERENOINFO', '没有<br>可用信息。');
tz_def('LANDDIST', '资源田配比');
tz_def('TRIBE', '种族');
tz_def('ALLIANCE', '联盟');
tz_def('POP', '人口');
tz_def('REPORT', '报告');
tz_def('OPTION', '选项');
tz_def('CENTREMAP', '以此为中心显示地图');
tz_def('FNEWVILLAGE', '建立新村庄');
tz_def('CULTUREPOINT', '文化点数');
tz_def('BUILDRALLY', '建造集结点');
tz_def('SETTLERSAVAIL', '可用拓荒者');
tz_def('BEGINPRO', '新手保护');
tz_def('SENDMERC', '派出商人');
tz_def('BAN', '玩家已被封禁');
tz_def('BUILDMARKET', '建造市场');
tz_def('PERHOUR', '每小时');
tz_def('BONUS', '激励');
tz_def('MAP', '地图');
tz_def('LARGE_MAP', '大地图');
tz_def('LARGE_MAP_DESC', '在独立窗口中显示大地图');
tz_def('CROPFINDER', '找田工具');
tz_def('NORTH', '北');
tz_def('EAST', '东');
tz_def('SOUTH', '南');
tz_def('WEST', '西');
tz_def('CLOSE_MAP', '关闭地图');
tz_def('AND', '和');

//other
tz_def('VILLAGE', '村庄');
tz_def('STATISTICS', '统计');
tz_def('OASIS', '绿洲');
tz_def('NO_OASIS', '你尚未占领绿洲。');
tz_def('NO_VILLAGES', '那里没有村庄。');
tz_def('PLAYER', '玩家');

//LOGIN.php
tz_def('COOKIES', '你必须启用Cookies才能登录。如果你与他人共用此电脑，请在游玩后登出。');
tz_def('NAME', '名称');
tz_def('PW_FORGOTTEN', '忘记密码?');
tz_def('PW_REQUEST', '你可以申请更换新密码，相关信息将发送到你的邮箱。');
tz_def('PW_GENERATE', '生成新密码。');
tz_def('EMAIL_NOT_VERIFIED', '邮箱地址尚未验证!');
tz_def('EMAIL_FOLLOW', '通过此链接激活你的账户。');
tz_def('VERIFY_EMAIL', '验证邮箱。');
tz_def('SERVER_STARTS_IN', '服务器将启动于: ');
tz_def('START_NOW', '现在启动');


//404.php
tz_def('NOTHING_HERE', '这儿什么也没有!');
tz_def('WE_LOOKED', '我们找了 404 次，但什么都没有发现');

//MASSMESSAGE.php
tz_def('MASS', '消息内容');
tz_def('MASS_SUBJECT', '主题:');
tz_def('MASS_COLOR', '消息颜色:');
tz_def('MASS_REQUIRED', '所有空白栏都需要内容');
tz_def('MASS_UNITS', '图像 (units):');
tz_def('MASS_SHOWHIDE', '显示/隐藏');
tz_def('MASS_READ', '注意: Read this: after adding smilie, you have to add left or right after number otherwise image will won&#39;t work');
tz_def('MASS_CONFIRM', '确认');
tz_def('MASS_REALLY', '你确定要发送全体 IGM 吗?');
tz_def('MASS_ABORT', '现在中止');
tz_def('MASS_SENT', '全体 IGM 已送出');

//BUILDINGS
tz_def('WOODCUTTER', '伐木场');
tz_def('WOODCUTTER_DESC', '伐木场的工人们砍倒树木，生产木材。伐木场的等级越高，木材的产能越高。');
tz_def('CLAYPIT', '黏土坑');
tz_def('CLAYPIT_DESC', '黏土坑生产黏土。黏土坑的等级越高，黏土的产能越高。');
tz_def('IRONMINE', '铁矿场');
tz_def('IRONMINE_DESC', '在这里，矿工们挖出宝贵的金属。铁矿场的等级越高，铁矿的产能越高。');
tz_def('CROPLAND', '农田');
tz_def('CROPLAND_DESC', '你的人民和士兵的食物在这里产出。农田的等级越高，粮食的产能越高。');

tz_def('SAWMILL', '锯木厂');
tz_def('SAWMILL_DESC', '木材被送到这里进一步处理。根据锯木厂的等级，木材产量可以提升至多 25% 。');
tz_def('CURRENT_WOOD_BONUS', '当前木材产量加成:');
tz_def('WOOD_BONUS_LEVEL', '木材产量加成于等级');
tz_def('MAX_LEVEL', '建筑已经到达最高等级');
tz_def('PERCENT', '%');

tz_def('BRICKYARD', '砖块厂');
tz_def('CURRENT_CLAY_BONUS', '当前黏土产量加成:');
tz_def('CLAY_BONUS_LEVEL', '黏土产量加成于等级');
tz_def('BRICKYARD_DESC', '黏土被送到这里进一步处理。根据砖块厂的等级，黏土产量可以提升至多 25% 。');

tz_def('IRONFOUNDRY', '铸铁厂');
tz_def('CURRENT_IRON_BONUS', '当前铁矿产量加成:');
tz_def('IRON_BONUS_LEVEL', '铁矿产量加成于等级');
tz_def('IRONFOUNDRY_DESC', '铁矿被送到这里进一步处理。根据铸铁厂的等级，铁矿产量可以提升至多 25% 。');

tz_def('GRAINMILL', '磨坊');
tz_def('CURRENT_CROP_BONUS', '当前粮食产量加成:');
tz_def('CROP_BONUS_LEVEL', '粮食产量加成于等级');
tz_def('GRAINMILL_DESC', '粮食被送到这里进一步加工成面粉。根据磨坊的等级，粮食产量可以提升至多 25% 。');

tz_def('BAKERY', '面包房');
tz_def('BAKERY_DESC', '面粉可以进一步烘烤成面包。在磨坊的基础之上，将粮食产量提升至多 50% 。');

tz_def('WAREHOUSE', '仓库');
tz_def('CURRENT_CAPACITY', '当前容量:');
tz_def('CAPACITY_LEVEL', '容量在等级');
tz_def('RESOURCE_UNITS', '资源单位');
tz_def('WAREHOUSE_DESC', '木材、黏土和铁矿存储在仓库中。仓库的等级越高，存储容量越高。');

tz_def('GRANARY', '粮仓');
tz_def('CROP_UNITS', '粮食单位');
tz_def('GRANARY_DESC', '粮食存储在粮仓中。粮仓的等级越高，存储容量越高。');

tz_def('BLACKSMITH', '铁匠铺');
tz_def('ACTION', '选项');
tz_def('UPGRADE', '升级');
tz_def('UPGRADE_IN_PROGRESS', '升级在<br>进行中');
tz_def('UPGRADE_BLACKSMITH', '升级<br>铁匠铺');
tz_def('UPGRADES_COMMENCE_BLACKSMITH', '铁匠铺建造完成后才能开始升级。');
tz_def('MAXIMUM_LEVEL', '最高<br>等级');
tz_def('EXPAND_WAREHOUSE', '扩建<br>仓库');
tz_def('EXPAND_GRANARY', '扩建<br>粮仓');
tz_def('ENOUGH_RESOURCES', '足够的资源');
tz_def('CROP_NEGATIVE ', '你的粮食产量为负，因此不可能抵达需求的粮食数目');
tz_def('TOO_FEW_RESOURCES', '缺少<br>资源');
tz_def('UPGRADING', '升级中');
tz_def('DURATION', '时长');
tz_def('COMPLETE', '完成');
tz_def('BLACKSMITH_DESC', '在铁匠铺的熔炉中，士兵们的武器得到强化。铁匠铺等级越高，士兵的攻击力将能得到更高的强化。');

tz_def('ARMOURY', '盔甲厂');
tz_def('UPGRADE_ARMOURY', '升级<br>盔甲厂');
tz_def('UPGRADES_COMMENCE_ARMOURY', '盔甲厂建造完成后才能开始升级。');
tz_def('ARMOURY_DESC', '盔甲厂的工匠能生产更好的防具。盔甲厂等级越高，士兵的防御力将能得到更高的强化。');

tz_def('TOURNAMENTSQUARE', '竞技场');
tz_def('CURRENT_SPEED', '当前行军速度加成:');
tz_def('SPEED_LEVEL', '行军速度加成在等级');
tz_def('TOURNAMENTSQUARE_DESC', '在竞技场，你的部队日复一日地训练，他们的耐力得到了提升。竞技场等级越高，士兵进行 '.TS_THRESHOLD.' 格以上的行军将更快。');

tz_def('MAINBUILDING', '主建筑');
tz_def('CURRENT_CONSTRUCTION_TIME', '当前建造速度:');
tz_def('CONSTRUCTION_TIME_LEVEL', '建造速度在等级');
tz_def('DEMOLITION_BUILDING', '拆除建筑:</h2><p>如果你不再需要某个建筑，你可以在这里下令拆除。</p>');
tz_def('DEMOLISH', '拆除');
tz_def('DEMOLITION_OF', '拆除');
tz_def('MAINBUILDING_DESC', '主建筑是建筑大师的住所。主建筑等级越高，建筑的建造速度就越快。');

tz_def('RALLYPOINT', '集结点');
tz_def('RALLYPOINT_COMMENCE', '当 '.RALLYPOINT.' 建造完毕时，将显示部队动向');
tz_def('OVERVIEW', '概览');
tz_def('REINFORCEMENT', '增援');
tz_def('EVASION_SETTINGS', '侵略设定');
tz_def('SEND_TROOPS_AWAY_MAX', '最多把部队派往');
tz_def('TIMES', '次');
tz_def('PER_EVASION', '每次闪避');
tz_def('RALLYPOINT_DESC', '村庄的部队在这里集合。你可以在这里派遣部队去征服、掠夺、侦查或增援其他地方。');
tz_def('COMBAT_SIMULATOR', '战斗模拟器');

tz_def('MARKETPLACE', '市场');
tz_def('MERCHANT', '商人');
tz_def('OR_', '或');
tz_def('GO', '出发');
tz_def('UNITS_OF_RESOURCE', '单位资源');
tz_def('MERCHANT_CARRY', '每个商人可以携带');
tz_def('MERCHANT_COMING', '到来的商人');
tz_def('TRANSPORT_FROM', '运送来自');
tz_def('ARRIVAL_IN', '抵达剩余时间');
tz_def('NO_COORDINATES_SELECTED', '未输入坐标');
tz_def('CANNOT_SEND_RESOURCES', '你不能向本村运送资源');
tz_def('BANNED_CANNOT_SEND_RESOURCES', '玩家已被封禁，你不能向其运送资源。');
tz_def('RESOURCES_NO_SELECTED', '未输入资源');
tz_def('ENTER_COORDINATES', '输入坐标或村庄名称');
tz_def('TOO_FEW_MERCHANTS', '商人不足');
tz_def('OWN_MERCHANTS_ONWAY', '己方商人在途中');
tz_def('MERCHANTS_RETURNING', '商人返回中');
tz_def('TRANSPORT_TO', '运输至');
tz_def('I_AN_SEARCHING', '我寻求');
tz_def('I_AN_OFFERING', '我提供');
tz_def('OFFERS_MARKETPLACE', '市场中的报价');
tz_def('NO_AVAILABLE_OFFERS', '市场中没有报价');
tz_def('OFFERED_TO_ME', '提供<br>给我');
tz_def('WANTED_TO_ME', '我<br>提供');
tz_def('NOT_ENOUGH_MERCHANTS', '商人不足');
tz_def('ACCEP_OFFER', '接受报价');
tz_def('NO_AVALIBLE_OFFERS', '市场上没有可用的报价');
tz_def('SEARCHING', '搜索中');
tz_def('OFFERING', '发出报价');
tz_def('MAX_TIME_TRANSPORT', '运输次数达上限');
tz_def('OWN_ALLIANCE_ONLY', '仅限联盟');
tz_def('INVALID_OFFER', '报价不再可用');
tz_def('INVALID_MERCHANTS_REPETITION', '不可用的商人重复次数');
tz_def('USER_ON_VACATION', '用户正在度假');
tz_def('VACATION_MODE', '假期模式');
tz_def('VACATION_DESC', '如果你打算离开较长一段时间、又不想设置代管人，可以把账号设为假期模式。期间你的账号会停止产出资源、文化点、研究、部队等，也不再收到进攻、支援、掠夺——基本上等于把账号冻结。记住：冻结的是你的 Travian，不是时间。如果你是黄金俱乐部成员，会员资格会在假期期间到期；若开启了自动续费，假期模式会取消自动续费。注意：假期模式最少 2 天，最多 14 天。');
tz_def('VACATION_DESC2', '用假期模式在你离开期间保护你的村庄。<br>假期期间以下操作将不可用：');
tz_def('VAC_OP1', '派出或接收部队');
tz_def('VAC_OP2', '开始新的建造订单');
tz_def('VAC_OP3', '使用市场');
tz_def('VAC_OP4', '训练新部队');
tz_def('VAC_OP5', '加入一个联盟');
tz_def('VAC_OP6', '删除账号');
tz_def('VAC_COND1', '没有正在移动的部队');
tz_def('VAC_COND2', '没有前往其他村庄的部队');
tz_def('VAC_COND3', '没有派往其他村庄支援的部队');
tz_def('VAC_COND4', '没有玩家的部队支援在你的村庄里');
tz_def('VAC_COND5', '没有世界奇观');
tz_def('VAC_COND6', '没有任何宝物');
tz_def('VAC_COND7', '你已不在新手保护期内');
tz_def('VAC_COND8', '陷阱里没有任何部队');
tz_def('VAC_COND9', '你的账号不在注销流程中');
tz_def('NOT_ENOUGH_RESOURCES', '资源不足');
tz_def('OFFER', '报价');
tz_def('SEARCH', '搜索');
tz_def('OWN_OFFERS', '我的报价');
tz_def('ALL', '所有');
tz_def('NPC_TRADE', '资源置换');
tz_def('SUM', '总计');
tz_def('REST', '余下');
tz_def('TRADE_RESOURCES', '交易资源 (第二步');
tz_def('DISTRIBUTE_RESOURCES', '分配资源 (第一步)');
tz_def('OF', 'of');
tz_def('NPC_COMPLETED', '资源置换完成');
tz_def('BACK_BUILDING', '返回建筑');
tz_def('YOU_CAN_NAT_NPC_WW', '在世界奇观村庄中不能进行资源置换。');
tz_def('NPC_TRADING', '资源置换');
tz_def('SEND_RESOURCES', '运送资源');
tz_def('BUY', '购买');
tz_def('TRADE_ROUTES', '贸易路线');
tz_def('DESCRIPTION', '描述');
tz_def('G_DESCR', '总体说明');
tz_def('TIME_LEFT', '剩余时间');
tz_def('START', '开始');
tz_def('NO_TRADE_ROUTES', '没有活跃的贸易路线');
tz_def('TRADE_ROUTE_TO', '贸易路线至');
tz_def('CHECKED', '已选中');
tz_def('DAYS', '天');
tz_def('EXTEND', '延长');
tz_def('EDIT', '编辑');
tz_def('EXTEND_TRADE_ROUTES', '将贸易路线延长 <b>7</b> 天，花费');
tz_def('CREATE_TRADE_ROUTES', '创建新的贸易路线');
tz_def('DELIVERIES', '运送记录');
tz_def('START_TIME_TRADE', '开始时间');
tz_def('CREATE_TRADE_ROUTE', '创建贸易路线');
tz_def('TARGET_VILLAGE', '目标村庄');
tz_def('EDIT_TRADE_ROUTES', '编辑贸易路线');
tz_def('TRADE_ROUTES_DESC', '贸易路线可以让你为商人设定固定路线，他每天会在特定时间走这条线。<br><br>默认有效期为 <b>7</b> 天，但你可以花 ');
tz_def('NPC_TRADE_DESC', '通过 NPC 商人，你可以按自己的意愿重新分配仓库里的资源。<br><br>第一行显示当前库存。第二行可以选择新的分配方案。第三行显示新旧库存的差额。');
tz_def('MARKETPLACE_DESC', '在市场里你可以和其他玩家交易资源。等级越高，单次能运输的资源就越多。');

tz_def('EMBASSY', '大使馆');
tz_def('TAG', '标签');
tz_def('TO_THE_ALLIANCE', '前往联盟');
tz_def('JOIN_ALLIANCE', '加入联盟');
tz_def('REFUSE', '拒绝');
tz_def('ACCEPT', '接受');
tz_def('NO_INVITATIONS', '没有有效的邀请。');
tz_def('NO_CREATE_ALLIANCE', '被封禁的玩家不能创建联盟。');
tz_def('FOUND_ALLIANCE', '创建联盟');
tz_def('EMBASSY_DESC', '大使馆是处理外交事务的场所。大使馆达到 1 级即可加入联盟，达到 3 级即可创建联盟。一个联盟最多可容纳 60 名成员。');

tz_def('BARRACKS', '兵营');
tz_def('QUANTITY', '数量');
tz_def('MAX', '最大');
tz_def('TRAINING', '训练中');
tz_def('FINISHED', '完成');
tz_def('UNIT_FINISHED', '距离下一个单位训练完成');
tz_def('AVAILABLE', '可用');
tz_def('TRAINING_COMMENCE_BARRACKS', '兵营建造完成后才能开始训练。');
tz_def('BARRACKS_DESC', '所有的步兵都在兵营中训练产生。兵营的等级越高，训练步兵的速度越快。');

tz_def('STABLE', '马厩');
tz_def('AVAILABLE_ACADEMY', '没有可训练单位。请先在学院研究。');
tz_def('TRAINING_COMMENCE_STABLE', '马厩建造完成后才能开始训练。');
tz_def('STABLE_DESC', '骑兵在马厩中训练。马厩的等级越高，训练骑兵的速度越快。');

tz_def('WORKSHOP', '攻城武器厂');
tz_def('TRAINING_COMMENCE_WORKSHOP', '攻城武器厂建造完成后才能开始生产攻城武器。');
tz_def('WORKSHOP_DESC', '诸如攻城锤、投石车等的攻城武器在攻城武器厂中生产。攻城武器厂等级越高，攻城武器的生产速度越快。');

tz_def('ACADEMY', '学院');
tz_def('RESEARCH_AVAILABLE', '当前没有可研究的项目。');
tz_def('RESEARCH_COMMENCE_ACADEMY', '当学院建造完成后才能开始研究。');
tz_def('RESEARCH', '研究');
tz_def('EXPAND_WAREHOUSE1', '扩建仓库');
tz_def('EXPAND_GRANARY1', '扩建粮仓');
tz_def('RESEARCH_IN_PROGRESS', '研究<br>进行中');
tz_def('RESEARCHING', '研究中');
tz_def('PREREQUISITES', '先决条件');
tz_def('SHOW_MORE', '显示更多');
tz_def('HIDE_MORE', '隐藏更多');
tz_def('ACADEMY_DESC', '学院里可以研究新的兵种。更好的兵种通常需要更高等级的学院来解锁。');

tz_def('CRANNY', '地窖');
tz_def('CURRENT_HIDDEN_UNITS', '目前可以保护的各类资源:');
tz_def('HIDDEN_UNITS_LEVEL', '保护的资源数量在等级');
tz_def('UNITS', '单位');
tz_def('CRANNY_DESC', '在村庄被攻击时，地窖隐藏的资源可以不被掠夺。');

tz_def('TOWNHALL', '市政厅');
tz_def('CELEBRATIONS_COMMENCE_TOWNHALL', '市政厅建造完成后才可以开始举办庆典。');
tz_def('GREAT_CELEBRATIONS', '大型庆典');
tz_def('CULTURE_POINTS', '文化点数');
tz_def('HOLD', '举办');
tz_def('CELEBRATIONS_IN_PROGRESS', '庆典<br>正在进行中');
tz_def('CELEBRATIONS', '庆典');
tz_def('TOWNHALL_DESC', '你可以在市政厅举办盛大的庆典，获得大量文明点数。市政厅等级越高，举办庆典的时间越短。');

tz_def('RESIDENCE', '行宫');
tz_def('CAPITAL', '这里是你的首都');
tz_def('RESIDENCE_TRAIN_DESC', '你需要10级或20级行宫和三个拓荒者来开辟新村庄。你需要10级或20级行宫和一个参议员、司令官或族长来征服其他村庄。');
tz_def('PRODUCTION_POINTS', '本村的生成速度:');
tz_def('PRODUCTION_ALL_POINTS', '所有村庄的生成速度:');
tz_def('POINTS_DAY', '文化点数每天');
tz_def('VILLAGES_PRODUCED', '你的村庄共计已经生成了');
tz_def('POINTS_NEED', '文化点数。为了开辟或征服新村庄，你需要');
tz_def('POINTS', '文化点数');
tz_def('INHABITANTS', '人口');
tz_def('COORDINATES', '坐标');
tz_def('EXPANSION', '扩张');
tz_def('TRAIN', '训练');
tz_def('DATE', '日期');
tz_def('CONQUERED_BY_VILLAGE', '由本村开辟或征服的村庄');
tz_def('NONE_CONQUERED_BY_VILLAGE', '本村还没有建立或开辟村庄。');
tz_def('RESIDENCE_CULTURE_DESC', '你需要文化点数来扩张你的帝国。文化点数随时间生成，你的建筑物越多、等级越高，生成文化点数的速度就越快。');
tz_def('RESIDENCE_LOYALTY_DESC', '在强攻时，部队中若有参议员、司令官或族长，被攻击的村庄忠诚度就会降低。如果忠诚度降为 0 ，村庄就会加入攻击者的国家。本村当前忠诚度为 ');
tz_def('RESIDENCE_DESC', '行宫是一座小型宫殿，供国王或王后在访问村庄时居住。行宫可以防止敌人征服村庄。');

tz_def('PALACE', '皇宫');
tz_def('PALACE_CONSTRUCTION', '皇宫已在建造中');
tz_def('PALACE_TRAIN_DESC', '你需要10级、15级或20级皇宫和三个拓荒者来开辟新村庄。你需要10级、15级或20级皇宫和一个参议员、司令官或族长来征服其他村庄。');
tz_def('CHANGE_CAPITAL', '迁都');
tz_def('SECURITY_CHANGE_CAPITAL', '你确定要迁都吗?<br><b>该操作不可撤销!</b><br>为了安全起见，你必须输入密码来确认:<br>');
tz_def('PALACE_DESC', '帝国的国王或皇后居住在这座宫殿中。你的王国只能有一座皇宫。你需要皇宫来指定首都的所在。');

tz_def('TREASURY', '宝物库');
tz_def('TREASURY_COMMENCE', '宝物库建造完成后可以查看宝物。');
tz_def('ARTEFACTS_AREA', '你附近的宝物');
tz_def('NO_ARTEFACTS_AREA', '你附近没有宝物。');
tz_def('OWN_ARTEFACTS', '你的宝物');
tz_def('CONQUERED', '已征服');
tz_def('DISTANCE', '距离');
tz_def('EFFECT', '效果');
tz_def('ACCOUNT', '账号');
tz_def('SMALL_ARTEFACTS', '小型宝物');
tz_def('LARGE_ARTEFACTS', '大型宝物');
tz_def('NO_ARTEFACTS', '没有宝物。');
tz_def('ANY_ARTEFACTS', '你没有任何宝物。');
tz_def('OWNER', '所有者');
tz_def('AREA_EFFECT', '作用范围');
tz_def('VILLAGE_EFFECT', '村庄效果');
tz_def('ACCOUNT_EFFECT', '账号效果');
tz_def('UNIQUE_EFFECT', '独特效果');
tz_def('REQUIRED_LEVEL', '等级要求');
tz_def('TIME_CONQUER', '征服时间');
tz_def('TIME_ACTIVATION', '激活时间');
tz_def('NEXT_EFFECT', ' 下一个效果');
tz_def('FORMER_OWNER', '曾经的所有者');
tz_def('BUILDING_STRONGER', '建筑强度提升');
tz_def('BUILDING_WEAKER', '建筑强度下降');
tz_def('TROOPS_FASTER', '部队加速');
tz_def('TROOPS_SLOWEST', '部队减速');
tz_def('SPIES_INCREASE', '侦察力提升');
tz_def('SPIES_DECRESE', '侦察力下降');
tz_def('CONSUME_LESS', '所有部队粮耗降低');
tz_def('CONSUME_HIGH', '所有部队粮耗升高');
tz_def('TROOPS_MAKE_FASTER', '训练加速');
tz_def('TROOPS_MAKE_SLOWEST', '训练减速');
tz_def('YOU_CONSTRUCT', '你可以建造 ');
tz_def('CRANNY_INCREASED', '地窖容量增加');
tz_def('CRANNY_DECRESE', '地窖容量减少');
tz_def('WW_BUILDING_PLAN', '你可以建造世界奇观');
tz_def('NO_WW', '当前没有世界奇观');
tz_def('NO_PREVIOUS_OWNERS', '没有前任主人。');
tz_def('TREASURY_DESC', '宝物库用于存放宝物，每座宝物库同时只能存放一件。存放小型宝物需要 10 级宝物库，存放大型宝物需要 20 级宝物库。');

tz_def('TRADEOFFICE', '交易所');
tz_def('CURRENT_MERCHANT', '当前商人运载量:');
tz_def('MERCHANT_LEVEL', '商人运载量在等级');
tz_def('TRADEOFFICE_DESC', '商人在交易所可以获得更大的马车和更好的马。交易所等级越高，你的商人可以运送的资源越多。');

tz_def('GREATBARRACKS', '大兵营');
tz_def('TRAINING_COMMENCE_GREATBARRACKS', '大兵营建造完成后才能开始训练。');
tz_def('GREATBARRACKS_DESC', '步兵在大兵营中训练。兵营等级越高，部队训练越快。');

tz_def('GREATSTABLE', '大马厩');
tz_def('TRAINING_COMMENCE_GREATSTABLE', '大马厩建造完成后才能开始训练。');
tz_def('GREATSTABLE_DESC', '骑兵在大马厩中训练。等级越高，部队训练越快。');

tz_def('CITYWALL', '城墙');
tz_def('DEFENCE_NOW', '当前防御加成:');
tz_def('DEFENCE_LEVEL', '防御加成在等级');
tz_def('CITYWALL_DESC', '建造城墙可以保护你的村庄，你的士兵可以依托城墙更好地抵御外敌。城墙等级越高，防御加成越高。');

tz_def('EARTHWALL', '土墙');
tz_def('EARTHWALL_DESC', '建造土墙可以保护你的村庄，因为你的士兵可以依托土墙更好地抵御外敌。土墙等级越高，防御加成越高。');

tz_def('PALISADE', '木栅栏');
tz_def('PALISADE_DESC', '建造木栅栏可以保护你的村庄，因为你的士兵可以依托木栅栏更好地抵御外敌。木栅栏等级越高，防御加成越高。');

tz_def('STONEMASON', '石匠小屋');
tz_def('CURRENT_STABILITY', '当前耐久度加成:');
tz_def('STABILITY_LEVEL', '耐久度加成在等级');
tz_def('STONEMASON_DESC', '石匠是强化建筑的大师。石匠小屋等级越高，村庄建筑的耐久度越高。');

tz_def('BREWERY', '酿酒厂');
tz_def('CURRENT_BONUS', '当前加成:');
tz_def('BONUS_LEVEL', '加成在等级');
tz_def('BREWERY_DESC', '美味的蜂蜜酒……咕嘟咕嘟咕嘟……');

tz_def('TRAPPER', '陷阱机');
tz_def('CURRENT_TRAPS', '当前最大陷阱容量:');
tz_def('TRAPS_LEVEL', '最大陷阱容量在');
tz_def('TRAPS', '陷阱');
tz_def('TRAP', '陷阱');
tz_def('CURRENT_HAVE', '你目前拥有');
tz_def('WHICH_OCCUPIED', '被俘获');
tz_def('TRAINING_COMMENCE_TRAPPER', '陷阱机建造完成后才能制作陷阱。');
tz_def('TRAPPER_DESC', '陷阱机通过隐藏的陷阱来保护你的村庄。被陷阱捕获的敌人将无力攻击你的村庄。');

tz_def('HEROSMANSION', '英雄殿堂');
tz_def('HERO_READY', '距离英雄就绪 ');
tz_def('NAME_CHANGED', '英雄名称已更改');
tz_def('NOT_UNITS', '不可用的单位');
tz_def('NOT', '不 ');
tz_def('TRAIN_HERO', '训练新的英雄');
tz_def('REVIVE', '重生');
tz_def('OASES', '绿洲');
tz_def('DELETE', '删除');
tz_def('RESOURCES', '资源');
tz_def('OFFENCE', '个体攻击力');
tz_def('DEFENCE', '个体防御力');
tz_def('OFF_BONUS', '全军攻击加成');
tz_def('DEF_BONUS', '全军防御加成');
tz_def('REGENERATION', '恢复速度');
tz_def('DAY', '天');
tz_def('EXPERIENCE', '经验值');
tz_def('YOU_CAN', '你可以 ');
tz_def('RESET', '重置');
tz_def('YOUR_POINT_UNTIL', ' 你的点数，直到等级达到 ');
tz_def('OR_LOWER', ' !');
tz_def('YOUR_HERO_HAS', '你的英雄拥有 ');
tz_def('OF_HIT_POINTS', '点生命值');
tz_def('ERROR_NAME_SHORT', '错误: 名称太短');
tz_def('HEROSMANSION_DESC', ' 在英雄殿堂，你可以训练你的英雄。英雄殿堂等级到达10、15和20时分别可以多攻占一片村庄附近的绿洲。');

tz_def('GREATWAREHOUSE', '大仓库');
tz_def('GREATWAREHOUSE_DESC', '木材、黏土和铁存放在仓库里。大仓库空间更大，而且比普通仓库更干燥、更安全。');

tz_def('GREATGRANARY', '大粮仓');
tz_def('GREATGRANARY_DESC', '农场产出的粮食存放在谷仓里。大谷仓空间更大，而且比普通谷仓更干燥、更安全。');

tz_def('WONDER', '世界奇观');
tz_def('WORLD_WONDER', '世界奇观');
tz_def('WONDER_DESC', '世界奇观是帝国强大和繁荣的丰碑，是赢得游戏的目标。世界奇观每提升一级都需要耗费不计其数的资源。');
tz_def('WORLD_WONDER_CHANGE_NAME', '你需要建造一级世界奇观才能更改它的名称');
tz_def('WORLD_WONDER_NAME', '世界奇观名称');
tz_def('WORLD_WONDER_NOTCHANGE_NAME', '世界奇观10级之后不能再更改名称');
tz_def('WORLD_WONDER_NAME_CHANGED', '名称已更改');

tz_def('HORSEDRINKING', '饮马槽');
tz_def('HORSEDRINKING_DESC', '饮马槽是罗马人加快骑兵训练速度、降低骑兵粮耗的独特技术。');

tz_def('GREATWORKSHOP', '大攻城武器厂');
tz_def('TRAINING_COMMENCE_GREATWORKSHOP', '大工坊建成后即可开始训练。');
tz_def('GREATWORKSHOP_DESC', '投石机、冲车等攻城器械在大工坊中建造。等级越高，单位生产越快。');

tz_def('BUILDING_MAX_LEVEL_UNDER', '建筑正在升级至最高等级');
tz_def('BUILDING_BEING_DEMOLISHED', '建筑正在被拆除');
tz_def('COSTS_UPGRADING_LEVEL', '消耗下列资源</b> 以升至等级');
tz_def('WORKERS_ALREADY_WORK', '工人已经在工作中。');
tz_def('CONSTRUCTING_MASTER_BUILDER', '令建筑大师等待建造 ');
tz_def('COSTS', '消耗');
tz_def('WORKERS_ALREADY_WORK_WAITING', '工人已经在工作中。 (加入建造队列)');
tz_def('ENOUGH_FOOD_EXPAND_CROPLAND', '粮食产量不足，请先扩建农田。');
tz_def('UPGRADE_WAREHOUSE', '升级仓库');
tz_def('UPGRADE_GRANARY', '升级粮仓');
tz_def('YOUR_CROP_NEGATIVE', '你的粮食产量为负，你不可能达到所需的资源。');
tz_def('UPGRADE_LEVEL', '升至等级 ');
tz_def('WAITING', '(等待队列)');
tz_def('NEED_WWCONSTRUCTION_PLAN', '需要世界奇观蓝图');
tz_def('NEED_MORE_WWCONSTRUCTION_PLAN', '需要更多世界奇观蓝图');
tz_def('CONSTRUCT_NEW_BUILDING', '建造新建筑');
tz_def('SHOWSOON_AVAILABLE_BUILDINGS', '显示即将可用的建筑');
tz_def('HIDESOON_AVAILABLE_BUILDINGS', '隐藏即将可用的建筑');

// gold plus
tz_def('GOLD_SHOP', '黄金商店');
tz_def('PACKAGE_A', '套餐 A');
tz_def('PACKAGE_B', '套餐 B');
tz_def('PACKAGE_C', '套餐 C');
tz_def('PACKAGE_D', '套餐 D');
tz_def('PACKAGE_E', '套餐 E');
tz_def('PAYMENT_METHOD', '支付方式');
tz_def('PACKAGES_NOT_REFUND', '所有套餐均不退款');
tz_def('PLUS_FUNC', 'Plus 功能');
tz_def('REMAINING', '剩余');
tz_def('MINS', '分钟');
tz_def('ACTIVATE', '开通');
tz_def('TOO_LITTLE_GOLD', '黄金不足');
tz_def('GOLD_ON', '已启用'); // "attack on" and "gold feature on" can be not the same in different languages
tz_def('NPC', 'NPC');
tz_def('NO_GOLD', '你目前没有黄金');
tz_def('GOLD_CLUB', '黄金俱乐部');
tz_def('NOW', '立即');
tz_def('NPC_TRADE_GOLD', '与 NPC 商人交易');
tz_def('COMPLETE_CONSTRUCTION_R_GOLD', '立即完成此村庄的建造订单和研究（宫殿与官邸除外）');
tz_def('FOR_GAME_SERVER', '整个赛季');
tz_def('HAVE_NO_INVITED', '你还没有邀请过任何新玩家');
tz_def('INVITE_FRIENDS_GOLD', '邀请好友，赚取免费黄金');
tz_def('NEED_MORE_GOLD', '你需要更多黄金');
tz_def('ADD_PLUS_FAIL', 'Plus 操作失败');
tz_def('ADD_BONUS_LUMBER_FAIL', '木材加成操作失败');
tz_def('ADD_BONUS_CLAY_FAIL', '黏土加成操作失败');
tz_def('ADD_BONUS_IRON_FAIL', '铁加成操作失败');
tz_def('ADD_BONUS_CROP_FAIL', '粮食加成操作失败');
tz_def('SELECT_GOLD_OPTION', '请选择你要开通或延长的选项');
tz_def('GET_NOW', '立即领取');
tz_def('BUY_NOW', '立即购买');
tz_def('SELECT_REWARD', '选择奖励');
tz_def('VIP_ACCOUNT', 'VIP 账号');
tz_def('USER_NOT_EXISTS', '你输入的账号不存在');
tz_def('STATUS_UPDATED', '你的状态已更新');

// profile
tz_def('PREFERENCES', '偏好设置');
tz_def('VACATION', '假期');
tz_def('ACTIVATE_VACATION', '想要开启假期模式吗');
tz_def('GRAPH_PACK', '图形包');
tz_def('PLAYER_PROFILE', '玩家资料');
tz_def('CHANGE_PASSWORD', '修改密码');
tz_def('OLD_PASSWORD', '旧密码');
tz_def('NEW_PASSWORD', '新密码');
tz_def('CHANGE_EMAIL', '修改邮箱');
tz_def('CHANGE_EMAIL2', '请输入你的旧邮箱和新邮箱。两个邮箱都会收到一段验证码，你需要把它们填在这里。');
tz_def('OLD_EMAIL', '旧邮箱');
tz_def('NEW_EMAIL', '新邮箱');
tz_def('ACCOUNT_SITTERS', '账号代管人');
tz_def('ACCOUNT_SITTERS2', '代管人可以使用你的用户名和他/她自己的密码登录你的账号。你最多可以设置两名代管人');
tz_def('SITTER_NAME', '代管人名称');
tz_def('NO_SITTERS', '你没有代管人');
tz_def('RM_SITTER', '移除代管人');
tz_def('YOU_ARE_SITTER', '你已被设为以下账号的代管人。点击红色 X 可以取消。');
tz_def('DELETE_ACCOUNT', '删除账号');
tz_def('DELETE_ACCOUNT2', '你可以在这里删除账号。启动注销后需要三天完成，你可以在头 24 小时内撤销此操作。');
tz_def('YES', '是');
tz_def('NO', 'No');
tz_def('CONFIRM_W_PASS', '用密码确认');
tz_def('MEDALS', '勋章');
tz_def('PLAYER_HAS', 'This player has'); // bird 1
tz_def('HOURS_OF_BG_PROT', 'hours of beginners protection left'); // bird 1
tz_def('PLAYER_WAS_REG_ON', 'This player registered his account on'); // bird 2
tz_def('NATARS_ACC', 'Official Natar account'); // natars
tz_def('WW_V_M', 'Official World Wonder Village'); // WW Village
tz_def('ROMAN_T_M', 'The Romans : Because of its high level of social and technological development the Romans are masters at building and its coordination. Also, their troops are part of the elite in Travian. They are very balanced and useful in attacking and defending'); // roman tribe medal
tz_def('TEUTON_T_M', 'The Teutons : The Teutons are the most aggressive tribe. Their troops are notorious and feared for their rage and frenzy when they attack. They move around as a plundering horde, not even afraid of death'); // teuton tribe medal
tz_def('GAUL_T_M', 'The Gauls : The Gauls are the most peaceful of all three tribes in Travian. Their troops are trained for an excellent defence, but their ability to attack can still compete with the other two tribes. The Gauls are born riders and their horses are famous for their speed. This means that their riders can hit the enemy exactly where they can cause the most damage and swiftly take care of them'); // gaul tribe medal
tz_def('ADMIN_M', 'Official Server Administrator');
tz_def('MH_M', '官方服务器全局 Multihunter');
tz_def('MH_M2', 'Multihunter 是 Travian 的官方职位，主要负责在服务器内执行 Travian 规则。所有 Multihunter 都使用名为 Multihunter 的账号，唯一的村庄位于 (0|0)。Multihunter 不得在其任职的服务器上游戏，但可以在其他服务器作为活跃玩家。');
tz_def('NATURE_M2', '大自然的部队是栖息在无主绿洲中的动物。你可以用战斗模拟器判断自己是否有足够的兵力打赢想占领的绿洲，但记住绿洲只能掠夺。注意：熊以上的所有动物都能在单挑中击败同级最强的 Travian 部队。');
tz_def('TASKMASTER_M', '任务大师账号');
tz_def('VETERAN_P', '资深玩家');
tz_def('VETERAN_3_M', '游玩 Travian 3 年获得的勋章');
tz_def('VETERAN_5_M', '游玩 Travian 5 年获得的勋章');
tz_def('VETERAN_10_M', '游玩 Travian 10 年获得的勋章');
tz_def('ATT_W_M', '本周攻击榜');
tz_def('DEF_W_M', '本周防守榜');
tz_def('POP_W_M', '本周人口攀升榜');
tz_def('ROB_W_M', '本周掠夺榜');
tz_def('CLIMB_W_M', '本周排名攀升榜');
tz_def('ATT_DEF_10_W_M', '获得此勋章，表示你同时进入了本周攻击榜与防守榜的前 10 名。');
tz_def('ATT_3_W_M', '获得此勋章，表示你进入了本周攻击榜前 3 名。');
tz_def('DEF_3_W_M', '获得此勋章，表示你进入了本周防守榜前 3 名。');
tz_def('POP_3_W_M', '获得此勋章，表示你进入了本周人口攀升榜前 3 名。');
tz_def('ROB_3_W_M', '获得此勋章，表示你进入了本周掠夺榜前 3 名。');
tz_def('CLIMB_3_W_M', '获得此勋章，表示你进入了本周排名攀升榜前 3 名。');
tz_def('ATT_10_W_M', '获得此勋章，表示你进入了本周攻击榜前 10 名。');
tz_def('DEF_10_W_M', '获得此勋章，表示你进入了本周防守榜前 10 名。');
tz_def('POP_10_W_M', '获得此勋章，表示你进入了本周人口攀升榜前 10 名。');
tz_def('ROB_10_W_M', '获得此勋章，表示你进入了本周掠夺榜前 10 名。');
tz_def('CLIMB_10_W_M', '获得此勋章，表示你进入了本周排名攀升榜前 10 名。');
tz_def('RECEIVED_IN_W', '本周获得');
tz_def('POINTS_M', '点数');
tz_def('RANKS', '排名');
tz_def('WEEK', '周');
tz_def('CATEGORY', '类别');
tz_def('RANK', '名次');
tz_def('BB_CODE', 'BB 代码');
tz_def('IN_ROW', '连续');
tz_def('ADMIN1', 'Administrator');
tz_def('MULTIH1', 'Multihunter');
tz_def('PLAYER_ADMIN', '该玩家是管理员');
tz_def('PLAYER_MH', '该玩家是 Multihunter');
tz_def('PLAYER_BANNED', '该玩家已被封禁');
tz_def('PLAYER_VACATION', '该玩家正在假期模式');
tz_def('BANNED', '已封禁');
tz_def('GENDER', '性别');
tz_def('GENDER0', 'n/a');
tz_def('MALE0', 'm');
tz_def('MALE', '男');
tz_def('FEMALE0', 'f');
tz_def('FEMALE', '女');
tz_def('LOCATION', '所在地');
tz_def('DIRECT_LINKS', '直接链接');
tz_def('NUMBER0', 'No');
tz_def('LINK_NAME', '链接名称');
tz_def('LINK_TARGET', '链接目标');
tz_def('AUTO_COMPL', '自动补全');
tz_def('AUTO_COMPL2', '用于集结点和市场');
tz_def('OWN_VILLAGES', '自己的村庄');
tz_def('VILLAGES_NEAR', '周边的村庄');
tz_def('VILLAGES_ALLI_PLAYERS', '联盟成员的村庄');
tz_def('REPORT_FILTER', '战报筛选');
tz_def('NO_REPORTS_TO_OWN', '没有发往本村的运输战报');
tz_def('NO_REPORTS_TO_OTH', '没有发往外村的运输战报');
tz_def('NO_REPORTS_FROM_OTH', '没有来自外村的运输战报');
tz_def('CHANGE_PROFILE', '修改资料');
tz_def('WRITE_MESSAGE', '写消息');
tz_def('REPORT_PLAYER', '举报玩家');
tz_def('ARTEFACT1', '宝物');
tz_def('WoW1', '世界奇观');
tz_def('VILLAGE_NAME', '村庄名称');
tz_def('BDAY', '生日');
tz_def('CONDITIONS', '条件');
tz_def('TIME_PREF', '时间偏好');
tz_def('TIME_ZONES_DESC', '在这里可以更改 Travian 显示的时间，以匹配你的时区');
tz_def('TIME_ZONE_L1', 'Europe');
tz_def('TIME_ZONE_L2', 'UK');
tz_def('TIME_ZONE_L3', 'Turkey');
tz_def('TIME_ZONE_L4', 'Asia/Kolkata');
tz_def('TIME_ZONE_L5', 'Asia/Bangkok');
tz_def('TIME_ZONE_L6', 'USA/New York');
tz_def('TIME_ZONE_L7', 'USA/Chicago');
tz_def('TIME_ZONE_L8', 'New Zealand');
tz_def('MONTH1', '1月');
tz_def('MONTH2', '2月');
tz_def('MONTH3', '3月');
tz_def('MONTH4', '4月');
tz_def('MONTH5', '5月');
tz_def('MONTH6', '6月');
tz_def('MONTH7', '7月');
tz_def('MONTH8', '8月');
tz_def('MONTH9', '9月');
tz_def('MONTH10', '10月');
tz_def('MONTH11', '11月');
tz_def('MONTH12', '12月');

//artefact
tz_def('ARCHITECTS_DESC', '作用范围内所有建筑更坚固。这意味着你需要更多投石机，才能摧毁受此宝物保护的建筑。');
tz_def('ARCHITECTS_SMALL', '建筑师的些许秘密');
tz_def('ARCHITECTS_SMALLVILLAGE', '钻石凿刀');
tz_def('ARCHITECTS_LARGE', '建筑师的伟大秘密');
tz_def('ARCHITECTS_LARGEVILLAGE', '巨型大理石锤');
tz_def('ARCHITECTS_UNIQUE', '建筑师的独门秘密');
tz_def('ARCHITECTS_UNIQUEVILLAGE', '赫蒙卷轴');
tz_def('HASTE_DESC', '作用范围内的所有部队移动更快。');
tz_def('HASTE_SMALL', '泰坦巨神之靴（小）');
tz_def('HASTE_SMALLVILLAGE', '蛋白石马蹄铁');
tz_def('HASTE_LARGE', '泰坦巨神之靴（大）');
tz_def('HASTE_LARGEVILLAGE', '黄金战车');
tz_def('HASTE_UNIQUE', '独特的泰坦之靴');
tz_def('HASTE_UNIQUEVILLAGE', '斐迪庇第斯凉鞋');
tz_def('EYESIGHT_DESC', '所有侦察兵（斥候、探路者和传令骑兵）的侦察能力都会提升。此外，此宝物的所有版本都能让你看到来袭部队的<b>类型</b>，但看不到数量。');
tz_def('EYESIGHT_SMALL', '雄鹰的敏锐目光');
tz_def('EYESIGHT_SMALLVILLAGE', '老鼠的故事');
tz_def('EYESIGHT_LARGE', '雄鹰的锐利目光');
tz_def('EYESIGHT_LARGEVILLAGE', '将军的信');
tz_def('EYESIGHT_UNIQUE', '雄鹰的超凡目光');
tz_def('EYESIGHT_UNIQUEVILLAGE', '孙子兵法手记');
tz_def('DIET_DESC', '宝物作用范围内的所有部队消耗更少的小麦，从而得以维持更大规模的军队。');
tz_def('DIET_SMALL', '轻度饮食控制');
tz_def('DIET_SMALLVILLAGE', '银质托盘');
tz_def('DIET_LARGE', '严格的饮食控制');
tz_def('DIET_LARGEVILLAGE', '神圣猎弓');
tz_def('DIET_UNIQUE', '独特的饮食控制');
tz_def('DIET_UNIQUEVILLAGE', '亚瑟王圣杯');
tz_def('ACADEMIC_DESC', '在宝物作用范围内，部队训练速度提升一定百分比。');
tz_def('ACADEMIC_SMALL', '教官的略微天赋');
tz_def('ACADEMIC_SMALLVILLAGE', '士兵的誓言抄本');
tz_def('ACADEMIC_LARGE', '教官的卓越天赋');
tz_def('ACADEMIC_LARGEVILLAGE', '宣战书');
tz_def('ACADEMIC_UNIQUE', '教官的独一无二天赋');
tz_def('ACADEMIC_UNIQUEVILLAGE', '亚历山大大帝回忆录');
tz_def('STORAGE_DESC', '凭这张建筑图纸，你可以在拥有该宝物的村庄（或视宝物而定，整个账号）建造大谷仓或大仓库。只要持有该宝物，你就能建造并升级这些建筑。');
tz_def('STORAGE_SMALL', '小储存总规划');
tz_def('STORAGE_SMALLVILLAGE', '建筑师草图');
tz_def('STORAGE_LARGE', '大储存总规划');
tz_def('STORAGE_LARGEVILLAGE', '巴比伦石板');
tz_def('CONFUSION_DESC', '每种宝物都会提升一定量的地窖容量。投石机在此宝物作用范围内只能随机轰击村庄。例外：世界奇观始终可以被锁定，宝箱也始终可以被锁定（唯一宝物除外）。瞄准资源田时只能随机命中某块资源田，瞄准建筑时只能随机命中某座建筑。');
tz_def('CONFUSION_SMALL', '对手的轻微混乱');
tz_def('CONFUSION_SMALLVILLAGE', '隐秘洞窟地图');
tz_def('CONFUSION_LARGE', '对手的重大混乱');
tz_def('CONFUSION_LARGEVILLAGE', '无底行囊');
tz_def('CONFUSION_UNIQUE', '对手的独特混乱');
tz_def('CONFUSION_UNIQUEVILLAGE', '特洛伊木马');
tz_def('FOOL_DESC', '每 24 小时触发一个随机效果、加成或惩罚（除大仓库、大谷仓和世界奇观图纸外均有可能）。效果与作用范围每 24 小时都会改变。唯一宝物永远只产生正面加成。');
tz_def('FOOL_SMALL', '愚者宝物');
tz_def('FOOL_SMALLVILLAGE', '恶作剧吊坠');
tz_def('FOOL_UNIQUE', '独特的愚者宝物');
tz_def('FOOL_UNIQUEVILLAGE', '禁忌手稿');
tz_def('WWVILLAGE', '世界奇观村');
tz_def('ARTEFACT', '<h1><b>Natars Artefacts</b></h1>

Whispering rumors echo through the villages, sharing legends told only by the best storytellers. It refers to NATARS, the most feared warrior of the TRAVIAN world. Their killing is the dream of any hero, the purpose of any fighter. No one knows how NATARS got to get such power, and their warriors so cruel. Determined to discover the source of the NATARS power, the fighters send a group of elite spies to spy them. I do not go through many hours and come back with fear in their eyes and balancing fantastic theories: it seems that the natural power comes from the mysterious objects they call artefacts that they stole from our ancestors. Try to steal the artefacts of her, and you can control their power.

<img src="/img/x.gif" class="ArtefactsAnnouncement">

The time has come for claiming artefacts. Collaborate with your alliance and bring your worriors to get these wanted objects. However, NATARS will not give up without war to the artefacts ... nor your enemies. If you are successful in retrieving artefacts and you will be able to reject enemies, you will be able to collect the rewards. Your buildings will become incredibly strong and mightest, and the troops will be much faster and will consume less food. Capture the artefacts, bring glory over your empire and become new legends for your followers.

To steal one, the following things must happen:

1. You must attack the village (NO Raid!)
2. WIN the Attack
3. Destroy the treasury
4. An empty treasury level 10 for SMALL ARTEFACTS and level 20 for LARGE ARTEFACT must be in the village where that attack came from
5. Have a hero in an attack

If not, the next attack on that village, winning with a hero and empty treasury will take the artefact.

To build a WW, you must own a plan yourself (you = the WW village owner) from lvl 0 to 50, from 51 to 100 you need an additional plan in your alliance! Two plans in the WW village account would not work!

The construction plans are conquerable immediately when they appear to the server. 

There will be a countdown in game, showing the exact time of the release, 5 days prior to the launch. ');

//WW Village Release Message
tz_def('WWVILLAGEMSG', '<h1><b>Wonder of the World Villages</b></h1>

Countless days have passed since the first battles upon the walls of the cursed villages of the Dread Natars, many armies of both the free ones and the Natarian empire struggled and died before the walls of the many strongholds from which the Natars had once ruled all creation. Now with the dust settled and a relative calm having settled in, armies began to count their losses and collect their dead, the stench of combat still lingering in the night air, a smell of a slaughter unforgettable in its extent and brutality yet soon to be dwarfed by yet others. The largest armies of the free ones and the Dread Natars were marshalling for yet another renewed assault upon the coveted former strongholds of the Natarian Empire.
Soon scouts arrived telling of a most awesome sight and a chilling reminder, a dread army of an unfathomable size had been spotted marshalling at the end of the world, the Natarian capital, a force so great and unstoppable that the dust from their march would choke off all light, a force so brutal and ruthless that it would crush all hope. The free people knew that they had to race now, race against time and the endless hordes of the Natarian Empire to raise a Wonder of the World to restore the world to peace and vanquish the Natarian threat.
But to raise such a great Wonder would be no easy task, one would need construction plans created in the distant past, plans of such an arcane nature that even the very wisest of sages knew not their contents or locations.
Tens of thousands of scouts roamed across all existence searching in vain for these mystical plans, looking in all places but the dreaded Natarian Capital, yet could not find them. Today however, they return bearing good news, they return baring the locations of the plans, hidden by the armies of the Natars inside secret strongholds constructed to be hidden from the eyes of man.
Now begins the final stretch, when the greatest armies of the Free people and the Natars will clash across the world for the fate of all that lies under heaven. This is the war that will echo across the eons, this is your war, and here you shall etch your name across history, here you shall become legend.

<img src="/img/x.gif" class="WWVillagesAnnouncement" title="'.WWVILLAGE.'" alt="'.WWVILLAGE.'">

To conquer one, the following things must happen:

1. You must attack the village (NO Raid!)
2. WIN the Attack
3. Destroy the RESIDENCE
4. You must decrease the loyalty to 0 with : SENATORS , CHIEF , CHIEFTAIN
5. You must have enough culture points to conquer the village

If not, the next attack on that village, winning with a SENATORS , CHIEF , CHIEFTAIN and empty slots in RESIDENCE/PALACE will take the village.

To build a WW, you must own a plan yourself (you = the WW village owner) from lvl 0 to 50, from 51 to 100 you need an additional plan in your alliance! Two plans in the WW village account would not work!

The construction plans are conquerable immediately when they appear to the server. 

There will be a countdown in game, showing the exact time of the release, '.(5 / SPEED).' days prior to the launch. ');

//Building Plans
tz_def('WILL_SPAWN_IN', '刷新位置：');
tz_def('PLAN', '远古建筑图纸');
tz_def('PLANVILLAGE', '世界奇观图纸');
tz_def('PLAN_DESC', '凭这张远古建筑图纸，你可以把世界奇观升到 50 级。要继续升级，你的联盟必须至少持有两张图纸。');
tz_def('PLAN_INFO', '<h1><b>World Wonder Construction Plans</b></h1>


Many moons ago the tribes of Travian were surprised by the unforeseen return of the Natars. This tribe from immemorial times surpassing all in wisdom, might and glory was about to trouble the free ones again. Thus they put all their efforts in preparing a last war against the Natars and vanquishing them forever. Many thought about the so-called &#39;Wonders of the World&#39;, a construction of many legends, as the only solution. It was told that it would render anyone invincible once completed. Ultimately making the constructors the rulers and conquerors of all known Travian. 

However, it was also told that one would need construction plans to construct such a building. Due to this fact, the architects devised cunning plans about how to store these safely. After a while, one could see temple-like buildings in many a city and metropolis - the Treasure Chambers (Treasuries). 

Sadly, no one - not even the wise and well versed - knew where to find these construction plans. The harder people tried to locate them, the more it seemed as if they where only legends. 

Today, however, this last secret will be revealed. Deprivations and endeavors of the past will not have been in vain, as today scouts of several tribes have successfully obtained the whereabouts of the construction plans. Well guarded by the Natars, they lie hidden in several oases to be found all over Travian. Only the most valiant heroes will be able to secure such a plan and bring it home safely so that the construction can begin. 

In the end, we will see whether the free tribes of Travian can once again outwit the Natars and vanquish them once and for all. Do not be so foolish as to assume that the Natars will leave without a fight, though!

<img src="/img/x.gif" class="WWBuildingPlansAnnouncement" title="'.PLAN.'" alt="'.PLAN.'">

To steal a set of Construction Plans from the Natars, the following things must happen:
- You must Attack the village (NOT Raid!)
- You must WIN the Attack
- You must DESTROY the Treasure Chamber (Treasury)
- Your Hero MUST be in that attack, as he is the only one who may carry the Construction Plans
- An empty level 10 Treasure Chamber (Treasury) MUST be in the village where that attack came from
NOTE: If the above criteria is not met during the attack, the next attack on that village which does meet the above criteria will take the Construction Plans.



To build a Treasure Chamber (Treasury), you will need a Main Building level 10 and the village MUST NOT be  contain a World Wonder.

To build a World Wonder, you must own the Construction Plans yourself (you = the World Wonder Village Owner) from level 0 to 50, and then from level 51 to 100 you will need an additional set of Construction Plans in your Alliance! Two sets of Construction Plans in the World Wonder Village Account will not work!');

//Admin setting - Admin/Templates/config.tpl & editServerSet.tpl
tz_def('EDIT_BACK', '返回');
tz_def('SERV_CONFIG', '服务器配置');
tz_def('SERV_SETT', '服务器设置');
tz_def('EDIT_SERV_SETT', '编辑服务器设置');
tz_def('SERV_VARIABLE', '变量');
tz_def('SERV_VALUE', '值');
tz_def('CONF_SERV_NAME', '服务器名称');
tz_def('CONF_SERV_NAME_TOOLTIP', '游戏服务器对玩家显示的名称。');
tz_def('CONF_SERV_STARTED', '开服时间');
tz_def('CONF_SERV_STARTED_TOOLTIP', '游戏世界开始运行的时间，安装后不可更改。');
tz_def('CONF_SERV_TIMEZONE', '服务器时区');
tz_def('CONF_SERV_TIMEZONE_TOOLTIP', '游戏服务器使用的时区。');
tz_def('CONF_SERV_LANG', '默认语言');
tz_def('CONF_SERV_LANG_TOOLTIP', '管理面板和新玩家默认使用的界面语言。');
tz_def('CONF_SERV_SERVSPEED', '服务器速度');
tz_def('CONF_SERV_SERVSPEED_TOOLTIP', '倍率越高，建造、研究、装备升级和训练越快，各资源的时产也越高。');
tz_def('CONF_SERV_TROOPSPEED', '部队移动速度');
tz_def('CONF_SERV_TROOPSPEED_TOOLTIP', '倍率越高，部队在地图上移动得越快。');
tz_def('CONF_SERV_EVASIONSPEED', '闪避返程时间');
tz_def('CONF_SERV_EVASIONSPEED_TOOLTIP', '部队躲避攻击后返回村庄所需的时间。');
tz_def('CONF_SERV_STORMULTIPLER', '仓储容量倍率');
tz_def('CONF_SERV_STORMULTIPLER_TOOLTIP', '倍率为 1 时，满级仓库可存放每种资源 80,000 单位；倍率为 2 时为 160,000。无主绿洲每种资源的储量上限也按此倍率调整，基础值为 800。');
tz_def('CONF_SERV_TRADCAPACITY', '商人运量倍率');
tz_def('CONF_SERV_TRADCAPACITY_TOOLTIP', '倍率为 1 时，罗马、高卢和条顿商人的基础运量分别为 500、750 和 1,000；倍率为 2 时运量翻倍。');
tz_def('CONF_SERV_CRANCAPACITY', '地窖容量倍率');
tz_def('CONF_SERV_CRANCAPACITY_TOOLTIP', '倍率为 1 时，罗马和条顿地窖可保护 1,000 单位资源，高卢为 2,000；倍率为 2 时容量翻倍。');
tz_def('CONF_SERV_TRAPCAPACITY', '陷阱容量倍率');
tz_def('CONF_SERV_TRAPCAPACITY_TOOLTIP', '倍率为 1 时，20 级高卢陷阱机可容纳 400 个陷阱；倍率为 2 时为 800。');
tz_def('CONF_SERV_NATUNITSMULTIPLIER', '纳塔驻军倍率');
tz_def('CONF_SERV_NATUNITSMULTIPLIER_TOOLTIP', '调整神器村和世界奇观村里的纳塔驻军数量。');
tz_def('CONF_SERV_NATARS_SPAWN_TIME', '纳塔与神器出现时间');
tz_def('CONF_SERV_NATARS_SPAWN_TIME_TOOLTIP', '从开服到纳塔和神器出现的天数。');
tz_def('CONF_SERV_NATARS_WW_SPAWN_TIME', '世界奇观村出现时间');
tz_def('CONF_SERV_NATARS_WW_SPAWN_TIME_TOOLTIP', '从开服到世界奇观村出现的天数。');
tz_def('CONF_SERV_NATARS_WW_BUILDING_PLAN_SPAWN_TIME', '奇观建造图纸出现时间');
tz_def('CONF_SERV_NATARS_WW_BUILDING_PLAN_SPAWN_TIME_TOOLTIP', '从开服到世界奇观建造图纸出现的天数。');
tz_def('CONF_SERV_MAPSIZE', '地图大小');
tz_def('CONF_SERV_MAPSIZE_TOOLTIP', '游戏世界的地图尺寸，安装后不可更改。');
tz_def('CONF_SERV_VILLEXPSPEED', '村庄扩张速度');
tz_def('CONF_SERV_VILLEXPSPEED_TOOLTIP', '扩张速度越慢，建立新村所需文化点越多；速度越快，所需文化点越少。');
tz_def('CONF_SERV_BEGINPROTECT', '新手保护期');
tz_def('CONF_SERV_BEGINPROTECT_TOOLTIP', '新玩家村庄在此期间免受攻击。');
tz_def('CONF_SERV_REGOPEN', '开放注册');
tz_def('CONF_SERV_REGOPEN_TOOLTIP', '开启后允许新玩家注册账号。');
tz_def('CONF_SERV_ACTIVMAIL', '邮件激活');
tz_def('CONF_SERV_ACTIVMAIL_TOOLTIP', '开启后，注册玩家须验证邮箱才能激活账号。');
tz_def('CONF_SERV_QUEST', '新手任务');
tz_def('CONF_SERV_QUEST_TOOLTIP', '是否在本服启用新手任务。');
tz_def('CONF_SERV_QTYPE', '任务版本');
tz_def('CONF_SERV_QTYPE_TOOLTIP', '官方任务流程较短，扩展版包含更多任务。');
tz_def('CONF_SERV_DLR', '拆除建筑所需等级');
tz_def('CONF_SERV_DLR_TOOLTIP', '村庄中心大楼达到此等级后可拆除建筑。');
tz_def('CONF_SERV_WWSTATS', '奇观村统计');
tz_def('CONF_SERV_WWSTATS_TOOLTIP', '是否在排行榜中显示拥有世界奇观的村庄。');
tz_def('CONF_SERV_NTRTIME', '野兽恢复时间');
tz_def('CONF_SERV_NTRTIME_TOOLTIP', '绿洲中的自然部队经过这段时间后重新生成。');
tz_def('CONF_SERV_OASIS_WOOD_PROD_MULT', '绿洲木材产量倍率');
tz_def('CONF_SERV_OASIS_WOOD_PROD_MULT_TOOLTIP', '调整绿洲的基础木材产量。');
tz_def('CONF_SERV_OASIS_CLAY_PROD_MULT', '绿洲黏土产量倍率');
tz_def('CONF_SERV_OASIS_CLAY_PROD_MULT_TOOLTIP', '调整绿洲的基础黏土产量。');
tz_def('CONF_SERV_OASIS_IRON_PROD_MULT', '绿洲铁产量倍率');
tz_def('CONF_SERV_OASIS_IRON_PROD_MULT_TOOLTIP', '调整绿洲的基础铁产量。');
tz_def('CONF_SERV_OASIS_CROP_PROD_MULT', '绿洲粮食产量倍率');
tz_def('CONF_SERV_OASIS_CROP_PROD_MULT_TOOLTIP', '调整绿洲的基础粮食产量。');
tz_def('CONF_SERV_MEDALINTERVAL', '勋章发放间隔');
tz_def('CONF_SERV_MEDALINTERVAL_TOOLTIP', '排行榜玩家和联盟获得勋章的周期。开服后修改，将在下一次发放完毕后采用新周期。');
tz_def('CONF_SERV_TOURNTHRES', '竞技场生效距离');
tz_def('CONF_SERV_TOURNTHRES_TOOLTIP', '部队行军超过该格数后开始享受竞技场加速。');
tz_def('CONF_SERV_GWORKSHOP', '大型工坊');
tz_def('CONF_SERV_GWORKSHOP_TOOLTIP', '是否允许在本服使用大型工坊。');
tz_def('CONF_SERV_NATARSTAT', '在排行榜显示纳塔');
tz_def('CONF_SERV_NATARSTAT_TOOLTIP', '是否在排行榜中显示纳塔账号。');
tz_def('CONF_SERV_PEACESYST', '休战模式');
tz_def('CONF_SERV_PEACESYST_TOOLTIP', '休战期间仍可出兵，但抵达后只生成节日问候报告，部队也不会饿死。');
tz_def('CONF_SERV_GRAPHICPACK', '图像包');
tz_def('CONF_SERV_GRAPHICPACK_TOOLTIP', '是否允许使用自定义图像包。');
tz_def('CONF_SERV_ERRORREPORT', '错误报告');
tz_def('CONF_SERV_ERRORREPORT_TOOLTIP', '是否在游戏页面显示错误信息。');

//Admin setting - Admin/Templates/config.tpl & editPlusSet.tpl
tz_def('PLUS_LOGO', '<b><font color="#71D000">P</font><font color="#FF6F0F">l</font><font color="#71D000">u</font><font color="#FF6F0F">s</font></b>');
tz_def('EDIT_PLUS_SETT1', '编辑 PLUS 设置');
tz_def('CONF_PLUS_PAYPALEMAIL', '<a href="https://www.paypal.com" target="_blank">PayPal</a> 收款邮箱');
tz_def('CONF_PLUS_PAYPALEMAIL_TOOLTIP', '注册 PayPal 时使用的邮箱。<br><b>须使用商业账户或高级账户。</b>');
tz_def('CONF_PLUS_CURRENCY', '付款货币');
tz_def('CONF_PLUS_CURRENCY_TOOLTIP', '支付订单使用的货币。');
tz_def('CONF_PLUS_PACKAGEGOLDA', '套餐 A 金币数');
tz_def('CONF_PLUS_PACKAGEGOLDA_TOOLTIP', '购买套餐 A 后发放的金币数。');
tz_def('CONF_PLUS_PACKAGEPRICEA', '套餐 A 售价');
tz_def('CONF_PLUS_PACKAGEPRICEA_TOOLTIP', '购买套餐 A 需要支付的金额。');
tz_def('CONF_PLUS_PACKAGEGOLDB', '套餐 B 金币数');
tz_def('CONF_PLUS_PACKAGEGOLDB_TOOLTIP', '购买套餐 B 后发放的金币数。');
tz_def('CONF_PLUS_PACKAGEPRICEB', '套餐 B 售价');
tz_def('CONF_PLUS_PACKAGEPRICEB_TOOLTIP', '购买套餐 B 需要支付的金额。');
tz_def('CONF_PLUS_PACKAGEGOLDC', '套餐 C 金币数');
tz_def('CONF_PLUS_PACKAGEGOLDC_TOOLTIP', '购买套餐 C 后发放的金币数。');
tz_def('CONF_PLUS_PACKAGEPRICEC', '套餐 C 售价');
tz_def('CONF_PLUS_PACKAGEPRICEC_TOOLTIP', '购买套餐 C 需要支付的金额。');
tz_def('CONF_PLUS_PACKAGEGOLDD', '套餐 D 金币数');
tz_def('CONF_PLUS_PACKAGEGOLDD_TOOLTIP', '购买套餐 D 后发放的金币数。');
tz_def('CONF_PLUS_PACKAGEPRICED', '套餐 D 售价');
tz_def('CONF_PLUS_PACKAGEPRICED_TOOLTIP', '购买套餐 D 需要支付的金额。');
tz_def('CONF_PLUS_PACKAGEGOLDE', '套餐 E 金币数');
tz_def('CONF_PLUS_PACKAGEGOLDE_TOOLTIP', '购买套餐 E 后发放的金币数。');
tz_def('CONF_PLUS_PACKAGEPRICEE', '套餐 E 售价');
tz_def('CONF_PLUS_PACKAGEPRICEE_TOOLTIP', '购买套餐 E 需要支付的金额。');
tz_def('CONF_PLUS_ACCDURATION', PLUS_LOGO.' 会员有效期');
tz_def('CONF_PLUS_ACCDURATION_TOOLTIP', '玩家激活 '.PLUS_LOGO.' 会员后，本次会员权益持续生效的时间。');
tz_def('CONF_PLUS_PRODUCTDURATION', '资源增产 25% 的持续时间');
tz_def('CONF_PLUS_PRODUCTDURATION_TOOLTIP', '玩家激活资源增产 25% 后，加成持续生效的时间。');

//Admin setting - Admin/Templates/config.tpl & editLogSet.tpl
tz_def('LOG_SETT', '日志设置');
tz_def('EDIT_LOG_SETT', '编辑日志设置');
tz_def('CONF_LOG_BUILD', '建设日志');
tz_def('CONF_LOG_BUILD_TOOLTIP', '记录村庄的建筑施工情况。');
tz_def('CONF_LOG_TECHNOLOGY', '科技日志');
tz_def('CONF_LOG_TECHNOLOGY_TOOLTIP', '记录铁匠铺和军械库中的部队升级。');
tz_def('CONF_LOG_LOGIN', '登录日志');
tz_def('CONF_LOG_LOGIN_TOOLTIP', '记录玩家登录游戏的情况。');
tz_def('CONF_LOG_GOLD', '金币日志');
tz_def('CONF_LOG_GOLD_TOOLTIP', '记录玩家在游戏中使用金币的情况。');
tz_def('CONF_LOG_ADMIN', '管理日志');
tz_def('CONF_LOG_ADMIN_TOOLTIP', '记录管理员在面板中执行的操作。');
tz_def('CONF_LOG_WAR', '战争日志');
tz_def('CONF_LOG_WAR_TOOLTIP', '记录玩家遭受的攻击。');
tz_def('CONF_LOG_MARKET', '市场日志');
tz_def('CONF_LOG_MARKET_TOOLTIP', '记录玩家的市场交易。');
tz_def('CONF_LOG_ILLEGAL', '违规日志');
tz_def('CONF_LOG_ILLEGAL_TOOLTIP', '记录游戏检测到的违规操作。');

//Admin setting - Admin/Templates/config.tpl & editNewsboxSet.tpl
tz_def('NEWSBOX_SETT', '公告栏设置');
tz_def('EDIT_NEWSBOX_SETT', '编辑新闻框设置');
tz_def('EDIT_NEWSBOX1', '公告栏 1');
tz_def('EDIT_NEWSBOX1_TOOLTIP', '开启或关闭新闻框 1 的显示。显示在授权页和游戏页面上。');
tz_def('EDIT_NEWSBOX2', '公告栏 2');
tz_def('EDIT_NEWSBOX2_TOOLTIP', '开启或关闭新闻框 2 的显示。显示在授权页和游戏页面上。');
tz_def('EDIT_NEWSBOX3', '公告栏 3');
tz_def('EDIT_NEWSBOX3_TOOLTIP', '开启或关闭新闻框 3 的显示。显示在授权页和游戏页面上。');

//Admin setting - Admin/Templates/config.tpl SQL Settings
tz_def('SQL_SETTINGS', '数据库设置');
tz_def('CONF_SQL_HOSTNAME', '主机名');
tz_def('CONF_SQL_HOSTNAME_TOOLTIP', '运行 MySQL 的主机名，默认为 localhost。');
tz_def('CONF_SQL_PORT', '端口');
tz_def('CONF_SQL_PORT_TOOLTIP', 'MySQL 的连接端口，通常为 3306。');
tz_def('CONF_SQL_DBUSER', '数据库用户名');
tz_def('CONF_SQL_DBUSER_TOOLTIP', '连接数据库使用的用户名。');
tz_def('CONF_SQL_DBPASS', '数据库密码');
tz_def('CONF_SQL_DBPASS_TOOLTIP', '连接数据库使用的密码。');
tz_def('CONF_SQL_DBNAME', '数据库名称');
tz_def('CONF_SQL_DBNAME_TOOLTIP', '游戏使用的数据库名。');
tz_def('CONF_SQL_TBPREFIX', '数据表前缀');
tz_def('CONF_SQL_TBPREFIX_TOOLTIP', '当前游戏世界使用的数据表前缀。');
tz_def('CONF_SQL_DBTYPE', '数据库类型');
tz_def('CONF_SQL_DBTYPE_TOOLTIP', '服务器使用的数据库类型。');

//Admin setting - Admin/Templates/config.tpl & editExtraSet.tpl
tz_def('EXTRA_SETT', '其他设置');
tz_def('EDIT_EXTRA_SETT', '编辑附加设置');
tz_def('CONF_EXTRA_LIMITMAIL', '限制信箱容量');
tz_def('CONF_EXTRA_LIMITMAIL_TOOLTIP', '是否限制玩家信箱可容纳的消息数。');
tz_def('CONF_EXTRA_MAXMAIL', '消息数量上限');
tz_def('CONF_EXTRA_MAXMAIL_TOOLTIP', '每个信箱最多可保留的消息数。');

//Admin setting - Admin/Templates/config.tpl & editAdminInfo.tpl
tz_def('ADMIN_INFO', '管理员信息');
tz_def('EDIT_ADMIN_INFO', '编辑管理员信息');
tz_def('CONF_ADMIN_NAME', '管理员名称');
tz_def('CONF_ADMIN_NAME_TOOLTIP', '管理员账号使用的名字。');
tz_def('CONF_ADMIN_EMAIL', '管理员邮箱');
tz_def('CONF_ADMIN_EMAIL_TOOLTIP', '管理员账号使用的邮箱地址。');
tz_def('CONF_ADMIN_SHOWSTATS', '管理员计入排行榜');
tz_def('CONF_ADMIN_SHOWSTATS_TOOLTIP', '是否将管理员账号列入全服玩家统计。');
tz_def('CONF_ADMIN_SUPPMESS', '接收客服消息');
tz_def('CONF_ADMIN_SUPPMESS_TOOLTIP', '是否将发给客服的站内信转发至管理员信箱。');
tz_def('CONF_ADMIN_RAIDATT', '允许攻击和掠夺管理员');
tz_def('CONF_ADMIN_RAIDATT_TOOLTIP', '是否允许其他玩家攻击或掠夺管理员的村庄。');

/*
|--------------------------------------------------------------------------
|   Index
|--------------------------------------------------------------------------
*/

$lang['index'][0][1] = '欢迎来到 '.SERVER_NAME;
$lang['index'][0][2] = '手册';
$lang['index'][0][3] = '现在就能免费游玩!';
$lang['index'][0][4] = '什么是 '.SERVER_NAME;
$lang['index'][0][5] = 'Travian 曾是风靡全球的网页游戏，此版本是由开源社区开发者贡献的经典 T3.6 版本 TravianZ，详见 GitHub。汉化文本由 Muchen Fan 完成。本服务器仅供测试、交流、学习之用，请不要使用游戏内的充值接口。</p><p>这是一款 <strong>免费游玩</strong>、<strong>无需下载</strong> 的网页游戏，你可以与成千上万名真实玩家一同征战古代世界。';
$lang['index'][0][6] = '点击此处即刻开始游玩 '.SERVER_NAME;
$lang['index'][0][7] = '玩家总数';
$lang['index'][0][8] = '活跃玩家';
$lang['index'][0][9] = '在线玩家';
$lang['index'][0][10] = '关于游戏';
$lang['index'][0][11] = '你将从一个小村庄的头领开始，谱写英雄的故事。';
$lang['index'][0][12] = '建立村庄，发动战争，与邻居建立贸易路线。';
$lang['index'][0][13] = '与其他真实玩家或对抗、或合作，征服Travian游戏世界。';
$lang['index'][0][14] = '新闻';
$lang['index'][0][15] = 'FAQ';
$lang['index'][0][16] = '截图';
$lang['forum'] = '论坛';
$lang['register'] = '注册';
$lang['login'] = '登录';
$lang['screenshots']['title1'] = '村庄';
$lang['screenshots']['desc1'] = '村庄建筑';
$lang['screenshots']['title2'] = '资源';
$lang['screenshots']['desc2'] = '村庄资源分为木材、黏土、铁矿和粮食';
$lang['screenshots']['title3'] = '地图';
$lang['screenshots']['desc3'] = '你的村庄在地图上的位置';
$lang['screenshots']['title4'] = '建造建筑';
$lang['screenshots']['desc4'] = '建造建筑和提升等级的方式';
$lang['screenshots']['title5'] = '报告';
$lang['screenshots']['desc5'] = '你的攻击报告';
$lang['screenshots']['title6'] = '统计';
$lang['screenshots']['desc6'] = '在统计中查看你的排名';
$lang['screenshots']['title7'] = '狼或羊';
$lang['screenshots']['desc7'] = '你可以选择发展军事或是发展经济、或是两者齐头并进';

// ===== i18n nouvelles constantes (etape 2) =====
tz_def('TZ_ACTIVATION_AVAILBLE_IN', '可激活时间：');
tz_def('TZ_ACTIVATION_CODE', '激活码：');
tz_def('TZ_ADD', '添加');
tz_def('TZ_ADD_2', '添加');
tz_def('TZ_ALLIANCE_ID', '联盟 ID');
tz_def('TZ_ARRIVED', '到达：');
tz_def('TZ_ASSIGN_TO_POSITION', '分配到职位');
tz_def('TZ_AS_SOON_AS_A_PLAYER_YOU_INVITED_FO', '您邀请的玩家一旦建立其');
tz_def('TZ_ATTACKS', '攻击');
tz_def('TZ_BOLD', '粗体');
tz_def('TZ_BUILDING', '建筑');
tz_def('TZ_CATAPULT_TARGET', '投石车目标');
tz_def('TZ_CLICK_TO_COPY', '点击复制');
tz_def('TZ_CLIMBERS_OF_THE_WEEK', '本周上升榜');
tz_def('TZ_CLOCK', '时钟');
tz_def('TZ_CONTINUE_WITH_THE_NEXT_TASK', '继续下一个任务。');
tz_def('TZ_CREATE', '创建');
tz_def('TZ_CREATE_A_NEW_LIST', '创建新列表');
tz_def('TZ_DESTINATION', '目的地：');
tz_def('TZ_DOES_NOT_EXIST', '不存在。');
tz_def('TZ_DOWNLOAD', '下载');
tz_def('TZ_EVENT', '事件');
tz_def('TZ_FEATURES_OF_TRAVIAN', 'Travian 的功能');
tz_def('TZ_FORUM_NAME', '论坛名称');
tz_def('TZ_FORWARD', '下一页');
tz_def('TZ_GOLD', '金币。');
tz_def('TZ_HERO_DEF_BONUS', '英雄（防御加成）');
tz_def('TZ_HERO_FIGHTING_STRENGTH', '英雄（战斗力）');
tz_def('TZ_HERO_OFF_BONUS', '英雄（进攻加成）');
tz_def('TZ_HOUR', '小时');
tz_def('TZ_HOW_IS_IT_DONE', '如何操作？');
tz_def('TZ_HRS', '小时');
tz_def('TZ_HRS_2', '小时');
tz_def('TZ_IF_YOU_GET_NEW_PLAYERS_TO_OPEN_AN', '如果您带来的新玩家开设账户并建立第二个村庄，您将获得');
tz_def('TZ_IN_YOUR_POST_BECAUSE_IT_CAN_CAUSE', '因为它可能导致 BBCode 系统出现问题。');
tz_def('TZ_ITALIC', '斜体');
tz_def('TZ_LAST_TARGETS', '最近的目标：');
tz_def('TZ_LIST_NAME', '列表名称：');
tz_def('TZ_LOOK_FOR_YOUR_RANK_IN_THE_STATISTI', '在统计中查找您的排名并在此输入。');
tz_def('TZ_MACEMAN', '棍棒兵');
tz_def('TZ_MEMBERS', '成员');
tz_def('TZ_MEMBER_SINCE', '加入时间');
tz_def('TZ_NAME', '名称：');
tz_def('TZ_NO', '编号');
tz_def('TZ_NOT_CODED_YET', '（尚未实现）');
tz_def('TZ_NO_EMAIL_RECEIVED', '没有收到电子邮件？');
tz_def('TZ_N_15_GOLD', '15 金币');
tz_def('TZ_N_1_INVITE_YOUR_FRIENDS_VIA_EMAIL', '1) 通过电子邮件邀请好友');
tz_def('TZ_N_20_GOLD', '20 金币');
tz_def('TZ_N_2_COPY_YOUR_PERSONAL_REF_LINK_AN', '2) 复制您的个人推荐链接并分享！');
tz_def('TZ_N_50_GOLD', '50 金币');
tz_def('TZ_OK_2', '确定');
tz_def('TZ_OPEN_FORUM_FOR_THE_FOLLOWING_PLAYE', '向以下玩家开放论坛');
tz_def('TZ_OPEN_FOR_MORE_ALLIANCES', '向更多联盟开放');
tz_def('TZ_ORDER', '顺序：');
tz_def('TZ_OTHER', '其他');
tz_def('TZ_OWNER', '拥有者：');
tz_def('TZ_PAY_SECURELY_WITH_PAYPAL', '使用 PayPal 安全付款。');
tz_def('TZ_PLAYERS_BROUGHT_IN', '已带来的玩家');
tz_def('TZ_POST_NEW_THREAD', '发布新主题');
tz_def('TZ_PREVIEW', '预览');
tz_def('TZ_PREVIEW_2', '预览');
tz_def('TZ_PROGRESS_OF_YOUR_INVITED_FRIENDS', '您邀请的好友的进度');
tz_def('TZ_QUIT_ALLIANCE', '退出联盟');
tz_def('NO_EVENTS', '暂无事件');
tz_def('NO_ALLIANCES_FOUND', '未找到联盟');
tz_def('TZ_MANAGE_FORUMS', '管理论坛');
tz_def('TZ_IGMS_TO_EVERY_ALLIANCE_MEMBER', '向全体联盟成员发送私信');
tz_def('TZ_HERE_YOU_CAN_GRANT_THE_PLAYERS', '您可以在此授予联盟成员权限与职位。');
tz_def('TZ_CHANGE_ALLIANCE_DESCRIPTION', '修改联盟描述');
tz_def('TZ_REGISTER_FOR_THE_GAME', '注册游戏');
tz_def('TZ_REGISTRATION', '注册');
tz_def('TZ_SENT', '已发送：');
tz_def('TZ_SMILIES', '表情');
tz_def('TZ_SMILIES_2', '表情');
tz_def('TZ_STONEMASON_S_LODGE', '石匠铺');
tz_def('TZ_TAG', '标签：');
tz_def('TZ_TARGET_VILLAGE', '目标村庄：');
tz_def('TZ_TASK_10_CRANNY', '任务 10：地窖');
tz_def('TZ_TASK_11_TO_TWO', '任务 11：升至二级。');
tz_def('TZ_TASK_12_INSTRUCTIONS', '任务 12：说明');
tz_def('TZ_TASK_13_MAIN_BUILDING', '任务 13：主建筑');
tz_def('TZ_TASK_14_ADVANCED', '任务 14：进阶！');
tz_def('TZ_TASK_16_ECONOMY', '任务 16：经济');
tz_def('TZ_TASK_16_MILITARY', '任务 16：军事');
tz_def('TZ_TASK_17_BARRACKS', '任务 17：兵营');
tz_def('TZ_TASK_17_WAREHOUSE', '任务 17：仓库');
tz_def('TZ_TASK_18_MARKETPLACE', '任务 18：市场。');
tz_def('TZ_TASK_18_TRAIN', '任务 18：训练。');
tz_def('TZ_TASK_19_EVERYTHING_TO_2', '任务 19：全部升至 2 级。');
tz_def('TZ_TASK_20_ALLIANCE', '任务 20：联盟。');
tz_def('TZ_TASK_21_MAIN_BUILDING_TO_LEVEL_5', '任务 21：主建筑升至 5 级');
tz_def('TZ_TASK_22_GRANARY_TO_LEVEL_3', '任务 22：粮仓升至 3 级。');
tz_def('TZ_TASK_23_WAREHOUSE_TO_LEVEL_7', '任务 23：仓库升至 7 级。');
tz_def('TZ_TASK_24_ALL_TO_FIVE', '任务 24：全部升至五级！');
tz_def('TZ_TASK_25_PALACE_OR_RESIDENCE', '任务 25：宫殿还是官邸？');
tz_def('TZ_TASK_26_3_SETTLERS', '任务 26：3 个殖民者。');
tz_def('TZ_TASK_27_NEW_VILLAGE', '任务 27：新村庄。');
tz_def('TZ_TASK_3_YOUR_VILLAGE_S_NAME', '任务 3：您的村庄名称');
tz_def('TZ_TASK_9_DOVE_OF_PEACE', '任务 9：和平鸽');
tz_def('TZ_TERMS', '条款');
tz_def('TZ_THE_ALLIANCE', '该联盟');
tz_def('TZ_THE_LARGEST_ALLIANCES', '最大的联盟');
tz_def('TZ_THE_USER', '该用户');
tz_def('TZ_THREAD', '主题');
tz_def('TZ_TOP_10', '前 10 名');
tz_def('TZ_TOTAL', '总计');
tz_def('TZ_TOWNHALL', '市政厅');
tz_def('TZ_TRAVIAN', 'Travian');
tz_def('TZ_TRAVIANX', 'TravianX');
tz_def('TZ_TRAVIANZ', 'TravianZ');
tz_def('TZ_TRAVIAN_GAMES', 'Travian Games');
tz_def('TZ_UNDERLINE', '下划线');
tz_def('TZ_UNDERLINED', '下划线');
tz_def('TZ_UNKNOWN', '未知');
tz_def('TZ_UNTIL_THE_NEXT_LEVEL', '直到下一级');
tz_def('TZ_USER_ID', '用户 ID');
tz_def('TZ_VILLAGE', '村庄：');
tz_def('TZ_VILLAGE_OVERVIEW', '村庄概览');
tz_def('TZ_WAIT_INSTANT', '等待：即时');
tz_def('TZ_WARNING', '警告：');
tz_def('TZ_WOOD', '木材');
tz_def('TZ_YOUR_PERSONAL_REF_LINK', '您的个人推荐链接：');
tz_def('TZ_YOU_CAN_T_USE_THE_VALUES', '您不能使用这些值');
tz_def('TZ_YOU_HAVE_NOT_BROUGHT_IN_ANY_NEW_PL', '您还没有带来任何新玩家。');

// ===== i18n etape 2 (lot suivant) =====
tz_def('TZ_ACCOUNT_IS_ADMIN_OR_MH', '账户为管理员或多猎手');
tz_def('TZ_ACCOUNT_IS_NOT_SCHEDULED_FOR_DELET', '账户未安排删除');
tz_def('TZ_ACCOUNT_STATEMENT', '账户对账单');
tz_def('TZ_ACTIVATE_VACATION_MODE', '启用度假模式');
tz_def('TZ_ADD_RAID', '添加掠夺');
tz_def('TZ_ADD_SLOT', '添加槽位');
tz_def('TZ_ADVANTAGES', '优势');
tz_def('TZ_AFTER_PAYMENT_YOU_WILL_BE_CREDITED', '付款后将自动到账。');
tz_def('TZ_AGRESOR', '进攻方');
tz_def('TZ_ALLIANCE_DIPLOMACY', '联盟外交');
tz_def('TZ_ALLIANCE_EVENTS', '联盟事件');
tz_def('TZ_ALLIANCE_FORUM', '联盟论坛');
tz_def('TZ_ALLIANCE_MEMBERS', '联盟成员。');
tz_def('TZ_ALLY_CHAT', '联盟聊天');
tz_def('TZ_AM', '上午');
tz_def('TZ_AND_LATER_YOUR_VILLAGE_COULD_LOOK', '……稍后您的村庄可能会变成那样。');
tz_def('TZ_AND_QUIT_THE_ALLIANCE_AFTERWARDS', '之后退出联盟。');
tz_def('TZ_ASSIGN_RIGHTS', '分配权限');
tz_def('TZ_ATTENTION_USE_ONLY_TRUSTWORTHY_GRA', '注意！只使用可信的图形包');
tz_def('TZ_AUTHOR', '作者');
tz_def('TZ_BEGINNERS_PROT', '新手保护');
tz_def('TZ_BEST_PLAYER', '最佳玩家');
tz_def('TZ_BUILDING_SITE', '建筑空地');
tz_def('TZ_BUILD_A_PALACE_OR_RESIDENCE_TO_LEV', '将宫殿或官邸建至 10 级。');
tz_def('TZ_BUILD_CROPPER', '建造高产粮村');
tz_def('TZ_BUY_IT_IN_THE_GOLD_SHOP', '在金币商店购买');
tz_def('TZ_CELEBRATION_STILL_NEEDS', '庆典还需要：');
tz_def('TZ_CENTRE', '中心：');
tz_def('TZ_CHANGE_NAME', '更改名称');
tz_def('TZ_CHANGE_YOUR_VILLAGE_S_NAME_TO_SOME', '给您的村庄起个好听的名字。');
tz_def('TZ_CHINESE', '中文');
tz_def('TZ_CLAY_25_5_GOLD', '黏土 +25%（5 金币）');
tz_def('TZ_CLOSED_FORUM', '封闭论坛');
tz_def('TZ_CLOSE_ADRESSBOOK', '关闭通讯录');
tz_def('TZ_COMBAT_SIMULATOR', '战斗模拟器');
tz_def('TZ_COMPLETE_DEMOLITION_10', '完全拆除（10');
tz_def('TZ_CONFEDERATION_FORUM', '联邦论坛');
tz_def('TZ_CONFIRM_WITH_PASSWORD', '用密码确认：');
tz_def('TZ_CONSTRUCT_A_CRANNY', '建造地窖。');
tz_def('TZ_CONSTRUCT_A_GRANARY', '建造粮仓。');
tz_def('TZ_CONSTRUCT_A_RALLY_POINT', '建造集结点。');
tz_def('TZ_CONSTRUCT_A_WOODCUTTER', '建造伐木场。');
tz_def('TZ_CONSTRUCT_BARRACKS', '建造兵营。');
tz_def('TZ_CONSTRUCT_WAREHOUSE', '建造仓库。');
tz_def('TZ_CP_DAY', '文化点/天');
tz_def('TZ_CROP_25_5_GOLD', '粮食 +25%（5 金币）');
tz_def('TZ_DATE_AND_TIME', '日期和时间');
tz_def('TZ_DECLARE_WAR', '宣战');
tz_def('TZ_DEFAULT', '默认：');
tz_def('TZ_DELETE_ACCOUNT', '删除账户？');
tz_def('TZ_DIFFERENT_EMAIL_ADDRESS', '其他电子邮件地址');
tz_def('TZ_DOWNLOAD_FROM', '下载自');
tz_def('TZ_DO_I_NEED_PLUS_TO_USE_OTHER_FEATUR', '我需要 Plus 才能使用其他功能吗？');
tz_def('TZ_EARN_GOLD', '赚取金币');
tz_def('TZ_EDIT_ANSWER', '编辑回答');
tz_def('TZ_EDIT_ANSWER_2', '编辑回答');
tz_def('TZ_EDIT_FORUM', '编辑论坛');
tz_def('TZ_EDIT_SLOT', '编辑槽位');
tz_def('TZ_EDIT_TOPIC', '编辑主题');
tz_def('TZ_ENDS_ON', '结束于');
tz_def('TZ_ENGLISH', '英语');
tz_def('TZ_ENTER_HOW_MUCH_LUMBER_THE_BARRACKS', '输入兵营消耗的木材数量');
tz_def('TZ_EU_DD_MM_YY_24H', '欧盟 (dd.mm.yy 24h)');
tz_def('TZ_EXAMPLE', '示例：');
tz_def('TZ_EXISTING_RELATIONSHIPS', '现有关系');
tz_def('TZ_EXTEND_ALL_RESOURCE_TILES_TO_LEVEL', '将所有资源田升至 1 级。');
tz_def('TZ_EXTEND_ALL_RESOURCE_TILES_TO_LEVEL_2', '将所有资源田升至 2 级。');
tz_def('TZ_EXTEND_ONE_CLAY_PIT', '升级一块黏土坑。');
tz_def('TZ_EXTEND_ONE_CROPLAND', '升级一块农田。');
tz_def('TZ_EXTEND_ONE_IRON_MINE', '升级一座铁矿。');
tz_def('TZ_EXTEND_ONE_OF_EACH_RESOURCE_TILE_T', '将每种资源田各一块升至 2 级。');
tz_def('TZ_EXTEND_YOUR_MAIN_BUILDING_TO_LEVEL', '将主建筑升至 3 级。');
tz_def('TZ_FINISH', '完成');
tz_def('TZ_FOLLOWING_CAUSES_ARE_POSSIBLE', '可能的原因如下：');
tz_def('TZ_FOLLOW_THIS_LINK_TO', '点击此链接以');
tz_def('TZ_FOREIGN_OFFERS', '外部报价');
tz_def('TZ_FORUM_TYPE', '论坛类型');
tz_def('TZ_FOUND_A_NEW_VILLAGE', '建立一个新村庄。');
tz_def('TZ_FREE', '免费！');
tz_def('TZ_FRENCH', '法语');
tz_def('TZ_FRIEND_EMAIL_COM', 'friend@email.com');
tz_def('TZ_GAME_LANGUAGE', '游戏语言');
tz_def('TZ_GITHUB', 'Github');
tz_def('TZ_GRAPHIC_PACK_FOUND', '已找到图形包。');
tz_def('TZ_GRAPHIC_PACK_SETTINGS', '图形包设置');
tz_def('TZ_GREAT_STABLES', '大马厩');
tz_def('TZ_HERE', '这里');
tz_def('TZ_HERE_YOU_CAN_KICK_THE_PLAYERS_FROM', '您可以在此踢出联盟中的玩家。');
tz_def('TZ_HERE_YOU_FIND_YOUR_RESOURCE_FIELDS', '您可以在此找到您的资源田');
tz_def('TZ_HINT', '提示');
tz_def('TZ_HOW_DO_I_GET_GOLD', '如何获得金币？');
tz_def('TZ_INACTIVE_DURING_VACATION', '度假期间不活跃');
tz_def('TZ_INFORMATION_ON_HAPPENINGS_IN_YOUR', '您村庄中发生事件的信息');
tz_def('TZ_INITIATE_PAYMENT_BY_PAYPAL', '通过 PayPal 发起付款');
tz_def('TZ_INVITATIONS', '邀请：');
tz_def('TZ_INVITE_A_PLAYER_INTO_THE_ALLIANCE', '邀请玩家加入联盟');
tz_def('TZ_INVITE_BY_E_MAIL_OR_SHARE_YOUR_REF', '通过电子邮件邀请或分享您的推荐链接。');
tz_def('TZ_IN_DESCRIPTION', '在描述中。');
tz_def('TZ_IN_THE_VILLAGE_YOU_CAN_BUILD_BUILD', '在村庄中您可以建造建筑');
tz_def('TZ_IRON_25_5_GOLD', '铁 +25%（5 金币）');
tz_def('TZ_ISO_YY_MM_DD_24H', 'ISO (yy/mm/dd 24h)');
tz_def('TZ_ITALIAN', '意大利语');
tz_def('TZ_SPANISH', '西班牙语');
tz_def('TZ_I_ACTIVATED_PLUS_BUT_PRODUCTION_DI', '我激活了 Plus，但产量没有增加。');
tz_def('TZ_JOIN_AN_ALLIANCE', '加入联盟');
tz_def('TZ_JOIN_AN_ALLIANCE_OR_FOUND_ONE_ON_Y', '加入联盟或自己创建一个。');
tz_def('TZ_JUL', '7月');
tz_def('TZ_JUN', '6月');
tz_def('TZ_KICK_ALL_MEMBERS', '踢出所有成员');
tz_def('TZ_KICK_PLAYER', '踢出玩家：');
tz_def('TZ_LANGUAGE_SETTINGS', '语言设置');
tz_def('TZ_LAST_POST', '最新帖子');
tz_def('TZ_LAST_RAID', '最近掠夺');
tz_def('TZ_LINKS', '链接：');
tz_def('TZ_LINK_TO_THE_FORUM', '论坛链接');
tz_def('TZ_LOG_IN', '登录');
tz_def('TZ_LUMBER_25_5_GOLD', '木材 +25%（5 金币）');
tz_def('TZ_MAINTENANCE_OFF', '维护已关闭');
tz_def('TZ_MAINTENANCE_ON', '维护已开启');
tz_def('TZ_MAJOR_CHANGES', '主要更改：');
tz_def('TZ_MAP_2', '地图：');
tz_def('TZ_MAXIMUM_VACATION', '最长度假：');
tz_def('TZ_MESSAGES', '消息：');
tz_def('TZ_MESSAGE_3', '消息');
tz_def('TZ_MILITARY_EVENTS', '军事事件');
tz_def('TZ_MINIMUM_VACATION', '最短度假：');
tz_def('TZ_MINOR_CHANGES', '次要更改：');
tz_def('TZ_MISCELLANEOUS', '杂项');
tz_def('TZ_MORE_GRAPHIC_PACKS', '更多图形包');
tz_def('TZ_MORE_INFO', '更多信息：');
tz_def('TZ_MOVE_TOPIC', '移动主题');
tz_def('TZ_MULTIHUNTER', '多猎手：');
tz_def('TZ_NEW_FORUM', '新论坛');
tz_def('TZ_NONE_OF_THE_PACKAGES_ARE_REFUNDABL', '所有套餐均不可退款！');
tz_def('TZ_NOT_ENOUGH_RESOURCE', '资源不足');
tz_def('TZ_NO_MARKETPLACE_ACTIVITY', '无市场活动');
tz_def('TZ_NO_OWNERSHIP_OF_AN_ARTIFACT_VILLAG', '未拥有神器村庄');
tz_def('TZ_NO_OWNERSHIP_OF_A_WONDER_OF_THE_WO', '未拥有世界奇迹村庄');
tz_def('TZ_NO_REINFORCING_TROOPS_SENT_RECEIVE', '无增援部队派出/接收');
tz_def('TZ_NO_REPORTS_FOR_TRANSFERS_FROM_FORE', '无来自外部村庄转移的报告。');
tz_def('TZ_NO_REPORTS_FOR_TRANSFERS_TO_FOREIG', '无发往外部村庄转移的报告。');
tz_def('TZ_NO_REPORTS_FOR_TRANSFERS_TO_OWN_VI', '无发往自己村庄转移的报告。');
tz_def('TZ_N_14_DAYS', '14 天');
tz_def('TZ_N_1_1_TRADE_WITH_THE_NPC_MERCHANT', '与 NPC 商人 1:1 交易');
tz_def('TZ_N_1_5_YOUR_VILLAGE', '(1/5) 您的村庄');
tz_def('TZ_N_1_CHOOSE_A_RESOURCE_FIELD', '1. 选择一块资源田');
tz_def('TZ_N_1_CHOOSE_BUILDING_SITE', '1. 选择建筑空地');
tz_def('TZ_N_2_5_RESOURCES', '(2/5) 资源');
tz_def('TZ_N_2_CONSTRUCT_A_BUILDING', '2. 建造一座建筑');
tz_def('TZ_N_2_DAYS', '2 天');
tz_def('TZ_N_2_EXTEND_THE_RESOURCE_FIELD', '2. 升级资源田');
tz_def('TZ_N_3_5_BUILDINGS', '(3/5) 建筑');
tz_def('TZ_N_4_5_NEIGHBOURS', '(4/5) 邻居');
tz_def('TZ_N_5_5_NAVIGATION', '(5/5) 导航');
tz_def('TZ_OFFER_A_CONFEDERATION', '提议结成联邦');
tz_def('TZ_OFFER_NON_AGGRESSION_PACT', '提议互不侵犯条约');
tz_def('TZ_OK_3', '确定');
tz_def('TZ_ONLINE_USERS', '在线用户');
tz_def('TZ_OPTION_1', '选项 1：');
tz_def('TZ_OPTION_2', '选项 2：');
tz_def('TZ_OPTION_3', '选项 3：');
tz_def('TZ_OPTION_4', '选项 4：');
tz_def('TZ_OPTION_5', '选项 5：');
tz_def('TZ_OPTION_6', '选项 6：');
tz_def('TZ_OPTION_7', '选项 7：');
tz_def('TZ_OPTION_8', '选项 8：');
tz_def('TZ_ORDERED_PACKAGE', '已订购套餐');
tz_def('TZ_OR_ASK_THE_SERVER_OWNER', '或询问服务器所有者。');
tz_def('TZ_OVERVIEW', '概览：');
tz_def('TZ_OWN_TEXT', '自定义文本：');
tz_def('TZ_PALACE_RESIDENCE', '宫殿/官邸');
tz_def('TZ_PASSWORD', '密码：');
tz_def('TZ_PAYMENT_ACCOUNT', '付款账户');
tz_def('TZ_PAYPAL', 'PayPal');
tz_def('TZ_PAYPAL_PACKAGE_A', 'PayPal – 套餐 A');
tz_def('TZ_PAYPAL_PACKAGE_B', 'PayPal – 套餐 B');
tz_def('TZ_PAYPAL_PACKAGE_C', 'PayPal – 套餐 C');
tz_def('TZ_PAYPAL_PACKAGE_D', 'PayPal – 套餐 D');
tz_def('TZ_PAYPAL_PACKAGE_E', 'PayPal – 套餐 E');
tz_def('TZ_PLAY_NO_TASKS', '不进行任务。');
tz_def('TZ_PLEASE_BUILD_A_MARKETPLACE', '请建造一座市场。');
tz_def('TZ_PLUS_FUNCTIONS', 'Plus 功能');
tz_def('TZ_PM', '下午');
tz_def('TZ_POP', '人口');
tz_def('TZ_POSITION', '职位：');
tz_def('TZ_PRODUCTION_CLAY', '产量：黏土');
tz_def('TZ_PRODUCTION_CROP', '产量：粮食');
tz_def('TZ_PRODUCTION_IRON', '产量：铁');
tz_def('TZ_PRODUCTION_LUMBER', '产量：木材');
tz_def('TZ_PUBLIC_FORUM', '公开论坛');
tz_def('TZ_RAGEZONE_COM', 'RageZone.com');
tz_def('TZ_RANKING_OF_ALL_PLAYERS', '所有玩家排名');
tz_def('TZ_RATIO', '比率');
tz_def('TZ_READ_YOUR_NEW_MESSAGE', '阅读您的新消息。');
tz_def('TZ_REGISTERED', '已注册');
tz_def('TZ_REGISTERED_PLAYERS', '已注册玩家');
tz_def('TZ_RELEASED_BY_TRAVIANZ_TEAM', '发布者：TravianZ 团队');
tz_def('TZ_RELEASE_BY_TRAVIANZ', '[发布者：TravianZ]');
tz_def('TZ_REPLIES', '回复');
tz_def('TZ_REPORTS', '报告：');
tz_def('TZ_REQUIREMENTS', '要求');
tz_def('TZ_ROMANIAN', '罗马尼亚语');
tz_def('TZ_SCOUT_DEFENCES_AND_TROOPS', '侦察防御和部队');
tz_def('TZ_SCOUT_RESOURCES_AND_TROOPS', '侦察资源和部队');
tz_def('TZ_SCRIPT_PRICE', '脚本价格：');
tz_def('TZ_SELECT_ALL', '全选');
tz_def('TZ_SELECT_REWARD', '选择奖励……');
tz_def('TZ_SELECT_REWARD_2', '选择奖励：');
tz_def('TZ_SEND_200_CROP_TO_THE_TASKMASTER', '向任务主管发送 200 粮食。');
tz_def('TZ_SEND_AND_RECEIVE_MESSAGES', '发送和接收消息');
tz_def('TZ_SEND_UNITS_BACK', '撤回部队');
tz_def('TZ_SERVER_START', '服务器开始');
tz_def('TZ_SHOW_THE_LARGE_MAP_IN_AN_EXTRA_WIN', '在额外窗口中显示大地图。');
tz_def('TZ_SIZE_IN_MB', '大小（MB）');
tz_def('TZ_SLOTS', '槽位');
tz_def('TZ_START_RAID', '开始掠夺');
tz_def('TZ_STATISTICS', '统计：');
tz_def('TZ_SUPPORT', '支持：');
tz_def('TZ_SUPPORT_AND_MULTIHUNTER', '支持与多猎手');
tz_def('TZ_SURVEY', '调查');
tz_def('TZ_TARIFFS', '资费');
tz_def('TZ_TASK_7_HUGE_ARMY', '任务 7：庞大军队！');
tz_def('TZ_TASK_8_EVERYTHING_TO_1', '任务 8：全部升至 1 级。');
tz_def('TZ_THANK_YOU_FOR_USING_OUR_VERSION', '感谢您使用我们的版本！');
tz_def('TZ_THERE_ARE_NO_INCOMING_TROOPS', '没有正在到达的部队');
tz_def('TZ_THERE_ARE_NO_OUTGOING_TROOPS', '没有正在派出的部队');
tz_def('TZ_THE_BEST_ALLIANCES_DEF', '最佳联盟（防御）');
tz_def('TZ_THE_BEST_ALLIANCES_OFF', '最佳联盟（进攻）');
tz_def('TZ_THE_BUILDING_WAS_COMPLETELY_DEMOLI', '该建筑已花费 10 金币完全拆除！');
tz_def('TZ_THE_EMAIL_ACCOUNT_S_STORAGE_LIMIT', '电子邮件账户的存储上限已满');
tz_def('TZ_THE_EMAIL_HAS_BEEN_MOVED_TO_THE_SP', '电子邮件已被移至垃圾邮件文件夹');
tz_def('TZ_THE_EMAIL_WILL_BE_SENT_TO_FOLLOWIN', '电子邮件将发送至以下地址：');
tz_def('TZ_THE_E_MAIL_ADDRESS_OF_THE_NEW_OWNE', '新所有者的电子邮件地址。');
tz_def('TZ_THE_GAME_WORLD_ON_WHICH_THE_ACCOUN', '账户所在的游戏世界');
tz_def('TZ_THE_HERO', '英雄');
tz_def('TZ_THE_LARGEST_GAULS', '最强高卢人');
tz_def('TZ_THE_LARGEST_PLAYERS', '最强玩家');
tz_def('TZ_THE_LARGEST_ROMANS', '最强罗马人');
tz_def('TZ_THE_LARGEST_TEUTONS', '最强条顿人');
tz_def('TZ_THE_LARGEST_VILLAGES', '最大的村庄');
tz_def('TZ_THE_MOST_EXPERIENCED_HEROES', '最有经验的英雄');
tz_def('TZ_THE_MOST_SUCCESSFUL_ATTACKERS', '最成功的进攻者');
tz_def('TZ_THE_MOST_SUCCESSFUL_DEFENDERS', '最成功的防御者');
tz_def('TZ_THE_MULTIHUNTERS_ARE_RESPONSIBLE_F', '多猎手负责监督遵守');
tz_def('TZ_THE_NAVIGATION_BAR', '导航栏');
tz_def('TZ_THE_NICKNAME_OF_THE_ACCOUNT', '账户的昵称');
tz_def('TZ_THE_PATH', '路径');
tz_def('TZ_THE_VILLAGE', '村庄');
tz_def('TZ_THIS_FEATURE_IS_NOT_INCLUDED_IN_TH', '此功能不包含在金币俱乐部中！');
tz_def('TZ_THIS_IS_HOW_YOU_START', '您可以这样开始……');
tz_def('TZ_THREADS', '主题');
tz_def('TZ_TIME_PREFERENCE', '时间偏好');
tz_def('TZ_TIME_ZONES', '时区');
tz_def('TZ_TIP', '提示');
tz_def('TZ_TOP_10_ALLIANCES', '联盟前 10 名');
tz_def('TZ_TOP_10_PLAYERS', '玩家前 10 名');
tz_def('TZ_TOTAL_POPULATION', '总人口');
tz_def('TZ_TOTAL_VILLAGES', '村庄总数');
tz_def('TZ_TO_THE_FIRST_TASK', '前往第一个任务。');
tz_def('TZ_TO_THE_REGISTRATION', '前往注册');
tz_def('TZ_TRAIN_3_SETTLERS', '训练 3 个殖民者。');
tz_def('TZ_TRAVIAN_DEFAULT', 'Travian Default');
tz_def('TZ_TRAVIAN_GOLD_CLUB', 'Travian Gold Club');
tz_def('TZ_TRAVIAN_T4_STYLE', 'Travian T4 Style');
tz_def('TZ_TRIBES', '部族');
tz_def('TZ_TYPOS_IN_THE_EMAIL_ADDRESS', '电子邮件地址有拼写错误');
tz_def('TZ_UK_DD_MM_YY_12H', '英国 (dd/mm/yy 12h)');
tz_def('TZ_UPGRADE_ALL_RESOURCES_TILES_TO_LEV', '将所有资源田升至 5 级。');
tz_def('TZ_UPGRADE_YOUR_GRANARY_TO_LEVEL_3', '将粮仓升至 3 级。');
tz_def('TZ_UPGRADE_YOUR_MAIN_BUILDING_TO_LEVE', '将主建筑升至 5 级。');
tz_def('TZ_UPGRADE_YOUR_WAREHOUSE_TO_LEVEL_7', '将仓库升至 7 级。');
tz_def('TZ_USE', '使用');
tz_def('TZ_USED_FOR_RALLY_POINT_AND_MARKETPLA', '用于集结点和市场：');
tz_def('TZ_USERNAME', '用户名');
tz_def('TZ_USER_DEFINED_GRAPHIC_PACK', '自定义图形包');
tz_def('TZ_USE_IT_FOR_PLUS_OR_ANY_ADVANTAGE', '。可用于 Plus 或任何优势。');
tz_def('TZ_US_MM_DD_YY_12H', '美国 (mm/dd/yy 12h)');
tz_def('TZ_UTC_1', 'UTC+1');
tz_def('TZ_UTC_10', 'UTC+10');
tz_def('TZ_UTC_10_2', 'UTC-10');
tz_def('TZ_UTC_11', 'UTC+11');
tz_def('TZ_UTC_11_2', 'UTC-11');
tz_def('TZ_UTC_12', 'UTC+12');
tz_def('TZ_UTC_1_2', 'UTC-1');
tz_def('TZ_UTC_2', 'UTC+2');
tz_def('TZ_UTC_2_2', 'UTC-2');
tz_def('TZ_UTC_3', 'UTC+3');
tz_def('TZ_UTC_3_2', 'UTC-3');
tz_def('TZ_UTC_4', 'UTC+4');
tz_def('TZ_UTC_4_2', 'UTC-4');
tz_def('TZ_UTC_5', 'UTC+5');
tz_def('TZ_UTC_5_2', 'UTC-5');
tz_def('TZ_UTC_6', 'UTC+6');
tz_def('TZ_UTC_6_2', 'UTC-6');
tz_def('TZ_UTC_7', 'UTC+7');
tz_def('TZ_UTC_7_2', 'UTC-7');
tz_def('TZ_UTC_8', 'UTC+8');
tz_def('TZ_UTC_8_2', 'UTC-8');
tz_def('TZ_UTC_9', 'UTC+9');
tz_def('TZ_UTC_9_2', 'UTC-9');
tz_def('TZ_VERSION', '版本：');
tz_def('TZ_VILLAGE_EXP', '村庄扩张');
tz_def('TZ_VILLAGE_YOU_GET', '村庄，您将获得');
tz_def('TZ_VILLAGE_YOU_WILL_BE_CREDITED_WITH', '村庄，您将获得');
tz_def('TZ_VIP_ACCOUNT_10_GOLD_7_DAYS', 'VIP 账户（10 金币 – 7 天）');
tz_def('TZ_VISIT', '访问：');
tz_def('TZ_VOTE', '投票');
tz_def('TZ_WAIT_24H', '等待：24 小时');
tz_def('TZ_WAIT_INSTANT_AFTER_IPN', '等待：IPN 后即时');
tz_def('TZ_WARNING_CATAPULT_WILL', '警告：投石车将');
tz_def('TZ_WE_STRIVE_TO_ENSURE_SPEEDY_PROCESS', '我们力求快速处理！');
tz_def('TZ_WHY_CAN_T_I_FINISH_SOME_BUILDINGS', '为什么有些建筑不能用金币完成？');
tz_def('TZ_WILL_BE_ATTACKED_BY_CATAPULT_S', '（将被投石车攻击）');
tz_def('TZ_WILL_SPAWN_IN', '将出现于：');
tz_def('TZ_WOODCUTTER_INSTANTLY_COMPLETED', '伐木场已立即完成。');
tz_def('TZ_WORLD_STATS', '世界统计');
tz_def('TZ_WRITE_THE_CODE', '输入代码');
tz_def('TZ_WRONG_DOMAIN_THERE_IS_E_G_NO_AOL_D', '域名错误：例如没有 @aol.de，只有 @aol.com');
tz_def('TZ_YOUR_ACCOUNT_HAS_BEEN_SUCCESSFULLY', '您的账户已成功激活。');
tz_def('TZ_YOUR_VILLAGE_AND_YOUR_NEIGHBOURS', '您的村庄和邻居');
tz_def('TZ_YOU_CAN_UNDO_THE_REGISTRATION_AND', '您可以撤销注册并使用以下方式重新注册');
tz_def('TZ_YOU_CAN_USE_THIS_GOLD_FOR_PLUS_OR', '。您可以将此金币用于 Plus 或任何金币优势。');

// ===== i18n etape 2 (lot suivant) =====
tz_def('TZ_ACCOUNT_OR_INCREASE_YOUR_RESOURCE', '-账户或提高您的资源产量。为此请点击');
tz_def('TZ_ADDITIONALLY_THE_TRAVIAN_TEAM_WILL', '此外，Travian 团队不会向账户所有者以外的任何人提供有关封禁的信息。');
tz_def('TZ_ADVERTISEMENT_OF_ANY_KIND_THAT_HAS', '未经 Travian 团队许可的任何形式广告均不允许。');
tz_def('TZ_AFTERWARDS_BOTH_PARTIES_MUST_REQUE', '之后，双方必须通过密码找回功能申请其新账户的密码。');
tz_def('TZ_AFTER_TAKING_CARE_OF_YOUR_RESOURCE', '在保证资源供应后，您可以开始扩张您的村庄。');
tz_def('TZ_ANY_SALES_OR_PURCHASES_CONCERNING', '任何涉及真实货币、关于账户、单位、村庄、资源、服务或 Travian 任何其他方面的买卖均不允许。出售 Travian 账户以及与拍卖网站或其他金钱交易相关的任何间接转让（即使作为礼物）均不允许。');
tz_def('TZ_AS_A_LEADER_YOU_CAN_ONLY_CHANGE_YO', '作为领袖，您只能更改您的头衔。您的权限保持最高。');
tz_def('TZ_A_SITTER_CAN_LOG_INTO_YOUR_ACCOUNT', '代理人可以使用您的名字和他/她的密码登录您的账户。您最多可以有两名代理人。');
tz_def('TZ_A_WAREHOUSE_AND_A_GRANARY_ENABLE_Y', '仓库和粮仓让您能储存更多资源。地窖可保护您的资源不被敌方掠夺者偷走。');
tz_def('TZ_BECAUSE_YOU_ARE_THE_ALLIANCE_FOUND', '由于您是联盟创始人，离开前需要选择一位接替的创始人。');
tz_def('TZ_BEFORE_YOU_EXPAND_YOUR_VILLAGE_S_B', '在扩建村庄建筑之前，您应该开发一些资源田以增加资源供应。');
tz_def('TZ_BLACKMAILING_PLAYERS_IN_A_WAY_THAT', '以违反 Travian 任何规则（依据一般条款与条件）的方式勒索玩家。');
tz_def('TZ_COMPLETE_CONSTRUCTION_ORDERS_AND_R', '立即完成此村庄的建造订单和研究');
tz_def('TZ_DISPLAYING_BATTLE_REPORTS_OR_MESSA', '未经双方同意公开展示战报或消息。');
tz_def('TZ_EACH_PLAYER_MAY_ONLY_OWN_AND_PLAY', '每位玩家每个服务器只能拥有并使用一个账户。');
tz_def('TZ_ENGLISH_IS_THE_ONLY_LANGUAGE_TOLER', '消息和描述中只允许使用英语。');
tz_def('TZ_FOLLOWING_BEHAVIOR_IS_PUNISHABLE_A', '以下行为将受到处罚，适用于所有描述、账户名、联盟名、村庄名和消息：');
tz_def('TZ_HERE_YOU_CAN_CHANGE_TRAVIAN_S_DISP', '您可以在此更改 Travian 显示的时间以符合您的时区。');
tz_def('TZ_HERE_YOU_CAN_HAVE_A_LOOK_AT_YOUR_V', '您可以在此查看您村庄的周边区域和邻居');
tz_def('TZ_HOWEVER_IT_IS_PERMISSIBLE_TO_TRANS', '但是，允许将账户密码转交给在不同游戏世界游玩（或完全不游玩）的一人或多人，以便共同使用一个账户。');
tz_def('TZ_IF_INDIVIDUAL_REGULATIONS_OF_THIS', '如果本规则中的个别条款被证明在任何方面无效，不影响本规则其余条款的有效性。管理员承诺尽快用新条款替换无效条款。');
tz_def('TZ_IF_THERE_IS_AN_OFFENCE_AGAINST_THE', '如果违反这些游戏规则，多猎手以及必要时管理员将封禁相关账户并决定适当的处罚。处罚总是会超过违反规则所得的收益。');
tz_def('TZ_IF_YOUR_ALLIANCE_WANTS_TO_USE_AN_E', '如果您的联盟想使用外部论坛，可以在此输入网址。');
tz_def('TZ_IMPERSONATING_OFFICIALS_OR_OFFICIA', '以任何方式假冒官方人员或官方职位均属违法。');
tz_def('TZ_INCITING_MANIPULATING_ENCOURAGING', '煽动、操纵、鼓励、协助或与他人串通违反任何 Travian 规则均不允许。这些规则无一例外地适用于将要删除或正在删除账户的玩家。');
tz_def('TZ_INTO_YOUR_PROFILE_BY_ADDING_IT_TO', '添加到两个描述栏之一，即可加入您的个人资料。');
tz_def('TZ_IN_ORDER_TO_ACTIVATE_YOUR_ACCOUNT', '要激活您的账户，请输入代码或点击电子邮件中的链接。');
tz_def('TZ_IN_ORDER_TO_PLAY_TRAVIAN_YOU_NEED', '要游玩 Travian，您需要一个有效的电子邮件地址以接收激活码。在特殊情况下，此邮件可能无法送达。');
tz_def('TZ_IN_ORDER_TO_QUIT_THE_ALLIANCE_YOU', '出于安全原因，退出联盟时您必须再次输入密码。');
tz_def('TZ_IN_ORDER_TO_SWITCH_AN_ACCOUNT_WITH', '若要在同一游戏世界与他人互换账户，双方必须从该账户当前注册的电子邮件地址向 admin@travian.com 发送电子邮件。邮件须包含以下信息：');
tz_def('TZ_IN_THE_BEGINNING_YOUR_SMALL_VILLAG', '一开始，您的小村庄只有一座建筑。');
tz_def('TZ_IN_TRAVIAN_YOU_ARE_NOT_ALONE_YOU_I', '在 Travian 中您并不孤单；您会与 Travian 世界中成千上万的其他玩家互动。');
tz_def('TZ_IT_S_PART_OF_DIPLOMATIC_ETIQUETTE', '在发送提议之前先与另一个联盟沟通是外交礼节的一部分。');
tz_def('TZ_MULTIACCOUNTS_ON_THE_SPEED_SERVER', '极速服务器上的多账户以及人口少于 100 的多账户可被立即删除，恕不预先警告。');
tz_def('TZ_NOW_YOU_HAVE_FULFILLED_ALL_PREREQU', '现在您已满足建造市场所需的所有前置条件。');
tz_def('TZ_NOW_YOU_KNOW_EVERYTHING_IMPORTANT', '现在您已了解关于 Travian 的所有重要内容。注册后即可开始游戏！');
tz_def('TZ_NO_EVERY_GOLD_FEATURE_WORKS_STANDA', '不需要。只要您有足够的金币，每项金币功能都可独立使用。');
tz_def('TZ_NO_REAL_WORLD_POLITICS_ARE_ALLOWED', '名称、消息和描述中不允许出现现实世界政治内容。');
tz_def('TZ_PARTICIPATION_IN_ABUSIVE_DEFAMATOR', '参与辱骂、诽谤、性别歧视、种族主义或亵渎性言语；贬低任何宗教、种族、国家、性别、年龄群体或性取向；以现实生活中的行为威胁他人。');
tz_def('TZ_PLAYERS_MAY_TALK_TO_THE_MULTIHUNTE', '玩家可通过游戏内消息（IGM）或电子邮件与封禁他们的多猎手或管理员沟通。封禁、处罚或删除不得在公开场合（如聊天或论坛）讨论。申诉必须用英语书写。');
tz_def('TZ_PLEASE_ENTER_YOUR_OLD_AND_YOUR_NEW', '请输入您的旧电子邮件地址和新电子邮件地址。然后您将在两个地址收到一段代码，需在此处输入。');
tz_def('TZ_PLUS_DOES_NOT_INCLUDE_PRODUCTION_B', 'Plus 不包含产量加成。您必须分别为每种资源购买 +25%，在');
tz_def('TZ_PROGRAM_ERRORS_ALSO_CALLED_BUGS_MA', '程序错误（也称 bug）不得用于谋取私利。滥用可能导致账户受罚。');
tz_def('TZ_RESIDENCE_PALACE_AND_WORLD_WONDER', '出于游戏性原因，官邸、宫殿和世界奇迹村庄被排除在外。');
tz_def('TZ_RESOURCES_BUILDINGS_VILLAGES_OR_TR', '暂停期间损失的资源、建筑、村庄或部队不计为处罚，且不会由 Travian 团队补偿。任何玩家无权就因暂停而损失的 Plus/金币时间索要赔付或补偿。');
tz_def('TZ_SHOOT_WITH_A_NORMAL_ATTACK_THEY_DO', '在普通攻击时射击（掠夺时不射击！）');
tz_def('TZ_SOMETIMES_THE_EMAIL_IS_MOVED_TO_TH', '有时电子邮件会被移至垃圾邮件文件夹。如需进一步帮助请点击');
tz_def('TZ_THERE_ARE_FOUR_DIFFERENT_TYPES_OF', 'Travian 中有四种不同的资源：木材、黏土、铁和粮食。');
tz_def('TZ_THERE_IS_NO_COMPENSATION_FOR_DAMAG', '对于代理人造成的损害不予补偿。账户所有者对其账户所选代理人的行为负全部责任。如果账户代理人不遵守这些规则及 Travian 的一般条款与条件，账户所有者和代理人均可能被追责并受罚。');
tz_def('TZ_THERE_IS_NO_COMPENSATION_FOR_DAMAG_2', '对于知晓账户密码者造成的损害不予补偿。获得密码的人须遵守 Travian 规则及一般条款与条件。');
tz_def('TZ_THERE_IS_NO_SPECIAL_TREATMENT_FOR', '在游戏规则方面，对 Travian Plus/金币用户没有特殊待遇，无论是处理案件所需时间还是处罚。');
tz_def('TZ_THE_E_MAIL_ADDRESS_USED_FOR_THE_RE', '用于注册账户的电子邮件地址必须由注册该账户的人员个人独占控制。无论存在任何其他个人或联盟协议，拥有该账户当前注册电子邮件地址的人被视为账户所有者。账户所有者对该账户的所有行为负全部责任。');
tz_def('TZ_THE_FOLLOWING_SET_OF_RULES_ARE_IN', '以下规则与 Travian 的一般条款与条件相结合。您应熟悉一般条款与条件，以确认哪些被允许、哪些被禁止，尤其是在账户因违反规则被封禁的情况下。');
tz_def('TZ_THE_GAME_MUST_BE_PLAYED_WITH_AN_UN', '游戏必须使用未经修改的网络浏览器游玩。使用使账户操作自动化的脚本或机器人违反规则。');
tz_def('TZ_THE_OWNER_OF_AN_ACCOUNT_MAY_NOT_TR', '账户所有者不得将账户密码转交给在同一游戏世界（服务器）游玩的任何人。此外，故意在同一游戏世界选择与他人相同的密码属违法；任何此类行为均被视为多账户，如本规则所定义。');
tz_def('TZ_THE_PLAYERS_IN_YOUR_SURROUNDING_AR', '您周边区域的玩家对您最为重要。借助地图，您可以很好地了解他们是谁。');
tz_def('TZ_THE_REGISTRATION_WAS_SUCCESSFUL_IN', '注册成功。接下来几分钟内您将收到一封含访问信息的电子邮件。');
tz_def('TZ_THE_SUPPORT_IS_A_GROUP_OF_EXPERIEN', '客服是一群经验丰富的玩家，他们将乐意回答您的问题。');
tz_def('TZ_THE_TRAVIAN_TEAM_RESERVES_THE_RIGH', 'Travian 团队保留随时更改规则的权利。');
tz_def('TZ_TO_BRING_IN_NEW_PLAYERS_INVITE_THE', '要带来新玩家，请通过电子邮件邀请他们或分享您的推荐链接。');
tz_def('TZ_VACATION_MODE_CANNOT_BE_ACTIVATED', '无法启用度假模式 – 未满足条件');
tz_def('TZ_WE_WILL_SHOW_YOU_HOW_TO_EXPAND_YOU', '我们将在下一页向您展示如何扩张您的村庄，使其成为一座强大而繁荣的城市。');
tz_def('TZ_YOU_CAN_DELETE_YOUR_ACCOUNT_HERE_A', '您可以在此删除您的账户。开始注销后，需三天才能完成账户注销。您可在最初 24 小时内取消此流程。');
tz_def('TZ_YOU_DON_T_HAVE_ENOUGH_GOLD_YOU_NEE', '您的金币不足。即时拆除需要 10 金币。');
tz_def('TZ_YOU_HAVE_BEEN_ENTERED_AS_SITTER_ON', '您已被设为以下账户的代理人。您可以点击红色 X 取消。');

// ===== i18n composites (Simulateur) =====
tz_def('TZ_NUMBER', '数量');
tz_def('TZ_LVL', '等级');

// ===== i18n reliquat multi-lignes =====
tz_def('TZ_ML_LEADER_DEMOLITION_EMBASSY', '由于您是联盟的领袖，您当前大使馆的拆除无法开始，因为它仍保有您所有的');
tz_def('TZ_ML_CHANGELOG_120BUGS', '修复超过 120 个 bug，神器完全修复，投石车和冲车完全修复，自动化纳塔/神器/世界奇迹村庄/世界奇迹建筑图纸，新战斗公式（比旧的更精确），神器自动激活，重写了大量代码。详见 readme 文件！');
tz_def('TZ_ML_CHANGELOG_NEWFORUM', '全新论坛系统，Travian 式陷阱公式，修复总管，使用 Plus 时铁匠铺和兵工厂双研究队列');
tz_def('TZ_ML_GOLD_RESERVE', '基本上，我们会在付款后立即预留所订购的金币数量。如有任何问题，请发送电子邮件至我们的');
tz_def('TZ_ML_GPACK_NOTFOUND', '未找到图形包。可能由以下原因导致：');
tz_def('TZ_ML_GPACK_ALLOWED_SAVE', '显示允许的图形包。保存您的选择以激活它。');
tz_def('TZ_ML_GPACK_ALTER_APPEARANCE', '使用图形包，您可以改变 Travian 的外观。您可以从列表中选择一个，或提供自定义路径。');
tz_def('TZ_ML_QUESTIONS_MULTIHUNTER', '。如果您有疑问或想举报违规行为，可以给多猎手发消息。');
tz_def('TZ_ML_AWAY_NO_SITTER', '如果您打算长时间离开且不想设置代理人，可以启用');
tz_def('TZ_ML_ACCOUNT_FROZEN', '。在此期间，您的账户基本处于冻结状态。资源、部队或研究都不会推进，您的村庄也不会被攻击。请记住，这只冻结您的 Travian，而非时间。');
tz_def('TZ_ML_ACTIVATION_RESENT', '。然后将重新发送激活码');
tz_def('TZ_ML_TWO_SITTERS_RIGHT', '每位玩家有权指定两名代理人，在所有者不在时代为操作账户。代理人必须以账户的最大利益操作其所代管的账户。滥用此功能将受到处罚。');
tz_def('TZ_ML_SAME_COMPUTER_SITTER', '使用同一台电脑并希望访问彼此账户的玩家必须使用代理人功能。');
tz_def('TZ_ML_POLITE_TONE', '所有人都必须以礼貌、友好的语气交流。多猎手可不经警告更改不当的个人资料和村庄名称。');
tz_def('TZ_ML_MATERIAL_UNDERAGE', '发布或传播任何不适合未成年人的内容。');

// ===== i18n reliquat final =====
tz_def('TZ_NO_BEGINNER_PROT2', '无新手保护');
tz_def('TZ_SERVER_RUNNING_ON', '▶ 服务器运行于');

// ===== task A: re-wired reverted templates =====
tz_def('TZ_HERO', "英雄");
tz_def('TZ_SEND_UNITS_BACK_TO', "将部队遣返至");
tz_def('TZ_CONFIRM_DEMOLISH_COMPLETE_1', "你确定要彻底拆除 ");
tz_def('TZ_CONFIRM_DEMOLISH_COMPLETE_2', " 吗？需花费 10 金币。\n该建筑将瞬间消失，且无法撤销。");
tz_def('TZ_CONFIRM_LAST_EMBASSY_L3', "警告！\n\n你即将拆除最后一座 3 级大使馆！\n\n由于你是联盟领袖且没有其他成员，拆除完成后联盟将被解散。");
tz_def('TZ_CONFIRM_LAST_EMBASSY_L1', "警告！\n\n你即将拆除你最后一座大使馆！\n\n由于你身处联盟中，拆除完成后你将自动退出该联盟。");
tz_def('TZ_TRADE', "贸易");

// ===== reports section (noticeClass tooltips) =====
tz_def('TZ_RPT_SCOUT', "侦察报告");
tz_def('TZ_RPT_WON_ATK_NOLOSS', "作为攻击方获胜且无损失");
tz_def('TZ_RPT_WON_ATK_LOSS', "作为攻击方获胜但有损失");
tz_def('TZ_RPT_LOST_ATK_LOSS', "作为攻击方失败且有损失");
tz_def('TZ_RPT_WON_DEF_NOLOSS', "作为防御方获胜且无损失");
tz_def('TZ_RPT_WON_DEF_LOSS', "作为防御方获胜但有损失");
tz_def('TZ_RPT_LOST_DEF_LOSS', "作为防御方失败且有损失");
tz_def('TZ_RPT_LOST_DEF_NOLOSS', "作为防御方失败且无损失");
tz_def('TZ_RPT_REINF_ARRIVED', "增援已抵达");
tz_def('TZ_RPT_WOOD_DELIVERED', "木材已送达");
tz_def('TZ_RPT_CLAY_DELIVERED', "黏土已送达");
tz_def('TZ_RPT_IRON_DELIVERED', "铁矿已送达");
tz_def('TZ_RPT_CROP_DELIVERED', "粮食已送达");
tz_def('TZ_RPT_WON_SCOUT_ATK', "作为攻击方侦察成功");
tz_def('TZ_RPT_LOST_SCOUT_ATK', "作为攻击方侦察失败");
tz_def('TZ_RPT_WON_SCOUT_DEF', "作为防御方侦察成功");
tz_def('TZ_RPT_LOST_SCOUT_DEF', "作为防御方侦察失败");

// ===== report topic connectors (display-time localization) =====
tz_def('TZ_RT_ATTACKS', "攻击");
tz_def('TZ_RT_REINFORCEMENT', "增援");
tz_def('TZ_RT_SCOUTS', "侦察");
tz_def('TZ_RT_SEND_RES_TO', "运送资源至");
tz_def('TZ_RT_WAS_ATTACKED', "遭到攻击");
tz_def('TZ_RT_REINF_IN', "增援于");
tz_def('TZ_RT_ELDERS_REINF', "长老村增援");
tz_def('TZ_RT_UNOCC_OASIS', "无人占领的绿洲");
tz_def('TZ_RT_NEW_VILLAGE', "已建立新村庄");
tz_def('TZ_RT_VALLEY_OCCUPIED', "拓殖失败（山谷已被占领）");
tz_def('TZ_NEW_VILLAGE_MSG', "你已建立一个新村庄：");
tz_def('TZ_VALLEY_OCCUPIED_MSG', "你的拓荒者无法在此定居——该山谷已被其他玩家占领。他们正在返回途中。");

// ===== 玩家资料页 (#189) =====
tz_def('AGE', '年龄');
tz_def('CAPITAL_TAG', '首都');
tz_def('WRITE_MESSAGE_UNAVAILABLE', '无法发送消息');
tz_def('PROFILE_FLAG_ADMIN', '该玩家是管理员。');
tz_def('PROFILE_FLAG_MULTIHUNTER', '该玩家是多账号猎人。');
tz_def('PROFILE_FLAG_BANNED', '该玩家已被封禁。');
tz_def('PROFILE_FLAG_VACATION', '该玩家处于度假模式。');

// ===== 游戏内手册首页 (#189) =====
tz_def('BUILDINGS', '建筑');
tz_def('INFRASTRUCTURE', '基础设施');
tz_def('FORWARD', '下一页');
tz_def('NEW_FEATURES', '新功能');
tz_def('NEW_WINDOW', '新窗口');
tz_def('MANUAL_INTRO', '此游戏内帮助让你随时查阅重要信息。');
tz_def('MANUAL_NEW_FEATURES_DESC', '这些是你在原版 Travian T3.6 游戏中找不到的新功能。你可以在此详细了解所有新功能。');
tz_def('MANUAL_FAQ', 'Travian 常见问题');
tz_def('MANUAL_FAQ_DESC', '此游戏内帮助仅提供简要信息。更多信息请访问');
tz_def('ADM_SPANISH', '西班牙语');

////////////////////////////////////////////////////////////////////////
// 注册页(anmelden.php)文案 —— 2026-12-03 补齐（原 40 个 key 全部缺失，
// regText() 一直落到英文硬编码兜底）
////////////////////////////////////////////////////////////////////////
// 部落名（en.php 有、zh.php 缺，注册页会 fallback 成英文）
tz_def('TRIBE7', '埃及人');
tz_def('TRIBE8', '斯巴达人');
tz_def('TRIBE9', '维京人');

// 注册向导步骤
tz_def('REG_STEP1_TITLE', '选择你的种族');
tz_def('REG_STEP2_TITLE', '选择起始位置');
tz_def('REG_STEP3_TITLE', '确认你的选择');
tz_def('REG_TRIBE_INTRO', '伟大的帝国始于重要的抉择！你是热爱竞争的进攻型玩家，还是时间投入有限？又或者你是团队型玩家，喜欢发展繁荣的经济来锻造利器？');
tz_def('REG_POS_INTRO', '你想从哪里开始建立你的帝国？选择「推荐」区域可获得最理想的地理位置，也可以选择你朋友所在的区域，与他们并肩作战！');
tz_def('REG_RECAP_INTRO', '确认你的选择，取一个角色名，开始你的冒险');
tz_def('REG_CONFIRM', '确认');
tz_def('REG_BACK', '返回');
tz_def('REG_CHANGE', '修改');
tz_def('REG_PLAY', '开始游戏');
tz_def('REG_AVATAR', '输入你的角色名：');
tz_def('REG_AVATAR_HINT', '这是你在游戏世界中的角色名。');

// 部落特性（罗马 TRIBE1）
tz_def('TRIBE1_L1', '时间投入要求中等');
tz_def('TRIBE1_L2', '村庄发展速度最快');
tz_def('TRIBE1_L3', '部队非常强大但造价昂贵');
tz_def('TRIBE1_L4', '新手上手难度较高');

// 部落特性（条顿 TRIBE2）
tz_def('TRIBE2_L1', '时间投入要求高');
tz_def('TRIBE2_L2', '前期掠夺能力强');
tz_def('TRIBE2_L3', '步兵强大且价格便宜');
tz_def('TRIBE2_L4', '适合进攻型玩家');

// 部落特性（高卢 TRIBE3）
tz_def('TRIBE3_L1', '时间投入要求低');
tz_def('TRIBE3_L2', '掠夺保护与出色的防御');
tz_def('TRIBE3_L3', '出色的快速骑兵');
tz_def('TRIBE3_L4', '非常适合新手');

// 部落特性（匈人 TRIBE6）
tz_def('TRIBE6_L1', '时间投入要求高');
tz_def('TRIBE6_L2', '骑兵异常强大');
tz_def('TRIBE6_L3', '需要他人保护');
tz_def('TRIBE6_L4', '不推荐新手使用！');

// 部落特性（埃及人 TRIBE7）
tz_def('TRIBE7_L1', '时间投入要求低');
tz_def('TRIBE7_L2', '可获得更丰富的资源');
tz_def('TRIBE7_L3', '出色的防御单位');
tz_def('TRIBE7_L4', '非常适合新手');

// 部落特性（斯巴达人 TRIBE8）
tz_def('TRIBE8_L1', '时间投入要求中等');
tz_def('TRIBE8_L2', '粮食消耗效率高');
tz_def('TRIBE8_L3', '战后恢复更容易');
tz_def('TRIBE8_L4', '推荐活跃的新手使用');

// 部落特性（维京人 TRIBE9）
tz_def('TRIBE9_L1', '时间投入要求高');
tz_def('TRIBE9_L2', '无畏的掠夺者，进攻强大');
tz_def('TRIBE9_L3', '前期防御较弱');
tz_def('TRIBE9_L4', '不推荐新手使用！');

////////////////////////////////////////////////////////////////////////
// 手册/兵种/建筑描述 —— 2026-12-03 补齐（247 条，原 zh 全缺，
// regText/loader 一直回落英文。对应 en.php 的 MANUAL_UDESC_/MANUAL_DESC_/ANL_）
////////////////////////////////////////////////////////////////////////
tz_def('ANL_ACADEMY', '学院');
tz_def('ANL_ACADEMY_DESC', '学院可以研发新的兵种。提高学院等级即可研究更高级的兵种。');
tz_def('ANL_ARMOURY_DESC', '武库的熔炉为战士打造盔甲。提高等级即可制造更精良的盔甲。');
tz_def('ANL_ATTACK_VALUE', '攻击值');
tz_def('ANL_BARRACKS', '兵营');
tz_def('ANL_BARRACKS_DESC', '兵营用于训练步兵。等级越高，训练速度越快。');
tz_def('ANL_BLACKSMITH_DESC', '铁匠铺的熔炉为战士打造兵器。提高等级即可制造更精良的武器。');
tz_def('ANL_BUILDINGS', '建筑');
tz_def('ANL_BUILDINGS_INTRO_1', '开局应先打好经济基础。为此需要扩建 18 块资源田（村庄总览）。资源田分四类：伐木场、黏土坑、铁矿和农田。点击其中一块可查看详情并选择扩建。');
tz_def('ANL_BUILDINGS_INTRO_2', '到游戏中期，村庄里的建筑也变得重要。要建造新建筑，点击任意绿色椭圆地块，就会列出所有可建造的建筑。');
tz_def('ANL_BUILDINGS_INTRO_3', '有些建筑必须先满足前置建筑条件才能建造。');
tz_def('ANL_CAPITAL_DESC', '首都是唯一能建造石匠作坊的地方，也是唯一能把资源田升到 10 级以上的村庄。');
tz_def('ANL_CONQUER_VILLAGE_A1', '这需要至少 10 级官邸或宫殿，以及一个可攻占的敌方村庄。此外还需要足够的文化点——与建立新村庄相同。玩家最后一个村庄无法被攻占，其首都同样不可攻占。');
tz_def('ANL_CONQUER_VILLAGE_A2', '一旦在学院研发出城镇管理者（参议员、酋长或头领），就可在官邸或宫殿中像训练拓荒者一样训练他。但训练管理者之前不能已训练过拓荒者。攻村时，需先摧毁敌方官邸或宫殿，再让管理者多次进攻该村。村庄忠诚度降到零后即归你所有。此后应建造宫殿或官邸来重新提升忠诚度。');
tz_def('ANL_CONQUER_VILLAGE_Q', '我该如何攻占一个村庄？');
tz_def('ANL_CONSTRUCTION_TIME_LEVEL1', '1 级建造时间：');
tz_def('ANL_CRANNY', '地窖');
tz_def('ANL_CRANNY_DESC', '地窖用于在村庄被攻击时藏匿一部分资源，这些资源无法被偷走。1 级可藏匿 100 单位。');
tz_def('ANL_CRANNY_DOUBLE', '地窖容量翻倍');
tz_def('ANL_CROP_EXAMPLE_1', '（例如 10）你的粮食产量减去因（例如 5）产生的粮食消耗后显示。总产量显示在右上角，例如 5/15。');
tz_def('ANL_CROP_EXAMPLE_2', '例中 8 是粮食消耗，15 是总产量，15 - 8 = 每小时 7 单位粮食。');
tz_def('ANL_CROP_EXAMPLE_HTML', '例中 8 是粮食消耗，15 是总产量，15 - 8 = 每小时 7 单位粮食。');
tz_def('ANL_CROP_EXPLAIN_HTML', '生产界面显示你的粮食产量减去因人口和部队产生的粮食消耗。总产量显示在右上角。');
tz_def('ANL_CULTURE_POINTS_A', '建造和扩建建筑可获得文化点。已产出的文化点可在官邸和宫殿中查看，那里还会显示建立额外村庄所需的文化点。');
tz_def('ANL_CULTURE_POINTS_MORE_VILLAGES', '村庄越多，建立或攻占新村庄所需的文化点就越多。文化点不会损失，但新村庄需要更多。');
tz_def('ANL_CULTURE_POINTS_NEEDED', '建立额外村庄所需文化点');
tz_def('ANL_DEF_CAVALRY', '对骑兵防御值');
tz_def('ANL_DEF_INFANTRY', '对步兵防御值');
tz_def('ANL_EMBASSY_DESC', '加入联盟需要大使馆。3 级大使馆即可自建联盟。每升一级，联盟成员上限增加 3 人。');
tz_def('ANL_FAQ_ALLIANCE', '建立联盟需要 3 级大使馆。加入联盟只需 1 级大使馆，当然还需要一封邀请。');
tz_def('ANL_FAQ_BUILD_RALLY_POINT_Q', '如何建造集结点？');
tz_def('ANL_FAQ_DEFEND_VILLAGE_A', '只要村庄里有部队（你自己的或来支援的），他们就会自动防御村庄。');
tz_def('ANL_FAQ_DEFEND_VILLAGE_Q', '我该如何防御村庄？');
tz_def('ANL_FAQ_FOUND_ALLIANCE_Q', '如何建立联盟？');
tz_def('ANL_FAQ_FOUND_CONQUER_FULL', '建立新村庄需要三名拓荒者。攻占村庄需要一名管理者（参议员、酋长或头领），可在 10 级宫殿或官邸中训练。此外还需要一定数量的');
tz_def('ANL_FAQ_FOUND_CONQUER_PREFIX', '建立新村庄需要三名拓荒者。攻占村庄需要一名管理者（参议员、酋长或头领），可在 10 级宫殿或官邸中训练。此外还需要一定数量的');
tz_def('ANL_FAQ_FOUND_CONQUER_Q', '如何建立或攻占新村庄？');
tz_def('ANL_FAQ_LOSE_VILLAGE_A', '任何村庄都能被投石机轰到 0 人口，只要不是你账号最后一个村庄，不久后就会消失。唯一无法被攻占的是首都——但注意首都仍可被摧毁。');
tz_def('ANL_FAQ_LOSE_VILLAGE_Q', '我会失去村庄吗？');
tz_def('ANL_FAQ_LOW_PLUNDER_A', '有两个原因。其一，每种部队的载重都有上限。其二，对方可能有 <i><?php echo CRANNY; ?></i>，村民会自动藏起一部分资源，你的掠夺部队找不到。');
tz_def('ANL_FAQ_LOW_PLUNDER_Q', '为什么我的部队掠夺到的资源这么少？');
tz_def('ANL_FAQ_RALLY_POINT_LOCATION', '集结点只能建在一个位置：村庄中心右侧的草地上。');
tz_def('ANL_FAQ_RENAME_VILLAGE_A', '先点击 <i><?php echo VILLAGES; ?></i> 下方要保留的村庄，再点击左侧 <i><?php echo PROFILE; ?></i>，然后点 <i><?php echo CHANGE_PROFILE; ?></i>。在 <i><?php echo VILLAGE_NAME; ?></i> 框中修改名称后点确定。');
tz_def('ANL_FAQ_RENAME_VILLAGE_Q', '如何修改村庄名称？');
tz_def('ANL_FAQ_TRAIN_TROOPS_A', '需要至少 1 级集结点和至少 3 级主建筑。具备之后即可建造兵营，在兵营中训练步兵。');
tz_def('ANL_FAQ_TRAIN_TROOPS_Q', '如何训练部队？');
tz_def('ANL_FOUND_VILLAGE_A', '建立新村庄需要 3 名拓荒者、地图上的空位和足够的文化点。无需研发拓荒者：拥有 10、15 或 20 级宫殿，或 10、20 级官邸即可直接训练。建造宫殿需 5 级主建筑和大使馆，建造官邸只需 5 级主建筑。训练出 3 名拓荒者后，在地图上选一个空位点击"建立新村庄"（提示：每种资源需 750 单位！），拓荒者便会离开母村为你建立新村庄。');
tz_def('ANL_FOUND_VILLAGE_Q', '如何建立新村庄？');
tz_def('ANL_GALLIC_TROOPS', '高卢部队');
tz_def('ANL_GAULS', '高卢');
tz_def('ANL_GAUL_ALT', '高卢人');
tz_def('ANL_GAUL_CRANNY', '高卢：地窖容量翻倍。');
tz_def('ANL_GAUL_DESC_1', '高卢是 Travian 三个部落中最爱好和平的。部队专为出色的防御而训练，但进攻能力仍可与其他两族抗衡。高卢人天生善骑，马匹以速度著称——他们的骑兵能精准打击敌人最要害处并迅速解决战斗。');
tz_def('ANL_GAUL_DESC_2', '这个部落非常容易防守，但采取激进战术同样可行。这让你有机会朝任何战略方向发展（防守或进攻、独狼或可靠的帮手、商人或掠夺者、步兵或骑兵、拓荒者或征服者），不过需要一点经验和天赋。');
tz_def('ANL_GAUL_DESC_3', '对于新手，以及还不确定自己想怎么玩的玩家，高卢是理想选择。');
tz_def('ANL_GAUL_MERCHANT', '商人可载 750 单位资源（速度：24 格/小时）');
tz_def('ANL_GAUL_MERCHANT_750', '高卢：每名商人可载 750 单位资源。');
tz_def('ANL_GAUL_PALISADE_BONUS', '栅栏提供中等防御加成');
tz_def('ANL_GAUL_SPEED_BONUS', '速度优势：游戏中最快的部队');
tz_def('ANL_GRANARY', '粮仓');
tz_def('ANL_GRANARY_DESC', '农场产出的粮食存放在粮仓。提高等级即可扩大粮仓容量。');
tz_def('ANL_GREAT', '大');
tz_def('ANL_GREAT_BARRACKS', '大兵营');
tz_def('ANL_GREAT_STABLE', '大马厩');
tz_def('ANL_HOW_GET_CULTURE_POINTS', '如何获得文化点？');
tz_def('ANL_LEVEL', '等级');
tz_def('ANL_MAIN_BUILDING', '主建筑');
tz_def('ANL_MAIN_BUILDING_DESC', '村庄的建筑大师住在主建筑里。等级越高，建筑大师完成新建筑的速度越快。');
tz_def('ANL_MARKETPLACE', '市场');
tz_def('ANL_MARKETPLACE_DESC', '在市场可以与其他玩家交易资源。等级越高，同时可运输的资源越多。');
tz_def('ANL_PALACE', '宫殿');
tz_def('ANL_PALACE_DESC', '帝国的国王或女王住在宫殿里。宫殿同时只能建在一个村庄中，可用于把该村庄宣布为首都。首都无法被攻占。');
tz_def('ANL_PALACE_SETTLERS_ADMIN', '10、15、20 级时可训练三名拓荒者或一名管理者（参议员、酋长或头领）。');
tz_def('ANL_POPULATION_EXPLAIN', '每座建筑都会为村庄增加一定数量的新居民。升级/扩建建筑能增加多少居民，显示在符号旁边。');
tz_def('ANL_POPULATION_EXPLAIN_HTML', '每座建筑都会为村庄增加一定数量的新居民。升级/扩建建筑能增加多少居民，显示在符号旁边。');
tz_def('ANL_RALLY_POINT_DESC', '在集结点可以指挥部队，并查看来袭部队的发送者。集结点只能建在村庄中心右侧的建筑空地上。等级越高，投石机可选的目标越多。');
tz_def('ANL_REQ_ACADEMY10_MB5', '学院 10 级，主建筑 5 级');
tz_def('ANL_REQ_BARRACKS3_MB3', '兵营 3 级，主建筑 3 级');
tz_def('ANL_REQ_BLACKSMITH3_ACADEMY5', '铁匠铺 3 级，学院 5 级');
tz_def('ANL_REQ_EMBASSY1_MB5', '大使馆 1 级，主建筑 5 级，');
tz_def('ANL_REQ_MAIN_BUILDING_1', '主建筑 1 级');
tz_def('ANL_REQ_MARKET20_STABLE10', '市场 20 级，马厩 10 级');
tz_def('ANL_REQ_MB3_ACADEMY1', '主建筑 3 级，学院 1 级');
tz_def('ANL_REQ_MB3_ACADEMY3', '主建筑 3 级，学院 3 级');
tz_def('ANL_REQ_MB3_WH1_GR1', '主建筑 3 级，仓库 1 级，粮仓 1 级');
tz_def('ANL_REQ_MB5', '主建筑 5 级，');
tz_def('ANL_REQ_RALLY_POINT_15', '集结点 15 级');
tz_def('ANL_REQ_RP1_MB3', '集结点 1 级，主建筑 3 级');
tz_def('ANL_RESIDENCE', '官邸');
tz_def('ANL_RESIDENCE_DESC', '官邸是一座小宫殿，国王或女王来访村庄时下榻于此。只要官邸未被摧毁，它就能保护村庄免遭想征服它的敌人侵害。');
tz_def('ANL_RESIDENCE_SETTLERS_ADMIN', '10、20 级时可训练三名拓荒者或一名管理者（参议员、酋长或头领）。');
tz_def('ANL_ROMANS', '罗马');
tz_def('ANL_ROMAN_ALT', '罗马人');
tz_def('ANL_ROMAN_BUILD_ADVANTAGE', '罗马：可同时升级资源田和村庄建筑。');
tz_def('ANL_ROMAN_DESC_1', '凭借高度发达的社会与科技，罗马人是建筑及其统筹的大师。他们的部队也是 Travian 中的精英，攻守均衡、用途广泛。');
tz_def('ANL_ROMAN_DESC_2', '为保证这种全面性，罗马部队训练时间很长且费用高昂。他们的步兵是活的传奇，但对敌方骑兵的防御不如其他部落。罗马商人的载重量非常低。');
tz_def('ANL_ROMAN_DESC_3', '由于前期较弱，不适合新手选择。');
tz_def('ANL_ROMAN_DUAL_BUILD', '可同时升级建筑和资源田');
tz_def('ANL_ROMAN_MERCHANT', '商人可载 500 单位资源（速度：16 格/小时）');
tz_def('ANL_ROMAN_MERCHANT_500', '罗马：每名商人可载 500 单位资源。');
tz_def('ANL_ROMAN_TRADE_OFFICE', '罗马：在 Travian 3.5 版本中，贸易所每级提升 20% 载重量。');
tz_def('ANL_ROMAN_TROOPS', '罗马部队');
tz_def('ANL_ROMAN_WALL_BONUS', '城墙提供高额防御加成');
tz_def('ANL_SPECIALTIES', '种族特长');
tz_def('ANL_SPEED', '速度');
tz_def('ANL_SPEED_LABEL', '速度');
tz_def('ANL_STABLE', '马厩');
tz_def('ANL_STABLE_DESC', '马厩用于训练骑兵。等级越高，训练速度越快。');
tz_def('ANL_TEUTONIC_TROOPS', '条顿部队');
tz_def('ANL_TEUTONS', '条顿');
tz_def('ANL_TEUTON_ALT', '条顿人');
tz_def('ANL_TEUTON_CHEAP_TROOPS', '廉价快速的部队，出色的掠夺者');
tz_def('ANL_TEUTON_CRANNY', '条顿：在 Travian 2.5 和 3 版本中，敌方地窖只藏匿正常量的 66%；3.5 版本中为 80%。');
tz_def('ANL_TEUTON_DESC_1', '条顿是最具侵略性的部落。他们的部队以进攻时的狂暴凶狠而臭名昭著、令人恐惧。他们成群结队四处掠夺，连死亡都不惧。');
tz_def('ANL_TEUTON_DESC_2', '然而他们缺乏高卢或罗马那样的军事纪律，因而在速度和防御上较弱。');
tz_def('ANL_TEUTON_DESC_3', '对于激进且有经验的玩家，条顿是绝佳选择！');
tz_def('ANL_TEUTON_EARTH_WALL', '土墙几乎坚不可摧，但只提供极低的防御加成');
tz_def('ANL_TEUTON_MERCHANT', '商人可载 1000 单位资源（速度：12 格/小时）');
tz_def('ANL_TEUTON_MERCHANT_1000', '条顿：每名商人可载 1000 单位资源。');
tz_def('ANL_TEUTON_PLUNDER_BONUS', '掠夺优势：在 Travian 2.5 和 3 版本中，敌方地窖只藏匿正常量的 66%；3.5 版本中为 80%。');
tz_def('ANL_TEUTON_WEAK_DEFENCE', '防御薄弱');
tz_def('ANL_TOURNAMENT_SQUARE_DESC', '部队可在竞技场训练以提升耐力。建筑等级越高，部队在超过 30 格的最小距离后行进越快。');
tz_def('ANL_TRADE_OFFICE_CAPACITY', '每级提升 10% 载重。20 级时商人载重量是普通的三倍。');
tz_def('ANL_TRADE_OFFICE_DESC', '贸易所改装商人的货车并配备骏马。等级越高，商人的载重越大。');
tz_def('ANL_TRIBES_INTRO', '你可以在 Travian 的三个部落中选择：罗马、高卢和条顿。每个部落各有优劣，部队也大不相同。选择最适合你的部落至关重要。');
tz_def('ANL_TRIBE_ADVANTAGE', '部落优势：');
tz_def('ANL_USE_OF_CROP', '粮食消耗');
tz_def('ANL_WAREHOUSE', '仓库');
tz_def('ANL_WAREHOUSE_DESC', '木材、黏土和铁矿存放在仓库。提高等级即可扩大仓库容量。');
tz_def('ANL_WORKSHOP_DESC', '工坊可以建造投石机、冲车等攻城器械。等级越高，产兵越快。');
tz_def('MANUAL_DESC_ACADEMY', '学院可以研发新的兵种。提高学院等级即可研究更高级的兵种。');
tz_def('MANUAL_DESC_ARMOURY', '武库的熔炉为战士打造盔甲。提高等级即可制造更精良的盔甲。');
tz_def('MANUAL_DESC_BAKERY', '面包房把面粉做成面包。配合磨坊，粮食产量最多可合计提升 50%。');
tz_def('MANUAL_DESC_BARRACKS', '兵营用于训练步兵。等级越高，训练速度越快。');
tz_def('MANUAL_DESC_BLACKSMITH', '铁匠铺的熔炉为战士打造兵器。提高等级即可制造更精良的武器。');
tz_def('MANUAL_DESC_BREWERY', '酒馆酿造美味的蜜酒，供士兵在庆典上畅饮。<br /><br />这些酒能让士兵在战斗中更勇敢、更强壮（每级 1%）。但不幸的是，酋长的说服力会下降，投石机也只能随机命中。<br /><br />只有条顿才能建造，且只能建在首都。影响整个帝国。');
tz_def('MANUAL_DESC_BRICKYARD', '砖窑把黏土烧成砖。等级越高，黏土产量最多可提升 25%。');
tz_def('MANUAL_DESC_CLAYPIT', '黏土从黏土坑中采集。黏土坑等级越高，黏土产量越大。');
tz_def('MANUAL_DESC_CRANNY', '地窖用于在村庄被攻击时藏匿至少一部分资源，这些资源无法被偷走。<br /><br />1 级地窖可藏匿每种资源 100 单位。高卢的地窖容量是其他的两倍。<br /><br />提示<br />T3 中地窖对条顿的防护效果为 66%。<br />T3.5 中为 80%。');
tz_def('MANUAL_DESC_CROPLAND', '这里生产你子民的口粮。提高农田等级即可增加粮食产量。<br /><br />建造磨坊和面包房可进一步提升产量。');
tz_def('MANUAL_DESC_EMBASSY', '大使馆是外交官的场所。1 级时可以加入联盟，升到 3 级后甚至可以自建联盟。<br /><br />联盟成员上限等于该联盟中最高等级大使馆等级的 3 倍。因此 20 级大使馆最多可容纳 60 名玩家。');
tz_def('MANUAL_DESC_GRAINMILL', '磨坊把谷物磨成面粉。等级越高，粮食产量最多可提升 25%。');
tz_def('MANUAL_DESC_GRANARY', '农场产出的粮食存放在粮仓。提高等级即可扩大粮仓容量。');
tz_def('MANUAL_DESC_GREATBARRACKS', '大兵营可让你同时训练更多单位，但造价是原来的三倍。<br /><br />不能建在首都。');
tz_def('MANUAL_DESC_GREATGRANARY', '农场产出的粮食存放在粮仓。大粮仓提供更多空间，比普通粮仓更干燥、更安全。<br /><br />只能建在旧纳塔村庄，或借助特殊纳塔宝物建造。');
tz_def('MANUAL_DESC_GREATSTABLE', '大马厩可让你同时训练更多单位，但造价是原来的三倍。<br /><br />不能建在首都。');
tz_def('MANUAL_DESC_GREATWAREHOUSE', '木材、黏土和铁矿存放在仓库。大仓库提供更多空间，比普通仓库更干燥、更安全。<br /><br />只能建在旧纳塔村庄，或借助特殊纳塔宝物建造。');
tz_def('MANUAL_DESC_GREATWORKSHOP', '大工坊可建造投石机、冲车等攻城器械，但造价是标准单位的三倍。等级越高，产兵越快。<br /><br />不能建在首都。');
tz_def('MANUAL_DESC_HEROSMANSION', '英雄殿堂可以训练英雄。需要一名普通士兵转为英雄，因此需要兵营或马厩。<br /><br />建筑达到 10、15、20 级时，可让英雄占领 1、2、3 个无主绿洲。不同绿洲会提升某种资源的产量（部分绿洲甚至提升两种）。');
tz_def('MANUAL_DESC_HORSEDRINKING', '马槽照料你的战马，从而提升训练速度。<br /><br />马槽使以下士兵的粮草消耗各减少 1：使节骑士 10 级起、帝国骑士 15 级起、将军骑士 20 级起。<br /><br />马槽只有罗马才能建造。');
tz_def('MANUAL_DESC_IRONFOUNDRY', '冶炼厂熔炼铁矿。等级越高，铁矿产量最多可提升 25%。');
tz_def('MANUAL_DESC_IRONMINE', '矿工在这里采集宝贵的铁矿。提高矿山等级即可增加铁矿产量。建造冶炼厂可进一步提升产量。<br /><br />');
tz_def('MANUAL_DESC_MAINBUILDING', '村庄的建筑大师住在主建筑里。等级越高，建筑大师完成新建筑的速度越快。');
tz_def('MANUAL_DESC_MARKETPLACE', '在市场可以与其他玩家交易资源。等级越高，同时可运输的资源越多。');
tz_def('MANUAL_DESC_PALACE', '帝国的国王或女王住在宫殿里。你的领地同时只能有一座宫殿。要宣布某村庄为首都，必须拥有宫殿。<br /><br />首都无法被攻占。此外，首都是唯一能把资源田升到 10 级以上的地方，也是唯一能建造石匠作坊的地方。');
tz_def('MANUAL_DESC_RALLYPOINT', '村庄的部队在这里集结。你可以从这里派兵去征服、掠夺或支援其他村庄。<br /><br />集结点只能建在主建筑下方偏右的绿色草地上。');
tz_def('MANUAL_DESC_RESIDENCE', '官邸是一座小宫殿，国王或女王来访村庄时下榻于此。官邸保护村庄免遭想征服它的敌人侵害。');
tz_def('MANUAL_DESC_SAWMILL', '伐木工砍下的木材在这里加工。等级越高，木材产量最多可提升 25%。');
tz_def('MANUAL_DESC_STABLE', '马厩用于训练骑兵。等级越高，训练速度越快。');
tz_def('MANUAL_DESC_STONEMASON', '石匠作坊是切割石材的专家。建筑等级越高，村庄建筑的稳固度越高。<br /><br />只能建在首都。');
tz_def('MANUAL_DESC_TOWNHALL', '在市政厅可以举办盛大的庆典。庆典会增加你的文化点。<br /><br />文化点是建立或攻占新村庄所必需的。每座建筑都产出文化点，等级越高产出越多。庆典可在短时间内提升产出。');
tz_def('MANUAL_DESC_TRADEOFFICE', '贸易所改装商人的货车并配备骏马。等级越高，商人的载重越大。');
tz_def('MANUAL_DESC_TRAPPER', '陷阱师用精心隐藏的陷阱保护你的村庄。疏忽大意的敌人会被困住，再也无法伤害你的村庄。');
tz_def('MANUAL_DESC_TREASURY', '帝国的财富保存在宝库中。宝库一次只能存放一件宝物。<br /><br />小宝物需要 10 级宝库，大宝物需要 20 级。');
tz_def('MANUAL_DESC_WAREHOUSE', '木材、黏土和铁矿存放在仓库。提高等级即可扩大仓库容量。');
tz_def('MANUAL_DESC_WONDER', '世界奇观是造物的骄傲。只有最强大、最富有的人才能建造这样的杰作，并抵御嫉妒的敌人。<br /><br />世界奇观只能建在旧纳塔村庄，且需要建筑图纸。50 级起还需要额外一张图纸，且该图纸必须由同联盟的另一名玩家持有。');
tz_def('MANUAL_DESC_WOODCUTTER', '伐木场砍伐树木以生产木材。等级越高，产木越多。<br /><br />建造锯木厂可进一步提升产量。');
tz_def('MANUAL_DESC_WORKSHOP', '工坊可以建造投石机、冲车等攻城器械。等级越高，产兵越快。');
tz_def('MANUAL_UDESC_1', '古罗马步兵是罗马帝国朴实的全能步兵。训练均衡，攻守兼备。但无论如何也比不上更专业的兵种。');
tz_def('MANUAL_UDESC_10', '拓荒者是勇敢的公民，结束漫长训练后离开村庄，为你建立新的村落。<br /><br /> 由于路途与建村都极为艰难，三名拓荒者必须结伴同行。他们需要每种资源 750 单位的补给。');
tz_def('MANUAL_UDESC_11', '棍棒兵是 Travian 中最廉价的单位。训练迅速、攻击中等，但防御很差。面对骑兵几乎毫无还手之力，很容易被追杀。');
tz_def('MANUAL_UDESC_12', '在条顿军队中，矛兵负责防御。凭借武器长度，他尤其擅长对付骑兵。<br /><br /> 但别把他当作进攻单位，他的攻击能力非常低。');
tz_def('MANUAL_UDESC_13', '这是条顿最强的步兵单位。攻守俱佳，但比其他单位更慢、更贵。');
tz_def('MANUAL_UDESC_14', '探子在条顿大军前方远行，以摸清敌人的实力与村庄。他徒步行动，因此比罗马或高卢的同行更慢。他侦察敌方单位、资源与防御工事。<br /><br /> 若被侦察的村庄中没有敌方探子、寻路者或使节骑士，此次侦察不会被发现。');
tz_def('MANUAL_UDESC_15', '圣骑士身披重甲，是出色的防御单位。步兵尤其难以穿透他的盾牌。<br /><br /> 遗憾的是进攻能力相当低，速度在骑兵中也低于平均。训练耗时很长，费用也相当高。');
tz_def('MANUAL_UDESC_16', '条顿骑士是令人生畏的战士，给敌人带来恐惧与绝望。防御时对敌方骑兵尤其出色。然而训练与饲养的费用高得惊人。');
tz_def('MANUAL_UDESC_17', '冲车是步兵与骑兵的重型支援武器。任务是摧毁敌方城墙，从而提高你的部队攻破敌方防御工事的几率。');
tz_def('MANUAL_UDESC_18', '投石机是出色的远程武器，用于摧毁敌方村庄的农田与建筑。但没有部队护送时几乎毫无自卫能力，别忘了派些兵同行。<br /><br /> 集结点等级越高，投石机越精准，并可选择攻击更多敌方建筑。集结点 10 级时，除地窖、石匠作坊和陷阱以外的建筑皆可 targeting。<br /> 提示：投石机随机射击时 CAN 命中地窖、陷阱或石匠作坊。');
tz_def('MANUAL_UDESC_19', '条顿从自己人中推选酋长。仅凭勇敢与谋略还不够，还必须是出色的演说家——酋长的首要任务是说服外村居民加入本族。<br /><br /> 酋长在某村庄宣讲得越多，该村忠诚度下降得越低，直到最终归顺。');
tz_def('MANUAL_UDESC_2', '禁卫军是皇帝的贴身卫队，以生命保卫皇帝。因训练专精防御，他们的进攻能力非常弱。');
tz_def('MANUAL_UDESC_21', '作为步兵，方阵兵造价低、出产快。<br /><br /> 虽然攻击力不高，但防御时对步兵和骑兵都相当强。');
tz_def('MANUAL_UDESC_22', '剑士比方阵兵昂贵，但他们是进攻型单位。<br /><br /> 防御相当薄弱，尤其惧怕骑兵。');
tz_def('MANUAL_UDESC_23', '寻路者是高卢的侦察单位。速度极快，可悄然接近敌方单位、资源或建筑进行窥探。<br /><br /> 若被侦察的村庄中没有探子、使节骑士或寻路者，此次侦察不会被发现。');
tz_def('MANUAL_UDESC_24', '雷法师是速度极快、威力强大的骑兵单位。载重量大，因而也是出色的掠夺者。<br /><br /> 防御能力充其量平庸。');
tz_def('MANUAL_UDESC_25', '这种中型骑兵在防御上出类拔萃。德鲁伊骑士的主要任务是抵御敌方步兵。造价与补给相对昂贵。');
tz_def('MANUAL_UDESC_26', '赫杜安是高卢攻防骑兵的终极武器，鲜有对手。<br /><br /> 但他们训练与装备同样非常昂贵，每小时消耗 3 单位粮食，值不值得请三思。');
tz_def('MANUAL_UDESC_28', '投石车是出色的远程武器，用于摧毁敌方村庄的农田与建筑。但没有部队护送时几乎毫无自卫能力，别忘了派些兵同行。<br /><br /> 集结点等级越高，投石机越精准，并可选择攻击更多敌方建筑。集结点 10 级时，除地窖、石匠作坊和陷阱以外的建筑皆可 targeting。<br /> 提示：投石车随机射击时 CAN 命中地窖、陷阱或石匠作坊。');
tz_def('MANUAL_UDESC_29', '每个部落都有一位年高望重的战士，他的出现与演说足以说服敌方村庄加入本族。<br /><br /> 酋长在敌方村庄城墙前宣讲得越多，该村忠诚度下降得越低，直到归顺。');
tz_def('MANUAL_UDESC_3', '帝国兵是罗马帝国的终极进攻兵种。速度快、力量强，是所有防守者的噩梦。但训练昂贵且耗时。');
tz_def('MANUAL_UDESC_31', '老鼠便宜、繁殖极快，但载重能力有限。<br /><br /> 这大概是自然系单位中最便宜、也最丑的一种。');
tz_def('MANUAL_UDESC_4', '使节骑士是罗马的侦察部队。速度颇快，可侦察敌方村庄，探明资源与兵力。<br /><br /> 若被侦察的村庄中没有探子、使节骑士或寻路者，此次侦察不会被发现。');
tz_def('MANUAL_UDESC_41', '他们长而尖锐的长矛是任何战斗中的第一道防线。纳塔长枪兵是勇猛的战士，凭敏捷迅速刺落敌方骑兵并结果他们。');
tz_def('MANUAL_UDESC_42', '头盔、护臂和护肩上荆棘般的尖刺是棘刺战士得名的由来。为纳塔而战的棘刺战士坚韧且训练有素，会给任何愚蠢来犯者一场血战。');
tz_def('MANUAL_UDESC_43', '卫兵深受人民爱戴、令敌人畏惧。他不骑战马，却凭多才多艺成为纳塔军队中最有价值的士兵之一。他被认为是训练有素的战士，让敌人几乎毫无胜算。因身披重甲，也可用作坚固可靠的防御部队。');
tz_def('MANUAL_UDESC_44', '纳塔人用鸟群收集敌人的情报。凭借空中侦察的优势，几乎无法拦截纳塔的侦察小队；另一方面，就连头脑简单的村民也能轻易注意到那些尖啸的羽翼之群。');
tz_def('MANUAL_UDESC_45', '斧骑兵跨上战马准备出征时，空气中只有一股死亡与腐朽的气息。他挥舞巨斧的身手，恰如农夫挥镰收割般娴熟。一击通常足以斩下对手的头颅，令旁观者惨叫出声。');
tz_def('MANUAL_UDESC_46', '只有纳塔最技艺精湛、最强壮的战士才能熬过训练，成为纳塔骑士。看他们作战令人肃然起敬，那才是真正的战争。他们挥舞兵刃仿佛手臂的延伸，盾牌如同身体的自然一部分。连坐骑都是专门培育训练的——普通战马根本承受不了骑士战马的盔甲，更不用说骑士本人还要上阵厮杀。他们的威名甚至传到了最遥远的王国，散播着恐惧与恐怖。');
tz_def('MANUAL_UDESC_47', '除纳塔外没有别的部落懂得如何驱使这些庞然大物。无论是城墙还是栅栏，都挡不住战象的冲击。一台行走的杀戮机器，碾碎一切胆敢阻挡或挡在它路上的东西。');
tz_def('MANUAL_UDESC_48', '即便作为工程师，纳塔也极为成功。他们在所有人之前就创造了战争机械，并此后不断完善。弩炮这种巨大的弓弩类武器，射出的抛射物力量之大，任何城墙或盾牌都无法弹开。当工程师把它拆解运往下个战场时，弹着点通常只剩一片废墟。');
tz_def('MANUAL_UDESC_49', '当纳塔皇帝对村民讲话时，纯粹的恐惧、钦佩与敬畏交织袭来。这位威严且装备精良的人物清楚自己的影响力，知道如何凭一番演说就制服整个村庄。');
tz_def('MANUAL_UDESC_5', '帝国骑士是罗马军队的标准骑兵，装备精良。速度不算最快，但对毫无防备的敌人而言如同噩梦。不过要时刻记住：供养马匹和骑士并不便宜。');
tz_def('MANUAL_UDESC_50', '大胆的工匠与建筑大师，怀着对行动的热情，精通耕作、建造宫殿与设防的一切秘诀。纳塔拓荒者三人一队出发，以纳塔领主之名圈占土地。');
tz_def('MANUAL_UDESC_51', '匈人战士是匈人步兵的中坚。廉价且训练迅速，是前期掠夺和基础防御的得力多面手。');
tz_def('MANUAL_UDESC_52', '骑马探子以极快速度侦察敌方村庄。只有其他探子能看见他，且不携带任何战斗武器。');
tz_def('MANUAL_UDESC_53', '骑射手在马背上射出致命箭矢。攻击与载重平衡出色的快速掠夺者。');
tz_def('MANUAL_UDESC_54', '草原骑士是平原上迅捷的散兵。速度使他成为袭击无防备村庄的理想选择。');
tz_def('MANUAL_UDESC_55', '匈人枪骑兵持重矛冲锋。强大的进攻骑兵，同时也能与敌方骑马部队抗衡。');
tz_def('MANUAL_UDESC_56', '精英骑士是匈人部族的骄傲。攻击力极强，碾碎路上的一切，但训练费用高昂。');
tz_def('MANUAL_UDESC_57', '冲车是猛击敌方城墙的重型战争机器。务必妥善保护，它本身缓慢且毫无自卫能力。');
tz_def('MANUAL_UDESC_58', '投石机将巨石抛向远处，摧毁敌方建筑与农田。必须由其他部队重点保护。');
tz_def('MANUAL_UDESC_59', '部落酋长以可怖的威仪压低敌方村庄的忠诚度，直到他们加入匈人部族。');
tz_def('MANUAL_UDESC_6', '将军骑士是罗马的重装骑兵。盔甲厚重、伤害惊人，但这一切都代价不菲：速度慢、载重少，饲养费用高昂。');
tz_def('MANUAL_UDESC_60', '拓荒者是勇敢的臣民，出发为匈人建立新村庄。需要三人并携带补给。');
tz_def('MANUAL_UDESC_61', '武装奴隶廉价且训练迅速。单体孱弱，但数量庞大时可以低成本压垮防御。');
tz_def('MANUAL_UDESC_62', '埃及战士是法老麾下坚实的步兵，攻守皆宜。');
tz_def('MANUAL_UDESC_63', '神庙守护者保卫埃及的圣地。对抗敌方步兵的出色防御单位。');
tz_def('MANUAL_UDESC_64', '骑马侦察兵在大军前方探察敌方村庄。只有敌方探子能阻止或看见他。');
tz_def('MANUAL_UDESC_65', '战车驰骋战场，碾倒步兵。埃及军队强大的防御骑兵单位。');
tz_def('MANUAL_UDESC_66', '皇家战车载着埃及军队的精锐。进攻威力惊人，是法老权力的象征。');
tz_def('MANUAL_UDESC_67', '冲车是猛击敌方城墙的重型战争机器。务必妥善保护，它本身缓慢且毫无自卫能力。');
tz_def('MANUAL_UDESC_68', '投石机将巨石抛向远处，摧毁敌方建筑与农田。必须由其他部队重点保护。');
tz_def('MANUAL_UDESC_69', '州长以礼物和言辞说服敌方村庄，压低其忠诚度，直到他们加入埃及帝国。');
tz_def('MANUAL_UDESC_7', '攻城锤是步兵与骑兵的重型支援武器。任务是摧毁敌方城墙，从而提高你的部队攻破敌方防御工事的几率。');
tz_def('MANUAL_UDESC_70', '拓荒者是勇敢的臣民，出发为埃及建立新村庄。需要三人并携带补给。');
tz_def('MANUAL_UDESC_71', '斯巴达重装步兵在著名的方阵中作战。出色的全能步兵，攻守俱强。');
tz_def('MANUAL_UDESC_72', '阿戈格战士自幼为战争而生。斯巴达家园廉价而坚固的守护者。');
tz_def('MANUAL_UDESC_73', '平等者是斯巴达的平权全权公民。拥有惊人攻击力的重装步兵。');
tz_def('MANUAL_UDESC_74', '边民侦察兵为斯巴达观察敌军动向。只有敌方探子能看见或阻止他。');
tz_def('MANUAL_UDESC_75', '斯巴达骑士巡逻拉刻代蒙的边境。战斗数值均衡的快速骑兵单位。');
tz_def('MANUAL_UDESC_76', '御林骑兵是斯巴达国王的禁卫。进攻出众的精英骑兵。');
tz_def('MANUAL_UDESC_77', '冲车是猛击敌方城墙的重型战争机器。务必妥善保护，它本身缓慢且毫无自卫能力。');
tz_def('MANUAL_UDESC_78', '投石机将巨石抛向远处，摧毁敌方建筑与农田。必须由其他部队重点保护。');
tz_def('MANUAL_UDESC_79', '监察官代表斯巴达的权威发言，压低敌方村庄的忠诚度直到他们屈服。');
tz_def('MANUAL_UDESC_8', '投石机是出色的远程武器，用于摧毁敌方村庄的农田与建筑。但没有部队护送时几乎毫无自卫能力，别忘了派些兵同行。<br /><br /> 集结点等级越高，投石机越精准，并可选择攻击更多敌方建筑。集结点 10 级时，除地窖、石匠作坊和陷阱以外的建筑皆可 targeting。<br /> 提示：火投石机随机射击时 CAN 命中地窖、陷阱或石匠作坊。');
tz_def('MANUAL_UDESC_80', '拓荒者是勇敢的臣民，出发为斯巴达建立新村庄。需要三人并携带补给。');
tz_def('MANUAL_UDESC_81', '维京掠夺者为劫掠而生。训练迅速，随时准备扬帆出海进行下一次突袭。');
tz_def('MANUAL_UDESC_82', '维京探子悄然潜入敌境收集情报。只有敌方探子能抓住他。');
tz_def('MANUAL_UDESC_83', '斧战士以蛮力挥舞巨斧。北方强大的进攻步兵单位。');
tz_def('MANUAL_UDESC_84', '狂战士在战斗狂怒中厮杀，不惧疼痛也不惧死亡。进攻摧枯拉朽，防御羸弱。');
tz_def('MANUAL_UDESC_85', '维京骑士兼具北方人的坚韧与战马的速度。多才多艺的骑兵单位。');
tz_def('MANUAL_UDESC_86', '亲卫武士是伯爵的誓言禁卫。令整片海域畏惧的精英重装骑兵。');
tz_def('MANUAL_UDESC_87', '冲车是猛击敌方城墙的重型战争机器。务必妥善保护，它本身缓慢且毫无自卫能力。');
tz_def('MANUAL_UDESC_88', '投石机将巨石抛向远处，摧毁敌方建筑与农田。必须由其他部队重点保护。');
tz_def('MANUAL_UDESC_89', '伯爵令敌方村庄屈从于他的意志，压低其忠诚度直到他们向北方效忠。');
tz_def('MANUAL_UDESC_9', '参议员是本族推选的领袖。口才出众、深谙说服之道，能让其他村庄为帝国而战。<br /><br /> 每当参议员向某村庄的居民宣讲一次，该村庄的忠诚度就会下降，直到归你所有。');
tz_def('MANUAL_UDESC_90', '拓荒者是勇敢的臣民，出发为维京人建立新村庄。需要三人并携带补给。');
tz_def('MANUAL_UDESC_ANIMAL_EXP', '英雄击杀动物获得的经验，由该动物所需的粮草消耗决定。也就是说，一只 %s 只会提供 %d 点经验。');

// MANUAL_ 其余缺译 46 条（兵种页标签 + 新功能说明）—— 2026-12-03 补齐
tz_def('MANUAL_ATTACK_VALUE', '攻击值');
tz_def('MANUAL_CAN_CARRY', '载重');
tz_def('MANUAL_DEF_CAVALRY', '对骑兵防御');
tz_def('MANUAL_DEF_INFANTRY', '对步兵防御');
tz_def('MANUAL_FIELDS_HOUR', '格/小时');
tz_def('MANUAL_FOR_LEVEL_1', '1 级所需：');
tz_def('MANUAL_NF_DISABLED', '禁用');
tz_def('MANUAL_NF_D_11', '若村庄占领了绿洲，会在玩家资料页中对应条目前显示。');
tz_def('MANUAL_NF_D_12', '当有人收到加入联盟的邀请时，玩家会收到游戏内消息提醒。');
tz_def('MANUAL_NF_D_13', "<h2>引言</h2><br>大使馆与联盟机制一直让我觉得有点像作弊。尤其是大使馆建筑有固定的\"容量\"，意味着联盟只能有 3/6/9/12/... 最多 60 名成员，取决于你大使馆的等级。<br><br>这看起来挺好，但一旦你把大使馆升到 20 级、联盟满 60 人，你就可以把这座建筑彻底拆掉，而且什么也不会发生。你没法切换联盟，仅此而已——大使馆的容量属性从此不再生效。假如它真的继续生效，你连降一级到 19 级都做不到，因为满员 60 人时，19 级的大使馆已经装不下了。<br><br>所以我决定给游戏加点料，让大使馆成为棋盘上更显眼的一颗棋子。<br><br><h2>新机制</h2><br>为了让事情更有趣，我为大使馆的拆除与战斗摧毁制定了一整套新规则。它有点复杂，但实际上完美对应了联盟的\"容量\"属性。<br><br>主要变化是：玩家不能再毫无代价地拆除大使馆——一旦降得太低就会受罚。对联盟成员来说，这意味着他们的大使馆绝不能低于 1 级；一旦低于，会先收到警告，随后被逐出联盟。<br><br>对联盟创始人来说挑战更大，因为他们必须维持联盟的正常运转。对他们而言，大使馆不允许降到低于\"仍能容纳当前联盟人数\"的等级。<br><br>还有一种特殊情况：其他玩家/联盟进攻创始人所在村庄，并用投石机和冲车瞄准那座大使馆——这会带来大麻烦。如果创始人的其他村庄没有足够高等级的大使馆来容纳全部联盟成员，联盟可能就此解散。唯一的例外是：若联盟中其他某位成员拥有足够高等级的大使馆，该成员会被自动选为领导者从而挽救联盟。若找不到这样的玩家，联盟将彻底解散。<br><br><h2>详细信息</h2><br>想更直观深入地了解这套新系统，可查看这份 <a href=\"https://docs.google.com/presentation/d/1KN1qVAlxVj7aAN6F9QkRai1oliajfxKPIaJ4MSodUac/edit#slide=id.p\" target=\"_blank\">Google 演示文稿</a>。");
tz_def('MANUAL_NF_D_14', '若玩家在论坛帖子中留过至少一条留言，当有他人留言时会收到游戏内消息提醒。');
tz_def('MANUAL_NF_D_15', '通过此功能，玩家可在自己的资料页添加部落头像和简短说明。');
tz_def('MANUAL_NF_D_16', '实际上这对玩家是无用功能，因为它只面向管理员和多开猎人。');
tz_def('MANUAL_NF_D_17', '若某村庄中拥有宝物，会在玩家资料页中对应条目前显示。');
tz_def('MANUAL_NF_D_18', '若村庄中有世界奇观的建造地，会在玩家资料页中显示。');
tz_def('MANUAL_NF_D_19', '假期模式可在你长期离开期间保护帝国免受其他玩家的任何敌对行动。');
tz_def('MANUAL_NF_D_20', '若投石机发动普通进攻，可在集结点看到你为进攻设置的目标。');
tz_def('MANUAL_NF_D_21', '借助本手册的这些信息，你可以查阅自然与纳塔的兵力说明。');
tz_def('MANUAL_NF_D_22', '快捷链接的位置已调整。原版 Travian T3.6 中快捷链接位于右侧菜单。');
tz_def('MANUAL_NF_D_23', '授予用同一邮箱注册满 3 年的玩家的奖章，可添加到资料页。');
tz_def('MANUAL_NF_D_24', '授予用同一邮箱注册满 5 年的玩家的奖章，可添加到资料页。');
tz_def('MANUAL_NF_D_25', '授予用同一邮箱注册满 10 年的玩家的奖章，可添加到资料页。');
tz_def('MANUAL_NF_D_26', '授予用同一邮箱注册满 10 年的玩家的奖章，可添加到资料页。');
tz_def('MANUAL_NF_ENABLED', '启用');
tz_def('MANUAL_NF_T_11', '在资料页显示绿洲');
tz_def('MANUAL_NF_T_12', '联盟邀请消息');
tz_def('MANUAL_NF_T_13', '新联盟与大使馆机制');
tz_def('MANUAL_NF_T_14', '论坛新帖消息');
tz_def('MANUAL_NF_T_15', '资料页部落头像');
tz_def('MANUAL_NF_T_16', '资料页管理员头像');
tz_def('MANUAL_NF_T_17', '在资料页显示宝物');
tz_def('MANUAL_NF_T_18', '在资料页显示世界奇观');
tz_def('MANUAL_NF_T_20', '投石机目标');
tz_def('MANUAL_NF_T_21', '自然与纳塔手册');
tz_def('MANUAL_NF_T_22', '快捷链接位置');
tz_def('MANUAL_NF_T_23', '老兵奖章');
tz_def('MANUAL_NF_T_24', '老兵奖章 5a');
tz_def('MANUAL_NF_T_25', '老兵奖章 10a');
tz_def('MANUAL_NF_T_26', '特殊奖章');
tz_def('MANUAL_NPC_NATARS', '本描述仅供参考。纳塔是纯 NPC 部落，玩家无法扮演。');
tz_def('MANUAL_NPC_NATURE', '本描述仅供参考。自然是纯 NPC 部落，玩家无法扮演。');
tz_def('MANUAL_ONE_TRAP_COSTS', '单个陷阱造价');
tz_def('MANUAL_TRAINING_DURATION', '训练时长');
tz_def('MANUAL_TRAPPER_FREE', '部队无法通过掠夺被释放。当部队通过成功的一般进攻被释放时，会自动损坏 1/3 的陷阱。');
tz_def('MANUAL_TRAPPER_GAULS', '注意：此建筑只有高卢才能建造。');
tz_def('MANUAL_VELOCITY', '速度');

// U61-U90 兵种名（埃及/斯巴达/维京）—— 2026-12-03 补齐
tz_def('U61', '武装奴隶');
tz_def('U62', '埃及战士');
tz_def('U63', '神庙守护者');
tz_def('U64', '骑马侦察兵');
tz_def('U65', '战车');
tz_def('U66', '皇家战车');
tz_def('U67', '冲车');
tz_def('U68', '投石机');
tz_def('U69', '州长');
tz_def('U70', '埃及拓荒者');
tz_def('U71', '斯巴达重装步兵');
tz_def('U72', '阿戈格战士');
tz_def('U73', '平等者');
tz_def('U74', '边民侦察兵');
tz_def('U75', '斯巴达骑士');
tz_def('U76', '御林骑兵');
tz_def('U77', '冲车');
tz_def('U78', '投石机');
tz_def('U79', '监察官');
tz_def('U80', '斯巴达拓荒者');
tz_def('U81', '维京掠夺者');
tz_def('U82', '维京探子');
tz_def('U83', '斧战士');
tz_def('U84', '狂战士');
tz_def('U85', '维京骑士');
tz_def('U86', '亲卫武士');
tz_def('U87', '冲车');
tz_def('U88', '投石机');
tz_def('U89', '伯爵');
tz_def('U90', '维京拓荒者');

// 玩家可见缺译 492 条（规则/条款/聊天/战报/英雄/里程碑/统计/建筑等）—— 2026-12-03 补齐
tz_def('ALLIANCES', '联盟');
tz_def('ALLYBONUS_COMMERCE', '商业');
tz_def('ALLYBONUS_COMMERCE_DESC', '提升每名商人的载重量。与贸易所相乘。');
tz_def('ALLYBONUS_CONTRIBUTORS', '贡献者');
tz_def('ALLYBONUS_DAILY_LEFT', '你今日剩余的捐赠额度');
tz_def('ALLYBONUS_DONATE', '捐赠');
tz_def('ALLYBONUS_HINT', '资源种类不重要，只看总量。某一级解锁过程中，该加成无法接收捐赠。');
tz_def('ALLYBONUS_LEVEL', '等级');
tz_def('ALLYBONUS_MAXED', '已完全解锁');
tz_def('ALLYBONUS_MEMBER', '成员');
tz_def('ALLYBONUS_METALLURGY', '冶金');
tz_def('ALLYBONUS_METALLURGY_DESC', '在铁匠铺升级之外，进一步提升部队的攻防强度。');
tz_def('ALLYBONUS_MSG_INVALID', '无效的捐赠。');
tz_def('ALLYBONUS_MSG_LIMIT', '这会超过你的每日捐赠上限。');
tz_def('ALLYBONUS_MSG_NOALLY', '你不在任何联盟中。');
tz_def('ALLYBONUS_MSG_NOGOLD', '黄金不足以将本次捐赠翻三倍。');
tz_def('ALLYBONUS_MSG_OK', '资源已捐赠。');
tz_def('ALLYBONUS_MSG_OVERMAX', '这是最终等级：你最多还能再捐 %s 资源。');
tz_def('ALLYBONUS_MSG_RESOURCES', '本村庄资源不足。');
tz_def('ALLYBONUS_MSG_UPGRADING', '该加成正在解锁中，捐赠已暂停。');
tz_def('ALLYBONUS_NEWMEMBER', '新成员会逐步解锁更高等级：加入联盟 24 小时后解锁 2 级，48 小时后解锁 3 级，依此类推。');
tz_def('ALLYBONUS_NEXT', '下一级');
tz_def('ALLYBONUS_PHILOSOPHY', '哲学');
tz_def('ALLYBONUS_PHILOSOPHY_DESC', '提升建筑与英雄头盔产出的文化点。市政厅庆典不受影响。');
tz_def('ALLYBONUS_RECRUITMENT', '征兵');
tz_def('ALLYBONUS_RECRUITMENT_DESC', '加快所有产兵建筑的训练速度。与英雄头盔相乘。');
tz_def('ALLYBONUS_TAB', '加成');
tz_def('ALLYBONUS_TOTAL', '已捐');
tz_def('ALLYBONUS_TRIPLE', '本次捐赠翻三倍');
tz_def('ALLYBONUS_UNLOCKING', '解锁等级中');
tz_def('ALLYBONUS_UNLOCKS_IN', '下一级解锁于');
tz_def('ALLYBONUS_YOURLEVEL', '你的等级');
tz_def('BARRICADE', '路障');
tz_def('BARRICADE_DESC', '路障保护你的村庄免受其他玩家攻击。分层木质结构提供坚实的防御加成。<br>部落专属：仅维京人');
tz_def('BIGHOSPITAL', '大医院');
tz_def('BIGHOSPITAL_DESC', '大医院是医院的更大版本，能在战后治疗更多伤兵。等级越高治疗时间越短。<br>部落专属：仅斯巴达人和维京人');
tz_def('CANT_REMOVE_LEADER', '你不能逐出联盟创始人！');
tz_def('COMMANDCENTER', '指挥中心');
tz_def('COMMANDCENTER_CULTURE_DESC', '文化点决定你能建立或攻占多少村庄。');
tz_def('COMMANDCENTER_DESC', '指挥中心是匈人村庄的权力核心。无需官邸或宫殿即可训练拓荒者和酋长，并掌控你的扩张。<br>部落专属：仅匈人');
tz_def('COMMANDCENTER_LOYALTY_DESC', '指挥中心保护村庄免受敌方酋长侵害。当前忠诚度：');
tz_def('COMMANDCENTER_TRAIN_DESC', '需要至少 10 级才能在指挥中心训练拓荒者和酋长。');
tz_def('CONSTRUCTION_TIME', '建造时间');
tz_def('CROP_CONSUMPTION', '粮食消耗');
tz_def('CURRENT_EMAIL', '当前邮箱');
tz_def('DEFENSIVEWALL', '防御城墙');
tz_def('DEFENSIVEWALL_DESC', '防御城墙保护你的村庄免受其他玩家攻击。沿袭斯巴达宏伟防御工事的传统，提供高额防御加成。<br>部落专属：仅斯巴达人');
tz_def('FOUNDER_LEAVE_INVALID', '无效的创始人！');
tz_def('FOUNDER_LEAVE_NEW', '未选择新创始人！');
tz_def('GCHAT_ADMIN_BADGE', '管理员');
tz_def('GCHAT_BLOCK', '屏蔽');
tz_def('GCHAT_CANCEL', '取消');
tz_def('GCHAT_CONFIRM_BLOCK', '永久屏蔽该玩家的聊天？');
tz_def('GCHAT_CONFIRM_DELETE', '删除这条消息？');
tz_def('GCHAT_DELETE', '删除');
tz_def('GCHAT_DELETED_PLACEHOLDER', '消息已被管理员移除。');
tz_def('GCHAT_EDIT', '编辑');
tz_def('GCHAT_EDITED_TAG', '（已编辑）');
tz_def('GCHAT_EMOJI_TITLE', '表情');
tz_def('GCHAT_EMPTY', '暂无消息。');
tz_def('GCHAT_ERROR_GENERIC', '出错了。');
tz_def('GCHAT_MH_BADGE', 'MH');
tz_def('GCHAT_MUTED', '你已被禁言。');
tz_def('GCHAT_MUTE_1H', '禁言1小时');
tz_def('GCHAT_MUTE_24H', '禁言24小时');
tz_def('GCHAT_MUTE_30M', '禁言30分钟');
tz_def('GCHAT_MUTE_5M', '禁言5分钟');
tz_def('GCHAT_PLACEHOLDER', '输入消息...');
tz_def('GCHAT_POLL_ADD_OPTION', '+ 选项');
tz_def('GCHAT_POLL_CREATE', '创建投票');
tz_def('GCHAT_POLL_OPTION_PLACEHOLDER', '选项');
tz_def('GCHAT_POLL_QUESTION_PLACEHOLDER', '问题...');
tz_def('GCHAT_POLL_TITLE', '创建投票');
tz_def('GCHAT_POLL_VOTES_WORD', '票');
tz_def('GCHAT_RATELIMIT', '你发送消息太快了。');
tz_def('GCHAT_REPORT_FALLBACK', '战报');
tz_def('GCHAT_SAVE', '保存');
tz_def('GCHAT_SEND', '发送');
tz_def('GCHAT_SHARE_REPORT', '分享到聊天');
tz_def('GCHAT_SHARE_REPORT_OK', '已分享到聊天！');
tz_def('GCHAT_TITLE', '世界聊天');
tz_def('GCHAT_UNMUTE', '解除禁言');
tz_def('GENERAL', '通用');
tz_def('HB_TXT_ARTWORK', '等于你日产的文化点');
tz_def('HB_TXT_BANDAGE_A', '治疗');
tz_def('HB_TXT_BANDAGE_B', '英雄在战斗中阵亡部队的');
tz_def('HB_TXT_BOOK', '重置英雄属性点');
tz_def('HB_TXT_BUCKET', '立即免费复活英雄');
tz_def('HB_TXT_CAGE', '每个笼子捕捉 1 只绿洲动物');
tz_def('HB_TXT_CP', '文化点/天');
tz_def('HB_TXT_DMG', '英雄受到的伤害');
tz_def('HB_TXT_FIGHT', '战斗力');
tz_def('HB_TXT_HERO', '英雄');
tz_def('HB_TXT_HORSE', '格/小时 英雄速度');
tz_def('HB_TXT_MOUNT', '格/小时（骑乘时）');
tz_def('HB_TXT_NEEDS_HORSE', '需要装备马匹');
tz_def('HB_TXT_OINTMENT', '每单位恢复 1% 英雄生命（最高 99%）');
tz_def('HB_TXT_ONLY', '仅用于');
tz_def('HB_TXT_PER', '每');
tz_def('HB_TXT_RAID', '掠夺的资源');
tz_def('HB_TXT_REGEN', '生命/天');
tz_def('HB_TXT_RETURN', '部队返回速度');
tz_def('HB_TXT_SCROLL', '英雄经验/个');
tz_def('HB_TXT_SPEED20', '超过 20 格后的部队速度');
tz_def('HB_TXT_SPEED_ALLY', '盟友村庄间速度');
tz_def('HB_TXT_SPEED_OWN', '自己村庄间速度');
tz_def('HB_TXT_TABLET', '每件 +1% 自己村庄忠诚（最高 125%）');
tz_def('HB_TXT_TRAIN_CAV', '骑兵训练时间');
tz_def('HB_TXT_TRAIN_INF', '步兵训练时间');
tz_def('HB_TXT_UNIT_DEF', '防御');
tz_def('HB_TXT_UNIT_OFF', '攻击');
tz_def('HB_TXT_VS_NATARS', '对纳塔强度');
tz_def('HB_TXT_XP', '经验');
tz_def('HEALING_IN_PROGRESS', '治疗进行中');
tz_def('HEALING_TIME_LEVEL', '该等级治疗时间');
tz_def('HEALING_TIME_NOW', '当前治疗时间');
tz_def('HEAL_BUTTON', '治疗');
tz_def('HEAL_COST_HINT', '治疗费用为单位训练费用的 50%。');
tz_def('HEROES', '英雄');
tz_def('HERO_ADV_AMOUNT', '数量');
tz_def('HERO_ADV_DANGER', '危险度');
tz_def('HERO_ADV_DIED', '你的英雄阵亡于');
tz_def('HERO_ADV_DIED_INFO', '所有战利品已丢失。英雄可在英雄殿堂复活。');
tz_def('HERO_ADV_DIFFICULTY', '难度');
tz_def('HERO_ADV_DIFF_HARD', '困难');
tz_def('HERO_ADV_DIFF_NORMAL', '普通');
tz_def('HERO_ADV_DURATION', '行程时间（单程）');
tz_def('HERO_ADV_EXPIRES', '剩余');
tz_def('HERO_ADV_GO', '开始冒险');
tz_def('HERO_ADV_HARD', '一次困难冒险');
tz_def('HERO_ADV_HP_LOST', '损失生命');
tz_def('HERO_ADV_ITEM_FOUND', '获得物品');
tz_def('HERO_ADV_LINK', '链接');
tz_def('HERO_ADV_LIST', '可进行的冒险');
tz_def('HERO_ADV_MOV_BACK', '英雄正从冒险返回');
tz_def('HERO_ADV_MOV_OUT', '英雄在冒险中');
tz_def('HERO_ADV_MOV_SHORT', '冒险');
tz_def('HERO_ADV_NONE', '当前没有可进行的冒险。新的冒险会随时间出现。');
tz_def('HERO_ADV_NORMAL', '一次普通冒险');
tz_def('HERO_ADV_PLACE', '名次');
tz_def('HERO_ADV_RETURNED', '你的英雄已从');
tz_def('HERO_ADV_REWARD', '奖励');
tz_def('HERO_ADV_RUNNING', '你的英雄正在冒险，将于以下时间抵达');
tz_def('HERO_ADV_START_AWAY', '你的英雄不在家。');
tz_def('HERO_ADV_START_FAIL', '此冒险已不可进行。');
tz_def('HERO_ADV_START_NOHERO', '开始冒险需要一名活着的英雄。');
tz_def('HERO_ADV_START_OK', '你的英雄已出发冒险。');
tz_def('HERO_AUC_BID', '出价');
tz_def('HERO_AUC_BID_FAIL', '你的出价未被接受。');
tz_def('HERO_AUC_BID_NOSILVER', '你的银币不足以出价。');
tz_def('HERO_AUC_BID_OK', '出价成功，你现在是最高出价者。');
tz_def('HERO_AUC_BID_OUTBID', '你的出价立即被更高的最高限价超过。');
tz_def('HERO_AUC_DURATION', '持续时间');
tz_def('HERO_AUC_EXPIRED', '你的拍卖已结束且无人出价，物品已退回背包：');
tz_def('HERO_AUC_FEE', '拍卖手续费');
tz_def('HERO_AUC_FINAL_PRICE', '成交价');
tz_def('HERO_AUC_ITEM', '物品');
tz_def('HERO_AUC_LIST', '上架物品');
tz_def('HERO_AUC_MY_BIDS', '我的出价');
tz_def('HERO_AUC_MY_SALES', '我的出售');
tz_def('HERO_AUC_NONE', '当前没有进行中的拍卖。');
tz_def('HERO_AUC_OPEN', '进行中的拍卖');
tz_def('HERO_AUC_PAYOUT', '收入');
tz_def('HERO_AUC_PRICE', '当前价格');
tz_def('HERO_AUC_REFUND', '已从你的最高出价中退还');
tz_def('HERO_AUC_SELL', '出售物品');
tz_def('HERO_AUC_SELLER_NPC', '商人');
tz_def('HERO_AUC_SELL_FAIL', '该物品无法上架（已装备的物品需先卸下）。');
tz_def('HERO_AUC_SELL_OK', '你的物品已上架。');
tz_def('HERO_AUC_SOLD', '你的拍卖已售出：');
tz_def('HERO_AUC_START_PRICE', '起拍价');
tz_def('HERO_AUC_TIME_LEFT', '剩余');
tz_def('HERO_AUC_WON', '你拍得了');
tz_def('HERO_AUC_YOUR_MAX', '你的最高价');
tz_def('HERO_COL_ACTION', '操作');
tz_def('HERO_COL_IMAGE', '图片');
tz_def('HERO_COL_NAME', '物品名称');
tz_def('HERO_COL_TIER', '品阶（加成）');
tz_def('HERO_COL_TYPE', '类型');
tz_def('HERO_EQUIP', '装备');
tz_def('HERO_EQUIP_FAIL', '该物品无法装备（英雄兵种或物品类型不符）。');
tz_def('HERO_EQUIP_OK', '物品已装备。');
tz_def('HERO_EXCHANGE', '兑换所');
tz_def('HERO_EXCHANGE_FAIL', '兑换未能完成。');
tz_def('HERO_EXCHANGE_G2S', '黄金换银币');
tz_def('HERO_EXCHANGE_HINT', '输入你要给出的数量。不足 1 黄金的剩余银币归你所有。');
tz_def('HERO_EXCHANGE_NOTENOUGH', '你的余额不足以兑换。');
tz_def('HERO_EXCHANGE_OK', '兑换完成。');
tz_def('HERO_EXCHANGE_S2G', '银币换黄金');
tz_def('HERO_EXPERIENCE', '经验');
tz_def('HERO_HEADER_ADVENTURE', '英雄在冒险中');
tz_def('HERO_HEADER_ATTACK', '英雄随军出征');
tz_def('HERO_HEADER_AT_HOME', '英雄在家');
tz_def('HERO_HEADER_DEAD', '英雄已阵亡');
tz_def('HERO_HEADER_IN', '剩余');
tz_def('HERO_HEADER_NOHERO', '尚无英雄');
tz_def('HERO_HEADER_PER_HOUR', '每小时');
tz_def('HERO_HEADER_REINFORCE', '英雄在支援中');
tz_def('HERO_HEADER_RETURN_ADV', '英雄正从冒险返回');
tz_def('HERO_HEADER_RETURN_HOME', '英雄正在回家');
tz_def('HERO_HEADER_TRAINING', '英雄训练中');
tz_def('HERO_ITEMS_BAG', '背包');
tz_def('HERO_ITEMS_EMPTY', '你的英雄还没有物品。冒险和拍卖行是寻找物品的好去处。');
tz_def('HERO_ITEMS_EQUIPPED', '已装备');
tz_def('HERO_ITEM_USED_OK', '物品已使用。');
tz_def('HERO_ITEM_USE_BATTLE', '该物品会自动使用（绷带在战后治疗返回的部队）。');
tz_def('HERO_ITEM_USE_FAIL', '该物品现在无法使用。');
tz_def('HERO_LOCKED_NOHERO', '你还没有英雄。装备物品前请先在英雄殿堂训练一名。');
tz_def('HERO_QUANTITY', '数量');
tz_def('HERO_RELEASE_ANIMALS', '放生');
tz_def('HERO_RELEASE_CONFIRM', '放生这些动物？它们将永久消失。');
tz_def('HERO_RES_ALL', '全部资源');
tz_def('HERO_RES_PRODUCTION', '资源');
tz_def('HERO_RES_TYPE', '产出资源');
tz_def('HERO_RES_TYPE_HINT', '可随时免费更改。');
tz_def('HERO_SILVER', '银币');
tz_def('HERO_SLOT_1', '头盔');
tz_def('HERO_SLOT_2', '身体');
tz_def('HERO_SLOT_3', '右手');
tz_def('HERO_SLOT_4', '左手');
tz_def('HERO_SLOT_5', '鞋子');
tz_def('HERO_SLOT_6', '马匹');
tz_def('HERO_SLOT_7', '背包');
tz_def('HERO_T4_TAB_ADVENTURES', '冒险');
tz_def('HERO_T4_TAB_AUCTION', '拍卖');
tz_def('HERO_T4_TAB_HERO', '英雄');
tz_def('HERO_T4_TAB_ITEMS', '背包');
tz_def('HERO_T4_TAB_OASIS', '绿洲');
tz_def('HERO_UNEQUIP', '卸下');
tz_def('HERO_UNEQUIP_OK', '物品已卸下。');
tz_def('HERO_USE_ITEM', '使用');
tz_def('HOSPITAL', '医院');
tz_def('HOSPITAL_DESC', '医院照料你的伤兵。防守或进攻中损失的部队有一部分可在此治愈，而非永久损失。等级越高治疗时间越短。');
tz_def('LOCAL_TIME', '本地时间：');
tz_def('LOGIN_VACATION', '假期模式仍处于启用状态。');
tz_def('MAKESHIFTWALL', '简易城墙');
tz_def('MAKESHIFTWALL_DESC', '简易城墙为你的村庄提供基础保护。造价低廉、建造迅速，但防御加成很小。<br>部落专属：仅匈人');
tz_def('MARK_ATTACK', '标记此进攻（严重程度）');
tz_def('MEAD_FESTIVAL', '蜜酒节');
tz_def('MEAD_FESTIVAL_COMMENCE_BREWERY', '酒馆建成后即可开启蜜酒节。');
tz_def('MEAD_FESTIVAL_IN_PROGRESS', '蜜酒节<br>进行中');
tz_def('MILESTONES', '里程碑');
tz_def('MSG_ALLIANCE_DISPERSED_STATUS', '该玩家的联盟已解散。');
tz_def('MSG_ALLIANCE_FOUNDED', '联盟由 %s 建立。');
tz_def('MSG_DISBAND_MEMBER_BODY', 'Hi, %s!

由于你联盟创始人的最后一座大使馆被拆到 3 级以下，该联盟已解散。

你现在可以接受其他联盟的邀请，或自己建立新联盟。

此致，
<i>服务器机器人 :)</i>');
tz_def('MSG_DISBAND_OWNER_BODY', 'Hi, %s!

由于你最后一座 3 级大使馆的拆除已完成，且你是联盟领袖，该联盟已解散。

如要建立新联盟，请在你的某个村庄重新建造一座 3 级大使馆。

此致，
<i>服务器机器人 :)</i>');
tz_def('MSG_DISBAND_TITLE', '你的联盟已解散');
tz_def('MSG_DISPERSE_MEMBER_BODY', 'Hi, %s!

由于另一名玩家成功攻击了你联盟领袖的大使馆，使其降到无法容纳全部 %s 名联盟成员的等级，而联盟中又没有其他成员的大使馆等级足够接任领袖，你的联盟已解散。

此致，
<i>服务器机器人 :)</i>');
tz_def('MSG_DISPERSE_OWNER_BODY_FEW', 'Hi, %s!

由于一次成功攻击把你最后一座大使馆打到 3 级以下（建立并维持自己的联盟至少需要 3 级），你的联盟已解散。

此致，
<i>服务器机器人 :)</i>');
tz_def('MSG_DISPERSE_OWNER_BODY_MANY', 'Hi, %s!

由于一次成功攻击把你最后一座大使馆打到无法容纳全部 %s 名联盟成员的等级，而联盟中又没有其他成员的大使馆等级足够接任领袖，你的联盟已解散。

此致，
<i>服务器机器人 :)</i>');
tz_def('MSG_DISPERSE_TITLE', '你的联盟已解散');
tz_def('MSG_FORCED_LEAVE_BODY', 'Hi, %s!

由于一次成功攻击摧毁了你最后一座大使馆，你已被迫退出联盟。

如要重新取得在该联盟中的地位，你需要重建一座大使馆，并请<a href=\\"spieler.php?uid=%s\\">新当选的领袖</a>再次向你发出邀请。

此致，
<i>服务器机器人 :)</i>');
tz_def('MSG_FORCED_LEAVE_STATUS', '该玩家已被迫退出联盟。');
tz_def('MSG_FORCED_LEAVE_TITLE', '一次攻击迫使你退出联盟');
tz_def('MSG_FORUM_NEW_BODY', 'Hi!

<a href=\\"%s\\">%s</a> 在你们的共同主题下发了新消息。点击此处前往：<a href=\\"%s\\">论坛链接</a>

此致，
<i>服务器机器人 :)</i>');
tz_def('MSG_FORUM_NEW_TITLE', '论坛有新消息');
tz_def('MSG_INVITE_ALLIANCE', '联盟邀请');
tz_def('MSG_INVITE_BODY', 'Hi, %s!

你被邀请加入一个联盟。如接受邀请，请前往你的大使馆。

此致，
<i>服务器机器人 :)</i>');
tz_def('MSG_INVITE_NOTICE', '%s 邀请了 %s 加入联盟。');
tz_def('MSG_LEFT_ALLIANCE_TITLE', '你已退出联盟');
tz_def('MSG_LEFT_ATTACK_BODY', 'Hi, %s!

由于一次成功攻击摧毁了你最后一座大使馆，你已被迫退出联盟。

如要重新取得在该联盟中的地位，你需要重建一座大使馆，并请领袖再次向你发出邀请。

此致，
<i>服务器机器人 :)</i>');
tz_def('MSG_LEFT_DEMOLITION_BODY', 'Hi, %s!

由于你最后一座大使馆的拆除已完成，你已成功退出联盟。

此致，
<i>服务器机器人 :)</i>');
tz_def('MSG_NEWLEADER_MEMBER_BODY', 'Hi, %s!

由于另一名玩家成功攻击了你联盟领袖的大使馆，一位大使馆容量足够的<a href=\\"spieler.php?uid=%s\\">联盟成员</a>已被自动选为新任联盟领袖。

此致，
<i>服务器机器人 :)</i>');
tz_def('MSG_NEWLEADER_OWNER_BODY', 'Hi, %s!

由于一次成功攻击把你最后一座大使馆打到无法容纳全部 %s 名联盟成员的等级，一位符合条件的联盟成员已被自动选为新任联盟领袖。

此外——由于大使馆被摧毁——你已被强制逐出联盟。

请重建一座大使馆并联系<a href=\\"spieler.php?uid=%s\\">新领袖</a>索取邀请，以恢复与联盟的联系。

此致，
<i>服务器机器人 :)</i>');
tz_def('MSG_NEWS_DELETED_INVITE', '%s 删除了给 %s 的邀请。');
tz_def('MSG_NEWS_DESC_CHANGED', '%s 修改了联盟简介。');
tz_def('MSG_NEWS_DIPLO_CONFED', '%s 向 %s 提出结盟。');
tz_def('MSG_NEWS_DIPLO_NAP', '%s 向 %s 提出互不侵犯条约。');
tz_def('MSG_NEWS_DIPLO_WAR', '%s 向 %s 宣战。');
tz_def('MSG_NEWS_EXPELLED', '%s 被 %s 逐出联盟。');
tz_def('MSG_NEWS_JOINED', '%s 加入了联盟。');
tz_def('MSG_NEWS_NAME_CHANGED', '%s 修改了联盟名称。');
tz_def('MSG_NEWS_PERMS_CHANGED', '%s 修改了 %s 的权限。');
tz_def('MSG_NEWS_QUIT', '%s 退出了联盟。');
tz_def('MSG_NEWS_REJECTED', '%s 拒绝了邀请。');
tz_def('MSG_NEW_LEADER_TITLE', '你的联盟有了新领袖');
tz_def('MSG_NOW_ALLIANCE_LEADER_TITLE', '你现在是联盟领袖');
tz_def('MSG_NOW_LEADER_TITLE', '你现在是联盟领袖');
tz_def('MSG_PROMOTE_BODY', 'Hi, %s!

玩家 <a href=\\"spieler.php?uid=%s\\">%s</a> 遭到成功攻击，其大使馆受损严重，已无法继续担任联盟领袖。

由于你的大使馆等级足够，你已被自动选为联盟新任领袖，承担全部职责与义务。

此致，
<i>服务器机器人 :)</i>');
tz_def('MSG_QUIT_REPLACEMENT_BODY', 'Hi!

你联盟的前任领袖 %s 已决定退出，并推举你接任。你现在拥有联盟的完整权限、管理权与职责。

祝好运！

此致，
<i>服务器机器人 :)</i>');
tz_def('NONE', '无');
tz_def('NO_WOUNDED', '医院里没有伤兵。');
tz_def('OASIS_EFFECTIVE_BONUS', '实际绿洲加成：');
tz_def('PLUSSTATS_ALLIANCE', '你的联盟');
tz_def('PLUSSTATS_ARMY', '军队强度（每小时粮耗）');
tz_def('PLUSSTATS_CHANGE', '切换');
tz_def('PLUSSTATS_DISABLED', '本服务器未启用图表统计。');
tz_def('PLUSSTATS_FOOT', '军队强度以粮耗衡量，这是游戏自身的权重：强单位计得比弱单位多。支援其他玩家的部队仍算作你的。');
tz_def('PLUSSTATS_INTRO', '你的账号随时间的发展。');
tz_def('PLUSSTATS_METRIC', '指标');
tz_def('PLUSSTATS_NEEDPLUS', '图表统计是 Travian Plus 功能。激活 Plus 即可查看账号发展曲线。');
tz_def('PLUSSTATS_NODATA', '数据尚不足');
tz_def('PLUSSTATS_NOW', '现在');
tz_def('PLUSSTATS_POP', '人口');
tz_def('PLUSSTATS_RANK', '排名');
tz_def('PLUSSTATS_TITLE', '图表统计');
tz_def('PLUSSTATS_TROOPS', '部队');
tz_def('PLUSSTATS_UPKEEP', '每小时粮耗');
tz_def('PLUSSTATS_VILLAGES', '村庄');
tz_def('PLUSSTATS_WAIT', '你的账号正在记录。至少有两次快照后曲线才会出现。');
tz_def('PUBLIC_ABOUT_PROJECT', '关于本项目：');
tz_def('PUBLIC_ADD_TRIBES', '- 新增部落与机制');
tz_def('PUBLIC_BACK', '返回');
tz_def('PUBLIC_CLOSE', '关闭');
tz_def('PUBLIC_DELETE_COOKIES', '删除 cookie');
tz_def('PUBLIC_DELETE_COOKIES_NOTICE', '如果这台电脑还有其他人使用，为安全起见你应当删除 cookie：');
tz_def('PUBLIC_FORWARD', '前进');
tz_def('PUBLIC_LOGOUT_SUCCESS_TITLE', '登出成功。');
tz_def('PUBLIC_LOGOUT_THANKS', '感谢你的访问。');
tz_def('PUBLIC_MAIN_GOALS', '主要目标：');
tz_def('PUBLIC_MANUAL', '手册');
tz_def('PUBLIC_REGISTER', '注册');
tz_def('PUBLIC_RULES_ACCOUNT_NICKNAME', '账号昵称');
tz_def('PUBLIC_RULES_ADVERTISING', '未经 Travian 团队许可的任何形式广告均不被允许。');
tz_def('PUBLIC_RULES_APPEALS', '玩家可通过游戏内消息或邮件与封禁自己的多开猎人或管理员沟通。封禁、处罚或删除不得在公开场合（如聊天、论坛）讨论。申诉必须用英文书写。');
tz_def('PUBLIC_RULES_BEHAVIOUR_INTRO', '以下行为将受处罚，适用于所有描述、账号名、联盟名、村庄名和消息：');
tz_def('PUBLIC_RULES_BLACKMAIL', '以违反 Travian 规则或总条款的方式勒索其他玩家。');
tz_def('PUBLIC_RULES_BROWSER', '必须使用未经修改的浏览器玩游戏。使用脚本或机器人进行自动化操作违反规则。');
tz_def('PUBLIC_RULES_BUGS', '不得利用程序错误（bug）谋取利益。滥用可导致账号受罚。');
tz_def('PUBLIC_RULES_CHANGE_ANY_TIME', 'Travian 团队保留随时变更规则的权利。');
tz_def('PUBLIC_RULES_EMAIL_CHANGE', '如需更改账号邮箱，或将账号转给不玩同一服务器的玩家，请进入账号资料页（/spieler.php?s=3）填写新的邮箱信息。');
tz_def('PUBLIC_RULES_EMAIL_OWNER', '用于注册账号的邮箱必须由注册者本人独占控制。无论存在何种个人或联盟协议，拥有该邮箱的人即被视为账号所有者。账号所有者对该账号的一切行为负全部责任。');
tz_def('PUBLIC_RULES_INTRO_1', '以下规则是 Travian 总条款的补充。你应熟悉总条款以确认哪些行为被允许，尤其是账号因违规被封禁的情况。');
tz_def('PUBLIC_RULES_INTRO_2', '煽动、操纵、鼓励、协助或与他人合谋违反任何 Travian 规则，均不被允许。这些规则无例外地适用于正在删除或已删除账号的玩家。');
tz_def('PUBLIC_RULES_LANGUAGE', '仅允许使用英文这一官方语言。');
tz_def('PUBLIC_RULES_MULTI_DELETE', '速度服上的多开账号，以及人口不足 100 的多开账号，可不经警告直接删除。');
tz_def('PUBLIC_RULES_NEW_OWNER_EMAIL', '新所有者的邮箱地址');
tz_def('PUBLIC_RULES_NO_REPLACEMENT', '停用期间损失的资源、建筑、村庄或部队不计为处罚，Travian 团队不予补偿。任何玩家无权就因停用损失的 Plus/黄金时间要求赔偿或补偿。');
tz_def('PUBLIC_RULES_NO_SPECIAL_TREATMENT', '对于 Travian Plus/黄金用户，在处理时效和处罚力度上都没有任何特殊待遇。');
tz_def('PUBLIC_RULES_ONE_ACCOUNT', '每位玩家每个服务器只能拥有并使用一个账号。');
tz_def('PUBLIC_RULES_OWNER_INFORMATION', '此外，Travian 团队不会向账号所有者以外的任何人提供相关信息。');
tz_def('PUBLIC_RULES_PASSWORD_DAMAGE', '对于知悉密码者造成的损失不予赔偿。获得密码的人同样受 Travian 规则及总条款约束。');
tz_def('PUBLIC_RULES_PASSWORD_OTHER_WORLD', '但为了共同游玩一个账号，将账号密码转给其他游戏世界（或完全不玩游戏）的人是允许的。');
tz_def('PUBLIC_RULES_PASSWORD_REQUEST_AFTER_TRANSFER', '此后双方都必须通过密码找回功能为自己的新账号申请密码。');
tz_def('PUBLIC_RULES_PASSWORD_SAME_WORLD', '账号所有者不得将密码转给同一游戏世界（服务器）的任何玩家。此外，明知与他人在同一游戏世界使用相同密码同样违规；上述任一行为均视为本规则定义的多开。');
tz_def('PUBLIC_RULES_POLITE_COMMUNICATION', '所有人必须以礼貌、平和的语气交流。多开猎人可不经警告修改不当的资料页和村庄名。');
tz_def('PUBLIC_RULES_PROGRAM_ERRORS_HEADING', '&sect;4 程序错误');
tz_def('PUBLIC_RULES_PUNISHMENT', '若违反本游戏规则，多开猎人及必要时的管理员将封禁相关账号并决定适当处罚。处罚总是会超过违规所得。');
tz_def('PUBLIC_RULES_REAL_MONEY', '任何涉及真实货币的账号、单位、村庄、资源、服务或 Travian 其他方面的买卖均不被允许。通过拍卖网站或其他金钱交易出售 Travian 账号，以及任何间接转让（包括赠与）均不被允许。');
tz_def('PUBLIC_RULES_SAME_WORLD_TRANSFER', '如需与同一游戏世界的玩家互换账号，双方必须用账号当前注册的邮箱向 admin@travian.com 发送邮件，邮件须包含以下信息：');
tz_def('PUBLIC_RULES_SECTION_1', '&sect;1 密码、注册归属');
tz_def('PUBLIC_RULES_SECTION_1_2', '&sect;1.2 密码');
tz_def('PUBLIC_RULES_SECTION_1_3', '&sect;1.3 邮箱更改 / 账号转移');
tz_def('PUBLIC_RULES_SECTION_8', '&sect;8 规则的变更');
tz_def('PUBLIC_RULES_SEVERABILITY', '若本规则集中的个别条款无效，不影响其余条款的效力。管理员承诺尽快以新条款替换无效条款。');
tz_def('PUBLIC_RULES_SHARED_COMPUTER', '使用同一台电脑且想访问彼此账号的玩家，必须使用代管功能。');
tz_def('PUBLIC_RULES_SITTERS', '每位玩家有权指定两名代管人，在本人不在时代为游玩账号。代管人必须以账号的最大利益为前提游玩。滥用此功能将受处罚。');
tz_def('PUBLIC_RULES_SITTER_DAMAGE', '对代管人造成的损失不予赔偿。账号所有者对该账号代管人的一切行为负全部责任。若代管人违反本规则及 Travian 总条款，账号所有者与代管人均可能受罚。');
tz_def('PUBLIC_RULES_SITTER_LOGIN', '账号的代管人必须使用游戏内的代管功能代管，不得直接用密码登录所代管的账号（见 &sect;1.2）。');
tz_def('PUBLIC_RULES_TITLE', '游戏规则');
tz_def('PUBLIC_RULES_WORLD_NAME', '账号所在的游戏世界');
tz_def('PUBLIC_TERMS_ACCEPTANCE', '使用本游戏服务器即表示你同意遵守此处列出的所有规则。');
tz_def('PUBLIC_TERMS_ACCOUNT_FULL_RESPONSIBILITY', '你对你的账号负全部责任。');
tz_def('PUBLIC_TERMS_ACCOUNT_RESPONSIBILITY', '2. 账号责任');
tz_def('PUBLIC_TERMS_ACCOUNT_SHARING', '只有游戏规则允许时才可共享账号。');
tz_def('PUBLIC_TERMS_AS_IS', '本服务器按"现状"提供，不保证在线率或稳定性。');
tz_def('PUBLIC_TERMS_CHEATING', '作弊、使用机器人、多开滥用或利用游戏机制漏洞');
tz_def('PUBLIC_TERMS_GENERAL_RULES', '1. 通用规则');
tz_def('PUBLIC_TERMS_NO_AFFILIATION', '本项目与 Travian Games 无任何关联。');
tz_def('PUBLIC_TERMS_PROJECT', '这是由 Shadow 制作的粉丝开源项目，名为 TravianZ。');
tz_def('PUBLIC_TERMS_RESET', '开发者保留随时重置或修改服务器的权利。');
tz_def('PUBLIC_TERMS_SERVER_STATUS', '4. 服务器状态');
tz_def('PUBLIC_TERMS_SHORT', '条款');
tz_def('PUBLIC_TERMS_TITLE', '条款与条件');
tz_def('PUBLIC_TERMS_UPDATES', '本条款可能随时更新，恕不另行通知。');
tz_def('PUBLIC_TO_REGISTRATION', '前往注册');
tz_def('PUBLIC_TRIBES', '部落');
tz_def('PUBLIC_UNOFFICIAL_PROJECT', '这是一个非官方的粉丝项目，与 Travian Games GmbH 无任何关联。');
tz_def('PUBLIC_WELCOME_TO', '欢迎来到');
tz_def('RC_AND_FRIENDLY_TROOPS', '以及 <b>%s</b> 名友方部队');
tz_def('RC_CANT_TAKEOVER', '你无法接管这个村庄。');
tz_def('RC_CATAPULT', '投石机');
tz_def('RC_CRANNY_CAPACITY', '地窖总容量：');
tz_def('RC_DAMAGED_FROM_TO', '从 <b>%s</b> 级损坏到 <b>%s</b> 级。');
tz_def('RC_DESTROYED', '已摧毁');
tz_def('RC_FREED_FRIENDLY_TROOPS', '解救了 <b>%s</b> 名友方部队');
tz_def('RC_FREED_FROM_HIS_TROOPS', '从他的部队中解救了 <b>%s</b> 名');
tz_def('RC_HERO', '英雄');
tz_def('RC_HERO_AND_GAINED_XP_BATTLE', '并从战斗中获得 <b>%s</b> 经验。');
tz_def('RC_HERO_BUT_GAINED_XP_BATTLE', '但从战斗中获得 <b>%s</b> 经验。');
tz_def('RC_HERO_CARRYING_ARTIFACT', '你的英雄正带着宝物 <b>%s</b> 返回，并且');
tz_def('RC_HERO_CONQUERED_OASIS', '你的英雄征服了这片绿洲');
tz_def('RC_HERO_DIED', '你的英雄阵亡了');
tz_def('RC_HERO_GAINED_XP', '你的英雄获得 <b>%s</b> 经验。');
tz_def('RC_HERO_GAINED_XP_BATTLE', '从战斗中获得 <b>%s</b> 经验。');
tz_def('RC_HERO_NO_ARTIFACT_RAID', '掠夺时你的英雄无法取得宝物');
tz_def('RC_HERO_NO_KILL', '你的英雄没有击杀任何目标，因此完全没有获得经验。');
tz_def('RC_HERO_NO_XP_BATTLE', '没有从战斗中获得经验。');
tz_def('RC_HERO_REDUCED_OASIS_LOYALTY', '你的英雄把绿洲忠诚度从 %s 降到 %s');
tz_def('RC_HERO_TRAPPED', '你的英雄被困住了');
tz_def('RC_INHABITANTS_JOIN', '%s 村庄的居民决定加入你的帝国。');
tz_def('RC_LOYALTY_LOWERED', '忠诚度从 <b>%s</b> 降到 <b>%s</b>。');
tz_def('RC_NONE_RETURNED', '你的士兵无一生还。');
tz_def('RC_NOT_DAMAGED', '未被损坏。');
tz_def('RC_NOT_ENOUGH_CP', '文化点不足。');
tz_def('RC_NO_BUILDINGS', '已无建筑可摧毁');
tz_def('RC_NO_INFO', '没有可显示的信息');
tz_def('RC_NO_REDUCE_CP_RAID', '掠夺时无法降低文化点');
tz_def('RC_NO_REDUCE_LOYALTY_RAID', '掠夺时无法降低忠诚度');
tz_def('RC_NO_WALL', '没有城墙可摧毁。');
tz_def('RC_OF_WHICH_SAVED', '其中 <b>%s</b> 已被保全');
tz_def('RC_PALACE_LEVEL', '宫殿等级：');
tz_def('RC_RESIDENCE_LEVEL', '官邸等级：');
tz_def('RC_RESIDENCE_NOT_DESTROYED', '宫殿/官邸尚未被摧毁！');
tz_def('RC_TOTAL_RESOURCES', '资源总计：');
tz_def('RC_TRAP', '陷阱');
tz_def('RC_VILLAGE_ALREADY_DESTROYED', '村庄已被摧毁。');
tz_def('RC_VILLAGE_CANT_BE', '村庄无法被');
tz_def('RC_VILLAGE_CANT_DESTROY', '村庄无法被摧毁。');
tz_def('RC_VILLAGE_DESTROYED', '该村庄已被摧毁。');
tz_def('RC_WALL', '城墙');
tz_def('RC_WALL_DAMAGED_FROM_TO', '城墙从 <b>%s</b> 级损坏到 <b>%s</b> 级。');
tz_def('RC_WALL_DESTROYED', '城墙<b>已摧毁</b>。');
tz_def('RC_WALL_LEVEL', '城墙等级：');
tz_def('RC_WALL_NOT_DAMAGED', '城墙未被损坏。');
tz_def('READ_ALL_REPORTS', '全部标为已读');
tz_def('SITTER_P_ATTACK', '发起进攻');
tz_def('SITTER_P_DENIED', '你的代管权限不允许此操作。');
tz_def('SITTER_P_GOLD', '消费黄金');
tz_def('SITTER_P_HINT', '新代管人的权限：');
tz_def('SITTER_P_NOT_SITTING', '你没有代管任何账号。');
tz_def('SITTER_P_RAID', '发起掠夺');
tz_def('SITTER_P_REINF', '发支援');
tz_def('SITTER_P_RES', '向其他玩家运送资源');
tz_def('STONEWALL', '石墙');
tz_def('STONEWALL_DESC', '石墙保护你的村庄免受其他玩家攻击。坚固的结构提供高额防御加成。<br>部落专属：仅埃及人');
tz_def('TOP10A', '联盟排行榜 TOP 10');
tz_def('TOP10AA', '联盟进攻榜 TOP 10');
tz_def('TOP10AD', '联盟防守榜 TOP 10');
tz_def('TOP10P', '玩家排行榜 TOP 10');
tz_def('TOP10PA', '进攻榜 TOP 10');
tz_def('TOP10PD', '防守榜 TOP 10');
tz_def('TRAIN_BONUS_ALLIANCE', '联盟加成');
tz_def('TRAIN_BONUS_ARTIFACT', '宝物加成');
tz_def('TRAIN_BONUS_FINAL', '训练时间');
tz_def('TRAIN_BONUS_HERO', '英雄加成');
tz_def('TZ_AT', '于');
tz_def('TZ_CHAT', '聊天');
tz_def('TZ_DEBUG_OFF', '调试日志 关');
tz_def('TZ_DEBUG_ON', '调试日志 开');
tz_def('TZ_FORUM', '论坛');
tz_def('TZ_GENERATED_LINK', '生成的链接');
tz_def('TZ_HEALTH', '生命');
tz_def('TZ_HERO_REGEN_BASE', '基础');
tz_def('TZ_HERO_REGEN_ITEMS', '来自物品');
tz_def('TZ_HERO_REGEN_TOTAL', '生命恢复');
tz_def('TZ_LINK_GENERATOR', '游戏链接生成器');
tz_def('TZ_LINK_GENERATOR_DESC', '按建筑类型而非位置生成链接，因此无论该建筑建在村庄哪里都能用。把下面的结果复制到"链接目标"字段。');
tz_def('TZ_MILESTONE_FIRST_ALLIANCE', '首个建立的联盟');
tz_def('TZ_MILESTONE_FIRST_ARTIFACT', '首个夺得宝物者');
tz_def('TZ_MILESTONE_FIRST_PVP_CONQUEST', '首个从玩家手中攻占村庄者');
tz_def('TZ_MILESTONE_FIRST_WW', '首个攻占世界奇观者');
tz_def('TZ_MILESTONE_FIRST_WW_PLAN', '首个攻占世界奇观图纸者');
tz_def('TZ_MILESTONE_FIVE_VILLAGES', '首个建立 5 座村庄者');
tz_def('TZ_MILESTONE_FOUNDED_BY', '建立者');
tz_def('TZ_MILESTONE_HERO_MASTER', '首位英雄大师（3 阶全套装备）');
tz_def('TZ_MILESTONE_NOT_YET', '尚未达成');
tz_def('TZ_MILESTONE_POPULATION_1000', '首个达到 1,000 人口者');
tz_def('TZ_MILESTONE_SECOND_VILLAGE', '首个建立第 2 座村庄者');
tz_def('TZ_NEWS', '新闻');
tz_def('TZ_OPTIONS', '选项');
tz_def('TZ_RPT_ALL_RESULTS', '全部结果');
tz_def('TZ_RPT_F_LOST', '失败');
tz_def('TZ_RPT_F_WON_LOSS', '获胜但有损失');
tz_def('TZ_RPT_F_WON_NOLOSS', '获胜且无损失');
tz_def('TZ_RT_ADV_FELL', '英雄在冒险中阵亡');
tz_def('TZ_RT_ADV_RETURNED', '英雄冒险归来');
tz_def('TZ_RT_AUC_EXPIRED', '拍卖已到期');
tz_def('TZ_RT_AUC_SOLD', '拍卖已售出');
tz_def('TZ_RT_AUC_WON', '拍得物品');
tz_def('TZ_SERVER_MILESTONES', '服务器里程碑');
tz_def('TZ_TAB_OPTIONAL', '标签页（可选）');
tz_def('TZ_THE_LARGEST_EGYPTIANS', '最强大的埃及人');
tz_def('TZ_THE_LARGEST_HUNS', '最强大的匈人');
tz_def('TZ_THE_LARGEST_SPARTANS', '最强大的斯巴达人');
tz_def('TZ_THE_LARGEST_VIKINGS', '最强大的维京人');
tz_def('TZ_WILL_SPAWN_IN_ARTIFACTS', '宝物');
tz_def('TZ_WILL_SPAWN_IN_PLAN', '世界奇观图纸');
tz_def('TZ_WILL_SPAWN_IN_WW', '世界奇观村庄');
tz_def('TZ_WS_ATTACK_TYPE', '攻击方式');
tz_def('TZ_WS_NORMAL_ATTACK', '普通攻击');
tz_def('TZ_WS_RAM_HINT', '掠夺时冲撞车不会破坏城墙。');
tz_def('TZ_WS_CATAPULT_HINT', '掠夺时投石车不会射击。');
tz_def('TZ_WS_RAM_DAMAGE', '冲撞车攻击后，城墙从 <b>%1$d</b> 级变为 <b>%2$d</b> 级。');
tz_def('TZ_WS_CATAPULT_DAMAGE', '投石车攻击后，目标建筑从 <b>%1$d</b> 级变为 <b>%2$d</b> 级。');
tz_def('TZ_WS_APPLIED', '本次模拟已自动计入：');
tz_def('TZ_WS_ITEM_STRENGTH', '装备强度');
tz_def('TZ_WS_ITEM_UNIT', '武器加成');
tz_def('TZ_WS_VS_NATARS', '对纳塔');
tz_def('TZ_WW_NATARS', '纳塔');
tz_def('TZ_WW_NO_CAPITAL', '世界奇观村庄不能设为你的首都。');
tz_def('WATERWORKS', '水利工程');
tz_def('WATERWORKS_AFFECTED', '并入的绿洲受益于此加成。');
tz_def('WATERWORKS_DESC', '水利工程使并入本村庄的绿洲加成每级提升 5%。<br>部落专属：仅埃及人');
tz_def('WATERWORKS_HINT', '（水利工程加成）');
tz_def('WINNER_ERROR', '<li>服务器已结束！无法再注册。</li>');
tz_def('WOUNDED_TROOPS', '伤兵');
tz_def('WWS', '世界奇观');
tz_def('Q4_DESC', '在 ' . SERVER_NAME . ' 里，你将与成千上万名真实玩家一同游戏。点击顶部菜单的 &#39;统计&#39; 查看你的排名，然后填到这里。');
tz_def('Q5_RESP', '你已经发现，建造订单要花不少时间。' . SERVER_NAME . ' 的世界即使你离线也照常运转。就算过了几个月，也总有新东西等你探索。<br><br>最好的做法是常回来看看村庄，给你的子民安排新任务。');
tz_def('Q12_DESC', '差不多该建一座地窖了。' . SERVER_NAME . ' 的世界很危险。<br><br>很多玩家靠偷别人的资源过活。建一座地窖，把你的资源藏起来，别被敌人抢走。');
tz_def('Q13_DESC', '在 ' . SERVER_NAME . ' 永远有事可做！把一座伐木场、一座黏土坑、一座铁矿和一座粮田各升到 2 级。');
tz_def('Q25_9_DESC', '在 ' . SERVER_NAME . ' 永远有事可做！在等新部队到来的这段时间，<br><br>再各建一座伐木场、黏土坑、铁矿和粮田，升到 1 级');
tz_def('Q25_14_DESC', '差不多该建一座地窖了。<b>' . SERVER_NAME . '</b> 的世界很危险。<br><br>很多玩家靠偷别人的资源过活。建一座地窖，把你的资源藏起来，别被敌人抢走。');
tz_def('Q25_15_DESC', '在 <b>' . SERVER_NAME . '</b> 永远有事可做！把一座伐木场、一座黏土坑、一座铁矿和一座粮田各升到 2 级。');
tz_def('Q25_27_DESC', '单打独斗很难抵挡进攻者。让邻居喜欢你才是上策。<br><br>和朋友一起玩更好。你知道吗，邀请朋友还能赚到 ' . GOLD_IMG . '？');
tz_def('Q25_27_ORDER', '任务：</p>邀请一位朋友能赚多少 ' . GOLD_IMG . '？');
tz_def('Q25_27_RESP', '答对了！你邀请的朋友建到 2 座村庄，你就能拿到 50 ' . GOLD_IMG . '。');
tz_def('EDIT_PLUS_SETT', '编辑 ' . PLUS_LOGO . ' 设置');
tz_def('PLUS_CONFIGURATION', '' . PLUS_LOGO . ' 配置');
tz_def('PLUS_SETT', '' . PLUS_LOGO . ' 设置');
tz_def('PLUS_END', '你的 ' . PLUS_LOGO . ' 权益已到期');

// GC/PKG keys (Gold Club detail + gold shop) - 2026-12-03
tz_def('BUY', '购买');
tz_def('GC_FREE', '免费的 Gold Club 功能：');
tz_def('GC_FREE_1', '掠夺列表');
tz_def('GC_FREE_2', '掠夺统计');
tz_def('GC_FREE_3', '商人三倍运量');
tz_def('GC_FREE_4', '搜索 9 / 15 级粮田（含绿洲）');
tz_def('GC_INTRO', 'Gold Club 只收取一次入场费，之后即可使用各项专属功能。其中部分功能免费，另一部分每次使用需支付一定金币。');
tz_def('GC_PAID', '付费的 Gold Club 功能：');
tz_def('GC_PAID_1', '指派建筑大师最多 3 个建造订单');
tz_def('GC_PAID_2', '在自己的村庄之间自动跑贸易路线');
tz_def('GC_PAID_3', '把部队藏进树林躲避进攻');
tz_def('GC_PAID_3N', '（仅在过去 <strong>10</strong> 秒内没有部队回村时可用）');
tz_def('GOLD_UNIT', '金币');
tz_def('PKG_LABEL', '套餐');

// PF/GF keys (Plus advantages page) - 2026-12-03
tz_def('GF_01', '木材产量加成');
tz_def('GF_01_T', '这项金币权益让你所有村庄的木材产量提升 25%。<br><br>加成不加在单块资源田上，而是加在总产量上。');
tz_def('GF_02', '黏土产量加成');
tz_def('GF_02_T', '这项金币权益让你所有村庄的黏土产量提升 25%。<br><br>加成不加在单块资源田上，而是加在总产量上。');
tz_def('GF_03', '铁产量加成');
tz_def('GF_03_T', '这项金币权益让你所有村庄的铁产量提升 25%。<br><br>加成不加在单块资源田上，而是加在总产量上。');
tz_def('GF_04', '粮食产量加成');
tz_def('GF_04_T', '这项金币权益让你所有村庄的粮食产量提升 25%。<br><br>加成不加在单块资源田上，而是加在总产量上。');
tz_def('GF_05', '立即完成建造订单与研究');
tz_def('GF_05_T', '当前村庄的所有建造订单，以及学院、铁匠铺和军械库的研究都会立即完成。<br><br>但<i>建筑</i>官邸与宫殿、以及<i>' . VILLAGES . '</i>内的世界奇观除外。');
tz_def('GF_06', 'NPC 商人');
tz_def('GF_06_T', 'NPC 商人可以按 1:1 的比例，把村庄里任意数量的资源换成其他资源。');
tz_def('PF_01', '建造等待队列');
tz_def('PF_01_T', '等待队列让你可以给建造大师下达第二项任务，去升级或建造第二座建筑。第一项任务完成并短暂休息（60 秒）后，他们就会开始处理这第二项工作。');
tz_def('PF_02', '更大的地图');
tz_def('PF_02_T', '你可以放大地图以获得更好的视野。地图可从 7×7 格扩展到 13×13 格。与你结盟或签有互不侵犯条约（NAP）的其他联盟会以特殊颜色标出。');
tz_def('PF_03', '战报与消息归档功能');
tz_def('PF_03_T', '重要的战报和消息可以归档，便于日后快速查找。此外，你可以同时选中多条消息或战报，一次性归档或删除。');
tz_def('PF_04', '战报与消息排序功能');
tz_def('PF_04_T', '点击表头"已发送"即可反转战报与消息的排序。如果每天收到很多消息、需要查找较早的内容，这个功能能让你迅速找到。归档中同样可用。');
tz_def('PF_05', '市场排序功能');
tz_def('PF_05_T', '为了更高效地使用市场，你可以只筛选某种资源的报价。此外还能使用比例过滤器，只查看 1:1 的报价。');
tz_def('PF_06', '自动补全');
tz_def('PF_06_T', '用自动补全功能，只需输入很少的字符就能"写"出完整的村庄名。按你的偏好，可以对本村、联盟成员的村庄或周边村庄任意组合使用此功能。');
tz_def('PF_07', '战报筛选器');
tz_def('PF_07_T', '有了战报筛选器，市场交易相关的烦人战报将成为过去。按你的个人偏好，可以轻松关掉来自/去往外村、或本村之间交易的战报。');
tz_def('PF_08', '可自定义的直接链接');
tz_def('PF_08_T', '有了这些链接，一键即可到达任意页面。为每个目标创建链接，直接跳到联盟概览、你的兵营，或市场上诱人的 1:1 报价。');
tz_def('PF_09', '图表统计');
tz_def('PF_09_T', '这些统计以时间顺序展示你账号的发展，例如排名、军队强度或人口变化。');
tz_def('PF_10', '中央账号概览');
tz_def('PF_10_T', '管理多个村庄的人很容易漏掉领地里的动静：我造的部队在哪、工人是不是都在干活、是不是有仓库太小导致资源浪费？看一眼中央村庄概览，所有村庄一目了然。');
tz_def('PF_11', '记事本');
tz_def('PF_11_T', '纸笔并不总在手边。为了不让你忘记重要的事，或者只是想随手记几笔，请使用记事本。');

// STMT keys (account statement page) - 2026-12-03
tz_def('STMT_ACTION', '操作');
tz_def('STMT_BALANCE', '当前余额：');
tz_def('STMT_BALANCE_COL', '余额');
tz_def('STMT_BAL_NEW', '新余额');
tz_def('STMT_BAL_OLD', '原余额');
tz_def('STMT_BILLING', '我们的账单邮箱');
tz_def('STMT_CURRENT', '这里可以查看你当前的账户对账单。');
tz_def('STMT_DATE', '日期');
tz_def('STMT_DATE_TIME', '日期时间');
tz_def('STMT_DESC', '说明');
tz_def('STMT_DETAILS', '详情');
tz_def('STMT_F_ALL', '全部');
tz_def('STMT_F_GIFT', '礼物');
tz_def('STMT_F_IN', '收入');
tz_def('STMT_F_OUT', '支出');
tz_def('STMT_GOLD', '金币');
tz_def('STMT_GOLD_HISTORY', '金币流水');
tz_def('STMT_MAIL', '请把你的用户名、套餐、下单时间和所用邮箱发到 ');
tz_def('STMT_NO_TX', '暂无交易记录。');
tz_def('STMT_PACKAGE', '套餐');
tz_def('STMT_PAGE', '第 ');
tz_def('STMT_PAGE_OF', ' 页 / 共 ');
tz_def('STMT_RECEIVED', '累计收入：');
tz_def('STMT_RECORD_DESC', '下面是入账记录，你可以从中看到变动前后的账户余额。');
tz_def('STMT_RECORD_OF', '记录日期：');
tz_def('STMT_SPENT', '累计支出：');
tz_def('STMT_THANKS', '感谢你在 ');
tz_def('STMT_TITLE', '账户交易');
tz_def('STMT_VERIFY', '请核对以上信息。<br>如果数据有误，请告诉我们。');
tz_def('STMT_VILLAGE', '村庄');

// STMT_PAGE_END
tz_def('STMT_PAGE_END', ' 页');

// PLUS popup keys (manual 60-68) - 2026-12-03
tz_def('GOLD_ADV_PREFIX', '这项金币权益让你所有村庄的 ');
tz_def('NOT_IN_GOLD_CLUB', '此功能不包含在黄金俱乐部中！');
tz_def('PLUS_ACCOUNT_INTRO', 'Plus 账号为你提供以下改进：');
tz_def('PLUS_ACCOUNT_TITLE', 'Plus 账号');
tz_def('PROD_BONUS_SUFFIX', '产量将提升 25%。<br><br>该加成不加在单块资源田上，而是加在总产量上。');

// GET_PLUS
tz_def('GET_PLUS', '开通 Plus');

// ACT/DET keys (gold ledger) - 2026-12-03
tz_def('ACT_ADMIN_ADD', '管理员充值');
tz_def('ACT_ADMIN_GIFT', '管理员赠送');
tz_def('ACT_ADMIN_GIFT_ALL', '管理员全员赠送');
tz_def('ACT_EXTEND_ROUTE', '扩展贸易路线');
tz_def('ACT_FINISH_ALL', '立即完成全部建造');
tz_def('ACT_GOLD_CLUB', '花 100 金：开通黄金俱乐部');
tz_def('ACT_NPC', 'NPC 商人交易');
tz_def('ACT_PROD_CLAY', '花 5 金：黏土产量 +25%');
tz_def('ACT_PROD_CROP', '花 5 金：粮食产量 +25%');
tz_def('ACT_PROD_IRON', '花 5 金：铁产量 +25%');
tz_def('ACT_PROD_LUMBER', '花 5 金：木材产量 +25%');
tz_def('ACT_REG_BONUS', '注册奖励金币');
tz_def('ACT_TRIPLE_DONATE', '联盟加成三倍捐赠');
tz_def('DET_FINISH', '用金币立即完成建造与研究');
tz_def('DET_GOLD_CLUB', '黄金俱乐部已激活');
tz_def('DET_MASS_GIFT', '全员赠送 ');
tz_def('DET_PROD_CLAY', '产量加成：黏土');
tz_def('DET_PROD_CROP', '产量加成：粮食');
tz_def('DET_PROD_IRON', '产量加成：铁');
tz_def('DET_PROD_LUMBER', '产量加成：木材');
tz_def('DET_REG_BONUS', '注册奖励');

// Admin panel: menu and overview
tz_def('ADM_NAV_OVERVIEW', '概览');
tz_def('ADM_NAV_PLAYERS', '玩家');
tz_def('ADM_NAV_MODERATION', '管理');
tz_def('ADM_NAV_WORLD', '世界');
tz_def('ADM_NAV_ECONOMY', '经济');
tz_def('ADM_NAV_ANNOUNCEMENTS', '公告');
tz_def('ADM_NAV_SERVER', '服务器');
tz_def('ADM_NAV_OPEN_GAME', '打开游戏');
tz_def('ADM_NAV_MENU', '菜单');
tz_def('ADM_NAV_AUTOMATION', '自动化');
tz_def('ADM_NAV_SECONDS_AGO', '%d 秒前');
tz_def('ADM_NAV_NOT_RUNNING', '未运行');
