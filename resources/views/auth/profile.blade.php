<div>
    <h1>User Profile</h1>
    <p>Welcome, {{ Auth::user()->name }}!</p>
    <p>Email: {{ Auth::user()->email }}</p>

    <form method="POST" action="/logout">
        @csrf
        <button style="color: white; background-color: red;" type="submit">Logout</button>
    </form>
</div>
