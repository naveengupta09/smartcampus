# Hostinger Deployment Guide (SmartCampus & College CRM)

This guide explains how to deploy both the **SmartCampus website** and the **College CRM** to Hostinger, and configure the REST API integration between them.

---

## Choosing a Hosting Strategy

When hosting two applications, you have two options on Hostinger:

### Option A: Subdomain Approach (Highly Recommended)
- **Structure**: 
  - Main website (SmartCampus) &rarr; `https://yourdomain.com` (Root: `public_html`)
  - College CRM &rarr; `https://crm.yourdomain.com` (Root: `public_html/crm` or managed subdomain folder)
- **Why**: Keeps files, rewrite rules (`.htaccess`), and databases completely isolated. Avoids routing conflicts.

### Option B: Subfolder Approach
- **Structure**: 
  - Main website &rarr; `https://yourdomain.com` (Root: `public_html`)
  - College CRM &rarr; `https://yourdomain.com/collegecrm` (Root: `public_html/collegecrm`)
- **Why**: Useful if you do not want to configure DNS for subdomains. Requires configuring `.htaccess` carefully to bypass rewrite rules.

---

## Step 1: Create Databases on Hostinger hPanel

1. Log in to your **Hostinger hPanel**.
2. Go to **Databases > MySQL Databases**.
3. Create **two separate databases** (recommended for data security) or one database if you share tables:
   - **Database 1**: `u123456789_smartcampus` (for the main website)
   - **Database 2**: `u123456789_collegecrm` (for the CRM)
4. Create database users and set strong passwords. Note down:
   - Database Host (usually `localhost` or a specific IP shown in Hostinger)
   - Database Name
   - Username
   - Password

---

## Step 2: Upload Files

### For the Main Website (SmartCampus)
Upload all SmartCampus files directly inside the root directory `public_html/` using the Hostinger File Manager or FTP (e.g. FileZilla):
- Folders: `admin/`, `assets/`, `config/`, `css/`, `includes/`, `js/`, `uploads/`
- Files: `index.php`, `about.php`, `academic.php`, `board.php`, `contact.php`, `courses.php`, `facilities.php`, `gallery.php`, `grievance.php`, `grievance-submit.php`, `grievance-status.php`, `iiqa.php`, `notices.php`, `program.php`, `.env`, `.htaccess`, `database_import.sql`, `import_database.php`.

### For the College CRM
#### If using Subdomains (Option A):
1. In Hostinger hPanel, go to **Domains > Subdomains** and create `crm.yourdomain.com`.
2. A folder will be created (usually `public_html/crm/`).
3. Upload all College CRM files inside this directory.

#### If using Subfolders (Option B):
1. Create a directory named `collegecrm` inside `public_html/` (resulting in `public_html/collegecrm/`).
2. Upload all College CRM files inside this directory.
3. Make sure the CRM folder contains its own `.htaccess` or configure SmartCampus's `.htaccess` to ignore the `collegecrm` subfolder if routing conflicts occur.

---

## Step 3: Run Database Imports

For both applications, you must import their database schema.
- **SmartCampus**: Navigate to `https://yourdomain.com/import_database.php` in your browser. Enter the database credentials you created for SmartCampus and run the importer.
- **College CRM**: Import its database SQL file using **phpMyAdmin** in Hostinger hPanel under the CRM database (`u123456789_collegecrm`).
- **CRITICAL**: Delete or rename `import_database.php` from your live server after a successful import for security.

---

## Step 4: Configure Environment Files (.env)

Update the `.env` file of both applications.

### SmartCampus `.env` Configuration
Configure the database and point the CRM variables to the live CRM endpoint:
```env
DB_CONNECTION="mysql"
DB_HOST="localhost"
DB_PORT="3306"
DB_DATABASE="u123456789_smartcampus"
DB_USERNAME="u123456789_sc_user"
DB_PASSWORD="your_smartcampus_db_password"
DB_PREFIX=""

# ==============================================================================
# COLLEGE CRM INTEGRATION
# ==============================================================================
# Option A (Subdomain):
CRM_API_ENDPOINT="https://crm.yourdomain.com/api/v1/submit_grievance.php"

# Option B (Subfolder):
# CRM_API_ENDPOINT="https://yourdomain.com/collegecrm/api/v1/submit_grievance.php"

CRM_API_TOKEN="crm_sec_grievance_token_9823471083427"
```

### College CRM Config/Environment
Update the CRM database settings to match `u123456789_collegecrm` and ensure the grievance API matches the authentication token specified above.

---

## Step 5: Configure SMTP Mail Settings

To ensure emails are reliably sent, configure SMTP using Hostinger's email service:
1. Log in to the SmartCampus admin dashboard (`https://yourdomain.com/admin/`).
2. Go to **Global Settings > SMTP Settings**.
3. Set your Hostinger SMTP details:
   - **SMTP Host**: `smtp.hostinger.com`
   - **SMTP Port**: `465` (SSL) or `587` (TLS)
   - **SMTP Encryption**: `ssl` or `tls`
   - **SMTP Username**: `your-email@yourdomain.com` (created in Hostinger Email section)
   - **SMTP Password**: Your Hostinger email password
   - **From Email Address**: `your-email@yourdomain.com`
   - **From Name**: `SmartCampus Grievance Cell`

---

## Step 6: Configure Top Header/Topbar Display Toggles

To toggle between displaying your email, secondary phone number, or hiding the second slot in the header:
1. Log in to the SmartCampus admin dashboard (`https://yourdomain.com/admin/`).
2. (Optional) To display a secondary phone number, first configure it in **Global Settings > Contacts & Socials** (Secondary Phone Number / Phone 2 field) and save.
3. Go to **Global Settings > Frontend Toggles & Admission Settings** tab.
4. Set the **Topbar Second Field Display** select dropdown to **Show Email**, **Show Secondary Phone**, or **Hidden (Show Nothing)**.
5. Click **Save Settings**. Verify the frontend reflects your configuration.

---

## Step 7: Live Sync Verification

1. Go to the live grievance form (`https://yourdomain.com/grievance`).
2. Submit a test grievance.
3. Verify that:
   - The submission succeeds and gives a reference code.
   - An email is dispatched.
   - You can check `public_html/uploads/crm_sync.log` using Hostinger File Manager to confirm a `SUCCESS` sync message.
   - The grievance appears immediately inside the live College CRM database/dashboard.

