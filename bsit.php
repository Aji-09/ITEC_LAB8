<div class="header" id="myHeader">
<h1 style="position: sticky; font-size: 2.5ch; margin-top: 0.30ch; color: hsl(28, 90%, 60%)">BSIT 1-1</h1>
<link rel="stylesheet" href="style.css">
</div>
<?php
// API URL
$url = "it.json";

// Get the data
$data = file_get_contents($url);

// Decode the JSON data
$bsit = json_decode($data);

$a = 0;
foreach ($bsit as $it) {
	$a = $a + 1;
	echo "#: " . $a . "<br>";
	echo "Student Number: " . $it->student_number . "<br>";
	echo "First Name: " . $it->first_name . "<br>";
	echo "Middle Name: " . $it->middle_name . "<br>";
	echo "Last Name: " . $it->last_name . "<br><br>";
	echo "Icon: <img src='" . $it->upload . "' width='100' height='100'><br><br><hr>";
}
?>
<style>
	body {
		font-family: sans-serif;
	}
	.header {
		
			
  position: sticky;
  top: 0;
  height: 10vh;
  padding: 10px 16px;
  background: hsl(0, 0%, 18%);
  
  border-bottom: 2px solid hsl(28, 90%, 60%);
}
</style>