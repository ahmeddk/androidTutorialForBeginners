# Qlivik Full-Stack Platform Starter

This folder is a **full-stack starter** aligned to the platform prompt, not just a WordPress plugin.

## What is included

- `services/api`: Node/Express API starter for platform services.
- `apps/business-dashboard`: React app starter for business users.
- `apps/customer-platform`: React app starter for customers.
- `apps/super-admin`: React app starter for super admin operations.
- `database/schema.sql`: starter relational schema with `qlvk_` prefix.
- `docs/roadmap.md`: implementation plan from starter to production.

## Quick start (run everything)

```bash
cd qlivik-platform
npm install
npm run dev
```

## Access URLs

After `npm run dev`, open:

- Business Dashboard: `http://localhost:5173`
- Customer Platform: `http://localhost:5174`
- Super Admin: `http://localhost:5175`
- API Health: `http://localhost:4100/api/health`

## Current API routes

- `GET /api/health`
- `GET /api/city-unlock`
- `GET /api/recommendations/:businessId`

## Important

This is an implementation baseline that moves beyond plugin-only scope. Next iterations should add:

- Authentication and RBAC
- Real DB integration + migrations
- Stripe subscriptions, Twilio SMS, maps, calendar sync
- AI orchestration and recommendation tracking
- Shared design tokens
