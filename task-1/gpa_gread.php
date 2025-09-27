<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPA</title>
</head>
<body>
    <form method="post" >
        <input type="number"  name="marks"placeholder="Enter your number" required>
        <button type="submit" style="background-color: green;border:1px solid red; border: redius 5%;">Submit</button>
    </form>
    <?php
    
if(isset($_POST['marks'])){
    $marks = $_POST['marks']; 
    $grade = ""; 
     if($marks>=80){
       $grade = "A+";
        
     }elseif($marks>= 70){
        $grade = "A";
     }elseif($marks>= 60){
        $grade = "B";
     }elseif($marks>= 50){
        $grade = "C";
     }elseif($marks>= 40){
        $grade = "D";
     }else{
        $grade = "Faild";
     }
     echo"".$grade."";
    }

    ?>
</body>
</html>