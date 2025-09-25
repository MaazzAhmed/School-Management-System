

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
                            <h2 class="nk-block-title fw-normal">Fee - Edit</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">

<form id="create-form" action="{{ route('saveEditFeeEntry', $fee->id) }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row">
  
      
  <div class="form-group col-md-4">
        <label for="name">Class:</label>

        <input type="text" readonly  class="form-control" value="{{$fee->class->class_name}}"/>
        </select>
      </div>



      <div class="form-group col-md-4">
  <label for="name" >Student:</label>
  <input type="text" readonly  class="form-control" value="{{$fee->student->name}}"/>
  </div>      
  
      <div class="form-group col-md-4">
        <label for="email">fee_type:</label>
        <select name="fee_type"  class="form-control">
        <option value="fine"   {{ ($fee->fee_type == 'fine') ? 'selected' : '' }}>Fine</option>
        <option value="tution" {{ ($fee->fee_type == 'tution') ? 'selected' : '' }}>Tution Fee</option>
        </select>
      </div>


      <div class="form-group col-md-4">
        <label for="email">due_fee:</label>
        <input type="number" class="form-control" value="{{$fee->due_fee}}" name="due_fee" id="due_fee" required>
      </div>

      <div class="form-group col-md-4">
        <label for="email">tution_Fee:</label> 
        <input type="number" class="form-control" value="{{$fee->tution_Fee}}" name="tution_Fee" id="tution_Fee" required>
      </div>


      <div class="form-group col-md-4">
        <label for="email">total_Fee:</label>
        <input type="number" class="form-control" value="{{$fee->total_Fee}}" name="total_Fee" id="total_Fee" required>
      </div>

      

      <div class="form-group col-md-4">
        <label for="email">fee_payment_from:</label>
        <input type="date" class="form-control" value="{{$fee->free_payment_from}}"   name="free_payment_from" id="free_payment_from" required>
      </div>

      
      <div class="form-group col-md-4">
        <label for="email">fee_payment_to:</label>
        <input type="date"  class="form-control" value="{{$fee->free_payment_to}}"  name="free_payment_to" id="free_payment_to" required>
      </div>


       
      <div class="form-group col-md-4">
        <label for="email">reason_for_fee:</label>
        <input type="text" class="form-control"  value="{{$fee->reason_for_fee}}"  name="reason_for_fee" id="reason_for_fee" required>
      </div>

      
      <div class="form-group col-md-4">
        <label for="email">payment_status:</label>
        <input type="text" class="form-control"  value="{{$fee->payment_status}}" name="payment_status" id="payment_status" required>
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

  