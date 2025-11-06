@extends(backpack_view('layouts.top_left'))

@section('content')
<style type="text/css">
    code{
        color: yellow;
    }
</style>
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Bulk Upload Students</h3>
            </div>
            <div class="card-body">
                <form action="{{ backpack_url('user/upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="alert alert-info">
                        <strong>Instructions:</strong><br>
                        Upload an Excel file (.xlsx, .csv) with these <strong>exact</strong> headers:
                        <ul>
                            <li><code>name</code></li>
                            <li><code>email</code></li>
                            <li><code>student_id</code></li>
                        </ul>
                        Passwords will be automatically set to the <code>student_id</code>.
                    </div>

                    <div class="form-group">
                        <label for="students_file">Excel File</label>
                        <input type="file" name="students_file" id="students_file" class="form-control-file" required>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="la la-upload"></i> Upload Students
                    </button>
                    <a href="{{ backpack_url('user') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection