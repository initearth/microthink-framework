-- microthink-framework MySQL schema
-- database: microthink
-- 表结构参考 EmpireCMS dbdoc80，按极简原则抽取核心字段

CREATE TABLE IF NOT EXISTS `user` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT, -- 主键ID
    `cid` INT UNSIGNED NOT NULL DEFAULT 1, -- 用户组ID
    `username` VARCHAR(100) NOT NULL, -- 用户名
    `password` VARCHAR(255) NOT NULL DEFAULT '', -- 密码
    `title` VARCHAR(255) NOT NULL DEFAULT '', -- 标题
    `name` VARCHAR(100) NOT NULL DEFAULT '', -- 标识
    `email` VARCHAR(255) NOT NULL, -- 邮箱
    `disabled` TINYINT NOT NULL DEFAULT 0 CHECK (`disabled` IN (0, 1)), -- 是否禁用
    `loginnum` INT UNSIGNED NOT NULL DEFAULT 0, -- 登录次数
    `lasttime` INT UNSIGNED NOT NULL DEFAULT 0, -- 最后登录时间
    `lastip` VARCHAR(50) NOT NULL DEFAULT '', -- 最后登录IP
    `addtime` INT UNSIGNED NOT NULL DEFAULT 0, -- 添加时间
    `addip` VARCHAR(50) NOT NULL DEFAULT '', -- 添加IP
    `rnd` VARCHAR(50) NOT NULL DEFAULT '', -- 随机码
    `salt` VARCHAR(50) NOT NULL DEFAULT '', -- 密码盐
    `wname` VARCHAR(100) NOT NULL DEFAULT '', -- 真实姓名
    `tel` VARCHAR(50) NOT NULL DEFAULT '', -- 联系电话
    `mobile` VARCHAR(50) NOT NULL DEFAULT '', -- 手机号
    `wxno` VARCHAR(50) NOT NULL DEFAULT '', -- 微信号
    `qq` VARCHAR(50) NOT NULL DEFAULT '', -- QQ号
    `user_id` INT UNSIGNED NOT NULL DEFAULT 0, -- 用户ID
    `site_id` INT UNSIGNED NOT NULL DEFAULT 0, -- 站点ID
    `create_time` INT UNSIGNED NOT NULL DEFAULT 0, -- 创建时间
    `update_time` INT UNSIGNED NOT NULL DEFAULT 0, -- 更新时间
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_user_username` (`username`),
    UNIQUE KEY `uk_user_email` (`email`),
    KEY `idx_user_cid` (`cid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `category` (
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
    CONSTRAINT `fk_feedback_category` FOREIGN KEY (`bid`) REFERENCES `category` (`bid`) ON DELETE RESTRICT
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

INSERT IGNORE INTO `user` (`id`, `username`, `password`, `name`, `title`, `email`, `cid`)
VALUES (1, 'admin', '$2y$12$T/zHjVW0833aWwEWaHhVuOkoiTcptnZalpK9yt5.dB1meMnkhkzn6', 'admin', '管理员', 'admin@example.com', 1);

INSERT IGNORE INTO `category` (`bid`, `bname`, `bzs`, `enter`, `mustenter`, `groupid`, `usernames`)
VALUES (1, '默认反馈', '默认反馈分类', 'title,name,email,mycall,saytext', 'title,saytext', 0, ',admin,');

INSERT IGNORE INTO `feedback` (`id`, `bid`, `title`, `saytext`, `name`, `email`, `mycall`, `ip`, `username`, `haveread`)
VALUES (1, 1, '使用反馈', '框架很好用', '访客', 'guest@example.com', '', '127.0.0.1', '', 0);

INSERT IGNORE INTO `website` (`id`, `site_name`, `site_url`, `admin_email`, `site_keywords`, `site_intro`)
VALUES (1, 'microthink-framework', '', 'admin@example.com', 'mini,framework', 'A minimal PHP framework');

INSERT IGNORE INTO `setting` (`id`)
VALUES (1);
