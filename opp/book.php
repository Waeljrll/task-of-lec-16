<?php

require_once 'product.php';

class Book extends Product{

    private array $publishers;

    public string $writer ;
    public string $color ;

    public string $supplier;

    public function __construct(string $name, float $price, string $image, string $description,$writer,$color,$supplier)
    {
        parent::__construct($name, $price, $image, $description);
        // Product::__construct($name, $price, $image, $description);

        $this->writer=$writer;
        $this->color=$color;
        $this->supplier=$supplier;
    }

    public function setPublisher(array $publishers)
    {
        $this->publishers=$publishers;
    }
    public function choosePublisher()
    {
        //return a random publisher from set publisher 
        $index = array_rand($this->publishers);
        return $this->publishers[$index];
    }

    public function showAllPublisher()
    {
        return $this->publishers;
    }

}

$book1=new Book("wael",1500,"image","the new book","charles dikens","red","magdy");
$book1->setPublisher(["publisher1","publisher2","publisher3","publisher4"]);
echo "Chosen Publisher: ".$book1->choosePublisher()."<br>";
$allPublishers=$book1->showAllPublisher();
echo "All Publishers: ".implode(", ",$allPublishers)."<br>";


