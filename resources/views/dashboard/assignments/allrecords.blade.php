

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
                                <table class="datatable-init-export nowrap table"
                                    data-export-title="Export">
                                    <thead>
                                        <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Teacher</th>
                                <th scope="col"> Class</th>
                                <th scope="col"> Start Date</th>
                                <th scope="col"> End Date</th>
                                <th scope="col"> Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($ass as $entry)
                                        <tr>
                                            <td>{{ $entry->name }}</td>
                                            <td>{{ $entry->faculty->faculty_name }}</td>
                                            <td>{{ $entry->class->class_name }}</td>
                                            <td>{{ $entry->start_date }}</td>
                                            <td>{{ $entry->end_date }}</td>
                                            <td><a href="edit-faculty.php?st_id=2323"><img src="{{ url('images/edit_icon.png') }}" class="action_icon_large" ></a>

                                                | <a href="delete"><img src="{{ url('images/trash_icon.png') }}" class="action_icon_large"></a></td>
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
