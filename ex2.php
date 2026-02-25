<?php

$total=0;
    do{
        $reais= (int) readline("Com quanto você pode contribuir? ");
        $total+=$reais;
    }while($reais !=0);

print "O total arrecadado foi de $total reais\n";