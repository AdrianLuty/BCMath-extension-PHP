<?php
// If bcdivmod does not exist, we create a custom version
if (!function_exists("bcdivmod")) {
    function bcdivmod($num1, $num2, $scale = 0) {
        // Check for division by zero
        if (bccomp($num2, "0", $scale) == 0) {
            throw new Exception("Division by zero");
        }

        // Calculate integer quotient
        $quotient = bcdiv($num1, $num2, 0);

        // Calculate remainder
        $remainder = bcsub($num1, bcmul($quotient, $num2, $scale), $scale);

        return [$quotient, $remainder];
    }
}

// Function to generate line breaks in HTML
function BR($jump = 1){
    return str_repeat("<br/>", $jump);
}

$first  = "5.2";
$second = "2.1";
$scale  = 4;

echo "<b>Base Values:</b>".BR();
echo "First number (num1): $first".BR();
echo "Second number (num2): $second".BR();
echo "Precision (scale): $scale decimal places";
echo BR(3);

/* ========================= */
/* ADDITION */
echo "<b>bcadd(num1, num2, scale)</b>".BR();
echo "Operation: $first + $second".BR();
echo "Result: ".bcadd($first, $second, $scale);
echo BR(3);

/* ========================= */
/* SUBTRACTION */
echo "<b>bcsub(num1, num2, scale)</b>".BR();
echo "Operation: $first - $second".BR();
echo "Result: ".bcsub($first, $second, $scale);
echo BR(3);

/* ========================= */
/* MULTIPLICATION */
echo "<b>bcmul(num1, num2, scale)</b>".BR();
echo "Operation: $first × $second".BR();
echo "Result: ".bcmul($first, $second, $scale);
echo BR(3);

/* ========================= */
/* DIVISION */
echo "<b>bcdiv(num1, num2, scale)</b>".BR();
echo "Operation: $first ÷ $second".BR();
echo "Result: ".bcdiv($first, $second, $scale);
echo BR(3);

/* ========================= */
/* COMPARISON */
echo "<b>bccomp(num1, num2, scale)</b>".BR();
echo "Comparing $first with $second".BR();
$comp = bccomp($first, $second, $scale);
echo "Result: $comp (1 = greater, 0 = equal, -1 = smaller)";
echo BR(3);

/* ========================= */
/* POWER */
echo "<b>bcpow(num1, exponent, scale)</b>".BR();
echo "Operation: $first ^ 2".BR();
echo "Result: ".bcpow($first, "2", $scale);
echo BR(3);

/* ========================= */
/* MODULAR POWER */
echo "<b>bcpowmod(base, exponent, modulus)</b>".BR();
echo "Operation: (4 ^ 3) % 5".BR();
echo "Result: ".bcpowmod("4", "3", "5");
echo BR(3);

/* ========================= */
/* MODULUS */
echo "<b>bcmod(num1, num2)</b>".BR();
echo "Operation: 10 % 3".BR();
echo "Remainder: ".bcmod("10", "3");
echo BR(3);

/* ========================= */
/* SQUARE ROOT */
echo "<b>bcsqrt(number, scale)</b>".BR();
echo "Operation: √16".BR();
echo "Result: ".bcsqrt("16", $scale);
echo BR(3);

/* ========================= */
/* GLOBAL SCALE */
echo "<b>bcscale(scale)</b>".BR();
echo "Setting global precision to 3 decimal places".BR();
bcscale(3);
echo "Operation: 10 ÷ 3".BR();
echo "Result: ".bcdiv("10", "3");
echo BR(3);

/* ========================= */
/* DIVISION WITH REMAINDER */
echo "<b>bcdivmod(num1, num2)</b>".BR();
echo "Operation: 10 ÷ 3".BR();

[$quotient, $remainder] = bcdivmod("10", "3");

echo "Integer quotient: $quotient".BR();
echo "Remainder: $remainder".BR();
echo "Formula used: remainder = num1 - (quotient × num2)";

?>
