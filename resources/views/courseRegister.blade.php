<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Registration</title>
    <link rel="stylesheet" href="{{asset('/bst/css/bootstrap.min.css')}}"/>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                 <div class="card shadow-lg rounded-4 ">
        <div class="card-header bg-primary text-white text-center">
          <h4>Course Registration</h4>
        </div>
        <div class="card-body ">
          <form method="post" action="{{ url('/register-course');}}">
             @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
             @endif
        @csrf
           
            <div class="mb-3">
              <label for="roll" class="form-label">Roll Number</label>
              <input type="text" class="form-control" id="roll" name="roll" placeholder="Roll Number" required>
            </div>
            
            <div class="mb-3">
              <label for="name" class="form-label">Name </label>
              <input type="text" class="form-control" id="name" name="name" placeholder="Name" readonly>
            </div>

            <div class="mb-3">
              <label class="form-label">Course Name</label>
              <select class="form-select" name="course_name" id="course_name" required>
                <option value="">Select Course</option>
                 @foreach($courses as $course)
                <option value="{{$course->name}}" rate="{{$course->rate}}">{{$course->name}}</option>
                 @endforeach
              </select>
            </div>

            
            <div class="mb-3">
              <label for="rate" class="form-label">Rate </label>
              <input type="text" class="form-control" id="rate" name="rate" placeholder="Course Rate" readonly>
            </div>

              <div class="mb-3">
              <label for="sessions" class="form-label">Total No of Sessions </label>
              <input type="text" class="form-control" id="sessions" name="sessions" placeholder="No of session" required>
            </div>

            <div class="mb-3">
              <label for="totalrate" class="form-label">Total Amount </label>
              <input type="text" class="form-control" id="totalrate" name="totalrate" placeholder="Total Amount" required>
            </div>
            
           
            <!-- Submit -->
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Save</button>
            </div>
          </form>
        </div>

            </div>
        </div>
    </div>

    <script>
      //to get name
      document.getElementById('roll').addEventListener('keyup', function () {
    let roll = this.value.trim();
    if (roll !== '') {
        fetch(`/getstudentname/${roll}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('name').value = data.name || '';
            })
            .catch(() => {
                document.getElementById('name').value = '';
            });
    } else {
        document.getElementById('name').value = '';
    }
});

//to get rate
document.getElementById('course_name').addEventListener('change',function(){
  let selectedOption = this.options[this.selectedIndex];
  let rate = selectedOption.getAttribute('rate') || '';
  //let rate=this.value.trim();
  document.getElementById('rate').value=rate;
  
});

function totalrate(){
  let rate=document.getElementById('rate').value;
  let no_sessions=document.getElementById('sessions').value;
  let total=rate*no_sessions;
  document.getElementById('totalrate').value=total;

}

document.getElementById('sessions').addEventListener('change', function () {
totalrate();
});
    </script>

</body>
</html>