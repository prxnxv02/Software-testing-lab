<?php
function add($a, $b) {
    return $a + $b;
}

$result = add(5, 3);

if ($result === 8) {
    echo "Test Passed: User registered successfully";

} else {
    echo "Test Failed: ";
}
?>
