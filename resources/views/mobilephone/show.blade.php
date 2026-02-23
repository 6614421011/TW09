@extends('layouts.app')

@section('title', 'mobilephone Detail')
@section('nav_title', 'mobilephone Management')

@section('content')

<div class="max-w-3xl mx-auto my-12 animate-fade-in">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-bold text-purple-400 drop-shadow-sm">
          📱 Mobilephone detail
        </h2>

        <a
            href="{{ route('mobilephone.index') }}"
            class="px-5 py-2 rounded-xl text-xs font-semibold text-white
                   bg-linear-to-r from-gray-400 to-gray-500
                   hover:from-gray-500 hover:to-gray-600
                   shadow hover:shadow-md
                   transition-all duration-300"
        >
            ← Back
        </a>
    </div>

    {{-- Detail Card --}}
    <div
        class="bg-white/80 backdrop-blur
               rounded-2xl shadow-xl
               border border-purple-100
               px-8 py-6
               animate-slide-up"
    >
        <dl class="divide-y divide-purple-100">

            {{-- คีย์หลัก --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    คีย์หลัก
                </dt>
                <dd class="text-sm text-gray-800 font-semibold">
                    {{ $mobilephone->id }}
                </dd>
            </div>

            {{-- แบรนด์ --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    แบรนด์
                </dt>
                <dd class="text-sm text-gray-800">
                    {{ $mobilephone->brand?->brd_name }}
                </dd>
            </div>

            {{-- ชื่อรุ่น --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    ชื่อรุ่น
                </dt>
                <dd class="text-sm text-gray-800">
                    {{ $mobilephone->mbp_model }}
                </dd>
            </div>

            {{-- Cpu--}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    Cpu
                </dt>
                <dd class="text-sm text-gray-800">
                    {{ $mobilephone->mbp_cpu}}
                </dd>
            </div>

            {{--RAm--}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    Ram
                </dt>
                <dd class="text-sm text-green-600 font-semibold">
                    {{ number_format($mobilephone->mbp_ram) }}
                </dd>
            </div>

            {{-- OS --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    Os
                </dt>
                <dd class="text-sm text-gray-800">
                    {{ $mobilephone->mbp_os }}
                </dd>
            </div>

        </dl>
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