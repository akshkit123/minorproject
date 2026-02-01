@include('adminheader')
<link rel="stylesheet" href="categorycreate.css">


    <div class="container">
        <form action="{{route('category.store')}}" method="POST" enctype="multipart/form-data">
            {{ csrf_field()}}
            <div class="mb-3">
                <label for="" class="form-label">Category name</label>
                <input type="text" class="form-control" name="category_name" id="" aria-describedby="helpId"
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
                    Add
                </button>

            </div>

        </form>
    </div>
@include('adminfooter')