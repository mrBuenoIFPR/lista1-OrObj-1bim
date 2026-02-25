<?php

for($i=0; $i<3; $i++)
{
    $num[]= readline("Insira um número: ");
}

$minimo= min($num);

print "O menor número é $minimo\n";
