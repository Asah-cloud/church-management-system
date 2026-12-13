<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

/**
 * Creates a private application-level database backup for the configured
 * driver and removes older files according to the retention option.
 *
 * This complements, but does not replace, Lightsail snapshots: SQL backups are
 * convenient for restoring data, while a snapshot restores the whole server.
 */
class BackupDatabase extends Command
{
    protected $signature = 'system:backup-database {--keep=30 : Number of daily backups to retain}';

    protected $description = 'Create a database backup in private storage and remove expired backups';

    public function handle(): int
    {
        // Read Laravel's active connection so local SQLite, production MySQL,
        // and a future PostgreSQL deployment use the same command.
        $connection = config('database.default');
        $config = config("database.connections.{$connection}");
        $driver = $config['driver'] ?? null;
        $directory = storage_path('app/private/backups/database');

        File::ensureDirectoryExists($directory);

        try {
            $backup = match ($driver) {
                'sqlite' => $this->backupSqlite($config, $directory),
                'mysql', 'mariadb' => $this->backupMysql($config, $directory),
                'pgsql' => $this->backupPostgres($config, $directory),
                default => throw new \RuntimeException("Database driver [{$driver}] is not supported for automated backups."),
            };

            $this->removeExpiredBackups($directory, max(1, (int) $this->option('keep')));
            $this->info("Database backup created: {$backup}");

            return self::SUCCESS;
        } catch (\Throwable $exception) {
            $this->error('Database backup failed: '.$exception->getMessage());

            return self::FAILURE;
        }
    }

    /**
     * @param  array<string, mixed>  $config
     */
    private function backupSqlite(array $config, string $directory): string
    {
        $database = $config['database'] ?? null;

        if (! $database || $database === ':memory:') {
            throw new \RuntimeException('SQLite backups require a persistent database file.');
        }

        $source = $this->absolutePath($database);
        if (! is_file($source)) {
            throw new \RuntimeException("SQLite database file was not found: {$source}");
        }

        $filename = 'database-'.now('Africa/Accra')->format('Y-m-d-His').'.sqlite';
        $destination = $directory.DIRECTORY_SEPARATOR.$filename;
        $escapedDestination = str_replace("'", "''", $destination);

        // VACUUM INTO produces a consistent SQLite snapshot while the app is
        // in use, unlike simply copying the live database file.
        DB::unprepared("VACUUM INTO '{$escapedDestination}'");

        return $filename;
    }

    /**
     * @param  array<string, mixed>  $config
     */
    private function backupMysql(array $config, string $directory): string
    {
        $filename = 'database-'.now('Africa/Accra')->format('Y-m-d-His').'.sql';
        // Passing the password through the process environment avoids exposing
        // it in the shell command or in the process arguments list.
        $result = Process::timeout(300)
            ->env(['MYSQL_PWD' => (string) ($config['password'] ?? '')])
            ->run([
                'mysqldump',
                '--single-transaction',
                '--quick',
                '--host='.($config['host'] ?? '127.0.0.1'),
                '--port='.($config['port'] ?? 3306),
                '--user='.($config['username'] ?? 'root'),
                (string) $config['database'],
            ]);

        if ($result->failed()) {
            throw new \RuntimeException($result->errorOutput() ?: 'mysqldump did not complete.');
        }

        File::put($directory.DIRECTORY_SEPARATOR.$filename, $result->output());

        return $filename;
    }

    /**
     * @param  array<string, mixed>  $config
     */
    private function backupPostgres(array $config, string $directory): string
    {
        $filename = 'database-'.now('Africa/Accra')->format('Y-m-d-His').'.sql';
        $result = Process::timeout(300)
            ->env(['PGPASSWORD' => (string) ($config['password'] ?? '')])
            ->run([
                'pg_dump',
                '--host='.($config['host'] ?? '127.0.0.1'),
                '--port='.($config['port'] ?? 5432),
                '--username='.($config['username'] ?? 'postgres'),
                (string) $config['database'],
            ]);

        if ($result->failed()) {
            throw new \RuntimeException($result->errorOutput() ?: 'pg_dump did not complete.');
        }

        File::put($directory.DIRECTORY_SEPARATOR.$filename, $result->output());

        return $filename;
    }

    private function removeExpiredBackups(string $directory, int $keep): void
    {
        $files = collect(File::files($directory))
            ->filter(fn ($file): bool => str_starts_with($file->getFilename(), 'database-'))
            ->sortByDesc(fn ($file): int => $file->getMTime())
            ->values();

        $files->slice($keep)->each(fn ($file) => File::delete($file->getPathname()));
    }

    private function absolutePath(string $path): string
    {
        if (preg_match('/^[A-Za-z]:[\\\\\/]|^\//', $path)) {
            return $path;
        }

        return base_path($path);
    }
}
