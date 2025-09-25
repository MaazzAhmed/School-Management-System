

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
                            <h2 class="nk-block-title fw-normal">Employees</h2>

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
                                <th scope="col"> Experience</th>
                                <th scope="col">Gender</th>
                                <th scope="col">Qualification</th>
                                <th scope="col">Joining Date</th>
                                <th scope="col">Actions</th>
            </tr>
        </thead>
                  <tbody>
            @foreach ($emp as $entry)
            <tr>
                
            <td><img src="/files/employee/images/{{ $entry->image_upload }}" style="width:30px;"/></td>
            <td>#{{ $entry->id }}</td>
                <td>{{ $entry->employee_name }}</td>
                <td>{{ $entry->mail_id }}</td>
                <td>{{ $entry->contact_no }}</td>
                <td>{{ $entry->experience }}</td>
                <td>{{ $entry->gender }}</td>
                <td>{{ $entry->qualification }}</td>  
                <td>{{ $entry->joining_date }}</td>  
                 <td><a href="{{route('editEmpEntry',$entry->id)}}"><img src="{{ url('images/edit_icon.png') }}" class="action_icon_large" style="width:20px" ></a>

| <a href="{{route('destroyEmp',$entry->id)}}"><img src="{{ url('images/trash_icon.png') }}" class="action_icon_large" style="width:20px"></a></td>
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
