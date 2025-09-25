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
                            <h2 class="nk-block-title fw-normal">Payments</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                                <table class="datatable-init-export nowrap table"
                                    data-export-title="Export" >
                            <thead class="bort-none borpt-0">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Amount</th>
                                <th scope="col">Amount Paid</th>
                                <th scope="col">Amount Remaining</th>
                                <th scope="col">Date</th>
                                <th scope="col">Action</th>
            </tr>
        </thead>
                  <tbody>
            @foreach ($fees as $entry)
            <tr>
                <td>#{{ $entry->id }}</td>
                <td>{{ $entry->fees->total_Fee }}</td>
                <td>{{ $entry->amont_paid }}</td>
                <td>{{ $entry->amount_remaining}}</td>
                <td>{{ $entry->created_on }}</td>

                <td>
 <a href="{{route('destroyPay',$entry->id)}}"><img src="{{ url('images/trash_icon.png') }}" class="action_icon_large" style="width:20px"></a></td>
            </tr>            @endforeach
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


