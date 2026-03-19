<form method="POST" action="/admin/login">
    @csrf
    <h2>Admin Login</h2>

    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">

    <button type="submit">Login</button>
</form>