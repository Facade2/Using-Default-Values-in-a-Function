<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Sticky Text Inputs</title>
</head>
<body>
<?php  // Script 10.3 - sticky2.php 
/* This script defines and calls a function that creates a sticky text input. */
ini_set('display_errors', 1);//let me learn from my mistakes
error_reporting(E_ALL); //show me all the possible problems!


// This function makes a sticky text input.
// This function requires two arguments be passed to it.
// a third argument is optional (it has a set default value). 
function make_text_input($name, $label, $size = 20) {
	
	// Begin a paragraph and a label:
	print '<p><label>' . $label . ': ';
	
	//begin a paragraph and a label:
	print '<input type ="text" "name"'. $name. '"size "'. $size. '" ';
	
	//add the balue
	if (isset($_POST[$name])) {
		print ' value = "' . htmlspecialchars($_POST[$name]) . '"';
	}
	
	// Complete the input, the label and the paragraph:
	print '></label></p>';

} // End of make_text_input() function.

// Make the form:
print '<form action="" method="post">';

// Create some text inputs:
make_text_input('first_name', 'First Name');
make_text_input('last_name', 'Last Name', 30);
make_text_input('email', 'Email Address', 50);

print '<input type="submit" name="submit" value="Register!"></form>';

?>	
</body>
</html>