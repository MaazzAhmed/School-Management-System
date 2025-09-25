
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
                            <h2 class="nk-block-title fw-normal">Edit Payment</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">



<form id="create-form" action="{{ route('saveEditPayEntry', $pay->id) }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row">
  
      
  <div class="form-group col-md-4">
        <label for="name">Voucher ID:</label>
        <input type="text" readonly class="form-control" value="{{$pay->id}}"/>
      </div>

      <div class="form-group col-md-4">
        <label for="name">Total Amnt :</label>
        <input type="text" readonly  value="{{$pay->fees->total_Fee}}"   name="total_amnt" id="total_amnt" class="form-control" required/>
      </div>

      <div class="form-group col-md-4">
        <label for="name"> Amnt Paid :</label>
        <input type="number"   name="amnt_paid"  value="{{$pay->amont_paid}}"  id="amnt_paid" class="form-control" required/>
      </div>



      <div class="form-group col-md-4">
        <label for="name"> Amnt remaining :</label>
        <input type="number" readonly value="{{$pay->amount_remaining}}"  name="remaining" id="remaining" class="form-control" required/>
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
      $("#amnt_paid").on("change", function () {
      var amnt_paid = $(this).val();
      console.log( $("#total_amnt").val() )
      var x = $("#total_amnt").val() - amnt_paid
       $("#remaining").val(x)
    });
});





  

  </script>
@endsection
