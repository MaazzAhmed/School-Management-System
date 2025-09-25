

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
                            <h2 class="nk-block-title fw-normal">Notice Edit</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                               


<form id="create-form" action="{{ route('saveNBEmpEntry', $exp->id) }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row ">


      <div class="form-group col-md-6">
        <label for="name">Heading:</label>
        <input type="text"  name="heading" value="{{$exp->heading}}" class="form-control" required />
      </div>


      
      <div class="form-group col-md-6">
        <label for="name">Subheading:</label>
        <input type="text"  name="subheading" value="{{$exp->subheading}}"  class="form-control" required />
      </div>



      <div class="form-group col-md-6">
        <label for="name">Image:</label>
        <input type="file" class="form-control"  name="faculty_image_upload" id="faculty_image_upload" >
      </div>

      
      <div class="form-group col-md-6">
        <label for="name">Role:</label>

        <select name="role_id" class="form-control" required>
        @foreach ($role as $entry)

        <option value="{{$entry->id}}"  {{ $entry->id == $exp->role_id ? 'selected' : '' }} >{{$entry->name}}</option>

        @endforeach
        </select>

      </div>
     

      <div class="form-group col-md-12">
        <label for="name">Description:</label>
        <textarea name="description"  class="form-control" > {{$exp->description}}  </textarea>
      </div>







  </div>
  <br/>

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
</div>
@endsection

