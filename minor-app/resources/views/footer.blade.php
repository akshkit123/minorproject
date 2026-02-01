<section id="subscribe">
    <div class="container wow fadeInUp">
        <div class="section-header">
            <h2>Any Questions? Get in Touch!</h2>
        </div>

        <form method="POST" action="#">
            <div class="form-row justify-content-center">
                <div class="col-auto">
                    <input type="text" class="form-control" placeholder="Enter your Email">
                </div>
                <div class="col-auto">
                    <button type="submit">Subscribe</button>
                </div>
            </div>
        </form>

    </div>
</section>


<!-- Modal Order Form -->
<div id="buy-ticket-modal" class="modal fade">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Buy Tickets</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="#">
                    <div class="form-group">
                        <input type="text" class="form-control" name="your-name" placeholder="Your Name">
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control" name="your-email" placeholder="Your Email">
                    </div>
                    <div class="form-group">
                        <select id="ticket-type" name="ticket-type" class="form-control">
                            <option value="">-- Select Your Ticket Type --</option>
                            <option value="standard-access">Standard Access</option>
                            <option value="pro-access">Pro Access</option>
                            <option value="premium-access">Premium Access</option>
                        </select>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn">Buy Now</button>
                    </div>
                </form>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

</section>

<!--==========================
    Contact Section
  ============================-->
@if(!Request::is('contact'))
<section id="contact" class="section-bg wow fadeInUp">

    <div class="container">

        <div class="section-header">
            <h2>Contact Us</h2>
            <p>Need any help, free to contact us.</p>
        </div>

        <div class="row contact-info">

            <div class="col-md-4">
                <div class="contact-address">
                    <i class="ion-ios-location-outline"></i>
                    <h3>Address</h3>
                    <address>Bandra East, Mumbai, Maharashtra 400051, India</address>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-phone">
                    <i class="ion-ios-telephone-outline"></i>
                    <h3>Phone Number</h3>
                    <p><a href="tel:+155895548855">+1 5589 55488 55</a></p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-email">
                    <i class="ion-ios-email-outline"></i>
                    <h3>Email</h3>
                    <p><a href="mailto:info@example.com">a7events@gmail.com</a></p>
                </div>
            </div>

        </div>

        <div class="form">
            <div id="sendmessage">Your message has been sent. Thank you!</div>
            <div id="errormessage"></div>
            <form action="{{ route('contact.submit') }}" method="post" role="form" class="contactForm">
                @csrf
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <input type="text" name="name" class="form-control" id="name" placeholder="Your Name"
                            data-rule="minlen:4" data-msg="Please enter at least 4 chars" />
                        <div class="validation"></div>
                    </div>
                    <div class="form-group col-md-6">
                        <input type="email" class="form-control" name="email" id="email"
                            placeholder="Your Email" data-rule="email" data-msg="Please enter a valid email" />
                        <div class="validation"></div>
                    </div>
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject"
                        data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                    <div class="validation"></div>
                </div>
                <div class="form-group">
                    <textarea class="form-control" name="message" rows="5" data-rule="required"
                        data-msg="Please write something for us" placeholder="Message"></textarea>
                    <div class="validation"></div>
                </div>
                <div class="text-center"><button type="submit">Send Message</button></div>
            </form>
        </div>

    </div>
</section><!-- #contact -->
@endif

</main>


<!--==========================
  Footer
============================-->
<footer id="footer">
    <div class="footer-top">
        <div class="container">
            <div class="row">

                <div class="col-lg-3 col-md-6 footer-info">
                    <img src="img/logo.png" alt="A7Events">
                    <p>At A7Events, we specialize in transforming your visions into extraordinary events. With a passion
                        for detail and a commitment to excellence, our team of dedicated professionals is here to make
                        your special occasions truly unforgettable.</p>
                </div>

                <div class="col-lg-3 col-md-6 footer-links">
                    <h4>Events</h4>
                    <ul>
                        <li><a href="#">Upcoming</a></li>
                    </ul>

                </div>

                <div class="col-lg-3 col-md-6 footer-links">
                    <h4>Useful Links</h4>
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ url('/about') }}">About us</a></li>
                        <li><a href="{{ url('/events') }}">Shows & Events</a></li>
                        <li><a href="{{ url('/events') }}">Buy Tickets</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 footer-contact">
                    <h4>Contact Us</h4>
                    <p class="text-light">
                        Bandra East, Mumbai, <br>
                        Maharashtra 400051, India<br>
                        <strong>Phone:</strong> +1 5589 55488 55<br>
                        <strong>Email:</strong> a7events@gmail.com<br>
                    </p>
                    <link rel="stylesheet"
                        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
                        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
                        crossorigin="anonymous" referrerpolicy="no-referrer" />
                    <div class="social-links">
                        <a href="https://www.facebook.com/allevents.in" class="facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/allevents.in/" class="instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="https://twitter.com/allevents_in" class="twitter-plus"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="linkedin"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <div class="container">
        <div class="copyright">
            &copy; Copyright <strong>A7Events</strong>. All Rights Reserved
        </div>
        <div class="credits">
            Designed by <a href="">Akki</a>
        </div>
    </div>
    <a href="#" class="back-to-top"><i class="fa fa-angle-up"></i></a>
</footer><!-- #footer -->


<!-- JavaScript Libraries -->
<script src="/lib/jquery/jquery.min.js"></script>
<script src="/lib/jquery/jquery-migrate.min.js"></script>
<script src="/lib/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/lib/easing/easing.min.js"></script>
<script src="/lib/superfish/hoverIntent.js"></script>
<script src="/lib/superfish/superfish.min.js"></script>
<script src="/lib/wow/wow.min.js"></script>
<script src="/lib/venobox/venobox.min.js"></script>
<script src="/lib/owlcarousel/owl.carousel.min.js"></script>

<!-- Contact Form JavaScript File -->
<script src="contactform/contactform.js"></script>

<!-- Template Main Javascript File -->
<script src="/js/main.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
</script>
</body>

</html>
