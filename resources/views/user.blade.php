<div>
<h1>User List</h1>
<!-- {{
    print_r($user);
}} -->
<table border=1>
    <tr>
        <td>id</td>
        <td>name</td>
        <td>email</td> 
        <td>email_verified_at</td> 
        <td>password</td> 
        <td>remember_token</td> 
        <td>created_at</td>
        <td>updated_at</td>
    </tr>
@foreach($user as $user)
<tr>
        <td>{{$user->id}}</td>
        <td>{{$user->name}}</td>
        <td>{{$user->email}}</td> 
        <td>{{$user->email_verified_at}}</td> 
        <td>{{$user->password}}</td> 
        <td>{{$user->remember_token}}</td> 
        <td>{{$user->created_at}}</td>
        <td>{{$user->updated_at}}</td>
    </tr>
@endforeach

</table>

</div>
