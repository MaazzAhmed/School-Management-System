
<style>
  label{
    text-transform:capitalize !important;
    font-weight:bold;
  }
  </style>


<link rel="stylesheet" href="
    https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css
    "/>
<link rel="stylesheet" href="
    https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css
    "/>

<div class="row " style="justify-content:center;">
        <div class="col-lg-12 ">
            <div class="card mb-30 shadow">
                <div class="card-body">
                    <div >
                        <h5 class="card-title">
                            <b>Enter New Table</b></h5>
                    </div>
                    <br/>


<form id="create-form" action="{{ route('saveAttendanceEntry') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row ">

      <div class="form-group col-md-4">
        <label for="name">Class:</label>
        <select name="class_id" id="class_id" class="form-control" required>
        @foreach ($classes as $entry)
        <option value="{{$entry->id}}">{{$entry->class_name}}</option>
        @endforeach
        </select>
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
                    </div>
                    </div>








<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

$(document).ready(function () {
    var selectElement = $("#class_id");
    var studentSelect = $("#studentSelect");
    var subjectDivs = $("#studentsDiv");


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
                    var subjectDiv = $('<div data-id="'+student.id+'">').addClass("subject");
                    subjectDiv.append('<input type="text" data-id="'+student.id+'"  readonly name="subject_name[]" value="' + student.enrollment_no + '" required>');
                    subjectDiv.append('<input type="checkbox" data-id="'+student.id+'" name="present" >');
                    subjectDiv.append('<input type="checkbox" data-id="'+student.id+'"  name="absent">');

                    subjectDivs.append(subjectDiv);


                    attendanceData[student.id] = {
                            present: false,
                            absent: false
                    };

                    subjectDiv.find('input[type="checkbox"]').on("change", function () {
                    var checkbox = $(this);
                    var dataType = checkbox.attr("name");
                    attendanceData[student.id][dataType] = checkbox.is(":checked");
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