<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\AssignmentsController;
use App\Http\Controllers\ExamScheduleController;
use App\Http\Controllers\NoticeBoardController;
use App\Http\Controllers\DressCodeController;
use App\Http\Controllers\MarksheetController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\PayController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\AdminMiddleWare;
use App\Http\Controllers\AdminDash;
use App\Http\Controllers\StudentDash;
use App\Http\Controllers\FacultyDash;
use App\Http\Controllers\EmpDash;
use App\Http\Controllers\HolidayCalendars;
use App\Http\Controllers\FacultyattendenceController;
use App\Http\Controllers\EmployeeAttendenceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminsController;



    Route::get('/viewVoucher/{id}', [StudentDash::class, 'viewVoucher'] )->name('viewVoucher');


    Route::group(['middleware' => ['auth', AdminMiddleWare::class . ':Student']], function () {
    Route::get('/student', [StudentDash::class, 'index'] )->name('student');
    Route::get('/student/printId', [StudentDash::class, 'printId'] )->name('stu_printId');
    Route::get('/exam_sch', [StudentDash::class, 'exam_time_table'] )->name('exam_time_table');
    Route::get('/stu_fees', [StudentDash::class, 'fee_payments'] )->name('stuFees');
    Route::get('/assignments', [StudentDash::class, 'assignments'] )->name('assignments');
    Route::get('/stu_borrow', [StudentDash::class, 'borrowedBooks'] )->name('stu_borrow');
    });

    Route::get('/dressCode', [StudentDash::class, 'dressCode'] )->name('dressCode');
    Route::get('/noticeBoard', [StudentDash::class, 'noticeBoard'] )->name('noticeBoard');

    Route::group(['middleware' => ['auth', AdminMiddleWare::class . ':Faculty']], function () {
    Route::get('/faculty', [FacultyDash::class, 'index'] )->name('faculty');
    Route::get('/faculty/marksheet', [FacultyDash::class, 'marksheet'] )->name('facmarksheet');
    Route::get('/faculty/attendence', [FacultyDash::class, 'attendence'] )->name('fac_attendence');
    Route::get('/faculty/assignments', [FacultyDash::class, 'assignments'] )->name('fac_assignments');
    Route::get('/faculty/assignments/create', [FacultyDash::class, 'assignmentsCreate'] )->name('assignmentsCreate');
    Route::post('/faculty/assignments/create', [FacultyDash::class, 'store'])->name('saveAssignmentsEntrys');
    Route::get('/faculty/attendance/edit', [AttendanceController::class, 'edit'] )->name('createEditEntry');
    Route::post('/faculty/attendance/edit', [AttendanceController::class, 'update'])->name('saveEditAttendanceEntry');
    Route::get('/faculty/printId', [FacultyDash::class, 'printId'])->name('facprintId');


    // facprintId
});

    Route::group(['middleware' => ['auth', AdminMiddleWare::class . ':SuperAdmin']], function () {
    Route::get('/mainadmin', [AdminDash::class, 'index'] )->name('superadmin');
    Route::get('/createAdmin', [AdminDash::class, 'createAdmin'] )->name('createAdmin');
    Route::post('/createAdmin', [AdminDash::class, 'saveAdmin'] )->name('saveAdmin');
    });

    Route::group(['middleware' => ['auth', AdminMiddleWare::class . ':Admin']], function () {
        Route::get('admin/', [AdminsController::class, 'index'] )->name('admin');
        Route::get('admin/students', [StudentController::class, 'index'] )->name('allStudentRecords');
        Route::get('admin/students/create', [StudentController::class, 'create'] )->name('createStudentEntry');
    Route::post('admin/students/create', [StudentController::class, 'store'])->name('saveStudentEntry');
    Route::get('admin/students/edit/{id}', [StudentController::class, 'edit'])->name('editStudentEntry');
    Route::post('admin/students/edit/{id}', [StudentController::class, 'update'])->name('saveEditStudentEntry');
    Route::get('admin/students/destroy/{id}', [StudentController::class, 'destroy'])->name('destroyStudent');


    Route::get('/admin/session', [SessionController::class, 'index'] )->name('allsessionRecords');
    Route::get('/admin/session/create', [SessionController::class, 'create'] )->name('createsessionEntry');
    Route::post('/admin/session/create', [SessionController::class, 'store'])->name('savesessionEntry');
    });

    Route::get('/admin/roles', [SchoolController::class, 'index'] )->name('allRoleRecords');
    Route::get('/admin/roles/create', [SchoolController::class, 'create'] )->name('createRoleEntry');
    Route::post('/admin/roles/create', [SchoolController::class, 'store'])->name('saveRoleEntry');

    Route::get('/admin/schools', [SchoolController::class, 'index'] )->name('allSchoolRecords');
    Route::get('/admin/schools/create', [SchoolController::class, 'create'] )->name('createSchoolEntry');
    Route::post('/admin/schools/create', [SchoolController::class, 'store'])->name('saveSchoolEntry');
    Route::get('/admin/schools/edit/{id}', [SchoolController::class, 'edit'])->name('editschoolsEntry');
    Route::post('/admin/schools/edit/{id}', [SchoolController::class, 'update'])->name('saveschoolspEntry');

Route::get('/admin/faculty', [FacultyController::class, 'index'] )->name('allFacultyRecords');
Route::get('/admin/faculty/create', [FacultyController::class, 'create'] )->name('createFacultyEntry');
Route::post('/admin/faculty/create', [FacultyController::class, 'store'])->name('saveFacultyEntry');
Route::get('/admin/faculty/edit/{id}', [FacultyController::class, 'edit'])->name('editFacultyEntry');
Route::post('/admin/faculty/edit/{id}', [FacultyController::class, 'update'])->name('saveEditFacultyEntry');
Route::get('/admin/faculty/destroy/{id}', [FacultyController::class, 'destroy'])->name('destroyFac');




Route::get('/admin/holiday', [HolidayCalendars::class, 'index'] )->name('allholidayRecords');
Route::get('/admin/holiday/create', [HolidayCalendars::class, 'create'] )->name('createholidayEntry');
Route::post('/admin/holiday/create', [HolidayCalendars::class, 'store'])->name('saveHoliday');
Route::get('/admin/holiday/edit/{id}', [HolidayCalendars::class, 'edit'])->name('ediholidayEntry');
Route::post('/admin/holiday/edit/{id}', [HolidayCalendars::class, 'update'])->name('editHoliday');
Route::get('/admin/holiday/destroy/{id}', [HolidayCalendars::class, 'destroy'])->name('destroyHoliday');




Route::get('/admin/employee', [EmployeeController::class, 'index'] )->name('allEmployeeRecords');
Route::get('/admin/employee/create', [EmployeeController::class, 'create'] )->name('createEmployeeEntry');
Route::post('/admin/employee/create', [EmployeeController::class, 'store'])->name('saveEmployeeEntry');
Route::get('/admin/employee/edit/{id}', [EmployeeController::class, 'edit'])->name('editEmpEntry');
Route::post('/admin/employee/edit/{id}', [EmployeeController::class, 'update'])->name('saveEditEmpEntry');
Route::get('/admin/employee/destroy/{id}', [EmployeeController::class, 'destroy'])->name('destroyEmp');


Route::get('/admin/classes', [ClassController::class, 'index'] )->name('allClassRecords');
Route::get('/admin/classes/create', [ClassController::class, 'create'] )->name('createClassEntry');
Route::post('/admin/classes/create', [ClassController::class, 'store'])->name('saveClassEntry');
Route::get('/admin/classes/destroy/{id}', [ClassController::class, 'destroy'])->name('destroyClassEntry');



Route::get('/admin/subjects', [SubjectController::class, 'index'] )->name('allSubjectRecords');
Route::get('/admin/subjects/create', [SubjectController::class, 'create'] )->name('createSubjectEntry');
Route::post('/admin/subjects/create', [SubjectController::class, 'store'])->name('saveSubjectEntry');
Route::get('/admin/subjects/edit/{id}', [SubjectController::class, 'edit'])->name('editsubEntry');
Route::post('/admin/subjects/edit/{id}', [SubjectController::class, 'update'])->name('savesubpEntry');

Route::get('/admin/timetable', [TimetableController::class, 'index'] )->name('allTimeTableRecords');
Route::get('/admin/timetable/create', [TimetableController::class, 'create'] )->name('createTimeTableEntry');
Route::post('/admin/timetable/create', [TimetableController::class, 'store'])->name('saveTimeTableEntry');
Route::get('/admin/timetable/show/{id}', [TimetableController::class, 'show'] )->name('showws');
Route::get('/admin/timetable/edit/{id}', [TimetableController::class, 'edit'] )->name('editTimeTable');
Route::post('/admin/timetable/edit/{id}', [TimetableController::class, 'update'] )->name('updateTimeTable');



Route::get('/admin/assignments', [AssignmentsController::class, 'index'] )->name('allAssignmentsRecords');
Route::get('/admin/assignments/create', [AssignmentsController::class, 'create'] )->name('createAssignmentsEntry');
Route::post('/admin/assignments/create', [AssignmentsController::class, 'store'])->name('saveAssignmentsEntry');
Route::get('/admin/assignments/edit/{id}', [AssignmentsController::class, 'edit'])->name('editAssEntry');
Route::post('/admin/assignments/edit/{id}', [AssignmentsController::class, 'update'])->name('saveAssEmpEntry');
Route::get('/admin/assignments/submit/{id}', [AssignmentsController::class, 'submissions'])->name('assSubmit');
Route::post('/admin/submit/{id}', [AssignmentsController::class, 'submissionsPost'])->name('assSubmitPOST');
Route::get('/faculty/viewSubmissions/{id}', [AssignmentsController::class, 'viewSubmissions'])->name('viewSubmissions');
Route::post('/faculty/updateMarks/{id}', [AssignmentsController::class, 'updateMarks'])->name('updateMarks');
Route::get('/admin/assignments/destroy/{id}', [AssignmentsController::class, 'destroy'])->name('destroyAssignments');

Route::get('/admin/exam', [ExamScheduleController::class, 'index'] )->name('allExamRecords');
Route::get('/admin/exam/create', [ExamScheduleController::class, 'create'] )->name('createExamEntry');
Route::post('/admin/exam/create', [ExamScheduleController::class, 'store'])->name('saveExamEntry');
Route::get('/admin/exam/show/{id}', [ExamScheduleController::class, 'show'] )->name('showw');
Route::get('/admin/exam/destroy/{id}', [ExamScheduleController::class, 'destroy'])->name('destroyExam');

Route::get('/admin/dressCode', [DressCodeController::class, 'index'] )->name('alldressCodeRecords');
Route::get('/admin/dressCode/create', [DressCodeController::class, 'create'] )->name('createdressCodeEntry');
Route::post('/admin/dressCode/create', [DressCodeController::class, 'store'])->name('savedressCodeEntry');
Route::get('/admin/dressCode/edit/{id}', [DressCodeController::class, 'edit'])->name('editDsEntry');
Route::post('/admin/dressCode/edit/{id}', [DressCodeController::class, 'update'])->name('saveDSEmpEntry');
Route::get('/admin/dressCode/destroy/{id}', [DressCodeController::class, 'destroy'])->name('destroyDress');




Route::get('/admin/noticeBoard', [NoticeBoardController::class, 'index'] )->name('allnoticeBoardRecords');
Route::get('/admin/noticeBoard/create', [NoticeBoardController::class, 'create'] )->name('createnoticeBoardEntry');
Route::post('/admin/noticeBoard/create', [NoticeBoardController::class, 'store'])->name('savenoticeBoardEntry');
Route::get('/admin/noticeBoard/edit/{id}', [NoticeBoardController::class, 'edit'])->name('editNBEntry');
Route::post('/admin/noticeBoard/edit/{id}', [NoticeBoardController::class, 'update'])->name('saveNBEmpEntry');
Route::get('/admin/noticeBoard/destroy/{id}', [NoticeBoardController::class, 'destroy'])->name('destroyNB');


Route::get('/admin/marks', [MarksheetController::class, 'index'] )->name('allMarksRecords');
Route::get('/admin/marks/create', [MarksheetController::class, 'create'] )->name('createMarksEntry');
Route::get('/admin/getStudents/{id}', [MarksheetController::class, 'getStudents'])->name('getStudents');
Route::post('/admin/marks/create', [MarksheetController::class, 'store'])->name('saveMarksheet');
Route::get('/admin/marks/edit', [MarksheetController::class, 'edit'])->name('saveEditsheet');
Route::get('/admin/marks/get', [MarksheetController::class, 'getMarksheet'])->name('getMarksheet');
Route::post('/admin/marks/edit', [MarksheetController::class, 'update'])->name('editMarkSheet');
Route::get('/admin/marks/show/{id}', [MarksheetController::class, 'show'])->name('showmarks');

Route::get('/admin/fee', [FeeController::class, 'index'] )->name('allFeeRecords');
Route::get('/admin/fee/create', [FeeController::class, 'create'] )->name('createFeeEntry');
Route::post('/admin/fee/create', [FeeController::class, 'store'])->name('saveFeeEntry');
Route::get('/admin/fee/edit/{id}', [FeeController::class, 'edit'])->name('editFeeEntry');
Route::post('/admin/fee/edit/{id}', [FeeController::class, 'update'])->name('saveEditFeeEntry');
Route::get('/admin/fee/destroy/{id}', [FeeController::class, 'destroy'])->name('destroyFee');


Route::get('/admin/expenses', [ExpenseController::class, 'index'] )->name('allExpenseRecords');
Route::get('/admin/expenses/create', [ExpenseController::class, 'create'] )->name('createExpenseEntry');
Route::get('/admin/expenses/{id}', [ExpenseController::class, 'getStudents'])->name('getExpense');
Route::post('/admin/expenses/create', [ExpenseController::class, 'store'])->name('saveExpenseEntry');
Route::get('/admin/expenses/edit/{id}', [ExpenseController::class, 'edit'])->name('editExpEntry');
Route::get('/admin/expenses/destroy/{id}', [ExpenseController::class, 'destroy'])->name('destroyExpEntry');
Route::post('/admin/expenses/edit/{id}', [ExpenseController::class, 'update'])->name('saveEditExpEntry');


Route::get('/admin/payments', [PayController::class, 'index'] )->name('allPayRecords');
Route::get('/admin/payments/create', [PayController::class, 'create'] )->name('createPayEntry');
Route::post('/admin/payments/create', [PayController::class, 'store'])->name('savePayEntry');
Route::get('/admin/getFee/{id}', [PayController::class, 'getFee'])->name('getFee');
Route::get('/admin/payments/edit/{id}', [PayController::class, 'edit'])->name('editPayEntry');
Route::post('/admin/payments/edit/{id}', [PayController::class, 'update'])->name('saveEditPayEntry');
Route::get('/admin/payments/destroy/{id}', [PayController::class, 'destroy'])->name('destroyPay');




Route::get('/admin/attendance', [AttendanceController::class, 'index'] )->name('allAttendanceRecords');
Route::get('/admin/attendance/create', [AttendanceController::class, 'create'] )->name('createAttendanceEntry');
Route::get('/admin/attendance/edit', [AttendanceController::class, 'edit'] )->name('createEditEntry');
Route::post('/admin/attendance/create', [AttendanceController::class, 'store'])->name('saveAttendanceEntry');
Route::get('/admin/getAttendence/{id}', [AttendanceController::class, 'getAttendence'])->name('getAttendence');
Route::post('/admin/attendance/edit', [AttendanceController::class, 'update'])->name('saveEditAttendanceEntry');


Route::get('/admin/fac_attendance/create', [FacultyattendenceController::class, 'create'] )->name('faccreateAttendanceEntry');
Route::post('/admin/fac_attendance/create', [FacultyattendenceController::class, 'store'] )->name('facstoreAttendanceEntry');

Route::get('/admin/emp_attendance/create', [EmployeeAttendenceController::class, 'create'] )->name('empcreateAttendanceEntry');
Route::post('/admin/emp_attendance/create', [EmployeeAttendenceController::class, 'store'] )->name('empstoreAttendanceEntry');




Route::get('/admin/library', [LibraryController::class, 'index'] )->name('Lib');
Route::get('/admin/library/books/create', [LibraryController::class, 'booksCreate'] )->name('booksCreate');
Route::get('/admin/library/books', [LibraryController::class, 'books'] )->name('books');
Route::get('/admin/library/borrow', [LibraryController::class, 'borrow'])->name('borrow');
Route::get('/admin/library/borrow/create', [LibraryController::class, 'borrowCreate'])->name('borrowCreate');
Route::post('/admin/library/books/create', [LibraryController::class, 'store'] )->name('saveBook');
Route::post('/admin/library/borrow/create', [LibraryController::class, 'storeBorrow'] )->name('saveBorrow');

Route::get('/admin/reports', [ReportController::class, 'index'] )->name('reports');
Route::get('/admin/reports/create', [ReportController::class, 'create'] )->name('reportscreate');
Route::post('/admin/reports/create', [ReportController::class, 'store'] )->name('reportsstore');
Route::get('/admin/reports/view', [ReportController::class, 'view'] )->name('reportsView');


Route::get('/employee', [EmpDash::class, 'index'] )->name('employee');
Route::get('/printId', [EmpDash::class, 'printId'] )->name('empprintId');



Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
