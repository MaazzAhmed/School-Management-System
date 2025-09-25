
@extends('app')
 @section('content')


 <div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">

@if(count($monthly) > 0)

<h3  class="hdd">Monthly Exam Schedule</h3>

    <table  class="tabels">
        <thead>
        <tr>
                <th class="tbhd">Date</th>
                <th class="tbhd">Timing</th>
                <th class="tbhd">Venue</th>
                <th class="tbhd">Subject</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($monthly as $schedule)
            <tr>
                <td class="hhtd">{{ $schedule->from_date }}</td>
                    <td class="hhtd">{{ $schedule->start_time }} - {{ $schedule->end_time }}</td>
                    <td class="hhtd">{{ $schedule->venue }} </td>
                    <td class="hhtd">{{ $schedule->subject->name }} </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<!-- Display Quarterly Exam Schedule -->
@if(count($quarterly) > 0)
<h3  class="hdd">Quarterly Exam Schedule</h3>

    <table  class="tabels">
        <thead>
            <tr>
                <th  class="tbhd">Date</th>
                <th class="tbhd">Timing</th>
                <th class="tbhd">Venue</th>
                <th class="tbhd">Subject</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($quarterly as $schedule)
                <tr>
                <td class="hhtd">{{ $schedule->from_date }}</td>
                    <td class="hhtd">{{ $schedule->start_time }} - {{ $schedule->end_time }}</td>
                    <td class="hhtd">{{ $schedule->venue }} </td>
                    <td class="hhtd">{{ $schedule->subject->name }} </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<!-- Display Final Exam Schedule -->
@if(count($final) > 0)
<h3  class="hdd">Final Exam Schedule</h3>

    <table  class="tabels">
        <thead>
        <tr>
                <th class="tbhd">Date</th>
                <th class="tbhd">Timing</th>
                <th class="tbhd">Venue</th>
                <th class="tbhd">Subject</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($final as $schedule)
            <tr>
                <td class="hhtd">{{ $schedule->from_date }}</td>
                    <td class="hhtd">{{ $schedule->start_time }} - {{ $schedule->end_time }}</td>
                    <td class="hhtd">{{ $schedule->venue }} </td>
                    <td class="hhtd">{{ $schedule->subject->name }} </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

</div>
</div>
</div>
</div>
@endsection