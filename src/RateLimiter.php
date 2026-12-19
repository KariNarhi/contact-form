<?php

declare(strict_types=1);

namespace Kari\ContactForm;

/**
 * Per-key sliding window.
 * shortcut: file store, single server only; use APCu/Redis for several servers or high traffic.
 */
final class RateLimiter
{
    public function __construct(
        private readonly string $dir,
        private readonly int $max = 5,
        private readonly int $window = 3600,
    ) {}

    /** True when $max hits already happened in the last $window seconds. Records the hit otherwise. */
    public function tooMany(string $key): bool
    {
        if (!is_dir($this->dir) && !mkdir($this->dir, 0700) && !is_dir($this->dir)) {
            return false; // cannot store state: fail open rather than block everyone
        }

        // One file per key (hashed IP), holding a JSON list of send timestamps; locked while updated.
        $fh = fopen($this->dir . '/' . hash('sha256', $key), 'c+');
        if ($fh === false) {
            return false;
        }
        flock($fh, LOCK_EX);

        $now = time();
        $stored = json_decode((string) stream_get_contents($fh), true);
        $times = array_values(array_filter(
            is_array($stored) ? $stored : [],
            fn($t) => is_int($t) && $t > $now - $this->window,
        ));

        $limited = count($times) >= $this->max;
        if (!$limited) {
            $times[] = $now;
        }

        // Write the pruned list back and release the lock.
        ftruncate($fh, 0);
        rewind($fh);
        fwrite($fh, json_encode($times, JSON_THROW_ON_ERROR));
        flock($fh, LOCK_UN);
        fclose($fh);

        return $limited;
    }
}
