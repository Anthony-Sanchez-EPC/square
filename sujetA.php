<?php
//o - |
function sujetA($x, $y) {

     for($ligne=0; $ligne<$x; $ligne++) 
        {
        for($colone=0; $colone<$y; $colone++)
        {
            echo "-";
        }
        for($colone=-1; $colone<y; $colone--)
        {
            echo "o";
        }
        {
        echo "\n";
        }
    } 
}
echo sujetA(5, 5)
?>