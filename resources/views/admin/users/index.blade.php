@extends('layouts.admin')

@section('content')

{{-- Page header --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Vendors</h3>
    <div>
        {{-- future use: add vendor --}}
        {{-- <a href="#" class="btn btn-primary">+ Add Vendor</a> --}}
    </div>
</div>

{{-- Search row (same as products) --}}
<div class="row mb-3">
    <div class="col-md-6">
        <input
            id="searchInput"
            class="form-control"
            placeholder="Search vendor name..."
            oninput="filterUsers()"
        >
    </div>
</div>

{{-- Users table --}}
<div class="table-responsive">
    <table class="table table-hover align-middle" id="usersTable">
        <thead class="table-light">
            <tr>
                <th style="width:60px">#</th>
                <th>Name</th>
                <th>Email</th>
                <th style="width:140px">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="u-name">{{ $user->name }}</td>
                    <td class="u-email">{{ $user->email }}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary">
                            Edit
                        </button>
                        <button class="btn btn-sm btn-outline-danger">
                            Delete
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">
                        No vendors found
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection

@push('scripts')
<script>
function filterUsers() {
    const q = document.getElementById('searchInput').value.toLowerCase();

    document.querySelectorAll('#usersTable tbody tr').forEach(tr => {
        const name = tr.querySelector('.u-name')?.textContent.toLowerCase() || '';
        const email = tr.querySelector('.u-email')?.textContent.toLowerCase() || '';

        tr.style.display = (name.includes(q) || email.includes(q)) ? '' : 'none';
    });
}
</script>
@endpush
