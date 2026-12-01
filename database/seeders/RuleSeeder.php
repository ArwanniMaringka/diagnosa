<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rules = [
            [
                'kode' => 'A1',
                'gejala_dibutuhkan' => 'G1&G2&G3',
                'keterangan' => 'Power Supply rusak',
                'solusi' => 'Ganti power supply unit. Periksa kabel power dan pastikan tegangan listrik stabil. Test dengan PSU lain jika memungkinkan.'
            ],
            [
                'kode' => 'A2',
                'gejala_dibutuhkan' => 'G1&G2&G18',
                'keterangan' => 'Motherboard korslet',
                'solusi' => 'Bawa ke service center untuk ganti motherboard. Periksa komponen lain yang mungkin terdampak. Jangan coba nyalakan lagi untuk menghindari kerusakan lebih parah.'
            ],
            [
                'kode' => 'A3',
                'gejala_dibutuhkan' => 'G4&G5&G31',
                'keterangan' => 'RAM rusak atau tidak terpasang dengan benar',
                'solusi' => 'Bersihkan slot RAM dengan kuas, pastikan RAM terpasang dengan benar. Test dengan RAM lain jika perlu. Cek konektor RAM untuk memastikan tidak ada yang bengkok.'
            ],
            [
                'kode' => 'A4',
                'gejala_dibutuhkan' => 'G6&G26&G46',
                'keterangan' => 'BIOS error',
                'solusi' => 'Reset BIOS dengan mencabut baterai CMOS selama 5 menit. Update BIOS ke versi terbaru. Jika gagal, mungkin perlu flashing BIOS ulang.'
            ],
            [
                'kode' => 'A5',
                'gejala_dibutuhkan' => 'G7&G29&G28',
                'keterangan' => 'Harddisk rusak atau kabel SATA lepas',
                'solusi' => 'Periksa kabel SATA/IDE, pastikan terpasang kuat. Coba gunakan harddisk di komputer lain. Backup data penting dan ganti harddisk jika diperlukan.'
            ],
            [
                'kode' => 'A6',
                'gejala_dibutuhkan' => 'G8&G9&G27',
                'keterangan' => 'Overheating akibat kipas tidak berfungsi',
                'solusi' => 'Bersihkan kipas dan heatsink dari debu. Ganti thermal paste. Pastikan kipas berputar dengan normal. Tambahkan cooling pad untuk laptop.'
            ],
            [
                'kode' => 'A7',
                'gejala_dibutuhkan' => 'G10&G22&G40',
                'keterangan' => 'RAM kecil atau terlalu banyak aplikasi startup',
                'solusi' => 'Upgrade RAM sesuai kebutuhan. Kurangi aplikasi yang berjalan di startup melalui Task Manager. Uninstall program yang tidak diperlukan.'
            ],
            [
                'kode' => 'A8',
                'gejala_dibutuhkan' => 'G11&G12&G36',
                'keterangan' => 'Modul input (keyboard & touchpad) rusak',
                'solusi' => 'Update driver input device. Restart komputer. Jika tidak berhasil, ganti keyboard/touchpad. Untuk sementara gunakan keyboard/mouse eksternal.'
            ],
            [
                'kode' => 'A9',
                'gejala_dibutuhkan' => 'G13&G45&G20',
                'keterangan' => 'Driver audio tidak terinstal / rusak',
                'solusi' => 'Download dan install driver audio terbaru dari website manufacturer. Periksa service Windows Audio apakah berjalan. Test dengan speaker/headphone lain.'
            ],
            [
                'kode' => 'A10',
                'gejala_dibutuhkan' => 'G14&G47&G45',
                'keterangan' => 'Adapter Wi-Fi rusak atau driver hilang',
                'solusi' => 'Update driver Wi-Fi. Restart router/modem. Coba gunakan koneksi kabel LAN. Jika adapter rusak, ganti dengan USB Wi-Fi adapter.'
            ],
            [
                'kode' => 'A11',
                'gejala_dibutuhkan' => 'G15&G45&G36',
                'keterangan' => 'Modul Bluetooth atau driver bermasalah',
                'solusi' => 'Update driver Bluetooth. Pastikan Bluetooth service berjalan. Restart Bluetooth adapter melalui Device Manager. Test dengan perangkat Bluetooth lain.'
            ],
            [
                'kode' => 'A12',
                'gejala_dibutuhkan' => 'G16&G35&G34',
                'keterangan' => 'Baterai soak atau IC charger rusak',
                'solusi' => 'Ganti baterai dengan yang baru. Periksa IC charger pada motherboard. Test dengan charger original. Hindari penggunaan sambil dicharge terus menerus.'
            ],
            [
                'kode' => 'A13',
                'gejala_dibutuhkan' => 'G17&G18&G1',
                'keterangan' => 'Motherboard terbakar',
                'solusi' => 'Segera bawa ke service center profesional. Jangan coba nyalakan lagi. Mungkin perlu ganti motherboard dan periksa komponen lain yang terdampak.'
            ],
            [
                'kode' => 'A14',
                'gejala_dibutuhkan' => 'G19&G21&G20',
                'keterangan' => 'Sistem operasi korup',
                'solusi' => 'Lakukan system restore atau repair installation. Backup data penting dan install ulang Windows jika diperlukan. Gunakan System File Checker (sfc /scannow).'
            ],
            [
                'kode' => 'A15',
                'gejala_dibutuhkan' => 'G19&G37&G45',
                'keterangan' => 'Konflik driver setelah update',
                'solusi' => 'Rollback driver ke versi sebelumnya melalui Device Manager. Uninstall update terakhir. Gunakan System Restore ke titik sebelum update.'
            ],
            [
                'kode' => 'A16',
                'gejala_dibutuhkan' => 'G20&G7&G29',
                'keterangan' => 'File boot hilang / MBR rusak',
                'solusi' => 'Gunakan Windows Recovery Environment. Jalankan bootrec /fixmbr dan bootrec /rebuildbcd. Jika gagal, repair installation Windows.'
            ],
            [
                'kode' => 'A17',
                'gejala_dibutuhkan' => 'G22&G39&G40',
                'keterangan' => 'Konflik antar software',
                'solusi' => 'Uninstall program yang baru diinstall. Jalankan clean boot untuk identifikasi konflik. Update semua software ke versi terbaru.'
            ],
            [
                'kode' => 'A18',
                'gejala_dibutuhkan' => 'G23&G31&G4',
                'keterangan' => 'RAM rusak',
                'solusi' => 'Test RAM dengan memtest86. Bersihkan slot RAM. Ganti dengan RAM yang berfungsi. Pastikan kompatibilitas RAM dengan motherboard.'
            ],
            [
                'kode' => 'A19',
                'gejala_dibutuhkan' => 'G24&G25&G36',
                'keterangan' => 'Chipset I/O error',
                'solusi' => 'Update chipset driver. Reset BIOS settings. Jika chipset fisik rusak, perlu ganti motherboard. Gunakan USB hub eksternal untuk sementara.'
            ],
            [
                'kode' => 'A20',
                'gejala_dibutuhkan' => 'G27&G9&G40',
                'keterangan' => 'Fan pendingin kotor atau rusak',
                'solusi' => 'Bersihkan kipas dari debu dan kotoran. Ganti kipas jika tidak berputar normal. Pastikan sirkulasi udara lancar. Tambahkan thermal paste baru.'
            ],
            [
                'kode' => 'A21',
                'gejala_dibutuhkan' => 'G28&G30&G50',
                'keterangan' => 'Harddisk bad sector',
                'solusi' => 'Jalankan chkdsk /f /r. Backup data penting segera. Pertimbangkan untuk ganti harddisk dengan SSD. Gunakan tools seperti HD Tune untuk scan bad sector.'
            ],
            [
                'kode' => 'A22',
                'gejala_dibutuhkan' => 'G32&G33&G5',
                'keterangan' => 'GPU (VGA) rusak',
                'solusi' => 'Update driver VGA. Pastikan kabel monitor terpasang baik. Test dengan monitor lain. Jika VGA card, coba bersihkan dan pasang ulang. Mungkin perlu ganti VGA.'
            ],
            [
                'kode' => 'A23',
                'gejala_dibutuhkan' => 'G34&G16&G35',
                'keterangan' => 'Charger overheat / short',
                'solusi' => 'Ganti charger dengan yang original. Hindari penggunaan charger tiruan. Pastikan voltase sesuai. Jangan charge di tempat yang panas.'
            ],
            [
                'kode' => 'A24',
                'gejala_dibutuhkan' => 'G35&G16&G1',
                'keterangan' => 'IC power bermasalah',
                'solusi' => 'Perbaikan oleh teknisi motherboard. Ganti IC power yang rusak. Periksa komponen power supply pada motherboard.'
            ],
            [
                'kode' => 'A25',
                'gejala_dibutuhkan' => 'G36&G45&G20',
                'keterangan' => 'Device driver error',
                'solusi' => 'Update semua driver melalui Device Manager. Uninstall device yang bermasalah dan scan for hardware changes. Gunakan driver dari website resmi.'
            ],
            [
                'kode' => 'A26',
                'gejala_dibutuhkan' => 'G37&G38&G39',
                'keterangan' => 'Sistem terinfeksi malware',
                'solusi' => 'Jalankan scan dengan antivirus terupdate. Gunakan Malwarebytes untuk scan malware. Boot ke safe mode untuk removal. Install ulang OS jika parah.'
            ],
            [
                'kode' => 'A27',
                'gejala_dibutuhkan' => 'G38&G21&G42',
                'keterangan' => 'Virus menghapus file sistem',
                'solusi' => 'Scan dengan antivirus. Gunakan System File Checker (sfc /scannow). Restore file sistem dari backup. Install ulang Windows jika diperlukan.'
            ],
            [
                'kode' => 'A28',
                'gejala_dibutuhkan' => 'G39&G20&G7',
                'keterangan' => 'Sistem crash karena file boot hilang',
                'solusi' => 'Gunakan Windows Recovery. Jalankan automatic repair. Rebuild BCD. Jika perlu, backup data dan install ulang sistem operasi.'
            ],
            [
                'kode' => 'A29',
                'gejala_dibutuhkan' => 'G40&G19&G22',
                'keterangan' => 'RAM atau driver GPU tidak stabil',
                'solusi' => 'Test RAM dengan memtest86. Update driver VGA. Lower clock RAM/GPU jika overclocked. Pastikan power supply cukup untuk VGA.'
            ],
            [
                'kode' => 'A30',
                'gejala_dibutuhkan' => 'G41&G20&G19',
                'keterangan' => 'Sistem operasi crash',
                'solusi' => 'Boot ke safe mode. Uninstall program terakhir. System restore. Update Windows. Check disk untuk error file sistem.'
            ],
            [
                'kode' => 'A31',
                'gejala_dibutuhkan' => 'G42&G38&G39',
                'keterangan' => 'File terinfeksi virus',
                'solusi' => 'Scan dengan antivirus. Quarantine atau hapus file terinfeksi. Restore file dari backup. Gunakan antivirus dengan real-time protection.'
            ],
            [
                'kode' => 'A32',
                'gejala_dibutuhkan' => 'G43&G11&G12',
                'keterangan' => 'Keyboard bermasalah secara mekanis',
                'solusi' => 'Bersihkan keyboard dari debu. Ganti keyboard yang rusak. Untuk sementara gunakan keyboard eksternal. Periksa konektor keyboard.'
            ],
            [
                'kode' => 'A33',
                'gejala_dibutuhkan' => 'G44&G15&G38',
                'keterangan' => 'Mouse rusak atau ada malware input',
                'solusi' => 'Test dengan mouse lain. Scan malware. Update driver mouse. Bersihkan sensor mouse. Ganti mouse jika diperlukan.'
            ],
            [
                'kode' => 'A34',
                'gejala_dibutuhkan' => 'G45&G20&G37',
                'keterangan' => 'Driver tidak kompatibel',
                'solusi' => 'Rollback driver ke versi stabil. Uninstall driver bermasalah. Download driver kompatibel dari website manufacturer. Update Windows.'
            ],
            [
                'kode' => 'A35',
                'gejala_dibutuhkan' => 'G46&G26&G6',
                'keterangan' => 'Baterai CMOS habis',
                'solusi' => 'Ganti baterai CMOS. Set ulang tanggal dan waktu BIOS. Set BIOS settings sesuai kebutuhan.'
            ],
            [
                'kode' => 'A36',
                'gejala_dibutuhkan' => 'G47&G14&G10',
                'keterangan' => 'Masalah konfigurasi jaringan',
                'solusi' => 'Reset network settings. Update driver network adapter. Flush DNS (ipconfig /flushdns). Restart router/modem.'
            ],
            [
                'kode' => 'A37',
                'gejala_dibutuhkan' => 'G48&G31&G5',
                'keterangan' => 'RAM tidak terpasang dengan baik',
                'solusi' => 'Cabut dan pasang kembali RAM. Pastikan terkunci dengan baik. Bersihkan kontak RAM dengan penghapus karet. Test dengan satu stick RAM.'
            ],
            [
                'kode' => 'A38',
                'gejala_dibutuhkan' => 'G49&G20&G7',
                'keterangan' => 'File boot sistem hilang',
                'solusi' => 'Gunakan Windows Recovery. Repair boot sector. Rebuild BCD. Jika perlu, install ulang Windows dengan keep files option.'
            ],
            [
                'kode' => 'A39',
                'gejala_dibutuhkan' => 'G50&G28&G29',
                'keterangan' => 'Harddisk bekerja abnormal (bad sector berat)',
                'solusi' => 'Backup data segera. Ganti harddisk. Pertimbangkan upgrade ke SSD. Gunakan tools seperti CrystalDiskInfo untuk monitoring health disk.'
            ],
            [
                'kode' => 'A40',
                'gejala_dibutuhkan' => 'G5&G32&G33',
                'keterangan' => 'GPU rusak total',
                'solusi' => 'Test dengan VGA external atau onboard. Ganti VGA card. Untuk laptop, mungkin perlu ganti motherboard. Periksa garansi jika masih ada.'
            ],
            [
                'kode' => 'A41',
                'gejala_dibutuhkan' => 'G1&G3&G17',
                'keterangan' => 'Power IC rusak',
                'solusi' => 'Perbaikan oleh teknisi motherboard specialist. Ganti IC power yang rusak. Periksa komponen power delivery lainnya.'
            ],
            [
                'kode' => 'A42',
                'gejala_dibutuhkan' => 'G8&G9&G19',
                'keterangan' => 'Overheat menyebabkan BSOD',
                'solusi' => 'Bersihkan sistem pendingin. Ganti thermal paste. Pastikan kipas berfungsi. Monitor temperature dengan software seperti HWMonitor.'
            ],
            [
                'kode' => 'A43',
                'gejala_dibutuhkan' => 'G22&G23&G37',
                'keterangan' => 'Sistem crash akibat software tidak kompatibel',
                'solusi' => 'Uninstall software terakhir yang diinstall. Jalankan System Restore. Boot ke safe mode untuk troubleshooting. Update software ke versi kompatibel.'
            ],
            [
                'kode' => 'A44',
                'gejala_dibutuhkan' => 'G28&G30&G29',
                'keterangan' => 'Harddisk gagal baca tulis',
                'solusi' => 'Backup data immediately. Ganti harddisk. Gunakan disk utility untuk check health. Pertimbangkan RAID 1 untuk redundancy.'
            ],
            [
                'kode' => 'A45',
                'gejala_dibutuhkan' => 'G36&G47&G45',
                'keterangan' => 'Masalah pada chipset LAN',
                'solusi' => 'Update chipset dan LAN driver. Reset TCP/IP stack. Jika chipset rusak, gunakan LAN card eksternal atau perlu ganti motherboard.'
            ],
            [
                'kode' => 'A46',
                'gejala_dibutuhkan' => 'G9&G27&G16',
                'keterangan' => 'Thermal paste kering',
                'solusi' => 'Bersihkan thermal paste lama. Apply thermal paste baru yang berkualitas. Pastikan heatsink terpasang rata dan kuat.'
            ],
            [
                'kode' => 'A47',
                'gejala_dibutuhkan' => 'G31&G48&G4',
                'keterangan' => 'RAM rusak total',
                'solusi' => 'Ganti semua modul RAM. Test setiap slot RAM. Pastikan membeli RAM yang kompatibel dengan motherboard dan processor.'
            ],
            [
                'kode' => 'A48',
                'gejala_dibutuhkan' => 'G49&G20&G38',
                'keterangan' => 'Bootloader rusak akibat virus',
                'solusi' => 'Scan dan bersihkan virus. Repair bootloader menggunakan Windows Recovery. Jika parah, install ulang Windows dengan format system partition.'
            ],

            [
                'kode' => 'A49',
                'gejala_dibutuhkan' => 'G32&G40&G22',
                'keterangan' => 'GPU overheating',
                'solusi' => 'Bersihkan kipas dan heatsink VGA. Ganti thermal paste GPU. Pastikan sirkulasi udara dalam casing baik. Tambahkan case fan jika perlu.'
            ],

            [
                'kode' => 'A50',
                'gejala_dibutuhkan' => 'G1&G2&G5',
                'keterangan' => 'Power Supply gagal distribusi daya',
                'solusi' => 'Ganti power supply unit. Test dengan PSU tester. Pastikan wattage cukup untuk semua komponen. Gunakan PSU dengan rating 80+ untuk efisiensi.'
            ],

        ];

        DB::table('rules')->insert($rules);
    }
}
