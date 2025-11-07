@extends(backpack_view('layouts.top_left'))

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Send Bulk Email</h3>
            </div>
            <div class="card-body">
                <form action="{{ backpack_url('user/bulk-email') }}" method="POST">
                    @csrf
                    
                    <div class="alert alert-info">
                        <strong>Available Placeholders:</strong>
                        <p class="mb-0">
                            @verbatim
                            <code>{{ student.name }}</code> - Student's full name<br>
                            <code>{{ student.email }}</code> - Student's email address<br>
                            <code>{{ student.id }}</code> - Student's ID Number
                            @endverbatim
                        </p>
                    </div>
                    
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="body" class="form-control" rows="10" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Recipients</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="all_students" id="all_students">
                            <label class="form-check-label" for="all_students">Send to ALL students</label>
                        </div>
                    </div>
                    
                    <div class="form-group" id="recipients_select_group">
                        <label>Select Specific Students</label>
                        <select name="recipients[]" class="form-control select2_multiple" multiple>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->student_id_number }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="pt-3">
                        <button type="submit" class="btn btn-success">Send Message</button>
                        <a href="{{ backpack_url('user') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('after_scripts')
    <script>
        // Wait for the DOM to be fully loaded before running script
        document.addEventListener('DOMContentLoaded', function() {
            
            // Get the two elements we need
            var allStudentsCheckbox = document.getElementById('all_students');
            var specificStudentsGroup = document.getElementById('recipients_select_group');

            // Define the function to toggle visibility
            function toggleRecipientGroup() {
                if (allStudentsCheckbox.checked) {
                    specificStudentsGroup.style.display = 'none'; // Hide the dropdown
                } else {
                    specificStudentsGroup.style.display = 'block'; // Show the dropdown
                }
            }

            // Add an event listener to the checkbox
            allStudentsCheckbox.addEventListener('change', toggleRecipientGroup);

            // Run the function once on page load to set the correct initial state
            toggleRecipientGroup();
        });
    </script>
@endsection