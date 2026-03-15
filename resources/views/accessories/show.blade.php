@extends('layouts.app')

@section('title', 'View Accessory Issue')

@section('content')
<div class="detail-container">
    <div class="detail-header">
        <h2>Accessory Issue Details - Voucher: {{ $accessory->voucher_no }}</h2>
        <div class="header-actions">
            <a href="{{ route('accessories.edit', $accessory->id) }}" class="btn-edit">Edit</a>
            <a href="{{ route('accessories.print', $accessory->id) }}" class="btn-print" target="_blank">Print</a>
            <a href="{{ route('accessories.index') }}" class="btn-back">Back to List</a>
        </div>
    </div>

    <div class="detail-card">
        <div class="detail-row">
            <div class="detail-label">Voucher No:</div>
            <div class="detail-value">{{ $accessory->voucher_no }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Issue Date:</div>
            <div class="detail-value">{{ $accessory->formatted_issue_date }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Division:</div>
            <div class="detail-value">{{ $accessory->division->name ?? 'N/A' }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Appointment:</div>
            <div class="detail-value">{{ $accessory->appointment->name ?? 'N/A' }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Person Name:</div>
            <div class="detail-value">{{ $accessory->name }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Status:</div>
            <div class="detail-value">{!! $accessory->status_badge !!}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Remarks:</div>
            <div class="detail-value">{{ $accessory->remarks ?? 'N/A' }}</div>
        </div>

        @if(isset($items) && $items->count())
            <div style="margin-top: 20px;">
                <h4 style="margin-bottom: 10px; color:#444;">Items in this voucher</h4>
                <table style="width:100%; border-collapse:collapse; font-size:13px; background:white; border-radius:6px; overflow:hidden;">
                    <thead>
                        <tr style="background:#e6f0fa;">
                            <th style="padding:8px; border-bottom:1px solid #ddd; text-align:left;">Accessory</th>
                            <th style="padding:8px; border-bottom:1px solid #ddd; text-align:right;">Qty</th>
                            <th style="padding:8px; border-bottom:1px solid #ddd; text-align:right;">Damage</th>
                            <th style="padding:8px; border-bottom:1px solid #ddd; text-align:right;">Value (৳)</th>
                            <th style="padding:8px; border-bottom:1px solid #ddd; text-align:left;">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td style="padding:7px 8px; border-bottom:1px solid #f0f0f0;">
                                    {{ $item->accessory->name ?? 'N/A' }}
                                </td>
                                <td style="padding:7px 8px; border-bottom:1px solid #f0f0f0; text-align:right;">
                                    {{ $item->quantity }}
                                </td>
                                <td style="padding:7px 8px; border-bottom:1px solid #f0f0f0; text-align:right;">
                                    {{ $item->damage_quantity }}
                                </td>
                                <td style="padding:7px 8px; border-bottom:1px solid #f0f0f0; text-align:right;">
                                    {{ number_format($item->value, 2) }}
                                </td>
                                <td style="padding:7px 8px; border-bottom:1px solid #f0f0f0;">
                                    {{ $item->remarks ?? '' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<style>
.detail-container {
    max-width: 800px;
    margin: 20px auto;
    padding: 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #e0e0e0;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.btn-back {
    background: #6c757d;
    color: white;
    padding: 8px 16px;
    border-radius: 4px;
    text-decoration: none;
}

.btn-back:hover {
    background: #5a6268;
}

.detail-card {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
}

.detail-row {
    display: flex;
    margin-bottom: 10px;
    padding: 8px;
    border-bottom: 1px dashed #e9ecef;
}

.detail-label {
    flex: 0 0 150px;
    font-weight: 600;
    color: #555;
}

.detail-value {
    flex: 1;
    color: #333;
}
</style>
@endsection