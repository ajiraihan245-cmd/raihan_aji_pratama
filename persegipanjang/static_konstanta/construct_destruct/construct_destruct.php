<?php
    class pegawainegeri 
    {
        private $namapegawai;
        private $alamat;
        private $notlp;
        private $nip;

        public function __construct($nama, $alamat, $nomer, $noinduk) 
        {
            $this->namapegawai = $nama;
            $this->alamat = $alamat;
            $this->notlp = $nomer;
            $this->nip = $noinduk;
        }
    }
        $namapegawai = new pegawainegeri('rocky', 'kota bekasi', '535358453', '1122338');
?>