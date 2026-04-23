@extends('layout.master')
@section('title','Shop@garden')
@section('konten')

    <h1>Buat Account Baru!</h1>
    <h2>Signup Form</h2>
    <form action="/welcome" method="POST">
        @csrf
        <p>
            First Name: <br>
            <input type="text" name="firstname" required>
        </p>
        <p>
            Last Name: <br>
            <input type="text" name="lastname" required>
        </p>
      <p>
            Gender: <br>
            <input type="radio" name="gender" value="male" required> Male
            <input type="radio" name="gender" value="female"> Female
            <input type="radio" name="gender" value="other"> Other
        </p>
        <p>
            Language Spoken: <br>
            <input type="checkbox" name="language[]" value="indonesia"> Bahasa Indonesia
            <input type="checkbox" name="language[]" value="english"> English
            <input type="checkbox" name="language[]" value="other"> Other
        </p>
        <p>
            Bio: <br>
            <textarea name="bio" rows="4" cols="30"></textarea>
        </p>

        <p>
            <button type="submit">Sign Up</button>
        </p>

    </form>

@endsection