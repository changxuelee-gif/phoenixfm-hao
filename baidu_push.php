<?php
/**
 * 百度主动推送脚本
 * 每天推送最新10条链接到百度，加快收录
 * 
 * 使用方式：
 * 1. 浏览器访问：https://hao.phoenixfm.cn/baidu_push.php
 * 2. 或添加定时任务：curl https://hao.phoenixfm.cn/baidu_push.php
 * 
 * 百度限制：每天最多推送10条
 */

// 引入公共文件
require_once __DIR__ . '/include/common.php';

// 百度推送配置
$BAIDU_TOKEN = 'pj7Z1noHFwKqQ2AJ';  // 百度站长平台 token
$BAIDU_SITE  = 'https://hao.phoenixfm.cn'; // 你的网站地址
$PUSH_LIMIT  = 10;  // 每次推送条数（百度限制每天10条）

// 获取推送记录文件路径
$logFile = __DIR__ . '/cache/baidu_push_log.json';

// 检查今天是否已经推送过
$today = date('Y-m-d');
$pushedToday = false;
$pushLog = [];

if (file_exists($logFile)) {
    $pushLog = json_decode(file_get_contents($logFile), true) ?: [];
    if (isset($pushLog['last_push_date']) && $pushLog['last_push_date'] === $today) {
        $pushedToday = true;
    }
}

if ($pushedToday) {
    header('Content-Type: text/html; charset=utf-8');
    echo "<h2>百度推送 - 今日已推送</h2>";
    echo "<p>今天（{$today}）已经推送过 {$pushLog['last_push_count']} 条链接，百度每天限制10条，明天再来。</p>";
    echo "<p>上次推送时间：" . ($pushLog['last_push_time'] ?? '') . "</p>";
    echo "<p>上次推送结果：" . ($pushLog['last_push_result'] ?? '') . "</p>";
    exit;
}

// 获取网站基础URL
function getSiteUrl()
{
    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'hao.phoenixfm.cn';
    return $protocol . '://' . $host;
}

$siteUrl = getSiteUrl();

// 查询最新的链接（按ID倒序，取最新N条）
$urls = [];

// 1. 首页
$urls[] = $siteUrl . '/';

// 2. 申请收录页
$urls[] = $siteUrl . '/apply';

// 3. 关于页面
$urls[] = $siteUrl . '/about';

// 4. 最新的详情页链接
$sites = $DB->query("SELECT `id` FROM `lylme_links` WHERE `link_pwd` = 0 ORDER BY `id` DESC LIMIT " . ($PUSH_LIMIT - 3));
if ($sites) {
    while ($site = $DB->fetch($sites)) {
        $urls[] = $siteUrl . '/site-' . $site['id'] . '.html';
    }
}

// 确保不超过限制
$urls = array_slice($urls, 0, $PUSH_LIMIT);

if (empty($urls)) {
    echo "没有需要推送的链接";
    exit;
}

// 调用百度推送API
$api = 'http://data.zz.baidu.com/urls?site=' . $BAIDU_SITE . '&token=' . $BAIDU_TOKEN;
$ch = curl_init();
$options = array(
    CURLOPT_URL => $api,
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POSTFIELDS => implode("\n", $urls),
    CURLOPT_HTTPHEADER => array('Content-Type: text/plain'),
    CURLOPT_TIMEOUT => 10,
);
curl_setopt_array($ch, $options);
$result = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// 记录推送日志
$pushLog = [
    'last_push_date' => $today,
    'last_push_time' => date('Y-m-d H:i:s'),
    'last_push_count' => count($urls),
    'last_push_result' => $result,
    'last_push_urls' => $urls,
    'http_code' => $httpCode,
];

// 确保缓存目录存在
$cacheDir = __DIR__ . '/cache';
if (!is_dir($cacheDir)) {
    @mkdir($cacheDir, 0755, true);
}

file_put_contents($logFile, json_encode($pushLog, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

// 输出结果
header('Content-Type: text/html; charset=utf-8');
echo "<h2>百度主动推送结果</h2>";
echo "<p>推送时间：" . date('Y-m-d H:i:s') . "</p>";
echo "<p>推送条数：" . count($urls) . "</p>";
echo "<p>HTTP状态码：{$httpCode}</p>";
echo "<h3>百度返回：</h3>";
echo "<pre>" . htmlspecialchars($result) . "</pre>";

// 解析返回结果
$resultData = json_decode($result, true);
if ($resultData) {
    if (isset($resultData['success'])) {
        echo "<p style='color:green'>成功推送 {$resultData['success']} 条</p>";
    }
    if (isset($resultData['remain'])) {
        echo "<p>今日剩余推送额度：{$resultData['remain']} 条</p>";
    }
    if (isset($resultData['error'])) {
        echo "<p style='color:red'>错误代码：{$resultData['error']}</p>";
        echo "<p style='color:red'>错误信息：{$resultData['message']}</p>";
    }
}

echo "<h3>推送的链接：</h3><ul>";
foreach ($urls as $url) {
    echo "<li>" . htmlspecialchars($url) . "</li>";
}
echo "</ul>";
