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
                            <h2 class="nk-block-title fw-normal">Student</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                                <table class="datatable-init-export nowrap table"
                                    data-export-title="Export">
                            <thead class="bort-none borpt-0">
                            <tr>
                            <th scope="col">Roll No</th>
                            <th scope="col">Application No</th>
                            <th scope="col">Enrollment No</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                                <th scope="col">Contact No</th>
                                <th scope="col">Gender</th>
                                <th scope="col">Actions</th>
            </tr>
        </thead>
                  <tbody>
            @foreach ($student as $entry)
            <tr>
            <td>{{ $entry->roll_no }}</td>
            <td>{{ $entry->application_no }}</td>
            <td>{{ $entry->enrollment_no }}</td>
            <td>{{ $entry->name }}</td>
                <td>{{ $entry->email }}</td>
                <td>{{ $entry->contact_no }}</td>
                <td>{{ $entry->gender }}</td>
                <td><a href="{{route('editStudentEntry',$entry->id)}}"><img src="{{ url('images/edit_icon.png') }}" class="action_icon_large" style="width:20px" ></a>

| <a href="{{route('destroyStudent',$entry->id)}}"><img src="{{ url('images/trash_icon.png') }}" class="action_icon_large" style="width:20px"></a></td>
            </tr>
            @endforeach
            </tbody>
            </table>
              </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection