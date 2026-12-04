<?php

return [
    /*
     * Jumlah hari ke depan yang dikategorikan sebagai "mendekati deadline".
     * Default: 3 hari (sesuai kesepakatan B1, dapat diubah lewat .env).
     */
    'mendekati_deadline_hari' => (int) env('ENVY_DEADLINE_DAYS', 3),
];