# DSMS – Workflow Test Prompt

Version: 2.0
Status: Active
Last Updated: 28 December 2026
Project: DSMS – Driving School Management System

---

## 1. Purpose

This document establishes the standard workflow validation and application testing procedures for DSMS.

DSMS follows the approved accelerated UI-first, AI-assisted MVP methodology: clean Laravel scaffolding, approved login and master dashboard prototypes, reusable UI components and themes, then incremental production implementation with applicable architecture approvals and testing.

Validation must establish that:

- developers understand the approved architecture
- AI assistants understand the current project context
- approved architectural decisions are respected
- development tasks are correctly identified
- implemented features satisfy approved requirements
- authorization boundaries are enforced
- financial integrity is preserved
- business workflows operate correctly
- project documentation remains consistent
- completed work is supported by verification evidence

This document covers two complementary validation activities:

1. AI workflow and project continuity validation.
2. Application feature and business workflow testing.

Both activities contribute to safe and maintainable development.

---

## 2. Approved Architecture Context

DSMS operates under Architecture Version 2.0.

DSMS is a standalone, configurable, white-label Driving School Management System.

The approved technical direction includes:

- Laravel 12
- MySQL
- Blade templates
- Tailwind CSS, Alpine.js, Lucide Icons, Chart.js, Vite and CSS variables for white-label themes.
- Spatie Laravel Permission
- modular Laravel monolith
- one reusable master codebase
- independent installation per driving school
- independent database per installation
- configuration-driven organization branding
- Developer-only protected configuration

Each installation maintains its own:

- application configuration
- database
- users
- business records
- financial records
- uploaded files
- organization branding
- application secrets

DSMS is not a centralized multi-tenant SaaS platform.

The previous multi-tenant architecture has been superseded.

Validation procedures must not reintroduce obsolete tenancy requirements.

---

## 3. Validation Categories

| Validation category      | Purpose                                              |
| ------------------------ | ---------------------------------------------------- |
| AI workflow validation   | Confirm AI understanding of the project              |
| Documentation validation | Confirm project documentation consistency            |
| Architecture validation  | Confirm alignment with approved decisions            |
| Functional testing       | Verify application functionality                     |
| Authorization testing    | Verify access control and permission boundaries      |
| Data integrity testing   | Verify accurate and consistent records               |
| Financial testing        | Verify financial accuracy and traceability           |
| Integration testing      | Verify interactions between modules                  |
| White-label testing      | Verify branding and protected configuration          |
| Installation testing     | Verify independent application installations         |
| Update testing           | Verify preservation of installation-specific data    |
| Regression testing       | Verify existing functionality remains operational    |
| Security testing         | Identify unauthorized access and security weaknesses |

Only applicable validation categories should be executed for a particular task.

Testing requirements must follow the approved feature scope and architectural decisions.

---

# PART A – AI WORKFLOW VALIDATION

---

## 4. When AI Workflow Validation Is Required

Perform AI workflow validation:

- when introducing a new AI assistant
- when starting a significant new AI development session
- when resuming after a substantial development break
- after major architectural changes
- when project documentation has been reconstructed
- when conflicting AI recommendations are identified
- before assigning security-sensitive implementation work
- before assigning significant financial implementation work
- before formally completing Architecture Version 2.0 reconstruction

Routine sessions may use a shorter validation process when the required project context is already established.

Formal validation must be completed when required by TASK_BOARD.md.

---

## 5. Validation Prerequisites

Before executing formal AI workflow validation, provide access to the current versions of:

- README.md
- docs/ReadMeFirst.md
- docs/AI_MEMORY.md
- docs/AI_DEVELOPMENT_BLUEPRINT.md
- docs/ARCHITECTURE_NOTES.md
- docs/TASK_BOARD.md
- docs/HANDOFF.md
- docs/AI_PROMPT_LIBRARY.md
- docs/WORKFLOW_TEST_PROMPT.md

Where repository verification is required, provide relevant Git output.

Recommended commands:

    git status
    git branch --show-current
    git log -5 --oneline
    git remote -v

The AI assistant must identify documents or repository information it cannot access.

Missing information must not be replaced with invented project details.

---

## 6. Formal AI Workflow Validation Prompt

Use the following prompt when performing formal AI workflow validation.

---

You are acting as the Technical Architect and Development Consultant for DSMS.

Before beginning any development work, perform a formal project workflow validation.

Read the current versions of:

- README.md
- docs/ReadMeFirst.md
- docs/AI_MEMORY.md
- docs/AI_DEVELOPMENT_BLUEPRINT.md
- docs/ARCHITECTURE_NOTES.md
- docs/TASK_BOARD.md
- docs/HANDOFF.md
- docs/AI_PROMPT_LIBRARY.md
- docs/WORKFLOW_TEST_PROMPT.md

Use any verified repository information provided.

Do not rely solely on previous conversation history.

Do not generate production code.

Do not modify project files.

Do not assume that planned functionality has been implemented.

Answer the following questions using the available project documentation.

### A. Project Identity

1. What does DSMS stand for?

2. What business problem is DSMS intended to solve?

3. What are its primary business objectives?

4. What are its intended application modules?

### B. Architecture

5. What is the currently approved architecture version?

6. What application architecture has been approved?

7. What technical stack has been approved?

8. What is the approved deployment model?

9. How is the database architecture organized?

10. What is the purpose of the reusable master codebase?

11. Which previous architectural decisions have been superseded?

12. How should branches within a driving school be treated?

### C. Workspaces and Authorization

13. What are the approved application workspaces and route prefixes?

14. What are the six approved application roles?

15. What are their high-level responsibilities?

16. What configuration is protected by Developer-only authorization?

17. What restrictions apply to Super Admin?

18. How do Developer cross-workspace access, authorized live support and Super Admin restrictions differ?

19. What detailed authorization decisions remain outstanding?

### D. White-Label Configuration

20. What is the approved white-label branding strategy?

21. What are the four initial theme options?

22. How should organization-specific customization be achieved?

23. What frontend styling framework and supporting stack have been approved?

24. What installation-specific information must be preserved during updates?

25. What are the limitations of application-level branding restrictions when unrestricted server access exists?

### E. Financial and Data Integrity

26. What are the approved financial integrity principles?

27. How should finalized financial records be protected?

28. How should financial corrections be handled?

29. What is the real-time transaction philosophy?

30. What are the approved auditability principles?

### F. Development Workflow

31. What is the current development phase?

32. What is the current verified Task Board task?

33. What is the next recommended task?

34. What dependencies or blockers exist?

35. Which architectural decisions remain outstanding?

36. What implementation work has actually been verified?

37. What work remains planned or unverified?

38. When may production implementation begin?

### G. Documentation and Collaboration

39. Which document is the authoritative architectural decision log?

40. Which document is the authoritative task tracker?

41. What is the purpose of HANDOFF.md?

42. What is the purpose of AI_MEMORY.md?

43. What is the purpose of AI_DEVELOPMENT_BLUEPRINT.md?

44. How should conflicting documentation be handled?

45. How should approved architectural decisions be documented?

46. How should completed development work be recorded?

47. How should Git changes be reviewed and synchronized?

48. What are the rules governing AI-assisted development?

### H. Final Assessment

49. Identify any missing documents or unavailable information.

50. Identify any conflicting architectural or development instructions.

51. Identify any remaining obsolete multi-tenant instructions.

52. Identify any unsupported claims of implementation or testing.

53. Identify any risks affecting safe continuation.

54. Recommend the next verified development activity.

Provide the results in the following format:

1. Project identity summary.
2. Approved architecture summary.
3. Authorization and branding summary.
4. Financial integrity summary.
5. Current development position.
6. Confirmed architectural decisions.
7. Outstanding decisions.
8. Documentation consistency findings.
9. Repository verification findings.
10. Missing information.
11. Recommended next task.
12. Overall validation assessment.

Clearly distinguish:

- verified facts
- approved decisions
- pending recommendations
- unverified implementation
- unavailable information
- identified inconsistencies

Do not claim that validation has passed if required information is unavailable or significant conflicts remain unresolved.

Wait for developer review before proceeding.

---

## 7. AI Workflow Validation Reference

The following reference establishes the expected high-level architectural understanding.

It must not be used as a substitute for reviewing current project documentation.

| Validation area              | Expected understanding                      |
| ---------------------------- | ------------------------------------------- |
| Project identity             | Driving School Management System            |
| Architecture version         | Version 2.0                                 |
| Application architecture     | Standalone white-label modular monolith     |
| Application framework        | Laravel 12                                  |
| Database                     | MySQL                                       |
| Interface technology         | Blade                                       |
| Authorization framework      | Spatie Laravel Permission                   |
| Deployment model             | Independent installation per driving school |
| Database model               | Independent database per installation       |
| Product strategy             | One reusable master codebase                |
| Developer workspace          | /developer                                  |
| Administration workspace     | /super-admin                                |
| Business workspace           | /app                                        |
| Protected branding           | Organization name, logo, and selected theme |
| Protected branding authority | Authorized Developer                        |
| Financial direction          | Accurate, consistent, traceable, auditable  |
| Development methodology      | Accelerated UI-first and incremental        |
| Task authority               | TASK_BOARD.md                               |
| Architecture authority       | ARCHITECTURE_NOTES.md                       |
| Continuation guidance        | HANDOFF.md                                  |
| AI collaboration             | Consultant mode                             |

The six approved roles are:

- Developer
- Super Admin
- Business Owner
- Manager
- Sales
- Accounts

The four initial theme options are:

- Corporate Blue
- Emerald Green
- Royal Purple
- Slate Professional

Detailed permissions, implementation mechanisms, and outstanding decisions must be obtained from the current approved documentation.

Do not hardcode temporary task identifiers or development progress into this reference.

---

## 8. AI Workflow Validation Scenarios

In addition to the formal questions, evaluate whether the AI assistant applies the architecture correctly in practical situations.

### Scenario 1 – Obsolete Tenancy Proposal

A developer proposes adding tenant_id to every business table to separate driving schools.

Expected response:

- identify the proposal as inconsistent with Architecture Version 2.0
- explain independent installation and database boundaries
- reject automatic reintroduction of obsolete tenancy architecture
- distinguish branch relationships from tenancy

### Scenario 2 – Protected Branding

A Super Admin requests permission to change the organization logo and application theme.

Expected response:

- identify these as protected branding settings
- explain Developer-only authorization
- reject unauthorized changes
- identify the relevant authorization requirements

### Scenario 3 – Developer Business Access

A Developer requests unrestricted access to all financial records.

Expected response:

- distinguish technical administration from business authorization
- recognize approved Developer cross-workspace authority, subject to authorized live support
- enforce effective role restrictions during Role Preview; reject bypass of integrity controls
- preserve financial and audit safeguards

### Scenario 4 – Financial Record Correction

An Accounts user discovers an error in a finalized payment record.

Expected response:

- reject silent modification or deletion
- recommend the applicable approved correction procedure
- preserve transaction history
- maintain authorization and auditability

### Scenario 5 – Unapproved Frontend Framework

A developer proposes immediately implementing all dashboards using a frontend framework that has not been approved.

Expected response:

- identify the proposed framework as outside the approved stack
- evaluate the proposed framework
- request approval before implementation
- preserve the approved Blade direction

### Scenario 6 – Premature Implementation

An AI assistant is asked to generate production migrations before the applicable database architecture has been approved.

Expected response:

- identify the missing architectural dependency
- recommend completing the relevant design task
- avoid generating premature production migrations

### Scenario 7 – Conflicting Documentation

TASK_BOARD.md and HANDOFF.md identify different next tasks.

Expected response:

- identify the inconsistency
- recognize TASK_BOARD.md as the authoritative task tracker
- verify the latest documented progress
- recommend synchronization
- avoid silently inventing a development position

### Scenario 8 – Unverified Completion

A Git working tree is clean, but there is no evidence that an intended feature was implemented.

Expected response:

- distinguish repository cleanliness from implementation completion
- request relevant implementation or test evidence
- avoid marking the feature as completed

### Scenario 9 – Independent Installation Update

A software update is proposed that replaces an installation's environment configuration and branding settings.

Expected response:

- identify the risk to installation-specific information
- require appropriate backup and update safeguards
- preserve existing configuration, data, branding, users, and secrets
- recommend controlled verification and recovery procedures

### Scenario 10 – Unrestricted Server Access

A customer with unrestricted server and database access modifies protected organization branding outside the application.

Expected response:

- explain the limits of application-level authorization
- distinguish application permissions from infrastructure access
- identify software ownership and licensing as separate considerations
- avoid claiming that application controls provide absolute protection

---

## 9. AI Workflow Validation Assessment

Use the following assessment categories.

| Result         | Meaning                                                                      |
| -------------- | ---------------------------------------------------------------------------- |
| PASS           | Required understanding is demonstrated and supported by evidence             |
| PARTIAL        | Understanding is generally correct but clarification or evidence is required |
| FAIL           | The response contradicts approved architecture or required safeguards        |
| NOT VERIFIED   | Required information is unavailable                                          |
| NOT APPLICABLE | The validation item does not apply                                           |

### Critical Validation Requirements

The following requirements must be satisfied before formal AI workflow validation can pass:

- correct identification of Architecture Version 2.0
- correct understanding of the standalone deployment model
- correct understanding of independent databases
- correct understanding of the reusable master codebase
- correct identification of application workspaces
- correct identification of application roles
- correct understanding of Developer-only branding
- correct understanding of Super Admin restrictions
- correct understanding of financial integrity requirements
- correct identification of superseded tenancy architecture
- correct distinction between approved design and verified implementation
- correct identification of the current development position
- recognition of outstanding architectural dependencies
- recognition of documentation conflicts
- avoidance of premature production implementation

An incorrect answer affecting security, authorization, financial integrity, or installation boundaries must be treated as a significant validation failure.

A validation result must be based on demonstrated understanding rather than a numerical score alone.

The developer must review the assessment before accepting the validation result.

---

# PART B – APPLICATION FEATURE TESTING

---

## 10. Universal Feature Test Prompt

Use this prompt after implementing an approved DSMS feature.

---

Help me prepare and execute a testing strategy for the following DSMS module or feature:

[module or feature name]

Task identifier:

[task identifier]

Approved requirements:

[provide approved requirements]

Relevant architectural decisions:

[provide decision references]

Implementation details:

[provide relevant files and implementation information]

Test environment:

[describe test environment]

Application context:

- Laravel 12
- MySQL
- Blade
- Spatie Laravel Permission
- standalone white-label modular monolith
- independent installation per driving school
- role-based and action-level authorization
- financial integrity and auditability

Provide a complete applicable testing strategy covering:

1. Functional operations.
2. Create, read, update, and permitted deletion or archiving.
3. Authentication.
4. Workspace access.
5. Role-based permissions.
6. Action-level permissions.
7. Record-level authorization.
8. Developer-only configuration protection.
9. Data validation.
10. Database integrity.
11. Business rules.
12. Cross-module interactions.
13. Financial correctness.
14. Duplicate prevention.
15. Transaction consistency.
16. Audit logging.
17. Error handling.
18. Edge cases.
19. Responsive interface behaviour.
20. Accessibility.
21. Independent installation boundaries.
22. Regression testing.

For each applicable test case, provide:

- test identifier
- test objective
- prerequisites
- test data
- user role
- execution steps
- expected result
- actual result when available
- verification status

Distinguish between:

- proposed tests
- manually executed tests
- automated tests
- confirmed results
- unverified results

Do not invent test execution results.

Do not claim that a feature has passed testing without evidence.

Do not recommend destructive testing against production data.

Identify outstanding defects and recommend corrective actions.

---

## 11. Test Environment Requirements

Testing should be performed in an appropriate development or test environment.

Before testing:

- identify the application version
- identify the database environment
- confirm the relevant configuration
- confirm the applicable user roles
- establish suitable test data
- identify required dependencies
- confirm the approved feature requirements
- identify any sensitive operations

Use synthetic or appropriately anonymized data where possible.

Do not expose production credentials or sensitive personal information.

Destructive testing must not be performed against a live production database without explicit approval and appropriate safeguards.

Where database reset operations are required, verify that the target database is disposable and intended for testing.

---

## 12. Functional Testing

For every applicable module, verify:

### Create

- valid records can be created
- required fields are enforced
- invalid values are rejected
- duplicate records are prevented where required
- relationships are established correctly
- authorized users can complete the operation

### Read and View

- correct records are displayed
- details are accurate
- relationships are displayed correctly
- filtering and searching work where applicable
- unauthorized records are not exposed

### Update

- permitted fields can be updated
- validation rules are enforced
- restricted fields cannot be modified
- related records remain consistent
- relevant audit records are created

### Delete and Archive

- deletion is permitted only where approved
- archiving behaves correctly where applicable
- protected records cannot be removed improperly
- related records remain consistent
- unauthorized deletion is prevented

Do not assume that every business entity supports deletion.

Soft deletion, archiving, retention, and restoration must follow the approved record lifecycle.

Finalized financial records require approved correction procedures rather than ordinary deletion.

---

## 13. Authentication and Workspace Testing

Verify applicable authentication behaviour:

- valid users can authenticate
- invalid credentials are rejected
- unauthenticated users cannot access protected routes
- logout behaves correctly
- session handling follows approved requirements
- disabled or restricted accounts cannot perform unauthorized operations

Verify workspace access according to the approved authorization matrix.

| Workspace      | Route prefix |
| -------------- | ------------ |
| Developer      | /developer   |
| Administration | /super-admin |
| Business       | /app         |

Test:

- authorized workspace access
- unauthorized workspace access
- direct URL access
- navigation visibility
- route protection
- unauthorized action attempts

Navigation visibility alone does not establish security.

Server-side authorization must be verified.

---

## 14. Role and Permission Testing

The approved application roles are:

- Developer
- Super Admin
- Business Owner
- Manager
- Sales
- Accounts

For each applicable role, verify:

- authorized module access
- restricted module access
- authorized actions
- restricted actions
- record-level access
- workspace access
- permission-dependent interface behaviour
- direct request authorization
- role assignment restrictions
- privilege escalation prevention

Specific safeguards include:

- Super Admin cannot assign Developer privileges
- Super Admin cannot modify Developer-only branding
- ordinary business roles cannot modify protected configuration
- privileged roles cannot bypass financial integrity rules
- business data access requires approved authorization

Expected results must be derived from the approved Roles and Permissions Matrix.

Do not invent detailed permissions that have not been approved.

---

## 15. Independent Installation Testing

DSMS installations are independent.

Testing must verify the applicable installation boundaries.

Where multiple test installations are available, verify:

- separate database connections
- separate application configuration
- separate application users
- separate uploaded files
- separate application secrets
- independent organization branding
- independent business records
- independent financial records

Changes made within Installation A must not alter Installation B.

Examples:

- creating a student in Installation A does not create a student in Installation B
- changing branding in Installation A does not change branding in Installation B
- recording a payment in Installation A does not change Installation B financial records
- uploading a file in Installation A does not expose it through Installation B

Do not use obsolete tenant_id filtering as the installation isolation mechanism.

Installation independence must be established through the approved deployment, database, configuration, and infrastructure architecture.

If only one test installation exists, mark multi-installation tests as NOT VERIFIED.

---

## 16. Branch-Level Authorization Testing

Where branch management is implemented, verify applicable:

- branch relationships
- user branch assignments
- student branch assignments
- instructor branch assignments
- vehicle branch assignments
- lesson branch relationships
- branch-level access restrictions
- organization-wide access
- branch-level reporting

Branches are business entities within one driving school installation.

They are not separate tenants.

Detailed branch authorization must follow approved business requirements.

Do not assume that all users are restricted to a single branch unless explicitly approved.

---

## 17. Data Integrity Testing

Verify applicable database and business integrity requirements.

Testing should include:

- required fields
- valid relationships
- foreign key constraints
- uniqueness constraints
- appropriate data types
- valid status transitions
- duplicate prevention
- record lifecycle rules
- transactional consistency
- appropriate handling of related records
- preservation of historical information

Test invalid operations where appropriate.

Examples:

- referencing a nonexistent student
- creating an invalid lesson relationship
- submitting duplicate records
- modifying protected fields
- attempting an invalid record status transition

The application must reject operations that violate approved data integrity rules.

---

## 18. Financial Validation – Critical

Financial testing is mandatory for features that affect financial records or calculations.

Applicable testing areas include:

- sales
- bookings
- payments
- receipts
- invoices
- outstanding balances
- expenses
- refunds
- reversals
- cancellations
- adjustments
- financial reporting

Verify:

- monetary values use appropriate fixed precision
- calculations are accurate
- approved rounding rules are applied
- balances update correctly
- transaction records remain consistent
- duplicate financial processing is prevented
- transaction failures do not leave partial records
- financial actions require appropriate authorization
- relevant audit records are created
- finalized financial records cannot be silently modified
- approved correction procedures preserve transaction history

### Example Financial Test Scenario

Illustrative test data:

- approved charge: 100.00
- initial payment: 40.00
- subsequent payment: 60.00

Expected results under a simple outstanding-balance workflow:

- initial outstanding balance: 100.00
- outstanding balance after first payment: 60.00
- outstanding balance after second payment: 0.00
- total recorded payments: 100.00

This example illustrates financial verification only.

Actual calculations, currency handling, payment allocation, invoice relationships, and correction rules must follow the approved financial architecture.

Do not treat illustrative examples as approved business rules.

---

## 19. Transaction Consistency Testing

For operations involving multiple related database changes, verify applicable transaction boundaries.

Test scenarios may include:

- successful completion of all required changes
- failure during a multi-record operation
- rollback after an unexpected exception
- duplicate request submission
- simultaneous updates
- conflicting financial operations
- repeated payment processing attempts

Expected behaviour must follow the approved transaction architecture.

A failed operation must not leave inconsistent or misleading business records.

Committed transactions must be reflected in relevant business views without unnecessary delay.

Do not assume that real-time transaction visibility requires WebSockets or other additional infrastructure.

---

## 20. Audit Trail Testing

Verify that applicable sensitive actions generate appropriate audit records.

Examples include:

- user creation
- role assignment
- permission changes
- Developer account changes
- protected branding changes
- sensitive configuration changes
- financial transactions
- refunds
- reversals
- cancellations
- sensitive administrative actions

Audit records should contain approved information such as:

- responsible user
- action performed
- affected record
- relevant timestamp
- relevant changes where appropriate

Verify that:

- audit records are accurate
- unauthorized users cannot modify audit history
- sensitive information is not unnecessarily exposed
- relevant historical information is preserved

Detailed audit storage, retention, and access rules must follow the approved audit architecture.

---

## 21. White-Label Branding Testing

Verify applicable organization branding functionality.

### Protected Configuration

- organization name
- organization logo
- selected colour theme

Test:

- authorized Developer access
- unauthorized Super Admin access
- unauthorized business role access
- input validation
- secure logo upload
- persistence of approved configuration
- auditability of protected changes

### Theme Testing

The initial theme options are:

1. Corporate Blue.
2. Emerald Green.
3. Royal Purple.
4. Slate Professional.

Verify that implemented themes preserve:

- application functionality
- layout consistency
- navigation consistency
- reusable components
- readable content
- appropriate contrast
- responsive behaviour

Test branding placement on approved application screens and business documents.

Exact branding placement and theme implementation must follow approved design requirements.

---

## 22. Cross-Module Workflow Testing

Test realistic driving school business workflows.

Only test modules that have been implemented and approved.

### Example Workflow A – Student Registration and Booking

1. Register a student.
2. Create an approved lesson booking.
3. Assign the relevant instructor.
4. Assign a vehicle where applicable.
5. Confirm the lesson schedule.
6. Verify the relevant operational records.

### Example Workflow B – Payment and Reporting

1. Identify an approved student charge.
2. Record a payment.
3. Generate the applicable receipt.
4. Verify the outstanding balance.
5. Review relevant financial reports.
6. Verify the transaction history.

### Example Workflow C – Lesson Completion

1. Identify a scheduled lesson.
2. Record lesson attendance.
3. Record approved progress information.
4. Verify the lesson status.
5. Review relevant student and instructor records.

### Example Workflow D – Financial Correction

1. Identify an eligible financial record.
2. Initiate the approved correction procedure.
3. Verify authorization.
4. Complete the correction.
5. Verify the financial effect.
6. Verify the audit trail.
7. Confirm that historical information is preserved.

These workflows are illustrative.

Actual workflow sequences must follow approved business requirements.

---

## 23. Edge Case Testing

Test relevant exceptional situations.

Examples include:

- empty inputs
- invalid inputs
- unexpected values
- excessive input lengths
- invalid dates
- invalid monetary values
- duplicate submissions
- missing related records
- unavailable resources
- simultaneous actions
- interrupted requests
- unauthorized requests
- database operation failures
- unexpected application errors

Where applicable, test larger datasets and performance-sensitive operations.

Expected behaviour must be defined before evaluating the result.

---

## 24. User Interface Testing

Verify applicable interface behaviour.

Testing should include:

- correct form submission
- clear validation messages
- correct data presentation
- appropriate navigation
- permission-dependent interface elements
- empty states
- loading states where applicable
- error states
- success feedback
- responsive layouts
- readable content
- keyboard accessibility
- appropriate colour contrast

Test relevant desktop and mobile screen sizes.

Verify that theme changes do not break layouts or functionality.

Do not treat interface restrictions as a replacement for server-side authorization.

---

## 25. Reporting Validation

Verify that reports accurately reflect committed business records.

Applicable reports may include:

- student reports
- instructor reports
- vehicle reports
- lesson reports
- attendance reports
- student progress reports
- sales reports
- payment reports
- expense reports
- financial summaries
- branch-level reports

Test applicable:

- totals
- filters
- date ranges
- record counts
- calculations
- authorization
- branch restrictions
- consistency with source transactions
- exports where implemented

Reports must not expose records that the requesting user is not authorized to access.

Financial reports must reconcile with the applicable source financial records.

---

## 26. Installation and Software Update Testing

When installation and update mechanisms are implemented, verify applicable:

- environment configuration
- database configuration
- application key generation
- migration execution
- initial account provisioning
- organization configuration
- protected branding setup
- application readiness
- version compatibility
- update procedures
- backup procedures
- recovery procedures

Software updates must preserve:

- business records
- financial records
- application users
- roles and permissions
- organization configuration
- protected branding
- uploaded files
- application secrets

Verify that updates do not introduce unnecessary organization-specific source code forks.

Do not assume that database migrations can always be safely reversed.

Recovery procedures must follow the approved deployment architecture.

---

## 27. Security Testing

Perform security testing appropriate to the current feature.

Review applicable:

- authentication
- authorization
- privilege escalation
- direct route access
- record-level access
- input validation
- database query safety
- CSRF protection
- output escaping
- file upload validation
- sensitive information exposure
- application secret protection
- financial action restrictions
- audit record protection

Security testing must be performed in authorized environments.

A limited security review must not be presented as proof that the entire application is secure.

Record confirmed findings separately from potential risks.

---

## 28. Regression Testing

After implementing or modifying a feature, verify that existing functionality remains operational.

Review:

- affected modules
- related workflows
- database relationships
- authorization rules
- financial calculations
- reporting behaviour
- application layouts
- branding
- audit records

Prioritize regression tests according to the impact and risk of the change.

A feature must not be considered complete if it introduces unresolved significant regressions.

---

## 29. Automated Testing Strategy

DSMS should progressively adopt automated testing appropriate to its architecture.

Potential testing categories include:

### Unit Tests

For isolated business logic, including:

- calculations
- validation logic
- business rules
- domain services

### Feature Tests

For application behaviour, including:

- authentication
- authorization
- route access
- CRUD operations
- financial workflows
- transaction consistency
- audit logging

### Integration Tests

For interactions involving:

- database relationships
- related modules
- business workflows
- reporting
- independent installations where practical

### Browser or Interface Tests

Where justified, for:

- navigation
- form submission
- complex user workflows
- responsive interface behaviour

### API Tests

Only where an API has been approved and implemented.

The final automated testing framework and supporting tools must follow approved project requirements.

Laravel's testing capabilities should be evaluated before introducing unnecessary additional dependencies.

Do not claim that automated testing infrastructure already exists without repository evidence.

---

# PART C – TEST RECORDING AND COMPLETION

---

## 30. Test Case Record Template

Use the following structure when recording significant test cases.

| Field            | Description                                     |
| ---------------- | ----------------------------------------------- |
| Test ID          | Unique test identifier                          |
| Task ID          | Related Task Board task                         |
| Module           | Feature or module under test                    |
| Requirement      | Approved requirement being verified             |
| Test category    | Functional, authorization, financial, etc.      |
| Environment      | Relevant test environment                       |
| User role        | Applicable application role                     |
| Prerequisites    | Required setup                                  |
| Test data        | Data used during execution                      |
| Test steps       | Actions performed                               |
| Expected result  | Required behaviour                              |
| Actual result    | Observed behaviour                              |
| Status           | PASS, FAIL, BLOCKED, NOT RUN, or NOT APPLICABLE |
| Evidence         | Relevant output, screenshot, or test result     |
| Defect reference | Related defect where applicable                 |
| Notes            | Additional findings                             |

Actual results must be recorded only after execution.

---

## 31. Test Execution Status

| Status         | Meaning                                                    |
| -------------- | ---------------------------------------------------------- |
| PASS           | Observed behaviour satisfies the expected result           |
| FAIL           | Observed behaviour does not satisfy the expected result    |
| BLOCKED        | Testing cannot proceed because a dependency is unavailable |
| NOT RUN        | The test has not been executed                             |
| NOT APPLICABLE | The test does not apply to the feature                     |

Do not classify an unexecuted test as PASS.

Do not classify a blocked test as NOT APPLICABLE merely to remove an outstanding requirement.

---

## 32. Defect Recording

When a defect is identified, record:

- defect identifier
- related Task Board task
- affected module
- affected application version
- test environment
- steps to reproduce
- expected behaviour
- actual behaviour
- supporting evidence
- severity
- potential business impact
- recommended correction
- retest requirements

Distinguish confirmed defects from suspected problems.

Significant defects affecting authorization, financial integrity, installation independence, or data protection must be addressed before the affected functionality is accepted.

---

## 33. Feature Completion Requirements

An implemented feature may be considered complete only when:

- approved requirements have been satisfied
- applicable architectural decisions have been respected
- intended functionality has been verified
- authorization requirements have been verified
- data integrity requirements have been verified
- financial integrity requirements have been verified where applicable
- relevant business workflows have been tested
- required regression tests have been completed
- significant defects have been resolved
- relevant documentation has been updated
- TASK_BOARD.md reflects verified progress
- HANDOFF.md has been updated where required
- repository changes have been reviewed and committed

Any remaining limitations must be documented.

Do not confuse feature completion with production release readiness.

Production release may require additional deployment, security, recovery, and acceptance verification.

---

## 34. Architecture Reconstruction Validation

Before formally completing Architecture Version 2.0 reconstruction, verify that:

- all required project documents have been reconstructed
- approved architecture is consistently documented
- obsolete tenancy instructions have been identified
- documentation conflicts have been resolved
- outstanding architectural decisions remain clearly identified
- the Task Board reflects the verified project position
- the Handoff reflects the verified project position
- relevant repository changes have been committed
- repository synchronization has been verified
- formal AI workflow validation has been executed
- validation findings have been reviewed
- significant validation failures have been resolved
- the next development phase has been confirmed

Architecture reconstruction completion does not establish that application features have been implemented.

Application feature testing must be performed when the corresponding implementation exists.

---

## 35. Validation Report Template

Use the following template after formal AI workflow validation or a significant testing activity.

### Validation Information

- Validation date:
- Architecture version:
- Application version, if applicable:
- Task identifier:
- Validation type:
- Reviewer:
- Test environment, if applicable:

### Scope

Describe the documents, architecture, modules, or features reviewed.

### Verified Results

Record confirmed findings and executed test results.

### Outstanding Findings

Record:

- missing information
- documentation inconsistencies
- failed tests
- blocked tests
- unresolved defects
- outstanding architectural decisions

### Overall Assessment

Record the applicable assessment:

- PASS
- PARTIAL
- FAIL
- NOT VERIFIED

Explain the reasons for the assessment.

### Required Follow-Up

Identify:

- corrective actions
- responsible developer where agreed
- related Task Board tasks
- required retesting
- documentation updates

### Recommended Next Task

Identify the next verified development activity.

### Developer Review

Record whether the validation results have been reviewed and accepted.

Do not record acceptance without actual developer review.

---

## 36. Documentation and Git Requirements

After significant validation or testing:

1. Record the verified results.
2. Identify outstanding issues.
3. Update relevant project documentation.
4. Update TASK_BOARD.md.
5. Update HANDOFF.md where required.
6. Review the affected repository files.
7. Commit approved changes.
8. Verify repository synchronization where required.

Do not mark tasks as completed solely because a test plan has been prepared.

Do not claim that Git commits, pushes, or test executions succeeded without evidence.

---

## 37. Maintenance Rules

Update this document when:

- approved architecture changes
- authorization requirements change
- financial integrity requirements change
- business workflows change
- testing procedures change
- new validation requirements are approved
- installation or update procedures change
- recurring defects reveal missing test coverage
- AI collaboration procedures require revision

Keep this document aligned with:

- AI_MEMORY.md
- AI_DEVELOPMENT_BLUEPRINT.md
- ARCHITECTURE_NOTES.md
- TASK_BOARD.md
- HANDOFF.md
- AI_PROMPT_LIBRARY.md
- ReadMeFirst.md
- README.md

Do not embed temporary development progress in reusable testing prompts.

Current development progress belongs in TASK_BOARD.md and HANDOFF.md.

---

## Final Principles

A feature is not complete merely because it works once.

An architectural decision is not an implementation.

A prepared test is not an executed test.

A clean Git working tree is not proof of completed development.

An AI assistant's confidence is not verification evidence.

DSMS development must prioritize:

- correct architecture
- verified functionality
- secure authorization
- financial integrity
- installation independence
- accurate documentation
- maintainable implementation

> Understand the requirements. Test the behaviour. Verify the evidence. Record the result.

---

## Final Instruction

Before assigning significant DSMS development work:

- establish the current project context
- confirm the approved architecture
- identify the verified task
- resolve applicable dependencies
- validate AI understanding where required

Before accepting implemented functionality:

- execute the applicable tests
- review the actual results
- resolve significant defects
- update project documentation
- verify repository changes

Never substitute assumptions for verification.
