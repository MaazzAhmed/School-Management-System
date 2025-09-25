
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
                            <h2 class="nk-block-title fw-normal">Add new timetable</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">

<form id="create-form" action="{{ route('saveTimeTableEntry') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row ">

      <div class="form-group col-md-4">
        <label for="name">Class:</label>
        <select name="class_id" class="form-control" required>
        @foreach ($classes as $entry)
        <option value="{{$entry->id}}">{{$entry->class_name}}</option>
        @endforeach
        </select>
      </div>

      <div class="form-group col-md-4">
        <label for="name">Faculty:</label>
        <select name="faculty_id" class="form-control" required>
        @foreach ($faculty as $entry)
        <option value="{{$entry->id}}">{{$entry->faculty_name}}</option>
        @endforeach
        </select>
      </div>


      <div class="form-group col-md-4">
        <label for="name">Subjects:</label>
        <select name="subject_id" class="form-control" required>
        @foreach ($sub as $entry)
        <option value="{{$entry->id}}">{{$entry->name}}</option>
        @endforeach
        </select>
      </div>




      <div class="form-group col-md-4">
        <label for="name">Day:</label>
        <select name="day" class="form-control" required>
        <option value="Sunday">Sunday</option>
        <option value="Monday">Monday</option>
        <option value="Tuesday">Tuesday</option>
        <option value="Wenzday">Wenzday</option>
        <option value="Thursday">Thursday</option>
        <option value="Friday">Friday</option>
        <option value="Saturday">Saturday</option>
        </select>
      </div>


      <div class="form-group col-md-4">
        <label for="name">Venue:</label>
        <input type="text"  name="venue"  class="form-control" required />
      </div>



      <div class="form-group col-md-4">
        <label for="name">Start Date:</label>
        <input type="date"  name="from_date"  class="form-control" required />
      </div>

      

      <div class="form-group col-md-4">
        <label for="name">End Date:</label>
        <input type="date"  name="to_date"  class="form-control" required />
      </div>


      <div class="form-group col-md-4">
        <label for="name">Start time:</label>
        <input type="time"  name="start_time"  class="form-control" required />
      </div>

      

      <div class="form-group col-md-4">
        <label for="name">End time:</label>
        <input type="time"  name="end_time"  class="form-control" required />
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


