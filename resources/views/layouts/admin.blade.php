
<!DOCTYPE html>
<html>
<head>

<title>Student Management Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
display:flex;
margin:0;
background:#f4f6f9;
}

.sidebar{
width:220px;
height:100vh;
background:#1f3a60;
color:white;
padding:20px;
}

.sidebar a{
display:block;
color:white;
padding:10px;
text-decoration:none;
margin-bottom:5px;
}

.sidebar a:hover{
background:#2c5aa0;
border-radius:5px;
}

.content{
flex:1;
padding:25px;
}

.topbar{
display:flex;
justify-content:space-between;
margin-bottom:20px;
}

</style>

</head>

<body>

<div class="sidebar">

<h4>Admin Panel</h4>

<a href="/dashboard">Dashboard</a>
<a href="/students">Students</a>
<a href="#">Courses</a>
<a href="#">Teachers</a>
<a href="#">Attendance</a>
<a href="#">Reports</a>

<form method="POST" action="{{ route('logout') }}">
@csrf
<button class="btn btn-danger mt-3">Logout</button>
</form>

</div>

<div class="content">

<div class="topbar">
<h3>Admin Dashboard</h3>
<span>Admin</span>
</div>

@yield('content')

</div>

</body>
</html>