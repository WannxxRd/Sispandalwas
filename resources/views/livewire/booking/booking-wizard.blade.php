<div>
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('home') }}" class="text-sky-700 hover:text-sky-900">&larr; Kembali</a>
        <h1 class="text-2xl font-bold text-slate-900">Pemesanan — {{ $area->name }}</h1>
    </div>

    <div class="mb-6 flex gap-2">
        <span
            class="rounded-full px-4 py-1 text-sm {{ $step === 1 ? 'bg-sky-600 text-white shadow-lg shadow-sky-200' : 'bg-sky-100 text-sky-700' }}">1.
            Form Kunjungan</span>
        <span
            class="rounded-full px-4 py-1 text-sm {{ $step === 2 ? 'bg-sky-600 text-white shadow-lg shadow-sky-200' : 'bg-sky-100 text-sky-700' }}">2.
            Pilih Dive Spot</span>
    </div>

    @if($step === 1)
        <div
            class="rounded-[1.75rem] border border-sky-100 bg-white/90 p-6 shadow-[0_20px_60px_rgba(15,23,42,0.08)] backdrop-blur">
            <form wire:submit="goToStep2" class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Jumlah Penumpang</label>
                    <input type="number" wire:model="passenger_count" min="1" max="20"
                        class="w-full rounded-xl border border-sky-200 px-4 py-2 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    @error('passenger_count') <p class="text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Tanggal Masuk (H s/d H+2)</label>
                    <input type="date" wire:model.live="entry_date" min="{{ now('Asia/Jayapura')->toDateString() }}"
                        max="{{ now('Asia/Jayapura')->addDays(2)->toDateString() }}"
                        class="w-full rounded-xl border border-sky-200 px-4 py-2 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    @error('entry_date') <p class="text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2 rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <div class="mb-3">
                        <h3 class="text-sm font-semibold text-slate-900">Dokumen Pendukung</h3>
                        <p class="text-sm text-slate-600">Unggah dokumen PDF untuk TLPJL dan persyaratan Pemkab.</p>
                    </div>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Upload PIN/TLPJL (PDF)</label>
                            <input type="file" wire:model="pin_document" accept=".pdf"
                                class="w-full rounded-xl border border-sky-200 bg-white px-3 py-2 text-sm">
                            @error('pin_document') <p class="text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Upload Persyaratan Pemkab
                                (PDF)</label>
                            <input type="file" wire:model="pemkab_document" accept=".pdf"
                                class="w-full rounded-xl border border-sky-200 bg-white px-3 py-2 text-sm">
                            @error('pemkab_document') <p class="text-sm text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-slate-700">Pilih Cluster</label>
                    @if($this->clusters->isEmpty())
                        <p class="text-sm text-slate-500">Area ini tidak memiliki cluster atau pilih tanggal masuk terlebih
                            dahulu.</p>
                    @else
                        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($this->clusters as $cluster)
                                <label
                                    class="relative cursor-pointer rounded-2xl border-2 p-4 transition {{ !$cluster['available'] ? 'cursor-not-allowed border-slate-200 bg-slate-50 opacity-60' : ($cluster_id == $cluster['id'] ? 'border-sky-500 bg-sky-50 shadow-lg shadow-sky-100' : 'border-sky-100 hover:border-sky-300') }}">
                                    <input type="radio" wire:model="cluster_id" value="{{ $cluster['id'] }}" class="sr-only"
                                        @disabled(!$cluster['available'])>
                                    @if($cluster_id == $cluster['id'])
                                        <span
                                            class="absolute right-3 top-3 inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-500 text-xs font-bold text-white">✓</span>
                                    @endif
                                    <p class="font-semibold text-slate-900">{{ $cluster['name'] }}</p>
                                    <p class="text-sm text-sky-700">Kapal: {{ $cluster['label'] }}</p>
                                    @if($cluster_id == $cluster['id'])
                                        <span
                                            class="mt-2 inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">Terpilih</span>
                                    @endif
                                    @if(!$cluster['available'])
                                        <span class="mt-1 inline-block rounded bg-red-100 px-2 py-0.5 text-xs text-red-600">Penuh</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    @endif
                    @error('cluster_id') <p class="text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <button type="submit"
                        class="rounded-full bg-gradient-to-r from-sky-500 to-emerald-500 px-6 py-3 font-semibold text-white shadow-lg shadow-sky-200 transition hover:brightness-105">Lanjut
                        Pilih Dive Spot →</button>
                </div>
            </form>
        </div>
    @endif

    @if($step === 2)
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 space-y-4">
                @foreach($this->diveSpots as $spot)
                    <div
                        class="rounded-[1.75rem] border border-sky-100 bg-white/90 p-6 shadow-[0_20px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                        <div class="mb-3 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-slate-900">{{ $spot['name'] }}</h3>
                            @if(!$spot['is_open'])
                                <span class="rounded bg-red-100 px-2 py-1 text-xs text-red-600">Ditutup Darurat</span>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($spot['sessions'] as $session)
                                <button type="button" wire:click="selectSession({{ $session['id'] }}, '{{ $entry_date }}')"
                                    @disabled(!$session['available'])
                                    class="rounded-xl px-3 py-2 text-xs font-medium transition {{ !$session['available'] ? 'cursor-not-allowed bg-slate-100 text-slate-400' : ($selected_session_id == $session['id'] || in_array($session['id'], $selected_session_ids, true) ? 'bg-sky-600 text-white shadow-lg shadow-sky-200' : 'bg-sky-50 text-sky-700 hover:bg-sky-100') }}">
                                    <span class="flex items-center gap-1">
                                        @if($selected_session_id == $session['id'] || in_array($session['id'], $selected_session_ids, true))
                                            <span
                                                class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-white/20 text-[10px] font-bold">✓</span>
                                        @endif
                                        <span>{{ $session['label'] }}</span>
                                    </span>
                                    <span
                                        class="block text-[10px] opacity-75">{{ $session['remaining'] }}/{{ $session['max'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div
                class="rounded-[1.75rem] border border-sky-100 bg-white/90 p-6 shadow-[0_20px_60px_rgba(15,23,42,0.08)] backdrop-blur">
                <h3 class="mb-4 text-lg font-bold text-slate-900">Keranjang</h3>
                @error('cart') <p class="mb-2 text-sm text-red-500">{{ $message }}</p> @enderror

                @if($selected_session_id)
                    <div class="mb-4 rounded-2xl bg-sky-50 p-3">
                        <label class="mb-1 block text-sm">Jumlah Penyelam (termasuk guide)</label>
                        <input type="number" wire:model="selected_divers" min="1" max="10"
                            class="mb-2 w-full rounded-xl border border-sky-200 px-2 py-1 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                        <button wire:click="addToCart"
                            class="w-full rounded-full bg-gradient-to-r from-amber-400 to-orange-500 py-2 text-sm font-semibold text-white shadow-lg shadow-orange-200">+
                            Tambah ke Cart</button>
                    </div>
                @endif

                @forelse($cart as $index => $item)
                    <div class="mb-2 rounded-xl border border-sky-100 p-3 text-sm">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $item['dive_spot_name'] ?? 'Dive Spot' }}</p>
                                <p class="text-slate-600">{{ $item['session_label'] ?? 'Sesi terpilih' }}</p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ \Carbon\Carbon::parse($item['session_date'])->translatedFormat('d M Y') }}</p>
                            </div>
                            <button wire:click="removeFromCart({{ $index }})" class="text-red-500 hover:text-red-700">×</button>
                        </div>
                        <p class="mt-2 text-xs font-medium text-sky-700">{{ $item['divers'] }} penyelam</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada sesi dipilih.</p>
                @endforelse

                <div class="mt-4 space-y-2">
                    <button wire:click="openConfirmModal"
                        class="w-full rounded-full bg-gradient-to-r from-sky-500 to-emerald-500 py-3 font-semibold text-white shadow-lg shadow-sky-200">Save
                        & Konfirmasi</button>
                    <button wire:click="$set('step', 1)"
                        class="w-full rounded-full border border-sky-200 py-2 text-sky-700">← Kembali</button>
                </div>
            </div>
        </div>
    @endif

    @if($showConfirmModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="w-full max-w-lg rounded-[1.75rem] bg-white p-6 shadow-2xl">
                <h3 class="mb-4 text-xl font-bold text-slate-900">Konfirmasi Pesanan</h3>
                <div class="mb-4 space-y-2 text-sm">
                    <p><strong>Area:</strong> {{ $area->name }}</p>
                    <p><strong>Tanggal Masuk:</strong> {{ $entry_date }} (72 jam)</p>
                    <p><strong>Penumpang:</strong> {{ $passenger_count }}</p>
                    <p><strong>Sesi Dive:</strong> {{ count($cart) }} sesi</p>
                </div>
                <div class="flex gap-3">
                    <button wire:click="confirmBooking"
                        class="flex-1 rounded-full bg-gradient-to-r from-amber-400 to-orange-500 py-3 font-semibold text-white shadow-lg shadow-orange-200">Ya,
                        Simpan Booking</button>
                    <button wire:click="$set('showConfirmModal', false)"
                        class="flex-1 rounded-full border py-3">Batal</button>
                </div>
            </div>
        </div>
    @endif
</div>