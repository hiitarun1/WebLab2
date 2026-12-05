
# Online Application & Registration Portal

A responsive and user-friendly online registration portal developed using HTML5, CSS3, JavaScript, jQuery, and PHP. It allows users to submit personal, academic, and additional information through a validated registration form.

## Features

- Personal, academic, and additional information sections.
- Client-side form validation using JavaScript and jQuery.
- Server-side validation using PHP.
- Live character counter and form progress bar.
- Secure form submission and output escaping.
- Application confirmation with reference ID.
- Printable application summary.
- Responsive and accessible user interface.

## Technologies Used

- HTML5
- CSS3
- JavaScript
- jQuery
- PHP 8.2
- Docker (optional)

## Project Structure

```text
WebLab2/
├── index.php
├── result.php
├── includes/
│   └── validation.php
├── css/
│   └── style.css
├── js/
│   └── script.js
├── Dockerfile
├── requirements.md
├── plan.md
└── README.md
```

## Running Locally

### Option 1: PHP Development Server

1. Install PHP 8.1 or above.
2. Open the terminal in the project folder.
3. Run:

   ```bash
   php -S localhost:8000
   ```
   
4. Open `http://localhost:8080/index.php`.

## Deployment

The application can be deployed using AWS Elastic Beanstalk:

1. Push the project to a GitHub repository.
2. Create an AWS Elastic Beanstalk application.
3. Select the PHP platform.
4. Upload the project ZIP file.
5. Deploy the application.
6. Open the generated application URL.

**Note:** GitHub Pages does not support PHP execution. A PHP-compatible hosting service is required.

## Author

Tarun

B.Tech – Computer Science and Engineering

## Live Deployment

Pending deployment.
