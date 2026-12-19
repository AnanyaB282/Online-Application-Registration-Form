# ASSIGNMENT 2 – ONLINE APPLICATION / REGISTRATION FORM

## Files
- `index.php`: Form, PHP server-side validation and formatted submitted-details page.
- `style.css`: Page styling.
- `script.js`: jQuery client-side validation and phone-number filtering.
- `Dockerfile.vercel`: Configuration for running the PHP application in a container on Vercel.

## Important
PHP must run on a PHP-enabled server. Opening `index.php` directly as a local file will not execute PHP.

## Run Locally
1. Install XAMPP.
2. Copy the `Assignment_2_Registration_Form` folder into `C:\xampp\htdocs\`.
3. Start Apache from the XAMPP Control Panel.
4. Open `http://localhost/Assignment_2_Registration_Form/` in your browser.
5. Fill in the form and submit. The PHP page validates and displays the submitted details.

## GitHub
The project source code is uploaded to GitHub for version control and deployment.

## Cloud Hosting – Vercel
This project is prepared for container-based deployment on Vercel using `Dockerfile.vercel`.

Deployment process:
1. Upload the project files to a GitHub repository.
2. Import the GitHub repository into Vercel.
3. Vercel uses `Dockerfile.vercel` to build the PHP and Apache environment.
4. Deploy the project and obtain the generated website URL.
5. Open the deployed URL and test the registration form.

Note: Vercel's container runtime is currently in beta. Successful deployment and PHP form processing must be tested before considering the application fully deployed.

## Data Handling
This academic demo does not save data to a database; it validates the submitted information and displays it in the browser as required by the assignment.

## Project Purpose
To demonstrate the development of an online student registration form using front-end and back-end web technologies.