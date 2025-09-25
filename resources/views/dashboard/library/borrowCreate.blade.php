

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
                            <h2 class="nk-block-title fw-normal">Issue Books</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">


<form id="create-form" action="{{ route('saveBorrow') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row">
  
      
  <div class="form-group col-md-4">
        <label for="name">Student:</label>
        <select name="student_id" id="student_id" class="form-control" required>
        @foreach ($students as $entry)
        <option value="{{$entry->id}}">{{$entry->name}}</option>
        @endforeach
        </select>
      </div>
      
      <div class="form-group col-md-4">
        <label for="name">Book Name:</label>
        <select name="book_id" id="book_id" class="form-control" required>
        @foreach ($books as $entry)
        <option value="{{$entry->id}}">{{$entry->book_name}}</option>
        @endforeach
        </select>
      </div>

      <div class="form-group col-md-4">
        <label for="name">Book Name:</label>
        <select name="class_id" id="class_id" class="form-control" required>
        @foreach ($classes as $entry)
        <option value="{{$entry->id}}">{{$entry->class_name}}</option>
        @endforeach
        </select>
      </div>
      

     
      <div class="form-group col-md-4">
        <label for="name">issue_date:</label>
        <input type="date" class="form-control" name="issue_date" id="issue_date" required>
      </div>
      
      <div class="form-group col-md-4">
        <label for="name">return_date:</label>
        <input type="date" class="form-control" name="return_date" id="return_date" required>
      </div>


      <div class="form-group col-md-4">
        <label for="name">fine:</label>
        <input type="number" value="0" class="form-control" name="fine" id="fine" required>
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

  



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
   $(document).ready(function () {

    $("#copies").on("change",function(){

        var x =  $(this).val();
        var y = $("#individual_cost").val();
        $("#total").val(x*y);

    });

   });
</script>
