@extends('layouts.master')

@section('title', 'Home Description')

@section('content')

    <button 
        type="submit"
        class="btn btn-primary mb-3"
        data-bs-toggle="modal"
        data-bs-target="#addDescriptionModal"
    >
        Add Description
    </button>

    {{-- ADD MODAL --}}
    <div class="modal fade" id="addDescriptionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('home-description.store') }}" method="POST">
                @csrf

                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Add Home Description</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Content</label>
                            <input type="text" name="content" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="status">Status</label>
                            <select name="status" class="form-control" required>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- UPDATE MODAL --}}
    <div class="modal fade" id="updateDescriptionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" id="updateDescriptionForm">
                @csrf
                @method('PUT')

                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Update Home Description</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Title</label>
                            <input type="text" id="updateTitle" name="title" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Content</label>
                            <input type="text" id="updateContent" name="content" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="updateStatus">Status</label>
                            <select id="updateStatus" name="status" class="form-control" required>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- VIEW MODAL --}}
    <div class="modal fade" id="viewDescriptionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>View Home Description</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>Title</strong></label>
                        <p id="viewTitle" class="form-control-plaintext"></p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Content</strong></label>
                        <p id="viewContent" class="form-control-plaintext"></p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Status</strong></label>
                        <p id="viewStatus" class="form-control-plaintext"></p>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <h5 class="card-header">Home Description</h5>
        <div class="table-responsive nowrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($descriptions as $description)
                        <tr>
                            <td>{{ $description->id }}</td>
                            <td>{{ $description->title }}</td>
                            <td>{{ Str::limit($description->content, 20) }}</td>
                            <td>
                                @if ($description->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-label-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                {{-- EDIT --}}
                                <button 
                                    type="button"
                                    class="btn btn-sm btn-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#updateDescriptionModal"
                                    onclick="populateUpdateModal({{ $description->id }}, '{{ $description->title }}', '{{ $description->content }}', {{ $description->is_active }})">
                                    Edit
                                </button>

                                {{-- view --}}
                                <button 
                                    type="button"
                                    class="btn btn-sm btn-info"
                                    data-bs-toggle="modal"
                                    data-bs-target="#viewDescriptionModal"
                                    onclick="populateViewModal('{{ $description->title }}', '{{ $description->content }}', '{{ $description->is_active ? 'Active' : 'Inactive' }}')">
                                    View
                                </button>

                                {{-- DELETE --}}
                                <form 
                                    action="{{ route('home-description.destroy', $description->id) }}" 
                                    method="POST" 
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')

                                    <button 
                                        type="button"
                                        class="btn btn-sm btn-danger"
                                        @if($description->is_active)
                                            disabled
                                            title="Cannot delete active descriptions"
                                        @else
                                            onclick="return confirm('Delete this description?') ? this.form.submit() : false;"
                                        @endif
                                    >
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>    
        </div>
    </div>

    <script>
        function populateUpdateModal(id, title, content, status) {
            document.getElementById('updateTitle').value = title;
            document.getElementById('updateContent').value = content;
            document.getElementById('updateStatus').value = status;
            
            const form = document.getElementById('updateDescriptionForm');
            form.action = `{{ route('home-description.update', ':id') }}`.replace(':id', id);
        }

        function populateViewModal(title, content, status) {
            document.getElementById('viewTitle').textContent = title;
            document.getElementById('viewContent').textContent = content;
            document.getElementById('viewStatus').textContent = status;
        }
    </script>

@endsection