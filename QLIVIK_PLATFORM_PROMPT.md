# QLIVIK — COMPLETE PLATFORM PROMPT

**Claude Code Hostinger 2026**  
`qlivik.com · Claude Code · 2026`

This is the master reference for building Qlivik. Give it to Claude Code as context at the start of every session. Never paste it all at once — use the Session Prompts PDF for daily instructions.

## PLATFORM IDENTITY

- **Name:** Qlivik
- **Pronunciation:** Kli-vik
- **Domain:** qlivik.com
- **Tagline:** Where businesses and customers click.

Two-sided automated business growth and intelligence platform. Service businesses of any type pay a monthly subscription to automate marketing, manage customer communication with AI, build reputation, accept bookings, and receive weekly AI-powered intelligence. Customers discover, message, book, and reward businesses for free.

The platform owns all its own channels. No Google Business Profile API. No Meta API. No external social network dependency. Everything lives inside Qlivik.

Payments: USD via Visa and major cards through Stripe only.

## PLATFORM PRINCIPLES — NEVER VIOLATE

1. **Results in 24 hours.** Every business sees real activity within 24 hours of going live.
2. **Zero tech knowledge required.** Every feature works for someone who has never used business software.
3. **AI sounds like them.** Every draft uses the owner's actual words from onboarding as training data.
4. **Show data, let them decide.** Every recommendation shows the exact data behind it. Platform is the analyst.
5. **Own everything.** No feature depends on a platform that can change its rules.
6. **Every weakness is a strength.** Cold start = referral game. Wrong predictions = model improvements.

## BUSINESS TYPES

- **Type 1 — Fixed Location:** Physical address. Customers visit. Shows on map with pin and directions.
- **Type 2 — Mobile Service:** Travels to customers. Service coverage zone on map. "Comes To You" badge.
- **Type 3 — Remote Service:** Works entirely online. No location shown. "Works Remotely" badge. Global search.
- **Type 4 — Hybrid:** In-person local AND remote. Shows both service radius and remote badge.

## BUSINESS ONBOARDING — 7 STEPS, 10 MINUTES, NEVER REPEATED

1. **Step 1 — Business Type and Identity:** Type, name, category from 100 options in 12 sectors, address or radius based on type, email, mobile, logo upload, year, team size.
2. **Step 2 — Services and Pricing:** Up to 30 services. Name, descriptions, price, type, duration, location type, deposit, photo. Platform suggests services based on category selected.
3. **Step 3 — Brand Voice Training:** 8 plain-language questions answered in owner's own words. These become the AI training data for every draft. AI learns from every edit the owner makes.
4. **Step 4 — Operating Hours and Response Commitment:** Hours per day, after-hours auto-message, response time badge (Under 1hr / Within 4hrs / Same day / Within 24hrs).
5. **Step 5 — Account Connections:** Stripe for customer payments. Google Calendar or Calendly for booking sync. Each connection raises Profile Completeness Score which drives search ranking.
6. **Step 6 — Competitor Monitoring:** Up to 5 competitors. AI monitors weekly.
7. **Step 7 — Go Live:** Profile publishes, inbox activates, first post queues for next morning, welcome SMS sent with Qlivik profile link.

## COLD START UNLOCK SYSTEM

Customer discovery does not activate in a city until 15 active businesses are in that area. Shown as a feature not a limitation — City Unlock Panel in every business dashboard.

Panel shows current count, threshold (15), progress bar, and a referral link. Each referred business that activates earns the referrer one free month. When city unlocks all referrers get a Featured badge for 30 days.

Cold start becomes a motivated referral campaign run by businesses themselves at zero cost.

## BUSINESS DASHBOARD — 10 SECTIONS

1. **Section 1 — Command Center:** 4 stat cards (Unread Messages, Appointments This Week, New Reviews, Profile Views). Health Score 0-100 with breakdown. Daily AI Insight Card. Urgent Alert Strip. Activity Feed. City Unlock Panel.
2. **Section 2 — Direct Messaging Center:** Unified inbox, AI reply draft in 2 seconds, Smart Reply buttons, after-hours auto-acknowledgment, booking intent detection.
3. **Section 3 — Appointment Manager:** Day/week/month CSS calendar, appointment actions, waiting list, revenue forecast, manual appointment creation with SMS confirmation.
4. **Section 4 — Content and Marketing Center:** 30-day post queue, performance chart, Campaign Creator from plain English goal to 3-part campaign.
5. **Section 5 — Reputation Manager:** All reviews with AI responses, one-tap publish, review request center.
6. **Section 6 — Business Intelligence Center (5 subsections):** Customer (top questions, sentiment, retention signal), Service (demand, satisfaction, unmet demand, pricing signals), Competitor (weekly comparison, opportunity alerts), Predictions (busy forecast, revenue, churn risk), Recommendations (3-5 Monday cards with data, prediction, action steps, outcome tracking).
7. **Section 7 — LocalCoin Ad Marketplace:** Visibility map, active ads, Create Ad flow (Engaged View $0.50/view, Sponsored Placement, Promoted Offer), ad performance history.
8. **Section 8 — Financial Overview:** Plan, billing, invoices, LocalCoin balance, attributed revenue.
9. **Section 9 — Notification Settings:** Individual SMS alert toggles.
10. **Section 10 — Settings:** Update all onboarding info, brand voice, FAQ database, team logins, data export, account deletion.

## CUSTOMER PLATFORM

- **Home Feed:** Search with category and radius. Sponsored cards labeled. Organic listings ranked by relevance score.
- **Business Profile:** Message and Book buttons, AI Business Summary, services, LocalCoin offer, review AI summary, individual reviews, public Q&A.
- **Booking Flow:** 4-step modal — select service, pick time, enter details, confirm. SMS confirmation. 24hr and 1hr reminders. Review request 2hrs after completion.
- **Messaging:** Real-time thread, typing indicator, response time badge.
- **LocalCoin Wallet:**
  - Earn by watching video (50), leaving review (100), booking (75), referring friend (200).
  - Spend: 100 coins = $1 off at participating businesses.

## PLATFORM SELF-ANALYSIS ENGINE

Runs automatically every Sunday night. Reports to Super Admin every Monday morning.

- **Feature Usage Analysis:** Flags features with under 30% engagement as broken, confusing, or irrelevant with a specific fix recommendation.
- **Churn Pattern Analysis:** Every cancellation analyzed for common signals. At-risk businesses get proactive intervention SMS before they cancel.
- **Customer Demand Gaps:** Questions customers ask with no matching business service. Becomes recruitment targeting — show demand data as the sales pitch.
- **Recommendation Accuracy:** Every prediction tracked vs actual outcome. Low-accuracy categories rebuilt with better models.

## SUPER ADMIN PLATFORM

- **Platform Overview:** MRR, businesses by plan, customers, LocalCoin economy, API health.
- **Business Manager:** All businesses with health scores and city unlock progress. Impersonate view.
- **Customer Manager:** All customers with bookings, reviews, LocalCoin balances.
- **City Unlock Dashboard:** Every city, active count, unlock status, referral activity.
- **AI Performance Monitor:** Voice accuracy, recommendation acceptance, outcome accuracy, draft approval rates.
- **LocalCoin Economy Manager:** Coins issued/redeemed/in circulation. Earn rate controls per action.
- **Ad Marketplace Manager:** All active campaigns, performance, approve/reject offers.
- **Platform Intelligence Report:** Sunday findings — problem, data, recommended fix, urgency.
- **Revenue Dashboard:** MRR chart, subscriptions, cancellations, ad revenue, 30/90 day projections.
- **API Management Panel:** Every external service with status. Paste any API key, hit save, platform uses it immediately. Swap OpenAI for Gemini with one key change. Zero hardcoded keys ever.

## TECHNICAL STACK

- **Platform:** WordPress on Hostinger Business Plan. Plugin: `qlivik-core`. Vite + React dashboards. MySQL prefix `qlvk_`.
- **AI Engine:** Configurable via Admin API Panel. Default: OpenAI GPT-4o. Swappable to Gemini. Zero hardcoded keys.
- **Maps:** Google Maps JS API for location display.
- **Booking:** Google Calendar API and Calendly API for sync.
- **Payments:** Stripe — subscriptions and LocalCoin purchases. USD only.
- **LocalCoin:** Custom DB tables. Internal points. Legally equivalent to airline miles.
- **Email:** Brevo SMTP via WP Mail SMTP. Keys from `qlvk_api_config`.
- **SMS:** Twilio. Keys from `qlvk_api_config`.
- **Design System:** Built in Session 0. Separate token sets per interface. Zero inline styles anywhere.
- **Build:** 12-session phase system. Session 0 first. `PHASE-COMPLETE.md` every session. No exceptions.

## DATABASE TABLES — PREFIX `qlvk_`

`qlvk_businesses`, `qlvk_business_services`, `qlvk_business_hours`, `qlvk_business_competitors`, `qlvk_customers`, `qlvk_messages`, `qlvk_appointments`, `qlvk_reviews`, `qlvk_qlivik_posts`, `qlvk_localcoins`, `qlvk_localcoin_ads`, `qlvk_intelligence_data`, `qlvk_recommendations`, `qlvk_city_unlock`, `qlvk_referrals`, `qlvk_api_config`, `qlvk_platform_reports`, `qlvk_audit_log`.

Engine: InnoDB. Charset: utf8mb4_unicode_ci. Created via `dbDelta()` on plugin activation. Indexes on all foreign keys and frequently queried columns.

## SUBSCRIPTION PRICING

- **Starter — $149/mo ($1,490/yr):** Unified inbox + AI reply, public profile, content automation (3 posts/week), review management, booking, basic intelligence, city unlock, 14-day trial.
- **Growth — $299/mo ($2,990/yr):** Everything in Starter + full Business Intelligence Center (weekly recommendations), Q&A, LocalCoin ads, customer platform discovery, campaign creator, 14-day trial.
- **Pro — $499/mo ($4,990/yr):** Everything in Growth + competitor intelligence, growth predictions, recommendation outcome tracking, monthly AI PDF report, priority support, 3 days featured/month.

All plans: USD via Stripe. Annual saves 2 months. No contracts. Cancel anytime.
