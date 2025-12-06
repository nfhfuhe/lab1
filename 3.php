<?php 
$x = 12;
switch ($x) {
    case 2:      
        echo "28 дней";
        break;
    case 4: case 6: case 9: case 11:
        echo "30 дней ";
        break;
    case 1: case 3:  case 5: case 8: case 10: case 12:
        echo "31 день ";
        break;
}