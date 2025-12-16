@extends('layouts.app')

@section('content')


<h1 class="text-center text-danger pb-2 border-bottom border-info">ADD NEW PLAYER</h1><br>
@auth

    <form  method="POST" class="border-info" action="{{action('App\Http\Controllers\BayerController@store')}}">
@csrf

<center>
<input class="border-info" type="text" name="name" placeholder="Enter your name" ><br><br>
<input class="border-info" type="text" name="email" placeholder="Enter your Email" ><br><br>
<input class="border-info" type="text" name="phone" placeholder="Enter your Phone NO" ><br><br>
<label >Male   <input class="border-info" type="radio" name="gender" value="0" ></label>
<label >Female <input class="border-info" type="radio" name="gender" value="1" ></label><br><br>
<textarea class="border-info" name="adres" cols="22" rows="4" placeholder="Enter your Address"></textarea><br><br>
<input class="border-info" type="date" name="bdate"><br><br>
<button class="btn btn-primary my-2 mx-5" type="submit">SAVE</button>
    </form>
</center>


@endauth
@stop