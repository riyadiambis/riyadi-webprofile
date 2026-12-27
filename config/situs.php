<?php

/*
 | Web publik adalah hasil ekspor statis yang dikirim ke GitHub Pages
 | lewat tombol "Terbitkan" di panel. Lihat docs/fitur/09-terbitkan.md.
 */

return [
    'url_publik' => rtrim(env('SITUS_URL', 'https://riyadiambis.github.io/riyadi-webprofile'), '/'),
    'repo' => env('SITUS_REPO'),
    'cabang' => env('SITUS_CABANG', 'gh-pages'),

    // Lokasi berkas deploy key di server. Kosong berarti memakai SSH bawaan.
    'kunci_ssh' => env('SITUS_KUNCI_SSH'),

    // Alamat lama yang terlanjur dibagikan, diarahkan ke alamat barunya.
    'alihan' => [
        'project.html' => 'project',
        'journal.html' => 'journal',
        'galeri.html' => 'galeri',
        'tulisan.html' => 'journal/bekas-api-dari-satelit',
        'mata-air.html' => 'journal/mata-air',
        'belajar-huruf.html' => 'journal/belajar-huruf',
    ],
];
