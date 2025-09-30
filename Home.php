<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Barber shop</title>
    <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/solid.min.css"
   integrity="sha512-EHa6vH03/Ty92WahM0/tet1Qicl76zihDCkBnFhN3kFGQkC+mc86d7V+6y2ypiLbk3h0beZAGdUpzfMcb06cMg==" 
   crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

 <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Rye&display=swap" rel="stylesheet">
<style>
  body{
    font-family: "Rye", serif;
  font-weight: 400;
  font-style: normal;
  }
  .conact{
    background-color:#d6a354;
    border-radius: .5rem;
    color: white;
    font-size: 1.5rem;

}
nav{
  font-family: "Montserrat", sans-serif;
  font-optical-sizing: auto;
  font-weight: 846px;
}
.dropdown-menu {
  display: none;
}

.dropdown:hover .dropdown-menu {
  display: block;
}

#smart{
display: block;
text-align: center;
margin: auto;
background-color: #d6a354;
border: none;
}
.two{
  background-color: #ece7dc;
  height: 60vh;
  border-top: 2px solid #222d35;
}

.another{
  background-color: #222d35;
   height: 100vh;
   width: 100%;
   padding: 2rem;
   margin-top: -2rem;
  
}
.text{
   font-family: "Montserrat", sans-serif;
  font-optical-sizing: auto;
  font-weight: 846px;
}
.readmore{
  color: #d6a354;
  text-decoration: none;
}

.para{
  font-size: 1.5rem;
   font-family: "Montserrat", sans-serif;
}

.card-transform{
   transition: transform 0.2s ease-in-out;
}
.card-transform{
  transform: translateY(-5px);
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.cards{
  background-color: #d6a354;
  width: 25%;
  height: 12rem;
  border-radius: .6rem;
}
.another-card{
   background-color:#222d35;
  width: 50%;
  height: 12rem;
position: absolute;
margin-left: 1rem;
border-radius: .6rem;
padding: 1rem;

}

.lorem{
  font-family: "Montserrat", sans-serif;
  font-weight: bold;
  font-size: 1.3rem;
}
.img-2{
  margin-left: 6rem;
  background-color: white;
  border-radius: .3rem;
  width: 100%;
}
.img-2 img{
  width: 15rem;
}
</style>

</head>
  <body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><img src="./img//Pixels-logo-1.webp" alt="" srcset="" width="100"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 ">

        <li class="nav-item active">
          <a class="nav-link text-uppercase font-weight-bold" href="#" style="color: #d6a354;">Home</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link font-weight-bold" href="#" id="navbarDropdown" role="button">
        page
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item font-weight-bold" href="#">About Us</a></li>
            <li><a class="dropdown-item font-weight-bold" href="#">Team Manager</a></li>
            <li>
                <hr class="dropdown-divider"></li>
            <li><a class="dropdown-item font-weight-bold text-dark" href="#">Team Single</a></li>
            <li><a class="dropdown-item font-weight-bold text-dark" href="#">Testimonals</a></li>
            <li><a class="dropdown-item font-weight-bold text-dark" href="#">Pricing Table</a></li>
            <li><a class="dropdown-item font-weight-bold text-dark" href="#">Our Branches</a></li>
            <li><a class="dropdown-item font-weight-bold text-dark" href="#">Faqs</a></li>
             <li><a class="dropdown-item font-weight-bold text-dark" href="#">Timeline</a></li>
              <li><a class="dropdown-item font-weight-bold text-dark" href="#">Appointment</a></li>
               <li><a class="dropdown-item font-weight-bold text-dark" href="#">search</a></li>
                <li><a class="dropdown-item font-weight-bold text-dark" href="#">404 page</a></li>
                
          </ul>
        </li>


        <li class="nav-item dropdown">
          <a class="nav-link font-weight-bold text-dark" href="#" id="navbarDropdown" role="button">
        page
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item font-weight-bold text-dark" href="#">Services</a></li>
            <li><a class="dropdown-item  font-weight-bold text-dark" href="#">Services Single</a></li>
            <li>
                <hr class="dropdown-divider"></li>
          </ul>
        </li>


        <li class="nav-item dropdown">
          <a class="nav-link font-weight-bold text-dark" href="#">Portfolio</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link font-weight-bold text-dark" href="#" id="navbarDropdown" role="button">
      Blog
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item font-weight-bold text-dark" href="#">Blog Details/a></li>
            <li><a class="dropdown-item font-weight-bold text-dark" href="#">Blog Category</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item font-weight-bold text-dark" href="#">Blog Tags</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link font-weight-bold text-dark" href="#">Contact Us</a>
        </li>
      </ul>
       <button type="button" class="btn conact">Contact</button>
    </div>
  </div>
</nav>


<section>
  <div id="carouselExampleCaptions" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="./img//Barbar-2.webp" class="d-block w-100" alt="...">
      <div class="carousel-caption d-md-inline mb-0">
        <h5 style=" width:20rem; padding:.5rem;" id="smart">Smart Haircut For Mens</h5>
        <h1 class="text-white" style="font-size: 4rem;">A Smooth Barber</h1>
        <p class="text-white" style="font-size: 4rem;">Experience in Your Town</p>
        <button class="btn conact" >Contact Us</button>
      </div>
    </div>
    <div class="carousel-item">
      <img src="./img//barber3.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
       <h5 style="background-color: #d6a354; width:20rem; padding:.5rem;" >Smart Haircut For Mens</h5>
        <h1 class="text-white" style="font-size: 4rem;">Achieve a style of</h1>
        <p class="text-white" style="font-size: 4rem;">Your Dreams</p>
        <button class="btn conact" >Contact Us</button>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
</section>


<section class="two">
  <p class="text-center" style="color: #d6a354; padding:2rem">AFFORDABLE SERVICES</p>
  <h1 class="text-center">SERVICE WE PROVIDE</h1>
  <div class="row row-cols-1 row-cols-md-3 g-4">
  <div class="col">
    <div class="card mb-4 card-transform">
      <div>
        <span><i class="fa fa-child text-dark fa-2x"></i></span>
      </div>
      <div class="card-body">
        <h5 class="card-title">Moustache Trim</h5>
        <p class="card-text text-center para">
          Lorem Ipsum is simply dummy <br> text of the printing and <br> typesetting industry.
        </p>
 <p class="text-center"> <a style="color: #d6a354;" class="text-decoration-none" href="#">Read More <i class="fas-sloid fa-arrow fa-2" style="margin-left: .2rem;"> >  </i></a></p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card mb-4 card-transform">
   
      <div class="card-body">
        <h5 class="card-title">Beard Trim</h5>
        <p class="card-text text-center para">Lorem Ipsum is simply dummy <br> text of the printing and <br> typesetting industry.</p>
 <p class="text-center"> <a style="color: #d6a354;" class="text-decoration-none" href="#">Read More <i class="fas-sloid fa-arrow fa-2" style="margin-left: .2rem;"> >  </i></a></p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card mb-4 card-transform">
      <div class="card-body">
        <h5 class="card-title">Face Shave</h5>
        <p class="card-text text-center para">Lorem Ipsum is simply dummy <br> text of the printing and <br> typesetting industry.</p>
       <p class="text-center"> <a style="color: #d6a354;" class="text-decoration-none" href="#">Read More <i class="fas-sloid fa-arrow fa-2" style="margin-left: .2rem;"> >  </i></a></p>
      </div>
    </div>
  </div>
 
 
  <section class="another mb-8">
    <div class=" d-flex all-barber">
   <div class="barber-text"
    <p style="color: #d6a354; font-family: Montserrat, sans-serif; font-size:1rem;">ABOUT BARBER</p>
    <h3 style="color: gainsboro;">KEEP YOUR LOOK PERFECT</h3>
    <p style="color: #d6a354;">OUR STORY</p>
    
    <p  style="color: gainsboro; font-family: Montserrat, sans-serif; font-size:1rem;" class="lorem">Lorem Ipsum is simply dummy text of the printing and <br>
     typesetting industry.</p>

     <p  style="color: gainsboro;" class="lorem" >Lorem Ipsum is simply dummy text of the printing and <br>
      typesetting industry.Lorem Ipsum is simply dummy text of the <br>
       printing and typesetting</p>

       <div class="cards">
        <div class="another-card">
          <h3 style="color: white;">WE’RE BEST BARBERS & HAIR CUTTING  <br>
          SALON. THE RIGHT PLACE FOR YOUR HAIRS & <br> BEARDS</h3>
          <p class="text-white">Mike Bryan.</p>
          <span style="color: #d6a354;">CEO / Founder</span>
        </div>
       </div>
   </div>

   <div class="barber-img">
     <p style="color: #d6a354;">OPENING HOURS</p>
     <p style="color: white;">Mon – Satday 08.00am to 11.00pm</p>
     <p style="color: white;">Sunday 10.00am to 10.45p</p>

   <div class="img-2 d-flex">
      <img src="./img//Barbar-4.webp" alt="" srcset="" >
      <div class="text">
        <p  style="color: #d6a354; font-size:1.5rem; margin-left:1rem; margin-top:1rem; font-weight:bolder;">We Are Here To <br>
         Give You The Best</p>
        <div>
          <p class="text-center ">Haircut</p>
          <span  class="text-center d-block">Lorem Ipsum is simply <br>
           dummy text of the</span>
        </div>

        <div>
          <p  class="text-center">Shaving</p>
          <span  class="text-center d-block">Lorem Ipsum is simply <br> 
          dummy text of the</span>
        </div>
      </div>
    </div>
   </div>


   </div>
  </section>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/js/fontawesome.min.js"
 integrity="sha512-obFNtQ1JKCrxPBPLmYDUevlriATl5EhvwU3CFtdW/HKOkeAe0bbsyZfHO44/f1QyndrZJ464TQvrRP9ZjyXSSA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>  
</body>
</html>
</html>