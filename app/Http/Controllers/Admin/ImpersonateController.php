<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ImpersonateController extends Controller
{
    public function start($id)
    {
        $targetUser = User::findOrFail($id);
        
        session(['impersonator_id' => Auth::id()]);
        
        Auth::loginUsingId($targetUser->id);
        
        $redirectUrl = match($targetUser->user_type) {
            'ADMIN', 'ADMINISTRATOR' => route('admin.dashboard'),
            'SALES' => route('sales.dashboard'),
            'DESIGNER' => route('designer.dashboard'),
            'ACCOUNTS' => route('accounts.dashboard'),
            'OPERATIONS' => route('operations.dashboard'),
            default => route('dashboard'),
        };

        return redirect($redirectUrl);
    }

    public function stop()
    {
        if (session()->has('impersonator_id')) {
            $adminId = session('impersonator_id');
            session()->forget('impersonator_id');
            
            Auth::loginUsingId($adminId);
            
            return redirect()->route('admin.users.index');
        }
        
        return redirect()->route('dashboard');
    }
}
