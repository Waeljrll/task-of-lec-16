<?php

require_once 'product.php';
class BabyCar extends Product
{

    public int $age;
    public float $weight;
    private array $material = [];
    private float $specialTax = 0;

    public function __construct(string $name, float $price, string $image, string $description, int $age, float $weight)
    {

        parent::__construct($name, $price, $image, $description);
        $this->age = $age;
        $this->weight = $weight;

    }

    public function setMaterial(array $material)
    {
        $this->material = $material;
    }
    public function displayMaterial(): array
    {
        return $this->material;
    }

    public function getTheFinalPrice(float $finalPrice, $specialTax)
    {
        $this->specialTax = $specialTax;
        $totalPrice = $finalPrice + $this->specialTax;
        echo "The final price of {$this->name} Baby Car including special tax is: $" . $totalPrice . "<br>";
    }





}
$babyCar1 = new BabyCar("Baby Car 1", 150, "image", "A safe baby car", 2, 15.5);
$babyCar1->setMaterial(["Plastic", "Metal", "Rubber"]);
echo "Materials used in Baby Car 1: " . implode(", ", $babyCar1->displayMaterial()) . "<br>";


$babyCar1->getTheFinalPrice($babyCar1->calcPrice(), 15);


$babyCar2 = new BabyCar("the second baby car", 100, "the secondImage", "A safe baby car", 3, 25);
$babyCar2->setMaterial(["wood", "glass", "plastic"]);
echo "Materials used in Baby Car 2: " . implode(", ", $babyCar2->displayMaterial()) . "<br>";

$babyCar2->getTheFinalPrice($babyCar2->calcPrice(), 20);


