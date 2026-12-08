<?php

namespace App\Support;

use Carbon\CarbonInterface;

class FormatHelper
{
    public static function tanggal(?CarbonInterface $date, bool $withDay = false): string
    {
        if (! $date) {
            return '-';
        }

        $localized = $date->copy()->locale('id');

        return $withDay
            ? $localized->translatedFormat('l, j F Y')
            : $localized->translatedFormat('j M Y');
    }

    public static function tanggalPanjang(?CarbonInterface $date): string
    {
        if (! $date) {
            return '-';
        }

        return $date->copy()->locale('id')->translatedFormat('j F Y');
    }

    public static function tanggalWaktu(?CarbonInterface $date): string
    {
        if (! $date) {
            return '-';
        }

        return $date->copy()->locale('id')->translatedFormat('j M Y, H:i');
    }

    public static function rupiah(float|int|string|null $amount): string
    {
        if ($amount === null || $amount === '') {
            return '-';
        }

        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}
