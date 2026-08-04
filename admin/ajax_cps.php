<?php
/**
 * 淘宝客素材 AJAX 处理
 */
header('Content-Type: application/json; charset=utf-8');
require_once("../include/common.php");
require_once("../include/member.php");

if (!isset($islogin) || $islogin !== 1) {
    exit(json_encode(array('code' => 403, 'msg' => '未登录')));
}

$submit = isset($_GET['submit']) ? $_GET['submit'] : '';

switch ($submit) {
    case 'add':
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
        $url = isset($_POST['url']) ? trim($_POST['url']) : '';
        $group_id = isset($_POST['group_id']) ? intval($_POST['group_id']) : 0;
        $cps_platform = isset($_POST['cps_platform']) ? trim($_POST['cps_platform']) : '';
        $cps_product_img = isset($_POST['cps_product_img']) ? trim($_POST['cps_product_img']) : '';
        $cps_original_price = isset($_POST['cps_original_price']) ? trim($_POST['cps_original_price']) : '';
        $cps_coupon_price = isset($_POST['cps_coupon_price']) ? trim($_POST['cps_coupon_price']) : '';
        $cps_coupon_amount = isset($_POST['cps_coupon_amount']) ? trim($_POST['cps_coupon_amount']) : '';
        $cps_commission = isset($_POST['cps_commission']) ? trim($_POST['cps_commission']) : '';
        $cps_promo_url = isset($_POST['cps_promo_url']) ? trim($_POST['cps_promo_url']) : '';

        if (empty($name) || empty($cps_product_img) || empty($cps_promo_url)) {
            exit(json_encode(array('code' => 400, 'msg' => '商品名称、商品图片和推广链接不能为空')));
        }

        if ($group_id <= 0) {
            exit(json_encode(array('code' => 400, 'msg' => 'CPS分组不存在')));
        }

        // 获取当前最大排序值
        $max_order = $DB->count("SELECT MAX(`link_order`) FROM `lylme_links` WHERE `group_id` = {$group_id}");
        $link_order = $max_order + 1;

        $sql = "INSERT INTO `lylme_links` 
                (`id`, `name`, `group_id`, `url`, `icon`, `link_desc`, `link_order`, `link_status`, 
                 `cps_platform`, `cps_product_img`, `cps_original_price`, `cps_coupon_price`, `cps_coupon_amount`, `cps_commission`, `cps_promo_url`) 
                VALUES (NULL, '{$name}', '{$group_id}', '{$url}', '{$cps_product_img}', '', '{$link_order}', 1, 
                        '{$cps_platform}', '{$cps_product_img}', '{$cps_original_price}', '{$cps_coupon_price}', '{$cps_coupon_amount}', '{$cps_commission}', '{$cps_promo_url}')";

        if ($DB->query($sql)) {
            exit(json_encode(array('code' => 200, 'msg' => '素材添加成功')));
        } else {
            exit(json_encode(array('code' => 500, 'msg' => '添加失败：' . $DB->error())));
        }
        break;

    case 'del':
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        if ($id <= 0) {
            exit(json_encode(array('code' => 400, 'msg' => '参数错误')));
        }

        // 验证是否属于CPS分组
        $link = $DB->fetch($DB->query("SELECT * FROM `lylme_links` WHERE `id` = {$id} LIMIT 1"));
        if (!$link) {
            exit(json_encode(array('code' => 404, 'msg' => '素材不存在')));
        }

        $cps_keywords = ['CPS', '淘宝客', '京东', '推广', '佣金', '返利'];
        $is_cps = false;
        $group = $DB->fetch($DB->query("SELECT * FROM `lylme_groups` WHERE `group_id` = {$link['group_id']} LIMIT 1"));
        if ($group) {
            foreach ($cps_keywords as $kw) {
                if (strpos($group['group_name'], $kw) !== false) {
                    $is_cps = true;
                    break;
                }
            }
        }

        if (!$is_cps) {
            exit(json_encode(array('code' => 400, 'msg' => '该链接不属于CPS分组，无法从此页面删除')));
        }

        if ($DB->query("DELETE FROM `lylme_links` WHERE `id` = {$id}")) {
            exit(json_encode(array('code' => 200, 'msg' => '删除成功')));
        } else {
            exit(json_encode(array('code' => 500, 'msg' => '删除失败')));
        }
        break;

    default:
        exit(json_encode(array('code' => 400, 'msg' => '未知操作')));
}
?>
