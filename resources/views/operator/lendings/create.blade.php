@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm rounded-1 mt-3">
        <div class="card-body p-4 p-md-5">
            <div class="mb-5">
                <h5 class="fw-bold mb-1" style="color: #0f172a;">Lending Form</h5>
                <!-- <p class="text-muted small mb-0">Please <span style="color: #d8719c;">.fill-all</span> input form with right
                    value.</p> -->
            </div>

            @if (request('error') == 1)
                <div class="alert mb-5"
                    style="background-color: #fecdd3; color: #9f1239; border: none; border-radius: 4px; padding: 1.25rem 1.5rem; font-size: 1.1rem; font-weight: 500;">
                    Total item more than available!
                </div>
            @endif
            <form action="{{ url('/operator/lendings') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Name</label>
                    <div class="input-group">
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control py-3"
                            placeholder="Name"
                            style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem;">
                    </div>
                </div>

                <div id="dynamic-items-container">
                    <div class="item-group position-relative mb-4">
                        <div class="mb-4">
                            <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Items</label>
                            <div class="input-group">
                                <select name="items[]" class="form-select py-3"
                                    style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem; color: #64748b;">
                                    <option value="">Select Items</option>
                                    @foreach ($items as $it)
                                        <option value="{{ $it->id }}">{{ $it->name }} (available:
                                            {{ $it->available }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Total</label>
                            <div class="input-group">
                                <input type="number" name="totals[]" class="form-control py-3" placeholder="total item"
                                    style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <a href="#" id="add-more-items" class="text-decoration-none"
                        style="color: #06b6d4; font-weight: 500; font-size: 1.05rem;">
                        <i class="fas fa-chevron-down me-1" style="font-size: 0.85rem;"></i> More
                    </a>
                </div>

                <div class="mb-5">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Ket.</label>
                    <div class="input-group">
                        <textarea name="ket" class="form-control py-3" rows="4"
                            style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem;">{{ old('ket') }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-start gap-3 mt-5">
                    <button type="submit" class="btn text-white px-4 py-2"
                        style="background-color: #7b61ff; font-weight: 500;">Submit</button>
                    <a href="{{ url('/operator/lendings') }}" class="btn text-dark px-4 py-2"
                        style="background-color: #81818162; border: 1px solid #f1f5f99f; font-weight: 500;">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('dynamic-items-container');
            const addButton = document.getElementById('add-more-items');

            const itemsOptions =
                `@foreach ($items as $it)<option value="{{ $it->id }}">{{ $it->name }} (available: {{ $it->available }})</option>@endforeach`;

            addButton.addEventListener('click', function(e) {
                e.preventDefault();

                const newGroup = document.createElement('div');
                newGroup.className = 'item-group position-relative mb-4 pt-4 mt-2';
                newGroup.style.borderTop = '1px dashed #cbd5e1';

                newGroup.innerHTML = `
                <button type="button" class="btn-close position-absolute remove-item-btn" aria-label="Close" style="top: 15px; right: 0; font-size: 0.8rem;"></button>
                
                <div class="mb-4">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Items</label>
                    <div class="input-group">
                        <select name="items[]" class="form-select py-3" style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem; color: #64748b;">
                            <option value="">Select Items</option>
                            ${itemsOptions}
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Total</label>
                    <div class="input-group">
                        <input type="number" name="totals[]" class="form-control py-3" placeholder="total item" style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem;">
                    </div>
                </div>
            `;

                container.appendChild(newGroup);

                const removeBtn = newGroup.querySelector('.remove-item-btn');
                removeBtn.addEventListener('click', function() {
                    newGroup.remove();
                });
            });
        });
    </script>
@endsection
