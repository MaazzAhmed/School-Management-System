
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
                            <h2 class="nk-block-title fw-normal">Add new payment</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">


<form id="create-form" action="{{ route('savePayEntry') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row">
  
      
  <div class="form-group col-md-4">
        <label for="name">Voucher ID:</label>
        <select name="fee_id" id="fee_id" class="form-control" required>
          <option></option>
        @foreach ($fees as $entry)
        <option value="{{$entry->id}}">{{$entry->id}}</option>
        @endforeach
        </select>
      </div>

      <div class="form-group col-md-4">
        <label for="name">Total Amnt :</label>
        <input type="text" readonly  name="total_amnt" id="total_amnt" class="form-control" required/>
      </div>

      <div class="form-group col-md-4">
        <label for="name"> Amnt Paid :</label>
        <input type="number"   name="amnt_paid" id="amnt_paid" class="form-control" required/>
      </div>



      <div class="form-group col-md-4">
        <label for="name"> Amnt remaining :</label>
        <input type="number" readonly  name="remaining" id="remaining" class="form-control" required/>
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
    var selectElement = $("#fee_id");
    var amnt_paid = $("#amnt_paid");
    var amnt = 0  


    selectElement.on("change", function () {
      var selectedValue = $(this).val();
      console.log(selectedValue);
      $.ajax({
          url: "{{ route('getFee', ':id') }}".replace(':id', selectedValue),
          type: "GET",
          dataType: "json",
          success: function (data) {
            console.log(data)
            
            $('#total_amnt').val(data.fee[0].tution_Fee);
            amnt = data.fee[0].tution_Fee
            },
          error: function (xhr, status, error) {
              console.error(error);
          },
      });

    

      amnt_paid.on("change", function () {
      var amnt_paid = $(this).val();
      var x = amnt - amnt_paid
       $("#remaining").val(x)
    });



  });
});





  

  </script>
@endsection
