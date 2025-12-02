# Project Requirements Document (PRD)

## 1. Project Overview

Thejoflowers-KOS is a starter kit designed to help developers quickly build Single Page Applications (SPAs) using a proven combination of Laravel, Inertia.js, and Vue.js. It provides out-of-the-box user authentication, a task management CRUD example, and modern asset tooling, so you can skip the time-consuming initial setup and focus on your unique application features.

This kit is being built to address the common pain of configuring a full-stack SPA from scratch—tying together backend routing, frontend rendering, styling, and build tools. Key objectives for this first version are:

-  Provide secure registration, login, and logout flows.
-  Demonstrate data flow with a simple Tasks CRUD example.
-  Offer a fast development setup with Vite, Bootstrap, and Materialize CSS.
-  Ensure the codebase follows conventions and is easy to extend.  

Success will be measured by how quickly a developer can clone the repo, run setup commands, and have a working SPA with authentication and task management.

## 2. In-Scope vs. Out-of-Scope

### In-Scope (Version 1.0)

-  User Authentication: registration, login, logout, password reset using Laravel’s built-in scaffolding.
-  Task Management Module: create, read, update, delete tasks with Laravel controllers, Eloquent models, and Vue components.
-  SPA Navigation: use Inertia.js to drive server-side routing and client-side rendering without a separate REST API.
-  Modern Build Tooling: Vite integration for asset compilation, hot module replacement, and optimized production builds.
-  Responsive Styling: Bootstrap and Materialize CSS included for layout and components.
-  UUID-Based Keys: models generate UUID primary keys via a reusable trait.
-  Basic Testing: sample PHPUnit unit and feature tests for authentication and TaskController.

### Out-of-Scope (Planned for Later Phases)

-  Role-Based Access Control (RBAC) and multi-role permissions.
-  File uploads (images, attachments) and media management.
-  Full-text search or advanced filtering on tasks.
-  Third-party integrations (e.g., payment gateways, external APIs).
-  Mobile-specific builds (e.g., React Native, native SwiftUI).
-  CI/CD pipeline and deployment automation.
-  Comprehensive end-to-end (E2E) tests.

## 3. User Flow

When an end user first visits the application, they see a welcome screen prompting them to register or log in. After choosing to register, they fill out a simple form (name, email, password), submit, and are automatically logged in. Upon successful login, the user lands on the main Dashboard page, which displays a list of tasks and a navigation bar at the top.

From the Dashboard, users can click “Create Task” to open a modal or page with a form for Title and Description, then submit to add a new task. Tasks appear in a paginated list where users can click “Edit” next to any task, update its details, and save changes without a full page reload. They can also delete tasks via a delete button. The navigation bar includes a logout link that signs the user out and returns them to the login screen—all handled seamlessly using Inertia.js for a fluid SPA experience.

## 4. Core Features

-  **Authentication Module**: Registration, login, logout, password reset, and email confirmation hooks.
-  **Task CRUD**: TaskController (index, create, store, edit, update, destroy), Task Eloquent model, and corresponding Vue pages/components.
-  **SPA Routing**: Inertia.js intercepts links and form submissions to deliver JSON + component updates instead of full page reloads.
-  **Layouts & Components**: BaseLayout and MaterializeLayout wrap page components; reusable Navbar, Sidebar, AppFooter.
-  **Asset Management**: Vite for JS/CSS bundling, HMR in development, and minified assets in production.
-  **Styling**: Bootstrap grid/utilities and Materialize CSS for form elements and basic theming.
-  **UUID Primary Keys**: A HasUuid trait applied to models for non-sequential identifiers.
-  **Testing**: PHPUnit test files for unit tests (models) and feature tests (controllers, HTTP endpoints).

## 5. Tech Stack & Tools

-  **Backend Framework**: Laravel (PHP 8.x) with Eloquent ORM and built-in authentication scaffolding.
-  **Frontend Framework**: Vue.js 3 for reactive components.
-  **Bridging Layer**: Inertia.js to connect Laravel controllers directly to Vue components.
-  **Build Tool**: Vite for fast module replacement and optimized production builds.
-  **Database**: MySQL (configurable via `.env`).
-  **Styling Frameworks**: Bootstrap 5 and Materialize CSS.
-  **Package Managers**: Composer (PHP) and NPM/Yarn (JS).
-  **Testing**: PHPUnit for PHP tests.
-  **Development Tools**: Node.js, IDEs like VS Code with ESLint (for JS) and PHP CS Fixer or Laravel Pint (for PHP).

## 6. Non-Functional Requirements

-  **Performance**: Initial page load ≤ 2 seconds on a typical broadband connection; hot module reload ≤ 200ms.
-  **Security**: CSRF protection on all forms, input validation, escaped output to prevent XSS, hashed passwords (bcrypt).
-  **Usability**: Responsive design across desktop, tablet, and mobile; clear form validation messages and flash notifications.
-  **Maintainability**: Consistent code style enforced by linters/pre-commit hooks; logical folder structure.
-  **Scalability**: Support for pagination on task lists; database indexes on UUID columns if large volumes are expected.

## 7. Constraints & Assumptions

-  Developers will use PHP 8.x, Node.js 16+, MySQL, and a UNIX-like shell for setup commands.
-  Inertia.js must be compatible with the chosen Laravel and Vue versions.
-  The environment includes Composer and NPM/Yarn installed globally.
-  No external API keys or third-party services are required in this initial version.
-  Default configuration assumes a single-tenant setup (one database per application).

## 8. Known Issues & Potential Pitfalls

-  **CSS Framework Collisions**: Using both Bootstrap and Materialize CSS may produce style conflicts. Mitigation: scope imports or choose one framework for conflicting components.
-  **Asset Caching**: Vite’s caching can cause outdated assets to persist. Mitigation: bump asset version in `vite.config.js` or clear cache on deploy.
-  **Inertia XHR Errors**: If API domain or CSRF token isn’t configured properly, Inertia requests can fail silently. Mitigation: ensure `APP_URL` matches front-end origin and include meta csrf-token in blade layout.
-  **UUID Length in URLs**: Long IDs can make routes verbose. Mitigation: shorten slug fields if user readability is critical.
-  **Database Migration Conflicts**: Developers running migrations out of order may encounter issues. Mitigation: maintain clear migration naming and ordering guidelines.

---

**End of PRD**