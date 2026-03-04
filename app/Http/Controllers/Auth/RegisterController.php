<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'org_name'      => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'unique:users,email'],
            'password'      => ['required', 'min:8', 'confirmed'],
        ]);

        // Generate unique slug from org name
        $baseSlug = Str::slug($request->org_name);
        $slug     = $baseSlug;
        $i        = 1;
        while (Organization::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        DB::transaction(function () use ($request, $slug, &$org, &$user) {
            $org = Organization::create([
                'name'   => $request->org_name,
                'slug'   => $slug,
                'status' => 'active',
                'plan'   => 'free',
            ]);

            $user = User::create([
                'organization_id' => $org->id,
                'name'            => $request->name,
                'email'           => $request->email,
                'password'        => Hash::make($request->password),
                'role'            => 'org_admin',
                'status'          => 'active',
            ]);

            $org->update(['owner_id' => $user->id]);
        });

        Auth::login($user);

        return redirect()->route('admin.dashboard', ['org_slug' => $slug]);
    }
}
