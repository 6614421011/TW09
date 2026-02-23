@extends('layouts.app')

@section('title', 'Edit mobilephone')

@section('content')

<div class="max-w-3xl mx-auto my-12 animate-fade-in">

    {{-- Title --}}
    <h2 class="text-3xl font-bold text-center mb-8
               text-sky-400 drop-shadow-sm">
        ✏️ แก้ไขข้อมูลโทรศัพท์
    </h2>

    {{-- Card --}}
    <div
        class="bg-white/80 backdrop-blur
               shadow-xl rounded-2xl
               border border-sky-100
               px-8 py-8
               animate-slide-up"
    >
        <form action="{{ route('mobilephone.update', $mobilephone->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- ยี่ห้อ --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    ยี่ห้อ
                </label>

                <select
                    name="mbp_brd_id"
                    class="w-full rounded-xl border border-sky-200
                           bg-white/70 px-4 py-2 text-sm
                           focus:ring-2 focus:ring-sky-300 focus:border-sky-300
                           transition-all duration-200
                           @error('mbp_brd_id') border-red-400 @enderror"
                >
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}"
                            @selected(old('mbp_brd_id', $mobilephone->mbp_brd_id) == $brand->id)
                        >
                            {{ $brand->brd_name }}
                        </option>
                    @endforeach
                </select>

                @error('mbp_brd_id')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- รุ่น --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    รุ่น
                </label>

                <input
                    type="text"
                    name="mbp_model"
                    value="{{ old('mbp_model', $mobilephone->mbp_model) }}"
                    class="w-full rounded-xl border border-sky-200
                           bg-white/70 px-4 py-2 text-sm
                           focus:ring-2 focus:ring-sky-300 focus:border-sky-300
                           transition-all duration-200
                           @error('mbp_model') border-red-400 @enderror"
                >

                @error('mbp_model')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- cpu --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    cpu
                </label>

                <input
                    type="text"
                    name="mbp_cpu"
                    value="{{ old('mbp_cpu', $mobilephone->mbp_cpu) }}"
                    class="w-full rounded-xl border border-sky-200
                           bg-white/70 px-4 py-2 text-sm
                           focus:ring-2 focus:ring-sky-300 focus:border-sky-300
                           transition-all duration-200
                           @error('mbp_cpu') border-red-400 @enderror"
                >

                @error('mbp_cpu')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Ram --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    Ram
                </label>

                <input
                    type="number"
                    name="mbp_ram"
                    value="{{ old('mbp_ram', $mobilephone->mbp_ram) }}"
                    class="w-full rounded-xl border border-sky-200
                           bg-white/70 px-4 py-2 text-sm
                           focus:ring-2 focus:ring-sky-300 focus:border-sky-300
                           transition-all duration-200
                           @error('mbp_ram') border-red-400 @enderror"
                >

                @error('mbp_ram')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Os --}}
            <div class="mb-8">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    Os
                </label>

                <input
                    type="text"
                    name="mbp_os"
                    value="{{ old('mbp_os', $mobilephone->mbp_os) }}"
                    class="w-full rounded-xl border border-sky-200
                           bg-white/70 px-4 py-2 text-sm
                           focus:ring-2 focus:ring-sky-300 focus:border-sky-300
                           transition-all duration-200
                           @error('mbp_os') border-red-400 @enderror"
                >

                @error('mbp_os')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Buttons --}}
            <div class="flex justify-between items-center">
                <a
                    href="{{ route('mobilephone.index') }}"
                    class="px-5 py-2 rounded-xl text-sm font-semibold
                           bg-gradient-to-r from-gray-400 to-gray-500
                           hover:from-gray-500 hover:to-gray-600
                           text-white shadow hover:shadow-md
                           transition-all duration-300"
                >
                    ← Back
                </a>

                <button
                    type="submit"
                    class="px-6 py-2 rounded-xl text-sm font-semibold
                           bg-gradient-to-r from-sky-400 to-blue-400
                           hover:from-sky-500 hover:to-blue-500
                           text-white shadow-lg hover:shadow-xl
                           transform hover:-translate-y-0.5
                           transition-all duration-300"
                >
                    💾 Save
                </button>
            </div>

        </form>
    </div>
</div>

{{-- Animations --}}
<style>
@keyframes fade-in {
    from { opacity: 0; }
    to { opacity: 1; }
}
.animate-fade-in {
    animation: fade-in 0.8s ease-out;
}

@keyframes slide-up {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.animate-slide-up {
    animation: slide-up 0.6s ease-out;
}
</style>

@endsection