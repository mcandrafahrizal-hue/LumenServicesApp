<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostsController extends Controller
{
    // GET request: daftar post
    public function getRequestJson(Request $request)
    {
        $page = max(1, (int) $request->input('page', 1));
        [$status, $body] = $this->callApi('GET', '/posts?page=' . $page);

        return view('posts.getRequestJson', [
            'results' => $status === 200 ? $body['data'] : [],
            'errors'  => $status === 200 ? [] : $this->errors($status, $body),
            'page'    => $page,
            'hasNext' => !empty($body['pagination']['next_page']),
        ]);
    }

    // POST request dengan data tetap (sesuai modul)
    public function postRequestJson()
    {
        return $this->send([
            'title'   => 'Ini adalah Title',
            'content' => 'Ini adalah Content',
            'status'  => 'published',
        ]);
    }

    // Tampilkan form
    public function create()
    {
        if (empty($_SESSION['token'])) {
            return redirect('/login');
        }

        return view('posts.create', ['errors' => [], 'old' => []]);
    }

    // Terima isi form, lalu kirim ke API
    public function store(Request $request)
    {
        if (!$this->validForm($request)) {
            return redirect('/posts/create');
        }

        return $this->send($request->only(['title', 'content', 'status']));
    }

    // user_id tidak dikirim: API mengisinya dari token login
    private function send(array $data)
    {
        [$status, $body] = $this->callApi('POST', '/posts', $data);

        if ($status !== 200) {
            return view('posts.create', ['errors' => $this->errors($status, $body), 'old' => $data]);
        }

        return view('posts.postRequestJson', ['result' => $body]);
    }
}
