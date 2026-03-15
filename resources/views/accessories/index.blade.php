@extends('layouts.app')

@section('title', 'Accessories Distribution System')

@section('content')
<div class="container">

    <!-- LEFT PANEL: ENTRY FORM -->
    <div class="entry-panel">
        <h2>Accessories Distribution Entry</h2>
        <div class="form-section">
            <h3>New Entry</h3>
            <form id="accessoryForm" method="POST" action="{{ route('accessories.store') }}">
                @csrf
                <div class="form-group">
                    <label>Issue Date <span class="required">*</span></label>
                    <input type="date" name="issue_date" id="issue_date" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="form-group">
                    <label>Division <span class="required">*</span></label>
                    <select name="division_id" id="division_id" required>
                        <option value="">Select Division</option>
                        @foreach($divisions as $division)
                            <option value="{{ $division->id }}">{{ $division->name }} ({{ $division->code }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Appointment</label>
                    <select name="appointment_id" id="appointment_id">
                        <option value="">Select Appointment</option>
                        @foreach($appointments as $appointment)
                            <option value="{{ $appointment->id }}">{{ $appointment->rank }} {{ $appointment->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Person Name <span class="required">*</span></label>
                    <input type="text" name="name" id="name" placeholder="e.g. Kaniz Fatima" required>
                </div>

                <div class="form-group">
                    <label>Tracking ID</label>
                    <input type="text" name="tracking_id" id="tracking_id" placeholder="e.g. 2025-0150">
                </div>

                <div class="form-group">
                    <label>Status <span class="required">*</span></label>
                    <select name="status" id="status" required>
                        <option value="new">New</option>
                        <option value="repair">Repair</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="items-label">
                        <span>Items</span>
                        <button type="button" class="btn-inline" id="openAddAccessory">+ Add Accessory</button>
                    </label>
                </div>

                <datalist id="accessories-datalist">
                    @foreach($accessoriesList as $accessory)
                        <option value="{{ $accessory->name }}" data-id="{{ $accessory->id }}"></option>
                    @endforeach
                </datalist>

                <div class="modal-overlay" id="addAccessoryModal" style="display:none;">
                    <div class="modal">
                        <div class="modal-header">
                            <h3>Add New Accessory</h3>
                            <button type="button" class="modal-close" id="closeAddAccessory" aria-label="Close">×</button>
                        </div>
                        <form id="addAccessoryForm">
                            <div class="form-group">
                                <label>Name <span class="required">*</span></label>
                                <input type="text" id="newAccessoryName" required>
                            </div>
                            <div class="form-row">
                                <div class="form-group half">
                                    <label>Category</label>
                                    <input type="text" id="newAccessoryCategory" placeholder="Optional">
                                </div>
                                <div class="form-group half">
                                    <label>Default Value (৳)</label>
                                    <input type="number" id="newAccessoryDefaultValue" min="0" step="0.01" value="0">
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="button" id="cancelAddAccessory">Cancel</button>
                                <button type="submit" id="saveAddAccessory">Save</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div id="itemRows">
                    <div class="item-row">
                        <div class="form-group">
                            <label>Accessory Name <span class="required">*</span></label>
                            <input type="text" class="accessory-name" list="accessories-datalist" placeholder="Type accessory name..." autocomplete="off" required>
                            <input type="hidden" name="accessory_id" class="accessory-id" value="">
                        </div>

                        <div class="form-row">
                            <div class="form-group half">
                                <label>Quantity <span class="required">*</span></label>
                                <input type="number" name="quantity" class="quantity-input" min="1" value="1" required>
                            </div>
                            <div class="form-group half">
                                <label>Damage Quantity</label>
                                <input type="number" name="damage_quantity" class="damage-input" min="0" value="0">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Value (৳) <span class="required">*</span></label>
                            <input type="number" name="value" class="value-input" min="0" step="0.01" placeholder="Enter value" required>
                        </div>

                        <div class="form-group">
                            <label>Remarks</label>
                            <textarea name="remarks" class="remarks-input" rows="2" placeholder="Item-wise remarks..."></textarea>
                        </div>

                        <button type="button" class="remove-item-row" style="display: none;">Remove item</button>
                    </div>
                </div>

                <div class="add-item-wrapper">
                    <button type="button" id="addItemRow">+ Add another item</button>
                </div>

                <div class="form-group">
                    <label>Voucher Number</label>
                    <div class="voucher-row">
                        <input type="text" name="voucher_no" id="voucherNumber" placeholder="Auto-generated" readonly>
                        <button type="button" id="generateVoucher">Generate</button>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" id="cancelBtn">Cancel</button>
                    <button type="submit" id="createBtn">Create</button>
                </div>
            </form>
        </div>
    </div>

    <!-- RIGHT PANEL: ISSUES TABLE -->
    <div class="issues-panel">
        <h2>Accessories Issues</h2>
        <div class="toolbar">
            <input type="text" id="searchAll" placeholder="Search by Voucher, Name, Accessory...">
            <div class="export-buttons">
                <a href="{{ route('accessories.export-excel') }}" class="btn-export btn-excel" title="Download Excel"><i class="fas fa-file-excel"></i> Excel</a>
                <a href="{{ route('accessories.export-pdf') }}" class="btn-export btn-pdf" title="Download PDF"><i class="fas fa-file-pdf"></i> PDF</a>
            </div>
        </div>
        <div class="table-wrapper">
            <table id="issuesTable">
                <thead>
                    <tr>
                        <th>Voucher No</th>
                        <th>Date</th>
                        <th>Accessory</th>
                        <th>Division</th>
                        <th>Appointment</th>
                        <th>Name</th>
                        <th>Qty</th>
                        <th>Damage</th>
                        <th>Value</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @foreach($accessories as $accessory)
                        <tr class="data-row">
                            <td class="voucher-cell">{{ $accessory->voucher_no }}</td>
                            <td class="date-cell">{{ $accessory->formatted_issue_date }}</td>
                            <td class="accessory-cell">{{ $accessory->accessory->name ?? 'N/A' }}</td>
                            <td class="division-cell">{{ $accessory->division->name ?? 'N/A' }}</td>
                            <td class="appointment-cell">{{ $accessory->appointment->name ?? 'N/A' }}</td>
                            <td class="name-cell">{{ $accessory->name }}</td>
                            <td class="quantity-cell">{{ $accessory->quantity }}</td>
                            <td class="damage-cell">{{ $accessory->damage_quantity }}</td>
                            <td class="value-cell">৳{{ number_format($accessory->value,2) }}</td>
                            <td class="status-cell">
                                <span class="status-badge {{ $accessory->status }}">{{ ucfirst($accessory->status) }}</span>
                            </td>
                            <td class="remarks-cell">{{ Str::limit($accessory->remarks ?? '', 30) }}</td>
                            <td class="actions-cell">
                                <div class="action-buttons">
                                    <a href="{{ route('accessories.show', $accessory->id) }}" class="btn-view" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('accessories.edit', $accessory->id) }}" class="btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                                    <a href="{{ route('accessories.print', $accessory->id) }}" class="btn-print" title="Print" target="_blank"><i class="fas fa-print"></i></a>
                                    <button class="btn-delete" onclick="deleteAccessory({{ $accessory->id }})" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">{{ $accessories->links() }}</div>
        <div id="rowCount">Showing {{ $accessories->firstItem() ?? 0 }} to {{ $accessories->lastItem() ?? 0 }} of {{ $accessories->total() }} entries</div>
    </div>
</div>
@endsection





@push('scripts')
<script>
$(document).ready(function() {
    // CSRF Token setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function syncAccessoryId($row) {
        let accessoryName = ($row.find('.accessory-name').val() || '').trim();
        if (!accessoryName) {
            $row.find('.accessory-id').val('');
            return;
        }

        let matchedOption = $('#accessories-datalist option').filter(function() {
            return ($(this).val() || '').trim() === accessoryName;
        }).first();

        let accessoryId = matchedOption.data('id') || '';
        $row.find('.accessory-id').val(accessoryId);
    }

    $(document).on('input change', '.accessory-name', function() {
        syncAccessoryId($(this).closest('.item-row'));
    });

    function openAddAccessoryModal() {
        $('#addAccessoryModal').show();
        $('#newAccessoryName').focus();
    }

    function closeAddAccessoryModal() {
        $('#addAccessoryModal').hide();
        $('#addAccessoryForm')[0].reset();
        $('#newAccessoryDefaultValue').val(0);
    }

    $('#openAddAccessory').on('click', function() {
        openAddAccessoryModal();
    });

    $('#closeAddAccessory, #cancelAddAccessory').on('click', function() {
        closeAddAccessoryModal();
    });

    $('#addAccessoryModal').on('click', function(e) {
        if (e.target === this) {
            closeAddAccessoryModal();
        }
    });

    $('#addAccessoryForm').on('submit', function(e) {
        e.preventDefault();

        let name = ($('#newAccessoryName').val() || '').trim();
        let category = ($('#newAccessoryCategory').val() || '').trim();
        let defaultValue = parseFloat($('#newAccessoryDefaultValue').val() || '0') || 0;

        if (!name) {
            alert('Please enter accessory name');
            return;
        }

        $.ajax({
            url: '{{ route("accessories.master.store") }}',
            type: 'POST',
            data: {
                name: name,
                category: category || null,
                default_value: defaultValue,
                is_active: 1,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (!response || !response.success || !response.data) {
                    alert('Failed to add accessory');
                    return;
                }

                let id = response.data.id;
                let newOption = $('<option>')
                    .attr('value', name)
                    .attr('data-id', id);

                $('#accessories-datalist').append(newOption);

                let $firstRow = $('#itemRows .item-row').first();
                $firstRow.find('.accessory-name').val(name);
                $firstRow.find('.accessory-id').val(id);

                closeAddAccessoryModal();
            },
            error: function(xhr) {
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    alert(xhr.responseJSON.message);
                    return;
                }

                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    let errors = xhr.responseJSON.errors;
                    let msg = '';
                    Object.keys(errors).forEach(function(key) {
                        msg += errors[key].join(', ') + '\n';
                    });
                    alert(msg.trim() || 'Validation error');
                    return;
                }

                alert('Error adding accessory');
            }
        });
    });

   // Auto-calculate value based on quantity and accessory default value - এই পুরো ফাংশনটি সরিয়ে দিন
// $('#accessory_id, #quantity').on('change keyup', function() { ... });

// পরিবর্তে, প্রতিটি row এর quantity change হলে damage quantity validate করুন
$(document).on('change keyup', '.quantity-input', function() {
    let $row = $(this).closest('.item-row');
    let quantity = parseInt($(this).val()) || 1;
    let damageQty = parseInt($row.find('.damage-input').val()) || 0;

    if (damageQty > quantity) {
        $row.find('.damage-input').val(quantity);
    }
});

$(document).on('change keyup', '.damage-input', function() {
    let $row = $(this).closest('.item-row');
    let quantity = parseInt($row.find('.quantity-input').val()) || 1;
    let damageQty = parseInt($(this).val()) || 0;

    if (damageQty > quantity) {
        $(this).val(quantity);
    }
});

    // Generate voucher number
    $('#generateVoucher, #voucherNumber').on('click dblclick', function(e) {
        e.preventDefault();
        $.get('{{ route("accessories.create") }}', function(data) {
            $('#voucherNumber').val(data.voucher_no);
        });
    });

    // Multiple item create সহ Form submit handler
$('#accessoryForm').on('submit', function(e) {
    e.preventDefault();

    // Common ফিল্ড (সব item এর জন্য same)
    var baseData = {
        'voucher_no': $('#voucherNumber').val() || '',
        'division_id': $('#division_id').val(),
        'appointment_id': $('#appointment_id').val() || '',
        'name': $('#name').val(),
        'tracking_id': $('#tracking_id').val() || '',
        'status': $('#status').val(),
        'issue_date': $('#issue_date').val(),
        '_token': $('meta[name="csrf-token"]').attr('content')
    };

    // ভ্যালিডেশন চেক
    if (!baseData.division_id) {
        alert('Please select a division');
        return;
    }
    if (!baseData.name) {
        alert('Please enter name');
        return;
    }

    // প্রতিটি item row থেকে data সংগ্রহ
    var items = [];
    $('#itemRows .item-row').each(function() {
        syncAccessoryId($(this));
        let accessoryId = $(this).find('.accessory-id').val();
        let quantity = parseInt($(this).find('.quantity-input').val()) || 1;
        let damageQty = parseInt($(this).find('.damage-input').val()) || 0;
        let value = parseFloat($(this).find('.value-input').val()) || 0;
        let remarks = $(this).find('.remarks-input').val() || '';

        // সম্পূর্ণ খালি row skip
        if (!accessoryId && !value && quantity === 0 && damageQty === 0) {
            return;
        }

        if (!accessoryId) {
            alert('Please select accessory for all items');
            items = [];
            return false;
        }

        if (value <= 0) {
            alert('Please enter a valid value for all items');
            items = [];
            return false;
        }

        if (damageQty > quantity) {
            alert('Damage quantity cannot be greater than total quantity');
            items = [];
            return false;
        }

        items.push({
            'accessory_id': accessoryId,
            'quantity': quantity,
            'damage_quantity': damageQty,
            'value': value,
            'remarks': remarks
        });
    });

    if (!items.length) {
        alert('Please add at least one item');
        return;
    }

    console.log('Sending multiple items:', items);
    console.log('Base data tracking_id:', baseData.tracking_id);

    var actionUrl = $(this).attr('action');
    var createdCount = 0;
    var total = items.length;
    var hasError = false;

    function createNext(index) {
        if (index >= total) {
            if (!hasError) {
                // ফর্ম ক্লিয়ার করুন
                $('#accessoryForm')[0].reset();
                $('#issue_date').val(new Date().toISOString().slice(0,10));
                $('#voucherNumber').val('');
                $('#itemRows .item-row').not(':first').remove();
                let firstRow = $('#itemRows .item-row').first();
                firstRow.find('.accessory-name').val('');
                firstRow.find('.accessory-id').val('');
                firstRow.find('.quantity-input').val(1);
                firstRow.find('.damage-input').val(0);
                firstRow.find('.value-input').val('');
                firstRow.find('.remarks-input').val('');
                firstRow.find('.remove-item-row').hide();

                alert('All accessories created successfully!');
                location.reload();
            }
            return;
        }

        var payload = Object.assign({}, baseData, items[index]);

        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: payload,
            success: function(response) {
                if (response.success) {
                    createdCount++;
                    createNext(index + 1);
                } else {
                    hasError = true;
                    alert('Error creating item ' + (index + 1) + ': ' + (response.message || 'Unknown error'));
                }
            },
            error: function(xhr) {
                hasError = true;
                let errorMessage = 'Error creating item ' + (index + 1) + ': ';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage += xhr.responseJSON.message;
                    
                    if (xhr.responseJSON.errors) {
                        console.log('Validation errors:', xhr.responseJSON.errors);
                        let errors = xhr.responseJSON.errors;
                        let errorList = '';
                        for (let field in errors) {
                            errorList += '\n- ' + errors[field].join(', ');
                        }
                        errorMessage += errorList;
                    }
                } else {
                    errorMessage += 'Please check your input and try again.';
                }
                alert(errorMessage);
                console.log('Error details:', xhr.responseText);
            }
        });
    }

    createNext(0);
});

  // Search functionality
// Search functionality with gray theme
$('#searchAll').on('keyup', function() {
    let term = $(this).val();
    
    $.get('{{ route("accessories.search") }}', {term: term}, function(response) {
        let tbody = $('#tableBody');
        tbody.empty();
        
        response.data.forEach(function(row) {
            let issueDate = row.issue_date ? new Date(row.issue_date) : new Date();
            let formattedDate = issueDate.toLocaleDateString('en-GB', {
                day: '2-digit', 
                month: 'short', 
                year: '2-digit'
            }).replace(/ /g, '-').toUpperCase();
            
            let accessoryName = row.accessory ? row.accessory.name : 'N/A';
            let divisionName = row.division ? row.division.name : 'N/A';
            let appointmentName = row.appointment ? row.appointment.name : 'N/A';
            
            let statusBadge = row.status === 'repair' ? 
                '<span class="status-badge repair">Repair</span>' : 
                '<span class="status-badge new">New</span>';
            
            let damageClass = row.damage_quantity > 0 ? 'has-damage' : 'no-damage';
            
            tbody.append(`
                <tr id="row-${row.id}" class="data-row">
                    <td class="voucher-cell">${row.voucher_no || ''}</td>
                    <td class="date-cell">${formattedDate}</td>
                    <td class="accessory-cell">
                        <div class="item-container">
                            <div class="item-badge">
                                <span class="item-name">${accessoryName}</span>
                                <span class="item-qty">x${row.quantity || 0}</span>
                            </div>
                        </div>
                    </td>
                    <td class="division-cell">
                        <div class="item-container">
                            <div class="item-badge">
                                <span class="item-name">${divisionName}</span>
                            </div>
                        </div>
                    </td>
                    <td class="appointment-cell">${appointmentName}</td>
                    <td class="name-cell">${row.name || ''}</td>
                    <td class="quantity-cell"><span class="qty-badge">${row.quantity || 0}</span></td>
                    <td class="damage-cell">
                        <span class="damage-badge ${damageClass}">${row.damage_quantity || 0}</span>
                    </td>
                    <td class="value-cell">৳${parseFloat(row.value || 0).toFixed(2)}</td>
                    <td class="status-cell">${statusBadge}</td>
                    <td class="remarks-cell">${row.remarks || ''}</td>
                    <td class="actions-cell">
                        <div class="action-buttons">
                            <a href="/accessories/${row.id}" class="btn-view" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="/accessories/${row.id}/edit" class="btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="/accessories/${row.id}/print" class="btn-print" title="Print" target="_blank">
                                <i class="fas fa-print"></i>
                            </a>
                            <button class="btn-delete" onclick="deleteAccessory(${row.id})" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `);
        });
        
        $('#rowCount').text(`Showing ${response.from || 0} to ${response.to || 0} of ${response.total || 0} entries`);
    }).fail(function(xhr) {
        console.log('Search error:', xhr.responseText);
    });
});
    // Add another item row
    $('#addItemRow').on('click', function() {
        let $lastRow = $('#itemRows .item-row').last();
        let $newRow = $lastRow.clone();

        $newRow.find('.accessory-name').val('');
        $newRow.find('.accessory-id').val('');
        $newRow.find('.quantity-input').val(1);
        $newRow.find('.damage-input').val(0);
        $newRow.find('.value-input').val('');
        $newRow.find('.remarks-input').val('');
        $newRow.find('.remove-item-row').show();

        $('#itemRows').append($newRow);
        $('#itemRows .item-row .remove-item-row').toggle($('#itemRows .item-row').length > 1);
    });

    // Remove item row
    $(document).on('click', '.remove-item-row', function() {
        if ($('#itemRows .item-row').length > 1) {
            $(this).closest('.item-row').remove();
        }
        $('#itemRows .item-row .remove-item-row').toggle($('#itemRows .item-row').length > 1);
    });

    // Cancel button
    $('#cancelBtn').on('click', function() {
        $('#accessoryForm')[0].reset();
        $('#issue_date').val(new Date().toISOString().slice(0,10));
        $('#voucherNumber').val('');

        $('#itemRows .item-row').not(':first').remove();
        let firstRow = $('#itemRows .item-row').first();
        firstRow.find('.accessory-name').val('');
        firstRow.find('.accessory-id').val('');
        firstRow.find('.quantity-input').val(1);
        firstRow.find('.damage-input').val(0);
        firstRow.find('.value-input').val('');
        firstRow.find('.remarks-input').val('');
        firstRow.find('.remove-item-row').hide();
    });
});

// Delete function
window.deleteAccessory = function(id) {
    if (confirm('Are you sure you want to delete this item?')) {
        $.ajax({
            url: '/accessories/' + id,
            type: 'DELETE',
            data: {
                '_token': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    $('#row-' + id).fadeOut(500, function() {
                        $(this).remove();
                        location.reload();
                    });
                    alert('Item deleted successfully');
                }
            },
            error: function(xhr) {
                alert('Error deleting item');
            }
        });
    }
}
</script>
@endpush