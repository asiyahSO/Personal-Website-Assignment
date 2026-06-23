<!DOCTYPE html>
<html>
    <head>
	    <meta charset = "UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Comment Form</title>
		<link rel="stylesheet" href="css/comment.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	</head>

<body style="background-image: linear-gradient(rgba(0,0,0,0.25), rgba(0,0,0,0.25)), url('image/star1.jpg');  background-size: cover;">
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


  <div class="comment-box">
    <h2>Leave a Comment</h2>
     <form action="comment.php">
       <input type="text" name="Name" placeholder="Name"><br>
	   <input type="text" name="emel" placeholder="Email Address"><br>
       <textarea name="comment" placeholder="Write your comment here..." ></textarea><br>
	   <button type="reset">Reset</button>
       <button type="submit">Submit</button>
     </form>
  </div>


</body>
</html>