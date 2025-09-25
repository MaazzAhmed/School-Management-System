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
                            <h2 class="nk-block-title fw-normal">Fee</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                                <table class="datatable-init-export nowrap table"
                                    data-export-title="Export">
                            <thead class="bort-none borpt-0">
                            <tr>
                            <th scope="col">Voucher Id</th>
                                <th scope="col">Amount</th>
                                <th scope="col">Due Date</th>
                                <th scope="col">Fee Type</th>
                                <th scope="col">Actions</th>
            </tr>
        </thead>
                  <tbody>
                  @foreach ($fees as $schedule)
            <tr>
                <td class="hhtd">#{{ $schedule->id }}</td>
                <td class="hhtd">{{ $schedule->total_Fee }} </td>
                <td class="hhtd">{{ $schedule->free_payment_to }}</td>
                    <td class="hhtd">{{ $schedule->fee_type }} </td>
                    <td><a href="{{route('editFeeEntry',$schedule->id)}}"><img src="{{ url('images/edit_icon.png') }}" class="action_icon_large" style="width:20px" ></a>

| <a href="{{route('destroyFee',$schedule->id)}}"><img src="{{ url('images/trash_icon.png') }}" class="action_icon_large" style="width:20px"></a></td>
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

           
