@extends('admin.layouts.app')

@section('page_title', 'Manajemen Promo & Voucher')

@section('content')
<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Kupon & Promosi Penjualan</h1>
            <p class="text-xs text-slate-500">Kelola voucher diskon belanja, potongan harga langsung, dan masa berlaku kupon.</p>
        </div>
        <a href="{{ route('admin.promotions.create') }}" class="px-5 py-2.5 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-xl shadow-sm transition-colors flex items-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>Buat Voucher Baru</span>
        </a>
    </div>

    <!-- Promotions Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4">Kode Kupon</th>
                        <th class="py-3.5 px-4">Judul Promo</th>
                        <th class="py-3.5 px-4">Besaran Diskon</th>
                        <th class="py-3.5 px-4">Syarat Belanja</th>
                        <th class="py-3.5 px-4">Masa Berlaku</th>
                        <th class="py-3.5 px-4 text-center">Penggunaan</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($promotions as $promo)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3 px-4 font-mono font-black text-brand-950">
                                {{ $promo->code }}
                            </td>

                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-900 block">{{ $promo->title }}</span>
                                <span class="text-[11px] text-slate-400 line-clamp-1 max-w-xs">{{ $promo->description }}</span>
                            </td>

                            <td class="py-3 px-4 font-bold text-rose-600">
                                @if($promo->discount_type === 'percentage')
                                    Diskon {{ (int)$promo->discount_value }}%
                                    @if($promo->max_discount)
                                        <span class="text-[10px] text-slate-400 font-normal block">(Maks. Rp {{ number_format($promo->max_discount, 0, ',', '.') }})</span>
                                    @endif
                                @else
                                    Potongan Rp {{ number_format($promo->discount_value, 0, ',', '.') }}
                                @endif
                            </td>

                            <td class="py-3 px-4 text-slate-600">
                                Min. Rp {{ number_format($promo->min_spend, 0, ',', '.') }}
                            </td>

                            <td class="py-3 px-4 text-slate-500">
                                @if($promo->end_date)
                                    s/d {{ \Carbon\Carbon::parse($promo->end_date)->translatedFormat('d M Y') }}
                                @else
                                    Selamanya
                                @endif
                            </td>

                            <td class="py-3 px-4 text-center font-bold text-slate-800">
                                {{ $promo->usages_count ?? $promo->usage_count }}x
                            </td>

                            <td class="py-3 px-4 text-center">
                                <form action="{{ route('admin.promotions.toggle', $promo->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-0.5 rounded-full text-[10px] font-bold transition-all {{ $promo->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-100 text-slate-500 hover:bg-slate-200' }}">
                                        {{ $promo->is_active ? 'Aktif' : 'Non-Aktif' }}
                                    </button>
                                </form>
                            </td>

                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.promotions.edit', $promo->id) }}" class="p-1.5 text-slate-500 hover:text-brand-800 hover:bg-slate-100 rounded-lg transition-colors" title="Edit Promo">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form action="{{ route('admin.promotions.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('Hapus promo voucher {{ $promo->code }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Promo">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-6 text-slate-400">Belum ada promo yang dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 flex justify-center">
            {{ $promotions->links() }}
        </div>
    </div>

</div>
@endsection
