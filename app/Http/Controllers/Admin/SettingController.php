<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Models\TaxRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::all()->keyBy('key');
        $shippingMethods = ShippingMethod::orderBy('sort_order')->get();
        $taxRates = TaxRate::all();
        $logs = ActivityLog::with('user')->latest()->take(25)->get();

        return view('admin.settings.index', compact('settings', 'shippingMethods', 'taxRates', 'logs'));
    }

    public function update(Request $request): RedirectResponse
    {
        $fields = [
            'site_name' => ['general', 'text'],
            'site_tagline' => ['general', 'text'],
            'announcement_text' => ['general', 'text'],
            'support_email' => ['general', 'text'],
            'support_phone' => ['general', 'text'],
            'cod_fee' => ['payment', 'integer'],
            'cod_max_order' => ['payment', 'integer'],
            'free_shipping_threshold' => ['shipping', 'integer'],
            'meta_title' => ['seo', 'text'],
            'meta_description' => ['seo', 'text'],
        ];

        foreach ($fields as $key => [$group, $type]) {
            if ($request->has($key)) {
                Setting::setValue($key, $request->input($key), $group, $type);
            }
        }

        Setting::setValue('cod_enabled', $request->boolean('cod_enabled'), 'payment', 'boolean');
        Setting::setValue('razorpay_enabled', $request->boolean('razorpay_enabled'), 'payment', 'boolean');

        ActivityLog::record('settings.updated', 'Updated store settings');

        return back()->with('success', 'Settings saved.');
    }

    public function storeShippingMethod(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:40', 'unique:shipping_methods,code'],
            'description' => ['nullable', 'string'],
            'rate' => ['required', 'numeric', 'min:0'],
            'free_shipping_threshold' => ['nullable', 'numeric', 'min:0'],
            'estimated_min_days' => ['required', 'integer', 'min:1'],
            'estimated_max_days' => ['required', 'integer', 'min:1'],
        ]);

        ShippingMethod::create([
            ...$data,
            'is_active' => true,
        ]);

        return back()->with('success', 'Shipping method added.');
    }

    public function storeTaxRate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:40', 'unique:tax_rates,code'],
            'rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $half = round((float) $data['rate'] / 2, 2);
        TaxRate::create([
            ...$data,
            'cgst_rate' => $half,
            'sgst_rate' => $half,
            'igst_rate' => $data['rate'],
            'is_active' => true,
        ]);

        return back()->with('success', 'Tax rate added.');
    }
}
