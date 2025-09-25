{{$sub}}

<table id="mytable">

<thead>
    <tr>
    <th>Day</th>
    <th>S1</th>
    <th>S2</th>
    <th>S3</th>
    <th>S4</th>
    <th>S5</th>
    </tr>

</thead>
<tbody>

<tr id="Monday">
    <td>Monday</td>
</tr>
<tr id="Tuesday">
    <td>Tuesday</td>
</tr>
<tr id="Wenzday">
    <td>Wenzday</td>
</tr>
<tr id="Thursday">
    <td>Thursday</td>
</tr>
<tr id="Friday">
    <td>Friday</td>
</tr>
<tr id="Saturday">
    <td>Saturday</td>
</tr>
</tbody>
</table>
<script>
    const data = @json($sub);

    // Loop through the data and append <td> to matching <tr> based on day
    data.forEach(item => {
        const tr = document.getElementById(item.day);
        if (tr) {
            const td = document.createElement("td");

            // Construct the content for the <td> using subject name and timing
            const content = `${item.subject.name} <br> ${item.start_time} -  ${item.end_time}`;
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
            td.textContent = '-';
            tr.appendChild(td);
        }
    }
</script>