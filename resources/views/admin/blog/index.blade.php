@extends('layouts.admin')

@section('title', 'Travel Blog')
@section('header', 'Multilingual Travel Blog')

@section('content')
    <div class="flex justify-end mb-5">
        <a href="{{ route('admin.blog.create') }}" class="px-5 py-2.5 rounded-xl bg-amber-600 text-white text-sm font-bold">+ Write New Article</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3">Article</th>
                    <th class="px-5 py-3">Author</th>
                    <th class="px-5 py-3">Published</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($posts as $post)
                    <tr>
                        <td class="px-5 py-3 font-bold text-slate-900">{{ $post->tField('title', $post->slug, 'en') }}</td>
                        <td class="px-5 py-3 text-xs">{{ $post->author_name }}</td>
                        <td class="px-5 py-3 text-xs">{{ optional($post->published_at)->format('M d, Y') }}</td>
                        <td class="px-5 py-3 text-right space-x-3">
                            <a href="{{ route('admin.blog.edit', $post) }}" class="text-amber-700 font-bold hover:underline">Edit</a>
                            <form action="{{ route('admin.blog.destroy', $post) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete post?')" class="text-rose-600 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
