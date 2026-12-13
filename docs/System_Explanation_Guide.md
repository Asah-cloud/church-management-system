# OLQP Parish Portal - System Explanation Guide

This guide explains the project in plain language for handover, a presentation,
or future maintenance. It complements the PHP and Blade comments in the code.


## 1. What the system does

The OLQP Parish Portal has two connected applications:

1. **Member portal** - members register, sign in, manage their profile, view
   announcements/devotions, maintain family and sacramental records, request
   donation verification, and contact parish staff.
2. **Staff administration panel** - authorised parish staff use Filament at
   `/admin` to manage members, communications, finance, reports, the public
   website, and operational records.

The public landing page at `/` is a third, public-facing part of the same
application. Its history, social links, gallery, and content are managed by
staff, not hard-coded into the page.

## 2. Technology and application structure

| Area | Purpose |
| --- | --- |
| Laravel | The main PHP application framework. It handles routing, security, database access, queues, validation, and scheduled commands. |
| MySQL | Production database for members, donations, family links, announcements, roles, and all operational records. |
| Filament | The staff administration interface at `/admin`. |
| Tailwind CSS and Blade | Responsive public and member-facing user interface. |
| Arkesel SMS channel | Sends password codes, birthday wishes, donation notifications, imported-password messages, and announcements. |
| Supervisor queue worker | Processes queued SMS work in the background. |
| Laravel Scheduler + server cron | Runs birthday and database-backup commands at their scheduled times. |

Important application folders:

| Folder | What belongs there |
| --- | --- |
| `app/Models` | Database-backed business records and their relationships. |
| `app/Http/Controllers/Member` | Member portal workflows and validation. |
| `app/Filament` | Staff pages, resources, reports, widgets, forms, and role-based actions. |
| `app/Services` | Reusable multi-step business processes, such as imports, donation review, and SMS targeting. |
| `app/Support` | Small reusable rules such as phone normalisation and family/sacrament profile synchronisation. |
| `app/Jobs` | Queue tasks that run outside the web request, principally SMS work. |
| `app/Notifications` | The content and delivery channel for SMS messages. |
| `resources/views` | Blade templates for public, member, printable, and custom Filament pages. |
| `routes/web.php` | Browser routes and the access boundary for each route group. |
| `routes/console.php` | Scheduled birthday and database-backup commands. |

## 3. Two separate login systems

The project deliberately uses two authentication guards.

| User type | Database model | Guard | Login area |
| --- | --- | --- | --- |
| Parish member | `Member` | `member` | `/login` |
| Parish staff | `User` | `web` | `/admin` |

This is a security boundary. A member account cannot accidentally access the
staff panel, and a staff account does not become a member-portal account just
because it has the same email address.

## 4. Member registration and profile identifiers

When a person registers, the system:

1. Validates the personal information, email address, telephone numbers,
   password, and one SCC selection.
2. Converts email and phone numbers to consistent formats to prevent duplicate
   records caused by different spelling/formatting.
3. Creates the member immediately with membership status `member`.
4. Generates two identifiers in the `Member` model:
   - **Global Member ID** - permanent system-wide ID, for example
     `MEM-2026-000001`.
   - **Parish ID** - determined by the one selected SCC, for example
     `OLA-2026-0001`, `OLF-2026-0001`, or `OLQP-2026-0001`.
5. Places the new record in the staff review list using `needs_review`, without
   blocking the member from logging in.
6. Attempts to send a welcome notification. A notification failure is logged
   but never prevents registration or the redirect to Login.

The code locks the sequence while an ID is generated. That prevents two people
who register at the same moment from receiving the same ID.

## 5. Imported member workflow

Staff can import a prepared spreadsheet instead of creating members one at a
time.

1. The import service reads **all** rows before any database write.
2. It checks required columns, SCC value, dates, email format, phone format,
   duplicates inside the spreadsheet, and duplicates already in the database.
3. If one row fails, no member is imported. Staff receive a list of row errors.
4. If every row is valid, all members are created inside one database
   transaction.
5. Each imported member receives a generated temporary password by queued SMS.
6. `must_change_password` sends that member to Change Password before their
   dashboard can be viewed.

This process avoids a half-imported parish register and avoids staff manually
sharing initial passwords.

## 6. Password reset workflow

The reset system is SMS-based:

1. The member supplies their email address.
2. If the email exists, the system creates a six-digit code valid for 15
   minutes and sends it by SMS.
3. Only a password hash of the code is stored; the plain code is never saved.
4. The code has a limited number of attempts and is deleted after successful
   reset.
5. The response is intentionally the same for known and unknown emails, so an
   outsider cannot use the form to discover who has an account.

The row is locked during reset, preventing the same code from being accepted by
two simultaneous browser submissions.

## 7. Family records

Family information uses two related concepts:

| Record | Used when | Confirmation needed? |
| --- | --- | --- |
| `FamilyLink` | The relative has, or may later create, a portal account. | Yes. The invited person confirms the relationship. |
| `FamilyDependent` | A newborn or dependent does not have a phone number/account. | No. It is a record-only family entry. |

If someone is linked by phone before registration, the system matches the
pending invitation when that number later registers. The new member must still
confirm it from their Family page.

Family links for father, mother, and children also keep the legacy profile
fields in sync. Manual dependents are included in the child count and children
names list. This lets old profile/print views remain useful while the richer
Family area is the source of current family data.

## 8. Sacraments

Sacramental records are stored separately so the parish can keep dates,
parishes, priests, certificates, and multiple records. Adding, changing, or
removing Baptism, Confirmation, or First Holy Communion automatically updates
the corresponding profile indicator. Other profile values are not overwritten
unless the matching sacrament has changed.

## 9. Donations and payment verification

The donation design intentionally separates a **member request** from an
official financial **donation**.

1. A member submits category, amount, payment method, reference, optional
   proof, and notes from My Donations.
2. The request is saved with status `pending`; proof is kept on a private disk
   and is available only to authorised staff.
3. A queued SMS tells staff that verification is required.
4. Finance/Admin checks the payment account and either approves or rejects it.
5. Approval creates the official `Donation` row, links it to the request,
   records the reviewer/date/note, and sends the member a confirmation SMS.
6. Rejection keeps the request as an audit record, requires a review note, and
   sends the member an explanatory SMS. No official Donation row is created.

The review service locks a pending request before acting on it, so two staff
members cannot approve the same payment twice.

## 10. Communications and SMS broadcasts

Announcements can be delivered through the portal and by SMS. The SMS audience
can be all members, membership statuses, societies, ministries, committees, or
chosen individuals.

The service first creates a broadcast record and a recipient record for every
targeted member. Individual queue jobs then contact the SMS provider. This is
important because it:

- keeps the staff page fast;
- records intended recipients and delivery outcomes;
- permits failures to be retried through Laravel's queue tools; and
- prevents an SMS request from being sent before its database record exists.

## 11. Staff roles

Roles are assigned from Staff Accounts in Filament. One role per account keeps
responsibility clear.

| Role | Main responsibility |
| --- | --- |
| Software Developer | Full technical and administrative access; can create other Software Developer accounts. |
| Admin | Full parish administration, except creating/promoting Software Developer accounts. |
| Pastor | Read member information/reports and manage pastoral communications, announcements, and devotions. |
| Finance Person | Manage and review donations and donation requests. |
| Society Secretary | Assigned to one society; access is limited to that society's relevant members/service records. |
| Staff | Maintain member records and assist with member communication, without financial, role, or system-administration powers. |

The `User` model contains the permission helper methods. Filament resources use
these helpers, so hiding a menu item is not the only protection.

## 12. Public website management

Staff manage the landing-page content in Filament:

- Parish Website Settings: history, mission, text, and social links;
- Parish Gallery Images: uploaded parish images, captions, display order, and
  active state;
- Donation Accounts: account-detail cards shown in the member donation area.

The landing page is responsive. Gallery animations and reveal effects are
contained so they cannot create horizontal scrolling on phone or laptop views.

## 13. Background processing and recovery

The production server must keep both of these running:

| Process | Why it matters |
| --- | --- |
| Supervisor queue worker | Sends queued SMS messages and notifications. |
| Server cron running `php artisan schedule:run` every minute | Triggers birthday wishes at 08:00 and 13:00 Africa/Accra, and database backup at 02:00. |

The application stores SQL backups in `storage/app/private/backups/database`.
It retains the newest 30 files. These are useful for database-only recovery.
Lightsail snapshots are separate and should remain enabled because they can
restore the whole server after a serious infrastructure failure.

## 14. Production deployment routine

After changes have been reviewed, committed, and pushed to GitHub, deploy with:

```bash
cd /var/www/olqp-parish-portal
./scripts/deploy-production.sh
```

The production deployment script is intentionally cautious. It stops when the
server has uncommitted changes, rather than silently overwriting live fixes or
data-related work. After deployment, verify the affected page and check:

```bash
sudo supervisorctl status
php artisan queue:failed
php artisan schedule:list
```

## 15. Useful explanation points for a presentation

- The application is not just a database; it gives members self-service access
  while keeping financial approvals and sensitive operations with staff.
- SCC-based Parish IDs represent the member's current community, while Global
  Member IDs remain permanent across the whole system.
- Phone normalisation and email checks reduce accidental duplicate members.
- Family links are consent-based; newborn/dependent records do not require a
  phone number or account.
- Donation requests do not affect financial reports until a staff member
  confirms payment.
- SMS, imports, birthday wishes, and backups use queued/scheduled processing
  so web pages stay responsive and work can be monitored.
- Role checks are implemented in the backend, not only by hiding buttons.
