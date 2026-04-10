@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm rounded-1 mt-3">
    <div class="card-body p-4 p-md-5">
        <div class="mb-5">
            <h5 class="fw-bold mb-1" style="color: #0f172a;">Edit Category Forms</h5>
            <!-- <p class="text-muted small mb-0">Please <span style="color: #d8719c;">.fill-all</span> input form with right value.</p> -->
        </div>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Name</label>
                <div class="input-group">
                    <input type="text" name="name" class="form-control py-3 @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" style="border-color: @error('name') #dc3545 @else #f1f5f9 @enderror; background-color: #fafafa; font-size: 0.95rem;">
                    @error('name')
                    <span class="input-group-text bg-white border-start-0 text-danger" style="border-color: #dc3545;"><i class="fa-regular fa-circle-exclamation"></i></span>
                    <div class="invalid-feedback mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-5">
                <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Division PJ</label>
                <div class="input-group">
                    <!-- <span class="input-group-text bg-light text-muted px-4" style="border-color: @error('division_pj') #dc3545 @else #f1f5f9 @enderror; background-color: #f1f5f9 !important;"><i class="fas fa-user-plus" style="color: #b0b5ba;"></i></span> -->
                    <select name="division_pj" class="form-select py-3 @error('division_pj') is-invalid @enderror" style="border-color: @error('division_pj') #dc3545 @else #f1f5f9 @enderror; font-size: 0.95rem; background-color: #fafafa;">
                        <!-- <option>Select Division PJ</option> -->
                        <option value="Sarpras" {{ old('division_pj', $category->division_pj) == 'Sarpras' ? 'selected' : '' }}>Sarpras</option>
                        <option value="Tata Usaha" {{ old('division_pj', $category->division_pj) == 'Tata Usaha' ? 'selected' : '' }}>Tata Usaha</option>
                        <option value="Tefa" {{ old('division_pj', $category->division_pj) == 'Tefa' ? 'selected' : '' }}>Tefa</option>
                    </select>
                    @error('division_pj')
                    <span class="input-group-text bg-white border-start-0 text-danger" style="border-color: #dc3545;"><i class="fa-regular fa-circle-exclamation"></i></span>
                    <div class="invalid-feedback mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-3 mt-5">
                <a href="{{ url('/admin/categories') }}" class="btn text-dark px-4 py-2" style="background-color: #9ca3af; font-weight: 500;">Cancel</a>
                <button type="submit" class="btn text-white px-4 py-2" style="background-color: #7b61ff; font-weight: 500;">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
