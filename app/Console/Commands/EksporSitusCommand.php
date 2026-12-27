<?php

namespace App\Console\Commands;

use App\Services\EksporSitus;
use Illuminate\Console\Command;

class EksporSitusCommand extends Command
{
    protected $signature = 'situs:ekspor {tujuan? : Folder tujuan, bawaannya storage/app/private/situs-ekspor. Isinya diganti seluruhnya.}';

    protected $description = 'Menulis web publik jadi berkas statis tanpa mengirimnya ke mana pun';

    public function handle(EksporSitus $ekspor): int
    {
        $tujuan = $this->argument('tujuan') ?? storage_path('app/private/situs-ekspor');

        // Folder tujuan dikosongkan dulu, jadi folder berisi hal lain ditolak.
        if (is_dir($tujuan) && count(scandir($tujuan)) > 2 && ! is_file("{$tujuan}/.nojekyll")) {
            $this->error("Folder [{$tujuan}] berisi berkas lain. Pilih folder kosong.");

            return self::FAILURE;
        }

        $this->info($ekspor->jalankan($tujuan)." halaman ditulis ke {$tujuan}");

        return self::SUCCESS;
    }
}
