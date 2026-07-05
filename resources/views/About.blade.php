@extends('layouts.app')

@section('content')

<div class="bg-dark text-white text-center py-5">
    <h1>About Us</h1>
    <p>Style, Elegance, and Quality in Every Product.</p>
</div>

<div class="container py-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <img src="https://images.openai.com/static-rsc-4/DJUE_E39l0yccJ-e6aDJYfZQFXAB_OgxrQYLTPGhYRFQEjXymkpOVSFl3LJIKLh6HKYvQ1_55vCGwGiw3Slc46Uz7Kf5EsTXoV2gN3MQpW50GGZlRKKEaRdsZhf4VFb-CVAcNKI4uGNS34Q9pYoBicNGUHxnQb7XwhiqG6cenamN8ujRTJw20CIbpA7uYbmx?purpose=fullsize" class="img-fluid rounded" alt="">
        </div>

        <div class="col-md-6">
            <h2>Our Story</h2>
            <p>
                Luxury Store was founded with a vision to provide premium fashion
                products with exceptional quality and elegant designs.
            </p>
        </div>
    </div>
</div>


<div class="container py-5">
    <div class="row text-center">
        <div class="col-md-4">
            <h3>⭐ Premium Quality</h3>
            <p>Only the finest products for our customers.</p>
        </div>

        <div class="col-md-4">
            <h3>🚚 Fast Delivery</h3>
            <p>Quick and reliable shipping services.</p>
        </div>

        <div class="col-md-4">
            <h3>💎 Luxury Experience</h3>
            <p>Elegant designs with world-class standards.</p>
        </div>
    </div>
</div>




<div class="container py-5">
    <h2 class="text-center mb-4">Our Team</h2>

    <div class="row">
        <div class="col-md-4 text-center">
            <img src="https://www.thoughtco.com/who-invented-facebook-1991791" class="rounded-circle mb-3" width="150">
            <h5>Founder</h5>
        </div>

        <div class="col-md-4 text-center">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT_joSrbylhZ5CjsvCcC8oEak6_s_F3vHqf4oyKkk09-NsYEB9yHttbA2-3&s=10" class="rounded-circle mb-3" width="150">
            <h5>Manager</h5>
        </div>

        <div class="col-md-4 text-center">
            <img src="https://www.vecteezy.com/free-photos/developer" class="rounded-circle mb-3" width="150">
            <h5>Designer</h5>
        </div>
    </div>
</div>


<div class="bg-dark text-white text-center py-5">
    <h2>Join Our Luxury Journey</h2>
    <a href="/shop" class="btn btn-light mt-3">Shop Now</a>
</div>

@endsection