<!DOCTYPE html>
<html>
<head>
  <style>
    label{
      text-transform:capitalize !important;
      font-weight:bold;
    }
  </style>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css"/>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css"/>
</head>
<body>
  <div class="row " style="justify-content:center;">
    <div class="col-lg-12 ">
      <div class="card mb-30 shadow">
        <div class="card-body">
          <div>
            <h5 class="card-title">
              <b>Enter New Student</b></h5>
          </div>
          <br/>

          <form id="marksForm" action="{{ route('editMarkSheet') }}"  method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
              <div class="form-group col-md-4">
                <label for="name">Class:</label>
                <select name="class_id" id="class_id" class="form-control" required>
                  @foreach ($classes as $entry)
                    <option value="{{$entry->id}}">{{$entry->class_name}} -  {{$entry->session_id}}</option>
                  @endforeach
                </select>
              </div>

              <div class="form-group col-md-4">
                <label for="name" >Exam Type:</label>
                <select id="exam_type" name="exam_type" class="form-control">
                  <option value="Monthly">Monthly</option>
                  <option value="Quarterly">Quarterly</option>
                  <option value="Final">Final</option>
                </select>
              </div>

              <input type="hidden" name="marksheet_data" id="marksheet_data"/>

              <div class="form-group col-md-4">
                <label for="name" >Student:</label>
                <select id="studentSelect" name="student_id" class="form-control">
                  <option value="">Select a Student</option>
                </select>
              </div>
            </div>

            <div id="subjectDivs">
            </div>

            <div class="form-group col-md-4">
              <label for="name">Total Marks :</label>
              <input type="number" id="totalMarks" readonly class="form-control" name="total_marks"/>
            </div>

            <div class="form-group col-md-4">
              <label for="name"> Marks Obtained :</label>
              <input type="number" id="totalMarksObtained" readonly class="form-control" name="total_marks_obtained"/>
            </div>

            <div class="form-group col-md-4">
              <label for="name"> Grade :</label>
              <input type="text" id="grade" readonly class="form-control" name="grade"/>
            </div>

            <div class="form-group col-md-4">
              <label for="name"> percentage :</label>
              <input type="text" id="percentage" readonly class="form-control" name="percentage"/>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function () {
      var marksData = {};
      var allData = {};
      var selectElement = $("#class_id");
      var studentSelect = $("#studentSelect");
      var subjectDivs = $("#subjectDivs");

      function khalid() {
        var totalMarks = 0;
        var totalMarksObtained = 0;

        $(".subject").each(function (index, subjectDiv) {
          var marksObtained = parseInt($(subjectDiv).find('input[name="marks_obtained"]').val(), 10);
          var maxMarks = parseInt($(subjectDiv).find('input[name="max_marks"]').val(), 10);

          totalMarks += maxMarks;
          totalMarksObtained += marksObtained;
        });

        var percentage = (totalMarksObtained / totalMarks) * 100;

        var grade = "";
        if (percentage >= 90) {
          grade = "A+";
        } else if (percentage >= 80) {
          grade = "A";
        } else if (percentage >= 70) {
          grade = "B";
        } else if (percentage >= 60) {
          grade = "C";
        } else {
          grade = "F";
        }

        $("#totalMarks").val(totalMarks);
        $("#totalMarksObtained").val(totalMarksObtained);
        $("#grade").val(grade);
        $("#percentage").val(percentage.toFixed(2) + "%");
      }

      // Event delegation for dynamically added inputs
      $(document).on('change', '.subject input[type="number"]', function () {
        var checkbox = $(this);
        var subjectDiv = checkbox.closest('.subject');
        var subjectName = subjectDiv.find('input[name="subject_name"]').val();

        var dataType = checkbox.attr('name');
        var marks = parseFloat(checkbox.val()) || 0;

        // Update marksData for the corresponding subject
        marksData[subjectName] = {
          max_marks: 100,
          marks_obtained: marks,
          subject_id: jsonObject.subjects[subjectName].subject_id
        };

        // Update allData
        allData['subjects'] = marksData;
        allData['total_marks'] = parseFloat($("#totalMarks").val()) || 0;
        allData['totalMarksObtained'] = parseFloat($("#totalMarksObtained").val()) || 0;
        allData['grade'] = $("#grade").val();
        allData['percentage'] = $("#percentage").val();

        // Update the hidden input with the new data
        $("#marksheet_data").val(JSON.stringify(allData));

        console.log(allData);
      });

      selectElement.on("change", function () {
        var selectedValue = $(this).val();
        console.log(selectedValue);

        subjectDivs.empty();

        $.ajax({
          url: "{{ route('getStudents', ':id') }}".replace(':id', selectedValue),
          type: "GET",
          dataType: "json",
          success: function (data) {
            studentSelect.empty();
            var marksData = {};

            $.each(data.students, function (index, student) {
              studentSelect.append($('<option>', {
                value: student.id,
                text: student.name
              }));
            });

            $.each(data.subjects, function (index, subject) {
              var subjectDiv = $("<div>").addClass("subject");
              subjectDiv.append('<input type="text" readonly name="subject_name" value="' + subject.name + '" required>');
              subjectDiv.append('<input type="number" name="max_marks" min=0 max=100 value="100" required>');
              subjectDiv.append('<input type="number" id=' + subject.name + ' onchange="khalid()" value=0 class="inputDiv" name="marks_obtained" min=0 max=100 required>');

              subjectDivs.append(subjectDiv);

              var x = subject.name; // Declare x within the loop.
              console.log(x);

              var totalMarks = 0;
              var totalMarksObtained = 0;

              marksData[x] = {
                max_marks: 100,
                marks_obtained: 0,
                subject_id: subject.id
              };

              subjectDiv.find('input[type="number"]').on("change", function () {
                var checkbox = $(this);
                var dataType = checkbox.attr("name");
                marksData[x][dataType] = checkbox.val();
                allData['grade'] = $("#grade").val();
                allData['percentage'] = $("#percentage").val();
                allData['subjects'] = marksData;

                $(".subject").each(function (index, subjectDiv) {
                  var marksObtained = parseFloat($(subjectDiv).find('input[name="marks_obtained"]').val()) || 0;
                  var maxMarks = parseFloat($(subjectDiv).find('input[name="max_marks"]').val()) || 0;

                  totalMarks += maxMarks;
                  totalMarksObtained += marksObtained;
                });

                allData['total_marks'] = $("#totalMarks").val();
                allData['totalMarksObtained'] = $("#totalMarksObtained").val();
                $("#marksheet_data").val(JSON.stringify(allData));

                console.log(allData);
              });
            });
          },
          error: function (xhr, status, error) {
            console.error(error);
          },
        });
      });

      studentSelect.on("change", function () {
        var selectedValue = $(this).val();
        var classs = $("#class_id").val();
        var exam = $("#exam_type").val();

        // Prepare the data to be sent in the AJAX request
        var requestData = {
          student: selectedValue,
          class: classs,
          exam: exam
        };

        $.ajax({
          url: "{{ route('getMarksheet') }}",
          type: 'GET',
          dataType: 'json',
          data: requestData,
          success: function (response) {
            console.log('AJAX GET request successful');
            console.log('Response:', response);
            console.log(response['marksheet']['marksheet_data']);
            const jsonObject = JSON.parse(response['marksheet']['marksheet_data']);
            console.log(jsonObject['subjects']);

            for (const subject in jsonObject.subjects) {
              console.log(subject);
              $("#" + subject).val(jsonObject.subjects[subject].marks_obtained);
              console.log("#" + subject);
            }

            $("#totalMarks").val(jsonObject["total_marks"]);
            $("#totalMarksObtained").val(jsonObject["totalMarksObtained"]);
            $("#grade").val(jsonObject["grade"]);
            $("#percentage").val(jsonObject["percentage"] + "%");
          },
          error: function (xhr, status, error) {
            console.error('AJAX GET request failed');
            console.error('Error:', error);
          }
        });
      });
    });
  </script>
</body>
</html>
