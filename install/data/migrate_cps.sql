-- CPS淘宝客/京东联盟变现分组 - 数据库迁移脚本
-- 为 lylme_links 和 lylme_apply 表新增CPS相关字段

-- 为 lylme_links 表新增CPS字段
ALTER TABLE `lylme_links`
  ADD COLUMN `cps_platform` varchar(20) DEFAULT NULL COMMENT 'CPS平台类型(taobao/jd/pdd/other)',
  ADD COLUMN `cps_product_img` text DEFAULT NULL COMMENT '商品/产品图片URL',
  ADD COLUMN `cps_original_price` varchar(20) DEFAULT NULL COMMENT '原价',
  ADD COLUMN `cps_coupon_price` varchar(20) DEFAULT NULL COMMENT '券后价',
  ADD COLUMN `cps_coupon_amount` varchar(20) DEFAULT NULL COMMENT '优惠券金额',
  ADD COLUMN `cps_commission` varchar(20) DEFAULT NULL COMMENT '佣金比例',
  ADD COLUMN `cps_promo_url` varchar(500) DEFAULT NULL COMMENT 'CPS推广链接(带追踪参数)';

-- 为 lylme_apply 表新增CPS字段
ALTER TABLE `lylme_apply`
  ADD COLUMN `cps_platform` varchar(20) DEFAULT NULL COMMENT 'CPS平台类型(taobao/jd/pdd/other)',
  ADD COLUMN `cps_product_img` text DEFAULT NULL COMMENT '商品/产品图片URL',
  ADD COLUMN `cps_original_price` varchar(20) DEFAULT NULL COMMENT '原价',
  ADD COLUMN `cps_coupon_price` varchar(20) DEFAULT NULL COMMENT '券后价',
  ADD COLUMN `cps_coupon_amount` varchar(20) DEFAULT NULL COMMENT '优惠券金额',
  ADD COLUMN `cps_commission` varchar(20) DEFAULT NULL COMMENT '佣金比例',
  ADD COLUMN `cps_promo_url` varchar(500) DEFAULT NULL COMMENT 'CPS推广链接(带追踪参数)';
