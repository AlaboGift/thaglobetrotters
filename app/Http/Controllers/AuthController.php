<?php

namespace App\Http\Controllers;

use App\Mail\PasswordReset;
use App\Models\General\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Toastr;
use Auth;

class AuthController extends Controller
{

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login() {
        $title = 'Login';
        $settings = (object)Setting::pluck('value', 'key')->toArray();
        return view('auth.login', compact('title', 'settings'));
    }

    public function postLogin(Request $request) {

        $this->validator($request);

        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }
        

        if(Auth::attempt(array('email' => $request->email, 'password' => $request->password), $request->filled('remember'))){
            $request->session()->regenerate();
            //Authentication passed...
            $user = $this->guard()->user();

            // Customers have no dashboard, so send them to the public site.
            $location = $user->isAdmin() ? 'dashboard' : '/';

            $user->update(['last_login' => now()]);
            
            Toastr::success('Login Successful', 'Success');
            return $user->isAdmin() ? redirect()->intended($location) : redirect($location);
        } else {
            Toastr::error('The provided credentials do not match our records.', 'Failed');
            return back();
        }
    }

    protected function sendLockoutResponse(Request $request)
    {
        $seconds = app(RateLimiter::class)->availableIn(
            $this->throttleKey($request)
        );

        return back()->withError(trans('auth.throttle', ['seconds' => $seconds]));
    }

    private function validator(Request $request)
    {
        $rules = [
            'email'    => 'required',
            'password' => 'required',
        ];

        //validate the request.
        $request->validate($rules);
    }

        /**
     * Logout user
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        Toastr::success('Logout Success.', 'Success');
        return redirect()->route('login');
    }

    protected function guard()
    {
        return Auth::guard();
    }

    public function forgot()
    {
        return view('auth.forgot', ['title' => 'Forgot password']);
    }

    public function postForgot(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|max:255']);

        // Runs after the page is shown, so nobody can tell from the reply or
        // its speed whether an account exists.
        dispatch(function () use ($data) {
            try {
                Password::sendResetLink($data, function ($user, $token) {
                    Mail::to($user->email)->send(new PasswordReset($user->name, $user->email, $token));
                });
            } catch (\Throwable $e) {
                \Log::error('Password reset email failed: '.$e->getMessage());
            }
        })->afterResponse();

        return back()->with('success', 'If that email has an account, we have sent a link to reset the password. Please check your inbox and spam folder.');
    }

    public function resetPassword(Request $request, $token)
    {
        return response()
            ->view('auth.reset-password', ['title' => 'Choose a new password', 'token' => $token, 'email' => (string) $request->query('email')])
            ->header('Referrer-Policy', 'no-referrer');
    }

    public function postResetPassword(Request $request)
    {
        $data = $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|max:72|confirmed',
        ]);

        $status = Password::reset($data, function (User $user, $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();

            // Sign this person out everywhere else.
            if (config('session.driver') === 'database') {
                DB::table(config('session.table'))->where('user_id', $user->id)->delete();
            }
        });

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'This link is not valid or has expired. Please ask for a new one.']);
        }

        return redirect('login')->with('success', 'Your password has been changed. You can sign in now.');
    }
}
