<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class AdminCustomerController extends Controller
{
    public function index(): View
    {
        return view('admin.customers.index', [
            'customers' => User::where('role', 'customer')
                ->withCount('orders')
                ->orderBy('name')
                ->paginate(10),
        ]);
    }

    public function destroy(User $user): \Illuminate\Http\RedirectResponse
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Akun admin tidak dapat dihapus dari sini.');
        }

        $user->delete();

        return back()->with('success', 'Pelanggan dihapus.');
    }
}
