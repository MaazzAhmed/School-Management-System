

<link rel="stylesheet" href="
    https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css
    "/>
<link rel="stylesheet" href="
    https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css
    "/>


  <div class="row " style="justify-content:center;">
        <div class="col-lg-12 ">
            <div class="card mb-30">
                <div class="card-body">
                    <div >
                        <h5 class="card-title">
                            All Subjects                        </h5>

                            <a href="{{ route('createTimeTableEntry') }}" class="btn btn-primary float-right">Add New Employee</a>

                    </div>
                    <br/>
                    
                    <div class="table-responsive" style="overflow-x:auto;">
                        <table  id="example" class="table table-hover text-vertical-middle mb-0">
                            <thead class="bort-none borpt-0">
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Teacher</th>
                                <th scope="col"> Class</th>
            </tr>
        </thead>
                  <tbody>
            @foreach ($sub as $entry)
            <tr>
                <td>{{ $entry->name }}</td>
                <td>{{ $entry->faculty->faculty_name }}</td>
                <td>{{ $entry->class->class_name }}</td>
            </tr>
            @endforeach

            </tbody>
                            </table>
                        
                        </div>
                    </div>
                    </div>
                    </div>
                    </div>

           
