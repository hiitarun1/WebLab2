# Requirements Analysis — Online Application & Registration Portal

**Document Phase:** SDLC Phase 1 — Requirement Analysis  
**Project:** College Web Programming Assignment 2 (Online Application / Registration Form)  
**Target Stack:** HTML5, CSS3, JavaScript, jQuery, PHP (No Database, No JS/PHP Frameworks)

---

## 1. Project Objectives

1. Build a modern, clean, and accessible **Online Application / Registration Form** web application resembling an authentic academic admissions/registration portal.
2. Accept applicant details across three logical sections (Personal, Academic, Additional Information) plus a Terms & Conditions declaration.
3. Enforce **two-layer validation**:
   - **Client-side** using JavaScript and jQuery for immediate, accessible feedback and double-submit protection.
   - **Server-side** using PHP (`POST`) as the authoritative trust boundary.
4. Process valid submissions on the server and render a formatted, printable **Application Confirmation Summary** (`result.php`) with a timestamp and XSS-safe output escaping.
5. Follow the complete Software Development Life Cycle (SDLC): Requirement Analysis, Planning, UI/UX Design, Development, Testing, and Cloud Deployment.

---

## 2. User Requirements

| ID | As an... | I want to... | So that... |
|---|---|---|---|
| UR-01 | Applicant | Fill out a clearly organized registration form divided into Personal, Academic, and Additional sections | I can complete my application without confusion or fatigue. |
| UR-02 | Applicant | See clear, specific validation messages next to invalid fields before submitting | I can correct mistakes immediately without losing my input. |
| UR-03 | Applicant | Reset the form cleanly when I want to start over | Both my entered values and previous error messages are cleared. |
| UR-04 | Applicant | Be prevented from accidentally submitting the form twice while it is processing | My submission is not duplicated. |
| UR-05 | Applicant | View a structured, readable confirmation page showing everything I submitted and the submission date/time | I can verify my application details were received accurately. |
| UR-06 | Applicant | Print only my formatted application summary (without buttons or web chrome) | I can save a clean PDF or physical copy for my records. |
| UR-07 | Applicant (Mobile/Keyboard/Screen Reader) | Complete and submit the entire form on a phone, tablet, desktop, or via keyboard-only navigation | The portal is usable regardless of device or assistive technology. |
| UR-08 | Evaluator / QA Reviewer | Confirm that direct access to `result.php` or forged `POST` requests cannot bypass validation or trigger XSS/PHP errors | The application is secure and behaves predictably under edge cases. |

---

## 3. Functional Requirements

### 3.1 Registration Page (`index.php`)

The registration form must submit via `method="POST"` to `result.php` (with `novalidate` on `<form>` so custom accessible JS/jQuery and PHP messages are shown consistently, while keeping semantic `required` / input types for accessibility) and include the following grouped fields:

1. **Personal Information**
   - `full_name` — **Full Name**: Text input (`required`, 2–100 characters, letters/spaces/periods/hyphens/apostrophes).
   - `email` — **Email Address**: Email input (`required`, valid RFC-compliant email format).
   - `mobile` — **Mobile Number**: Tel input (`required`, valid 10-digit mobile number; whitespace/hyphens stripped or validated cleanly).
   - `dob` — **Date of Birth**: Date input (`required`, valid calendar date, not in the future, applicant age between 15 and 80 years).
   - `gender` — **Gender**: Radio button group (`Male`, `Female`, `Non-Binary / Other`, `Prefer not to say`; `required`).

2. **Academic Information**
   - `college_name` — **College / Institution Name**: Text input (`required`, 2–150 characters).
   - `qualification` — **Current Qualification**: Dropdown `<select>` (`required`, valid option from allowlist: e.g., `High School (10+2)`, `Diploma`, `Undergraduate (Bachelor's)`, `Postgraduate (Master's)`, `Doctorate / Research`).
   - `course` — **Course / Programme Applying For**: Dropdown `<select>` (`required`, valid option from allowlist: e.g., `B.Tech / B.E. Computer Science`, `B.Sc. Information Technology`, `BCA (Bachelor of Computer Applications)`, `MCA (Master of Computer Applications)`, `M.Tech Software Engineering`, `MBA Technology Management`).
   - `year_of_study` — **Year of Study**: Dropdown `<select>` (`required`, valid option from allowlist: `1st Year`, `2nd Year`, `3rd Year`, `4th Year`, `Final Year / Graduate`).

3. **Additional Information**
   - `address` — **Permanent Address**: Textarea (`required`, 10–300 characters).
   - `city` — **City**: Text input (`required`, 2–80 characters).
   - `state` — **State**: Text input (`required`, 2–80 characters).
   - `pin_code` — **PIN Code**: Text/numeric input (`required`, exactly 6 numeric digits `/^\d{6}$/`).

4. **Declaration & Controls**
   - `terms` — **Terms and Conditions**: Checkbox (`required`, must be checked to submit).
   - **Submit Application** (`<button type="submit">`): Validates client-side, prevents duplicate clicks, and submits `POST` data.
   - **Reset Form** (`<button type="reset">`): Resets all form values, error messages, invalid visual states, and live counters.

### 3.2 Client-Side Validation & Interactivity (`js/script.js`)

- Implement validation using JavaScript & jQuery on `submit`, plus helpful `blur` / `change` feedback after a field has been touched.
- Display meaningful inline error messages tied to inputs via `aria-describedby` and `aria-invalid="true"`.
- Show a concise error summary / scroll focus to the first invalid field when submission is blocked.
- Provide subtle interactive enhancements:
  - Character count indicator on the Permanent Address textarea (`0 / 300`).
  - Live completion progress indicator showing how many required fields are valid (strictly reflecting real client state).
  - Hover, focus-visible, and active states on interactive controls.
  - Double-submission guard: disable the submit button and update label to `"Submitting Application..."` once client validation passes.

### 3.3 Server-Side Validation & Processing (`includes/validation.php`, `result.php`)

- Accept application data exclusively via `HTTP POST`.
- Sanitize and validate all fields on the server independently of client-side JS:
  - Trim input whitespace and enforce length bounds.
  - Validate email with `filter_var($email, FILTER_VALIDATE_EMAIL)`.
  - Validate 10-digit mobile number, 6-digit PIN code, valid DOB range, and non-empty allowlisted dropdown/radio selections.
  - Verify `terms` checkbox acceptance.
- **Direct Access Guard:** If `result.php` is requested via `GET` (or without form submission), display a styled, informative notice explaining that no application was submitted, with a **"Go to Registration Form"** action button—never an empty summary card.
- **Invalid POST Handling:** If server-side validation fails (e.g., JS disabled or tampered request), display a clear server-side validation error panel listing the invalid fields and a **"Return to Registration Form"** link without exposing PHP warnings or stack traces.
- **XSS Prevention:** Escape every user-supplied string rendered in HTML using `htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`.
- **Error Confidentiality:** Disable on-screen PHP error output (`ini_set('display_errors', '0')`) in production/user-facing views.

### 3.4 Submission Result Page (`result.php`)

- Display on valid `POST` submission:
  - Confirmation banner with success status message.
  - Server-generated **Submission Date and Time** (formatted clearly with timezone) and a formatted **Application Reference ID**.
  - Card-based structured summary grouped into **Personal Information**, **Academic Information**, and **Additional Information**.
  - **Print Application** button triggering `window.print()` with `@media print` CSS hiding non-summary UI (header navigation/actions, buttons, footer clutter).
  - **Back to Registration** button linking to `index.php`.

---

## 4. Non-Functional Requirements

| Category | Requirement | Verification Target |
|---|---|---|
| **Security** | XSS prevention on all rendered outputs; server-side allowlist validation; no exposed PHP notices/warnings/paths. | 100% of echoed inputs wrapped in `htmlspecialchars()`; `<script>` payload test renders inert text. |
| **Accessibility** | WCAG 2.2 AA compliance: >= 4.5:1 text contrast, >= 3:1 UI border/focus contrast, semantic landmarks, `<label for>`, keyboard-operable controls, `prefers-reduced-motion`. | Contrast formula verified on all color pairs; full keyboard-only Tab/Shift+Tab/Space/Enter walkthrough. |
| **Responsiveness** | Fluid layout across mobile (`320px+`), tablet (`640px+`), and desktop (`1024px+`) without horizontal overflow or clipped text at 200% zoom. | Tested at `375px`, `768px`, and `1280px` viewports. |
| **Reliability & UX** | Zero console errors, zero PHP runtime errors, double-submit prevention, clean reset behavior. | Browser DevTools console and PHP error logs clean across valid, invalid, and direct-access flows. |
| **Maintainability** | Clean separation of concerns across HTML/PHP views, `includes/validation.php`, `css/style.css`, and `js/script.js` with concise comments suited for a college practical assignment. | Code review confirms modular functions and zero duplicated validation logic on server. |

---

## 5. Technology Requirements

- **Markup:** HTML5 semantic elements (`<header>`, `<main>`, `<section>`, `<fieldset>`, `<legend>`, `<footer>`).
- **Styling:** CSS3 with CSS Custom Properties (variables), Flexbox/Grid, responsive media queries, and `@media print` rules. No CSS frameworks (no Bootstrap/Tailwind).
- **Client Scripting:** Vanilla JavaScript (ES6+) + jQuery (`3.7.1`, pinned CDN URL with SRI integrity check).
- **Server Scripting:** PHP `8.x` (standard library only; no Composer packages, no database).
- **Local Runtime:** XAMPP / PHP built-in server (`php -S`) or Docker PHP-Apache container.
- **Version Control & Deployment:** Git, GitHub, and a PHP-capable cloud platform (AWS Elastic Beanstalk / EC2 / Lightsail, or PHP Docker PaaS fallback). GitHub Pages is explicitly excluded because it does not execute PHP.

---

## 6. Out of Scope (V1 Boundaries)

- Database persistence (MySQL/SQLite) — explicitly excluded unless genuinely needed.
- User authentication, login accounts, or admin dashboards.
- Email notifications (SMTP/SES) or file uploads.
- Frontend SPA frameworks (React, Angular, Vue) or Node.js backends.
