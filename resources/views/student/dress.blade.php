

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
                            <h2 class="nk-block-title fw-normal">Dress Code</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">


                            @foreach ($dc as $schedule)

                            <div class="container">
                            <img src="/files/dresscode/{{$schedule->image}}" style="width:30%"/>
                            <h3>{{$schedule->heading}}</h3>
                            <hr/>
                            <h5>{{$schedule->subheading}}</h5>
                            <p>{{$schedule->description}}</p>
                            </div>
                            @endforeach

      
                            </div>
                        </div>
                    </div>


                </div>


                @endsection
