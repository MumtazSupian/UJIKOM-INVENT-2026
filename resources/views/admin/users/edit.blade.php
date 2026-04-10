@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm rounded-1 mt-3">
        <div class="card-body p-4 p-md-5">
            <div class="mb-5">
                <h5 class="fw-bold mb-1" style="color: #0f172a;">Edit Account Forms</h5>
                <!-- <p class="text-muted small mb-0">Please <span style="color: #d8719c;">.fill-all</span> input form with right
                    value.</p> -->
            </div>

            <form action="{{ url('/admin/users/' . $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Name</label>
                    <div class="input-group">
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="form-control py-3 @error('name') is-invalid @enderror"
                            style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem;">
                        @error('name')
                            <div class="invalid-feedback mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Email</label>
                    <div class="input-group">
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="form-control py-3 @error('email') is-invalid @enderror"
                            style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem;">
                        @error('email')
                            <div class="invalid-feedback mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-5">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">
                        New Password <span style="color: #fb5400; font-size: 0.95rem;">optional</span>
                    </label>
                    <div class="input-group">
                        <input type="password" name="new_password"
                            class="form-control py-3 @error('new_password') is-invalid @enderror"
                            style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem;">
                        @error('new_password')
                            <div class="invalid-feedback mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-5">
                    <a href="{{ url('/admin/users') }}" class="btn text-dark px-4 py-2"
                        style="background-color: #9ca3af; font-weight: 500;">Cancel</a>
                    <button type="submit" class="btn text-white px-4 py-2"
                        style="background-color: #7b61ff; font-weight: 500;">Submit</button>
                </div>
            </form>
        </div>
    </div>
@endsection
