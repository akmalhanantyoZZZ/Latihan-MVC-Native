<?php

require_once '../app/models/InfoBaru.php';

class InfoBaruController {
    public function index() {
        // 1. Barista minta data ke Model (Gudang)
        $model = new InfoBaru();
        $daftarInfo = $model->ambilSemuaInfo();

        // 2. Barista kirim $daftarInfo ke View (Gelas Saji)
        require_once '../app/views/info_baru/index.php';
    }

    public function detail() {
        require_once '../app/views/info_baru/detail.php';
    }
}