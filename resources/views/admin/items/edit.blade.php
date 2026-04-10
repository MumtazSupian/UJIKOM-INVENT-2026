@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm rounded-1 mt-3">
        <div class="card-body p-4 p-md-5">
            <div class="mb-5">
                <h5 class="fw-bold mb-1" style="color: #0f172a;">Edit Item Forms</h5>
                <!-- <p class="text-muted small mb-0">Please <span style="color: #d8719c;">.fill-all</span> input form with right
                    value.</p> -->
            </div>

            <form action="{{ route('admin.items.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Name</label>
                    <div class="input-group">
                        <input type="text" name="name" class="form-control py-3 @error('name') is-invalid @enderror"
                            value="{{ old('name', $item->name) }}"
                            style="border-color: @error('name') #dc3545 @else #f1f5f9 @enderror; background-color: #fafafa; font-size: 0.95rem;">
                        @error('name')
                            <span class="input-group-text bg-white border-start-0 text-danger" style="border-color: #dc3545;"><i
                                    class="fa-regular fa-circle-exclamation"></i></span>
                            <div class="invalid-feedback mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Category</label>
                    <div class="input-group">
                        <select name="category_id" class="form-select py-3 @error('category_id') is-invalid @enderror"
                            style="border-color: @error('category_id') #dc3545 @else #f1f5f9 @enderror; font-size: 0.95rem;">
                            @foreach ($categories as $c)
                                <option value="{{ $c->id }}"
                                    {{ old('category_id', $item->category_id) == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="input-group-text bg-white border-start-0 text-danger" style="border-color: #dc3545;"><i
                                    class="fa-regular fa-circle-exclamation"></i></span>
                            <div class="invalid-feedback mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Total</label>
                    <div class="input-group">
                        <input type="number" name="total" class="form-control py-3 @error('total') is-invalid @enderror"
                            value="{{ old('total', $item->total) }}"
                            style="border-color: @error('total') #dc3545 @else #f1f5f9 @enderror; background-color: #fafafa; font-size: 0.95rem;">
                        <span class="input-group-text bg-light text-muted px-4"
                            style="border-color: #f1f5f9; background-color: #f1f5f9 !important;">item</span>
                        @error('total')
                            <span class="input-group-text bg-white border-start-0 text-danger" style="border-color: #dc3545;"><i
                                    class="fa-regular fa-circle-exclamation"></i></span>
                            <div class="invalid-feedback mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-5">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">
                        New Broke Item <span style="color: #fb5400; font-size: 0.95rem;">(currently:
                            {{ $item->repair }})</span>
                    </label>
                    <div class="input-group">
                        <input type="number" name="new_broke_item"
                            class="form-control py-3 @error('new_broke_item') is-invalid @enderror"
                            value="{{ old('new_broke_item', 0) }}"
                            style="border-color: @error('new_broke_item') #dc3545 @else #f1f5f9 @enderror; background-color: #fafafa; font-size: 0.95rem;">
                        <span class="input-group-text bg-light text-muted px-4"
                            style="border-color: #f1f5f9; background-color: #f1f5f9 !important;">item</span>
                        @error('new_broke_item')
                            <span class="input-group-text bg-white border-start-0 text-danger" style="border-color: #dc3545;"><i
                                    class="fa-regular fa-circle-exclamation"></i></span>
                            <div class="invalid-feedback mt-2" style="font-size: 0.9rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-5">
                    <a href="{{ url('/admin/items') }}" class="btn text-dark px-4 py-2"
                        style="background-color: #9ca3af; font-weight: 500;">Cancel</a>
                    <button type="submit" class="btn text-white px-4 py-2"
                        style="background-color: #7b61ff; font-weight: 500;">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection
