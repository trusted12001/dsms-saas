# DSMS – Driving School Management System

![Architecture](https://img.shields.io/badge/Architecture-V2.0-blue)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20)
![Database](https://img.shields.io/badge/Database-MySQL-4479A1)
![Frontend](https://img.shields.io/badge/Frontend-Blade-orange)
![Status](https://img.shields.io/badge/Status-In%20Development-yellow)
![Deployment](https://img.shields.io/badge/Deployment-Standalone-green)

DSMS is a standalone, configurable, white-label Driving School Management System built with Laravel 12.

It is designed to help driving schools manage their operational, commercial, administrative, and financial activities through a unified business management application.

DSMS follows a reusable master codebase strategy, allowing individual driving schools to operate independent installations with their own databases, users, configuration, and organization branding.

---

## 🚀 Product Overview

DSMS aims to provide driving schools with a centralized view of their daily business activities within their own independent application installation.

The system is designed to support:

- student management
- instructor management
- vehicle management
- branch management
- lesson scheduling
- lesson attendance
- student progress tracking
- driving test management
- enquiries and sales
- lesson bookings
- payments and receipts
- invoices and outstanding balances
- expense management
- operational reporting
- financial reporting
- business administration

These capabilities represent the intended product scope.

Individual features will be implemented incrementally according to approved requirements and the project development roadmap.

---

## 🎯 Project Vision

To provide driving schools with a reliable, secure, and maintainable business management system that delivers accurate operational and financial visibility.

DSMS aims to reduce administrative complexity, improve business accountability, and support informed decision-making.

### Core Objectives

- simplify driving school administration
- improve student and instructor management
- streamline lesson scheduling
- improve financial accuracy
- maintain traceable business transactions
- support effective business reporting
- enforce appropriate access controls
- provide consistent organization branding
- support independent software installations
- maintain one reusable software product

---

## 🧱 Technical Stack

| Technology                | Purpose                                |
| ------------------------- | -------------------------------------- |
| PHP                       | Server-side programming                |
| Laravel 12                | Application framework                  |
| MySQL                     | Relational database                    |
| Blade                     | Server-rendered application interfaces |
| Spatie Laravel Permission | Role and permission management         |
| Git                       | Version control                        |
| GitHub                    | Repository hosting and collaboration   |

Approved frontend stack: Tailwind CSS, Alpine.js, Lucide Icons, Chart.js, Vite and CSS variables for white-label themes.

Accelerated UI-first workflow (approved 28 December 2026): install a clean Laravel 12 foundation, prototype and approve the custom login and master dashboard, establish reusable UI components and themes, then implement authentication, authorization, workspaces and business modules incrementally. Approve each dependent architecture decision before implementation. Use concise reviews and incremental documentation; retain security, financial integrity and testing safeguards. Prototype data is illustrative only.

---

## 🏗️ Application Architecture

DSMS operates under Architecture Version 2.0.

The approved architecture is a standalone, configurable, white-label Laravel modular monolith.

### Architectural Principles

- one reusable master codebase
- independent installation per driving school
- independent MySQL database per installation
- independent application configuration
- configuration-driven organization branding
- modular application structure
- role-based authorization
- server-side access control
- financial integrity
- auditability
- controlled software updates

DSMS is not a centralized multi-tenant SaaS platform.

The previous multi-tenant architectural direction has been superseded.

Detailed architectural decisions are maintained in:

[Architecture Notes](docs/ARCHITECTURE_NOTES.md)

---

## 🌐 Deployment Model

Each driving school operates its own independent DSMS installation.

Each installation maintains its own:

- hosting environment
- application domain or URL
- MySQL database
- application users
- business records
- financial records
- organization configuration
- branding
- uploaded files
- application secrets

All installations are intended to originate from the same reusable master codebase.

```mermaid
flowchart TD
    A[DSMS Master Codebase]

    A --> B[Driving School A Installation]
    A --> C[Driving School B Installation]
    A --> D[Driving School C Installation]

    B --> E[(Independent Database A)]
    C --> F[(Independent Database B)]
    D --> G[(Independent Database C)]

    B --> H[School A Branding and Configuration]
    C --> I[School B Branding and Configuration]
    D --> J[School C Branding and Configuration]
```

The diagram illustrates the approved deployment architecture, not a claim that these installations already exist.

Independent installations do not share a centralized business database.

Organization-specific customization should be achieved through configuration rather than unnecessary source code forks.

---

## 🎨 White-Label Branding

DSMS is designed to support configurable organization branding.

Protected branding settings include:

- organization name
- organization logo
- selected application colour theme

These protected settings are managed by authorized Developers through the application.

### Initial Theme Options

| Theme              | Design direction                     |
| ------------------ | ------------------------------------ |
| Corporate Blue     | Professional corporate appearance    |
| Emerald Green      | Clean and modern business appearance |
| Royal Purple       | Distinctive professional appearance  |
| Slate Professional | Neutral and understated appearance   |

All themes are intended to share the same application layouts, navigation, components, and functionality.

Detailed colour palettes and theme implementation mechanisms remain subject to architectural approval.

Organization branding and installation-specific configuration must be preserved during software updates.

---

## 🖥️ Application Workspaces

DSMS is designed around three application workspaces.

| Workspace      | Route prefix   | Purpose                                        |
| -------------- | -------------- | ---------------------------------------------- |
| Developer      | `/developer`   | Protected technical configuration and branding |
| Administration | `/super-admin` | Local application administration               |
| Business       | `/app`         | Driving school business operations             |

Workspace access must follow the approved authorization architecture.

The detailed access rules and implementation remain subject to the Roles and Permissions Matrix.

---

## 👥 Application Roles

DSMS has six approved application roles.

| Role           | Primary responsibility                                          |
| -------------- | --------------------------------------------------------------- |
| Developer      | Protected configuration and technical administration            |
| Super Admin    | Local application administration and authorized user management |
| Business Owner | Business oversight and financial visibility                     |
| Manager        | Operational management                                          |
| Sales          | Enquiries, student registration, sales, and bookings            |
| Accounts       | Payments, receipts, expenses, and financial reporting           |

These responsibilities describe the approved high-level role direction.

Detailed permissions, action restrictions, record-level access, and branch-related authorization will be defined through the authorization architecture.

Privileged roles do not automatically receive unrestricted access to business or financial records.

Super Admin must not be permitted to assign Developer privileges or modify Developer-only branding.

---

## 📦 Planned Business Modules

### Core Application

- authentication
- user management
- roles and permissions
- organization configuration
- white-label branding
- application settings
- audit logging

### Driving School Operations

- student management
- instructor management
- vehicle management
- branch management
- lesson management
- scheduling
- attendance
- student progress
- driving tests

### Commercial and Financial Management

- enquiries
- sales
- bookings
- payments
- receipts
- invoices
- outstanding balances
- expenses
- approved refunds and reversals
- transaction records

### Reporting and Analytics

- operational dashboards
- student progress reports
- instructor activity reports
- lesson reports
- sales reports
- payment reports
- expense reports
- financial summaries
- branch-level reporting where applicable

### Technical Administration

- installation configuration
- protected branding
- software version management
- deployment procedures
- backup and recovery
- controlled software updates

The modules listed above represent planned product capabilities.

Detailed scope, implementation priorities, and acceptance requirements are maintained in the project documentation.

---

## 💰 Financial Integrity

DSMS is designed as a business-critical application.

Financial operations must be:

- accurate
- consistent
- traceable
- auditable
- protected against unauthorized modification
- protected against duplicate processing

Finalized financial records must not be silently modified or deleted.

Financial corrections must follow approved cancellation, refund, reversal, or adjustment procedures.

Database transactions and appropriate fixed-precision monetary representations must be used where applicable.

Committed transactions should be reflected in relevant business views without unnecessary delay.

Financial integrity requirements apply regardless of application role.

---

## 🔐 Security and Data Protection

Security is a fundamental architectural requirement.

DSMS development prioritizes:

- secure authentication
- least-privilege authorization
- server-side permission enforcement
- record-level access control
- privilege escalation prevention
- input validation
- secure file handling
- protection of application secrets
- auditability
- financial data protection
- backup and recovery

Each installation maintains independent business data and application configuration.

Application-level authorization does not replace appropriate hosting, server, and database security.

---

## 🤖 AI-Assisted Development

DSMS uses an accelerated UI-first, AI-assisted MVP development methodology with concise reviews and incremental documentation.

AI assistants support:

- architecture evaluation
- feature design
- database design
- authorization design
- financial workflow design
- implementation planning
- debugging
- code review
- testing
- documentation
- development continuity

AI operates in consultant mode.

Significant architectural decisions must be reviewed and approved before production implementation.

AI-generated changes must be reviewed and verified by developers.

Before starting an AI-assisted development session, use the Master Boot Prompt in:

[AI Prompt Library](docs/AI_PROMPT_LIBRARY.md)

---

## 🧭 Getting Started

DSMS is currently under active architectural design and development.

Developers joining the project should begin with:

[Read Me First](docs/ReadMeFirst.md)

### Repository Onboarding

1. Obtain authorized access to the project repository.
2. Clone the repository using the current repository URL.
3. Verify the local Git branch and repository state.
4. Review the approved project documentation.
5. Identify the current development phase.
6. Identify the next verified Task Board task.
7. Review applicable architectural decisions.
8. Follow the documented development workflow.

Do not begin production feature implementation without reviewing the applicable architecture and approved requirements.

Detailed application installation, environment configuration, database migration, account provisioning, and deployment instructions will be documented as the relevant architecture and implementation tasks are completed.

---

## 📖 Project Documentation

Detailed project documentation is maintained in the `/docs` directory.

| Document                                                        | Description                                               |
| --------------------------------------------------------------- | --------------------------------------------------------- |
| [ReadMeFirst.md](docs/ReadMeFirst.md)                           | Developer and AI onboarding guide                         |
| [AI_MEMORY.md](docs/AI_MEMORY.md)                               | Essential project context and development principles      |
| [AI_DEVELOPMENT_BLUEPRINT.md](docs/AI_DEVELOPMENT_BLUEPRINT.md) | Development strategy and architectural blueprint          |
| [ARCHITECTURE_NOTES.md](docs/ARCHITECTURE_NOTES.md)             | Approved architectural decisions and constraints          |
| [TASK_BOARD.md](docs/TASK_BOARD.md)                             | Development tasks, priorities, dependencies, and progress |
| [HANDOFF.md](docs/HANDOFF.md)                                   | Current development position and continuation guidance    |
| [AI_PROMPT_LIBRARY.md](docs/AI_PROMPT_LIBRARY.md)               | Reusable AI development prompts                           |
| [WORKFLOW_TEST_PROMPT.md](docs/WORKFLOW_TEST_PROMPT.md)         | AI workflow and project understanding validation          |

The current development phase and next verified task must always be obtained from the Task Board and Handoff documents.

---

## 🗺️ Development Roadmap

DSMS development follows a structured roadmap.

| Phase | Development area                        |
| ----- | --------------------------------------- |
| 1     | Project Foundation                      |
| 2     | Architecture Version 2.0 Reconstruction |
| 3     | Authorization Architecture              |
| 4     | Database Architecture                   |
| 5     | Installation and Branding Architecture  |
| 6     | Authentication and Core Implementation  |
| 7     | Business Operations Modules             |
| 8     | Financial System                        |
| 9     | Reporting and Analytics                 |
| 10    | Deployment, Updates, and Security       |

Detailed task identifiers, progress, dependencies, and completion requirements are maintained in:

[Project Task Board](docs/TASK_BOARD.md)

The roadmap describes the intended development sequence and does not indicate that all phases have been completed.

---

## 📌 Development Status

**Status: Active development**

**Architecture: Version 2.0**

DSMS follows the approved accelerated UI-first development approach. Laravel 12.78.0 is installed and verified locally. Approved frontend dependencies are installed and the production asset build passes. The local login and master dashboard designs are approved; UI-03 reusable layouts, components and four themes are synchronized at 2997258. CORE-03 is verified locally using MariaDB 10.4.32 and the mariadb driver; Phase 3 MVP authorization matrix is approved; supporting account schema and security decisions are approved. Spatie 6.25.0 and its migration are verified; account and permission foundation verified at b1bc75f. Local functional authentication synchronized at 98f6207: secure interactive Developer provisioning, custom login, logout, account eligibility checks, throttling and three protected workspace landing pages. CORE-13 Developer Control Centre implemented and accepted: live runtime and database status, account count, active theme, responsive navigation and protected workspace links. Twelve tests (105 assertions), eight CORE-13 browser checks and clean Composer audit passed. CORE-18–21 accepted locally: singleton organization settings, Developer-only profile and branding, private validated PNG/JPEG/WebP logos (2 MB, 4096 × 4096), four persistent themes, default identity fallback and cross-workspace branding. Settings are read directly from the database; no persistent branding cache. Migration batch 4, Vite build 1.28s, Blade correction, 16 tests / 152 assertions, nine browser checks and clean Composer audit passed. CORE-18–21 synchronized at 80549ef. CORE-10/16/17 and CORE-23 accepted locally: Developer provisioning of Super Admin, scoped business account administration, protected single-role assignment, inactive defaults, mandatory first-login password change, session revocation and application-level append-only account audit events. Approved password minimums: Developer 16, Super Admin 12, business roles 8; limited local common-password denylist, no compulsory character combinations. Live name/email search and combined role/status filters retain workspace boundaries and server pagination. Migration batch 5, frontend build, 23 tests / 234 assertions (3.28s), clean diff and all browser acceptance checks passed. Composer audit clean at initial implementation; no dependency changes in corrections. Production MFA, recovery, comprehensive password screening, audit retention and database-level immutability remain pending. Advanced support remains pending. CORE-10/16/17 and CORE-23 synchronized at 01a7389. CORE-14 accepted locally: functional Super Admin overview, live business-scoped statistics, shared responsive navigation and branding, integrated user administration, read-only business permission matrix and searchable paginated local audit history excluding Developer-generated events and raw details. No migration required. Vite build (69 modules, 1.36s), Blade cache, 26 tests / 277 assertions (14.86s), clean Composer audit and all nine browser checks passed. Next: PKG-IMPL – central Training Package management (Branch Management foundation accepted). DSMS business functionality has not yet been implemented.

The standalone white-label architectural direction has been approved.

Detailed authorization, database, branding, financial, installation, and deployment requirements are being developed through the documented project roadmap.

Planned capabilities must not be interpreted as completed or production-ready functionality.

For current progress, consult:

- [Task Board](docs/TASK_BOARD.md)
- [Development Handoff](docs/HANDOFF.md)

---

## 🧠 Development Approach

DSMS development is guided by the following principles:

- accelerated UI-first development with approved architecture dependencies
- modular application design
- incremental implementation
- configuration-driven customization
- financial integrity
- secure authorization
- concise, incremental documentation
- controlled AI-assisted development
- testing and verification
- effective developer collaboration
- maintainability
- long-term product consistency

The project prioritizes stable, maintainable solutions over unnecessary complexity.

---

## 🤝 Developer Collaboration

Developers working on DSMS are expected to:

1. Review the current repository state.
2. Read the relevant project documentation.
3. Identify the approved development task.
4. Respect architectural and module boundaries.
5. Discuss significant changes before implementation.
6. Implement changes incrementally.
7. Test and verify completed work.
8. Update relevant documentation.
9. Review Git changes before committing.
10. Maintain accurate development handoffs.

The developer onboarding and collaboration workflow is documented in:

[Read Me First](docs/ReadMeFirst.md)

---

## 📄 License

The software licensing, distribution, ownership, and commercial usage arrangements are yet to be finalized.

The availability of this repository does not, by itself, grant permission to use, modify, redistribute, or commercially deploy the software.

Formal licensing terms will be documented following approval.

---

## 💡 Guiding Principle

> One reusable software product. Multiple independent installations. Consistent functionality. Configurable identity.

DSMS is designed to deliver reliable driving school management through disciplined architecture, secure development, accurate business data, and maintainable software.

---

**DSMS – Driving School Management System**

Standalone · Configurable · White-Label · Business-Focused

CORE-15 accepted locally: authenticated Business dashboard, permission-aware planned navigation, Training Packages and Branch Management, five commercial permissions (AuthorizationSeeder reseeded), and explicit unavailable-data states. Approved PKG-01–15 recorded in ARCHITECTURE_NOTES.md. Next dependent work: branch foundation, package management, enrollment, payments and discount reporting. No operational records or transactions enabled.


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
