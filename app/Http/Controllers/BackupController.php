<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use ZipArchive;

class BackupController extends Controller
{
    /**
     * Display the backup management page.
     */
    public function index()
    {
        $backups = $this->getBackupList();
        $diskUsage = $this->getDiskUsage();
        
        return view('admin.backups', compact('backups', 'diskUsage'));
    }

    /**
     * Create a new backup.
     */
    public function create(Request $request)
    {
        try {
            $backupName = $this->generateBackupName($request->backup_type ?? 'full');
            $backupPath = storage_path('app/backups/' . $backupName);
            
            // Create backup directory if it doesn't exist
            if (!file_exists(dirname($backupPath))) {
                mkdir(dirname($backupPath), 0755, true);
            }

            $this->createBackup($backupPath, $request->backup_type ?? 'full');

            Log::info('Backup created successfully', [
                'backup_name' => $backupName,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Backup created successfully',
                'data' => ['name' => $backupName, 'size' => filesize($backupPath)],
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to create backup', [
                'error' => $e->getMessage(),
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create backup: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Download a backup file.
     */
    public function download($backupName)
    {
        $backupPath = storage_path('app/backups/' . $backupName);
        
        if (!file_exists($backupPath)) {
            abort(404, 'Backup file not found');
        }

        return response()->download($backupPath);
    }

    /**
     * Delete a backup file.
     */
    public function destroy($backupName)
    {
        $backupPath = storage_path('app/backups/' . $backupName);
        
        if (!file_exists($backupPath)) {
            return response()->json([
                'success' => false,
                'message' => 'Backup file not found',
            ], 404);
        }

        try {
            unlink($backupPath);

            return response()->json([
                'success' => true,
                'message' => 'Backup deleted successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete backup',
            ], 500);
        }
    }

    /**
     * Get backup list.
     */
    private function getBackupList()
    {
        $backups = [];
        $backupDir = storage_path('app/backups');
        
        if (is_dir($backupDir)) {
            $files = scandir($backupDir);
            
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..' && pathinfo($file, PATHINFO_EXTENSION) === 'zip') {
                    $filePath = $backupDir . '/' . $file;
                    $backups[] = [
                        'name' => $file,
                        'size' => filesize($filePath),
                        'created_at' => Carbon::createFromTimestamp(filemtime($filePath)),
                        'type' => $this->getBackupTypeFromName($file),
                    ];
                }
            }
        }
        
        // Sort by creation date (newest first)
        usort($backups, function($a, $b) {
            return $b['created_at']->timestamp - $a['created_at']->timestamp;
        });
        
        return $backups;
    }

    /**
     * Get disk usage information.
     */
    private function getDiskUsage()
    {
        $backupDir = storage_path('app/backups');
        $totalSize = 0;
        
        if (is_dir($backupDir)) {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($backupDir)
            );
            
            foreach ($files as $file) {
                if ($file->isFile()) {
                    $totalSize += $file->getSize();
                }
            }
        }
        
        return [
            'total_size' => $totalSize,
            'total_size_mb' => round($totalSize / 1024 / 1024, 2),
        ];
    }

    /**
     * Generate backup name.
     */
    private function generateBackupName($type)
    {
        $timestamp = now()->format('Y-m-d_H-i-s');
        return "memowindow_{$type}_{$timestamp}.zip";
    }

    /**
     * Get backup type from filename.
     */
    private function getBackupTypeFromName($filename)
    {
        if (strpos($filename, '_full_') !== false) return 'full';
        if (strpos($filename, '_database_') !== false) return 'database';
        if (strpos($filename, '_files_') !== false) return 'files';
        return 'unknown';
    }

    /**
     * Create backup.
     */
    private function createBackup($backupPath, $type)
    {
        $zip = new ZipArchive();
        
        if ($zip->open($backupPath, ZipArchive::CREATE) !== TRUE) {
            throw new \Exception('Cannot create backup file');
        }

        if ($type === 'full' || $type === 'database') {
            $this->addDatabaseToZip($zip);
        }

        if ($type === 'full' || $type === 'files') {
            $this->addApplicationFilesToZip($zip);
        }

        $zip->close();
    }

    /**
     * Add database to zip.
     */
    private function addDatabaseToZip($zip)
    {
        // This would create a database dump and add it to the zip
        // Implementation depends on database configuration
    }

    /**
     * Add application files to zip.
     */
    private function addApplicationFilesToZip($zip)
    {
        // This would add application files to the zip
        // Implementation depends on specific requirements
    }
}