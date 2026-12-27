@extends('layouts.app')
@section('title', 'Sign in')
@section('content')
    <div class="auth">
        <aside>
            <div class="spines" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
            <h2>Every book has its place.</h2>
            <p>Browse the shelves, lend books and keep track of due dates.</p>
        </aside>
        <section>
            <h1>Sign in</h1>
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <label>Email
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus @error('email') aria-invalid="true" @enderror>
                </label>
                @error('email') <small>{{ $message }}</small> @enderror
                <label>Password
                    <input type="password" name="password" id="password" required>
                </label>
                <label><input type="checkbox" onchange="document.getElementById('password').type = this.checked ? 'text' : 'password'"> Show password</label>
                <button type="submit">Sign in</button>
            </form>
            <p>No account yet? <a href="{{ route('register') }}">Register</a></p>
        </section>
    </div>
@endsection
