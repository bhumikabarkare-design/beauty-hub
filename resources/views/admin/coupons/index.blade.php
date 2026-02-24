@extends('admin.layout')

@section('content')
<style>
    .coupon-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 3px solid #f59e0b;
    }

    .coupon-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }

    .btn-add-coupon {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-add-coupon:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        color: white;
        text-decoration: none;
    }

    .coupons-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .coupon-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        border-left: 5px solid #667eea;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .coupon-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .coupon-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
    }

    .coupon-code {
        font-size: 22px;
        font-weight: 700;
        color: #667eea;
        margin-bottom: 15px;
        word-break: break-word;
        font-family: 'Courier New', monospace;
    }

    .coupon-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 20px;
    }

    .detail-item {
        padding: 12px;
        background: #f9fafb;
        border-radius: 8px;
    }

    .detail-label {
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }

    .detail-value {
        font-size: 16px;
        font-weight: 600;
        color: #1f2937;
    }

    .coupon-type-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .type-fixed {
        background: #dbeafe;
        color: #1e40af;
    }

    .type-percent {
        background: #fce7f3;
        color: #be123c;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-active {
        background: #d1fae5;
        color: #065f46;
    }

    .status-inactive {
        background: #fee2e2;
        color: #7f1d1d;
    }

    .coupon-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }

    .btn-edit {
        flex: 1;
        background: #3b82f6;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-edit:hover {
        background: #2563eb;
        color: white;
        text-decoration: none;
    }

    .btn-delete {
        flex: 1;
        background: #ef4444;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-delete:hover {
        background: #dc2626;
    }

    .no-coupons {
        text-align: center;
        padding: 60px 20px;
        color: #6b7280;
    }

    .no-coupons-icon {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .no-coupons p {
        font-size: 18px;
        margin-bottom: 20px;
    }
</style>

<div class="container" style="padding: 25px 0;">
    <div class="coupon-header">
        <h2>💰 Coupons Management</h2>
        <a href="{{ route('admin.coupons.create') }}" class="btn-add-coupon">+ Add New Coupon</a>
    </div>

    @if($coupons->count() > 0)
        <div class="coupons-grid">
            @foreach($coupons as $coupon)
            <div class="coupon-card">
                <span class="coupon-type-badge {{ $coupon->type == 'fixed' ? 'type-fixed' : 'type-percent' }}">
                    {{ ucfirst($coupon->type) }}
                </span>

                <div class="coupon-code">{{ $coupon->code }}</div>

                <div class="coupon-details">
                    <div class="detail-item">
                        <div class="detail-label">Discount Value</div>
                        <div class="detail-value">
                            @if($coupon->type == 'percent')
                                {{ $coupon->value }}%
                            @else
                                ${{ $coupon->value }}
                            @endif
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Min Amount</div>
                        <div class="detail-value">${{ $coupon->min_amount ?? 'N/A' }}</div>
                    </div>
                </div>

                <div class="detail-item" style="margin-bottom: 15px;">
                    <div class="detail-label">Expiry Date</div>
                    <div class="detail-value">{{ date('M d, Y', strtotime($coupon->expiry_date)) }}</div>
                </div>

                <div class="status-badge {{ $coupon->status ? 'status-active' : 'status-inactive' }}">
                    {{ $coupon->status ? '✓ Active' : '✗ Inactive' }}
                </div>

                <div class="coupon-actions">
                    <a href="{{ route('admin.coupons.edit',$coupon->id) }}" class="btn-edit">✎ Edit</a>
                    <form action="{{ route('admin.coupons.destroy',$coupon->id) }}" method="POST" style="flex: 1;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('Are you sure?')">🗑️ Delete</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="no-coupons">
            <div class="no-coupons-icon">📭</div>
            <p>No coupons yet</p>
            <a href="{{ route('admin.coupons.create') }}" class="btn-add-coupon">Create Your First Coupon</a>
        </div>
    @endif
</div>
@endsection