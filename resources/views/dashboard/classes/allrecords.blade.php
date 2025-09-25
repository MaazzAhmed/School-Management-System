

@extends('app')
 @section('content')
 <div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="components-preview wide-md mx-auto">
                    <div class="nk-block-head nk-block-head-lg wide-sm">
                        <div class="nk-block-head-content">
                            <div class="nk-block-head-sub"><a class="back-to"
                                    href="./"><em
                                        class="icon ni ni-arrow-left"></em><span>Dashboard</span></a>
                            </div>
                            <h2 class="nk-block-title fw-normal">Classes</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                        <table class="datatable-init-export nowrap table"
                                    data-export-title="Export"  id="example">
                            <thead class="bort-none borpt-0">
                            <tr>
                            <th scope="col">Id</th>
                            <th scope="col">Class Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">Created On</th>
                                <th scope="col">Actions</th>
            </tr>
        </thead>
                  <tbody>
            @foreach ($class as $entry)
            <tr>
            <td>#{{ $entry->id }}</td>
            <td>{{ $entry->class_name }}</td>
                <td>{{ $entry->description }}</td>
                <td>{{ \Carbon\Carbon::parse($entry->created_on)->format('Y-m-d') }}</td>

                <td>
<a href="{{route('destroyClassEntry',$entry->id)}}"><img src="{{ url('images/trash_icon.png') }}" class="action_icon_large"></a></td>
            </tr>

            
            @endforeach

            </tbody>
                            </table>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
</div>
@endsection
