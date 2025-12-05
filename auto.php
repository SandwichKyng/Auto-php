<?php

class Auto {
    private $marka;
    private $modelis;
    private $gads;

    function set_marka($marka) {
        $this->marka = $marka;
    }
    function get_marka() {
        return $this->marka;
    }
    function set_modelis($modelis) {
        $this->modelis = $modelis;
    }
    function get_modelis() {
        return $this->modelis;
    }
     function set_gads($gads) {
        $this->gads = $gads;
    }
    function get_gads() {
        return $this->gads;
    }

}

$auto1 = new Auto();
$auto1->set_marka('Ford');
$auto1->set_modelis('Mustang');
$auto1->set_gads('2014');

echo $auto1->get_marka();
echo " ";
echo $auto1->get_modelis();
echo " ";
echo $auto1->get_gads();

echo PHP_EOL;

$auto2 = new Auto();
$auto2->set_marka('Audi');
$auto2->set_modelis('R8');
$auto2->set_gads('2018');

echo $auto2->get_marka();
echo " ";
echo $auto2->get_modelis();
echo " ";
echo $auto2->get_gads();




?>


