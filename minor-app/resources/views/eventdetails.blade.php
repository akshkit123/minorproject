@include('header')
<div class="ticket-details-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-8" >
                <div class="left-image">
                    {{-- {{$item->category_pic}} --}}
                    <img src="{{$event->event_pic}}" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="right-content">
                    <h4>{{$event->event_name}}</h4>
                    {{-- <span>Category : {{$event->category}}</span> --}}
                    <span>Category : {{$event->category}} <br /> <br> Artist : {{$event->artist}}</span>
                    <ul>
                        <li><i class="fa fa-clock-o"></i> {{$event->event_date}}</li>
                        <li><i class="fa fa-map-marker"></i>{{$event->venue}}</li>
                    </ul>
                    <div class="quantity-content">
                        <div class="left-content">
                            <h6>Standard Ticket</h6>
                            <p>{{$event->price}}</p>
                        </div>
                        
                    </div>
                    <div class="total">
                        {{-- <h4>Total: $210.00</h4> --}}
                        <div class="main-dark-button"><a href="/addcart/{{$event->_id}}">Purchase Tickets</a></div>
                        @if (Session::has('success'))
                                <div class="alert alert-primary" role="alert">
                                        {{Session::get('success')}}
                                </div>
                                @endif
                    </div>
                    <div class="warn">
                        <p>*You Can Buy Only 10 Tickets For This Show</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('footer')