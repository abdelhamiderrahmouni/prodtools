<?php

namespace App\Commands\Traits;

use function PHPUnit\Framework\directoryExists;

trait EnsureCommandIsRunningInALaravelDirectory
{
    final public function ensureCurrentWorkingDirectoryIsLaravelProject(): void
    {
        // get current working directory
        $currentPath = getcwd();

        // check if the path is a laravel application
        if (!(file_exists($currentPath . '/artisan') && directoryExists('app'))) {
            $this->error('This command must be run from the root of a Laravel application.');

            die();
        }
    }
}
