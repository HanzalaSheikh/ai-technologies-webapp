# Retro - AI Agency & Technology CodeIgniter Template Documentation

## 1. Project Overview
**Retro** is a premium, high-performance landing page and technology template built using the **CodeIgniter 4** PHP framework. It is specifically designed for AI Agencies, SaaS platforms, Tech Startups, and Digital Creative Studios. The project focuses on modern aesthetics, offering both Dark and Light modes with a highly flexible layout system.

### Key Features:
- **Framework**: Built on CodeIgniter 4.x for fast and secure performance.
- **Visual Styles**: Full support for Light and Dark modes.
- **Pre-built Homepages**: 8+ unique index layouts tailored for various agency styles.
- **Comprehensive Page Set**: Includes 70+ view files covering:
    - **Services**: Multiple versions and detailed service breakdowns.
    - **Projects/Portfolio**: 6 variations of project galleries.
    - **Shop/E-commerce**: Product grids, details, cart, and checkout interfaces.
    - **Blog**: Professional blog layouts with post detail views.
    - **Utility**: FAQ, Pricing, Team, Testimonials, Login, Signup, and 404 pages.
- **Responsive Design**: Fully optimized for mobile, tablet, and desktop views.
- **Clean Codebase**: Organized directory structure following MVC patterns (primarily Controller-View for this template).

---

## 2. Getting Started & Installation

### Prerequisites
Before running the project, ensure your system meets the following requirements:
- **PHP**: Version 8.1 or higher.
- **PHP Extensions**: `intl`, `mbstring`, `json`, `mysqlnd` (optional), `libcurl`, `xml`.
- **Composer**: Installed on your system for dependency management.
- **Server**: Apache, Nginx, or the built-in CodeIgniter development server.

### Installation Steps
1. **Extract the Project**: Move the files to your local server directory (e.g., `htdocs` for XAMPP).
2. **Install Dependencies**:
   Open your terminal in the project root (`Landing` folder) and run:
   ```bash
   composer install
   ```
3. **Environment Configuration**:
   - Locate the `env` file in the root directory.
   - Rename or copy it to `.env`.
   - Open `.env` and set the environment to development:
     ```env
     CI_ENVIRONMENT = development
     ```
   - Update your Base URL:
     ```env
     app.baseURL = 'http://localhost:8080/'
     ```
     *(Note: If you are using a subfolder like `http://localhost/retro/public/`, use that instead.)*

---

## 3. How to Run the Project

### Method A: Built-in Spark Server (Recommended)
This is the easiest way to get started without configuring a separate web server.
1. Open your terminal in the project root.
2. Run the following command:
   ```bash
   php spark serve
   ```
3. Access the site at: `http://localhost:8080`

### Method B: Using XAMPP/WAMP/Apache
1. Ensure the project is in your server's web root (e.g., `C:/xampp/htdocs/retro`).
2. Point your browser to the `public` folder:
   `http://localhost/retro/public/`
   *Note: CodeIgniter 4 serves everything from the `public` directory for security.*

---

## 4. Project Structure
The project follows the standard CodeIgniter 4 structure:

- **`app/`**: The core application logic.
    - **`Controllers/`**: Contains `Home.php` which handles the dynamic routing of pages.
    - **`Views/`**: Contains 70+ PHP files for all pages (e.g., `index.php`, `about-us.php`, `contact.php`).
    - **`Config/`**: Configuration files for routes, app settings, and security.
- **`public/`**: The web root. Only this folder should be accessible from the web.
    - **`assets/`**: Contains all CSS, JavaScript, Images, and Fonts.
    - **`index.php`**: The main entry point.
- **`writable/`**: Stores logs, cache, and session data. *Ensure this folder has write permissions.*
- **`vendor/`**: Libraries managed by Composer.

---

## 5. Customization Guide

### Changing Themes (Dark/Light)
The project includes specific view files for dark mode (e.g., `index-dark.php` vs `index.php`). You can switch between them by editing the URL or updating the default route in `app/Config/Routes.php`.

### Updating Content
All content is located within the `app/Views/` files. Simply open the relevant `.php` file and edit the HTML text.

### Dynamic Routes
The `app/Controllers/Home.php` controller is set up to automatically load views based on the URL. For example:
- Visiting `/contact` will automatically look for `app/Views/contact.php`.
- Visiting `/index-2-dark` will load `app/Views/index-2-dark.php`.

---

## 6. Troubleshooting
- **404 Error**: Ensure your `.htaccess` file is present in the `public/` directory (it is included by default).
- **White Page**: Check the `writable/logs/` folder for error logs. Ensure your PHP version is 8.1+.
- **Assets Not Loading**: Ensure the `app.baseURL` in your `.env` file correctly matches your local URL.
