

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
                            All Entries                        </h5>

                            <a href="{{ route('createRoleEntry') }}" class="btn btn-primary float-right">Create Entry</a>

                    </div>
                    <br/>
                    
                    <div class="table-responsive" style="overflow-x:auto;">
                        <table  id="example" class="table table-hover text-vertical-middle mb-0">
                            <thead class="bort-none borpt-0">
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Created At</th>
            </tr>
        </thead>

                  <tbody>
            @foreach ($roles as $entry)
            <tr>
                <td>{{ $entry->name }}</td>
                <td>{{ $entry->created_on }}</td>
            </tr>
            @endforeach

            </tbody>
                            </table>
                        
                        </div>
                    </div>
                    </div>
                    </div>
                    </div>

           
