<!DOCTYPE html>
<html>
    <head>
	    <meta charset = "UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>About Me</title>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">		
	</head>
	
	 <body>
	 
	 <input type="checkbox" name="" id="check">
		 <div class="contain">
		    <label for="check">
			    <span class="fa fa-times" id="times"></span>
			    <span class="fa fa-bars" id="bars"></span>
			</label>
			
			<div class="box">menu</div>
			<nav>
			  <ol>
			    <li><a href="index1.php">Home</a></li>
				<li><a href="photo_gallery.php">Photo Gallery</a></li>
				<li><a href="myself.php">About Me</a></li>
				<li><a href="education.php">My Education</a></li>
				<li><a href="passion.php">Passion</a></li>
				<li><a href="calculation.php">BMI Calculator</a></li>
				<li><a href="comment.php">Comment</a></li>
			  </ol>
			</nav>
		 </div>
	 
        <section id="about-section">
            <div class="about-left">
                <img src="image/my1.jpg" alt="My Image"/>
            </div>

            <div class="about-right">
                <h1>About Me</h1>
                <p>Hi! My name is Sharifah Nur Ain Asiyah Binti Syed Omar. You can call me Asiyah. I am currently studying at UiTM Shah Alam. 
				I am a second-year student of the Bachelor of Computer Science (Hons.) in Multimedia Computing. 
				I love to learn new things especially related to Multimedia and also a person who loves challenges!
                </p>
                <div class="address">
                    <ul>
                        <li>
                            <span class="address-logo">
                                <i class="fa fa-paper-plane"></i>
                            </span>
                            <p>Address</p>
                            <span class="saprater">:</span>
                            <p>Lot 683, Kampung Paloh Pintu Geng, 15050, Kota Bharu, Kelantan</p>
                        </li>
                        <li>
                            <span class="address-logo">
                                <i class="fa fa-phone"></i>
                            </span>
                            <p>Phone No.</p>
                            <span class="saprater">:</span>
                            <p>011-27609621</p>
                        </li>
                        <li>
                            <span class="address-logo">
                                <i class="fa fa-envelope"></i>
                            </span>
                            <p>Email</p>
                            <span class="saprater">:</span>
                            <p>sharifahnurainasiyahsyedomar@gmail.com</p>
                        </li>
                    </ul>
                </div>
                <div class="expertise">
                    <h3 style="color: #fff;">Skills</h3>
                    <ul>
                        <li>
                            <p>Microsoft Office</p>
                        </li>
                        <li>
                            <p>Adobe Photoshop</p>
                        </li>
                        <li>
                            <p>HTML</p>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
    </body>
 <style>
            @import url('https://fonts.googleapis.com/css2?family=Oldenburg&display=swap');

            *{
                padding: 0;
                margin: 0;
                box-sizing: border-box;
                font-family: "Oldenburg", serif;
            }
			.contain{
	height: 100%;
	width: 250px;
	position: absolute;
	background: #161616;
	z-index: 1;
	transition: 0.5s ease;
	transform: translateX(-250px);
}
.contain .box{
	color: #fff;
	font-size: 30px;
	font-weight: bold;
	padding: 30px;
	text-transform: uppercase;
	text-align: center;
	letter-spacing: 3px;
	background: linear-gradient(90deg,orange,#0017BB );
}
ol{
	width: 100%;
	list-style: none;
}
ol li{
	display: block;
	width: 100%;
}
ol li a{
	color: #fbfdce;
	padding: 15px 10px;
	text-decoration: none;
	display: block;
	font-size: 20px;
	letter-spacing: 1px;
	position: relative;
	transition: 0.3s;
	overflow: hidden;
	text-transform: capitalize;
}
ol li:hover{
	background: #030303;
	color: #00A5DA;
	letter-spacing: 5px;
}
input{
	-webkit-appearance: none;
	visibility: hidden;
	display: none;
}
.contain span{
	position: absolute;
	right: -40px;
	top: 30px;
	font-size: 25px;
	border-radius: 3px;
	color: #fff;
	padding: 3px 8px;
	cursor: pointer;
	background: #000;
}
#bars{
	background: orange;
	font-size:40px;
}
#check:checked ~ .contain{
	transform: translateX(0);
}
#check:checked ~ .contain #bars{
	display: none;
}

#check:checked ~ section{
	transform: scale(1.2);
	filter: brightness(20%);
}
            #about-section {
                width: 100%;
                height: 100vh;
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 80px 10%;
				background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.4)), url('image/star1.jpg');
				background-size: cover;
            }
            .about-left img{
                width: 420px;
                height: 520px;
				border: 5px solid #fff;
				border-radius: 50%;
                transform: translateX(0px);
				transition: 1.1s all;
				cursor: pointer;
            }
			.about-left img:hover{
				box-shadow: 6px 6px 40px 10px #fff;
				transform: translate(-20px,20px);
			}
            .about-right {
                width: 58%;
				padding: 0px;
				
            }

            .about-right h1 {
                color: #e74d06;
                font-size: 37px;
                margin-bottom: 5px;
            }

            .about-right p {
                color: #fff;
                line-height: 26px;
                font-size: 15px;
            }

            .about-right .address {
                margin: 25px 0;
            }

            .about-right .address ul li {
                margin-bottom: 5px;
				display: flex;
                align-items: center;
            }

            .address .address-logo {
                margin-right: 15px;
                color: #e74d06;
            }

            .address .saprater {
                margin: 0 35px;
				color: #fff;
            }

            .about-right .expertise ul {
                width: 80%;
                display: flex;
				margin-left: 20px;
                align-items: center;
                justify-content: space-between;
				color: #e74d06;
            }

            .expertise h3 {
                margin-bottom: 10px;
            }


        </style>


	
</html>