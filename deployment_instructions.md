# How to Deploy to public_html (PHP Version)

This directory contains the fully functional, native PHP version of the Treasure Assured Nigeria Limited website. It has been converted from React into clean, fast PHP files using the Tailwind CSS CDN and GSAP ScrollTrigger for premium responsiveness and animations.

## Files Included

1. `index.php` - The main landing page, containing all section layouts.
2. `header.php` - The website's navigation bar, HTML head metadata, fonts, styles, and Tailwind configuration.
3. `footer.php` - The website's footer layout, scripts for animations, mobile menu logic, and the WhatsApp float.
4. `send_mail.php` - A backend script that receives and validates form data, sends emails via PHP `mail()`, and redirects with status flags.
5. `public/` - Directory containing your brand logo and assets (images, icons, favicon).

---

## Deployment Steps

1. **Compress the Files**:
   - Select the following files and folders:
     - `index.php`
     - `header.php`
     - `footer.php`
     - `send_mail.php`
     - `public/` (entire directory)
   - Compress them into a single `.zip` file (e.g. `treasure-php.zip`).

2. **Upload to cPanel**:
   - Log in to your hosting account (cPanel, DirectAdmin, Plesk, etc.).
   - Open the **File Manager** and navigate to your domain's root folder (usually `public_html`).
   - Click **Upload** and select the `.zip` file you created.
   - Once uploaded, select the `.zip` file and click **Extract**.

3. **Verify Paths**:
   - Make sure that `index.php` is located directly in the root of `public_html` (not in a subfolder, unless you want the site to load at `yourdomain.com/subfolder/`).
   - The directory structure should look like this:
     ```text
     public_html/
     ├── index.php
     ├── header.php
     ├── footer.php
     ├── send_mail.php
     └── public/
         ├── logo.png
         ├── hero-bg.jpg
         ├── about-visual.jpg
         ├── avatar-1.jpg
         ├── avatar-2.jpg
         └── favicon.svg
     ```

---

## Configuring Form Submissions (Email Setup)

By default, form submissions from the **Book Appointment** and **Contact Us** forms are sent to `info@treasureassured.ng`.

To change this recipient address:
1. Open the `send_mail.php` file.
2. Find the following line (around line 6):
   ```php
   $to = "info@treasureassured.ng";
   ```
3. Replace `"info@treasureassured.ng"` with your desired email address.
4. Save the file.

*Note: The script uses PHP's native `mail()` function. Ensure that your hosting provider has email services enabled and has not disabled the php mail function.*
