<!DOCTYPE html>
<html lang="id">
    <head>
         <meta charst="UTF-8">
         <meta name="viewport" content="width=device-width,initial-scale=1.0">
         <title>Navbar simple</title>
         <style>
            /*reset*/
            *{
                margin: 0;
                padding: 0;
                box-sizing:border-box;
            }
            .card {
               width:200px;   
               border: 1px solid #ccc;
               overflow:hidden;
               margin: 0;
               box-shadow: 2px 2px 8px rgb(0,0,0,0,1);
               text-align: center; /* ini memastikan teks tetap di tengah */
               background: white;  /*ubah teks jadi putih*/
               
            }
               

            body{
                font-family:arial,sans-serif;
                background-color: #e2da08ff;
            }

            .btn {
                display: inline-block;
                padding: 8px 16px;
                background-color: #ed62ef;
                color: white;
                border-radius: 6px;
                text-decoration: none;
                font-weight: bold;
                transition: 0.2s;
            }
            .btn:hover{
                background-color: black;
            }

            /*Navbar*/

            nav{
                background-color:#222;
                display:flex;
                justify-content:space-between;
                align-items:center;
                padding:10px 20px;
            }
            .logo{
                color:white;
                font-size:20px;
                font-weight: bold;
                text-decoration: none;
            }

            .nav-links a{
                color: white;
                text-decoration: none;
                margin-left: 20px;
                font-size: 16px;
                transition: color 0.3s;
            }

            .nav-links a:hover {
               color: #00bcd4;

            }

            .menu-container {
                display: flex;
                gap: 20px;   /* jarak antara card */
                justify-content: center; /* ager berada di tengah*/
                flex-wrap: wrap; /*supaya turun ke bawah kalau layar sempit */
            }

            </style>
            </head>
            <body>

            <nav>
                <a href="#"class="logo">
                    <img src="img/cappucino.png"width="50">
        </a>
        <div class="nav-links">
            <a href="#home">Home</a>
            <a herf="#about">About</a>
            <a herf="#service">Service</a>
            <a herf="#contact">Contace</a>
        </div>
        </nav>
        <div class="container">
            <div cladd="row mt-3">
                <div class="col">
                    <h1>All Menu</h1>
            
        </div>
        </div>
        <div class="row">
            <div class="col-md-4"></div>
        </div>
        <div class="menu-container" >
           
        <div class="card">
            <img src="img/es Teh.png"
            class="card-img-top" width="80">
                <h3>American Favorite</h3>
                <p>teh nya di petik dari pucuk teh</p>
                <h3>Rp.10.000</h3>
                <a href="#"class="btn">BUY</a>
        </div>
        <div class="card">
            <img src="img/steak_daging.jpg"
            class="card-img-top" width="150">
              <h3>steak-daging</h3>
              <p>daging yg empuk dan juicy </P>
              <h3>Rp.30.000</h3>
              <a href="#" class="btn">BUY</a>
              </div>
        <div class="card">
            <img src="img/ci.jpg"
            class="card-img-top" width="130">
              <h3>seblak</h3>
              <p>Seblak pedas gurih toping banyak</P>
              <h3>Rp.15.000</h3>
              <a href="#" class="btn">BUY</a>
        </div>
        <div class="card">
            <img src="img/lol.jpg"
            class="card-img-top" width="150">
              <h3>Ayam bakar</h3>
              <p>Ayam yang juecy dan enak</P>
              <h3>Rp.60.000</h3>
              <a href="#" class="btn">BUY</a>
        </div>
        <div class="card">
            <img src="img/sate ayam.jpg"
            class="card-img-top" width="150">
              <h3>sate ayam</h3>
              <p>sate yg enak dan daging yg lembut</P>
              <h3>Rp.20.000</h3>
              <a href="#" class="btn">BUY</a>
        </div>
        <div class="card">
            <img src="img/ayam richisss.jpg"
            class="card-img-top" width="150">
              <h3>ayam richisss</h3>
              <p> daging yg lembut dan juici </P>
              <h3>Rp.25.000</h3>
              <a href="#" class="btn">BUY</a>
        </div>
        <div class="card">
            <img src="img/cappucino.png"
            class="card-img-top" width="88">
              <h3>cappucino</h3>
              <p>es kopi yg menyegarkan </P>
              <h3>Rp.15.000</h3>
              <a href="#" class="btn">BUY</a>
        </div>
        <div class="card">
            <img src="img/tem.jpg"
            class="card-img-top" width="160">
              <h3>Pepes ikan Guramih 1kg</h3>
              <p>Gurih Dagingnyan lembut</P>
              <h3>Rp.75.000</h3>
              <a href="#" class="btn">BUY</a>
        </div>
        <div class="card">
            <img src="img/kon.jpg"
            class="card-img-top" width="100">
              <h3>Es Coconat</h3>
              <p>Menyegarkan di cuaca panass dan ampuh menghilankan haus</P>
              <h3>Rp.10.000</h3>
              <a href="#" class="btn">BUY</a>
        </div>
        <div class="card">
            <img src="img/su.jpg"
            class="card-img-top" width="100">
              <h3>Es Durian</h3>
              <p>Menyegarkan di cuaca panass dan ampuh menghilankan haus</P>
              <h3>Rp.15.000</h3>
              <a href="#" class="btn">BUY</a>
        </div>
        <div class="card">
            <img src="img/ai.jpg"
            class="card-img-top" width="100">
              <h3>Es Krim</h3>
              <p>Es yg enak dengan toping buah</P>
              <h3>Rp.15.000</h3>
              <a href="#" class="btn">BUY</a>

        </div>
        <div class="card">
            <img src="img/ti.jpg"
            class="card-img-top" width="100">
              <h3>Ramen</h3>
              <p>Mi yang kenyal dan kuah yg penuh rempah</P>
              <h3>Rp.25.000</h3>
              <a href="#" class="btn">BUY</a>
        </div>
        <div class="card">
            <img src="img/qi.jpg"
            class="card-img-top" width="100">
              <h3>Miayam</h3>
              <p>Mi dan ayam yg enak cocok di makan pas cuaca dingin</P>
              <h3>Rp.15.000</h3>
              <a href="#" class="btn">BUY</a>

        </div>
        <div class="card">
            <img src="img/di.jpg"
            class="card-img-top" width="100">
              <h3>Lumpia</h3>
              <p>Lumpia yg kranci dengan idi ayam</P>
              <h3>Rp.5.000</h3>
              <a href="#" class="btn">BUY</a>
        </div>
        <div class="card">
            <img src="img/xi.jpg"
            class="card-img-top" width="100">
              <h3>Cromboloni</h3>
              <p>Enak craunci dan lumer</P>
              <h3>Rp.15.000</h3>
              <a href="#" class="btn">BUY</a>
        </div>
        </body>
        </html>

                

            
        


















































































































        

