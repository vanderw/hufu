# hufu

`hufu` 是一个登录验证服务，支持简单的用户名密码注册登录，邮箱、手机号注册登录，邮箱、手机号验证码登录。 另外支持 Github, Google, Apple, X, Facebook, Telegram, Discord 等三方登录, 并可以实现接口的方式潜在地支持更多的三方平台。

设计上`hufu`支持多个组织，组织内有多个 App, 每个 App 都可配置自己支持的登录方式和每个登录方式的参数。

## 目标

任意的 App 都可以通过 `hufu` 提供的接口实现登录注册功能，不再在每个 App 中实现登录注册功能。

## 技术栈

- PHP 8.4
- composer
- webman Framework
- Postgresql 18
- robmorgan/phinx 数据库迁移
- Redis
- Docker
- Alpine.js, Pines 实现所有页面的 View 层

## 路由

- 前端API路由以 /api 为前缀和子目录，为 RESTful API
- 前端页面路由以 /app 为前缀和子目录，为前端页面
- 后台管理页面路由以 /admin 为前缀和子目录，为后台管理页面

## 后台管理页面

> 使用 webman 支持的 `Blade` 模板引擎

- 后台首页
    - 显示统计信息: 组织总数，App 总数，用户总数，
- 配置管理
    - 管理系统配置信息
- 组织管理页面
    - 分页显示所有组织
    - 新增组织  
    - 编辑组织
    - 删除组织
    - 点击组织名称进入该组织的 App 列表页面
- App管理页面
    - 分页显示所有 App
    - 新增 App
    - 编辑 App
    - 删除 App
    - 新增和编辑页面可以配置该 App 支持的登录方式和每个登录方式的参数。
    - 点击 App 名称进入该 App 的用户列表页面
- 用户管理页面
    - 分页显示所有用户
    - 点击用户名称进入该用户的详情页面
    - 禁用/启用用户
    
## 接口

- /api/login/register
- /api/login/login
- /api/login/logout
- /api/login/reset-password
- /api/login/change-password
- /api/login/verify App 后端使用用户的登录凭证和 App 的 ID 来验证用户是否合法   


## 前端页面

- /app/{app_id}/login
- /app/{app_id}/register
- /app/{app_id}/reset-password
- /app/{app_id}/change-password

## 支持的登录方式

所有的登录方式都应该继承自一个基类，基类中定义了登录注册的通用接口，每个登录方式只需要实现自己的登录注册逻辑即可。
必须实现虚函数 `function name() string` 来返回登录方式的名称。

类似的，实现虚函数 `function sort() int` 来返回登录方式的排序。

即，所有支持的登录方式都以硬编码的方式写在代码中，不必为此组织一个数据表

## 数据库设计

- 设置表(settings)
    - id:serial  主键  
    - key:varchar(255) 键
    - value:varchar(255) 值
    - description:varchar(255) 描述
    - created_at:timestamp
    - updated_at:timestamp

- 组织表(organizations)
    - id:serial  主键  
    - name:varchar(255) 组织名称
    - description:varchar(255) 描述
    - created_at:timestamp
    - updated_at:timestamp

- App表(apps)
    - id:serial  主键  
    - organization_id:serial 组织ID
    - name:varchar(255) App名称
    - description:varchar(255) 描述
    - created_at:timestamp
    - updated_at:timestamp

- App支持的登录方式表(app_login_methods)
    - id:serial  主键  
    - app_id:serial AppID
    - login_method_id:serial 登录方式ID
    - login_method_params:json 登录方式参数
    - created_at:timestamp
    - updated_at:timestamp

- 用户表(users)
    - id:serial  主键  
    - name:varchar(255) 用户名
    - email:varchar(255) 邮箱
    - phone:varchar(255) 手机号
    - password:varchar(255) 密码
    - organization_id:serial 组织ID
    - app_id:serial AppID
    - avatar:varchar(255) 头像
    - nickname:varchar(255) 昵称
    - register_method_id:serial 注册方式ID
    - status:varchar(255) 状态
    - created_at:timestamp
    - updated_at:timestamp
    
## 扩展

- 支持以实现接口的方式扩展三方登录方式
