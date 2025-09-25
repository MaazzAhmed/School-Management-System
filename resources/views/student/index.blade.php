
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
        <div class="school-na">{{$student->school->name}}</div>
        <img src="/files/student/images/{{$student->image}}" alt="Student Photo" class="student-photso">
        <hr>
        <div class="cardst-content">
            <div class="student-infs">
                <span>Student Name: &nbsp;</span> 
                <span class="studentss-name">  {{$student->name}}</span>
            </div>
            <div class="student-infs">
                <span>Student ID:&nbsp;</span>
                <span class="studentss-name">#{{$student->roll_no}}</span>
            </div>
            <div class="student-infs">
                <span>Major: &nbsp;</span>
                <span class="studentss-name">{{$student->class->class_name}}</span>
            </div>
          
        </div>
        
    </div>
  <a href="{{route('stu_printId')}}" class="btn btn-primary m-5">Print Id Card</a>
     </div>


            </div>
            
            </div>
            </div>
            @endsection