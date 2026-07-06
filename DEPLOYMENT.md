# School ERP Deployment Guide (Windows Local Hosting)

This document provides instructions on how to set up, run, and maintain the School ERP on a single local Windows PC with no internet dependency.

---

## 1. Environment Requirements
- **PHP**: PHP 8.2 or higher (with `pdo_sqlite`, `sqlite3`, `curl`, `mbstring`, `openssl`, `zip` extensions enabled in `php.ini`).
- **Composer**: Used to manage dependencies.
- **NSSM (Non-Sucking Service Manager)**: Required to install the application as a background Windows Service. Download from [nssm.cc](https://nssm.cc/).
- **Database**: SQLite (built-in).

---

## 2. Setting Up SQLite WAL Mode
Write-Ahead Logging (WAL) mode enables concurrent reads and writes, making SQLite highly reliable and preventing database locking errors during automated operations.
- The database file is located at `database/database.sqlite`.
- WAL mode is automatically configured in `AppServiceProvider.php` inside the application boot process:
  ```php
  if (DB::connection() instanceof \Illuminate\Database\SQLiteConnection) {
      DB::statement('PRAGMA journal_mode=WAL;');
  }
  ```
- No manual SQL command is required. To verify it is running in WAL mode, check for the presence of the `database.sqlite-wal` and `database.sqlite-shm` files in the `database` folder when the application is active.

---

## 3. Running as a Windows Service (Using NSSM)
To ensure the School ERP starts automatically when the PC boots and runs in the background without keeping a terminal window open, install it as a Windows service using NSSM.

1. Download NSSM and extract `nssm.exe` (use the version matching your OS architecture, e.g., `win64/nssm.exe`).
2. Open **PowerShell** or **Command Prompt** as **Administrator**.
3. Run the installer:
   ```cmd
   nssm install SchoolERP
   ```
4. A GUI window will open. Configure the following fields:
   - **Path**: `C:\path\to\php.exe` (e.g., `C:\php\php.exe`)
   - **Startup directory**: `C:\Users\Hashir M\Documents\projects\osctl\school-erp` (the root directory of the application)
   - **Arguments**: `artisan serve --host=0.0.0.0 --port=8000`
5. Click **Install service**.
6. Start the service by running:
   ```cmd
   nssm start SchoolERP
   ```
7. You can now access the application in a web browser at: `http://localhost:8000` or from other computers on the local network using `http://<YOUR_PC_IP>:8000`.

---

## 4. Scheduling Background Tasks (Windows Task Scheduler)
Laravel's scheduler drives automated fees generation (`fees:generate-due`), billing audits (`fees:audit`), and database backups (`db:backup`). To trigger this, set up a Windows Task Scheduler entry to run the Laravel schedule command every minute.

1. Open the **Windows Task Scheduler** (search for `taskschd.msc` or "Task Scheduler" in the Start Menu).
2. Click **Create Basic Task** in the right-hand panel.
3. Configure the task:
   - **Name**: `SchoolERP Scheduler`
   - **Trigger**: `Daily` (you will modify this to repeat every minute later)
   - **Action**: `Start a program`
4. Set the program parameters:
   - **Program/script**: `C:\path\to\php.exe` (e.g., `C:\php\php.exe`)
   - **Add arguments**: `artisan schedule:run`
   - **Start in**: `C:\Users\Hashir M\Documents\projects\osctl\school-erp` (the root directory of your project)
5. Finish creating the task.
6. Right-click the newly created task in the list, select **Properties**, and go to the **Triggers** tab:
   - Double-click the trigger.
   - Check **Repeat task every:** and select `1 minute` from the dropdown list.
   - Set **Duration** to `Indefinitely`.
7. Click **OK** to save. The scheduler will now run silently every minute.

---

## 5. Configuring Database Backups
Daily database backups are created automatically by the `db:backup` command.
- Set your target backup directory path in the `.env` file:
  ```env
  BACKUP_PATH=D:\SchoolERP-Backups
  ```
- The scheduler runs `db:backup` daily. It checks database integrity, compresses `database.sqlite` and `.env` into a timestamped ZIP file, logs output to `storage/logs/backup.log`, and retains only the 30 most recent backups.
