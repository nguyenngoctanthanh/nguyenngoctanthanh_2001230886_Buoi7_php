<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = [
            [
                'id' => 1,
                'title' => 'Gioi thieu Laravel 12',
                'body' => 'Noi dung A'
            ],
            [
                'id' => 2,
                'title' => 'Blade Components',
                'body' => 'Noi dung B'
            ]
        ];

        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string|min:10',
        ]);

        return redirect()->route('articles.index')
            ->with('success', 'Tao bai viet thanh cong (demo).');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return "Xem chi tiet bai viet ID: " . $id;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $article = [
            'id' => $id,
            'title' => 'Tieu de mau',
            'body' => 'Noi dung mau'
        ];

        return view('articles.edit', compact('article'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string|min:10',
        ]);

        return redirect()->route('articles.index')
            ->with('success', "Cap nhat bai viet #$id thanh cong (demo).");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return redirect()->route('articles.index')
            ->with('success', "Da xoa bai viet #$id (demo).");
    }
}