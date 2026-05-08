<?php

// $x = "hello"
// print_r($x)

//    $x = 5;
//    echo gettype($x)."<br>";
//    $y = 15.4;
//    echo gettype($y)."<br>";
//    $z = "hello";
//    echo gettype($z)."<br>";

   
    //   function diplayPHPVersion(){
    //        echo"this is php" . phpversion();
    //        echo "/n";
    //   }
    //   diplayPHPVersion();

    // function sum(){
    //     $value = 120+20;
    //     echo $value;
    // }
    // sum();



    // funtion maximum($x,$y){
    //     if($x>$y){
    //         return $x
    //     }else{
    //         return $y;
    //     }
    // }

    // $test = maximum(20,40);
    // echo $test;

    function pjestimi($n){
     if(($n%2)==0){
        return "$n eshte i pjestushem me 2";  
    }else{
        return "$n nuk eshte i pjestushem me 2";
    }

    }
    print_r(pjestimi(8));

    // $x = 5;
    // function localVariable(){
    //     $y = 10;
    //     echo $y;
    // }
    // localVariable();
    // echo $x;


    // $x = 5;
    // $y = 10;
    // function sum(){
    //     global $x,$y,$c;
    //     $c = $x +$y;
    // }
    // sum()
    // echo $c;

    // function callcounter(){
    //     static $count = 0;
    //     $count++;
    //     echo "The value of count varible is: $count <br>";
    // }
    // callCounter();
    // callCounter();
    // callCounter();

    // arrays
    
    $sport = array('Football','Handboll','BasketBall');
    // echo $sport[2];
    // $sport = ['Football','Handboll','BasketBall'];
    // echo end($sport);
    // echo count($sport);

    // for($i=0; $i<4; $i++){
    //     echo $sport[$i],"\n";
    // }

    // $len = count($sport);
    // for($i=0;$i<$len;$i++){
    //     echo $sport[$i], "\n";
    // }

    // $sport = array('Football','Handboll','BasketBall');
    // array_push($sport,"Rugby");
    // var_dump($sport);
    // echo "<br>";
    // array_pop($sport);
    // var_dump($sport);

    // echo "<br>";

    // array_unshift($sport, "Tennis");
    // var_dump($sport);

    // echo "<br>";

    // array_shift($sport);
    // var_dump($sport);

    $redbull = array('Sumer edition','Original Edition', 'Winter Edition');
    $output1 = array_slice($redbull,2);
    $output2 = array_slice($redbull,-2,1);
    $output3 = array_slice($redbull, 0,3);
    var_dump($output1,$output2,$output3);
?>