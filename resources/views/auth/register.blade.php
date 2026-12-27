@extends('layouts.app')
@section('content')
    <div class="auth">
        <aside>
            <div class="spines" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
            <h2>Join the library.</h2>
            <p>Create a staff account to manage books and loans.</p>
        </aside>
        <section>
    <h1>Create an account</h1>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <label>Name <input type="text" name="name" value="{{ old('name') }}"></label>
        @error('name')
            <small>{{ $message }}</small>
        @enderror
        <label>Email <input type="email" name="email" value="{{ old('email') }}"></label>
        @error('email')
            <small>{{ $message }}</small>
        @enderror
        <label>Password <input type="password" name="password"></label>
        @error('password')
            <small>{{ $message }}</small>
        @enderror
        <label>Type it again <input type="password" name="password_confirmation"></label>
        <button type="submit">Create account</button>
    </form>
            <p>Have an account? <a href="{{ route('login') }}">Sign in</a></p>
        </section>
    </div>
@endsection
