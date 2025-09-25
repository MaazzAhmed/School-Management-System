<link rel="stylesheet" href="{{url('assets/css/dashlite324d.css?ver=3.1.0')}}">
    <link id="skin-default" rel="stylesheet" href="{{url('assets/css/theme324d.css?ver=3.1.0')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.5.0/css/fontawesome.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link href="{{ url('assets/select2/css/select2.min.css')}}" rel="stylesheet" />
<script src="{{ url('assets/select2/js/select2.min.js')}}"></script>
<script src="{{ url('assets/js/script.js')}}"> </script>

 <div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">

<div class="consting">
           <div class="voucher-header">
               <div class="voucher-title">Fee Voucher</div>
               <div class="voucher-subtitle">{{$feeVouchers->student->school->name}}</div>
           </div>

           <div class="voucher-details">
               <div class="row rrs">
                   <div class="col-4 col-labelss">Student Name:</div>
                   <div class="col-8">{{$feeVouchers->student->name}}</div>
               </div>
               <div class="row rrs">
                   <div class="col-4 col-labelss">Student ID:</div>
                   <div class="col-8">{{$feeVouchers->student->roll_no}}</div>
               </div>
               <div class="row rrs">
                   <div class="col-4 col-labelss">Batch:</div>
                   <div class="col-8">{{$feeVouchers->class->session->name}}</div>
               </div>
               <div class="row rrs">
                   <div class="col-4 col-labelss">Due Date:</div>
                   <div class="col-8">{{$feeVouchers->free_payment_to}}</div>
               </div>
               <div class="row rrs">
                   <div class="col-4 col-labelss">Fee Type:</div>
                   <div class="col-8">{{$feeVouchers->fee_type}}</div>
               </div>
           </div>

           <table class="table">
               <thead>
                   <tr>
                       <th>Description</th>
                       <th>Amount (USD)</th>
                   </tr>
               </thead>
               <tbody>
                   <tr>
                       <td>Tuition Fee</td>
                       <td>{{$feeVouchers->tution_Fee}}</td>
                   </tr>
                   <tr>
                       <td>Remaining Balance</td>
                       <td>{{$feeVouchers->due_fee}}</td>
                   </tr>
                  
               </tbody>
           </table>

           <div class="voucher-total">
               Total Amount: {{$feeVouchers->total_Fee}}
           </div>
       </div>
   </div>

   <br/>
   <br/>