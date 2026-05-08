# Qlivik Core Testing Guide

This guide explains how to test the current foundation plugin in a local WordPress install.

## 1) Prepare a local WordPress environment

You can use any local setup (LocalWP, XAMPP, Docker, etc.) as long as it has:

- WordPress 6.0+
- PHP 8.0+
- MySQL/MariaDB

## 2) Install plugin

1. Copy the `qlivik-core` directory into `wp-content/plugins/`.
2. In WordPress Admin, go to **Plugins**.
3. Activate **Qlivik Core**.

Expected result:
- Plugin activates without fatal errors.
- `wp_qlvk_*` tables are created (`wp_` depends on your WP prefix).

## 3) Verify database tables

### Option A: phpMyAdmin / DB UI

Confirm these tables exist (prefix may differ):

- `*_qlvk_businesses`
- `*_qlvk_business_services`
- `*_qlvk_business_hours`
- `*_qlvk_business_competitors`
- `*_qlvk_customers`
- `*_qlvk_messages`
- `*_qlvk_appointments`
- `*_qlvk_reviews`
- `*_qlvk_qlivik_posts`
- `*_qlvk_localcoins`
- `*_qlvk_localcoin_ads`
- `*_qlvk_intelligence_data`
- `*_qlvk_recommendations`
- `*_qlvk_city_unlock`
- `*_qlvk_referrals`
- `*_qlvk_api_config`
- `*_qlvk_platform_reports`
- `*_qlvk_audit_log`

### Option B: WP-CLI

```bash
wp db query "SHOW TABLES LIKE '%qlvk_%';"
```

Expected result:
- 18 Qlivik tables are returned.

## 4) Test health endpoint

Run from your terminal (replace URL):

```bash
curl -s http://YOUR_LOCAL_SITE/wp-json/qlivik/v1/health | jq .
```

Expected result:

- `plugin` = `qlivik-core`
- `status` = `healthy`
- `tables_ready` equals `tables_required` (=18)

If `status` is `degraded`, check missing tables from Step 3.

## 5) Test API Management Panel

1. In WP Admin sidebar, open **Qlivik**.
2. Enter one or more keys (for example OpenAI and Stripe).
3. Click **Save API Keys**.

Expected result:
- Success notice appears.
- Rows are created/updated in `*_qlvk_api_config`.

WP-CLI verification example:

```bash
wp db query "SELECT provider, is_active, updated_at FROM wp_qlvk_api_config ORDER BY provider;"
```

(Replace `wp_` with your WordPress DB prefix.)

## 6) Regression checks

- Deactivate and reactivate plugin.
- Confirm plugin still activates cleanly.
- Confirm health endpoint remains available.
- Confirm existing API config rows are still present.

## 7) Common issues

- **`Class 'WP_REST_Response' not found`**: Ensure this is running inside WordPress, not standalone PHP.
- **Missing tables**: Verify plugin activation actually ran and DB user has create/alter permissions.
- **`wp` command not found**: Install WP-CLI or use phpMyAdmin.
