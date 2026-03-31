<?php

namespace App\Commands;

use App\Commands\Traits\HasIntro;
use Illuminate\Console\Command;

class CleanDevFiles extends Command
{
    use HasIntro;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clean';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up development files such as logs, debugbar, and temporary files in laravel applications';

    /**
     * Execute the console command.
     */

    public function handle()
    {
        $this->intro();
        $this->info('Cleaning up development files...');

        // get current working directory
        $currentPath = getcwd();

        // check if the path is a laravel application
        if (!file_exists($currentPath . '/artisan')) {
            $this->error('This command must be run from the root of a Laravel application.');
            return;
        }

        $pathsToClean = [
            'logs' => $currentPath . '/storage/logs/*.log',
            'debugbar' => $currentPath . '/storage/debugbar/*',
            'livewire-tmp' => $currentPath . '/storage/app/livewire-tmp/*',
            'pail' => $currentPath . '/storage/pail/*',
        ];

        $totalDeleted = 0;
        $totalSpaceSaved = 0;

        foreach ($pathsToClean as $type => $path) {
            $result = $this->cleanFiles($path);
            $this->info("* Deleted {$result['count']} {$type} files ({$this->formatBytes($result['size'])})");
            $totalDeleted += $result['count'];
            $totalSpaceSaved += $result['size'];
        }

        $this->newLine();
        $this->info("Total files cleaned: {$totalDeleted}");
        $this->info("Total space saved: {$this->formatBytes($totalSpaceSaved)}");
        $this->info('Development files cleaned successfully.');
    }

    /**
     * Clean files matching the given pattern, preserving .gitignore
     *
     * @param string $pattern
     * @return array ['count' => int, 'size' => int] Number of files deleted and total size
     */
    private function cleanFiles(string $pattern): array
    {
        $count = 0;
        $size = 0;
        $files = glob($pattern, GLOB_NOSORT);

        foreach ($files as $file) {
            if (is_file($file) && basename($file) !== '.gitignore') {
                $size += filesize($file);
                unlink($file);
                $count++;
            }
        }

        return ['count' => $count, 'size' => $size];
    }

    /**
     * Format bytes to human readable format
     *
     * @param int $bytes
     * @return string
     */
    private function formatBytes(int $bytes): string
    {
        if ($bytes === 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = floor(log($bytes) / log(1024));

        return round($bytes / pow(1024, $i), 2) . ' ' . $units[$i];
    }
}
