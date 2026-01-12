
@extends('layout')
@section('content')
<form method="POST" action="/login">
@csrf
<input name="username" placeholder="Username"/>
<button>Login</button>
</form>
@endsection
