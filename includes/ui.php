<?php
/**
 * Shared UI helpers for consistent status badges and formatting.
 */
if (!function_exists('status_pill_class')) {
    function status_pill_class(?string $status): string {
        $normalized = strtolower(trim((string)$status));
        return match ($normalized) {
            'confirmed', 'lost to follow-up' => 'pill-danger',
            'probable' => 'pill-orange',
            'suspected', 'not reached', 'pending' => 'pill-amber',
            'under follow-up' => 'pill-teal',
            'completed', 'active' => 'pill-success',
            'referred' => 'pill-indigo',
            'identified' => 'pill-blue',
            'discarded', 'unavailable', 'cancelled', 'inactive' => 'pill-muted',
            default => 'pill-blue',
        };
    }
}
