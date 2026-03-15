<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccessoryRequest;
use App\Models\Accessory;
use App\Models\AccessoryIssue;
use App\Models\Appointment;
use App\Models\Division;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AccessoryController extends Controller
{
    public function index()
    {
        $accessories = AccessoryIssue::with(['division', 'accessory', 'appointment'])
            ->orderBy('id', 'desc')
            ->paginate(20);

        $divisions = Division::where('is_active', true)->get();
        $accessoriesList = Accessory::where('is_active', true)->get();
        $appointments = Appointment::where('is_active', true)->get();

        return view('accessories.index', compact('accessories', 'divisions', 'accessoriesList', 'appointments'));
    }

    public function create()
    {
        $voucherNo = AccessoryIssue::getNextVoucherNumber();

        return response()->json(['voucher_no' => $voucherNo]);
    }

    public function storeAccessory(StoreAccessoryRequest $request)
    {
        $accessory = Accessory::create([
            'name' => $request->string('name')->trim()->toString(),
            'category' => $request->filled('category') ? $request->string('category')->trim()->toString() : null,
            'default_value' => $request->input('default_value', 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $accessory->id,
                'name' => $accessory->name,
            ],
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'voucher_no' => 'nullable|string|max:255',
                'accessory_id' => 'required|exists:accessories,id',
                'division_id' => 'required|exists:divisions,id',
                'appointment_id' => 'nullable|exists:appointments,id',
                'name' => 'required|string|max:255',
                'tracking_id' => 'nullable|string|max:255',
                'quantity' => 'required|integer|min:1',
                'damage_quantity' => 'nullable|integer|min:0|lte:quantity',
                'value' => 'required|numeric|min:0',
                'remarks' => 'nullable|string',
                'status' => 'required|in:new,repair',
                'issue_date' => 'required|date',
            ]);

            $voucherNo = $validated['voucher_no'] ?? AccessoryIssue::getNextVoucherNumber();

            $accessory = AccessoryIssue::create([
                'voucher_no' => $voucherNo,
                'issue_date' => $validated['issue_date'],
                'accessory_id' => $validated['accessory_id'],
                'division_id' => $validated['division_id'],
                'appointment_id' => $validated['appointment_id'],
                'name' => $validated['name'],
                'tracking_id' => ! empty($validated['tracking_id']) ? $validated['tracking_id'] : null,
                'quantity' => (int) $validated['quantity'],
                'damage_quantity' => (int) ($validated['damage_quantity'] ?? 0),
                'value' => $validated['value'],
                'remarks' => $validated['remarks'] ?? null,
                'status' => $validated['status'],
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Accessory issue created successfully',
                    'data' => $accessory->load(['division', 'accessory', 'appointment']),
                ]);
            }

            return redirect()->route('accessories.index')->with('success', 'Accessory issue created successfully');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Store error: '.$e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error: '.$e->getMessage(),
                ], 500);
            }

            return redirect()->back()->with('error', 'Error: '.$e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $accessory = AccessoryIssue::with(['division', 'accessory', 'appointment'])->findOrFail($id);

        $items = AccessoryIssue::with(['accessory'])
            ->where('voucher_no', $accessory->voucher_no)
            ->orderBy('id')
            ->get();

        return view('accessories.show', compact('accessory', 'items'));
    }

    public function edit($id)
    {
        $accessory = AccessoryIssue::findOrFail($id);
        $divisions = Division::where('is_active', true)->get();
        $accessoriesList = Accessory::where('is_active', true)->get();
        $appointments = Appointment::where('is_active', true)->get();

        return view('accessories.edit', compact('accessory', 'divisions', 'accessoriesList', 'appointments'));
    }

    public function update(Request $request, $id)
    {
        try {
            $accessory = AccessoryIssue::findOrFail($id);

            $validated = $request->validate([
                'accessory_id' => 'required|exists:accessories,id',
                'division_id' => 'required|exists:divisions,id',
                'appointment_id' => 'nullable|exists:appointments,id',
                'name' => 'required|string|max:255',
                'tracking_id' => 'nullable|string|max:255',
                'quantity' => 'required|integer|min:1',
                'damage_quantity' => 'nullable|integer|min:0|lte:quantity',
                'value' => 'required|numeric|min:0',
                'remarks' => 'nullable|string',
                'status' => 'required|in:new,repair',
                'issue_date' => 'required|date',
            ]);

            $accessory->update([
                'issue_date' => $request->issue_date,
                'accessory_id' => $request->accessory_id,
                'division_id' => $request->division_id,
                'appointment_id' => $request->appointment_id,
                'name' => $request->name,
                'tracking_id' => $request->tracking_id,
                'quantity' => (int) $request->quantity,
                'damage_quantity' => (int) ($request->damage_quantity ?? 0),
                'value' => $request->value,
                'remarks' => $request->remarks,
                'status' => $request->status,
            ]);

            return redirect()->route('accessories.index')->with('success', 'Accessory updated successfully');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: '.$e->getMessage())->withInput();
        }
    }

    public function printVoucher($id)
    {
        $accessory = AccessoryIssue::with(['division', 'accessory', 'appointment'])->findOrFail($id);

        $items = AccessoryIssue::with(['accessory'])
            ->where('voucher_no', $accessory->voucher_no)
            ->orderBy('id')
            ->get();

        return view('accessories.print', compact('accessory', 'items'));
    }

    public function destroy($id)
    {
        try {
            $accessory = AccessoryIssue::findOrFail($id);
            $accessory->delete();

            return response()->json([
                'success' => true,
                'message' => 'Accessory deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: '.$e->getMessage(),
            ], 500);
        }
    }

    public function search(Request $request)
    {
        $term = $request->get('term');
        $page = $request->get('page', 1);

        $accessories = AccessoryIssue::with(['division', 'accessory', 'appointment'])
            ->where(function ($q) use ($term) {
                $q->where('voucher_no', 'LIKE', "%{$term}%")
                    ->orWhere('name', 'LIKE', "%{$term}%")
                    ->orWhere('remarks', 'LIKE', "%{$term}%")
                    ->orWhereHas('accessory', function ($q) use ($term) {
                        $q->where('name', 'LIKE', "%{$term}%");
                    })
                    ->orWhereHas('division', function ($q) use ($term) {
                        $q->where('name', 'LIKE', "%{$term}%");
                    });
            })
            ->orderBy('id', 'desc')
            ->paginate(20, ['*'], 'page', $page);

        return response()->json($accessories);
    }

    public function exportExcel()
    {
        $accessories = AccessoryIssue::with(['division', 'accessory', 'appointment'])
            ->orderBy('id', 'desc')
            ->get();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Accessories');

        // Header row
        $headers = ['Voucher No', 'Date', 'Accessory', 'Division', 'Appointment', 'Name', 'Qty', 'Damage', 'Value (৳)', 'Status', 'Remarks'];
        $sheet->fromArray($headers, null, 'A1');

        // Style header
        for ($col = 1; $col <= count($headers); $col++) {
            $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
            $cell = $sheet->getCell($columnLetter.'1');
            $cell->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->setStartColor(new Color('FF2563EB'));
            $cell->getStyle()->getFont()->setBold(true)->setColor(new Color('FFFFFFFF'));
            $cell->getStyle()->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Data rows
        $row = 2;
        foreach ($accessories as $item) {
            $sheet->setCellValue("A{$row}", $item->voucher_no);
            $sheet->setCellValue("B{$row}", $item->issue_date->format('d-M-Y'));
            $sheet->setCellValue("C{$row}", $item->accessory->name ?? 'N/A');
            $sheet->setCellValue("D{$row}", $item->division->name ?? 'N/A');
            $sheet->setCellValue("E{$row}", $item->appointment->name ?? 'N/A');
            $sheet->setCellValue("F{$row}", $item->name);
            $sheet->setCellValue("G{$row}", $item->quantity);
            $sheet->setCellValue("H{$row}", $item->damage_quantity);
            $sheet->setCellValue("I{$row}", $item->value);
            $sheet->setCellValue("J{$row}", ucfirst($item->status));
            $sheet->setCellValue("K{$row}", $item->remarks ?? '');

            // Alternate row colors
            if ($row % 2 == 0) {
                $sheet->getStyle("A{$row}:K{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->setStartColor(new Color('FFF3F4F6'));
            }
            $row++;
        }

        // Auto-size columns
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Write Excel file
        $filename = 'accessories_'.now()->format('Y-m-d_His').'.xlsx';
        $writer = new Xlsx($spreadsheet);

        // Create a temporary file path
        $path = storage_path('exports/'.$filename);
        if (! is_dir(storage_path('exports'))) {
            mkdir(storage_path('exports'), 0755, true);
        }

        // Save to file
        $writer->save($path);

        // Return download response
        return response()->download($path)->deleteFileAfterSend(true);
    }

    public function exportPdf()
    {
        $accessories = AccessoryIssue::with(['division', 'accessory', 'appointment'])
            ->orderBy('id', 'desc')
            ->get();

        $pdf = Pdf::loadView('accessories.export-pdf', compact('accessories'));
        $pdf->setPaper('A4', 'landscape');

        $filename = 'accessories_'.now()->format('Y-m-d_His').'.pdf';

        return $pdf->download($filename);
    }
}
