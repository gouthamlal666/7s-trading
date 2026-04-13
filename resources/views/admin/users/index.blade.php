@extends('admin.layout')

@section('title', 'Signed Up Users')
@section('heading', 'Signed Up Users')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Job Title</th>
                        <th>Company</th>
                        <th>Trading Name</th>
                        <th>Reg No</th>
                        <th>VAT</th>
                        <th>Company Type</th>
                        <th>Industry Type</th>
                        <th>Trading Address</th>
                        <th>Postcode</th>
                        <th>Phone</th>
                        <th>Country</th>
                        <th>Joined</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->job_title ?: '-' }}</td>
                            <td>{{ $user->company_name ?: '-' }}</td>
                            <td>{{ $user->trading_name ?: '-' }}</td>
                            <td>{{ $user->company_registration_number ?: '-' }}</td>
                            <td>{{ $user->vat_number ?: '-' }}</td>
                            <td>{{ $user->company_type ?: '-' }}</td>
                            <td>{{ $user->industry_type ?: '-' }}</td>
                            <td>{{ $user->trading_address ?: '-' }}</td>
                            <td>{{ $user->postcode ?: '-' }}</td>
                            <td>{{ $user->phone ?: '-' }}</td>
                            <td>{{ $user->country ?: '-' }}</td>
                            <td>{{ optional($user->created_at)->format('d M Y, h:i A') }}</td>
                            <td>
                                @if(auth()->id() !== $user->id)
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @else
                                    <span class="text-muted small">Current user</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="15" class="text-muted">No signed up users found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </div>
</div>
@endsection
