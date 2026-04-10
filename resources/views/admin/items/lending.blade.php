@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm rounded-1 mt-3">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #0f172a;">Lending Table</h5>
                    <!-- <p class="text-muted small mb-0">Data of <span style="color: #d8719c;">.lendings</span></p> -->
                </div>
                <a href="{{ route('admin.items.index') }}" class="btn text-dark px-4 py-2"
                    style="background-color: #9ca3af; font-weight: 500; font-size: 0.95rem;">
                    Back
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" style="color: #334155; margin-bottom: 0;">
                    <thead>
                        <tr style="border-bottom: 2px solid #f1f5f9;">
                            <th class="py-3 px-4 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">#</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Item</th>
                            <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Total</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Name</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Ket.</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Date</th>
                            <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Returned</th>
                            <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Edited By
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($lendings) && $lendings->count() > 0)
                            @foreach ($lendings as $lend)
                                <tr style="border-bottom: 1px solid #f8fafc;">
                                    <td class="py-4 px-4 text-center">{{ $loop->iteration }}.</td>
                                    <td class="text-start py-4">{{ $item->name ?? (optional($lend->item)->name ?? '-') }}</td>
                                    <td class="text-center py-4">{{ $lend->total ?? '-' }}</td>
                                    <td class="text-start py-4">{{ $lend->name ?? ($lend->borrower_name ?? '-') }}</td>
                                    <td class="text-start py-4">{{ $lend->ket ?? ($lend->note ?? '-') }}</td>
                                    <td class="text-start py-4">
                                        {{ $lend->created_at ? \Carbon\Carbon::parse($lend->created_at)->format('d F, Y') : '-' }}
                                    </td>
                                    <td class="py-4 text-center">
                                        @if (isset($lend->returned) && $lend->returned)
                                            <span class="px-3 py-1"
                                                style="color: #10b981; border: 1px solid #10b981; border-radius: 4px; font-size: 0.85rem;">returned</span>
                                        @else
                                            <span class="px-3 py-1"
                                                style="color: #f59e0b; border: 1px solid #f59e0b; border-radius: 4px; font-size: 0.85rem;">not
                                                returned</span>
                                        @endif
                                    </td>
                                    <td class="py-4 text-center fw-bold" style="color: #0f172a;">
                                        {{ $lend->edited_by ?? (optional($lend->user)->name ?? '-') }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="8" class="py-4 px-4 text-center">No lending records found for this item.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
