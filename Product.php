<?php
class Product {
    private string $id;
    private string $name;
    private float $price;
    private int $qty;

    public function __construct($id,$name,$price,$qty){
        $this->id=$id;
        $this->name=$name;
        $this->price=$price;
        $this->qty=$qty;
    }

    public function getId(){ return $this->id; }
    public function getName(){ return $this->name; }
    public function getPrice(){ return $this->price; }
    public function getQty(){ return $this->qty; }

    public function amount(): float {
        return $this->qty > 0 ? $this->price * $this->qty : 0;
    }
}
