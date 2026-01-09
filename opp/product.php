<?php



class Product
{
    public string $name;
    public float $price;

    public string $description;
    public string $image;





    function __construct(string $name, float $price, string $image, string $description)
    {
        $this->name = $name;
        $this->price = $price;
        $this->image = $image;
        $this->description = $description;

    }

    function uploadImage()
    {
        echo "Uploading image: " . $this->image . "\n";
    }

    function calcPrice()
    {
        return $this->price;

    }
}

