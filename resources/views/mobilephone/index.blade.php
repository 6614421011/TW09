@extends('layouts.app')

@section('title', 'mobilephone List')
@section('nav_title', 'mobilephone Management')

@section('content')

{{-- Header Section (Nejire soft tone) --}}
<div class="relative mb-10">
    {{-- Soft aurora background --}}
    <div class="pointer-events-none absolute -inset-6 rounded-[2.5rem] bg-gradient-to-r from-sky-100 via-violet-100 to-rose-100 blur-3xl opacity-40"></div>
    <div class="pointer-events-none absolute inset-0 rounded-[2.5rem] bg-[radial-gradient(circle_at_20%_20%,rgba(56,189,248,0.25),transparent_55%),radial-gradient(circle_at_80%_30%,rgba(167,139,250,0.22),transparent_55%),radial-gradient(circle_at_45%_85%,rgba(251,113,133,0.18),transparent_60%)]"></div>

    <div class="relative p-6 md:p-7 bg-white/75 backdrop-blur-xl rounded-[2.5rem] shadow-[0_20px_60px_-35px_rgba(2,6,23,0.35)] border border-slate-100 animate-fade-in">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-sky-100 to-violet-100 border border-white shadow-sm flex items-center justify-center">
                    <span class="text-xl">📱</span>
                </div>

                <div>
                    <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-slate-800">
                        รายการโทรศัพท์
                    </h1>
                </div>
            </div>

            <a
                href="{{ route('mobilephone.create') }}"
                class="group inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl
                       bg-white/70 hover:bg-white
                       border border-slate-200
                       shadow-sm hover:shadow-md
                       transition-all duration-300 hover:-translate-y-0.5"
            >
                <span class="inline-flex items-center justify-center h-8 w-8 rounded-xl bg-gradient-to-br from-sky-200 to-violet-200 text-slate-800 border border-white/70">
                    ➕
                </span>
                <span class="text-sm font-semibold text-slate-800">เพิ่มโทรศัพท์ใหม่</span>
            </a>
        </div>
    </div>
</div>

{{-- Table Card --}}
<div class="relative bg-white/80 backdrop-blur-xl rounded-[2.25rem] shadow-[0_24px_70px_-45px_rgba(2,6,23,0.45)] border border-slate-100 overflow-hidden animate-slide-up">

    {{-- Top accent line --}}
    <div class="h-1.5 bg-gradient-to-r from-sky-200 via-violet-200 to-rose-200"></div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-slate-700">
            <thead class="sticky top-0 z-10">
                <tr class="bg-white/85 backdrop-blur border-b border-slate-100">
                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">คีย์หลัก</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Brand</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">รุ่น</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Cpu</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Ram</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">OS</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Management</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @foreach ($mobilephones as $item)
                    <tr class="group odd:bg-white even:bg-slate-50/40 hover:bg-gradient-to-r hover:from-sky-50 hover:via-violet-50 hover:to-rose-50 transition-all duration-300">
                        <td class="px-6 py-4 font-medium text-slate-600 group-hover:text-slate-900 transition">
                            {{ $item->id }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->brand?->brd_name }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-slate-800">
                            {{ $item->mbp_model }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->mbp_cpu }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-semibold border border-emerald-100">
                                {{ number_format($item->mbp_ram)}}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->mbp_os}}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">

                                {{-- Detail --}}
                                <a
                                    href="{{ route('mobilephone.show', $item->id) }}"
                                    class="px-3.5 py-2 rounded-2xl
                                           bg-amber-50 text-amber-800
                                           border border-amber-100
                                           hover:bg-amber-100
                                           text-xs font-semibold
                                           shadow-sm hover:shadow
                                           transition-all duration-200"
                                >
                                    Detail
                                </a>

                                {{-- Edit --}}
                                <a
                                    href="{{ route('mobilephone.edit', $item->id) }}"
                                    class="px-3.5 py-2 rounded-2xl
                                           bg-sky-50 text-sky-800
                                           border border-sky-100
                                           hover:bg-sky-100
                                           text-xs font-semibold
                                           shadow-sm hover:shadow
                                           transition-all duration-200"
                                >
                                    Edit
                                </a>

                                {{-- Delete --}}
                                <form
                                    action="{{ route('mobilephone.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('ยืนยันการลบข้อมูลโทรศัพท์รุ่นนี้?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="px-3.5 py-2 rounded-2xl
                                               bg-rose-50 text-rose-800
                                               border border-rose-100
                                               hover:bg-rose-100
                                               text-xs font-semibold
                                               shadow-sm hover:shadow
                                               transition-all duration-200"
                                    >
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach

                @if ($mobilephones->isEmpty())
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="inline-flex flex-col items-center gap-2 text-slate-500">
                                <div class="h-12 w-12 rounded-2xl bg-slate-100 flex items-center justify-center">📭</div>
                                <p class="text-sm italic text-slate-400">ยังไม่มีข้อมูลโทรศัพท์รุ่นนี้ในระบบ</p>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

{{-- Custom Animations --}}
<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fade-in 0.6s ease-out;
}

@keyframes slide-up {
    from {
        opacity: 0;
        transform: translateY(18px);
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