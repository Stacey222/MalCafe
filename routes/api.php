<?php

use App\Models\Menu;
use App\Models\Promo;
use App\Models\Reservation;
use App\Models\User;
use App\Services\ReservationAvailabilityService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $user = User::where('email', $credentials['email'])->first();

    abort_unless($user && Hash::check($credentials['password'], $user->password), 422, 'Invalid credentials.');

    return response()->json(['message' => 'Authenticated.', 'user' => $user->only(['id', 'name', 'email'])]);
});

Route::post('/logout', fn () => response()->json(['message' => 'Logged out.']))->middleware('auth');

Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => ['required', 'email']]);

    $status = Password::sendResetLink($request->only('email'));

    return $status === Password::RESET_LINK_SENT
        ? response()->json(['message' => __($status)])
        : response()->json(['message' => __($status)], 422);
})->name('api.password.email');

Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => ['required'],
        'email' => ['required', 'email'],
        'password' => ['required', 'confirmed', 'min:8'],
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function (User $user, string $password) {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($user));
        }
    );

    return $status === Password::PASSWORD_RESET
        ? response()->json(['message' => __($status)])
        : response()->json(['message' => __($status)], 422);
})->name('api.password.store');

Route::get('/menus', fn () => Menu::with('category')->where('is_active', true)->latest()->get());
Route::get('/promos', fn () => Promo::where('is_active', true)->latest()->get());
Route::get('/reservations', fn () => Reservation::latest()->paginate(20))->middleware('auth');

Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/menus', function (Request $request) {
        $data = $request->validate([
            'category_id' => ['required', 'exists:menu_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_best_seller' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return Menu::create($data);
    });

    Route::put('/menus/{menu}', function (Request $request, Menu $menu) {
        $data = $request->validate([
            'category_id' => ['required', 'exists:menu_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_best_seller' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $menu->update($data);

        return $menu;
    });

    Route::delete('/menus/{menu}', fn (Menu $menu) => tap(response()->noContent(), fn () => $menu->delete()));

    Route::post('/reservations', function (Request $request, ReservationAvailabilityService $availability) {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'reservation_time' => ['required', 'date_format:H:i'],
            'guest_count' => ['required', 'integer', 'min:1'],
            'seating_area' => ['required', 'in:indoor,outdoor'],
            'notes' => ['nullable', 'string'],
        ]);

        abort_unless($availability->isAvailable($data['reservation_date'], $data['reservation_time'], $data['seating_area'], (int) $data['guest_count']), 422, 'Slot is full.');

        return Reservation::create($data + ['status' => 'pending']);
    });

    Route::put('/reservations/{reservation}/status', function (Request $request, Reservation $reservation) {
        $data = $request->validate(['status' => ['required', 'in:pending,approved,cancelled,completed']]);
        $reservation->update($data);

        return $reservation;
    });

    Route::post('/promos', fn (Request $request) => Promo::create($request->validate([
        'title' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'start_date' => ['required', 'date'],
        'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        'is_popup' => ['nullable', 'boolean'],
        'is_active' => ['nullable', 'boolean'],
    ])));

    Route::put('/promos/{promo}', function (Request $request, Promo $promo) {
        $promo->update($request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_popup' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]));

        return $promo;
    });

    Route::delete('/promos/{promo}', fn (Promo $promo) => tap(response()->noContent(), fn () => $promo->delete()));
});
