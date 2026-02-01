@include('adminheader')
<div class="container">
    <form action="{{route('event.update', $event->_id)}}" method="POST" enctype="multipart/form-data">
        {{ csrf_field() }}
        @method('put')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="" class="form-label">Event Name</label>
                <input type="text" class="form-control" value="{{$event->event_name}}" name="event_name" placeholder="Enter Event Name" />
                <span class="text-danger">@error('event_name') {{$message}} @enderror</span>
            </div>
            <div class="col-md-6 mb-3">
                <label for="" class="form-label">Event Pic</label>
                <input type="file" class="form-control" name="event_pic" />
                <span class="text-danger">@error('event_pic') {{$message}} @enderror</span>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="" class="form-label">Event Category</label>
                <select name="category" class="form-control">
                    @foreach ($categorys as $item)
                        <option value="{{$item->category_name}}">{{$item->category_name}}</option>
                    @endforeach
                </select>
                <span class="text-danger">@error('category') {{$message}} @enderror</span>
            </div>
            <div class="col-md-6 mb-3">
                <label for="" class="form-label">Event Date</label>
                <input type="date" class="form-control" value="{{$event->event_date}}" name="event_date" />
                <span class="text-danger">@error('event_date') {{$message}} @enderror</span>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="" class="form-label">Event Price</label>
                <input type="number" class="form-control" value="{{$event->price}}" name="price" />
                <span class="text-danger">@error('price') {{$message}} @enderror</span>
            </div>
            <div class="col-md-6 mb-3">
                <label for="" class="form-label">Event Discount</label>
                <input type="number" class="form-control" value="{{$event->discount}}" name="discount" />
                <span class="text-danger">@error('discount') {{$message}} @enderror</span>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="" class="form-label">Event Venue</label>
                <input type="text" class="form-control" value="{{$event->venue}}" name="venue" />
                <span class="text-danger">@error('venue') {{$message}} @enderror</span>
            </div>
            <div class="col-md-6 mb-3">
                <label for="" class="form-label">Event Artist</label>
                <input type="text" class="form-control" value="{{$event->artist}}" name="artist" />
                <span class="text-danger">@error('artist') {{$message}} @enderror</span>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="" class="form-label">Event Duration</label>
                <input type="time" class="form-control" value="{{$event->duration}}" name="duration" />
                <span class="text-danger">@error('duration') {{$message}} @enderror</span>
            </div>
            <div class="col-md-6 mb-3">
                <button type="submit" class="btn btn-primary mt-4">Update</button>
            </div>
        </div>
    </form>
</div>
@include('adminfooter')
