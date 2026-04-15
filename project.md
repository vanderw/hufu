# Hufu - 集中式统一登录验证服务

## 1. 项目简介

`hufu` (虎符) 是一个高度可定制的、支持多租户的身份认证与授权中心。它旨在为多个组织（Organization）和应用（App）提供统一的登录注册、身份验证、三方授权接入等能力，让业务应用的开发从繁琐的认证逻辑中解放出来。

系统原生支持传统的用户名密码、手机验证码、邮箱验证码等基础登录方式，并广泛集成 Github, Google, Apple, X (Twitter), Facebook, Telegram, Discord 等第三方网页登录。在此基础上，提供了极其灵活的接口扩展点以接入更多自定义登录平台。

## 2. 核心特性

- **多租户 SaaS 架构**：支持 `全局系统 -> 组织(Organization) -> 应用(App)` 的资源隔离与层级结构。
- **动态应用配置**：每个 App 可以在后台独立配置该应用开放的登录、注册策略，以及各三方平台的 API Key 与 Secret 参数。
- **开箱即用与定制化**：自带适配多端的 Web 登录/注册/找回密码页面（`/app/{app_id}/*`），供应用直接进行“重定向式”认证。同时提供所有动作的 RESTful API，方便移动端、富客户端原生接入。
- **现代化技术栈**：基于 PHP 8.4 与常驻内存框架 webman 构建，追求极致并发与响应性能；采用 Alpine.js 与 Pines 实现免构建的轻量视图层交互。

## 3. 技术选型与架构

### 3.1 核心技术栈
- **语言 / Runtime**: PHP 8.4
- **核心框架**: webman Framework (基于 Workerman 的高性能 HTTP 常驻内存框架)
- **前端视图 (View层)**: Alpine.js + Pines UI + webman Blade 模板引擎
- **数据库**: PostgreSQL 18
- **迁移与结构治理**: composer + robmorgan/phinx 
- **缓存与会话**: Redis (用于存取临时验证码、验证频控、分布式 Session、OAuth State 防护等)
- **基础设施与部署**: Docker & Docker Compose

### 3.2 路由架构边界
系统按功能与调用方边界严格划分前缀：
- **`RESTful API 路由`** (`/api/*`): 提供给纯后端交互和纯客户端调用的无状态接口。
- **`页面托管路由`** (`/app/{app_id}/*`): Web 端开箱即用的页面（登录、注册等验证流程），通常是让外站跳入再携凭证跳回。
- **`系统后台操作路由`** (`/admin/*`): 平台运维和系统管理员使用的内部管理控制台页面控制与数据接口。

## 4. 数据库结构设计

除了规划中的核心链路，我们需对底层的“配置字典”、“外键”、“三方账号映射”提供完整的表承载。
*(以下为结合现有方案补全后的数据库表结构：)*

### 1. 系统与基础配置
- **设置表 (settings)**
    *(系统全局级别的动态配置)*
    - `id`: serial (主键)
    - `key`: varchar(255) (键名，唯一)
    - `value`: text (值，也可存 JSON)
    - `description`: varchar(255) (描述说明)
    - `created_at`, `updated_at`: timestamp

- **管理员表 (admin_users) `[补充]`**
    *(用于登录 `/admin` 后台的操作人员)*
    - `id`: serial (主键)
    - `username`: varchar(128) (登录账名，唯一)
    - `password`: varchar(255) (BCrypt 散列密码)
    - `role`: varchar(64) (角色预留)
    - `status`: smallint (账号状态)
    - `created_at`, `updated_at`: timestamp

### 2. 组织与应用
- **组织表 (organizations)**
    - `id`: serial (主键)
    - `name`: varchar(255) (组织名称)
    - `description`: varchar(500) (描述)
    - `status`: smallint (配置组织启停的封板位) `[补充]`
    - `created_at`, `updated_at`: timestamp

- **App 表 (apps)**
    - `id`: serial (主键)
    - `organization_id`: integer (关联组织ID)
    - `name`: varchar(255) (App名称)
    - `app_secret`: varchar(255) (分配给 App 用于验证与通信签名的系统秘钥) `[补充]`
    - `description`: varchar(500) (描述)
    - `status`: smallint (可用状态) `[补充]`
    - `created_at`, `updated_at`: timestamp

### 3. 鉴权配置链路
- **App支持的登录方式表 (app_login_methods)**
    - `id`: serial (主键)
    - `app_id`: integer (关联 apps.id)
    - `login_method_code`: varchar(64) (登录方式唯一标识，代码中硬编码) `[修改]`
    - `login_method_params`: jsonb (储存相应登录方式分配的参数，如 OAuth的 client_id、client_secret。*PostgreSQL优选 jsonb*) `[优化]`
    - `is_enabled`: boolean (单选开关是否激活) `[补充]`
    - `created_at`, `updated_at`: timestamp
    - **约束:** `UNIQUE (app_id, login_method_code)` `[修改]`

### 4. 用户与三方映射表
- **用户主表 (users)**
    - `id`: serial (主键)
    - `organization_id`: integer (用户所述的组织ID)
    - `app_id`: integer (用户首注的起源应用)
    - `name`: varchar(255) (用户名/登录名)
    - `email`: varchar(255) (邮箱)
    - `phone`: varchar(255) (手机号)
    - `password`: varchar(255) (本地哈希密码，未设定的社交账户默认可空)
    - `avatar`: varchar(500) (头像连接)
    - `nickname`: varchar(255) (昵称)
    - `register_method_code`: varchar(64) (最初注册依据的登录方式码) `[修改]`
    - `status`: smallint (用户状态)
    - `created_at`, `updated_at`: timestamp

- **用户三方授权绑定映射表 (user_oauth_accounts) `[补充]`**
    *(用于支持一个主账户绑定多个跨平台的外部账号映射)*
    - `id`: serial (主键)
    - `user_id`: integer (关联 users.id)
    - `login_method_code`: varchar(64) (三方平台唯一标识码) `[修改]`
    - `platform_account_id`: varchar(255) (即 OpenID、uid 或 union_id 唯一凭证)
    - `access_token`: text (预留刷新用Token)
    - `raw_data`: jsonb (存放平台回调的完整身份信息池：如 gender, profile_url 等)
    - `created_at`, `updated_at`: timestamp
    - **约束:** `UNIQUE (login_method_code, platform_account_id)` `[补充]`

*(注：由于短信验证码、找回密码哈希令牌生命周期极短，且重度依赖过期淘汰机制，均使用 Redis 中的带 TTL 的键名结构进行储存计算，不写入 PostgreSQL。)* `[补充]`

## 5. 端点与服务接口 (Endpoint Design)

### 5.1 后台管理页面 (Admin Panel)

*使用 Webman 驱动的 Blade 模板直接渲染直出:*
- `/admin/dashboard`: 仪表盘概览（统计信息: 组织/App/用户 总量及走势）
- `/admin/settings`: 统一基础字典项与发件网关等管理
- `/admin/organizations`: 分页/增改查 组织
    - 支持穿透查看该组织下辖 Apps 关系网
- `/admin/apps`: 分页/增改删 App
    - 为目标应用勾选并调整所启用的 Auth 方式与 App Secret、回调策略（OAuth 参数等）
- `/admin/users`: 全局维度的用户分群浏览、查询用户详细视图以及封禁启用状态等操作

### 5.2 前端网页视图托管层 (Hosted View Pages)
这类网页允许由你的应用或别的租户业务端引导跳转过来，待处理业务后通过 QueryString 重定向回去。
- **登录中心**: `/app/{app_id}/login`
- **注册中心**: `/app/{app_id}/register`
- **密码处理中心**: 
    - 申请寻回：`/app/{app_id}/reset-password`
    - 主动变更：`/app/{app_id}/change-password`

### 5.3 统一认证 REST API

无视图强绑定的无状态接口，支持 Application 服务端直拉或是原生端点操作：
- `POST /api/login/register`
- `POST /api/login/login` (换取系统 Token/凭证)
- `POST /api/login/logout` (销毁服务器上的会话或将 Token 列入黑名单)
- `POST /api/login/reset-password`
- `POST /api/login/change-password`
- **`POST /api/login/verify` (重要校验接口)**
  - App 自身所在的后端接受到其前端游览器抛来的 hufu 令牌单号时，通过此后传接口附带上自家的 `App ID` 和 `App Secret` 鉴证有效并获取到所对应的基础 用户 Payload。

## 6. 开发架构演进与扩展 `[修改]`

关于支持的登录方式，系统采用**硬编码到配置与业务代码中**的策略，不再依赖数据库数据表维持。

所有的登录方式（不论是邮箱验证码，还是 OAuth2 第三方社交平台）都应该继承自一个基类。基类中定义了登录注册的通用接口规范。
各个登录方式只需要增加相应的子类并实现自身的鉴权行为即可应对无缝扩展。

**基础代码约束规范：**
```php
abstract class GeneralLoginMethod 
{
    // 必须实现：返回登录方式名称（例如："GitHub"、"邮箱验证码"）
    abstract public function name(): string;

    // 必须实现：返回此登录方式在界面枚举上的优先级排序参数
    abstract public function sort(): int;

    // 其他诸如重定向、验证、以及与 hufu 本地用户桥接的方法
}
```

通过这一层抽象设计，向客户端分发可用登录方式列表、以及系统配置面板的渲染，全部通过扫描该基类的具体实现类即可完成。业务逻辑也得到了显著的内聚化。

## 7. 部署部署流程 (Deployment) `[补充]`

为了保障微服务化与独立性，利用 Docker 技术可实现全盘交付：
1. **基础设施编排**：依赖在项目根目录给出的 `docker-compose.yml` 发动 PostgreSQL DB 与 Redis：
   ```bash
   docker-compose up -d
   ```
2. **初始化并迁移数据库**：
   ```bash
   composer install
   # 调用 phinx 做初始表合并组装
   vendor/bin/phinx migrate -e development 
   # Seed 注入系统的基础数据或 root 凭证
   vendor/bin/phinx seed:run
   ```
3. **拉起服务**：利用 Webman 基于 CLI 的异步运行方式：
   ```bash
   php start.php start
   # 开发模式：热更新机制
   # php start.php start -d
   ```
