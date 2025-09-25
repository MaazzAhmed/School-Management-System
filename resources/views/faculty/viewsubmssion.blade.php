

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
                            <h2 class="nk-block-title fw-normal"></h2>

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
                                <th scope="col">Roll No</th>
                                <th scope="col">File</th>
                                <th scope="col">Submit Date</th>
                                <th scope="col">Marks</th>
            </tr>
        </thead>
                  <tbody>
            @foreach ($x as $entry)
            <tr>
            <td>{{ $entry->student->name }}</td>
            <td>{{ $entry->student->roll_no }}</td>
            <td><a target="_blank" href="/files/assignments/submit/{{ $entry->file }}"> Assignment File</a></td>
            <td>{{ $entry->submit_date }}</td>
            <td><form action="{{ route('updateMarks',$entry->id) }}" class="form-validate is-alter" method="POST">    @csrf
<input type="number" name="marks" value="{{$entry->marks}}" /> <button style="background:transparent;outline:none;border:0px;" type="submit" >save</button></form></td>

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
