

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
                            <h2 class="nk-block-title fw-normal">Add New Books</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
<form id="create-form" action="{{ route('saveBook') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row">
  
      
  <div class="form-group col-md-4">
        <label for="name">Subject:</label>
        <select name="subject_id" id="subject_id" class="form-control" required>
        @foreach ($subject as $entry)
        <option value="{{$entry->id}}">{{$entry->name}}</option>
        @endforeach
        </select>
      </div>
      
      <div class="form-group col-md-4">
        <label for="name">book_name:</label>
        <input type="text" class="form-control" name="book_name" id="book_name" required>
      </div>

      <div class="form-group col-md-4">
        <label for="email">individual_cost:</label>
        <input type="number" class="form-control" name="individual_cost" id="individual_cost" required>
      </div>

    
      <div class="form-group col-md-4">
        <label for="name">author:</label>
        <input type="text" class="form-control" name="author" id="author" required>
      </div>
      

      <div class="form-group col-md-4">
        <label for="name">publisher:</label>
        <input type="text" class="form-control" name="publisher" id="publisher" required>
      </div>
      
      <div class="form-group col-md-4">
        <label for="name">edition:</label>
        <input type="number" class="form-control" name="edition" id="edition" required>
      </div>
      
      <div class="form-group col-md-4">
        <label for="name">rach_no:</label>
        <input type="number" class="form-control" name="rach_no" id="rach_no" required>
      </div>
      
      
      <div class="form-group col-md-4">
        <label for="name">copies:</label>
        <input type="number" class="form-control" name="copies" id="copies" required>
      </div>
      

      <div class="form-group col-md-4">
        <label for="name">total:</label>
        <input type="number" class="form-control"  readonly name="total" id="total" required>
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

    $("#copies").on("change",function(){

        var x =  $(this).val();
        var y = $("#individual_cost").val();
        $("#total").val(x*y);

    });

   });
</script>
@endsection
