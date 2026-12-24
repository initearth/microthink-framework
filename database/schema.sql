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
INSERT OR IGNORE INTO feedback_category (bid, bname, bzs, enter, mustenter, groupid, usernames)
VALUES (2, '产品咨询', '产品与套餐咨询', 'title,name,email,mycall,saytext', 'title,saytext', 0, ',admin,'),
       (3, '售后服务', '订单与售后问题', 'title,name,email,mycall,saytext', 'title,saytext', 0, ',admin,');

INSERT OR IGNORE INTO feedback (id, bid, title, saytext, name, email, mycall, ip, username, haveread)
VALUES (1, 1, '使用反馈', '框架很好用', '访客', 'guest@example.com', '', '127.0.0.1', '', 0);

INSERT OR IGNORE INTO website (id, site_name, site_url, admin_email, site_keywords, site_intro)
VALUES (1, '摩亭(MORETION)官方网站', '', 'service@moretion.com', '摩亭,MORETION,细胞新生,护肤', '摩亭（MoreTion）以全新细胞新生科技，挑战传统化学护肤理念，不懈发现并破译大自然的美丽奇迹，令每一位爱美的女性都能享受到科技创新所带来的自然之美。');

INSERT OR IGNORE INTO setting (id)
VALUES (1);

INSERT OR IGNORE INTO product_category (id, name, description, sort)
VALUES (1, '畅销明星', '经典热销产品套装', 1),
       (2, '热销新品', '全新上市护肤单品', 2);

INSERT OR IGNORE INTO product (id, cid, name, subtitle, description, price, market_price, stock, unit, sort)
VALUES (1, 1, '惊喜体验装含三盒6瓶霜', '三盒共6瓶', '适合想要初步体验产品效果的女性朋友', 1280.00, 1580.00, 100, '套', 1),
       (2, 1, '产后妈妈装含九盒18瓶霜', '九盒共18瓶', '适合产后需要恢复胸部的产后妈妈人群', 2990.00, 3680.00, 100, '套', 2),
       (3, 1, '防衰坚挺装含六盒12瓶霜', '六盒共12瓶', '乳房发育不良，平坦瘦小或乳房左右不对称的年轻女性。建议19-35年龄段女性适用', 2280.00, 2880.00, 100, '套', 3),
       (4, 1, '丰满重生装十二盒24瓶霜', '十二盒共24瓶', '乳房先天发育不良胸部小，并且生育哺乳后又出现乳房下垂、干瘪、松弛、缩水的女性。', 3680.00, 4380.00, 100, '套', 4),
       (5, 2, '摩亭赋盈紧塑美乳精华露3瓶', '专利成分 · 清爽易吸收', '专利成分精华质地，清爽不黏腻好吸收，赋盈紧塑让你抬头“挺”胸，恢复自信', 1197.00, 1497.00, 100, '组', 1);

-- 文章栏目主表
CREATE TABLE IF NOT EXISTS article_category (
    id           INTEGER PRIMARY KEY AUTOINCREMENT, -- 栏目ID
    pid          INTEGER NOT NULL DEFAULT 0, -- 父栏目ID
    icon         TEXT    NOT NULL DEFAULT '',
    title        TEXT    NOT NULL DEFAULT '', -- 栏目名称
    name         TEXT    NOT NULL DEFAULT '',
    ftitle       TEXT    NOT NULL DEFAULT '', -- 栏目别名
    titlepic     TEXT    NOT NULL DEFAULT '', -- 栏目缩略图
    sonclass     TEXT    DEFAULT NULL, -- 终极栏目ID集合，如 |1|2|
    featherclass TEXT    DEFAULT NULL, -- 父级栏目ID链，如 |1|2|
    islast       INTEGER NOT NULL DEFAULT 1, -- 是否终极栏目：1是，0否
    sort         INTEGER NOT NULL DEFAULT 0, -- 排序，越小越前
    status       INTEGER NOT NULL DEFAULT 1, -- 状态：1启用，0禁用
    classpath    TEXT    NOT NULL DEFAULT '', -- 栏目存放目录
    titleurl     TEXT    NOT NULL DEFAULT '', -- 栏目绑定域名或链接
    open_type    TEXT    NOT NULL DEFAULT '',
    showclass    INTEGER NOT NULL DEFAULT 0, -- 是否显示到导航：0显示，1不显示
    listtempid   INTEGER NOT NULL DEFAULT 0, -- 列表模板ID
    newstempid   INTEGER NOT NULL DEFAULT 0, -- 内容模板ID
    classtempid  INTEGER NOT NULL DEFAULT 0, -- 封面模板ID
    lencord      INTEGER NOT NULL DEFAULT 20, -- 每页显示条数
    maxnum       INTEGER NOT NULL DEFAULT 0, -- 显示总记录数
    checked      INTEGER NOT NULL DEFAULT 1, -- 信息默认审核：1直接审核，0未审核
    addreinfo    INTEGER NOT NULL DEFAULT 1, -- 发布信息生成内容页：1生成，0不生成
    nreclass     INTEGER NOT NULL DEFAULT 0, -- 生成栏目页：0生成，1不生成
    nreinfo      INTEGER NOT NULL DEFAULT 0, -- 生成内容页：0生成，1不生成
    intro        TEXT    NOT NULL DEFAULT '', -- 栏目简介
    keywords     TEXT    NOT NULL DEFAULT '', -- 页面关键字
    description  TEXT    NOT NULL DEFAULT '',
    allinfos     INTEGER NOT NULL DEFAULT 0, -- 栏目信息总数
    infos        INTEGER NOT NULL DEFAULT 0, -- 审核通过信息数
    onclick      INTEGER NOT NULL DEFAULT 0, -- 点击数
    site_id      INTEGER NOT NULL DEFAULT 0, -- 站点ID，关联 website.id
    havehtml     INTEGER NOT NULL DEFAULT 0, -- 是否生成过HTML标记：1为已生成，0为未生成
    create_time  INTEGER NOT NULL DEFAULT 0,
    update_time  INTEGER NOT NULL DEFAULT 0
);

CREATE INDEX IF NOT EXISTS idx_article_category_pid ON article_category (pid);
CREATE INDEX IF NOT EXISTS idx_article_category_islast ON article_category (islast);
CREATE INDEX IF NOT EXISTS idx_article_category_status_sort ON article_category (status, sort);
CREATE INDEX IF NOT EXISTS idx_article_category_showclass ON article_category (showclass);
CREATE INDEX IF NOT EXISTS idx_article_category_site_pid ON article_category (site_id, pid);
CREATE INDEX IF NOT EXISTS idx_article_category_site_sort ON article_category (site_id, sort);

-- 文章信息主表
CREATE TABLE IF NOT EXISTS article (
    id          INTEGER PRIMARY KEY, -- 信息ID，与索引表一致
    site_id     INTEGER NOT NULL DEFAULT 0, -- 站点ID，关联 website.id
    cid         INTEGER NOT NULL DEFAULT 0, -- 栏目ID，关联 article_category.id
    ttid        INTEGER NOT NULL DEFAULT 0, -- 标题分类ID
    crawler_id  INTEGER NOT NULL DEFAULT 0, -- 采集记录ID，0=非采集文章
    title       TEXT    NOT NULL DEFAULT '', -- 标题
    ftitle      TEXT    NOT NULL DEFAULT '', -- 副标题
    smalltext   TEXT    NOT NULL DEFAULT '', -- 简介
    keyboard    TEXT    NOT NULL DEFAULT '', -- 关键词
    titlefont   TEXT    NOT NULL DEFAULT '', -- 标题样式
    titlepic    TEXT    NOT NULL DEFAULT '', -- 标题图片
    titleurl    TEXT    NOT NULL DEFAULT '', -- 外部链接地址
    user_id     INTEGER NOT NULL DEFAULT 0, -- 发布者用户ID
    username    TEXT    NOT NULL DEFAULT '', -- 发布者用户名快照
    checked_by  INTEGER NOT NULL DEFAULT 0, -- 审核人用户ID
    onclick     INTEGER NOT NULL DEFAULT 0, -- 点击数
    plnum       INTEGER NOT NULL DEFAULT 0, -- 评论数
    totaldown   INTEGER NOT NULL DEFAULT 0, -- 下载数
    firsttitle  INTEGER NOT NULL DEFAULT 0, -- 头条级别
    isgood      INTEGER NOT NULL DEFAULT 0, -- 推荐级别
    ispic       INTEGER NOT NULL DEFAULT 0, -- 是否标题图片信息
    istop       INTEGER NOT NULL DEFAULT 0, -- 置顶级别
    isqf        INTEGER NOT NULL DEFAULT 0, -- 是否签发
    havehtml    INTEGER NOT NULL DEFAULT 0, -- 是否生成过HTML标记
    ismember    INTEGER NOT NULL DEFAULT 0, -- 来源：1前台发布，0后台发布
    isurl       INTEGER NOT NULL DEFAULT 0, -- 是否外部链接
    efz         INTEGER NOT NULL DEFAULT 0, -- 是否父子信息
    newstempid  INTEGER NOT NULL DEFAULT 0, -- 内容模板ID
    create_time INTEGER NOT NULL DEFAULT 0,
    update_time INTEGER NOT NULL DEFAULT 0,
    newstext    TEXT    DEFAULT NULL, -- 正文内容
    writer      TEXT    NOT NULL DEFAULT '', -- 作者
    befrom      TEXT    NOT NULL DEFAULT '', -- 信息来源
    infotags    TEXT    NOT NULL DEFAULT '', -- TAG标签
    keyid       TEXT    DEFAULT NULL, -- 相关链接信息ID集合
    dokey       INTEGER NOT NULL DEFAULT 0, -- 是否替换内容关键字
    closepl     INTEGER NOT NULL DEFAULT 0, -- 是否关闭评论
    efzstb      TEXT    NOT NULL DEFAULT '' -- 子信息分表
);

CREATE INDEX IF NOT EXISTS idx_article_cid ON article (cid);
CREATE INDEX IF NOT EXISTS idx_article_title ON article (title);
CREATE INDEX IF NOT EXISTS idx_article_user_id ON article (user_id);
CREATE INDEX IF NOT EXISTS idx_article_flags ON article (istop, isgood, firsttitle);
CREATE INDEX IF NOT EXISTS idx_article_site_cid ON article (site_id, cid);
CREATE INDEX IF NOT EXISTS idx_article_site_user ON article (site_id, user_id);

-- 文章栏目与文章数据
INSERT INTO `article_category` VALUES (8, 0, '', '新闻中心', '', 'new', '', '|9|10|', '|', 0, 0, 0, '', '', '', 0, 0, 0, 0, 20, 0, 1, 1, 0, 0, '', '', '', 0, 0, 0, 7, 0, 1797267206, 1797434414);
INSERT INTO `article_category` VALUES (9, 8, '', '公司新闻', '', '1', '', '|9|', '|8|', 1, 0, 1, '', '', '', 0, 0, 0, 0, 20, 0, 1, 1, 0, 0, '', '', '', 3, 0, 0, 7, 0, 1797267278, 1797434414);
INSERT INTO `article_category` VALUES (10, 8, '', '行业新闻', '', '2', '', '|10|', '|8|', 1, 0, 1, '', '', '', 0, 0, 0, 0, 20, 0, 1, 1, 0, 0, '', '', '', 3, 3, 0, 7, 0, 1797267297, 1797434414);
INSERT INTO `article_category` VALUES (11, 0, '', '产品中心', '', 'product', '', '|12|13|', '|', 0, 0, 1, '', '', '', 0, 0, 0, 0, 20, 0, 1, 1, 0, 0, '', '', '', 0, 0, 0, 7, 0, 1797267452, 1797434414);
INSERT INTO `article_category` VALUES (12, 11, '', '推荐设备', '', '1', '', '|12|', '|11|', 1, 0, 1, '', '', '', 0, 0, 0, 0, 20, 0, 1, 1, 0, 0, '', '', '', 2, 0, 0, 7, 0, 1797267497, 1797434414);
INSERT INTO `article_category` VALUES (13, 11, '', '其他设备', '', '2', '', '|13|', '|11|', 1, 0, 1, '', '', '', 0, 0, 0, 0, 20, 0, 1, 1, 0, 0, '', '', '', 2, 2, 0, 7, 0, 1797267513, 1797434414);
INSERT INTO `article` VALUES ('1', '7', '9', '0', '0', '公司新闻文章一', '', '这是第一篇文章内容。', '', '', '', '', '1', 'admin', '0', '17', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1797314761', '1797314761', '这是第一篇文章内容。', 'admin', '本站', '公司新闻', '', '0', '0', '');
INSERT INTO `article` VALUES ('2', '7', '10', '0', '0', '行业新闻文章二', '', '这是第二篇文章内容。', '', '', '', '', '1', 'admin', '1', '24', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1797314761', '1797314761', '这是第二篇文章内容。', 'admin', '本站', '行业新闻', '', '0', '0', '');
INSERT INTO `article` VALUES ('3', '7', '12', '0', '0', '推荐设备文章三', '', '这是第三篇文章内容。', '', '', '', '', '1', 'admin', '0', '31', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1797314761', '1797314761', '这是第三篇文章内容。', 'admin', '本站', '推荐设备', '', '0', '0', '');
INSERT INTO `article` VALUES ('4', '7', '13', '0', '0', '其他设备文章四', '', '这是第四篇文章内容。', '', '', '', '', '1', 'admin', '1', '38', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1797314761', '1797314761', '这是第四篇文章内容。', 'admin', '本站', '其他设备', '', '0', '0', '');
INSERT INTO `article` VALUES ('5', '7', '9', '0', '0', '公司新闻文章五', '', '这是第五篇文章内容。', '', '', '', '', '1', 'admin', '0', '45', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1797314761', '1797314761', '这是第五篇文章内容。', 'admin', '本站', '公司新闻', '', '0', '0', '');
INSERT INTO `article` VALUES ('6', '7', '10', '0', '0', '行业新闻文章六', '', '这是第六篇文章内容。', '', '', '', '', '1', 'admin', '1', '52', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1797314761', '1797314761', '这是第六篇文章内容。', 'admin', '本站', '行业新闻', '', '0', '0', '');
INSERT INTO `article` VALUES ('7', '7', '12', '0', '0', '推荐设备文章七', '', '这是第七篇文章内容。', '', '', '', '', '1', 'admin', '0', '59', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1797314761', '1797314761', '这是第七篇文章内容。', 'admin', '本站', '推荐设备', '', '0', '0', '');
INSERT INTO `article` VALUES ('8', '7', '13', '0', '0', '其他设备文章八', '', '这是第八篇文章内容。', '', '', '', '', '1', 'admin', '1', '66', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1797314761', '1797314761', '这是第八篇文章内容。', 'admin', '本站', '其他设备', '', '0', '0', '');
INSERT INTO `article` VALUES ('9', '7', '9', '0', '0', '公司新闻文章九', '', '这是第九篇文章内容。', '', '', '', '', '1', 'admin', '0', '73', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1797314761', '1797314761', '这是第九篇文章内容。', 'admin', '本站', '公司新闻', '', '0', '0', '');
INSERT INTO `article` VALUES ('10', '7', '10', '0', '0', '行业新闻文章十', '', '这是第十篇文章内容。', '', '', '', '', '1', 'admin', '1', '80', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '1797314761', '1797314761', '这是第十篇文章内容。', 'admin', '本站', '行业新闻', '', '0', '0', '');
