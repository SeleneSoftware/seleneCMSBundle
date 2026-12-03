# AGENTS.md — Selene CMS Bundle Installation & Configuration

## 1. Project Overview

The project is **Selene CMS Bundle**, a content management system for Symfony applications.

- Composer package: `selenesoftware/cms-bundle`
- Package type: `symfony-bundle`
- Current package version: `0.0.12`
- Repository: https://github.com/SeleneSoftware/seleneCMSBundle
- License: MIT
- PHP: 8.1+
- Symfony: 6.4 / 7.x, subject to dependency compatibility
- Twig: 2.x / 3.x

The purpose of this document is to instruct AI coding agents to install, configure, and integrate Selene CMS into an existing Symfony application.

The installation must be repeatable, preserve existing application functionality, and avoid overwriting user-created files.

---

## 2. General Installation Rules

Before making changes:

1. Inspect the existing Symfony application.
2. Identify its Symfony and PHP versions.
3. Inspect its existing Composer dependencies.
4. Inspect `config/bundles.php`.
5. Inspect `config/packages/`.
6. Inspect `config/routes/`.
7. Inspect the existing Twig template structure.
8. Identify existing Doctrine configuration and database connections.
9. Identify existing security configuration.
10. Identify existing Symfony UX and frontend asset configuration.

Do not assume the application is a fresh Symfony installation.

Never overwrite existing application configuration without first inspecting it and merging the required changes.

Do not remove existing Composer dependencies unless explicitly requested.

All installation operations must be idempotent.

---

## 3. Install Selene CMS Bundle

Install the bundle using Composer:

```bash
composer require selenesoftware/cms-bundle:^0.0.12
```

Composer should automatically resolve and install the bundle's declared dependencies.

After installation:

1. Verify that the package exists under `vendor/selenesoftware/cms-bundle`.
2. Verify that Composer autoloading recognizes the bundle namespace.
3. Identify the actual bundle class from the package source.
4. Verify that Symfony Flex has registered the bundle.
5. If automatic registration is unavailable, register the bundle manually in `config/bundles.php`.

Do not invent the bundle class name. Inspect the package source and use its actual class.

---

## 4. Required Companion Packages

The following packages are required by Selene CMS.

Verify that all are installed and compatible with the application's Symfony and PHP versions.

### Twig

- `twig/extra-bundle`
- `twig/markdown-extra`
- `twig/twig`
- `league/commonmark`

### Symfony Components

- `symfony/security-bundle`
- `symfony/security-csrf`
- `symfony/form`
- `symfony/mime`
- `symfony/expression-language`
- `symfony/mailer`

### Administration

- `easycorp/easyadmin-bundle`

### Doctrine

- `doctrine/doctrine-bundle`
- `doctrine/orm`
- `symfony/orm-pack`

### Sitemap

- `presta/sitemap-bundle`

### Authentication

- `symfonycasts/reset-password-bundle`

### Symfony UX

- `symfony/ux-turbo`
- `symfony/ux-twig-component`
- `symfony/ux-toggle-password`

### Rich Text Editing

- `eckinox/tinymce-bundle`

These dependencies are declared in the CMS Bundle's Composer requirements.

Do not independently upgrade packages to their latest versions without checking compatibility.

Do not create duplicate Composer requirements or conflicting version constraints.

If a dependency is missing, resolve it through Composer while preserving the application's existing dependency constraints.

---

## 5. Bundle Registration and Configuration

Inspect the bundle source code to identify all required configuration files and integrations.

Verify registration of:

- Selene CMS Bundle
- EasyAdmin Bundle
- Doctrine Bundle
- Presta Sitemap Bundle
- Symfony UX bundles
- Reset Password Bundle
- TinyMCE Bundle

Symfony Flex should handle bundle registration where supported.

If manual registration is required, update `config/bundles.php`.

Inspect the installed bundle's configuration tree and extension class before creating configuration files.

Do not generate configuration options that are not supported by the installed package version.

### Configuration files

Inspect and configure the following areas as required:

- Doctrine ORM
- Twig
- Symfony Security
- Symfony Mailer
- EasyAdmin
- Sitemap
- Reset Password
- Symfony UX
- TinyMCE

Use the bundle's actual configuration extension alias.

Keep application-specific settings in the host application's `config/packages/` directory.

---

## 6. Routing

Inspect the CMS Bundle's route definitions.

Register the bundle's routes in the host Symfony application if they are not already automatically imported.

Use the actual route import path provided by the bundle.

Check for route conflicts before registering routes.

After installation, execute:

```bash
php bin/console debug:router
```

Verify that all CMS routes are available.

Do not replace or remove existing application routes.

---

## 7. Required Application Templates

During installation, the agent MUST create the following four Twig templates in the host Symfony application.

These files are mandatory and must exist when installation is complete.

### Required directory structure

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

### 7.1 Blog index

**File:** `templates/blog/index.html.twig`

Create the primary blog listing page.

Requirements:
- Extend the application's base layout when one exists.
- Display a page title.
- Provide a container for published blog posts.
- Support iteration over a collection of blog posts.
- Display each post's title, publication date, summary, and featured image when available.
- Provide a link to view individual posts when a detail route exists.
- Display a friendly empty-state message when no posts are available.
- Use valid Twig syntax.

### 7.2 Security login

**File:** `templates/security/login.html.twig`

Create the Symfony authentication login page.

Requirements:
- Extend the application's base layout.
- Display the login form.
- Include username or email and password fields, according to the configured authenticator.
- Include CSRF protection.
- Display authentication errors.
- Preserve the submitted username when appropriate.
- Include a password visibility control if Symfony UX Toggle Password is configured.
- Include a link to password recovery when the reset-password functionality is available.

Use Symfony's supported authentication form variables and conventions.

### 7.3 User registration

**File:** `templates/registration/register.html.twig`

Create the user registration page.

Requirements:
- Extend the application's base layout.
- Display the registration form.
- Include all fields defined by the registration form type.
- Display field validation errors.
- Include password confirmation when required.
- Include CSRF protection.
- Provide a submit button.
- Include a link to the login page.

Do not assume a particular registration form structure. Inspect the registration controller and form type first.

### 7.4 Confirmation email

**File:** `templates/confirmation_email.html.twig`

Create the email confirmation template.

Requirements:
- Use email-compatible HTML.
- Include the application's name or branding when available.
- Welcome the registered user.
- Explain that their email address must be verified.
- Display a confirmation link.
- Include the confirmation link expiration period when configured.
- Include a fallback plain-text URL for clients that do not support linked buttons.
- Include a message explaining that the recipient can ignore the email if they did not register.

Use the actual variables provided by the registration or email-confirmation service.

Do not invent variable names or confirmation routes.

### 7.5 Template implementation rules

Before creating the templates:

1. Inspect existing controllers.
2. Inspect form types.
3. Inspect authentication configuration.
4. Inspect registration and email-confirmation logic.
5. Identify the actual Twig variables passed by each controller.
6. Identify the application's existing base layout.
7. Identify existing route names.

When an existing template is present:
- Inspect it before modifying it.
- Preserve existing application functionality.
- Only modify it when necessary to satisfy the CMS integration.

When a template does not exist:
- Create it.
- Use valid Twig syntax.
- Follow the application's existing styling conventions.
- Avoid hardcoded route names when an actual route name can be identified.

### 7.6 Template validation

After creating all four templates, execute:

```bash
php bin/console lint:twig templates/
```

Verify that all four files exist:

```bash
test -f templates/blog/index.html.twig
test -f templates/security/login.html.twig
test -f templates/registration/register.html.twig
test -f templates/confirmation_email.html.twig
```

All four checks must pass before reporting installation completion.

## 8. Doctrine and Database Setup

Inspect the bundle for:

- Doctrine entities
- Entity mappings
- Repository classes
- Custom Doctrine types
- Lifecycle callbacks
- Entity listeners
- Migration files

Ensure Doctrine recognizes the bundle's entity mappings.

If the bundle provides migrations, ensure they are available to the host application.

Do not automatically execute destructive database operations.

If migrations are required:

```bash
php bin/console doctrine:migrations:status
php bin/console doctrine:migrations:migrate
```

The agent must explain pending migrations before executing them.

Never drop or recreate an existing database as part of installation.

---

## 9. Security Configuration

Inspect the bundle's security requirements.

Determine whether it requires:

- User entities
- User providers
- Password hashing
- Authentication routes
- Access control rules
- Roles and permissions
- CSRF protection
- Password reset functionality

Integrate with the existing Symfony security configuration.

Do not replace existing firewalls, user providers, authenticators, or access-control rules.

If CMS-specific roles are required, document them and configure them without weakening existing security.

Verify that administrative routes are protected appropriately.

---

## 10. Frontend and Symfony UX

Verify the installation of:

- Symfony UX Turbo
- Symfony UX Twig Component
- Symfony UX Toggle Password

Inspect the application's frontend build system.

Determine whether the application uses:

- AssetMapper
- Webpack Encore
- Importmap
- Another supported asset pipeline

Do not introduce a second frontend build system unnecessarily.

Ensure required JavaScript controllers, stylesheets, and frontend dependencies are available.

Verify that TinyMCE is correctly integrated and that its assets load.

---

## 11. Environment Configuration

Inspect the bundle for environment variables and external service requirements.

Update `.env` or `.env.example` only when required.

Never overwrite existing environment variables.

Never commit passwords, database credentials, API keys, or other secrets.

Document any required settings and their purpose.

---

## 12. Installation Validation

After installation and configuration, execute the following checks where applicable:

```bash
composer validate
composer check-platform-reqs

php bin/console cache:clear
php bin/console lint:container
php bin/console lint:twig templates/
php bin/console debug:router
php bin/console doctrine:mapping:info
```

Also verify:

- Bundle autoloading
- Bundle registration
- Service container registration
- Twig namespace resolution
- Required templates
- Doctrine mappings
- Route availability
- Security configuration
- Frontend assets
- Mailer configuration

Resolve errors introduced by the installation.

Do not conceal failed checks or report successful installation when validation has failed.

---

## 13. Installation Completion Report

When installation is complete, provide a report containing:

1. Selene CMS package version installed.
2. PHP and Symfony versions detected.
3. Companion packages installed or verified.
4. Bundles registered.
5. Configuration files created or modified.
6. Routes registered.
7. Twig templates created.
8. Doctrine mappings and migrations detected.
9. Security configuration changes.
10. Frontend dependencies configured.
11. Validation commands executed.
12. Outstanding issues or manual configuration requirements.

Include the paths of all created and modified files.

---

## 14. Important Development Principles

The following rules are mandatory:

- Preserve existing Symfony application functionality.
- Never overwrite user-created files without inspecting them.
- Prefer configuration merging over replacement.
- Respect Composer dependency constraints.
- Use Symfony best practices.
- Use Twig best practices.
- Follow PSR-4 autoloading conventions.
- Use dependency injection rather than manually instantiating services.
- Avoid deprecated Symfony APIs.
- Keep installation repeatable.
- Do not fabricate bundle functionality or configuration.
- Inspect the actual Selene CMS source before generating files.
- Ensure every created template corresponds to an actual CMS requirement.

The goal is a fully integrated Selene CMS installation, not simply a successful Composer installation.
