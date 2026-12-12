<?php

return [
    ['name' => 'Manajemen Aplikasi', 'flag' => 'ma.index'],
    ['name' => 'Tambah aplikasi', 'flag' => 'ma.manage', 'parent_flag' => 'ma.index'],
    ['name' => 'Kelola draf', 'flag' => 'ma.draft', 'parent_flag' => 'ma.index'],
    ['name' => 'Ubah informasi publik', 'flag' => 'ma.info', 'parent_flag' => 'ma.index'],
    ['name' => 'Terbitkan dan pulihkan rilis', 'flag' => 'ma.publish', 'parent_flag' => 'ma.index'],
];
