# Thrumble Real Estate — Complete Feature Guide

> **A modular, multi-tenant real-estate agency, lettings, property management, sales progression, and portal-syndication platform under the Thrumble banner.**

---

## 1. Executive Overview

**Thrumble Real Estate** (built on the modular `liberusoftware/real-estate-laravel` architecture) is an end-to-end property business operating system designed for residential/commercial estate agencies, lettings & property management firms, multi-branch brokerages, and property developers. It unifies property inventory, CRM & lead pipelines, viewings, offers, sales progression, lettings & lease renewals, maintenance & contractor work orders, e-signature document envelopes, valuation/financial calculators, interactive 3D/VR/AR showcases, and automated portal feeds into one team-scoped platform.

### Ideal Target Business (India & International Context)
- **Primary fit out-of-the-box:** UK and international multi-branch estate agencies, lettings agencies, and build-to-rent / property management operators (includes native Rightmove, Zoopla, OnTheMarket, UK Stamp Duty, EPC, and Home Report support).
- **Target Indian buyer fit (with localization configuration):** Multi-branch Indian real estate brokerages, RERA-era property consultancies, co-living / rental portfolio operators, and residential/commercial developers seeking a unified CRM, lead-to-deal pipeline, unit/key inventory, tenant/maintenance desk, and customer portal — noting that Indian statutory modules (RERA registration fields, GST/CGST/SGST invoicing, INR `₹` defaults, Aadhaar/PAN KYC, and UPI payment gateways) are **not** pre-built in the current codebase (see [Section 6](#6-indian-business--compliance-features)).

### Core Value Proposition
- **True Modular Composition:** Every domain capability is separated into framework-neutral domain packages (`modules/<domain>`), optional REST API adapters (`-api`), Filament admin/app UIs (`-filament`), and Livewire storefront components (`-livewire`), orchestrated by `ModuleRegistry` and toggleable via `module.json` manifests or environment overrides.
- **Dual-Workspace Architecture:** Separate **Admin Panel** (`/admin`, team-tenanted) for agency staff/admins and **Customer/Partner App Panel** (`/app`) with persona-aware dashboards for buyers, sellers, landlords, tenants, and contractors, plus public SEO/Livewire storefront routes.
- **Full Transaction Lifecycle:** Covers pre-instruction valuation → agency instruction & AML/ownership checks → listing publication & portal syndication → matching & alerts → viewings & feedback → offers & proof-of-funds → sales progression (chain/exchange/completion) or lettings (screening, lease, rent charges, notices, renewals) → ongoing inspections, quotes, and contractor work orders.

### Quick Codebase Metrics

| Metric | Verified Count / Value | Notes |
|---|---|---|
| **Module Packages** | **202 directories** (197 active PHP packages + 5 empty structural folders) | **54** base capability domains (**21** `real-estate-*` + **33** foundation modules) + `filament-clusters-contracts` |
| **Themes** | **5 theme packages** | `theme-real-estate-default`, `theme-default`, `theme-clear-signal`, `theme-dark`, `theme-base` |
| **Eloquent Models** | **78 models** across `modules/` (+ `App\Models\User` proxy) | All domain models team-scoped via `team_id` and `BelongsToTeam` |
| **Database Migrations** | **103 migration files** (+ 2 settings migrations) | Covering 75+ relational tables with soft deletes and JSON metadata |
| **Routes** | **314 explicit route declarations** | 300 across 50 module route files + 14 in `routes/web.php` (plus auto-registered Filament & Jetstream/Fortify routes) |
| **Filament Surfaces** | **38 Resources · 26 Pages · 6 Widgets** | Dual panels: `/admin` (tenant-scoped) and `/app` (persona-driven) |
| **Livewire Components** | **75 components** | 54 domain components + 21 foundation/theme/locale components |
| **Authorization Policies** | **25 Policies** | Enforced via Spatie Permission + Filament Shield (`web` & `sanctum`) |
| **Seeded Roles** | **10 roles** | `super_admin`, `admin`, `staff`, `host`, `sales_agent`, `buyer`, `seller`, `landlord`, `tenant`, `contractor` |
| **Core Stack** | **PHP 8.5 · Laravel 13 · Filament 5 · Livewire 4 · Tailwind CSS 4** | Vite 8, Leaflet 1.9, Laravel Octane (RoadRunner), Horizon, Reverb, Pulse |

---

## 2. Technology Stack & Architecture

Verified from `composer.json`, `package.json`, `config/`, and `modules/`:

### Backend & Runtime
- **Language & Framework:** PHP `^8.5`, Laravel Framework `^13.38.0`
- **Admin & App Panels:** Filament `^5.11.0`, `filament/spatie-laravel-settings-plugin` `^5.11.0`, `bezhansalleh/filament-shield` `^4.3.1`
- **Reactive Storefront:** Livewire `^4.4.8`, Laravel Wayfinder `^0.1.23` (`@laravel/vite-plugin-wayfinder` `^0.1.11`)
- **Authentication & Security:**
  - Laravel Jetstream `^5.5.3` + Fortify (2FA, recovery codes, email verification, profile photos, teams)
  - Laravel Sanctum `^4.3.3` (SPA & Bearer API token auth)
  - Socialstream (`bursteri/socialstream` `^7.0.0`) + Laravel Socialite `^5.31.0` + custom Telegram OAuth (`TelegramAuthController`, `VerifyTelegramAuthPayload`)
  - WebAuthn / Passkeys (`spatie/laravel-passkeys` `^1.8.1`)
- **RBAC & Auditing:** `spatie/laravel-permission` `^8.3.2` (team-scoped permissions), `spatie/laravel-activitylog` `^5.1.3` (extended with tamper-evident HMAC hash-chaining)
- **Performance, Queues, Realtime & Ops:**
  - Laravel Octane `^2.22.0` (`spiral/roadrunner-cli` `^3.0.1`, `spiral/roadrunner-http` `^4.2.1`)
  - Laravel Horizon `^5.50.1` (Redis queue management)
  - Laravel Reverb `^1.12.0` (WebSockets / broadcasting)
  - Laravel Pulse `^1.8.1`, Sentry Laravel `^4.29.0`, `spatie/laravel-backup` `^10.3.3`
  - Dev/QA tooling: Pest 5 (`^5.3.3`), PHPUnit 13, Larastan 3 (PHPStan), Laravel Pint, Laravel Telescope 5, Laravel MCP (`^1.1.2`), Laravel Boost (`^2.10.3`)
- **Localization:** `laravel-lang/common` `^6.8.0` + `laravel-lang/lang` `^15.37.4` (9 configured locales in `config/app.php`: `en`, `ru`, `tg`, `uz`, `es`, `it`, `fr`, `de`, `pt`)

### Frontend & Build
- **Bundler & Styling:** Vite `^8.3.5`, `laravel-vite-plugin` `^3.2.0`, Tailwind CSS `^4.3.3` (`@tailwindcss/vite`), `concurrently` `^10.0.6`
- **Mapping:** `leaflet` `^1.9.4` (used by `PropertyMap` Livewire component)
- **Theme Hierarchy:** Manifest-driven inheritance via `theme-support`: `theme-real-estate-default` → `theme-default` → `theme-base` (plus `theme-dark` and `theme-clear-signal`), supporting dark mode, RTL layouts, and semantic design tokens.

### Export / Document / Media Packages Note
- The codebase does **not** include `barryvdh/laravel-dompdf`, `spatie/laravel-pdf`, or `maatwebsite/excel` in `composer.json`.
- Instead, document generation and exports are implemented natively via:
  - HTML brochure generation (`GeneratePropertyBrochure`)
  - RFC 5545 iCalendar `.ics` export (`ViewingCalendarExport`)
  - Streamed CSV export (`SavedReportController::export`)
  - JSON scene export (`VrDesignService::export`)
  - PDF file upload/attachment for Home Reports (`UploadHomeReportFile`)

### Modular Architecture Pattern
Each capability follows a strict 4-package hexagonal/clean split under `modules/`:
1. `modules/<domain>` — Framework-neutral Models, Domain Enums, Application Use-Cases/Actions, Queries, Policies, Events/Listeners, Migrations.
2. `modules/<domain>-api` — Versioned REST Controllers (`api/v1/...`), JSON `JsonResource` transformers, Form validation, `routes/api.php`.
3. `modules/<domain>-filament` — `Plugin` class, `ServiceProvider`, Filament `Resource`s, `Pages`, and `Widgets` registered into `AdminPanelProvider` / `AppPanelProvider` via `ModulePlugins`.
4. `modules/<domain>-livewire` — Public & portal Livewire 4 UI components and Blade views.

---

## 3. User Roles & Access Control

Access control is powered by **Spatie Laravel Permission** (with `permission.teams = true`), **Filament Shield**, **Laravel Jetstream Teams**, and custom tenancy middleware (`SetTenantContext`, `SetPermissionsTeamContext`, `SyncShieldTenant`).

### Guard & Panel Architecture
- **Guards:** `web` (session/Fortify/Filament) and `sanctum` (API tokens + SPA session).
- **Admin Panel (`/admin`):** Multi-tenant (`Team::class`, `ownershipRelationship: 'team'`). Access gated by `User::canAccessPanel()` → `User::hasAdminAccess()`, which checks `hasRoleInAnyTeam(['super_admin', 'admin', 'staff'])`.
- **App Panel (`/app`):** Non-tenanted workspace panel accessible to any authenticated user, dynamically rendering persona-specific stats and quick links via `User::dashboardRole()` and `AccountSetupWizard`.

### Seeded Roles (`RolesSeeder`, `RealEstateRolesSeeder`, `SignupRolesSeeder`)

| Role | Category | Panel Access | Permissions & Scope |
|---|---|---|---|
| `super_admin` | Operational / Platform | `/admin` & `/app` | Full `web` guard permissions across all Filament Shield resources + Telescope/Pulse access (`User::isAdmin()`). |
| `admin` | Operational / Agency | `/admin` & `/app` | Full `web` guard permissions within assigned team(s). |
| `staff` | Operational / Agency | `/admin` & `/app` | Full `web` guard permissions within assigned team(s). |
| `host` | Self-Service Agency/Dev | `/app` (and property API) | Granted 6 property permissions: `ViewAny:Property`, `View:Property`, `Create:Property`, `Update:Property`, `Delete:Property`, `Replicate:Property`. Excludes `DeleteAny`, `ForceDelete`, `Restore`, `Reorder`. |
| `sales_agent` | Self-Service Agent | `/app` (and property API) | Same 6 scoped `Property` permissions as `host`. |
| `seller` | Customer Persona | `/app` | Classification role (0 panel resource permissions). Sees seller stats: My Properties, Listings, Offers Received. |
| `landlord` | Customer Persona | `/app` | Classification role. Sees landlord stats: Managed Lettings, Open Maintenance, Inspections. |
| `tenant` | Customer Persona | `/app` | Classification role. Sees tenant stats: Applications, Lease Agreements, Open Requests. |
| `contractor` | Vendor Persona | `/app` | Classification role. Sees contractor stats: Assigned Work Orders (`assigned_to = user->id`), Scheduled Work, Open Requests. |
| `buyer` | Default / Visitor Persona | `/app` | Default fallback in `User::dashboardRole()`. Sees Saved Properties, Saved Searches, Available Properties. |

### Security & Governance Controls
- **25 Domain Eloquent Policies:** Enforcing team ownership (`team_id`) and permission checks across `Agency`, `Branch`, `Territory`, `StatusDefinition`, `Property`, `PropertyCategory`, `PropertyTemplate`, `Party`, `Lead`, `Instruction`, `Listing`, `MatchProfile`, `Viewing`, `Offer`, `Valuation`, `SalesProgression`, `MarketingCampaign`, `MediaDocument`, `PortalReport`, `Letting`, `ManagementRecord`, `Team`, `Role`, `User`, and `ConnectedAccount`.
- **Break-Glass Access (`roles-permissions`):** `BreakGlass::grant()` creates time-bounded emergency permission overrides in `authorization_break_glass`, requiring `stronglyAuthenticated = true`, a non-empty `reason`, and a future `expiresAt`.
- **Separation of Duty (`roles-permissions`):** `SeparationOfDuty::permits($requester, $approver)` enforces that material approvals cannot be self-approved by the requester.
- **2FA & Trusted Devices (`two-factor-authentication`):** Supports TOTP 2FA, hashed recovery codes (`RecoveryCodeHasher`), role-based 2FA enforcement (`TwoFactorPolicy`), and trusted device tokens (`two_factor_trusted_devices`).

---

## 4. Detailed Module-by-Module Feature Breakdown

### 4.1 Real Estate Core (`real-estate-core`)
Central organizational structure, numbering, configurable terminology/statuses, unified communications, and shared calendar.
- **Agencies, Branches & Territories:**
  - `Agency` (`name`, `code` unique per team, `active`, `metadata` JSON).
  - `Branch` (`name`, `code` unique per team, `address` JSON, `phone`, `email`, `metadata`).
  - `Territory` (`name`, `code` unique per team, `boundary` GeoJSON/polygon JSON, `metadata`). Seeded in `TerritorySeeder` with demo territories (`DUSHANBE`, `KHUJAND`, `BOKHTAR`, `KULYAB`, `PAMIR`, `TURSUNZADE`, `VAHDAT`).
- **Thread-Safe Sequential Numbering (`NextNumber`):**
  - `NumberSequence` per `(team_id, key)` with configurable `prefix` (up to 30 chars) and `padding` (1–20 digits, default 6). Uses `DB::transaction` + `lockForUpdate()` to guarantee collision-free reference numbers (e.g., `RE000001`).
- **Per-Team Terminology & Dynamic Statuses:**
  - `Terminology` (`team_id`, `locale`, `key`, `value`) allows agencies to override domain terms per locale.
  - `StatusDefinition` (`team_id`, `entity`, `key`, `label`, `active`) defines custom status labels per entity.
- **Communications Log (`Communication`):**
  - Polymorphic link (`related_type`, `related_id`), `channel`, `direction`, `subject`, `body`, `from_address`, `to_address`, `status`, `occurred_at`, `metadata`.
- **Shared Calendar (`CalendarEntry`):**
  - Linked to `branch_id`, `property_id`, `organiser_id`, `type`, `title`, `description`, `location`, `starts_at`, `ends_at`, `reminder_at`, `all_day`, `status`, `attendee_user_ids` JSON, `contact_ids` JSON, and `recurrence` JSON.
- **UI & API:** Filament Resources for `Agency`, `Branch`, `Territory`, `StatusDefinition`; Livewire components (`AgencyList`, `BranchList`, `TerritoryList`, `CoreConfigurationList`, `NumberingPreview`); 27 API routes.

### 4.2 Properties, Geo-Hierarchy, Units & Keys (`real-estate-properties`)
The centerpiece inventory module featuring a **95-column** `real_estate_properties` table and 15 supporting tables.
- **Property Catalog & Attributes:**
  - **16 Property Types (`Property::TYPES`):** `residential`, `commercial`, `land`, `new_build`, `development`, `mixed_use`, `house`, `apartment`, `condo`, `townhouse`, `villa`, `hmo`, `guesthouse`, `hostel`, `hunting-lodge`, `cottage`.
  - **Deal Types (`DealType`):** `sale`, `rent`, `daily`.
  - **Physical & Financial Fields:** `price`, `currency`, `bedrooms`, `bathrooms`, `reception_rooms`, `area_sqft`, `year_built` (validated `1066` to `currentYear + 2`), `tenure`, `lease_years_remaining`, `service_charge`, `ground_rent`, `council_tax_band`, `parking` JSON, `gardens` JSON, `characteristics`, `utilities`, `features` JSON, `internal_notes`.
  - **Regional & Tourism Amenities:** `has_generator`, `has_wifi`, `has_parking`, `mountain_view`, `altitude`, `water_source`, `max_guests`.
  - **Insurance & Energy:** `energy_rating`, `energy_score`, `energy_rating_date`, `epc` JSON, `insurance_policy_id`, `insurance_coverage_amount`, `insurance_premium`, `insurance_expiry_date`.
  - **Media & 3D/AR/Holographic Fields:** `virtual_tour_url`, `virtual_tour_provider`, `model_3d_url`, `floor_plan_data` JSON, `floor_plan_image`, `live_tour_available`, `ar_tour_enabled`, `ar_tour_settings` JSON, `ar_placement_guide`, `ar_model_scale`, `holographic_tour_url`, `holographic_provider`, `holographic_metadata` JSON, `holographic_enabled`.
  - **Portal Sync Tracking:** `rightmove_id`, `zoopla_id`, `onthemarket_id`, `jupix_id`, `last_synced_at`, `views_count`.
- **19 Property Statuses (`PropertyStatus`):**
  - Moderation & Lifecycle: `draft`, `moderation`, `published`, `archive`, `available`, `under_offer`, `sold`, `let`, `withdrawn`, `For Sale`, `For Rent`, `to_let`, `let_agreed`, `sold_stc`, `sstc`, `exchanged`, `archived`, `coming_soon`, `Rented`.
  - Filament actions support `submit_for_moderation`, `publish_moderated`, `archive_publication`, `restore_draft`, `available`, `under_offer`, `sold`, `withdraw`.
- **Global Geo Hierarchy & Neighborhoods:**
  - `Region` → `City` → `District` (global non-team-scoped reference tables) + `Neighborhood` (team-scoped with `schools` JSON, `amenities` JSON, `crime_rate`, `median_income`, `population`, `walk_score`, `transit_score`) + `NeighborhoodReview` (moderated 1–5 rating + helpful/unhelpful votes) + `CommunityEvent` (public events with lat/lng, organizer, category).
- **Sub-Units & Key Management:**
  - `PropertyUnit` (`label`, `status`, `floor`, `bedrooms`, `bathrooms`, `area_sqft`, `characteristics`) for multi-unit buildings/developments.
  - `PropertyKey` (`key_reference`, `quantity`, `status`, `notes`) for physical key tracking at branches.
- **History, Favorites, Reviews, Saved Searches & Alerts:**
  - `PropertyHistory` logs all property events and JSON field diffs.
  - `PropertyFavorite` (wishlist) & `PropertyReview` (moderated reviews with helpful/unhelpful votes).
  - `PropertySavedSearch` stores full filter `criteria` JSON and `last_notified_at`; `CheckSavedSearchAlerts` runs hourly via scheduler to email newly published matching properties (`SavedSearchAlertMail`).
  - `PropertyPriceAlert` tracks `initial_price`, `alert_percentage`, `alert_frequency` (`daily`, `weekly`, `monthly`); `CheckPriceAlerts` runs hourly and dispatches `PriceAlertTriggered` → `PriceAlertMail` when `|current - initial| / initial * 100 >= alert_percentage`, then resets `initial_price`.
- **Smart Property Services:**
  - **AI Description Generator (`GeneratePropertyDescription`):** Calls OpenAI Chat Completions (`gpt-3.5-turbo`, configurable model/endpoint, 300 max tokens) with `professional`, `casual`, or `luxury` tone; automatically falls back to deterministic template text when no API key is configured.
  - **Walkability / Transit / Bike Scores (`FetchWalkabilityScores`):** Calls `api.walkscore.com/score` using lat/lng & address, storing `walkability_score`, `transit_score`, `bike_score` and descriptive labels (`Walker's Paradise`, etc.); falls back to deterministic coordinate-seeded mock scores if unconfigured or unreachable.
  - **AR Tour Configuration (`ConfigurePropertyArTour`):** Validates presence of `model_3d_url`, configures `webxr` / `scene-viewer` / `quick-look` modes, `camera_orbit`, `shadow_intensity`, `auto_rotate`, `ar_model_scale`, and `ar_placement_guide`.
  - **QR Code Generator (`GeneratePropertyQrCode`):** Generates Google Chart QR URLs (50–1000 px) pointing to `/properties/{id}` or custom strings.
  - **Property Tax & Closing Cost Estimator (`EstimatePropertyTax`):** Supports **UK** (banded SDLT for `first_time_buyer`, `home_mover`, `additional_property` + tiered legal/survey/land registry fees), **US** (transfer tax + annual property tax + $500 recording + 0.5% title insurance), and **Generic** (`tax_rate` default 3% + 1% legal + 1000 registration).
  - **Send to Friend (`SendPropertyToFriend`):** Emails formatted HTML property card via `PropertyShareMail`.
- **UI & API:** 7 Filament Resources (`Property`, `PropertyCategory`, `PropertyTemplate`, `PropertySavedSearch`, `Region`, `City`, `District`), 3 Filament Widgets (`RealEstateOverview`, `PropertiesByStatusChart`, `PropertiesByTerritoryChart`), 12 Livewire components (including `PropertyMap` with Leaflet, `AdvancedPropertySearch`, `PropertyComparison` up to 4 properties, `PropertySubmissionForm`, `WishlistManager`), and 42 API routes.

### 4.3 Parties, Contacts & Reviews (`real-estate-parties`)
CRM contact directory, party graph, GDPR consent tracking, and public contact intake.
- **Party Types (`PartyType`):** `applicant`, `buyer`, `vendor`, `landlord`, `tenant`, `solicitor`, `contractor`, `tourist`, `guide`.
- **Party Relationships (`PartyRelationship`):** Links related parties (e.g., co-buyers, spouse, solicitor-for-vendor, guarantor) with relationship metadata.
- **Consent & Reviews:** `ManagePartyConsent` records `consent_at` timestamps; `PartyReview` supports moderated ratings (1–5) and helpful/unhelpful voting.
- **Structured Contacts (`Contact`) & Public Enquiries (`ContactMessage`):**
  - `Contact` stores multi-valued `emails`, `phones`, `addresses`, `tags`, `preferred_language`, `status`, `branch_id`, `company_id`, `last_contacted_at`.
  - Public `/contact` form (`ContactEnquiryController`, throttled `10,1`) creates `ContactMessage` and dispatches `ContactMessageReceived`.

### 4.4 Leads & Automated Pipeline (`real-estate-leads`)
Event-driven sales/rental lead management with automatic funnel progression.
- **Lead Sources (`LeadSource`):** `contact_form`, `manual`, `phone_call`, `referral`, `other`.
- **Lead Lifecycle (`LeadStatus`):** `new` → `contacted` → `qualified` → `viewing` → `offer` → `won` / `lost` (terminal states `won` and `lost` cannot transition elsewhere).
- **Automated Event Listeners:**
  - `CreateLeadFromContactMessage`: Automatically converts every `/contact` submission into a `Lead` (resolving `team_id` from the referenced `property_id` or falling back to the primary team).
  - `TransitionLeadFromViewing`: Listens to `ViewingCreated`; matches open leads by party email (+ property) and advances leads below `viewing` to `viewing`.
  - `TransitionLeadFromOffer`: Listens to `OfferStatusChanged`; advances leads to `offer` on `Submitted`/`Countered` and marks `won` on `Accepted` (leaves `Rejected`/`Withdrawn` intact so buyers can make another offer).
- **Assignment & Scoring:** `AssignLead` assigns `assigned_to` staff; stores numeric `score` (0–255), `notes`, `last_activity_at`, and dispatches `LeadStatusChanged`.

### 4.5 Valuations & Financial Calculators (`real-estate-valuations`)
Appraisal workflow, comparable analysis, heuristic/neural valuation estimators, and consumer financial calculators.
- **Valuation Workflow (`ValuationStatus`):** `draft` → `scheduled` → `completed` → `converted` (or `cancelled`). Tracks `valued_amount`, `fee_amount`, `currency`, `scheduled_at`, `completed_at`, `follow_up_at`, `comparable_data`, `recommendation`, and `conversion` metadata.
- **Comparable Analysis (`CalculateComparables`):** Computes count and average comparable amount from submitted comparable items.
- **Automated Valuation Models:**
  - `GeneratePropertyValuation` (explainable weighted heuristic v1.0.0) & `GenerateNeuralPropertyValuation` (deterministic neural-network-compatible wrapper) producing `estimated_value`, `confidence_level`, `price_range` (min/max band), `feature_importance`, and `market_trend`.
  - `AnalyzePropertyInvestment`: Evaluates matching market comparables to output `predicted_roi`, `risk_score` (1–10), `cash_flow_analysis`, and `market_position` (`good` / `average` / `poor`).
- **Livewire & API Financial Calculators (`/calculators` & API):**
  - `CalculateMortgage`: Full amortization schedule (monthly payment, LTV%, deposit, total payment, total interest, month-by-month principal/interest/balance breakdown; supports 0% interest, 1–50 year terms).
  - `CalculateStampDuty`: UK banded calculation (£425k threshold for `first_time_buyer`, £250k for `home_mover`/`additional_property`; 5%/10%/12% tiers).
  - `CalculateRentalYield`: Computes `gross_yield`, `net_yield`, `net_annual_income`, and `expense_ratio`.
  - `CalculateCostOfMoving`: Estimates stamp duty + fixed fees (£1,500 + £500 + £1,295) + distance fee (£50/unit).

### 4.6 Instructions (`real-estate-instructions`)
Vendor/landlord agency engagement, AML/ownership verification, and terms approval.
- **Lifecycle (`InstructionStatus`):** `draft` → `pending_approval` → `approved` (or `rejected`) → `withdrawn` (terminal: `withdrawn`, `rejected`).
- **Compliance Payloads:** Structured JSON fields for `ownership_check`, `terms` (commission/agency type), and `disclosures`, plus `approved_at` and `withdrawn_at` timestamps.

### 4.7 Listings (`real-estate-listings`)
Channel-ready marketing listings separated from core property records.
- **Lifecycle (`ListingStatus`):** `draft` → `ready` → `published` (requires non-blank `title`) → `suspended` ↔ `published` → `withdrawn` (terminal).
- **Sectioned Management (`ListingSection`):** Independent `PATCH` updates for `channel_content`, `publication_rules`, `portal_feeds`, and `reconciliation` JSON structures, plus `available_from`, `price`, and `published_at`.

### 4.8 Buyer/Tenant Matching (`real-estate-matching`)
Weighted multi-factor property matching engine and personalized recommendations.
- **Match Profile Sections (`MatchProfileSection`):** `requirements`, `affordability`, `preferences`, `scoring`, `alerts`, `feedback`, `exclusions`.
- **Weighted Scoring Algorithm (`CalculateMatchScore`):**
  - **Price match (20%):** 100 within `[min_price, max_price]`, linear decay outside boundary.
  - **Location match (20%):** Case-insensitive substring location check and `postal_codes` array match.
  - **Size match (15%):** Checks `min/max_bedrooms`, `min/max_bathrooms`, `min/max_area`.
  - **Features match (15%):** Intersection ratio of `required_features` vs property `features`.
  - **Property type match (10%)**, **School match (10%)**, **Transport/transit score match (10%)**.
  - Defaults unspecified criteria dimensions to neutral `50.0` and returns itemized sub-scores plus overall `match_score` (0–100).
- **Recommendations (`RankPropertyRecommendations`):** Ranks team properties for a `MatchProfile` or ad-hoc criteria (`PropertyRecommendations` Livewire component + API).

### 4.9 Viewings & Availability (`real-estate-viewings`)
Viewing scheduling, slot availability queries, iCalendar exports, and post-viewing feedback.
- **Lifecycle (`ViewingStatus`):** `requested` → `confirmed` → `completed` / `cancelled` / `no_show`.
- **Booking & Slot Management:** `AvailableViewingSlots` checks non-overlapping time windows; tracks `guests_count`, `access` JSON, `accompaniment` JSON, and `reminders` JSON. Dispatches `ViewingCreated` (triggering lead progression).
- **Feedback Loop:** `RequestViewingFeedback` sends `ViewingFeedbackRequested` email; `SubmitViewingFeedback` records structured `ViewingFeedback`; `SummarizeViewingFeedback` aggregates feedback.
- **Payment Contract:** Defines `PaymentGateway` interface with `NullPaymentGateway` default (keeps bookings confirmed without prepayment when no gateway is configured).
- **Calendar Export:** `ViewingCalendarExport` outputs RFC 5545 `.ics` (`BEGIN:VCALENDAR` / `VEVENT`) for a viewing or entire team schedule.

### 4.10 Offers & Negotiation (`real-estate-offers`)
Formal offer submission, negotiation history, proof-of-funds tracking, and acceptance controls.
- **Lifecycle (`OfferStatus`):** `draft` → `submitted` → `countered` → `accepted` / `rejected` / `withdrawn`.
- **Single Accepted Offer Guard (`TransitionOffer`):** Prevents accepting a second offer on the same property while another offer is already `accepted`.
- **Immutable Event Timeline (`OfferEvent`):** Every status/amount change or `RecordOfferProof` call writes a timestamped `OfferEvent` (`previous_amount`, `amount`, `previous_status`, `status`, `note`, `changes` JSON) and records a tamper-evident `AuditRecorder` entry + dispatches `OfferStatusChanged`.
- **Qualification Fields:** `amount`, `currency`, `negotiator_id`, `mortgage_status`, `chain_information`, `conditions`, `terms` JSON, `qualification` JSON, `negotiation` JSON, `proof` JSON, `decision_history` JSON, `accepted_controls` JSON.

### 4.11 Sales Progression (`real-estate-sales-progression`)
Post-offer conveyancing, chain tracking, and exchange-to-completion milestone control.
- **Lifecycle (`SalesProgressionStatus`):** `in_progress` ↔ `on_hold` → `exchanged` (stamps `exchanged_at`) → `completed` (stamps `completed_at`), or `fallen_through` (terminal states: `completed`, `fallen_through`).
- **4 Structured Sections (`SalesProgressionSection`):** `chain`, `milestones`, `professionals` (solicitors/surveyors/brokers), and `completion_controls` JSON payloads, updated atomically via `UpdateSalesProgressionSection`.

### 4.12 Lettings, Tenant Screening, Leases & Rent Charges (`real-estate-lettings`)
Full residential/commercial lettings lifecycle from online application to lease renewal and notice serving.
- **Letting Records (`LettingStatus` & `LettingCapability`):** Tracks operational cases (`draft` → `in_progress` → `completed` / `cancelled`) across 8 capabilities: `applications`, `referencing`, `deposits`, `agreements`, `move_in_out`, `renewals`, `rent_changes`, `notices`.
- **Rental Applications (`RentalApplication`):**
  - Authenticated `/apply/{property}` Livewire form (`RentalApplicationForm`) + API.
  - Statuses (`RentalApplicationStatus`): `draft` → `submitted` → `under_review` → `approved` / `rejected`.
  - Screening dimensions: `background_check_status`, `credit_report_status`, `rental_history_status`, `affordability_status`, `right_to_rent_status`, `guarantors` JSON, `employer_reference` JSON, `landlord_reference` JSON, `screening_consent_at`.
  - **Hard Gate (`DecideRentalApplication`):** Blocks `approved` decision unless `isScreeningPassed()` evaluates true.
- **Lease Agreements (`LeaseAgreement`):**
  - Statuses (`LeaseAgreementStatus`): `draft` → `pending_signature` → `active` → `notice_served` → `ended` / `terminated` / `renewed`.
  - Tracks `monthly_rent`, `security_deposit`, `payment_frequency`, `deposit_scheme`, `deposit_reference`, dual signing flags (`landlord_signed`, `tenant_signed`, `is_signed`).
  - **Renewals (`RenewLeaseAgreement`):** Validates renewal `start_date >= current end_date` and `end_date > start_date`, replicates terms into a new `draft` lease linked via `renewal_of_id`, and marks prior lease `renewed`.
  - **Notices (`ServeLeaseNotice`):** Validates `notice_expires_at >= notice_served_at` on active leases and transitions to `notice_served`.
- **Rental Charges (`RentalCharge`):** Tracks rent/fee invoices (`pending`, `paid`, `overdue`).

### 4.13 Property Management, Inspections, Maintenance & Work Orders (`real-estate-property-management`)
Post-move-in operational helpdesk for landlords, property managers, tenants, and contractors.
- **Management Records (`ManagementCapability`):** `rent_schedule`, `statements`, `inspections`, `compliance`, `maintenance`, `contractors`, `owner_approvals` (`draft` → `in_progress` → `completed` / `cancelled`).
- **Inspections (`Inspection`):** Types: `routine`, `check_in`, `check_out`, `mid_tenancy`; Statuses: `scheduled` → `in_progress` → `completed` / `cancelled`. Captures `areas`, `photos`, `damage_reports`, and `signatures` JSON.
- **Maintenance Requests (`MaintenanceRequest`):** Priority (`low`, `normal`, `high`, `urgent`), Status (`pending`, `in_progress`, `completed`, `cancelled`), `photos`, `quote_references`, `invoice_reference`, `payment_status`. Public/tenant submission via `MaintenanceRequestForm` Livewire component.
- **Vendor Quotes (`VendorQuote`):** Itemized `labor_cost`, `materials_cost`, `additional_costs`, `quote_amount`, `valid_until`, `estimated_duration`. `DecideVendorQuote` enforces `approved_by` on acceptance or mandatory `rejection_reason` on rejection (`pending`, `accepted`, `rejected`, `expired`, `withdrawn`).
- **Work Orders & Field Updates (`WorkOrder` & `WorkOrderUpdate`):**
  - Statuses (`WorkOrderStatus`): `pending` → `approved` → `scheduled` → `in_progress` → `completed` / `cancelled`.
  - Tracks `assigned_to` (contractor user ID), `estimated_cost` vs `actual_cost`, `estimated_hours` vs `actual_hours`, `emergency_job`, `requires_access`, `access_instructions`, `safety_requirements`, `customer_satisfaction`, `invoice_number`, `payment_status`.
  - `RecordWorkOrderUpdate` logs progress percentage, `time_spent`, `materials_used`, `issues_encountered`, `is_customer_visible`, and automatically stamps `started_date` / `completed_date` on status change.

### 4.14 Media, Brochures, Home Reports, Templates & E-Signatures (`real-estate-media-and-documents`)
Digital asset library, document templating, multi-party sequential e-signing, and virtual staging metadata.
- **Media Library (`MediaDocument` & `DocumentCategory`):** Visibility controls (`CanAccessMediaDocument`), `allowed_user_ids` / `allowed_roles`, `rights` JSON (`UpdateMediaRights`), `sort_order` (`ReorderMediaDocument`), and `retention_until` (`SetMediaDocumentRetention`).
- **Property Brochure Generator (`GeneratePropertyBrochure`):** Produces structured brochure JSON + ready-to-print HTML document (including title, price, location, specs, features, up to 6 photos, EPC/map/floorplan flags).
- **Home Reports (`HomeReport`):** Stores `survey_date`, `expiry_date`, `energy_band`, `energy_current_score`, `energy_potential_score`, `property_condition`, conditions JSON (`UpdateHomeReportConditions`), and PDF upload (`UploadHomeReportFile`).
- **Document Templates & Versioning (`DocumentTemplate`, `DocumentVersion`):**
  - Statuses (`DocumentTemplateStatus`): `draft`, `published`, `archived`. Supports `variables` (`{{ variable }}` placeholders), `sections`, `locale`, and `parent_template_id`.
  - Ships 4 demonstration templates in `config/document-templates.php`: `uk-tenancy-agreement-demo`, `uk-sales-memorandum-demo`, `generic-tenancy-agreement-demo`, `generic-sales-memorandum-demo`.
- **Multi-Party Sequential E-Signature Envelopes (`DocumentEnvelope`, `DocumentParticipant`, `DocumentEnvelopeSignature`):**
  - Envelope statuses: `draft` → `sent` → `partially_signed` → `completed` (or `voided`, `expired`).
  - Participant statuses: `pending` → `viewed` → `signed` / `declined` / `expired`.
  - `SignDocumentEnvelope` enforces strict `signing_order` (blocks out-of-order signers), actor verification, `drawn`/`typed`/`uploaded` methods, SHA-256 `signature_hash` + `content_hash`, consent timestamp, IP address, and user-agent capture, automatically promoting the envelope to `completed` when all participants have signed.
  - `VerifyDigitalSignature` cryptographically verifies stored `signature_hash` using constant-time `hash_equals` and stamps `verified_at`.
- **Virtual Staging API (`VirtualStagingController`):** Exposes staging styles (`modern`, `luxury`, `scandinavian`, `industrial`), uploads property photos, and creates staged `MediaDocument` records linked to `source_media_id`.

### 4.15 Marketing Campaigns & News Portal (`real-estate-marketing`)
Email campaign scheduler and public real-estate news/blog publishing.
- **Marketing Campaigns (`MarketingCampaign`):**
  - Statuses: `draft` → `scheduled` → `active` → `paused` → `completed` / `cancelled`.
  - Sectioned JSON (`MarketingCampaignSection`): `audience`, `content`, `schedule`, `metrics`.
  - **Automated Dispatch:** `DispatchScheduledCampaigns` runs every 5 minutes in `routes/console.php`, promoting due `scheduled` email campaigns (`schedule.send_at <= now()`) to `active` and dispatching `CampaignMail` via `SendMarketingCampaign`, moving to `completed` upon send. (Non-email channels remain descriptive/metadata-only.)
- **News & Articles (`NewsArticle`):** Public Livewire pages `/news` (`NewsArticleList`) and `/news/{slug}` (`NewsDetail`) + API endpoints (`/featured`, `/{slug}`), supporting rich content, excerpt, `featured_image`, `is_featured`, and `published_at`.

### 4.16 Portal Syndication & Reporting (`real-estate-rightmove`, `real-estate-zoopla`, `real-estate-onthemarket`, `real-estate-portals-reporting`)
- **Rightmove (`real-estate-rightmove`):** OAuth2 client-credentials (`RightmoveClient` implementing `RightmoveTransport`) with `sendProperty`, `removeProperty`, and `branchPropertyList`. Sync status lifecycle: `pending` → `syncing` → `synced` / `failed` / `disabled`.
- **Zoopla (`real-estate-zoopla`):** Mutual TLS client-certificate transport (`ZooplaClient` implementing `ZooplaTransport`) using `.pem` cert + private key (+ optional key password).
- **OnTheMarket (`real-estate-onthemarket`):** Mutual TLS client-certificate transport (`OnTheMarketClient` implementing `OnTheMarketTransport`).
- **Portals Reporting (`real-estate-portals-reporting`):**
  - `PortalReport`: Tracks portal metrics (`conversion`, `source`, `fee`, `time_to_complete`, `occupancy`, `compliance`) with statuses `draft`, `queued`, `published`, `failed`, `expired`, `archived`.
  - `SavedReport` & `DashboardLayout`: User/team saved report filter presets (`is_shared`, `filters` JSON) and custom dashboard layout persistence.

### 4.17 VR Interior Design Studio (`real-estate-vr-design`)
Interactive 3D/VR interior staging and furniture placement studio.
- **VR Design Management (`VrDesignService` & `DesignStudio` Livewire):**
  - Create/update/clone/delete 3D room designs per property (`design_data`, `room_layout`, `furniture_items`, `materials`, `lighting`, `style`, `vr_provider`, `vr_scene_url`, `is_public`, `is_template`, `view_count`).
  - **Furniture Placement:** Add/remove furniture items with `category`, `type`, 3D `position` `[x, y, z]`, `rotation`, `scale`, and `material`.
  - **Templates, Thumbnails & Export:** Browse public templates ranked by `view_count`, upload custom thumbnails to storage, and export full design JSON (`GET /designs/{designId}/export`).

### 4.18 Foundation & Cross-Cutting Platform Modules (33 Base Modules)
All real-estate domain modules sit atop a shared enterprise foundation:
- **`tenancy` & `organizations-teams`:** Jetstream `Team` tenancy, `Organization`, `Membership`, `TeamInvitation` (`InviteMember`, `AcceptInvitation`, `TransferOwnership`), `TenantContext`, `TenantAware` queue jobs + `RestoreTenantContext` job middleware.
- **`identity-core` & `identity-socialstream` & `jetstream-bridge`:** Fortify/Jetstream auth, WebAuthn Passkeys (`passkeys` table), OAuth (GitHub, Google, Facebook, Twitter/X, GitLab, Bitbucket, LinkedIn, Slack) + Telegram Login (`TelegramAuthController`), CRM user sync job (`SyncNewUserToCrm`).
- **`api-access`:** Sanctum personal access tokens, `Idempotency` middleware (`api_idempotency_keys`), `api_service_identities`, `TokenPolicy`.
- **`audit`:** Tamper-evident `DatabaseAuditRecorder` writing HMAC-SHA256 hash chains (`previous_hash`, `record_hash`) to `activity_log` + Filament `ActivityLogResource` viewer.
- **`currency-context`:** `Money` & `Currency` value objects, `MoneyFormatter` (`intl` `NumberFormatter`), `OpenExchangeRateApiProvider` (`https://open.er-api.com/v6/latest/{base}` cached daily), `currency_preferences`, `exchange_rate_snapshots`.
- **`localization-core` & `localization-mymemory`:** `SetLocale` middleware, `LocaleFormatter`, `TranslationRegistry`, `LanguageSwitcher` Livewire component, optional MyMemory free translation API (`TranslationService`, disabled by default).
- **`search`:** `SearchService` & `LocalSearchIndexer`, `IndexableRegistry`, `SearcherRegistry`, `php artisan search:reindex`.
- **`files-media`:** Upload policy (`UploadPolicy`), malware scanner contract (`RejectingMalwareScanner` fail-closed default), `MediaAccess` / `MediaTransformer` contracts.
- **`activity-comments`:** `timeline_activities`, `internal_comments`, `activity_subscriptions`, `comment_mentions`, `comment_attachments` with visibility rules.
- **`notifications`:** `notification_preferences`, `notification_deliveries`, `notification_templates`, `notification_inbox`, `DeliveryRetry` backoff policy.
- **`webhooks`:** `webhook_endpoints`, `webhook_deliveries`, HMAC-SHA256 `WebhookSigner` with replay-window timestamp tolerance (300s), `RetrySchedule`, `SigningSecretVault`.
- **`analytics-core`, `analytics-google` (disabled by default), `analytics-meta` (disabled by default):** Consent-aware `ConsentPolicy`, `EventRouter`, `EventSanitizer`, `analytics_deliveries`, Google Analytics Measurement ID & Meta Pixel integration (configured per team in `AccountSetupWizard`).
- **`import-export`:** `data_transfers` table, `TransferSchema`, `RowValidator`, `TransferAuthorizer` foundation contracts.
- **`feature-flags` & `module-manager`:** Database-backed `feature_flags` (`FlagEvaluator`), `ModuleRegistry`, `ModuleValidator`, and `FoundationOperations` Filament page.
- **`observability`, `scheduler-queues`, `developer-experience`:** Horizon (`HorizonDashboardServiceProvider`), Telescope (`TelescopeDashboardServiceProvider`), Pulse, `CorrelationId` middleware, `SloRegistry`, `Redactor`, `foundation:doctor` diagnostics, and `/ready` readiness endpoint (`ReadinessController`).
- **`settings`, `profiles`, `sessions-devices`, `theme-support`:** Spatie `SiteSettings`, team-scoped `ScopedSettings` (`scoped_settings`), `ManageSiteSettings` Filament page, `AccountSecurity` active sessions page (`SessionReader`), `ThemeManager` & `ThemeSwitcher`.

---

## 5. Dashboards, Analytics, Reports & Exports

### Dashboards & Widgets
1. **Admin Dashboard (`/admin`, `AdminOverviewWidget`):**
   - Team Members count
   - Properties count
   - Pending Rental Applications (`submitted` + `under_review`)
   - Open Maintenance Requests (excluding `completed`, `cancelled`)
   - Upcoming Viewings (`starts_at >= now()`)
   - Workspaces count
2. **Properties Analytics Widgets (`real-estate-properties-filament`):**
   - `RealEstateOverview`: Territories count, Total Properties, Active Listings (`available`, `published`, `under_offer`), Average Price (formatted in `config('app.currency')`).
   - `PropertiesByStatusChart`: Doughnut chart grouping properties by status. *(Note: Headings/labels in this widget are currently hardcoded in Russian — see Implementation Notes).*
   - `PropertiesByTerritoryChart`: Bar chart grouping properties by territory. *(Note: Headings/labels are currently hardcoded in Russian).*
3. **App Panel Persona Dashboard (`/app`, `RoleWelcomeWidget` & `RoleStatsWidget`):**
   - Dynamically adapts KPI cards to the user's `dashboardRole()`:
     - **Seller:** My Properties, Listings, Offers Received.
     - **Landlord:** Managed Lettings, Open Maintenance, Inspections.
     - **Tenant:** Applications, Lease Agreements, Open Requests.
     - **Contractor:** Assigned Work Orders, Scheduled Work, Open Requests.
     - **Staff/Admin:** Properties, Pending Applications, Upcoming Viewings + shortcut to `/admin`.
     - **Buyer (default):** Saved Properties, Saved Searches, Available Properties.
4. **Onboarding Wizard (`AccountSetupWizard` at `/app/setup`):**
   - 4-step Filament Wizard (`Workspace`, `Connections`, `Tracking`, `Review`) allowing team owners to configure team name, OpenAI key, Walk Score key, Rightmove/Zoopla/OnTheMarket credentials, Google Analytics ID, and Meta Pixel ID stored encrypted/scoped in `ScopedSettings` and applied per request via `ApplyTeamIntegrationSettings`.

### Reports, Printable Views & Exports
- **Property Brochure (`GeneratePropertyBrochure`):** Returns structured brochure payload + printable HTML document.
- **Viewing Calendar Export (`ViewingCalendarExport`):** Generates RFC 5545 `.ics` calendar file for single viewings or full team schedules.
- **VR Design Export (`VrDesignService::export`):** Downloads full JSON 3D scene/furniture/materials/lighting payload (`GET /designs/{designId}/export`).
- **Saved Reports (`SavedReportController`):** Persists custom report definitions (`name`, `type`, `filters`, `is_shared`), runs via `GET /{savedReport}/run`, and streams CSV via `GET /{savedReport}/export` *(minimal stub implementation — see Implementation Notes)*.
- **Portal Reports (`PortalReportResource`):** Tracks conversion, source, fee, time-to-complete, occupancy, and compliance metrics across portals.
- **Home Reports (`HomeReport`):** Supports uploading and storing PDF survey/energy reports per property.

---

## 6. Indian Business & Compliance Features

Based on direct inspection of the codebase (`modules/`, `config/`, `database/`, `resources/`):

- **What IS NOT implemented (Honest Gap Disclosure):**
  - **No Indian Tax / GST Engine:** There is no GST, CGST, SGST, IGST, TDS (Section 194-IA), HSN/SAC code, or Indian state-wise Stamp Duty / Registration calculation. (`CalculateStampDuty` and `EstimatePropertyTax` implement UK SDLT bands and US/generic estimates only.)
  - **No RERA Compliance Fields:** No RERA registration number, carpet area vs super built-up area split, RERA project ID, or promoter disclosure workflow exists.
  - **No Indian KYC / Identity Fields:** No Aadhaar, PAN, GSTIN, or Driving License validation/storage fields exist.
  - **No INR `₹` Default or Indian Numbering Format:** `currency-context` defines `USD`, `EUR`, `GBP`, `JPY`, `KWD`, `TJS` in `config/currency.php` (`INR` is not listed out-of-the-box, and `GeneratePropertyBrochure` formats prices with a hardcoded `£` prefix).
  - **No Indian Payment Modes or Messaging Channels:** No UPI, NEFT, RTGS, Cheque/DD ledger, Razorpay/Cashfree/PayU gateway, or WhatsApp / Indian DLT SMS hooks exist (`NullPaymentGateway` is the only active payment adapter; messaging is email + optional Telegram OAuth).

- **What IS present that supports localization/adaptation for India:**
  - **Configurable Multi-Currency Engine (`currency-context`):** Adding `INR => ['minor_units' => 2, 'symbol' => '₹']` to `config/currency.php` and setting `APP_CURRENCY=INR` enables `Intl` `NumberFormatter` (`en_IN`) currency formatting and live FX conversion via `open.er-api.com`.
  - **Generic Tax Mode (`EstimatePropertyTax`):** Supports a `generic` country fallback accepting custom `tax_rate` and `country_name` parameters.
  - **Configurable Terminology & Statuses (`real-estate-core`):** Agencies can customize domain terminology and entity status labels per team and locale via `Terminology` and `StatusDefinition` without touching core code.
  - **Multi-Locale & RTL Foundation:** Full Laravel localization infrastructure (`localization-core`, `SetLocale`, `LanguageSwitcher`), extendable with `hi`/`en_IN` translation files.

---

## 7. Data Model & Core Entities

All 78 Eloquent models live under `modules/*/src/Models/` (with `App\Models\User` extending `Liberu\RealEstate\Application\Models\User`). Domain models carry `team_id` and soft deletes.

| Domain Group | Core Models & Tables | Key Relationships |
|---|---|---|
| **Identity & Tenancy** | `User`, `Team`, `Organization`, `Membership`, `TeamInvitation`, `ConnectedAccount`, `Role`, `Permission` | `User` ↔ `Team` (`allTeams`, `latestTeam`); `Team` scopes all `BelongsToTeam` models; `Role`/`Permission` team-scoped via `team_id`. |
| **Agency Core** | `Agency`, `Branch`, `Territory`, `NumberSequence`, `Terminology`, `StatusDefinition`, `AuditEntry`, `Communication`, `CalendarEntry` | `Branch` & `Territory` belong to `Team`; `Communication` (`morphTo` related); `CalendarEntry` → `Branch`, `Property`. |
| **Properties & Geo** | `Property`, `PropertyHistory`, `PropertyUnit`, `PropertyKey`, `PropertyCategory`, `PropertyTemplate`, `PropertyFavorite`, `PropertySavedSearch`, `PropertyPriceAlert`, `PropertyReview`, `CommunityEvent`, `Neighborhood`, `NeighborhoodReview`, `Region`, `City`, `District` | `Property` → `Team`, `Branch`, `Territory`, `Region`, `City`, `District`, `Neighborhood`, `PropertyCategory`, `PropertyTemplate`, `agent_id`; `hasMany` `PropertyHistory`, `PropertyUnit`, `PropertyKey`, `PropertyFavorite`, `PropertyReview`. |
| **Parties & Leads** | `Party`, `PartyRelationship`, `PartyReview`, `Contact`, `ContactMessage`, `Lead` | `Party` ↔ `Party` via `PartyRelationship`; `Lead` → `Property`, `assigned_to` (`User`), `source_contact_message_id` (`ContactMessage`). |
| **Sales Pipeline** | `Instruction`, `Listing`, `MatchProfile`, `Valuation`, `Viewing`, `ViewingFeedback`, `Offer`, `OfferEvent`, `SalesProgression` | `Instruction`, `Listing`, `Valuation`, `Viewing`, `Offer` → `Property`, `Party`; `Viewing` → `ViewingFeedback`; `Offer` → `OfferEvent`; `SalesProgression` → `Property`, `Offer`. |
| **Lettings** | `Letting`, `RentalApplication`, `LeaseAgreement`, `RentalCharge` | `Letting`, `RentalApplication`, `LeaseAgreement`, `RentalCharge` → `Property`, `Party` (`tenant_party_id`, `landlord_party_id`); `LeaseAgreement` self-references `renewal_of_id`. |
| **Property Management** | `ManagementRecord`, `Inspection`, `MaintenanceRequest`, `VendorQuote`, `WorkOrder`, `WorkOrderUpdate` | `MaintenanceRequest` → `Property`, `Party`, `vendor_id`; `VendorQuote` → `MaintenanceRequest`, `Vendor`; `WorkOrder` → `MaintenanceRequest`, `assigned_to` (`User`), `hasMany` `WorkOrderUpdate`. |
| **Media & E-Sign** | `MediaDocument`, `DocumentCategory`, `DocumentTemplate`, `DocumentVersion`, `DocumentSignature`, `HomeReport`, `DocumentEnvelope`, `DocumentParticipant`, `DocumentEnvelopeSignature` | `DocumentTemplate` → `DocumentEnvelope` → `DocumentParticipant` → `DocumentEnvelopeSignature`; `MediaDocument` ↔ `DocumentCategory`; `HomeReport` → `Property`. |
| **Marketing, Portals & VR** | `MarketingCampaign`, `NewsArticle`, `PortalReport`, `SavedReport`, `DashboardLayout`, `RightmoveSync`, `ZooplaSync`, `OnTheMarketSync`, `VrDesign` | `MarketingCampaign`, `PortalReport`, `*Sync` → `Property`, `Listing`; `VrDesign` → `Property`, `User`. |
| **Platform Ops** | `ActivityLogEntry` | Tamper-evident hash-chained `activity_log` records. |

---

## 8. APIs, Automation & Integrations

### REST API (`routes/api.php` across 39 `-api` modules)
Authenticated via **Laravel Sanctum** (`auth:sanctum` + `Idempotency` middleware support) with consistent JSON Resource responses:
- **Auth & Search:** `POST/DELETE /api/v1/auth/token`, `GET /api/v1/auth/user`, `POST /api/v1/auth/register`, `GET /search/users`, `GET /search/all`.
- **Core & Public:** Public territories (`GET /api/v1/public/territories`), branches, agencies, territories, numbering (`POST /api/v1/real-estate/numbering/{key}/next`), terminology, statuses, communications, calendar entries.
- **Properties & Discovery:** CRUD, transitions, favorites, similar properties, comparison, tax estimate, walkability score fetch, QR code, share-to-friend, history, units, keys, saved searches, price alerts, community events, categories, templates.
- **Pipeline & Transactions:** Full CRUD + workflow endpoints for instructions (`/transition/{status}`), listings (`/transition/{status}`, section updates), matching (`/calculate-score`, `/recommend-properties`), valuations (`/calculate-home`, `/calculate-property`, `/calculate-neural-property`, `/calculate-mortgage`, `/calculate-rental-yield`, `/schedule`, `/complete`, `/convert`, `/comparables`), viewings (`/availability`, `/confirm`, `/complete`, `/cancel`, `/no-show`), offers (`/transition/{status}`, `/proof`, `/timeline`), sales progressions (`/transition/{status}`, section updates).
- **Lettings & Management:** Lettings, rental charges, lease agreements (`/renew`, `/notice`), rental applications (`/screening`, `/decision`), management records, work orders (`/updates`), vendor quotes (`/decision`), maintenance requests, inspections.
- **Documents, VR & Portals:** Media documents (`/rights`, `/reorder`, `/retention`, `/brochure`), document envelopes & signing (`/templates/{id}/envelopes`, `/envelopes/{id}/participants/{id}/sign`), Home Reports, virtual staging (`/staging/styles`, `/staging/upload`, `/staging/{id}/stage`), VR Design studio (15 routes), Marketing campaigns & News, Saved Reports (`/run`, `/export`), Rightmove/Zoopla/OnTheMarket (`/sync`), plus `/status` health endpoints across foundation modules and `/ready` readiness check.

### Scheduled Tasks (`routes/console.php`) & Artisan Commands
- **Scheduled Jobs:**
  - `check-price-alerts` (hourly) → `CheckPriceAlerts`
  - `check-saved-search-alerts` (hourly) → `CheckSavedSearchAlerts`
  - `dispatch-scheduled-campaigns` (every 5 minutes) → `DispatchScheduledCampaigns`
  - `backup:run` (daily 03:00), `backup:clean` (03:30), `backup:monitor` (04:00) via `spatie/laravel-backup`
- **Custom Artisan Commands (11):**
  - `foundation:doctor` — verifies PHP extensions, writable paths, and module composition
  - `modules:list`, `modules:status`, `modules:validate`, `modules:cache`, `modules:clear`, `features:list`
  - `search:reindex {type?}` — rebuilds local search indexes
  - `theme:validate`, `theme:cache`, `theme:clear`

### External Integrations
- **Property Portals:** Rightmove (OAuth2), Zoopla (mTLS certificate), OnTheMarket (mTLS certificate) — configurable globally or per-team via `AccountSetupWizard`.
- **AI & Location:** OpenAI Chat Completions (`services.openai`), Walk Score API (`services.walkscore`), MyMemory Translation (`localization-mymemory`, disabled by default), ExchangeRate-API (`open.er-api.com`, disabled by default via `EXCHANGE_RATES_ENABLED`).
- **OAuth & Analytics:** Socialite/Socialstream (GitHub, Google, Facebook, Twitter/X, Telegram), Google Analytics 4 (`analytics-google`, disabled by default), Meta Pixel (`analytics-meta`, disabled by default), Sentry error monitoring.
- **Outbound Webhooks:** `webhooks` module with HMAC-SHA256 signing and retry schedules.

---

## 9. Deployment & Hosting Readiness

### Hosting & Thrumble Managed Free-Hosting Compatibility
- **Zero-Dependency Local Mode:** `.env.example` defaults to `DB_CONNECTION=sqlite`, `SESSION_DRIVER=database`, `QUEUE_CONNECTION=database`, `CACHE_STORE=database`, `FILESYSTEM_DISK=local`, and `MAIL_MAILER=log`. This runs cleanly on single-node PHP 8.5 + SQLite or MySQL/PostgreSQL setups (such as Thrumble's managed hosting) without requiring external Redis/Horizon/Reverb unless scaling horizontally.
- **Production Container & Kubernetes Stack Included:**
  - `Dockerfile`: Multi-stage PHP 8.5 Alpine build with RoadRunner/Octane, `supercronic` scheduler, Supervisor, and pre-baked `modules/` + `themes/`.
  - `docker-compose.yml`: Profiles for `app` (Octane + scheduler), `worker`, `reverb` (WebSockets), `mysql:8.0`, `redis:7-alpine`, and `mailpit`.
  - `k8s/`: Full Kustomize manifests (`base/` + `development`/`production` overlays with HPA, Horizon, Reverb, Queue Worker, MySQL StatefulSet, Redis, NGINX, NetworkPolicy, ResourceQuota, and `deploy.sh` / `validate.sh`).
  - `install.sh`: Automated installation helper script.
- **Demo Data & Seeders:** `php artisan migrate --seed` populates `Default` team, 7 demo territories, all 10 roles with Shield permissions, `admin@example.com` (`super_admin`), and representative properties (`PropertySeeder`).

### Implementation Notes & Observed Gaps
To ensure complete transparency for sales, engineering, and buyers:
1. **Saved Report Export & Run (`SavedReportController`):** `GET /saved-reports/{id}/export` currently streams a minimal placeholder CSV (`"report\n{type}\n"`), and `/run` returns the saved filter configuration JSON rather than executing dynamic SQL report aggregation.
2. **Hardcoded Currency & Locale Quirks:** `GeneratePropertyBrochure` hardcodes `'£'` instead of using `currency-context` or `$property['currency']`; `PropertiesByStatusChart` and `PropertiesByTerritoryChart` have Russian headings/labels (`'Объекты по статусам'`, `'Объекты по территориям'`); `PropertySeeder` seeds Russian/Tajikistan test listings (`TJS`).
3. **Virtual Staging (`VirtualStagingController`):** Creates a staged `MediaDocument` record referencing the original uploaded `path` with `metadata.staging_style` rather than calling an external generative AI image-editing service.
4. **Blockchain Schema Columns (`LeaseAgreement` / `RentalApplication`):** Tables include `ethereum_address`, `smart_contract_address`, `contract_status`, `contract_deployed_at`, `agreement_hash`, and `blockchain_network` columns exposed via API/forms, but there is no Web3/on-chain deployment service implemented.
5. **Viewing Payments (`real-estate-viewings`):** Uses `NullPaymentGateway` by default — bookings are confirmed without collecting payment unless a custom `PaymentGateway` implementation is bound.
6. **Marketing Channels (`SendMarketingCampaign`):** Only `channel = 'email'` dispatches emails (`CampaignMail`) to explicit `audience.emails` arrays; SMS, social, or automated CRM-list targeting channels are metadata-only.
7. **Disabled-by-Default Adapters:** `analytics-google`, `analytics-meta`, and `localization-mymemory` have `default_enabled: false` in `module.json` and require enabling via `MODULES_ENABLED` + credentials.
8. **QR Code Service (`GeneratePropertyQrCode`):** Generates URLs pointing to Google Chart API (`chart.googleapis.com/chart`), which is deprecated externally and may need replacing with a local SVG/PNG QR library (e.g. `endroid/qr-code` or `simplesoftwareio/simple-qrcode`) for production.
