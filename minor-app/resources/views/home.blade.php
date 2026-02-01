@include('header')
<!-- *** Map ***-->

<div >
<img src="/img/book.png" height="300px" width="100%" alt="">
</div>
<div class="coming-events">
<div class="container my-5">
    <h1>
        EVENT CATEGORY 
    </h1>
    
    <hr > 
    <div class="row">
        @foreach ($cats as $item)
        <div class="col-lg-4">
            <div class="card mt-4" style="width: 20rem; margin-left:15px ">
                <a href=""><img  src="{{$item->category_pic}}" class="card-img-top" alt=""></a>
                <div class="card-body">
                    <center>
                  <h5 class="text-light">{{$item->category_name}}</h5>
                  <a href="/bycat/{{$item->category_name}}" class="btn btn-outline-secondary">Show More</a>
                </center>
                </div>
              </div>
        </div>
        @endforeach
    </div>
    </div>
   
</div>

<div class="container my-5">

    <h1>Explore Events</h1>
    <hr>
    <div class="shows-events-tabs">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="row" id="tabs">
                        <div class="col-lg-12" id="exp1">
                            <div class="heading-tabs">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="category text-center font-weight-bolder">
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
                        <div class="col-lg-12">
                            <section class='tabs-content'>
                                <article id='tabs-1'>
                                    <div class="row">
                                    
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
                                                
                                                <div class="col-lg-12">
                                                    <div class="pagination">
                                                        
                                                        <ul>
                                                            {{-- <li><a href="#">Prev</a></li>
                                                            <li><a href="#">1</a></li>
                                                            <li class="active"><a href="#">2</a></li>
                                                            <li><a href="#">3</a></li> --}}
                                                            <li>{{$booking->links()}}</li>
                                                        </ul>
                                                    </div>
                                                </div>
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