# NorthPoint Property Recovery

A marketing website for a property restoration company, with an emergency request form and a staff dashboard for handling incoming inquiries.

| | |
|---|---|
| **Author** | Hanzala ul haq |
| **Date** | December 2026 |
| **Built with** | PHP, MySQL, Bootstrap 5, jQuery |

NorthPoint Property Recovery is a fictional company. The name, phone number, stories and photography are placeholders created for this project.

## 1. About the project

When a pipe bursts or a fire breaks out, people are stressed and in a hurry. A restoration company's website has to earn trust quickly and make it easy to ask for help. That was the brief I set myself: a calm, credible site that explains what the company does, and a request form that works fast on a phone at two in the morning.

Behind it sits a small staff dashboard, so the team can see who needs a call back first. The project is built to be easy to adapt. Swap the copy and photos and it is ready for a real restoration business.

## 2. What it does

### For visitors

- A single-page site covering services, the recovery process, customer stories, company values and commercial work.
- Six service areas: emergency restoration, water damage, fire and smoke, mould and environmental, waterproofing, and reconstruction.
- A step-by-step view of how a job runs, from the first call to the final coat of paint.
- A request form that asks for name, phone, email, property type (residential or commercial), what happened, address and a message.
- The form submits in the background and shows clear feedback on the page, including inline messages when a field needs fixing.
- A click-to-call phone number in the header and on the call-to-action banner.
- Scroll-reveal animations and a navigation bar that highlights the current section. Both respect the visitor's "reduce motion" setting.

### For the staff (dashboard)

- A secure login.
- A list of the 200 most recent inquiries, newest first.
- Filters for All, New, Read and Archived, each with a live count.
- One-click actions to mark an inquiry as read or archive it.
- Emergency requests are flagged automatically when the problem mentions water, flooding, sewage or fire.

### Built-in safeguards

- CSRF protection on every form.
- A hidden spam-trap field that catches simple bots.
- Server-side validation of every field, whatever the browser sends.
- Prepared statements for all database queries, and escaped output.
- Passwords stored as bcrypt hashes, with the session ID regenerated on login.

## 3. Tech stack

| Layer | What I used |
|---|---|
| Frontend | HTML5, CSS3 (custom theme on top of Bootstrap), JavaScript, jQuery, Bootstrap 5, Google Fonts |
| Backend | PHP with PDO and prepared statements |
| Database | MySQL / MariaDB |
| Local server | XAMPP, WAMP or any LAMP stack |

## 4. Folder structure

```
northpoint/
  index.php              home page and request form
  install.php            one-time admin account setup (delete after use)
  database.sql           schema
  config/db.php          database connection, CSRF and login helpers
  includes/              shared header and footer
  api/inquiry.php        form endpoint (validation and saving, returns JSON)
  admin/                 login, dashboard and logout
  assets/
    css/style.css        theme
    js/main.js           navigation, animations and the form
    img/                 photography
```

## 5. Running it locally

1. Install XAMPP and start Apache and MySQL.
2. Copy the `northpoint` folder into `htdocs`.
3. Import `database.sql` in phpMyAdmin, or run `mysql -u root < database.sql`. It creates a database called `northpoint_db` with two tables.
4. Check `config/db.php`. The defaults are user `root` with an empty password, which is what XAMPP uses out of the box.
5. Open the installer once to create the admin account:

   ```
   http://localhost/northpoint/install.php
   ```

   Then **delete `install.php`**.
6. Open the site:

   ```
   http://localhost/northpoint/
   ```

## 6. Staff access

The dashboard is at:

```
http://localhost/northpoint/admin/
```

The installer creates one account:

| Username | Password |
|---|---|
| admin | ChangeMe!2026 |

This is only there so the project can be explored. Change it, and remove the password from `install.php`, before putting the site anywhere public.

## 7. Database

There are two tables.

| Table | Purpose |
|---|---|
| `inquiries` | Each request, with contact details, property type, service, address, message, an emergency flag and a status (new, read or archived) |
| `admin_users` | Staff accounts, with bcrypt password hashes |

## 8. Known limitations and next steps

This version is a working prototype, and a few areas are deliberately kept simple. These are the items I would tackle first before a real deployment.

- **Placeholder content.** The phone number, customer stories, insurer details and photographs are sample material and should be replaced with real, licensed content.
- **Notifications.** New inquiries are saved, but nobody is emailed or texted. For an emergency service, an instant alert to the on-call team would be the first thing to add.
- **Spam protection.** The hidden field catches simple bots. A CAPTCHA or rate limiting would handle the rest.
- **Login protection.** There is no limit on failed login attempts yet.
- **Staff accounts.** There is one admin account and no page for changing the password or adding users.
- **Emergency detection.** The flag is based on keywords in the selected problem type. It is a useful first pass, but it is not a substitute for a person reading the request.
- **Dashboard size.** The list shows the latest 200 inquiries, with no search or pagination.
- **Image size.** The photographs are large PNG files. Converting them to compressed WebP would make the site load much faster.
- **No automated tests.** Everything was checked by hand.

## 9. Credits

- Bootstrap, jQuery and Google Fonts, loaded from public CDNs.
- Placeholder photographs in `assets/img` are sample images for demonstration.
