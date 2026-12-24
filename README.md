# microthink-framework

一个参考 ThinkPHP8 设计思想的极简 PHP 框架，支持 SQLite 与 MySQL。

核心目标是：**只保留请求到响应的最小闭环，并精简到无法再精简。**

当前版本不包含 `Model` 封装，数据库访问统一使用 `Db::query()` 直接写 SQL。

## 特性

- PHP 8.3+
- 单一入口：`public/index.php`
- 显式数组路由
- `Request` / `Response` 对象
- 极简 `Container`，支持构造函数注入和方法参数注入
- 原生 PHP 模板视图
- 闭包中间件
- SQLite / MySQL 双驱动，默认使用 SQLite
- `Db` 提供 `query()` 与基础事务方法
- 基于 `league/glide` 的按需图片缩略图系统
- 帝国 CMS 风格模板占位符 `[!--field--]`
- 无 Model、无查询构造器、无 Facade、无模板引擎，仅缩略图依赖 `league/glide`

## 目录结构

```text
microthink-framework/
├─ .github/
│  └─ workflows/
│     └─ tests.yml
├─ composer.json
├─ composer.lock
├─ .htaccess               项目根目录禁止直接访问
├─ public/                 Web 根目录
│  ├─ index.php            单一入口
│  ├─ router.php           PHP 内置服务器路由脚本
│  ├─ .htaccess
│  ├─ robots.txt
│  ├─ uploads/             缩略图源图目录
│  └─ theme/               站点静态资源与模板
│     ├─ admin/            MyTSA iframe 后台模板与后台样式
│     ├─ docs/
│     ├─ index/
│     └─ ui/layui/
├─ extend/                 第三方扩展类库目录（PSR-0 自动加载）
├─ tests/
├─ config/
│  ├─ app.php
│  ├─ cache.php
│  ├─ cookie.php
│  ├─ database.php
│  ├─ init.php             MyTSA 后台面板初始化配置
│  ├─ menu.php             后台侧边栏菜单配置
│  ├─ middleware.php
│  ├─ session.php
│  ├─ thumb.php
│  └─ view.php
├─ route/
│  └─ app.php
├─ app/
│  ├─ .htaccess
│  ├─ BaseController.php 控制器基类
│  ├─ common.php
│  ├─ controller/
│  │  ├─ Controller.php 后台鉴权基类
│  │  ├─ admin/
│  │  │  ├─ feedback/
│  │  │  │  ├─ Category.php
│  │  │  │  └─ Feedback.php
│  │  │  ├─ product/
│  │  │  │  ├─ Category.php
│  │  │  │  └─ Product.php
│  │  │  ├─ store/
│  │  │  │  ├─ Role.php
│  │  │  │  └─ User.php
│  │  │  ├─ Admin.php
│  │  │  ├─ Home.php
│  │  │  ├─ Index.php
│  │  │  ├─ Init.php
│  │  │  ├─ Menu.php
│  │  │  └─ Workbench.php
│  │  ├─ docs/
│  │  │  ├─ Config.php
│  │  │  ├─ Database.php
│  │  │  ├─ Docs.php 文档基类与共享数据
│  │  │  ├─ Helper.php
│  │  │  ├─ Index.php 框架概览
│  │  │  ├─ Route.php
│  │  │  └─ Template.php
│  │  ├─ Index.php
│  │  ├─ Thumbnail.php
│  │  └─ Feedback.php
│  └─ view/
│     ├─ admin/
│     │  ├─ feedback/
│     │  ├─ home/
│     │  ├─ product/
│     │  ├─ store/
│     │  │  ├─ role/
│     │  │  └─ user/
│     │  ├─ workbench/
│     │  ├─ index.html
│     │  └─ login.html
│     ├─ docs/
│     │  ├─ layout.html 共享布局
│     │  ├─ overview.html
│     │  ├─ route.html
│     │  ├─ config.html
│     │  ├─ database.html
│     │  ├─ helper.html
│     │  └─ template.html
│     └─ home/
│        └─ index.html
├─ database/
│  ├─ schema.sql
│  ├─ schema.mysql.sql
│  └─ app.sqlite（运行时生成）
└─ src/
   ├─ App.php
   ├─ Cache.php
   ├─ Container.php
   ├─ Db.php
   ├─ HttpException.php
   ├─ Request.php
   ├─ Response.php
   ├─ Router.php
   ├─ Validate.php
   ├─ ValidateException.php
   └─ View.php
```

## 安装

需要 PHP 8.3+，并启用以下扩展：

- `pdo`
- `json`
- `mbstring`
- `fileinfo`
- `pdo_sqlite`：使用 SQLite 时启用
- `pdo_mysql`：使用 MySQL 时启用
- `gd` 或 `imagick`：使用缩略图功能时启用

### 通过 Composer 创建项目

使用 `composer create-project` 直接创建项目：

```bash
composer create-project initearth/microthink-framework mt
```

该命令会创建 `mt` 目录、安装依赖，并自动创建 `public/uploads` 缩略图目录。创建完成后进入目录并启动服务：

```bash
cd mt
php -S 127.0.0.1:8000 -t public public/router.php
```

### 在已有目录安装

如果代码已经就位，只需安装依赖：

```bash
composer install
```

如果只需要重新生成自动加载：

```bash
composer dump-autoload
```

## 扩展类库

保留 ThinkPHP8 的 `extend/` 扩展机制：`composer.json` 通过 `psr-0` 将空命名空间映射到 `extend/`，无需单独配置即可自动加载放在该目录下的第三方或自定义类库。

目录与类名的对应关系遵循 PSR-0（命名空间分隔符与下划线均映射到目录）：

```text
extend/Org/Util/String.php  →  Org\Util\String  或  Org_Util_String
```

新增文件后若未生效，执行 `composer dump-autoload`。

## 测试

开发依赖包含 PHPUnit，运行：

```bash
composer test
```

GitHub Actions 会在 push 和 pull request 时自动执行同一命令。

## 数据库

默认使用 SQLite：

```text
database/app.sqlite
```

切换到 MySQL 时，在 `config/database.php` 中修改配置：

```php
return [
    'driver' => 'mysql',
    'host' => '127.0.0.1',
    'port' => 3306,
    'database' => 'microthink',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
];
```

MySQL 数据库需要提前创建。

表结构文件：

| 驱动 | 文件 |
|---|---|
| SQLite | `database/schema.sql` |
| MySQL | `database/schema.mysql.sql` |

当前包含 11 张表，按极简原则抽取核心字段（反馈相关表参考 EmpireCMS dbdoc80 的 `phome_enewsfeedback` 与 `phome_enewsfeedbackclass`）：

| 表 | 说明 |
|---|---|
| `feedback_category` | 反馈分类表（`bid`、`bname`、`bzs`、`enter`、`mustenter`、`groupid`、`usernames`） |
| `feedback` | 信息反馈表（`bid`、`title`、`saytext`、`name`、`email`、`mycall`、`saytime`、`ip`、`haveread` 等） |
| `product_category` | 商品分类表（`name`、`description`、`sort`、`status` 等） |
| `product` | 商品表（`cid`、`name`、`subtitle`、`description`、`price`、`market_price`、`stock`、`sales`、`unit`、`image`、`status`、`sort` 等） |
| `website` | 站点配置表（单行记录 `id = 1`：`site_name`、`site_url`、`admin_email`、`site_keywords`、`site_intro`、搜索与上传限制等） |
| `setting` | 配置信息表（单行记录 `id = 1`：邮件发送 `mail_*`、短信发送 `sms_*`、反馈通知、时区、缓存与日志开关等） |
| `store_role` | 子站点角色表（`site_id`、`pid`、`title`、`sort`、`status`、`is_last`、`is_system` 等） |
| `store_role_rule` | 子站点角色与规则关系表（`rule_id`、`role_id`） |
| `store_role_user` | 子站点用户与角色关系表（`user_id`、`role_id`） |
| `store_rule` | 子站点权限规则表（`site_id`、`pid`、`title`、`name`、`type`、`condition`、`is_menu` 等） |
| `store_user` | 子站点账号表（`site_id`、`mobile`、`password`、`nickname`、`role_id`、`status` 等） |

关系：

```text
feedback.bid           → feedback_category.bid
product.cid            → product_category.id
store_role_rule.rule_id → store_rule.id
store_role_rule.role_id → store_role.id
store_role_user.user_id → store_user.id
store_role_user.role_id → store_role.id
store_user.role_id     → store_role.id
```

根据当前驱动导入对应的表结构脚本（含最小示例数据）：

```bash
# SQLite（默认路径见 config/database.php）
sqlite3 database/app.sqlite < database/schema.sql

# MySQL（需先创建数据库）
mysql -u root -p microthink < database/schema.mysql.sql
```

导入完成后应用即可正常访问。

## 运行

使用 PHP 内置服务器（以 `public/` 为 Web 根目录，并使用项目内置路由脚本）：

```bash
php -S 127.0.0.1:8000 -t public public/router.php
```

也可以先进入 `public/` 再启动：

```bash
cd public
php -S 127.0.0.1:8000 router.php
```

然后访问：

```text
http://127.0.0.1:8000/
```

## Nginx 配置

Nginx 不使用 `.htaccess`。部署时需要将网站根目录指向 `public/`，并让不存在的文件全部交给 `public/index.php` 处理；项目根目录的其它目录位于 Web 根之外，不会被直接访问。

示例配置：

```nginx
server {
    listen 80;
    server_name example.com;

    root /var/www/microthink-framework/public;
    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    location ~ /\.(?!well-known) {
        deny all;
    }

    location ~ \.php$ {
        try_files $fastcgi_script_name =404;
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

注意：

- 将 `root` 改为项目实际部署路径
- 将 `fastcgi_pass` 改为本机 PHP-FPM 地址，例如 `127.0.0.1:9000` 或实际 socket
- 修改后先执行 `nginx -t` 检查配置，再重载 Nginx

## 路由

路由定义在 `route/app.php`：

```php
return [
    'GET /' => [Index::class, 'index'],
    'GET /docs' => [DocsIndex::class, 'index'],
    'GET /docs.Route/index' => [DocsRoute::class, 'index'],
    'GET /docs.Config/index' => [DocsConfig::class, 'index'],
    'GET /docs.Database/index' => [DocsDatabase::class, 'index'],
    'GET /docs.Helper/index' => [DocsHelper::class, 'index'],
    'GET /docs.Template/index' => [DocsTemplate::class, 'index'],
    'POST /feedback' => [Feedback::class, 'submit'],
    'GET /users/{id}' => [Admin::class, 'read'],
    'GET /admin/login' => [Admin::class, 'login'],
    'POST /admin/login' => [Admin::class, 'doLogin'],
    'POST /admin/logout' => [Admin::class, 'logout'],
    'GET /admin' => [AdminIndex::class, 'index'],
    'GET /admin/init' => [AdminInit::class, 'index'],
    'GET /admin/me' => [AdminIndex::class, 'me'],
    'GET /admin/menu' => [AdminIndex::class, 'menu'],
    'GET /admin/menu/index' => [AdminMenu::class, 'index'],
    'GET /admin/Home/index' => [AdminHome::class, 'index'],
    'GET /admin/Workbench/index' => [AdminWorkbench::class, 'index'],
    'GET /admin/store.User/index' => [AdminStoreUser::class, 'index'],
    'GET /admin/store.User/create' => [AdminStoreUser::class, 'create'],
    'GET /admin/store.User/items' => [AdminStoreUser::class, 'items'],
    'POST /admin/store.User/save' => [AdminStoreUser::class, 'save'],
    'POST /admin/store.User/delete/{id}' => [AdminStoreUser::class, 'delete'],
    'GET /admin/store.Role/index' => [AdminStoreRole::class, 'index'],
    'GET /admin/store.Role/create' => [AdminStoreRole::class, 'create'],
    'GET /admin/store.Role/items' => [AdminStoreRole::class, 'items'],
    'POST /admin/store.Role/save' => [AdminStoreRole::class, 'save'],
    'POST /admin/store.Role/delete/{id}' => [AdminStoreRole::class, 'delete'],
    'GET /admin/feedback.Category/index' => [AdminCategories::class, 'index'],
    'GET /admin/feedback.Category/create' => [AdminCategories::class, 'create'],
    'GET /admin/feedback.Category/items' => [AdminCategories::class, 'items'],
    'POST /admin/feedback.Category/save' => [AdminCategories::class, 'save'],
    'POST /admin/feedback.Category/delete/{bid}' => [AdminCategories::class, 'delete'],
    'GET /admin/feedback.Feedback/index' => [AdminFeedbacks::class, 'index'],
    'GET /admin/feedback.Feedback/items' => [AdminFeedbacks::class, 'items'],
    'GET /admin/feedback.Feedback/detail/{id}' => [AdminFeedbacks::class, 'detail'],
    'POST /admin/feedback.Feedback/read/{id}' => [AdminFeedbacks::class, 'read'],
    'POST /admin/feedback.Feedback/delete/{id}' => [AdminFeedbacks::class, 'delete'],
    'GET /admin/product.Category/index' => [AdminProductCategories::class, 'index'],
    'GET /admin/product.Category/create' => [AdminProductCategories::class, 'create'],
    'GET /admin/product.Category/items' => [AdminProductCategories::class, 'items'],
    'POST /admin/product.Category/save' => [AdminProductCategories::class, 'save'],
    'POST /admin/product.Category/delete/{id}' => [AdminProductCategories::class, 'delete'],
    'GET /admin/product.Product/index' => [AdminProducts::class, 'index'],
    'GET /admin/product.Product/create' => [AdminProducts::class, 'create'],
    'GET /admin/product.Product/items' => [AdminProducts::class, 'items'],
    'POST /admin/product.Product/save' => [AdminProducts::class, 'save'],
    'POST /admin/product.Product/delete/{id}' => [AdminProducts::class, 'delete'],
];
```

后台模块采用点号分级地址 `admin/<分组>.<控制器>/<方法>`，`.` 后的控制器类名首字母大写（如 `admin/store.User/index`），与 `config/menu.php` 及 `app/controller/admin/<分组>/<控制器>.php`、`app/view/admin/<分组>/<控制器>/<方法>.html` 一一对应。

当前示例路由：

| 方法 | 路径 | 说明 |
|---|---|---|
| `GET` | `/` | 基于 ZUI 的反馈提交表单（支持浅色/深色/自动外观与配色预设切换；无其他菜单，文档与后台入口见 `/docs`） |
| `GET` | `/docs` | 开发文档 - 框架概览 |
| `GET` | `/docs.Route/index` | 开发文档 - 路由清单 |
| `GET` | `/docs.Config/index` | 开发文档 - 配置文件 |
| `GET` | `/docs.Database/index` | 开发文档 - 数据表 |
| `GET` | `/docs.Helper/index` | 开发文档 - 助手函数 |
| `GET` | `/docs.Template/index` | 开发文档 - 原生 PHP 模板与灵动标签示例 |
| `POST` | `/feedback` | 提交用户反馈 |
| `GET` | `/users/{id}` | 用户详情 |
| `GET` | `/thumb/{path*}` | 按需生成图片缩略图 |
| `GET` | `/admin/login` | 基于 MyTSA 的管理员登录界面（已登录时跳转 `/admin`） |
| `POST` | `/admin/login` | 登录认证（校验 `store_user` 表密码并写入 PHP Session） |
| `POST` | `/admin/logout` | 退出登录并清空 Session |
| `GET` | `/admin` | 基于 MyTSA 的 iframe 后台管理面板（需登录） |
| `GET` | `/admin/init` | 后台面板初始化配置（来自 `config('init')`，需登录） |
| `GET` | `/admin/me` | 当前登录状态校验（未登录返回 401） |
| `GET` | `/admin/menu` | 后台侧边栏菜单数据 |
| `GET` | `/admin/menu/index` | 后台菜单数据接口（来自 `config('menu')`） |
| `GET` | `/admin/Home/index` | 首页（数据概览） |
| `GET` | `/admin/Workbench/index` | 工作台 |
| `GET` | `/admin/store.User/index` | 用户列表界面 |
| `GET` | `/admin/store.User/create` | 新增或编辑账号界面 |
| `GET` | `/admin/store.User/items` | 账号列表接口（分页与搜索） |
| `POST` | `/admin/store.User/save` | 新增或保存账号 |
| `POST` | `/admin/store.User/delete/{id}` | 软删除账号 |
| `GET` | `/admin/store.Role/index` | 角色管理界面 |
| `GET` | `/admin/store.Role/create` | 新增或编辑角色界面 |
| `GET` | `/admin/store.Role/items` | 角色列表接口（分页与搜索） |
| `POST` | `/admin/store.Role/save` | 新增或保存角色（含权限规则） |
| `POST` | `/admin/store.Role/delete/{id}` | 删除角色 |
| `GET` | `/admin/feedback.Category/index` | 反馈分类列表界面 |
| `GET` | `/admin/feedback.Category/create` | 新增或编辑反馈分类界面 |
| `GET` | `/admin/feedback.Category/items` | 反馈分类列表接口 |
| `POST` | `/admin/feedback.Category/save` | 新增或保存反馈分类 |
| `POST` | `/admin/feedback.Category/delete/{bid}` | 删除反馈分类 |
| `GET` | `/admin/feedback.Feedback/index` | 反馈列表界面（支持 `haveread` 筛选） |
| `GET` | `/admin/feedback.Feedback/items` | 反馈列表接口 |
| `GET` | `/admin/feedback.Feedback/detail/{id}` | 反馈详情 |
| `POST` | `/admin/feedback.Feedback/read/{id}` | 切换反馈已读状态 |
| `POST` | `/admin/feedback.Feedback/delete/{id}` | 删除反馈 |
| `GET` | `/admin/product.Category/index` | 商品分类列表界面 |
| `GET` | `/admin/product.Category/create` | 新增或编辑商品分类界面 |
| `GET` | `/admin/product.Category/items` | 商品分类列表接口 |
| `POST` | `/admin/product.Category/save` | 新增或保存商品分类 |
| `POST` | `/admin/product.Category/delete/{id}` | 删除商品分类 |
| `GET` | `/admin/product.Product/index` | 商品列表界面 |
| `GET` | `/admin/product.Product/create` | 新增或编辑商品界面 |
| `GET` | `/admin/product.Product/items` | 商品列表接口 |
| `POST` | `/admin/product.Product/save` | 新增或保存商品 |
| `POST` | `/admin/product.Product/delete/{id}` | 删除商品 |

默认管理员账号为 `admin / admin`，密码以 `password_hash()` 哈希存储在 `store_user` 表；部署到生产环境后请及时修改。登录采用纯 Session 模式（不签发 token），登录状态通过 PHP Session 维持，后台页面与账号管理接口均需登录后访问。

## 缩略图

基于 `league/glide` 的按需缩略图系统。源图目录为 `public/uploads`，生成的缓存写入 `public/uploads/.cache`。

URL 格式：

```text
/thumb/{图片相对路径}?参数
```

示例：

```text
/thumb/photo.jpg?w=300&h=200&fit=crop
/thumb/uploads/2024/photo.jpg?w=300&fm=webp
/thumb/photo.jpg?p=small
```

常用参数：`w`（宽）、`h`（高）、`fit`（裁剪模式）、`q`（质量）、`fm`（格式）、`p`（预设）。预设与默认参数在 `config/thumb.php` 中定义。

Apache 下由 `public/.htaccess` 将不存在的请求（含 `/thumb/`）重写到 `public/index.php`，并禁止直接访问 `public/router.php` 与 `public/uploads/.cache`；项目根目录 `.htaccess` 与 `app/.htaccess` 拒绝直接访问内部目录。Nginx 部署时需确保 `/thumb/` 请求同样交给 `public/index.php` 处理（现有的 `try_files` 配置已覆盖）。

> 注意：缩略图生成依赖 GD 或 Imagick 扩展，请确保已在 `php.ini` 中启用。

## 控制器

控制器通过容器注入 `Request`、`View`；数据库使用 `$think = db()` 获取局部别名。

示例：

```php
final class Admin
{
    public function read(int $id): array
    {
        $think = db();

        $rows = (array) $think->query(
            'SELECT id, mobile, nickname, role_id, create_time, update_time FROM store_user WHERE id = ?',
            [$id]
        );

        return ['user' => $rows[0] ?? null];
    }
}
```

路由参数 `{id}` 会按方法参数名注入，并根据类型自动转换。

也可继承 `app\BaseController`，由容器自动注入 `Request` 与 `View`，并提供 `render()`、`json()`、`redirect()`、`input()`、`db()` 快捷方法；后台控制器继承其子类 `app\controller\Controller`，可使用 `adminUser()`、`isAdmin()`、`requireAdmin()` 完成会话鉴权：

```php
use app\BaseController;

final class Index extends BaseController
{
    public function index(): string
    {
        return $this->render('home/index', ['siteName' => 'microthink-framework']);
    }
}
```

## 数据库操作

`Db` 提供查询与基础事务方法：

```php
query(string $sql, array $bindings = []): array|int|string
beginTransaction(): bool
commit(): bool
rollBack(): bool
```

返回值按结果集判断：有结果集返回 `array`；`INSERT` 返回自增 ID；其余写操作返回影响行数。
| 其他 | `int`，影响行数 |

先获取数据库别名：

```php
$think = db();
```

查询：

```php
$feedbacks = $think->query(
    'SELECT * FROM feedback WHERE haveread = ? ORDER BY id DESC LIMIT ?',
    [0, 20]
);
```

新增：

```php
$id = $think->query(
    'INSERT INTO feedback (bid, title, saytext, name, saytime) VALUES (?, ?, ?, ?, ?)',
    [1, '反馈标题', '反馈内容', '访客', time()]
);
```

更新：

```php
$affected = $think->query(
    'UPDATE feedback SET haveread = ?, update_time = ? WHERE id = ?',
    [1, time(), 1]
);
```

所有参数都通过 PDO 绑定，不支持拼接用户输入。

各表包含 `create_time` 和 `update_time` 两个字段，存储 Unix 时间戳整数（`time()`），写入时由调用方显式赋值。

## 响应约定

控制器返回值会自动归一化：

| 返回值 | 响应 |
|---|---|
| `array` | JSON |
| `string` | HTML |
| `Response` | 原样发送 |
| `null` | 空响应 JSON |
| `int` / `bool` | JSON |

也可以直接返回响应对象：

```php
return Response::json(['ok' => true]);
```

## 配置

配置按文件拆分为 `config/*.php`，启动时由 `App` 自动加载，文件名即配置顶层键：

| 文件 | 顶层键 | 说明 |
|---|---|---|
| `config/app.php` | `app.debug` | 应用调试开关 |
| `config/cache.php` | `cache` | 文件缓存路径与默认过期时间 |
| `config/cookie.php` | `cookie` | Cookie 默认过期、路径、域与 HttpOnly 等选项 |
| `config/database.php` | `database` | SQLite / MySQL 连接参数 |
| `config/init.php` | `init` | MyTSA 后台面板初始化配置 |
| `config/menu.php` | `menu` | 后台侧边栏菜单配置 |
| `config/middleware.php` | `middleware` | 闭包中间件数组 |
| `config/session.php` | `session` | Session 自动启动与会话名 |
| `config/thumb.php` | `thumb` | 缩略图源目录、缓存目录、尺寸上限与预设 |
| `config/view.php` | `view` | 原生 PHP 模板目录与后缀（默认 `.html`） |

因此 `config('app.debug')`、`config('database.driver')`、`config('thumb.presets.small.w')` 等点语法保持不变。`config()` 参考 ThinkPHP8 实现：无参返回全部配置，按 `.` 逐级查询（未命中返回默认值），`config('?app.debug')` 判断是否存在，传数组可批量设置或按第二参数指定一级配置名合并设置：

```php
config();                                  // 全部配置
config('thumb.presets.small.w', 120);      // 逐级查询，未命中返回默认值 120
config('?app.debug');                      // 存在性判断
config(['debug' => true], 'app');          // 合并到 app 配置
```

新增配置文件只需在 `config/` 下放置返回数组的 `.php` 文件（文件名与顶层键对应）。

`config/app.php`：

```php
return [
    'debug' => false,
];
```

`config/cache.php`：

```php
return [
    'path' => __DIR__ . '/../runtime/cache',
    'expire' => 0,
];
```

`config/cookie.php`：

```php
return [
    'expire' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax',
];
```

`config/session.php`：

```php
return [
    'auto_start' => true,
    'name' => 'PHPSESSID',
];
```

`config/middleware.php`：

```php
return [
    // function ($request, $next) {
    //     // before
    //     $response = $next($request);
    //     // after
    //     return $response;
    // },
];
```

`config/database.php`：

```php
return [
    'driver' => 'sqlite',
    'database' => __DIR__ . '/../database/app.sqlite',

    // MySQL:
    // 'driver' => 'mysql',
    // 'host' => '127.0.0.1',
    // 'port' => 3306,
    // 'database' => 'microthink',
    // 'username' => 'root',
    // 'password' => '',
    // 'charset' => 'utf8mb4',
];
```

`config/view.php`：

```php
return [
    'path' => __DIR__ . '/../app/view',
    'suffix' => '.html',
];
```

模板后缀由 `view.suffix` 控制，默认 `.html`；模板内容仍是原生 PHP（可写 `<?= e($title) ?>` 与 `[t:loop]` 灵动标签），编译后的缓存文件以 `.php` 写入系统临时目录执行。调用 `render('home/index')` 或 `view('home/index')` 时无需带后缀。

`config/thumb.php`：

```php
return [
    'source' => __DIR__ . '/../public/uploads',
    'cache' => __DIR__ . '/../public/uploads/.cache',
    'max_image_size' => 2000,
    'max_output_size' => 2000,
    'defaults' => [
        'q' => 80,
    ],
    'presets' => [
        'small' => ['w' => 120, 'h' => 120, 'fit' => 'crop'],
        'medium' => ['w' => 320, 'h' => 320, 'fit' => 'crop'],
        'large' => ['w' => 800, 'h' => 800, 'fit' => 'contain'],
    ],
];
```

## 助手函数

`app/common.php` 由 Composer 自动加载，参考 [ThinkPHP8 助手函数](https://doc.thinkphp.cn/v8_0/helper.html) 与 `vendor/topthink/framework/src/helper.php` 提供全局助手函数，全部使用 `function_exists()` 保护，避免与其他扩展冲突：

| 函数 | 说明 |
|---|---|
| `app($name, $args, $newInstance)` | 无参获取当前 `App` 实例；传类名时通过容器创建实例 |
| `abort($code, $message, $header)` | 抛出 `HttpException`（由 `App` 渲染为对应状态码 JSON），传 `Response` 时直接发送 |
| `config($name, $default)` | 配置读写：`.` 逐级查询、`?key` 判存在、数组批量/分组设置 |
| `cache($name, $value, $options, $tag)` | 文件缓存（位于 `runtime/cache`）：读取、设置、删除、`?key` 判存在、标签清理 |
| `cookie($name, $value, $option)` | Cookie 读写、删除（`null`）、`?name` 判存在 |
| `env($name, $default)` | 读取环境变量，支持 `.` 转 `_`、`PHP_` 前缀与 `true/false/on/off` 转换 |
| `input($key, $default, $filter)` | 获取请求输入，支持 `?key` 判存在、`来源.key` 前缀与 `trim\|intval` 管道过滤器 |
| `session($name, $value)` | Session 读写、删除（`null`）、清空（`null` 名称）、`?name` 判存在 |
| `url($url, $vars, $suffix, $domain)` | 生成 URL，支持查询参数、后缀（默认读 `app.url_suffix`）与域名 |
| `validate($rules, $message, $batch, $failException)` | 创建验证器，支持规则数组与 `app\validate\` 验证器类 |
| `json($data, $code, $header, $options)` | 创建 JSON 响应 |
| `redirect($url, $code)` | 创建重定向响应 |
| `response($data, $code, $header, $type)` | 创建 HTML / JSON 响应 |
| `invoke($call, $args)` | 通过容器调用 callable 或实例化类（支持依赖注入） |
| `parse_name($name, $type, $ucfirst)` | 下划线与驼峰命名互转 |
| `dump(...$vars)` / `halt(...$vars)` | 浏览器友好的调试输出 / 输出并中断 |
| `extend_path($path)` | 扩展类库目录（`extend/`） |
| `app_path($path)` | 当前应用目录（`app/`） |
| `base_path($path)` | 应用基础目录（同 `app_path()`） |
| `config_path($path)` | 应用配置目录（`config/`） |
| `public_path($path)` | Web 根目录（`public/`） |
| `root_path($path)` | 应用根目录 |
| `runtime_path($path)` | 应用运行时目录（`runtime/`） |
| `request()` | 获取当前 `Request` |
| `db()` | 获取当前 `Db` 实例 |
| `view('index', $vars)` | 渲染原生 PHP 模板 |
| `e($value)` | HTML 转义 |
| `admin_user()` | 获取当前 Session 中的管理员用户 |
| `loop($sql, $bindings, $template)` | 灵动标签 `[t:loop]`：查询并循环渲染 |
| `loopr($rows, $template)` | 灵动标签 `[t:loopr]`：循环渲染数组记录 |

常用示例：

```php
config('thumb.presets.small.w', 120);
cache('site.stats', $stats, 3600, 'site');
cookie('theme', 'dark', ['expire' => 86400, 'httponly' => true]);
env('database.driver', 'sqlite');
input('post.title', '', 'trim|htmlspecialchars');
session('user_id', 1);
url('/docs', ['page' => 2], false, true);
validate(['title' => 'required|max:200'])->check(input());
abort(404, '页面不存在');
return json(['ok' => true]);
```

模板中还可以使用全局 `$think`，它是当前 `Db` 实例的别名：

```php
<?php foreach ($think->query('SELECT id, title FROM feedback ORDER BY id DESC') as $row): ?>
    <li><?= e($row['title']) ?></li>
<?php endforeach; ?>
```

在控制器类方法中仍推荐使用 `db()` 或构造函数注入 `Db`，因为 PHP 全局变量不会自动进入函数/方法作用域。

示例：

```php
$driver = config('database.driver', 'sqlite');

$feedbacks = db()->query('SELECT * FROM feedback ORDER BY id DESC');

return view('index', ['feedbacks' => $feedbacks]);
```

模板中输出变量，可使用帝国 CMS 风格的字段占位符：

```text
[!--siteName--]            输出视图变量并自动 HTML 转义
[!--!content--]            原样输出视图变量（仅用于可信 HTML）
{:url('/admin/init')}      调用 PHP 函数并输出返回值（ThinkPHP 风格，仅用于视图模板）
```

`{:...}` 只在 `.html` 视图模板中编译；`config/*.php` 是 PHP 配置文件，直接调用助手函数即可，例如 `config/init.php` 中的 `'data' => url('admin/menu/index', [], false)`。

也仍可直接使用原生 PHP：

```php
<?= e($feedback['title']) ?>
```

## 灵动标签

模板提供两种循环标签和一组条件标签：

- `[t:loop]...[/t:loop]`：直接写 SQL 并循环输出
- `[t:loopr={$var}]...[/t:loopr]`：循环控制器传入的数组变量，不执行 SQL
- `[t:if]` / `[t:elseif]` / `[t:else]` / `[/t:if]`：条件分支

### SQL 循环 `[t:loop]`

语法：

```text
[t:loop sql="SELECT ..." bind="1,10"]
模板内容
[/t:loop]
```

属性：

| 属性 | 说明 |
|---|---|
| `sql` | 要执行的 SQL，支持 `?` 占位符 |
| `bind` / `bindings` | 参数列表，逗号分隔，数字自动转为整数 |

模板占位符：

| 写法 | 说明 |
|---|---|
| `[!--field--]` | 输出字段并自动 HTML 转义 |
| `[!--!field--]` | 原样输出字段，仅用于可信 HTML |
| `[!--i--]` | 当前序号，从 1 开始 |
| `[!--index--]` | 当前下标，从 0 开始 |
| `[!--total--]` | 总记录数 |

字段占位符采用帝国 CMS 风格的 `[!--字段名--]` 语法：在循环标签内对应查询结果的列名，在普通模板中对应视图变量名（如 `[!--siteName--]`）。

示例：

```text
<ul>
[t:loop sql="SELECT id, title FROM feedback WHERE haveread = ? ORDER BY id DESC LIMIT ?" bind="0,10"]
<li>[!--i--]. [!--title--]</li>
[/t:loop]
</ul>
```

原样输出反馈内容：

```text
[t:loop sql="SELECT saytext AS content FROM feedback WHERE id = ?" bind="1"]
<div>[!--!content--]</div>
[/t:loop]
```

标签最终会编译为 `loop()` 调用，底层仍只调用 `Db::query()`，不引入 ORM。

### 数组循环 `[t:loopr]`

循环控制器传入的二维关联数组（如 `db()->query()` 的结果），语法：

```text
[t:loopr={$feedbacks}]
<li>[!--i--]. [!--title--]</li>
[/t:loopr]
```

`{$feedbacks}` 内的变量名可带空格；变量不存在或不是数组时输出空字符串。字段占位符与 `[t:loop]` 完全一致（`[!--field--]`、`[!--!field--]`、`[!--i--]`、`[!--index--]`、`[!--total--]`）。

控制器示例：

```php
return view('home/index', [
    'feedbacks' => db()->query('SELECT id, title FROM feedback ORDER BY id DESC LIMIT 10'),
]);
```

标签编译为 `loopr()` 调用（底层复用同一套占位符渲染逻辑，不执行 SQL）。

### 条件标签 `[t:if]`

用于替换模板中的原生 PHP `if` 分支，语法：

```text
[t:if condition="$categories === []"]
<option value="">暂无分类</option>
[t:elseif condition="$count > 0"]
[!--name--]
[t:else]
其他
[/t:if]
```

- `condition` 为 PHP 表达式，可使用视图变量（如 `$categories === []`）；禁止出现 `;`、`?`、`<?`、`?>`，避免注入 PHP 语句。
- `[t:elseif]` 可出现多次，`[t:else]` 可选且放在最后。
- 条件标签先于循环与字段占位符编译，因此 `[t:if]` 体内可正常写 `[t:loopr]`、`[t:loop]`、`[!--field--]`、`{:func()}`。
- 当前版本不支持 `[t:if]` 自身嵌套，也不支持在 `[t:loop]` / `[t:loopr]` 的循环体内部直接使用 `[t:if]`（循环体作为参数传给 `loop()` / `loopr()`）。

### 嵌套使用

`[t:loop]` 不支持标签自身嵌套，`bind` 也只接受逗号分隔的标量。需要动态绑定时，请直接使用原生 PHP 调用 `db()->query()`。

示例：按反馈分类列出反馈。

```text
<?php foreach (db()->query(
    'SELECT bid, bname FROM feedback_category ORDER BY bid ASC'
) as $category): ?>
    <h2><?= e($category['bname']) ?></h2>

    <ul>
    <?php foreach (db()->query(
        'SELECT id, title FROM feedback WHERE bid = ? ORDER BY id DESC',
        [(int) $category['bid']]
    ) as $feedback): ?>
        <li><?= e($feedback['title']) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endforeach; ?>
```

说明：

- 动态绑定请使用原生 PHP + `db()->query()`
- `[t:loop]` 的 `bind` 仅支持逗号分隔的标量，数字会自动转为整数
- 当前版本不支持 `[t:loop]` 标签自身嵌套

## 中间件

中间件定义在 `config/middleware.php`，是闭包数组，不做中间件类和命名别名：

```php
return [
    function ($request, $next) {
        // before

        $response = $next($request);

        // after

        return $response;
    },
];
```

执行顺序：

```text
middleware1 before
middleware2 before
controller
middleware2 after
middleware1 after
```

## 核心类

| 类 | 职责 |
|---|---|
| `App` | 启动、配置、容器、中间件、路由、异常处理 |
| `Container` | 创建对象、依赖注入、方法调用 |
| `Request` | 请求信息读取 |
| `Response` | 响应构造与发送 |
| `Router` | 显式路由匹配 |
| `View` | 原生 PHP 模板渲染 |
| `Db` | SQLite / MySQL 执行器，仅提供 `query()` |
| `HttpException` | 带状态码与响应头的 HTTP 异常，供 `abort()` 使用 |

## 设计取舍

保留：

- 单一入口
- 显式数组路由
- 控制器分层
- `Request` / `Response`
- 极简容器
- 原生 PHP 视图
- 闭包中间件
- SQLite / MySQL 双驱动

取消：

- `Model` 封装
- 查询构造器
- ORM 关联
- Facade
- 多应用
- 多连接 / 多库同时访问
- 模板引擎
- 日志、队列、事件
- 文件上传
- CLI、注解路由

## 一句话说明

`microthink-framework` 是一个保留 ThinkPHP8 分层和运行流程，但把数据层压缩到只剩 `Db::query()` 的极简 PHP 框架，默认 SQLite，并支持 MySQL。
