# TravianZ

[English](./README.md) | **简体中文**

[![Maintenance](https://img.shields.io/maintenance/yes/2026.svg)](https://github.com/Shadowss/TravianZ)
[![GitHub Release](https://img.shields.io/github/release/Shadowss/TravianZ/all.svg)](https://github.com/Shadowss/TravianZ)
[![GitHub contributors](https://img.shields.io/github/contributors/Shadowss/TravianZ.svg)](https://github.com/Shadowss/TravianZ)
[![license](https://img.shields.io/github/license/Shadowss/TravianZ.svg)](https://github.com/Shadowss/TravianZ)

TravianZ 是一款开源的浏览器策略游戏，玩法致敬经典的 Travian 系列。

本仓库当前面向现代本地/服务器环境，基于 PHP 8.x 与 MariaDB。

## 项目状态

* 版本：v11 Full Refactor（完全重构版）
* 兼容 PHP 8.3+
* 持续维护中
* 可用于生产服务器
* 旧代码库的大规模现代化改造已完成

**不建议**从旧版本直接升级。请重新全新安装，如有需要再手动迁移数据。

⸻

## v11 版本亮点

### 大规模代码重构

* Templates 目录/系统全部重构。
* 新增 🇫🇷 法语与 🇷🇴 罗马尼亚语。
* GameEngine 逐文件重构，关键函数均通过随机等价性测试（每个函数 2 万~3 万用例）。
* Database.php（约 450 个方法）拆分为 `GameEngine/Database/` 下的 14 个领域 trait —— 调用点零改动，用反射校验一致性。
* Automation.php（约 116 个方法）用同样方式拆分为 `GameEngine/Automation/` 下的 11 个领域 trait。
* Village.php：产出 getter 统一，每个资源 tick 只发一次 UPDATE（原先两次），构造函数无副作用并提供显式 `tick()`，修复自动化锁的竞态（TOCTOU）。
* Building.php：建造需求改写为声明式表格，增加按村庄的实例缓存，删除死代码（2,085 → 1,829 行）。
* Units.php、Market.php、Message.php、Profile.php、Chat.php 均已重构加固。
* Automation 中的 `starvation()` 重构并拆分为多个方法。
* `sendUnitsComplete()` 完全重构，1711 行的大函数拆成 26 个独立方法。
* Database 中的 `checkAllianceEmbassiesStatus()` 重新设计并拆分。
* 勋章系统完全重写，更易维护与阅读。
* 移除游戏与管理后台中过时、未使用的代码/目录。
* Automation 迁移为真正的 cron 任务。
* 数据库清理支持可配置的保留策略（战报、聊天、过期行）。
* 热点字段的 SQL 索引审计。
* 静态资源压缩与浏览器缓存（`.htaccess`）。

⸻

### 新增可玩种族

在原有三个种族之上，新增四个完整可玩种族，覆盖数据层、游戏引擎与模板：

* **匈人**（tribe 6，单位 u51-u60）—— 指挥中心（gid 44）取代居住地/宫殿，临时城墙。
* **埃及人**（tribe 7，单位 u61-u70）—— 水利设施、石墙。
* **斯巴达人**（tribe 8，单位 u71-u80）—— 防御城墙。
* **维京人**（tribe 9，单位 u81-u90）—— 路障。
* 新建筑整合进 gid 42-50（含医院系列与大工坊），并有按种族的建造需求。
* 单位 ID 范围公式 `(tribe-1)*10+1`；大建筑训练队列偏移改为 +500 以避免单位 ID 冲突。
* 按种族的学院模板、troops.tpl 单位上限 50 → 90、统计路由与 CSS、资料页/排行/地图的种族数组、后台下拉选项、安装器功能开关。
* 三步注册向导：可视化的种族卡片 → 起始象限 → 确认。

⸻

### T4 英雄系统

将 Travian 4 风格的英雄系统移植进 T3.6 引擎，分阶段实现：

* 物品后端（HeroItems.php），支持可装备的英雄物品与数据层。
* 冒险后端（HeroAdventure.php），含冒险生成与奖励。
* 拍卖行（HeroAuction.php），支持玩家间物品交易。
* 新增「资源产出」能力。
* 战斗与速度整合（HeroBattleBonus.php + Battle.php 钩子）：物品战斗力、按单位的武器加成、护甲减伤、狩猎号角与速度效果、艺术品文化点物品。

⸻

### 联盟加成系统

将 Travian 4 风格的联盟系统移植进 T3.6 引擎，分阶段实现：

* **冶金加成（Metalurgy）** —— 加快所有产兵建筑的训练速度，与英雄头盔效果相乘。
* **哲学加成（Philosophy）** —— 提升建筑与英雄头盔的文化点产出，市政厅庆典不受影响。
* **冶金学加成（Metallurgy）** —— 在铁匠铺升级之外，进一步提升部队的攻防强度。
* **商业加成（Commerce）** —— 提升每个商人的载重量，与贸易办公室效果相乘。

⸻

### 管理后台

* 前端与后端全面重设计。
* 多账号检测
* 推送保护面板
* 注册黑名单
* 添加受保护玩家（不可被攻击、掠夺等）
* 任务编辑器页面
* 全新后台界面设计。
* 世界地图热力图
* 带服务器统计的新首页。
* 新的服务器信息页面。
* 新的 Natars（纳塔人）管理格式。
* 新的调试日志系统。
* 新的维护模式系统（维护期间被封禁的玩家保持封禁状态）。
* 新的服务器重置系统。
* 用户名改名移入「编辑用户」。
* 「编辑用户」中新增编辑保护。
* 新增联盟编辑器（前端与后端）。
* 移除重复的玩家编辑入口，用户与联盟编辑现已分离。
* 改进惩罚系统（部队删除现在能正确生效）。
* 支持按 IP 封禁。
* 封禁系统重新设计：
    * 游戏内可见封禁原因。
    * 可见版主名字。
    * 包含封禁历史。
* 统一日志系统：
    * 后台日志标签页。
    * 村庄日志。
    * 科技日志。
    * 部队日志。
    * 各类游戏日志。
* 账号删除页面改进：
    * 显示删除流程状态。
    * 允许取消删除。
* 修复安装期间 Multihunter 的访问权限。

⸻

### 玩法改进

* 新增度假模式（需满足 9 项条件）。
* 新增图形化统计
* 新增代管（Sitters）权限
* 马厩、兵营、工坊新增时间缩减显示（神物、英雄加成、联盟加成）。
* 新增服务器里程碑
* 为每个玩家启用 gpack
* 全新 gpack travian_t4 风格建筑
* 新增联盟等级与权限管理。
* 主建筑支持花 10 金立即拆除。
* Travian Plus 区域新增账户对账单（金币收支历史）。
* 新增获胜者注册检查。
* 新增报告的进攻筛选
* 勧章支持 onclick。
* 完整的偏好设置系统（前端与后端）：
    * 语言
    * 时间格式
    * 大地图
    * 报告
    * 自动补全
    * 其他玩家设置
* 服务器里程碑系统（首个村庄、首个神物、世界奇观进度……），含排行组件与 SVG 徽章。
* 酒馆的蜂蜜酒节机制（仅条顿族，72 小时计时），并正确接入投石车混乱效果。
* 新的特殊勋章系统：
    * 神物持有者
    * 世界奇观持有者
    * 世界奇观获胜者
    * 英雄等级 100
    * 大型仓库持有者
    * 大型粮仓持有者
    * 城墙大师

⸻

### 缺陷修复

* 修复未征服的进攻后绿洲不重新生成的问题。
* 修复并行训练漏洞。
* 修复无限金币漏洞。
* 修复以下方面的竞态条件：
    * 市场
    * 英雄
    * 部队
    * 各类游戏机制
* 修复获胜者注册问题。
* 修复惩罚时的部队删除。
* 匈人现在可以建造石匠作坊（需指挥中心 ≥ 3）—— 引擎与模板均已支持。
* 建筑大师的金币立即完成现在总是会扣除资源（此前排队 ≤ 2 个任务时是免费的），并且校验建筑类型而非槽位编号。
* `finishAll()` 不再用过期的缓存数据重算文化点（此前会存入错误的 CP）。
* `isCastleBuilt()` 严格类型检查 —— 26 级的世界奇观或匹配的村庄引用不再错误地阻止宫殿建造。
* 修复 PHP 8 下的未定义变量警告（聊天刷新此前每次请求都会写错误日志）。

⸻

### 安全改进

* 管理后台全面安全整改。
* 游戏机制安全更新。
* 实现新的 CSRF 防护系统。
* 新增竞态条件防护。
* 关键系统的校验改进。
* 村庄建立时的服务端文化点检查此前会被静默绕过 —— 已修复（此前只有客户端在做校验）。
* 修复好友列表操作中的 IDOR：以会话用户取代客户端传入的用户 ID。
* 市场资源发送增加负数金额防护。
* 全仓库审计（342 个 PHP 文件，约 6.6 万行）：通过中心化的 `invalidateCachesFor()` 关闭系统性的缓存失效漏洞，修复反射型 XSS（warsim.php、Preferences），加固 `.htaccess`，修正 `error_reporting` 位掩码与 MD5 回退防护。

⸻

### 新系统

* 完整的联盟编辑系统。
* 新的账户对账单系统。
* 新的维护模式逻辑。
* 新的服务器重置系统。
* 新的调试日志系统。
* 新的日志架构。
* 新的偏好设置系统。
* 新的特殊勋章系统。

⸻

### 安装器

* 全新安装界面设计。
* 修复安装期间 Multihunter 的访问权限。

⸻

### 性能改进

* 关键区域增加缓存。
* 动态表前缀支持。
* 更好的查询处理。
* 改进的世界生成。
* 改进的重置操作。

⸻

### 重构进度

**已完成**

* Templates 系统。
* 管理后台。
* 前端与后端重设计。
* GameEngine（全量扫描 —— 所有文件均已审计，必要处已重构）。
* Automation 函数 + 拆分为 11 个领域 trait。
* Database 拆分为 14 个领域 trait，含请求级缓存与中心化失效。
* Units、Technology、Village、Building、Market、Message、Profile、Chat 的重构。
* 勋章系统。
* 日志系统。

**仍待规划**

目前暂无！

⸻

### 其他

* 新增 🇫🇷 法语。
* 新增 🇷🇴 罗马尼亚语。
* 提升整个项目的代码可读性与可维护性。
* 移除数百行遗留与重复代码。
* 多项内部优化与体验改进。

## 快速开始（Docker）

```bash
git clone https://github.com/Shadowss/TravianZ.git
cd TravianZ
cp .env.example .env
docker compose up -d
```

然后打开：

- `http://localhost:8080/install`

详细的容器指南：[DOCKER_README.md](DOCKER_README.md)

## 系统需求

推荐配置：

- PHP `8.3+`
- MariaDB `latest stable`（或兼容 MySQL 的服务器）
- 支持 PHP 的 Apache 或 Nginx
- 足以承载预期玩家数的 Linux 服务器（CPU/内存）

注意：

- 本游戏按设计就是查询密集型（遗留架构），因此虚拟主机（shared hosting）很快会成为瓶颈。
- 中大型服务器建议使用独立服务器或规格合适的 VPS。

## 安装（Web 安装器）

1. 启动服务（Docker）或准备你的 Web + 数据库环境。
2. 打开 `http://your-host/install`。
3. 填写数据库设置：
   - Host：`db`（Docker）或你的数据库主机
   - Port：通常为 `3306`
   - DB/User/Password 取自你的环境变量
4. 完成安装步骤：
   - 数据库结构
   - 世界数据
   - 粮田（Croppers）构建
5. 成功后访问游戏根目录。
6. 在 cPanel 中安装定时任务（Cron Jobs → Add New Cron Job，每分钟执行）：
   - `* * * * * /usr/bin/php /home/USER/public_html/cron.php >/dev/null 2>&1`（请把 USER 替换为你的用户名）

## 环境变量配置

使用 `.env`（从 `.env.example` 复制）管理部署配置。

主要键：

- `MARIADB_ROOT_PASSWORD`
- `MARIADB_DATABASE`
- `MARIADB_USER`
- `MARIADB_PASSWORD`
- `DB_HOST`
- `DB_PORT`

旧的兼容键（`MYSQL_*`）仍然支持，可继承 MariaDB 的值。

## 管理后台

后台入口：

- `http://your-host/Admin/admin.php`

近期改进包括：

- 全量增量重构的 GameEngine 与 Templates 目录
- 为 Database.php、Automation.php 等重要文件增加缓存
- 地图格子查询支持动态表前缀

## 安全：IP 封禁与反向代理

管理后台的 **Ban** 页面除按账号封禁外，还支持按 **IP 地址**封禁
（`Admin/admin.php?p=ban` → *Ban IP Address*）。被封禁的 IP 访问任何游戏页面
都会看到「访问被拦截」页面。管理员与 Multihunter 永远不受影响，后台本身也
始终可访问（不会把自己锁在外面）。支持 IPv4 与 IPv6。

### 配置（`GameEngine/config.php`）

| 常量 | 默认值 | 用途 |
|----------|---------|---------|
| `BAN_IP_ENABLED` | `true` | IP 封禁执行的总开关。 |
| `IP_TRUSTED_PROXIES` | `""` | 允许设置转发头的代理 IP/CIDR，逗号分隔。 |
| `IP_FORWARDED_HEADER` | `"HTTP_X_FORWARDED_FOR"` | 位于可信代理之后时，从 `$_SERVER` 读取真实客户端 IP 的键名。 |

**安全模型：** 默认只信任 `REMOTE_ADDR`（直连对端）—— 它无法被伪造。
转发头**仅当** `REMOTE_ADDR` 属于 `IP_TRUSTED_PROXIES` 时才被采纳。
这可防止访客通过伪造 `X-Forwarded-For` 头绕过封禁。

### 部署场景

**1. 直连访问（无代理）** —— 默认情况，无需任何操作：

```php
define("IP_TRUSTED_PROXIES", "");
```

**2. 位于反向代理之后**（Nginx、Nginx Proxy Manager / NPMplus、Traefik、Caddy 等）：

```php
// 你的代理地址，或 CIDR（例如 Docker 网桥可用 10.0.0.0/8 / 172.16.0.0/12）
define("IP_TRUSTED_PROXIES", "10.0.0.1");
define("IP_FORWARDED_HEADER", "HTTP_X_FORWARDED_FOR");
```

代理必须转发客户端 IP。建议**覆盖**该头为真实对端地址，而不是追加客户端传入的值
（追加值可被伪造）。Nginx 示例：

```nginx
proxy_set_header X-Forwarded-For $remote_addr;
proxy_set_header X-Real-IP $remote_addr;
```

**3. 位于 Cloudflare 之后：**

```php
define("IP_TRUSTED_PROXIES", "<你的源站代理地址或 Cloudflare IP 段>");
define("IP_FORWARDED_HEADER", "HTTP_CF_CONNECTING_IP");
```

> ⚠️ **重要：** 在代理之后，如果 `IP_TRUSTED_PROXIES` 留空，所有访客都会被
> 看作代理的 IP —— 此时封禁单个 IP 会把所有人都挡在外面。
> 请务必设置为你的代理地址。

### 验证

在后台的 **统一管理日志（Unified Admin Log）** 中查看解析出的 IP（登录条目会显示
客户端 IP），或临时打印 `$_SERVER['REMOTE_ADDR']` 与转发头：
`REMOTE_ADDR` 应该是你的代理地址，转发头则应携带真实客户端 IP。

## 性能说明

对于大型世界（例如 `400x400`），生成任务可能开销较大。

近期优化包括：

- 面向批量操作的世界数据生成调优
- 粮田生成的分批处理与进度流式输出
- 安装流程中更安全的数据库/会话处理

生产级负载下请监控：

- 数据库 CPU 与慢查询
- PHP-FPM/Apache worker 上限
- 安装与重置操作期间的磁盘 I/O

## 故障排查

常见检查：

1. 如果安装器无法连接数据库：
   - 核对 `DB_HOST`、端口、用户名与密码
   - 在 Docker 中，host 应为 `db`，而不是 `localhost`
2. 如果安装期间权限失败：
   - 确保 Web 用户可写入所需的运行时文件/目录
3. 如果升级 PHP 后页面出现警告：
   - 确保已部署最新代码
   - 清除 opcode/缓存后重试

容器相关的故障排查见 [DOCKER_README.md](DOCKER_README.md)。

## 开发

常用命令：

```bash
# 启动服务栈
docker compose up -d

# 日志
docker compose logs -f web

# 运行全部本地质量检查
./scripts/check.sh

# 只运行 PHP 语法检查与回归测试
./scripts/check.sh php

# 运行全部零依赖的回归与契约测试
./scripts/check.sh test

# 校验 Docker Compose
./scripts/check.sh compose
```

仓库参考：

- 变更历史：[CHANGELOG.md](CHANGELOG.md)
- 贡献指南：[CONTRIBUTING.md](CONTRIBUTING.md)
- 行为准则：[CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md)

## 社区与支持

- Issues：https://github.com/Shadowss/TravianZ/issues
- Wiki：https://github.com/Shadowss/TravianZ/wiki
- 聊天：https://gitter.im/TravianZ-V8/Lobby

## 致谢

感谢原作者与现任维护者、贡献者、测试者，以及 TravianZ 社区。

特别感谢所有在多次迭代中让这个项目延续下来的遗留代码作者与维护者。

## 许可证

本项目依照 [LICENSE](LICENSE) 中描述的条款授权。
