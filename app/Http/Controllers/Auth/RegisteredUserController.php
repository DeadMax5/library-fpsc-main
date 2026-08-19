<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'identity_type' => ['required', 'in:student,researcher,employee'],
            // Optional fields validation
            'college' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'study_major' => ['nullable', 'string', 'max:255'],
            'study_stage' => ['nullable', 'string', 'max:255'],
            'institution_name' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => $request->name,  // Note: Model uses full_name usually, need to check User model mapping or mutator. 
                                       // Looking at User.php fillable: 'full_name', 'username' ... wait, the register form sends 'name' but User model has 'full_name'?
                                       // Let me check the User model again. 
                                       // In User.php: fillable = ['full_name', 'username', 'email'...]
                                       // But existing code uses 'name' => $request->name.
                                       // If the table column is full_name, this existing code might be broken or relying on a mutator not seen?
                                       // Ah, looking at the previous view_file of User.php, it has full_name.
                                       // But RegisteredUserController uses 'name' => $request->name.
                                       // This implies either the controller was using 'name' and there's a mutator, or it's actually mapping 'name' to 'full_name'.
                                       // Wait, looking at User.php file content again:
                                       // protected $fillable = ['full_name', ...];
                                       // Schema has full_name? I better verify if 'name' exists in schema.
                                       // The original view_file of User.php showed: fillable = ['full_name', 'username', 'email'...]
                                       // The register form has name="name".
                                       // I will map 'full_name' => $request->name to be safe and consistent with the User model.
            'full_name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'identity_type' => $request->identity_type,
            'college' => $request->college,
            'department' => $request->department,
            'study_major' => $request->study_major,
            'study_stage' => $request->study_stage,
            'institution_name' => $request->institution_name,
            'position' => $request->position,
            'username' => explode('@', $request->email)[0] . rand(100, 999), // Generate a username if needed
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
