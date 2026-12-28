# DSMS AI Development Blueprint

Version: 2.0
Status: Active – Architecture Reconstruction
Last Updated: 28 December 2026
Project: DSMS – Driving School Management System

Note: AI sessions should begin with the Master Boot Prompt stored in `docs/AI_PROMPT_LIBRARY.md`.

---

## Project Overview

DSMS is a standalone, configurable, white-label Driving School Management System built with Laravel 12.

It is designed to help driving schools manage their daily operations in real time, including student registration, lesson booking, instructor scheduling, payments, sales, accounting, reporting, and business oversight.

DSMS follows a single-codebase, multiple-independent-installations development model.

Each driving school operates its own installation of DSMS with:

- independent hosting
- independent database
- organization-specific branding
- independent user accounts
- independent operational records
- independent financial records
- organization-specific configuration

All installations share the same underlying application functionality.

The application supports three major workspaces:

- Developer Workspace
- Administration Workspace
- Business Workspace

---

## Architecture Evolution

DSMS was originally designed as a multi-tenant SaaS platform.

Following a major architectural review, the development direction was changed to a standalone white-label application.

Architecture Version 2.0 supersedes the previous multi-tenant architecture.

The following architectural components are no longer required:

- centralized tenant management
- shared multi-tenant database
- tenant_id-based data isolation
- tenant context resolution
- tenant switching
- SaaS support mode
- centralized subscription and package management
- platform-wide tenant reporting

Future AI sessions must not reintroduce these components without explicit architectural approval.

The previous architecture remains available through Git history for reference.

---

## Business Goal

The goal of DSMS is to provide a reliable, real-time operational and financial management system for driving schools.

It should help school owners and managers:

- track transactions as they happen
- monitor sales and income
- manage students and instructors
- manage vehicles and branches
- oversee lesson bookings and schedules
- monitor student attendance and progress
- track driving tests
- monitor debt, payments, and balances
- manage business expenses
- generate business reports
- improve accountability across departments
- make informed business decisions

DSMS should remain suitable for both small driving schools and larger driving school organizations operating multiple branches.

---

## Product Development Strategy

DSMS must be developed as one reusable software product.

The development team maintains a single master codebase from which independent installations can be deployed.

Organization-specific differences should be handled through configuration rather than source code modifications.

The following principles apply:

1. Maintain one master codebase.
2. Avoid organization-specific code forks.
3. Keep business functionality consistent across installations.
4. Separate organization configuration from application logic.
5. Support controlled software updates.
6. Preserve customer data and branding during updates.
7. Introduce new functionality through reusable modules.
8. Avoid unnecessary infrastructure complexity.

The long-term goal is to make DSMS easy to deploy, configure, maintain, and upgrade across multiple independent installations.

---

## Technology Stack

Backend:
Laravel 12

Frontend:
Blade templates

Frontend Styling:
Tailwind CSS, Alpine.js, Lucide Icons, Chart.js, Vite and CSS variables for white-label themes.

Database:
MySQL

Authentication:
Laravel authentication – detailed implementation pending

Roles and Permissions:
Spatie Laravel Permission

Architecture:
Modular Laravel monolith

Version Control:
Git and GitHub

Deployment:
Independent installation per driving school organization

Hosting:
Compatible hosting environments capable of supporting the approved Laravel and MySQL requirements.

Detailed hosting and deployment requirements will be defined separately.

---

## Standalone Application Architecture

Each DSMS installation serves one driving school organization.

An organization may operate multiple branches within its installation.

Core architecture rules:

- each installation has its own database
- each installation has its own application configuration
- each installation has its own users and permissions
- each installation has its own uploaded files
- each installation has its own application secrets
- operational and financial records remain within the installation
- no shared production database exists between independent installations

Tenant resolution is not required.

Operational records do not require tenant_id for multi-tenant isolation.

Branch-level relationships and access restrictions may be introduced where business requirements justify them.

Branch architecture must not be confused with multi-tenancy.

---

## White-Label Architecture

DSMS must support organization-specific branding without requiring changes to the underlying source code.

Protected branding settings include:

- organization name
- organization logo
- selected colour theme

Only an authorized Developer may modify protected branding settings through the application.

The Super Admin, Business Owner, Manager, Sales, and Accounts roles must not be permitted to modify these protected settings.

Branding should be applied consistently across relevant application interfaces, including:

- login pages
- application headers
- navigation areas
- dashboards
- receipts
- invoices
- printable reports
- other organization-branded documents

The detailed branding requirements for each output will be established during UI and document architecture design.

---

## Theme Architecture

DSMS will initially support four predefined colour themes.

Proposed theme identities:

1. Corporate Blue
2. Emerald Green
3. Royal Purple
4. Slate Professional

All themes must share the same:

- application layouts
- navigation structure
- UI components
- business functionality
- access control rules
- validation rules

Themes should control visual presentation without introducing separate business logic.

Theme configuration must be centrally managed within the application.

Only an authorized Developer may change the active theme.

Tailwind CSS is approved. Final colour palettes, accessibility requirements, and theme implementation details will be defined during UI architecture design.

---

## Workspace Structure

DSMS has three major workspaces.

### 1. Developer Workspace

Route prefix:

`/developer`

This workspace is reserved for authorized Developers.

Responsibilities:

- configure organization identity
- upload and manage organization logo
- select application theme
- manage protected branding settings
- manage approved technical configuration
- view installation information
- view application version information
- access authorized technical monitoring information

The Developer Workspace must remain separate from ordinary business administration.

Developer is the highest application authority, with access to all workspaces and modules; live customer access and interventions require legitimate authorized support and audit. Role Preview applies the selected role restrictions and is read-only on live data by default. No role may bypass financial integrity or audit safeguards. Super Admin has no default business workspace access.

### 2. Administration Workspace

Route prefix:

`/super-admin`

This workspace is used by the local Super Admin.

Responsibilities:

- manage local application users
- assign approved business roles
- manage authorized permissions
- manage ordinary business settings
- oversee application administration
- monitor authorized system activity
- review authorized audit information

The Super Admin manages one DSMS installation.

The Super Admin is not a centralized SaaS platform administrator.

The Super Admin must not:

- modify protected Developer-only settings
- assign the Developer role
- elevate users to Developer privileges
- bypass approved financial integrity rules
- disable required audit mechanisms

### 3. Business Workspace

Route prefix:

`/app`

This workspace is used by authorized driving school personnel.

Business-side roles include:

- Business Owner
- Manager
- Sales
- Accounts

Responsibilities:

- daily driving school operations
- student management
- instructor management
- vehicle management
- lesson scheduling
- student progress tracking
- sales and booking management
- financial transactions
- reporting and business oversight

Access to modules and individual actions must be controlled by approved permissions.

---

## Application Roles

DSMS has six approved roles.

### Developer

Responsible for protected installation configuration, branding, themes, and authorized technical administration.

Developer privileges must remain distinct from ordinary business privileges.

### Super Admin

Responsible for local application administration, user management, approved role assignment, and ordinary business configuration.

Super Admin privileges must remain within approved administrative boundaries.

### Business Owner

Responsible for business oversight, financial visibility, performance monitoring, and strategic decision-making.

### Manager

Responsible for coordinating and managing daily driving school operations.

### Sales

Responsible for enquiries, student registration, student conversion, sales, and booking coordination.

### Accounts

Responsible for payments, receipts, invoices, balances, debt tracking, expenses, and financial reporting.

These role descriptions establish responsibilities rather than final permissions.

The detailed Roles and Permissions Matrix must be designed and approved before implementation.

---

## Authorization Architecture

DSMS will use Spatie Laravel Permission for role and permission management.

Authorization must follow the principle of least privilege.

The access control architecture should include:

1. Authentication
2. Workspace-level access control
3. Role and permission authorization
4. Record-level authorization where applicable
5. Business rule enforcement

Middleware controls access to protected application areas.

Permissions and policies control individual actions within those areas.

Business rules protect operational and financial integrity regardless of the user's role.

Roles must not automatically inherit unrestricted privileges from other roles.

Developer-only permissions must be protected against unauthorized assignment or modification.

The detailed middleware structure, permission naming conventions, policy design, and account provisioning process will be established separately.

---

## Core Functional Modules

### Foundation and Administration

- Authentication
- User management
- Roles and permissions
- Developer Workspace
- Administration Workspace
- Business Workspace
- Organization configuration
- Branding management
- Theme management
- Business settings
- Audit logs

### Driving School Operations

- Dashboard
- Student management
- Instructor management
- Vehicle management
- Branch management
- Lesson management
- Lesson scheduling
- Lesson attendance
- Driving test management
- Student progress tracking
- Document management

### Commercial and Financial

- Sales management
- Booking management
- Payment collection and recording
- Receipt generation
- Invoice generation
- Outstanding balances
- Debt tracking
- Expense management
- Refund and reversal management
- Income reports
- Accounts summary
- Real-time transaction logs

### Reporting and Business Oversight

- Daily sales report
- Student registration report
- Payment report
- Outstanding debt report
- Expense report
- Instructor activity report
- Vehicle activity report
- Lesson report
- Student progress report
- Business performance dashboard
- Financial summaries
- Audit reports

### Technical and Deployment Management

- Installation configuration
- Application version information
- Backup and recovery strategy
- Software update strategy
- Authorized technical monitoring

The detailed scope and priority of each module must be established before implementation.

Listing a module in this blueprint does not mean its implementation details have been finalized.

---

## Module Architecture

DSMS will follow a modular monolith architecture.

The application should maintain clear separation between business domains without introducing unnecessary microservices.

Recommended architectural direction:

- controllers grouped by business domain
- models with clearly defined responsibilities
- services for complex business operations
- policies for authorization
- form requests for validation
- reusable UI components
- centralized application configuration
- database transactions for related operations

Business logic should not be unnecessarily duplicated across controllers, views, or modules.

Additional architectural patterns may be introduced when justified by actual complexity.

---

## Real-Time Transaction Goal

A key architectural goal of DSMS is real-time transaction visibility.

Whenever money is received, a booking is made, a student is registered, or a lesson is scheduled, the relevant records must be updated as part of the approved business transaction.

Management should be able to see the latest committed business state without unnecessary delay.

Core requirements:

- reliable transaction recording
- immediate availability of committed business records
- consistent related records
- accurate balances
- reliable reporting totals
- protection against duplicate financial transactions

Real-time business visibility does not automatically require WebSockets or other real-time messaging infrastructure.

The simplest reliable implementation should be preferred.

Background processing may be used for non-critical activities where it does not compromise business transaction integrity.

---

## Financial Integrity Rules

Financial accuracy is a critical requirement of DSMS.

The following principles must be enforced:

1. Financial transactions must be explicitly recorded.

2. Payments and receipts must be traceable.

3. Related financial operations must use database transactions where appropriate.

4. Finalized financial records must be protected against unauthorized modification.

5. Silent modification or deletion of finalized financial records must be avoided.

6. Financial corrections must follow approved reversal, refund, or cancellation workflows.

7. Outstanding balances must reconcile with source transactions.

8. Dashboard and report totals must reconcile with source records.

9. Critical financial actions must be auditable.

10. Financial integrity rules must apply regardless of user role.

11. Duplicate financial transaction processing must be prevented.

12. Financial calculations must use appropriate fixed-precision monetary representations.

Detailed financial transaction architecture must be designed and approved before implementation.

---

## Audit Trail Architecture

DSMS must maintain reliable records of critical application activities.

Audit coverage should include:

- user account creation and modification
- role and permission changes
- Developer account activity
- organization branding changes
- technical configuration changes
- financial transactions
- financial corrections
- sensitive record modifications
- critical administrative actions

Audit records should identify relevant information such as:

- responsible user
- action performed
- affected record
- date and time
- relevant previous and updated values where appropriate

Audit records must be protected against unauthorized modification and deletion.

Sensitive information, credentials, and application secrets must not be unnecessarily exposed in audit logs.

The detailed audit structure, retention policy, and access rules will be designed separately.

---

## Recommended Initial Database Thinking

The following is a preliminary list of likely database tables.

### Foundation and Configuration

- users
- roles
- permissions
- organization_settings
- branding_settings
- business_settings
- audit_logs

### Driving School Operations

- students
- instructors
- vehicles
- branches
- lessons
- schedules
- lesson_attendance
- student_progress
- driving_tests
- documents

### Commercial and Financial

- enquiries
- sales
- bookings
- payments
- receipts
- invoices
- expenses
- refunds
- transaction_logs

Additional supporting tables and relationship tables will be introduced where required.

This list is conceptual and must not be treated as an approved database schema.

The detailed database design must establish:

- table responsibilities
- column definitions
- primary keys
- foreign keys
- relationships
- unique constraints
- indexes
- financial data types
- record lifecycle rules
- deletion and archival rules
- branch relationships
- audit requirements

There is no requirement for a centralized tenants table or tenant_id-based data isolation.

---

## Organization Configuration Architecture

Organization-specific configuration must remain separate from the application source code.

Configuration should distinguish between:

### Protected Developer Configuration

- organization name
- organization logo
- active theme
- approved installation configuration

### Ordinary Business Configuration

Potential settings include:

- organization address
- contact telephone
- contact email
- business operating hours
- currency
- time zone
- receipt numbering preferences
- invoice numbering preferences
- lesson configuration
- other operational preferences

Ordinary business settings may be managed by appropriately authorized users.

The detailed settings structure, storage model, and permission boundaries must be approved before implementation.

---

## Installation and Deployment Strategy

Each driving school must receive an independent DSMS installation.

The installation process should eventually support:

- application deployment
- environment configuration
- database configuration
- database migrations
- secure application key generation
- initial Developer account provisioning
- initial Super Admin account provisioning
- organization branding configuration
- application readiness verification

Installation-specific credentials must not be committed to Git.

A universal hardcoded Developer password must not be used across installations.

The installation process must be documented and repeatable.

The detailed deployment workflow, hosting requirements, and account provisioning mechanism remain pending architectural decisions.

---

## Software Update Strategy

DSMS must support controlled updates from the master codebase to independently deployed installations.

Software updates should preserve:

- organization branding
- organization configuration
- user accounts
- uploaded files
- operational records
- financial records
- application secrets

The update process should include:

- version identification
- release documentation
- compatibility checks
- database migration planning
- backup procedures
- deployment verification
- rollback or recovery planning

Organization-specific branding must not require maintaining separate source code branches for individual customers.

The detailed software distribution and update mechanism must be designed separately.

---

## Software Ownership and Licensing

DSMS is intended to remain a reusable software product maintained by its development team.

The commercial ownership and licensing model must be defined separately.

Potential areas requiring decisions include:

- software licensing terms
- installation authorization
- customer usage rights
- source code access
- technical support arrangements
- software update entitlement
- license renewal arrangements where applicable

Application-level Developer restrictions do not guarantee protection against individuals with unrestricted access to the hosting environment, database, or source code.

No licensing or ownership protection mechanism should be implemented without an approved architecture and commercial agreement.

---

## Security Architecture

Security must be considered throughout development.

Core security requirements include:

- secure authentication
- server-side authorization
- least-privilege access
- protected Developer privileges
- secure account provisioning
- secure password recovery
- input validation
- protection against common web vulnerabilities
- secure file uploads
- secure application configuration
- protection of personal and financial information
- reliable audit trails
- secure deployment practices
- appropriate backup and recovery procedures

Hiding a navigation item or interface button must never be considered sufficient authorization.

All sensitive actions must be protected at the server level.

---

## Development Rules

1. Architecture must be agreed before implementation.

2. Do not remove working code unless necessary.

3. Make small, safe, incremental changes.

4. Maintain one reusable master codebase.

5. Avoid organization-specific source code forks.

6. Protect Developer-only configuration.

7. Preserve financial integrity.

8. Keep code readable and maintainable.

9. Maintain clear module boundaries.

10. Document architectural decisions in ARCHITECTURE_NOTES.md.

11. Update HANDOFF.md and TASK_BOARD.md after major development sessions.

12. Prefer consultant-style AI collaboration over blind code generation.

13. Explain assumptions and implementation risks clearly.

14. Do not reintroduce superseded multi-tenant architecture.

15. Obtain explicit approval before major architectural changes.

16. Test relevant functionality before marking a task complete.

---

## Testing Strategy

Testing must cover both functionality and security.

Applicable module tests should include:

- Create
- Edit
- View
- Delete or archive
- Data validation
- Authentication
- Role-based access
- Action-level authorization
- Unauthorized access prevention
- Cross-module interactions
- Audit trail accuracy

Financial testing must include:

- payment accuracy
- receipt accuracy
- invoice accuracy
- balance calculations
- duplicate transaction prevention
- refunds and reversals
- transaction consistency
- reporting reconciliation

White-label testing must include:

- organization name configuration
- organization logo management
- theme selection
- Developer-only branding protection
- consistent functionality across themes
- consistent branding across relevant outputs

Deployment testing must include:

- independent installation setup
- database initialization
- secure account provisioning
- configuration preservation
- software update verification
- backup and recovery verification

Testing requirements must be defined before implementing sensitive modules.

---

## Recommended Development Roadmap

### Phase 1 – Project Foundation

- Define project identity
- Establish technology direction
- Establish Git workflow
- Establish AI collaboration documentation
- Establish architectural decision process

Status:
Completed under the original project foundation.

### Phase 2 – Architecture V2.0 Reconstruction

- Reconstruct AI_MEMORY.md
- Reconstruct AI_DEVELOPMENT_BLUEPRINT.md
- Reconstruct ARCHITECTURE_NOTES.md
- Reconstruct TASK_BOARD.md
- Reconstruct HANDOFF.md
- Update AI_PROMPT_LIBRARY.md
- Update ReadMeFirst.md
- Update README.md
- Update WORKFLOW_TEST_PROMPT.md

Status:
In Progress

### Phase 3 – Authorization Architecture

- Design Roles and Permissions Matrix
- Define workspace access rules
- Define permission naming conventions
- Define Developer privilege boundaries
- Define account provisioning rules
- Design middleware and authorization architecture

### Phase 4 – Database Architecture

- Define business entities
- Define table relationships
- Define branch architecture
- Design financial transaction structure
- Design audit trail structure
- Define database constraints
- Finalize database schema

### Phase 5 – Installation and Branding Architecture

- Design installation workflow
- Design organization settings
- Design protected branding configuration
- Implement approved frontend stack and approve interface prototypes
- Design theme architecture
- Define deployment requirements

### Phase 6 – Core Application Implementation

- Configure authentication
- Implement approved database migrations
- Implement roles and permissions
- Implement middleware and policies
- Implement workspace layouts
- Implement user management
- Implement organization settings
- Implement branding and themes

### Phase 7 – Driving School Operations

- Student management
- Instructor management
- Vehicle management
- Branch management
- Lesson management
- Scheduling
- Attendance
- Student progress
- Driving test management

### Phase 8 – Commercial and Financial System

- Enquiries and sales
- Bookings
- Payments
- Receipts
- Invoices
- Outstanding balances
- Expenses
- Refunds and reversals
- Financial transaction logs

### Phase 9 – Reporting and Business Oversight

- Operational dashboards
- Financial dashboards
- Business reports
- Performance analytics
- Audit reporting

### Phase 10 – Deployment, Updates and Hardening

- Production deployment procedures
- Software release management
- Update distribution
- Backup and recovery
- Security hardening
- Performance optimization
- Licensing implementation where approved

The roadmap establishes the recommended development sequence.

TASK_BOARD.md remains the authoritative record of task status and implementation progress.

Architecture and security requirements must be finalized before implementing the relevant components.

Security, testing, and backup considerations must be addressed throughout development rather than postponed until the final phase.

---

## Team Workflow

### When Starting or Resuming Work

1. Pull the latest approved code and documentation from GitHub.

2. Read ReadMeFirst.md.

3. Read AI_MEMORY.md.

4. Read AI_DEVELOPMENT_BLUEPRINT.md.

5. Read ARCHITECTURE_NOTES.md.

6. Read HANDOFF.md.

7. Read TASK_BOARD.md.

8. Confirm the current project phase.

9. Continue from the next verified task.

### When Completing a Major Task

1. Verify the completed work.

2. Perform applicable testing.

3. Record architectural decisions where necessary.

4. Update TASK_BOARD.md.

5. Update HANDOFF.md where necessary.

6. Review the Git changes.

7. Commit the related code and documentation.

8. Push the approved changes to GitHub.

### When Making Architectural Decisions

1. Discuss the proposed architecture.

2. Evaluate alternatives.

3. Identify risks and dependencies.

4. Obtain explicit approval.

5. Update ARCHITECTURE_NOTES.md.

6. Update other affected documents.

7. Update TASK_BOARD.md.

8. Commit the approved changes.

---

## Architecture Decision Status

### Confirmed

- Laravel 12
- MySQL
- Blade frontend
- Modular monolith architecture
- Standalone white-label application
- Single reusable master codebase
- Independent installation per organization
- Independent database per installation
- Spatie Laravel Permission
- Developer role
- Local Super Admin role
- Four business roles
- Three application workspaces
- Developer-only protected branding
- Four predefined colour themes
- Real-time transaction philosophy
- Financial integrity and auditability

### Pending Detailed Design

- Roles and Permissions Matrix
- Permission naming conventions
- Middleware and policy implementation
- Developer account provisioning and recovery
- Authentication implementation
- Detailed database schema
- Branch architecture
- Financial transaction architecture
- Audit trail implementation
- Organization settings structure
- Exact UI layouts and theme palettes
- Theme implementation
- Hosting requirements
- Installation workflow
- Software licensing
- Software update distribution
- Backup and recovery strategy

### Superseded

- Multi-tenant SaaS architecture
- Shared tenant database
- Centralized tenants table
- tenant_id-based data isolation
- Tenant context resolver
- Tenant switching
- Centralized tenant management
- SaaS support mode
- Centralized subscription and package management

Superseded decisions must not be implemented unless formally reconsidered and approved.

---

## AI Collaboration Rules

AI assistants working on DSMS must operate as senior technical consultants.

AI assistants must:

- work from verified project state
- respect approved architectural decisions
- distinguish confirmed decisions from proposals
- explain reasoning before major changes
- identify risks and dependencies
- propose minimal safe changes
- work incrementally
- avoid premature implementation
- preserve the reusable codebase
- protect financial integrity
- protect Developer-only configuration
- recommend documentation updates
- recommend Task Board updates
- suggest meaningful Git commit messages

AI assistants must not invent project requirements or assume that pending architectural decisions have already been approved.

---

## AI Prompt Starter

The complete Master Boot Prompt is maintained in:

`docs/AI_PROMPT_LIBRARY.md`

The following may be used as a short session starter:

"You are the Technical Architect and Senior Laravel Consultant for DSMS, a Laravel 12 standalone, configurable, white-label Driving School Management System.

DSMS maintains one reusable master codebase with independent installations and databases for individual driving school organizations.

Rules:

- operate in consultant mode
- respect Architecture Version 2.0
- do not reintroduce multi-tenancy
- protect Developer-only configuration
- preserve financial integrity
- maintain one reusable codebase
- do not remove working code unnecessarily
- make minimal safe changes
- work from documented project state
- explain reasoning clearly
- obtain approval before major architectural decisions
- do not jump into production code prematurely

Always read:

docs/AI_MEMORY.md
docs/AI_DEVELOPMENT_BLUEPRINT.md
docs/ARCHITECTURE_NOTES.md
docs/HANDOFF.md
docs/TASK_BOARD.md

Continue from the next verified task.

If the required documents are unavailable, request their contents.

During Architecture V2.0 reconstruction, identify and resolve conflicting legacy documentation before implementation."

---

## Important Principle

DSMS is one reusable software product with multiple independent installations.

Customization must be achieved through controlled configuration rather than separate codebases.

Architecture must remain simple, secure, maintainable, and commercially practical.

## Approved delivery approach

Accelerated UI-first workflow (approved 28 December 2026): install a clean Laravel 12 foundation, prototype and approve the custom login and master dashboard, establish reusable UI components and themes, then implement authentication, authorization, workspaces and business modules incrementally. Approve each dependent architecture decision before implementation. Use concise reviews and incremental documentation; retain security, financial integrity and testing safeguards. Prototype data is illustrative only.
