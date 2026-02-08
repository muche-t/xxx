<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>restaurant review</title>
    <link rel="stylesheet" href="../../style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <style>
            section {
    margin: 0 !important;
    padding: 0 !important;
    height: auto !important;
}
.resturant {
    margin-top: 0px !important;
    padding-top: 150px !important;
}

   /* Force footer to bottom */
      html, body {
        height: 100%;
        margin: 0;
        padding: 0;
    }

    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh; /* ensures body takes full viewport height */
    }

    section {
        margin: 0 !important;
        padding: 0 !important;
    }

    .resturant1 {
     
    margin-top: 90px !important;
    padding-top: 150px !important;
    flex: 1;               /* expand to fill space */
    display: flex;
    flex-direction: column;
    justify-content: space-between; /* pushes content to top, footer to bottom */

 /* expand to fill remaining space above footer */
    }

    footer {
          width: 100%;
    position: relative;
    justify-content: space-around;
    justify-content: end;
    justify-content: end;
    justify-content: end;
    justify-content: end;
    justify-content: end;
    justify-content: end;
    top: 100px;
    bottom: 0;
   object-fit: cover;

    padding: 0; /* prevents footer from shrinking */
    }

       .resturant .casual_info{
     display: flex;
    align-items: center;
    justify-content: space-around;
    position: relative;
    
   }
   .resturant .casual_info p{
    margin-top: -90px;
        width: 650px;
    text-align: justify;
    position: relative;
    left: 123px;
    
    line-height: 22px;
   }
     .resturant .casual_info .casual_img img{
        margin-top: -20px;
    margin-right:0;
    width: 600px;
    position: relative;
    left: 90px;
     }

</style>

</head>
<body>
    <section>
     <nav>
            <div class="logo">
                <img src="../../images/logo.jpg" alt="logo">

            </div>
   <ul>
    <li><a href="../user_h.php">Home</a></li>

    <li class="dropdown">
        <a href="restaurant.php">restaurant </a>
        <ul class="dropdown-content">
            <li><a href="fastfood.php">Fast Food Corner</a></li>
            <li><a href="casual.php">Casual Dining</a></li>
            <li><a href="fine.php">Fine Dining</a></li>
        </ul>
    </li>

    <li><a href="../reviews.php">reviews</a></li>
    <li><a href="../about.php">About</a></li>
    <li><a href="../../login.php">Login</a></li>
</ul>
  <div class="icon">
        <div class="search_btn">
            <input type="text" placeholder="Search...">
            <button><i class="fa fa-search"></i></button>
        </div>

        <a href="../../login.php" class="logout">
            <i class="fa fa-sign-out"></i>
        </a>
    </div>

        </nav>
    </section>

        <div class="resturant" id="restaurant">
        <h1><span>Fast Food restaurant</span> options</h1>
          <div class="casual_info">
           
        <p>A fast-food restaurant is a quick-service eatery that focuses on preparing and serving food rapidly at affordable prices.
             These restaurants usually offer a limited menu of popular items like burgers, fries, sandwiches, and beverages, designed for convenience and speed. Customers typically order at a counter or drive-thru, and meals are ready within minutes. Fast-food restaurants 
            prioritize efficiency and accessibility, making them a popular choice for people looking for a quick, tasty, and budget-friendly meal
            </p>

             <div class="casual_img">
                <img src="../../images/fastfood/burger shack/food1.jpg" alt="">
            </div>
        </div>
        <div class="resturant1">
         <div class="marcus">
                <div class="box1">
                <div class="marcus_img">
                    <img src="../../images/fastfood/burger shack/food1.jpg" >
                </div>
                <div class="like">
                    <i class="fa fa-heart" ></i>
                </div>
                <div class="marcus_info">
                    <h3>Burger Shack</h3>
                    <p>A burger joint in Addis known for American-style burgers. According to a directory, it serves “American / Mexican Burgers.”</p>
                    <i class="fa fa-map-marker" > <p>Kidus Michael Building, 2nd Floor, Addis Ababa.</p></i>     
                </div>
                <div class="marcus_icon">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                       <i class="fa fa-star" ></i>
                </div>
            </div>
                <div class="box1">
                <div class="marcus_img">
                    <img src="../../images/fastfood/sishu/interior1.jpg" >
                </div>
                <div class="like">
                    <i class="fa fa-heart" ></i>
                </div>
                <div class="marcus_info">
                    <h3>sishu</h3>
                    <p>Sishu is well regarded for its burgers, cheesesteaks, and a relatively simple, focused menu. It’s described as having a friendly, cozy atmosphere.</p>
                    <i class="fa fa-map-marker" > <p>Sar Beyt and Kerra Worke’s Promise Building Complex, Addis Ababa.</p></i>     
                </div>
                <div class="marcus_icon">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                       <i class="fa fa-star" ></i>
                </div>
            </div>
          
         </div>
        </div>
        </div>
    <footer>
    <div class="footer">
        <div class="footer_tag">
            <h2>Quick Links</h2>
            <p>Home</p>
            <p>Restaurant</p>
            <p>Reviews</p>
            <P>About</P>
            <p>login</p>
            <p>logout</p>
            
        </div>
            <div class="footer_tag">
            <h2>Contact</h2>
            <p>+251-12-13-14-15</p>
            <p>+251-12-13-14-15</p>
            <p>+251-12-13-14-15</p>
            <P>sam123@gmail.com</P>
            <p>sam123@gmail.com</p>
            <p>sam123@gmail.com</p>   
        </div>
          <div class="footer_tag">
            <h2>Follow Us</h2>
            <i class="fa-brands fa-facebook"></i>
                         <i class="fa-brands fa-instagram"></i>
                           <i class="fa-brands fa-twitter"></i>
        </div>
        
    </div>
</footer>
</body>
</html>