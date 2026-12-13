@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="pb-3 border-b border-stone-200">
        <div class="flex items-center gap-2 mb-1 text-xs text-stone-500 font-medium">
            <a href="{{ route('shipments.index') }}" class="hover:text-brand-700">Pengiriman</a>
            <span>/</span>
            <span class="text-stone-800 font-bold">Baru</span>
        </div>
        <h1 class="text-xl font-bold text-stone-900 tracking-tight">Pengiriman Baru</h1>
    </div>

    <!-- FORM CARD -->
    <div class="p-6 rounded-xl bg-white border border-stone-200/90 shadow-sm space-y-6">

        <!-- QUICK PRESET TEMPLATES BANNER (OPSI SIAP PAKAI) -->
        <div class="p-4 rounded-xl bg-gradient-to-r from-brand-50 via-stone-50 to-brand-50/40 border border-brand-200 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="p-1.5 rounded-lg bg-brand-600 text-white shadow-2xs">
                        <i data-lucide="zap" class="w-4 h-4"></i>
                    </span>
                    <div>
                        <h4 class="text-xs font-bold text-stone-900 uppercase tracking-wider">Contoh Barang (Opsional)</h4>
                        <p class="text-[11px] text-stone-600">Pilih contoh untuk mengisi formulir.</p>
                    </div>
                </div>
            </div>

            <!-- PRESET BUTTONS / CARDS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-2.5">
                <button type="button" onclick="applyPreset('nopv2')" class="p-3 rounded-lg border border-brand-300 bg-white hover:bg-brand-600 hover:text-white text-left transition-all shadow-2xs group cursor-pointer">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-bold group-hover:text-white text-stone-900 inline-flex items-center gap-1.5"><i data-lucide="snowflake" class="w-3.5 h-3.5 text-brand-400"></i> Vaksin Polio Anak</span>
                        <span class="px-1.5 py-0.5 rounded text-[10px] font-mono font-bold bg-brand-100 text-brand-800 group-hover:bg-white/20 group-hover:text-white">-20°C</span>
                    </div>
                    <p class="text-[11px] text-stone-500 group-hover:text-brand-100 line-clamp-1">50.000 botol</p>
                </button>

                <button type="button" onclick="applyPreset('hepb')" class="p-3 rounded-lg border border-brand-300 bg-white hover:bg-brand-600 hover:text-white text-left transition-all shadow-2xs group cursor-pointer">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-bold group-hover:text-white text-stone-900 inline-flex items-center gap-1.5"><i data-lucide="syringe" class="w-3.5 h-3.5 text-brand-400"></i> Vaksin Hepatitis B</span>
                        <span class="px-1.5 py-0.5 rounded text-[10px] font-mono font-bold bg-brand-100 text-brand-800 group-hover:bg-white/20 group-hover:text-white">+2°C s/d +8°C</span>
                    </div>
                    <p class="text-[11px] text-stone-500 group-hover:text-brand-100 line-clamp-1">25.000 botol</p>
                </button>

                <button type="button" onclick="applyPreset('insulin')" class="p-3 rounded-lg border border-brand-300 bg-white hover:bg-brand-600 hover:text-white text-left transition-all shadow-2xs group cursor-pointer">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-bold group-hover:text-white text-stone-900 inline-flex items-center gap-1.5"><i data-lucide="pill" class="w-3.5 h-3.5 text-brand-400"></i> Obat Suntik Insulin</span>
                        <span class="px-1.5 py-0.5 rounded text-[10px] font-mono font-bold bg-brand-100 text-brand-800 group-hover:bg-white/20 group-hover:text-white">+2°C s/d +8°C</span>
                    </div>
                    <p class="text-[11px] text-stone-500 group-hover:text-brand-100 line-clamp-1">15.000 tabung</p>
                </button>

                <button type="button" onclick="applyPreset('mrna')" class="p-3 rounded-lg border border-brand-300 bg-white hover:bg-brand-600 hover:text-white text-left transition-all shadow-2xs group cursor-pointer">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-bold group-hover:text-white text-stone-900 inline-flex items-center gap-1.5"><i data-lucide="thermometer-snowflake" class="w-3.5 h-3.5 text-brand-400"></i> Vaksin Ekstra Dingin</span>
                        <span class="px-1.5 py-0.5 rounded text-[10px] font-mono font-bold bg-brand-100 text-brand-800 group-hover:bg-white/20 group-hover:text-white">-70°C</span>
                    </div>
                    <p class="text-[11px] text-stone-500 group-hover:text-brand-100 line-clamp-1">30.000 botol</p>
                </button>
            </div>
        </div>

        @if($errors->any())
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            <p class="font-bold flex items-center gap-1.5"><i data-lucide="alert-circle" class="w-4 h-4"></i> Periksa kembali isian formulir:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('shipments.store') }}" class="space-y-6 text-xs">
            @csrf

            <!-- 1. Consignment Identity & Routing -->
            <div class="space-y-3">
                <h3 class="text-xs font-bold text-stone-900 uppercase tracking-wider pb-2 border-b border-stone-100 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center text-[10px] font-bold">1</span>
                    <i data-lucide="file-text" class="w-4 h-4 text-brand-600"></i> Rute &amp; Armada
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-medium text-stone-700 mb-1">Nomor Resi / AWB *</label>
                        <input type="text" name="shipment_number" value="{{ old('shipment_number', 'SHP-' . date('Y') . '-' . rand(100000, 999999)) }}" required 
                            class="w-full p-2.5 rounded-lg border border-stone-200 bg-stone-50 text-stone-900 font-mono font-bold">
                    </div>
                    <div>
                        <label class="block font-medium text-stone-700 mb-1">Penerima (Klien / Organisasi) *</label>
                        @if(Auth::user()->isCustomer())
                            <input type="text" value="{{ Auth::user()->organization ?? Auth::user()->name }}" readonly
                                class="w-full p-2.5 rounded-lg border border-stone-200 bg-stone-100 text-stone-700 font-semibold cursor-not-allowed">
                            <input type="hidden" name="customer_id" value="{{ Auth::id() }}">
                        @else
                            <select name="customer_id" required class="w-full p-2.5 rounded-lg border border-stone-200 bg-white text-stone-800">
                                @foreach($customers as $c)
                                <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->organization ?? $c->name }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                    <div>
                        <label class="block font-medium text-stone-700 mb-1">Mitra Armada Kurir *</label>
                        <select name="carrier_id" required class="w-full p-2.5 rounded-lg border border-stone-200 bg-white text-stone-800">
                            @foreach($carriers as $car)
                            <option value="{{ $car->id }}" {{ old('carrier_id') == $car->id ? 'selected' : '' }}>
                                [{{ $car->transport_type === 'land' ? 'DARAT' : 'UDARA' }}] {{ $car->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium text-stone-700 mb-1">Titik Keberangkatan (Asal) *</label>
                        <select name="origin_location_id" required class="w-full p-2.5 rounded-lg border border-stone-200 bg-white text-stone-800">
                            @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ $loc->code === 'BDO-PLANT' ? 'selected' : '' }}>{{ $loc->name }} ({{ $loc->city }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium text-stone-700 mb-1">Titik Tujuan (Penerima) *</label>
                        <select name="destination_location_id" required class="w-full p-2.5 rounded-lg border border-stone-200 bg-white text-stone-800">
                            @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ $loc->code === 'ABV-COLD' ? 'selected' : '' }}>{{ $loc->name }} ({{ $loc->city }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- 2. Cargo & Thermal Thresholds -->
            <div class="space-y-4 pt-2">
                <div class="flex items-center justify-between pb-2 border-b border-stone-100">
                    <h3 class="text-xs font-bold text-stone-900 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center text-[10px] font-bold">2</span>
                        <i data-lucide="package" class="w-4 h-4 text-brand-600"></i> Barang &amp; Suhu
                    </h3>
                    <button type="button" onclick="addItemRow()" class="px-2.5 py-1 rounded-lg border border-brand-300 bg-brand-50 hover:bg-brand-100 text-brand-800 text-[11px] font-semibold flex items-center gap-1 shadow-xs transition-colors">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah Barang
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block font-medium text-stone-700 mb-1">Jenis Barang Medis *</label>
                        <input type="text" name="cargo_type" id="cargo_type_input" value="Vaksin Polio Anak (Simpan Beku)" required 
                            class="w-full p-2.5 rounded-lg border border-stone-200 bg-white text-stone-800">
                        <div class="flex items-center gap-1 flex-wrap mt-1.5">
                            <span class="text-[9px] text-stone-500 font-semibold">Pilih Cepat:</span>
                            <button type="button" onclick="setFieldValue('cargo_type_input', 'Vaksin Polio Anak (Simpan Beku)')" class="px-1.5 py-0.5 rounded bg-stone-100 hover:bg-brand-600 hover:text-white text-[9px] text-stone-700 border border-stone-200 cursor-pointer">Vaksin Polio Beku</button>
                            <button type="button" onclick="setFieldValue('cargo_type_input', 'Vaksin Hepatitis B (Dingin 2°-8°C)')" class="px-1.5 py-0.5 rounded bg-stone-100 hover:bg-brand-600 hover:text-white text-[9px] text-stone-700 border border-stone-200 cursor-pointer">Vaksin Hepatitis B</button>
                            <button type="button" onclick="setFieldValue('cargo_type_input', 'Obat Suntik Insulin (Dingin 2°-8°C)')" class="px-1.5 py-0.5 rounded bg-stone-100 hover:bg-brand-600 hover:text-white text-[9px] text-stone-700 border border-stone-200 cursor-pointer">Obat Insulin</button>
                            <button type="button" onclick="setFieldValue('cargo_type_input', 'Vaksin mRNA Ekstra Dingin (-70°C)')" class="px-1.5 py-0.5 rounded bg-stone-100 hover:bg-brand-600 hover:text-white text-[9px] text-stone-700 border border-stone-200 cursor-pointer">Vaksin mRNA (-70°C)</button>
                            <button type="button" onclick="setFieldValue('cargo_type_input', 'Serum & Plasma Darah Medis')" class="px-1.5 py-0.5 rounded bg-stone-100 hover:bg-brand-600 hover:text-white text-[9px] text-stone-700 border border-stone-200 cursor-pointer">Serum &amp; Plasma</button>
                        </div>
                    </div>
                    <div>
                        <label class="block font-medium text-stone-700 mb-1">Batas Suhu Terdingin (°C) *</label>
                        <input type="number" step="0.5" name="target_temp_min" id="target_temp_min" value="-25.0" required 
                            class="w-full p-2.5 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
                    </div>
                    <div>
                        <label class="block font-medium text-stone-700 mb-1">Batas Suhu Terhangat (°C) *</label>
                        <input type="number" step="0.5" name="target_temp_max" id="target_temp_max" value="-15.0" required 
                            class="w-full p-2.5 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
                    </div>
                </div>

                <!-- OPSI CEPAT RENTANG SUHU STANDAR FARMASI -->
                <div class="flex items-center gap-1.5 flex-wrap p-2 rounded-lg bg-stone-50 border border-stone-200/80">
                    <span class="text-[10px] text-stone-600 font-bold uppercase flex items-center gap-1">
                        <i data-lucide="thermometer-snowflake" class="w-3.5 h-3.5 text-brand-600"></i> Pilih Suhu Penyimpanan:
                    </span>
                    <button type="button" onclick="setTempRange(-25, -15)" class="px-2 py-0.5 rounded bg-white hover:bg-brand-600 hover:text-white text-stone-700 text-[10px] font-semibold border border-stone-200 shadow-2xs transition-colors cursor-pointer inline-flex items-center gap-1">
                        <i data-lucide="snowflake" class="w-3 h-3 text-brand-400"></i> Beku (-25°C s/d -15°C)
                    </button>
                    <button type="button" onclick="setTempRange(2, 8)" class="px-2 py-0.5 rounded bg-white hover:bg-brand-600 hover:text-white text-stone-700 text-[10px] font-semibold border border-stone-200 shadow-2xs transition-colors cursor-pointer inline-flex items-center gap-1">
                        <i data-lucide="thermometer" class="w-3 h-3 text-brand-400"></i> Dingin Kulkas (+2°C s/d +8°C)
                    </button>
                    <button type="button" onclick="setTempRange(-80, -60)" class="px-2 py-0.5 rounded bg-white hover:bg-brand-600 hover:text-white text-stone-700 text-[10px] font-semibold border border-stone-200 shadow-2xs transition-colors cursor-pointer inline-flex items-center gap-1">
                        <i data-lucide="thermometer-snowflake" class="w-3 h-3 text-brand-400"></i> Ekstra Beku (-80°C s/d -60°C)
                    </button>
                    <button type="button" onclick="setTempRange(15, 25)" class="px-2 py-0.5 rounded bg-white hover:bg-brand-600 hover:text-white text-stone-700 text-[10px] font-semibold border border-stone-200 shadow-2xs transition-colors cursor-pointer inline-flex items-center gap-1">
                        <i data-lucide="sun" class="w-3 h-3 text-amber-400"></i> Suhu Ruang Sejuk (+15°C s/d +25°C)
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium text-stone-700 mb-1">Total Berat Barang (kg) *</label>
                        <input type="number" step="0.1" name="total_weight_kg" id="total_weight_kg" value="850.0" required 
                            class="w-full p-2.5 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
                    </div>
                    <div>
                        <label class="block font-medium text-stone-700 mb-1">Volume Ruang / Ukuran (m³)</label>
                        <input type="number" step="0.01" name="total_volume_cbm" id="total_volume_cbm" value="4.25" 
                            class="w-full p-2.5 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
                    </div>
                </div>
                <div class="flex items-center gap-1.5 flex-wrap p-2 rounded-lg bg-stone-50 border border-stone-200/80">
                    <span class="text-[10px] text-stone-600 font-bold uppercase flex items-center gap-1">
                        <i data-lucide="box" class="w-3.5 h-3.5 text-brand-600"></i> Pilih Ukuran Muatan:
                    </span>
                    <button type="button" onclick="setWeightVolume(250, 1.5)" class="px-2 py-0.5 rounded bg-white hover:bg-brand-600 hover:text-white text-stone-700 text-[10px] font-semibold border border-stone-200 shadow-2xs transition-colors cursor-pointer">Kecil (250 kg / 1.5 m³)</button>
                    <button type="button" onclick="setWeightVolume(850, 4.25)" class="px-2 py-0.5 rounded bg-white hover:bg-brand-600 hover:text-white text-stone-700 text-[10px] font-semibold border border-stone-200 shadow-2xs transition-colors cursor-pointer">Sedang (850 kg / 4.25 m³)</button>
                    <button type="button" onclick="setWeightVolume(2000, 10.0)" class="px-2 py-0.5 rounded bg-white hover:bg-brand-600 hover:text-white text-stone-700 text-[10px] font-semibold border border-stone-200 shadow-2xs transition-colors cursor-pointer">Besar (2.000 kg / 10 m³)</button>
                </div>

                <!-- DYNAMIC PHARMACEUTICAL ITEMS REPOSITORY -->
                <div id="items-container" class="space-y-3 pt-2">
                    <div class="item-row p-4 rounded-xl bg-stone-50 border border-stone-200/80 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-brand-800 flex items-center gap-1.5">
                                <i data-lucide="pill" class="w-3.5 h-3.5 text-brand-600"></i> Barang Medis #1
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                            <div class="sm:col-span-2">
                                <label class="block font-medium text-stone-700 mb-1">Nama Barang / Obat / Vaksin *</label>
                                <input type="text" name="items[0][product_name]" value="Vaksin Polio Tetes Anak (Isi 10 Dosis/Botol)" required 
                                    class="w-full p-2 rounded-lg border border-stone-200 bg-white text-stone-800">
                            </div>
                            <div>
                                <label class="block font-medium text-stone-700 mb-1">Kode Produksi (Batch) *</label>
                                <input type="text" name="items[0][batch_number]" value="BF-2024-LOT{{ rand(100, 999) }}" required 
                                    class="w-full p-2 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
                            </div>
                            <div>
                                <label class="block font-medium text-stone-700 mb-1">Kode Barang *</label>
                                <input type="text" name="items[0][item_code]" value="BF-NOPV2-10D" required 
                                    class="w-full p-2 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                            <div>
                                <label class="block font-medium text-stone-700 mb-1">Jumlah Botol / Kemasan *</label>
                                <input type="number" name="items[0][quantity_vials]" value="50000" required 
                                    class="w-full p-2 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
                            </div>
                            <div>
                                <label class="block font-medium text-stone-700 mb-1">Isi Dosis per Botol</label>
                                <input type="number" name="items[0][doses_per_vial]" value="10" required 
                                    class="w-full p-2 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
                            </div>
                            <div>
                                <label class="block font-medium text-stone-700 mb-1">Tanggal Kedaluwarsa *</label>
                                <input type="date" name="items[0][expiry_date]" value="{{ date('Y-m-d', strtotime('+2 years')) }}" required 
                                    class="w-full p-2 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
                            </div>
                            <div>
                                <label class="block font-medium text-stone-700 mb-1">Jenis Kotak Pendingin</label>
                                <input type="text" name="items[0][container_type]" value="Kotak Pendingin Listrik -20°C (Envirotainer)" required 
                                    class="w-full p-2 rounded-lg border border-stone-200 bg-white text-stone-800">
                                <!-- Opsi Cepat Kontainer -->
                                <div class="flex items-center gap-1 flex-wrap mt-1">
                                    <span class="text-[9px] text-stone-500 font-semibold">Pilih Cepat:</span>
                                    <button type="button" onclick="setContainerType(this, 'Kotak Pendingin Listrik -20°C (Envirotainer)')" class="px-1.5 py-0.5 rounded bg-stone-100 hover:bg-brand-600 hover:text-white text-[9px] text-stone-700 border border-stone-200 cursor-pointer">Kontainer Listrik -20°C</button>
                                    <button type="button" onclick="setContainerType(this, 'Kotak Pendingin Khusus 2°-8°C (Cool Box Medis)')" class="px-1.5 py-0.5 rounded bg-stone-100 hover:bg-brand-600 hover:text-white text-[9px] text-stone-700 border border-stone-200 cursor-pointer">Cool Box Medis 2°-8°C</button>
                                    <button type="button" onclick="setContainerType(this, 'Lemari Pendingin Portabel Khusus Obat')" class="px-1.5 py-0.5 rounded bg-stone-100 hover:bg-brand-600 hover:text-white text-[9px] text-stone-700 border border-stone-200 cursor-pointer">Pendingin Portabel</button>
                                    <button type="button" onclick="setContainerType(this, 'Kotak Es Kering Ekstra Dingin (-75°C)')" class="px-1.5 py-0.5 rounded bg-stone-100 hover:bg-brand-600 hover:text-white text-[9px] text-stone-700 border border-stone-200 cursor-pointer">Kotak Es Kering -75°C</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Departure & Arrival Schedule -->
            <div class="space-y-3 pt-2">
                <h3 class="text-xs font-bold text-stone-900 uppercase tracking-wider pb-2 border-b border-stone-100 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center text-[10px] font-bold">3</span>
                    <i data-lucide="clock" class="w-4 h-4 text-brand-600"></i> Jadwal &amp; ETA
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium text-stone-700 mb-1">Perkiraan Berangkat *</label>
                        <input type="datetime-local" name="expected_departure" id="expected_departure" value="{{ now()->format('Y-m-d\TH:i') }}" required 
                            class="w-full p-2.5 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
                    </div>
                    <div>
                        <label class="block font-medium text-stone-700 mb-1">Perkiraan Tiba (ETA) *</label>
                        <input type="datetime-local" name="expected_arrival" id="expected_arrival" value="{{ now()->addDays(3)->format('Y-m-d\TH:i') }}" required 
                            class="w-full p-2.5 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
                    </div>
                </div>

                <!-- OPSI CEPAT ESTIMASI HARI -->
                <div class="flex items-center gap-1.5 flex-wrap p-2 rounded-lg bg-stone-50 border border-stone-200/80">
                    <span class="text-[10px] text-stone-600 font-bold uppercase flex items-center gap-1">
                        <i data-lucide="timer" class="w-3.5 h-3.5 text-brand-600"></i> Pilih Durasi Tiba (ETA):
                    </span>
                    <button type="button" onclick="setETA(1)" class="px-2 py-0.5 rounded bg-white hover:bg-brand-600 hover:text-white text-stone-700 text-[10px] font-semibold border border-stone-200 shadow-2xs transition-colors cursor-pointer inline-flex items-center gap-1">
                        <i data-lucide="zap" class="w-3 h-3 text-amber-400"></i> 1 Hari (Pesawat Kilat)
                    </button>
                    <button type="button" onclick="setETA(2)" class="px-2 py-0.5 rounded bg-white hover:bg-brand-600 hover:text-white text-stone-700 text-[10px] font-semibold border border-stone-200 shadow-2xs transition-colors cursor-pointer inline-flex items-center gap-1">
                        <i data-lucide="plane" class="w-3 h-3 text-brand-400"></i> 2 Hari (Penerbangan Langsung)
                    </button>
                    <button type="button" onclick="setETA(4)" class="px-2 py-0.5 rounded bg-white hover:bg-brand-600 hover:text-white text-stone-700 text-[10px] font-semibold border border-stone-200 shadow-2xs transition-colors cursor-pointer inline-flex items-center gap-1">
                        <i data-lucide="plane-takeoff" class="w-3 h-3 text-brand-400"></i> 4 Hari (Pesawat Transit Hub)
                    </button>
                </div>

                <div>
                    <label class="block font-medium text-stone-700 mb-1">Catatan</label>
                    <textarea name="notes" id="shipment_notes" rows="2" placeholder="Panduan penanganan khusus..." 
                        class="w-full p-2.5 rounded-lg border border-stone-200 bg-white text-stone-800"></textarea>
                    <div class="flex items-center gap-1.5 flex-wrap mt-1.5">
                        <span class="text-[9px] text-stone-500 font-semibold">Pilih Cepat Catatan:</span>
                        <button type="button" onclick="setFieldValue('shipment_notes', 'Wajib pantau suhu tiap 2 jam. Jangan buka segel pendingin.')" class="px-2 py-0.5 rounded bg-stone-100 hover:bg-brand-600 hover:text-white text-[10px] text-stone-700 border border-stone-200 cursor-pointer">Pantau Suhu Tiap 2 Jam</button>
                        <button type="button" onclick="setFieldValue('shipment_notes', 'Barang medis rapuh (Fragile). Tangani dengan hati-hati, jangan dibanting.')" class="px-2 py-0.5 rounded bg-stone-100 hover:bg-brand-600 hover:text-white text-[10px] text-stone-700 border border-stone-200 cursor-pointer">Fragile / Jangan Dibanting</button>
                        <button type="button" onclick="setFieldValue('shipment_notes', 'Prioritas Bea Cukai Medis. Segera masukkan ke ruang pendingin setibanya di tujuan.')" class="px-2 py-0.5 rounded bg-stone-100 hover:bg-brand-600 hover:text-white text-[10px] text-stone-700 border border-stone-200 cursor-pointer">Prioritas Bea Cukai</button>
                    </div>
                </div>
            </div>

            <!-- ACTIONS -->
            <div class="pt-4 border-t border-stone-100 flex items-center justify-end gap-3">
                <a href="{{ route('shipments.index') }}" class="px-4 py-2 rounded-lg border border-stone-200 text-stone-600 font-medium hover:bg-stone-50 transition-all">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-semibold flex items-center gap-1.5 shadow-xs transition-all">
                    <i data-lucide="check" class="w-4 h-4"></i> Buat Pengiriman
                </button>
            </div>
        </form>
    </div>

</div>

<script>
function setFieldValue(id, value) {
    const el = document.getElementById(id);
    if (el) el.value = value;
}

function setWeightVolume(weight, volume) {
    setFieldValue('total_weight_kg', weight);
    setFieldValue('total_volume_cbm', volume);
}
let itemCount = 1;

const presets = {
    nopv2: {
        shipment_number: 'CP-2026-AIR-' + Math.floor(100000 + Math.random() * 900000),
        cargo_type: 'Vaksin Polio Anak (Simpan Beku)',
        target_temp_min: -25.0,
        target_temp_max: -15.0,
        total_weight_kg: 850.0,
        total_volume_cbm: 4.25,
        product_name: 'Vaksin Polio Tetes Anak (Isi 10 Dosis/Botol)',
        batch_number: 'BF-2026-NOPV' + Math.floor(100 + Math.random() * 900),
        item_code: 'BF-NOPV2-10D',
        quantity_vials: 50000,
        doses_per_vial: 10,
        container_type: 'Kotak Pendingin Listrik -20°C (Envirotainer)',
        notes: 'Wajib disimpan beku (-20°C). Jangan sampai terkena suhu di atas -15°C lebih dari 30 menit agar vaksin tetap aman.'
    },
    hepb: {
        shipment_number: 'CP-2026-AIR-' + Math.floor(100000 + Math.random() * 900000),
        cargo_type: 'Vaksin Hepatitis B (Simpan Dingin 2°C - 8°C)',
        target_temp_min: 2.0,
        target_temp_max: 8.0,
        total_weight_kg: 420.0,
        total_volume_cbm: 2.10,
        product_name: 'Vaksin Hepatitis B Dewasa & Anak (Botol 5 ml)',
        batch_number: 'BF-2026-HEPB' + Math.floor(100 + Math.random() * 900),
        item_code: 'BF-HEPB-5ML',
        quantity_vials: 25000,
        doses_per_vial: 5,
        container_type: 'Kotak Pendingin Khusus 2°-8°C (Cool Box Medis)',
        notes: 'PERINGATAN: Jangan sampai membeku! Jaga suhu tetap sejuk antara 2°C - 8°C seperti kulkas medis.'
    },
    insulin: {
        shipment_number: 'CP-2026-LAND-' + Math.floor(100000 + Math.random() * 900000),
        cargo_type: 'Obat Suntik Insulin & Obat Khusus (Simpan Dingin)',
        target_temp_min: 2.0,
        target_temp_max: 8.0,
        total_weight_kg: 310.0,
        total_volume_cbm: 1.80,
        product_name: 'Suntikan Insulin Diabetes (Tabung 100 IU/ml)',
        batch_number: 'BF-2026-INSL' + Math.floor(100 + Math.random() * 900),
        item_code: 'BF-INSL-100IU',
        quantity_vials: 15000,
        doses_per_vial: 1,
        container_type: 'Lemari Pendingin Portabel Khusus Obat',
        notes: 'Barang medis bernilai tinggi dan mudah pecah. Pastikan pengamanan ULD di ruang kargo pesawat dan hindari guncangan saat bongkar muat.'
    },
    mrna: {
        shipment_number: 'CP-2026-AIR-' + Math.floor(100000 + Math.random() * 900000),
        cargo_type: 'Vaksin Ekstra Dingin / mRNA (Suhu -70°C)',
        target_temp_min: -80.0,
        target_temp_max: -60.0,
        total_weight_kg: 620.0,
        total_volume_cbm: 3.50,
        product_name: 'Vaksin Cairan Khusus Suhu Ekstra Dingin (0.3 ml)',
        batch_number: 'BF-2026-MRNA' + Math.floor(100 + Math.random() * 900),
        item_code: 'BF-MRNA-ULTRA',
        quantity_vials: 30000,
        doses_per_vial: 6,
        container_type: 'Kotak Es Kering Ekstra Dingin (-75°C)',
        notes: 'Wajib cek jumlah es kering setiap 48 jam. Segera isi ulang es kering di tempat transit jika jadwal pesawat tertunda.'
    }
};

function applyPreset(key) {
    const data = presets[key];
    if (!data) return;

    const shpInput = document.querySelector('input[name="shipment_number"]');
    if (shpInput) shpInput.value = data.shipment_number;
    const cargoInput = document.querySelector('input[name="cargo_type"]');
    if (cargoInput) cargoInput.value = data.cargo_type;
    const tMin = document.querySelector('input[name="target_temp_min"]');
    if (tMin) tMin.value = data.target_temp_min;
    const tMax = document.querySelector('input[name="target_temp_max"]');
    if (tMax) tMax.value = data.target_temp_max;
    const wKg = document.querySelector('input[name="total_weight_kg"]');
    if (wKg) wKg.value = data.total_weight_kg;
    const vCbm = document.querySelector('input[name="total_volume_cbm"]');
    if (vCbm) vCbm.value = data.total_volume_cbm;
    
    // First item
    const pName = document.querySelector('input[name="items[0][product_name]"]');
    if (pName) pName.value = data.product_name;
    const bNum = document.querySelector('input[name="items[0][batch_number]"]');
    if (bNum) bNum.value = data.batch_number;
    const iCode = document.querySelector('input[name="items[0][item_code]"]');
    if (iCode) iCode.value = data.item_code;
    const qVials = document.querySelector('input[name="items[0][quantity_vials]"]');
    if (qVials) qVials.value = data.quantity_vials;
    const dVial = document.querySelector('input[name="items[0][doses_per_vial]"]');
    if (dVial) dVial.value = data.doses_per_vial;
    const cType = document.querySelector('input[name="items[0][container_type]"]');
    if (cType) cType.value = data.container_type;
    
    const notes = document.querySelector('textarea[name="notes"]');
    if (notes) notes.value = data.notes;
}

function setTempRange(min, max) {
    const tMin = document.getElementById('target_temp_min');
    const tMax = document.getElementById('target_temp_max');
    if (tMin) tMin.value = min;
    if (tMax) tMax.value = max;
}

function setContainerType(btn, typeName) {
    const parentRow = btn.closest('.item-row');
    if (parentRow) {
        const input = parentRow.querySelector('input[name*="[container_type]"]');
        if (input) input.value = typeName;
    }
}

function setETA(days) {
    const depInput = document.getElementById('expected_departure');
    const arrInput = document.getElementById('expected_arrival');
    
    const now = new Date();
    depInput.value = now.toISOString().slice(0, 16);
    
    const arrival = new Date(now.getTime() + days * 24 * 60 * 60 * 1000);
    arrInput.value = arrival.toISOString().slice(0, 16);
}

function addItemRow() {
    const container = document.getElementById('items-container');
    const idx = itemCount;
    itemCount++;

    const row = document.createElement('div');
    row.className = 'item-row p-4 rounded-xl bg-stone-50 border border-stone-200/80 space-y-3 relative';
    row.innerHTML = `
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-brand-800 flex items-center gap-1.5">
                <i data-lucide="pill" class="w-3.5 h-3.5 text-brand-600"></i> Barang Medis #${idx + 1}
            </span>
            <button type="button" onclick="this.closest('.item-row').remove()" class="text-rose-600 hover:text-rose-800 text-xs font-semibold flex items-center gap-1">
                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Hapus
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-2">
                <label class="block font-medium text-stone-700 mb-1">Nama Barang / Obat / Vaksin *</label>
                <input type="text" name="items[${idx}][product_name]" placeholder="Contoh: Vaksin Polio / Obat Insulin / Vitamin" required 
                    class="w-full p-2 rounded-lg border border-stone-200 bg-white text-stone-800">
            </div>
            <div>
                <label class="block font-medium text-stone-700 mb-1">Kode Produksi (Batch) *</label>
                <input type="text" name="items[${idx}][batch_number]" placeholder="BF-2024-LOT..." required 
                    class="w-full p-2 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
            </div>
            <div>
                <label class="block font-medium text-stone-700 mb-1">Kode Barang *</label>
                <input type="text" name="items[${idx}][item_code]" placeholder="BF-RAB-01" required 
                    class="w-full p-2 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block font-medium text-stone-700 mb-1">Jumlah Botol / Kemasan *</label>
                <input type="number" name="items[${idx}][quantity_vials]" value="10000" required 
                    class="w-full p-2 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
            </div>
            <div>
                <label class="block font-medium text-stone-700 mb-1">Isi Dosis per Botol</label>
                <input type="number" name="items[${idx}][doses_per_vial]" value="1" required 
                    class="w-full p-2 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
            </div>
            <div>
                <label class="block font-medium text-stone-700 mb-1">Tanggal Kedaluwarsa *</label>
                <input type="date" name="items[${idx}][expiry_date]" value="{{ date('Y-m-d', strtotime('+2 years')) }}" required 
                    class="w-full p-2 rounded-lg border border-stone-200 bg-white text-stone-800 font-mono">
            </div>
            <div>
                <label class="block font-medium text-stone-700 mb-1">Jenis Kotak Pendingin</label>
                <input type="text" name="items[${idx}][container_type]" value="Kotak Pendingin Listrik -20°C (Envirotainer)" required 
                    class="w-full p-2 rounded-lg border border-stone-200 bg-white text-stone-800">
            </div>
        </div>
    `;

    container.appendChild(row);
    if (window.lucide) {
        lucide.createIcons({ root: row });
    }
}
</script>
@endsection
