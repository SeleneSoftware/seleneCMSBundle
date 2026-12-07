# Contributing to Selene CMS Bundle
We love your input! We want to make contributing to this project as easy and transparent as possible, whether it's:

- Reporting a bug
- Discussing the current state of the code
- Submitting a fix
- Proposing new features
- Becoming a maintainer

## AI Agents
AI coding agents, and anyone directing one, must follow [AGENTS.md](AGENTS.md). It sets stricter rules than this guide, including what agents are not allowed to do, such as creating issues, merging pull requests, or publishing releases. Where the two differ for an agent, AGENTS.md applies.

## We Develop with GitHub
We use GitHub to host code, to track issues and feature requests, and to accept pull requests.

## This Is a Symfony Bundle
Selene CMS is a reusable Symfony Bundle, not a standalone application. It is installed into an existing Symfony application, so please:

- Don't add a production kernel, an application bootstrap, a `public/` directory, `.env` files, or application-level configuration. A test kernel used only by tests is fine.
- Don't assume anything about the host application, such as its database, User entity, base layout, or frontend build tool.
- Don't overwrite a host application's files or configuration.
- Keep reusable templates inside the bundle, and let host applications override them.

See [AGENTS.md](AGENTS.md), sections 2 and 3, for the full architecture rules.

## How to Contribute Code
All code changes happen through pull requests, using [GitHub Flow](https://docs.github.com/en/get-started/using-github/github-flow).

1. Start from an [existing issue](https://github.com/SeleneSoftware/seleneCMSBundle/issues). If there isn't one for your change, open one first.
2. Take one issue, or one checklist item, at a time, and check that nobody else is already working on it.
3. Fork the repo and create a branch from `main`, unless the issue names another base branch.
4. Make your change, with tests and documentation (see below).
5. Run the code style and validation checks.
6. Open a pull request.

Don't tick off checklist items in issues. The maintainer does that after the pull request is reviewed and merged.

### Branch Names
Use the issue number and a short description, starting with `feature/`, `bugfix/`, `security/`, or `maintenance/`:

```text
feature/issue-123-blog-categories
bugfix/issue-123-item-2-login-redirect
```

### Commit Messages
Keep commits focused, and start the message with a type such as `feat:`, `fix:`, `security:`, `refactor:`, `test:`, or `docs:`:

```text
feat: add blog category management
fix: correct CMS page rendering
```

Never commit secrets, temporary debugging code, or unrelated changes.

### Pull Requests
Give the pull request a descriptive title, such as `[CMS] Implement blog category management`, and use this outline for the description:

```markdown
## Summary
What you implemented, and why.

## Related Issue
Closes #123

## Checklist Item
The specific item, if the issue has a checklist.

## Changes
Files and configuration you added or changed.

## Testing
What you ran, and the results. Say what you could not run, and why.

## Documentation
What you updated, or why no update is needed.

## Security Considerations

## Outstanding Work
Anything incomplete, and any known limitations.
```

If the pull request only covers one checklist item, refer to the issue without a closing keyword (use `Part of #123`), so the whole issue isn't closed.

## Coding Style
PHP code follows the rules in [`.php-cs-fixer.dist.php`](.php-cs-fixer.dist.php), which are based on the Symfony coding standard (4 spaces for indentation).

[PHP-CS-Fixer](https://github.com/PHP-CS-Fixer/PHP-CS-Fixer) is not currently listed in this project's `composer.json`, so you need to have it installed yourself. Before opening a pull request that touches PHP, run both commands and make sure the second one passes:

```bash
php-cs-fixer fix
php-cs-fixer fix --dry-run --diff
```

If it is installed under `vendor/`, use `vendor/bin/php-cs-fixer`. Review the diff afterwards, and don't include formatting changes unrelated to your work.

## Testing
Run these from the bundle's directory:

```bash
composer validate
git diff --check
```

The repository does not have an automated test suite yet. If your change calls for tests, put them under `tests/` and say in your pull request how to run them. Also try your change in a host Symfony application where you can, using the checks that apply:

```bash
composer check-platform-reqs
php bin/console cache:clear
php bin/console lint:container
php bin/console lint:twig templates/
php bin/console debug:router
php bin/console doctrine:mapping:info
```

## Compatibility
- Stay within the PHP, Symfony, and library versions declared in [`composer.json`](composer.json).
- Don't break public interfaces (classes, services, routes, configuration keys, entities, Twig names, console commands) unless the issue calls for a breaking change.
- Don't add database migrations to the bundle; the host application generates and runs them. Document any schema change in the README and your pull request.
- Justify any new dependency, declare it in `composer.json`, and run `composer audit`.
- Don't change the package version or create tags and releases. The maintainer handles those, following [semantic versioning](https://semver.org/).

## Documentation
Update the documentation whenever you add or change public functionality, configuration, dependencies, or installation steps.

## Reporting Bugs
We use [GitHub issues](https://github.com/SeleneSoftware/seleneCMSBundle/issues) to track public bugs. Report a bug by [opening a new issue](https://github.com/SeleneSoftware/seleneCMSBundle/issues/new).

**Great bug reports** tend to have:

- A quick summary and/or background
- Your PHP, Symfony, and Selene CMS Bundle versions
- Steps to reproduce
  - Be specific!
  - Give sample code if you can
- What you expected would happen
- What actually happens
- Notes (possibly including why you think this might be happening, or stuff you tried that didn't work)

People *love* thorough bug reports.

## Security Problems
Please don't report vulnerabilities in a public issue. Contact the maintainer privately, using the email address in the [LICENSE](LICENSE) file. Fixes for security issues also go through a dedicated branch and pull request, and need human review before merging.

## License
By contributing, you agree that your contributions will be licensed under the project's [MIT License](LICENSE).

## References
This document was adapted from the open-source contribution guidelines by [briandk](https://gist.github.com/briandk/3d2e8b3ec8daf5a27a62).
