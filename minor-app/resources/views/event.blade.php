@include('header')

<div class="container my-5">

    <h1>Select Event to Purchase Tickets</h1>
    <hr>
    <div class="shows-events-tabs">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="row" id="tabs">
                        <div class="col-lg-12" id="exp1">
                            <div class="heading-tabs">
                                <div class="row">
                                    <div class="col-lg-12 ">
                                        <div class="category text-center">
                                            <ul>
                                                <li><h6>Category:</h6></li>
                                                <li><a href="/events/category/Concert">Concert</a></li>
                                                <li><a href="/events/category/Stand-Up Comedy">StandUpComedy</a></li>
                                                <li><a href="/events/category/Garba Nights">Garba Nights</a></li>
                                                <li><a href="/events/category/Live dj">Live Dj</a></li>
                                                <li><a href="/events/category/Punjabi vibe">Punjabi vibes</a></li>
                                                <li><a href="/events/category/Sufi | Ghazal">Sufi | Ghazal</a></li>
                                                <li><a href="/events">Show All</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class="col-lg-12">
                            <section class='tabs-content'>
                                <article id='tabs-1'>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="heading"><h2>Upcoming</h2></div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="sidebar">
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="heading-sidebar">
                                                            <h4>Sort The Upcoming Shows & Events By:</h4>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-12">
                                                        <div class="category">
                                                            <h6>Category</h6>
                                                            <ul>
                                                                <li><a href="/events/category/Concert">Concert</a></li>
                                                <li><a href="/events/category/Stand-Up Comedy">StandUpComedy</a></li>
                                                <li><a href="/events/category/Garba Nights">Garba Nights</a></li>
                                                <li><a href="/events/category/Live dj">Live Dj</a></li>
                                                <li><a href="/events/category/Punjabi vibe">Punjabi vibes</a></li>
                                                <li><a href="/events/category/Sufi | Ghazal">Sufi | Ghazal</a></li>
                                                <li><a href="/events">Show All</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-9">
                                            <div class="row">
                                                @foreach ($booking as $item )
                                                   
                                                    <div class="col-lg-12">
                                                    <div class="event-item">
                                                        <div class="row">
                                                            <div class="col-lg-4">
                                                                <div class="left-content">
                                                                   
                                                                    <h4>{{$item->event_name}}</h4>
                                                                    <h3>{{$item->price}}</h3>

                                                                    <h4>{{$item->category}}</h4>
                                                                    <div class="main-dark-button"><a href="/detail/{{$item->_id}}">Discover More</a></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <div class="thumb">
                                                                    <img  class="card-img-top" height="300"  src="{{$item->event_pic}}" alt="Title">

                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <div class="right-content">
                                                                    <ul>
                                                                        <li>
                                                                            <i class="fa fa-clock-o"></i>
                                                                            <h6>{{$item->event_date}}</h6>
                                                                        </li>
                                                                        <li>
                                                                            <i class="fa fa-map-marker"></i>
                                                                            <span>{{$item->venue}}</span>
                                                                        </li>
                                                                        
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                                @endforeach
                                                
                                                
                                            </div>
                                        </div>
                                    </div>
                                </article>                            
                                
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@include('footer')