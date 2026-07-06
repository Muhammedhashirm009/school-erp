<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use ZipArchive;
use Carbon\Carbon;

class DatabaseBackup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backup the SQLite database and .env file, perform integrity check, log to backup.log, and retain the 30 most recent backups.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $logPath = storage_path('logs/backup.log');
        $this->logMessage($logPath, "INFO: Starting database backup process...");

        // 1. Get database path and check connection
        $connection = config('database.default');
        if ($connection !== 'sqlite') {
            $msg = "ERROR: Default database connection is not sqlite. Only sqlite is supported for this backup command.";
            $this->logMessage($logPath, $msg);
            $this->error($msg);
            return 1;
        }

        $dbPath = config('database.connections.sqlite.database');
        if (!File::exists($dbPath)) {
            $msg = "ERROR: SQLite database file does not exist at path: {$dbPath}";
            $this->logMessage($logPath, $msg);
            $this->error($msg);
            return 1;
        }

        // 2. Perform SQLite integrity check
        try {
            $result = DB::select('PRAGMA integrity_check;');
            $status = $result[0]->integrity_check ?? 'failed';

            if ($status !== 'ok') {
                $msg = "CRITICAL ERROR: SQLite integrity check failed. Result: " . json_encode($result);
                $this->logMessage($logPath, $msg);
                $this->error($msg);
                return 1;
            }

            $this->logMessage($logPath, "INFO: SQLite integrity check passed.");
        } catch (\Exception $e) {
            $msg = "ERROR: Failed to run SQLite integrity check. Exception: " . $e->getMessage();
            $this->logMessage($logPath, $msg);
            $this->error($msg);
            return 1;
        }

        // 3. Create Backup Directory
        $backupDir = env('BACKUP_PATH', storage_path('backups'));
        if (!File::isDirectory($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        // 4. Perform Backup (creating a ZIP archive of SQLite database and .env)
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $zipFilename = "backup-{$timestamp}.zip";
        $zipPath = $backupDir . DIRECTORY_SEPARATOR . $zipFilename;

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            // Add DB file
            $zip->addFile($dbPath, 'database.sqlite');

            // Add .env file
            $envPath = base_path('.env');
            if (File::exists($envPath)) {
                $zip->addFile($envPath, '.env');
            } else {
                $this->logMessage($logPath, "WARNING: .env file not found at base path, continuing backup without it.");
            }

            $zip->close();
            $this->logMessage($logPath, "SUCCESS: Database and .env backed up successfully to {$zipPath}");
            $this->info("Backup created: {$zipFilename}");
        } else {
            $msg = "ERROR: Failed to create zip file at: {$zipPath}";
            $this->logMessage($logPath, $msg);
            $this->error($msg);
            return 1;
        }

        // 5. Cleanup Old Backups (Retain only the most recent 30)
        $this->cleanupOldBackups($backupDir, $logPath);

        return 0;
    }

    /**
     * Append message to backup log and print to console.
     */
    private function logMessage($logPath, $message)
    {
        $timestamp = Carbon::now()->toDateTimeString();
        $formattedMessage = "[{$timestamp}] {$message}" . PHP_EOL;
        File::append($logPath, $formattedMessage);
    }

    /**
     * Retain only the most recent 30 backups in the directory.
     */
    private function cleanupOldBackups($backupDir, $logPath)
    {
        // Find all zip backups matching backup-*.zip
        $files = File::glob($backupDir . DIRECTORY_SEPARATOR . 'backup-*.zip');
        
        if (count($files) <= 30) {
            return;
        }

        // Sort files by modification time descending (newest first)
        usort($files, function ($a, $b) {
            return File::lastModified($b) - File::lastModified($a);
        });

        // Slice files beyond the 30th
        $filesToDelete = array_slice($files, 30);

        foreach ($filesToDelete as $file) {
            try {
                File::delete($file);
                $basename = basename($file);
                $this->logMessage($logPath, "INFO: Cleaned up old backup file: {$basename}");
            } catch (\Exception $e) {
                $this->logMessage($logPath, "WARNING: Failed to delete old backup file: " . basename($file) . ". Error: " . $e->getMessage());
            }
        }
    }
}
