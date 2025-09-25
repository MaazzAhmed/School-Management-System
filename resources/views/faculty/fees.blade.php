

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
                            <h2 class="nk-block-title fw-normal">Fee Vouchers</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                        <table class="datatable-init-export nowrap table"
                                    data-export-title="Export"  id="example">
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
           
                  @foreach ($feeVouchers as $schedule)
            <tr>
                <td class="hhtd">#{{ $schedule->id }}</td>
                <td class="hhtd">{{ $schedule->total_Fee }} </td>
                <td class="hhtd">{{ $schedule->free_payment_to }}</td>
                    <td class="hhtd">{{ $schedule->fee_type }} </td>
                    <td class="hhtd"><a href="{{ route('viewVoucher', $schedule->id) }}">Print</a></td>
                </tr>
            @endforeach
            </tbody>
                            </table>
                            </div>
                        </div>
                    </div>


                </div>






                <div class="components-preview wide-md mx-auto mt-5">
                    <div class="nk-block-head nk-block-head-lg wide-sm">
                        <div class="nk-block-head-content">
                           
                            <h2 class="nk-block-title fw-normal">Fee Ledger</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                        <table class="datatable-init-export nowrap table"
                                    data-export-title="Export"  id="example">
                            <thead class="bort-none borpt-0">
                            <tr>
                                <th scope="col">Payment ID</th>
                                <th scope="col">Voucher ID</th>
                                <th scope="col">Total</th>
                                <th scope="col">Amount Paid</th>
                                <th scope="col">Amount Remainig</th>
            </tr>
        </thead>
                  <tbody>
           
                  @foreach ($paymentVouchers as $schedule)
            <tr>
                <td class="hhtd">#{{ $schedule->id }}</td>
                <td class="hhtd">{{ $schedule->fee_id }} </td>
                <td class="hhtd">{{ $schedule->fees->total_Fee }}</td>
                <td class="hhtd">{{ $schedule->amont_paid }} </td>
                <td class="hhtd">{{ $schedule->amount_remaining }} </td>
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
