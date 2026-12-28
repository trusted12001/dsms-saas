# DSMS – Read Me First

Version: 2.0
Status: Active
Last Updated: 28 December 2026
Project: DSMS – Driving School Management System

---

## Purpose

This document is the official starting point for developers and AI assistants working on DSMS.

DSMS uses an accelerated UI-first, AI-assisted MVP development methodology with concise reviews and incremental documentation.

Every developer and AI assistant must understand the approved architecture, current development phase, relevant business requirements, and outstanding tasks before making changes.

This document explains how to:

- understand the project
- establish the correct development context
- identify the next verified task
- collaborate with AI safely
- protect the approved architecture
- implement changes incrementally
- test and verify work
- maintain project documentation
- collaborate through Git
- hand over work to another developer

Read this document before beginning any significant DSMS development activity.

---

## Step 1 — Understand What DSMS Is

DSMS stands for Driving School Management System.

It is a standalone, configurable, white-label business management application designed for driving schools.

The application is intended to support:

- student management
- instructor management
- vehicle management
- branch management
- lesson scheduling
- lesson attendance
- student progress
- driving tests
- enquiries
- sales
- bookings
- payments
- receipts
- invoices
- expenses
- operational reporting
- financial reporting
- business administration

Detailed feature requirements and implementation scope must follow the approved project documentation.

### Approved Architecture

DSMS operates under Architecture Version 2.0.

The approved architectural direction is:

- Laravel 12
- MySQL
- Blade templates
- modular Laravel monolith
- Spatie Laravel Permission
- one reusable master codebase
- independent installation per driving school
- independent database per installation
- configurable white-label branding
- Developer-only protected configuration

Each driving school operates its own DSMS installation with its own application configuration, database, users, business records, uploaded files, and application secrets.

DSMS is not a centralized multi-tenant SaaS platform.

The previous multi-tenant architecture has been superseded.

---

## Step 2 — Verify the Repository State

Before starting work, establish the current repository state.

For an existing local repository, review:

    git status
    git branch --show-current
    git remote -v
    git log -5 --oneline

Confirm:

- the current branch
- the configured remote repository
- whether local changes exist
- whether local commits are awaiting publication
- whether another developer's changes need to be retrieved
- whether the repository is ready for the intended task

When the working tree is clean and the appropriate branch has been confirmed, retrieve the latest changes where necessary.

For example, when working directly on main:

    git pull --ff-only origin main

Do not assume that a clean working tree means all intended documentation or implementation changes have been completed.

Do not discard another developer's work.

If unexpected changes, merge conflicts, or repository inconsistencies exist, investigate them before proceeding.

Never use destructive Git commands merely to obtain a clean working tree.

---

## Step 3 — Read the Project Documentation

Read the following documents in order before beginning significant development work.

### 1. AI_MEMORY.md

Location:

`docs/AI_MEMORY.md`

Purpose:

- essential project context
- project identity
- approved architectural direction
- business objectives
- important development principles
- AI collaboration rules

This document explains what DSMS is and the principles that must be preserved.

### 2. AI_DEVELOPMENT_BLUEPRINT.md

Location:

`docs/AI_DEVELOPMENT_BLUEPRINT.md`

Purpose:

- development strategy
- architectural structure
- module organization
- development methodology
- technical direction
- implementation roadmap

This document explains how DSMS should be developed.

### 3. ARCHITECTURE_NOTES.md

Location:

`docs/ARCHITECTURE_NOTES.md`

Purpose:

- approved architectural decisions
- reasons for architectural decisions
- architectural constraints
- pending decisions
- superseded decisions

This document is the authoritative architectural decision log.

### 4. TASK_BOARD.md

Location:

`docs/TASK_BOARD.md`

Purpose:

- development phases
- task identifiers
- task priorities
- completed tasks
- current tasks
- outstanding tasks
- dependencies
- blockers

This document is the authoritative task tracker.

### 5. HANDOFF.md

Location:

`docs/HANDOFF.md`

Purpose:

- current development position
- recent work
- approved decisions
- outstanding issues
- repository information
- recommended next task
- continuation instructions

This document explains where development stopped and how to continue.

### 6. AI_PROMPT_LIBRARY.md

Location:

`docs/AI_PROMPT_LIBRARY.md`

Purpose:

- Master Boot Prompt
- Quick Boot Prompt
- specialized development prompts
- AI collaboration procedures
- AI development safeguards

Use this document when preparing AI-assisted development sessions.

### 7. WORKFLOW_TEST_PROMPT.md

Location:

`docs/WORKFLOW_TEST_PROMPT.md`

Purpose:

- validate AI understanding
- identify architectural misunderstandings
- verify project continuity
- detect conflicting instructions

Use this document when formally validating an AI assistant's understanding of DSMS.

### 8. README.md

Location:

`README.md`

Purpose:

- general project introduction
- product overview
- technical summary
- repository orientation
- developer entry point

Review this document when joining the project or preparing repository-level documentation.

---

## Step 4 — Understand Documentation Authority

Each project document has a specific responsibility.

| Document                    | Responsibility                         |
| --------------------------- | -------------------------------------- |
| ReadMeFirst.md              | Developer and AI onboarding            |
| AI_MEMORY.md                | Essential project context              |
| AI_DEVELOPMENT_BLUEPRINT.md | Development strategy                   |
| ARCHITECTURE_NOTES.md       | Approved architectural decisions       |
| TASK_BOARD.md               | Task status and development priorities |
| HANDOFF.md                  | Current development position           |
| AI_PROMPT_LIBRARY.md        | Reusable AI collaboration instructions |
| WORKFLOW_TEST_PROMPT.md     | AI workflow validation                 |
| README.md                   | General project introduction           |

Do not treat all documents as interchangeable.

If documents contain conflicting information:

1. Identify the conflict.
2. Review the relevant approved architectural decisions.
3. Establish which information is current.
4. Identify the affected documents.
5. Request clarification where necessary.
6. Correct the inconsistency after approval.

Do not silently resolve significant architectural conflicts.

During Architecture Version 2.0 reconstruction, legacy references to multi-tenancy must be identified and treated as superseded unless they are explicitly retained as historical information.

Do not reintroduce obsolete architectural decisions.

---

## Step 5 — Identify the Current Development Task

Review:

- docs/TASK_BOARD.md
- docs/HANDOFF.md
- relevant sections of docs/ARCHITECTURE_NOTES.md

Establish:

- current architecture version
- current development phase
- current task identifier
- task objective
- approved requirements
- relevant architectural decisions
- outstanding dependencies
- existing implementation state
- expected completion criteria

Distinguish between:

- approved architectural decisions
- proposed architectural decisions
- prepared documentation drafts
- verified repository changes
- completed implementation
- tested functionality

An approved design does not mean that the corresponding feature has been implemented.

A prepared document does not mean that it has been saved, committed, or published.

A clean Git working tree does not prove that all intended changes were made.

Work on one verified task at a time unless parallel development has been explicitly coordinated.

Do not proceed with a blocked task until its dependencies have been resolved.

---

## Step 6 — Respect the Application Architecture

Before changing code, understand the relevant architectural boundaries.

### Application Workspaces

DSMS contains three application workspaces.

| Workspace      | Route prefix | Primary purpose                    |
| -------------- | ------------ | ---------------------------------- |
| Developer      | /developer   | Protected technical configuration  |
| Administration | /super-admin | Local application administration   |
| Business       | /app         | Driving school business operations |

Detailed workspace permissions must follow the approved authorization architecture.

### Application Roles

DSMS has six approved application roles:

- Developer
- Super Admin
- Business Owner
- Manager
- Sales
- Accounts

The existence of a role does not automatically authorize every action within the application.

Detailed permissions must follow the approved Roles and Permissions Matrix.

Developer is the highest application authority, with access to all workspaces and modules; live customer access and interventions require legitimate authorized support and audit. Role Preview applies the selected role restrictions and is read-only on live data by default. No role may bypass financial integrity or audit safeguards. Super Admin has no default business workspace access.

### Installation Boundaries

Each driving school operates an independent installation.

Do not introduce:

- centralized tenant management
- shared multi-tenant databases
- tenant_id-based installation isolation
- tenant resolution middleware
- tenant switching
- centralized tenant support mode

Branches within a driving school are business entities, not separate tenants.

Branch-level access restrictions must follow approved business and authorization requirements.

### Module Boundaries

Before modifying a module:

- understand its responsibilities
- identify related modules
- understand relevant data relationships
- identify business rules
- review authorization requirements
- review financial implications
- review reporting implications
- identify regression risks

Avoid unnecessary duplication and uncontrolled dependencies between modules.

---

## Step 7 — Protect White-Label Configuration

DSMS is designed as one reusable software product with independently configurable installations.

Protected branding includes:

- organization name
- organization logo
- selected colour theme

Only authorized Developers may modify these protected settings through the application.

Super Admin and ordinary business roles must not be permitted to modify Developer-only branding.

Super Admin must not be permitted to assign Developer privileges.

The four approved initial theme options are:

1. Corporate Blue
2. Emerald Green
3. Royal Purple
4. Slate Professional

All themes must share the same application functionality, layouts, navigation, and reusable components.

Detailed colour palettes and theme implementation mechanisms remain subject to architectural approval.

Tailwind CSS is approved; use the frontend stack in ARCHITECTURE_NOTES.md.

Prefer configuration-driven customization over organization-specific source code changes.

Preserve installation-specific configuration during software updates.

Application-level authorization cannot prevent an unrestricted server or database administrator from bypassing application controls.

Software ownership and licensing must be addressed separately.

---

## Step 8 — Protect Business and Financial Integrity

DSMS is a business-critical application.

Business and financial records must remain accurate, consistent, and traceable.

Before changing any feature, consider its impact on:

- student records
- lesson bookings
- lesson attendance
- sales
- payments
- receipts
- invoices
- outstanding balances
- expenses
- refunds
- financial reports
- audit records

Where applicable:

- use database transactions
- use appropriate fixed-precision monetary representations
- prevent duplicate financial processing
- enforce approved business rules
- validate user input
- preserve transaction traceability
- maintain appropriate audit records
- protect finalized financial records

Finalized financial records must not be silently modified or deleted.

Corrections must follow approved cancellation, reversal, refund, or adjustment procedures.

Financial integrity rules apply regardless of user role.

Committed transactions must be reflected in relevant business views without unnecessary delay.

Do not introduce financial calculations or workflows that have not been reviewed and approved.

---

## Step 9 — Start AI Sessions Correctly

DSMS uses AI as a technical development collaborator.

Before starting a new AI development session, load the Master Boot Prompt from:

`docs/AI_PROMPT_LIBRARY.md`

The Master Boot Prompt establishes:

- project identity
- approved architecture
- technical direction
- application roles
- workspace boundaries
- development rules
- financial safeguards
- documentation requirements
- AI collaboration expectations

For routine sessions, the Quick Boot Prompt may be used when the current project documentation is available.

### Starting a New AI Session

1. Load the appropriate boot prompt.
2. Provide access to the required project documentation.
3. Confirm the current architecture version.
4. Confirm the current development phase.
5. Confirm the current Task Board task.
6. Identify relevant approved decisions.
7. Provide relevant files or implementation details.
8. Select an appropriate specialized prompt.
9. Explain the specific task.
10. Request a step-by-step response.

If the AI assistant cannot access required files, provide their contents.

Do not assume that an AI assistant remembers previous development sessions accurately.

Do not allow the AI assistant to claim that files have been inspected when they are unavailable.

The current repository documentation takes precedence over outdated AI conversation context.

### Suggested Session Startup Instruction

After loading the Master Boot Prompt, use the following instruction:

> Review the current DSMS project documentation.
>
> Confirm the approved architecture version, current development phase, current task, relevant architectural decisions, and outstanding dependencies.
>
> Identify any missing information or conflicting instructions.
>
> Do not generate production code until the current task and applicable design requirements have been confirmed.
>
> Continue in consultant mode from the verified project state.

---

## Step 10 — Use AI in Consultant Mode

AI should behave like a senior technical consultant rather than an uncontrolled code generator.

When working with AI:

- explain the exact problem
- provide relevant project context
- provide existing code where necessary
- identify the intended business outcome
- request architectural reasoning
- request minimal safe changes
- identify affected files
- review risks and dependencies
- review alternative approaches
- approve significant decisions before implementation

AI assistants must distinguish:

- confirmed facts
- approved decisions
- recommendations
- assumptions
- unresolved questions

Do not allow AI to:

- invent undocumented project requirements
- introduce obsolete multi-tenant architecture
- remove working code unnecessarily
- introduce unapproved dependencies
- bypass authorization
- bypass financial integrity rules
- expose application secrets
- make uncontrolled structural changes
- claim unverified work has been completed

Use the specialized prompts in AI_PROMPT_LIBRARY.md for feature design, database design, authorization, financial architecture, branding, debugging, testing, deployment, and other development activities.

---

## Step 11 — Follow Accelerated UI-First Development

Significant architectural decisions must be discussed and approved before production implementation.

Use concise reviews and resolve decisions before dependent production implementation. Clean Laravel scaffolding and non-production login and master dashboard prototypes may precede detailed domain design.

The recommended decision process is:

1. Identify the problem.
2. Establish the business requirements.
3. Review existing architectural decisions.
4. Evaluate available alternatives.
5. Identify risks and trade-offs.
6. Recommend an approach.
7. Obtain approval.
8. Record the approved decision.
9. Update affected documentation.
10. Update relevant Task Board tasks.
11. Proceed to implementation when dependencies are satisfied.

Approved architectural decisions must be recorded in:

`docs/ARCHITECTURE_NOTES.md`

Do not treat an AI recommendation as an approved architectural decision.

Do not create production migrations, authorization structures, or business modules before their applicable design requirements have been approved.

During architecture reconstruction, focus on documentation and architectural consistency rather than production feature implementation.

---

## Step 12 — Implement Changes Incrementally

Once the relevant design has been approved, implement changes in controlled steps.

Before implementation:

- inspect the existing implementation
- identify affected files
- confirm required dependencies
- identify database implications
- identify authorization implications
- identify financial implications
- identify testing requirements

After approval of the relevant UI prototype and applicable architecture dependencies, a typical production implementation sequence may include:

1. Database migrations.
2. Models and relationships.
3. Permissions and policies.
4. Form Requests and validation.
5. Domain services.
6. Controllers.
7. Routes and middleware.
8. Blade views and components.
9. Automated tests.
10. Documentation.

Adapt this sequence to the approved feature design.

Do not create unnecessary files or database structures merely to follow a generic implementation sequence.

After each significant implementation step:

- review the changes
- verify expected behaviour
- identify unexpected effects
- correct confirmed problems
- proceed only when the current step is sufficiently verified

Prefer minimal, maintainable changes.

Preserve existing working functionality.

---

## Step 13 — Test Properly

Every significant implementation change must be tested.

Testing should cover applicable areas including:

### Functional Testing

- create
- view
- edit
- archive or delete where permitted
- search
- filtering
- validation
- business workflows
- edge cases

### Authorization Testing

- authentication
- workspace access
- role-based access
- action-level permissions
- record-level permissions
- unauthorized direct route access
- privilege escalation prevention
- Developer-only configuration protection

### Financial Testing

- payment accuracy
- receipt accuracy
- invoice accuracy
- outstanding balances
- expense calculations
- duplicate prevention
- transaction rollback
- approved correction procedures
- financial reporting accuracy

### Integration Testing

- relationships between modules
- data consistency
- committed transaction visibility
- reporting correctness
- audit logging

### White-Label Testing

- organization name
- organization logo
- theme selection
- protected configuration
- independent installation boundaries
- preservation of configuration during updates

### Regression Testing

Confirm that existing functionality continues to work after changes.

Only perform tests relevant to the current task and its potential impact.

Do not claim that tests have passed without verified results.

Use the Testing Prompt from AI_PROMPT_LIBRARY.md when preparing detailed test cases.

---

## Step 14 — Protect Security and Application Data

Security must be considered throughout development.

Always protect:

- application credentials
- database credentials
- application keys
- authentication tokens
- sensitive configuration
- personal information
- financial records
- uploaded documents

Do not commit:

- production environment files
- application secrets
- database passwords
- private credentials
- sensitive production data

Enforce authorization on the server side.

Hiding a button or navigation item does not replace authorization.

Validate uploaded files and user input.

Do not recommend destructive database commands without understanding their impact and obtaining appropriate approval.

Use suitable backups and recovery safeguards before performing operations that may affect important data.

Do not use production data unnecessarily for development or testing.

Do not claim that the application is secure without appropriate verification.

---

## Step 15 — Update Project Documentation

After meaningful approved work, update the relevant project documentation.

### TASK_BOARD.md

Update when:

- a task begins
- task progress changes
- a task becomes blocked
- a dependency is resolved
- a task is completed
- the next task changes

Do not mark tasks as completed without satisfying their completion requirements.

### HANDOFF.md

Update when:

- significant development work is completed
- the current development position changes
- an architectural decision affects continuation
- a development session ends with outstanding work
- another developer needs to continue the task

### ARCHITECTURE_NOTES.md

Update when:

- an architectural decision is approved
- an existing decision is revised
- an architectural decision is superseded
- an architectural constraint changes

### AI_MEMORY.md

Update when essential project context changes.

### AI_DEVELOPMENT_BLUEPRINT.md

Update when the approved development strategy or architectural direction changes.

### AI_PROMPT_LIBRARY.md

Update when AI collaboration instructions or specialized prompts require revision.

### ReadMeFirst.md

Update when developer onboarding or project collaboration procedures change.

### WORKFLOW_TEST_PROMPT.md

Update when AI workflow validation requirements change.

### README.md

Update when the general project description, technical overview, or repository guidance changes.

Preserve valid existing documentation.

Do not remove unrelated sections unnecessarily.

When replacing a complete section, identify its exact boundaries.

When replacing an entire document, review the replacement before saving.

---

## Step 16 — Review, Commit, and Synchronize

After completing and verifying a task, review the repository changes.

Recommended commands:

    git status
    git diff
    git diff --cached

Confirm:

- intended files have changed
- unrelated files have not been modified
- important documentation has not been accidentally removed
- no sensitive information has been included
- Task Board and Handoff updates are consistent
- required tests have been performed

Stage only the relevant files.

Example:

    git add docs/TASK_BOARD.md docs/HANDOFF.md

Review staged changes:

    git diff --cached --stat
    git diff --cached

Create a meaningful commit message.

Example:

    git commit -m "docs(planning): update task progress and development handoff"

Synchronize with the appropriate remote branch after review.

For work approved for main:

    git push origin main

Verify the resulting repository state:

    git status
    git log -1 --oneline

Do not claim that a commit or push succeeded without verified output.

Do not force push or discard another developer's changes without explicit approval and a clear recovery plan.

The final branching and release management strategy must follow the approved project collaboration requirements.

---

## Step 17 — Prepare a Development Handoff

At the end of a significant development session, update HANDOFF.md where required.

A useful handoff should establish:

- current architecture version
- current development phase
- current task
- work completed
- approved decisions
- files changed
- testing performed
- verification results
- outstanding blockers
- repository status
- next recommended task
- safe continuation instructions

The next developer should be able to continue without guessing what happened in the previous session.

Do not describe proposed or unverified work as completed.

Use the Development Handoff Prompt from AI_PROMPT_LIBRARY.md when preparing a detailed handoff.

---

## Step 18 — Validate AI Understanding

When introducing a new AI assistant, resuming after a significant development break, or following a major architectural change, validate the AI assistant's understanding.

Use:

`docs/WORKFLOW_TEST_PROMPT.md`

The validation should confirm understanding of:

- project identity
- approved architecture version
- standalone deployment model
- independent database model
- reusable master codebase
- application workspaces
- application roles
- Developer-only protected configuration
- financial integrity principles
- current development phase
- next verified task
- outstanding architectural decisions
- documentation workflow
- Git collaboration workflow
- superseded architectural decisions

The AI assistant must identify missing documentation and conflicting instructions.

Do not assign production implementation work to an AI assistant that has not established the required project context.

Formal Architecture Version 2.0 workflow validation must be completed before declaring the reconstruction phase complete.

---

## Step 19 — Understand the Development Roadmap

DSMS development follows a structured roadmap.

The major development phases are:

1. Project Foundation.
2. Architecture Version 2.0 Reconstruction.
3. Authorization Architecture.
4. Database Architecture.
5. Installation and Branding Architecture.
6. Authentication and Core Implementation.
7. Business Operations Modules.
8. Financial System.
9. Reporting and Analytics.
10. Deployment, Updates, and Security.

The roadmap establishes the overall development direction.

Detailed task identifiers, dependencies, statuses, and completion requirements are maintained in:

`docs/TASK_BOARD.md`

Do not assume that a phase has been completed simply because it appears in the roadmap.

Resolve architectural dependencies before beginning the implementation activities that depend on them.

Security, financial integrity, testing, and documentation must be considered throughout all development phases.

---

## Step 20 — Developer Startup Checklist

Before beginning a development task:

- [ ] Read ReadMeFirst.md.
- [ ] Verify the repository state.
- [ ] Retrieve relevant repository updates.
- [ ] Read the required project documentation.
- [ ] Confirm the approved architecture version.
- [ ] Confirm the current development phase.
- [ ] Identify the current Task Board task.
- [ ] Review relevant architectural decisions.
- [ ] Review outstanding dependencies.
- [ ] Inspect relevant existing implementation.
- [ ] Load the appropriate AI boot prompt.
- [ ] Select a specialized prompt where required.
- [ ] Confirm the intended outcome.
- [ ] Confirm applicable completion requirements.

Do not proceed until the relevant prerequisites are satisfied.

---

## Step 21 — Developer Completion Checklist

Before considering a significant development task complete:

- [ ] Approved requirements have been satisfied.
- [ ] Applicable architectural decisions have been respected.
- [ ] Intended changes have been reviewed.
- [ ] Authorization requirements have been verified where applicable.
- [ ] Financial integrity has been verified where applicable.
- [ ] Required tests have been performed.
- [ ] Existing functionality has been preserved.
- [ ] Relevant documentation has been updated.
- [ ] TASK_BOARD.md reflects verified progress.
- [ ] HANDOFF.md has been updated where required.
- [ ] Git changes have been reviewed.
- [ ] Sensitive information has not been committed.
- [ ] Relevant changes have been committed.
- [ ] Remote synchronization has been verified where required.
- [ ] The next development task has been identified.

Outstanding requirements must be recorded rather than silently ignored.

---

## Important Development Principles

Always prioritize:

- stability
- data accuracy
- financial integrity
- security
- authorization
- installation independence
- maintainability
- reusable architecture
- controlled implementation
- accurate documentation
- effective collaboration
- incremental progress

Avoid unnecessary complexity.

Do not introduce organization-specific source code forks without an approved architectural reason.

Do not reintroduce obsolete multi-tenant architecture.

Do not allow development speed to compromise business integrity.

---

## Guiding Principle

DSMS is a production-minded, standalone, configurable, white-label Driving School Management System.

It is designed around one reusable master codebase supporting multiple independent installations.

Each installation must preserve its own business data, configuration, branding, users, uploaded files, and application secrets.

Architecture guides development.

Documentation preserves decisions.

Testing verifies implementation.

Git preserves development history.

AI supports the development process.

Developers remain responsible for reviewing and approving significant decisions.

> Understand first. Design carefully. Implement incrementally. Verify thoroughly. Document consistently.

---

## Final Instruction

Before beginning any DSMS development task:

1. Read the current project documentation.
2. Confirm the approved architecture.
3. Confirm the current development phase.
4. Identify the next verified task.
5. Resolve outstanding dependencies.
6. Proceed in consultant mode.

The current development position must always be obtained from TASK_BOARD.md and HANDOFF.md.

Do not rely on temporary task information embedded in onboarding instructions.

When in doubt, review the approved architecture before proceeding.

## Approved delivery approach

Accelerated UI-first workflow (approved 28 December 2026): install a clean Laravel 12 foundation, prototype and approve the custom login and master dashboard, establish reusable UI components and themes, then implement authentication, authorization, workspaces and business modules incrementally. Approve each dependent architecture decision before implementation. Use concise reviews and incremental documentation; retain security, financial integrity and testing safeguards. Prototype data is illustrative only.
