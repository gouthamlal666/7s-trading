<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Throwable;

class UserController extends Controller
{
    public function index(): View
    {
        $pageWarning = null;

        try {
            $users = User::where('is_admin', false)->latest()->paginate(20);
        } catch (Throwable $e) {
            report($e);
            $users = new LengthAwarePaginator(collect(), 0, 20);
            $pageWarning = 'Users are temporarily unavailable. Please verify database settings and try again.';
        }

        return view('admin.users.index', compact('users', 'pageWarning'));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        try {
            if ((int) $request->user()->id === (int) $user->id) {
                return back()->withErrors(['user' => 'You cannot delete your own account.']);
            }

            $user->delete();

            return back()->with('status', 'User deleted successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'user' => 'Unable to delete user right now. Please verify database settings and try again.',
            ]);
        }
    }
}
