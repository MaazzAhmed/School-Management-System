

@extends('app')
 @section('content')


<style>
  label{
    text-transform:capitalize !important;
    font-weight:bold;
  }
  </style>


<br>
<br>
<br>

<div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body">
                                <div class="components-preview wide-md mx-auto">
                                    <div class="nk-block-head nk-block-head-lg wide-sm">
                                        <div class="nk-block-head-content">
                                            <div class="nk-block-head-sub"><a class="back-to" href="./"><em class="icon ni ni-arrow-left"></em><span>Dashboard</span></a></div>
                                            <h2 class="nk-block-title fw-normal">Add Attendance</h2>
                                        </div>
                                    </div>




                                    <div class="nk-block nk-block-lg">
                                        <div class="card">
                                            <div class="card-inner">
                                         
<form id="create-form" action="{{ route('empstoreAttendanceEntry') }}" method="POST"  class="form-validate is-alter"  enctype="multipart/form-data">
  @csrf

  <div class="row ">

      <input type="hidden" name="attendence_data" id="attendence_data"/>

      </div>


      



      <div class="col-md-12">
  <div class="form-group"><label class="form-label" for="attendance-data">Attendance Data:</label></div>
  </div>


  <div class="col-md-12">
    <table class="table" id="mytable">
        <thead>
            <tr>
                <th>Employee Name</th>
                <th>Present</th>
                <th>Absent</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
</table>


      
        <div id="studentsDiv">
        

        </div>

    

  <button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>
</div>
</div></div>
</div>
</div>
</div>






<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>


$(document).ready(function () {
    var subjectDivs = $("#mytable");
    var attendanceData = {};

    var facultyData = {!! json_encode($faculty) !!};

    $.each(facultyData, function (index, faculty) {
        var subjectDiv = $('<tr data-id="' + faculty.id + '">').addClass("subject");
        subjectDiv.append('<td>' + faculty.employee_name + '</td>');
        subjectDiv.append('<td><input type="checkbox" data-id="' + faculty.id + '" name="present"></td>');
        subjectDiv.append('<td><input type="checkbox" data-id="' + faculty.id + '" name="absent"></td>');

        subjectDivs.append(subjectDiv);

        attendanceData[faculty.faculty_name] = {
            present: false,
            absent: false
        };

   
            subjectDiv.find('input[type="checkbox"]').on("change", function () {
                    var checkbox = $(this);
                    var dataType = checkbox.attr("name");
                    attendanceData[faculty.faculty_name][dataType] = checkbox.is(":checked");
                    console.log(attendanceData);
                    $("#attendence_data").val(JSON.stringify(attendanceData));
                    });

        });
});
</script>
@endsection
