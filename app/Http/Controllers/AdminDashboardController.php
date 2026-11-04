<?php

namespace App\Http\Controllers;

use App\Models\Chave;
use App\Models\Emprestimo;
use App\Models\Funcionario;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'admin' => Auth::guard('admin')->user(),
            'statistics' => [
                'employees' => Funcionario::query()->count(),
                'keys' => Chave::query()->count(),
                'loans' => Emprestimo::query()->count(),
            ],
        ]);
    }
}
