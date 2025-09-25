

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
                                    data-export-title="Export"  id="example">
                            <thead class="bort-none borpt-0">
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Subject</th>
                                <th scope="col">File</th>
                                <th scope="col">Deadline</th>
                                <th scope="col">
                                    Actions
                                </th>
            </tr>
        </thead>
                  <tbody>
            @foreach ($assignments as $entry)
            <tr>
            <td>{{ $entry->name }}</td>
            <td>{{ $entry->subject->name }}</td>
                <td><a target="_blank" href="/files/assignments/{{ $entry->file_upload }}"> Assignment File</a></td>
                <td>{{ $entry->end_date }}</td>
                <td><a href="{{route('viewSubmissions',$entry->id)}}" class=" btn btn-info">View Submission</a>
                <a href="{{route('editAssEntry', $entry->id )}}"><img style="width:20px;" src="{{ url('images/edit_icon.png') }}" class="action_icon_large" ></a>

| <a href="{{route('destroyAssignments', $entry->id )}}"   ><img src="{{ url('images/trash_icon.png') }}" style="width:20px;" class="action_icon_large"></a></td>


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
