@extends('dash.layouts.app', ['title' => 'Dashboard Tim Lapangan'])

@section('content')

    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6">

        <div class="mb-5">
            <h2 class="text-base sm:text-lg font-semibold text-slate-800">Daftar Stok Keluar</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Konfirmasi pengiriman dengan memotret stok yang sudah sampai di tujuan.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-5 h-5 flex-shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if ($stockOuts->isEmpty())
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-7 h-7 text-slate-400">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M12 16.5V3m0 0 4.5 4.5M12 3 7.5 7.5" />
                    </svg>
                </div>
                <p class="text-sm font-medium text-slate-600">Belum ada stok keluar</p>
                <p class="text-xs text-slate-400 mt-1">Data akan muncul setelah ada pencatatan stok keluar.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($stockOuts as $out)
                    <div class="border border-slate-200 rounded-xl p-4 bg-white hover:border-slate-300 transition"
                        id="stock-out-item-{{ $out->id }}">

                        <div class="flex items-start justify-between gap-3">
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="font-mono text-[10px] bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded flex-shrink-0">
                                        {{ $out->detailStock?->item_code ?? '—' }}
                                    </span>
                                    <h3 class="text-sm font-semibold text-slate-800 truncate">
                                        {{ $out->detailStock?->item_name ?? '—' }}
                                    </h3>
                                </div>

                                <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500 mb-2">
                                    <span>
                                        <span class="text-slate-400">Tujuan:</span>
                                        <span class="font-medium text-slate-700">{{ $out->company_name }}</span>
                                    </span>
                                    <span>
                                        <span class="text-slate-400">QTY:</span>
                                        <span class="font-medium text-slate-700">
                                            {{ number_format($out->qty, 0, ',', '.') }} pcs
                                        </span>
                                    </span>
                                    <span>
                                        <span class="text-slate-400">Total:</span>
                                        <span class="font-medium text-slate-700">
                                            Rp {{ number_format($out->qty * $out->price, 0, ',', '.') }}
                                        </span>
                                    </span>
                                    <span>
                                        <span class="text-slate-400">Dicatat oleh:</span>
                                        <span class="font-medium text-slate-700">{{ $out->user?->name ?? '—' }}</span>
                                    </span>
                                    <span>
                                        <span class="text-slate-400">Tanggal:</span>
                                        <span class="font-medium text-slate-700">
                                            {{ $out->created_at->translatedFormat('d M Y, H:i') }}
                                        </span>
                                    </span>
                                    @if ($out->map_url)
                                        <span>
                                            <a href="{{ $out->map_url }}" target="_blank" rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-700 font-medium transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.5" stroke="currentColor" class="w-3.5 h-3.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                                </svg>
                                                Lihat Peta
                                            </a>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Status / Tombol Potret --}}
                            <div class="flex-shrink-0 text-right">
                                @if ($out->has_arrival_photo)
                                    <div id="status-{{ $out->id }}"
                                        class="inline-flex flex-col items-end gap-1">
                                        <span
                                            class="inline-flex items-center gap-1.5 text-xs font-medium text-green-700 bg-green-50 border border-green-200 px-2.5 py-1 rounded-full">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                            Sudah sampai
                                        </span>
                                        <button type="button"
                                            onclick="openArrivalModal({{ $out->id }}, '{{ route('team.arrival-photo', $out->id) }}')"
                                            class="text-[10px] text-slate-400 hover:text-blue-500 transition underline underline-offset-2">
                                            Lihat / Ganti Foto
                                        </button>
                                    </div>
                                @else
                                    <div id="status-{{ $out->id }}">
                                        <button type="button"
                                            onclick="openArrivalModal({{ $out->id }}, '{{ route('team.arrival-photo', $out->id) }}')"
                                            class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-2 rounded-lg transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                                            </svg>
                                            Potret Stok Sampai
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Foto sampai jika sudah ada --}}
                        @if ($out->has_arrival_photo)
                            <div id="arrival-info-{{ $out->id }}"
                                class="mt-3 pt-3 border-t border-slate-100 flex items-center gap-3">
                                <img src="{{ route('private.file', ['path' => $out->arrival_photo]) }}"
                                    alt="Foto stok sampai"
                                    class="w-14 h-14 object-cover rounded-lg border border-slate-200 flex-shrink-0 cursor-pointer"
                                    onclick="openArrivalModal({{ $out->id }}, '{{ route('team.arrival-photo', $out->id) }}')">
                                <div class="text-xs text-slate-500 min-w-0">
                                    <p class="font-medium text-slate-700">Foto sudah diambil</p>
                                    @if ($out->arrival_photo_at)
                                        <p>{{ $out->arrival_photo_at->translatedFormat('d M Y, H:i') }}</p>
                                    @endif
                                    @if ($out->arrivalPhotographer)
                                        <p>oleh {{ $out->arrivalPhotographer->name }}</p>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div id="arrival-info-{{ $out->id }}" class="hidden"></div>
                        @endif
                    </div>
                @endforeach
            </div>

            @if ($stockOuts->hasPages())
                <div class="mt-5 pt-4 border-t border-slate-100">
                    {{ $stockOuts->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- Modal Kamera Potret Stok Sampai --}}
    <div id="arrivalCameraModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4">
        <div class="bg-white rounded-2xl w-full max-w-sm shadow-xl overflow-hidden">

            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-semibold text-slate-800">Potret Stok Sampai</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Arahkan kamera ke barang yang sudah tiba.</p>
                </div>
                <button type="button" onclick="closeArrivalModal()"
                    class="text-slate-400 hover:text-slate-600 transition p-1 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Error kamera --}}
            <div id="arrivalCameraError"
                class="hidden mx-4 mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                <p id="arrivalCameraErrorMsg">Kamera tidak dapat diakses.</p>
            </div>

            <div class="p-4 space-y-3">
                {{-- Viewfinder --}}
                <div id="arrivalViewfinderWrap"
                    class="relative bg-black rounded-xl overflow-hidden" style="aspect-ratio:4/3">
                    <video id="arrivalCameraStream" autoplay playsinline muted
                        class="w-full h-full object-cover"></video>
                </div>

                {{-- Preview hasil foto --}}
                <div id="arrivalCapturedWrap" class="hidden">
                    <img id="arrivalCapturedPreview" src="#" alt="Hasil potret"
                        class="w-full rounded-xl border border-slate-200 object-cover">
                </div>

                {{-- Loading --}}
                <div id="arrivalSendingWrap"
                    class="hidden flex flex-col items-center justify-center py-6 gap-3">
                    <svg class="animate-spin w-8 h-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    <p class="text-sm text-slate-500">Menyimpan foto…</p>
                </div>

                {{-- Tombol ambil foto --}}
                <div id="arrivalShootBtns">
                    <button type="button" onclick="arrivalShootPhoto()"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg transition text-sm">
                        Ambil Foto
                    </button>
                </div>

                {{-- Tombol setelah foto diambil --}}
                <div id="arrivalRetakeBtns" class="hidden flex gap-3">
                    <button type="button" onclick="arrivalRetakePhoto()"
                        class="flex-1 border border-slate-300 hover:bg-slate-50 text-slate-700 font-medium py-2.5 rounded-lg transition text-sm">
                        Ulangi
                    </button>
                    <button type="button" onclick="arrivalConfirmPhoto()" id="arrivalConfirmBtn"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg transition text-sm">
                        Kirim Foto
                    </button>
                </div>
            </div>
        </div>
    </div>

    <canvas id="arrivalCanvas" class="hidden"></canvas>

    <script>
        (function() {
            let arrivalStream = null;
            let currentStockOutId = null;
            let currentArrivalUrl = null;
            let isSending = false;

            window.openArrivalModal = function(stockOutId, postUrl) {
                currentStockOutId = stockOutId;
                currentArrivalUrl = postUrl;
                resetArrivalModal();
                document.getElementById('arrivalCameraModal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                startArrivalCamera();
            };

            window.closeArrivalModal = function() {
                stopArrivalStream();
                document.getElementById('arrivalCameraModal').classList.add('hidden');
                document.body.style.overflow = '';
            };

            function resetArrivalModal() {
                document.getElementById('arrivalViewfinderWrap').classList.remove('hidden');
                document.getElementById('arrivalCapturedWrap').classList.add('hidden');
                document.getElementById('arrivalSendingWrap').classList.add('hidden');
                document.getElementById('arrivalShootBtns').classList.remove('hidden');
                document.getElementById('arrivalRetakeBtns').classList.add('hidden');
                document.getElementById('arrivalCameraError').classList.add('hidden');
                isSending = false;
            }

            async function startArrivalCamera() {
                try {
                    arrivalStream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: 'environment' },
                        audio: false,
                    });
                    document.getElementById('arrivalCameraStream').srcObject = arrivalStream;
                } catch (err) {
                    const msg = err.name === 'NotAllowedError'
                        ? 'Izin kamera ditolak. Aktifkan akses kamera di pengaturan browser.'
                        : 'Kamera tidak dapat diakses atau tidak tersedia di perangkat ini.';
                    document.getElementById('arrivalCameraErrorMsg').textContent = msg;
                    document.getElementById('arrivalCameraError').classList.remove('hidden');
                    document.getElementById('arrivalViewfinderWrap').classList.add('hidden');
                    document.getElementById('arrivalShootBtns').classList.add('hidden');
                }
            }

            function stopArrivalStream() {
                if (arrivalStream) {
                    arrivalStream.getTracks().forEach(t => t.stop());
                    arrivalStream = null;
                }
            }

            window.arrivalShootPhoto = function() {
                const video = document.getElementById('arrivalCameraStream');
                const canvas = document.getElementById('arrivalCanvas');
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                canvas.getContext('2d').drawImage(video, 0, 0);
                const dataUrl = canvas.toDataURL('image/jpeg', 0.92);
                document.getElementById('arrivalCapturedPreview').src = dataUrl;
                document.getElementById('arrivalViewfinderWrap').classList.add('hidden');
                document.getElementById('arrivalCapturedWrap').classList.remove('hidden');
                document.getElementById('arrivalShootBtns').classList.add('hidden');
                document.getElementById('arrivalRetakeBtns').classList.remove('hidden');
            };

            window.arrivalRetakePhoto = function() {
                resetArrivalModal();
                startArrivalCamera();
            };

            window.arrivalConfirmPhoto = async function() {
                if (isSending) {
                    return;
                }
                isSending = true;

                const canvas = document.getElementById('arrivalCanvas');
                const dataUrl = canvas.toDataURL('image/jpeg', 0.92);
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

                document.getElementById('arrivalRetakeBtns').classList.add('hidden');
                document.getElementById('arrivalCapturedWrap').classList.add('hidden');
                document.getElementById('arrivalSendingWrap').classList.remove('hidden');

                stopArrivalStream();

                try {
                    const res = await fetch(currentArrivalUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ photo: dataUrl }),
                    });

                    const data = await res.json();

                    if (data.success) {
                        updateItemStatus(currentStockOutId, data);
                        closeArrivalModal();
                    } else {
                        alert(data.message || 'Gagal menyimpan foto. Coba lagi.');
                        isSending = false;
                        arrivalRetakePhoto();
                    }
                } catch (e) {
                    alert('Terjadi kesalahan saat mengirim foto. Periksa koneksi internet.');
                    isSending = false;
                    arrivalRetakePhoto();
                }
            };

            function updateItemStatus(stockOutId, data) {
                const statusEl = document.getElementById('status-' + stockOutId);
                const infoEl = document.getElementById('arrival-info-' + stockOutId);
                const postUrl = currentArrivalUrl;

                if (statusEl) {
                    statusEl.innerHTML = `
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-green-700 bg-green-50 border border-green-200 px-2.5 py-1 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            Sudah sampai
                        </span>
                        <button type="button" onclick="openArrivalModal(${stockOutId}, '${postUrl}')"
                            class="text-[10px] text-slate-400 hover:text-blue-500 transition underline underline-offset-2 mt-1 block">
                            Lihat / Ganti Foto
                        </button>
                    `;
                }

                if (infoEl) {
                    infoEl.classList.remove('hidden');
                    infoEl.innerHTML = `
                        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center gap-3">
                            <img src="${data.photo_url}" alt="Foto stok sampai"
                                class="w-14 h-14 object-cover rounded-lg border border-slate-200 flex-shrink-0 cursor-pointer"
                                onclick="openArrivalModal(${stockOutId}, '${postUrl}')">
                            <div class="text-xs text-slate-500 min-w-0">
                                <p class="font-medium text-slate-700">Foto sudah diambil</p>
                                <p>${data.taken_at}</p>
                                <p>oleh ${data.taken_by}</p>
                            </div>
                        </div>
                    `;
                }
            }

            // Tutup modal saat klik backdrop
            document.getElementById('arrivalCameraModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeArrivalModal();
                }
            });
        })();
    </script>

@endsection
