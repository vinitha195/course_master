<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="{{ asset('bst/css/bootstrap.min.css') }}">
</head>
<body>
  
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 ">
                 <div class="card shadow-lg rounded-4 ">
        <div class="card-header bg-primary text-white text-center">
          <h4>Registration Form</h4>
        </div>
        <div class="card-body ">
          <form method="post" action="{{url('insertdata');}}">
             @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
             @endif
        @csrf
            <div class="mb-3">
              <label for="roll" class="form-label">Roll Number</label>
              <input type="text" class="form-control" id="Roll" name="roll" placeholder="Enter your Roll" required>
            </div>
            <!-- Name -->
            <div class="mb-3">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name" required>
            </div>
            <!-- Email -->
            <div class="mb-3">
              <label for="email" class="form-label">Email address</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <!-- Password -->
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
            </div>
            
            <!-- Gender -->
            <div class="mb-3">
              <label class="form-label">Gender</label>
              <select class="form-select" name="gender" required>
                <option value="">Select Gender</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
              </select>
            </div>
           
            <!-- Submit -->
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Register</button>
            </div>
            <div class="text-center">
              <a class="small" href="{{url('coursemaster/')}}">course Master</a>
            </div>
            <div class="text-center">
              <a class="small" href="{{url('courseregister/')}}">course Register</a>
            </div>
          </form>
        </div>

            </div>
        </div>
    </div> 
</body>
</html>