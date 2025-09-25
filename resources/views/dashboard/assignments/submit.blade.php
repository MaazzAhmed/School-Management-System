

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
                            <h2 class="nk-block-title fw-normal">Submit Assignment</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                               


                            <form id="create-form" action="{{ route('assSubmitPOST',$ass->id) }}" class="form-validate is-alter" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row ">

  <div class="form-group col-md-12" style="font-size:16px">
  <label for="name"><b>Title: {{$ass->name}}</label><br/>
  <label for="name">Faculty: {{$ass->faculty->faculty_name}}</label><br/>
  <label for="name">Due Date: {{$ass->end_date}} </label><br/></b>
         
    
    </div>

 


      <div class="form-group col-md-4">
        <label for="email">File:</label>
        <input type="file" class="form-control" name="resume_upload" id="resume_upload" required>
      </div>

   



  </div>
  <br>

  <button type="submit" class="btn btn-primary">Save</button>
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
