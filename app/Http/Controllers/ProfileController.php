<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show()
    {
        /** @var User $user */
        $user = Auth::user();
        $orders = $user->orders()->with('items.product')->latest()->get();
        $customOrders = $user->customOrders()->latest()->get();

        $pendingQuotesCount = $customOrders->where('status', 'presupuestado')->where('payment_status', '!=', 'pagado')->count();

        return view('profile.show', compact('user', 'orders', 'customOrders', 'pendingQuotesCount'));
    }

    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Tus datos personales y de envío han sido actualizados con éxito.');
    }

    public function updatePassword(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'confirmed', Password::min(6)],
        ], [
            'current_password.current_password' => 'La contraseña actual no es correcta.',
            'password.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Tu contraseña ha sido actualizada con éxito.');
    }

    public function destroy(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'confirm_password' => ['required', 'string'],
        ], [
            'confirm_password.required' => 'Debes introducir tu contraseña para confirmar el borrado de tu cuenta.',
        ]);

        if (! Hash::check($request->confirm_password, $user->password)) {
            return back()->withErrors(['confirm_password' => 'La contraseña indicada es incorrecta. No se ha podido borrar la cuenta.']);
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Tu cuenta y todos tus datos personales asociados han sido eliminados de acuerdo a la normativa RGPD.');
    }
}
