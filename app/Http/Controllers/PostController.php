<?php

namespace App\Http\Controllers;



use App\Models\Post;

class PostController extends Controller
{

    public function index() {
        $posts = Post::all();
        return view('posts', compact('posts'));
    }
    #READ
    public function find() {
        $post = Post::find(1);
        dd($post);

    }
    public function read() {
        $post = Post::all();
        dd($post);
    }

    public function name() {
        $post = Post::all();
        foreach ($post as $post) {
            dump($post->title);
        }
        dd('end');
    }

    #CREATE

    public function create() {
        $postArr = [
            [
                'title' => 'title of create post',
                'content' => 'content',
                'likes' => 20,
            ],
            [
                'title' => ' another title of create post',
                'content' => ' another content',
                'likes' => 67,
            ],

        ];

        foreach ($postArr as $item) {
            Post::create($item);
        }
        dd('create');
    }

    #UPDATE
    public function update() {
        $post = Post::find(2);

        $post->title = 'updated title';
        $post->update([
            'content' => 'updated content',
            'image' => 'updated image',
        ]);
        dd($post);
    }

    #DELETE
    public function delete() {
        $post = Post::find(4);
        $post->delete();
        dd('deleted');
    }


    public function firstOrCreate() {
        $post = Post::firstOrCreate(['title' => 'updated title'],
            [
            'title' => 'some title',
            'content' => 'some content',
            'image' => 'some image',
        ]);
    }

}
