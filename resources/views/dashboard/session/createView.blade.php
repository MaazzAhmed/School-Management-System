
<style>
  label{
    text-transform:capitalize !important;
    font-weight:bold;
  }
  </style>


<link rel="stylesheet" href="
    https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css
    "/>
<link rel="stylesheet" href="
    https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css
    "/>

<div class="row " style="justify-content:center;">
        <div class="col-lg-12 ">
            <div class="card mb-30 shadow">
                <div class="card-body">
                    <div >
                        <h5 class="card-title">
                            <b>Enter New Record</b></h5>
                    </div>
                    <br/>


<form id="create-form" action="{{ route('savesessionEntry') }}" method="POST">
  @csrf

  <div class="row">
  
      <div class="form-group col-md-4">
        <label for="name">Name:</label>
        <input type="text" class="form-control" name="name" id="name" required>
      </div>

  </div>


  <button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>
                    </div>
                    </div>
                    </div>
                    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
