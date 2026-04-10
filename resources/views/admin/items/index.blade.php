@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm rounded-1 mt-3">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #0f172a;">Items Table</h5>
                    <!-- <p class="text-muted small mb-0">Add, delete, update <span style="color: #d8719c;">.items</span></p> -->
                </div>
                <div class="d-flex gap-3">
                    <a href="{{ route('admin.items.export') }}" class="btn text-white px-4 py-2"
                        style="background-color: #7b61ff; font-weight: 500; font-size: 0.95rem;">
                        Export Excel
                    </a> 
                    <a href="{{ route('admin.items.create') }}" class="btn text-white px-4 py-2"
                        style="background-color: #00d284; font-weight: 500; font-size: 0.95rem;">
                        <i class="fas fa-file-medical me-2"></i> Add
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" style="color: #334155; margin-bottom: 0;">
                    <thead>
                        <tr style="border-bottom: 2px solid #f1f5f9;">
                            <th class="py-3 px-4 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">#</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Category</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Name</th>
                            <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Total</th>
                            <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Repair</th>
                            <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Lending</th>
                            <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr style="border-bottom: 1px solid #f8fafc;">
                                <td class="py-4 px-4 text-center">{{ $loop->iteration }}.</td>
                                <td class="text-start py-4">{{ optional($item->category)->name }}</td>
                                <td class="text-start py-4">{{ $item->name }}</td>
                                <td class="text-center py-4">{{ $item->total }}</td>
                                <td class="text-center py-4">{{ $item->repair }}</td>
                                <td class="text-center py-4">
                                    @if ($item->lending > 0)
                                        <a
                                            href="{{ route('admin.items.lending', ['item_id' => $item->id]) }}">{{ $item->lending }}</a>
                                    @else
                                        0
                                    @endif
                                </td>
                                <td class="py-4 text-center">
                                    <a href="{{ route('admin.items.edit', $item->id) }}" class="btn text-white px-3 py-2"
                                        style="background-color: #7b61ff; font-weight: 500;">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-4 px-4 text-center" colspan="7">No items found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
