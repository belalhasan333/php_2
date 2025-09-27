<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data type</title>
</head>
<body>
    <?php 
     //variable
     $name = "Belal";
     $roll = 623340;
     $depertment = "CST";
     $isstudent= true;
     $point = 3.65;
     $address = null;

     var_dump( $name );
     echo "<br>";
     var_dump( $roll );
     echo "<br>";
     var_dump( $depertment );
     echo "<br>";
     var_dump( $isstudent );
     echo "<br>";
     var_dump( $point );
     echo "<br>";
     var_dump( $address );
     echo "<br>";
    

     //custing variable 
     $name = (int) $name;
     $roll =(string) $roll ;
     $depertment = (float) $depertment ;
     $isstudent= (int) $isstudent;
     $point = (string) $point ;
     $address = (bool) $address ;

     var_dump( $name );
     echo "<br>";
     var_dump( $roll );
     echo "<br>";
     var_dump( $depertment );
     echo "<br>";
     var_dump( $isstudent );
     echo "<br>";
     var_dump( $point );
     echo "<br>";
    ?>
</body>
</html>