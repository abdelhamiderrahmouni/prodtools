<?php

namespace App\Commands\Traits;

trait HasIntro
{
    /**
     * Display the Prodtools ASCII art intro
     */
    final public function intro(): void
    {
        $this->newLine();
        $this->line('  ____                _   _              _     ');
        $this->line(' |  _ \ _ __ ___   __| | | |_ ___   ___ | |___ ');
        $this->line(' | |_) | \'__/ _ \ / _` | | __/ _ \ / _ \| / __|');
        $this->line(' |  __/| | | (_) | (_| | | || (_) | (_) | \__ \\');
        $this->line(' |_|   |_|  \___/ \__,_|  \__\___/ \___/|_|___/');
        $this->newLine();
    }
}

