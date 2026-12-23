-- microthink-framework MySQL schema
-- database: microthink
-- 表结构参考 EmpireCMS dbdoc80，按极简原则抽取核心字段

CREATE TABLE IF NOT EXISTS `feedback_category` (
    `bid` INT UNSIGNED NOT NULL AUTO_INCREMENT, -- 反馈分类ID（phome_enewsfeedbackclass.bid）
    `bname` VARCHAR(100) NOT NULL, -- 分类名称
    `bzs` VARCHAR(255) NOT NULL DEFAULT '', -- 注释
    `enter` TEXT, -- 提交项
    `mustenter` TEXT, -- 必填项
    `groupid` INT UNSIGNED NOT NULL DEFAULT 0, -- 提交限制会员组ID
    `usernames` TEXT, -- 管理反馈的用户（逗号分隔）
    `user_id` INT UNSIGNED NOT NULL DEFAULT 0, -- 用户ID
    `site_id` INT UNSIGNED NOT NULL DEFAULT 0, -- 站点ID
    `create_time` INT UNSIGNED NOT NULL DEFAULT 0, -- 创建时间
    `update_time` INT UNSIGNED NOT NULL DEFAULT 0, -- 更新时间
    PRIMARY KEY (`bid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `feedback` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, -- 反馈ID
    `bid` INT UNSIGNED NOT NULL DEFAULT 1, -- 反馈分类ID
    `title` VARCHAR(255) NOT NULL DEFAULT '', -- 标题
    `saytext` TEXT, -- 内容
    `name` VARCHAR(60) NOT NULL DEFAULT '', -- 姓名
    `email` VARCHAR(120) NOT NULL DEFAULT '', -- 邮箱
    `mycall` VARCHAR(60) NOT NULL DEFAULT '', -- 电话
    `saytime` INT UNSIGNED NOT NULL DEFAULT 0, -- 发布时间（Unix 时间戳）
    `ip` VARCHAR(50) NOT NULL DEFAULT '', -- 发布IP
    `user_id` INT UNSIGNED NOT NULL DEFAULT 0, -- 用户ID
    `username` VARCHAR(50) NOT NULL DEFAULT '', -- 用户名
    `haveread` TINYINT NOT NULL DEFAULT 0 CHECK (`haveread` IN (0, 1)), -- 是否已读
    `site_id` INT UNSIGNED NOT NULL DEFAULT 0, -- 站点ID
    `create_time` INT UNSIGNED NOT NULL DEFAULT 0, -- 创建时间
    `update_time` INT UNSIGNED NOT NULL DEFAULT 0, -- 更新时间
    PRIMARY KEY (`id`),
    KEY `idx_feedback_bid` (`bid`),
    KEY `idx_feedback_haveread_saytime` (`haveread`, `saytime`),
    CONSTRAINT `fk_feedback_category` FOREIGN KEY (`bid`) REFERENCES `feedback_category` (`bid`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `website` (
    `id` TINYINT UNSIGNED NOT NULL CHECK (`id` = 1), -- 主键ID
    `site_name` VARCHAR(100) NOT NULL DEFAULT 'microthink-framework', -- 站点名称
    `site_url` VARCHAR(255) NOT NULL DEFAULT '', -- 站点地址
    `admin_email` VARCHAR(255) NOT NULL DEFAULT '', -- 管理员邮箱
    `site_keywords` VARCHAR(255) NOT NULL DEFAULT '', -- 站点关键词
    `site_intro` VARCHAR(500) NOT NULL DEFAULT '', -- 站点简介
    `search_min_len` INT NOT NULL DEFAULT 1, -- 搜索最小长度
    `search_max_len` INT NOT NULL DEFAULT 20, -- 搜索最大长度
    `search_num` INT NOT NULL DEFAULT 10, -- 搜索结果数
    `smalltext_len` INT NOT NULL DEFAULT 255, -- 摘要截取长度
    `upload_filetype` VARCHAR(255) NOT NULL DEFAULT '', -- 允许上传类型
    `upload_filesize` INT UNSIGNED NOT NULL DEFAULT 2048, -- 上传大小限制
    `register_ok` TINYINT NOT NULL DEFAULT 1 CHECK (`register_ok` IN (0, 1)), -- 允许注册
    `addnews_ok` TINYINT NOT NULL DEFAULT 1 CHECK (`addnews_ok` IN (0, 1)), -- 允许投稿
    `user_id` INT UNSIGNED NOT NULL DEFAULT 0, -- 用户ID
    `site_id` INT UNSIGNED NOT NULL DEFAULT 0, -- 站点ID
    `create_time` INT UNSIGNED NOT NULL DEFAULT 0, -- 创建时间
    `update_time` INT UNSIGNED NOT NULL DEFAULT 0, -- 更新时间
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `setting` (
    `id` TINYINT UNSIGNED NOT NULL CHECK (`id` = 1), -- 主键ID
    `mail_ok` TINYINT NOT NULL DEFAULT 0 CHECK (`mail_ok` IN (0, 1)), -- 启用邮件发送
    `mail_type` VARCHAR(20) NOT NULL DEFAULT 'smtp', -- 邮件发送方式（smtp/sendmail）
    `mail_host` VARCHAR(255) NOT NULL DEFAULT '', -- SMTP 服务器地址
    `mail_port` SMALLINT UNSIGNED NOT NULL DEFAULT 465, -- SMTP 端口
    `mail_secure` VARCHAR(10) NOT NULL DEFAULT 'ssl', -- SMTP 加密方式（ssl/tls/空）
    `mail_auth` TINYINT NOT NULL DEFAULT 1 CHECK (`mail_auth` IN (0, 1)), -- SMTP 是否需要认证
    `mail_user` VARCHAR(255) NOT NULL DEFAULT '', -- SMTP 账号
    `mail_pass` VARCHAR(255) NOT NULL DEFAULT '', -- SMTP 密码或授权码
    `mail_from` VARCHAR(255) NOT NULL DEFAULT '', -- 发件人邮箱
    `mail_fromname` VARCHAR(100) NOT NULL DEFAULT '', -- 发件人名称
    `mail_charset` VARCHAR(20) NOT NULL DEFAULT 'utf-8', -- 邮件字符集
    `mail_test` VARCHAR(255) NOT NULL DEFAULT '', -- 测试收件邮箱
    `feedback_email` VARCHAR(255) NOT NULL DEFAULT '', -- 反馈通知邮箱
    `sms_ok` TINYINT NOT NULL DEFAULT 0 CHECK (`sms_ok` IN (0, 1)), -- 启用短信发送
    `sms_provider` VARCHAR(50) NOT NULL DEFAULT '', -- 短信服务商（aliyun/tencent/huawei）
    `sms_access_key` VARCHAR(255) NOT NULL DEFAULT '', -- 短信 AccessKey ID
    `sms_secret_key` VARCHAR(255) NOT NULL DEFAULT '', -- 短信 AccessKey Secret
    `sms_sign` VARCHAR(100) NOT NULL DEFAULT '', -- 短信签名
    `sms_template` VARCHAR(100) NOT NULL DEFAULT '', -- 短信模板ID
    `sms_endpoint` VARCHAR(255) NOT NULL DEFAULT '', -- 短信接口地址
    `sms_region` VARCHAR(50) NOT NULL DEFAULT '', -- 短信地域
    `feedback_mobile` VARCHAR(50) NOT NULL DEFAULT '', -- 反馈通知手机号
    `timezone` VARCHAR(50) NOT NULL DEFAULT 'Asia/Shanghai', -- 时区
    `cache_expire` INT UNSIGNED NOT NULL DEFAULT 0, -- 默认缓存有效期（秒）
    `log_ok` TINYINT NOT NULL DEFAULT 0 CHECK (`log_ok` IN (0, 1)), -- 启用日志
    `user_id` INT UNSIGNED NOT NULL DEFAULT 0, -- 用户ID
    `site_id` INT UNSIGNED NOT NULL DEFAULT 0, -- 站点ID
    `create_time` INT UNSIGNED NOT NULL DEFAULT 0, -- 创建时间
    `update_time` INT UNSIGNED NOT NULL DEFAULT 0, -- 更新时间
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `product_category` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, -- 商品分类ID
    `name` VARCHAR(100) NOT NULL, -- 分类名称
    `description` VARCHAR(500) NOT NULL DEFAULT '', -- 分类描述
    `sort` INT NOT NULL DEFAULT 0, -- 排序（越小越靠前）
    `status` TINYINT NOT NULL DEFAULT 1 CHECK (`status` IN (0, 1)), -- 是否启用
    `user_id` INT UNSIGNED NOT NULL DEFAULT 0, -- 用户ID
    `site_id` INT UNSIGNED NOT NULL DEFAULT 0, -- 站点ID
    `create_time` INT UNSIGNED NOT NULL DEFAULT 0, -- 创建时间
    `update_time` INT UNSIGNED NOT NULL DEFAULT 0, -- 更新时间
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `product` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, -- 商品ID
    `cid` INT UNSIGNED NOT NULL DEFAULT 1, -- 商品分类ID
    `name` VARCHAR(200) NOT NULL, -- 商品名称
    `subtitle` VARCHAR(255) NOT NULL DEFAULT '', -- 副标题
    `description` TEXT, -- 商品描述
    `price` DECIMAL(10, 2) NOT NULL DEFAULT 0.00, -- 售价
    `market_price` DECIMAL(10, 2) NOT NULL DEFAULT 0.00, -- 市场价
    `stock` INT UNSIGNED NOT NULL DEFAULT 0, -- 库存
    `sales` INT UNSIGNED NOT NULL DEFAULT 0, -- 销量
    `unit` VARCHAR(20) NOT NULL DEFAULT '', -- 单位
    `image` VARCHAR(255) NOT NULL DEFAULT '', -- 主图地址
    `status` TINYINT NOT NULL DEFAULT 1 CHECK (`status` IN (0, 1)), -- 上架状态（1上架/0下架）
    `sort` INT NOT NULL DEFAULT 0, -- 排序（越小越靠前）
    `user_id` INT UNSIGNED NOT NULL DEFAULT 0, -- 用户ID
    `site_id` INT UNSIGNED NOT NULL DEFAULT 0, -- 站点ID
    `create_time` INT UNSIGNED NOT NULL DEFAULT 0, -- 创建时间
    `update_time` INT UNSIGNED NOT NULL DEFAULT 0, -- 更新时间
    PRIMARY KEY (`id`),
    KEY `idx_product_cid` (`cid`),
    KEY `idx_product_status_sort` (`status`, `sort`, `id`),
    CONSTRAINT `fk_product_category` FOREIGN KEY (`cid`) REFERENCES `product_category` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `store_role` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID',
    `site_id` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '站点ID，关联 website.id',
    `pid` INT NOT NULL DEFAULT 0 COMMENT '父角色ID',
    `title` VARCHAR(32) NOT NULL DEFAULT '' COMMENT '角色标题',
    `sort` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '排序值，越小越前',
    `status` TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT '状态：1启用，0禁用',
    `intro` VARCHAR(255) NOT NULL DEFAULT '' COMMENT '备注',
    `is_last` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '是否末级角色',
    `is_system` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '是否系统内置',
    `create_time` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '创建时间',
    `update_time` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '更新时间',
    `delete_time` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '软删除时间',
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='子站点角色表';

CREATE TABLE IF NOT EXISTS `store_role_rule` (
    `rule_id` INT UNSIGNED NOT NULL COMMENT '规则ID',
    `role_id` BIGINT UNSIGNED NOT NULL COMMENT '角色ID(store_role.id)',
    `create_time` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '创建时间',
    `update_time` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '更新时间',
    PRIMARY KEY (`rule_id`, `role_id`),
    KEY `idx_role_id` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='子站点角色与规则关系表';

CREATE TABLE IF NOT EXISTS `store_role_user` (
    `user_id` BIGINT UNSIGNED NOT NULL COMMENT '用户ID(store_user.id)',
    `role_id` BIGINT UNSIGNED NOT NULL COMMENT '角色ID(store_role.id)',
    `create_time` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '创建时间',
    `update_time` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '更新时间',
    UNIQUE KEY `uk_user_role` (`user_id`, `role_id`),
    KEY `idx_role_id` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='子站点用户与角色关系表';

CREATE TABLE IF NOT EXISTS `store_rule` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '规则ID',
    `site_id` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '站点ID，关联 website.id',
    `pid` INT NOT NULL DEFAULT 0 COMMENT '父规则ID',
    `title` VARCHAR(80) NOT NULL DEFAULT '' COMMENT '规则名称',
    `name` VARCHAR(80) NOT NULL DEFAULT '' COMMENT '规则唯一标识',
    `type` TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT '规则类型',
    `sort` INT NOT NULL DEFAULT 0 COMMENT '排序值，越小越前',
    `status` TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT '状态：1正常，0禁用',
    `is_last` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '是否末级规则',
    `is_menu` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '是否菜单',
    `is_system` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '是否系统内置',
    `condition` VARCHAR(255) NOT NULL DEFAULT '' COMMENT '条件表达式',
    `create_time` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '创建时间',
    `update_time` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '更新时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='子站点权限规则表';

CREATE TABLE IF NOT EXISTS `store_user` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID',
    `site_id` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '站点ID，关联 website.id',
    `mobile` VARCHAR(20) NOT NULL DEFAULT '' COMMENT '手机号，唯一登录标识',
    `password` VARCHAR(255) NOT NULL COMMENT '密码哈希(password_hash)',
    `nickname` VARCHAR(32) NOT NULL DEFAULT '' COMMENT '显示昵称',
    `register_time` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '注册时间',
    `avatar` VARCHAR(255) NOT NULL DEFAULT '' COMMENT '头像URL',
    `role_id` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '角色ID(store_role.id，0=未分配)',
    `status` TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT '状态：1启用，0禁用',
    `intro` VARCHAR(255) NOT NULL DEFAULT '' COMMENT '备注',
    `sort` INT NOT NULL DEFAULT 0 COMMENT '排序值，越小越前',
    `create_time` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '创建时间',
    `update_time` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '更新时间',
    `delete_time` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '软删除时间',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_mobile` (`mobile`),
    KEY `idx_role_id` (`role_id`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='子站点账号表';

INSERT IGNORE INTO `feedback_category` (`bid`, `bname`, `bzs`, `enter`, `mustenter`, `groupid`, `usernames`)
VALUES (1, '默认反馈', '默认反馈分类', 'title,name,email,mycall,saytext', 'title,saytext', 0, ',admin,');

INSERT IGNORE INTO `feedback` (`id`, `bid`, `title`, `saytext`, `name`, `email`, `mycall`, `ip`, `username`, `haveread`)
VALUES (1, 1, '使用反馈', '框架很好用', '访客', 'guest@example.com', '', '127.0.0.1', '', 0);

INSERT IGNORE INTO `website` (`id`, `site_name`, `site_url`, `admin_email`, `site_keywords`, `site_intro`)
VALUES (1, 'microthink-framework', '', 'admin@example.com', 'mini,framework', 'A minimal PHP framework');

INSERT IGNORE INTO `setting` (`id`)
VALUES (1);

INSERT IGNORE INTO `product_category` (`id`, `name`, `description`, `sort`)
VALUES (1, '默认分类', '默认商品分类', 0);

INSERT IGNORE INTO `product` (`id`, `cid`, `name`, `subtitle`, `description`, `price`, `market_price`, `stock`, `unit`)
VALUES (1, 1, '示例商品', 'framework demo', '示例商品描述', 99.00, 129.00, 100, '件');
