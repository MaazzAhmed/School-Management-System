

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
                            <h2 class="nk-block-title fw-normal">Add New Expense</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
<form id="create-form" action="{{ route('saveExpenseEntry') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row">
  
      <div class="form-group col-md-4">
        <label for="name">Title:</label>
        <input type="text" class="form-control" name="title" id="title" required>
      </div>

      <div class="form-group col-md-4">
        <label for="email">amount:</label>
        <input type="number" class="form-control" name="amount" id="amount" required>
      </div>


     

      <div class="form-group col-md-4">
        <label for="email">Date:</label>
        <input type="date" class="form-control" name="date" id="date" required>
      </div>

      
      <div class="form-group col-md-4">
        <label for="name">Paid_To:</label>
        <input type="text" class="form-control" name="paid_to" id="paid_to" required>
      </div>

      <div class="form-group col-md-4">
        <label for="email">type:</label>
        <input type="text" class="form-control"  name="type" id="type" required>
      </div>


      
      <div class="form-group col-md-4">
        <label for="email">desc:</label>
        <input type="text" class="form-control"  name="desc" id="desc" required>
      </div>


      

   
      
    
      

      <div class="form-group col-md-4">
        <label for="name">faculty_image_upload:</label>
        <input type="file" class="form-control" name="faculty_image_upload" id="faculty_image_upload" required>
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
