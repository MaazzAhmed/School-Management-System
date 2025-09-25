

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
                            <h2 class="nk-block-title fw-normal">Assignments</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                               


                            <form id="create-form" action="{{ route('saveAssEmpEntry', $exp->id) }}" class="form-validate is-alter" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row ">

  <div class="form-group col-md-4">
        <label for="name">Name:</label>
        <input type="text" value="{{ $exp->name }}" class="form-control" name="name" id="name" required>
      </div>

      <div class="form-group col-md-4">
    <label for="name">Class:</label>
    <select name="class_id" class="form-control" required>
        @foreach ($classes as $entry)
            <option value="{{$entry->id}}" {{ $entry->id == $exp->class_id ? 'selected' : '' }}>
                {{$entry->class_name}}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group col-md-4">
    <label for="name">Faculty:</label>
    <select name="faculty_id" class="form-control" required>
        @foreach ($faculty as $entry)
            <option value="{{$entry->id}}" {{ $entry->id == $exp->faculty_id ? 'selected' : '' }}>
                {{$entry->faculty_name}}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group col-md-4">
    <label for="name">Subjects:</label>
    <select name="subject_id" class="form-control" required>
        @foreach ($sub as $entry)
            <option value="{{$entry->id}}" {{ $entry->id ==  $exp->subject_id ? 'selected' : '' }}>
                {{$entry->name}}
            </option>
        @endforeach
    </select>
</div>


      <div class="form-group col-md-4">
        <label for="email">File Upload:</label>
        <input type="file" class="form-control" name="faculty_image_upload" id="faculty_image_upload" >
      </div>

   



      <div class="form-group col-md-4">
        <label for="name">Start Date:</label>
        <input type="date" value="{{ $exp->start_date }}"  name="start_date"  class="form-control" required />
      </div>

      

      <div class="form-group col-md-4">
        <label for="name">End Date:</label>
        <input type="date"  value="{{ $exp->end_date }}"  name="end_date"  class="form-control" required />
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














