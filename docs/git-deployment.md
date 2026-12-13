# Production deployment workflow

This project is deployed from a private Git repository. Git contains application source code only. It does **not** contain the production `.env`, database, uploaded files, backups, logs, or generated ZIP packages.

## Normal update process

1. Make changes locally.
2. In PowerShell, publish them with a meaningful message:

   ```powershell
   .\scripts\publish-production.ps1 -Message "Describe the change"
   ```

   This runs the automated tests, builds browser assets, commits the change, and pushes it to GitHub. The resulting `public/build` files are included with the source code.
3. Connect to the Lightsail server and run:

   ```bash
   /var/www/olqp-parish-portal/scripts/deploy-production.sh
   ```

The script safely performs a fast-forward pull, installs PHP dependencies, runs outstanding migrations, refreshes Laravel caches, reloads PHP-FPM, and restarts the queue worker.

## Important safeguards

- Never edit application code directly on the production server.
- Never run `php artisan migrate:fresh` in production.
- Do not commit `.env`, `database/database.sqlite`, `storage/app`, logs, backups, or API keys.
- Run a database backup before any significant data migration.
- If deployment stops, do not force it. Read the displayed message and correct the issue first.
