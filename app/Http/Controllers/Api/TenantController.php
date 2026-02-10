<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TenantController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'email'        => 'required|email|unique:users',
            'password'     => 'required|min:6',
            'name'         => 'required|string'
        ]);

        return DB::transaction(function () use ($request) {

            // Create tenant
            $tenant = Tenant::create([
                'name'  => $request->company_name,
                'email' => $request->email,
            ]);

            // Create admin user
            $user = User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
                'tenant_id' => $tenant->id,
            ]);

            // Assign role
            $user->assignRole('tenant-admin');

            return response()->json([
                'message' => 'Company registered successfully',
                'tenant'  => $tenant,
                'user'    => $user
            ], 201);
        });
    }
}
