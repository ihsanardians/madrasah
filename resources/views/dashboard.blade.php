<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Dasbor Utama') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center">
                    <div class="w-14 h-14 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-8 h-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-slate-500">Total Murid & Pendaftar</p>
                        <h3 class="text-2xl font-bold text-slate-800">{{ $total_murid }} <span class="text-sm font-normal text-slate-500">Orang</span></h3>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-slate-500">Total Tenaga Pendidik</p>
                        <h3 class="text-2xl font-bold text-slate-800">{{ $total_guru }} <span class="text-sm font-normal text-slate-500">Orang</span></h3>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center">
                    <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-8 h-8 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-slate-500">Status PPDB</p>
                        <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-md text-xs font-medium bg-emerald-100 text-emerald-800 mt-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            Dibuka
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="text-lg font-bold text-slate-800">Pendaftar PPDB Terbaru</h3>
                    <a href="#" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700">Lihat Semua Data &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-500">
                        <thead class="text-xs text-slate-700 uppercase bg-slate-50 border-b border-slate-100">
                            <tr>
                                <th scope="col" class="px-6 py-4">Nama Lengkap</th>
                                <th scope="col" class="px-6 py-4">NISN</th>
                                <th scope="col" class="px-6 py-4">L/P</th>
                                <th scope="col" class="px-6 py-4">Asal Kota</th>
                                <th scope="col" class="px-6 py-4">Tanggal Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($murid_baru as $murid)
                                <tr class="bg-white border-b border-slate-50 hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-slate-800">
                                        {{ $murid->nama }}
                                    </td>
                                    <td class="px-6 py-4">{{ $murid->no_induk }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 rounded text-xs font-semibold {{ $murid->jenis_kelamin == 'L' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">
                                            {{ $murid->jenis_kelamin }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">{{ $murid->kabupaten }}</td>
                                    <td class="px-6 py-4">{{ $murid->created_at->translatedFormat('d F Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                        Belum ada data pendaftar baru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>