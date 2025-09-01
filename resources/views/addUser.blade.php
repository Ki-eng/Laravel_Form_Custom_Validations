<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Add User Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" 
    rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" 
    crossorigin="anonymous">

</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-4"></div>
            <h1>Add New User</h1>

            {{-- <pre>
                @php
                    print_r($errors->all())
                @endphp
            </pre> --}}

            {{-- or --}}

            {{-- @if ($errors->any())
            <ul class="alert alert-light">
                @foreach ($errors->all() as $error)
                    <li>{{$error}} </li>
                @endforeach
            </ul>
            @endif --}}

            <form action="{{route('add.user')}}"  method="POST">
                @csrf
                <div class="mb-3">
                <label for="" class="form-label">Name</label>
                <input type="text" value="{{old('username')}}" class="form-control @error('username') 
                is-invalid @enderror" name="username">
                    <span class="text-danger">
                        @error('username')
                            {{$message}}
                        @enderror
                    </span>
                </div>
                <div class="mb-3">
                <label for="" class="form-label">Email</label>
                <input type="text" value="{{old('useremail')}}" class="form-control @error('useremail') 
                is-invalid @enderror" name="useremail">
                     <span class="text-danger">
                        @error('useremail')
                            {{$message}}
                        @enderror
                     </span>
                </div>
                <div class="mb-3">
                <label for="" class="form-label">Password</label>
                <input type="password" value="{{old('userpassword')}}" 
                class="form-control @error('userpassword') is-invalid @enderror" name="userpassword">
                         <span class="text-danger">
                            @error('userpassword')
                                {{$message}}
                            @enderror
                         </span>
                    </div>
                <div class="mb-3">
                <label for="" class="form-label">City</label>
                    <select val class="form-control @error('usercity') is-invalid @enderror" name="usercity" id="">
                        <option value="karachi">Karachi</option>
                        <option value="lahore">Lahore</option>
                        <option value="multan">Multan</option>
                        <option value="islamabad">Islamabad</option>
                    </select>
                    <span class="text-danger">
                        @error('usercity')
                            {{$message}}
                        @enderror
                    </span>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Age</label>
                    <input type="text" value="{{old('userage')}}" class="form-control @error('userage') is-invalid @enderror" name="userage">
                    <span class="text-danger">
                        @error('userage')
                            {{$message}}
                        @enderror
                    </span>
                </div>
                <div>
                    <button type="submit" class="btn-btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>


</body>
</html>