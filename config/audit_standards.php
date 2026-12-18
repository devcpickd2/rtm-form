<?php

/*
| Katalog parameter Master Standar Audit.
| Parameter lama dipertahankan. input_type hanya mengatur bentuk input
| pada Master Standar Audit; field_key tetap harus sesuai pemanggil service.
*/

return [
    'modules' => [
        'suhu' => ['label' => 'Suhu', 'parameters' => [
            'chillroom' => ['label' => 'Suhu Chill Room', 'unit' => '°C'],
            'cs_1' => ['label' => 'Suhu Cold Storage 1', 'unit' => '°C'],
            'cs_2' => ['label' => 'Suhu Cold Storage 2', 'unit' => '°C'],
            'anteroom_rm' => ['label' => 'Suhu Anteroom RM', 'unit' => '°C'],
            'seasoning_suhu' => ['label' => 'Suhu Seasoning', 'unit' => '°C'],
            'seasoning_rh' => ['label' => 'RH Seasoning', 'unit' => '%'],
            'rice' => ['label' => 'Suhu Ruang Rice', 'unit' => '°C'],
            'noodle' => ['label' => 'Suhu Ruang Noodle', 'unit' => '°C'],
            'prep_room' => ['label' => 'Suhu Prep Room', 'unit' => '°C'],
            'cooking' => ['label' => 'Suhu Ruang Cooking', 'unit' => '°C'],
            'filling' => ['label' => 'Suhu Filling', 'unit' => '°C'],
            'topping' => ['label' => 'Suhu Topping', 'unit' => '°C'],
            'packing' => ['label' => 'Suhu Packing', 'unit' => '°C'],
            'ds_suhu' => ['label' => 'Suhu Dry Store', 'unit' => '°C'],
            'ds_rh' => ['label' => 'RH Dry Store', 'unit' => '%'],
            'cs_fg' => ['label' => 'Suhu Cold Storage Finished Goods', 'unit' => '°C'],
            'anteroom_fg' => ['label' => 'Suhu Anteroom Finished Goods', 'unit' => '°C'],
        ]],

        'tahapan' => ['label' => 'Tahapan', 'parameters' => [
            'suhu_keluar_iqf' => ['label' => 'Suhu Keluar IQF', 'unit' => '°C'],
            'suhu_cs' => ['label' => 'Suhu Cold Storage', 'unit' => '°C'],
        ]],
        'thawing' => ['label' => 'Thawing', 'parameters' => [
            'suhu_produk' => ['label' => 'Suhu Produk Setelah Thawing', 'unit' => '°C'],
        ]],

        // actual_temp tetap dipakai Verifikasi Proses Produksi.
        // kettle_temp adalah parameter tambahan untuk Steam/Cooking Kettle.
        'cooking' => ['label' => 'Cooking / Pemasakan Steam - Cooking Kettle', 'parameters' => [
            'actual_temp' => ['label' => 'Suhu Aktual Pemasakan', 'unit' => '°C'],
            'kettle_temp' => [
                'label' => 'Suhu Standar Pemasakan',
                'unit' => '°C',
                'input_type' => 'sub_product_numeric',
                'options' => [
                    'Saus', 'Daging', 'Sambal Hijau', 'Daun Singkong', 'Kentang Balado',
                    'Sambel Merah', 'Toping Ayam Jamur', 'Saus Kecap', 'Minyak Bawang',
                    'Bawang Putih Sauted', 'Bawang Sauted', 'Onion Topping',
                    'Air Asam Jawa', 'Daun Bawang', 'Balancing Pokcoy',
                ],
            ],
        ]],

        'steamer' => ['label' => 'Steamer', 'parameters' => [
            'suhu_rm' => ['label' => 'Suhu RM', 'unit' => '°C'],
            'suhu_ruang' => ['label' => 'Suhu Ruang Steamer', 'unit' => '°C'],
            'suhu_produk' => ['label' => 'Suhu Produk Steamer', 'unit' => '°C'],
            'suhu_after' => ['label' => 'Suhu Setelah Steamer', 'unit' => '°C'],
        ]],
        'rice' => ['label' => 'Rice', 'parameters' => [
            'suhu_produk' => ['label' => 'Suhu Produk Rice', 'unit' => '°C'],
            'suhu_after' => ['label' => 'Suhu Setelah Proses Rice', 'unit' => '°C'],
            'suhu_vacuum' => ['label' => 'Suhu Vacuum Rice', 'unit' => '°C'],
        ]],
        'iqf' => ['label' => 'IQF', 'parameters' => [
            'suhu_pusat' => [
                'label' => 'Suhu Pusat Produk IQF',
                'unit' => '°C',
                'input_type' => 'numeric_text',
            ],
        ]],

        'kebersihan_ruang' => ['label' => 'Kebersihan Ruangan', 'parameters' => [
            'kondisi' => [
                'label' => 'Kondisi',
                'input_type' => 'select',
                'options' => [
                    'Bersih', 'Berdebu', 'Basah', 'Pecah/retak', 'Sisa produksi',
                    'Noda seperti tinta, karat, kerak', 'Pertumbuhan Mikroorganisme', 'Bunga es',
                ],
            ],
        ]],
        'mesin' => ['label' => 'Verifikasi Mesin', 'parameters' => [
            'standar_setting' => ['label' => 'Standar Setting', 'input_type' => 'text'],
        ]],

        // Parameter institusi dari katalog aktual tidak dihapus.
        'institusi' => ['label' => 'Verifikasi Produk Institusi', 'parameters' => [
            'keterangan' => ['label' => 'Keterangan Sensori', 'input_type' => 'text'],
        ]],

        'sanitasi' => ['label' => 'Sanitasi', 'parameters' => [
            'std_footbasin' => ['label' => 'Standar Foot Basin', 'unit' => 'ppm'],
            'std_handbasin' => ['label' => 'Standar Hand Basin', 'unit' => 'ppm'],
        ]],
        'thermometer' => ['label' => 'Thermometer', 'parameters' => [
            'hasil_tera' => ['label' => 'Hasil Tera Thermometer (toleransi)', 'unit' => '°C'],
        ]],
    ],
];
