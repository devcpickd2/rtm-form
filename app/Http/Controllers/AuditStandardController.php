<?php

namespace App\Http\Controllers;

use App\Models\AuditStandard;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuditStandardController extends Controller
{
    private function authorizeManager(): void
    {
        abort_unless(
            auth()->check() && in_array((int) auth()->user()->type_user, [0, 1, 2], true),
            403
        );
    }

    private function catalog(): array
    {
        return config('audit_standards.modules', []);
    }

    public function index()
    {
        $this->authorizeManager();

        $standards = AuditStandard::query()
            ->orderBy('module')
            ->orderBy('parameter_name')
            ->orderBy('option_value')
            ->get();

        return view('audit-standards.index', [
            'standards' => $standards,
            'catalog' => $this->catalog(),
        ]);
    }

    /**
     * Menentukan jenis input berdasarkan katalog.
     * Katalog lama yang belum memiliki input_type tetap dianggap numeric.
     */
    private function inputType(array $parameter): string
    {
        return $parameter['input_type'] ?? $parameter['type'] ?? 'numeric';
    }

    private function save(Request $request, ?AuditStandard $auditStandard = null)
    {
        $catalog = $this->catalog();
        $module = $request->input('module', $auditStandard?->module);
        $field = $request->input('field_key', $auditStandard?->field_key);

        abort_unless(
            isset($catalog[$module]['parameters'][$field]),
            422,
            'Parameter standar tidak terdaftar.'
        );

        $parameter = $catalog[$module]['parameters'][$field];
        $type = $this->inputType($parameter);

        $rules = [
            'module' => ['required', 'string', Rule::in(array_keys($catalog))],
            'field_key' => [
                'required',
                'string',
                Rule::in(array_keys($catalog[$module]['parameters'] ?? [])),
            ],
            'unit' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ];

        if (in_array($type, ['numeric', 'sub_product_numeric'], true)) {
            $rules += [
                'standard_type' => ['required', Rule::in(['range', 'fixed'])],
                'min_value' => ['nullable', 'numeric', 'required_if:standard_type,range'],
                'max_value' => ['nullable', 'numeric', 'required_if:standard_type,range', 'gte:min_value'],
                'target_value' => ['nullable', 'numeric', 'required_if:standard_type,fixed'],
            ];
        } elseif ($type === 'numeric_text') {
            // IQF: suhu numerik dan keterangan teks disimpan terpisah.
            $rules += [
                'target_value' => ['required', 'numeric'],
                'text_value' => ['required', 'string', 'max:2000'],
            ];
        } elseif ($type === 'select') {
            // Kebersihan Ruangan: pilihan Kondisi berasal dari katalog.
            $rules['option_value'] = [
                'required',
                'string',
                Rule::in($parameter['options'] ?? []),
            ];
        } elseif ($type === 'text') {
            // Verifikasi Mesin / Institusi: standar berupa teks.
            $rules['text_value'] = ['required', 'string', 'max:2000'];
        } else {
            abort(422, 'Jenis input standar tidak didukung: ' . $type);
        }

        if ($type === 'sub_product_numeric') {
            $rules['option_value'] = [
                'required',
                'string',
                Rule::in($parameter['options'] ?? []),
            ];
        }

        $validated = $request->validate($rules);
        $optionValue = $validated['option_value'] ?? null;

        // Unik per parameter dan pilihan. Cooking Kettle boleh memiliki
        // banyak baris kettle_temp, masing-masing untuk Sub Produk berbeda.
        $duplicate = AuditStandard::query()
            ->where('module', $module)
            ->where('field_key', $field)
            ->where('id', '<>', $auditStandard?->id ?? 0);

        if ($optionValue === null) {
            $duplicate->whereNull('option_value');
        } else {
            $duplicate->where('option_value', $optionValue);
        }

        if ($duplicate->exists()) {
            return back()
                ->withErrors(['field_key' => 'Standar untuk parameter/pilihan tersebut sudah ada.'])
                ->withInput();
        }

        $data = [
            'module' => $module,
            'field_key' => $field,
            'option_value' => $optionValue,
            'parameter_name' => $parameter['label'],
            'standard_type' => $type,
            'min_value' => null,
            'max_value' => null,
            'target_value' => null,
            'text_value' => null,
            'unit' => $validated['unit'] ?? ($parameter['unit'] ?? null),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->has('is_active')
                ? $request->boolean('is_active')
                : ($auditStandard === null),
        ];

        if (in_array($type, ['numeric', 'sub_product_numeric'], true)) {
            $data['standard_type'] = $validated['standard_type'];
            if ($validated['standard_type'] === 'range') {
                $data['min_value'] = $validated['min_value'];
                $data['max_value'] = $validated['max_value'];
            } else {
                $data['target_value'] = $validated['target_value'];
            }
        } elseif ($type === 'numeric_text') {
            $data['standard_type'] = 'fixed';
            $data['target_value'] = $validated['target_value'];
            $data['text_value'] = $validated['text_value'];
        } elseif ($type === 'text') {
            $data['standard_type'] = 'text';
            $data['text_value'] = $validated['text_value'];
        } elseif ($type === 'select') {
            $data['standard_type'] = 'select';
        }

        if ($auditStandard) {
            $auditStandard->update($data);

            return redirect()->route('audit-standards.index')
                ->with('success', 'Standar Audit berhasil diperbarui.');
        }

        AuditStandard::create($data);

        return redirect()->route('audit-standards.index')
            ->with('success', 'Standar Audit berhasil ditambahkan.');
    }

    public function store(Request $request)
    {
        $this->authorizeManager();

        return $this->save($request);
    }

    public function update(Request $request, AuditStandard $auditStandard)
    {
        $this->authorizeManager();

        return $this->save($request, $auditStandard);
    }

    public function destroy(AuditStandard $auditStandard)
    {
        $this->authorizeManager();
        $auditStandard->delete();

        return redirect()->route('audit-standards.index')
            ->with('success', 'Standar Audit berhasil dihapus.');
    }
}
