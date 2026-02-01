@include('adminheader')



    <div class="container">
        <form action="{{route('category.update',$category->_id)}}" method="POST" enctype="multipart/form-data">
            {{ csrf_field()}}
            @method('put')
            <div class="mb-3">
                <label for="" class="form-label">Category name</label>
                <input value="{{$category->category_name}}" type="text" class="form-control" name="category_name" id="" aria-describedby="helpId"
                    placeholder="Enter Category Name" />
                    
                <span class="text-danger">
                    @error('category_name')
                        {{$message}}
                    @enderror
                </span>
                    
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Category name</label>
                <input type="file" class="form-control" name="category_pic" id="" aria-describedby="helpId"
                    placeholder="Enter Category Pic" />
                <span class="text-danger">
                    @error('category_pic')
                        {{$message}}
                    @enderror
                </span>
            </div>
            <div class="mb-3">

                <button type="submit" class="btn btn-primary">
                    Update
                </button>

            </div>

        </form>
    </div>
@include('adminfooter')