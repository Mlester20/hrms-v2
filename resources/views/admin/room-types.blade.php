@extends('layouts.master')

@section('title', 'Room Types')

@section('content')

    {{-- Trigger Button --}}
    <div class="text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#roomtypeModal">
            Add Room Type
        </button>
    </div>

    {{-- ADD MODAL --}}
    <div class="modal fade" id="roomtypeModal">
        <div class="modal-dialog">
            <form action="{{ route('room-types.store') }}" method="POST">
                @csrf

                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Add Room Type</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Details</label>
                            <input type="text" name="details" class="form-control" required>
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
    <div class="modal fade" id="updateRoomTypeModal">
        <div class="modal-dialog">
            <form id="updateRoomTypeForm" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Update Room Type</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Title</label>
                            <input type="text" name="title" id="updateTitle" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Details</label>
                            <input type="text" name="details" id="updateDetails" class="form-control" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card mt-4">
        <h5 class="card-header">Room Types</h5>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Details</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($roomTypes as $roomType)
                        <tr>
                            <td>{{ $roomType->id }}</td>
                            <td>{{ $roomType->title }}</td>
                            <td>{{ $roomType->details }}</td>
                            <td>{{ $roomType->created_at->format('Y-m-d') }}</td>
                            <td>

                                {{-- EDIT --}}
                                <button 
                                    class="btn btn-sm btn-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#updateRoomTypeModal"
                                    onclick="editRoomType(
                                        '{{ route('room-types.update', $roomType->id) }}',
                                        '{{ $roomType->title }}',
                                        '{{ $roomType->details }}'
                                    )">
                                    Edit
                                </button>

                                {{-- DELETE --}}
                                <form 
                                    action="{{ route('room-types.destroy', $roomType->id) }}" 
                                    method="POST" 
                                    style="display:inline-block;"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this room type?')"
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

@endsection

@section('scripts')
<script>
    function editRoomType(actionUrl, title, details) {
        document.getElementById('updateRoomTypeForm').action = actionUrl;
        document.getElementById('updateTitle').value = title;
        document.getElementById('updateDetails').value = details;
    }
</script>
@endsection