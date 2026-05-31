<?php

use App\Models\History;

if (!function_exists('logHistory')) {
    /**
     * Log an activity to the histories table.
     *
     * @param string $menu       e.g. 'Sales', 'Cost', 'Asset'
     * @param string $action     'tambah' | 'edit' | 'hapus' | 'login' | 'logout'
     * @param string $description Human-readable description
     * @param array|null $before Data before change
     * @param array|null $after  Data after change
     */
    function logHistory(string $menu, string $action, string $description, ?array $before = null, ?array $after = null): void
    {
        try {
            History::create([
                'user_id'     => auth()->id(),
                'menu'        => $menu,
                'action'      => $action,
                'description' => $description,
                'before'      => $before,
                'after'       => $after,
                'ip_address'  => request()->ip(),
            ]);
        } catch (\Exception $e) {
            // Silently fail — don't break the main action
        }
    }
}
