<!DOCTYPE html>

<html lang="zh-CN">

<head>
	<meta charset="utf-8" />
	<meta name="renderer" content="webkit|ie-comp|ie-stand">
	<meta http-equiv="X-UA-Compatible" content="IE=Edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, user-scalable=no">
	<meta name="applicable-device" content="pc,mobile">
	<meta name="author" content="凤栖导航" />
	<?php
	// SEO: 动态生成首页标题，包含核心关键词
	$seo_title = isset($conf['title']) ? $conf['title'] : '凤栖导航';
	if (strpos($seo_title, '导航') === false) {
		$seo_title .= ' - 网址导航|AI工具导航|实用网站大全';
	}
	?>
	<title><?php echo $seo_title ?></title>
	<meta name="keywords" content="<?php echo isset($conf['keywords']) ? $conf['keywords'] : '网址导航,AI工具导航,实用工具导航,免费网站大全,凤栖导航' ?>" />
	<meta name="description" content="<?php echo isset($conf['description']) ? $conf['description'] : '凤栖导航致力于打造一个简洁、纯净、无广告的上网导航入口，精心挑选并沉淀最具价值的互联网链接，涵盖AI工具、实用工具、开发技术、设计视觉、学习教育等分类，提供极简而不简单的导航体验。' ?>" />
	<link rel="canonical" href="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'hao.phoenixfm.cn') . '/' ?>" />
	<link rel="icon" href="<?php echo $conf['logo'] ?>" type="image/x-icon">
	<!-- Open Graph / 社交分享 -->
	<meta property="og:type" content="website" />
	<meta property="og:title" content="<?php echo $seo_title ?>" />
	<meta property="og:description" content="<?php echo isset($conf['description']) ? $conf['description'] : '凤栖导航 - 简洁纯净无广告的上网导航入口' ?>" />
	<meta property="og:url" content="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'hao.phoenixfm.cn') . '/' ?>" />
	<meta property="og:site_name" content="凤栖导航" />
	<meta property="og:image" content="<?php echo isset($conf['logo']) ? $conf['logo'] : '' ?>" />
	<!-- 结构化数据 JSON-LD -->
	<script type="application/ld+json">
	{
		"@context": "https://schema.org",
		"@type": "WebSite",
		"name": "凤栖导航",
		"url": "<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'hao.phoenixfm.cn') . '/' ?>",
		"description": "<?php echo isset($conf['description']) ? addslashes($conf['description']) : '凤栖导航 - 简洁纯净无广告的上网导航入口' ?>",
		"potentialAction": {
			"@type": "SearchAction",
			"target": "<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'hao.phoenixfm.cn') . '/?s={search_term_string}' ?>",
			"query-input": "required name=search_term_string"
		}
	}
	</script>
	<link rel="stylesheet" type="text/css" href="<?php echo $templatepath; ?>/css/style.css?v=20260803" />
	<meta name="lsvn" content="<?php echo base64_encode($conf['version']) ?>">
	<style>
		<?php
		if (!empty(theme_config('group_font_weight', ""))) {
			echo '.site-main .site-name{font-weight: ' . theme_config('group_font_weight', "normal") . '}';
		}
		if (!empty(theme_config('url_font_weight', ""))) {
			echo '.site-main .site-list .list p.name{font-weight: ' . theme_config('url_font_weight', "normal") . '}';
		}
		?>
	</style>
</head>

<body>
	<!--手机顶部 S-->
	<div class="m-header">
		<div class="logo">
			<a href="/" class="logo-link text-base">
				<?php
				if (theme_config('logo_show', "1") == '1') {
					echo '<img src="' . $conf['logo'] . '" class="hide-mb-sm">';
				}

				echo explode("-", $conf['title'])[0]; ?> </a>

		</div>
		<div class="navbar">
			<i class="iconfont icon-caidan"></i>
		</div>
		<div class="m-navlist-w">
			<div class="m-navlist">
				<?php
				//输出导航菜单
				$tagslists = $site->getTags();
				while ($taglists = $DB->fetch($tagslists)) {
					echo '<a href="' . $taglists["tag_link"] . '" class="list catlist"';
					if ($taglists["tag_target"] == 1) {
						echo ' target="_blank"';
					}
					echo '><b>' . $taglists["tag_name"] . '</b></a>';
				}
				?>
			</div>
		</div>
	</div>
	<!--手机顶部 E-->
	<!--左侧分类栏 S-->
	<div class="index-nav">
		<div class="logo">
			<a href="/" class="logo-link text-base">
				<?php
				if (theme_config('logo_show', "1") == '1') {
					echo '<img src="' . $conf['logo'] . '" class="hide-mb-sm">';
				}

				echo explode("-", $conf['title'])[0]; ?> </a>
		</div>
		<div class="type-list">
			<?php
			$tagslists = $site->getTags();
			while ($taglists = $DB->fetch($tagslists)) {
				echo '
<div class="list">
	<a href="' . $taglists["tag_link"] . '" class="list catlist"';
				if ($taglists["tag_target"] == 1) {
					echo ' target="_blank"';
				}
				echo '><i class="iconfont icon-charulianjie"></i>' . $taglists["tag_name"] . '</a>	</div> ';
			}
			?>
			<p style="margin: 10px;color: #000;font-weight: bold;font-size:16px">分组</p>
			<?php

			$groups = $site->getGroups();
			while ($group = $DB->fetch($groups)) {
				echo '<div class="list">
	<a href="#category-' . $group["group_id"] . '" class="list catlist">
							'  . $group["group_name"] . '</a>
							</div>';
			}
			?>
		</div>
	</div>
	<!--左侧分类栏 E-->
	<!--中间主体 S-->
	<div class="index-main">
	    <div class="_3c1mm7avcfg"></div>
    <script type="text/javascript"> 
        (window.slotbydup = window.slotbydup || []).push({
            id: "u6998311",
            container: "_3c1mm7avcfg",
            async: true
        });
    </script>
    <!-- 多条广告如下脚本只需引入一次 -->
    <script type="text/javascript" src="//cpro.baidustatic.com/cpro/ui/cm.js" async="async" defer="defer" >
    </script>
		<!--搜索 S-->
		<div class="search-main-w">
			<div class="date-main" <?php if (background()) {
										echo 'style="background-image: url(' . background() . ')"';
									} ?>>
				<time class="times" id="nowTime"></time>
				<span class="dates" id="nowYmd"></span>
				<div class="list">
					<span class="lunars" id="nowLunar">
					</span>
					<span class="weeks" id="nowWeek"></span>
				</div>
			</div>
		</div>
        
    
    
		<div class="search-main">
			<div class="search-input">
				<input type="text" class="kw" name="search" id="search" value="" class="kw" placeholder="请输入搜索内容" autocomplete="off" />
				<!--<button class="search-bendi"><i class="iconfont icon-sousuo"></i></button>-->
			</div>
			<div class="search-btnlist">
				<?php
				$soulists = $site->getSou();
				while ($soulist = $DB->fetch($soulists)) {
					if ($soulist["sou_st"] == 1) {
						if (!$fso = isset($fso) ? $fso : false) {
							echo '<button class="search-btn" data-url="';
							if (checkmobile() && $soulist["sou_waplink"] != null) {
								echo $soulist["sou_waplink"];
							} else {
								echo $soulist["sou_link"];
							}
							echo '">' . $soulist["sou_icon"] . $soulist["sou_name"] . '</button>
						<button class="search-change"><i class="iconfont icon-xiangxia"></i></button>
						<div class="search-lists hide">  
						 ';
							$fso = true;
						}
						echo '	<div class="list" data-url="';
						if (checkmobile() && $soulist["sou_waplink"] != null) {
							echo $soulist["sou_waplink"];
						} else {
							echo $soulist["sou_link"];
						}
						echo '">' . $soulist["sou_icon"] . $soulist["sou_name"] . '
							</div>';
					}
				}
				?>

				<div class="list kongs"></div>
			</div>

		</div>

		<ul id="word" style="display:none">
		</ul>
	</div>
	<div class="search">
		<div class="list">
			<input type="text" name="search" id="search" value="" class="kw" placeholder="请输入搜索内容" autocomplete="off" />
			<button><i class="iconfont icon-sousuo"></i></button>
		</div>
	</div>
	<!--搜索 E-->


	<div class="site-main">
		<?php

		if ($conf['yan'] == 'true') {
			echo '<p class="content">' . yan() . '</p>';
		}

		if (theme_config('lytoday', 0) == 1) {
			echo theme_config('lytodaycode');
		}
		include "list.php";
		if (theme_config('lytoday', 0) == 2) {
			echo theme_config('lytodaycode');
		}
		?>
	</div>

	</div>
	</div>
	<!--中间主体 E-->
	<!--底部版权 S-->
	<footer>
		<!--网站统计-->
		<?php if (!empty($conf['wztj'])) {
			echo '<p>' . $conf["wztj"] . '</p>';
		}
		?>
		<!--备案信息-->
		<?php
		if (!empty(theme_config('gonganbei', ""))) {

			preg_match_all('/\d+/', theme_config('gonganbei'), $gab);

			echo '<a class="icp" href="http://www.beian.gov.cn/portal/registerSystemInfo?recordcode=' . $gab[0][0] . '" target="_blank" rel="nofollow noopener">
		<img src="/assets/img/icp.png" alt="公安网备" width="11" height="11">&nbsp;' . theme_config('gonganbei') . ' </a>';
		}
		if (!empty($conf['icp'])) {
			echo '<a href="http://beian.miit.gov.cn/" rel="nofollow" class="icp nav-link" target="_blank" _mstmutation="1" _istranslated="1">' . $conf['icp'] . '</a>';
		}
		?>
		<p>Theme By <a href="https://gitee.com/baisucode/baisu-two" target="_blank">BaiSu</a>. <?php echo $conf['copyright'] ?></p>
	</footer>
	<!--底部版权 E-->
	<!--返回顶部 S-->
	<div class="tool-list">
		<div class="scroll_top list">
			<i class="iconfont icon-top"></i>
		</div>
	</div>
	<!--返回顶部 E-->

	<!--iconfont-->
	<link rel="stylesheet" type="text/css" href="//at.alicdn.com/t/font_3000268_oov6h4vru0h.css" />
	<script src="//at.alicdn.com/t/font_3000268_oov6h4vru0h.js" type="text/javascript" charset="utf-8"></script>
	<!--JS-->
	<script src="<?php echo $cdnpublic ?>/assets/js/jquery.min.js"></script>
	<script src="<?php echo $templatepath; ?>/js/holmes.js" type="text/javascript" charset="utf-8"></script>
	<script src="<?php echo $templatepath; ?>/js/lunar.js" type="text/javascript" charset="utf-8"></script>
	<script src="<?php echo $templatepath; ?>/js/common.js?v=20240414" type="text/javascript" charset="utf-8"></script>
	<script src="<?php echo $cdnpublic ?>/assets/js/svg.js"></script>
	<!-- 配料先知APP推广组件 - 开始 -->
  <style>
    /* 配料先知推广组件样式 */
    @keyframes plxz-float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-6px); }
    }
    @keyframes plxz-pulse-ring {
      0% { transform: scale(1); opacity: 0.6; }
      100% { transform: scale(1.5); opacity: 0; }
    }
    @keyframes plxz-slide-in {
      from { transform: translateX(110%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    @keyframes plxz-slide-out {
      from { transform: translateX(0); opacity: 1; }
      to { transform: translateX(110%); opacity: 0; }
    }
    @keyframes plxz-fade-in {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    /* 浮窗按钮 */
    #plxz-widget-btn {
      position: fixed;
      right: 24px;
      bottom: 80px;
      z-index: 99999;
      width: 56px;
      height: 56px;
      border-radius: 50%;
      background: linear-gradient(135deg, #22C55E, #16A34A);
      border: none;
      cursor: pointer;
      box-shadow: 0 4px 20px rgba(34, 197, 94, 0.4);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
      animation: plxz-float 3s ease-in-out infinite;
    }
    #plxz-widget-btn:hover {
      transform: scale(1.1);
      box-shadow: 0 6px 28px rgba(34, 197, 94, 0.55);
    }
    #plxz-widget-btn::before {
      content: '';
      position: absolute;
      width: 100%;
      height: 100%;
      border-radius: 50%;
      background: rgba(34, 197, 94, 0.3);
      animation: plxz-pulse-ring 2s ease-out infinite;
    }
    #plxz-widget-btn svg {
      width: 28px;
      height: 28px;
      fill: white;
      position: relative;
      z-index: 1;
    }

    /* 展开卡片 */
    #plxz-widget-card {
      position: fixed;
      right: 24px;
      bottom: 24px;
      z-index: 99999;
      width: 360px;
      max-width: calc(100vw - 48px);
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 12px 48px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(34, 197, 94, 0.1);
      overflow: hidden;
      display: none;
    }
    #plxz-widget-card.plxz-show {
      display: block;
      animation: plxz-slide-in 0.35s ease-out forwards;
    }
    #plxz-widget-card.plxz-hide {
      animation: plxz-slide-out 0.25s ease-in forwards;
    }

    /* 卡片头部 */
    .plxz-card-header {
      background: linear-gradient(135deg, #16A34A, #22C55E);
      padding: 20px;
      position: relative;
    }
    .plxz-card-header-top {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .plxz-app-icon {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      background: rgba(255,255,255,0.25);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .plxz-app-icon svg {
      width: 28px;
      height: 28px;
      fill: white;
    }
    .plxz-app-info h3 {
      margin: 0;
      color: #fff;
      font-size: 18px;
      font-weight: 700;
      letter-spacing: 0.5px;
    }
    .plxz-app-info p {
      margin: 4px 0 0;
      color: rgba(255,255,255,0.85);
      font-size: 12px;
    }
    .plxz-close-btn {
      position: absolute;
      top: 12px;
      right: 12px;
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: rgba(255,255,255,0.2);
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s;
    }
    .plxz-close-btn:hover {
      background: rgba(255,255,255,0.35);
    }
    .plxz-close-btn svg {
      width: 16px;
      height: 16px;
      stroke: white;
      stroke-width: 2.5;
      fill: none;
    }

    /* 功能亮点 */
    .plxz-card-body {
      padding: 16px 20px;
    }
    .plxz-features {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin: 0;
    }
    .plxz-feature-item {
      display: flex;
      align-items: flex-start;
      gap: 8px;
      padding: 10px;
      border-radius: 10px;
      background: #F0FDF4;
      transition: background 0.2s;
    }
    .plxz-feature-item:hover {
      background: #DCFCE7;
    }
    .plxz-feature-icon {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      font-size: 16px;
    }
    .plxz-feature-icon.green { background: #DCFCE7; }
    .plxz-feature-icon.orange { background: #FFF7ED; }
    .plxz-feature-icon.yellow { background: #FEF9C3; }
    .plxz-feature-icon.red { background: #FEE2E2; }
    .plxz-feature-text {
      flex: 1;
      min-width: 0;
    }
    .plxz-feature-text strong {
      display: block;
      font-size: 13px;
      color: #1A1A1A;
      font-weight: 600;
      line-height: 1.3;
    }
    .plxz-feature-text span {
      display: block;
      font-size: 11px;
      color: #6B7280;
      margin-top: 2px;
      line-height: 1.3;
    }

    /* 下载区域 */
    .plxz-card-footer {
      padding: 0 20px 20px;
    }
    .plxz-download-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      width: 100%;
      padding: 12px;
      border-radius: 12px;
      background: linear-gradient(135deg, #16A34A, #22C55E);
      color: white;
      font-size: 15px;
      font-weight: 600;
      border: none;
      cursor: pointer;
      transition: all 0.2s;
      text-decoration: none;
      box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
    }
    .plxz-download-btn:hover {
      box-shadow: 0 6px 20px rgba(34, 197, 94, 0.45);
      transform: translateY(-1px);
    }
    .plxz-download-btn svg {
      width: 20px;
      height: 20px;
      fill: white;
    }
    .plxz-web-link {
      display: block;
      text-align: center;
      margin-top: 10px;
      color: #16A34A;
      font-size: 13px;
      text-decoration: none;
      transition: color 0.2s;
    }
    .plxz-web-link:hover {
      color: #15803D;
      text-decoration: underline;
    }

    /* 底部提示 */
    .plxz-card-tip {
      padding: 8px 20px 12px;
      text-align: center;
      color: #9CA3AF;
      font-size: 11px;
    }

    /* 移动端适配 */
    @media (max-width: 480px) {
      #plxz-widget-btn {
        right: 16px;
        bottom: 60px;
        width: 50px;
        height: 50px;
      }
      #plxz-widget-card {
        right: 12px;
        bottom: 12px;
        left: 12px;
        width: auto;
        max-width: none;
      }
      .plxz-features {
        grid-template-columns: 1fr;
        gap: 8px;
      }
    }
  </style>

  <!-- 浮窗按钮 -->
  <button id="plxz-widget-btn" title="配料先知 - 智能配料识别">
    <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
  </button>

  <!-- 展开卡片 -->
  <div id="plxz-widget-card">
    <div class="plxz-card-header">
      <div class="plxz-card-header-top">
        <div class="plxz-app-icon">
          <svg viewBox="0 0 24 24"><path d="M17 1H7c-1.1 0-2 .9-2 2v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-2-2-2zm0 18H7V5h10v14zm-4.2-5.78v1.75l3.2-2.99L12.8 9v1.7c-3.18.48-4.45 2.32-4.8 4.52 1.37-1.84 3.09-2.53 4.8-3z"/></svg>
        </div>
        <div class="plxz-app-info">
          <h3>配料先知</h3>
          <p>智能识别 · 健康守护</p>
        </div>
      </div>
      <button class="plxz-close-btn" id="plxz-close-card">
        <svg viewBox="0 0 24 24"><line x1="6" y1="6" x2="18" y2="18"/><line x1="18" y1="6" x2="6" y2="18"/></svg>
      </button>
    </div>
    <div class="plxz-card-body">
      <div class="plxz-features">
        <div class="plxz-feature-item">
          <div class="plxz-feature-icon green">📸</div>
          <div class="plxz-feature-text">
            <strong>拍照识配料</strong>
            <span>一拍即知成分</span>
          </div>
        </div>
        <div class="plxz-feature-item">
          <div class="plxz-feature-icon orange">📊</div>
          <div class="plxz-feature-text">
            <strong>健康评分</strong>
            <span>多维度评估</span>
          </div>
        </div>
        <div class="plxz-feature-item">
          <div class="plxz-feature-icon yellow">👨‍👩‍👧</div>
          <div class="plxz-feature-text">
            <strong>家庭档案</strong>
            <span>守护全家人</span>
          </div>
        </div>
        <div class="plxz-feature-item">
          <div class="plxz-feature-icon red">⚠️</div>
          <div class="plxz-feature-text">
            <strong>风险预警</strong>
            <span>过敏原提醒</span>
          </div>
        </div>
      </div>
    </div>
    <div class="plxz-card-footer">
      <a href="https://p4.renbenzhihui.com/__UNI__5683C71_yyb_20260701163658.apk" class="plxz-download-btn" target="_blank">
        <svg viewBox="0 0 24 24"><path d="M17.523 2.078l-5.498-1.89a1.292 1.292 0 00-.85 0L5.677 2.078A1.292 1.292 0 004.8 3.27v6.3c0 3.555 2.662 6.882 4.81 8.835.592.54 1.52.54 2.112 0 2.148-1.953 4.81-5.28 4.81-8.835V3.27a1.292 1.292 0 00-.877-1.192zM12 15.933l-4-4h2.5V9h3v2.933H16l-4 4z"/></svg>
        Android 下载
      </a>
      <a href="https://plxz.tengxiangtech.com/" class="plxz-web-link" target="_blank">💻 在线使用 PC 网页版 →</a>
    </div>
    <div class="plxz-card-tip">一拍即知，配料全透明</div>
  </div>

  <script>
    (function() {
      var btn = document.getElementById('plxz-widget-btn');
      var card = document.getElementById('plxz-widget-card');
      var closeBtn = document.getElementById('plxz-close-card');
      var STORAGE_KEY = 'plxz_widget_closed';
      var isCardOpen = false;

      // 如果本次会话已关闭过，隐藏浮窗按钮
      if (sessionStorage.getItem(STORAGE_KEY)) {
        btn.style.display = 'none';
        card.style.display = 'none';
        return;
      }

      // 点击浮窗按钮 → 展开/收起卡片
      btn.addEventListener('click', function() {
        if (isCardOpen) {
          hideCard();
        } else {
          showCard();
        }
      });

      // 关闭按钮
      closeBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        hideCard(true);
      });

      function showCard() {
        isCardOpen = true;
        btn.style.animation = 'none';
        btn.style.transform = 'scale(0.9)';
        btn.style.opacity = '0.7';
        card.style.display = 'block';
        // 强制 reflow
        void card.offsetWidth;
        card.className = 'plxz-show';
      }

      function hideCard(saveSession) {
        isCardOpen = false;
        card.className = 'plxz-hide';
        btn.style.transform = 'scale(1)';
        btn.style.opacity = '1';
        btn.style.animation = 'plxz-float 3s ease-in-out infinite';
        setTimeout(function() {
          card.style.display = 'none';
        }, 250);
        if (saveSession) {
          sessionStorage.setItem(STORAGE_KEY, '1');
          // 3秒后重新显示浮窗按钮（用户可能改变主意）
          setTimeout(function() {
            btn.style.display = 'flex';
            sessionStorage.removeItem(STORAGE_KEY);
          }, 10000);
        }
      }

      // 点击卡片外部区域关闭
      document.addEventListener('click', function(e) {
        if (isCardOpen && !card.contains(e.target) && !btn.contains(e.target)) {
          hideCard(false);
        }
      });

      // 自动展开（延迟3秒，首次访问时）
      var autoShownKey = 'plxz_auto_shown';
      if (!sessionStorage.getItem(autoShownKey)) {
        setTimeout(function() {
          if (!isCardOpen) {
            showCard();
            sessionStorage.setItem(autoShownKey, '1');
          }
        }, 3000);
      }
    })();
  </script>
  <!-- 配料先知APP推广组件 - 结束 -->
</body>

</html>
<!--二开说明：-->
<!--1. 当前主题使用基于baisuTwo主题开发，作者：baisu-->
<!--2. 原项目地址https://gitee.com/baisucode/baisu-two-->
<!--3. 二开作者：六零-->
<!--4. 修改了适配LyLme Spage，修改了部分CSS，删除不适用与本项目的代码-->