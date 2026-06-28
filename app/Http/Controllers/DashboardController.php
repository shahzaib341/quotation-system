<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Quotation;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'customersCount' => Customer::count(),
            'productsCount' => Product::count(),
            'quotationsCount' => Quotation::count(),
            'recentQuotations' => Quotation::with('customer')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
