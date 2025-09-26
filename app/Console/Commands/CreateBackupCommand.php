<?php

namespace App\Console\Commands;

use App\Models\Backup;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CreateBackupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:create {type=full : The type of backup (full, database, files)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a backup of the application';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->argument('type');
        
        if (!in_array($type, ['full', 'database', 'files'])) {
            $this->error('Invalid backup type. Use: full, database, or files');
            return 1;
        }
        
        $this->info("Creating {$type} backup...");
        
        try {
            $backupName = $this->generateBackupName($type);
            $backupPath = storage_path('app/backups/' . $backupName);
            
            // Create backup directory if it doesn't exist
            if (!file_exists(dirname($backupPath))) {
                mkdir(dirname($backupPath), 0755, true);
            }
            
            // Create backup record
            $backup = Backup::create([
                'name' => $backupName,
                'type' => $type,
                'path' => $backupPath,
                'size' => 0,
                'status' => 'pending',
                'created_by' => null, // System backup
            ]);
            
            if ($type === 'database' || $type === 'full') {
                $this->backupDatabase($backupPath);
            }
            
            if ($type === 'files' || $type === 'full') {
                $this->backupFiles($backupPath);
            }
            
            // Update backup record
            $backup->update([
                'status' => 'completed',
                'size' => file_exists($backupPath) ? filesize($backupPath) : 0,
                'completed_at' => now(),
            ]);
            
            $this->info("✅ Backup created successfully!");
            $this->info("Backup name: {$backupName}");
            $this->info("Backup size: " . $this->formatBytes($backup->size));
            $this->info("Backup path: {$backupPath}");
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error("❌ Backup failed: " . $e->getMessage());
            
            if (isset($backup)) {
                $backup->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);
            }
            
            return 1;
        }
    }
    
    /**
     * Generate backup name with timestamp.
     */
    private function generateBackupName($type)
    {
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        return "backup_{$type}_{$timestamp}.zip";
    }
    
    /**
     * Backup database.
     */
    private function backupDatabase($backupPath)
    {
        $this->info("Backing up database...");
        
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');
        $dbHost = config('database.connections.mysql.host');
        
        $sqlFile = storage_path('app/backups/temp_database.sql');
        
        $command = "mysqldump -h {$dbHost} -u {$dbUser} -p{$dbPass} {$dbName} > {$sqlFile}";
        exec($command, $output, $returnCode);
        
        if ($returnCode !== 0) {
            throw new \Exception('Database backup failed');
        }
        
        // Add SQL file to backup
        $this->addToBackup($backupPath, $sqlFile, 'database.sql');
        
        // Clean up temp file
        unlink($sqlFile);
    }
    
    /**
     * Backup files.
     */
    private function backupFiles($backupPath)
    {
        $this->info("Backing up files...");
        
        $filesToBackup = [
            'storage/app/public',
            'storage/logs',
            'config',
            'database/migrations',
            'database/seeders',
        ];
        
        foreach ($filesToBackup as $path) {
            if (file_exists(base_path($path))) {
                $this->addToBackup($backupPath, base_path($path), $path);
            }
        }
    }
    
    /**
     * Add file or directory to backup.
     */
    private function addToBackup($backupPath, $sourcePath, $relativePath)
    {
        if (!file_exists($backupPath)) {
            // Create new zip file
            $zip = new \ZipArchive();
            $zip->open($backupPath, \ZipArchive::CREATE);
        } else {
            $zip = new \ZipArchive();
            $zip->open($backupPath);
        }
        
        if (is_file($sourcePath)) {
            $zip->addFile($sourcePath, $relativePath);
        } elseif (is_dir($sourcePath)) {
            $this->addDirectoryToZip($zip, $sourcePath, $relativePath);
        }
        
        $zip->close();
    }
    
    /**
     * Add directory to zip recursively.
     */
    private function addDirectoryToZip($zip, $dir, $zipDir)
    {
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        
        foreach ($files as $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = $zipDir . '/' . substr($filePath, strlen($dir) + 1);
                $zip->addFile($filePath, $relativePath);
            }
        }
    }
    
    /**
     * Format bytes to human readable format.
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
