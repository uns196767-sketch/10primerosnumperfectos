<?php
function doble($n) {
    $r = ''; $lleva = 0;
    for ($i = strlen($n) - 1; $i >= 0; $i--) {
        $d = $n[$i] * 2 + $lleva;
        $r = ($d % 10) . $r;
        $lleva = intdiv($d, 10);
    }
    return $lleva ? $lleva . $r : $r;
}

$exponentes = [2, 3, 5, 7, 13, 17, 19, 31, 61, 89];
$perfectos = [];
foreach ($exponentes as $p) {
    $m = '1';
    for ($i = 0; $i < $p; $i++) $m = doble($m);   // 2^p
    $m[strlen($m) - 1] = $m[strlen($m) - 1] - 1;  // 2^p - 1
    for ($i = 1; $i < $p; $i++) $m = doble($m);   // * 2^(p-1)
    $perfectos[] = $m;
}
?>
<h1>Los 10 primeros números perfectos</h1>
<ol>
<?php foreach ($perfectos as $n) echo "<li>$n</li>"; ?>
</ol>
