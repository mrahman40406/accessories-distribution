@extends('layouts.app')

@section('title', 'Edit Accessory Issue')

@section('content')
<div class="edit-container">
    <div class="edit-header">
        <h2>Edit Accessory Issue - Voucher: {{ $accessory->voucher_no }}</h2>
        <a href="{{ route('accessories.index') }}" class="btn-back">Back to List</a>
    </div>

    <div class="edit-card">
        <form method="POST" action="{{ route('accessories.update', $accessory->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Issue Date <span class="required">*</span></label>
                <input type="date" name="issue_date" value="{{ $accessory->issue_date->format('Y-m-d') }}" required>
            </div>

            <div class="form-group">
                <label>Accessory Name <span class="required">*</span></label>
                <select name="accessory_id" required>
                    <option value="">Select Accessory</option>
                    @foreach($accessoriesList as $item)
                        <option value="{{ $item->id }}" {{ $accessory->accessory_id == $item->id ? 'selected' : '' }}>
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-row">
                <div class="form-group half">
                    <label>Quantity <span class="required">*</span></label>
                    <input type="number" name="quantity" min="1" value="{{ $accessory->quantity }}" required>
                </div>

                <div class="form-group half">
                    <label>Damage Quantity</label>
                    <input type="number" name="damage_quantity" min="0" value="{{ $accessory->damage_quantity }}">
                </div>
            </div>

            <div class="form-group">
                <label>Division <span class="required">*</span></label>
                <select name="division_id" required>
                    <option value="">Select Division</option>
                    @foreach($divisions as $division)
                        <option value="{{ $division->id }}" {{ $accessory->division_id == $division->id ? 'selected' : '' }}>
                            {{ $division->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Appointment</label>
                <select name="appointment_id">
                    <option value="">Select Appointment</option>
                    @foreach($appointments as $appointment)
                        <option value="{{ $appointment->id }}" {{ $accessory->appointment_id == $appointment->id ? 'selected' : '' }}>
                            {{ $appointment->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Person Name <span class="required">*</span></label>
                <input type="text" name="name" value="{{ $accessory->name }}" required>
            </div>

            <div class="form-group">
                <label>Tracking ID</label>
                <input type="text" name="tracking_id" value="{{ $accessory->tracking_id ?? '' }}">
            </div>

            <div class="form-row">
                <div class="form-group half">
                    <label>Status <span class="required">*</span></label>
                    <select name="status" required>
                        <option value="new" {{ $accessory->status == 'new' ? 'selected' : '' }}>New</option>
                        <option value="repair" {{ $accessory->status == 'repair' ? 'selected' : '' }}>Repair</option>
                    </select>
                </div>

                <div class="form-group half">
                    <label>Value (৳) <span class="required">*</span></label>
                    <input type="number" name="value" min="0" step="0.01" value="{{ $accessory->value }}" required>
                </div>
            </div>

            <div class="form-group">
                <label>Remarks</label>
                <textarea name="remarks" rows="2">{{ $accessory->remarks }}</textarea>
            </div>

            <div class="form-actions">
                <button type="button" onclick="window.location='{{ route('accessories.index') }}'">Cancel</button>
                <button type="submit">Update</button>
            </div>
        </form>
    </div>
</div>

<style>
.edit-container {
    max-width: 800px;
    margin: 20px auto;
    padding: 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.edit-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #e0e0e0;
}

.edit-card {
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
}

.form-row {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
}

.form-group.half {
    flex: 1;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 5px;
    color: #555;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
}

.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.form-actions button {
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
}

.form-actions button[type="button"] {
    background: #6c757d;
    color: white;
}

.form-actions button[type="submit"] {
    background: #28a745;
    color: white;
    flex: 1;
}

.required {
    color: red;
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
</style>
@endsection