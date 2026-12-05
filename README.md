# Online Application & Registration Portal

A modern, responsive, and accessible **Online Application & Registration Form** built with **HTML5, CSS3, JavaScript, jQuery, and PHP** (without frameworks or a database).

---

## Project Structure

```text
WebLab2/
├── index.php               # Registration portal (Personal, Academic, Additional sections)
├── result.php              # POST handler, direct-access guard, formatted & printable summary
├── includes/
│   └── validation.php      # Server-side validation, allowlists, security headers & escaping
├── css/
│   └── style.css           # WCAG 2.2 AA palette, responsive grid & @media print rules
├── js/
│   └── script.js           # jQuery validation, live counters, progress bar & submit lock
├── Dockerfile              # Container image (php:8.2-apache) for cloud deployment
├── requirements.md         # SDLC Phase 1 — Requirement Analysis
├── plan.md                 # SDLC Phase 2 & 3 — Project Plan & UI/UX Design
└── README.md               # Local setup, QA checklist & cloud deployment guide
```

---

## Features Implemented

- **Structured 3-Section Registration Form (`index.php`)**
  - *Personal Information:* Full Name, Email Address, Mobile Number, Date of Birth, Gender (radio buttons).
  - *Academic Information:* College / Institution Name, Current Qualification, Course / Programme Applying For, Year of Study.
  - *Additional Information:* Permanent Address (with live `0 / 300` character counter), City, State, PIN Code.
  - *Declaration:* Expandable Terms & Conditions summary, acceptance checkbox, Reset Form, and Submit Application buttons.
- **Client-Side Validation & Interactivity (`js/script.js`)**
  - Real-time field feedback on blur/change, live completion progress bar, accessible `role="alert"` error summary, full reset cleanup, `pageshow` bfcache recovery, and double-submit button lock.
- **Authoritative Server-Side Validation (`includes/validation.php` & `result.php`)**
  - Enforces `POST` method, validates formats/lengths/date bounds/allowlists independently of client JS, guards direct `GET` access to `result.php`, hides internal PHP errors (`display_errors = Off`), emits security headers, and escapes all rendered output with `htmlspecialchars()`.
- **Print-Ready Confirmation Summary (`result.php`)**
  - Displays Application Reference ID, server timestamp, structured summary cards, `Print Application` button (`@media print` hides web chrome/buttons), and `Back to Registration` button.

---

## Running Locally

### Option 1: Built-in PHP Development Server

Requires PHP 8.1+ installed locally:

```bash
php -S localhost:8000
```

Open `http://localhost:8000/index.php` in your browser.

### Option 2: XAMPP

1. Copy the project folder into `C:\xampp\htdocs\registration-form\`.
2. Start **Apache** from the XAMPP Control Panel.
3. Open `http://localhost/registration-form/index.php`.

### Option 3: Docker (`php:8.2-apache`)

```bash
docker build -t registration-portal .
docker run --rm -p 8080:80 registration-portal
```

Open `http://localhost:8080/index.php`.

---

## Cloud Deployment Procedure (PHP Hosting)

> **Note:** GitHub Pages only serves static files and **cannot execute PHP**. Deploy using a PHP-capable cloud host such as **AWS Elastic Beanstalk**, **AWS Lightsail / EC2**, or a Docker-based PaaS (**Render / Railway**).

### 1. Push Project to GitHub

```bash
git init
git add .
git commit -m "feat: complete online registration portal"
git branch -M main
git remote add origin https://github.com/<your-username>/<your-repo>.git
git push -u origin main
```

### 2. Deploy on AWS Elastic Beanstalk (PHP Platform)

1. Zip the project files (or deploy via the AWS EB CLI `eb init -p php-8.2` and `eb create`).
2. In the **AWS Elastic Beanstalk Console**:
   - Create a new Application and **Web server environment**.
   - Choose Platform: **PHP** (PHP 8.2 running on Amazon Linux 2023 / Apache).
   - Upload your project ZIP (or connect via GitHub / CodePipeline).
   - Ensure Document Root is `/` (`index.php` at root).
3. Wait for environment health to turn **OK**, then open the generated `*.elasticbeanstalk.com` URL.

### 3. Alternative: Deploy with Docker on Render / Railway (Free-Tier Friendly)

1. Connect your GitHub repository to **Render** (New -> Web Service -> Environment: **Docker**) or **Railway**.
2. The included `Dockerfile` automatically builds `php:8.2-apache`, configures production-safe `display_errors = Off`, and binds Apache to `$PORT`.
3. Once deployed, verify:
   - `GET /index.php` loads with no console errors.
   - Direct `GET /result.php` displays **"No Application Submitted"**.
   - Valid form submission displays the formatted summary and prints cleanly.

---

## Live Deployment

- **Live URL:** _Pending live cloud deployment (deploy via AWS Elastic Beanstalk or Render using the steps above after pushing to GitHub)._
