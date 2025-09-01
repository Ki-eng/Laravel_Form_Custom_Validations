<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
     integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" 
     crossorigin="anonymous">
</head>
<body>
    <div class="container">
    <div class="row">
        <div class="col-6"> </div>
            <h2>All Users List</h2>
            <a href="/newuser" class="btn btn-success btn-sm mb-3">Add New</a>
            <table class="table table-borderd table striped">
               <tr><th>Id</th><th>Name</th><th>Email</th><th>City</th><th>Age</th><th>Show</th>
                <th>Delete</th><th>Update</th></tr> 
               @foreach ($data as $id=>$user )
               <tr>
                <td>{{ $user->id}}</td>
                <td>{{ $user->name}}</td>
                <td>{{$user->email}} </td>
                <td>{{$user->city}} </td>
                <td>{{$user->age}} </td>
                <td><a href="{{route('view.user',$user->id)}}" class="btn btn-primary btn-sm">
                    Show</a></td>
                <td><a href="{{route('delete.user',$user->id)}}" class="btn btn-primary btn-sm">
                    Delete</a></td>
                <td><a href="{{ route('update.user', $user->id)}}" class="btn btn-warning btn-sm">
                    Update</a></td>

               </tr>
                   
               @endforeach

            </table>
            
        </div>

    </div>


</body>
</html>