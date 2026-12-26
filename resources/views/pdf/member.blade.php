<div>
    <h1>Member Card</h1>
    <p>Name: {{ $user->name }}</p>
    <p>Email: {{ $user->email }}</p>
    <p>Member Since: {{ $user->created_at->format('d M Y') }}</p>
</div>
