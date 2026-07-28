<?php

class About extends Controller {
    public function index() {
        echo "About/Index";
    }

    public function pages(String $nama = "Fulan", int $umur = 20) {
        // echo "Saya $nama Umur saya $umur";
        if ($nama == "Fulan") {
            echo "Yah tanpa identitas";
        }else {
            echo "Halo, $nama. Umur kamu $umur tahun";
        }
    }
}