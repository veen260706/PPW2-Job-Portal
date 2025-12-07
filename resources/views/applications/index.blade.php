{{-- Halaman Index Pelamar (Daftar Pelamar) --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-indigo-700 leading-tight">
                    {{ __('Daftar Pelamar') }}
                    @if($applications->count() > 0)
                        <span class="text-gray-600 font-normal">
                            untuk {{ $applications->first()->job->title }}
                        </span>
                    @endif
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola dan tinjau semua lamaran yang masuk
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-md shadow-sm" role="alert">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif
            
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl border border-gray-100">
                <div class="p-6 text-gray-900">

                    @if($applications->count() > 0)
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Kelola Pelamar</h3>
                                <p class="text-gray-600 mt-1">
                                    Total: <span class="font-medium">{{ $applications->total() }}</span> pelamar
                                </p>
                            </div>
                            <a href="{{ route('applications.export', $applications->first()->job_id) }}"
                               class="inline-flex items-center gap-2 bg-green-600 text-white font-semibold
                                px-6 py-3 text-base rounded-xl shadow-md hover:bg-green-700
                                transition focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M3 3v18M3 21h18M21 3L8 16M3 10l5 5"/>
                            </svg>
                                Export ke Excel
                            </a>
                        </div>
                    @endif

                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-indigo-50 to-purple-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-indigo-700 uppercase tracking-wider">Nama Pelamar</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-indigo-700 uppercase tracking-wider">CV</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-indigo-700 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-indigo-700 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse ($applications as $app)
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        
                                        {{-- Nama Pelamar --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-4"> {{-- FIXED --}}
                                                <div class="flex-shrink-0 h-10 w-10 bg-indigo-100 rounded-full flex items-center justify-center">
                                                    <span class="text-indigo-600 font-medium">{{ strtoupper(substr($app->user->name, 0, 1)) }}</span>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">{{ $app->user->name }}</div>
                                                    <div class="text-xs text-gray-500">{{ $app->user->email }}</div>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- CV --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-3"> {{-- FIXED --}}
                                                <a href="{{ asset('storage/' . $app->cv) }}" target="_blank"
                                                   class="inline-flex items-center rounded-lg border border-indigo-300 bg-white px-3 py-2 text-xs font-medium text-indigo-700 shadow-sm transition hover:bg-indigo-50">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                    Lihat CV
                                                </a>

                                                <a href="{{ route('applications.download', $app->id) }}"
                                                   class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                                    </svg>
                                                    Download
                                                </a>
                                            </div>
                                        </td>

                                        {{-- Status --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium
                                                {{ $app->status === 'Pending' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 
                                                   ($app->status === 'Accepted' ? 'bg-green-100 text-green-800 border border-green-200' : 
                                                   'bg-red-100 text-red-800 border border-red-200') }}">
                                                {{ $app->status }}
                                            </span>
                                        </td>

                                        {{-- Aksi --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-3"> {{-- FIXED --}}
                                                
                                                {{-- Terima --}}
                                                <form action="{{ route('applications.update', $app->id) }}" method="POST">
                                                    @method('PUT')
                                                    @csrf
                                                    <input type="hidden" name="status" value="Accepted">
                                                    <button type="submit" 
                                                        class="inline-flex items-center rounded-lg bg-green-600 px-3 py-2 text-xs font-medium text-white shadow-sm hover:bg-green-700 disabled:opacity-50"
                                                        {{ $app->status === 'Accepted' ? 'disabled' : '' }}>
                                                        ✔ Terima
                                                    </button>
                                                </form>

                                                {{-- Tolak --}}
                                                <form action="{{ route('applications.update', $app->id) }}" method="POST">
                                                    @method('PUT')
                                                    @csrf
                                                    <input type="hidden" name="status" value="Rejected">
                                                    <button type="submit" 
                                                        class="inline-flex items-center rounded-lg bg-red-600 px-3 py-2 text-xs font-medium text-white shadow-sm hover:bg-red-700 disabled:opacity-50"
                                                        {{ $app->status === 'Rejected' ? 'disabled' : '' }}>
                                                        ✖ Tolak
                                                    </button>
                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                                            Belum ada pelamar.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 flex justify-between text-sm text-gray-700">
                        <div>
                            Menampilkan 
                            <span class="font-medium">{{ $applications->firstItem() }}</span> -
                            <span class="font-medium">{{ $applications->lastItem() }}</span> dari
                            <span class="font-medium">{{ $applications->total() }}</span>
                        </div>
                        {{ $applications->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
