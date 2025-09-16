<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Master</title>
    <link rel="stylesheet" href="{{ asset('/bst/css/bootstrap.min.css')}}"/>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                 <div class="card shadow-lg rounded-4 ">
        <div class="card-header bg-primary text-white text-center">
          <h4>Course Master</h4>
        </div>
        <div class="card-body ">
          <form method="post" action="{{url('insertcourse');}}">
            @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
             @endif
        @csrf
            <!-- Name -->
            <div class="mb-3">
              <label for="name" class="form-label">Course name</label>
              <input type="text" class="form-control" id="name" name="name" placeholder="Course Name" required>
            </div>
            <!-- Email -->
            <div class="mb-3">
              <label for="rate" class="form-label">Course Rate</label>
              <input type="text" class="form-control" name="rate" placeholder="Course Rate" required>
            </div>
            
           
            <!-- Submit -->
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Register</button>
            </div>
          </form>
        </div>

            </div>
        </div>
    </div>
</body>
</html>