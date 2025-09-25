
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
                            <h2 class="nk-block-title fw-normal">Edit Subject</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
<form id="create-form" action="{{ route('savesubpEntry', $exp->id) }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row">
  
      <div class="form-group col-md-4">
        <label for="name">Name:</label>
        <input type="text" class="form-control" value="{{ $exp->name}}" name="name" id="name" required>
      </div>




      <div class="form-group col-md-4">
        <label for="name">Class:</label>
        <select name="class_id" class="form-control" required>
        @foreach ($classes as $entry)
        <option value="{{$entry->id}}" {{ $entry->id ==  $exp->class_id ? 'selected' : '' }}>{{$entry->class_name}}</option>
        @endforeach
        </select>
      </div>

      
      <div class="form-group col-md-4">
        <label for="name">Faculty:</label>

        <select name="teacher_id" class="form-control" required>
        @foreach ($faculty as $entry)
        <option value="{{$entry->id}}"  {{ $entry->id ==  $exp->faculty_id ? 'selected' : '' }} >{{$entry->faculty_name}}</option>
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