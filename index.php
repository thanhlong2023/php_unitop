<!-- <?php
echo "Tỗi đã làm việc với PHP";
?> -->

<?php
class Rectangle{
    public $width;
    public $height;

    public function __construct()
    {
        $this->width = 10;
        $this->height = 5;
    }

    public function getPerimeter(){
        return 2*($this->width + $this->height);
    }

    public function getArea(){
        return $this->width * $this->height;
    }
}

$a = new Rectangle();

echo "Chu vi: " . $a->getPerimeter() . "<br>";
echo "Diện tích: " . $a->getArea() . "<br>";
?>