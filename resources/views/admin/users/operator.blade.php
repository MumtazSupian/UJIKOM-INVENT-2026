@extends('layouts.app')


@section('content')
    <div class="card border-0 shadow-sm rounded-1 mt-3">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #0f172a;">Operator Accounts Table</h5>
                    <!-- <p class="text-muted small mb-0">Add, delete, update <span
                            style="color: #d8719c;">.operator-accounts</span></p>
                    <p class="text-muted small mb-0"><span style="color: #d8719c;">p.s password</span> 4 character of email
                        and nomor.</p> -->
                </div>
                <div class="d-flex gap-3">
                    <a href="{{ route('admin.users.export', ['role' => 'operator']) }}" class="btn text-white px-4 py-2"
                        style="background-color: #7b61ff; font-weight: 500; font-size: 0.95rem;">
                        Export Excel
                    </a>
                    <a href="{{ url('/admin/users/create') }}" class="btn text-white px-4 py-2"
                        style="background-color: #00d284; font-weight: 500; font-size: 0.95rem;">
                        <i class="fas fa-file-medical me-2"></i> Add
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('new_password'))
                <script>
                    window.alert('New password: {{ session('new_password') }}');
                </script>
            @endif

            <div class="table-responsive">
                <table class="table align-middle" style="color: #334155; margin-bottom: 0;">
                    <thead>
                        <tr style="border-bottom: 2px solid #f1f5f9;">
                            <th class="py-3 px-4 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">#</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Name</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Email</th>
                            <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $i => $user)
                            <tr
                                style="border-bottom: 1px solid #f8fafc; {{ $i % 2 == 0 ? 'background-color: #f3f4f6;' : '' }}">
                                <td class="py-4 px-4 text-center">{{ $i + 1 }}</td>
                                <td class="text-start py-4">{{ $user->name }}</td>
                                <td class="text-start py-4">{{ $user->email }}</td>
                                <td class="py-4 text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <form action="{{ url('/admin/users/' . $user->id . '/reset') }}" method="POST"
                                            style="display:inline">
                                            @csrf
                                            <button type="submit" class="btn text-dark px-4 py-1"
                                                style="background-color: #fbbf24; border: none; border-radius: 4px; font-size: 0.95rem; font-weight: 500;">Reset
                                                Password</button>
                                        </form>

                                        <form action="{{ url('/admin/users/' . $user->id) }}" method="POST"
                                            style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn text-white px-4 py-1"
                                                style="background-color: #ef4444; border-radius: 4px; font-size: 0.95rem;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
