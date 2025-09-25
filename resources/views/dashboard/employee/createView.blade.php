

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
                            <h2 class="nk-block-title fw-normal">Employee</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                               
<form id="create-form" action="{{ route('saveEmployeeEntry') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row">
  
      <div class="form-group col-md-4">
        <label for="name">Name:</label>
        <input type="text" class="form-control" name="employee_name" id="employee_name" required>
      </div>

      <div class="form-group col-md-4">
        <label for="email">Email:</label>
        <input type="email" class="form-control" name="mail_id" id="mail_id" required>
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
        <label for="email">experience: (yrs) </label>
        <input type="number" class="form-control" name="experience" id="experience" required>
      </div>


      <div class="form-group col-md-4">
        <label for="name">qualification:</label>
        <input type="text" class="form-control" name="qualification" id="qualification" required>
      </div>

      <div class="form-group col-md-4">
        <label for="email">type:</label>
        <input type="text" class="form-control" name="type" id="type" required>
      </div>


      
      <div class="form-group col-md-4">
        <label for="name">contact_no:</label>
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
        <input type="file" class="form-control" name="faculty_image_upload" id="faculty_image_upload" required>
      </div>

      <div class="form-group col-md-4">
        <label for="email">resume_upload:</label>
        <input type="file" class="form-control" name="resume_upload" id="resume_upload" required>
      </div>




  </div>

  <button type="submit" class="btn btn-primary">Submit</button>
</form>               </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
</div>
@endsection


