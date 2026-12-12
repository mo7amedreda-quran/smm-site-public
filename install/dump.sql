DROP TABLE IF EXISTS `bank_accounts`;
-- SEPARATOR --
CREATE TABLE `bank_accounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bank_name` varchar(225) NOT NULL,
  `bank_sube` varchar(225) NOT NULL,
  `bank_hesap` varchar(225) NOT NULL,
  `bank_iban` text DEFAULT NULL,
  `bank_alici` varchar(225) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `blogs`;
-- SEPARATOR --
CREATE TABLE `blogs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_title` text DEFAULT NULL,
  `blog_image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `blog_content` text DEFAULT NULL,
  `blog_created` text CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `url` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin ROW_FORMAT=COMPACT;
-- SEPARATOR --
DROP TABLE IF EXISTS `categories`;
-- SEPARATOR --
CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` text NOT NULL,
  `name_lang` text NOT NULL,
  `category_line` double NOT NULL,
  `category_type` enum('1','2') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '2',
  `category_secret` enum('1','2') NOT NULL DEFAULT '2',
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
INSERT INTO `categories` VALUES (17,'test','',1,'2','2');
-- SEPARATOR --
DROP TABLE IF EXISTS `child_panels`;
-- SEPARATOR --
CREATE TABLE `child_panels` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) DEFAULT NULL,
  `panel_domain` text DEFAULT NULL,
  `panel_currency` text DEFAULT NULL,
  `panel_status` varchar(225) NOT NULL DEFAULT 'pending',
  `panel_price` text DEFAULT NULL,
  `panel_created` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin ROW_FORMAT=COMPACT;
-- SEPARATOR --
DROP TABLE IF EXISTS `client_report`;
-- SEPARATOR --
CREATE TABLE `client_report` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `action` text NOT NULL,
  `report_ip` varchar(225) NOT NULL,
  `report_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=177 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `clients`;
-- SEPARATOR --
CREATE TABLE `clients` (
  `client_id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(225) DEFAULT NULL,
  `last_name` varchar(225) DEFAULT NULL,
  `email` varchar(225) NOT NULL,
  `username` varchar(225) NOT NULL,
  `password` text NOT NULL,
  `telephone` varchar(225) DEFAULT NULL,
  `balance` double NOT NULL DEFAULT 0,
  `balance_type` enum('1','2') NOT NULL DEFAULT '2',
  `debit_limit` double NOT NULL,
  `spent` double NOT NULL DEFAULT 0,
  `register_date` datetime NOT NULL,
  `login_date` datetime DEFAULT NULL,
  `login_ip` varchar(225) NOT NULL,
  `register_ip` varchar(225) NOT NULL,
  `apikey` text NOT NULL,
  `client_type` enum('1','2') NOT NULL DEFAULT '2' COMMENT '2 -> ON, 1 -> OFF',
  `access` text DEFAULT NULL,
  `lang` varchar(255) NOT NULL DEFAULT 'tr',
  `timezone` double NOT NULL DEFAULT 0,
  `admin_theme` enum('1','2') NOT NULL DEFAULT '1',
  `referral` varchar(225) DEFAULT NULL,
  `referral_code` varchar(225) NOT NULL,
  `refchar` varchar(225) NOT NULL DEFAULT '0',
  `reforder` varchar(225) NOT NULL DEFAULT '0',
  `total_click` varchar(225) NOT NULL DEFAULT '0',
  `sms_verify` int(11) NOT NULL DEFAULT 1,
  `mail_verify` int(11) NOT NULL DEFAULT 1,
  `currency` int(11) DEFAULT NULL,
  `coustm_rate` double NOT NULL,
  PRIMARY KEY (`client_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
INSERT INTO `clients` VALUES (27,'smm','admin','admin@example.com','admin','CHANGE_ME','0000000000',0,'2',0,6.01845,'2024-09-04 01:58:00','2024-09-26 19:55:07','127.0.0.1','','CHANGE_ME','2','{\"admin_access\":\"1\",\"users\":\"1\",\"orders\":\"1\",\"subscriptions\":\"1\",\"dripfeed\":\"1\",\"tasks\":\"1\",\"services\":\"1\",\"payments\":\"1\",\"tickets\":\"1\",\"reports\":\"1\",\"general_settings\":\"1\",\"pages\":\"1\",\"blog\":\"1\",\"seo\":\"1\",\"menu\":\"1\",\"subject\":\"1\",\"child_panels\":\"1\",\"payments_settings\":\"1\",\"bank_accounts\":\"1\",\"payments_bonus\":\"1\",\"alert_settings\":\"1\",\"providers\":\"1\",\"modules\":\"1\",\"themes\":\"1\",\"language\":\"1\",\"logs\":\"1\",\"update-prices\":\"1\",\"crons\":\"1\",\"provider_logs\":\"1\",\"guard_logs\":\"1\",\"admins\":\"1\",\"kuponlar\":\"1\",\"currency_settings\":\"1\"}','ar',9000,'1',NULL,'8ba11','0','0','0',1,1,NULL,0);
-- SEPARATOR --
DROP TABLE IF EXISTS `clients_category`;
-- SEPARATOR --
CREATE TABLE `clients_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `clients_price`;
-- SEPARATOR --
CREATE TABLE `clients_price` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `service_price` double NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `clients_service`;
-- SEPARATOR --
CREATE TABLE `clients_service` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `crons`;
-- SEPARATOR --
CREATE TABLE `crons` (
  `cron_id` int(11) NOT NULL AUTO_INCREMENT,
  `cron_name` varchar(50) NOT NULL,
  `cron_operation` varchar(200) NOT NULL,
  `cron_updefault` int(11) NOT NULL DEFAULT 1,
  `cron_endup` int(11) NOT NULL,
  `cron_date_update` timestamp NOT NULL DEFAULT current_timestamp(),
  `cron_status` int(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`cron_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
INSERT INTO `crons` VALUES (1,'Api Orders','API Order',1,1,'2022-07-22 15:50:02',1),(3,'DripFeed','Order Control',1,1,'2022-07-22 15:50:02',1),(4,'Sync','API Provider Control',1,1,'2022-07-22 15:50:25',1),(5,'Providers','Provider',1,1,'2022-07-22 15:50:37',1),(6,'Send Task','Posting a Task',1,1,'2022-07-22 15:50:37',1),(7,'Balance Alert','Balance alert',15,15,'2022-07-22 15:50:38',1),(8,'Refill','Refill',1,1,'2022-11-15 01:10:34',1);
-- SEPARATOR --
DROP TABLE IF EXISTS `currency`;
-- SEPARATOR --
CREATE TABLE `currency` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `symbol` text DEFAULT NULL,
  `value` double DEFAULT NULL,
  `name` varchar(225) NOT NULL,
  `status` enum('1','2') NOT NULL DEFAULT '1',
  `default` enum('2','1') NOT NULL DEFAULT '2',
  `nouse` enum('1','2') NOT NULL DEFAULT '2',
  `rate` int(11) NOT NULL,
  `inverse_value` double NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
INSERT INTO `currency` VALUES (1,'$',1,'USD','1','1','2',2,1),(22,'₹',82.973,'INR','1','2','2',2,0.012),(12,'₦',768.692,'NGN','1','2','2',2,0.001),(13,'PKR',299.015,'PKR','1','2','2',2,0.003),(14,'£',0.931,'EUR','1','2','2',2,1.074),(15,'₱',56.706,'PHP','1','2','2',2,0.018),(17,'CA$',1.355,'CAD','1','2','2',2,0.738),(18,'E£1',30.901,'EGP','1','2','2',2,0.032),(21,'Rp',15382.553,'IDR','1','2','2',2,0),(20,'USh',1,'UGX','1','2','2',2,1),(23,'R$',4.928,'BRL','1','2','2',2,0.203);
-- SEPARATOR --
DROP TABLE IF EXISTS `decoration`;
-- SEPARATOR --
CREATE TABLE `decoration` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `snow_effect` int(3) NOT NULL,
  `snow_colour` text NOT NULL,
  `diwali_lights` int(3) NOT NULL,
  `video_link` text NOT NULL,
  `christmas_deco` varchar(5000) NOT NULL,
  `action_link` text NOT NULL,
  `pop_noti` int(2) NOT NULL,
  `pop_title` text NOT NULL,
  `pop_desc` text NOT NULL,
  `action_text` varchar(10) NOT NULL,
  `action_button` int(2) NOT NULL,
  `snow_fall` varchar(500) DEFAULT NULL,
  `garlands` text DEFAULT NULL,
  `fire_works` text DEFAULT NULL,
  `toys` text DEFAULT NULL,
  `snowflakes` int(10) NOT NULL,
  `snow_speed` int(20) NOT NULL,
  `gar_shape` text NOT NULL,
  `gar_style` text NOT NULL,
  `fire_size` varchar(100) NOT NULL,
  `fire_speed` text NOT NULL,
  `toy_size` int(20) NOT NULL,
  `toy_quantity` int(50) NOT NULL,
  `toy_speed` int(10) NOT NULL,
  `toy_launch` varchar(100) NOT NULL,
  `toy_a` varchar(50) NOT NULL,
  `toy_b` varchar(50) NOT NULL,
  `toy_c` varchar(50) NOT NULL,
  `toy_d` varchar(50) NOT NULL,
  `toy_e` varchar(50) NOT NULL,
  `toy_f` varchar(50) NOT NULL,
  `toy_g` varchar(50) NOT NULL,
  `toy_h` varchar(50) NOT NULL,
  `toy_i` varchar(50) NOT NULL,
  `toy_j` varchar(50) NOT NULL,
  `toy_k` varchar(50) NOT NULL,
  `psw_license` text NOT NULL,
  `toy_l` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
INSERT INTO `decoration` VALUES (1,0,'rsj',0,'https://www.youtube.com/embed/zoOgbpQprRI','\r\n\r\n<style>.particle-snow{position:fixed;top:0;left:0;width:100%;height:100%;z-index:1;pointer-events:none}.particle-snow canvas{position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none}.christmas-garland{text-align:center;white-space:nowrap;overflow:hidden;position:absolute;z-index:1;padding:0;pointer-events:none;width:100%;height:85px}.christmas-garland .christmas-garland__item{position:relative;width:28px;height:28px;border-radius:50%;display:inline-block;margin-left:20px}.christmas-garland .christmas-garland__item .shape{-webkit-animation-fill-mode:both;animation-fill-mode:both;-webkit-animation-iteration-count:infinite;animation-iteration-count:infinite;-webkit-animation-name:flash-1;animation-name:flash-1;-webkit-animation-duration:2s;animation-duration:2s}.christmas-garland .christmas-garland__item .apple{width:22px;height:22px;border-radius:50%;margin-left:auto;margin-right:auto;margin-top:8px}.christmas-garland .christmas-garland__item .pear{width:12px;height:28px;border-radius:50%;margin-left:auto;margin-right:auto;margin-top:6px}.christmas-garland .christmas-garland__item:nth-child(2n+1) .shape{-webkit-animation-name:flash-2;animation-name:flash-2;-webkit-animation-duration:.4s;animation-duration:.4s}.christmas-garland .christmas-garland__item:nth-child(4n+2) .shape{-webkit-animation-name:flash-3;animation-name:flash-3;-webkit-animation-duration:1.1s;animation-duration:1.1s}.christmas-garland .christmas-garland__item:nth-child(odd) .shape{-webkit-animation-duration:1.8s;animation-duration:1.8s}.christmas-garland .christmas-garland__item:nth-child(3n+1) .shape{-webkit-animation-duration:1.4s;animation-duration:1.4s}.christmas-garland .christmas-garland__item:before{content:\"\";position:absolute;background:#222;width:10px;height:10px;border-radius:3px;top:-1px;left:9px}.christmas-garland .christmas-garland__item:after{content:\"\";top:-9px;left:14px;position:absolute;width:52px;height:18px;border-bottom:solid #222 2px;border-radius:50%}.christmas-garland .christmas-garland__item:last-child:after{content:none}.christmas-garland .christmas-garland__item:first-child{margin-left:-40px}</style>\r\n<!-- developed by Raj Patel-->\r\n      \r\n<!-- developed by Raj Patel-->  \r\n    <script type=\"text/javascript\" src=\"https://cdn.mypanel.link/libs/jquery/1.12.4/jquery.min.js\">\r\n          </script>\r\n    \r\n<!-- developed by Raj Patel-->\r\n        \r\n    <script type=\"text/javascript\" src=\"https://cdn.mypanel.link/global/flpbonhmkq9tsp29.js\">\r\n          </script>\r\n    \r\n        \r\n<!-- developed by Raj Patel-->\r\n    <script type=\"text/javascript\" src=\"https://cdn.mypanel.link/global/a4kdpfesx15uh7ae.js\">\r\n          </script>\r\n    \r\n<!-- developed by Raj Patel-->\r\n        \r\n    <script type=\"text/javascript\" src=\"https://cdn.mypanel.link/global/596z6ya3isgxcipy.js\">\r\n          </script>\r\n    \r\n        \r\n    <script type=\"text/javascript\" src=\"https://cdn.mypanel.link/global/39j8e9yrxs283d1x.js\">\r\n          </script>\r\n    \r\n        \r\n    <script type=\"text/javascript\" src=\"https://cdn.mypanel.link/global/33srijdbqcgk6lsz.js\">\r\n          </script>\r\n    \r\n<!-- developed by Raj Patel-->\r\n<!-- developed by Raj Patel-->\r\n        \r\n    <script type=\"text/javascript\" src=\"https://cdn.mypanel.link/52pp7z/wxbh27w4jdzpslxn.js\">\r\n          </script>\r\n    \r\n<!-- developed by Raj Patel-->\r\n<!-- developed by Raj Patel-->\r\n        \r\n    <script type=\"text/javascript\" src=\"https://cdn.mypanel.link/52pp7z/angedasgma230hxr.js\">\r\n          </script>\r\n    \r\n        \r\n<!-- developed by Raj Patel-->\r\n<!-- developed by Raj Patel-->\r\n    <script type=\"text/javascript\" >\r\n       window.modules.layouts = {\"theme_id\":1,\"auth\":0,\"live\":true};     </script>\r\n    \r\n        \r\n    <script type=\"text/javascript\" >\r\n       window.modules.signin = [];     </script>\r\n    \r\n<!-- developed by Raj Patel-->\r\n<!-- developed by Raj Patel-->\r\n<!-- developed by Raj Patel-->\r\n        \r\n    <script type=\"text/javascript\" >\r\n       document.addEventListener(\'DOMContentLoaded\', function() { \r\nvar newYearEvent = new window.NewYearEvent({\"snow\":{\"init\":true,\"options\":{\"particles\":{\"move\":{\"speed\":3,\"bounce\":false,\"enable\":true,\"random\":false,\"attract\":{\"enable\":false,\"rotateX\":600,\"rotateY\":1200},\"out_mode\":\"out\",\"straight\":false,\"direction\":\"bottom\"},\"size\":{\"anim\":{\"sync\":false,\"speed\":40,\"enable\":false,\"size_min\":0.1},\"value\":5,\"random\":true},\"color\":{\"value\":\"#fff\"},\"number\":{\"value\":100,\"density\":{\"enable\":true,\"value_area\":650}},\"opacity\":{\"anim\":{\"sync\":false,\"speed\":1,\"enable\":true,\"opacity_min\":0.9},\"value\":0.9,\"random\":true},\"line_linked\":{\"color\":\"#ffffff\",\"width\":1,\"enable\":false,\"opacity\":0.8,\"distance\":500}},\"interactivity\":{\"modes\":{\"bubble\":{\"size\":4,\"speed\":3,\"opacity\":1,\"distance\":400,\"duration\":0.3},\"repulse\":{\"speed\":3,\"distance\":200,\"duration\":0.4}},\"events\":{\"resize\":true,\"onclick\":{\"mode\":\"repulse\",\"enable\":true},\"onhover\":{\"mode\":\"bubble\",\"enable\":false}},\"detect_on\":\"window\"},\"retina_detect\":true}},\"toys\"','',0,'NEED THIS SCRIPT?','MESSAGE US ON TELEGRAM ','Telegram ',0,'true','true',NULL,NULL,20,3,'pear','style1','0.95','slow',30,20,1,'1','1','1','1','','1','','','','','','','','');
-- SEPARATOR --
DROP TABLE IF EXISTS `files`;
-- SEPARATOR --
CREATE TABLE `files` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `link` text DEFAULT NULL,
  `date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `guard_log`;
-- SEPARATOR --
CREATE TABLE `guard_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `action` varchar(225) NOT NULL,
  `date` varchar(225) NOT NULL,
  `ip` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `integrations`;
-- SEPARATOR --
CREATE TABLE `integrations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(225) NOT NULL,
  `description` varchar(225) NOT NULL,
  `icon_url` varchar(225) NOT NULL,
  `code` text NOT NULL,
  `visibility` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
INSERT INTO `integrations` VALUES (1,'Beamer','Announce updates and get feedback with in-app notification center, widgets and changelog','/img/integrations/Beamer.svg','',1,1),(2,'Getsitecontrol','It helps you prevent website visitors from leaving your website without taking any action.','/img/integrations/Getsitecontrol.svg','',3,1),(3,'Google Analytics','Statistics and basic analytical tools for search engine optimization (SEO) and marketing purposes','/img/integrations/Google%20Analytics.svg','',1,1),(4,'Google Tag manager','Manage all your website tags without editing the code using simple tag management solutions','/img/integrations/Google%20Tag%20manager.svg','',1,2),(5,'JivoChat','All-in-one business messenger to talk to customers: live chat, phone, email and social','/img/integrations/JivoChat.svg','',1,1),(6,'Onesignal','Leader in customer engagement, empowers mobile push, web push, email, in-app messages','/img/integrations/Onesignal.svg','',1,1),(7,'Push alert','Increase reach, revenue, retarget users with Push Notifications on desktop and mobile','/img/integrations/Push%20alert.svg','',1,1),(8,'Smartsupp','Live chat, email inbox and Facebook Messenger in one customer messaging platform','/img/integrations/Smartsupp.svg','',1,1),(9,'Tawk.to','Track and chat with visitors on your website, mobile app or a free customizable page','/img/integrations/Tawk.to.svg','',1,1),(10,'Tidio','Communicator for businesses that keep live chat, chatbots, Messenger and email in one place','/img/integrations/Tidio.svg','',1,1),(11,'Zendesk Chat','Helps respond quickly to customer questions, reduce wait times and increase sales','/img/integrations/Zendesk%20Chat.svg','',1,1),(12,'Getbutton.io','Chat with website visitors through popular messaging apps. Whatsapp, messenger etc. contact button.','/img/integrations/Getbutton.svg','',3,1),(13,'Google reCAPTCHA v2','It uses an advanced risk analysis engine and adaptive challenges to prevent malware from engaging in abusive activities on your website.','/img/integrations/reCAPTCHA.svg','',1,2),(14,'SEO Adjustments','Search Engine Optimization (SEO) is the name given to all the work done to make websites perform better in search engines.','/img/integrations/Seo settings.png','',1,2);
-- SEPARATOR --
DROP TABLE IF EXISTS `kupon_kullananlar`;
-- SEPARATOR --
CREATE TABLE `kupon_kullananlar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uye_id` int(11) NOT NULL,
  `kuponadi` varchar(255) NOT NULL,
  `tutar` double NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
-- SEPARATOR --
DROP TABLE IF EXISTS `kuponlar`;
-- SEPARATOR --
CREATE TABLE `kuponlar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kuponadi` varchar(255) NOT NULL,
  `adet` int(11) NOT NULL,
  `tutar` double NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
-- SEPARATOR --
DROP TABLE IF EXISTS `languages`;
-- SEPARATOR --
CREATE TABLE `languages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `language_name` varchar(225) NOT NULL,
  `language_code` varchar(225) NOT NULL,
  `language_type` enum('2','1') NOT NULL DEFAULT '2',
  `default_language` enum('0','1') NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
INSERT INTO `languages` VALUES (1,'English','en','2','1'),(2,'Arabic (SA)','ar','1','0'),(3,'pt-BR','pt-BR','1','0');
-- SEPARATOR --
DROP TABLE IF EXISTS `menu`;
-- SEPARATOR --
CREATE TABLE `menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `tag` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `status` int(11) NOT NULL,
  `public` int(11) NOT NULL,
  `edit` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
-- SEPARATOR --
INSERT INTO `menu` VALUES (2,'API','api',2,2,0),(3,'User Agreement','terms',2,2,0),(4,'Frequently Asked Questions','faq',2,2,0),(5,'Blog <span class=\"fa fa-info-circle\" data-toggle=\"tooltip\" data-placement=\"top\"></span>','blog',1,2,0);
-- SEPARATOR --
DROP TABLE IF EXISTS `menus`;
-- SEPARATOR --
CREATE TABLE `menus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `menu_line` double NOT NULL,
  `type` enum('1','2') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '2',
  `slug` varchar(225) NOT NULL DEFAULT '2',
  `icon` varchar(225) DEFAULT NULL,
  `menu_status` enum('1','2') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '1',
  `visible` enum('Internal','External') NOT NULL DEFAULT 'Internal',
  `active` varchar(225) NOT NULL,
  `tiptext` varchar(225) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
INSERT INTO `menus` VALUES (2,'New Order',2,'2','/','fas fa-cart-plus','1','Internal','neworder','Shown only if Mass Order system enabled for use'),(4,'Refill',5,'2','/refill','fas fa-recycle','1','Internal','refill','Shown only if user have at least one refill task'),(5,'Login',2,'2','/','fas fa-sign-in-alt','1','External','login',''),(6,'Services',6,'2','/services','fas fa-cogs','1','Internal','services',''),(7,'Add Funds',7,'2','/addfunds','fas fa-cogs','1','Internal','addfunds',''),(9,'Tickets ',9,'2','/tickets','fas fa-headset','1','Internal','tickets',''),(8,'Orders',8,'2','/orders','fas fa-cogs','1','Internal','orders',''),(11,'Refer & Earn',8,'1','/refer','fas fa-cogs','1','Internal','refer','Shown only if affiliate system enabled for use'),(15,'Api',4,'2','/api','fas fa-code','1','External','api',''),(18,'Services',5,'2','/services','fas fa-list-alt','1','External','terms',''),(45,'terms',13,'2','terms','fas fa-cogs','1','Internal','terms','');
-- SEPARATOR --
DROP TABLE IF EXISTS `modules`;
-- SEPARATOR --
CREATE TABLE `modules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `description` text NOT NULL,
  `ajax_name` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 2,
  `mod_sec` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
INSERT INTO `modules` VALUES (1,'Reference System','Existing users invite new users and receive commissions on all their payments. Users can request payment when they reach the minimum payment.','module_ref',2,1),(2,'Child panel','A panel with limited features that can only pull APIs from you. Users can order child panels from your panel.','module_child',2,1),(3,'Free Balance','One-time free automatic balance for newly registered members.','module_balance',1,1),(4,'Support System','The canned answers you enter in the headings you add are automatically sent to customers who create new support requests.','',2,1),(6,'Guard','24/7 Maximum security, limit all activities! 100% protection against attacks.','module_guard',1,2),(7,'Cache ','It is aimed to create a more efficient system that increases the site speed by reducing the resource consumption of the site.','module_cache',2,1),(8,'Rashk Bot','Make Your Own Telegram Rashk Bot.','module_rashkbot',1,1);
-- SEPARATOR --
DROP TABLE IF EXISTS `news`;
-- SEPARATOR --
CREATE TABLE `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `news_icon` varchar(225) NOT NULL,
  `news_title` varchar(225) NOT NULL,
  `news_content` varchar(225) NOT NULL,
  `news_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `notifications`;
-- SEPARATOR --
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `title` text NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
-- SEPARATOR --
DROP TABLE IF EXISTS `notifications_popup`;
-- SEPARATOR --
CREATE TABLE `notifications_popup` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `action_link` text NOT NULL,
  `isAllPage` enum('0','1') NOT NULL DEFAULT '0',
  `isAllUser` enum('1','0') NOT NULL DEFAULT '0',
  `expiry_date` date NOT NULL,
  `status` enum('1','2','0') NOT NULL DEFAULT '1',
  `allPages` varchar(225) NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `action_text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `icon` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `orders`;
-- SEPARATOR --
CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `api_orderid` int(11) NOT NULL DEFAULT 0,
  `order_error` text NOT NULL,
  `order_detail` text NOT NULL,
  `order_api` int(11) NOT NULL DEFAULT 0,
  `api_serviceid` int(11) NOT NULL DEFAULT 0,
  `api_charge` double DEFAULT NULL,
  `api_currencycharge` double NOT NULL DEFAULT 1,
  `order_profit` double NOT NULL,
  `order_quantity` double NOT NULL,
  `order_extras` text NOT NULL,
  `order_charge` double DEFAULT NULL,
  `dripfeed` enum('1','2','3') DEFAULT '1' COMMENT '2 -> ON, 1 -> OFF',
  `dripfeed_id` double NOT NULL DEFAULT 0,
  `subscriptions_id` double NOT NULL DEFAULT 0,
  `subscriptions_type` enum('1','2') NOT NULL DEFAULT '1' COMMENT '2 -> ON, 1 -> OFF',
  `dripfeed_totalcharges` double DEFAULT NULL,
  `dripfeed_runs` double DEFAULT NULL,
  `dripfeed_delivery` double NOT NULL DEFAULT 0,
  `dripfeed_interval` double DEFAULT NULL,
  `dripfeed_totalquantity` double DEFAULT NULL,
  `dripfeed_status` enum('active','completed','canceled') NOT NULL DEFAULT 'active',
  `order_url` text NOT NULL,
  `order_start` double NOT NULL DEFAULT 0,
  `order_finish` double NOT NULL DEFAULT 0,
  `order_remains` double NOT NULL DEFAULT 0,
  `order_create` datetime NOT NULL,
  `order_status` enum('pending','inprogress','completed','partial','processing','canceled') NOT NULL DEFAULT 'pending',
  `subscriptions_status` enum('active','paused','completed','canceled','expired','limit') NOT NULL DEFAULT 'active',
  `subscriptions_username` text DEFAULT NULL,
  `subscriptions_posts` double DEFAULT NULL,
  `subscriptions_delivery` double NOT NULL DEFAULT 0,
  `subscriptions_delay` double DEFAULT NULL,
  `subscriptions_min` double DEFAULT NULL,
  `subscriptions_max` double DEFAULT NULL,
  `subscriptions_expiry` date DEFAULT NULL,
  `last_check` datetime NOT NULL,
  `order_where` enum('site','api') NOT NULL DEFAULT 'site',
  PRIMARY KEY (`order_id`),
  KEY `client_id` (`client_id`),
  KEY `service_id` (`service_id`),
  KEY `api_orderid` (`api_orderid`),
  KEY `order_api` (`order_api`),
  KEY `api_serviceid` (`api_serviceid`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `pages`;
-- SEPARATOR --
CREATE TABLE `pages` (
  `page_id` int(11) NOT NULL AUTO_INCREMENT,
  `page_name` varchar(225) NOT NULL,
  `page_get` varchar(225) NOT NULL,
  `page_content` text NOT NULL,
  PRIMARY KEY (`page_id`),
  UNIQUE KEY `page_id` (`page_id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
INSERT INTO `pages` VALUES (1,'Login','auth',''),(2,'Services','services',''),(3,'Frequently Asked Questions','faq',''),(4,'Contracts','terms','<p style=\"\" titillium=\"\" web\",=\"\" sans-serif;\"=\"\"><font color=\"#ff0000\">Read Terms of Service Carefully Before Registration and Order Services.&nbsp;</font></p><p style=\"\" titillium=\"\" web\",=\"\" sans-serif;\"=\"\"><font color=\"#efefef\">We guarantee that you will get the Services you pay for .We DO NOT guarantee 100% of our accounts will have a profile picture, full bio, and uploaded pictures, although we strive to make this the reality for all accounts.&nbsp;</font></p><p style=\"\" titillium=\"\" web\",=\"\" sans-serif;\"=\"\"><font color=\"#efefef\">fastsmmbrand&nbsp; Does Not guarantee full delivery within 24 hours. We make no guarantee for delivery time at all. We provide our best estimation for orders during the placing of orders. However, these are estimates. If you are selling on a website that requires time-sensitive results, use fastsmmbrand&nbsp; at your own risk. We will not be held responsible for loss of funds, negative reviews, or you being banned for late delivery.</font></p>'),(5,'New order','neworder',''),(6,'Add Balance','addfunds',''),(7,'Child panels','child-panels',''),(8,'Support','tickets',''),(9,'Invite Earn','affiliates','');
-- SEPARATOR --
DROP TABLE IF EXISTS `payment_methods`;
-- SEPARATOR --
CREATE TABLE `payment_methods` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `method_name` varchar(225) NOT NULL,
  `method_get` varchar(225) NOT NULL,
  `method_min` double NOT NULL,
  `method_max` double NOT NULL,
  `method_type` enum('1','2') NOT NULL DEFAULT '2' COMMENT '2 -> ON, 1 -> OFF	',
  `method_extras` text NOT NULL,
  `method_line` double NOT NULL,
  `inst` text DEFAULT NULL,
  `nouse` INT(10) NOT NULL DEFAULT '2',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2013 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
INSERT INTO `payment_methods` (id, method_name, method_get,method_min,method_max,method_type,method_extras,method_line) VALUES (1,'Paytr','paytr',1,0,'1','{\"method_type\":\"2\",\"name\":\"Paytr\",\"min\":\"1\",\"max\":\"0\",\"merchant_id\":\"\",\"merchant_key\":\"\",\"merchant_salt\":\"\",\"fee\":\"0\"}',14),(2,'Paytrhavale','paytr_havale',1,0,'1','{\"method_type\":\"2\",\"name\":\"Paytrhavale\",\"min\":\"1\",\"max\":\"0\",\"merchant_id\":\"\",\"merchant_key\":\"\",\"merchant_salt\":\"\",\"fee\":\"0\"}',15),(3,'Paywant','paywant',1,0,'1','{\"method_type\":\"2\",\"name\":\"Paywant\",\"min\":\"1\",\"max\":\"0\",\"apiKey\":\"\",\"apiSecret\":\"\",\"fee\":\"0\",\"commissionType\":\"2\",\"payment_type\":[\"1\",\"2\",\"3\"]}',16),(4,'Shopier','shopier',1,0,'1','{\"method_type\":\"2\",\"name\":\"Shopier\",\"min\":\"1\",\"max\":\"0\",\"apiKey\":\"CHANGE_ME\",\"apiSecret\":\"CHANGE_ME\",\"website_index\":\"1\",\"processing_fee\":\"1\",\"fee\":\"0\"}',17),(5,'Shoplemo','shoplemo',1,0,'1','{\"method_type\":\"2\",\"name\":\"Shoplemo\",\"min\":\"1\",\"max\":\"0\",\"apiKey\":\"\",\"apiSecret\":\"\",\"fee\":\"0\"}',18),(6,'CoinPayments','coinpayments',1,0,'2','{\"method_type\":\"2\",\"name\":\"Coinpayments\",\"min\":\"1\",\"max\":\"0\",\"coinpayments_public_key\":\"CHANGE_ME\",\"coinpayments_private_key\":\"CHANGE_ME\",\"coinpayments_currency\":\"BTC\",\"merchant_id\":\"CHANGE_ME\",\"ipn_secret\":\"CHANGE_ME\",\"fee\":\"5\"}',9),(7,'Banka Ödemeleri','havale-eft',0,0,'1','{\"method_type\":\"2\",\"name\":\"Bank manwal\"}',22),(9,'2checkout','2checkout',1,0,'1','{\"method_type\":\"2\",\"name\":\"2checkout\",\"min\":\"1\",\"max\":\"0\",\"seller_id\":\"\",\"private_key\":\"\",\"currency\":\"\",\"fee\":\"\"}',20),(10,'CardLink','cardlink',1,0,'2','{\"method_type\":\"2\",\"name\":\"Card link\",\"min\":\"1\",\"max\":\"0\",\"shop_id\":\"CHANGE_ME\",\"private_key\":\"CHANGE_ME\",\"currency\":\"$\",\"fee\":\"6\"}',23),(11,'Paypal','paypal',10,100,'1','{\"method_type\":\"1\",\"mode\":\"live\",\"name\":\"paypal\",\"min\":\"10\",\"max\":\"100\",\"clientId\":\"CHANGE_ME\",\"clientSecret\":\"CHANGE_ME\",\"currency\":\"$\",\"fee\":\"10\"}',10),(12,'PayTM','paytm',1,0,'2','{\"method_type\":\"2\",\"name\":\"Paytm\",\"min\":\"1\",\"max\":\"0\",\"merchant_key\":\"CHANGE_ME\",\"merchant_mid\":\"CHANGE_ME\",\"merchant_website\":\"test.com\",\"currency\":\"INR\",\"fee\":\"1\"}',21),(13,'Weepay','weepay',1,0,'1','{\"method_type\":\"2\",\"name\":\"Weepay\",\"min\":\"1\",\"max\":\"0\",\"bayi_id\":\"\",\"api_key\":\"\",\"secret_key\":\"\",\"currency\":\"USD\",\"fee\":\"0\"}',19),(14,'paytmqr','paytmqr',5,10000000000,'2','{\"method_type\":\"2\",\"name\":\"Paytm QR\",\"min\":\"5\",\"max\":\"10000000000\",\"merchant_key\":\"CHANGE_ME\",\"merchant_mid\":\"CHANGE_ME\",\"merchant_website\":\"fastsmmbrand.in\",\"fee\":\"0\",\"content\":\"<p><span style=\\\"color: rgb(255, 255, 255); font-family: Alexandria, -apple-system, BlinappacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px; background-color: rgb(23, 26, 33);\\\">1) Scan QR Code below and enter Amount. (Min 5 INR)<\\/span><br style=\\\"color: rgb(255, 255, 255); font-family: Alexandria, -apple-system, BlinappacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px; background-color: rgb(23, 26, 33);\\\"><br style=\\\"color: rgb(255, 255, 255); font-family: Alexandria, -apple-system, BlinappacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px; background-color: rgb(23, 26, 33);\\\"><span style=\\\"color: rgb(255, 255, 255); font-family: Alexandria, -apple-system, BlinappacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px; background-color: rgb(23, 26, 33);\\\">2) Enter the 18 Digits Order ID below the QR Code.<\\/span><br style=\\\"color: rgb(255, 255, 255); font-family: Alexandria, -apple-system, BlinappacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px; background-color: rgb(23, 26, 33);\\\"><br style=\\\"color: rgb(255, 255, 255); font-family: Alexandria, -apple-system, BlinappacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px; background-color: rgb(23, 26, 33);\\\"><span style=\\\"color: rgb(255, 255, 255); font-family: Alexandria, -apple-system, BlinappacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px; background-color: rgb(23, 26, 33);\\\">Example of order id is \\\"2018072606124600\\\" and amount is \\\"50\\\" then click on pay. Without Space<\\/span><br style=\\\"color: rgb(255, 255, 255); font-family: Alexandria, -apple-system, BlinappacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px; background-color: rgb(23, 26, 33);\\\"><br style=\\\"color: rgb(255, 255, 255); font-family: Alexandria, -apple-system, BlinappacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px; background-color: rgb(23, 26, 33);\\\"><span style=\\\"color: rgb(255, 255, 255); font-family: Alexandria, -apple-system, BlinappacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px; background-color: rgb(23, 26, 33);\\\">Funds will be added automatically Instant<\\/span><br style=\\\"color: rgb(255, 255, 255); font-family: Alexandria, -apple-system, BlinappacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px; background-color: rgb(23, 26, 33);\\\"><font color=\\\"#ff0000\\\" style=\\\"font-family: Alexandria, -apple-system, BlinappacSystemFont, &quot;Segoe UI&quot;, Roboto, Oxygen, Ubuntu, Cantarell, &quot;Open Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 16px; background-color: rgb(23, 26, 33);\\\"><\\/font><\\/p><h3 style=\\\"box-sizing: border-box; margin-top: 0px; margin-bottom: 0.5rem; font-weight: 500; line-height: 1.2; font-size: 1.75rem;\\\"><b style=\\\"box-sizing: border-box; font-weight: bolder;\\\"><i style=\\\"box-sizing: border-box; background-color: rgb(255, 0, 0);\\\">Paytm and Phone Pe only<\\/i><\\/b><\\/h3>\"}',2),(16,'LemonSqueezy','lemon',1,0,'1','{\"method_type\":\"2\",\"name\":\"Credit Card & Paypal\",\"min\":\"1\",\"max\":\"0\",\"merchant_id\":\"\",\"merchant_key\":\"\",\"merchant_salt\":\"\",\"fee\":\"0\"}',12),(17,'<b>FundsSystem</b>','funds',1,0,'1','{}',24),(18,'Perfect Money','perfectmoney',1,10000,'2','{\"method_type\":\"2\",\"name\":\"Perfect Money - [ 3% Bonus From 50$ ]\",\"min\":\"1\",\"max\":\"10000\",\"passphrase\":\"CHANGE_ME\",\"usd\":\"CHANGE_ME\",\"merchant_website\":\"fastsmmbrand.in\",\"fee\":\"1\",\"content\":\"<p>We are do it<\\/p>\"}',3),(20,'Opay','opay',10,1000,'1','{\"method_type\":\"2\",\"is_demo\":\"0\",\"name\":\"opay.eg\",\"min\":\"10\",\"max\":\"1000\",\"merchant_id\":\"CHANGE_ME\",\"secret_key\":\"CHANGE_ME\",\"public_key\":\"CHANGE_ME\",\"dollar_rate\":\"19.5\"}',13),(21,'Custom','custom',0,0,'2','{\"method_type\":\"2\",\"name\":\"Manual Payment\",\"content\":\"<blockquote><span style=\\\"background-color: rgb(255, 255, 0);\\\"><b><font color=\\\"#000000\\\"><span times=\\\"\\\" new=\\\"\\\" roman\\\";\\\"=\\\"\\\">Minimum 20$<\\/span><\\/font><\\/b><u style=\\\"font-family: inherit;\\\"><b><font color=\\\"#000000\\\">Send After Payment Contract By What\'Sapp And&nbsp; &nbsp;Create Ticket In Panel&nbsp;<\\/font><\\/b><\\/u><\\/span><\\/blockquote>\"}',5),(22,'Webmoney','webmoney',1,0,'1','{\"method_type\":\"2\",\"name\":\"Webmoney\",\"min\":\"1\",\"max\":\"0\",\"wmid\":\"CHANGE_ME\",\"purse\":\"CHANGE_ME\",\"secret_key\":\"CHANGE_ME\",\"fee\":\"0\"}',8),(23,'Kashier','kashier',1,1000,'1','{\"method_type\":\"2\",\"is_demo\":\"0\",\"name\":\"Kashier EG\",\"min\":\"1\",\"max\":\"1000\",\"merchant_id\":\"CHANGE_ME\",\"secret_key\":\"CHANGE_ME\",\"api_key\":\"CHANGE_ME\",\"dollar_rate\":\"19\"}',11),(24,'Coinbase','coinbase',1,1000000000,'2','{\"method_type\":\"2\",\"name\":\" [Auto] \\ud835\\udc02\\ud835\\udc28\\ud835\\udc22\\ud835\\udc27\\ud835\\udc1b\\ud835\\udc1a\\ud835\\udc2c\\ud835\\udc1e \\u00bb  BTC - ETH - LTC - Doge - USDT \",\"min\":\"1\",\"max\":\"1000000000\",\"api_key\":\"CHANGE_ME\",\"webhook_api\":\"CHANGE_ME\",\"fee\":\"3\"}',4),(26,'Stripe','stripe',1,100,'2','{\"method_type\":\"2\",\"name\":\"Stripe\",\"min\":\"1\",\"max\":\"100\",\"stripe_publishable_key\":\"CHANGE_ME\",\"stripe_secret_key\":\"CHANGE_ME\",\"stripe_webhooks_secret\":\"CHANGE_ME\",\"fee\":\"1\",\"currency\":\"USD\"}',26),(27,'Thawani','thawani',1,0,'1','{\"method_type\":\"2\",\"is_demo\":\"1\",\"name\":\"Thawani\",\"min\":\"1\",\"max\":\"0\",\"secret_key\":\"CHANGE_ME\",\"publishable_key\":\"CHANGE_ME\",\"dollar_rate\":\"0.39\",\"fee\":\"2\"}',27),(28,'Youcan','youcan',1,0,'2','{\"method_type\":\"2\",\"is_demo\":\"0\",\"name\":\"Youcan\",\"min\":\"1\",\"max\":\"0\",\"private_key\":\"CHANGE_ME\",\"public_key\":\"CHANGE_ME\",\"fee\":\"1\"}',28),(29,'Esewa','esewa',0,0,'2','{\"method_type\":\"2\",\"is_demo\":\"1\",\"name\":\"Wallet\",\"min\":\"0.01\",\"max\":\"0\",\"merchant_id\":\"CHANGE_ME\",\"fee\":\"3\",\"dollar_rate\":\"127\"}',25),(30,'Khalti','khalti',0,0,'1','{\"method_type\":\"2\",\"name\":\"Khalti\",\"min\":\"0.01\",\"max\":\"0\",\"public_key\":\"CHANGE_ME\",\"secret_key\":\"CHANGE_ME\",\"fee\":\"3\",\"dollar_rate\":\"80\"}',29),(31, 'AsiaCell', 'asiacell', 1, 1000, '2', '{\"method_type\":\"2\",\"name\":\"AsiaCell Auto\",\"min\":\"1000\",\"max\":\"60000\",\"user_id\":\"CHANGE_ME\",\"panel_id\":\"CHANGE_ME\",\"phone\":\"CHANGE_ME\",\"dollar_rate\":\"1650\"}', 31),(32, 'VFCash', 'vfcash', 1, 1000, '2', '{\"method_type\":\"2\",\"name\":\"VFCash & InstaPay EG\",\"min\":\"1\",\"max\":\"30000\",\"user_id\":\"CHANGE_ME\",\"panel_id\":\"CHANGE_ME\",\"phone\":\"CHANGE_ME\",\"dollar_rate\":\"50\"}', 32),(90,'flutterwave','flutterwave',0,10000,'2','{\"method_type\":\"2\",\"name\":\"flutterwave\",\"min\":\"0\",\"max\":\"10000\",\"public_key\":\"CHANGE_ME\",\"currency\":\"NGN\"}',-90),(33,'Custom3','custom3',0,0,'1','{\"method_type\":\"2\",\"name\":\"Manual 3 (panding)\",\"content\":\"<p>hi<\\/p><p><br><\\/p>\"}',37),(34,'Custom2','custom2',0,0,'2','{\"method_type\":\"2\",\"name\":\"Manual 2\",\"content\":\"\"}',6),(35,'Mollie','mollie',0.01,0,'2','{\"method_type\":\"2\",\"is_demo\":\"1\",\"name\":\"Mollie\",\"min\":\"0.01\",\"max\":\"0\",\"api_key\":\"CHANGE_ME\",\"dollar_rate\":\"30\"}',31),(36,'Mercadopago','mercadopago',0.01,0,'2','{\"method_type\":\"2\",\"is_demo\":\"0\",\"name\":\"Mercadopago\",\"min\":\"0.01\",\"max\":\"0\",\"access_token\":\"CHANGE_ME\",\"dollar_rate\":\"5.31\"}',30),(37,'Pix automatico ','pix_auto',1,100000,'2','{\"method_type\":\"2\",\"name\":\" PIX - Automatico\",\"min\":\"15\",\"max\":\"10000\",\"access_token\":\"CHANGE_ME\",\"fee\":\"0\"}',36),(99,'payumoney','payumoney',0,10000,'2','{\"method_type\":\"2\",\"name\":\"payumoney\",\"min\":\"0\",\"max\":\"10000\",\"merchant_key\":\"CHANGE_ME\",\"salt\":\"CHANGE_ME\",\"fee\":\"0\",\"currency\":\"\"}',7),(116,'Jazzcash','easypaisa',1,10000,'1','{\"method_type\":\"2\",\"name\":\"EasyPaisa \",\"min\":\"1\",\"max\":\"10000\",\"email\":\"CHANGE_ME\",\"pass\":\"CHANGE_ME\"}',35),(207,'Toyyibpay','toyyibpay',10,10000,'2','{\"method_type\":\"2\",\"name\":\"Toyyibpay\",\"min\":\"10\",\"max\":\"10000\",\"secret_key\":\"CHANGE_ME\",\"category_code\":\"ecgipi68\",\"merchant_website\":\"\",\"fee\":\"\"}',34),(987,'Gbprimepay','gbprimepay',10,10000,'2','{\"method_type\":\"2\",\"name\":\"Gbprimepay\",\"min\":\"10\",\"max\":\"10000\",\"token\":\"CHANGE_ME\"}',33),(2012,'payeer Update','payeer',1,10000,'1','{\"method_type\":\"2\",\"name\":\"Payeer USD || Auto\",\"min\":\"1\",\"max\":\"10000\",\"dollar_rate\":\"1\",\"user_id\":\"CHANGE_ME\",\"panel_id\":\"CHANGE_ME\"}',1),(39,'OKX Auto','okx',1,10000,'2','{\"method_type\":\"2\",\"name\":\"OKX || Auto\",\"min\":\"1\",\"max\":\"10000\",\"user_id\":\"CHANGE_ME\",\"panel_id\":\"CHANGE_ME\",\"rate\":\"1\"}',39),(40,'Binance Auto','binance',1,10000,'2','{\"method_type\":\"2\",\"name\":\"Binance || Auto\",\"min\":\"1\",\"max\":\"10000\",\"user_id\":\"CHANGE_ME\",\"panel_id\":\"CHANGE_ME\",\"rate\":\"1\"}',40),(38, 'Cryptomus', 'cryptomus', '1', '100000', '2', '{\"method_type\":\"2\",\"name\":\"Cryptomus\",\"min\":\"15\",\"max\":\"10000\",\"api_key\":\"CHANGE_ME\",\"merchant_id\":\"CHANGE_ME\",\"fee\":\"0\"}', '13');-- SEPARATOR --
DROP TABLE IF EXISTS `payments`;
-- SEPARATOR --
CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `client_balance` double NOT NULL DEFAULT 0,
  `payment_amount` double NOT NULL,
  `papara_amount` double DEFAULT NULL,
  `payment_privatecode` double DEFAULT NULL,
  `payment_method` int(11) NOT NULL,
  `payment_status` enum('1','2','3') NOT NULL DEFAULT '1',
  `payment_delivery` enum('1','2') NOT NULL DEFAULT '1',
  `payment_note` text NOT NULL,
  `payment_mode` enum('Manuel','Otomatik') NOT NULL DEFAULT 'Otomatik',
  `payment_create_date` datetime NOT NULL,
  `payment_update_date` datetime NOT NULL,
  `payment_ip` varchar(225) NOT NULL,
  `payment_extra` text NOT NULL,
  `payment_bank` int(11) NOT NULL,
  PRIMARY KEY (`payment_id`),
  UNIQUE KEY `payment_privatecode` (`payment_privatecode`),
  KEY `client_id` (`client_id`),
  KEY `client_balance` (`client_balance`),
  KEY `payment_amount` (`payment_amount`),
  KEY `payment_method` (`payment_method`),
  KEY `payment_status` (`payment_status`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `payments_bonus`;
-- SEPARATOR --
CREATE TABLE `payments_bonus` (
  `bonus_id` int(11) NOT NULL AUTO_INCREMENT,
  `bonus_method` int(11) NOT NULL,
  `bonus_from` double NOT NULL,
  `bonus_amount` double NOT NULL,
  `bonus_type` enum('1','2') NOT NULL DEFAULT '2',
  PRIMARY KEY (`bonus_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `proxy`;
-- SEPARATOR --
CREATE TABLE `proxy` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `pass` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `ip` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `port` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
-- SEPARATOR --
DROP TABLE IF EXISTS `referral`;
-- SEPARATOR --
CREATE TABLE `referral` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `refferal` int(11) NOT NULL,
  `action` text CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `register_date` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
-- SEPARATOR --
DROP TABLE IF EXISTS `refill_status`;
-- SEPARATOR --
CREATE TABLE `refill_status` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `refill_apiid` int(11) DEFAULT NULL,
  `order_url` text NOT NULL,
  `creation_date` datetime DEFAULT NULL,
  `ending_date` date DEFAULT NULL,
  `service_name` text CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `refill_status` mediumtext,
  `order_apiid` int(11) DEFAULT 0,
  `refill_response` text DEFAULT NULL,
  `refill_where` enum('site','api') DEFAULT 'site',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `reset_log`;
-- SEPARATOR --
CREATE TABLE `reset_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `token` varchar(225) NOT NULL,
  `type` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
-- SEPARATOR --
DROP TABLE IF EXISTS `service_api`;
-- SEPARATOR --
CREATE TABLE `service_api` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `api_name` varchar(225) NOT NULL,
  `api_url` text NOT NULL,
  `api_key` varchar(225) NOT NULL,
  `api_type` int(11) NOT NULL,
  `api_limit` double NOT NULL DEFAULT 0,
  `api_alert` enum('1','2') NOT NULL DEFAULT '2' COMMENT '2 -> Gönder, 1 -> Gönderildi',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
INSERT INTO `service_api` (`id`, `api_name`, `api_url`, `api_key`, `api_type`, `api_limit`, `api_alert`) VALUES (2, 'provider.example', 'https://provider.example/api/v2', 'CHANGE_ME', 1, 0, '2');
-- SEPARATOR --
DROP TABLE IF EXISTS `serviceapi_alert`;
-- SEPARATOR --
CREATE TABLE `serviceapi_alert` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `service_id` int(11) NOT NULL,
  `serviceapi_alert` text NOT NULL,
  `servicealert_extra` text NOT NULL,
  `servicealert_date` datetime NOT NULL,
  `operation` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=341 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `services`;
-- SEPARATOR --
CREATE TABLE `services` (
  `service_id` int(11) NOT NULL AUTO_INCREMENT,
  `service_api` int(11) NOT NULL DEFAULT 0,
  `api_service` int(11) NOT NULL DEFAULT 0,
  `api_servicetype` enum('1','2') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '2',
  `api_detail` text CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `category_id` int(11) NOT NULL,
  `service_line` double NOT NULL,
  `service_type` enum('1','2') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '2',
  `service_package` enum('1','2','3','4','5','6','7','8','9','10','11','12','13','14','15','16','17') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `service_name` text NOT NULL,
  `service_description` text NOT NULL,
  `service_price` double NOT NULL DEFAULT 0,
  `sync_price` int(11) NOT NULL,
  `sync_rate` int(11) NOT NULL,
  `service_min` double NOT NULL,
  `sync_min` int(11) NOT NULL,
  `service_max` double NOT NULL,
  `sync_max` int(11) NOT NULL,
  `service_dripfeed` enum('1','2') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '1',
  `service_autotime` double NOT NULL DEFAULT 0,
  `service_autopost` double NOT NULL DEFAULT 0,
  `service_speed` enum('1','2','3','4') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `want_username` enum('1','2') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '1',
  `service_secret` enum('1','2') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '2',
  `price_type` enum('normal','percent','amount') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT 'normal',
  `price_cal` text CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `start_count` enum('none','instagram_follower','instagram_photo','') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `instagram_private` enum('1','2') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `name_lang` text NOT NULL,
  `description_lang` text CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `cancel_type` int(11) NOT NULL DEFAULT 1,
  `refill_type` int(11) NOT NULL DEFAULT 1,
  `refill_time` int(11) NOT NULL,
  `sync_lastcheck` varchar(225) DEFAULT NULL,
  `provider_lastcheck` varchar(225) DEFAULT NULL,
  PRIMARY KEY (`service_id`)
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin ROW_FORMAT=COMPACT;
-- SEPARATOR --
DROP TABLE IF EXISTS `settings`;
-- SEPARATOR --
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `version` varchar(50) DEFAULT  NULL,
  `site_logo` text DEFAULT NULL,
  `site_name` text DEFAULT NULL,
  `site_title` text NOT NULL,
  `site_description` text NOT NULL,
  `site_keywords` text NOT NULL,
  `site_currency` text NOT NULL,
  `favicon` text DEFAULT NULL,
  `site_language` varchar(225) NOT NULL DEFAULT 'tr',
  `site_theme` text NOT NULL,
  `site_timezone` int(11) NOT NULL,
  `max_ticket` int(11) NOT NULL DEFAULT 2,
  `skype_area` enum('1','2') NOT NULL DEFAULT '1',
  `name_secret` enum('1','2') NOT NULL DEFAULT '1',
  `recaptcha` enum('1','2') NOT NULL DEFAULT '1',
  `recaptcha_key` text DEFAULT NULL,
  `recaptcha_secret` text DEFAULT NULL,
  `custom_header` text DEFAULT NULL,
  `custom_footer` text DEFAULT NULL,
  `ticket_system` enum('1','2') NOT NULL DEFAULT '2',
  `register_page` enum('1','2') NOT NULL DEFAULT '2',
  `terms_checkbox` int(11) NOT NULL DEFAULT 1,
  `service_speed` enum('1','2') NOT NULL DEFAULT '2',
  `service_list` enum('1','2') NOT NULL DEFAULT '2',
  `services_sort` enum('1','2') NOT NULL DEFAULT '1',
  `dolar_charge` double NOT NULL,
  `euro_charge` double NOT NULL,
  `smtp_user` text NOT NULL,
  `smtp_pass` text NOT NULL,
  `smtp_server` text NOT NULL,
  `smtp_port` varchar(225) NOT NULL,
  `smtp_protocol` enum('0','ssl','tls') NOT NULL,
  `alert_type` enum('1','2','3') NOT NULL,
  `alert_newmanuelservice` enum('1','2') NOT NULL,
  `alert_newticket` enum('1','2') NOT NULL,
  `alert_apibalance` enum('1','2') NOT NULL,
  `alert_newpayment` enum('1','2') NOT NULL,
  `alert_newbankpayment` enum('1','2') NOT NULL DEFAULT '1',
  `alert_serviceapialert` enum('1','2') NOT NULL,
  `alert_failorder` enum('1','2') NOT NULL,
  `admin_mail` varchar(225) NOT NULL,
  `resetpass_page` enum('1','2') NOT NULL,
  `resetpass_email` enum('1','2') NOT NULL,
  `site_maintenance` enum('1','2') NOT NULL DEFAULT '2',
  `site_frozen` int(11) NOT NULL DEFAULT 1,
  `sms_provider` varchar(225) NOT NULL,
  `sms_title` varchar(225) NOT NULL,
  `sms_user` varchar(225) NOT NULL,
  `sms_pass` varchar(225) NOT NULL,
  `admin_telephone` varchar(225) NOT NULL,
  `resetpass_sms` enum('1','2') NOT NULL,
  `panel_selling` int(11) NOT NULL,
  `panel_price` int(11) NOT NULL,
  `free_balance` int(11) NOT NULL,
  `free_amount` int(11) NOT NULL,
  `referral` enum('1','2') NOT NULL DEFAULT '1',
  `ref_bonus` int(11) NOT NULL,
  `ref_max` int(11) NOT NULL,
  `ref_type` enum('0','1') NOT NULL DEFAULT '0',
  `cache` int(11) NOT NULL,
  `cache_time` int(11) NOT NULL,
  `guard_system_status` int(11) NOT NULL,
  `guard_services_status` int(11) NOT NULL,
  `guard_services_type` int(11) NOT NULL,
  `guard_notify_status` int(11) NOT NULL,
  `guard_notify_type` int(11) NOT NULL,
  `guard_roles_status` int(11) NOT NULL,
  `guard_roles_type` int(11) NOT NULL,
  `guard_apikey_type` int(11) NOT NULL,
  `neworder_terms` int(11) NOT NULL,
  `guard_cron_system` int(11) NOT NULL DEFAULT 1,
  `secret_key` varchar(225) NOT NULL,
  `avarage` int(11) NOT NULL,
  `sms_verify` int(11) NOT NULL DEFAULT 1,
  `mail_verify` int(11) NOT NULL DEFAULT 1,
  `ser_sync` int(11) NOT NULL,
  `auto_refill` varchar(225) DEFAULT NULL,
  `fundstransfer_fees` varchar(10) NOT NULL,
  `panner_confirmation` enum('1','2') NOT NULL DEFAULT '1' COMMENT '1 -> ON, 2 -> NO',
  `banner_text_ar` text DEFAULT NULL,
  `banner_text_en` text DEFAULT NULL,
  `banner_url` text DEFAULT NULL,
  `notifacon_popup` enum('1','2') NOT NULL DEFAULT '1',
  `notifications_message` varchar(225) NOT NULL,
  `notifications_url` varchar(225) NOT NULL,
  `notifications_url_text` varchar(225) NOT NULL,
  `enable_transfer_funds` int(11) NOT NULL DEFAULT 1,
  `music_url` text DEFAULT NULL,
  `demo_mode` int(11) NOT NULL DEFAULT 0,
  `otp` int(111) NOT NULL,
  `google` int(111) NOT NULL,
  `gkey` longtext NOT NULL,
  `gsecret` longtext NOT NULL,
  `fake_order_service_enabled` int(111) NOT NULL,
  `fake_order_max` double NOT NULL,
  `min` double NOT NULL,
  `cr_onn` int(111) NOT NULL,
  `coupon_code` int(11) NOT NULL DEFAULT 1,
  `telegram_bot` int(11) NOT NULL DEFAULT 1,
  `telegram_token` longtext NOT NULL,
  `telegram_userid` longtext NOT NULL,
  `panel_ns1` varchar(255) NOT NULL DEFAULT 'ns1.smmdark.com', 
  `panel_ns2` varchar(255) NOT NULL DEFAULT 'ns2.smmdark.com',
  `module_rashkbot` int(11) NOT NULL DEFAULT 1,
  `module_rashkbot_token` varchar(255) NOT NULL DEFAULT 'bot telegram token',
  `module_rashkbot_id` varchar(255) NOT NULL DEFAULT 'user admin id',
  `orders_dublicate` int(11) NOT NULL DEFAULT 2,
  `restrict_email` int(11) NOT NULL DEFAULT 2,
  `spam_activity` int(11) NOT NULL DEFAULT 1,
  `spam_activity_action` varchar(255) NOT NULL DEFAULT 'block-remove',
  `protect_balance` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
INSERT INTO `settings` VALUES (1,'4.6','images/a4f23670e1833f3fdb077ca70bbd5d66.png','smmdark ','smmdark','Start Your own SMM Business, Give your customers an easy-to-use website where they will place thousands of orders.','smmdark  Panel is the Cheapest Perfect SMM Panel Provider','1','','ar','Clementine',-28800,1,'2','2','2','CHANGE_ME','CHANGE_ME','','','2','2',2,'1','2','1',1,1,'no-replay@example.com','CHANGE_ME','example.com','587','tls','2','2','2','2','2','2','2','2','admin@example.com','2','2','2',1,'recvsms','','','','','1',2,6,1,10,'2',0,5,'0',2,1,1,1,1,1,2,1,1,2,2,1,'',2,1,1,1,'2','1','2','','','','','','','',2,'',2,1,2,'CHANGE_ME','CHANGE_ME',1,3,1,2,2,1,'','','ns1.smmdark.com','ns2.smmdark.com',1,'bot telegram token','admin user id',2,2,1,'block-remove');
-- SEPARATOR --
DROP TABLE IF EXISTS `tasks`;
-- SEPARATOR --
CREATE TABLE `tasks` (
  `task_id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `task_type` varchar(225) DEFAULT NULL,
  `task_status` varchar(225) DEFAULT 'pending',
  `task_date` datetime DEFAULT NULL,
  `refill_orderid` varchar(225) DEFAULT NULL,
  `res` mediumtext NOT NULL,
  `check_refill_status` int(111) NOT NULL DEFAULT 2,
  PRIMARY KEY (`task_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `themes`;
-- SEPARATOR --
CREATE TABLE `themes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `theme_name` text NOT NULL,
  `theme_dirname` text NOT NULL,
  `theme_extras` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
INSERT INTO `themes` (`id`, `theme_name`, `theme_dirname`, `theme_extras`) VALUES
(1, 'Amazing', 'Amazing', '{\"stylesheets\":[\"css/panel/azamzing/bootstrap.css\",\"css/panel/azamzing/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/azamzing/script.js\",\"js/main.js\",\"js/panel/azamzing/bootstrap.js\",\"js/panel/azamzing/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(2, 'smmgenie', 'smmgenie', '{\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/smmgenie/script.js\",\"js/main.js\",\"js/panel/smmgenie/bootstrap.js\",\"js/panel/smmgenie/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(3, 'cerulean', 'cerulean', '{\"stylesheets\":[\"css/panel/cerulean/bootstrap.css\",\"css/panel/cerulean/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/cerulean/script.js\",\"js/main.js\",\"js/panel/cerulean/bootstrap.js\",\"js/panel/cerulean/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(4, 'Simplify-Dark', 'Simplify-Dark', '{\"stylesheets\":[\"css/panel/Simplify-Dark/bootstrap.css\",\"css/panel/Simplify-Dark/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/Simplify-Dark/script.js\",\"js/main.js\",\"js/panel/Simplify-Dark/bootstrap.js\",\"js/panel/Simplify-Dark/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(5, 'ADCerulean', 'ADCerulean', '{\"stylesheets\":[\"css/panel/AD Cerulean/style.css\",\"css/panel/AD Cerulean/style2.css\",\"css/panel/AD Cerulean/bootstrap.css\",\"css/panel/AD Cerulean/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/AD Cerulean/script.js\",\"js/main.js\",\"js/panel/AD Cerulean/bootstrap.js\",\"js/panel/AD Cerulean/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(6, 'Clementine', 'Clementine', '{\"stylesheets\":[\"css/panel/Clementine/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/clementine/script.js\",\"js/main.js\",\"js/panel/clementine/bootstrap.js\",\"js/panel/clementine/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(7, 'Super-Rental', 'Super-Rental', '{\"stylesheets\":[\"css/panel/Super Rental/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/super rental/script.js\",\"js/main.js\",\"js/panel/super rental/bootstrap.js\",\"js/panel/super rental/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(8, 'Simplify', 'Simplify', '{\"stylesheets\":[\"css/panel/Simplify/bootstrap.css\",\"css/panel/Simplify/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/Simplify/script.js\",\"js/main.js\",\"js/panel/Simplify/bootstrap.js\",\"js/panel/Simplify/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(9, 'owlet', 'owlet', '{\"stylesheets\":[\"css/panel/owlet/style.css\",\"css/panel/owlet/style2.css\",\"css/panel/owlet/bootstrap.css\",\"css/panel/owlet/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/owlet/script.js\",\"js/main.js\",\"js/panel/owlet/bootstrap.js\",\"js/panel/owlet/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(10, 'yeti', 'yeti', '{\"stylesheets\":[\"css/panel/yeti/bootstrap.css\",\"css/panel/yeti/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/yeti/script.js\",\"js/main.js\",\"js/panel/yeti/bootstrap.js\",\"js/panel/yeti/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(11, 'smmfollow', 'smmfollow', '{\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/smmfollows/script.js\",\"js/main.js\",\"js/panel/smmfollows/bootstrap.js\",\"js/panel/smmfollows/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(12, 'Amazing Dark', 'Amazing-Dark', '{\"stylesheets\":[\"css/panel/Amazingsmm Dark/bootstrap.css\",\"css/panel/Amazingsmm Dark/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/azamzing/script.js\",\"js/main.js\",\"js/panel/azamzing/bootstrap.js\",\"js/panel/azamzing/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(13, 'sfg', 'sfg', '{\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/smmgenie/script.js\",\"js/main.js\",\"js/panel/smmgenie/bootstrap.js\",\"js/panel/smmgenie/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(14, 'SMMZONI', 'SMMZONI', '{\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/SMMZONI/script.js\",\"js/main.js\",\"js/panel/SMMZONI/bootstrap.js\",\"js/panel/SMMZONI/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(15, 'Simplify-Blue\r\n', 'Simplify-Blue', '{\"stylesheets\":[\"css/panel/Simplify-Blue/bootstrap.css\",\"css/panel/Simplify-Blue/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/Simplify-Blue/script.js\",\"js/main.js\",\"js/panel/Simplify-Blue/bootstrap.js\",\"js/panel/Simplify-Blue/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(17, 'Enternity-Black', 'Enternity-Black', '{\"stylesheets\":[\"css/panel/Enternity-Black/bootstrap.css\",\"css/panel/Enternity-Black/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/Simplify/script.js\",\"js/main.js\",\"js/panel/Simplify/bootstrap.js\",\"js/panel/Simplify/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(26, 'Nice', 'nice', '{\"stylesheets\":[\"css/panel/nice/bootstrap.css\",\"css/panel/nice/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/nice/script.js\",\"js/panel/nice/main.js?n=545658\",\"js/panel/nice/bootstrap.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}\n'),
(28, 'united', 'united', '{\"stylesheets\":[\"css/panel/united/bootstrap.css\",\"css/panel/united/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/united/script.js\",\"js/main.js\",\"js/panel/united/bootstrap.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(29, 'smmspot', 'smmspot', '{\"stylesheets\":[\"css/panel/smmspot/bootstrap.css\",\"css/panel/smmspot/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/smmspot/script.js\",\"js/panel/smmspot/main.js?n=545658\",\"js/panel/smmspot/bootstrap.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}\n'),
(31, '1xpanel', '1xpanel', '{\"stylesheets\":[\"css/panel/1xpanel/bootstrap.css\",\"css/panel/1xpanel/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/1xpanel/script.js\",\"js/main.js\",\"js/panel/1xpanel/bootstrap.js\",\"js/panel/1xpanel/main.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(32, 'Light Blue', 'lightblue', '{\"stylesheets\":[\"css/panel/lightblue/bootstrap.css\",\"css/panel/lightblue/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/lightblue/script.js\",\"js/main.js\",\"js/panel/lightblue/bootstrap.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(33, 'Superhero', 'superhero', '{\"stylesheets\":[\"css/panel/superhero/bootstrap.css\",\"css/panel/superhero/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/superhero/script.js\",\"js/main.js\",\"js/panel/superhero/bootstrap.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(34, 'Spacelab', 'spacelab', '{\"stylesheets\":[\"css/panel/spacelab/bootstrap.css\",\"css/panel/spacelab/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/spacelab/script.js\",\"js/main.js\",\"js/panel/spacelab/bootstrap.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(35, 'Solar', 'solar', '{\"stylesheets\":[\"css/panel/solar/bootstrap.css\",\"css/panel/solar/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/solar/script.js\",\"js/main.js\",\"js/panel/solar/bootstrap.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(36, 'Sandstone', 'sandstone', '{\"stylesheets\":[\"css/panel/sandstone/bootstrap.css\",\"css/panel/sandstone/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/sandstone/script.js\",\"js/main.js\",\"js/panel/sandstone/bootstrap.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(37, 'Flatly', 'flatly', '{\"stylesheets\":[\"css/panel/flatly/bootstrap.css\",\"css/panel/flatly/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/flatly/script.js\",\"js/main.js\",\"js/panel/flatly/bootstrap.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}'),
(38, 'smmspotblue', 'smmspotblue', '{\"stylesheets\":[\"css/panel/smmspotblue/bootstrap.css\",\"css/panel/smmspotblue/style.css\",\"js\\/datepicker\\/css\\/bootstrap-datepicker3.min.css\",\"https:\\/\\/cdn.mypanel.link\\/css\\/font-awesome\\/css\\/all.min.css\"],\"scripts\":[\"https:\\/\\/cdnjs.cloudflare.com\\/ajax\\/libs\\/jquery\\/1.12.4\\/jquery.min.js\",\"js/panel/smmspotblue/script.js\",\"js/panel/smmspotblue/main.js?n=545658\",\"js/panel/smmspotblue/bootstrap.js\",\"js\\/datepicker\\/js\\/bootstrap-datepicker.min.js\",\"js\\/datepicker\\/locales\\/bootstrap-datepicker.tr.min.js\"]}\n');
-- SEPARATOR --
DROP TABLE IF EXISTS `ticket_reply`;
-- SEPARATOR --
CREATE TABLE `ticket_reply` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ticket_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `support_team` varchar(225) NOT NULL,
  `time` datetime NOT NULL,
  `support` enum('1','2') NOT NULL DEFAULT '1',
  `message` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `ticket_subjects`;
-- SEPARATOR --
CREATE TABLE `ticket_subjects` (
  `subject_id` int(11) NOT NULL AUTO_INCREMENT,
  `subject` varchar(225) NOT NULL,
  `content` text DEFAULT NULL,
  `auto_reply` enum('0','1') NOT NULL DEFAULT '0',
  PRIMARY KEY (`subject_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin ROW_FORMAT=COMPACT;
-- SEPARATOR --
DROP TABLE IF EXISTS `tickets`;
-- SEPARATOR --
CREATE TABLE `tickets` (
  `ticket_id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `subject` varchar(225) NOT NULL,
  `time` datetime NOT NULL,
  `lastupdate_time` datetime NOT NULL,
  `client_new` enum('1','2') NOT NULL DEFAULT '2',
  `status` enum('pending','answered','closed') NOT NULL DEFAULT 'pending',
  `support_new` enum('1','2') NOT NULL DEFAULT '1',
  `canmessage` enum('1','2') NOT NULL DEFAULT '2',
  PRIMARY KEY (`ticket_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
-- SEPARATOR --
DROP TABLE IF EXISTS `verify_log`;
-- SEPARATOR --
CREATE TABLE `verify_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `token` varchar(225) NOT NULL,
  `type` int(11) NOT NULL,
  `verify` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;