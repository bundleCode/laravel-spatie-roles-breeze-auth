<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Articles/Edit') }}
            </h2>
            <a class="bg-gray-700 text-white px-4 py-2 rounded-md" href="{{ route('articles.index') }}">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('articles.update', $article->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        {{-- Title & Author --}}
                        <div class="flex flex-col md:flex-row gap-3 w-full">
                            <div class="w-full md:w-1/2">
                                <label for="title" class="text-md font-medium">Article Title</label>
                                <div class="py-2">
                                    <input type="text" placeholder="Enter Title" id="title"
                                        class="w-full border border-gray-300 rounded-lg @error('title') border-red-500 @enderror"
                                        name="title" value="{{ old('title', $article->title) }}">
                                    @error('title')
                                        <span class="inline-block text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="w-full md:w-1/2">
                                <label for="author" class="text-md font-medium">Article Author</label>
                                <div class="py-2">
                                    <input type="text" placeholder="Enter author name" id="author"
                                        class="w-full border border-gray-300 rounded-lg @error('author') border-red-500 @enderror"
                                        name="author" value="{{ old('author', $article->author) }}">
                                    @error('author')
                                        <span class="inline-block text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        {{-- content --}}
                        <div class="flex flex-col">
                            <div class="w-full">
                                <label for="content" class="text-md font-medium">Article Content</label>
                                <div class="py-2">
                                    <textarea name="content" id="content" rows="4"
                                        class="w-full border border-gray-300 rounded-lg @error('content') border-red-500 @enderror"
                                        placeholder="Enter article content">{{ old('content', $article->content) }}</textarea>
                                    @error('content')
                                        <span class="inline-block text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <button type="submit"
                                    class="bg-gray-700 text-white px-4 py-2 rounded-md">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
