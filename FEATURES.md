# thrumble.audit — Complete Feature Guide

**thrumble.audit** (part of the **Thrumble** product suite; developed by Attrix Technologies, marketed by Infusionn Pvt. Ltd.) is a full-stack **Accounting Practice Management ERP** built specifically for Indian Chartered Accountant (CA) firms, tax practitioners, and audit & assurance practices.

---

## 1. Executive Overview

`thrumble.audit` unifies client relationship management, Indian statutory compliance tracking (GST, ITR, TDS, Advance Tax, ROC), audit engagement execution, encrypted/private client document collection, Kanban task workflows, staff workload balancing, GST-compliant fee billing with PDF generation, multi-channel client communication, and an isolated Client Portal into a single Laravel web application.

### Target Business in India
- **Chartered Accountant (CA) Firms** (sole practitioners to multi-partner firms)
- **Tax & GST Consultancies** managing monthly/quarterly GST, annual ITR, and quarterly TDS filings
- **Audit & Assurance Practices** conducting Statutory Audits, Tax Audits (Sec 44AB), Internal Audits, Stock Audits, and Concurrent Audits

### Core Value Proposition
- **End-to-End Statutory Practice Coverage:** Tracks GST returns, Income Tax Returns (`ITR-1` to `ITR-7`), TDS quarterly returns (`24Q`, `26Q`, `27Q`, `27EQ`), and statutory/tax audits alongside a configurable compliance deadline calendar.
- **Role-Tailored Governance & Data Isolation:** Five distinct user roles (`super_admin`, `partner`, `manager`, `employee`, `client`) ensure partners see firm-wide revenue and audit sign-offs, managers see team workload and review queues, staff see only their assigned clients/tasks/audits, and clients access only their own companies' shared records in `/portal`.
- **Client Self-Service & Document Versioning:** Clients can log into an isolated Client Portal to view pending requests, upload PDF documents with automatic version tracking, track filings, and download GST tax invoice PDFs.
- **Zero Hardcoded Statutory Lock-In:** Configurable `GstReturnType` and `ComplianceRule` engines let firms add custom return types and recurring due-date rules without code edits.

### Codebase Metrics Summary

| Metric | Verified Count / Value |
| --- | --- |
| **Core Functional Modules** | 16 modules |
| **Eloquent Models** | 22 models (`app/Models/`) |
| **HTTP Controllers** | 16 feature controllers + base `Controller` (`app/Http/Controllers/`) |
| **Application Routes** | 84 routes in `routes/web.php` (+ 1 framework `/up` health check) |
| **Database Migrations** | 15 migrations (3 Laravel base + 12 CA practice domain migrations) |
| **User Roles** | 5 roles (`super_admin`, `partner`, `manager`, `employee`, `client`) |
| **Primary Stack** | PHP `^8.3`, Laravel `^13.17`, Bootstrap `^5.3.8`, Chart.js `^4.6.1`, DomPDF `^3.1` |

---

## 2. Technology Stack & Architecture

Verified from `composer.json`, `package.json`, `bootstrap/app.php`, `config/filesystems.php`, and `config/services.php`:

| Layer | Technology / Package | Details |
| --- | --- | --- |
| **Backend Framework** | Laravel `^13.17` on PHP `^8.3` | Classic MVC + dedicated Service Layer (`app/Services/`) |
| **Frontend Styling & UI** | Bootstrap `^5.3.8`, Sass `^1.108.2`, Bootstrap Icons `^1.13.2`, `@popperjs/core` `^2.11.8` | Custom light CA theme (`#f4f7fb` background, `#1e3a5f` navy, `#0d9488` teal, `#0284c7` sky) compiled via Vite `^8.0.0` (`laravel-vite-plugin` `^3.1`) |
| **Charts & Analytics** | Chart.js `^4.6.1` | 4 role-tailored interactive dashboard charts |
| **PDF Generation** | `barryvdh/laravel-dompdf` `^3.1` | A4 GST-compliant Tax Invoice PDFs (`billing.pdf`, `portal.invoices.pdf`) |
| **Excel / CSV Export** | Native PHP `fputcsv` with UTF-8 BOM (`\xEF\xBB\xBF`) | Clean INR/Unicode rendering in Microsoft Excel across 10 practice reports |
| **Authentication & RBAC** | Session-based Laravel Auth + `EnsureRole` (`role`) & `NoCacheHeaders` (`no-cache`) middleware | Strict role enforcement and `ClientAccessService` query scoping |
| **File Storage** | Laravel `local` disk (`storage/app/private`) | Authenticated `StreamedResponse` downloads; never publicly exposed |
| **Database** | MySQL (`.env.example` default: `cavault`) or SQLite | Fully compatible migrations & standard Eloquent/Query Builder queries |
| **Queue, Cache & Session** | `database` drivers (default in `.env.example`) | Database notifications table (`notifications`), `jobs`, and `cache` |
| **Dev & QA Tooling** | PHPUnit `^12.5.12`, Mockery `^1.6`, Faker `^1.23`, Laravel Pint `^1.27`, Pail `^1.2.5`, Tinker `^3.0` | Automated feature test suites verifying workflows, RBAC, and portal isolation |

> **Architecture Note:** `package.json` also lists `@tailwindcss/vite` `^4.0.0` and `tailwindcss` `^4.0.0` in `devDependencies`, while all application views and `resources/scss/app.scss` are built on **Bootstrap 5.3** + **Bootstrap Icons**.

---

## 3. User Roles & Access Control

Access control is enforced at three layers:
1. **Route Middleware (`EnsureRole` — alias `role`):** Verifies authenticated user is `is_active === true` and holds one of the allowed roles. Client users attempting to access staff routes are redirected to `portal.dashboard`; unauthorized staff receive `403`.
2. **Cache Protection (`NoCacheHeaders` — alias `no-cache`):** Appends `Cache-Control: no-store, no-cache, must-revalidate, max-age=0`, `Pragma: no-cache`, and `Expires` headers on all authenticated, login, and portal responses (excluding file streams) to prevent browser back-button leakage after logout.
3. **Record-Level Isolation (`ClientAccessService`):** Scopes queries for clients, tasks, audits, filings, documents, and invoices based on role and assignment.

### Role Matrix

| Role Key | Display Label | Workspace | Visibility & Capabilities |
| --- | --- | --- | --- |
| `super_admin` | **Super Admin** | Staff Workspace (`/dashboard`) | Full access to all clients, compliance modules, audits, tasks, billing & revenue analytics, staff CRUD, 10 reports, Firm Settings, and System Audit Trail (`ActivityLog`). |
| `partner` | **CA / Partner** | Staff Workspace (`/dashboard`) | Same executive & financial visibility as Super Admin: all clients, billing/invoices/payments, revenue & growth charts, audit approvals, staff management, reports, and Firm Settings. |
| `manager` | **Manager** | Staff Workspace (`/dashboard`) | Full access to clients, compliance, audits, tasks, task review queue, billing list/create/payments, staff CRUD & client assignments, communications, and reports. **Excluded from:** executive revenue/outstanding KPIs & charts on dashboard, and Firm Settings/System Audit Logs (`isAdminOrPartner()`). |
| `employee` | **Accountant / Employee** | Staff Workspace (`/dashboard`) | **Scoped visibility:** sees only clients where they are `assigned_ca_id` or linked via `client_staff`; tasks where `assigned_to` or `created_by` matches their ID; audits where they are `lead_auditor_id` or in `audit_team_members`; GST/ITR/TDS records assigned to them or unassigned within visible clients. **Excluded from:** Billing & Invoices, Staff & Workload, Reports & Exports, and Settings/Audit Logs (hidden in sidebar; settings returns `403`). |
| `client` | **Client** | Isolated Client Portal (`/portal/*`) | Cannot access any staff route. Sees only `Client` records linked via `clients.user_id` (supports multi-company access for Profile & Documents), shared documents (`is_shared_with_client = true`), own filings, own invoices/PDFs, and own firm messages. |

---

## 4. Detailed Module-by-Module Feature Breakdown

### 4.1 Authentication & Security
- **Files:** `AuthController.php`, `EnsureRole.php`, `NoCacheHeaders.php`, `resources/views/auth/login.blade.php`
- **Features:**
  - Email + password login (`Auth::attempt`) with optional "Keep me signed in" (`remember`) and session regeneration (`$request->session()->regenerate()`).
  - Active-account gate: deactivated users (`is_active = false`) are immediately logged out with an administrator contact error message.
  - Role-aware post-login redirect (`client` → `/portal/dashboard`; staff → `/dashboard`).
  - Demo quick-fill buttons on the login screen for all 5 roles (`admin@thrumble.audit`, `partner@thrumble.audit`, `manager@thrumble.audit`, `employee@thrumble.audit`, `client@apexprecision.in`, password `password`).
  - Audit logging on sign-in and sign-out (`auth.login`, `auth.logout`).

### 4.2 Role-Tailored Practice Dashboard & Global Search
- **Files:** `DashboardController.php`, `DashboardService.php`, `resources/views/dashboard/index.blade.php`, `resources/views/dashboard/search.blade.php`
- **Role-Specific Headers & KPIs:**
  - **Executive (`super_admin`, `partner`):** Sees firm-wide active clients, GST/ITR client breakdown, pending GST/ITR/TDS returns, upcoming deadlines, overdue tasks, awaiting documents, **Outstanding Fees (`₹`)**, **Monthly Revenue (`₹`)**, and task completion rate.
  - **Manager (`manager`):** Replaces financial KPIs with **Tasks Under Review** and **Active Staff** (with open team tasks count).
  - **Employee (`employee`):** Scoped to personal counts (`My Assigned Clients`, `My Pending GST/ITR/TDS`, `My Overdue Tasks`, `My Open Tasks`, `Under Review`, `My Completion Rate`).
- **Operational Widgets:**
  - *My Active Task Queue* (for employees)
  - *Tasks Awaiting Review* with one-click **Approve** (`PATCH /tasks/{task}/status` → `completed`) for managers/partners/admins
  - *Audits in Progress & Sign-Off* (for executives)
  - *Upcoming Compliance Deadlines* & *Recent Practice Activity* feed
- **Global Search (`GET /search?q=...`):** Searches visible clients (by name, `client_code`, `pan`, `gstin`), visible tasks (by title), and (for `manager` and above) invoices (by `invoice_number`), capped at 15 results per entity.
- **In-App Notifications:** Bell dropdown in topbar showing up to 6 unread database notifications (`PracticeAlertNotification`), with click-to-read + redirect to `action_url` and **Mark All Read**.

### 4.3 Client Management CRM
- **Files:** `ClientController.php`, `Client.php`, `resources/views/clients/*`
- **Features:**
  - **Auto-Generated Client Code:** Sequential `CA-CL-0001` format (including soft-deleted records via `withTrashed()`), editable on creation.
  - **Categories & Statuses:** `individual` or `business`; statuses `active`, `onboarding`, `inactive`.
  - **Indian Statutory & Business Profile:** `pan`, `gstin`, `tan`, `cin`, `business_type`, `industry`, `registration_date`, address (`address`, `city`, `state`, `pincode`), `email`, `mobile`, and compliance applicability flags (`is_gst_registered`, `is_itr_applicable`, `is_tds_applicable`).
  - **Team Assignment:** Primary `assigned_ca_id` (Relationship Manager) + many-to-many secondary staff (`client_staff` pivot with `role_label`).
  - **Automated Client Portal Provisioning:** Optional checkbox (`create_portal_login`) creates a `User` (`role = client`) using the client's email and configurable password (defaults to `Client@123`) during client creation or update.
  - **Search & Filtering:** Filter client list by search text (`name`, `client_code`, `email`, `mobile`, `pan`, `gstin`), `category`, `status`, and `assigned_ca_id` with 15-per-page pagination.
  - **6-Tab Unified Client Profile (`clients.show`):**
    1. **Overview:** Statutory details, portal login status, team staff, and internal notes.
    2. **Compliance:** Aggregated tables for GST Returns, ITR Filings, TDS Returns, and Audits.
    3. **Documents:** All client documents with version number, status badge, and direct secure download.
    4. **Tasks:** Client-linked tasks with priority, assignee, due date, and status.
    5. **Invoices:** Client invoices showing total, paid, balance due (`outstandingBalance()`), status, and direct PDF download.
    6. **Communication:** Embedded send/log form (all 5 channels) and chronological communication history.
  - **Soft Delete / Archiving:** Restricted to `manager` and above (`isManagerOrAbove()`).

### 4.4 GST Compliance Management
- **Files:** `GstReturnController.php`, `GstReturn.php`, `GstReturnType.php`, `resources/views/gst/index.blade.php`
- **Features:**
  - **Configurable GST Return Types (`gst_return_types`):** Pre-seeded with `GSTR-1` (monthly, day 11, +1 mo), `GSTR-3B` (monthly, day 20, +1 mo), `GSTR-9` (annual, day 31, +9 mo), and `CMP-08` (quarterly, day 18, +1 mo). Staff can add custom return types (`code`, `name`, `frequency`, `default_due_day`, `default_due_month_offset`, `description`) via modal.
  - **Return Tracking & Lifecycle:** Statuses `not_started`, `documents_pending`, `in_progress`, `filed`, `overdue`. Records `financial_year`, `tax_period`, `period_month`, `period_year`, `due_date`, manual `arn`, `filing_date`, `assigned_to`, and `internal_notes`.
  - **Interactive Document Checklist:** JSON-stored `document_checklist` (defaults to *Sales Register / B2B Invoices*, *Purchase Register & ITC Reconciliation (2B)*, *Credit/Debit Notes & E-Way Bills* if left blank on creation) with checkbox completion updates in edit modal.
  - **Dual View Modes:** Paginated **List View** and date-grouped **GST Calendar View** (`?view=calendar`).
  - **KPI Summary & Filtering:** 4 KPI cards (`Total`, `Filed`, `Pending / In Progress`, `Overdue`) and filters for client/GSTIN search, return type, month, year, and status.

### 4.5 Income Tax Return (ITR) Management
- **Files:** `ItrFilingController.php`, `ItrFiling.php`, `resources/views/itr/index.blade.php`
- **Features:**
  - **Form & Category Coverage:** Supports `ITR-1` through `ITR-7` across categories: `Individual`, `HUF`, `Partnership Firm`, `LLP`, `Private Limited Company`, and `Trust / AOP`.
  - **Multi-Stage Status Lifecycle:**
    - *Document Status:* `pending`, `partial`, `complete`
    - *Filing Status:* `not_started`, `documents_pending`, `computation_ready`, `in_progress`, `filed`, `verified` (E-Verified), `overdue`
    - *Refund Status:* `not_applicable`, `pending`, `processed`, `issued` (Refund Issued), `adjusted` (Adjusted Against Demand), plus numeric `refund_amount` (INR)
  - **Filing Records:** Tracks `assessment_year`, `financial_year`, `due_date`, `filing_date`, `acknowledgement_number`, `assigned_to`, and `notes`.
  - **Pending Document Checklist:** Customizable JSON checklist (defaults to *Form 16 / 16A*, *AIS & TIS Statement*, *Form 26AS*, *Bank Statements & Interest Certificates*, *Capital Gains / Investment Proofs*).
  - **KPI Summary & Filtering:** Summary cards (`Total ITRs`, `Filed / E-Verified`, `Pending`, `Refunds Pending`) and filters for client/PAN search, Assessment Year, Return Form, and Filing Status.

### 4.6 TDS Deduction & Return Management
- **Files:** `TdsReturnController.php`, `TdsReturn.php`, `resources/views/tds/index.blade.php`
- **Features:**
  - **Quarterly Return Support:** Covers `Q1`, `Q2`, `Q3`, `Q4` across Indian TDS/TCS forms `24Q`, `26Q`, `27Q`, and `27EQ`.
  - **Challan & Financial Tracking:** Records `deduction_amount`, `tax_deposited`, `challan_number`, `bsr_code`, `challan_date`, `due_date`, `filing_date`, `acknowledgement_number` (PRN/Token No.), `assigned_to`, and `notes`.
  - **Status Lifecycle:** `pending`, `challan_paid`, `in_progress`, `filed`, `overdue`.
  - **KPI Summary & Filtering:** Displays `Total TDS Deducted (₹)`, `Tax Deposited (₹)`, `Returns Filed`, and `Pending Returns`, with filters by client, quarter, form type, and status.

### 4.7 Deadline & Compliance Calendar
- **Files:** `ComplianceDeadlineController.php`, `ComplianceCalendarService.php`, `ComplianceDeadline.php`, `ComplianceRule.php`, `resources/views/calendar/index.blade.php`
- **Features:**
  - **Compliance Types:** `gst`, `itr`, `tds`, `advance_tax`, `roc`, `audit`, `custom`.
  - **Visual Monthly Calendar Grid:** Interactive 7-column Sunday–Saturday grid with month navigation (`prev`/`next`), color-coded event pills (green completed, red overdue, blue upcoming), and a **Day Review Modal** showing all deadlines on a clicked day with quick links to edit or add a deadline pre-filled with that date.
  - **Overdue Detection & Quick Filter:** Tracks overdue count (`status != completed` and `due_date < today`) with a dedicated `Overdue (N)` filter button.
  - **Configurable Compliance Rules Engine (`compliance_rules`):** Pre-seeded with 5 rules (GSTR-1, GSTR-3B, Monthly TDS Challan 281, Quarterly Advance Tax, ROC Annual Filing AOC-4/MGT-7). Users can create new rules (`frequency`: monthly/quarterly/annual/one_time, `due_day`, optional `due_month`, `month_offset`, `reminder_days_before`) and generate `ComplianceDeadline` records on demand for any target month/year/client/assignee via `ComplianceCalendarService::generateFromRule()` (automatically clamping `due_day` to month length and computing `reminder_date`).
  - **Automatic Completion Timestamp:** Setting status to `completed` automatically sets `completed_at`.

### 4.8 Client Document Collection & Vault
- **Files:** `DocumentController.php`, `DocumentStorageService.php`, `Document.php`, `DocumentVersion.php`, `resources/views/documents/index.blade.php`, `resources/js/app.js`
- **Features:**
  - **Document Categories:** `pan`, `aadhaar`, `bank_statements`, `invoices`, `gst_documents`, `tds_certificates`, `audit_documents`, `other`.
  - **Two-Way Request & Upload Workflow:**
    - Staff can create a **Document Request** (without attaching a file, optionally specifying `due_date`, `request_notes`, and `is_shared_with_client`), which automatically sends a `PracticeAlertNotification` to the client's portal user.
    - Or staff can upload an initial file directly (`max:20480` KB / 20 MB).
  - **Automatic Versioning (`document_versions`):** Every upload increments `current_version` (`v1`, `v2`, ...) inside a database transaction, preserves all historical versions in `document_versions` with uploader & notes, and resets `rejection_reason`.
  - **Review Workflow (`requested` → `uploaded` → `approved` / `rejected`):**
    - **Approve:** Supports both standard form POST and AJAX JSON (`js-approve-doc-form` in `app.js`) that updates the status badge and KPI counters in-place without reloading.
    - **Reject:** Requires `rejection_reason`; logs `reviewed_by` + `reviewed_at` and dispatches a `PracticeAlertNotification` to the client portal user.
  - **Secure Private Downloads:** Files stored in `storage/app/private/documents/client_{id}/` (`local` disk) and served via authenticated `StreamedResponse` after `ClientAccessService::canAccessClient()` verification. Historical versions can be downloaded individually.

### 4.9 Audit & Assurance Management
- **Files:** `AuditController.php`, `Audit.php`, `AuditWorkingPaper.php`, `resources/views/audits/index.blade.php`, `resources/views/audits/show.blade.php`
- **Features:**
  - **Audit Types:** `statutory` (Statutory Audit), `tax_audit` (Tax Audit Sec 44AB), `gst_audit` (GST Audit / Reconciliation), `internal_audit` (Internal Audit), `stock_audit` (Stock & Inventory Audit), `concurrent_audit` (Concurrent Audit).
  - **Status Lifecycle:** `planned`, `in_progress`, `under_review`, `approved`, `completed`.
  - **Team Structure:** Assigns a `lead_auditor_id` plus multiple `teamMembers` via `audit_team_members` pivot (`role_in_audit`).
  - **Interactive Audit Program Checklist & Auto-Progress:** Initializes with 6 standard audit steps (or custom newline-delimited items). Updating checked items and line-level remarks automatically recalculates `progress_percent = round((done / total) * 100)`.
  - **Partner Sign-Off & Completion:** Transitioning to `approved` records `approved_by` and `approved_at`; transitioning to `completed` auto-populates `completion_date` if empty. Stores `observations` and `review_notes`.
  - **Working Papers Repository (`audit_working_papers`):** Upload/download audit working papers (`max:20480` KB) stored privately under `storage/app/private/audits/audit_{id}/` with access gated by `ClientAccessService::canAccessAudit()`.

### 4.10 Billing, GST Invoicing & Payment Management
- **Files:** `BillingController.php`, `BillingService.php`, `Invoice.php`, `InvoiceItem.php`, `Payment.php`, `resources/views/billing/*`
- **Features:**
  - **Sequential Invoice Numbering:** Auto-generates `{invoice_prefix}-{YYYY}-{0001}` (e.g., `CA-INV-2026-0001`) using `FirmSetting` prefix.
  - **Multi-Line Service Builder with SAC Codes:** Dynamic JS line-item builder (`billing/create.blade.php`) supporting `service_description`, `sac_code` (defaults to `998221`), `quantity`, `unit_price`, and live line totals.
  - **Indian GST Tax Modes & Calculations (`BillingService::calculateTotals`):**
    - `subtotal = sum(round(qty * unit_price, 2))`
    - `discount_amount = min(subtotal, max(0, discount))`
    - `taxable_amount = round(subtotal - discount, 2)`
    - **Intra-State (`cgst_sgst`):** Computes `CGST` (default 9%) + `SGST` (default 9%) on `taxable_amount`.
    - **Inter-State (`igst`):** Computes `IGST` (default 18%) on `taxable_amount`.
    - **Tax Exempt (`exempt`):** Zero tax rates and amounts.
    - `total_amount = round(taxable_amount + cgst + sgst + igst, 2)`
  - **Payment Recording & Auto-Status Sync (`Invoice::syncPaymentTotals`):**
    - Records partial or full payments capped at `balance_amount`, supporting `bank_transfer` (NEFT/RTGS/IMPS), `upi`, `cheque`, `cash`, and `card`, with UTR/reference number and notes.
    - Automatically recalculates `paid_amount`, `balance_amount`, and transitions status among `unpaid`, `partially_paid`, `paid` (when `balance <= 0.01`), or `overdue` (when `due_date->isPast()` and unpaid/partial).
  - **A4 GST Tax Invoice PDF (`billing.pdf`):** Rendered via DomPDF using `billing/pdf.blade.php` featuring Firm Name, Address, PAN, GSTIN, Client Address/PAN/GSTIN, itemized SAC table, tax breakdown, paid/balance summary, and notes.
  - **Billing KPIs:** Total Billed, Total Collected, Outstanding Receivables, and Overdue Count.

### 4.11 Employee & Staff Management
- **Files:** `StaffController.php`, `User.php`, `resources/views/staff/index.blade.php`
- **Features:**
  - **Staff Directory & CRUD:** Managers and above can add staff (`super_admin`, `partner`, `manager`, `employee`), auto-generating `EMP-XXX` codes if omitted, setting `designation`, `department`, `phone`, `avatar_color`, active/inactive toggle (`is_active`), and optional password reset.
  - **Workload Metrics per Staff Member:** Displays assigned client count, open tasks, completed tasks, overdue tasks, and visual completion percentage progress bar.
  - **Secondary Client Allocations:** Modal to assign multiple clients to a staff member (`client_staff` pivot via `POST /staff/{staff}/assign-clients`).
  - **Task Review & Approval Queue:** Side panel listing all `under_review` tasks with one-click **Approve & Complete** or **Inspect**.

### 4.12 Task & Workflow Management (Kanban + Table)
- **Files:** `TaskController.php`, `Task.php`, `TaskComment.php`, `TaskAttachment.php`, `TaskActivity.php`, `resources/views/tasks/*`, `resources/js/app.js`
- **Features:**
  - **Categories & Priorities:** 8 categories (`gst`, `itr`, `tds`, `audit`, `roc`, `advisory`, `billing`, `general`) and 4 priorities (`low`, `medium`, `high`, `urgent`).
  - **Dual Views:**
    - **Kanban Board (`?view=kanban`):** 4 columns (`todo`, `in_progress`, `under_review`, `completed`) with HTML5 drag-and-drop (`PATCH /tasks/{task}/status`) AND a mobile-friendly stage dropdown (`js-task-status-select`) on every card.
    - **Table View (`?view=table`):** Paginated table (15/page) with overdue highlighting.
  - **Approval & Notification Automation:** Assigning a task to another user sends a `PracticeAlertNotification`; transitioning a task from `under_review` to `completed` records `approved_by` and `approved_at`.
  - **Task Collaboration (`tasks.show`):** Full details editor, internal comments (`TaskComment`), private file attachments (`max:20480` KB in `tasks/task_{id}/`), and automatic per-task activity timeline (`TaskActivity`: `created`, `updated`, `status_changed`, `commented`, `attachment_added`).

### 4.13 Client Communication & Notifications
- **Files:** `CommunicationController.php`, `CommunicationService.php`, `ClientReminderMail.php`, `MetaWhatsAppCloudService.php`, `resources/views/communications/index.blade.php`
- **5 Communication Channels:**
  1. `portal` — Client Portal Message (status `sent`, triggers in-app `PracticeAlertNotification` to client user)
  2. `email` — Dispatches `ClientReminderMail` via Laravel `Mail` (records `sent` or `failed` with error details in `meta`)
  3. `whatsapp` — Calls `MetaWhatsAppCloudService::sendTextMessage()` (never fakes delivery; records `not_configured` if credentials are missing, `sent` with `provider_message_id` on Meta Graph API success, or `failed` on API/phone error)
  4. `call` — Phone Call Log (status `logged`)
  5. `meeting` — Meeting Note (status `logged`)
- **Bi-Directional Alerts:** Client messages from `/portal/messages` notify the client's `assignedCa` via `PracticeAlertNotification`.

### 4.14 Isolated Client Portal (`/portal/*`)
- **Files:** `ClientPortalController.php`, `resources/views/layouts/portal.blade.php`, `resources/views/portal/*`
- **Features:**
  - **Portal Overview (`portal.dashboard`):** Displays KPIs (`My Companies`, `Pending Document Requests`, `Shared Documents`), linked companies list, and pending/rejected document requests.
  - **My Companies (`portal.profile`):** Displays all `Client` entities linked to the user's `user_id` (supporting multi-company clients) with PAN, GSTIN, TAN, CIN, address, and Assigned CA.
  - **My Documents (`portal.documents`):** Filterable by company (when user has >1 linked company); view shared documents and rejection reasons; upload PDF responses to requested documents or upload new standalone PDFs (`mimes:pdf`, max 20 MB); download shared files securely.
  - **Filings & Deadlines (`portal.filings`):** Read-only view of GST Returns, ITR Filings, and upcoming compliance deadlines for the client's primary company. *(Note: `tdsReturns` is queried in `ClientPortalController::filings()` and passed to the view, though `portal/filings.blade.php` renders cards for GST Returns, ITR Filings, and Upcoming Compliance Deadlines.)*
  - **Invoices & Payments (`portal.invoices`):** Lists client invoices, total/paid/balance amounts, outstanding balance badge, and **Download PDF** (`portal.invoices.pdf`) strictly verified against `$clientIds`.
  - **Messages (`portal.messages`):** Two-way portal messaging thread with the CA firm.
  - *(Implementation Note: Top navbar in `layouts/portal.blade.php` links directly to Overview, My Companies, and My Documents; `portal.filings`, `portal.invoices`, and `portal.messages` routes and views are implemented and tested, though not yet added as top-level links in `layouts/portal.blade.php`.)*

### 4.15 Reports & Exports
- **Files:** `ReportController.php`, `ReportService.php`, `resources/views/reports/index.blade.php`
- **Features:** Date-range filtered (`from_date`, `to_date`) HTML previews and one-click UTF-8 BOM CSV/Excel downloads across **10 report types** (detailed in Section 5).

### 4.16 Firm Settings & System Audit Trail
- **Files:** `SettingController.php`, `FirmSetting.php`, `ActivityLogger.php`, `ActivityLog.php`, `resources/views/settings/index.blade.php`
- **Features (Restricted to `super_admin` and `partner`):**
  - **CA Firm & Billing Profile (`firm_settings`):** Configure `firm_name`, `firm_tagline`, `firm_email`, `firm_phone`, `firm_address`, `firm_pan`, `firm_gstin`, `invoice_prefix`, and default `CGST %`, `SGST %`, `IGST %` rates.
  - **WhatsApp Integration Status Card:** Live check of `MetaWhatsAppCloudService::isConfigured()` showing whether Meta Cloud API credentials are active or in safe logging mode.
  - **System Audit Trail (`activity_logs`):** Paginated (20/page) immutable event log recording user, module, action, polymorphic subject (`subject_type`, `subject_id`), description, JSON properties, IP address, and timestamp, filterable by `module` and search text.

---

## 5. Dashboards, Analytics, Reports & Exports

### 5.1 Dashboard KPIs & Charts (`DashboardService` + Chart.js)
- **KPIs:** Active Clients (with GST/ITR counts), Pending GST, Pending ITR, Pending TDS, Upcoming Deadlines (30-day query window), Overdue Tasks, Awaiting Documents, Outstanding Fees (`₹`, exec only), Monthly Revenue (`₹`, exec only), Open Tasks / Tasks Under Review, Active Staff, and Task Completion Rate (%).
- **4 Interactive Chart.js Visualizations:**
  1. **Monthly Revenue (6 Months)** — Bar chart of collected `Payment` amounts (`M Y`, exec only)
  2. **Compliance Completion Status** — Grouped bar chart comparing Completed vs Pending across GST Returns, ITR Filings, TDS Returns, and Audits
  3. **Client Growth Trend (6 Months)** — Area line chart of cumulative client count (`M Y`, exec only)
  4. **Team Open Workload** — Horizontal bar chart of Active vs Completed tasks across top 7 active staff members (hidden for `employee` role)

### 5.2 Practice Reports & CSV/Excel Exports (`ReportService`)
All 10 reports support `from_date` / `to_date` filtering and stream UTF-8 BOM (`.csv`) files formatted for Microsoft Excel:
1. `client_compliance` — **Client-wise Compliance Summary** (Client Code, Name, Category, Assigned CA, Pending GST/ITR/TDS, Open Tasks, Outstanding Fees)
2. `gst_status` — **GST Filing Status Report** (Client, GSTIN, Return Type, Tax Period, FY, Due Date, Status, ARN, Filing Date, Assigned To)
3. `itr_status` — **ITR Filing Status Report** (Client, PAN, AY, Return Type, Category, Docs Status, Filing Status, Due Date, Ack No, Refund Status, Assigned To)
4. `tds_status` — **TDS Return Status Report** (Client, TAN, FY, Quarter, Form, Deduction INR, Tax Deposited INR, Challan No, Due Date, Status, Assigned To)
5. `overdue_compliance` — **Overdue Compliance Report** (Deadline Title, Type, Client, Due Date, Days Overdue, Priority, Assigned To)
6. `employee_productivity` — **Employee Productivity Report** (Employee Code, Name, Role, Designation, Total Tasks, Completed Tasks, Completion %, Overdue Tasks, GST Filed, ITR Filed)
7. `pending_tasks` — **Pending Tasks Report** (Task Title, Client, Category, Priority, Status, Due Date, Assigned To)
8. `outstanding_invoices` — **Outstanding Invoices Report** (Invoice #, Client, Invoice Date, Due Date, Total, Paid, Balance Due, Status)
9. `monthly_revenue` — **Monthly Revenue Report** (Payment Date, Invoice #, Client, Mode, Reference, Amount INR)
10. `document_collection` — **Document Collection Status Report** (Document Title, Client, Category, Status, Version, Due Date, Requested By, Uploaded By)

### 5.3 Downloadable PDFs
- **GST Tax Invoice PDF** (`GET /billing/{invoice}/pdf` and `GET /portal/invoices/{invoice}/pdf`): Generated on A4 paper via DomPDF (`billing/pdf.blade.php`) displaying firm & client GSTIN/PAN, SAC codes, CGST/SGST or IGST breakdown, paid amount, and balance due.

---

## 6. Indian Business & Compliance Features

Verified directly in models, migrations, services, seeders, and Blade templates:

- **INR (`₹` / `INR`) Currency Formatting:** Used across dashboard KPIs (`₹`), billing creation (`en-IN` locale formatting), invoice views, PDF invoices (`INR`), TDS deduction/deposit summaries, and CSV report headers.
- **Indian Tax & Corporate Identifiers:**
  - **Firm Level:** `firm_pan` and `firm_gstin` stored in `firm_settings` and printed on Tax Invoice PDFs.
  - **Client Level:** `pan`, `gstin`, `tan`, and `cin` fields indexed on `clients` and searchable via Global Search & CRM filters.
  - **Document Categories:** Includes `pan` (PAN) and `aadhaar` (Aadhaar) alongside GST, TDS, and Bank Statements.
- **GST Billing & SAC Codes:**
  - Supports **Intra-State (`CGST + SGST`)**, **Inter-State (`IGST`)**, and **Tax Exempt** invoice modes with configurable firm default rates (`9% / 9% / 18%`).
  - Line-item **SAC Code** support (pre-filled with `998221` for accounting/auditing services; `998222` in seeded advisory sample).
- **Indian Statutory Compliance Modules:**
  - **GST Returns:** `GSTR-1`, `GSTR-3B`, `GSTR-9`, `CMP-08` (plus custom return types) with ARN tracking.
  - **Income Tax Returns:** `ITR-1` to `ITR-7`, Assessment Year / Financial Year (`AY`/`FY`), Acknowledgement Number, Refund tracking, and default checklists referencing `Form 16 / 16A`, `AIS & TIS`, and `Form 26AS`.
  - **TDS Returns:** Quarterly `24Q`, `26Q`, `27Q`, `27EQ` with `Challan Number`, `BSR Code`, and `Challan Date` (plus Challan 281 compliance rule).
  - **Indian Audit Types:** Statutory Audit, **Tax Audit (Sec 44AB)**, GST Audit / Reconciliation, Internal Audit, Stock Audit, Concurrent Audit.
  - **ROC & Advance Tax:** Seeded compliance rules for Quarterly Advance Tax installments and ROC Annual Filing (`AOC-4 / MGT-7`).
- **Indian Payment Modes:** `Bank Transfer (NEFT/RTGS/IMPS)`, `UPI`, `Cheque`, `Cash`, `Card` with UTR/reference number recording.
- **Multi-Channel Client Outreach:** Email reminders (`ClientReminderMail`), Client Portal messaging, Call/Meeting logs, and Meta WhatsApp Business Cloud API (`v20.0`) integration service (`MetaWhatsAppCloudService`).

---

## 7. Data Model & Core Entities

22 Eloquent models mapped across 15 migrations:

| Domain | Models & Tables | Key Relationships |
| --- | --- | --- |
| **Identity & Access** | `User` (`users`), `FirmSetting` (`firm_settings`), `ActivityLog` (`activity_logs`) | `User` has one `Client` (`clientProfile`), many assigned `Client`s (`assigned_ca_id`), many `secondaryClients` (`client_staff`), and many tasks/filings/logs. `ActivityLog` morphs to `subject`. |
| **Client CRM** | `Client` (`clients`, soft-deletes) + `client_staff` pivot | `Client` belongs to portal `User` and `assignedCa`; has many `gstReturns`, `itrFilings`, `tdsReturns`, `deadlines`, `documents`, `audits`, `tasks`, `invoices`, `payments`, `communications`. |
| **Tax Compliance** | `GstReturnType` (`gst_return_types`), `GstReturn` (`gst_returns`), `ItrFiling` (`itr_filings`), `TdsReturn` (`tds_returns`) | `GstReturn` belongs to `Client`, `GstReturnType`, and `User` (`assignee`). `ItrFiling` and `TdsReturn` belong to `Client` and `User` (`assignee`). |
| **Calendar** | `ComplianceRule` (`compliance_rules`), `ComplianceDeadline` (`compliance_deadlines`) | `ComplianceDeadline` optionally belongs to `Client`, `User` (`assignee`), and `ComplianceRule`. |
| **Document Vault** | `Document` (`documents`), `DocumentVersion` (`document_versions`) | `Document` belongs to `Client`, `requester`, `uploader`, `reviewer`; has many `DocumentVersion` records ordered by `version_number`. |
| **Audit & Assurance** | `Audit` (`audits`), `AuditWorkingPaper` (`audit_working_papers`) + `audit_team_members` pivot | `Audit` belongs to `Client`, `leadAuditor`, and `approver`; belongs to many `User` (`teamMembers`); has many `AuditWorkingPaper` records. |
| **Tasks & Workflow** | `Task` (`tasks`), `TaskComment` (`task_comments`), `TaskAttachment` (`task_attachments`), `TaskActivity` (`task_activities`) | `Task` belongs to `Client`, `assignee`, `creator`, `approver`; has many comments, attachments, and activity logs. |
| **Billing** | `Invoice` (`invoices`), `InvoiceItem` (`invoice_items`), `Payment` (`payments`) | `Invoice` belongs to `Client` and `creator`; has many `InvoiceItem` and `Payment` records. |
| **Communication** | `Communication` (`communications`) + Laravel `notifications` table | `Communication` belongs to `Client` and `User`; database notifications handled via `User` (`Notifiable`). |

---

## 8. APIs, Automation & Integrations

- **REST API:** No external REST API (`routes/api.php`) is exposed. All user interactions run over authenticated web session routes (`routes/web.php`), with JSON responses supported for interactive UI actions (`PATCH /tasks/{task}/status` and `POST /documents/{document}/approve`) and API-style exception rendering configured in `bootstrap/app.php`.
- **Meta WhatsApp Business Cloud API Integration (`MetaWhatsAppCloudService`):**
  - Bound to `WhatsAppProviderInterface` in `AppServiceProvider`.
  - Posts text messages to `https://graph.facebook.com/{WHATSAPP_API_VERSION}/{WHATSAPP_PHONE_NUMBER_ID}/messages` using Bearer token authentication (`Http::withToken(...)`, 10s timeout) when `WHATSAPP_ENABLED=true`.
  - Safely logs as `not_configured` when credentials are absent, preventing false delivery claims.
- **Email & In-App Notifications:**
  - `ClientReminderMail` renders branded HTML reminder emails (`emails/client_reminder.blade.php`).
  - `PracticeAlertNotification` writes database notifications for document requests, document rejections, task assignments, and portal/staff messages.
- **Console / Scheduled Automation:** `routes/console.php` currently contains only Laravel's default `inspire` command; there are no scheduled cron jobs or Artisan compliance commands (deadline generation is triggered interactively via the Compliance Calendar UI).
- **Multi-Branch / Multi-Tenant:** Not multi-branch or multi-tenant at the firm level (single firm configured via `FirmSetting`). However, a single `client` portal user can be linked to multiple `Client` companies (`clients.user_id`) and switch/filter between them on the portal overview, profile, and documents pages.

---

## 9. Deployment & Hosting Readiness

### Compatibility & Setup
- **Thrumble Managed Hosting Compatibility:** Built on standard Laravel 13 (`PHP ^8.3`) with `MySQL` and `SQLite` compatibility, database-backed sessions/cache/queues, and private local disk storage (`storage/app/private`). Works cleanly in standard single-app PHP/Nginx/Apache hosting without requiring Redis, external microservices, or Node runtime in production once `npm run build` assets are compiled.
- **Composer Scripts (`composer.json`):** Includes a `setup` script (`composer install`, `.env` copy, `key:generate`, `migrate --force`, `npm install`, `npm run build`) and `test` script (`php artisan test`).
- **Demo Seeder (`DatabaseSeeder.php`):** Seeds firm settings, 5 staff + 2 client users, 4 GST return types, 5 compliance rules, 6 clients, sample GST/ITR/TDS returns, compliance deadlines, a real stored sample document, an audit engagement, 4 Kanban tasks, 4 GST invoices with payments, communications, and activity logs.
- **Verification Coverage:** Automated PHPUnit feature tests exist in `tests/Feature/` (`CaPracticeWorkflowTest`, `ClientPortalIsolationTest`, `QaAuditFixesTest`). *(Note: `vendor/` is not bundled in this repository checkout, so tests were inspected in source rather than executed in this scan.)*

### Honest Implementation Notes & Observed Gaps
1. **Dashboard View Attribute Mismatches (`resources/views/dashboard/index.blade.php`):**
   - Lines 350, 354, 356 reference `$audit->leadUser?->name` and `$audit->completion_percentage`, whereas the `Audit` model defines `leadAuditor()` and `progress_percent` (the `audits/index` and `audits/show` views use the correct names).
   - Line 397 references `$deadline->category`, whereas `ComplianceDeadline` uses `compliance_type`.
   - Line 72 labels Upcoming Deadlines as "Next 14 days" while `DashboardService` queries a 30-day window (`addDays(30)`).
2. **Client Portal Navigation & Multi-Company Scope:**
   - `layouts/portal.blade.php` includes navbar links only for `Overview`, `My Companies`, and `My Documents`. Routes and views for `portal.filings`, `portal.invoices`, and `portal.messages` are fully implemented and tested, but users must navigate to them directly unless links are added to the portal navbar.
   - `ClientPortalController::filings()`, `invoices()`, `messages()`, and `sendMessage()` resolve only the user's *first* linked client (`resolveClientForPortalUser`), whereas `dashboard`, `profile`, `documents`, `uploadDocument`, `downloadDocument`, and `downloadInvoicePdf` support multiple linked companies (`$companies`).
3. **Billing Settings Defaults vs Form:** `FirmSetting` stores `default_cgst_rate`, `default_sgst_rate`, and `default_igst_rate`, though `billing/create.blade.php` hardcodes `9`, `9`, and `18` as default HTML input values rather than reading `FirmSetting`.
4. **No Automated Cron Reminders / Overdue Roll-Over:** Overdue status on deadlines/filings is evaluated on creation or queried dynamically (`due_date < today`), without a scheduled background command to auto-send email/WhatsApp reminders or flip `status` to `overdue` nightly.
5. **No Dedicated Invoice Edit UI:** `BillingService::updateInvoice()` is implemented in the service layer, though `BillingController` exposes create, show, payment recording, PDF download, and destroy routes (no edit route/view).
