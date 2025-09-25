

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
                            <h2 class="nk-block-title fw-normal">Books</h2>
                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                        <table class="datatable-init-export nowrap table"
                                    data-export-title="Export"  id="example">
                            <thead class="bort-none borpt-0">
                            <tr>
                                <th scope="col">Book Title</th>
                                <th scope="col">Subject</th>
                                <th scope="col">Individual cost</th>
                                <th scope="col">Author</th>
                                <th scope="col">Rach No</th>
                                <th scope="col">Publisher</th>
                                <th scope="col">Edition</th>
                                <th scope="col">Copies</th>

            </tr>
        </thead>
                  <tbody>
            @foreach ($books as $entry)
            <tr>
            <td>{{ $entry->book_name }}</td>
            <td>{{ $entry->subject->name }}</td>
            <td>{{ $entry->individual_cost }}</td>
            <td>{{ $entry->author }}</td>
            <td>{{ $entry->rach_no }}</td>
            <td>{{ $entry->publisher }}</td>
            <td>{{ $entry->edition }}</td>
            <td>{{ $entry->copies }}</td>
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
