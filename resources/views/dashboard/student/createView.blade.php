
@extends('app')
 @section('content')

 <div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="components-preview wide-md mx-auto">
                    <div class="nk-block-head nk-block-head-lg wide-sm">
                        <div class="nk-block-head-content">
                            <div class="nk-block-head-sub"><a class="back-to"
                                    href="./"><em
                                        class="icon ni ni-arrow-left"></em><span>Dashboard</span></a>
                            </div>
                            <h2 class="nk-block-title fw-normal">Add New Student</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">



<form id="create-form" action="{{ route('saveStudentEntry') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row">
  
      <div class="form-group col-md-4">
        <label for="name">Name:</label>
        <input type="text" class="form-control" name="name" id="name" required>
      </div>

      <div class="form-group col-md-4">
        <label for="email">Email:</label>
        <input type="email" class="form-control" name="email" id="email" required>
      </div>

      <div class="form-group col-md-4">
        <label for="email">Password:</label>
        <input type="password" class="form-control" name="password" id="password" required>
      </div>


      <div class="form-group col-md-4">
        <label for="name">gender:</label>

        <select name="gender" class="form-control" required>
        <option value="male">Male</option>
        <option value="female">Female</option>
        </select>

      </div>



      <div class="form-group col-md-4">
        <label for="name">Class:</label>

        <select name="class_id" class="form-control" required>
        @foreach ($classes as $entry)

        <option value="{{$entry->id}}">{{$entry->class_name}}</option>

        @endforeach
        </select>

      </div>


      <div class="form-group col-md-4">
        <label for="email">father_name: (yrs) </label>
        <input type="text" class="form-control" name="father_name" id="father_name" required>
      </div>
      <div class="form-group col-md-4">
    <label for="enrollment_no">Enrollment No:</label>
    <input type="text" readonly value="{{$enrollmentNumber}}" class="form-control" name="enrollment_no" id="enrollment_no">
</div>

<div class="form-group col-md-4">
    <label for="application_no">Application No:</label>
    <input type="text" readonly value="{{$application_no}}" class="form-control" name="application_no" id="application_no">
</div>

<div class="form-group col-md-4">
    <label for="roll_no">Roll No:</label>
    <input type="text" readonly value="{{$roll_no}}" class="form-control" name="roll_no" id="roll_no">
</div>

<div class="form-group col-md-4">
    <label for="contact_no">Contact No:</label>
    <input type="number" class="form-control" name="contact_no" id="contact_no" required>
</div>


      <div class="form-group col-md-4">
        <label for="name">dob:</label>
        <input type="date" class="form-control" name="dob" id="dob" required>
      </div>

   
      
      <div class="form-group col-md-4">
        <label for="name">address:</label>
        <textarea name="address" id="address" class="form-control"></textarea>
      </div>

 
     
 

      <div class="form-group col-md-4">
        <label for="name">faculty_image_upload:</label>
        <input type="file" class="form-control" name="faculty_image_upload" id="faculty_image_upload" >
      </div>


  </div>

  <button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
</div>

@endsection
  