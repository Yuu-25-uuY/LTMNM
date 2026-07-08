<?php
class MathHelper {
    public static function add($a, $b) {
        return $a + $b;
    }
}

class AdvancedMath extends MathHelper {
    public static function pow($a, $b) {
        return $a ** $b;
    }
}

// Gọi phương thức tĩnh - không cần new
echo "3 + 5 = " . MathHelper::add(3, 5) . "<br>";
echo "2 ^ 3 = " . AdvancedMath::pow(2, 3) . "<br>";
echo "AdvancedMath kế thừa add(): 10 + 20 = " . AdvancedMath::add(10, 20) . "<br>";
?>