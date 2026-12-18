<?php

declare(strict_types=1);

/**
 * Pesan validasi berbahasa Indonesia untuk aplikasi Sentani Fest.
 */
return [
    // Pesan galat inti
    'noRuleSets'      => 'Tidak ada kumpulan aturan pada konfigurasi Validation.',
    'ruleNotFound'    => '"{0}" bukan aturan validasi yang sah.',
    'groupNotFound'   => '"{0}" bukan grup aturan validasi.',
    'groupNotArray'   => 'Grup aturan "{0}" harus berupa array.',
    'invalidTemplate' => '"{0}" bukan templat Validation yang sah.',

    // Pesan aturan
    'alpha'                 => 'Isian {field} hanya boleh berisi huruf.',
    'alpha_dash'            => 'Isian {field} hanya boleh berisi huruf, angka, garis bawah, dan tanda hubung.',
    'alpha_numeric'         => 'Isian {field} hanya boleh berisi huruf dan angka.',
    'alpha_numeric_punct'   => 'Isian {field} hanya boleh berisi huruf, angka, spasi, dan tanda baca tertentu.',
    'alpha_numeric_space'   => 'Isian {field} hanya boleh berisi huruf, angka, dan spasi.',
    'alpha_space'           => 'Isian {field} hanya boleh berisi huruf dan spasi.',
    'decimal'               => 'Isian {field} harus berupa bilangan desimal.',
    'differs'               => 'Isian {field} harus berbeda dari isian {param}.',
    'equals'                => 'Isian {field} harus persis: {param}.',
    'exact_length'          => 'Isian {field} harus tepat {param} karakter.',
    'field_exists'          => 'Isian {field} harus ada.',
    'greater_than'          => 'Isian {field} harus berupa angka lebih besar dari {param}.',
    'greater_than_equal_to' => 'Isian {field} harus berupa angka minimal {param}.',
    'hex'                   => 'Isian {field} hanya boleh berisi karakter heksadesimal.',
    'in_list'               => 'Isian {field} harus salah satu dari: {param}.',
    'integer'               => 'Isian {field} harus berupa bilangan bulat.',
    'is_natural'            => 'Isian {field} hanya boleh berisi angka (0 atau lebih).',
    'is_natural_no_zero'    => 'Isian {field} harus berupa angka lebih besar dari nol.',
    'is_not_unique'         => 'Isian {field} harus berisi nilai yang sudah ada di basis data.',
    'is_unique'             => 'Isian {field} sudah dipakai, gunakan nilai lain.',
    'less_than'             => 'Isian {field} harus berupa angka kurang dari {param}.',
    'less_than_equal_to'    => 'Isian {field} harus berupa angka paling besar {param}.',
    'matches'               => 'Isian {field} tidak sama dengan isian {param}.',
    'max_length'            => 'Isian {field} tidak boleh lebih dari {param} karakter.',
    'min_length'            => 'Isian {field} minimal {param} karakter.',
    'not_equals'            => 'Isian {field} tidak boleh: {param}.',
    'not_in_list'           => 'Isian {field} tidak boleh salah satu dari: {param}.',
    'numeric'               => 'Isian {field} hanya boleh berisi angka.',
    'regex_match'           => 'Format isian {field} tidak sesuai.',
    'required'              => 'Isian {field} wajib diisi.',
    'required_with'         => 'Isian {field} wajib diisi bila {param} diisi.',
    'required_without'      => 'Isian {field} wajib diisi bila {param} tidak diisi.',
    'string'                => 'Isian {field} harus berupa teks yang sah.',
    'timezone'              => 'Isian {field} harus berupa zona waktu yang sah.',
    'valid_base64'          => 'Isian {field} harus berupa string base64 yang sah.',
    'valid_email'           => 'Isian {field} harus berisi alamat email yang sah.',
    'valid_emails'          => 'Isian {field} harus berisi alamat email yang semuanya sah.',
    'valid_ip'              => 'Isian {field} harus berisi alamat IP yang sah.',
    'valid_url'             => 'Isian {field} harus berisi URL yang sah.',
    'valid_url_strict'      => 'Isian {field} harus berisi URL yang sah.',
    'valid_date'            => 'Isian {field} harus berisi tanggal yang sah.',
    'valid_json'            => 'Isian {field} harus berisi JSON yang sah.',

    // Berkas
    'uploaded' => '{field} bukan berkas unggahan yang sah.',
    'max_size' => '{field} terlalu besar.',
    'is_image' => '{field} bukan berkas gambar yang sah.',
    'mime_in'  => '{field} bertipe berkas yang tidak diizinkan.',
    'ext_in'   => '{field} berekstensi yang tidak diizinkan.',
];
