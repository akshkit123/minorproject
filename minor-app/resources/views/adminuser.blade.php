@include('adminheader')

<div class="container m-0">
    <h1>Users</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Sr No</th>
                <th>Full name</th>
                <th>Username</th>
                <th>email</th>
                <th>Mobile no</th>
                <th>Password</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($data as $item )
            <tr>
                <td>{{$loop->index + 1}}</td>
                <td>{{$item->fullname}}</td>
                <td>{{$item->username}}</td>
                <td>{{$item->email}}</td>
                <td>{{$item->mobileno}}</td>
                <td>{{$item->password}}</td>
            </tr>    
            @endforeach
        </tbody>
    </table>
</div>


@include('adminfooter')