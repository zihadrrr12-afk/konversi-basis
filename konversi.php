<?php
/**
 * Program Konversi Basis Bilangan (PHP)
 * Desimal, Biner, Oktal, Heksadesimal - bisa saling dikonversi.
 * Konversi dihitung manual (tanpa base_convert, bindec, decbin, dll).
 * Jalankan: php konversi.php
 */

const DIGIT = '0123456789ABCDEF';

const BASIS = [
    1 => ['nama' => 'Desimal',      'basis' => 10],
    2 => ['nama' => 'Biner',        'basis' => 2],
    3 => ['nama' => 'Oktal',        'basis' => 8],
    4 => ['nama' => 'Heksadesimal', 'basis' => 16],
];

/**
 * Mengambil nilai angka dari satu karakter, contoh 'F' => 15.
 * Mengembalikan -1 kalau karakter tidak dikenal.
 */
function nilaiDigit(string $karakter): int
{
    $posisi = strpos(DIGIT, strtoupper($karakter));
    return $posisi === false ? -1 : $posisi;
}

/**
 * Mengecek apakah semua digit pada teks sah untuk basis tertentu.
 */
function inputValid(string $teks, int $basis): bool
{
    if ($teks === '') {
        return false;
    }
    for ($i = 0; $i < strlen($teks); $i++) {
        $nilai = nilaiDigit($teks[$i]);
        if ($nilai < 0 || $nilai >= $basis) {
            return false;
        }
    }
    return true;
}

/**
 * Basis apa pun -> Desimal.
 * Tiap digit dikali basis berpangkat posisi (metode perkalian bertingkat):
 * hasil = hasil * basis + digit
 */
function keDesimal(string $teks, int $basis): int
{
    $hasil = 0;
    for ($i = 0; $i < strlen($teks); $i++) {
        $digit = nilaiDigit($teks[$i]);
        if ($hasil > intdiv(PHP_INT_MAX - $digit, $basis)) {
            throw new RangeException('Bilangan terlalu besar.');
        }
        $hasil = $hasil * $basis + $digit;
    }
    return $hasil;
}

/**
 * Desimal -> basis apa pun.
 * Bagi terus dengan basis, sisa baginya dibaca dari bawah ke atas.
 */
function dariDesimal(int $angka, int $basis): string
{
    if ($angka === 0) {
        return '0';
    }
    $hasil = '';
    while ($angka > 0) {
        $sisa = $angka % $basis;
        $hasil = DIGIT[$sisa] . $hasil;
        $angka = intdiv($angka, $basis);
    }
    return $hasil;
}

function tampilkanMenu(): void
{
    echo "\n=== KONVERSI BASIS BILANGAN ===\n";
    foreach (BASIS as $no => $b) {
        echo "  $no. {$b['nama']}\n";
    }
    echo "  0. Keluar\n";
}

function baca(string $prompt): string
{
    echo $prompt;
    $baris = fgets(STDIN);
    if ($baris === false) {
        exit(0);
    }
    return trim($baris);
}

while (true) {
    tampilkanMenu();
    $pilih = baca("Pilih basis asal (0-4): ");

    if ($pilih === '0') {
        echo "Sampai jumpa!\n";
        break;
    }
    if (!ctype_digit($pilih) || !isset(BASIS[(int)$pilih])) {
        echo "Pilihan tidak valid.\n";
        continue;
    }

    $asal = BASIS[(int)$pilih];
    $input = baca("Masukkan bilangan {$asal['nama']}: ");

    if (!inputValid($input, $asal['basis'])) {
        echo "Input tidak valid untuk bilangan {$asal['nama']}.\n";
        continue;
    }

    try {
        $desimal = keDesimal($input, $asal['basis']);
    } catch (RangeException $e) {
        echo $e->getMessage() . "\n";
        continue;
    }

    echo "\nHasil konversi dari {$asal['nama']} ($input):\n";
    foreach (BASIS as $b) {
        echo sprintf("  %-13s : %s\n", $b['nama'], dariDesimal($desimal, $b['basis']));
    }
}
