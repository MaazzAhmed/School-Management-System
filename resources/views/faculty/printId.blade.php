
<link rel="stylesheet" href="{{url('assets/css/dashlite324d.css?ver=3.1.0')}}">
    <link id="skin-default" rel="stylesheet" href="{{url('assets/css/theme324d.css?ver=3.1.0')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.5.0/css/fontawesome.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link href="{{ url('assets/select2/css/select2.min.css')}}" rel="stylesheet" />
<script src="{{ url('assets/select2/js/select2.min.js')}}"></script>
<script src="{{ url('assets/js/script.js')}}"> </script>

 <style>
        
.bbscctt {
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
  </div>

            </div>
            </div>
            </div>