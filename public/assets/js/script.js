// Select Js Code

function initializeSelect2(selectId) {
    $(document).ready(function () {
        $('#' + selectId).select2({
            placeholder: 'Select an option',
            allowClear: true,
            // Add more options here as needed
        });
    });
}

initializeSelect2('mySelect1');
initializeSelect2('mySelect2');
initializeSelect2('mySelect3');
initializeSelect2('mySelect4');
initializeSelect2('mySelect5');
initializeSelect2('mySelect7');
initializeSelect2('mySelect8');
initializeSelect2('mySelect9');


function uncheckPresent(checkbox) {
    const studentId = checkbox.getAttribute('data-student');
    const presentCheckboxes = document.querySelectorAll(`input[data-student="${studentId}"][data-status="Present"]`);
    presentCheckboxes.forEach(cb => {
        if (cb !== checkbox) {
            cb.checked = false;
        }
    });
}

function uncheckAbsent(checkbox) {
    const studentId = checkbox.getAttribute('data-student');
    const absentCheckboxes = document.querySelectorAll(`input[data-student="${studentId}"][data-status="Absent"]`);
    absentCheckboxes.forEach(cb => {
        if (cb !== checkbox) {
            cb.checked = false;
        }
    });
}






