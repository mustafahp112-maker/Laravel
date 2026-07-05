@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Contact Us</h1>
        <p class="text-muted">
            We'd love to hear from you. Send us a message anytime.
        </p>
    </div>

    <div class="row g-4">

        <!-- Contact Form -->
        <div class="col-lg-7">

            <div class="card shadow border-0 rounded-4">
                <div class="card-body p-4">

                    <h3 class="mb-4">Send Message</h3>

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label>Name</label>
                                <input type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="Enter Name">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Email</label>
                                <input type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter Email">
                            </div>

                        </div>

                        <div class="mb-3">
                            <label>Subject</label>
                            <input type="text"
                                name="subject"
                                class="form-control"
                                placeholder="Subject">
                        </div>

                        <div class="mb-3">
                            <label>Message</label>
                            <textarea
                                class="form-control"
                                rows="6"
                                name="message"
                                placeholder="Write your message"></textarea>
                        </div>

                        <button class="btn btn-dark px-5">
                            Send Message
                        </button>

                    </form>

                </div>
            </div>

        </div>

        <!-- Contact Info -->
        <div class="col-lg-5">

            <div class="card shadow border-0 rounded-4 h-100">

                <div class="card-body p-4">

                    <h3 class="mb-4">Get In Touch</h3>

                    <div class="mb-4">

                        <h5>📍 Address</h5>

                        <p class="text-muted">
                            Karachi, Pakistan
                        </p>

                    </div>

                    <div class="mb-4">

                        <h5>📞 Phone</h5>

                        <p class="text-muted">
                            +92 300 1234567
                        </p>

                    </div>

                    <div class="mb-4">

                        <h5>📧 Email</h5>

                        <p class="text-muted">
                            info@yourwebsite.com
                        </p>

                    </div>

                    <div>

                        <h5>🕒 Opening Hours</h5>

                        <p class="text-muted">
                            Monday - Sunday <br>
                            11:00 AM - 11:00 PM
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.8021426416394!2d67.03102487515118!3d24.836439077944934!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33dc578155555%3A0x3ae3774540a5995b!2sAptech%20Computer%20Education!5e0!3m2!1sen!2s!4v1783274607500!5m2!1sen!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
@endsection