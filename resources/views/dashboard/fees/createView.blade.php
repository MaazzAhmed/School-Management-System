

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
                            <h2 class="nk-block-title fw-normal">Fee</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">

<form id="create-form" action="{{ route('saveFeeEntry') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row">
  
      
  <div class="form-group col-md-4">
        <label for="name">Class:</label>
        <select name="class_id" id="class_id" class="form-control" required>
        @foreach ($classes as $entry)
        <option value="{{$entry->id}}">{{$entry->class_name}}</option>
        @endforeach
        </select>
      </div>



      <div class="form-group col-md-4">
  <label for="name" >Student:</label>z
  <select id="studentSelect" name="student_id" class="form-control">
  <option value="">Select a Student</option>
  </select>
  </div>      
  
      <div class="form-group col-md-4">
        <label for="email">fee_type:</label>
        <select name="fee_type"  class="form-control">
        <option value="fine">Fine</option>
        <option value="tution">Tution Fee</option>
        </select>
      </div>


     

      <div class="form-group col-md-4">
        <label for="email">due_fee:</label>
        <input type="number" class="form-control" name="due_fee" id="due_fee" required>
      </div>

      <div class="form-group col-md-4">
        <label for="email">tution_Fee:</label>
        <input type="number" class="form-control" name="tution_Fee" id="tution_Fee" required>
      </div>


      <div class="form-group col-md-4">
        <label for="email">total_Fee:</label>
        <input type="number" class="form-control" name="total_Fee" id="total_Fee" required>
      </div>

      
  
      <div class="form-group col-md-4">
        <label for="email">fee_payment_from:</label>
        <input type="date" class="form-control"  name="free_payment_from" id="free_payment_from" required>
      </div>

      
      <div class="form-group col-md-4">
        <label for="email">fee_payment_to:</label>
        <input type="date"  class="form-control"  name="free_payment_to" id="free_payment_to" required>
      </div>


       
      <div class="form-group col-md-4">
        <label for="email">reason_for_fee:</label>
        <input type="text" class="form-control"  name="reason_for_fee" id="reason_for_fee" required>
      </div>

      
      <div class="form-group col-md-4">
        <label for="email">payment_status:</label>
        <input type="text" class="form-control"  name="payment_status" id="payment_status" required>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
   $(document).ready(function () {
    var selectElement = $("#class_id");
    var studentSelect = $("#studentSelect");
    var subjectDivs = $("#subjectDivs");


    selectElement.on("change", function () {
      var selectedValue = $(this).val();
      console.log(selectedValue);

      subjectDivs.empty();

      $.ajax({
          url: "{{ route('getStudents', ':id') }}".replace(':id', selectedValue),
          type: "GET",
          dataType: "json",
          success: function (data) {
            studentSelect.empty();

          $.each(data.students, function (index, student) {
            studentSelect.append($('<option>', {
                value: student.id, 
                text: student.name 
            }));
          });
            },
          error: function (xhr, status, error) {
              console.error(error);
          },
      });

      
    });
  });



  </script>


@endsection
