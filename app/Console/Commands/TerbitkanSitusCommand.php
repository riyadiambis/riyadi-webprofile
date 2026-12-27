<?php

namespace App\Console\Commands;

use App\Services\TerbitkanSitus;
use Illuminate\Console\Command;

class TerbitkanSitusCommand extends Command
{
    protected $signature = 'situs:terbitkan {--jika-terjadwal : Hanya jalan kalau ada tulisan terjadwal yang waktunya sudah tiba}';

    protected $description = 'Mengekspor web publik lalu mengirimnya ke GitHub Pages';

    public function handle(TerbitkanSitus $penerbit): int
    {
        if ($this->option('jika-terjadwal') && ! $penerbit->adaTulisanJatuhTempo()) {
            return self::SUCCESS;
        }

        $this->info($penerbit->jalankan() ? 'Web publik diperbarui.' : 'Tidak ada yang berubah.');

        return self::SUCCESS;
    }
}
