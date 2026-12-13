# Member import and backups

## Importing existing members

1. Sign in as an **Admin** and open **Members**.
2. Select **Import Template** and fill in the downloaded Excel file. Excel may also save the file as CSV.
3. Keep the heading row unchanged. `first_name`, `surname`, and `phone` are required. Email is optional.
4. Use `YYYY-MM-DD` for dates and `yes`/`no` for the church-information columns.
5. Select **Import Members** and upload the completed file.

Every row is checked before any record is saved. A duplicate email or primary/alternative phone number, invalid date, or invalid phone number stops the entire import. Correct the reported rows and upload again.

Imported members are created as `member`, marked **Needs review**, and automatically receive an SMS with a one-time temporary password. They can sign in using their primary phone number or email address, and must change the temporary password before they can open the dashboard. The password is sent through an encrypted queued notification, so keep the queue worker running after an import.

## Database backups

The system creates a private backup every day at **2:00 AM Africa/Accra** and retains the 30 newest backups.

Run a manual backup whenever needed:

```bash
php artisan system:backup-database --keep=30
```

Local backups are saved under `storage/app/private/backups/database`. For production, copy these backups to storage outside the application server (for example S3, Google Drive, or a server backup service). A backup stored only on the same server cannot protect against server loss.
