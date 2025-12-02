# Backend Structure Document for Thejoflowers-KOS

This document explains the backend setup of Thejoflowers-KOS in everyday language. You’ll find details on how the system is put together, how data is managed, how the frontend talks to the backend, and everything needed to host and maintain the service.

## 1. Backend Architecture

### Overview
Thejoflowers-KOS follows a classic Model-View-Controller (MVC) pattern using Laravel on the server side. Inertia.js connects the server (Laravel) with the client (Vue.js), so you get a seamless single-page application (SPA) without a separate JSON API.

### Key Frameworks and Patterns
- **Laravel (PHP)**: Handles routing, data models, authentication, and business logic. It uses the MVC pattern to keep code organized.
- **Inertia.js**: Acts like a bridge—Laravel provides data and HTML scaffolding, and Vue renders it in the browser. You never write a standalone REST API for most pages.
- **Vue.js**: Powers reactive page components. Each page is a Vue component that receives data from Laravel.
- **Vite**: Builds and bundles CSS/JS assets fast during development and optimizes them for production.

### How It Supports Scalability, Maintainability, and Performance
- **Scalability**: You can add more server instances behind a load balancer. Laravel’s stateless requests work well in that scenario. If needed, sessions and caches can move to Redis for shared storage.
- **Maintainability**: MVC keeps controllers, models, and views in separate folders. Inertia’s one-to-one mapping between routes and Vue pages keeps things predictable.
- **Performance**: Vite’s hot module replacement (HMR) speeds up development. In production, assets are minified. Inertia only updates portions of the page, reducing full reloads.

## 2. Database Management

### Technology and Type
- **Database Type**: Relational (SQL)
- **System Used**: MySQL by default (configured via the `.env` file)

### How Data Is Structured and Accessed
- **Eloquent ORM**: Laravel’s built-in ORM translates PHP models into SQL queries, so you work with objects instead of raw SQL.
- **Migrations**: Version-controlled files define or alter tables. Running a migration ensures everyone’s database has the same structure.
- **Seeders and Factories**: Seeders fill tables with initial or test data automatically, while factories generate realistic demo records for testing.

### Data Management Practices
- **Validation**: Incoming data is vetted through Laravel’s validation rules in controllers or form-request classes.
- **Transactions**: For multi-step changes, Laravel’s database transactions ensure data integrity—either all steps succeed, or none do.
- **Backups**: Regular database dumps (for example via `mysqldump`) or cloud provider snapshots protect against data loss.

## 3. Database Schema

### Human-Readable Overview
1. **users**: Stores user accounts. Each user has a unique ID (UUID), name, email, password, and timestamps for when they signed up or updated their profile.
2. **tasks**: Holds each user’s tasks. Each task has its own UUID, a title, a description, a status flag (completed or not), a reference to the user who owns it, and timestamps for creation and update.
3. **password_resets** (default Laravel): Tracks password reset tokens and expiry times.
4. **failed_jobs**, **jobs**, **personal_access_tokens** (default Laravel): Support queueing, background jobs, and token-based authentication where applicable.

### SQL Schema Definition (MySQL)
```sql
-- Users Table
CREATE TABLE users (
  id CHAR(36) PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  remember_token VARCHAR(100),
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

-- Tasks Table
CREATE TABLE tasks (
  id CHAR(36) PRIMARY KEY,
  user_id CHAR(36) NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  is_completed TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Password Resets Table
CREATE TABLE password_resets (
  email VARCHAR(255) NOT NULL,
  token VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NULL
);

-- Failed Jobs Table
CREATE TABLE failed_jobs (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  connection TEXT NOT NULL,
  queue TEXT NOT NULL,
  payload LONGTEXT NOT NULL,
  exception LONGTEXT NOT NULL,
  failed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Jobs Table
CREATE TABLE jobs (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  queue VARCHAR(255) NOT NULL,
  payload LONGTEXT NOT NULL,
  attempts TINYINT UNSIGNED NOT NULL,
  reserved_at INT UNSIGNED NULL,
  available_at INT UNSIGNED NOT NULL,
  created_at INT UNSIGNED NOT NULL
);

-- Personal Access Tokens Table
CREATE TABLE personal_access_tokens (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  tokenable_type VARCHAR(255) NOT NULL,
  tokenable_id BIGINT NOT NULL,
  name VARCHAR(255) NOT NULL,
  token CHAR(64) UNIQUE NOT NULL,
  abilities TEXT,
  last_used_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);
```  

## 4. API Design and Endpoints

### Approach
- **Inertia-Driven**: Instead of a pure REST API, controllers return Inertia responses that contain the data (props) and the name of the Vue component to render.
- **Conventional REST**: Some routes still follow RESTful patterns—especially for the Task resource—using HTTP verbs to indicate actions.

### Key Endpoints
- **Authentication**
  - `GET /register` → Show registration form
  - `POST /register` → Create a new user account
  - `GET /login` → Show login form
  - `POST /login` → Authenticate user
  - `POST /logout` → Log the user out
  - `GET /forgot-password` → Show password reset request
  - `POST /forgot-password` → Send reset link
  - `GET /reset-password/{token}` → Show reset form
  - `POST /reset-password` → Update password

- **Task Management**
  - `GET /tasks` → List tasks (TaskController@index)
  - `GET /tasks/create` → Show form to create a task (TaskController@create)
  - `POST /tasks` → Save new task (TaskController@store)
  - `GET /tasks/{id}` → View single task (TaskController@show)
  - `GET /tasks/{id}/edit` → Show form to edit (TaskController@edit)
  - `PUT /tasks/{id}` → Update task (TaskController@update)
  - `DELETE /tasks/{id}` → Delete task (TaskController@destroy)

- **Miscellaneous**
  - All endpoints return Inertia pages or redirect back with flash messages.
  - CSRF tokens are automatically managed by Laravel for all POST/PUT/DELETE requests.

## 5. Hosting Solutions

### Environment Options
1. **Cloud VPS** (e.g., DigitalOcean, Linode)
   - Pros: Full control, predictable monthly cost
   - Cons: You manage OS updates, backups
2. **Managed Platform** (e.g., Laravel Forge, Ploi, RunCloud)
   - Pros: Automated server setup, easy SSL, scheduled backups
   - Cons: Extra service fee
3. **PaaS** (e.g., Heroku)
   - Pros: Fast to get started, auto-scaling available
   - Cons: Can get expensive at scale, file system ephemeral

### Recommended Setup for Production
- **Web Server**: Nginx
- **PHP Runtime**: PHP 8.x FPM
- **Database**: Managed MySQL (RDS, Cloud SQL, or a hosted MySQL service)
- **Queue & Cache**: Redis (hosted or self-managed)
- **Storage**: Amazon S3 for user uploads, with CloudFront CDN in front for fast global delivery

## 6. Infrastructure Components

- **Load Balancer**: Distributes traffic across multiple web servers (AWS ELB, DigitalOcean Load Balancer)
- **Caching Layer**: Redis or Memcached used for session storage, caching query results, rate limiting
- **CDN**: CloudFront or Cloudflare to serve static assets (JS, CSS, images) closer to users
- **Database Replica** (optional): For read scaling—one primary for writes, one or more replicas for read queries
- **Background Jobs**: Laravel’s queue system with a worker process (supervised by Supervisor or systemd)

## 7. Security Measures

- **Authentication & Authorization**
  - All user passwords hashed with Bcrypt (Laravel’s `bcrypt` or `argon2`).
  - CSRF protection enabled by default on all forms.
  - Route middleware (`auth`) guards private pages.
- **Data Encryption**
  - Sensitive config values (database credentials, API keys) stored encrypted in the `.env` file.
  - HTTPS enforced through web server configuration or middleware.
- **Input Validation & Sanitization**
  - Laravel’s validation rules prevent malformed or malicious data at entry points.
- **Rate Limiting**
  - Laravel’s throttle middleware protects critical endpoints (e.g., login, password reset) from brute-force attacks.
- **Dependency Management**
  - Composer and NPM dependency versions locked in `composer.lock` and `package-lock.json` to avoid unexpected upgrades.

## 8. Monitoring and Maintenance

- **Error Tracking**: Integrate Sentry or Bugsnag to catch exceptions in real time.
- **Performance Monitoring**: Use tools like New Relic, Laravel Telescope, or Blackfire to profile requests.
- **Log Management**: Centralize logs via a service (Papertrail, Loggly) or the ELK stack (Elasticsearch, Logstash, Kibana).
- **Health Checks**: Automated scripts or cloud-native checks to ensure uptime and alert on failures.
- **Scheduled Jobs**: Laravel’s scheduler (`cron`) runs tasks like backups, cleanup jobs, or sending notification emails.
- **Regular Updates**: Keep PHP, Laravel, and dependencies up to date with security patches and bug fixes.

## 9. Conclusion and Overall Backend Summary

Thejoflowers-KOS’s backend combines Laravel’s proven MVC framework with Inertia.js and Vue to create a highly maintainable and performant SPA foundation. Key strengths include:
- A clear separation of concerns (models, controllers, views) for easier teamwork and scaling.
- Inertia-driven page transitions that feel fast and reduce boilerplate.
- A robust data layer with Eloquent, migrations, and seeders to manage database changes safely.
- Built-in security best practices covering authentication, encryption, and rate limiting.
- Flexible hosting and infrastructure choices that allow the project to grow from a small demo to a production-grade service.

Together, these components form a solid backend structure, enabling developers to focus on building features rather than wrestling with setup and configuration. Whether you’re shipping your first prototype or scaling to thousands of users, this architecture provides a dependable starting point.