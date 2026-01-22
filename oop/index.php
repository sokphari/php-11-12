<?php

    class Mobile{

        private $price;
        private $name;

        public function setPrice($pri){
            $this->price = $pri;
        }
        public function getPrice(){
            echo "This price : ".$this->price;
        }
        public function setName($name){
            $this->name = $name;
        }
        public function getName(){
            echo "This name :  ".$this->name;
        }

    }
    $samsung = new Mobile();
    $samsung->setPrice(1500);
    $samsung->getPrice();
    $samsung->setName("Iphone 18 pro max");
    $samsung->getName();
?>