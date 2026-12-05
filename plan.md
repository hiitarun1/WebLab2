# Project Plan & UI/UX Design — Online Application & Registration Portal

**Document Phases:** SDLC Phase 2 (Project Planning) & Phase 3 (UI/UX Design)  
**Requirements Reference:** [requirements.md](file:///c:/Users/ktaru/Downloads/WebLab2/requirements.md)

---

## PART A — PHASE 2: PROJECT PLANNING

### 1. Project Scope

Build a two-page PHP web application (`index.php` and `result.php`) backed by modular server-side validation (`includes/validation.php`), custom responsive styling (`css/style.css`), and jQuery/JavaScript interactivity (`js/script.js`).

- **In Scope:** Registration form with 13 data fields + Terms checkbox, client-side jQuery validation, double-submit guard, PHP `POST` server-side validation, XSS-safe confirmation summary, print-only stylesheet, direct-access guard, end-to-end QA testing, GitHub repository, cloud deployment, and `README.md` documentation.
- **Out of Scope:** Database storage, user login/sessions beyond optional UX polish, file uploads, email dispatch, and JS/CSS frameworks.

### 2. Technology Stack

| Layer | Technology | Purpose |
|---|---|---|
| Structure | HTML5 | Semantic form markup, landmarks, native input types, ARIA attributes |
| Presentation | CSS3 | Design tokens, Grid/Flexbox responsive layout, focus/error states, `@media print` |
| Client Logic | JavaScript + jQuery `3.7.1` | Interactive validation, live counters, progress tracking, submit lock |
| Server Logic | PHP `8.x` | `POST` processing, authoritative validation, `htmlspecialchars()` escaping, timestamping |
| Dev & QA | Local PHP / Docker PHP-Apache + Git | Local testing, edge-case verification, version control |
| Hosting | Cloud platform supporting PHP (AWS preferred) | Live production deployment and verification |

### 3. Project Architecture & Data Flow

```text
+-------------------------------------------------------------------+
|  User Browser                                                     |
|  1. GET index.php  --> Renders 3-section Registration Form        |
|  2. js/script.js   --> jQuery live/submit validation + submit lock|
+---------------------------------+---------------------------------+
                                  | HTTP POST (form fields)
                                  v
+-------------------------------------------------------------------+
|  PHP Backend (result.php + includes/validation.php)               |
|  3. Check REQUEST_METHOD === 'POST'                               |
|     - If GET / empty POST --> Render "No Application Submitted"   |
|  4. validateApplication($_POST)                                   |
|     - Sanitizes & validates all 14 inputs against rules/allowlists|
|     - If errors --> Render styled Validation Error Card + Back CTA|
|     - If valid  --> Generate Ref ID + Server Timestamp            |
|                     Escape outputs with htmlspecialchars()          |
|                     Render Formatted Summary + Print/Back actions |
+-------------------------------------------------------------------+
```

### 4. File Structure

```text
WebLab2/
├── index.php               # Registration portal form (Personal, Academic, Additional)
├── result.php              # POST handler, direct-access guard, formatted summary view
├── includes/
│   └── validation.php      # Pure PHP validation, allowlists, sanitization & escape helpers
├── css/
│   └── style.css           # Design system tokens, form/result layout, responsive & print CSS
├── js/
│   └── script.js           # jQuery validation rules, live feedback, reset & submit guard
├── requirements.md         # SDLC Phase 1 — Requirement Analysis
├── plan.md                 # SDLC Phase 2 & 3 — Project Plan & UI/UX Design
└── README.md               # Setup, testing, and cloud deployment guide
```

### 5. Page Descriptions

1. **`index.php` (Registration Page)**
   - Institutional header with portal title, academic intake subtitle, and concise instruction banner.
   - Progress bar / required-field completion counter (`0 of 14 required fields completed`) updated live via jQuery.
   - Three distinct form fieldsets/sections: Personal Information, Academic Information, Additional Information.
   - Declaration card with Terms & Conditions checkbox (plus an inline expandable summary of terms—no dead links).
   - Action row with **Reset Form** (secondary) and **Submit Application** (primary).

2. **`result.php` (Submission Result Page)**
   - **Valid POST State:** Confirmation banner, Reference ID + Submission Date/Time metadata bar, three structured summary cards (Personal, Academic, Additional), and `Print Application` + `Back to Registration` buttons.
   - **Invalid POST State:** Error summary card listing exact server-side validation failures with a `Return to Registration Form` button.
   - **Direct GET Access State:** Clear informational empty state explaining direct access is unavailable without form submission, with a `Go to Registration Form` button.

### 6. Development Milestones

| Milestone | Deliverable | Verification Gate |
|---|---|---|
| M1: Analysis & Planning | `requirements.md`, `plan.md` | Human review and approval before coding |
| M2: Core PHP Logic | `includes/validation.php` | Automated PHP unit/CLI checks for valid, empty, invalid, and XSS payloads |
| M3: Views & Styling | `index.php`, `result.php`, `css/style.css` | Semantic HTML check, WCAG contrast check, responsive & print layout check |
| M4: jQuery Validation | `js/script.js` | Client validation matrix, reset flow, double-submit prevention, 0 console errors |
| M5: Full QA Testing | Local live server testing | All 14 test scenarios from SDLC Phase 5 executed and passing |
| M6: Cloud Deployment | GitHub push + Live PHP host + `README.md` | Live URL verified with real submission and direct-access checks |

### 7. Testing Strategy (SDLC Phase 5 Coverage)

Every test below will be executed against a live PHP server and documented before completion:
1. Empty form submission (both client-side blocked and server-side with JS bypassed).
2. Invalid Full Name (empty, 1 char, numbers/symbols) and boundary valid names (`Dr. A. P. J. Abdul Kalam`).
3. Invalid Email (`abc@`, `user@domain`, empty) vs valid email.
4. Invalid Mobile Number (`12345`, `abcdefghij`, 11 digits) vs valid 10-digit number.
5. Invalid Date of Birth (future date, age < 15, empty) vs valid DOB.
6. Unselected Gender radio and unselected dropdowns (`Qualification`, `Course`, `Year of Study`).
7. Invalid Address (< 10 chars), City/State empty, and invalid PIN Code (`1234`, `ABC123`).
8. Unchecked Terms and Conditions checkbox.
9. Server-side validation bypass test (direct HTTP `POST` via `curl`/script with invalid fields and `<script>alert(1)</script>` XSS payload).
10. Successful end-to-end submission displaying all 13 values, Reference ID, and server timestamp properly escaped.
11. `Print Application` CSS verification (`@media print` hides non-summary buttons/header clutter).
12. Direct `GET` access to `result.php` displaying the guard message instead of an empty summary.
13. Responsive layout check (`375px` mobile, `768px` tablet, `1280px` desktop) + `200%` zoom + keyboard-only navigation.
14. Zero browser console errors and zero PHP errors/warnings in server logs.

### 8. Deployment Strategy (SDLC Phase 6)

- **Version Control:** Initialize Git repository (`git init`), commit cleanly across logical milestones, and push to GitHub.
- **Cloud Hosting Options (PHP-capable):**
  - *Primary Preference (AWS):* AWS Elastic Beanstalk (PHP platform) or AWS Lightsail / EC2 (Apache/Nginx + PHP 8.x), configured with `DocumentRoot` pointing to project root and `display_errors = Off`.
  - *Alternative Cloud Fallback (if AWS account/billing is unavailable):* Render / Railway / Fly.io deploying a minimal `Dockerfile` (`php:8.2-apache`) directly from the GitHub repository.
- **Documentation:** Step-by-step local setup and cloud deployment instructions recorded in `README.md`.

---

## PART B — PHASE 3: UI/UX DESIGN SPECIFICATION

### 1. Design Direction & Identity

- **Visual Character:** Institutional Academic Portal — calm, authoritative, high-clarity editorial form design inspired by modern university admissions portals.
- **Avoided Anti-Patterns:** No generic blue-purple gradients, no dark-mode-by-default, no glassmorphism blur, no decorative emojis in labels/headings/buttons, no stacked entrance animations, and no fake statistics or placeholder names like "John Doe".

### 2. Verified Color Palette (WCAG 2.2 AA Checked)

| Token | Hex | Role | Verified Contrast Ratio |
|---|---|---|---|
| `--bg-canvas` | `#F4F6F9` | Page background canvas | Base |
| `--bg-surface` | `#FFFFFF` | Form sheet & summary cards | Base |
| `--bg-subtle` | `#F0F4F8` | Section headers & summary metadata bar | Base |
| `--brand-primary` | `#163A63` | Portal header, primary CTA, active focus ring | `11.54:1` with `#FFFFFF` text |
| `--brand-hover` | `#0F2A4A` | Primary button hover/active state | `> 13:1` with `#FFFFFF` text |
| `--accent-amber` | `#B45309` | Single deliberate accent (section step index / focus highlight) | `5.02:1` on `#FFFFFF` |
| `--text-heading` | `#10233D` | Page title, section headings, labels | `15.79:1` on `#FFFFFF` |
| `--text-body` | `#1F2937` | Input values, body copy, summary values | `14.68:1` on `#FFFFFF` |
| `--text-muted` | `#526071` | Helper hints, character count, placeholders | `6.42:1` on `#FFFFFF` |
| `--border-input` | `#758190` | Rest-state input/select/textarea borders | `3.96:1` on `#FFFFFF` (>= 3:1 AA) |
| `--border-subtle` | `#D5DCE4` | Card dividers and section separators | Structural divider |
| `--error-text` | `#B91C1C` | Inline field error text and error borders | `6.47:1` on `#FFFFFF` |
| `--error-bg` | `#FEF2F2` | Error summary banner (`#991B1B` text) | `7.60:1` |
| `--success-text` | `#065F46` | Confirmation banner text | `7.29:1` on `#ECFDF5` |
| `--success-bg` | `#ECFDF5` | Confirmation banner surface | Base |

### 3. Typography

- **Primary Font Stack:** `'Source Sans 3', 'Segoe UI', system-ui, -apple-system, sans-serif` (loaded cleanly via Google Fonts with `display=swap` and crisp system fallback). Chosen for high legibility on dense multi-field forms and numerals (`tabular-nums` for dates, phone numbers, PIN codes, and reference IDs).
- **Display Heading Stack:** `'Newsreader', Georgia, serif` for the portal H1 / institutional masthead title only, giving authentic academic weight without generic tech styling.
- **Scale:**
  - Portal H1: `clamp(1.65rem, 2.5vw, 2.15rem)` (`font-weight: 600`, `line-height: 1.2`)
  - Section H2: `1.15rem` (`font-weight: 700`)
  - Field Labels: `0.9375rem` (`15px`, `font-weight: 600`)
  - Inputs & Body: `1rem` (`16px` — prevents automatic zoom-in on mobile iOS/Android)
  - Helper & Error Text: `0.875rem` (`14px`)

### 4. Form Layout & Section Structure

- **Container:** Centered `max-width: 820px` single elevated form sheet (`border-radius: 10px`, subtle `0 4px 20px rgba(16, 35, 61, 0.06)` elevation).
- **Header Masthead:** Solid Oxford Navy (`#163A63`) top bar with institutional title, intake term (`Academic Registration Portal`), and crisp white text (`11.54:1`).
- **Progress Strip:** Compact bar inside the top of the form sheet displaying live completion (`0 of 14 required fields completed`) with a clean horizontal progress bar.
- **3 Form Sections:** Each separated by clear whitespace and a numbered header (`01 Personal Information`, `02 Academic Information`, `03 Additional Information`) using `--bg-subtle` header strips or clean horizontal rules.
- **Field Grid:**
  - Desktop/Tablet (`>= 640px`): 2-column CSS Grid (`gap: 1.25rem`), with Full Name, Email, College Name, and Permanent Address spanning full width (`grid-column: 1 / -1`), while paired fields (Mobile + DOB, City + State + PIN, Qualification + Course + Year) align cleanly.
  - Mobile (`< 640px`): Single-column stack (`1fr`) with `44px+` minimum tap targets on all inputs, radio labels, checkboxes, and buttons.
- **Inputs & Controls:**
  - Height `44px` (`padding: 0.625rem 0.875rem`), `border: 1.5px solid var(--border-input)`, `border-radius: 6px`.
  - Hover darkens border to `#10233D`.
  - `:focus-visible` uses a clear `2px solid var(--brand-primary)` outline with `2px` offset (never `outline: none` without replacement).
  - Radio buttons rendered as accessible, large clickable option tiles (`min-height: 44px`) using real `<input type="radio">` + `<label>`.

### 5. Validation & Error Feedback Design

- **Color + Icon + Text:** Invalid fields receive a `#B91C1C` border, a subtle inline SVG warning icon, and descriptive error text directly beneath the field (e.g., `"Enter a valid 10-digit mobile number."`).
- **Error Summary Alert:** If the user submits with errors, an accessible `role="alert"` summary banner appears at the top of the form listing how many fields need attention and moves focus to the first invalid control.
- **Honest Placeholders:** Instructional placeholders only (e.g., `"Your full legal name"`, `"name@domain.com"`, `"10-digit mobile number"`, `"6-digit PIN code"`), never fake personas like "John Doe".

### 6. Result Page (`result.php`) & Print Design

- **Confirmation Header:** Crisp green status banner (`#ECFDF5` / `#065F46`) with SVG checkmark, confirmation heading, and metadata strip displaying **Application Reference ID** and **Submitted On** timestamp.
- **Card-Based Summary:** Three clean bordered sections mirroring the form structure (`Personal Information`, `Academic Information`, `Additional Information`) using a 2-column key-value definition grid (`<dl>`/`<dt>`/`<dd>`).
- **Actions Bar:** `Print Application` (primary button) and `Back to Registration` (secondary link styled as button).
- **Print Stylesheet (`@media print`):**
  - Hides masthead navigation, action buttons (`Print Application`, `Back to Registration`), and page shadows.
  - Renders clean black-and-navy ink on white paper with `break-inside: avoid` on summary sections so the printed application fits neatly onto 1–2 pages.
