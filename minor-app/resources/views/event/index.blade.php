@include('adminheader')
    <main>
        <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.min.css" rel="stylesheet">
        <link rel="stylesheet" href="/assets/scss/style.css">
        
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
        <a href="{{ route('event.create') }}" class="btn btn-outline-primary d-grid mb-2">Add Event</a>

        <div class="table-responsive">
            <table class="table table-striped 
                 table-borderless  align-middle">
                <thead class="table">
                    <caption>
                        Event
                    </caption>
                    <th scope="col">Sr No</th>
                    <th scope="col">Event</th>
                    <th scope="col">Event Pic</th>
                    <th scope="col">Event Category</th>
                    
                    <th scope="col">Event Date</th>
                    <th scope="col">Price</th>
                    <th scope="col">Discount</th>
                    <th scope="col">Venue</th>
                    <th scope="col">Artist</th>
                    <th scope="col">Duration</th>
                    <th scope="col">Operations</th>
                </thead>
                <tbody class="table-group-divider">
                    @foreach ($data as $item)

                    <tr class="table">
                        <td scope="row">{{$loop->index+1}}</td>
                        <td>{{$item->event_name}}</td>
                        @if (file_exists(public_path($item->event_pic)))
                       <td><img src="{{$item->event_pic}}" height="100" width="100" 
                        alt="/img/no_image.jpg"></td>
                        @else
                        <td><img src="/img/no_image.jpg" height="100" width="100" 
                            alt=""></td>
                        
                       @endif
                        <td>{{$item->category}}</td>
                        <td>{{$item->event_date}}</td>
                        <td>{{$item->price}}</td>
                        <td>{{$item->discount}}</td>
                        <td>{{$item->venue}}</td>
                        <td>{{$item->artist}}</td>
                        <td>{{$item->duration}}</td>
                       

                       <td>
                        <a href="{{route('event.edit',$item->_id)}}" class="btn btn-warning"> <i class="fa-regular fa-pen-to-square icon-edit"></i> </a>
                       <form onsubmit="confirmDelete(event)" action="{{route('event.destroy',$item->_id)}}" method="POST" >
                        @csrf
                        @method('delete')
                        <button type="submit"class="btn btn-danger"> <i class="fa-solid fa-trash icon-delete"></i> </button>
                    </form>
                    
                    </td>                       
                </tr>
                @endforeach
                   
                </tbody>
                <tfoot>

                </tfoot>
            </table>

            @if (Session::has('success'))
            <script>
            Swal.fire({
                icon: "success",
                title: "{{Session::get('success')}}",
                showConfirmButton: false,
                timer: 3000
              });
            </script>
            @endif
        
        </div>

       <script>
    function confirmDelete(event) {
        event.preventDefault();
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.submit(); // Submit the form after confirmation
            }
        });
        
     }
</script>
@include('adminfooter')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.all.min.js"></script>
</html>
