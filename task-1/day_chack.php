<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>day chack</title>
</head>
<body>
    <?php 
     $day = "4";
     switch ($day) {
        case "1":
            echo"Today is Monday";
            break;
        ;
        case "2":
            echo"Today is Tuesday";
            break;
            case "3":
                echo "Today is Wednesday";
                break;
                case "4":
                    echo "Today is Thusday";
                    break;
                    case "5":
                        echo "Today is Friday";
                        break;
                        case "6":
                            echo "Today is Saturday";
                            break;
                            default:
                            echo "Enter a valid number";
     };
    ?>
</body>
</html>