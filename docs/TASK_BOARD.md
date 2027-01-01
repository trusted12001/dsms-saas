# DSMS Task Board

Version: 2.0
Status: Active – Core Foundation
Last Updated: 28 December 2026
Project: DSMS – Driving School Management System

---

## 1. Task Board Philosophy

This document is the authoritative record of DSMS development tasks, priorities, progress, and outstanding decisions.

Tasks are grouped into the following categories:

- Completed
- In Progress
- Next
- Planned
- Blocked / Needs Decision
- Superseded / Retired

The Task Board must remain consistent with:

- AI_MEMORY.md
- AI_DEVELOPMENT_BLUEPRINT.md
- ARCHITECTURE_NOTES.md
- HANDOFF.md

Architecture Version 2.0 supersedes the original multi-tenant SaaS architecture.

Previously completed work must not be discarded unnecessarily.

However, completed architectural decisions that conflict with Version 2.0 must be formally superseded.

---

## 2. Task Status Convention

The following status markers are used:

- [x] Completed
- [ ] Pending

Additional task statuses:

- IN PROGRESS
- DRAFT READY
- NEXT
- BLOCKED
- NEEDS DECISION
- SUPERSEDED
- RETIRED

A task is considered completed only when its applicable completion requirements have been satisfied.

An architectural decision being approved does not mean that its implementation has been completed.

A document draft being prepared does not mean that the document has been saved, reviewed, or committed to Git.

---

## 3. Task Identification Convention

Tasks are identified using unique reference codes.

Examples:

- FND-01: Project foundation task
- ARC-01: Architecture reconstruction task
- AUTH-01: Authorization architecture task
- DB-01: Database architecture task
- BRD-01: Branding and installation architecture task
- CORE-01: Core implementation task
- OPS-01: Operational module task
- FIN-01: Financial module task
- RPT-01: Reporting task
- DEP-01: Deployment and maintenance task

Task identifiers should remain stable once assigned.

New tasks may be introduced without renumbering existing tasks.

---

## 4. Completed

### 4.1 Project Foundation

Status: Completed

Original completion date: 8 April 2026

- [x] FND-01 – Define project identity: DSMS – Driving School Management System.
- [x] FND-02 – Establish the primary business objectives.
- [x] FND-03 – Define the real-time transaction philosophy.
- [x] FND-04 – Select Laravel 12 as the core framework.
- [x] FND-05 – Select MySQL as the database.
- [x] FND-06 – Select Blade as the frontend template engine.
- [x] FND-07 – Establish Git and GitHub as the version control direction.
- [x] FND-08 – Establish the architecture-first development philosophy.

The original SaaS product direction has been superseded by Architecture Version 2.0.

---

### 4.2 AI Collaboration System

Status: Completed

Original completion date: 8 April 2026

- [x] FND-09 – Create AI_DEVELOPMENT_BLUEPRINT.md.
- [x] FND-10 – Create AI_MEMORY.md.
- [x] FND-11 – Create HANDOFF.md.
- [x] FND-12 – Create ReadMeFirst.md.
- [x] FND-13 – Create TASK_BOARD.md.
- [x] FND-14 – Create ARCHITECTURE_NOTES.md.
- [x] FND-15 – Create AI_PROMPT_LIBRARY.md.
- [x] FND-16 – Create WORKFLOW_TEST_PROMPT.md.

The documentation system remains valid.

Individual documents require reconstruction to reflect Architecture Version 2.0.

---

### 4.3 AI Workflow Standardization

Status: Completed

Original completion date: 8 April 2026

- [x] FND-17 – Define the Master Boot Prompt.
- [x] FND-18 – Define the Quick Boot Prompt.
- [x] FND-19 – Establish AI consultant-mode workflow.
- [x] FND-20 – Establish documentation-driven development.
- [x] FND-21 – Establish project handoff and continuity practices.
- [x] FND-22 – Establish architecture approval before implementation.

The workflow remains active.

Prompt contents must be updated to remove superseded architectural instructions.

---

### 4.4 Architecture Version 2.0 Decisions

Status: Approved

The following architectural directions have been approved:

- [x] ARC-01 – Discontinue the centralized multi-tenant SaaS model.
- [x] ARC-02 – Adopt the standalone white-label application model.
- [x] ARC-03 – Maintain one reusable master codebase.
- [x] ARC-04 – Use independent hosting per driving school installation.
- [x] ARC-05 – Use an independent MySQL database per installation.
- [x] ARC-06 – Retain the modular Laravel monolith architecture.
- [x] ARC-07 – Introduce the dedicated Developer role.
- [x] ARC-08 – Redefine Super Admin as a local installation administrator.
- [x] ARC-09 – Retain Business Owner, Manager, Sales, and Accounts roles.
- [x] ARC-10 – Adopt three separate application workspaces.
- [x] ARC-11 – Reserve protected branding configuration for authorized Developers.
- [x] ARC-12 – Support four predefined colour themes.
- [x] ARC-13 – Retain Spatie Laravel Permission.
- [x] ARC-14 – Retain financial integrity and auditability principles.
- [x] ARC-15 – Retain the real-time transaction philosophy.
- [x] ARC-16 – Retire tenant_id-based isolation and tenant context resolution.
- [x] ARC-17 – Retire the previous SaaS support mode.
- [x] ARC-18 – Separate technical administration from unrestricted business access.

These tasks represent approved architectural decisions.

They do not represent completed software implementation.

---

## 5. In Progress

CORE-13 synchronized at 6b9a556. CORE-18–21 accepted locally: singleton organization settings, Developer-only profile and branding, private validated PNG/JPEG/WebP logos (2 MB, 4096 × 4096), four persistent themes, default identity fallback and cross-workspace branding. Settings are read directly from the database; no persistent branding cache. Migration batch 4, Vite build 1.28s, Blade correction, 16 tests / 152 assertions, nine browser checks and clean Composer audit passed. CORE-18–21 synchronized at 80549ef. CORE-10/16/17 and CORE-23 accepted locally: Developer provisioning of Super Admin, scoped business account administration, protected single-role assignment, inactive defaults, mandatory first-login password change, session revocation and application-level append-only account audit events. Approved password minimums: Developer 16, Super Admin 12, business roles 8; limited local common-password denylist, no compulsory character combinations. Live name/email search and combined role/status filters retain workspace boundaries and server pagination. Migration batch 5, frontend build, 23 tests / 234 assertions (3.28s), clean diff and all browser acceptance checks passed. Composer audit clean at initial implementation; no dependency changes in corrections. Production MFA, recovery, comprehensive password screening, audit retention and database-level immutability remain pending. CORE-10/16/17 and CORE-23 synchronized at 01a7389. CORE-14 accepted locally: functional Super Admin overview, live business-scoped statistics, shared responsive navigation and branding, integrated user administration, read-only business permission matrix and searchable paginated local audit history excluding Developer-generated events and raw details. No migration required. Vite build (69 modules, 1.36s), Blade cache, 26 tests / 277 assertions (14.86s), clean Composer audit and all nine browser checks passed. Next: PKG-IMPL – central Training Package management (Branch Management foundation accepted).

### 5.1 Architecture Version 2.0 Documentation Reconstruction

Status: COMPLETED – committed and synchronized at f085cbb

Priority: Critical

The following documents must be aligned with the approved standalone white-label architecture.

| Task ID | Document                         | Status      |
| ------- | -------------------------------- | ----------- |
| ARC-19  | docs/AI_MEMORY.md                | COMPLETED   |
| ARC-20  | docs/AI_DEVELOPMENT_BLUEPRINT.md | COMPLETED   |
| ARC-21  | docs/ARCHITECTURE_NOTES.md       | COMPLETED   |
| ARC-22  | docs/TASK_BOARD.md               | COMPLETED   |
| ARC-23  | docs/HANDOFF.md                  | COMPLETED   |
| ARC-24  | docs/AI_PROMPT_LIBRARY.md        | COMPLETED   |
| ARC-25  | docs/ReadMeFirst.md              | COMPLETED   |
| ARC-26  | README.md                        | COMPLETED   |
| ARC-27  | docs/WORKFLOW_TEST_PROMPT.md     | COMPLETED   |

Additional reconstruction tasks:

- [x] ARC-28 – Review all project documentation for architectural consistency.
- [x] ARC-29 – Identify any remaining legacy multi-tenant instructions.
- [x] ARC-30 – Verify repository documentation and Git status.
- [x] ARC-31 – Execute the revised AI workflow validation prompt.
- [x] ARC-32 – Confirm Architecture Version 2.0 reconstruction is complete.

Completion requirements for each document:

1. Prepare the complete replacement.
2. Review the replacement.
3. Save the replacement in the repository.
4. Confirm consistency with Architecture Version 2.0.
5. Update the Task Board status.
6. Commit the approved changes to Git.

Document statuses must be updated when these requirements are verified.

---

## 6. Next

### 6.1 Begin Core Foundation

Approved UI standard (28 December 2026): Vibrant Tech palettes Electric Fusion (default), Cyber Mint, Neon Aurora and Solar Pulse; Developer alone selects or customizes installation branding to match the school logo. No school-user theme switcher. Compact responsive layouts at normal 100% zoom, also supporting 90%; entry screens fit ordinary viewports without scrolling, with natural scrolling allowed for keyboards, accessibility enlargement and unusually small screens. UI-01 desktop 90%/100%, mobile 400 × 554, password toggle and two baseline tests passed. Exact tablet targets remain unverified. Prototype is local-only; no credential processing or production authentication.

ARC-30 essential checks passed: clean main at c94f2ef, nine documents, local relative links resolve, no Laravel installation, Composer updated. GitHub rendering and live database connection remain unverified; repository rename deferred. Independent readiness validation of all nine documents at be30be1 passed and developer approval was obtained. The targeted methodology and CSS decision corrections have been verified; ARC-31 and ARC-32 are complete. Closure committed and synchronized at f085cbb.

Approved operational UI standard: prioritize student registration, payment collection and part-payment top-ups; show outstanding student balances above charts; use relevant Lucide navigation icons. Search by phone number, name or unique student ID (in that priority order), with a dedicated phone column on desktop and phone beneath the name on small screens. Keep ID beneath the name and monetary values right-aligned. Dashboard scrolling is acceptable. Payments must preserve separate transaction records and audit history; prototype data is illustrative only.

Accelerated UI-first workflow (approved 28 December 2026): install a clean Laravel 12 foundation, prototype and approve the custom login and master dashboard, establish reusable UI components and themes, then implement authentication, authorization, workspaces and business modules incrementally. Approve each dependent architecture decision before implementation. Use concise reviews and incremental documentation; retain security, financial integrity and testing safeguards. Prototype data is illustrative only.

CORE-01 verified: Laravel 12.78.0, PHP 8.2.12, three default SQLite migrations, two passing tests, Composer platform checks, browser access and Git exclusions. CORE-02 verified: approved frontend packages installed, production build passed, npm audit reported zero vulnerabilities, and generated assets excluded. UI-01 synchronized at d335afe. UI-02 synchronized at 2a27c68. UI-03 accepted: shared layouts, navigation, UI components, server-configured theme tokens and theme-aware charts; four themes and prototype regressions confirmed by user, including phone search and mobile phone display. Blade cache and production build passed (68 modules, 1.85s); two baseline tests passed. UI-03 synchronized at 2997258. CORE-03 verified: MariaDB 10.4.32, mariadb driver, PHP intl enabled, three default migrations ran, nine DSMS tables confirmed, db:show succeeded and two baseline tests passed. Next: Phase 3 authorization design and applicable schema decisions.

---

### 6.2 Roles and Permissions Matrix

Status: PLANNED – before dependent authorization implementation

Priority: Critical

The detailed Roles and Permissions Matrix must cover:

- Developer
- Super Admin
- Business Owner
- Manager
- Sales
- Accounts

The design must establish:

- workspace access
- module access
- action-level permissions
- role assignment boundaries
- protected Developer privileges
- record-level authorization
- financial action restrictions
- audit access
- branch-related access requirements

The previous tenant-based Roles and Permissions Matrix design is superseded.

The revised matrix must reflect Architecture Version 2.0.

---

## 7. Recommended Development Roadmap

The development roadmap consists of ten phases.

Each phase must satisfy its applicable completion requirements before dependent implementation work begins. The approved accelerated sequence permits clean framework scaffolding and non-production UI prototypes before detailed domain design; phase IDs remain unchanged.

---

### Phase 1 – Project Foundation

Status: COMPLETED

Reference:

- FND-01 through FND-22

Deliverables:

- project identity
- technology direction
- AI collaboration documents
- architecture decision process
- Git workflow direction
- development philosophy

The original foundation remains valid except where explicitly superseded.

---

### Phase 2 – Architecture Version 2.0 Reconstruction

Status: COMPLETED – committed and synchronized at f085cbb

Reference:

- ARC-01 through ARC-32

Deliverables:

- approved standalone white-label architecture
- revised project identity
- revised development blueprint
- revised architecture decision log
- revised Task Board
- revised handoff documentation
- revised AI prompts
- revised onboarding documentation
- revised repository README
- validated AI workflow

Completion criteria:

- all reconstruction documents reviewed and saved
- approved decisions documented consistently
- obsolete instructions identified and retired
- documentation committed to Git
- revised AI workflow successfully validated
- next development phase confirmed

---

### Phase 3 – Authorization Architecture

Status: IN PROGRESS

Priority: Critical

#### Tasks

- [x] AUTH-01 – Define detailed responsibilities for all six roles.
- [x] AUTH-02 – Define workspace access boundaries.
- [x] AUTH-03 – Define module access by role.
- [x] AUTH-04 – Define action-level permissions.
- [x] AUTH-05 – Establish permission naming conventions.
- [x] AUTH-06 – Define role and permission assignment boundaries.
- [x] AUTH-07 – Define protected Developer privilege rules.
- [x] AUTH-08 – Define Super Admin privilege limitations.
- [x] AUTH-09 – Determine whether Super Admin requires Business Workspace access.
- [x] AUTH-10 – Define authorized Developer access to business records, where required.
- [ ] AUTH-11 – Define Developer account provisioning and recovery requirements.
- [x] AUTH-12 – Define authentication architecture.
- [ ] AUTH-13 – Finalize middleware and policy architecture.
- [ ] AUTH-14 – Define record-level authorization requirements.
- [ ] AUTH-15 – Define authorization-related audit requirements.
- [ ] AUTH-16 – Define preliminary branch-level authorization requirements.
- [x] AUTH-17 – Review and approve the Roles and Permissions Matrix.
- [ ] AUTH-18 – Document the approved authorization architecture.

#### Completion criteria

- all six roles clearly defined
- workspace access approved
- module and action permissions mapped
- Developer privilege escalation risks addressed
- Super Admin boundaries approved
- authorization architecture documented
- remaining branch-dependent requirements identified

No authorization implementation should begin before the applicable decisions are approved.

---

### Phase 4 – Database Architecture

Status: PLANNED

Priority: Critical

#### Tasks

- [ ] DB-01 – Identify all core business entities.
- [ ] DB-02 – Define business-domain table classifications.
- [ ] DB-03 – Design branch architecture.
- [ ] DB-04 – Define student and instructor relationships.
- [ ] DB-05 – Define vehicle and branch relationships.
- [ ] DB-06 – Define lesson and scheduling relationships.
- [ ] DB-07 – Define booking and sales relationships.
- [ ] DB-08 – Design financial transaction architecture.
- [ ] DB-09 – Design payment and receipt relationships.
- [ ] DB-10 – Design invoice and outstanding balance relationships.
- [ ] DB-11 – Design expense and refund relationships.
- [ ] DB-12 – Design financial transaction logging.
- [ ] DB-13 – Design audit trail storage.
- [ ] DB-14 – Define organization configuration requirements.
- [ ] DB-15 – Define primary keys and foreign keys.
- [ ] DB-16 – Define unique constraints and indexes.
- [ ] DB-17 – Define financial data types.
- [ ] DB-18 – Define record lifecycle and archival rules.
- [ ] DB-19 – Review cross-module dependencies.
- [ ] DB-20 – Review branch-related authorization requirements.
- [ ] DB-21 – Produce the high-level database schema.
- [ ] DB-22 – Produce the detailed database schema.
- [ ] DB-23 – Review and approve the database architecture.

#### Completion criteria

- core business entities identified
- table relationships documented
- branch architecture approved
- financial integrity requirements addressed
- audit requirements addressed
- database constraints defined
- schema reviewed and approved

No tenant_id-based isolation architecture is required.

Database migrations must not be created prematurely.

Organization settings requirements will be refined during Phase 5 before the relevant migrations are implemented.

---

### Phase 5 – Installation and Branding Architecture

Status: PLANNED

Priority: High

#### Tasks

- [ ] BRD-01 – Design independent installation workflow.
- [ ] BRD-02 – Define supported hosting requirements.
- [ ] BRD-03 – Define environment configuration requirements.
- [ ] BRD-04 – Finalize Developer account provisioning mechanism.
- [ ] BRD-05 – Define initial Super Admin provisioning.
- [x] BRD-06 – Design organization settings structure.
- [x] BRD-07 – Define protected Developer-only settings.
- [ ] BRD-08 – Define ordinary business settings.
- [x] BRD-09 – Select frontend stack (Tailwind CSS, Alpine.js, Lucide Icons, Chart.js, Vite, CSS variables).
- [ ] BRD-10 – Design shared application layouts.
- [ ] BRD-11 – Define four theme colour palettes.
- [x] BRD-12 – Design theme configuration mechanism.
- [x] BRD-13 – Design organization logo upload and storage.
- [x] BRD-14 – Define branding placement across application interfaces.
- [ ] BRD-15 – Define branding requirements for receipts and invoices.
- [ ] BRD-16 – Define accessibility and responsive design requirements.
- [ ] BRD-17 – Define initial installation verification requirements.
- [ ] BRD-18 – Establish minimum backup and update safety requirements.
- [x] BRD-19 – Reconcile organization settings design with the database schema.
- [ ] BRD-20 – Review and approve installation and branding architecture.

#### Initial Theme Direction

- Corporate Blue
- Emerald Green
- Royal Purple
- Slate Professional

#### Completion criteria

- installation workflow approved
- account provisioning mechanism approved
- organization settings structure approved
- protected branding boundaries confirmed
- frontend styling framework selected
- theme architecture approved
- relevant database schema updates approved
- deployment safety requirements documented

---

### Phase 6 – Core Application Implementation

Status: ACTIVE – local MVP authentication accepted; production safeguards pending

Priority: Critical

#### Tasks

- [x] CORE-01 – Verify Laravel project environment.
- [x] CORE-02 – Configure approved application dependencies.
- [x] UI-01 – Local login prototype: visual acceptance and password toggle verified.
- [x] UI-02 – Local master dashboard prototype (synchronized; final regression verified during UI-03).
- [x] UI-03 – Shared layout, components and theme system (synchronized at 2997258).
- [x] CORE-03 – Configure database connection (local MariaDB verified).
- [ ] CORE-04 – Create approved database migrations.
- [ ] CORE-05 – Establish base models and relationships.
- [x] CORE-06 – Configure authentication (local MVP; production MFA and recovery pending).
- [x] CORE-07 – Configure Spatie Laravel Permission.
- [x] CORE-08 – Implement role and permission seeders.
- [ ] CORE-09 – Implement secure Developer account provisioning (local interactive command verified; production provisioning pending).
- [x] CORE-10 – Implement initial Super Admin provisioning.
- [x] CORE-11 – Implement workspace access middleware (initial routes verified).
- [ ] CORE-12 – Implement approved authorization policies.
- [x] CORE-13 – Establish Developer Workspace layout (12 tests / 105 assertions; eight browser checks passed).
- [x] CORE-14 – Establish Administration Workspace layout.
- [x] CORE-15 – Establish Business Workspace layout (accepted locally).
- [x] PKG-IMPL – Central Training Package management and audited owner-only pricing.
- [x] BRANCH-IMPL – Branch foundation, assignments and working-branch authorization (accepted locally; operational record integration belongs to dependent modules).
- [ ] DISC-IMPL – Enrollment discount enforcement, snapshots and owner reporting.
- [x] CORE-16 – Implement user management.
- [x] CORE-17 – Implement protected role assignment.
- [x] CORE-18 – Implement organization configuration.
- [x] CORE-19 – Implement protected branding management.
- [x] CORE-20 – Implement secure logo management.
- [x] CORE-21 – Implement theme selection.
- [ ] CORE-22 – Implement ordinary business settings.
- [x] CORE-23 – Implement foundational audit mechanisms (account events; broader coverage and retention pending).
- [ ] CORE-24 – Implement foundational dashboards and navigation.
- [ ] CORE-25 – Test authentication and authorization (23 tests / 234 assertions and User Administration browser acceptance passed; comprehensive coverage pending).
- [ ] CORE-26 – Test Developer privilege protection.
- [x] CORE-27 – Test branding and theme functionality.
- [ ] CORE-28 – Verify independent installation behaviour.
- [ ] CORE-29 – Review and approve core application foundation.

#### Completion criteria

- authentication functional
- approved roles and permissions implemented
- all three workspaces functional
- unauthorized workspace access prevented
- Developer-only settings protected
- organization branding configurable
- all four themes functional
- foundational audit mechanisms operational
- applicable tests passing

---

### Phase 7 – Driving School Operations

Status: PLANNED

#### Tasks

- [ ] OPS-01 – Define detailed operational module requirements.
- [x] OPS-02 – Implement branch management (accepted locally).
- [ ] OPS-03 – Implement student management.
- [ ] OPS-04 – Implement instructor management.
- [ ] OPS-05 – Implement vehicle management.
- [ ] OPS-06 – Implement lesson management.
- [ ] OPS-07 – Implement lesson scheduling.
- [ ] OPS-08 – Implement scheduling conflict prevention.
- [ ] OPS-09 – Implement lesson attendance.
- [ ] OPS-10 – Implement student progress tracking.
- [ ] OPS-11 – Implement driving test management.
- [ ] OPS-12 – Implement document management.
- [ ] OPS-13 – Implement approved branch-level access restrictions.
- [ ] OPS-14 – Implement operational dashboards.
- [ ] OPS-15 – Test operational module interactions.
- [ ] OPS-16 – Review and approve operational modules.

#### Completion criteria

- approved operational modules functional
- relevant relationships working correctly
- scheduling conflicts handled appropriately
- role-based access enforced
- branch-related requirements satisfied
- operational workflows tested

Detailed MVP scope must be approved before implementing optional functionality.

---

### Phase 8 – Commercial and Financial System

Status: PLANNED

Priority: Critical

#### Tasks

- [ ] FIN-01 – Finalize commercial workflow requirements.
- [ ] FIN-02 – Finalize payment workflow.
- [ ] FIN-03 – Finalize receipt and invoice numbering rules.
- [ ] FIN-04 – Implement enquiry management.
- [ ] FIN-05 – Implement sales management.
- [ ] FIN-06 – Implement booking management.
- [ ] FIN-07 – Implement payment recording.
- [ ] FIN-08 – Implement receipt generation.
- [ ] FIN-09 – Implement invoice generation.
- [ ] FIN-10 – Implement outstanding balance calculations.
- [ ] FIN-11 – Implement debt tracking.
- [ ] FIN-12 – Implement expense management.
- [ ] FIN-13 – Implement approved refund workflows.
- [ ] FIN-14 – Implement approved reversal and cancellation workflows.
- [ ] FIN-15 – Implement financial transaction logs.
- [ ] FIN-16 – Implement duplicate transaction prevention.
- [ ] FIN-17 – Implement financial summaries.
- [ ] FIN-18 – Implement financial authorization controls.
- [ ] FIN-19 – Implement financial audit mechanisms.
- [ ] FIN-20 – Test financial calculations.
- [ ] FIN-21 – Test transaction consistency and failure handling.
- [ ] FIN-22 – Test reporting reconciliation.
- [ ] FIN-23 – Review and approve financial system.

#### Completion criteria

- approved commercial workflows functional
- payments and receipts traceable
- invoices and balances accurate
- finalized transactions protected
- approved financial correction workflows functional
- duplicate transaction processing prevented
- financial totals reconcile with source records
- financial authorization enforced
- financial tests passing

Financial implementation must follow the approved database and financial transaction architecture.

Any workflow decisions affecting the database schema must be resolved before the relevant migrations are implemented.

---

### Phase 9 – Reporting and Business Oversight

Status: PLANNED

#### Tasks

- [ ] RPT-01 – Define reporting requirements by role.
- [ ] RPT-02 – Implement Business Owner dashboard.
- [ ] RPT-03 – Implement Manager dashboard.
- [ ] RPT-04 – Implement Sales dashboard.
- [ ] RPT-05 – Implement Accounts dashboard.
- [ ] RPT-06 – Implement daily sales reports.
- [ ] RPT-07 – Implement student registration reports.
- [ ] RPT-08 – Implement payment reports.
- [ ] RPT-09 – Implement outstanding debt reports.
- [ ] RPT-10 – Implement expense reports.
- [ ] RPT-11 – Implement instructor activity reports.
- [ ] RPT-12 – Implement vehicle activity reports.
- [ ] RPT-13 – Implement lesson and scheduling reports.
- [ ] RPT-14 – Implement student progress reports.
- [ ] RPT-15 – Implement branch-level reports.
- [ ] RPT-16 – Implement organization-wide reports.
- [ ] RPT-17 – Implement financial performance summaries.
- [ ] RPT-18 – Implement transaction timeline and activity visibility.
- [ ] RPT-19 – Implement authorized audit reporting.
- [ ] RPT-20 – Implement approved report export functionality.
- [ ] RPT-21 – Verify reporting accuracy.
- [ ] RPT-22 – Review and approve reporting modules.

#### Completion criteria

- dashboards respect role permissions
- reports reflect committed business records
- financial reports reconcile with source transactions
- branch and organization-wide reporting functional
- unauthorized reporting access prevented
- reporting performance acceptable

---

### Phase 10 – Deployment, Updates and Hardening

Status: PLANNED

Priority: Critical before production release

#### Tasks

- [ ] DEP-01 – Finalize production hosting requirements.
- [ ] DEP-02 – Document independent installation procedures.
- [ ] DEP-03 – Establish release versioning conventions.
- [ ] DEP-04 – Define software distribution mechanism.
- [ ] DEP-05 – Design controlled software update workflow.
- [ ] DEP-06 – Define database migration and recovery strategy.
- [ ] DEP-07 – Define backup and retention policies.
- [ ] DEP-08 – Implement approved backup procedures.
- [ ] DEP-09 – Implement recovery procedures.
- [ ] DEP-10 – Test backup restoration.
- [ ] DEP-11 – Test installation-specific configuration preservation.
- [ ] DEP-12 – Test software updates across independent installations.
- [ ] DEP-13 – Review software ownership and licensing requirements.
- [ ] DEP-14 – Implement approved licensing mechanism, if required.
- [ ] DEP-15 – Perform security review.
- [ ] DEP-16 – Perform privilege escalation testing.
- [ ] DEP-17 – Perform financial integrity review.
- [ ] DEP-18 – Perform performance optimization.
- [ ] DEP-19 – Verify mobile responsiveness and accessibility.
- [ ] DEP-20 – Prepare technical deployment documentation.
- [ ] DEP-21 – Prepare application administration documentation.
- [ ] DEP-22 – Prepare end-user documentation.
- [ ] DEP-23 – Conduct final acceptance testing.
- [ ] DEP-24 – Approve production release.

#### Completion criteria

- repeatable independent deployment verified
- secure account provisioning verified
- software update procedures verified
- organization configuration preserved during updates
- backup restoration successfully tested
- security and authorization reviewed
- financial integrity verified
- production documentation completed
- production release explicitly approved

Security, testing, backup, and deployment requirements must be considered throughout development.

They must not be postponed entirely until Phase 10.

---

## 8. Blocked / Needs Decision

The following architectural and business decisions require further review.

| Decision Area                         | Related Task     | Required Before                                |
| ------------------------------------- | ---------------- | ---------------------------------------------- |
| Permission naming conventions         | AUTH-05          | Permission implementation                      |
| Developer account provisioning        | AUTH-11 / BRD-04 | Account implementation                         |
| Developer account recovery            | AUTH-11          | Authentication implementation                  |
| Middleware and policy design          | AUTH-13          | Route protection implementation                |
| Branch architecture                   | DB-03            | Database schema approval                       |
| Financial transaction architecture    | DB-08            | Financial schema approval                      |
| Payment workflow                      | FIN-02           | Relevant database and financial implementation |
| Receipt and invoice numbering         | FIN-03           | Relevant database and financial implementation |
| Audit trail structure                 | DB-13            | Audit implementation                           |
| Organization settings structure       | BRD-06           | Configuration implementation                   |
| Exact UI layouts and palettes          | BRD-10/11        | UI implementation                              |
| Theme implementation                  | BRD-12           | Branding implementation                        |
| Hosting requirements                  | BRD-02           | Deployment preparation                         |
| Software ownership and licensing      | DEP-13           | Commercial distribution                        |
| Software update distribution          | DEP-04 / DEP-05  | Production release                             |
| Backup and recovery strategy          | DEP-07 / DEP-09  | Production deployment                          |

These are outstanding decisions, not necessarily blockers to the current core foundation task.

---

### 8.1 Business Scope Decisions

The following business requirements remain subject to confirmation:

- whether vehicle management is essential in the initial MVP
- whether instructor payroll is included in the initial MVP
- whether online payment integration is required
- whether customer-facing booking is required
- whether student or instructor self-service access is required
- whether advanced accounting integration is required
- whether document management is essential in the initial MVP
- which report export formats are required
- which branch-level restrictions are required

These items must not be treated as approved implementation scope.

Optional functionality must not delay the approved core system unnecessarily.

---

## 9. Superseded / Retired Tasks

The following original Version 1.x architectural tasks have been superseded or retired.

| Original Task                                 | Status     | Reason                                  |
| --------------------------------------------- | ---------- | --------------------------------------- |
| Confirm shared database multi-tenancy         | SUPERSEDED | Independent database per installation   |
| Define global and tenant-owned tables         | SUPERSEDED | Business-domain table classification    |
| Define tenant_id ownership rules              | RETIRED    | No multi-tenant isolation requirement   |
| Implement tenant context resolver             | RETIRED    | Independent installation model          |
| Implement tenant switching                    | RETIRED    | No centralized tenant context           |
| Design SaaS Super Admin support mode          | RETIRED    | Local administration model              |
| Implement tenant.workspace middleware         | RETIRED    | Business Workspace authorization        |
| Implement resolved.tenant middleware          | RETIRED    | No tenant context resolution            |
| Implement centralized tenant onboarding       | SUPERSEDED | Independent installation provisioning   |
| Implement tenant settings                     | SUPERSEDED | Organization configuration              |
| Implement SaaS subscription packages          | RETIRED    | Licensing model pending separate review |
| Implement platform-wide tenant reporting      | RETIRED    | Organization-level reporting            |
| Implement platform-wide tenant administration | RETIRED    | Local Super Admin administration        |

The original architectural work remains part of DSMS project history.

Superseded decisions must not be implemented under Architecture Version 2.0 without explicit approval.

---

## 10. Approved Workspace Reference

### Developer Workspace

Route prefix:

`/developer`

Primary authorized role:

- Developer

Purpose:

Protected organization configuration, branding, themes, and approved technical administration.

---

### Administration Workspace

Route prefix:

`/super-admin`

Primary authorized role:

- Super Admin

Purpose:

Local application administration, user management, approved role assignment, and ordinary business configuration.

---

### Business Workspace

Route prefix:

`/app`

Primary authorized roles:

- Business Owner
- Manager
- Sales
- Accounts

Purpose:

Daily driving school operations, commercial activities, financial management, and business reporting.

Additional workspace access must be explicitly approved through the Roles and Permissions Matrix.

---

## 11. Task Completion Requirements

A task must not be marked completed merely because:

- an AI assistant suggested an approach
- a code example was generated
- a document draft was prepared
- a feature was partially implemented
- a user interface was created without server-side functionality
- a decision was discussed without approval

### Architecture Task Completion

An architecture task is completed when:

1. The requirement is understood.
2. Alternatives and implications have been evaluated.
3. The decision has been approved.
4. The relevant documentation has been updated.
5. Dependencies and outstanding decisions have been identified.

### Documentation Task Completion

A documentation task is completed when:

1. The replacement has been prepared.
2. The contents have been reviewed.
3. The document has been saved.
4. Architectural consistency has been verified.
5. The approved changes have been committed.

### Implementation Task Completion

An implementation task is completed when:

1. The approved requirements have been implemented.
2. Relevant validation is working.
3. Authorization is enforced.
4. Applicable tests have passed.
5. Financial and operational integrity is preserved.
6. Documentation has been updated where necessary.
7. The Task Board has been updated.
8. The approved changes have been committed.

---

## 12. Task Management Rules

1. Work on the next verified task.

2. Avoid starting unrelated tasks unnecessarily.

3. Maintain stable task identifiers.

4. Record blockers and unresolved decisions.

5. Distinguish architectural approval from implementation completion.

6. Do not mark unverified work as completed.

7. Update task status after meaningful progress.

8. Update HANDOFF.md after major development sessions.

9. Update ARCHITECTURE_NOTES.md after approved architectural decisions.

10. Keep related documentation consistent.

11. Commit approved changes to Git.

12. Do not reintroduce retired architecture without explicit approval.

13. Do not begin implementation before dependent architectural decisions are finalized.

14. Review task priorities when requirements change.

15. Preserve the single reusable master codebase.

---

## 13. AI Starting Requirements

Before undertaking major DSMS work, read:

- docs/ReadMeFirst.md
- docs/AI_MEMORY.md
- docs/AI_DEVELOPMENT_BLUEPRINT.md
- docs/ARCHITECTURE_NOTES.md
- docs/HANDOFF.md
- docs/TASK_BOARD.md

Use the Master Boot Prompt stored in:

- docs/AI_PROMPT_LIBRARY.md

Confirm:

- current architecture version
- current development phase
- current task
- completed dependencies
- outstanding decisions
- verified repository state

If required information is unavailable, request it rather than inventing project details.

During Architecture Version 2.0 reconstruction, identify conflicting legacy instructions before proceeding.

---

## 14. Current Phase

Phase:

Phase 6 – Core Application Implementation (accelerated foundation only)

Status:

ACTIVE – accelerated foundation; Phase 2 complete, CORE-01 through CORE-03 verified, UI-01 through UI-03 complete

Architecture:

Standalone, configurable, white-label Laravel 12 modular monolith.

Current objectives:

- CORE-03 synchronized at 403ec1a
- complete Phase 3 authorization design and approve applicable schema decisions before dependent features

Laravel 12.78.0 is installed and verified locally; DSMS business functionality is not implemented. Frontend production asset compilation passed; Local MariaDB connectivity is verified; production MySQL compatibility remains unverified.

Current documentation progress:

- AI_MEMORY.md – completed and committed (9fcaab4)
- AI_DEVELOPMENT_BLUEPRINT.md – completed and committed (b2734eb)
- ARCHITECTURE_NOTES.md – corrected to V2.0 and committed (2d6ab46)
- TASK_BOARD.md – verified and under maintenance
- HANDOFF.md – updated for CORE-03 closure
- AI_PROMPT_LIBRARY.md – completed and committed
- ReadMeFirst.md – completed and committed
- README.md – completed and committed
- WORKFLOW_TEST_PROMPT.md – completed and committed

All nine V2.0 baseline documents were committed at be30be1; reconstruction closure was committed and synchronized at f085cbb. ARC-28 corrections were committed and pushed in 2d6ab46. ARC-29 searches found no active legacy instructions in the reported matches; historical references and safeguards are retained. At ARC-29, no tracked files were listed under app, routes, database, config or tests. This is a targeted search, not a full source audit.

Reconstruction verification: ARC-31 and ARC-32 complete; closure committed and synchronized at f085cbb.

Immediate next task:

CORE-13 synchronized at 6b9a556. CORE-18–21 accepted locally: singleton organization settings, Developer-only profile and branding, private validated PNG/JPEG/WebP logos (2 MB, 4096 × 4096), four persistent themes, default identity fallback and cross-workspace branding. Settings are read directly from the database; no persistent branding cache. Migration batch 4, Vite build 1.28s, Blade correction, 16 tests / 152 assertions, nine browser checks and clean Composer audit passed. CORE-18–21 synchronized at 80549ef. CORE-10/16/17 and CORE-23 accepted locally: Developer provisioning of Super Admin, scoped business account administration, protected single-role assignment, inactive defaults, mandatory first-login password change, session revocation and application-level append-only account audit events. Approved password minimums: Developer 16, Super Admin 12, business roles 8; limited local common-password denylist, no compulsory character combinations. Live name/email search and combined role/status filters retain workspace boundaries and server pagination. Migration batch 5, frontend build, 23 tests / 234 assertions (3.28s), clean diff and all browser acceptance checks passed. Composer audit clean at initial implementation; no dependency changes in corrections. Production MFA, recovery, comprehensive password screening, audit retention and database-level immutability remain pending. CORE-10/16/17 and CORE-23 synchronized at 01a7389. CORE-14 accepted locally: functional Super Admin overview, live business-scoped statistics, shared responsive navigation and branding, integrated user administration, read-only business permission matrix and searchable paginated local audit history excluding Developer-generated events and raw details. No migration required. Vite build (69 modules, 1.36s), Blade cache, 26 tests / 277 assertions (14.86s), clean Composer audit and all nine browser checks passed. Next: PKG-IMPL – central Training Package management (Branch Management foundation accepted).

Next major development phase:

PKG-IMPL – central Training Package management.

Phase 2 is closed. CORE-01 synchronized at 521feb9. CORE-02 synchronized at 8e472f7. UI-01 synchronized at d335afe. UI-02 synchronized at 2a27c68. UI-03 synchronized at 2997258. CORE-03 synchronized at 403ec1a. Authorization foundation synchronized at b1bc75f. Functional authentication synchronized at 98f6207. CORE-13 synchronized at 6b9a556. CORE-18–21 synchronized at 80549ef. User Administration accepted locally; closure pending commit.

No production feature implementation should begin until the applicable authorization, database, installation, and branding architecture decisions have been approved.

---

## 15. Important Principles

DSMS is one reusable software product with multiple independent installations.

DSMS is not a centralized multi-tenant SaaS platform.

Architecture must guide implementation.

Approved decisions must be documented.

Task completion must be verified.

Financial integrity must never be compromised.

Developer-only configuration must remain protected.

The master codebase must remain reusable.

> Plan deliberately. Implement incrementally. Verify consistently. Document continuously.

CORE-15 accepted locally: authenticated Business dashboard, permission-aware planned navigation, Training Packages and Branch Management, five commercial permissions (AuthorizationSeeder reseeded), and explicit unavailable-data states. Approved PKG-01–15 recorded in ARCHITECTURE_NOTES.md. Next dependent work: branch foundation, package management, enrollment, payments and discount reporting. No operational records or transactions enabled.


### RBAC-01–10 revision (approved 2026-12-30; supersedes earlier role/workspace rules)

Five roles: Developer, Business Owner, Manager, Sales, Accounts. Two workspaces: `/developer` and `/app`. Business Owner combines all routine business permissions with local user administration, role matrix and audit history; only Developer provisions Owners. Owner cannot assign Owner or Developer privileges. Owner exclusively configures packages and pricing; Owner and Manager apply bounded discounts. Central packages use uniform branch pricing. Legacy Super Admin accounts are disabled, sessions revoked and assignments archived without automatic promotion; Developer may explicitly reassign a retired account with a fresh temporary password. Password minimums: Developer 16, Owner 12 for new/reset passwords, other roles 8. Existing Owner passwords are not automatically reset.

RBAC-A–F and CORE-15 accepted locally on 30 December 2026: migrations and reseeding completed, Vite build (69 modules), Blade cache, 34 tests / 417 assertions (7.79s), clean diff, clean Composer audit and all nine browser checks passed. Session-based Developer role testing and effective-role audit are implemented for local/testing environments only. Production preview/support remains disabled. Historical references to Super Admin describe superseded architecture or completed work. Branch scope foundation is now accepted (see Branch Management closure); operational modules remain pending.

### Navigation lifecycle (approved 30 December 2026)
During development, unfinished modules may appear as disabled navigation items labelled Planned. Remove the label and activate the link when the module is implemented and accepted. Production navigation must omit unfinished modules and show only functional modules authorized for the effective role. Production filtering remains a release requirement, not a verified feature of this closure.

RBAC-A–F: complete and accepted locally; CORE-15 complete. Synchronized at 7c175e3. Branch Management accepted locally; next PKG-IMPL, then enrollment and payments.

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
