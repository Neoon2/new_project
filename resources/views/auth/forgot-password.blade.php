<form method="POST" action="{{ route('password.email') }}">
        @csrf


        <input id="email" type="email" name="email" required autofocus />
        <button type="submit">Email Password Reset Link</button>
    </form>