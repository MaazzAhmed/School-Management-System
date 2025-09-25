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
                                         
<form id="create-form" action="{{ route('saveAttendanceEntry') }}" method="POST"  class="form-validate is-alter"  enctype="multipart/form-data">
  @csrf

  <div class="row ">

      <div class="form-group col-md-4">
        <label for="name">Class:</label>
        <select name="class_id" id="class_id" class="form-control" required>
          <option>Select -- </option>
        @foreach ($classes as $entry)
        <option value="{{$entry->id}}">{{$entry->class_name}}</option>
        @endforeach
        </select>
      </div>

   
      <input type="hidden" name="attendence_data" id="attendence_data"/>

      </div>


      



      <div class="col-md-12">
  <div class="form-group"><label class="form-label" for="attendance-data">Attendance Data:</label></div>
  </div>


  <div class="col-md-12">
    <table class="table" id="mytable">
        <thead>
            <tr>
                <th>Student Name</th>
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
    var selectElement = $("#class_id");
    var studentSelect = $("#studentSelect");
    var subjectDivs = $("#mytable");


    selectElement.on("change", function () {
      var selectedValue = $(this).val();
      console.log(selectedValue);


      $.ajax({
          url: "{{ route('getStudents', ':id') }}".replace(':id', selectedValue),
          type: "GET",
          dataType: "json",
          success: function (data) {
            studentSelect.empty();

            var attendanceData = {};

                console.log(data.students);
                $.each(data.students, function (index, student) {
                console.log(student);
                    var subjectDiv = $('<tr data-id="'+student.id+'">').addClass("subject");
                    subjectDiv.append('<td><input type="text" data-id="'+student.id+'"  readonly name="subject_name[]"  class="form-control col-md-5" value="' + student.enrollment_no +" -- " +  student.name +  '" required></td>');
                    subjectDiv.append('<td><input type="checkbox" data-id="'+student.id+'" name="present" ></td>');
                    subjectDiv.append('<td><input type="checkbox" data-id="'+student.id+'"  name="absent"></td>');

                    subjectDivs.append(subjectDiv);


                    attendanceData[student.enrollment_no +" -- " +  student.name  ] = {
                            present: false,
                            absent: false
                    };

                    subjectDiv.find('input[type="checkbox"]').on("change", function () {
                    var checkbox = $(this);
                    var dataType = checkbox.attr("name");
                    attendanceData[student.enrollment_no +" -- " +  student.name ][dataType] = checkbox.is(":checked");
                    console.log(attendanceData);
                    $("#attendence_data").val(JSON.stringify(attendanceData));
                    });
                });
            },
          error: function (xhr, status, error) {
              console.error(error);
          },
      });

    });
});

</script>

@endsection
