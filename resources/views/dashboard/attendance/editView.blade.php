@extends('app')
 @section('content')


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
                                            <h2 class="nk-block-title fw-normal">Edit Attendance Record</h2>
                                        </div>
                                    </div>

                                    <div class="nk-block nk-block-lg">
                                        <div class="card">
                                            <div class="card-inner">
                                         
<form id="create-form" action="{{ route('saveEditAttendanceEntry') }}" method="POST" enctype="multipart/form-data">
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




      <div class="form-group col-md-4">
        <label for="name">Date:</label>
        <select name="attendence_id" id="attendence_id" class="form-control" required>
    <option></option>  
    </select>
      </div>



      <div class="col-md-12 mt-5">

      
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

</div>
   
      <input type="hidden" name="attendence_data" id="attendence_data"/>
      </div>

        <div id="studentsDiv">
        </div>

    
        

  <button type="submit" class="btn btn-primary">Submit</button>
</form>
                    </div>
                    </div>
                    </div>
                    </div> </div>
                    </div>
                    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

$(document).ready(function () {
  var attendanceData = {}

    var selectElement = $("#class_id");
    var attSelect = $("#attendence_id");
    var subjectDivs = $("#mytable");
    
    selectElement.on("change", function () {
      var selectedValue = $(this).val();
      console.log(selectedValue);
      $.ajax({
          url: "{{ route('getAttendence', ':id') }}".replace(':id', selectedValue),
          type: "GET",
          dataType: "json",
          success: function (data) {


            $.each(data.att, function (index, student) {
                var option = $('<option>', {
                value: student.id, 
                text: student.date
            });
            option.attr('data-id', student.attendance_data);
                attSelect.append(option);

          });
            },
          error: function (xhr, status, error) {
              console.error(error);
          },
      });
    attSelect.on("change", function () {

    var selectedOption = $(this).find("option:selected"); 
    var dataId = selectedOption.data("id"); 
    var subjectDivs = $("#mytable");
    subjectDivs.empty()

    var x = "<thead><tr><th>Student Name</th><th>Present</th><th>Absent</th><tr></thead>"
    subjectDivs.append(x);

    for (var studentId in dataId) {
    if (dataId.hasOwnProperty(studentId)) {
        console.log('Student ID:', studentId);
       
        studentData = dataId[studentId];
        attendanceData[studentId] = {
                            present: studentData.present,
                            absent: studentData.absent
                     };
        console.log('Present:', studentData.present);
        console.log('Absent:', studentData.absent);
        var subjectDiv = $('<tr data-id="'+studentId+'">').addClass("subject");
        subjectDiv.append('<td><input type="text" data-id="'+studentId+'"  style="width:50%" class="form-control col-md-5"  readonly name="subject_name[]" value="' + studentId + '" required></td>');
        subjectDiv.append('<td><input type="checkbox" data-id="'+studentId+'" ' + (studentData.present ? 'checked' : '') + ' value="'+studentData.present+'" name="present" ></td>');
        subjectDiv.append('<td><input type="checkbox" data-id="'+studentId+'"  ' + (studentData.absent ? 'checked' : '') + ' value="'+studentData.absent+'"  name="absent"></td>');

        subjectDivs.append(subjectDiv);

  


    }
    console.log(attendanceData)
    
}
subjectDivs.find('input[type="checkbox"]').on("click", function () {
    var checkbox = $(this);
    var studentId = checkbox.data("id");
    var dataType = checkbox.attr("name");
    attendanceData[studentId][dataType] = checkbox.is(":checked");
    console.log('Checkbox changed. Student ID:', studentId);
    console.log('Attendance Data:', attendanceData);
    
    $("#attendence_data").val(JSON.stringify(attendanceData));
    console.log($("#attendance_data").val())
});

    
});


                    
});
});

</script>
@endsection
