<?php
  class persegipanjang
  {
    private $panjang;
    private $lebar;
    public static $luas;
    public static $keliling;
    public function __construct($panjang, $lebar)
    {
      $this->panjang = $panjang;
      $this->lebar = $lebar;

    }
    public function luaspersegipanjang()
    {
      self:: $luas = $this->panjang * $this->lebar;
      self::$keliling = (2 * $this->panjang)+(2 * $this->lebar);

      echo 'luas persegi panjang' . persegipanjang::$luas . 'cm </br>';
      echo 'luas persegi panjang' . persegipanjang::$keliling . 'cm </br>';
      
    }
  }

  $persegipanjang = new persegipanjang(12, 5);
  $persegipanjang-> luaspersegipanjang();
  ?>
