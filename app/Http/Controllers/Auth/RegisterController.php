<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Models\Candidate;
use App\Models\Recruiter;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->role,
        ]);

        if ($request->role === 'candidate') {
            Candidate::create(['user_id' => $user->id]);
        }

        if ($request->role === 'recruiter') {
            $company = Company::firstOrCreate(
                ['name' => 'PT Pertamina (Persero)'],
                [
                    'description' => 'Perusahaan energi nasional Indonesia',
                    'location' => 'Jakarta, Indonesia',
                ]
            );
            Recruiter::create([
                'user_id' => $user->id,
                'company_id' => $company->id,
            ]);
        }

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Registrasi berhasil!');
    }
}
