<?php

namespace App\Helpers;

class NumberHelper
{
    /**
     * Format a number with K/M suffixes.
     *
     * @param float|int $number
     * @param int $precision
     * @return string
     */
    public static function formatCurrency($number, $precision = 1)
    {
        if ($number >= 1000000) {
            return number_format($number / 1000000, $precision) . 'M';
        } elseif ($number >= 1000) {
            return number_format($number / 1000, $precision) . 'K';
        }

        return number_format($number);
    }
}
