@extends('app')
 @section('content')

 <div class="nk-content ">
                    <div class="container-fluid">
                        <div class="nk-content-inner">
                            <div class="nk-content-body">
                                <div class="components-preview wide-md mx-auto">
                                    <div class="nk-block-head nk-block-head-lg wide-sm">
                                        <div class="nk-block-head-content">
                                            <div class="nk-block-head-sub"><a class="back-to" href="./"><em class="icon ni ni-arrow-left"></em><span>Dashboard</span></a></div>
                                            <h2 class="nk-block-title fw-normal"></h2>
                                        </div>
                                    </div>
                                    
                                    <div class="contain">     


<form id="marksForm" action="{{ route('saveMarksheet') }}"  method="POST" enctype="multipart/form-data">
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



       <div class="form-group col-md-4">
  <label for="name" >Student:</label>
  <select id="studentSelect" name="student_id" class="form-control">
  <option value="">Select a Student</option>
  </select>
  </div>


</div>

<table id="mytables" class="table">


<tr style="background-color:#9d72ff; color:black">
                   <th class="th"> Subject</th>
                   <th class="th"> Total Marks</th>
                   <th class="th"> Obtained Marks</th>
               </tr>

             

</table>
  
              
           </table>

  

    <div id="subjectDivs">
    </div>

<div class="row">
<div class="form-group col-md-3">
        <label for="name">Total Marks :</label>
        <input type="number" id="totalMarks" readonly class="form-control" name="total_marks"/>
      </div>

      <input type="hidden" name="marksheet_data" id="marksheet_data"/>

      
<div class="form-group col-md-3">
        <label for="name"> Marks Obtained :</label>
        <input type="number" id="totalMarksObtained" readonly class="form-control" name="total_marks_obtained"/>
      </div>


      <div class="form-group col-md-3">
        <label for="name"> Grade :</label>
        <input type="text" id="grade" readonly class="form-control" name="grade"/>
      </div>

      <div class="form-group col-md-3">
        <label for="name"> percentage :</label>
        <input type="text" id="percentage" readonly class="form-control" name="percentage"/>
      </div>

</div>
   
  <button  type="submit "class="btn btn-primary mb-5">Submit</button>
</form>
</div>

</div>
</div>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>


function khalid(){
var marksData= {}

  var checkbox = $(this);
   

  console.log("Khalid ")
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




  $(document).ready(function () {
    var marksData = {}
    var allData = {}
    var selectElement = $("#class_id");
    var studentSelect = $("#studentSelect");
    var subjectDivs = $("#mytables");


    selectElement.on("change", function () {
      var selectedValue = $(this).val();
      console.log(selectedValue);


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
    var subjectDiv = $("<tr>").addClass("subject");
    subjectDiv.append('<td><input type="text" class="form-control col-md-12" readonly name="subject_name" value="' + subject.name + '" required></td>');
    subjectDiv.append('<td><input type="number" class="form-control col-md-12" name="max_marks" min=0 max=100 value="100" required></td>');
    subjectDiv.append('<td><input type="number" class="form-control col-md-12" onchange="khalid()" value=0 class="inputDiv" name="marks_obtained" min=0 max=100 required> </td>');

    subjectDivs.append(subjectDiv);

    var x =  subject.name; // Declare x within the loop.
    console.log(x);

    var totalMarks = 0;
    var totalMarksObtained = 0;
    
    marksData[x] = {
        max_marks: 100,
        marks_obtained: 0,
        subject_id : subject.id
    };

    subjectDiv.find('input[type="number"]').on("change", function () {
        var checkbox = $(this);
        var dataType = checkbox.attr("name");
        marksData[x][dataType] = checkbox.val();
        allData['grade'] = $("#grade").val();
        allData['percentage'] = $("#percentage").val();
        allData['subjects'] = marksData

        $(".subject").each(function (index, subjectDiv) {
        var marksObtained = parseFloat($(subjectDiv).find('input[name="marks_obtained"]').val()) || 0;
        var maxMarks = parseFloat($(subjectDiv).find('input[name="max_marks"]').val()) || 0;

        totalMarks += maxMarks;
        totalMarksObtained += marksObtained;
    });

    allData['total_marks'] = $("#totalMarks").val()
    allData['totalMarksObtained'] = $("#totalMarksObtained").val()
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

});



</script>

@endsection
