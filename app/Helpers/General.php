<?php

if (!function_exists('usd_to_rupiah_format')) {
    function usd_to_rupiah_format(mixed $usd)
    {
        if (!is_numeric($usd)) {
            $usd = 0;
        }
        $rupiah = $usd * 14000;
        return 'Rp ' . number_format($rupiah, 2, ',', '.');
    }
}
