<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GejalaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $gejala = [
            ['kode' => 'G1', 'deskripsi' => 'Komputer tidak menyala sama sekali'],
            ['kode' => 'G2', 'deskripsi' => 'Lampu indikator power tidak menyala'],
            ['kode' => 'G3', 'deskripsi' => 'Kipas prosesor tidak berputar'],
            ['kode' => 'G4', 'deskripsi' => 'Ada bunyi "beep" berulang saat dinyalakan'],
            ['kode' => 'G5', 'deskripsi' => 'Tidak ada tampilan di monitor'],
            ['kode' => 'G6', 'deskripsi' => 'Monitor menyala tapi layar kosong'],
            ['kode' => 'G7', 'deskripsi' => 'Muncul pesan "No Bootable Device"'],
            ['kode' => 'G8', 'deskripsi' => 'Komputer restart berulang kali'],
            ['kode' => 'G9', 'deskripsi' => 'Laptop cepat panas walau baru dinyalakan'],
            ['kode' => 'G10', 'deskripsi' => 'Kinerja komputer sangat lambat'],
            ['kode' => 'G11', 'deskripsi' => 'Keyboard tidak berfungsi sebagian'],
            ['kode' => 'G12', 'deskripsi' => 'Touchpad tidak merespons'],
            ['kode' => 'G13', 'deskripsi' => 'Tidak ada suara dari speaker'],
            ['kode' => 'G14', 'deskripsi' => 'Wi-Fi tidak terdeteksi'],
            ['kode' => 'G15', 'deskripsi' => 'Bluetooth tidak aktif'],
            ['kode' => 'G16', 'deskripsi' => 'Baterai tidak mengisi daya'],
            ['kode' => 'G17', 'deskripsi' => 'Laptop mati tiba-tiba saat digunakan'],
            ['kode' => 'G18', 'deskripsi' => 'Tercium bau gosong dari casing'],
            ['kode' => 'G19', 'deskripsi' => 'Muncul layar biru (BSOD)'],
            ['kode' => 'G20', 'deskripsi' => 'Sistem operasi gagal booting'],
            ['kode' => 'G21', 'deskripsi' => 'File sistem hilang atau korup'],
            ['kode' => 'G22', 'deskripsi' => 'Aplikasi sering not responding'],
            ['kode' => 'G23', 'deskripsi' => 'Komputer hang saat startup'],
            ['kode' => 'G24', 'deskripsi' => 'Port USB tidak berfungsi'],
            ['kode' => 'G25', 'deskripsi' => 'Port HDMI tidak terdeteksi'],
            ['kode' => 'G26', 'deskripsi' => 'Tidak bisa masuk BIOS'],
            ['kode' => 'G27', 'deskripsi' => 'Suara kipas sangat berisik'],
            ['kode' => 'G28', 'deskripsi' => 'Harddisk tidak terbaca'],
            ['kode' => 'G29', 'deskripsi' => 'Muncul pesan "Disk Read Error"'],
            ['kode' => 'G30', 'deskripsi' => 'Terdengar suara klik dari harddisk'],
            ['kode' => 'G31', 'deskripsi' => 'RAM tidak terdeteksi'],
            ['kode' => 'G32', 'deskripsi' => 'Layar berkedip atau bergaris'],
            ['kode' => 'G33', 'deskripsi' => 'Warna layar berubah tidak normal'],
            ['kode' => 'G34', 'deskripsi' => 'Charger cepat panas'],
            ['kode' => 'G35', 'deskripsi' => 'Laptop mati saat charger dilepas'],
            ['kode' => 'G36', 'deskripsi' => 'Sistem tidak mengenali perangkat eksternal'],
            ['kode' => 'G37', 'deskripsi' => 'Aplikasi crash setelah update'],
            ['kode' => 'G38', 'deskripsi' => 'Terdapat virus yang menghapus file'],
            ['kode' => 'G39', 'deskripsi' => 'Program tidak bisa dijalankan'],
            ['kode' => 'G40', 'deskripsi' => 'Sistem sering freeze tanpa alasan'],
            ['kode' => 'G41', 'deskripsi' => 'Komputer tidak bisa shutdown'],
            ['kode' => 'G42', 'deskripsi' => 'File tidak bisa dibuka meskipun ukuran normal'],
            ['kode' => 'G43', 'deskripsi' => 'Keyboard mengetik karakter ganda'],
            ['kode' => 'G44', 'deskripsi' => 'Mouse pointer bergerak sendiri'],
            ['kode' => 'G45', 'deskripsi' => 'Sistem menampilkan pesan error driver'],
            ['kode' => 'G46', 'deskripsi' => 'Tanggal dan waktu BIOS tidak tersimpan'],
            ['kode' => 'G47', 'deskripsi' => 'Tidak bisa konek ke internet meskipun Wi-Fi aktif'],
            ['kode' => 'G48', 'deskripsi' => 'Laptop mengeluarkan suara beep panjang tanpa tampilan'],
            ['kode' => 'G49', 'deskripsi' => 'Layar hanya menampilkan logo pabrikan dan berhenti'],
            ['kode' => 'G50', 'deskripsi' => 'Lampu indikator HDD terus menyala tanpa aktivitas'],
        ];

        DB::table('gejalas')->insert($gejala);
    }
}
