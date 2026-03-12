# Project Methodology and Architecture

This document summarizes the design and development methodologies used for the Kiosk project, why they were chosen, and how key decisions were implemented.

## Purpose
- Provide a concise reference explaining the architecture, UX patterns, security/privacy choices, and development workflow used by the project.

## High-level Architecture
- Backend: Laravel (API + web) — Eloquent models, controllers, middleware, and route groups.
- Frontend: Inertia.js + Vue 3 Single File Components (SFCs) — server-driven pages with SPA-like interactions.
- Build: Vite for dev experience and bundling, Tailwind + component styles for UI primitives.

## Development Methodology
- Iterative / Agile approach: small, testable increments that are integrated into the codebase quickly.
- Components-first UI development: build and reuse modular components (Dialog, Card, Input, Button, PlaceholderPattern, VirtualKeyboard).
- Progressive enhancement: features work with minimal JS where useful, and UX is accessible with keyboard and touch.

## UX & Interaction Patterns
- Modal-driven forms: create flows (e.g., add account) use accessible dialogs to reduce context-switching.
- Privacy-first session handling: idle timers + grace periods before clearing session data; explicit transient toasts to inform users.
- Screensaver + on-screen keyboard: screensaver overlay for kiosk mode and virtual keyboard for touch-only deployments.
- Loading skeletons / placeholders: reduce layout shift and avoid flashing empty content while data loads.

## Security & Privacy
- Role-based access control: `is_admin` flags on users; server-side checks on sensitive endpoints (toggle admin, delete, settings).
- Secrets management: API keys (AppSetting) stored encrypted using Laravel's Crypt; no API keys exposed in client bundles.
- Data minimization: ephemeral kiosk sessions are cleared after idle/grace periods to avoid storing user queries long-term.

## Testing & Quality
- Tests: Pest/PHPUnit for backend tests; project includes unit and feature tests scaffolding.
- Linting & formatting: PHP Pint, ESLint / TypeScript checks where applicable; consistent conventions across repo.

## Accessibility & Touch Support
- Keyboard operability: dialogs, screensaver actions, and virtual keyboard focus management support keyboard navigation.
- Touch-first handlers: `touchstart` handlers, `-webkit-tap-highlight-color: transparent`, and `touch-action` optimizations for kiosks.

## Performance
- Use of Vite for fast rebuilds in development.
- Lazy or conditional rendering for heavy decorative elements (e.g., placeholder patterns) to avoid unnecessary repaint and pointer blocking.

## Deployment & Operations
- Typical dev flow: local Vite dev server for frontend, local PHP-FPM/Apache/XAMPP for backend during development.
- Suggested CI: run tests, static analysis, and build assets (Vite production build) before deploy.

## Notable Design Decisions
- Inertia + Laravel: chosen to minimize duplicated API surface while keeping frontend componentization.
- Starter-kit UI primitives: ensures consistent look-and-feel and faster implementation of new admin features.
- Privacy-first kiosk mode: sessions cleared after idle and explicit confirmation flows to protect user data.

## Next Steps / Recommendations
- Replace temporary browser alerts with a toast service for uniform feedback.
- Add end-to-end tests (Playwright/Cypress) to cover kiosk flows (screensaver entry, virtual keyboard, admin actions).
- Create a small architecture diagram and an administrator guide for operations and seeding admin accounts.

---
File: docs/METHODOLOGY.md
