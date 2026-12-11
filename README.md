# Barangay Connect

**A simpler way for residents and barangay staff to stay connected.**

Barangay Connect is a website for local community services. Residents can request documents, report concerns, and follow updates from a phone or computer. Staff have one place to review requests, respond to complaints, and share announcements.

![Resident dashboard with document requests, complaints, and announcements](screenshot/S1.png)

## Why we built it

Applying for a document or following up on a concern can mean repeated office visits and scattered paperwork. Barangay Connect brings applications, updates, and records together so residents can check progress and staff can see what needs attention.

## What you can do

| Feature | How it helps |
| --- | --- |
| **Request documents** | Apply for Barangay Clearance or Barangay Certification, upload supporting files, and check when a document is ready for pickup. |
| **Report a concern** | Submit a complaint, add evidence and a map location, and follow its status and messages from the office. |
| **Request streets or equipment** | Apply for street use or closure, or ask to borrow available barangay equipment. Review and confirm arrangements offered by staff. |
| **Read announcements** | Find community news, events, and notices in one place. |
| **Track your activity** | View your requests, complaints, and updates through your resident account. |
| **Manage office work** | Staff can review applications, record office payments, prepare documents, track pickup and equipment returns, and manage announcements. Administrators also manage staff access and review activity logs. |

Document payments and pickup still take place at the barangay office. The website helps residents submit information and follow progress before visiting.

## A look inside

**Staff dashboard:** see pending requests, open complaints, and an overview of community services.

![Staff dashboard with pending requests and service statistics](screenshot/S1-Admin.png)

**On mobile:** access services and check complaint progress, office messages, and the reported location.

<p>
  <img src="screenshot/S1%20mobile.png" alt="Mobile resident dashboard with service shortcuts and announcements" width="300">
  <img src="screenshot/S3%20Mobile.png" alt="Mobile complaint page showing progress, office messages, and a map location" width="300">
</p>

<details>
<summary>More screenshots: sign-in and announcements</summary>
**Resident sign-in**

![Resident sign-in page](screenshot/S0.png)

**Community announcements**

![Announcements page with community news and events](screenshot/S2.png)

</details>

*Screenshots show sample content used while developing the project.*

## Self-hosting

These steps are for a **new installation** on your own server or PHP hosting account. You will need terminal access and:

- PHP **8.5**, Composer, and PHP's PostgreSQL extension (`pdo_pgsql`).
- PostgreSQL, with an empty database and a database user that can create tables.
- Node.js **22.12+**, npm, and Git.
- An Apache or Nginx website configured to run Laravel through PHP, with a domain and HTTPS enabled.

### 1. Download the project

```bash
git clone https://github.com/dukehug/Barangay_Connect.git barangay-connect
cd barangay-connect
cp .env.example .env
```

### 2. Set your website and database details

Open `.env` and update these values. Replace the example domain, email, and passwords with your own. Use the database and user you created above.

```dotenv
APP_NAME="Barangay Connect"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://barangay.example.com

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=barangay_connect
DB_USERNAME=barangay_user
DB_PASSWORD="replace-with-your-database-password"

SEED_ADMIN_EMAIL=admin@example.com
SEED_ADMIN_PASSWORD="replace-with-a-strong-admin-password"
SESSION_SECURE_COOKIE=true
QUEUE_CONNECTION=sync
```

`QUEUE_CONNECTION=sync` keeps this small installation simple by running jobs immediately, without a separate background worker. Keep `.env` private.

### 3. Install and prepare the application

Run these commands from the project folder:

```bash
composer install --no-dev --optimize-autoloader --no-interaction
php artisan key:generate --no-interaction
php artisan config:clear --no-interaction
php artisan migrate --seed --force --no-interaction
php artisan storage:link --no-interaction
npm ci
npm run build
php artisan optimize --no-interaction
php artisan filament:optimize --no-interaction
```

This creates the tables, administrator account, and default document and complaint types. With `APP_ENV=production`, sample accounts and demo records are not added. Run the seeding step only for initial setup; running it again resets the administrator's password to the value in `.env`.

### 4. Connect your domain and enable scheduled tasks

In your web server or hosting panel:

- Set the website's document root to the project's **`public/`** folder, for example `/var/www/barangay-connect/public`.
- Enable Laravel URL routing: requests that are not existing files must go through `public/index.php`.
- Allow the PHP process to write to **`storage/`** and **`bootstrap/cache/`**.

Add this cron entry under the account that runs the application. Replace `/var/www/barangay-connect` with your actual project path, and use the full path to your PHP 8.5 executable if needed:

```cron
* * * * * cd /var/www/barangay-connect && php artisan schedule:run --no-interaction >> /dev/null 2>&1
```

This checks expired reservation confirmations and cleans up temporary uploads automatically.

### 5. Open the website

- **Residents:** open your domain and choose the registration link to create an account.
- **Staff:** open `/admin` on your domain and sign in with the administrator email and password from step 2.

Before inviting residents, update the office name and contact details in `config/barangay.php`, then rerun `php artisan optimize --no-interaction`. Add your actual streets and equipment under **Streets & Equipment** in the staff panel and set their availability. Keep regular backups of the PostgreSQL database, `storage/app`, and your `.env` file in a private location.

## Built with

PHP 8.5, Laravel 13, Filament 5, PostgreSQL, Livewire, Tailwind CSS, and Leaflet.

## Our team

| Name | Contribution |
| --- | --- |
| Alicaway, Edrick C | Full Stack Development & Deployment |
| Francisco, Ashley Renee P. | Database |
| Labastida, Anthony Kynth. | System Analysis |
| Tan, Nathan Stephen R. | Documentation |
| Xu, Yong Lou. | Lead Programmer |
| Julio, Paul Benedict | Team Leader / Project Manager |

**Instructors**

- Maricel Barrameda
- Lesliean Latosa 

**Testers**

- Elijah Auza
- Randolph Resurreccion
- John Steven Maluenda

## Thank you

Thank you to every teammate for the time, effort, and care you put into this project. To our instructors, thank you for your guidance and encouragement throughout the semester. To our testers, thank you for trying the system, finding problems, and helping us improve it.

Barangay Connect is a shared achievement, and we are grateful to everyone who helped bring it to life.

---

