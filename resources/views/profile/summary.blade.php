@extends('layouts.app')

@section('title', 'All Profile Data')

@section('content')

{{-- Fullscreen Image Modal --}}
<div id="imageModal"
    class="fixed inset-0 bg-black bg-opacity-80 z-50 hidden items-center justify-center cursor-pointer"
    onclick="closeModal()">
    <img id="modalImage" src="" alt="Preview"
        class="max-w-[90vw] max-h-[90vh] rounded-xl shadow-2xl object-contain" />
</div>

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg px-4 py-3 mb-5">
    ✓ {{ session('success') }}
</div>
@endif

<div class="min-h-screen py-10 px-4">
    <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-lg p-8">

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">All Profile Data</h1>
                <p class="text-gray-500 text-sm mt-1">{{ $profiles->count() }} record(s) found</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('profile.form') }}"
                    class="flex items-center gap-1 text-sm bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                    + Insert New Data
                </a>
                <a href="{{ route('admin.dashboard') }}"
                    class="text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition">
                    ← Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm bg-red-50 hover:bg-red-100 text-red-600 px-4 py-2 rounded-lg transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        @include('profile.partials.table')

    </div>
</div>

<script>
    function openModal(src) {
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        modalImage.src = src;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('imageModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    // Close on ESC key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeModal();
    });
</script>

@endsection