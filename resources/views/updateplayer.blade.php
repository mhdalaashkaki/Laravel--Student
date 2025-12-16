@extends('layouts.app')

@section('content')


<h1 class="text-center text-danger pb-2 border-bottom border-info">UPDATE PLAYER</h1><br>
@auth

    <form method="POST" class="border-info" action="{{action('App\Http\Controllers\BayerController@update',$item->id)}}">
@csrf
@method('put')
<center>
<input value="{{$item->name}}" class="border-info" type="text" name="name" placeholder="Enter your name" ><br><br>
<input value="{{$item->email}}" class="border-info" type="text" name="email" placeholder="Enter your Email" ><br><br>
<input value="{{$item->phone}}" class="border-info" type="text" name="phone" placeholder="Enter your Phone NO" ><br><br>

<label >Male   <input  class="border-info" type="radio" name="gender" value="0" ></label>
<label >Female <input  class="border-info" type="radio" name="gender" value="1" ></label><br>
<label class="h3 text-info"> @if($item->gender==1)
                <td>Female</td>
                @else
                <td>Male</td>
                @endif </label><br><br>

<textarea value="{{$item->adres}}" class="border-info" name="adres" cols="22" rows="4" placeholder="Enter your Address"></textarea><br><br>
<input value="{{$item->bdate}}" class="border-info" type="date" name="bdate"><br><br>
<button class="btn btn-danger my-2 mx-5" type="submit">UPDATE</button>
</form>
</center>


@endauth
@stop