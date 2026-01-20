<?php

// 1.Create a class hierarchy for a Vehicle Management System: Vehicle (Parent Class), Car (Child Class), Motorcycle (Child Class)

// Parent Class
class Vehicle {
    protected $brand;
    protected $model;
    protected $year;
    protected $price;

    // Constructor
    public function __construct($brand, $model, $year, $price) {
        $this->brand = $brand;
        $this->model = $model;
        $this->year  = $year;
        $this->price = $price;
    }

    // Common method for all vehicles
    public function getDetails() {
        return "Brand: $this->brand, Model: $this->model, Year: $this->year, Price: $this->price";
    }

    public function start() {
        echo "The vehicle has started.<br>";
    }

    public function stop() {
        echo "The vehicle has stopped.<br>";
    }
}

// Child Class: Car
class Car extends Vehicle {
    private $numDoors;
    private $fuelType;

    public function __construct($brand, $model, $year, $price, $numDoors, $fuelType) {
        // Call parent constructor
        parent::__construct($brand, $model, $year, $price);
        $this->numDoors = $numDoors;
        $this->fuelType = $fuelType;
    }

    // Method specific to Car
    public function carInfo() {
        return $this->getDetails() . 
               ", Doors: $this->numDoors, Fuel Type: $this->fuelType";
    }

    // Overriding parent method
    public function start() {
        echo "The car engine has started.<br>";
    }
}

// Child Class: Motorcycle
class Motorcycle extends Vehicle {
    private $engineCapacity;

    public function __construct($brand, $model, $year, $price, $engineCapacity) {
        parent::__construct($brand, $model, $year, $price);
        $this->engineCapacity = $engineCapacity;
    }

    // Method specific to Motorcycle
    public function motorcycleInfo() {
        return $this->getDetails() . 
               ", Engine Capacity: $this->engineCapacity cc";
    }

    // Overriding parent method
    public function start() {
        echo "The motorcycle engine has started.<br>";
    }
}

////// Usage Example //////

$car = new Car("Toyota", "Corolla", 2022, 30000, 4, "Petrol");
$bike = new Motorcycle("Yamaha", "R15", 2021, 2500, 155);

echo "<h3>Car Details</h3>";
echo $car->carInfo() . "<br>";
$car->start();
$car->stop();

echo "<hr>";

echo "<h3>Motorcycle Details</h3>";
echo $bike->motorcycleInfo() . "<br>";
$bike->start();
$bike->stop();

?>
