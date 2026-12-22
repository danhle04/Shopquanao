<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PromotionController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_if(!auth()->check() || auth()->user()->role !== 'Admin', 403);
    }

    public function index()
    {
        $this->ensureAdmin();
        $promotions = Promotion::latest()->paginate(15);
        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        $this->ensureAdmin();
        return view('admin.promotions.create');
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();
        $data = $this->validated($request);
        Promotion::create($data);
        return redirect()->route('admin.promotions.index')->with('success', 'Đã tạo mã khuyến mãi.');
    }

    public function edit(Promotion $promotion)
    {
        $this->ensureAdmin();
        return view('admin.promotions.edit', compact('promotion'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $this->ensureAdmin();
        $promotion->update($this->validated($request, $promotion));
        return redirect()->route('admin.promotions.index')->with('success', 'Đã cập nhật mã khuyến mãi.');
    }

    public function destroy(Promotion $promotion)
    {
        $this->ensureAdmin();
        $promotion->delete();
        return redirect()->route('admin.promotions.index')->with('success', 'Đã xóa mã khuyến mãi.');
    }

    private function validated(Request $request, ?Promotion $promotion = null): array
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code', '')))]);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('promotions', 'code')->ignore($promotion?->id)],
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|gt:0',
            'minimum_order_amount' => 'required|numeric|min:0',
            'maximum_discount_amount' => 'nullable|numeric|gt:0',
            'usage_limit' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'nullable|boolean',
        ]);

        if ($data['discount_type'] === 'percent' && (float) $data['discount_value'] > 100) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'discount_value' => 'Mức giảm theo phần trăm không được vượt quá 100%.',
            ]);
        }

        $data['code'] = strtoupper(trim($data['code']));
        $data['is_active'] = $request->boolean('is_active');
        return $data;
    }
}
