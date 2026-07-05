@extends('layouts.app')

@section('content')


<div id="carouselExampleIndicators" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="{{asset('images/caro.png')}}" class="d-block w-100" alt="..." height="800px">
    </div>
    <div class="carousel-item">
       <img src="{{asset('images/caro2.png')}}" class="d-block w-100" alt="..." height="800px">
    </div>
    <div class="carousel-item">
       <img src="{{asset('images/caro3.png')}}" class="d-block w-100" alt="..." height="800px">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<br>


<div class="container text-center">
  <div class="row align-items-start">
    <div class="col">
      <div class="card" style="width: 18rem;">
  <img src="https://img.drz.lazcdn.com/static/pk/p/ff40f31b9e18f87fcd9d50c390429d8a.jpg_400x400q80.jpg_.avif" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Bat man shirt</h5>
    <p class="card-text">Real Boss By Rich ManBatman Printed T-Shirt and Trouser For Kids Baby Boys And Baby </p>
    <a href="#" class="btn btn-primary">Buy Now</a>
  </div>
</div>
    </div>
    <div class="col">
           <div class="card" style="width: 18rem;">
  <img src="https://img.drz.lazcdn.com/static/pk/p/ff40f31b9e18f87fcd9d50c390429d8a.jpg_400x400q80.jpg_.avif" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Bat man shirt</h5>
    <p class="card-text">Real Boss By Rich ManBatman Printed T-Shirt and Trouser For Kids Baby Boys And Baby </p>
    <a href="#" class="btn btn-primary">Buy Now</a>
  </div>  
</div>
    </div>
    <div class="col">
          <div class="card" style="width: 18rem;">
  <img src="https://img.drz.lazcdn.com/static/pk/p/ff40f31b9e18f87fcd9d50c390429d8a.jpg_400x400q80.jpg_.avif" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Bat man shirt</h5>
    <p class="card-text">Real Boss By Rich ManBatman Printed T-Shirt and Trouser For Kids Baby Boys And Baby </p>
    <a href="#" class="btn btn-primary">Buy Now</a>
  </div>
    </div>
  </div>
</div>
@endsection