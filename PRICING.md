# Thrumble Real Estate — India Pricing & Plans (Thrumble)

> **Enterprise-Grade Brokerage, Developer & Property Management Platform — Now with ₹0 Cloud Server Bills.**
> Built for Indian multi-branch real estate brokerages, lettings & property management firms, and residential/commercial developers. **Free Managed Cloud Hosting (Mumbai / Hyderabad)** included on every plan. All prices in **INR (`₹`)**, exclusive of **18% GST** (SAC `998314`, full GST Tax Invoice for Input Tax Credit).

---

## 1. Pricing Plans Overview (Monthly & Annual)

Save **2 Months Free (~16.7% off)** on subscription fees **plus 50% OFF the One-Time Setup Fee** when you choose Annual Billing.

| Plan | Ideal For | Monthly Price | Annual Price *(2 Months Free)* | Effective Monthly *(Annual)* | Standard Setup Fee *(Monthly)* | Annual Setup Fee *(50% Off)* | Free Managed Hosting Tier |
|---|---|---:|---:|---:|---:|---:|---|
| **Starter** | **Boutique Brokerage**<br>Up to 10 Agents, 1 Office | **₹1,499/mo** | **₹14,990/yr**<br>*(save ₹2,998/yr)* | ~₹1,249/mo | ₹4,499 | **₹2,250** | **Indian Cloud Basic**<br>`yourbusiness.thrumble.in` + SSL, 5 GB SSD, 7-day backups |
| **Growth** ⭐ **MOST POPULAR** | **Growing Agency / Developer**<br>Up to 35 Agents, 3 Branches | **₹2,999/mo** | **₹29,990/yr**<br>*(save ₹5,998/yr)* | ~₹2,499/mo | ₹7,499 | **₹3,750** | **Indian Cloud Business**<br>Custom domain + SSL, 25 GB SSD, 30-day backups |
| **Enterprise** | **Multi-City Brokerage / Builder**<br>Unlimited + API & VR | **₹5,999/mo** | **₹59,990/yr**<br>*(save ₹11,998/yr)* | ~₹4,999/mo | ₹14,999 | **₹7,500** | **Indian Cloud Priority**<br>High-priority node, custom domain + wildcard SSL, 100 GB SSD, 90-day backups + on-demand snapshots |

> **Core Plan Caps at a Glance:**
> - **Starter:** Up to 10 agents · 1 office · 500 active listings · 5 GB media storage
> - **Growth:** Up to 35 agents · Up to 3 branches · 2,500 active listings · Sequential e-Signatures & 7-factor buyer/tenant matching · 25 GB storage
> - **Enterprise:** Unlimited agents & branches · Unlimited listings · Full REST API & HMAC webhooks · VR Interior Design Studio · Indian RERA/INR localization setup · 100 GB storage

---

## 2. Free Managed Cloud Hosting Included (₹0 Server Bills)

Most enterprise real estate platforms either charge extra for dedicated cloud hosting or force you to manage your own VPS, SSL certificates, Redis/database tuning, and backups. **Every Thrumble Real Estate plan includes fully managed cloud hosting in India at ₹0 extra cost.**

| Hosting & Infrastructure Capability | Starter | Growth ⭐ | Enterprise |
|---|---|---|---|
| **Cloud Data Region** | India (Mumbai / Hyderabad) | India (Mumbai / Hyderabad) | High-Priority Indian Cloud Node (Mumbai / Hyderabad) |
| **Domain & HTTPS SSL** | Free `yourbusiness.thrumble.in` subdomain + Auto-SSL | Free Custom Domain Mapping (`crm.youragency.in`) + SSL | Custom Domain + Wildcard SSL (`*.youragency.in`) |
| **Managed SSD Media & DB Storage** | 5 GB SSD | 25 GB SSD | 100 GB SSD |
| **Automated Encrypted DB Backups** | Daily (`03:00` IST) · **7-day retention** | Daily (`03:00` IST) · **30-day retention** | Daily (`03:00` IST) · **90-day retention** + On-Demand Snapshots |
| **Security Patches & Updates** | Zero-downtime security updates | Automated uptime monitoring & zero-downtime updates | Priority SLA, proactive health diagnostics & zero-downtime updates |
| **Production Stack Management** | Managed PHP 8.5 / Laravel 13 runtime, database & queue workers | Managed runtime, queue workers & scheduled alert/campaign jobs | Priority compute allocation, Octane/Horizon/Reverb readiness & `/ready` health monitoring |

### How Much Does Free Managed Hosting Save You?
Running an equivalent multi-tenant Laravel + MySQL/PostgreSQL + queue worker + automated backup stack independently on AWS Mumbai, DigitalOcean Bangalore, or Azure Central India typically costs an Indian brokerage:
- **Cloud Compute, Managed DB & SSD Storage:** ₹1,000–₹3,000/mo (₹12,000–₹36,000/yr)
- **SSL, Automated Backups, Uptime Monitoring & DevOps Patching:** ₹500–₹2,000/mo (₹6,000–₹24,000/yr)
- **Total Hosting & DevOps Savings:** **₹18,000–₹60,000/year saved** — already built into your Thrumble Real Estate subscription.

---

## 3. Detailed Feature Comparison Across Plans

All features below reflect **verified modules currently implemented in the Thrumble Real Estate codebase** (54 domain & foundation modules, 78 models, 314+ routes, dual Filament 5 panels). Features requiring external Indian gateways or custom localization beyond core configuration are listed transparently in **Section 5**.

### A. Capacity, Tenancy & Organization (`tenancy`, `real-estate-core`)

| Feature / Module Capability | Starter | Growth ⭐ | Enterprise |
|---|---|---|---|
| **Team-Scoped Multi-Tenant Workspace (`/admin` Panel)** | ✅ 1 Office | ✅ Up to 3 Branches | ✅ Unlimited Agencies & Branches |
| **Persona-Aware Customer & Partner Portal (`/app` Panel)** *(Buyer, Seller, Landlord, Tenant, Contractor, Host, Sales Agent)* | ✅ | ✅ | ✅ |
| **Active Agent / Staff Seats** | Up to 10 Agents | Up to 35 Agents | **Unlimited** |
| **Active Property Listings** | Up to 500 | Up to 2,500 | **Unlimited** |
| **Agencies, Branches & GeoJSON Territories** (`Agency`, `Branch`, `Territory`) | 1 Branch | Up to 3 Branches | Unlimited |
| **Thread-Safe Sequential Numbering** (`NumberSequence` e.g. `RE000001`) | ✅ | ✅ | ✅ |
| **Custom Terminology & Dynamic Statuses per Team** (`Terminology`, `StatusDefinition`) | ✅ | ✅ | ✅ |
| **Shared Team Calendar & Polymorphic Comms Log** (`CalendarEntry`, `Communication`) | ✅ | ✅ | ✅ |

### B. Property Inventory, Geo-Search & Discovery (`real-estate-properties`)

| Feature / Module Capability | Starter | Growth ⭐ | Enterprise |
|---|---|---|---|
| **95-Column Property Inventory** (16 property types, 19 statuses, sale/rent/daily) | ✅ (Up to 500) | ✅ (Up to 2,500) | ✅ (Unlimited) |
| **Geo Hierarchy & Neighborhood Profiles** (`Region` → `City` → `District` → `Neighborhood`, Reviews, Community Events) | ✅ | ✅ | ✅ |
| **Multi-Unit Building / Tower Inventory (`PropertyUnit`) & Branch Key Tracking (`PropertyKey`)** | ✅ | ✅ | ✅ |
| **Interactive Leaflet Map (`PropertyMap`) & 4-Property Comparison (`PropertyComparison`)** | ✅ | ✅ | ✅ |
| **Wishlist (`PropertyFavorite`), Property History Diffs & Moderated Reviews** | ✅ | ✅ | ✅ |
| **Hourly Saved Search Alerts & Price Drop/Change Alerts** (`CheckSavedSearchAlerts`, `CheckPriceAlerts`) | ✅ | ✅ | ✅ |
| **HTML Property Brochure Generator (`GeneratePropertyBrochure`) & Share-to-Friend** | ✅ | ✅ | ✅ |
| **AI Property Descriptions (`GeneratePropertyDescription` via OpenAI / deterministic fallback)** | ✅ *(BYO OpenAI key or fallback)* | ✅ *(BYO OpenAI key or fallback)* | ✅ *(BYO OpenAI key or fallback)* |
| **Walkability/Transit Scores (`FetchWalkabilityScores`) & AR Tour Config (`ConfigurePropertyArTour`)** | ❌ | ✅ | ✅ |
| **Custom Property Templates (`PropertyTemplate`) & Property Categories** | ✅ | ✅ | ✅ |

### C. CRM, Automated Lead Pipeline, Matching & Viewings (`real-estate-parties`, `leads`, `matching`, `viewings`)

| Feature / Module Capability | Starter | Growth ⭐ | Enterprise |
|---|---|---|---|
| **Party Graph & Multi-Channel Contacts** (`Party`, `PartyRelationship`, `Contact`, GDPR consent) | ✅ | ✅ | ✅ |
| **Public Enquiry Form (`/contact`) → Auto-Lead Conversion** (`CreateLeadFromContactMessage`) | ✅ | ✅ | ✅ |
| **Event-Driven Lead Pipeline** (`new` → `contacted` → `qualified` → `viewing` → `offer` → `won`/`lost`) | ✅ | ✅ | ✅ |
| **Lead Assignment (`AssignLead`) & Numeric Lead Scoring (0–255)** | ✅ | ✅ | ✅ |
| **Viewing Scheduling, Slot Conflict Check & `.ics` Calendar Export** (`ViewingCalendarExport`) | ✅ | ✅ | ✅ |
| **Post-Viewing Feedback Emails & Summaries** (`RequestViewingFeedback`, `ViewingFeedback`) | ✅ | ✅ | ✅ |
| **Weighted 7-Factor Buyer/Tenant Matching Engine** (`CalculateMatchScore` — price, location, size, features, type, school, transit) | ❌ | ✅ | ✅ |
| **Automated Property Recommendations (`RankPropertyRecommendations`)** | ❌ | ✅ | ✅ |

### D. Instructions, Offers, Valuations & Sales Progression (`instructions`, `listings`, `offers`, `valuations`, `sales-progression`)

| Feature / Module Capability | Starter | Growth ⭐ | Enterprise |
|---|---|---|---|
| **Vendor/Landlord Instructions & Ownership/AML Checklist (`Instruction`)** | ✅ | ✅ | ✅ |
| **Channel-Ready Listings & Sectioned Publication Controls (`Listing`)** | ✅ | ✅ | ✅ |
| **Formal Offer Management with Single-Accepted-Offer Guard (`TransitionOffer`)** | ✅ | ✅ | ✅ |
| **Immutable Offer Event Timeline (`OfferEvent`) & Proof-of-Funds Logging** | ✅ | ✅ | ✅ |
| **Valuation Workflow & Comparable Analysis (`Valuation`, `CalculateComparables`)** | ✅ | ✅ | ✅ |
| **Heuristic & Neural Valuation Estimators + Investment ROI Analyzer** (`GeneratePropertyValuation`, `AnalyzePropertyInvestment`) | ❌ | ✅ | ✅ |
| **Financial Calculators (`/calculators`)**: Mortgage Amortization, Rental Yield, Moving Cost, Generic/UK Tax Estimator | ✅ | ✅ | ✅ |
| **Sales Progression Pipeline** (`chain`, `milestones`, `professionals`, `completion_controls` — exchange to completion) | ❌ | ✅ | ✅ |

### E. Lettings, Tenant Screening & Property Management (`real-estate-lettings`, `real-estate-property-management`)

| Feature / Module Capability | Starter | Growth ⭐ | Enterprise |
|---|---|---|---|
| **Online Rental Applications (`/apply/{property}`) & Multi-Check Screening Gate** (`DecideRentalApplication`) | ❌ | ✅ | ✅ |
| **Lease Agreements (`LeaseAgreement`), Deposit Tracking, Renewals & Legal Notices** | ❌ | ✅ | ✅ |
| **Rental Charge Ledger (`RentalCharge` — pending, paid, overdue)** | ❌ | ✅ | ✅ |
| **Property Inspections (`Inspection`: check-in, routine, mid-tenancy, check-out)** | ❌ | ✅ | ✅ |
| **Tenant Maintenance Requests (`MaintenanceRequestForm`) & Vendor Quote Approvals (`VendorQuote`)** | ❌ | ✅ | ✅ |
| **Contractor Work Orders (`WorkOrder`), Field Progress Updates & Customer Portal View** | ❌ | ✅ | ✅ |

### F. E-Signatures, Marketing, VR Studio & International Portals (`media-and-documents`, `marketing`, `vr-design`, `portals`)

| Feature / Module Capability | Starter | Growth ⭐ | Enterprise |
|---|---|---|---|
| **Media Document Library (`MediaDocument`), Access Rights & Retention Policies** | ✅ (5 GB) | ✅ (25 GB) | ✅ (100 GB) |
| **Versioned Document Templates (`DocumentTemplate` with `{{ variable }}` placeholders)** | ✅ | ✅ | ✅ |
| **Sequential Multi-Party E-Signature Envelopes (`DocumentEnvelope`) with SHA-256 Hash Verification** | ❌ | ✅ | ✅ |
| **Home Reports & PDF Survey Attachments (`HomeReport`)** | ❌ | ✅ | ✅ |
| **Virtual Staging Metadata Tagging (`VirtualStagingController`)** *(tags & groups staged photo records; no external AI image generation built-in)* | ❌ | ✅ | ✅ |
| **Scheduled Email Marketing Campaigns (`DispatchScheduledCampaigns` every 5 min) & Public News/Blog (`/news`)** | ✅ *(Email campaigns)* | ✅ *(Email campaigns)* | ✅ *(Email campaigns)* |
| **3D / VR Interior Design Studio (`VrDesignService`, `DesignStudio` room/furniture/materials/lighting + JSON export)** | ❌ | ❌ | ✅ |
| **International Portal Sync** (Rightmove OAuth2, Zoopla mTLS, OnTheMarket mTLS — *for UK/NRI desks; BYO portal credentials*) | ❌ | ❌ | ✅ |
| **Portal Analytics (`PortalReport`) & Saved Report Filter Presets (`SavedReport`)** *(Note: CSV export endpoint is currently a minimal stub)* | ❌ | ✅ | ✅ |

### G. Security, Governance, APIs & Indian Localization (`audit`, `roles-permissions`, `api-access`, `webhooks`, `currency-context`)

| Feature / Module Capability | Starter | Growth ⭐ | Enterprise |
|---|---|---|---|
| **10 Seeded Roles & 25 Team-Scoped Eloquent Policies** (Filament Shield + Spatie Permission) | ✅ | ✅ | ✅ |
| **TOTP 2FA, Trusted Devices & WebAuthn Passkeys** (`two-factor-authentication`, `spatie/laravel-passkeys`) | ✅ | ✅ | ✅ |
| **OAuth Social Login + Telegram Login** (`Socialstream`: Google, Facebook, LinkedIn, GitHub, Telegram) | ✅ | ✅ | ✅ |
| **Tamper-Evident HMAC-SHA256 Hash-Chained Audit Log (`activity_log`)** | ❌ | ✅ | ✅ |
| **Break-Glass Emergency Access & Separation-of-Duty Controls (`roles-permissions`)** | ❌ | ❌ | ✅ |
| **Sanctum REST API (`314+` routes) with Idempotency Keys & Service Identities (`api-access`)** | ❌ | ❌ | ✅ |
| **Signed Outbound Webhooks (`webhooks` with HMAC-SHA256 & replay protection)** | ❌ | ❌ | ✅ |
| **Google Analytics 4 & Meta Pixel Tracking (`AccountSetupWizard`)** | ✅ | ✅ | ✅ |
| **INR `₹` Formatting (`currency-context`) & Custom Terminology/Status Localization Setup** | Configurable (`APP_CURRENCY`) | Configurable (`APP_CURRENCY`) | **✅ Included in Onboarding** *(INR + RERA field/template setup)* |

> **Honest Scope Note:** Out-of-the-box, the codebase carries UK/international heritage defaults (e.g., UK Stamp Duty calculator, Rightmove/Zoopla/OnTheMarket syndication, a hardcoded `£` symbol in `GeneratePropertyBrochure`, and `NullPaymentGateway`). On **Enterprise**, our onboarding team performs the **Indian RERA/INR localization setup** (configuring `INR` `₹` formatting, Indian terminology/status workflows, RERA project/carpet-area metadata templates, and brochure currency configuration). Dedicated Indian GST invoicing, TDS 194-IA, Razorpay/UPI gateways, and WhatsApp/DLT SMS integrations are available as clean, fixed-price add-ons in **Section 5**.

---

## 4. One-Time Setup & Onboarding Fee Breakdown

Every plan includes structured, white-glove onboarding from our Indian implementation team so your brokerage or builder team goes live without IT headaches. **Choose Annual Billing to get 50% OFF the Setup Fee.**

| Onboarding Component | Starter (`₹4,499` · **₹2,250 Annual**) | Growth (`₹7,499` · **₹3,750 Annual**) | Enterprise (`₹14,999` · **₹7,500 Annual**) |
|---|---|---|---|
| **Cloud Provisioning & Domain Setup** | `yourbusiness.thrumble.in` + SSL + daily 7-day backup verification | Custom domain DNS/SSL + 3 branches + 30-day backup verification | High-priority node + wildcard SSL + unlimited branches + 90-day backup + snapshot check |
| **Master Data & Inventory Import** | Up to 500 listings & 1,000 contacts via structured CSV/XLSX template | Up to 2,500 listings, 5,000 contacts, property units & key registers | Full bulk migration of listings, towers/units, parties, open leads & historical docs |
| **Workflow, Template & Localization Setup** | `APP_CURRENCY=INR`, 10 agent accounts, custom statuses (`StatusDefinition`), email SMTP | Multi-branch permissions, e-signature templates (`DocumentTemplate`), matching criteria, GA4/Meta Pixel | **Full Indian RERA/INR localization setup** (INR `₹` formatting, RERA/carpet-area custom templates, brochure currency fix, API tokens & webhook endpoints) |
| **Live Staff Training (English & Hindi)** | 1 × 90-min remote session for Admin & Agents | 2 × 90-min remote sessions (Sales CRM + Lettings/Maintenance) | 4 × 90-min role-based sessions (Leadership, Sales, Property Mgmt, IT/API) |
| **Go-Live Hypercare Support** | 14 days priority WhatsApp/email onboarding support | 30 days priority WhatsApp/email onboarding support | 45 days dedicated implementation engineer + Slack/WhatsApp channel |

---

## 5. Optional Add-Ons & Customizations

Only pay for Indian integrations or extra capacity if and when your business needs them:

| Add-On / Customization | Pricing | Details |
|---|---|---|
| **Extra Branch / Office Pack** *(Starter / Growth)* | **₹449/mo** per additional branch *(₹4,490/yr)* | Adds branch record, geo-territory mapping, independent sequential numbering & branch-scoped reporting |
| **Extra Managed SSD Storage** | **₹149/mo** per 25 GB block *(₹1,490/yr)* | High-speed Indian cloud SSD for HD brochures, Home Report PDFs, inspection photos & 3D assets |
| **Extra Agent Seats** *(Starter / Growth)* | **₹99/mo** per active agent *(₹990/yr)* | When you grow beyond 10 (Starter) or 35 (Growth) agents before upgrading tiers |
| **WhatsApp Business API & Indian DLT SMS Gateway** | **₹1,499** one-time setup *(+ actual Meta/DLT pass-through credits)* | Connects viewing reminders, lead alerts & campaign dispatches to your approved Meta/Gupshup/Interakt/MSG91 DLT account |
| **Razorpay / Cashfree / UPI Live Payment Adapter** | **₹1,199** one-time setup | Replaces `NullPaymentGateway` with live UPI, NetBanking, Card & Rent/Booking token collection + webhook reconciliation |
| **Indian GST / TDS Tax Invoice & Tally Export Pack** | **₹4,499** one-time setup | Adds GSTIN/PAN validation, SAC `998314`/brokerage CGST+SGST/IGST invoice layout, Section 194-IA TDS tracking & Tally XML/CSV export |
| **Custom Indian Portal / 99acres / Magicbricks Feed Connector** | **₹5,999** one-time setup per portal | Custom feed adapter built on top of `real-estate-listings` & `real-estate-portals-reporting` (subject to your portal partner API/XML access) |
| **On-Site Staff Training (Metro & Tier-1/2 Cities)** | **₹2,999/day** *(+ travel & stay at actuals)* | Full-day in-person rollout & floor-walk training at your brokerage or developer sales gallery |

---

## 6. Indian Market Positioning & ROI Justification

### How Thrumble Real Estate Compares in India

| Platform | Typical India Pricing (Excl. GST) | Hosting & Infrastructure | Multi-Branch + Lettings + E-Sign + VR |
|---|---|---|---|
| **Sell.Do** | ~₹15,000 – ₹45,000+/mo *(per-user/tier + setup)* | Vendor SaaS | Strong developer CRM, but lacks built-in lettings/maintenance work orders & 3D/VR studio |
| **LeadSquared Real Estate** | ~₹12,000 – ₹40,000+/mo *(seat-based)* | Vendor SaaS | Lead & call automation focus; requires separate tools for property management, inspections & e-sign |
| **4QT** | ~₹15,000 – ₹50,000+/mo *(enterprise ERP licensing)* | Self-hosted / Extra cloud fees | Builder ERP heavy; high implementation cost & steeper learning curve for brokerages |
| **Salesforce Propertybase** | ~₹25,000 – ₹60,000+/mo *(USD per-user licensing)* | Cloud SaaS + costly SI consulting | High FX exposure and ₹2L–₹10L+ SI setup fees |
| **Thrumble Real Estate** | **₹1,499 – ₹5,999/mo** *(flat tier pricing, INR)* | **₹0 Free Managed Indian Cloud Hosting** | **Unified CRM + Matching + Viewings + Offers + Sales Progression + Lettings + Maintenance + E-Sign + VR Studio** |

### Concrete ₹ ROI Calculation for an Indian Brokerage / Developer

Consider a typical **15-agent Indian brokerage or builder sales team** on **Thrumble Growth Annual** (`₹29,990/yr` + `₹3,750` one-time setup = **₹33,740** Year-1 pre-GST / **₹39,813** incl. 18% GST, or **~₹2,499/mo** recurring — just **~₹82/day**):

1. **Recover Just 1 Leaked Deal per Quarter:**
   - Average Indian residential property ticket size: **₹75,00,000** (₹75 Lakh).
   - Typical brokerage commission (1%–2%): **₹75,000 – ₹1,50,000 per deal**.
   - With automated `/contact` → `Lead` capture, hourly `SavedSearch` & `PriceAlert` emails, weighted 7-factor buyer matching, and viewing follow-up loops, **preventing even ONE missed follow-up or double-booked deal per year** generates **₹75,000–₹1,50,000** — paying for **250% to 500% (2.5×–5×) of the entire annual platform cost (`₹29,990/yr`) from a single deal**.
2. **Eliminate External Tool Sprawl:**
   - Separate CRM (₹10,000/mo) + E-signature tool (₹2,500/mo) + Cloud VPS/backups (₹2,500/mo) = **₹15,000/mo (₹1,80,000/yr)**.
   - Thrumble Growth Annual at **~₹2,499/mo effective** (`₹29,990/yr`) saves **₹1,50,010/yr** in software & server bills alone — before counting productivity gains.
3. **Payback Period:** Less than **1 closed rental lease or a single residential sale** covers **multiple years** of the platform.

---

## 7. Billing Terms, GST & Frequently Asked Questions

### Billing, Taxes & Payment Terms
- **Currency & GST:** All prices are quoted in Indian Rupees (`INR` / `₹`) and are **exclusive of 18% GST** (SAC **`998314`** — IT Software & Cloud Services). Every invoice includes our GSTIN and your company GSTIN so registered businesses can claim **100% Input Tax Credit (ITC)**.
- **Annual Billing Advantage:** Annual plans bill **10 months for 12 months of service (2 Months Free)** plus **50% OFF the One-Time Setup Fee** (saving **₹2,998/yr** on Starter, **₹5,998/yr** on Growth, and **₹11,998/yr** on Enterprise on subscription fees alone).
- **Accepted Payment Modes:**
  - **Monthly & Annual:** UPI (QR / Intent), NEFT / RTGS / IMPS, Corporate Credit & Debit Cards, NetBanking.
  - **Annual Plans Only:** Account Payee Cheque / Demand Draft (activated upon clearance).
- **Upgrades & Downgrades:**
  - **Upgrades** take effect immediately on a pro-rata basis for the remaining billing cycle (with instant expansion of agent seats, branches, and SSD storage).
  - **Downgrades** take effect at the start of the next billing cycle, provided your active agent count, branches, and storage fall within the target tier limits.
- **Data Ownership & Export Guarantee:** **100% of your listings, CRM contacts, leads, offer timelines, documents, and audit logs belong to you.** You can export data at any time via API/CSV or request a full encrypted database & media archive upon offboarding (retained for 30 days post-cancellation).
- **Cancellation Policy:** Monthly subscriptions can be cancelled anytime with **15 days' notice** before the next billing date (no lock-in penalties). Annual subscriptions are non-refundable mid-term after the 14-day onboarding window, and your workspace remains active through the paid annual term.

### Frequently Asked Questions (FAQs)

**1. Are there any hidden per-user or hosting fees on top of ₹1,499 / ₹2,999 / ₹5,999?**
No. Starter covers up to 10 agents, Growth covers up to 35 agents, and Enterprise includes **unlimited agents and branches**. Managed Indian cloud hosting (Mumbai/Hyderabad), SSL, daily backups, and security updates are **100% free and included**. You only pay extra if you choose optional add-ons (like WhatsApp DLT credits or custom Razorpay/GST modules) or exceed your plan's agent/branch/storage limits.

**2. Is Thrumble Real Estate ready for Indian RERA, INR (`₹`), and GST out of the box?**
Let's be completely transparent: the core platform ships with a configurable multi-currency engine (`currency-context` supports `INR` `₹` formatting via `APP_CURRENCY=INR`) and customizable terminology/statuses, while some default codebase templates/calculators originate from UK/international real estate (e.g., UK Stamp Duty, Rightmove/Zoopla sync, and a `£` prefix in the default brochure generator). On the **Enterprise** plan, our **Indian RERA/INR localization setup** is included in onboarding; Starter and Growth customers get `INR` currency configuration during setup, and can add the dedicated **Indian GST/TDS Invoice Pack** or **Razorpay/UPI Gateway** anytime from Section 5.

**3. Can our landlords, tenants, buyers, and contractors log in separately from our brokerage staff?**
Yes! Thrumble Real Estate features a dual-panel architecture: your internal team uses the multi-tenant **`/admin` panel**, while buyers, sellers, landlords, tenants, and maintenance contractors get their own persona-aware **`/app` portal** to track listings, submit rental applications, sign e-signature envelopes, raise maintenance tickets, or update contractor work orders.

**4. How secure are e-signatures and deal records?**
Every multi-party e-signature envelope (`DocumentEnvelope`) enforces sequential signing order, records IP address, user agent, and timestamped consent, and stores **SHA-256 `signature_hash` and `content_hash`** values verified via constant-time cryptographic comparison. In addition, Growth and Enterprise plans include a **tamper-evident HMAC-SHA256 hash-chained `activity_log`** for every critical offer, approval, and record change.

**5. Can we connect our existing website, lead forms, or ERP to Thrumble Real Estate?**
Yes. On **Enterprise**, you get full access to the **Sanctum-authenticated REST API (`314+` routes)** with API idempotency keys and **HMAC-SHA256 signed outbound webhooks** to push leads, properties, bookings, or offer events into your website, Tally, or internal BI stack. Even on Starter and Growth, the built-in SEO storefront, Leaflet property map, and `/contact` auto-lead intake work out of the box on your subdomain or custom domain.
