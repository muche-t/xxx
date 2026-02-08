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

    .resturant {
     
    margin-top: 0px !important;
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
    left: 0;

    padding: 30px 0 0 20px; /* prevents footer from shrinking */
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
        <h1><span>restaurant</span> options</h1>
        <div class="resturant1">
            <div class="marcus">
            <div class="box1">
                <div class="marcus_img">
                    <img src="../../images/fine dining/marcus addiss/interior2.jpg" >
                </div>
                <div class="like">
                    <i class="fa fa-heart" ></i>
                </div>
                <div class="marcus_info">
                    <h3>Marcus Addis</h3>
                    <p>Marcus Addis is the flagship restaurant of world-renowned 
                        chef Marcus Samuelsson, located on the 47th floor of the Commercial Bank of Ethiopia’s
                         head office — the tallest building in East Africa <a href="marcus.php">details...</a></p>
                    <i class="fa fa-map-marker" > <p>Head Office Tower, 47th Floor,Ras Desta Damtew St,Addis Ababa, Ethiopia</p></i>     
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
                    <img src="../../images/fine dining/entoto/interior1.jpg" >
                </div>
                <div class="like">
                    <i class="fa fa-heart" ></i>
                </div>
                <div class="marcus_info">
                    <h3>Entoto Restaurant</h3>
                    <p>A more contemporary, fine-dining spot in Addis Ababa. Their philosophy emphasizes high-quality, seasonal, and locally-sourced ingredients, 
                        including free-range meats and organic produce.<a href="entoto.php">details...</a></p>
                    <i class="fa fa-map-marker" > <p>Addis Ababa (exact street address not clearly available, but it's within Addis)</p></i>     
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
                    <img src="../../images/fine dining/dashen/interior1.jpg" >
                </div>
                <div class="like">
                    <i class="fa fa-heart" ></i>
                </div>
                <div class="marcus_info">
                    <h3>Dashen Traditional Resturant</h3>
                    <p>One of the older traditional restaurants in Addis. Known for Ethiopian cuisine, homemade spices, tej (honey wine), areke, and live cultural music.<a href="dashen.php">details...</a></p>
                    <i class="fa fa-map-marker" > <p>Kasinches Aware Road, Addis Ababa.</p></i>     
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
                    <img src="../../images/casual/2000/interior1.jpg" >
                </div>
                <div class="like">
                    <i class="fa fa-heart" ></i>
                </div>
                <div class="marcus_info">
                    <h3>2000 Habesha Cultural Restaurant</h3>
                    <p>This is a well-known cultural 
                        restaurant in Addis Ababa that celebrates Ethiopian heritage. Expect traditional dishes such as injera, doro wat, tibs, kitfo, and vegetarian platters.<a href="2000.php">details...</a> </p>
                    <i class="fa fa-map-marker" > <p>Namibia Street, Bole (Bole Medhanialem), Addis Ababa.</p></i>     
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
                    <img src="../../images/casual/gusto/interior1.jpg" >
                </div>
                <div class="like">
                    <i class="fa fa-heart" ></i>
                </div>
                <div class="marcus_info">
                    <h3>Trattoria Gusto</h3>
                    <p>An Ethio-Italian restaurant in Addis Ababa. The menu includes classic Italian items (pasta, pizza, etc.) served in a cozy, relaxed fine-dining style.<a href="gusto.php">details...</a></p>
                    <i class="fa fa-map-marker" > <p>572 Guinea Conakry Street, Kirkos (Kazanchis area), Addis Ababa.</p></i>     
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
                    <img src="../../images/casual/mama's/interior1.jpg" >
                </div>
                <div class="like">
                    <i class="fa fa-heart" ></i>
                </div>
                <div class="marcus_info">
                    <h3>Mama's Kitchen</h3>
                    <p>A popular restaurant-lounge chain in Addis. It serves international and Ethiopian dishes, and several branches have live music, DJs, and a lounge-style atmosphere.<a href="mama.php">details...</a></p>
                    <i class="fa fa-map-marker" > <p>Main branch: Cameroon Street, Addis Ababa.</p> 
                  <p>Another branch: Bole Medhanialem, Addis Ababa.</p></i>     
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
                    <img src="../../images/fastfood/burger shack/food1.jpg" >
                </div>
                <div class="like">
                    <i class="fa fa-heart" ></i>
                </div>
                <div class="marcus_info">
                    <h3>Burger Shack</h3>
                    <p>A burger joint in Addis known for American-style burgers. According to a directory, it serves “American / Mexican Burgers.”<a href="burger.php">details...</a></p>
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
                    <p>Sishu is well regarded for its burgers, cheesesteaks, and a relatively simple, focused menu. It’s described as having a friendly, cozy atmosphere.<a href="sishu.php">details...</a></p>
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