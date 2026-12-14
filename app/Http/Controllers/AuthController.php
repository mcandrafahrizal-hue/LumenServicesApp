<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function registerForm()
    {
        return view('auth.register', ['errors' => [], 'old' => []]);
    }

    public function register(Request $request)
    {
        if (!$this->validForm($request)) {
            return redirect('/register');
        }

        $data = $request->only(['name', 'email', 'password', 'password_confirmation']);
        [$status, $body] = $this->callApi('POST', '/auth/register', $data);

        if ($status !== 200) {
            return view('auth.register', ['errors' => $this->errors($status, $body), 'old' => $data]);
        }

        return redirect('/login');
    }

    public function loginForm()
    {
        return view('auth.login', ['errors' => [], 'old' => []]);
    }

    public function login(Request $request)
    {
        if (!$this->validForm($request)) {
            return redirect('/login');
        }

        $data = $request->only(['email', 'password']);
        [$status, $body] = $this->callApi('POST', '/auth/login', $data);

        if ($status !== 200 || empty($body['token'])) {
            return view('auth.login', ['errors' => $this->errors($status, $body), 'old' => $data]);
        }

        session_regenerate_id(true);
        $_SESSION['token'] = $body['token'];

        return redirect('/posts/create');
    }

    public function logout(Request $request)
    {
        if ($this->validForm($request)) {
            $this->callApi('DELETE', '/auth/logout');
            unset($_SESSION['token']);
        }

        return redirect('/login');
    }
}
