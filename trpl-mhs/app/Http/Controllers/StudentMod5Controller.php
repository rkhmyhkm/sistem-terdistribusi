<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class StudentMod5Controller extends Controller
{
    private $client;
    private $baseUrl = "http://127.0.0.1:8000/api/student";

    public function __construct()
    {
        $this->client = new Client(['timeout' => 3]);
    }

    public function index(Request $request)
    {
        $current_url = url()->current();
        $client = new Client(['timeout' => 3]);

        $url = "http://127.0.0.1:8000/api/student";

        if ($request->input('page')) {
            $url .= '?page=' . $request->input('page');
        }

        $response = $client->request('GET', $url);
        $content = json_decode($response->getBody()->getContents(), true);

        $students = $content['data'];

        // 🔥 FIX URL PAGINATION
        foreach ($students['links'] as $key => $value) {
        $students['links'][$key]['url2'] = null; // default dulu

        if (!empty($value['url'])) {
            $students['links'][$key]['url2'] = str_replace(
                "http://127.0.0.1:8000/api/student",
                $current_url,
                $value['url']
            );
        }
    }

        return view('student5.index', ['students' => $students]);
    }

    public function store(Request $request)
    {
        $this->client->request('POST', $this->baseUrl, [
            'json' => $request->all()
        ]);

        return redirect('/student5')->with('success', 'Data berhasil ditambahkan');
    }

   public function edit($id, Request $request)
    {
        $current_url = url()->current();
        $url = $this->baseUrl;

        if ($request->input('page')) {
            $url .= '?page=' . $request->input('page');
        }

        // ambil semua data (pagination)
        $resAll = $this->client->request('GET', $url);
        $allData = json_decode($resAll->getBody()->getContents(), true);

        $students = $allData['data'];

        // 🔥 WAJIB: buat url2 lagi
        foreach ($students['links'] as $key => $value) {
            $students['links'][$key]['url2'] = null;

            if (!empty($value['url'])) {
                $students['links'][$key]['url2'] = str_replace(
                    $this->baseUrl,
                    $current_url,
                    $value['url']
                );
            }
        }

        // ambil 1 data
        $resOne = $this->client->request('GET', "$this->baseUrl/$id");
        $oneData = json_decode($resOne->getBody()->getContents(), true);

        return view('student5.index', [
            'students' => $students,
            'student' => $oneData['data']
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->client->request('PUT', "$this->baseUrl/$id", [
            'json' => $request->all()
        ]);

        return redirect('/student5')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->client->request('DELETE', "$this->baseUrl/$id");

        return redirect('/student5')->with('success', 'Data berhasil dihapus');
    }
}