# 凤栖导航

> 勿以恶小而为之，勿以善小而不为。惟贤惟德，能服于人。

**凤栖导航** 致力于打造一个简洁、纯净、无广告的上网导航入口，精心挑选并沉淀最具价值的互联网链接，提供极简而不简单的导航体验。

- 演示站点：[https://hao.phoenixfm.cn](https://hao.phoenixfm.cn)
- 基于 [六零导航页 (LyLme Spage)](https://github.com/LyLme/lylme_spage) 二次开发

## 功能特性

- 简洁高效的导航首页，支持多搜索引擎切换
- 多套主题模板，后台一键切换
- 分类管理链接，支持分组展示
- 用户可申请收录网站
- CPS 购物返利分组，边导航边省钱
- 支持密码保护分组（私密导航）
- 后台管理面板，可视化操作
- 支持 Bing 每日一图作为背景
- 内置 WAF 安全防护
- 响应式设计，移动端友好
- 支持 Docker 一键部署

## 分类预览

| 分类 | 说明 |
|------|------|
| 省钱购物返利 | 网购优惠券、返利平台合集 |
| 常用导航 | 日常高频使用网站 |
| AI工具与资源 | AI 聊天、绘图、写作等工具 |
| 实用工具 | 在线转换、查询等实用工具 |
| 开发技术 | 开发者常用文档、工具、社区 |
| 游戏娱乐 | 游戏、视频、音乐等娱乐网站 |
| 设计视觉 | 设计素材、灵感、配色工具 |
| 资讯媒体 | 新闻、资讯、自媒体平台 |
| 社交存储 | 社交网络、云存储服务 |
| 平台服务 | 各大互联网平台入口 |
| 生活服务 | 外卖、出行、生活类网站 |
| 学习教育 | 在线课程、学术资源 |
| 职场办公 | 办公工具、招聘、协作平台 |

## 快速开始

### 常规安装

1. 下载源码，上传到网站根目录并解压
2. 访问 `http://域名/install`，按提示配置数据库
3. 后台地址：`http://域名/admin`，默认账号密码：`admin` / `123456`

### Docker 部署

```bash
docker run -d -p 8080:80 \
  -v lylme_mysql:/var/lib/mysql \
  -v lylme_www:/var/www/html \
  --name fengqi-nav \
  lylme/lylme_spage
```

访问 `http://服务器IP:8080` 即可。

### 环境要求

- PHP >= 7.4
- MySQL >= 5.6
- Nginx / Apache

## 背景设置

**每日一图背景**：支持 Bing 每日一图自动缓存。

配置 `/assets/img/cron.php` 中的秘钥，添加每日定时任务：

```
GET http://域名/assets/img/cron.php
```

执行后图片自动保存到 `assets/img/background.jpg`，后台设置背景地址为 `./assets/img/background.jpg` 即可。

## 项目结构

```
├── admin/          # 后台管理
├── apply/          # 用户申请收录
├── assets/         # 静态资源（CSS/JS/图片）
├── cache/          # 页面缓存
├── include/        # 核心库文件
├── install/        # 安装程序
├── site/           # 站点地图 & SEO
├── template/       # 前端主题模板
│   ├── 5iux/       # 5iux 主题
│   ├── baisu/      # 白素主题
│   ├── dashlite/   # DashLite 主题
│   ├── default/    # 默认主题
│   ├── lylme/      # 六零主题
│   ├── page/       # 单页主题
│   ├── quality/    # 品质主题
│   └── quality6.0/ # 品质 6.0 主题
├── config.php      # 数据库配置（勿提交到 Git）
└── index.php       # 入口文件
```

## 安全说明

- `config.php` 包含数据库凭证，已加入 `.gitignore`，请勿上传到公开仓库
- 部署后请及时修改默认后台密码
- 建议开启 HTTPS

## 致谢

本项目基于以下开源项目开发：

- [六零导航页 (LyLme Spage)](https://github.com/LyLme/lylme_spage) - 基础框架
- [5iux](https://github.com/5iux) - 5iux 主题
- [Light Year Admin](https://gitee.com/yinqi/Light-Year-Admin-Template) - 后台模板
- [BaiSu Two](https://gitee.com/baisucode/baisu-two) - 白素主题

## License

Apache License 2.0
