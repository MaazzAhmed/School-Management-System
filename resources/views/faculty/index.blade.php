
@extends('app')
 @section('content')

 <style>
        
        .bbcctt {
    font-family: Arial, sans-serif;
    background-color: #f0f0f0;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

    </style>


 <div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
          
            <div class="bbcctt">  
    <div class="cardst p-4">
        <div class="school-na">{{$faculty->school->name}}</div>
        <img src="/files/faculty/images/{{$faculty->faculty_image_upload}}" alt="Student Photo" class="student-photso">
        <hr>
        <div class="cardst-content">
            <div class="student-infs">
                <span>Faculty Name: &nbsp;</span> 
                <span class="studentss-name">  {{$faculty->faculty_name}}</span>
            </div>
            <div class="student-infs">
                <span>Faculty ID:&nbsp;</span>
                <span class="studentss-name">#{{$faculty->faculty_code}}</span>
            </div>
            <div class="student-infs">
                <span>Area Of Interest: &nbsp;</span>
                <span class="studentss-name">{{$faculty->interest_area}}</span>
            </div>
           
        </div>

    </div>
  <a href="{{route('facprintId')}}" class="btn btn-primary m-5">Print Id Card</a>

  </div>


            </div>
            </div>
            </div>
            @endsection