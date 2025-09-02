<?php 

use App\Models\Setting;

if (!function_exists('settings')) {
    function settings($key, $default = null)
    {
        static $settingsCache = null;

        if ($settingsCache === null) {
            $settingsCache = Setting::pluck('value', 'key')->toArray();
        }

        return $settingsCache[$key] ?? $default;
    }
}


if (!function_exists('numberToWords')) {
function numberToWords($number) {
    $ones = [
        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
        5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
        10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen',
        14 => 'Fourteen', 15 => 'Fifteen', 16 => 'Sixteen',
        17 => 'Seventeen', 18 => 'Eighteen', 19 => 'Nineteen'
    ];
    $tens = [
        20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty', 50 => 'Fifty',
        60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
    ];

    if ($number == 0) {
        return 'Zero';
    }

    if ($number < 20) {
        return $ones[$number];
    }

    if ($number < 100) {
        return $tens[10 * floor($number / 10)] . ($number % 10 != 0 ? ' ' . $ones[$number % 10] : '');
    }

    if ($number < 1000) {
        return $ones[floor($number / 100)] . ' Hundred ' . ($number % 100 != 0 ? numberToWords($number % 100) : '');
    }

    if ($number < 100000) {
        return numberToWords(floor($number / 1000)) . ' Thousand ' . ($number % 1000 != 0 ? numberToWords($number % 1000) : '');
    }

    if ($number < 10000000) {
        return numberToWords(floor($number / 100000)) . ' Lakh ' . ($number % 100000 != 0 ? numberToWords($number % 100000) : '');
    }

    return numberToWords(floor($number / 10000000)) . ' Crore ' . ($number % 10000000 != 0 ? numberToWords($number % 10000000) : '');

}
}
