@extends('layouts.master')

@section('title', 'Rooms')

@section('content')

    {{-- Trigger Button --}}
    <div class="text-end mb-3">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#roomModal">
            Add Room
        </button>
    </div>

    {{-- ADD MODAL --}}
    <div class="modal fade" id="roomModal">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('rooms.store') }}" method="POST" enctype="multipart/form-data" id="roomForm">
                @csrf

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 id="modalTitle">Add Room</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="RoomNumber">Room Number</label>
                            <input type="text" id="RoomNumber" name="roomNumber" class="form-control @error('RoomNumber') is-invalid @enderror" required>
                            @error('RoomNumber')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="room_type_id">Room Type</label>
                            <select id="room_type_id" name="room_type_id" class="form-control @error('room_type_id') is-invalid @enderror" required>
                                <option value="">Select Room Type</option>
                                @foreach($roomTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->title }}</option>
                                @endforeach
                            </select>
                            @error('room_type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="price">Price</label>
                            <input type="number" id="price" name="price" class="form-control @error('price') is-invalid @enderror" step="0.01" min="0" required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="images">Images</label>
                            <input type="file" id="images" name="images[]" class="form-control @error('images') is-invalid @enderror" multiple accept="image/*">
                            <small class="text-muted">Select multiple images (JPEG, PNG, JPG, GIF - Max 2MB each)</small>
                            <div id="imagePreview" class="mt-2"></div>
                            @error('images')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="freebies">Freebies</label>
                            <input type="text" id="freebies" name="freebies" class="form-control @error('freebies') is-invalid @enderror" placeholder="Separate each freebie with a comma (e.g., WiFi, Coffee, Parking)">
                            <small class="text-muted">Enter items separated by commas</small>
                            @error('freebies')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- VIEW MODAL --}}
    <div class="modal fade" id="viewRoomModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Room Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="roomDetails">
                        <!-- Room details will be populated here via JavaScript -->
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- UPDATE MODAL --}}
    <div class="modal fade" id="updateRoomModal">
        <div class="modal-dialog modal-lg">
            <form id="updateRoomForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Update Room</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="updateRoomNumber">Room Number</label>
                            <input type="text" id="updateRoomNumber" name="roomNumber" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="updateRoomType">Room Type</label>
                            <select id="updateRoomType" name="room_type_id" class="form-control" required>
                                <option value="">Select Room Type</option>
                                @foreach($roomTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="updatePrice">Price</label>
                            <input type="number" id="updatePrice" name="price" class="form-control" step="0.01" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label for="updateImages">Images</label>
                            <div id="currentImages" class="mb-2"></div>
                            <input type="file" id="updateImages" name="images[]" class="form-control" multiple accept="image/*">
                            <small class="text-muted">Select images to replace existing ones</small>
                        </div>

                        <div class="mb-3">
                            <label for="updateFreebies">Freebies</label>
                            <input type="text" id="updateFreebies" name="freebies" class="form-control" placeholder="Separate each freebie with a comma">
                            <small class="text-muted">Enter items separated by commas</small>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card">
        <h5 class="card-header">Rooms</h5>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Room Number</th>
                        <th>Room Type</th>
                        <th>Price</th>
                        <th>Images</th>
                        <th>Freebies</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($rooms as $room)
                        <tr>
                            <td>{{ $room->id }}</td>
                            <td><strong>{{ $room->roomNumber }}</strong></td>
                            <td>{{ $room->roomType->title ?? 'N/A' }}</td>
                            <td>${{ number_format($room->price, 2) }}</td>
                            <td>
                                @if($room->images && count($room->images) > 0)
                                    <span class="badge bg-info">{{ count($room->images) }} image(s)</span>
                                @else
                                    <span class="badge bg-secondary">No images</span>
                                @endif
                            </td>
                            <td>
                                @if($room->freebies && count($room->freebies) > 0)
                                    <span class="badge bg-success">{{ count($room->freebies) }}</span>
                                @else
                                    <span class="badge bg-secondary">None</span>
                                @endif
                            </td>
                            <td>
                                {{-- EDIT --}}
                                <button 
                                    class="btn btn-sm btn-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#updateRoomModal"
                                    onclick="editRoom('{{ route('rooms.update', $room->id) }}', {{ json_encode($room) }})">
                                    Edit
                                </button>

                                {{-- view --}}
                                <button 
                                    class="btn btn-sm btn-info"
                                    data-bs-toggle="modal"
                                    data-bs-target="#viewRoomModal"
                                    onclick="viewRoom({{ json_encode($room) }})">
                                    View
                                </button>

                                {{-- DELETE --}}
                                <form 
                                    action="{{ route('rooms.destroy', $room->id) }}" 
                                    method="POST" 
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')

                                    <button 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this room and its images?')"
                                    >
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No rooms found. <a href="#" data-bs-toggle="modal" data-bs-target="#roomModal">Add one now</a></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    // Reset form when modal is hidden
    document.getElementById('roomModal').addEventListener('hidden.bs.modal', function() {
        document.getElementById('roomForm').reset();
        document.getElementById('imagePreview').innerHTML = '';
        document.getElementById('modalTitle').textContent = 'Add Room';
        document.getElementById('submitBtn').textContent = 'Save';
        document.getElementById('roomForm').action = '{{ route('rooms.store') }}';
        document.getElementById('roomForm').method = 'POST';
    });

    // Preview images
    document.getElementById('images').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        
        if (this.files.length > 0) {
            preview.innerHTML = '<small class="text-muted">Selected: ' + this.files.length + ' image(s)</small>';
        }
    });

    // Edit Room Function
    function editRoom(actionUrl, room) {
        // Set form action and method
        const form = document.getElementById('updateRoomForm');
        form.action = actionUrl;

        // Populate form fields
        document.getElementById('updateRoomNumber').value = room.roomNumber;
        document.getElementById('updateRoomType').value = room.room_type_id;
        document.getElementById('updatePrice').value = room.price;
        document.getElementById('updateFreebies').value = (room.freebies && room.freebies.length > 0) ? room.freebies.join(', ') : '';

        // Display current images
        const currentImages = document.getElementById('currentImages');
        if (room.images && room.images.length > 0) {
            currentImages.innerHTML = '<label class="form-label">Current Images:</label><div class="row">';
            room.images.forEach(image => {
                currentImages.innerHTML += `
                    <div class="col-md-3 mb-2">
                        <img src="{{ asset('storage/') }}/${image}" class="img-fluid rounded" alt="Room image">
                        <small class="text-muted d-block text-truncate">${image}</small>
                    </div>
                `;
            });
            currentImages.innerHTML += '</div><hr>';
        } else {
            currentImages.innerHTML = '';
        }
    }

    // Clear image input when modal is hidden
    document.getElementById('updateRoomModal').addEventListener('hidden.bs.modal', function() {
        document.getElementById('updateImages').value = '';
    });

    // View Room Function
    function viewRoom(room) {
        const detailsDiv = document.getElementById('roomDetails');
        detailsDiv.innerHTML = `
            <h5>Room Number: <strong>${room.roomNumber}</strong></h5>
            <p><strong>Room Type:</strong> ${room.roomType ? room.roomType.title : 'N/A'}</p>
            <p><strong>Price:</strong> $${parseFloat(room.price).toFixed(2)}</p>
            <p><strong>Freebies:</strong> ${room.freebies && room.freebies.length > 0 ? room.freebies.join(', ') : 'None'}</p>
            <div>
                <strong>Images:</strong>
                ${room.images && room.images.length > 0 ? `
                    <div class="row mt-2">
                        ${room.images.map(image => `
                            <div class="col-md-3 mb-2">
                                <img src="{{ asset('storage/') }}/${image}" class="img-fluid rounded" alt="Room image">
                                <small class="text-muted d-block text-truncate">${image}</small>
                            </div>
                        `).join('')}
                    </div>
                ` : '<span class="badge bg-secondary">No images</span>'}
            </div>
        `;
    }
</script>
@endsection