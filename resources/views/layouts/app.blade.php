<!DOCTYPE html>
<html>
<head>
<title>Student Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* Layout */
body{
    background:#f4f6f9;
    font-family: Arial, Helvetica, sans-serif;
}

/* Sidebar */
.sidebar{
    width:220px;
    background:#FFC0CB;
    min-height:100vh;
    color:black;
    padding:20px;
}

.sidebar h4{
    font-weight:bold;
    margin-bottom:25px;
}

.sidebar a{
    display:block;
    padding:10px 12px;
    color:black;
    text-decoration:none;
    border-radius:6px;
    margin-bottom:5px;
}

.sidebar a:hover{
    background:white;
}

/* Logout button style */
.logout-btn{
    width:100%;
    text-align:left;
    background:none;
    border:none;
    color:black;
    padding:10px 12px;
    border-radius:6px;
}

.logout-btn:hover{
    background:white;
}

/* Main content */
.main-content{
    flex:1;
    padding:30px;
}

/* Page header */
.page-title{
    font-weight:bold;
    margin-bottom:25px;
}

/* Cards */
.card{
    border:none;
    border-radius:10px;
}

/* Table */
.table{
    margin-bottom:0;
}

.table thead{
    background:#212529;
    color:white;
}

.table td{
    vertical-align:middle;
}

/* Buttons */
.btn-sm{
    padding:4px 10px;
}

</style>

</head>

<body>

<div class="d-flex">

<!-- Sidebar -->
<div class="sidebar">

<h4>School</h4>

<!-- <a href="/dashboard">Dashboard</a>
<p>{{ Auth::user()->role }}</p>

@if(Auth::check() && Auth::user()->role === 'admin')

    <a href="/students">Students</a>
    <a href="/courses">Courses</a>
    <a href="/teachers">Teachers</a>
    <a href="/attendances">Attendance</a>
    <a href="/exams">Exams</a>
    <a href="/reports">Reports</a>

    <hr>

    <h6>Settings</h6>

    <a href="{{ route('student-fields.index') }}">
        Student Field Settings
    </a>

@elseif(Auth::check() && Auth::user()->role === 'student')

    <a href="/student/students">Students</a>
    <a href="/student/courses">Courses</a>
    <a href="/student/exams">Exams</a>

@endif -->
 <a href="/dashboard">Dashboard</a>

@if(trim(strtolower(Auth::user()->role)) == 'admin')

    <a href="/students">Students</a>
    <a href="/courses">Courses</a>
    <a href="/teachers">Teachers</a>
    <a href="/attendances">Attendance</a>
    <a href="/exams">Exams</a>
    <a href="/reports">Reports</a>

    <hr>

    <h6>Settings</h6>

    <a href="{{ route('student-fields.index') }}">
        Student Field Settings
    </a>

@elseif(trim(strtolower(Auth::user()->role)) == 'student')

    <a href="/student/students">Students</a>
    <a href="/student/courses">Courses</a>
    <a href="/student/exams">Exams</a>
    <a href="{{ route('student.reports') }}">My Reports</a>
@endif
<!-- Logout -->
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="logout-btn">
        Logout
    </button>
</form>

</div>

<!-- Main Content -->
<div class="main-content">

{{-- ✅ SHOW ERROR MESSAGE --}}
@if(session('error'))  
<div class="alert alert-danger">  
    {{ session('error') }}  
</div>  
@endif

{{-- ✅ SHOW SUCCESS MESSAGE --}}
@if(session('success'))  
<div class="alert alert-success">  
    {{ session('success') }}  
</div>  
@endif

@yield('content')

</div>

</div>

</body>
</html>