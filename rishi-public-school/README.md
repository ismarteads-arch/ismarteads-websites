# Rishi Public School: Website + Admin Panel (CMS)

> **Hostinger quick start:** create a MySQL database → upload and extract this ZIP into `public_html` → open `/install.php` → delete `install.php` → log in at `/admin`. Full steps are in section 1.

This package is the public website plus a secure admin panel at **/admin**. From the admin panel you manage:

| Module | What it does |
|---|---|
| **Dashboard** | Lead KPIs, a 30-day enquiry chart, pipeline, breakdowns by class, locality and campaign, latest enquiries and due follow-ups |
| **Leads (CRM)** | Every website enquiry is saved here, with a 7-stage pipeline: New → Contacted → Visit Scheduled → Campus Visited → Application Submitted → Admitted / Not Interested. Also: follow-up dates, notes and history, call and WhatsApp buttons, search and filters, bulk updates, CSV export, manual entry for walk-ins and phone calls, and UTM campaign tracking |
| **SEO** | Meta title, description, keywords, share image and noindex for every page, with a live Google preview and length checks. Also: GA4, Google Tag Manager, Meta Pixel, Search Console and Bing verification, custom head and body code, robots.txt, an automatic XML sitemap and School schema markup |
| **News & Events** | Post news, events (with date, time and venue), achievements, circulars and board results. Each item can have a cover photo, a PDF attachment and its own SEO. Every item gets its own page (`/news/<title>`). Upcoming events are listed automatically with Google Event markup, and pinned items also appear on the home page |
| **Mandatory Documents** | CBSE mandatory public disclosure. Upload or replace each PDF with one click (or paste a Google Drive link), add new documents, sort them into sections (Documents & Information, Results & Academics, Staff, Infrastructure, Other), hide or reorder them, and edit the General Information table (affiliation no., school code, principal). Documents without a file are hidden from the public page automatically, and the dashboard reminds you which are still missing |
| **Gallery** | Upload photos (several at once; they are resized and thumbnailed automatically). Also: albums, titles and alt text, publish/hide, "featured on home" and bulk actions |
| **Reviews & Testimonials** | Parents submit reviews on the website, and you approve, reject, feature or edit them. You can also add testimonials yourself (with a photo) and set a "Review us on Google" button link |
| **Social Links** | Add, edit, reorder and hide Facebook, Instagram, YouTube, WhatsApp, LinkedIn, X, Google and other links. They update the footer and the schema markup |
| **Announcement Bar** | A colour strip above the top bar for admissions, holidays, events or exam notices. Message, button and link, 6 colours, start/end dates, all pages or home only, and visitors can close it. Live preview and ready-made messages included |
| **Integrations / API** | Send leads to any CRM. **API keys** let a CRM pull leads (`/api/v1/leads.php`) and update their status. **Webhooks** push every new lead instantly to Zapier, Make, Pabbly, Zoho, LeadSquared, HubSpot and others, with a signed request and a delivery log. Full developer guide inside the admin panel |
| **Settings** | Phone numbers, WhatsApp, email, address, map, office hours, admission year and banner, the locality list, lead email alerts, and admin/editor users |

The **technology** is PHP 8.0+ with MySQL/MariaDB (or SQLite). It has no frameworks and nothing to compile, and runs on Hostinger, cPanel or any PHP host.

---

## 1. Deploy on Hostinger (about 10 minutes)

1. **Create a database:** hPanel → *Databases* → *MySQL Databases*. Create a database and user, and note the **DB name, user and password** (the host is usually `localhost`).
2. **Upload the files:** hPanel → *File Manager* → `public_html`. Upload the ZIP, then **Extract** it. Make sure the hidden `.htaccess` files are there (in the root and in `app/`, `storage/` and `uploads/`).
3. **Check the PHP version:** hPanel → *Advanced* → *PHP Configuration*. Choose **PHP 8.1 or newer** and confirm the `pdo_mysql` and `gd` extensions are ticked (they are on by default).
4. **Run the installer:** open `https://yourdomain/install.php`, enter the database details, the website URL and your admin email and password, then click **Install**.
5. **Delete `install.php`** in File Manager. It also refuses to run again once installed.
6. **Log in** at `https://yourdomain/admin/`.
7. **Connect Google:**
   - In Search Console, add the site and paste the verification code into *Admin → SEO → Global*.
   - Submit `https://www.rishipublicschool.in/sitemap.xml`.
   - Add your GA4 ID in the same place.

> **Testing on a temporary domain?** In `.htaccess`, comment out the 3 "Force HTTPS + www" lines until the real domain points to Hostinger.

### Moving from Wix
- **301 redirects:** the old Wix URLs (`/about-school`, `/facilty`, `/admissions`…) are already redirected to the new pages, so your Google rankings carry over.
- **PDFs:** before switching the domain, download the Mandatory Disclosure PDFs from Wix, then upload each one in *Admin → Mandatory Docs → Upload PDF*.

---

## 2. Everyday use

- **New enquiry:** you get an email (set this up in *Settings → Lead Notifications*), and the lead appears under **Leads → New**. Call the parent, set the status and a follow-up date, and add a note.
- **Campaign tracking:** add `?utm_source=facebook&utm_campaign=admissions-2026` to ad links. The source then shows on each lead and on the dashboard.
- **News or an event:** go to *News & Events → Add*. Choose the type (Event needs a date), add a photo or PDF, and Save. It appears on the News & Events page and in the sitemap straight away.
- **New photos:** *Gallery → Upload*. Tick ★ "featured" to show a photo on the home page strip.
- **Reviews:** share `https://www.rishipublicschool.in/reviews.html#write-review` with parents on WhatsApp, then approve their reviews under **Reviews**. Approved reviews appear on the home page and the Reviews page.
- **Phone number or admission year change:** *Settings → School & Contact*. It updates every page at once. Wherever you type `{year}` (SEO titles, the top bar badge, the announcement) it is replaced with the admission year.
- **Announcement:** go to *Announcement Bar*, type the message, choose a colour and optional dates, then Save. It goes live immediately.

## 3. Connecting a CRM
- **Easiest (push):** in your CRM, Zapier, Make or Pabbly, create a "Catch webhook" and copy its URL. Paste it in *Admin → Integrations / API → Webhooks → Add webhook*, then click **Send test**.
- **Developer / custom CRM (pull):** go to *Admin → Integrations / API → API Keys → Generate key* and share the key and the developer guide (on the same page) with the CRM team.
- **Revoking access:** revoke a key or delete a webhook to cut off access instantly.

## 3b. Security built in
- Passwords are hashed with bcrypt, and logins are limited to 5 failed attempts per 15 minutes.
- Session cookies are secure, every form has a CSRF token, and all database queries use prepared statements.
- API keys are stored only as SHA-256 hashes and shown once. They have scopes (read / write) and a rate limit of 120 requests per minute. Webhooks are HMAC-signed and cannot target private or local network addresses.
- Uploads are checked, re-encoded with GD and given random names. Scripts cannot run in `/uploads`.
- `app/` and `storage/` are blocked from the web, and the admin pages are marked noindex.
- The public forms have spam protection: a honeypot field, a minimum fill time, per-IP rate limits and duplicate-number detection.
- **Roles:** an *Admin* has full access. An *Editor* can work on leads, SEO text, the gallery, reviews and social links, but cannot delete leads, edit custom code or open Settings.

## 4. Updating later
Upload the new files over the old ones; keep `app/config.php`, `storage/` and `uploads/`, and do not upload `install.php` again. Database changes apply automatically on the next page load.

## 5. Backups
- **MySQL:** use hPanel → *Backups*, or *phpMyAdmin → Export*. Also back up `/uploads`.
- **SQLite:** copy `storage/rps.sqlite` and `/uploads`.

## 6. File map
```
index.php, about-school.php …   public pages (served at .html URLs via .htaccess)
news-item.php                     single news/event page, served at /news/<slug>
admin/                            admin panel
api/lead.php, api/review.php      form endpoints
app/                              config, database and helper code (blocked from the web)
uploads/                          images uploaded from the admin panel
images/, css/, js/, docs/         site assets
sitemap.php, robots.php           served as /sitemap.xml and /robots.txt
install.php                       one-time installer: delete after use
```

Tested on PHP 8.3 with MariaDB 10.11 (the same engine Hostinger uses) and with SQLite.
