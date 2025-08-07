<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class BackupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:database';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a backup of the database';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting database backup...');
        
        try {
            $filename = 'backup-' . date('Y-m-d-H-i-s') . '.sql';
            
            // Get the database connection details from config
            $connection = config('database.default');
            $config = config('database.connections.' . $connection);
            
            if ($connection === 'mysql') {
                $this->backupMysql($config, $filename);
            } elseif ($connection === 'pgsql') {
                $this->backupPostgres($config, $filename);
            } else {
                $this->error('Unsupported database driver: ' . $connection);
                return Command::FAILURE;
            }
            
            $this->info('Database backup completed successfully: ' . $filename);
            Log::info('Database backup completed successfully: ' . $filename);
            
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Database backup failed: ' . $e->getMessage());
            Log::error('Database backup failed: ' . $e->getMessage());
            
            return Command::FAILURE;
        }
    }
    
    /**
     * Backup MySQL database
     */
    private function backupMysql(array $config, string $filename): void
    {
        $process = new Process([
            'mysqldump',
            '--user=' . $config['username'],
            '--password=' . $config['password'],
            '--host=' . $config['host'],
            '--port=' . $config['port'],
            $config['database'],
        ]);
        
        $this->runBackupProcess($process, $filename);
    }
    
    /**
     * Backup PostgreSQL database
     */
    private function backupPostgres(array $config, string $filename): void
    {
        $process = new Process([
            'pg_dump',
            '--username=' . $config['username'],
            '--host=' . $config['host'],
            '--port=' . $config['port'],
            '--dbname=' . $config['database'],
        ]);
        
        // Set PGPASSWORD environment variable
        $process->setEnv(['PGPASSWORD' => $config['password']]);
        
        $this->runBackupProcess($process, $filename);
    }
    
    /**
     * Run the backup process and save output to storage
     */
    private function runBackupProcess(Process $process, string $filename): void
    {
        $process->setTimeout(3600); // 1 hour timeout
        $process->run();
        
        if (!$process->isSuccessful()) {
            throw new \RuntimeException($process->getErrorOutput());
        }
        
        // Save the output to storage
        $backupDir = 'backups';
        if (!Storage::exists($backupDir)) {
            Storage::makeDirectory($backupDir);
        }
        
        Storage::put($backupDir . '/' . $filename, $process->getOutput());
        
        // Remove old backups (keep the last 7 days)
        $this->cleanOldBackups($backupDir, 7);
    }
    
    /**
     * Clean old backups, keeping only the specified number of days
     */
    private function cleanOldBackups(string $backupDir, int $daysToKeep): void
    {
        $files = Storage::files($backupDir);
        $cutoffDate = now()->subDays($daysToKeep);
        
        foreach ($files as $file) {
            $filename = basename($file);
            
            // Parse the date from the filename
            if (preg_match('/backup-(\d{4}-\d{2}-\d{2})-/', $filename, $matches)) {
                $fileDate = \Carbon\Carbon::createFromFormat('Y-m-d', $matches[1]);
                
                if ($fileDate->lt($cutoffDate)) {
                    Storage::delete($file);
                    $this->info('Deleted old backup: ' . $filename);
                }
            }
        }
    }
} 