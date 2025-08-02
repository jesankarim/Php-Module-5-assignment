<?php


$strings = ["Hello", "World", "PHP", "Programming"];


function countVowels($str) {
    $vowels = array('a', 'e', 'i', 'o', 'u');
    $count = 0;
    foreach (str_split(strtolower($str)) as $char) {
        if (in_array($char, $vowels)) {
            $count++;
        }
    }
    return $count;
}


foreach ($strings as $str) {
   
    $vowelCount = countVowels($str);

    
    $reversedStr = strrev($str);

   
    echo "Original String: $str, Vowel Count: $vowelCount, Reversed String: $reversedStr\n";
}
?>
