@include('adminheader')
<link rel="stylesheet" href="/assets/css/eventcreate.css">
<div class="container mt-4">
    <h2 class="mb-4 text-center">Add New Event</h2>
    <form action="{{ route('event.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="event_name" class="form-label">Event Name</label>
                <input type="text" class="form-control" name="event_name" id="event_name" 
                    value="{{ old('event_name') }}" placeholder="Enter Event Name" />
                <span class="text-danger">@error('event_name') {{ $message }} @enderror</span>
            </div>
            <div class="col-md-6">
                <label for="event_pic" class="form-label">Event Pic</label>
                <input type="file" class="form-control" name="event_pic" id="event_pic" />
                <span class="text-danger">@error('event_pic') {{ $message }} @enderror</span>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="category" class="form-label">Event Category</label>
                <select name="category" id="category" class="form-control">
                    @foreach ($categorys as $item)
                        <option value="{{ $item->category_name }}" 
                            {{ old('category') == $item->category_name ? 'selected' : '' }}>
                            {{ $item->category_name }}
                        </option>
                    @endforeach
                </select>
                <span class="text-danger">@error('category') {{ $message }} @enderror</span>
            </div>
            <div class="col-md-6">
                <label for="event_date" class="form-label">Event Date</label>
                <input type="date" class="form-control" name="event_date" id="event_date" 
                    value="{{ old('event_date') }}" />
                <span class="text-danger">@error('event_date') {{ $message }} @enderror</span>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="price" class="form-label">Event Price</label>
                <input type="number" class="form-control" name="price" id="price" 
                    value="{{ old('price') }}" />
                <span class="text-danger">@error('price') {{ $message }} @enderror</span>
            </div>
            <div class="col-md-6">
                <label for="discount" class="form-label">Event Discount</label>
                <input type="number" class="form-control" name="discount" id="discount" 
                    value="{{ old('discount') }}" />
                <span class="text-danger">@error('discount') {{ $message }} @enderror</span>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="venue" class="form-label">Event Venue</label>
                <input type="text" class="form-control" name="venue" id="venue" 
                    value="{{ old('venue') }}" />
                <span class="text-danger">@error('venue') {{ $message }} @enderror</span>
            </div>
            <div class="col-md-6">
                <label for="artist" class="form-label">Event Artist</label>
                <input type="text" class="form-control" name="artist" id="artist" 
                    value="{{ old('artist') }}" />
                <span class="text-danger">@error('artist') {{ $message }} @enderror</span>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="duration" class="form-label">Event Duration</label>
                <input type="time" class="form-control" name="duration" id="duration" 
                    value="{{ old('duration') }}" />
                <span class="text-danger">@error('duration') {{ $message }} @enderror</span>
            </div>
            <div class="col-md-6">
                <label for="event_desc" class="form-label">Event Description</label>
                <textarea name="event_desc" id="event_desc" class="form-control" 
                    cols="30" rows="1" placeholder="Enter Event Description">{{ old('event_desc') }}</textarea>
                <span class="text-danger">@error('event_desc') {{ $message }} @enderror</span>
            </div>
        </div>

        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Add Event</button>
        </div>
    </form>
</div>

@include('adminfooter')
