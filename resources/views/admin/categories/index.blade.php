@extends('layouts.app')


@section('content')
<div class="card border-0 shadow-sm rounded-1 mt-3">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1" style="color: #0f172a;">Categories Table</h5>
                <!-- <p class="text-muted small mb-0">Add, delete, update <span style="color: #d8719c;">.categories</span></p> -->
            </div>
            <a href="{{ url('/admin/categories/create') }}" class="btn text-white px-4 py-2" style="background-color: #00d284; font-weight: 500; font-size: 0.95rem;">
                <i class="fas fa-file-medical me-2"></i> Add
            </a>
        </div>
        
        <div class="table-responsive">
            <table class="table align-middle" style="color: #334155; margin-bottom: 0;">
                <thead>
                    <tr style="border-bottom: 2px solid #f1f5f9;">
                        <th class="py-3 px-4 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">#</th>
                        <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Name</th>
                        <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Division PJ</th>
                        <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Total Items</th>
                        <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr style="border-bottom: 1px solid #f8fafc;">
                        <td class="py-4 px-4 text-center">{{ $loop->iteration }}.</td>
                        <td class="text-start py-4">{{ $category->name }}</td>
                        <td class="py-4 text-center">{{ $category->division_pj }}</td>
                        <td class="py-4 text-center">{{ $category->items_count }}</td>
                        <td class="py-4 text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn text-white px-4 py-1" style="background-color: #7b61ff; border-radius: 4px; font-size: 0.95rem;">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn text-white px-3 py-1" style="background-color: #ef4444; border-radius: 4px; font-size: 0.95rem;">Delete</button>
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
