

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
                            <h2 class="nk-block-title fw-normal">Dress Code</h2>

                        </div>
                    </div>

                    <div class="nk-block nk-block-lg">

                        <div class="card card-bordered card-preview">
                            <div class="card-inner">
                        <table  class="datatable-init-export nowrap table"
                                    data-export-title="Export"  id="example">
                            <thead class="bort-none borpt-0">
                            <tr>
                                <th scope="col">Heading</th>
                                <th scope="col">Subheading</th>
                                <th scope="col">Description</th>
                                <th scope="col"> For</th>
                                <th scope="col"> Actions</th>
                                
            </tr>
        </thead>
                  <tbody>
            @foreach ($dress_code as $entry)
            <tr>
                <td>{{ $entry->heading }}</td>
                <td>{{ $entry->subheading }}</td>
                <td>{{ $entry->description }}</td>
                <td>{{ $entry->role->name }}</td>
                <td><a href="{{route('editDsEntry',$entry->id)}}"><img src="{{ url('images/edit_icon.png') }}" class="action_icon_large" ></a>
  | <a href="{{route('destroyDress',$entry->id)}}"><img src="{{ url('images/trash_icon.png') }}" class="action_icon_large"></a></td>
             </tr>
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
