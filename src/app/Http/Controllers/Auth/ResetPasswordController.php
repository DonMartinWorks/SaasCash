<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResetPasswordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $token, Request $request): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(ResetPasswordRequest $request): RedirectResponse
    public function store(ResetPasswordRequest $request)
    {
        dd($request->all());

        // return back()->with('status', 'Se ha enviado un enlace de restablecimiento de contraseña a su correo electrónico.');
    }
}
