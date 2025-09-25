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


            <div class="contain">
                                        <h1 class="hh">Marksheet {{ $marksheet->exam_type}} Exam Session  - {{ $marksheet->classes->session->name }}</h1>


                                        <table class="tble" >
                                            <tr>
                                                <td class="pd" colspan="3"><span class="spn">Roll No:</span> {{$marksheet->student->roll_no}}</td>
                                                <td class="pd" colspan="6"><span class="spn">Class:</span> {{ $marksheet->classes->class_name }}</td>
                                            </tr>

                                            <tr>
                                                <td class="pd" colspan="6"><span class="spn">Registration number:</span> {{$marksheet->student->enrollment_no}}</td>
                                            </tr>
                                            <tr>
                                                <td class="pd" colspan="6"><span class="spn">Name:</span>{{ $marksheet->student->name }}</td>

                                            </tr>

                                            <tr style="background-color:#9d72ff; color:black ">
                                                <th class="th" colspan="2"> Subject</th>
                                                <th class="th" colspan="2"> Total Marks</th>
                                                <th class="th" colspan="2"> Obtained Marks</th>
                                            </tr>
                                            @foreach ($x['subjects'] as $subject => $details)
   
                                <tr style="color:black">
                                                <td class="td-text" colspan="2"> {{ $subject }}</td>
                                                <td class="td-text" colspan="2">  {{ $details['max_marks'] }}</td>
                                                <td class="td-text" colspan="2"> {{ $details['marks_obtained'] }}</td>
                                </tr>
                                            @endforeach 
                                            <tr style="background-color:#9d72ff ; color:black">
                                                <th class="th" colspan="3">Total Percentage: {{$x['percentage']}}</th>
                                                <th class="th" colspan="3">Grade: {{$x['grade']}} </th>
                                            </tr>

                                        </table>
                                    </div>



            </div>
        </div>
    </div>
</div>


<script>
var x= {{$marksheet['marksheet_data']}}
console.log({{$marksheet['marksheet_data']}}) 

</script>
&quot;