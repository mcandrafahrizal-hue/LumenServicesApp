<?php

namespace App\Http\Controllers;

use Laravel\Lumen\Routing\Controller as BaseController;

class Controller extends BaseController
{
    // Kirim request JSON ke Web Service. Hasil: [kode_http, isi_response]
    protected function callApi($method, $path, array $data = null)
    {
        $headers = ['Accept: application/json'];
        if (!empty($_SESSION['token'])) {
            $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, rtrim(env('SERVICE_URL'), '/') . $path);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);

        if ($data !== null) {
            $headers[] = 'Content-Type: application/json';
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $result = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE); // 0 = service tidak bisa dihubungi

        return [$status, $result === false ? null : json_decode($result, true)];
    }

    // Ubah response error API menjadi daftar pesan
    protected function errors($status, $body)
    {
        if ($status === 0) {
            return ['Web Service tidak bisa dihubungi. Jalankan LumenServiceApp di port 8000.'];
        }
        if ($status === 401) {
            return ['401: belum login, token kedaluwarsa, atau email/password salah.'];
        }
        if ($status === 403) {
            return ['403: role user harus editor atau admin.'];
        }
        if (($status === 400 || $status === 422) && is_array($body)) {
            $messages = [];
            foreach ($body as $error) {
                $messages = array_merge($messages, (array) $error);
            }
            return $messages;
        }

        return ["Error $status: " . ($body['message'] ?? 'response tidak dikenali')];
    }

    // Token agar form tidak bisa dikirim dari situs lain (CSRF)
    protected function validForm($request)
    {
        return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string) $request->input('_token'));
    }
}
