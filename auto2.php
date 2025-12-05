<?php

class Auto {
  private $marka;
  private $modelis;
  private $gads;

 function __construct($marka, $modelis, $gads = null) {
    $this->marka = $marka;
    $this->modelis = $modelis;
    $this->gads = $gads;
  }
  function get_marka() {
    return $this->marka;
  }

  function get_modelis() {
    return $this->modelis;
  }
}


$auto = new Auto("Ford", "Mustang");

echo $auto->get_marka();
echo " ";

echo $auto->get_modelis();

?>


