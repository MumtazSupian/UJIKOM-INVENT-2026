@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm rounded-1 mt-3">
        <div class="card-body p-4">
            <div class="mb-4">
                <h5 class="fw-bold mb-1" style="color: #0f172a;">Items Table</h5>
                <!-- <p class="text-muted small mb-0">Data <span style="color: #d8719c;">.items</span></p> -->
            </div>

            <div class="table-responsive mt-4">
                <table class="table align-middle" style="color: #334155; margin-bottom: 0;">
                    <thead>
                        <tr style="border-bottom: 2px solid #f1f5f9;">
                            <th class="py-3 px-4 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">#</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Category</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Name</th>
                            <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Total</th>
                            <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Available
                            </th>
                            <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Lending Total
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $i => $item)
                            <tr style="border-bottom: 1px solid #f8fafc;">
                                <td class="py-4 px-4 text-center">{{ $i + 1 }}</td>
                                <td class="text-start py-4 text-dark" style="font-weight: 500;">
                                    {{ optional($item->category)->name }}</td>
                                <td class="text-start py-4 text-dark" style="font-weight: 500;">{{ $item->name }}</td>
                                <td class="text-center py-4">{{ $item->total }}</td>
                                <td class="text-center py-4">{{ $item->available }}</td>
                                <td class="text-center py-4">{{ $item->lending }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
