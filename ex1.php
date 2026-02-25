<?php

$num = readline("Insira um número: ");

if($num == 0)
{
    print "Zero informado, tente novamente\n";
}else if($num > 0)
        {
            $num = $num * 2;
            print "O dobro do número informado é $num\n";
        }else if($num < 0 )
                {
                    $num = $num * 3;
                    print "O triplo do número informado é $num\n";
                }