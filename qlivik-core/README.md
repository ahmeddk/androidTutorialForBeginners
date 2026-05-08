# Qlivik Core (Session 0 Foundation)

This plugin scaffolds the initial Qlivik platform backend on WordPress:

- Creates all required `qlvk_` tables on activation using `dbDelta()`.
- Adds a REST endpoint: `GET /wp-json/qlivik/v1/health`.
- Adds an admin panel for API key management at **Qlivik → API Management Panel**.

## Install

1. Copy `qlivik-core` into `wp-content/plugins/`.
2. Activate **Qlivik Core** in WordPress Admin.
3. Open **Qlivik** menu and save required API keys.

## Notes

- This is a foundation slice, not the full production platform.
- Next steps include onboarding UI flows, messaging automation, booking engine integrations, and React/Vite dashboards.


## Testing

See `TESTING.md` for step-by-step validation (activation, schema checks, health endpoint, and admin panel checks).
