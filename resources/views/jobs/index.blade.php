{{-- Halaman Index Lowongan (Daftar Lowongan) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Lowongan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(Auth::user()->role === 'admin')
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-medium text-gray-700 mb-4">Panel Admin</h3>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('jobs.create') }}"
                               class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-emerald-700 transition">
                                Tambah Lowongan Baru
                            </a>

                            <a href="{{ route('jobs.template') }}"
                               class="inline-flex items-center px-4 py-2 bg-sky-600 text-white rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-sky-700 transition">
                                Download Template Import
                            </a>
                        </div>
                        
                        <form action="{{ route('jobs.import') }}" method="POST" enctype="multipart/form-data" class="mt-6 border-t pt-6">
                            @csrf
                            <label class="block text-sm font-medium text-gray-700">Import Lowongan dari Excel</label>
                            <div class="mt-1 flex items-center gap-3">
                                <input type="file" name="file" required class="text-sm file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-emerald-600 file:text-white hover:file:bg-emerald-700">
                                <button type="submit" class="px-5 py-2 bg-emerald-600 text-white rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-emerald-700 transition">
                                    Import
                                </button>
                            </div>
                            @error('file')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </form>
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-700 mb-4">
                        Kelola lowongan kerja yang tersedia.
                    </h3>
                    
                    <div class="space-y-4">
                        @forelse ($jobs as $job)
                            <div class="border p-4 rounded-lg flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                <div>
                                    <h4 class="text-xl font-semibold text-emerald-700">{{ $job->title }}</h4>
                                    <p class="text-sm text-gray-600">{{ $job->company ?? 'N/A' }} - {{ $job->location ?? 'N/A' }}</p>
                                    <p class="text-sm font-medium mt-1">
                                        Gaji: Rp {{ number_format($job->salary ?? 0, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('jobs.show', $job->id) }}" 
                                       class="px-4 py-2 bg-emerald-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-emerald-700 transition">
                                        Lihat Detail
                                    </a>

                                    @if(Auth::user()->role === 'admin')
                                        <a href="{{ route('applications.index', $job->id) }}" 
                                           class="px-4 py-2 bg-amber-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-amber-700 transition">
                                            Lihat Pelamar
                                        </a>

                                        <a href="{{ route('jobs.edit', $job->id) }}" 
                                           class="px-4 py-2 bg-gray-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700 transition">
                                            Edit
                                        </a>

                                        <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" 
                                              onsubmit="return confirm('Anda yakin ingin menghapus lowongan ini?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="px-4 py-2 bg-red-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-red-700 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-gray-500 py-8">
                                Belum ada lowongan yang tersedia.
                                @if(Auth::user()->role === 'admin')
                                    <br>Silakan tambahkan lowongan baru.
                                @endif
                            </p>
                        @endforelse
                    </div>

                    <div class="mt-8">
                        {{ $jobs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>