# AGENTS.md
# Selene CMS Bundle — AI Agent Development Guidelines

**Project:** Selene CMS Bundle  
**Composer Package:** `selenesoftware/cms-bundle`  
**Package Version:** `0.0.12`  
**Repository:** https://github.com/SeleneSoftware/seleneCMSBundle  
**License:** MIT  
**Package Type:** Symfony Bundle

---

# 1. Project Overview

Selene CMS is a reusable Content Management System (CMS) distributed as a Symfony Bundle through Composer.

Its purpose is to provide CMS functionality that can be integrated into existing Symfony applications.

The bundle provides reusable functionality including:

- Content management.
- Blog management.
- Administrative interfaces.
- User registration and authentication integration.
- Twig templates and components.
- Database entities and repositories.
- Content editing.
- Media management.
- Sitemap integration.
- Email functionality.
- CMS frontend functionality.

All development must preserve the project's identity as a reusable Symfony Bundle.

## 1.1 Technology Stack

The bundle currently declares the following requirements in `composer.json`:

- PHP: `>=8.1`
- Twig: `^3.27`
- Symfony components: `^7.4|^8.0|^8.1|^8.2`
- Doctrine ORM: `^3.2`
- Doctrine Bundle: `^2.12|^3.1`
- EasyAdmin: `^4.9`

The Composer manifest is the authoritative source for dependency constraints.

Agents must inspect the actual dependency constraints before introducing functionality that relies on a particular PHP, Symfony, or third-party package version.

## 1.2 Required Companion Packages

The following dependencies are declared by Selene CMS:

**Twig**
- `twig/extra-bundle`
- `twig/markdown-extra`
- `twig/twig`
- `league/commonmark`

**Symfony**
- `symfony/security-bundle`
- `symfony/security-csrf`
- `symfony/form`
- `symfony/mime`
- `symfony/expression-language`
- `symfony/mailer`

**Administration**
- `easycorp/easyadmin-bundle`

**Doctrine**
- `doctrine/doctrine-bundle`
- `doctrine/orm`
- `symfony/orm-pack`

**Sitemap**
- `presta/sitemap-bundle`

**Authentication**
- `symfonycasts/reset-password-bundle`

**Symfony UX**
- `symfony/ux-turbo`
- `symfony/ux-twig-component`
- `symfony/ux-toggle-password`

**Rich Text Editing**
- `emileperron/tinymce-bundle`

These dependencies are declared in the bundle's Composer requirements.

Composer automatically resolves and installs required dependencies when installing the bundle.

Agents must verify that the dependencies are installed and compatible rather than unnecessarily installing duplicate packages.

Do not introduce conflicting dependency constraints.

---

# 2. Fundamental Architecture: Symfony Bundle, Not Standalone Application

**Selene CMS is a reusable Symfony Bundle. It is NOT a standalone Symfony application.**

This is the most important architectural rule in this document.

All agents must understand and preserve this distinction when implementing features, fixing bugs, writing tests, and preparing pull requests.

## 2.1 Bundle Responsibilities

Selene CMS provides reusable CMS functionality through Symfony's bundle architecture.

This includes:

- Controllers.
- Services.
- Entities.
- Repositories.
- Forms.
- Twig templates.
- Twig components.
- Routes.
- Configuration extensions.
- Dependency injection extensions.
- Doctrine mappings.
- Console commands.
- Event subscribers.
- CMS administration functionality.
- CMS frontend functionality.

## 2.2 Host Application Responsibilities

The host Symfony application is responsible for providing:

- Symfony Kernel and application lifecycle.
- Application configuration.
- Database connection configuration.
- Database migrations.
- Environment variables.
- User authentication infrastructure.
- Application-specific security policies.
- Mailer configuration.
- Frontend asset pipeline.
- Application-level base layouts and styling.
- Deployment and runtime configuration.

Selene CMS must integrate with these existing systems rather than replace them.

## 2.3 Prohibited Standalone Application Infrastructure

Agents MUST NOT:

- Convert the bundle into a Symfony application.
- Add a separate production Symfony Kernel.
- Create an independent application bootstrap.
- Introduce a standalone application-level `config/` directory.
- Introduce a standalone application-level `public/` directory.
- Create an independent application-level `.env` configuration.
- Create an independent application database configuration.
- Assume the bundle controls host application deployment.
- Assume the bundle owns the host application's entire security configuration.
- Require users to replace their existing Symfony application structure.

A Symfony test application or test kernel may be used for automated testing. It must remain test-only infrastructure.

## 2.4 Bundle Directory Structure

Follow Symfony Bundle conventions.

A typical structure may resemble:

```text
src/
├── Controller/
├── DependencyInjection/
├── Entity/
├── EventSubscriber/
├── Form/
├── Repository/
├── Resources/
│   ├── config/
│   ├── public/
│   └── views/
├── Security/
├── Service/
├── Twig/
└── SeleneCMSBundle.php

tests/
├── Unit/
├── Functional/
└── Integration/

composer.json
README.md
AGENTS.md
```

This is a guideline, not a requirement to create empty directories.

Inspect the existing repository structure before adding files.

Follow the resource conventions supported by the bundle's minimum Symfony version.

Do not reorganize existing code merely to match this example without an associated issue.

## 2.5 Host Application Independence

The bundle must not depend on the internal structure or implementation details of a particular Symfony application.

Agents MUST NOT assume that a host application:

- Uses a particular application name.
- Uses a particular database.
- Uses a particular frontend framework.
- Uses Webpack Encore.
- Uses AssetMapper.
- Uses a particular authentication system.
- Uses a particular User entity.
- Uses a particular base Twig layout.
- Has particular environment variables.
- Uses a particular deployment environment.

All required integrations must use Symfony's supported bundle mechanisms and be configurable where appropriate.

## 2.6 Symfony Native Integration

Prefer Symfony's native mechanisms.

Use:

- Dependency injection extensions.
- Symfony service configuration.
- Bundle configuration trees.
- Route imports.
- Doctrine mapping registration.
- Twig namespaces.
- Event subscribers.
- Console commands.
- Symfony Security integration.
- Symfony Forms.
- Symfony Validator.
- Symfony Mailer.
- Symfony asset handling.

Do not require host application developers to manually duplicate functionality that the bundle can provide automatically.

## 2.7 Configuration Ownership

Selene CMS owns its bundle configuration.

The host application owns its application configuration.

Do not:

- Replace host configuration files.
- Overwrite existing service definitions.
- Hardcode application-specific paths.
- Assume exclusive ownership of application services.
- Modify host application configuration without preserving existing settings.

Provide sensible defaults and allow host applications to customize supported settings.

## 2.8 Database Independence

Selene CMS must integrate with the host application's configured Doctrine connection.

Do not create a separate database connection unless a specific feature requires one and the requirement has been approved.

Do not assume exclusive ownership of the database.

All bundle entities and mappings must coexist with host application entities.

Database table names and mappings must avoid unnecessary collisions.

## 2.9 Authentication Independence

Integrate with Symfony Security rather than creating separate authentication infrastructure.

Do not assume that the host application uses a particular User entity or authentication provider.

Where CMS-specific user functionality is required, provide documented integration points or configurable implementations.

Avoid forcing host applications to replace their existing user model.

## 2.10 Frontend Independence

Do not force a particular frontend build system on host applications.

Provide bundle assets and document how to integrate them using supported Symfony asset mechanisms.

Avoid introducing application-specific frontend configuration.

Do not require the host application to replace its existing CSS framework or JavaScript infrastructure.

## 2.11 Testing Host Independence

When practical, verify Selene CMS against a minimal Symfony test application.

Test that:

- The bundle registers correctly.
- Services load correctly.
- Routes are imported correctly.
- Doctrine mappings are discovered.
- Twig templates resolve correctly.
- Configuration works without application-specific assumptions.
- Existing host application services can be integrated.
- Bundle installation does not require a standalone application.

**Fundamental rule: Selene CMS extends Symfony applications. It does not dictate how those applications are built.**

---

# 3. Twig Template Ownership

Agents must distinguish between templates owned by Selene CMS and templates created for the host Symfony application.

These are separate responsibilities.

## 3.1 Bundle-Owned Default Templates

Reusable CMS templates MUST reside inside the bundle repository.

Use the bundle's supported Twig resource directory.

For example:

```text
src/
└── Resources/
    └── views/
        ├── blog/
        ├── admin/
        ├── security/
        ├── registration/
        ├── emails/
        └── components/
```

Verify the actual resource location and Twig namespace against the bundle registration and supported Symfony versions.

Bundle-owned templates:

- Are distributed through Composer.
- Must be available after bundle installation.
- Must use the bundle's Twig namespace.
- Must not require copying into the host application's template directory.
- Must provide reusable default CMS functionality.
- Must be overridable by the host application.

## 3.2 Host Application Templates

Some templates are explicitly required in the host application's `templates/` directory.

The following four files are mandatory installation outputs:

```text
templates/
├── blog/
│   └── index.html.twig
├── security/
│   └── login.html.twig
├── registration/
│   └── register.html.twig
└── confirmation_email.html.twig
```

These are application-level integration templates.

They are not substitutes for the bundle's reusable default templates.

During installation, the agent must:

1. Inspect whether each file already exists.
2. Preserve existing files.
3. Create missing files using appropriate CMS integration templates.
4. Adapt them to the host application's actual controllers, forms, routes, and variables.
5. Avoid introducing application-specific assumptions into the reusable bundle source.

## 3.3 Blog Index Template

**File:** `templates/blog/index.html.twig`

Requirements:

- Extend the application's base layout when one exists.
- Display a page title.
- Provide a container for published blog posts.
- Support iteration over a collection of blog posts.
- Display each post's title, publication date, summary, and featured image when available.
- Provide links to individual posts when a detail route exists.
- Display a friendly empty-state message when no posts are available.
- Use valid Twig syntax.

## 3.4 Security Login Template

**File:** `templates/security/login.html.twig`

Requirements:

- Extend the application's base layout.
- Display the login form.
- Include username or email and password fields according to the configured authenticator.
- Include CSRF protection.
- Display authentication errors.
- Preserve the submitted username when appropriate.
- Include a password visibility control if Symfony UX Toggle Password is configured.
- Include a password recovery link when reset-password functionality is available.

Use Symfony's supported authentication form variables and conventions.

## 3.5 User Registration Template

**File:** `templates/registration/register.html.twig`

Requirements:

- Extend the application's base layout.
- Display the registration form.
- Include all fields defined by the registration form type.
- Display field validation errors.
- Include password confirmation when required.
- Include CSRF protection.
- Provide a submit button.
- Include a link to the login page.

Inspect the actual registration controller and form type before implementing the template.

## 3.6 Confirmation Email Template

**File:** `templates/confirmation_email.html.twig`

Requirements:

- Use email-compatible HTML.
- Include application branding when available.
- Welcome the registered user.
- Explain that their email address must be verified.
- Display a confirmation link.
- Include the confirmation link expiration period when configured.
- Include a fallback plain-text URL.
- Explain that the recipient can ignore the email if they did not register.

Use actual variables provided by the registration or email-confirmation service.

Do not invent variable names or confirmation routes.

## 3.7 Template Creation and Preservation

Before creating templates:

1. Inspect existing controllers.
2. Inspect form types.
3. Inspect authentication configuration.
4. Inspect registration and email-confirmation logic.
5. Identify actual Twig variables.
6. Identify existing base layouts.
7. Identify actual route names.

If an existing template is present, inspect it before modifying it.

If a required template does not exist, create it.

If a required template already exists, do not overwrite it.

Any necessary modification must preserve existing application functionality.

The installation process must be repeatable and safe.

## 3.8 Twig Namespace and Overrides

Use the actual registered bundle name and Twig namespace.

For example:

```twig
{% extends '@SeleneCMS/base.html.twig' %}
```

This is illustrative. Verify the actual namespace before using it.

Host applications may override templates through Symfony's standard bundle template override mechanism.

Do not hardcode host application filesystem paths inside bundle controllers or services.

**The bundle owns its reusable presentation layer. The host application owns its application-specific presentation and customization.**

---

# 4. Bundle Installation and Configuration

When installing Selene CMS into a Symfony application, follow this procedure.

## 4.1 Inspect the Host Application

Before installation:

1. Identify the PHP version.
2. Identify the Symfony version.
3. Inspect `composer.json`.
4. Inspect `config/bundles.php`.
5. Inspect `config/packages/`.
6. Inspect `config/routes/`.
7. Inspect the Twig template structure.
8. Inspect Doctrine configuration.
9. Inspect Symfony Security configuration.
10. Inspect frontend asset configuration.

Never assume the host application is a fresh Symfony installation.

## 4.2 Install Selene CMS

Install the bundle using Composer:

```bash
composer require selenesoftware/cms-bundle:^0.0.12
```

After installation:

1. Verify that the package exists under `vendor/selenesoftware/cms-bundle`.
2. Verify Composer autoloading.
3. Identify the actual bundle class from the package source.
4. Verify Symfony Flex registration.
5. If automatic registration is unavailable, register the bundle manually in `config/bundles.php`.

Do not invent the bundle class name.

## 4.3 Companion Dependencies

Composer should automatically resolve the bundle's declared dependencies.

Verify the installed packages and compatibility.

Do not independently upgrade dependencies to their latest versions without checking compatibility.

Do not create duplicate Composer requirements.

If a dependency is missing, investigate the Composer installation and resolve it without breaking existing dependency constraints.

## 4.4 Bundle Configuration

Inspect the bundle's source code to identify its configuration requirements.

Verify registration of:

- Selene CMS Bundle.
- EasyAdmin Bundle.
- Doctrine Bundle.
- Presta Sitemap Bundle.
- Symfony UX bundles.
- Reset Password Bundle.
- TinyMCE Bundle.

Symfony Flex should handle registration where supported.

If manual registration is required, update `config/bundles.php` without removing existing registrations.

Inspect the actual configuration extension and configuration tree before creating configuration files.

Do not invent unsupported configuration options.

## 4.5 Routing

Inspect the bundle's route definitions.

Register bundle routes in the host Symfony application if they are not automatically imported.

Use the actual route import path provided by the bundle.

Check for route conflicts.

Verify:

```bash
php bin/console debug:router
```

Do not replace or remove existing application routes.

## 4.6 Doctrine Installation

Inspect the bundle for:

- Doctrine entities.
- Entity mappings.
- Repository classes.
- Custom Doctrine types.
- Lifecycle callbacks.
- Entity listeners.

Ensure Doctrine recognizes the bundle's mappings.

The bundle does not provide migrations. Generate them in the host application from the bundle's mappings.

Do not automatically execute destructive database operations.

Before running migrations, inspect pending changes.

## 4.7 Security Configuration

Inspect the bundle's security requirements.

Determine whether it requires:

- User entities.
- User providers.
- Password hashing.
- Authentication routes.
- Access-control rules.
- Roles and permissions.
- CSRF protection.
- Password reset functionality.

Integrate with existing Symfony Security configuration.

Do not replace existing firewalls, user providers, authenticators, or access-control rules.

## 4.8 Frontend Configuration

Verify the frontend requirements of the bundle.

Inspect whether the application uses:

- AssetMapper.
- Webpack Encore.
- Importmap.
- Another supported asset pipeline.

Do not introduce a second frontend build system unnecessarily.

Ensure required JavaScript controllers, stylesheets, and frontend dependencies are available.

Verify TinyMCE integration and asset loading.

## 4.9 Environment Configuration

Inspect the bundle for required environment variables and external services.

Update `.env` or `.env.example` only when necessary.

Never overwrite existing environment variables.

Never commit passwords, database credentials, API keys, or other secrets.

Document all required settings.

## 4.10 Installation Validation

Execute applicable validation commands:

```bash
composer validate
composer check-platform-reqs

php bin/console cache:clear
php bin/console lint:container
php bin/console lint:twig templates/
php bin/console debug:router
php bin/console doctrine:mapping:info
```

Verify:

- Bundle autoloading.
- Bundle registration.
- Service container registration.
- Twig namespace resolution.
- Required templates.
- Doctrine mappings.
- Route availability.
- Security configuration.
- Frontend assets.
- Mailer configuration.

Do not report successful installation when validation has failed.

---

# 5. Issue-Driven Development Workflow

All development work MUST be tracked through existing GitHub Issues and Pull Requests.

Agents are implementation contributors, not project backlog managers.

## 5.1 Source of Work

Before beginning development, inspect the repository's existing GitHub Issues.

Review:

1. Open issues.
2. Issue descriptions.
3. Issue labels.
4. Issue comments.
5. Existing checklists.
6. Assigned developers.
7. Existing branches.
8. Associated pull requests.

Prioritize:

1. Security issues.
2. Critical bugs.
3. High-priority bugs.
4. Features explicitly requested in existing issues.
5. Remaining improvements and maintenance.

Do not begin blocked work or work that lacks sufficient information.

## 5.2 Agents Cannot Create Issues

Agents MUST NOT:

- Create GitHub Issues.
- Create security advisories.
- Create feature requests.
- Create bug reports.
- Create enhancement requests.
- Convert their own observations into new issues.
- Expand an existing issue into unrelated work.

Only the repository owner or an authorized human contributor may create issues.

If an agent discovers an untracked problem:

1. Record the finding in working notes.
2. Describe the problem and potential impact.
3. Provide technical evidence and relevant file paths.
4. Notify the repository owner.
5. Wait for an authorized human to create an issue.

Never bypass this restriction through another GitHub interface or API.

## 5.3 One Issue at a Time

**An agent may work on only ONE issue or checklist item at a time.**

This is mandatory regardless of task complexity, priority, or estimated implementation time.

An agent must:

1. Select one existing issue or one checklist item.
2. Create its dedicated Git branch.
3. Complete the implementation.
4. Run the required tests.
5. Commit and push its changes.
6. Create its pull request.
7. Report the submission.
8. Stop and wait for further instructions.

An agent MUST NOT begin another work item while its current assignment remains incomplete or unsubmitted.

## 5.4 Checklist Item Processing

Each individual checklist item represents an independent work item.

For example:

```markdown
- [ ] Implement CMS page management
- [ ] Add blog category support
- [ ] Implement image uploads
- [ ] Add sitemap integration
```

These represent four separate development tasks.

For each item:

1. Identify the unchecked item.
2. Verify it is not already being addressed.
3. Select one item.
4. Create a dedicated branch.
5. Implement only that item.
6. Run relevant tests.
7. Submit a dedicated pull request.
8. Reference the parent issue and checklist item.

Do not combine checklist items.

Do not mark checklist items complete.

The repository owner or authorized human contributor is responsible for updating the issue checklist after the pull request is reviewed and merged.

## 5.5 Concurrent Agent Restrictions

When multiple agents are operating:

- Each agent must have a distinct assigned issue or checklist item.
- No two agents may work on the same work item.
- Agents must check existing branches and pull requests before starting.
- Agents must not modify another agent's working branch.
- Shared files and dependencies must be considered before parallel work is authorized.

The repository owner coordinates assignments and resolves conflicts.

## 5.6 Branch Naming

Every work item MUST have its own Git branch.

Use:

```text
feature/issue-123-description
bugfix/issue-123-description
security/issue-123-description
maintenance/issue-123-description
```

For checklist items:

```text
feature/issue-123-item-1-description
bugfix/issue-123-item-2-description
security/issue-123-item-3-description
```

Use the actual issue number.

Before creating a branch:

1. Verify the current branch.
2. Ensure the working directory is clean.
3. Fetch the latest remote changes.
4. Update the designated base branch.
5. Check whether the intended branch already exists.
6. Create the new branch from the designated base branch.

Never perform development work directly on `main`, `master`, or another protected base branch.

Never overwrite another developer's branch.

## 5.7 Blocked Work

If an agent cannot complete its assignment:

1. Stop implementation.
2. Preserve the current branch and changes.
3. Document the blocker.
4. Report the issue and progress to the repository owner.
5. Wait for instructions.

Do not silently abandon the task or begin another issue.

## 5.8 Pull Request Requirements

Every completed work item MUST result in a dedicated pull request.

Pull requests must:

- Target the designated base branch.
- Reference the existing issue.
- Identify the checklist item when applicable.
- Explain what was implemented.
- Explain why the change was necessary.
- Identify files created or modified.
- Describe testing performed.
- Document known limitations.
- Include relevant security considerations.

Use descriptive titles.

Example:

```text
[CMS] Implement blog category management
```

Use the following description structure:

```markdown
## Summary

Describe the implementation.

## Related Issue

Closes #123

## Checklist Item

Identify the specific checklist item.

## Changes

- Implementation changes.
- Configuration changes.
- New files.

## Testing

- Tests executed.
- Validation results.

## Security Considerations

Describe security implications.

## Outstanding Work

Identify anything incomplete.
```

For individual checklist items within a larger issue, reference the parent issue without automatically closing it.

Do not use an automatic closing keyword unless the entire issue is resolved.

## 5.9 Commit Requirements

Commits must be focused and descriptive.

Examples:

```text
feat: add blog category management
fix: correct CMS page rendering
security: enforce authorization on admin routes
refactor: improve content repository
test: add registration controller tests
```

Do not:

- Commit unrelated changes.
- Include temporary debugging code.
- Commit secrets.
- Include generated files unless required.
- Rewrite shared branch history without authorization.
- Force-push shared branches without authorization.

## 5.10 Work Completion

An agent's work is considered submitted only after:

1. Implementation is complete.
2. Relevant tests have been executed.
3. Changes have been committed.
4. The branch has been pushed.
5. A pull request has been created.
6. The pull request references the appropriate issue.

The agent must report:

- Issue number.
- Checklist item, if applicable.
- Branch name.
- Pull request URL.
- Implementation summary.
- Tests executed.
- Outstanding concerns.

The agent must stop and wait for further instructions before selecting another work item.

**ONE AGENT = ONE ACTIVE ISSUE OR CHECKLIST ITEM = ONE BRANCH = ONE PULL REQUEST.**

---

# 6. Security Issues and Vulnerabilities

Security problems follow exactly the same issue-driven development workflow as other work.

Security work is not exempt from branch and pull request requirements.

## 6.1 Security Issue Selection

Identify security issues using labels such as:

- security
- vulnerability
- authentication
- authorization
- csrf
- injection
- permissions

Security issues receive the highest development priority.

Agents may work on existing security issues but MUST NOT create security issues or advisories.

If an agent discovers an undocumented vulnerability, it must notify the repository owner privately and wait for an authorized issue.

## 6.2 Security Implementation

Every security issue or individual security checklist item MUST have:

1. An existing authorized GitHub issue.
2. A dedicated security branch.
3. An isolated implementation.
4. Appropriate security tests.
5. A dedicated pull request.
6. Human review before merging.

Examples:

```text
security/issue-145-fix-access-control
security/issue-146-prevent-csrf-bypass
security/issue-147-fix-password-reset
```

Do not combine unrelated security fixes.

## 6.3 Security Review Areas

Depending on the issue, inspect:

- Authentication.
- Authorization.
- Role enforcement.
- CSRF protection.
- Session management.
- Password handling.
- Password reset workflows.
- User registration.
- Input validation.
- SQL injection.
- Cross-site scripting.
- File uploads.
- File access permissions.
- Twig output escaping.
- Route access restrictions.
- Doctrine queries.
- Environment variables and secrets.
- Dependency vulnerabilities.

Do not disable security protections to make tests pass.

Do not introduce hardcoded credentials, tokens, passwords, or private keys.

Do not expose sensitive vulnerability details in public pull request descriptions when the issue is designated for confidential handling.

## 6.4 Security Testing

Where applicable, include tests demonstrating:

- The vulnerability exists before the fix.
- The vulnerability is prevented after the fix.
- Legitimate functionality continues to work.
- Unauthorized users cannot access protected functionality.
- Invalid input is handled safely.

Run relevant automated security checks when available.

Review Composer dependencies for known vulnerabilities when dependency changes are involved.

## 6.5 Security Pull Request Review

Security pull requests require human review before merging.

Agents must not:

- Merge their own security pull requests.
- Disable branch protection.
- Bypass required approvals.
- Publish security advisories.
- Independently disclose vulnerabilities.
- Modify repository security settings.

The repository owner is responsible for approving, merging, and coordinating security disclosures.

---

# 7. Agent Permissions and Work Boundaries

Agents operate as implementation contributors, not project maintainers.

| Operation | Permission |
|---|---|
| Read GitHub issues | Allowed |
| Read issue comments | Allowed |
| Select existing issues | Allowed |
| Select checklist items | Allowed |
| Create Git branches | Allowed |
| Modify source code | Allowed |
| Create tests | Allowed |
| Commit changes | Allowed |
| Push working branches | Allowed |
| Create pull requests | Allowed |
| Comment on relevant pull requests | Allowed |
| Create GitHub issues | Prohibited |
| Create security advisories | Prohibited |
| Modify issue descriptions | Prohibited |
| Modify issue checklists | Prohibited |
| Merge pull requests | Prohibited |
| Change branch protection | Prohibited |
| Delete repository branches | Prohibited |
| Publish releases | Prohibited |

The repository owner retains control of project management, backlog creation, approvals, merging, and releases.

---

# 8. PHP Coding Standards and PHP-CS-Fixer

All PHP code contributed to Selene CMS MUST comply with the project's coding standards.

## 8.1 PHP-CS-Fixer Requirement

Before creating ANY pull request involving PHP code, the agent MUST run PHP-CS-Fixer.

Use the existing project configuration if available.

Inspect:

- `.php-cs-fixer.php`
- `.php-cs-fixer.dist.php`
- `.php-cs-fixer.dist`
- `composer.json`

Do not introduce conflicting coding standards or overwrite existing configuration.

If PHP-CS-Fixer is unavailable, report the problem and resolve its installation through an authorized work item before proceeding.

## 8.2 Formatting

Run PHP-CS-Fixer in fix mode:

```bash
vendor/bin/php-cs-fixer fix
```

If the project uses a different executable path or configuration, use the appropriate command.

After formatting:

1. Inspect modified files.
2. Review the Git diff.
3. Ensure formatting did not introduce unintended changes.
4. Run relevant tests again.
5. Ensure all intended formatting changes are included in the branch.

## 8.3 Dry-Run Validation

After formatting, execute:

```bash
vendor/bin/php-cs-fixer fix --dry-run --diff
```

The command must complete successfully before creating a pull request.

If violations remain:

- Correct them.
- Run fix mode again.
- Repeat validation.

Do not submit a pull request with outstanding PHP-CS-Fixer violations.

## 8.4 Pull Request Formatting Checklist

- [ ] PHP-CS-Fixer executed in fix mode.
- [ ] PHP-CS-Fixer dry-run validation passed.
- [ ] Git diff reviewed.
- [ ] Relevant automated tests passed.
- [ ] No unrelated formatting changes included.
- [ ] All changes belong to the assigned issue.

**No pull request involving PHP code may be created until PHP-CS-Fixer has been executed successfully and dry-run validation has passed.**

This applies to features, bug fixes, maintenance, and security changes.

---

# 9. Automated Testing and Validation

All changes must be tested before pull request submission.

## 9.1 Testing Requirements

Use appropriate testing strategies:

- Unit tests for individual services.
- Functional tests for controllers and routes.
- Integration tests for Doctrine mappings.
- Dependency injection container tests.
- Twig rendering tests.
- Security and authorization tests.

Test infrastructure may use a Symfony application and test kernel, but production bundle code must remain application-independent.

## 9.2 Validation Commands

Where applicable, execute:

```bash
composer validate
composer check-platform-reqs

php bin/console cache:clear
php bin/console lint:container
php bin/console lint:twig templates/
php bin/console debug:router
php bin/console doctrine:mapping:info
```

Run the project's automated tests:

```bash
php bin/phpunit
```

If the project uses a different PHPUnit executable or configuration, use the existing project convention.

## 9.3 Git Validation

Before submitting a pull request:

```bash
git diff --check
git status
git diff
```

Review all changes.

Ensure no unrelated modifications, secrets, debugging code, or generated files have been included.

## 9.4 Test Failures

Do not conceal failed checks.

Do not report successful tests when they were not executed successfully.

If a test cannot be executed, document why in the pull request.

If an existing unrelated failure prevents validation, distinguish it from failures introduced by the current implementation.

## 9.5 Compatibility Testing

Respect the PHP and Symfony constraints declared by the bundle.

Do not introduce APIs that are unavailable in supported Symfony versions.

When practical, test against multiple supported PHP and Symfony combinations.

The compatibility matrix must be based on actual Composer dependency resolution, not assumptions.

---

# 10. Doctrine and Database Migration Policy

Database changes must preserve compatibility with existing Symfony applications.

## 10.1 Doctrine Requirements

Agents must:

- Use Doctrine ORM for supported persistence functionality.
- Define entity relationships explicitly.
- Use appropriate repositories.
- Preserve existing mappings.
- Avoid unnecessary schema changes.
- Consider existing installations when changing entities.

## 10.2 Migration Ownership

**Database migrations are handled by the host Symfony application. They are NOT part of the bundle.**

The bundle owns its entities and Doctrine mappings. The host application generates, reviews, versions, and runs the migrations for them.

Agents MUST NOT:

- Add migration files to the bundle repository.
- Add a migrations namespace or directory to the bundle.
- Configure or register migration paths on behalf of the host application.

When a change affects the database schema, agents MUST:

- Express the change in the entity mappings.
- Consider existing installations, for example by making new columns nullable or giving them defaults.
- Document the schema change in the README and the pull request.
- Tell host application developers to generate, review, and run a migration, for example:

```bash
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
```

## 10.3 Destructive Operations

Agents MUST NOT automatically:

- Drop existing tables.
- Delete existing records.
- Recreate the host database.
- Execute destructive migrations without authorization.
- Assume the database is exclusively owned by Selene CMS.

Pending migrations must be inspected and explained before execution.

The repository owner or authorized application operator controls production migration execution.

---

# 11. Public API and Backward Compatibility

Selene CMS is a reusable Symfony Bundle.

Its public interfaces may be used by external Symfony applications and third-party developers.

Agents MUST preserve backward compatibility unless an existing issue explicitly authorizes a breaking change.

## 11.1 Public API Protection

Treat the following as public interfaces unless explicitly documented otherwise:

- Public PHP classes and interfaces.
- Service IDs and aliases.
- Dependency injection configuration.
- Bundle configuration keys.
- Doctrine entity classes and properties.
- Repository interfaces and methods.
- Route names and route parameters.
- Twig namespaces and component names.
- Event names and payloads.
- Console command names and arguments.
- Public configuration parameters.
- Documented extension points.

Before changing a public interface:

1. Search the repository for references.
2. Identify potential external application dependencies.
3. Determine whether the change is backward-compatible.
4. Document the impact.
5. Include appropriate tests.
6. Explain the change in the pull request.

## 11.2 Deprecation Policy

When replacing a public interface:

- Prefer introducing a replacement before removing the original.
- Deprecate the old interface where appropriate.
- Document the replacement.
- Provide migration guidance.
- Avoid removing deprecated functionality without an authorized breaking-change issue.

Do not silently rename public classes, services, routes, configuration keys, or Twig components.

## 11.3 Semantic Versioning

Follow semantic versioning:

- PATCH: Backward-compatible bug fixes.
- MINOR: Backward-compatible features and enhancements.
- MAJOR: Breaking changes.

Agents MUST NOT independently change package versions.

Version changes require repository owner authorization.

## 11.4 Compatibility Testing

When modifying public interfaces, test existing functionality and relevant integration points.

Verify that changes work within the bundle's declared PHP and Symfony compatibility constraints.

**Public interfaces belong to the bundle's consumers as much as they belong to the bundle's implementation.**

---

# 12. Security Architecture and Authorization

Security is a fundamental responsibility of Selene CMS.

All agents must consider security implications when implementing or modifying functionality.

## 12.1 Authentication and Authorization

Do not assume that authentication automatically grants administrative privileges.

All protected functionality must have appropriate authorization checks.

Agents must:

- Use Symfony Security mechanisms.
- Enforce authorization at appropriate controller and service boundaries.
- Use roles and permissions consistently.
- Protect administrative routes.
- Prevent unauthorized access to CMS functionality.
- Respect existing host application security configuration.
- Avoid replacing authentication mechanisms without authorization.

Where appropriate, use:

- Symfony authorization checker.
- Symfony voters.
- Access-control configuration.
- Role hierarchy.

Do not hardcode administrative access based solely on a user being logged in.

## 12.2 Input Validation

All externally supplied input must be validated.

Consider input originating from:

- HTTP requests.
- Forms.
- URL parameters.
- Uploaded files.
- API requests.
- Database records.
- External integrations.
- User-generated content.

Use Symfony Validator and appropriate form constraints where applicable.

Never trust user-submitted data.

## 12.3 XSS and Output Encoding

Prevent cross-site scripting vulnerabilities.

- Use Twig's automatic escaping.
- Avoid the `raw` filter unless content has been appropriately sanitized.
- Sanitize HTML content when rich text is intentionally supported.
- Validate URLs before rendering.
- Do not construct executable JavaScript from untrusted input.
- Ensure user-generated content is rendered safely.

CMS content must not be assumed safe merely because it is stored in the database.

## 12.4 CSRF Protection

Use Symfony CSRF protection for state-changing operations where applicable.

Pay particular attention to:

- Login and registration forms.
- Content creation and editing.
- Administrative actions.
- File management.
- Account management.
- Password-related functionality.

Do not disable CSRF protection to resolve a form or testing problem.

## 12.5 File Upload Security

File upload functionality must consider:

- File type validation.
- MIME type validation.
- File size restrictions.
- Filename sanitization.
- Storage permissions.
- Path traversal protection.
- Unauthorized file access.
- Dangerous file execution.
- Image processing and validation.

Never trust filenames or MIME types supplied by browsers.

Do not allow uploaded files to execute as server-side code.

## 12.6 Password and Account Security

Use Symfony's supported password hashing mechanisms.

Never:

- Store plaintext passwords.
- Log passwords or reset tokens.
- Expose password reset tokens unnecessarily.
- Reuse expired reset tokens.
- Bypass password validation.
- Reveal whether an account exists through unnecessarily informative authentication errors.

Follow the installed Reset Password Bundle's supported implementation.

## 12.7 Database Security

Use Doctrine ORM and parameterized queries.

Do not construct SQL queries by concatenating untrusted input.

Apply appropriate access controls to content and user-related records.

Do not expose internal database information in public error messages.

## 12.8 Security Configuration Ownership

Selene CMS must integrate with the host application's Symfony Security configuration.

Do not assume the bundle owns the entire authentication system.

Avoid replacing existing firewalls, user providers, authenticators, or access-control rules.

Document required security configuration.

## 12.9 Security Findings

If an agent discovers a vulnerability not covered by an existing issue:

1. Stop work on the vulnerability.
2. Preserve relevant technical evidence.
3. Notify the repository owner through an appropriate private channel.
4. Wait for an authorized security issue before implementing the fix.

Agents must not create security issues or advisories.

Do not disclose sensitive vulnerability details publicly without repository owner authorization.

## 12.10 Security Testing

Security-related changes must include appropriate tests.

Test both authorized and unauthorized behavior.

Where applicable, test:

- Authentication failures.
- Authorization failures.
- CSRF validation.
- Invalid input.
- XSS prevention.
- File upload restrictions.
- Password reset behavior.
- Access to protected routes.

Security changes require human review before merging.

---

# 13. Documentation Standards

Documentation is part of every feature's implementation.

Agents MUST maintain accurate documentation when introducing or changing public functionality.

## 13.1 README Requirements

The primary README must describe:

- What Selene CMS provides.
- Supported PHP versions.
- Supported Symfony versions.
- Composer installation.
- Required companion packages.
- Bundle registration.
- Configuration.
- Database setup.
- Database migration steps for the host application.
- Routing.
- Security integration.
- Twig templates and overrides.
- Frontend asset requirements.
- Available CMS functionality.

Documentation must describe the bundle as a reusable Symfony Bundle, never as a standalone application.

## 13.2 Feature Documentation

When adding or changing functionality, update relevant documentation.

This includes:

- New configuration options.
- New services.
- New entities.
- New repositories.
- New routes.
- New Twig components.
- New console commands.
- New environment variables.
- New dependencies.
- New installation requirements.
- New security requirements.

Do not introduce undocumented configuration requirements.

## 13.3 Installation Documentation

Installation instructions must be written for an existing Symfony application.

Explain:

1. Composer installation.
2. Required dependency resolution.
3. Bundle registration.
4. Configuration requirements.
5. Database migration requirements.
6. Routing requirements.
7. Security integration.
8. Required host application templates.
9. Frontend asset integration.
10. Installation validation.

Never instruct users to replace their Symfony application with a separate Selene CMS application.

## 13.4 Code Documentation

Use PHPDoc where it improves understanding of public APIs, complex methods, services, and extension points.

Document:

- Public method behavior.
- Parameters and return values.
- Exceptions.
- Important side effects.
- Required configuration.
- Integration requirements.

Avoid redundant comments that simply restate the code.

## 13.5 Pull Request Documentation Requirements

Every pull request must identify documentation changes.

If documentation is unnecessary, explicitly state why.

Do not claim functionality is documented when relevant documentation has not been updated.

---

# 14. Dependency Management

Selene CMS is a Composer-distributed package.

Dependencies must be managed carefully to preserve compatibility with existing Symfony applications.

## 14.1 Dependency Evaluation

Before introducing a new dependency, agents MUST:

1. Check whether PHP provides the required functionality.
2. Check whether Symfony provides the functionality.
3. Check whether an existing dependency already provides it.
4. Determine whether the dependency is compatible with supported PHP and Symfony versions.
5. Review its maintenance status.
6. Review its license.
7. Assess its security implications.
8. Explain why the dependency is necessary.

Avoid introducing dependencies for functionality that can reasonably be implemented using existing project components.

## 14.2 Composer Requirements

All runtime dependencies must be declared in the bundle's `composer.json`.

Development-only dependencies must be declared under `require-dev`.

Do not assume that a package installed in a developer's environment is available to every host application.

Do not rely on transitive dependencies when the bundle directly uses a package's classes or APIs. Declare the appropriate direct dependency.

## 14.3 Version Constraints

Respect the bundle's supported PHP and Symfony versions.

When modifying Composer constraints:

- Avoid unnecessarily restrictive version constraints.
- Avoid allowing unsupported major versions.
- Verify compatibility before widening constraints.
- Check dependency conflicts.
- Preserve supported Symfony compatibility.
- Do not blindly update all dependencies.

Do not use `minimum-stability: dev` as a workaround for dependency conflicts.

## 14.4 Dependency Updates

Dependency updates must be related to an existing issue or checklist item.

Before updating a dependency:

1. Identify why the update is necessary.
2. Check release notes and compatibility.
3. Check for deprecated APIs.
4. Run relevant tests.
5. Review Composer changes.
6. Check for known vulnerabilities.

Do not combine unrelated dependency updates into one work item.

## 14.5 Security Auditing

Run Composer security auditing when dependencies are introduced or modified:

```bash
composer audit
```

Investigate reported vulnerabilities.

Do not suppress security advisories simply to achieve a clean audit.

Remediation must follow the established security issue and pull request workflow.

## 14.6 Dependency Documentation

Document newly introduced runtime dependencies and additional configuration requirements.

Update installation instructions when a dependency changes installation requirements.

**Every dependency must have a clear purpose, a compatible version constraint, and a documented reason for inclusion.**

---

# 15. Release Management

Releases of Selene CMS are controlled by the repository owner.

Agents are implementation contributors and do not have independent release authority.

## 15.1 Release Authority

Agents MUST NOT independently:

- Publish Composer packages.
- Create GitHub releases.
- Create or push release tags.
- Change package versions.
- Publish release announcements.
- Merge release branches.
- Modify release automation.
- Publish security advisories.

These operations require explicit repository owner authorization.

## 15.2 Release Preparation

When authorized through an existing issue, agents may prepare release-related changes.

This may include:

- Updating documentation.
- Preparing changelog entries.
- Identifying merged features.
- Identifying outstanding issues.
- Checking dependency compatibility.
- Running release validation.
- Identifying breaking changes.

Release preparation does not grant permission to publish a release.

## 15.3 Changelog

Maintain a changelog describing meaningful project changes.

Organize entries into:

- Added.
- Changed.
- Deprecated.
- Removed.
- Fixed.
- Security.

Only include changes that have actually been implemented and merged.

Do not include speculative features or incomplete work.

## 15.4 Versioning

Follow semantic versioning.

The repository owner determines when to increment the package version and which version number to release.

Do not independently change `composer.json` version information or create release tags.

## 15.5 Release Validation

Before a release is authorized, verify:

- Composer metadata.
- Supported PHP and Symfony versions.
- Automated test results.
- PHP-CS-Fixer compliance.
- Static analysis results where configured.
- Documentation accuracy.
- Changelog completeness.
- Dependency security.
- Package installation through Composer.
- Bundle registration and functionality in a host Symfony application.

**Agents may prepare releases when authorized, but only the repository owner controls publication and distribution.**

---

# 16. Installation Completion Report

When installation into a host Symfony application is complete, provide a report containing:

1. Selene CMS package version installed.
2. PHP and Symfony versions detected.
3. Companion packages installed or verified.
4. Bundles registered.
5. Configuration files created or modified.
6. Routes registered.
7. Twig templates created.
8. Doctrine mappings detected and migrations generated in the host application.
9. Security configuration changes.
10. Frontend dependencies configured.
11. Validation commands executed.
12. Outstanding issues or manual configuration requirements.

Include paths of all created and modified files.

---

# 17. Development Completion Report

When an agent finishes its assigned issue or checklist item, provide a report containing:

1. Issue number.
2. Checklist item, if applicable.
3. Branch name.
4. Pull request URL.
5. Summary of implementation.
6. Files created or modified.
7. Tests executed.
8. PHP-CS-Fixer results.
9. Security considerations.
10. Outstanding concerns.

The agent must not select another work item until explicitly instructed.

---

# 18. Fundamental Rules Summary

Every agent working on Selene CMS MUST follow these rules.

1. Selene CMS is a reusable Symfony Bundle, NOT a standalone Symfony application.
2. All work must be associated with an existing GitHub issue or checklist item.
3. Agents cannot create GitHub issues or security advisories.
4. One agent may work on only ONE issue or checklist item at a time.
5. Every work item gets its own Git branch.
6. Every completed work item gets its own pull request.
7. Agents cannot merge their own pull requests.
8. Security work follows the same issue, branch, and pull request workflow.
9. PHP-CS-Fixer MUST run successfully before any pull request involving PHP code.
10. Relevant automated tests MUST be executed before pull request submission.
11. Migrations belong to the host application, never the bundle. Document every database schema change.
12. Public APIs and backward compatibility must be protected.
13. New functionality must be documented.
14. Dependencies must be justified and compatible.
15. Agents cannot publish releases or change package versions without authorization.
16. Bundle templates belong inside the bundle; application-specific templates belong in the host application.
17. Existing host application files and configuration must never be blindly overwritten.
18. The bundle must remain independent of any particular host application's internal architecture.

---

# 19. Final Development Principle

The purpose of these instructions is to maintain Selene CMS as a stable, secure, reusable, and maintainable Symfony Bundle.

Agents are expected to implement clearly defined work, respect existing architecture, preserve backward compatibility, and submit independently reviewable changes.

The repository owner maintains control over:

- Project direction.
- Issue creation.
- Work assignments.
- Security issue creation.
- Pull request approvals.
- Merging.
- Versioning.
- Releases.
- Public distribution.

**Build reusable Symfony functionality. Preserve the host application's independence. Work one issue at a time. Test every change. Submit every completed task through a dedicated pull request.**
