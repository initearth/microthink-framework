-- microthink-framework SQLite schema
-- database file: database/app.sqlite
-- 表结构参考 EmpireCMS dbdoc80，按极简原则抽取核心字段

PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS feedback_category (
    bid         INTEGER PRIMARY KEY AUTOINCREMENT, -- 反馈分类ID（phome_enewsfeedbackclass.bid）
    bname       TEXT    NOT NULL, -- 分类名称
    bzs         TEXT    NOT NULL DEFAULT '', -- 注释
    enter       TEXT    NOT NULL DEFAULT '', -- 提交项
    mustenter   TEXT    NOT NULL DEFAULT '', -- 必填项
    groupid     INTEGER NOT NULL DEFAULT 0, -- 提交限制会员组ID
    usernames   TEXT    NOT NULL DEFAULT '', -- 管理反馈的用户（逗号分隔）
    user_id     INTEGER NOT NULL DEFAULT 0, -- 用户ID
    site_id     INTEGER NOT NULL DEFAULT 0, -- 站点ID
    create_time INTEGER NOT NULL DEFAULT (strftime('%s', 'now')), -- 创建时间
    update_time INTEGER NOT NULL DEFAULT (strftime('%s', 'now')) -- 更新时间
);

CREATE TABLE IF NOT EXISTS feedback (
    id          INTEGER PRIMARY KEY AUTOINCREMENT, -- 反馈ID
    bid         INTEGER NOT NULL DEFAULT 1, -- 反馈分类ID
    title       TEXT    NOT NULL DEFAULT '', -- 标题
    saytext     TEXT    NOT NULL DEFAULT '', -- 内容
    name        TEXT    NOT NULL DEFAULT '', -- 姓名
    email       TEXT    NOT NULL DEFAULT '', -- 邮箱
    mycall      TEXT    NOT NULL DEFAULT '', -- 电话
    saytime     INTEGER NOT NULL DEFAULT (strftime('%s', 'now')), -- 发布时间（Unix 时间戳）
    ip          TEXT    NOT NULL DEFAULT '', -- 发布IP
    user_id     INTEGER NOT NULL DEFAULT 0, -- 用户ID
    username    TEXT    NOT NULL DEFAULT '', -- 用户名
    haveread    INTEGER NOT NULL DEFAULT 0 CHECK (haveread IN (0, 1)), -- 是否已读
    site_id     INTEGER NOT NULL DEFAULT 0, -- 站点ID
    create_time INTEGER NOT NULL DEFAULT (strftime('%s', 'now')), -- 创建时间
    update_time INTEGER NOT NULL DEFAULT (strftime('%s', 'now')), -- 更新时间
    FOREIGN KEY (bid) REFERENCES feedback_category (bid) ON DELETE RESTRICT
);

CREATE INDEX IF NOT EXISTS idx_feedback_bid
    ON feedback (bid);

CREATE INDEX IF NOT EXISTS idx_feedback_haveread_saytime
    ON feedback (haveread, saytime DESC);

CREATE TABLE IF NOT EXISTS website (
    id               INTEGER PRIMARY KEY CHECK (id = 1), -- 主键ID
    site_name        TEXT    NOT NULL DEFAULT 'microthink-framework', -- 站点名称
    site_url         TEXT    NOT NULL DEFAULT '', -- 站点地址
    admin_email      TEXT    NOT NULL DEFAULT '', -- 管理员邮箱
    site_keywords    TEXT    NOT NULL DEFAULT '', -- 站点关键词
    site_intro       TEXT    NOT NULL DEFAULT '', -- 站点简介
    search_min_len   INTEGER NOT NULL DEFAULT 1, -- 搜索最小长度
    search_max_len   INTEGER NOT NULL DEFAULT 20, -- 搜索最大长度
    search_num       INTEGER NOT NULL DEFAULT 10, -- 搜索结果数
    smalltext_len    INTEGER NOT NULL DEFAULT 255, -- 摘要截取长度
    upload_filetype  TEXT    NOT NULL DEFAULT '', -- 允许上传类型
    upload_filesize  INTEGER NOT NULL DEFAULT 2048, -- 上传大小限制
    register_ok      INTEGER NOT NULL DEFAULT 1 CHECK (register_ok IN (0, 1)), -- 允许注册
    addnews_ok       INTEGER NOT NULL DEFAULT 1 CHECK (addnews_ok IN (0, 1)), -- 允许投稿
    user_id    INTEGER NOT NULL DEFAULT 0, -- 用户ID
    site_id    INTEGER NOT NULL DEFAULT 0, -- 站点ID
    create_time      INTEGER    NOT NULL DEFAULT (strftime('%s', 'now')), -- 创建时间
    update_time      INTEGER    NOT NULL DEFAULT (strftime('%s', 'now')) -- 更新时间
);

CREATE TABLE IF NOT EXISTS setting (
    id                INTEGER PRIMARY KEY CHECK (id = 1), -- 主键ID
    mail_ok           INTEGER NOT NULL DEFAULT 0 CHECK (mail_ok IN (0, 1)), -- 启用邮件发送
    mail_type         TEXT    NOT NULL DEFAULT 'smtp', -- 邮件发送方式（smtp/sendmail）
    mail_host         TEXT    NOT NULL DEFAULT '', -- SMTP 服务器地址
    mail_port         INTEGER NOT NULL DEFAULT 465, -- SMTP 端口
    mail_secure       TEXT    NOT NULL DEFAULT 'ssl', -- SMTP 加密方式（ssl/tls/空）
    mail_auth         INTEGER NOT NULL DEFAULT 1 CHECK (mail_auth IN (0, 1)), -- SMTP 是否需要认证
    mail_user         TEXT    NOT NULL DEFAULT '', -- SMTP 账号
    mail_pass         TEXT    NOT NULL DEFAULT '', -- SMTP 密码或授权码
    mail_from         TEXT    NOT NULL DEFAULT '', -- 发件人邮箱
    mail_fromname     TEXT    NOT NULL DEFAULT '', -- 发件人名称
    mail_charset      TEXT    NOT NULL DEFAULT 'utf-8', -- 邮件字符集
    mail_test         TEXT    NOT NULL DEFAULT '', -- 测试收件邮箱
    feedback_email    TEXT    NOT NULL DEFAULT '', -- 反馈通知邮箱
    sms_ok            INTEGER NOT NULL DEFAULT 0 CHECK (sms_ok IN (0, 1)), -- 启用短信发送
    sms_provider      TEXT    NOT NULL DEFAULT '', -- 短信服务商（aliyun/tencent/huawei）
    sms_access_key    TEXT    NOT NULL DEFAULT '', -- 短信 AccessKey ID
    sms_secret_key    TEXT    NOT NULL DEFAULT '', -- 短信 AccessKey Secret
    sms_sign          TEXT    NOT NULL DEFAULT '', -- 短信签名
    sms_template      TEXT    NOT NULL DEFAULT '', -- 短信模板ID
    sms_endpoint      TEXT    NOT NULL DEFAULT '', -- 短信接口地址
    sms_region        TEXT    NOT NULL DEFAULT '', -- 短信地域
    feedback_mobile   TEXT    NOT NULL DEFAULT '', -- 反馈通知手机号
    timezone          TEXT    NOT NULL DEFAULT 'Asia/Shanghai', -- 时区
    cache_expire      INTEGER NOT NULL DEFAULT 0, -- 默认缓存有效期（秒）
    log_ok            INTEGER NOT NULL DEFAULT 0 CHECK (log_ok IN (0, 1)), -- 启用日志
    user_id           INTEGER NOT NULL DEFAULT 0, -- 用户ID
    site_id           INTEGER NOT NULL DEFAULT 0, -- 站点ID
    create_time       INTEGER NOT NULL DEFAULT (strftime('%s', 'now')), -- 创建时间
    update_time       INTEGER NOT NULL DEFAULT (strftime('%s', 'now')) -- 更新时间
);

CREATE TABLE IF NOT EXISTS product_category (
    id          INTEGER PRIMARY KEY AUTOINCREMENT, -- 商品分类ID
    name        TEXT    NOT NULL, -- 分类名称
    description TEXT    NOT NULL DEFAULT '', -- 分类描述
    sort        INTEGER NOT NULL DEFAULT 0, -- 排序（越小越靠前）
    status      INTEGER NOT NULL DEFAULT 1 CHECK (status IN (0, 1)), -- 是否启用
    user_id     INTEGER NOT NULL DEFAULT 0, -- 用户ID
    site_id     INTEGER NOT NULL DEFAULT 0, -- 站点ID
    create_time INTEGER NOT NULL DEFAULT (strftime('%s', 'now')), -- 创建时间
    update_time INTEGER NOT NULL DEFAULT (strftime('%s', 'now')) -- 更新时间
);

CREATE TABLE IF NOT EXISTS product (
    id           INTEGER PRIMARY KEY AUTOINCREMENT, -- 商品ID
    cid          INTEGER NOT NULL DEFAULT 1, -- 商品分类ID
    name         TEXT    NOT NULL, -- 商品名称
    subtitle     TEXT    NOT NULL DEFAULT '', -- 副标题
    description  TEXT    NOT NULL DEFAULT '', -- 商品描述
    price        REAL    NOT NULL DEFAULT 0, -- 售价
    market_price REAL    NOT NULL DEFAULT 0, -- 市场价
    stock        INTEGER NOT NULL DEFAULT 0, -- 库存
    sales        INTEGER NOT NULL DEFAULT 0, -- 销量
    unit         TEXT    NOT NULL DEFAULT '', -- 单位
    image        TEXT    NOT NULL DEFAULT '', -- 主图地址
    status       INTEGER NOT NULL DEFAULT 1 CHECK (status IN (0, 1)), -- 上架状态（1上架/0下架）
    sort         INTEGER NOT NULL DEFAULT 0, -- 排序（越小越靠前）
    user_id      INTEGER NOT NULL DEFAULT 0, -- 用户ID
    site_id      INTEGER NOT NULL DEFAULT 0, -- 站点ID
    create_time  INTEGER NOT NULL DEFAULT (strftime('%s', 'now')), -- 创建时间
    update_time  INTEGER NOT NULL DEFAULT (strftime('%s', 'now')) -- 更新时间
);

CREATE INDEX IF NOT EXISTS idx_product_cid
    ON product (cid);

CREATE INDEX IF NOT EXISTS idx_product_status_sort
    ON product (status, sort ASC, id DESC);

CREATE TABLE IF NOT EXISTS store_role (
    id          INTEGER PRIMARY KEY AUTOINCREMENT, -- 主键ID
    site_id     INTEGER NOT NULL DEFAULT 0, -- 站点ID，关联 website.id
    pid         INTEGER NOT NULL DEFAULT 0, -- 父角色ID
    title       TEXT    NOT NULL DEFAULT '', -- 角色标题
    sort        INTEGER NOT NULL DEFAULT 0, -- 排序值，越小越前
    status      INTEGER NOT NULL DEFAULT 1, -- 状态：1启用，0禁用
    intro       TEXT    NOT NULL DEFAULT '', -- 备注
    is_last     INTEGER NOT NULL DEFAULT 0, -- 是否末级角色
    is_system   INTEGER NOT NULL DEFAULT 0, -- 是否系统内置
    create_time INTEGER NOT NULL DEFAULT 0, -- 创建时间
    update_time INTEGER NOT NULL DEFAULT 0, -- 更新时间
    delete_time INTEGER NOT NULL DEFAULT 0 -- 软删除时间
);

CREATE INDEX IF NOT EXISTS idx_store_role_status
    ON store_role (status);

CREATE TABLE IF NOT EXISTS store_role_rule (
    rule_id     INTEGER NOT NULL, -- 规则ID（store_rule.id）
    role_id     INTEGER NOT NULL, -- 角色ID（store_role.id）
    create_time INTEGER NOT NULL DEFAULT 0, -- 创建时间
    update_time INTEGER NOT NULL DEFAULT 0, -- 更新时间
    PRIMARY KEY (rule_id, role_id)
);

CREATE INDEX IF NOT EXISTS idx_store_role_rule_role_id
    ON store_role_rule (role_id);

CREATE TABLE IF NOT EXISTS store_role_user (
    user_id     INTEGER NOT NULL, -- 用户ID（store_user.id）
    role_id     INTEGER NOT NULL, -- 角色ID（store_role.id）
    create_time INTEGER NOT NULL DEFAULT 0, -- 创建时间
    update_time INTEGER NOT NULL DEFAULT 0, -- 更新时间
    UNIQUE (user_id, role_id)
);

CREATE INDEX IF NOT EXISTS idx_store_role_user_role_id
    ON store_role_user (role_id);

CREATE TABLE IF NOT EXISTS store_rule (
    id          INTEGER PRIMARY KEY AUTOINCREMENT, -- 规则ID
    site_id     INTEGER NOT NULL DEFAULT 0, -- 站点ID，关联 website.id
    pid         INTEGER NOT NULL DEFAULT 0, -- 父规则ID
    title       TEXT    NOT NULL DEFAULT '', -- 规则名称
    name        TEXT    NOT NULL DEFAULT '' UNIQUE, -- 规则唯一标识
    type        INTEGER NOT NULL DEFAULT 1, -- 规则类型
    sort        INTEGER NOT NULL DEFAULT 0, -- 排序值，越小越前
    status      INTEGER NOT NULL DEFAULT 1, -- 状态：1正常，0禁用
    is_last     INTEGER NOT NULL DEFAULT 0, -- 是否末级规则
    is_menu     INTEGER NOT NULL DEFAULT 0, -- 是否菜单
    is_system   INTEGER NOT NULL DEFAULT 0, -- 是否系统内置
    "condition" TEXT    NOT NULL DEFAULT '', -- 条件表达式
    create_time INTEGER NOT NULL DEFAULT 0, -- 创建时间
    update_time INTEGER NOT NULL DEFAULT 0 -- 更新时间
);

CREATE TABLE IF NOT EXISTS store_user (
    id            INTEGER PRIMARY KEY AUTOINCREMENT, -- 主键ID
    site_id       INTEGER NOT NULL DEFAULT 0, -- 站点ID，关联 website.id
    mobile        TEXT    NOT NULL DEFAULT '' UNIQUE, -- 手机号，唯一登录标识
    password      TEXT    NOT NULL DEFAULT '', -- 密码哈希（password_hash）
    nickname      TEXT    NOT NULL DEFAULT '', -- 显示昵称
    register_time INTEGER NOT NULL DEFAULT 0, -- 注册时间
    avatar        TEXT    NOT NULL DEFAULT '', -- 头像URL
    role_id       INTEGER NOT NULL DEFAULT 0, -- 角色ID（store_role.id，0=未分配）
    status        INTEGER NOT NULL DEFAULT 1, -- 状态：1启用，0禁用
    intro         TEXT    NOT NULL DEFAULT '', -- 备注
    sort          INTEGER NOT NULL DEFAULT 0, -- 排序值，越小越前
    create_time   INTEGER NOT NULL DEFAULT 0, -- 创建时间
    update_time   INTEGER NOT NULL DEFAULT 0, -- 更新时间
    delete_time   INTEGER NOT NULL DEFAULT 0 -- 软删除时间
);

CREATE INDEX IF NOT EXISTS idx_store_user_role_id
    ON store_user (role_id);

CREATE INDEX IF NOT EXISTS idx_store_user_status
    ON store_user (status);

INSERT OR IGNORE INTO feedback_category (bid, bname, bzs, enter, mustenter, groupid, usernames)
VALUES (1, '默认反馈', '默认反馈分类', 'title,name,email,mycall,saytext', 'title,saytext', 0, ',admin,');

INSERT OR IGNORE INTO feedback (id, bid, title, saytext, name, email, mycall, ip, username, haveread)
VALUES (1, 1, '使用反馈', '框架很好用', '访客', 'guest@example.com', '', '127.0.0.1', '', 0);

INSERT OR IGNORE INTO website (id, site_name, site_url, admin_email, site_keywords, site_intro)
VALUES (1, 'microthink-framework', '', 'admin@example.com', 'mini,framework', 'A minimal PHP framework');

INSERT OR IGNORE INTO setting (id)
VALUES (1);

INSERT OR IGNORE INTO product_category (id, name, description, sort)
VALUES (1, '默认分类', '默认商品分类', 0);

INSERT OR IGNORE INTO product (id, cid, name, subtitle, description, price, market_price, stock, unit)
VALUES (1, 1, '示例商品', 'framework demo', '示例商品描述', 99.00, 129.00, 100, '件');
