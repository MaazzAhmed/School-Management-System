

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
                            <h2 class="nk-block-title fw-normal">Admin</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                               


<form id="create-form" action="{{ route('saveAdmin') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row">
  
      <div class="form-group col-md-4">
        <label for="name">Name:</label>
        <input type="text" class="form-control" name="username" id="username" required>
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
        <label for="name">School:</label>

        <select name="school_id" class="form-control" required>
        @foreach ($school as $entry)

        <option value="{{$entry->id}}">{{$entry->name}}</option>

        @endforeach
        </select>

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












