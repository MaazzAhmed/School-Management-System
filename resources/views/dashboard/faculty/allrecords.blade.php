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
                            <h2 class="nk-block-title fw-normal">Faculty</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                                <table class="datatable-init-export nowrap table"
                                    data-export-title="Export">
                            <thead class="bort-none borpt-0">
                            <tr>
                            <th scope="col">Image</th>
                            <th scope="col">Id</th>
                                   <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Contact No</th>
                                <th scope="col">Total Experience</th>
                                <th scope="col">Gender</th>
                                <th scope="col">Area Of Interest</th>
                                <th scope="col">Joining Date</th>
                                <th scope="col">Actions</th>
            </tr>
        </thead>
                  <tbody>
            @foreach ($faculty as $entry)
            <tr>
            <td><img src="/files/faculty/images/{{ $entry->faculty_image_upload }}" style="width:30px;"/></td>
            <td>#{{ $entry->id }}</td>
                <td>{{ $entry->faculty_name }}</td>
                <td>{{ $entry->mail_id }}</td>
                <td>{{ $entry->contact_no }}</td>
                <td>{{ $entry->total_experience }}</td>
                <td>{{ $entry->gender }}</td>
                <td>{{ $entry->interest_area }}</td>
                <td>{{ $entry->created_on }}</td>
                <td><a href="{{route('editFacultyEntry',$entry->id)}}"><img src="{{ url('images/edit_icon.png') }}" class="action_icon_large" style="width:20px" ></a>

| <a href="{{route('destroyFac',$entry->id)}}"><img src="{{ url('images/trash_icon.png') }}" class="action_icon_large" style="width:20px"></a></td>
</tr>            @endforeach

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

           

           
