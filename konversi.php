<?php
/**
 * Program Konversi Basis Bilangan (PHP)
 * Desimal, Biner, Oktal, Heksadesimal - bisa saling dikonversi.
 * Jalankan: php konversi.php
 */

const BASIS = [
    1 => ['nama' => 'Desimal',      'basis' => 10, 'digit' => '/^[0-9]+$/'],
    2 => ['nama' => 'Biner',        'basis' => 2,  'digit' => '/^[01]+$/'],
    3 => ['nama' => 'Oktal',        'basis' => 8,  'digit' => '/^[0-7]+$/'],
    4 => ['nama' => 'Heksadesimal', 'basis' => 16, 'digit' => '/^[0-9A-Fa-f]+$/'],
];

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
        exit(0); // input habis (Ctrl+D / Ctrl+Z)
    }
    return trim($baris);
}

function konversi(string $input, int $basisAsal): array
{
    // Pakai base_convert agar aman untuk angka besar, hapus nol di depan
    $hasil = [];
    foreach (BASIS as $no => $b) {
        $nilai = base_convert($input, $basisAsal, $b['basis']);
        $hasil[$b['nama']] = strtoupper($nilai);
    }
    return $hasil;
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

    if ($input === '' || !preg_match($asal['digit'], $input)) {
        echo "Input tidak valid untuk bilangan {$asal['nama']}.\n";
        continue;
    }

    echo "\nHasil konversi dari {$asal['nama']} ($input):\n";
    foreach (konversi($input, $asal['basis']) as $nama => $nilai) {
        echo sprintf("  %-13s : %s\n", $nama, $nilai);
    }
}
