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
                            <h2 class="nk-block-title fw-normal">Expenses</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                                <table class="datatable-init-export nowrap table"
                                    data-export-title="Export">
                            <thead class="bort-none borpt-0">
                            <tr>
                            <th scope="col">Id</th>
                            <th scope="col">Title</th>
                                <th scope="col">Amount</th>
                                <th scope="col">Date</th>
                                <th scope="col">Paid To</th>
                                <th scope="col">Type</th>
                                <th scope="col">Actions</th>
            </tr>
        </thead>
                  <tbody>
            @foreach ($expenses as $entry)
            <tr>
            <td>#{{ $entry->id }}</td>
            <td>{{ $entry->title }}</td>
                <td>{{ $entry->amount }}</td>
                <td>{{ $entry->date }}</td>
                <td>{{ $entry->{'paid to'} }}</td>
                <td>{{ $entry->type }}</td>
                <td><a href="{{route('editExpEntry',$entry->id)}}"><img src="{{ url('images/edit_icon.png') }}" class="action_icon_large" style="width:20px" ></a>

| <a href="{{route('destroyExpEntry',$entry->id)}}"><img src="{{ url('images/trash_icon.png') }}" class="action_icon_large" style="width:20px"></a></td>
</tr>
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

           