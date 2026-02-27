<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\post;
use App\Models\Tag;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use function PHPUnit\Framework\assertArrayIsEqualToArrayIgnoringListOfKeys;


class PostController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $posts = post::with('user')->where('status','Approved')->latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = category::all();
        $tags=Tag::all();
        $posts = post::all();
        return view('posts.create', compact('posts', 'categories', 'tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'tags'=>'nullable|array',
            'tags.*'=>'exists:tags,id'
        ]);
        $post=post::create([
            'title'=>$request->title,
            'content'=>$request->content,
            'user_id'=>Auth::id(),
            'category_id'=>$request->category_id,
            'status'=>auth()->user()->is_admin ? 'Approved' : 'Pending'
        ]);
        if ($request->filled('tags')){
            $post->tags()->sync($request->tags);
        }
        return redirect()->route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
       $post=post::with(['user','category','tags','comments.user'])->findOrFail($id);
       if($post->status !== 'Approved'){
           if(!\auth()->check()){
               abort(403);
           }
           if(!auth()->user()->is_admin && auth()->id()!=$post->user_id){
               abort(403);
           }
       }
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(post $post)
    {

   $this->authorize('update', $post);

    $categories = category::all();
    $tags=Tag::all();
    $postTagIds=$post->tags()->pluck('tags.id')->toArray();
   return view('posts.edit', compact('post', 'categories', 'tags', 'postTagIds'));
    }


    public function update(Request $request, post $post)
    {
        $this->authorize('update', $post);

        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
            'category_id' => $request->category_id,
        ]);

        $post->tags()->sync($request->input('tags', []));

        return redirect()->route('posts.show', $post->id);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(post $post)
    {
   $this->authorize('delete', $post);
    $post->delete();
return redirect()->route('posts.index');
    }
}
