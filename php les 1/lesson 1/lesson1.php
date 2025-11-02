<?php

// $interger = 10;
// $float = 10.5;
// $boolean = true;
// $arr = [1, true, 'string', 10.5];
// $null = null;
// // $number = $number + 10;

// // $str = "Hello, World! $number";
// // $str2 = 'Hello, World! ';

// // echo $str . $str2;
// // echo "$str $str2";

// // for arrays, use print_r

// print_r($arr); 

/* var_dump gives more detailed information about the variable  */
// var_dump($number);
// var_dump($arr);

/* line break */

// echo PHP_EOL;

/* functions  */

// function hello(){
//     return 60; // return give a value, echo just prints
// }

// $number = 10;
// $res = hello() + $number;
// echo $res;


// function hello($int){ // parameter, which is a variable that holds the value passed to the function

//     return 60 + $int; // return give a value, echo just prints
// }


// echo hello(55); // argument, which is the actual value passed to the function

// ucfirst("hello world!"); // makes first letter uppercase
// strtolower("HELLO WORLD!"); // makes all letters lowercase
// strtoupper("hello world!"); // makes all letters uppercase
// strlen("hello world!"); // returns the length of the string

// $str = "  Hello World! 100 ";


// $res = str_replace("World", " ", $str); // replaces all occurrences of a search string with a replacement string
// echo $res;

// trim($str); // removes whitespace from both ends of a string
// ltrim($str); // removes whitespace from the beginning of a string
// rtrim($str); // removes whitespace from the end of a string

/* Arrays */
// $arr = [1, 2, 3, 4, 5];

// array_push($arr, 6); // adds one or more elements to the end of an array
// array_pop($arr); // removes the last element from an array
// array_shift($arr); // removes the first element from an array
// array_unshift($arr, 0); // adds one or more elements to the beginning of an array
// sort($arr); // sorts an array in ascending order
// rsort($arr); // sorts an array in descending order
// print_r($arr);

//  $arr = [
//     'name' => 'John',
//     'age' => 30,
//     'city' => 'New York'
// ];

// $arr['name'] = 'Jane'; // changes the value of the 'name' key
// $arr['country'] = 'USA'; // adds a new key-value pair to the array
// $arr[''] = True; // changes the value of the 'age' key

// print_r($arr['name']); // prints the value of the 'name' key


/* if statements */

// $number = 10;
// $res = "";
// if($number > 5){
//     $res = "Number is greater than 5";
// } elseif($number == 5){
//     $res = "Number is equal to 5";
// } else {
//     $res = "Number is less than 5";
// }

// echo $res;


$arr = [1, 2, 3, 4, 5];

// foreach ($arr as $value) {
//     echo $value . PHP_EOL;
// }

foreach ($arr as $key => $value) {
    echo "Key: " . $key . " - Value: ";
    echo $value . PHP_EOL;
}

// die(); stops the execution of the script


