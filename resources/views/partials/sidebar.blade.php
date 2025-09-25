<div class="nk-sidebar nk-sidebar-fixed is-light " data-content="sidebarMenu">
    <div class="nk-sidebar-element nk-sidebar-head">
       <div class="nk-sidebar-brand">
    <a href="{{ url('/') }}" class="logo-link nk-sidebar-logo">
        <img class="logo-light logo-img"
             style="width:175px !important; position: revert-layer; left:0 !important;"
             src="{{ asset('images/logo-dark.png') }}"
             alt="logo">

        <img class="logo-dark logo-img"
             style="width:175px !important; position: revert-layer; left:0 !important;"
             src="{{ asset('images/logo-dark.png') }}"
             alt="logo-dark">

        <img class="logo-small logo-img logo-img-small"
             style="width:175px !important; position: revert-layer; left:0 !important;"
             src="{{ asset('images/logo-dark.png') }}"
             alt="logo-small">
    </a>
</div>

        <div class="nk-menu-trigger me-n2"><a href="#" class="nk-nav-toggle nk-quick-nav-icon d-xl-none" data-target="sidebarMenu"><em class="icon ni ni-arrow-left"></em></a><a href="#" class="nk-nav-compact nk-quick-nav-icon d-none d-xl-inline-flex" data-target="sidebarMenu"><em class="icon ni ni-menu"></em></a></div>
    </div>
    <div class="nk-sidebar-element">
        <div class="nk-sidebar-content">
            <div class="nk-sidebar-menu" data-simplebar>
                <ul class="nk-menu">


                @if( Auth::user()->role_id == 6)
                <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Students Dashboard</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('student')}}" class="nk-menu-link"><span class="nk-menu-icon"></span><span class="nk-menu-text">Dashboard</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('exam_time_table')}}" class="nk-menu-link"><span class="nk-menu-icon"></span><span class="nk-menu-text">Exam Schedule</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('stuFees')}}" class="nk-menu-link"><span class="nk-menu-icon"></span><span class="nk-menu-text">Fees</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('assignments')}}" class="nk-menu-link"><span class="nk-menu-icon"></span><span class="nk-menu-text">Assignments</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('dressCode')}}" class="nk-menu-link"><span class="nk-menu-icon"></span><span class="nk-menu-text">Dress Code</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('noticeBoard')}}" class="nk-menu-link"><span class="nk-menu-icon"></span><span class="nk-menu-text">Notice Board</span></a></li>
    <li class="nk-menu-item"><a href="{{route('reportsView')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">Reports</span></a></li>
                    @if(isset($student))
    <li class="nk-menu-item">
        <a href="{{ route('showws', $student->class_id) }}" class="nk-menu-link">
            <span class="nk-menu-icon"></span>
            <span class="nk-menu-text">Class Timetable</span>
        </a>
    </li>

    @endif

    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Library</h6>
                    </li>
    <li class="nk-menu-item"><a href="{{route('stu_borrow')}}" class="nk-menu-link"><span class="nk-menu-icon"></span><span class="nk-menu-text">Borrowed Books</span></a></li>


    @endif



    @if( Auth::user()->role_id == 4)
    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Faculties Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('faculty')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Dashboard</span></a></li>
    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Assignments</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('fac_assignments')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text"> All</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('assignmentsCreate')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">Add New</span></a></li>
    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Attendance</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('fac_attendence')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">Add New</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('createEditEntry')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">Edit</span></a></li>

    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Marksheet</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('saveMarksheet')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">Add New</span></a></li>

    <li class="nk-menu-heading">
        <h6 class="overline-title text-primary-alt">Others</h6>
    </li>
    <li class="nk-menu-item"><a href="{{route('noticeBoard')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">Notice Board</span></a></li>
    <li class="nk-menu-item"><a href="{{route('dressCode')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">Dress Code</span></a></li>
    <li class="nk-menu-item"><a href="{{route('reportsView')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">Reports</span></a></li>

    @endif



    @if( Auth::user()->role_id == 2)

    <li class="nk-menu-item"><a href="{{route('admin')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Dashboard</span></a></li>


    <li class="nk-menu-heading">

                        <h6 class="overline-title text-primary-alt">Student Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('createStudentEntry')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New Student</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('allStudentRecords')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">View Students</span></a></li>
                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Faculties Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('createFacultyEntry')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New Faculty</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('allFacultyRecords')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">View Faculty</span></a></li>



                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Employees Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('createEmployeeEntry')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New Employee</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('allEmployeeRecords')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">View Employee</span></a></li>

                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">TimeTable Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('createTimeTableEntry')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New Timetable</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('allTimeTableRecords')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">View Timetable</span></a></li>

                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Class Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('createClassEntry')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New Class</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('allClassRecords')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">View Classes</span></a></li>


                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Subjects Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('createSubjectEntry')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New Subject</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('allSubjectRecords')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">View Subjects</span></a></li>


                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Exam Schedule Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('createExamEntry')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New Exam</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('allExamRecords')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">View Exams</span></a></li>

                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Fee Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('createFeeEntry')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New Fee</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('allFeeRecords')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">View Fee</span></a></li>


                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Payment Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('createPayEntry')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New Payment</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('allPayRecords')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">View Payment</span></a></li>

                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Expenses Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('createExpenseEntry')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New Expense</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('allExpenseRecords')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">View Expenses</span></a></li>

                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Library Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('Lib')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">Library Dasboard</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('booksCreate')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">Add New Book</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('books')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">Books</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('borrowCreate')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">Issue Book</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('borrow')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">Borrows</span></a></li>







                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Dress Code Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('createdressCodeEntry')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New DressCode</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('alldressCodeRecords')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">View DressCode</span></a></li>




                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Notice Board Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('createnoticeBoardEntry')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New NoticeBoard</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('allnoticeBoardRecords')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">View NoticeBoard</span></a></li>


                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Dress Code Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('reportscreate')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New Report</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('reports')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">View Reports</span></a></li>


                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Holiday Management</h6>
                    </li>
                    <li class="nk-menu-item"><a href="{{route('createholidayEntry')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New Holidays</span></a></li>
                    <li class="nk-menu-item"><a href="{{route('allholidayRecords')}}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">View Holidays</span></a></li>



    @endif

    @if( Auth::user()->role_id == 1)


    <li class="nk-menu-item"><a href="{{route('superadmin')}}" class="nk-menu-link"><span class="nk-menu-icon"></span><span class="nk-menu-text">Dashboard</span></a></li>


    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Schools Campuses Management</h6>
                    </li>



                    <li class="nk-menu-item"><a href="{{ route('createSchoolEntry') }}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New School</span></a></li>
                    <li class="nk-menu-item"><a href="{{ route('allSchoolRecords') }}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-user"></em></span><span class="nk-menu-text">View Schools</span></a></li>

                    <li class="nk-menu-heading">
                        <h6 class="overline-title text-primary-alt">Schools Admins Management</h6>
                    </li>

                    <li class="nk-menu-item"><a href="{{ route('createAdmin') }}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-plus"></em></span><span class="nk-menu-text">Add New Admin</span></a></li>

    @endif

                </ul>
            </div>
        </div>
    </div>
</div>
