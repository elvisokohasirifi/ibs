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
            <div class="card-header"><h3 class="card-title">Upload Grades from Excel</h3></div>
            <div class="card-body">
                <form action="{{ backpack_url('grade/upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="alert alert-info">
                        <strong>Instructions:</strong><br>
                        Upload an Excel file (.xlsx, .csv) with these <strong>exact</strong> headers:
                        <ul>
                            <li><code>student_id</code></li>
                            <li><code>score</code></li>
                        </ul>
                    </div>
                    <div class="form-group">
                        <label for="module_id">Select Module</label>
                        <select name="module_id" id="module_id" class="form-control" required>
                            <option value="">-- Select Module --</option>
                            @foreach($modules as $module)
                                <option value="{{ $module->id }}">{{ $module->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Excel File (.xlsx, .csv)</label>
                        <input type="file" name="grades_file" class="form-control-file" required>
                    </div>
                    <button type="submit" class="btn btn-success"><i class="la la-upload"></i> Upload</button>
                    <a href="{{ backpack_url('grade') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection