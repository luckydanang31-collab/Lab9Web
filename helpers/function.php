<?php

function e(string $nilai): string
{
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}

function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function hitungDiskon(float $harga, float $persen = 10.0): float
{
    if ($harga <= 0 || $persen <= 0) {
        return 0.0;
    }
    return $harga * ($persen / 100);
}

function validasiEmail(string $email): bool
{
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
}

function ringkasTeks(string $teks, int $panjangMaks = 80, string $akhiran = '...'): string
{
    $teks = trim($teks);
    if (mb_strlen($teks, 'UTF-8') <= $panjangMaks) {
        return $teks;
    }
    return mb_substr($teks, 0, $panjangMaks, 'UTF-8') . $akhiran;
}

function konversiCelciusKeFahrenheit(float $c): float
{
    return ($c * 9 / 5) + 32;
}

function tentukanStatusNilai(float $nilai): string
{
    if ($nilai >= 85) {
        return 'A (Sangat Baik)';
    }
    if ($nilai >= 75) {
        return 'B (Baik)';
    }
    if ($nilai >= 60) {
        return 'C (Cukup)';
    }
    return 'D (Perlu Perbaikan)';
}

function hitungTotal(float $harga, int $jumlah): float
{
    return max(0.0, $harga) * max(0, $jumlah);
}