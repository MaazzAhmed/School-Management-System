
@extends('app')
 @section('content')


 <div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
          

            <h3 class="hdd">Class Time Table</h1>

<table id="mytable"  class="tabels">

<thead>
    <tr  class="main-row">
    <th class="tbhd">Day</th>
    <th class="tbhd">S1</th>
    <th class="tbhd">S2</th>
    <th class="tbhd">S3</th>
    <th class="tbhd">S4</th>
    <th class="tbhd">S5</th>
    </tr>

</thead>
<tbody>

<tr id="Monday">
    <td class="tbhd">Monday</td>
</tr>
<tr id="Tuesday">
    <td class="tbhd">Tuesday</td>
</tr>
<tr id="Wenzday">
    <td class="tbhd">Wenzday</td>
</tr>
<tr id="Thursday">
    <td class="tbhd">Thursday</td>
</tr>
<tr id="Friday">
    <td class="tbhd">Friday</td>
</tr>
<tr id="Saturday">
    <td class="tbhd">Saturday</td>
</tr>
</tbody>
</table>
</div>
</div>
</div>
<script>
    const data = @json($sub);

    // Loop through the data and append <td> to matching <tr> based on day
    data.forEach(item => {
        const tr = document.getElementById(item.day);
        if (tr) {
            const td = document.createElement("td");
            td.classList.add("hhtd");


            // Construct the content for the <td> using subject name and timing
            const content = `<span style="text-transform:uppercase">${item.subject.name}</span> <br> ${item.start_time} -  ${item.end_time}`;
            td.innerHTML = content;
            tr.appendChild(td);
        }
    });



</script>

<script>
    const table = document.getElementById('mytable');
    const tbody = table.getElementsByTagName('tbody')[0];
    const thCount = table.getElementsByTagName('th').length;

    // Loop through all <tr> elements in the table body
    const trElements = tbody.getElementsByTagName('tr');
    for (let i = 0; i < trElements.length; i++) {
        const tr = trElements[i];
        const tdCount = tr.getElementsByTagName('td').length;

        // Calculate the number of empty <td> elements needed
        const emptyTdCount = thCount - tdCount;

        // Fill the empty <td> elements with "-"
        for (let j = 0; j < emptyTdCount; j++) {
            const td = document.createElement('td');
            td.classList.add("hhtd");

            td.textContent = '---';
            tr.appendChild(td);
        }
    }
</script>

@endsection