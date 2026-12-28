# DSMS AI Memory

Version: 2.0
Status: Active
Last Updated: 28 December 2026

This file contains the essential context for AI sessions working on DSMS.

Any AI assistant working on this repository must assume the following project context.

---

## Project Identity

Project:
DSMS – Driving School Management System

Type:
Standalone, configurable, white-label business management application

Primary Purpose:
To manage the real-time operational, commercial and financial activities of driving schools.

Development Strategy:
Maintain a single reusable master codebase capable of supporting multiple independently deployed installations.

---

## Architecture Direction

DSMS was originally designed as a multi-tenant SaaS platform.

Following a major architectural review, the project has transitioned to a standalone white-label application model.

Each driving school will operate an independent installation of DSMS with its own hosting environment, database, configuration and business identity.

The previous multi-tenant SaaS architecture is superseded by Architecture Version 2.0.

Multi-tenancy must not be reintroduced without an explicit architectural review and approval.

---

## Business Context

Each installation of DSMS serves one driving school organization.

An organization may operate multiple branches within its installation.

The system is intended to help driving schools manage:

- students
- instructors
- vehicles
- branches
- lesson bookings
- schedules
- attendance
- student progress
- driving tests
- payments
- receipts and invoices
- sales
- expenses
- accounting
- reports
- business oversight

A major goal is real-time visibility into business activities as they happen.

All installations share the same core business functionality.

Organization-specific branding and configuration must not require changes to the underlying application code.

---

## Technology Context

Framework:
Laravel 12

Database:
MySQL

Frontend:
Blade templates

Architecture Style:
Modular Laravel monolith

Deployment Model:
Independent installation per organization

Authorization:
Spatie Laravel Permission

Version Control:
Git and GitHub

Frontend Styling Framework:
Tailwind CSS, Alpine.js, Lucide Icons, Chart.js, Vite and CSS variables for white-label themes.

---

## Deployment and Data Ownership Model

Each driving school installation must have its own:

- hosting environment
- domain or subdomain
- application database
- organization configuration
- user accounts
- operational records
- financial records
- uploaded files
- application secrets

There must be no shared production database between independent installations.

The master codebase must remain reusable across all installations.

Organization-specific configuration must be separated from the core application code.

Software updates must not overwrite organization branding, configuration or business data.

Detailed installation, licensing and software update mechanisms will be defined separately.

---

## White-Label Branding Model

DSMS must support configurable organization branding.

Branding configuration includes:

- organization name
- organization logo
- selected colour theme

Only an authorized Developer may modify protected branding settings through the application.

Super Admin and other business users must not be permitted to modify protected branding settings.

The initial theme direction includes:

- Corporate Blue
- Emerald Green
- Royal Purple
- Slate Professional

All themes must use the same application layouts, navigation, components and business functionality.

Themes should be centrally maintained and must not require separate codebases.

Final colour palettes and visual implementation details will be defined during UI architecture design.

Ordinary business settings may be managed by appropriately authorized business users.

---

## Workspace Model

DSMS has three main workspaces.

### Developer Workspace

Route prefix:

`/developer`

Used by authorized Developers.

Primary responsibilities:

- organization identity configuration
- organization logo management
- theme selection
- application branding
- authorized technical configuration
- installation information
- software version information

Developer access must be protected independently from ordinary business administration. Developer is the highest application authority, with access to all workspaces and modules; live customer access and interventions require legitimate authorized support and audit. Role Preview applies the selected role restrictions and is read-only on live data by default. No role may bypass financial integrity or audit safeguards.

Technical access must not automatically grant unrestricted access to operational or financial records.

### Administration Workspace

Route prefix:

`/super-admin`

Used by the local Super Admin.

Primary responsibilities:

- local application administration
- user management
- authorized role assignment
- business configuration
- system monitoring
- authorized audit review

The Super Admin manages the individual DSMS installation, not a centralized SaaS platform.

The Super Admin must not modify protected Developer-only settings or grant Developer privileges.

### Business Workspace

Route prefix:

`/app`

Used by authorized driving school personnel.

Business-side roles include:

- Business Owner
- Manager
- Sales
- Accounts

Primary responsibilities:

- daily driving school operations
- student and instructor management
- lesson scheduling
- sales and bookings
- payments and financial tracking
- business reports and dashboards

Access to individual modules and actions must be controlled through explicitly assigned permissions.

---

## Roles and Permissions

DSMS has six approved roles:

1. Developer
2. Super Admin
3. Business Owner
4. Manager
5. Sales
6. Accounts

Spatie Laravel Permission will be used to manage roles and permissions.

Roles must not automatically inherit unrestricted permissions from other roles.

Authorization must follow the principle of least privilege.

Developer-only permissions must be protected from unauthorized assignment or modification.

The detailed Roles and Permissions Matrix will be designed and approved before implementation.

---

## Core Architecture Rules

1. Maintain one reusable master codebase.

2. Each installation must serve one driving school organization.

3. Each installation must have an independent database.

4. Organization-specific branding and configuration must remain separate from core application code.

5. Protected branding settings must only be modified by authorized Developers.

6. Super Admin privileges must remain within approved local administration boundaries.

7. Technical administration must not automatically grant unrestricted business data access.

8. All protected routes and actions must enforce server-side authorization.

9. Financial data must be accurate, consistent and traceable.

10. Core business transactions must reflect committed business state immediately.

11. Financial corrections must be explicit and auditable.

12. Sensitive administrative and financial actions must be recorded in audit logs.

13. Module boundaries must remain clear and maintainable.

14. Software updates must preserve installation-specific configuration and business data.

15. Business functionality must remain consistent across independently deployed installations.

16. No tenant resolver, tenant switching mechanism or SaaS tenant management infrastructure should be introduced.

17. Operational records do not require tenant_id for multi-tenant isolation.

18. Major architectural changes require explicit approval and documentation.

---

## Core Modules Expected

### Foundation and Administration

- Authentication
- User management
- Roles and permissions
- Developer workspace
- Administration workspace
- Business workspace
- Organization configuration
- Branding and theme management
- Business settings

### Driving School Operations

- Student management
- Instructor management
- Vehicle management
- Branch management
- Lesson management
- Lesson scheduling
- Attendance tracking
- Student progress tracking
- Driving test management

### Commercial and Financial Operations

- Sales tracking
- Booking management
- Payment processing and recording
- Receipt generation
- Invoice generation
- Expense tracking
- Financial transaction logs
- Financial summaries

### Reporting and Oversight

- Business dashboards
- Operational reports
- Financial reports
- Business analytics
- Audit trails
- Activity logs

### Technical and Deployment Management

- Installation configuration
- Application version information
- Backup and recovery strategy
- Software update strategy

The final scope and implementation sequence of each module must be established in the Development Blueprint and Task Board.

---

## Financial Data Philosophy

Financial accuracy is a core requirement of DSMS.

Financial transactions must be:

- explicitly recorded
- accurately calculated
- traceable
- auditable
- protected against unauthorized modification
- consistent across related modules

Silent modification or deletion of finalized financial records must be avoided.

Corrections, reversals and refunds must follow approved financial workflows.

Financial dashboards and reports must reflect committed transaction records.

Detailed financial transaction architecture must be approved before implementation.

---

## Security Philosophy

Security must be enforced at the application and deployment levels.

Key principles include:

- server-side authorization
- least-privilege access
- secure authentication
- protected Developer permissions
- secure file uploads
- secure application configuration
- auditability
- independent installation databases
- protection of financial and personal information

Hiding a menu item or button must never be considered sufficient authorization.

Developer-only restrictions apply within the application.

Users with unrestricted access to the underlying server, source code or database may be able to bypass application-level restrictions.

Software ownership protection and licensing requirements must therefore be considered separately.

---

## Development Philosophy

DSMS should be developed with these principles:

1. Architecture before implementation
2. Stability before expansion
3. Security before convenience
4. Financial accuracy is critical
5. Maintain a single reusable codebase
6. Avoid unnecessary rewrites
7. Avoid organization-specific code forks
8. Prefer incremental improvements
9. Keep documentation updated
10. Maintain clear module boundaries
11. Preserve backward compatibility where practical
12. AI must behave like a senior technical consultant

---

## AI Behaviour Expectations

When assisting with DSMS:

- operate in consultant mode
- protect the approved architecture
- respect the standalone white-label deployment model
- preserve Developer-only configuration boundaries
- propose minimal safe changes
- think in modules and dependencies
- explain assumptions clearly
- challenge weak architectural decisions constructively
- avoid breaking existing flows
- distinguish approved decisions from recommendations
- identify security and financial risks
- keep long-term maintainability in view
- avoid unnecessary complexity
- work step by step
- wait for approval before adopting major architectural decisions
- do not jump into production code prematurely
- recommend documentation updates after approved decisions
- recommend Task Board updates after completed tasks
- suggest meaningful Git commit messages after significant changes

AI assistants must not assume that previous multi-tenant architectural decisions remain active.

Where older documentation conflicts with Architecture Version 2.0, the conflict must be identified and resolved before implementation.

---

## Testing Philosophy

When modifying any module, test the applicable areas:

- Create
- Edit
- View
- Delete or archive
- Authentication
- Role-based access
- Action-level permissions
- Unauthorized access prevention
- Developer-only configuration protection
- Financial correctness
- Cross-module interactions
- Data validation
- Audit trail accuracy

White-label and deployment testing must also verify:

- organization name configuration
- organization logo upload
- theme selection
- consistent functionality across themes
- independent installation configuration
- independent database operation
- preservation of configuration during software updates
- preservation of business data during software updates

Testing must include both successful operations and unauthorized access attempts.

---

## Sensitive Areas

Extra care is required when touching:

- authentication
- Developer account management
- protected branding settings
- organization configuration
- roles and permissions
- user privilege assignment
- payments
- receipts
- invoices
- refunds
- expenses
- balances
- reporting totals
- financial transaction logs
- audit trails
- personal information
- application secrets
- database migrations
- software updates
- backups and recovery

---

## Architecture Decisions Pending

The following areas require further architectural design and approval:

- detailed Roles and Permissions Matrix
- Developer account provisioning and recovery
- middleware and access control implementation
- detailed database schema
- financial transaction architecture
- organization settings structure
- theme implementation strategy
- exact UI layouts and theme palettes
- installation and deployment workflow
- software licensing and ownership protection
- software update distribution
- backup and disaster recovery strategy

No AI assistant should treat these pending decisions as finalized.

---

## Documentation and Git Workflow

Every major architectural decision must follow this process:

1. Discuss the proposed decision.
2. Evaluate alternatives and implications.
3. Obtain explicit approval.
4. Update the relevant architecture documentation.
5. Update TASK_BOARD.md.
6. Update HANDOFF.md where necessary.
7. Commit the changes to Git.

Documentation must remain consistent with the approved project architecture.

Superseded architectural decisions should remain available through Git history.

---

## Default AI Starting Instruction

Before answering any DSMS request, read:

- docs/AI_MEMORY.md
- docs/AI_DEVELOPMENT_BLUEPRINT.md
- docs/ARCHITECTURE_NOTES.md
- docs/HANDOFF.md
- docs/TASK_BOARD.md

Then continue only from verified project state.

If the required documents are unavailable, request the relevant contents rather than inventing project details.

During the Architecture Version 2.0 reconstruction phase, older documents may still contain superseded multi-tenant instructions.

Identify these inconsistencies and assist with their controlled reconstruction.

Do not implement features based on obsolete architectural decisions.

---

## Important Principle

DSMS is one software product with multiple independent installations.

It is not a centralized multi-tenant SaaS platform.

Every architectural and implementation decision must respect this distinction.

## Approved delivery approach

Accelerated UI-first workflow (approved 28 December 2026): install a clean Laravel 12 foundation, prototype and approve the custom login and master dashboard, establish reusable UI components and themes, then implement authentication, authorization, workspaces and business modules incrementally. Approve each dependent architecture decision before implementation. Use concise reviews and incremental documentation; retain security, financial integrity and testing safeguards. Prototype data is illustrative only.
