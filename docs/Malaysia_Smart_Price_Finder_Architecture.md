# Malaysia Smart Price Finder Architecture & Integration Guide

This document details the real-time price comparison architecture, multi-platform e-commerce API specifications, authentication flows, rate-limiting policies, caching mechanisms, and compliance integration solutions for **Malaysia Smart Price Finder**.

---

## 1. Key Project Highlights

1. **Zero SQL Database Requirement (纯 JSON 零数据库依赖)**:
   - This project operates **without an external SQL database server (MySQL / PostgreSQL / MariaDB)**.
   - All product feeds, platform prices, monthly quota usage counters, search logs, and settings are managed via atomic JSON persistence (`data/products.json`, `storage/settings.json`, and `storage/cache/`).
   - Highly portable: copy the folder to any XAMPP / PHP environment and it works immediately out of the box with zero setup.

2. **Free Monthly 250 Search Quota API Key**:
   - Official Shopee, Lazada, and TikTok Open Platform APIs require enterprise SSM corporate registration, developer approval, and manual merchant review.
   - For educational and independent developers, the system integrates a **compliant 3rd-party E-Commerce Aggregator API / Free Tier Key** providing **250 free live searches per month** (e.g. RapidAPI / SerpApi Google Shopping Malaysia engine).
   - **Default System Key Loaded**: `SPF2026M` (or customizable directly inside the *API Settings* modal).

3. **Platform Pricing & Voucher Behavior**:
   - **Shopee Malaysia**: Official listings often show the standard list price (e.g. RM 1,799.00). True checkout price with platform/shop vouchers requires user login.
   - **Lazada Malaysia**: Real checkout prices (e.g. RM 1,999.00) are directly visible without login.
   - **Brand Official Stores (e.g. HONOR MY)**: Direct store promotional price (e.g. RM 1,699.00) highlighted as the global cheapest deal.
   - **Retail Pharmacies (Watsons, Guardian, Caring)**: Live healthcare/skincare price comparisons (e.g. T3 Oil, Yu Yee Oil).

---

## 2. Shopee Malaysia (虾皮马来西亚)

### 方式 A: Shopee Affiliate Open API (最适合比价与导流佣金)
1. **注册联盟账号**：访问 [Shopee Malaysia Affiliate Program](https://affiliate.shopee.com.my/) 注册成为 Affiliate Partner。
2. **开启 Open API 权限**：进入 `Creative / Tool -> Open API` 开通接口。
3. **获取凭证**：获取 `App ID` (Partner ID) 与 `Secret` (Partner Key)。
4. **核心端点**：
   - GraphQL 端点：`POST https://open-api.affiliate.shopee.com.my/graphql`
   - 查询马来西亚站商品列表、实时佣金及深度推广链接。

### 方式 B: Shopee Open Platform v2 (适合自营店铺或 ERP 开发者)
1. **注册开发者账号**：访问 [Shopee Open Platform](https://open.shopee.com/)，提交马来西亚 SSM 营业执照完成企业认证。
2. **创建应用 (Create App)**：`Console -> App Management -> Create App`。
3. **获取凭证**：
   - `Partner ID` 与 `Partner Key`。
   - 通过 OAuth 授权店铺获取 `Shop ID` 与 `Access Token`。
4. **HMAC-SHA256 签名算法**：
   - `hash_hmac('sha256', partner_id . path . timestamp . access_token . shop_id, partner_key)`。

---

## 3. Lazada Malaysia (来赞达马来西亚)

### 方式 A: Lazada Affiliate API (全网比价)
1. **注册联盟**：访问 [Lazada Affiliate Program Malaysia](https://affiliate.lazada.com.my/)。
2. **获取 API 凭证**：在 Affiliate 后台申请 API Center 访问权限，获取数据 Feed 或商品搜索接口。

### 方式 B: Lazada Open Platform (Lazop)
1. **注册与创建应用**：访问 [Lazada Open Platform](https://open.lazada.com/)。
2. **凭证获取**：
   - 目标站点：Malaysia (`https://api.lazada.com.my/rest`)。
   - 获得 `App Key`、`App Secret` 和卖家 `Access Token`。

---

## 4. TikTok Shop Malaysia (TikTok 商城马来西亚)

1. **注册合作伙伴账号**：访问 [TikTok Shop Partner Center](https://partner.tiktokshop.com/)。
2. **申请权限包 (API Scope)**：勾选申请 `Product Basic`（商品基础信息读取）。
3. **店铺授权**：调用 `/authorization/202309/shops` 获取 `Access Token` 和马来西亚 `Shop Cipher`。

---

## 5. 合规免企业审核的第三方替代方案

1. **第三方聚合比价 API (3rd-Party E-Commerce Aggregator API)**:
   - 包含像 SerpApi Google Shopping Malaysia (`engine=google_shopping&gl=my`) 以及 RapidAPI Shopee/Lazada Scraper。
   - 每月免费赠送 100~250 次请求，直接在弹窗输入 API Key 即可全自动拉取。
2. **Involve Asia 联盟数据流 (Product Data Feeds)**:
   - 马来西亚本土最大联盟聚合平台，一站式对接 Shopee、Lazada、TikTok 与屈臣氏/万宁/康宁药房。
3. **本地 JSON 数据流 (`data/products.json`)**:
   - 内置离线模拟引擎与真实爬虫数据回填，确保在任何测试或答辩环境中均可稳定离线运行。

---

## 6. 二级缓存与配额扣减设计

- **每月限流配额**：Free Plan 预设为 250 次搜索/月。
- **缓存穿透保护**：每次搜索先计算 normalized MD5 key（例如 `md5("honor x9d 5g")`）。
- **缓存生存时间 (TTL)**：默认 15 分钟（可在 API Settings 中自定义）。
- **命中缓存 (Cache Hit)**：直接返回结果，响应时间 < 20ms，**不扣除当月搜索配额**。
- **未命中缓存 (Cache Miss)**：从数据源实时聚合，消耗 1 次额度并写入缓存。
