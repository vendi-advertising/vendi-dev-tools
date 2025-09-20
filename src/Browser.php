<?php

namespace App;

use InvalidArgumentException;
use Symfony\Component\Process\Process;

final class Browser
{
    public function open(string $url): void
    {
        // Validate URL
        if (false === filter_var($url, FILTER_VALIDATE_URL)) {
            throw new InvalidArgumentException(sprintf('"%s" is not a valid URL', $url));
        }

        $process = $this->getCommand($url);
        $process->run();
    }

    private function getCommand(string $url): Process
    {
        $browser = getenv('BROWSER');
        if ($browser) {
            return new Process([$browser, $url]);
        }
        return $this->systemFallBack($url);
    }

    private function systemFallBack($url): Process
    {
        $isWSL = is_readable('/proc/version') && stripos(file_get_contents('/proc/version'), 'microsoft') !== false;

        if (PHP_OS_FAMILY == 'Darwin') {
            return new Process(['open', $url]);
        }
        if (PHP_OS_FAMILY == 'Windows' || $isWSL) {
            $url = str_replace('&', '%26%26', $url);
            return new Process(['cmd.exe', '/c', 'start', $url]);
        }
        return new Process(['xdg-open', $url]);
    }
}
