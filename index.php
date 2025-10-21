<h1> For loop </h1>


<?php
/*==================================
     for loop
==================================*/



/* loop -----> jokhon Akta kaj/design barbar/repetedly dekhate/use korte hoy, tokhon barbar aki design/kaj na likhe akta design akbar korey barbar use korar jonno 'loop' use kora hoy.
akhane shodo 'loop' k bole diley chole j, ami koto bar ae design ta dekhate chai.



// 'for loop' syntex / structure


 for ( variable (ex: $count =1 ); condition/ loop ta kotobar cholbe ( ex: $count <= 5 ) ; $count++ ) {
 
    loop body / loop ta protibar kon kajta run/show korbe ( ex: echo " Hello $count <br>" );
 }




Note: 'for loop' --> shobchey beshi use hoy, as it is easy to use. ata dhara akshatey perentthesis () er vitore- 'variable', 'condtion' and 'post-increment operator($count++)' likha jai, ja onno loop golote alada likhte hoy.

*/

//example-1

$count = 1;

for ( $count = 1; $count <= 10; $count += 3 ) {

   echo "Masud Rana $count <br>";
} 


//Note: $count += 3; // এখানে 👉 $count += 3; কে বলে “post-increment operator” (পোস্ট ইনক্রিমেন্ট অপারেটর)। এর কাজ হলো: প্রথমে $count ভেরিয়েবলের বর্তমান মান ব্যবহার করে, তারপর মানটিকে 3 বাড়িয়ে ফেলে (increment করে)।

?>


<!--==== Practice with html ===== -->

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>for loop</title>
</head>
<body>

   <ul>
      <?php

      for ( $user_count = 1; $user_count <= 50; $user_count++ ) {
         ?>

         <li> User <?php echo $user_count ?> </li>

      <?php
      }
      ?>
      
   </ul>
   
</body>
</html>