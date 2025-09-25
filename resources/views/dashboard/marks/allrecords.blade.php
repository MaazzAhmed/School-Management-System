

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
                            All Faculty Members                        </h5>

                            <a href="{{ route('createStudentEntry') }}" class="btn btn-primary float-right">Add New Employee</a>

                    </div>
                    <br/>
                    
                    <div class="table-responsive" style="overflow-x:auto;">
                        <table  id="example" class="table table-hover text-vertical-middle mb-0">
                            <thead class="bort-none borpt-0">
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Contact No</th>
                                <th scope="col"> Experience</th>
                                <th scope="col">Gender</th>
                                <th scope="col">Area Of Interest</th>
                                <th scope="col">Joining Date</th>
            </tr>
        </thead>
                  <tbody>
            @foreach ($student as $entry)
            <tr>
                <td>{{ $entry->name }}</td>
                <td>{{ $entry->email }}</td>
                <td>{{ $entry->class_id }}</td>
                <td>{{ $entry->gender }}</td>
            </tr>
            @endforeach

            </tbody>
                            </table>
                        
                        </div>
                    </div>
                    </div>
                    </div>
                    </div>

           
