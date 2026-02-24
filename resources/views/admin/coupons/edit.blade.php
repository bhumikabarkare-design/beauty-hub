@extends('admin.layout')

@section('content')
<style>
    .form-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 30px;
    }

    .form-header {
        margin-bottom: 35px;
        padding-bottom: 20px;
        border-bottom: 3px solid #f59e0b;
    }

    .form-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }

    .form-card {
        background: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group:last-of-type {
        margin-bottom: 30px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #374151;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control, .form-select {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f9fafb;
        font-family: inherit;
    }

    .form-control:focus, .form-select:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-hint {
        font-size: 12px;
        color: #6b7280;
        margin-top: 6px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 40px;
    }

    .btn-submit {
        flex: 1;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        padding: 14px 28px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
    }

    .btn-cancel {
        flex: 1;
        background: #e5e7eb;
        color: #374151;
        padding: 14px 28px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-cancel:hover {
        background: #d1d5db;
        color: #1f2937;
        text-decoration: none;
    }

    .error-message {
        color: #dc2626;
        font-size: 13px;
        margin-top: 5px;
        font-weight: 500;
    }

    .status-toggle {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .toggle-option {
        flex: 1;
    }

    .toggle-option input[type="radio"] {
        display: none;
    }

    .toggle-label {
        display: block;
        padding: 12px 15px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        text-align: center;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        background: #f9fafb;
    }

    .toggle-option input[type="radio"]:checked + .toggle-label {
        border-color: #667eea;
        background: #667eea;
        color: white;
    }
</style>

<div class="form-container">
    <div class="form-header">
        <h2>✏️ Edit Coupon</h2>
    </div>

    <div class="form-card">
        <form action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Coupon Code</label>
                <input type="text" 
                       name="code" 
                       class="form-control" 
                       value="{{ $coupon->code }}"
                       required>
                @error('code')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Discount Type</label>
                    <select name="type" class="form-select" required>
                        <option value="fixed" {{ $coupon->type == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                        <option value="percent" {{ $coupon->type == 'percent' ? 'selected' : '' }}>Percentage</option>
                    </select>
                    @error('type')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Discount Value</label>
                    <input type="number" 
                           name="value" 
                           class="form-control" 
                           step="0.01"
                           value="{{ $coupon->value }}"
                           required>
                    @error('value')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Minimum Purchase Amount</label>
                <input type="number" 
                       name="min_amount" 
                       class="form-control" 
                       step="0.01"
                       value="{{ $coupon->min_amount }}">
                <div class="form-hint">Customers must spend this amount to use coupon</div>
            </div>

            <div class="form-group">
                <label class="form-label">Expiry Date</label>
                <input type="date" 
                       name="expiry_date" 
                       class="form-control" 
                       value="{{ $coupon->expiry_date }}"
                       required>
                @error('expiry_date')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Status</label>
                <div class="status-toggle">
                    <div class="toggle-option">
                        <input type="radio" 
                               id="status-active" 
                               name="status" 
                               value="1" 
                               {{ $coupon->status ? 'checked' : '' }}>
                        <label for="status-active" class="toggle-label">✓ Active</label>
                    </div>
                    <div class="toggle-option">
                        <input type="radio" 
                               id="status-inactive" 
                               name="status" 
                               value="0" 
                               {{ !$coupon->status ? 'checked' : '' }}>
                        <label for="status-inactive" class="toggle-label">✗ Inactive</label>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">✓ Update Coupon</button>
                <a href="{{ route('admin.coupons.index') }}" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection