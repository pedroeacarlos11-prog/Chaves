<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Auth\AdminSessionController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Painel\ChaveController as PainelChaveController;
use App\Http\Controllers\Painel\EmprestimoController as PainelEmprestimoController;
use App\Http\Controllers\Painel\FuncionarioController as PainelFuncionarioController;
use App\Http\Controllers\PainelController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\LogadoWebMiddleware;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminSessionController::class, 'create'])->name('login');
    Route::post('/login', [AdminSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::middleware('auth:admin')->group(function (): void {
        Route::get('/', AdminDashboardController::class)->name('dashboard');
        Route::put('/usuarios/{usuario}', [AdminDashboardController::class, 'updateUsuario'])->name('usuarios.update');
        Route::post('/funcionarios', [PainelFuncionarioController::class, 'store'])->name('funcionarios.store');
        Route::put('/funcionarios/{funcionario}', [PainelFuncionarioController::class, 'update'])->name('funcionarios.update');
        Route::delete('/funcionarios/{funcionario}', [PainelFuncionarioController::class, 'destroy'])->name('funcionarios.destroy');
        Route::post('/chaves', [PainelChaveController::class, 'store'])->name('chaves.store');
        Route::put('/chaves/{chave}', [PainelChaveController::class, 'update'])->name('chaves.update');
        Route::delete('/chaves/{chave}', [PainelChaveController::class, 'destroy'])->name('chaves.destroy');
        Route::post('/emprestimos', [PainelEmprestimoController::class, 'store'])->name('emprestimos.store');
        Route::put('/emprestimos/{emprestimo}', [PainelEmprestimoController::class, 'update'])->name('emprestimos.update');
        Route::delete('/emprestimos/{emprestimo}', [PainelEmprestimoController::class, 'destroy'])->name('emprestimos.destroy');
        Route::get('/cadastro_funcionario', [FuncionarioController::class, 'cadastro_funcionario_html'])
            ->name('cadastro_funcionario');
        Route::post('/cadastro_funcionario', [FuncionarioController::class, 'salvar_funcionario'])
            ->name('cadastro_funcionario.store');
        Route::post('/logout', [AdminSessionController::class, 'destroy'])->name('logout');
    });
});

Route::middleware('guest')->group(function (): void {
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/cadastro', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/cadastro', [RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('/cadastro_usuario', [UsuarioController::class, 'cadastro_usuario_html'])->name('usuario.register');
    Route::post('/cadastro_usuario', [UsuarioController::class, 'cadastrar_usuario'])->name('cadastro_usuario');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/profile/photo', [ProfilePhotoController::class, 'update'])->name('profile.photo.update');
});

Route::middleware(LogadoWebMiddleware::class)->group(function (): void {
    Route::get('/', [PainelController::class, 'index'])->defaults('page', 'inicio')->name('inicio');
    Route::get('/home', [PainelController::class, 'index'])->defaults('page', 'inicio')->name('home');
    Route::get('/agenda', [PainelController::class, 'index'])->defaults('page', 'agenda')->name('agenda');
    Route::get('/emprestimos', [PainelController::class, 'index'])->defaults('page', 'emprestimos')->name('emprestimos');
    Route::get('/funcionarios', [PainelController::class, 'index'])->defaults('page', 'funcionarios')->name('funcionarios');
    Route::get('/chaves', [PainelController::class, 'index'])->defaults('page', 'chaves')->name('chaves');

    Route::redirect('/usuarios', '/funcionarios')->name('usuarios');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
Route::get('/login', [LoginController::class, 'mostrarlogin'])->name('login');
Route::redirect('/painel_admin', '/admin')->name('painel_admin');

Route::redirect('/cadastro_funcionario', '/admin/cadastro_funcionario')->name('cadastro_funcionario');
Route::get('/admin/tabela_teste', [PainelFuncionarioController::class, 'tabela_teste_html'])
    ->middleware('auth:admin')
    ->name('tabela_teste');
Route::redirect('/tabela_teste', '/admin/tabela_teste');
Route::get('/editar_funcionario/{id}', [FuncionarioController::class, 'editar_funcionario'])
    ->middleware('auth:admin')
    ->name('editar_funcionario');
