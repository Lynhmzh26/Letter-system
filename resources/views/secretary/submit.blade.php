@extends('layouts.app')
@section('page-title', 'Request Permission')

@section('content')
<div style="max-width:700px;">
    <a href="{{ route('secretary.dashboard') }}" class="btn btn-sm" style="margin-bottom:20px;display:inline-flex;">← Back to dashboard</a>

    <div class="card">
        <div class="card-title">New Permission Request</div>

        @if($errors->any())
        <div class="alert alert-error">
            <strong>Please fix the following errors:</strong>
            <ul style="margin-top:6px;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('secretary.letters.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-label">Letter title <span style="color:#DC2626">*</span></label>
                <input class="form-control" type="text" name="title" value="{{ old('title') }}"
                       placeholder="e.g. Leave permission request — January 2025" required>
            </div>

            <div class="form-row" style="margin-bottom:16px;">
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Letter type <span style="color:#DC2626">*</span></label>
                    <select class="form-control" name="letter_type" required>
                        <option value="">Select a type...</option>
                        @foreach($letterTypes as $key => $label)
                            <option value="{{ $key }}" {{ old('letter_type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Priority <span style="color:#DC2626">*</span></label>
                    <select class="form-control" name="priority" required>
                        <option value="2" {{ old('priority') == 2 ? 'selected' : '' }}>Normal</option>
                        <option value="1" {{ old('priority') == 1 ? 'selected' : '' }}>High</option>
                        <option value="3" {{ old('priority') == 3 ? 'selected' : '' }}>Low</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Requested date</label>
                <input class="form-control" type="date" name="requested_date" value="{{ old('requested_date') }}"
                       style="max-width:220px;">
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description"
                    placeholder="Briefly describe the purpose of this letter and what you are requesting...">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Upload PDF letter <span style="color:#DC2626">*</span></label>
                <div class="upload-zone" id="upload-zone">
                    <input type="file" name="pdf_file" id="pdf-input" accept=".pdf"
                           onchange="handleFileChange(this)" required>
                    <div class="upload-icon">📄</div>
                    <div style="font-size:13px;font-weight:500">Click to upload your PDF letter</div>
                    <div class="upload-hint">PDF only · Maximum 10 MB</div>
                </div>
                <div id="file-preview" style="display:none;margin-top:10px;" class="pdf-preview">
                    <div class="pdf-thumb">PDF</div>
                    <div style="flex:1">
                        <div id="file-name" style="font-size:13px;font-weight:500"></div>
                        <div id="file-size" style="font-size:12px;color:#888780;margin-top:2px"></div>
                    </div>
                    <button type="button" onclick="clearFile()" class="btn btn-xs btn-danger">Remove</button>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="btn btn-primary">Submit Letter</button>
                <a href="{{ route('secretary.dashboard') }}" class="btn">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
function handleFileChange(input) {
    var file = input.files[0];
    if (!file) return;
    var kb = Math.round(file.size / 1024);
    var size = kb > 1024 ? (kb/1024).toFixed(1)+' MB' : kb+' KB';
    document.getElementById('file-name').textContent = file.name;
    document.getElementById('file-size').textContent = size + ' · Ready to submit';
    document.getElementById('upload-zone').style.display = 'none';
    document.getElementById('file-preview').style.display = 'flex';
}
function clearFile() {
    document.getElementById('pdf-input').value = '';
    document.getElementById('upload-zone').style.display = 'block';
    document.getElementById('file-preview').style.display = 'none';
}
</script>
@endsection
