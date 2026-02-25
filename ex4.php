<?php

$pos=0;
$neg=0;

for($i=0; $i<10; $i++)
{
    $num= readline("Insira um número: ");
    if($num > 0)
    {
        $pos++;
    }else if($num < 0)
            {
                $neg++;
            }
}

print "Foram informados $pos positivos e $neg negativos\n";