# DSMS Architecture Notes

Version: 2.0  
Status: Active – Architecture Reconstruction  
Last Updated: 28 December 2026

## Purpose

This is the authoritative architectural decision log. Version 2.0 supersedes Version 1.3. The previous decisions remain available through Git history. Approved direction is not evidence of implementation. Pending details require approval before dependent production work.

## Decision Log

### 1. Application Architecture and Deployment Model

**Status: Approved.** DSMS is a standalone, configurable, white-label Driving School Management System. Maintain one reusable Laravel 12 master codebase, with independent hosting and application installations for each driving school. Prefer configuration over customer-specific source forks.

Rationale: independent operational ownership and branding, without centralized SaaS tenancy complexity. Centralized SaaS, shared databases and separately maintained customer forks are not the selected model. Independent deployments require controlled maintenance and updates.

### 2. Database Architecture

**Status: Approved direction; detailed schema pending.** Each installation uses its own MySQL database, credentials, migrations and backups. No centralized tenants table, shared tenant schema or tenant_id-based installation isolation is required. Define business-domain tables, relationships, constraints and indexes during Phase 4.

### 3. Roles and Permissions

**Status: Approved MVP matrix; implementation pending.** Use Spatie Laravel Permission. Six roles: Developer, Super Admin, Business Owner, Manager, Sales and Accounts. Apply least privilege, explicit permissions, workspace and action authorization, and record-level controls. Developer is the highest application authority, with access to all workspaces and modules; live customer access and interventions require legitimate authorized support and audit. Role Preview applies the selected role restrictions and is read-only on live data by default. No role may bypass financial integrity or audit safeguards.

### 4. Developer Role and Privilege Boundaries

**Status: Approved direction; implementation pending.** Developer controls protected organization name, logo, selected theme and authorized technical configuration. Super Admin cannot assign Developer privileges, elevate users to Developer or change protected branding. Developer may access all business modules under the approved support safeguards. Secure Artisan provisioning and independent credentials are approved; recovery details remain pending. Application controls cannot prevent bypass by an unrestricted server, source or database administrator.

### 5. White-Label Branding

**Status: Approved direction.** Configure organization identity, logo and theme without customer-specific code forks. Only authorized Developers may change protected branding through the application. Potential placements include login, navigation, dashboards, receipts, invoices and printed reports; exact placements and secure upload mechanisms remain pending. Preserve branding during updates.

### 6. Financial Data Handling

**Status: Approved principles; detailed workflows pending.** Financial records must be accurate, consistent, traceable and auditable. Use appropriate fixed-precision monetary representations, database transactions and duplicate prevention. Protect finalized records from silent edits or deletion. Corrections require approved cancellation, refund, reversal or adjustment workflows with history and auditability. Reconcile financial reports with source transactions. These rules apply to every role. Detailed calculations, payment allocation, numbering and lifecycle rules require approval.

### 7. Data Ownership and Organization Boundaries

**Status: Approved.** One organization per independent installation, potentially with multiple branches. No tenant resolver, switching, centralized tenant administration or SaaS support mode. Installation independence does not replace record-level authorization. Branch access rules remain pending.

### 8. Real-Time Transaction Philosophy

**Status: Approved.** Committed business transactions must be reflected in relevant views without unnecessary delay. Noncritical background processing is permissible where appropriate. WebSockets are not an automatic requirement.

### 9. Monolith vs Microservices

**Status: Approved.** Use a modular Laravel monolith with MySQL and Blade. Maintain domain boundaries and transactional consistency. Extract services only if a later approved architectural need justifies it. Avoid unnecessary infrastructure complexity.

### 10. UI and Theme Strategy

**Status: Partially approved.** Four initial themes: Corporate Blue, Emerald Green, Royal Purple and Slate Professional. All share layouts, navigation, components and functionality. Developer-only theme selection. Approved frontend stack: Tailwind CSS, Alpine.js, Lucide Icons, Chart.js, Vite and CSS variables for white-label themes. Exact palettes, layouts, accessibility requirements and theme storage remain pending. Custom login and dashboard prototypes require approval before dependent UI implementation.

### 11. Module Isolation

**Status: Approved direction.** Organize responsibilities by domain using Laravel controllers, models, services, policies, Form Requests, Blade components and configuration as appropriate. Planned domains include core administration, students, instructors, vehicles, branches, lessons, scheduling, attendance, progress, tests, sales, bookings, finance, reporting and technical maintenance. Detailed scope remains subject to approval. A formal Modules directory is not mandated.

### 12. Workspace and Route Architecture

**Status: Approved direction; detailed routes pending.**

| Workspace | Prefix | Primary users |
| --- | --- | --- |
| Developer | `/developer` | Authorized Developers |
| Administration | `/super-admin` | Local Super Admin |
| Business | `/app` | Business Owner, Manager, Sales, Accounts |

Developer may access all three workspaces. Super Admin is limited to local administration and has no default Business Workspace access. No tenant routes or switching. Route examples are not finalized implementation contracts.

### 13. Middleware and Access Control Architecture

**Status: Approved direction; implementation pending.** Enforce authentication, workspace access, role/action permissions, record authorization and business rules server-side. Middleware protects workspace boundaries; policies and permissions protect actions and records; validation and database constraints protect integrity. UI visibility is not authorization. Possible middleware aliases (`auth`, `developer.workspace`, `super.admin`, `business.workspace`) are proposals only. Retire `tenant.workspace` and `resolved.tenant`.

### 14. Organization Configuration Architecture

**Status: Approved direction; storage pending.** Separate protected branding and technical configuration from ordinary business settings. Authorized business users may manage approved ordinary settings such as address, contact details, currency, timezone, numbering and operational preferences. Exact permissions, validation, storage and audit requirements remain pending. Preserve configuration during updates.

### 15. Audit Trail Architecture

**Status: Approved direction; implementation pending.** Audit sensitive administrative, permission, branding, configuration and financial actions. Record actor, action, affected record, timestamp and relevant changes where appropriate. Protect audit history from unauthorized alteration and avoid logging secrets. Storage, access, retention and detailed event coverage remain pending.

### 16. Installation and Account Provisioning

**Status: Approved direction; mechanism pending.** Establish repeatable installation procedures covering environment, database, unique application key, migrations, initial Developer and Super Admin provisioning, branding and readiness checks. No universal hardcoded Developer password or credentials in Git. Hosting requirements, provisioning and recovery mechanisms require approval.

### 17. Software Update and Release Strategy

**Status: Approved direction; mechanism pending.** Maintain versioned releases and preserve installation-specific data, configuration, branding, users, uploaded files and secrets. Plan compatibility checks, backups, deployment, migrations, verification and recovery. Distribution, versioning conventions, automation and rollback procedures remain pending. Do not assume migrations are always reversible.

### 18. Software Ownership and Licensing

**Status: Pending decision.** Determine ownership, distribution rights, installation authorization, support, updates and commercial licensing separately. Application-level branding restrictions are not absolute protection against unrestricted infrastructure access.

### 19. Branch Architecture

**Status: Pending detailed decision.** Branches are business entities within one organization, not tenants. Define branch relationships, assignments, access restrictions and reporting before approving dependent schema and authorization decisions.

### 20. Backup and Recovery Architecture

**Status: Pending detailed decision.** Define database, uploaded file and configuration backups, frequency, retention, secure storage, restoration testing and responsibilities. Establish appropriate safeguards before operations affecting important data.

### 21. Accelerated UI-first development

**Status: Approved.** Accelerated UI-first workflow (approved 28 December 2026): install a clean Laravel 12 foundation, prototype and approve the custom login and master dashboard, establish reusable UI components and themes, then implement authentication, authorization, workspaces and business modules incrementally. Approve each dependent architecture decision before implementation. Use concise reviews and incremental documentation; retain security, financial integrity and testing safeguards. Prototype data is illustrative only.

## Previous Decision Mapping

| V1.3 decision | V2.0 decision | Treatment |
| --- | --- | --- |
| 1 Multi-Tenant Approach | 1 | Superseded |
| 2 Tenant Table Classification | 2 | Superseded |
| 3 Roles and Permissions | 3 | Revised |
| 4 Tenant Context | 2, 7 | Retired |
| 5 Support Mode | 4 | Retired |
| 6 Financial Data | 6 | Retained and expanded |
| 7 Data Ownership | 7 | Revised |
| 8 Real-Time Transactions | 8 | Retained |
| 9 Monolith | 9 | Retained |
| 10 UI Strategy | 10 | Revised |
| 11 Module Isolation | 11 | Retained |
| 12 Workspaces | 12 | Revised |
| 13 Middleware | 13 | Revised |

Centralized tenant management, shared tenant databases, tenant_id isolation, tenant resolution, switching, SaaS support mode, centralized subscriptions and platform-wide tenant reporting are superseded or retired.

## Outstanding Decisions

Detailed authentication implementation; middleware and policies; Developer recovery and support controls; branch architecture; database schema; financial workflows; audit storage and retention; organization settings; theme implementation; installation and hosting; licensing; update distribution; backup and disaster recovery.

Resolve dependencies before implementation. TASK_BOARD.md tracks the relevant tasks.

## Rules for Updating This File

Discuss alternatives and risks, obtain approval, record the decision and its status, update affected documentation and TASK_BOARD.md, update HANDOFF.md where required, and review and commit the changes. Preserve superseded decisions in Git history. Do not treat a recommendation as an approved decision.

## Approved MVP authorization matrix (28 December 2026)

Developer has cross-workspace and module authority subject to the support and integrity rules above. Super Admin manages business users and assigns business roles only; Developer provisions Super Admin. No public registration. One users table, email login, Laravel session authentication, password hashing, rate limiting, inactive-account denial, secure password reset, MFA for privileged accounts before production. Middleware protects workspaces; policies protect records.

| Business action | Owner | Manager | Sales | Accounts |
| --- | --- | --- | --- | --- |
| Dashboard, view students, payments and top-ups | Yes | Yes | Yes | Yes |
| Register students | Yes | Yes | Yes | No |
| Approve refunds | Yes | No | No | No |
| Manage instructors, vehicles, lessons | Yes | Yes | No | No |
| Expenses and financial reports | Yes | No | No | Yes |
| Operational reports | Yes | Yes | No | No |
| Business settings | Yes | No | No | No |

Developer Mode, Role Preview and Support Mode are approved. Preview must not inherit Developer permission bypasses; live preview is read-only by default. Full transaction testing belongs in development/testing. Authorized live interventions identify the actual actor and preserve transaction and audit history. Developer accounts use independent installation credentials; no universal password. Detailed session controls, recovery, branch rules and detailed support schemas remain pending.

## Approved account and permission foundation (28 December 2026)

One primary role per account; no direct user permission assignments; inactive by default; deactivate rather than delete; revoke inactive sessions. Developer provisioning via secure Artisan command, Super Admin by Developer only, business accounts by Developer or Super Admin. Use module.action permission names and standard Spatie tables without teams. Audit records are append-only through the application and identify actual actor, effective role and action. Branding and support session schemas are deferred until their dependent features. Explicit Developer permission grants do not bypass integrity checks or preview restrictions. Account provisioning, session enforcement, audit persistence and support controls are not implemented by the foundation seeder.

## Approved Training Packages and discounts (30 December 2026)

PKG-01–15: central school-defined catalogue, uniform across branches. Only Business Owner creates, edits, prices, activates or deactivates packages; Super Admin and Developer have read-only routine access. This is an explicit commercial exception to the Developer's general permission catalogue; authorized technical support is not routine commercial authority. All roles may view packages. Owner and Manager may apply discounts within the package-specific maximum percentage (default 0%); Sales and Accounts cannot authorize discounts. Owner alone views discount reports. Package fields include duration/unit, transmission (manual/automatic/both), training type, optional lesson count, fee, installment conditions and maximum discount percentage. Preserve enrollment terms, standard fee, approved maximum, actual discount and agreed fee at enrollment. Require reason for nonzero discounts; audit actor, branch, timestamp and pricing changes. Enforce limits server-side, use exact monetary arithmetic, and deactivate rather than delete packages. Branch assignments and record-level authorization must precede operational enrollment/payment access. No branch-specific prices in MVP.

CORE-15 introduces permission definitions and planned navigation only; package CRUD, branch schema, enrollment, discount calculation and financial transactions remain pending. Aggregate financial dashboard panels require reports.financial.view; individual balance interface requires students.view and payments.view. No operational data is fabricated.


### RBAC-01–10 revision (approved 2026-12-30; supersedes earlier role/workspace rules)

Five roles: Developer, Business Owner, Manager, Sales, Accounts. Two workspaces: `/developer` and `/app`. Business Owner combines all routine business permissions with local user administration, role matrix and audit history; only Developer provisions Owners. Owner cannot assign Owner or Developer privileges. Owner exclusively configures packages and pricing; Owner and Manager apply bounded discounts. Central packages use uniform branch pricing. Legacy Super Admin accounts are disabled, sessions revoked and assignments archived without automatic promotion; Developer may explicitly reassign a retired account with a fresh temporary password. Password minimums: Developer 16, Owner 12 for new/reset passwords, other roles 8. Existing Owner passwords are not automatically reset.

RBAC-A–F and CORE-15 accepted locally on 30 December 2026: migrations and reseeding completed, Vite build (69 modules), Blade cache, 34 tests / 417 assertions (7.79s), clean diff, clean Composer audit and all nine browser checks passed. Session-based Developer role testing and effective-role audit are implemented for local/testing environments only. Production preview/support remains disabled. Historical references to Super Admin describe superseded architecture or completed work. Branch scope foundation is now accepted (see Branch Management closure); operational modules remain pending.

### Navigation lifecycle (approved 30 December 2026)
During development, unfinished modules may appear as disabled navigation items labelled Planned. Remove the label and activate the link when the module is implemented and accepted. Production navigation must omit unfinished modules and show only functional modules authorized for the effective role. Production filtering remains a release requirement, not a verified feature of this closure.

## Branch Management closure (30 December 2026)

BR-01–12 approved and BR-A–G accepted locally. RBAC/CORE-15 was synchronized at `7c175e3`. Branch migration creates `branches` and `branch_user`, with an initial active primary Head Office (`HQ`). Owner manages the catalogue of branches and staff assignments; Manager, Sales and Accounts are limited to assigned active branches. Multiple assignments are supported. No automatic staff assignment or branch deletion. Primary and last active branches are protected. The working branch is revalidated on use; a sole authorized active branch is selected automatically. Local Developer Testing Mode permits active test branch selection under the effective business role, not permanent Developer assignments.

Verification: migration successful, Vite build 69 modules (1.40s), Blade cache, 39 tests / 458 assertions (30.67s), clean Git diff and Composer audit, nine functional, five visual and four refinement browser checks passed. Branch creation/update and assignment details are audited; local Audit History excludes Developer-generated events and does not expose raw assignment details.

Shared form standard: reuse `dsms-control` for inputs and selects, soft slate borders, rounded corners, theme-aware focus and compact density; use consistent table separators and status indicators. Branch search uses the shared asynchronous filter mechanism (250ms text debounce, immediate status filtering, ordinary GET fallback).

Subsequent PKG-IMPL work is accepted (see Training Package Management closure). Enrollment and payments must enforce branch scope server-side using `Branches::requireCurrent()` for branch-dependent writes and authorized record queries for reads/updates. Those operational record integrations are not yet implemented. Production MFA, recovery, comprehensive password screening, audit retention/immutability, controlled support and unfinished-navigation filtering remain release requirements. Branch closure synchronized at `eca3c96`.

## Training Package Management closure (31 December 2026)

Branch Management synchronized at `eca3c96`. PKG-01–20 approved; PKG-A–F accepted locally and PKG-G documentation closure prepared. Central `training_packages` catalogue is functional at `/app/packages`, with Owner-only creation, editing, pricing and activation; Manager, Sales and Accounts see active packages read-only. Local Developer Testing Mode respects effective-role authorization. No package deletion or automatic sample data. Shared `dsms-control` styling and asynchronous search/transmission/status filters are reused.

PKG-16–20: explicit training-log requirement; non-training services do not require lessons; contacts supported as a duration unit; duration optional for non-training services; historical enrollments must retain the training-log requirement. Package currency is stored per record; `DSMS_CURRENCY` defaults to NGN and mismatched stored currency blocks saves. Package creation/update audit retains before/after details; local audit excludes Developer-generated events. Enrollment snapshots, discount authorization and exact monetary calculations, deposit enforcement and training-log enforcement remain dependent work.

Verification: migration `2026_12_31_140000_create_training_packages` successful; Vite build 69 modules (1.71s), Blade cache, 43 tests / 516 assertions (52.26s), clean Git diff and Composer audit, all ten browser checks confirmed. Minor nonblocking display issue: singular duration units may display plural. Test catalogue data is local only.

Next: Student Registration and Enrollment, including branch-scoped access, student identity and phone-first search, immutable enrollment terms, bounded Owner/Manager discounts with reason and audit, followed by payments and instalments. Preserve effective-role authorization and revalidate branch scope on operational requests. Production safeguards remain outstanding. Package closure Git synchronization pending.
