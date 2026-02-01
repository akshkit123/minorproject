<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>A7EVENTS</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicons -->
    <link href="/img/logo1.png" rel="icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Raleway:300,400,500,700,800"
        rel="stylesheet">

    <!-- Bootstrap CSS File -->
    <link href="/lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Libraries CSS Files -->
    <link href="/lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="/lib/animate/animate.min.css" rel="stylesheet">
    <link href="/lib/venobox/venobox.css" rel="stylesheet">
    <link href="/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" type="text/css" href="assets/css1/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="assets/css1/font-awesome.css">

    <link rel="stylesheet" type="text/css" href="assets/css1/owl-carousel.css">

    <link rel="stylesheet" href="/assets/css1/tooplate-artxibition.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" integrity="sha512-dPXYcDub/aeb08c63jRq/k6GaKccl256JQy/AnOq7CAnEZ9FzSL9wSbcZkMp4R26vBsMLFYH4kQ67/bbV8XaCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  
    <!--

        


  <!-- Main Stylesheet File -->
    <link href="/css/style.css" rel="stylesheet">

    <!-- =======================================================
    Theme Name: TheEvent
    Theme URL: https://bootstrapmade.com/theevent-conference-event-bootstrap-template/
    Author: BootstrapMade.com
    License: https://bootstrapmade.com/license/
  ======================================================= -->
</head>

<body>

    <!--==========================
    Header
  ============================-->
    <header id="header">
        <div class="container">

            <div id="logo" class="pull-left">
                <!-- Uncomment below if you prefer to use a text logo -->
                <!-- <h1><a href="#main">C<span>o</span>nf</a></h1>-->
                <a href="#intro" class="scrollto"><img src="/img/logo.png" alt="" title=""></a>
            </div>
            
            <nav id="nav-menu-container">
                <ul class="nav-menu">
                    
                    <li class="menu"><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/about') }}">About Us</a></li>
                    <li><a href="{{ url('/events') }}">Shows & Events</a></li>
                    <li><a href="{{ url('/contact#contact') }}">Contact Us Now!</a></li>
                    <li class="buy-tickets"><a href="{{ url('/events') }}">Buy Tickets</a></li>
                    <li><div id="search">
                        <form action="{{ url('/search') }}" method="POST">
                            @csrf
                        <button type="submit"></button>
                        <input type="search" placeholder="Search.." name="search">
                        
                    </form>
                    
                    </div></li>

                    @if (session()->has('user'))
                    <li class="buy-tickets"><a href="{{ url('/logout') }}"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>

                    
              @else
              <li class="buy-tickets"><a href="{{ url('/login') }}"><i class="fa-solid fa-right-to-bracket"></i> Login</a></li>

              @endif
                    
                    
                </ul>

            </nav><!-- #nav-menu-container -->
        </div>
    </header><!-- #header -->

    <!--==========================
    Intro Section
  ============================-->
    <section id="intro">
        <div class="intro-container wow fadeIn">
            
            <h1 class="mb-3 pb-0">The Great<br><span>Concert</span> Ft. Coldplay</h1>
            <p class="mb-5 pb-0 introp">Sat 18 Jan 2025 , D. Y. Patil Stadium:Navi Mumbai</p>
            <a href="https://www.youtube.com/watch?v=bvqoa-qoMno" class="venobox play-btn mb-4" data-vbtype="video"
                data-autoplay="true"></a>
            <a href="{{ url('/events') }}" class="about-btn scrollto">About The Event</a>
        </div>
    </section>

    
