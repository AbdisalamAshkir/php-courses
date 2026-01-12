<?php



// echo "hello world";


// variables
/* when you create variables in php you don't need to mention type of variables
 you just start $ this symbol and then assign values */

  // $x =3; // integer
   // echo $x;
 

//   $name = "Abdisalaam"; // string
//  $isStudenty = true;  // boolean
//  $name = "dhiinka";
//  echo $name;





//  echo $x;
//  echo $name;
//  echo $isStudenty;

// oparaters

// $h =3; 
//  $y =4;
//  echo $x + $y;





//  $g =6; 
//  $z =2;
//  echo $g - $z;

//  echo $g * $z;


// array

// $numbers=[1,4,6,90,7,9,20,60];

// rsort($numbers);
// print_r($numbers);

// $numbers=[1,2,3,4,5,6,7,8,9,10,3,4];
// // print_r($numbers);
// rsort($numbers);
// print_r($numbers);       






// print spisific index
// echo $numbers[1];

// count help you to get how many number you have
// echo count($numbers);


// add number in array
//echo array_push($numbers,85);
// array_push($numbers,120);
// print_r($numbers);


// remove array  last  number
// array_pop($numbers);

// add number  to array at the beginning 
// array_unshift($numbers,97);  

// remove number at the beginning
// array_shift($numbers);
// print all data in array
// print_r($numbers);

// array sort
// sort start small number to large number
// sort($numbers);
// print_r($numbers);

// start large number to small number
// rsort($numbers);
// print_r($numbers);

// adding two array 

// $largeNumbers=[50,60,70,80,90,100];
// $smallNumbers=[2,3,4,5,6,7,8,9,10];

// $addingArray=array_merge($largeNumbers,$smallNumbers)
// sort($addingArray);

// print_r($addingArray); 



// asosiatif array

// $Phone_numbers=[
//     "Abdisalaam" => "+ 252 619537579",
//     "Ashkir" => "+ 252 906198236"
// ];








// adding one data
// $Phone_numbers['Maryan']="+ 252 906127763";
// $Phone_numbers["abdi"]= "+ 252 613737373";

// print_r($Phone_numbers);
// print_r($Phone_numbers['Abdisalaam']);
// echo $phone_numbers["Abdisalaam"];

// Loops
// for loop
// foreach
// while loop

// for loop
// for($i=0; $i <= 10; $i++){
//     echo $i;
// }


// $LoopNumbers=[1,2,5,6,7,8,9,10,11,20];

// for($i=0 ; $i < count($LoopNumbers); $i++){
//     echo $LoopNumbers[$i];
// }




 /* if you see this error you have  remove = in consdition
Undefined array key 10 in C:\xampp\htdocs\Lesson1\index.php on line 105 */


// foreach 

// $foreachNumbers=[1,2,5,6,7,8,9,10,11,20];


// foreach($foreachNumbers as $number){
//     echo $number."<br>" ;
// //     // ."<br>" waxay naga saacidee inaan number kasta one line ku daabacno
//  }



// while loop

// $whileLoopNumbers=[1,2,5,6,7,8,9,10,11,20,40,50];

// $i=0;
// while($i < count($whileLoopNumbers)){
//     echo $whileLoopNumbers[$i]. '<br>';

//     $i++;
// }

// function

// function sum(){
//     echo 5+5;
// }

// sum();


// function sumtwo($num1,$num2){
//     echo $num1 + $num2;
// }

// sumtwo(89,10);

// function multible($num1,$num2){
//     echo  $num1 * $num2;


// }

// multible(5,6)


// function Students($name){
//     echo $name;
// }
// Students('ashkir');

// adding two strings
// $fullName1= "abdisalan" . "Ashkir";
// print($fullName1);

// get string length
// echo strlen('hello');


function convertLength($centimeters) {
    $meters = $centimeters / 100;
    $kilometers = $centimeters / 100000;

    echo "Length in centimeters: $centimeters cm\n";
    echo "Length in meters: $meters m\n";
    echo "Length in kilometers: $kilometers km\n";
}

convertLength(1000)








?>