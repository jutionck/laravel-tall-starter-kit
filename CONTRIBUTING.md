# Contributing to Laravel TALL Starter Kit

First off, thank you for considering contributing to the Laravel TALL Starter Kit! It's people like you that make open-source software such a great community to learn, inspire, and create.

By participating in this project, you agree to abide by the [Code of Conduct], and we expect everyone to follow standard professional open-source etiquette.

---

## 🚀 How Can I Contribute?

### Reporting Bugs
If you find a bug in the source code, you can help us by [submitting an issue](#) to our GitHub Repository. Even better, you can submit a Pull Request with a fix.

### Suggesting Enhancements
If you have an idea for a new feature or an enhancement, please submit an issue detailing:
1. The clear use case for the feature.
2. How it aligns with the philosophy of a "Starter Kit" (keeping it lightweight, flexible, and generic).
3. Any visual mockups or structural design thoughts.

### Pull Requests
1. **Fork the repo** and create your branch from `main`.
2. **Branch Naming**: Use descriptive prefixes like `feature/amazing-new-slider`, `fix/login-bug`, or `docs/update-readme`.
3. If you've added code that should be tested, add tests.
4. Ensure the test suite passes (`php artisan test`).
5. Run the code styler (`./vendor/bin/pint`).
6. Issue that pull request!

---

## 🎨 Styleguides

### Code Style
This project follows the **PSR-12** coding standard and standard default Laravel conventions.
We strictly use **Laravel Pint** to enforce code style. Before making a commit or opening a PR, always run:
```bash
./vendor/bin/pint
```

### Component Guidelines
- **Blade Components**: Use the `x-ui.*` namespace for generic UI components to ensure they do not clash with future application logic. 
- **Tailwind**: Do not write inline styles `style="..."` if a Tailwind utility exists. Stick to the generic `primary`, `secondary` color aliases so that the dynamic theming system functions correctly over your new component.

---

## 🔄 Upgrading Laravel Versions

As a Starter Kit, one of the primary goals is maintaining seamless compatibility with future major Laravel releases (e.g., Laravel 11, 12). 

To ensure the kit remains trivially upgradable:
1. **Zero Core Modifications**: Do not alter `public/index.php`, deep HTTP Kernels, or core Service Providers unless absolutely necessary.
2. **Dependency Minimalism**: Avoid adding third-party packages to `composer.json` or `package.json` unless they provide immense, irreplaceable value. Every package is a potential blocker for a Laravel upgrade.
3. **Upgrade Command**: You can routinely keep your dependencies fresh by running the provided make command (if available) or standard composer routines:
   ```bash
   composer update --with-all-dependencies
   npm update
   ```
4. **Major Version Bumps**: When a new major Laravel version is released, an official "Upgrade PR" will be opened traversing the changes highlighted in the official [Laravel Upgrade Guide](https://laravel.com/docs/upgrade).

## ❤️ Getting Help
If you need help or get stuck, feel free to open a Discussion on the repository. We're happy to help you get your PR across the finish line!
