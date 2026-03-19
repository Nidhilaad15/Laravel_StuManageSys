<form method="POST" action="/student/login">
    @csrf
    <h2>Student Login</h2>

    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">

    <button type="submit">Login</button>
</form>