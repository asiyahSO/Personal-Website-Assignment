<!DOCTYPE html>
<html>

   <head>
	    <meta charset = "UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>BMI Calculator</title>
		<link rel="stylesheet" href="css/calculation.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<script src="js/calculation.js" defer></script>
	</head>

<body class="calculation" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.3)), url('image/star1.jpg'); background-size: cover;">
  
 <div class="banner">
	   <div class="navbar">
			<ul>
			    <li><a href="index1.php">Home</a></li>
				<li><a href="photo_gallery.php">Photo Gallery</a></li>
				<li><a href="myself.php">About Me</a></li>
				<li><a href="education.php">My Education</a></li>
				<li><a href="passion.php">Passion</a></li>
				<li><a href="calculation.php">BMI Calculator</a></li>
				<li><a href="comment.php">Comment</a></li>
			</ul>
	   </div>
 
  <div class="container">
    <h1>BMI Calculator</h1>
	
	<form class="calculator">
	  <div>
	    <label for="weight">Weight (kg)</label>
		<input type="number" id="weight" min="0" step="0.01" value="0"/>
	  </div>
	  
	  <div>
	    <label for="height">Height (cm)</label>
		<input type="number" id="height" min="0" step="0.01" value="0"/>
	  </div>
	  
	  <div>
	    <button type="reset">Reset</button>
        <button type="submit">Calculate</button>
	  </div>
	</form>
	
	<section class="output">
	  <h3>Your BMI is</h3>
	  <p id="bmi">0</p>
	  <p id="desc">N/A</p>
	</section> 
	
	<section class="bmi-scale">
	   <div style="--color: var(--underweight)">
	    <h4>Underweight</h4>
		<p>&lt; 18.5</p>
	   </div>
	   
	   <div style="--color: var(--normal)">
	    <h4>Normal</h4>
		<p>18.5 - 24.9</p>
	   </div>
	   
	   <div style="--color: var(--overweight)">
	    <h4>Overweight</h4>
		<p>25.0 - 29.9</p>
	   </div>
	   
	   <div style="--color: var(--obese)">
	    <h4>Obese</h4>
		<p>&#8805 30.0</p>
	   </div>
	   
	</section>
	</div>

</body>
</html>