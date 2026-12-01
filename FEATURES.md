# thrumble.security-agency — Complete Feature Guide

> **Brand:** Thrumble (`thrumble.security-agency`)  
> **Developed by:** Attrix Technologies • **Marketed by:** Infusionn Pvt. Ltd.  
> **Domain:** Private Security Agency Operations, Guard Deployment, Attendance, Payroll & GST Billing Software (India)

---

## 1. Executive Overview

**thrumble.security-agency** is a compact, full-stack Security Agency Management web application built on **Laravel 13**, **Livewire 4**, and **Tailwind CSS 4**, tailored specifically for Indian private security agencies (PSARA-aligned guard onboarding, Aadhaar/PAN tracking, police verification, shift-based site manning, attendance-linked payroll, and GST-compliant client invoicing in INR `₹`).

### Ideal Target Business in India
- Private security & manned guarding agencies managing guards across residential societies (RWAs), corporate offices, IT parks, warehouses, factories, malls, hospitals, schools, and construction sites.
- Facility management and housekeeping/security contractors requiring centralized guard records, non-overlapping site deployments, daily attendance rolls with audit trails, salary advance recovery, and monthly GST client billing.

### Core Value Proposition
- **End-to-End Guard Lifecycle:** Registration (`SEC-G-XXX`), police/background verification status tracking, document records, equipment/uniform issuance, non-overlapping site deployment, daily attendance, leave approvals, and monthly payroll with salary slips.
- **Client & Site Manning Visibility:** Tracks required vs. actively deployed guard counts per site with shortage alerts, duty instructions, and 45-day contract expiry warnings.
- **Financial & Compliance Control:** Attendance-linked monthly payroll with automatic salary advance recovery, 18% GST (`CGST 9% + SGST 9%`) client tax invoices with SAC `998529`, partial/full receipt tracking, and agency operating expense vouchers.

### Quick Codebase Metrics

| Metric | Count / Value | Verified Details |
| :--- | :--- | :--- |
| **Modules** | **16** | 16 Livewire single-page modules mapped in sidebar navigation (`Dashboard` through `Settings`) |
| **Eloquent Models** | **21** | `User`, `Guard`, `GuardDocument`, `Client`, `Site`, `Shift`, `Deployment`, `DutyRoster`, `Attendance`, `AttendanceAudit`, `Leave`, `SalaryAdvance`, `Payroll`, `Invoice`, `InvoicePayment`, `EquipmentItem`, `EquipmentAssignment`, `Incident`, `Expense`, `Setting`, `AuditLog` |
| **Routes** | **20** | 16 authenticated Livewire module routes + 4 root/authentication routes (`GET /`, `GET /login`, `POST /login`, `POST /logout`), plus `/up` health check |
| **User Roles** | **5** | `admin`, `hr_manager`, `operations_manager`, `accountant`, `site_supervisor` |
| **Primary Stack** | **Laravel 13 + Livewire 4** | PHP `^8.3`, Laravel Framework `^13.17`, Livewire `^4.4`, Tailwind CSS `^4.0`, Vite `^8.0`, SQLite/MySQL |

---

## 2. Technology Stack & Architecture

Verified directly from `composer.json`, `package.json`, `bootstrap/app.php`, `config/auth.php`, `.env.example`, and `resources/css/app.css`:

| Layer | Technology / Package | Version / Configuration |
| :--- | :--- | :--- |
| **Runtime & Framework** | PHP & Laravel Framework | `php: ^8.3`, `laravel/framework: ^13.17` |
| **UI & Reactive Layer** | Livewire & Tailwind CSS | `livewire/livewire: ^4.4`, `tailwindcss: ^4.0.0`, `@tailwindcss/vite: ^4.0.0` (Alpine.js bundled with Livewire 4 used for mobile sidebar toggle) |
| **Asset Bundler** | Vite & Laravel Vite Plugin | `vite: ^8.0.0`, `laravel-vite-plugin: ^3.1`, `concurrently: ^10.0.3` |
| **Authentication** | Laravel Session Auth (`web` guard) | Eloquent `User` provider (`config/auth.php`), `SESSION_DRIVER=database`, Bcrypt (`BCRYPT_ROUNDS=12`) |
| **RBAC Mechanism** | Custom Role Matrix (`User` model) | `User::canAccessModule(string $module)` + custom `permissions` JSON array on `users` table (no Spatie or Laravel Policy classes) |
| **PDF / Print Generation** | Browser Native Print + CSS `@media print` | No server-side PDF package (no DomPDF/Snappy); uses `.no-print` / `.print-break-inside-avoid` CSS utilities in `resources/css/app.css` and `window.print()` on Rosters, Salary Slips, Tax Invoices, and Reports |
| **Excel / CSV Exports** | Native PHP `fputcsv()` Stream | No Laravel Excel package; `ReportsManager::exportCsv()` streams UTF-8 CSV files directly via `response()->stream()` |
| **Barcode / QR / API** | None installed | No barcode/QR packages, no Sanctum/Passport, no `routes/api.php` |
| **Database & Queue** | SQLite (default `.env.example`) / MySQL 8.0 (`docker-compose.yml`) | `QUEUE_CONNECTION=database`, `CACHE_STORE=database`, `SESSION_DRIVER=database`, `FILESYSTEM_DISK=local` |
| **Dev & Testing Tooling** | Laravel Pail, Pint, Tinker, Collision, PHPUnit | `laravel/tinker ^3.0`, `laravel/pail ^1.2.5`, `laravel/pint ^1.27`, `phpunit/phpunit ^12.5.12`, `fakerphp/faker ^1.23` |

---

## 3. User Roles & Access Control

Authentication uses Laravel's session-based `web` guard (`AuthController`) with `auth` middleware protecting all 16 module routes. Every user record in `users` has a `role` string, an `is_active` boolean flag, and an optional `permissions` JSON column.

### 3.1 Defined Staff Roles (`DatabaseSeeder` & `UsersManager`)

| Role Key | Display Name | Seeded Demo Email (Password: `password`) |
| :--- | :--- | :--- |
| `admin` | Administrator | `admin@thrumble.com` |
| `hr_manager` | HR Manager | `hr@thrumble.com` |
| `site_supervisor` | Site Supervisor | `supervisor@thrumble.com` |
| `accountant` | Accountant | `accounts@thrumble.com` |
| `operations_manager` | Operations Manager | `operations@thrumble.com` |

### 3.2 Module Access Matrix (`User::canAccessModule()`)

Sidebar navigation visibility is controlled per user via `User::canAccessModule()` in `app/Models/User.php` (plus any custom modules added to `users.permissions`):

| Module | `admin` | `hr_manager` | `operations_manager` | `accountant` | `site_supervisor` |
| :--- | :---: | :---: | :---: | :---: | :---: |
| **Dashboard** (`dashboard`) | Yes | Yes | Yes | Yes | Yes |
| **Guards** (`guards`) | Yes | Yes | Yes | — | — |
| **Clients** (`clients`) | Yes | — | Yes | Yes | — |
| **Sites** (`sites`) | Yes | — | Yes | — | Yes |
| **Deployments** (`deployments`) | Yes | — | Yes | — | Yes |
| **Duty Roster** (`duty_roster`) | Yes | Yes | Yes | — | Yes |
| **Attendance** (`attendance`) | Yes | Yes | Yes | — | Yes |
| **Leave Management** (`leaves`) | Yes | Yes | — | — | — |
| **Payroll** (`payroll`) | Yes | Yes | — | Yes | — |
| **Client Billing** (`billing`) | Yes | — | — | Yes | — |
| **Equipment** (`equipment`) | Yes | — | Yes | — | — |
| **Incidents** (`incidents`) | Yes | — | Yes | — | Yes |
| **Expenses** (`expenses`) | Yes | — | — | Yes | — |
| **Reports** (`reports`) | Yes | Yes | Yes | Yes | — |
| **Users & Staff** (`settings` key) | Yes | — | — | — | — |
| **Settings** (`settings` key) | Yes | — | — | — | — |

### 3.3 Granular In-Module Access Controls
- **Guard Bank Details (`guards-manager.blade.php`):** In the Guard Detail Modal, Bank Name, Account Number, and IFSC Code are visible **only** when `auth()->user()->isAdmin() || auth()->user()->isAccountant()`. Other roles see `"Bank details restricted."`
- **Site Scoping (`SitesManager.php` & `sites-manager.blade.php`):** Users with `site_supervisor` role only see sites where `supervisor_id == auth()->id()`, and the **Add Deployment Site** and **Edit** buttons are hidden for supervisors.
- **Business Settings (`settings-manager.blade.php`):** The **Business Settings** tab is rendered only for `auth()->user()->isAdmin()`; all authenticated users can access **My Profile** and **Security & Password** tabs if they navigate to `/settings`.
- **Security Note:** Route definitions in `routes/web.php` apply only the `auth` middleware; there is no route-level role middleware or `is_active` login check in `AuthController::login()`. See Section 9 for details.

---

## 4. Detailed Module-by-Module Feature Breakdown

### 4.1 Authentication & Portal Shell (`AuthController`, `layouts/app.blade.php`)
- **Login & Logout:** Email/password login with optional **Remember on this device** (`remember` cookie), session regeneration on login, session invalidation + CSRF token regeneration on logout.
- **Audit Logging on Auth:** Both login and logout write records to `audit_logs` (`action`: `login`/`logout`, `module`: `auth`).
- **Quick Demo Login Helper:** `resources/views/auth/login.blade.php` provides 5 one-click role credential fill buttons (`Administrator`, `HR Manager`, `Site Supervisor`, `Accountant`, `Operations Manager`).
- **Responsive Shell:** Collapsible left sidebar (`240px` desktop, Alpine `sidebarOpen` drawer on mobile), top bar displaying page title/subtitle, current date (`D, d M Y`), and user role pill, plus flash success/error banners.

---

### 4.2 Operations Dashboard (`Dashboard`)
Provides a live operational and financial summary across the agency:
- **6 Top KPI Cards:**
  1. **Total Guards** vs. **Active Guards**.
  2. **Deployed Guards** (`Deployment::where('status', 'active')->distinct('guard_id')->count()`) vs. **Available Guards** (`max(0, activeGuards - deployedGuards)`).
  3. **Active Sites** vs. **Active Clients**.
  4. **Today's Attendance:** Present (`present` + `overtime`), Absent (`absent`), and On Leave (`leave`) counts for `Carbon::today()`.
  5. **Pending Salary:** Count of `pending` payroll rows and total pending `net_salary` in `₹`.
  6. **Client Dues:** Count of unpaid/partially paid/overdue invoices (`sent`, `partially_paid`, `overdue`) and total `balance_amount` in `₹`.
- **Site Deployments & Guard Manning Table:** Lists up to 5 active sites with `required_guards`, `activeDeployments` count, automated status pill (`Fully Manned` vs. `-N Shortage`), and direct link to `/deployments`.
- **Contract Renewal Alerts:** Lists active clients whose `contract_end_date` falls within the next **45 days** (`>= today` and `<= today + 45 days`), showing expiry date and remaining days badge.
- **Agency Quick Shortcuts:** Direct navigation tiles to Add Guard, Mark Attendance, Create Invoice, and Run Payroll.
- **Recent Security Incidents (Top 4):** Ordered by `incident_datetime` desc, showing category, `incident_code`, description snippet, site, timestamp, and resolution status badge.
- **Recent System Activity (Top 6):** Live `AuditLog` feed showing action details and `diffForHumans()` timestamps.

---

### 4.3 Security Guard Management (`GuardsManager`, `Guard`, `GuardDocument`)
- **Auto-Generated Guard Code:** Sequential ID in format `SEC-G-001`, `SEC-G-002`, etc. (read-only in form).
- **Search & Multi-Filter List:** Debounced search (300ms) across `full_name`, `guard_code`, `phone`, and `designation`; filters by `status` (`active`, `inactive`, `suspended`, `resigned`, `terminated`) and dynamic `designation` dropdown; paginated at 12 records/page.
- **Comprehensive Guard Profile (3-Section Form):**
  1. **Personal & Identity:** Full Name (`required`), Father's Name, DOB, Gender (`Male`, `Female`, `Other`), Blood Group, Mobile Phone (`required`), Alternate Mobile, Email, Current Address, Permanent Address, Emergency Contact Person & Phone.
  2. **Verification, Qualifications & Employment:** Aadhaar Card Reference (12-digit), PAN Number, Police Verification Status (`pending`, `verified`, `rejected`), Police Ref./Thana File No., Background Check Status (`pending`, `verified`, `rejected`), Joining Date, Designation (`Security Guard`, `Head Guard`, `Armed Gunman`, `Lady Guard`, `Site Supervisor`, `Field Officer`), Employment Type (`full_time`, `part_time`, `contract`), Guard Status (`active`, `inactive`, `suspended`, `resigned`, `terminated`), Qualification, Experience, Security Training Details.
  3. **Compensation & Bank Account:** Salary Type (`monthly`, `daily`), Basic Salary (`₹`, `required`, default `16500`), Allowances (`₹`, default `1500`), Overtime Rate (`₹/hr`, default `100`), Bank Name, Account Holder Name, Account Number, IFSC Code.
- **Aadhaar Masking:** `Guard::getMaskedAadhaarAttribute()` automatically masks Aadhaar references in the profile dossier as `XXXX-XXXX-1234` (last 4 digits visible).
- **Document Repository (`guard_documents`):** View attached documents and attach new document records (`aadhaar`, `pan`, `police_verification`, `training_certificate`, `appointment_letter`, `photograph`, `other`) with title, reference number, and optional expiry date.
- **Audit Trail:** Logs `created`, `updated`, and document attachment events to `audit_logs`.

---

### 4.4 Client Management (`ClientsManager`, `Client`)
- **Auto-Generated Client Code:** Sequential `CLI-001`, `CLI-002`, etc.
- **Search & Filtering:** Search across `client_name`, `company_name`, `client_code`, `contact_person`, and `phone`; filter by `status` (`active`, `inactive`); paginated at 10/page.
- **Client & Contract Fields:** Client Name (`required`), Company/Legal Entity Name, Contact Person (`required`), Contact Phone (`required`), Email, GSTIN Number, Billing Address, State (default `Assam`), PIN Code, Contract Start & End Dates (defaulting to 1-year term on creation), Annual Contract Value (`₹`), Payment Terms (`Due on Receipt`, `Net 15`, `Net 30`, `Net 45`), Status (`active`, `inactive`), Special Terms/Notes.
- **Automated Calculations & Alerts:**
  - **Outstanding Balance (`Client::getOutstandingBalanceAttribute()`):** Dynamically sums `balance_amount` across `sent`, `partially_paid`, and `overdue` invoices.
  - **Expiring Soon Flag (`Client::getIsContractExpiringSoonAttribute()`):** Flags contracts expiring within 30 days on the Clients table (`Expiring Soon` amber badge).
  - **Assigned Guard Rollup:** Displays total sites and sum of active deployed guards per client.
- **Client Dossier Modal:** Shows primary contact, GSTIN/State, total outstanding dues, associated deployment sites (with deployed vs. required guards and post instructions), and the 5 most recent invoices.

---

### 4.5 Deployment Site Management (`SitesManager`, `Site`)
- **Auto-Generated Site Code:** Sequential `STE-001`, `STE-002`, etc.
- **Site Categorization & Filtering:** Search by `site_name`, `site_code`, `contact_person`, `address`; filter by `client_id` and `site_type` (`Residential apartment`, `Office`, `Warehouse`, `Factory`, `Shopping mall`, `Hospital`, `School`, `Construction site`, `Other`).
- **Site Configuration:** Client (`required`), Site Name (`required`), Site Type (`required`), Physical Address (`required`), Site Contact Person & Phone, Required Guard Count (`integer|min:1`), Assigned Supervisor (selectable from `site_supervisor`, `operations_manager`, `admin` users), Duty Instructions, Shift Breakdown Requirements, Status (`active`, `inactive`).
- **Manning Status Calculation:** Computes `deployed = activeDeployments->count()` and `shortage = max(0, required_guards - deployed)`, rendering `Fully Manned` (green) or `-N Shortage` (red) badges.
- **Site Details Modal:** Displays client, required vs. active guard counts, assigned supervisor, duty instructions, and the list of currently deployed guards with their designation, shift, and start date.

---

### 4.6 Guard Deployment & Postings (`DeploymentsManager`, `Deployment`)
- **Manning Mini-Banner:** Top 4 active sites displayed as live manning cards (`Deployed / Required` with Ready/Shortage indicators).
- **Available Guard Pool Filtering:** Only lists `active` guards who do **not** currently have an `active` deployment (`whereNotIn('id', $activeDeployedGuardIds)`).
- **Non-Overlapping Deployment Rule:** `assignGuard()` strictly prevents double-booking by checking if a guard already has a `status = 'active'` deployment and returning a validation error naming the site where they are already deployed.
- **Atomic Site Transfer (`transferGuard()`):** Wrapped in `DB::transaction()` — marks the current deployment `status = 'transferred'` with `end_date` and an audit note, and immediately creates a new `active` deployment at the destination site (validating `different:selectedDeployment.site_id`) with optional new shift.
- **Relieve Workflow (`relieveGuard()`):** Calls `Deployment::relieve($date, $reason)` to set `status = 'relieved'`, populate `end_date`, append the relieving reason to `notes`, and return the guard to the available pool.
- **Status Lifecycle:** `active` → `transferred` | `relieved`. All three actions (`deployed`, `transferred`, `relieved`) write to `audit_logs`.

---

### 4.7 Duty Roster & Shift Management (`DutyRosterManager`, `Shift`, `DutyRoster`)
- **Pre-Configured & Custom Shifts (`shifts` table):**
  - Seeded with 4 shifts: **Morning (`MORN`, 06:00–14:00, 8h)**, **Evening (`EVEN`, 14:00–22:00, 8h)**, **Night (`NIGH`, 22:00–06:00, 8h)**, and **General Day (`GEN`, 09:00–18:00, 9h)**.
  - Supports creating additional shifts with unique uppercase `code`, `start_time`, `end_time`, and `duration_hours`.
- **Roster Scheduling (`duty_rosters` table):**
  - Enforces a composite unique constraint (`roster_unique_slot`) on `(site_id, guard_id, roster_date, shift_id)`.
  - Tracks slot `status` (`scheduled`, `completed`, `absent`, `replaced`), optional `replacement_guard_id`, and post `notes`.
  - Supports **Daily View** and **Weekly Grid** (`startOfWeek()` to `endOfWeek()`) filters by date and site, plus browser print button (`window.print()`).
  - *Note:* See Section 9 (Implementation Notes) regarding method/property name mismatches between `DutyRosterManager.php` and `duty-roster-manager.blade.php`.

---

### 4.8 Guard Attendance & Audit Trail (`AttendanceManager`, `Attendance`, `AttendanceAudit`)
- **Daily Roll Auto-Population (`populateDeployedGuards()`):** Generates daily attendance records for all `active` deployments (filtered by selected site or across all sites) for the chosen date, pre-filling `site_id`, `shift_id`, shift `check_in_time`/`check_out_time`, `verified_by_id`, and preventing duplicates via `(guard_id, attendance_date)` unique check.
- **7 Attendance Statuses:** `present`, `absent`, `half_day`, `weekly_off`, `leave`, `holiday`, `overtime`.
- **6-Card Live Summary Bar:** Displays real-time counts for Present, Absent, Half Day, On Leave, Overtime, and Weekly Off for the selected date/site.
- **1-Click Quick Status Switcher:** Inline `P` / `A` / `HD` / `WO` buttons per guard row update status immediately and record an `AttendanceAudit` entry.
- **Bulk Attendance Action (`bulkMarkAll()`):** Updates all filtered attendance records for the selected date to `present`, `absent`, `weekly_off`, or `holiday` and creates individual `AttendanceAudit` rows.
- **Detailed Correction Modal with Mandatory Audit Trail (`saveEdit()`):**
  - Allows editing `status`, `check_in_time`, `check_out_time`, `late_minutes`, `overtime_hours`, and `remarks`.
  - Requires `audit_reason` (`required|string|min:3`) and logs both an `AttendanceAudit` record (`old_status`, `new_status`, `changed_by_id`, `reason`) and an `AuditLog` entry. Displays `[N edits]` indicator on modified rows.
- **GPS Readiness:** `attendances` table includes `latitude` (`decimal(10,7)`) and `longitude` (`decimal(10,7)`) columns (populated in demo seed data; no live GPS capture UI yet).

---

### 4.9 Leave Management (`LeaveManager`, `Leave`)
- **Leave Types:** `casual`, `sick`, `earned`, `unpaid` (Loss of Pay).
- **Application Workflow (`applyLeave()`):** Selects active guard, leave type, `start_date`, `end_date` (`after_or_equal:start_date`), and `reason`; automatically calculates inclusive `days_count = start->diffInDays(end) + 1` and creates a `pending` request.
- **Approval & Rejection Workflow:**
  - **Approve (`approveLeave()`):** Marks `status = 'approved'` and records `approved_by_id`.
  - **Reject (`rejectLeave()`):** Requires `rejectionReason` (`min:4`), sets `status = 'rejected'`, stores `rejection_reason` and `approved_by_id`.
  - Both application, approval, and rejection write entries to `audit_logs`.
- **Filtering & Search:** Search by guard name/code; filter by `pending`, `approved`, `rejected`; paginated at 12/page.

---

### 4.10 Payroll & Salary Advances (`PayrollManager`, `Payroll`, `SalaryAdvance`)
- **Summary Cards:** Displays Gross Payroll (`₹`), Net Payable (`₹`), Paid Salaries count, and Pending Disbursal count for the selected month and year.
- **Attendance-Linked Payroll Generation (`generatePayroll()`):**
  - Iterates through all `active` guards for the selected `month`/`year`, skipping guards who already have a payroll record (enforced by unique `(guard_id, month, year)`).
  - **Attendance Day Calculation:**
    - `present` / `overtime`: `+1.0` day
    - `half_day`: `+0.5` day
    - `weekly_off` / `holiday`: `+1.0` day (paid off)
    - Sums `overtime_hours` from the month's attendance records.
    - Fallback if no attendance records exist for the month: `min($daysInMonth, 26)` days.
  - **Wage & Deduction Formulas:**
    - `earnedBasic = (basic_salary / daysInMonth) * presentDays`
    - `leave_deductions = max(0, basic_salary - earnedBasic)`
    - `overtime_amount = overtime_hours * overtime_rate`
    - `gross_salary = earnedBasic + allowances + overtime_amount`
    - **Auto Advance Recovery:** Queries the first `approved` `SalaryAdvance` where `recovered_amount < amount` and deducts `min(remaining, 2500.00)` per payroll cycle.
    - `net_salary = max(0, gross_salary - advance_deductions)`
  - Generates sequential `payroll_code` (`PAY-YYYYMM-GGG`).
- **Salary Disbursal & Advance Recovery Update (`disburseSalary()`):**
  - Marks payroll `status = 'paid'` with `payment_date`, `payment_mode` (`bank_transfer`, `upi`, `cheque`, `cash`, plus `neft` in DB enum), `payment_reference` (auto-suggests `NEFTxxxxxxxx`), and notes.
  - Automatically increments `SalaryAdvance::recovered_amount` and flips the advance status to `recovered` once `recovered_amount >= amount`.
- **Salary Advances (`submitAdvance()`):** Creates an approved advance (`ADV-YYYY-NNN`) with minimum amount `₹500` and reason for automatic payroll recovery.
- **Printable Salary Pay Slip (`viewSalarySlip()`):** Opens a formatted pay slip modal showing agency header, guard & bank details, working vs. present days, itemized Earnings (`Basic Salary`, `Special Duty Allowances`, `Overtime Duty`) vs. Deductions (`Salary Advance Recovery`, `Leave Deductions / LOP`, `Other Deductions`), Net Take-Home highlight in `₹`, and signature blocks for Guard and Authorized Signatory, printable via `window.print()`.
- *Note:* See Section 9 (Implementation Notes) regarding modal state variable mismatches in `PayrollManager.php` vs `payroll-manager.blade.php`.

---

### 4.11 Client Billing & GST Invoicing (`ClientBillingManager`, `Invoice`, `InvoicePayment`)
- **Billing KPI Cards:** Total Invoiced (`₹`), Collections Received (`₹`), Outstanding Dues (`₹`), and Overdue Invoices count.
- **Invoice Creation (`createInvoice()`):**
  - Selecting a client auto-populates the first associated site and its `required_guards` count (`updatedClientId()`).
  - Supports consolidated (all client sites) or site-specific billing, `billing_period`, `guard_count`, `rate_per_guard` (`₹/month`), `additional_charges` + description, `discount_amount`, `gst_rate` (default `18.00%`), `issue_date`, `due_date` (`after_or_equal:issue_date`), and `notes`.
  - **GST Calculation:**
    - `subtotal = max(0, (guard_count * rate_per_guard) + additional_charges - discount_amount)`
    - `gstAmount = (subtotal * gst_rate) / 100`
    - Splits equally into `cgst_amount = gstAmount / 2` (9%) and `sgst_amount = gstAmount / 2` (9%); `igst_amount = 0.00`.
    - `total_amount = subtotal + gstAmount`
  - Auto-generates invoice numbers using configurable `Setting::get('invoice_prefix', 'TSA-INV')` (`TSA-INV-YYYY-NNN`).
- **Partial & Full Payment Receipts (`recordInvoicePayment()`):**
  - Generates receipt numbers (`REC-YYYYMMDD-XXX`), supports `bank_transfer` (NEFT/RTGS), `cheque`, `upi`, and `cash`, records `transaction_reference` and `recorded_by_id`.
  - Updates `paid_amount`, `balance_amount`, and transitions invoice status automatically to `partially_paid` or `paid`.
- **Printable GST Tax Invoice (`viewInvoicePrint()`):**
  - Displays agency header, GSTIN, `TAX INVOICE` metadata, Billed To client block (Company, Address, Client GSTIN, State), Deployment Details, line-item table with **SAC Code `998529`** (Security & Investigation Services), CGST/SGST breakdown, Amount Received & Balance Payable, agency bank payment details, terms, and Authorized Signatory block.
- *Note:* See Section 9 regarding `$selectedInvoice` not being set in `openPaymentModal()`.

---

### 4.12 Equipment & Uniform Inventory (`EquipmentManager`, `EquipmentItem`, `EquipmentAssignment`)
- **Dual-Tab Workspace:**
  1. **Issued Equipment Register:** Search by guard name/code or item name/code; filter by `issued`, `returned`, `lost`, `damaged`; paginated at 12/page.
  2. **Stock Inventory:** Lists all equipment items with `item_code`, `category`, `total_quantity`, `available_quantity` (in warehouse), calculated `Issued to Personnel`, `unit_cost` (`₹`), and `condition_status`.
- **Supported Categories:** `uniform`, `shoes`, `id_card`, `torch`, `baton`, `raincoat`, `safety_gear`, `communication`, `other`.
- **Stock Item Creation (`createItem()`):** Auto-generates item code (`EQP-CAT-XXX`), sets initial `total_quantity` and `available_quantity`, `unit_cost`, and `condition_status`.
- **Issue & Return Lifecycle (`issueEquipment()`, `processReturn()`):**
  - **Issue:** Validates `available_quantity >= issue_quantity`, creates `EquipmentAssignment` (`status = 'issued'`), decrements `available_quantity`, and logs to `audit_logs`.
  - **Return / Settlement:** Records `return_date`, `return_status` (`returned`, `damaged`, `lost`), `condition_on_return`, optional `penalty_amount` (`₹`), and `return_notes`. If `return_status === 'returned'`, automatically increments `available_quantity` back into warehouse stock.

---

### 4.13 Incident & Complaint Management (`IncidentManager`, `Incident`)
- **Auto-Generated Incident Code:** Sequential `INC-YYYY-NNN`.
- **8 Incident Categories:** `theft`, `unauthorized_entry`, `fire`, `property_damage`, `safety_incident`, `visitor_dispute`, `guard_misconduct`, `other`.
- **Logging Workflow (`saveIncident()`):** Captures `site_id` (auto-populates `client_id` via `updatedSiteId()`), `incident_datetime`, `reported_by` (defaults to current user's name), `involved_guards`, `description` (`min:10`), `action_taken`, `resolution_status` (`open`, `investigating`, `resolved`, `closed`), and `confidential` boolean flag. Automatically sets `resolved_at` timestamp when saved/updated as `resolved` or `closed`.
- **Investigation & Resolution Modal (`updateResolution()`):** Allows updating `resolution_status` and `action_taken` notes while logging `incident_updated` to `audit_logs`.
- **Filtering:** Search by incident code, description, or reporter; filter by `category` and `resolution_status`; paginated at 10/page.

---

### 4.14 Agency Expense Management (`ExpenseManager`, `Expense`)
- **Auto-Generated Voucher Code:** Sequential `EXP-YYYY-NNN`.
- **Expense Categories:** `uniform_expenses`, `equipment_expenses`, `transportation`, `recruitment`, `office_rent`, `electricity`, `staff_salaries`, `fuel_and_patrol` (DB enum/seeder), `other`.
- **Filtering & Live Total:** Search by voucher code, payee, or description; filter by `category` and date range (`dateFrom` to `dateTo`, defaulting to current month); displays live **Filtered Total** in `₹` (`$totalFiltered`).
- **Voucher Entry (`saveExpense()`):** Validates `expense_date`, `category`, `amount` (`min:1`), `payee`, `payment_mode` (`bank_transfer`, `upi`, `cash`, `cheque`), `reference_number`, and `description`; records `created_by_id` and logs `expense_recorded` to `audit_logs`.

---

### 4.15 Reports & Exports (`ReportsManager`)
Centralized reporting workspace with 6 operational and financial reports, live tabular preview, CSV download, and print-to-PDF support:
1. **Guard List (`guards`):** Code, Name, Designation, Phone, Police Verification Status, Basic Salary, Status.
2. **Site-wise Guard Deployment (`deployments`):** Active deployments showing Guard Code, Guard Name, Site, Client, Shift, Start Date.
3. **Monthly Payroll & Salary (`payroll`):** Filterable by Month and Year; shows Payroll #, Guard, Present Days, Gross (`₹`), Advance Deduction (`₹`), Net Payable (`₹`), Status.
4. **Client Invoices & Outstanding (`invoices`):** Invoice #, Client, Period, Total (`₹`), Paid (`₹`), Balance (`₹`), Status.
5. **Agency Expense Report (`expenses`):** Voucher #, Date, Category, Payee, Amount (`₹`), Payment Mode.
6. **Security Incident Report (`incidents`):** Code, Date & Time, Site, Category, Reported By, Resolution Status.

---

### 4.16 Users & Staff Management (`UsersManager`, `User`)
- **Staff Directory:** Lists all staff accounts with Name, Email, Phone, Role badge, `supervised_sites_count`, and Active/Disabled status.
- **Create & Edit Staff (`saveUser()`):** Validates unique email, role (`admin`, `hr_manager`, `site_supervisor`, `accountant`, `operations_manager`), password (`min:6`, optional on edit), phone, and `is_active` toggle; logs `user_created` / `user_updated` to `audit_logs`.

---

### 4.17 Settings & Configuration (`SettingsManager`, `Setting`)
3-tab configuration portal:
1. **My Profile:** Update authenticated user's `name`, `email`, and `phone`.
2. **Security & Password:** Verifies `current_password` via `Hash::check()`, enforces confirmed `new_password` (`min:6`), updates password, and writes `password_changed` to `audit_logs`.
3. **Business Settings (Admin Only):** Stores key-value settings in `settings` (`group = 'business'`):
   - `software_logo_name` (dynamically changes sidebar & login brand title)
   - `agency_name`, `agency_tagline`, `agency_gstin`, `agency_phone`, `agency_email`, `agency_address`
   - `invoice_prefix`, `invoice_footer`
   - `default_shift_hours`, `overtime_multiplier`

---

## 5. Dashboards, Analytics, Reports & Exports

- **Charts:** No JavaScript charting libraries (e.g., Chart.js, ApexCharts) are installed. Analytics are presented through **compact KPI metric cards**, **color-coded status badges**, and **operational summary tables**.
- **Dashboard KPIs:** 6 top-level cards (Total/Active Guards, Deployed/Available Guards, Clients/Sites, Today Present/Absent/Leave, Pending Payroll `₹`, Client Dues `₹`), Site Manning Shortage table, 45-day Contract Renewal Alert list, Recent Incidents, and System Audit Trail.
- **Module-Level Summary Metrics:**
  - **Attendance:** 6-status daily summary cards (`Present`, `Absent`, `Half Day`, `On Leave`, `Overtime`, `Weekly Off`).
  - **Payroll:** 4 monthly cards (`Gross Payroll`, `Net Payable`, `Paid Salaries`, `Pending Disbursal`).
  - **Client Billing:** 4 cumulative cards (`Total Invoiced`, `Collections Received`, `Outstanding Dues`, `Overdue Invoices`).
  - **Expenses:** Live `Filtered Total` (`₹`) across date range and category filters.
- **CSV / Excel Exports:** `ReportsManager::exportCsv()` generates downloadable `.csv` files (`thrumble_security_agency_{reportType}_report_YYYYMMDD_HHMMSS.csv`) for all 6 report types.
- **Printable / Save-as-PDF Views (`window.print()` + `@media print`):**
  1. **Daily & Weekly Duty Roster** (`duty-roster-manager.blade.php`)
  2. **Monthly Guard Salary Pay Slip** (`payroll-manager.blade.php`)
  3. **GST Tax Invoice** (`client-billing-manager.blade.php`)
  4. **All 6 Tabular Reports** (`reports-manager.blade.php`)

---

## 6. Indian Business & Compliance Features

Verified directly in migrations, seeders, models, Livewire components, and Blade views:
- **INR (`₹`) Formatting:** All monetary fields across Dashboard, Guards, Clients, Payroll, Billing, Equipment, Expenses, and Reports use `₹` (`currency_symbol = '₹'`, `currency_code = 'INR'`).
- **GST Compliance (CGST + SGST & SAC Code):**
  - Agency and Client records store **15-character GSTIN** (`agency_gstin`, `clients.gstin`) and Indian **State & PIN Code** (`Assam`, `781005`, etc.).
  - Invoices default to **18% GST** split evenly into **9% CGST + 9% SGST** (`igst_amount` column also exists in schema).
  - Printable Tax Invoices display **SAC Code `998529`** (Security Services) and Indian state jurisdiction details.
- **Indian Identity & KYC Compliance:**
  - **Aadhaar Reference** (`aadhaar_reference`) with automatic **last-4-digit masking** (`XXXX-XXXX-XXXX`).
  - **PAN Number** (`pan_number`), uppercase formatting.
  - **Police Verification & Thana File Reference** (`police_verification_status`, `police_verification_ref`) and Background Check tracking.
  - **PSARA & Local Training Context:** Training notes field supporting PSARA certification, arms license details (`12 Bore DBBL`), and Guard Document expiry tracking.
- **Indian Banking & Local Payment Modes:**
  - Guard bank accounts store **Bank Name**, **Account Holder Name**, **Account Number**, and **IFSC Code** (restricted to Admin & Accountant in Guard Detail view).
  - Payroll disbursements, invoice receipts, and expense vouchers support **Bank Transfer / NEFT / RTGS**, **UPI / Online**, **Cheque**, and **Cash**.
- **Statutory Flags (Settings Seeder):** `pf_applicable` and `esi_applicable` keys are seeded in `settings` (note: PF/ESI deduction formulas are not yet wired into `PayrollManager::generatePayroll()`).
- **WhatsApp / SMS / Email Hooks:** Not implemented in code (`MAIL_MAILER=log` in `.env.example`, no WhatsApp/SMS integration).

---

## 7. Data Model & Core Entities

All 21 Eloquent models and their corresponding database tables across 12 migration files:

| Domain Group | Model (`Table`) | Key Relationships & Notable Columns |
| :--- | :--- | :--- |
| **Access & Config** | `User` (`users`) | `hasMany(Site, 'supervisor_id')`; `role`, `is_active`, `permissions` (JSON) |
| | `Setting` (`settings`) | Key-value store (`key`, `value`, `group`, `description`) with `Setting::get()` / `Setting::set()` |
| | `AuditLog` (`audit_logs`) | `belongsTo(User)`; `action`, `module`, `record_id`, `details`, `old_values`, `new_values`, `ip_address` |
| **Personnel** | `Guard` (`guards`) | `hasMany(GuardDocument, Deployment, Attendance, Leave, Payroll, SalaryAdvance, EquipmentAssignment)`, `hasOne(activeDeployment)`; `guard_code`, Aadhaar/PAN, police/background verification, bank & salary fields |
| | `GuardDocument` (`guard_documents`) | `belongsTo(Guard)`; `document_type`, `document_number`, `file_path`, `expiry_date` |
| **Clients & Sites** | `Client` (`clients`) | `hasMany(Site, Invoice, Incident)`; `client_code`, `gstin`, `state`, `pincode`, contract dates & amount, `payment_terms` |
| | `Site` (`sites`) | `belongsTo(Client)`, `belongsTo(User, 'supervisor_id')`, `hasMany(Deployment, DutyRoster, Attendance, Incident)`; `required_guards`, `site_type`, `duty_instructions` |
| **Scheduling** | `Shift` (`shifts`) | `hasMany(Deployment, DutyRoster)`; `code`, `start_time`, `end_time`, `duration_hours`, `is_active` |
| | `Deployment` (`deployments`) | `belongsTo(Guard, Site, Shift)`; `status` (`active`, `transferred`, `relieved`), `start_date`, `end_date` |
| | `DutyRoster` (`duty_rosters`) | `belongsTo(Site, Guard, Shift)`, `belongsTo(Guard, 'replacement_guard_id')`; unique `(site_id, guard_id, roster_date, shift_id)` |
| **Time & Leave** | `Attendance` (`attendances`) | `belongsTo(Guard, Site, Shift, User 'verified_by_id')`, `hasMany(AttendanceAudit)`; unique `(guard_id, attendance_date)`; `latitude`, `longitude`, `late_minutes`, `overtime_hours` |
| | `AttendanceAudit` (`attendance_audits`) | `belongsTo(Attendance, User 'changed_by_id')`; `old_status`, `new_status`, `reason` |
| | `Leave` (`leaves`) | `belongsTo(Guard, User 'approved_by_id')`; `leave_type`, `days_count`, `status`, `rejection_reason` |
| **Payroll** | `Payroll` (`payrolls`) | `belongsTo(Guard, User 'generated_by_id')`; unique `(guard_id, month, year)`; `basic_salary`, `allowances`, `overtime_amount`, `leave_deductions`, `advance_deductions`, `net_salary`, `payment_mode`, `payment_reference` |
| | `SalaryAdvance` (`salary_advances`) | `belongsTo(Guard, User 'approved_by_id')`; `advance_code`, `amount`, `recovered_amount`, `status` |
| **Client Billing** | `Invoice` (`invoices`) | `belongsTo(Client, Site)`, `hasMany(InvoicePayment)`; `invoice_number`, `guard_count`, `rate_per_guard`, `gst_rate`, `cgst_amount`, `sgst_amount`, `igst_amount`, `total_amount`, `paid_amount`, `balance_amount` |
| | `InvoicePayment` (`invoice_payments`) | `belongsTo(Invoice, User 'recorded_by_id')`; `payment_receipt_number`, `payment_date`, `amount`, `payment_mode`, `transaction_reference` |
| **Operations** | `EquipmentItem` (`equipment_items`) | `hasMany(EquipmentAssignment)`; `item_code`, `category`, `total_quantity`, `available_quantity`, `unit_cost` |
| | `EquipmentAssignment` (`equipment_assignments`) | `belongsTo(EquipmentItem, Guard)`; `quantity`, `issue_date`, `return_date`, `status`, `penalty_amount` |
| | `Incident` (`incidents`) | `belongsTo(Client, Site)`; `incident_code`, `category`, `resolution_status`, `confidential`, `resolved_at` |
| | `Expense` (`expenses`) | `belongsTo(User, 'created_by_id')`; `expense_code`, `expense_date`, `category`, `amount`, `payment_mode`, `payee` |

---

## 8. APIs, Automation & Integrations

- **REST API:** None implemented. `routes/api.php` does not exist and `bootstrap/app.php` registers only `web.php`, `console.php`, and Laravel's `/up` health check route (though `bootstrap/app.php` includes `shouldRenderJsonWhen` for `api/*`).
- **Artisan Console Commands & Scheduled Tasks:** `routes/console.php` contains only Laravel's default `inspire` command; no custom Artisan commands, scheduled cron jobs, queue jobs (`app/Jobs`), mailables (`app/Mail`), or notifications (`app/Notifications`) are implemented.
- **Webhooks & External Integrations:** None.
- **Multi-Branch / Multi-Tenant Support:** Not multi-tenant; designed as a single-agency platform supporting **multiple clients and multiple deployment sites** under one organization.
- **System Audit Trail:** `AuditLog::log()` is invoked across auth, guards, clients, sites, deployments, duty roster, attendance, leaves, payroll, billing, equipment, incidents, expenses, users, and settings, storing user ID, IP address, action, module, record ID, and details.

---

## 9. Deployment & Hosting Readiness

### 9.1 Hosting & Environment Compatibility
- **Thrumble Managed Hosting Ready:** Standard Laravel 13 + Livewire 4 application with zero exotic PHP extensions beyond standard `pdo_mysql`, `mbstring`, `exif`, `pcntl`, `bcmath`, `gd` (as listed in `Dockerfile`).
- **Database Flexibility:** `.env.example` defaults to `DB_CONNECTION=sqlite` for zero-config local/free-tier setup, while `docker-compose.yml` provides a ready-to-run **MySQL 8.0** + **PHP 8.4-cli** container stack on port `8000`.
- **Demo Seeder (`DatabaseSeeder.php`):** Rich, realistic Indian demo dataset (Guwahati/Assam) including 5 role users, 15 business settings, 4 shifts, 4 clients, 4 sites, 12 guards with documents, 8 active deployments, 7 days of attendance + audit records, leaves, salary advances, October paid payroll & November pending payroll, 4 invoices (paid, partially paid, sent, overdue) + payment receipts, 8 equipment items + assignments, 3 incidents, 5 expense vouchers, and audit logs.
- **Setup Script:** `composer run setup` automates `composer install`, `.env` creation, `key:generate`, `migrate --force`, `npm install`, and `npm run build`.

### 9.2 Honest Implementation Notes & Known Gaps Observed in Code
To ensure complete accuracy for engineering, QA, and sales teams, the following code-level gaps were observed during inspection:
1. **Duty Roster UI-to-PHP Wiring Mismatch (`DutyRosterManager.php` vs `duty-roster-manager.blade.php`):** The Blade template invokes methods `generateRosterForDate()`, `openAddSlotModal()`, `openEditSlotModal()`, `deleteSlot()`, `saveSlot()`, `saveCustomShift()` and references `$weeklySlots`, `site_id`, `guard_id`, `shift_id`, `status`, `shift_name`, `shift_code`, `start_time`, `end_time`, `duration_hours`, whereas `DutyRosterManager.php` defines `openScheduleModal()`, `saveSchedule()`, `openShiftModal()`, `saveShift()`, `deleteRoster()`, `weeklyRosters`, `roster_site_id`, `roster_guard_id`, `roster_shift_id`, `roster_status`, `newShiftName`, etc. Aligning these method and property names is required for the Duty Roster buttons/modals and Weekly Grid to execute without Livewire errors.
2. **Payroll Disburse & Advance Modal Mismatches (`PayrollManager.php` vs `payroll-manager.blade.php`):**
   - `PayrollManager::openDisburseModal()` sets `$showDisburseModal = true` and uses `$disburse_notes`, whereas the Blade template checks `@if ($showPayModal && $selectedPayroll)` and binds `payment_notes`.
   - The Salary Advance modal in Blade submits `wire:submit="applyAdvance"` with `adv_guard_id`, `adv_amount`, `adv_reason`, whereas `PayrollManager.php` defines `submitAdvance()` with `advance_guard_id`, `advance_amount`, `advance_reason`.
   - The `advances` collection passed to the view is not rendered in the Blade template, and the Pay Slip Earnings row displays `$selectedPayroll->basic_salary` rather than prorated earned basic (`gross_salary` still uses prorated `earnedBasic`).
3. **Client Billing Payment Modal Check (`ClientBillingManager.php` vs `client-billing-manager.blade.php`):** `openPaymentModal($id)` sets `$this->paymentInvoiceId = $id` and `$this->showPaymentModal = true` without setting `$this->selectedInvoice`, whereas the Blade template checks `@if ($showPaymentModal && $selectedInvoice)`.
4. **Route-Level RBAC & Active-User Login Enforcement:** `User::canAccessModule()` hides unauthorized modules from the sidebar, but `routes/web.php` only applies `auth` middleware (no route-level role middleware), and `AuthController::login()` does not check `$user->is_active`. Additionally, Guard bank details are hidden in the View modal for non-Admin/Accountant users, but the Edit modal still renders bank inputs.
5. **Confidential Incidents Filtering:** `incidents.confidential` is stored and badged in the UI (`Restricted to Admin/Ops`), but `IncidentManager::render()` does not currently hide confidential incidents from `site_supervisor`.
6. **File Uploads & Hardcoded Print Headers:** `WithFileUploads` is not used for guard documents, leave certificates, expense receipts, or incident attachments (`GuardsManager::addDocument()` stores a sample path `'documents/sample_' . $this->doc_type . '.pdf'`). Printable Pay Slips and Tax Invoices also hardcode the Guwahati office address/GSTIN (`18AABCG1234F1Z8`) and SBI bank details instead of pulling all of them from `Setting::get()`.
7. **IGST & PF/ESI Deductions:** `invoices.igst_amount` and `settings` keys `pf_applicable`/`esi_applicable` exist in schema/seeder, but invoice GST always splits 50/50 into CGST+SGST and payroll does not compute PF/ESI deductions.
8. **Automated Tests:** Only Laravel's default `ExampleTest` files are present in `tests/`; no feature or unit tests cover business modules.
