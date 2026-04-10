@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm rounded-1 mt-3">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #0f172a;">Lending Table</h5>
                    <!-- <p class="text-muted small mb-0">Data of <span style="color: #d8719c;">.lendings</span></p> -->
                </div>
                <div class="d-flex gap-3">
                    <a href="{{ route('operator.lendings.export') }}" class="btn text-white px-4 py-2"
                        style="background-color: #7b61ff; font-weight: 500; font-size: 0.95rem;">
                        Export Excel
                    </a>
                    <a href="{{ url('/operator/lendings/create') }}" class="btn text-white px-4 py-2"
                        style="background-color: #00d284; font-weight: 500; font-size: 0.95rem;">
                        <i class="fas fa-file-medical me-2"></i> Add
                    </a>
                </div>
            </div>

            @if (request('success') == 1 || session('success'))
                <div class="alert mb-4"
                    style="background-color: #d1fae5; color: #065f46; border: none; border-radius: 4px; padding: 1rem 1.5rem;">
                    {{ session('success') ?? 'Success add new lending item!' }}
                </div>
            @endif

            @if (request('returned') == 1)
                <div class="alert mb-4"
                    style="background-color: #d1fae5; color: #065f46; border: none; border-radius: 4px; padding: 1rem 1.5rem;">
                    Item is returned!
                </div>
            @endif

            <div class="table-responsive">
                <table class="table align-middle" style="color: #334155; margin-bottom: 0;">
                    <thead>
                        <tr style="border-bottom: 2px solid #f1f5f9;">
                            <th class="py-3 px-4 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">#</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Item</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Total</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Name</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Ket.</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Date</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Returned</th>
                            <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Edited By</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lendings as $i => $lend)
                            <tr style="border-bottom: 1px solid #f8fafc;">
                                <td class="py-4 px-4 text-center">{{ $i + 1 }}</td>
                                <td class="text-start py-4">{{ $lend->item->name ?? '-' }}</td>
                                <td class="text-start py-4">{{ $lend->total }}</td>
                                <td class="text-start py-4">{!! nl2br(e($lend->name)) !!}</td>
                                <td class="text-start py-4">{!! nl2br(e($lend->ket)) !!}</td>
                                
                                <td class="text-start py-4">{{ \Carbon\Carbon::parse($lend->created_at)->format('d F Y, H:i') }} WIB</td>
                                
                                <td class="text-start py-4">
                                    @if ($lend->returned_at)
                                        <span class="border rounded px-3 py-1"
                                            style="color: #14b8a6; border-color: #14b8a6 !important; font-size: 0.85rem; display: inline-block;">
                                            {{ \Carbon\Carbon::parse($lend->returned_at)->format('d F Y, H:i') }} WIB
                                        </span>
                                    @else
                                        <span class="border rounded px-3 py-1"
                                            style="color: #eab308; border-color: #eab308 !important; font-size: 0.85rem; display: inline-block;">
                                            not returned
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center py-4 text-dark" style="font-weight: 700; font-size: 0.95rem; line-height: 1.2;">
                                    {{ $lend->user->name ?? 'operator' }}
                                </td>
                                <td class="py-4 text-start">
                                    <div class="d-flex gap-2">
                                        @if (!$lend->returned_at)
                                            <form action="{{ url('/operator/lendings/' . $lend->id . '/returned') }}" method="POST" style="display:inline">
                                                @csrf
                                                <button type="submit" class="btn text-dark px-3 py-1"
                                                    style="background-color: #fbbf24; border: none; border-radius: 4px; font-size: 0.95rem; font-weight: 500;">
                                                    Returned
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ url('/operator/lendings/' . $lend->id) }}" method="POST" style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn text-white px-3 py-1"
                                                style="background-color: #ef4444; border-radius: 4px; font-size: 0.95rem;">
                                                Delete
                                            </button>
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
