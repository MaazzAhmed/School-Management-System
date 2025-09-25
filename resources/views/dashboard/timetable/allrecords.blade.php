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
                            <h2 class="nk-block-title fw-normal">Timetables</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                        <table  id="example" class="table table-hover text-vertical-middle mb-0">
                            <thead class="bort-none borpt-0">
                            <tr>
                                <th scope="col">Teacher</th>
                                <th scope="col"> Class</th>
                                <th scope="col"> Day</th>
                                <th scope="col"> Starts</th>
                                <th scope="col"> Ends</th>
                                <th scope="col"> Venue</th>
            </tr>
        </thead>
                  <tbody>
            @foreach ($sub as $entry)
            <tr>
                <td>{{ $entry->faculty->faculty_name }}</td>
                <td>{{ $entry->class->class_name }}</td>
                <td>{{ $entry->day }}</td>
                <td>{{ $entry->start_time }}</td>
                <td>{{ $entry->end_time }}</td>
                <td>{{ $entry->venue }}</td>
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
           
