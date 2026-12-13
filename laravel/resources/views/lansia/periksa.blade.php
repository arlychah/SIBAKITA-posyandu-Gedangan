@extends('layouts.app')
@section('title', 'Pemeriksaan Lansia - ' . $lansia->warga->nama_lengkap)
@section('page_title', 'Skrining PTM & Layanan Lansia Posyandu')
@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        <div class="card mb-4 bg-gradient-success text-white border-0">
            <div class="card-body py-4 text-center">
                <div class="bg-white bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-person-heart" style="font-size: 40px;"></i>
                </div>
                <h5 class="mb-0">{{ $lansia->warga->nama_lengkap }}</h5>
                <small>{{ $lansia->warga->nik }}</small>
                <div class="mt-3">
                    @php $umur = date('Y') - date('Y', strtotime($lansia->warga->tanggal_lahir)); @endphp
                    <span class="badge bg-white bg-opacity-25">{{ $umur }} Tahun</span>
                    <span class="badge bg-white bg-opacity-25">{{ $lansia->warga->jenis_kelamin }}</span>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-geo-alt text-success me-2"></i>Pelayanan</h6>
            </div>
            <div class="card-body small">
                <p class="mb-2"><strong>Puskesmas:</strong> {{ $lansia->warga->puskesmas }}</p>
                <p class="mb-0"><strong>Posyandu Lansia / Pustu:</strong> {{ $lansia->warga->pustu }}</p>
            </div>
        </div>
        <a href="{{ url("/warga/{$lansia->warga->id}") }}" class="btn btn-outline-secondary w-100 mb-3">
            <i class="bi bi-person-vcard me-2"></i>Detail Profil
        </a>
        <a href="{{ route('dashboard.kader', ['kategori' => 'lansia']) }}" class="btn btn-success text-white w-100 mb-3">
            <i class="bi bi-clipboard2-pulse me-2"></i>Kembali ke Entri Pemeriksaan
        </a>
    </div>
    <div class="col-lg-9">
        <div class="card mb-4">
            <div class="card-header bg-success text-white border-0">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-clipboard2-heart-fill" style="font-size: 20px;"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">Form Skrining Penyakit Tidak Menular (PTM)</h5>
                        <small class="text-white-50">Posyandu Lansia: Hipertensi, Diabetes, Kolesterol, Skrining Jiwa & Indra</small>
                    </div>
                </div>
            </div>
            <form method="POST" action="{{ $correction ? route('lansia.periksa.koreksi.update', [$lansia->id, $existingRecord->id]) : route('lansia.periksa.store', $lansia->id) }}">
                @csrf
                <div class="card-body">
                    @if($correction)<div class="alert alert-warning" role="status"><strong>Perlu perbaikan:</strong> {{ $existingRecord->return_reason }}</div>@endif
                    <div class="card mb-4 border">
                        <div class="card-header bg-light">
                            <h6 class="mb-0 text-success"><i class="bi bi-calendar-week me-2"></i>Identitas & Antropometri Dasar</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="lansia-tanggal" class="form-label fw-bold">Tanggal Pemeriksaan</label>
                                    <input id="lansia-tanggal" type="date" name="tanggal" class="form-control" required value="{{ old('tanggal', $existingRecord?->tanggal?->format('Y-m-d') ?? date('Y-m-d')) }}">
                                </div>
                                <div class="col-md-4">
                                    <label for="lansia-berat" class="form-label fw-bold">Berat Badan (kg)</label>
                                    <input id="lansia-berat" type="number" step="0.1" name="berat_badan" class="form-control" placeholder="contoh: 60.5" value="{{ old('berat_badan', $existingRecord?->berat_badan) }}">
                                </div>
                                <div class="col-md-4">
                                    <label for="lansia-tinggi" class="form-label fw-bold">Tinggi Badan (cm)</label>
                                    <input id="lansia-tinggi" type="number" step="0.1" name="tinggi_badan" class="form-control" placeholder="contoh: 160" value="{{ old('tinggi_badan', $existingRecord?->tinggi_badan) }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4 border">
                        <div class="card-header bg-light">
                            <h6 class="mb-0 text-success"><i class="bi bi-heart-pulse me-2"></i>Skrining Tanda Vital & Laboratorium Dasar</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3 mb-4">
                                <div class="col-md-3">
                                    <label for="lansia-td-sistolik" class="form-label fw-bold">TD Sistolik</label>
                                    <input id="lansia-td-sistolik" type="number" name="tekanan_darah_sistolik" class="form-control" placeholder="120" value="{{ old('tekanan_darah_sistolik', $existingRecord?->tekanan_darah_sistolik) }}">
                                    <small class="text-danger">Hipertensi ≥ 140 mmHg</small>
                                </div>
                                <div class="col-md-3">
                                    <label for="lansia-td-diastolik" class="form-label fw-bold">TD Diastolik</label>
                                    <input id="lansia-td-diastolik" type="number" name="tekanan_darah_diastolik" class="form-control" placeholder="80" value="{{ old('tekanan_darah_diastolik', $existingRecord?->tekanan_darah_diastolik) }}">
                                    <small class="text-muted">mmHg normal < 90</small>
                                </div>
                                <div class="col-md-3">
                                    <label for="lansia-gdp" class="form-label fw-bold">Gula Darah Puasa (mg/dL)</label>
                                    <input id="lansia-gdp" type="number" step="0.1" name="gula_darah_puasa" class="form-control" placeholder="contoh: 95" value="{{ old('gula_darah_puasa', $existingRecord?->gula_darah_puasa) }}">
                                    <small class="text-danger">Diabetes ≥ 126</small>
                                </div>
                                <div class="col-md-3">
                                    <label for="lansia-gds" class="form-label fw-bold">Gula Darah Sewaktu (mg/dL)</label>
                                    <input id="lansia-gds" type="number" step="0.1" name="gula_darah_sewaktu" class="form-control" placeholder="contoh: 110" value="{{ old('gula_darah_sewaktu', $existingRecord?->gula_darah_sewaktu) }}">
                                    <small class="text-danger">≥ 200 Diabetes</small>
                                </div>
                                <div class="col-md-6">
                                    <label for="lansia-kolesterol" class="form-label fw-bold">Kolesterol Total (mg/dL)</label>
                                    <input id="lansia-kolesterol" type="number" step="0.1" name="kolesterol" class="form-control" placeholder="contoh: 180" value="{{ old('kolesterol', $existingRecord?->kolesterol) }}">
                                    <small class="text-danger">Tinggi ≥ 200</small>
                                </div>
                                <div class="col-md-6">
                                    <label for="lansia-asam-urat" class="form-label fw-bold">Asam Urat (mg/dL)</label>
                                    <input id="lansia-asam-urat" type="number" step="0.1" name="asam_urat" class="form-control" placeholder="contoh: 6.0" value="{{ old('asam_urat', $existingRecord?->asam_urat) }}">
                                    <small class="text-muted">Normal: P ≤ 6 / W ≤ 7</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4 border">
                        <div class="card-header bg-light">
                            <h6 class="mb-0 text-success"><i class="bi bi-eye me-2"></i>Skrining Kesehatan Jiwa, Penglihatan & Pendengaran</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="lansia-skrining-jiwa" class="form-label fw-bold">Skrining Jiwa (GDS-15 / MMSE)</label>
                                    <select id="lansia-skrining-jiwa" name="skrining_jiwa" class="form-select">
                                        <option value="">-- Hasil --</option>
                                        @foreach(['Normal (Tidak Ada Gangguan)', 'Gejala Depresi Ringan', 'Gejala Depresi (Dirujuk)', 'Gangguan Kognitif Ringan', 'Suspek Demensia (Dirujuk)'] as $option)
                                            <option value="{{ $option }}" @selected(old('skrining_jiwa', $existingRecord?->skrining_jiwa) === $option)>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="lansia-penglihatan" class="form-label fw-bold">Tes Penglihatan (Visus)</label>
                                    <select id="lansia-penglihatan" name="penglihatan" class="form-select">
                                        <option value="">-- Pilih --</option>
                                        @foreach(['Normal (6/6 Snellen)', 'Berkurang Ringan (6/9 - 6/12)', 'Berkurang Berat (6/18 - 6/60)', 'Low Vision / Katarak (Dirujuk)', 'Buta / Kebutaan'] as $option)
                                            <option value="{{ $option }}" @selected(old('penglihatan', $existingRecord?->penglihatan) === $option)>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="lansia-pendengaran" class="form-label fw-bold">Tes Pendengaran (Whisper Test)</label>
                                    <select id="lansia-pendengaran" name="pendengaran" class="form-select">
                                        <option value="">-- Pilih --</option>
                                        @foreach(['Normal (Dengar Bisikan)', 'Ringan (Sulit Bisikan, OK Suara Biasa)', 'Sedang (Perlu Mengulang)', 'Berat (Sering Salah Dengar) - Dirujuk', 'Tuli'] as $option)
                                            <option value="{{ $option }}" @selected(old('pendengaran', $existingRecord?->pendengaran) === $option)>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label for="lansia-catatan" class="form-label fw-bold">Catatan Kader / Rujukan / Obat</label>
                                    <textarea id="lansia-catatan" name="catatan" rows="2" class="form-control" placeholder="Konseling diet rendah garam, obat anti-hipertensi, rujuk Pustu/Puskesmas dst.">{{ old('catatan', $existingRecord?->catatan) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="alert alert-success border-0">
                        <i class="bi bi-info-circle me-2"></i><strong>Satu Kali Input, Terintegrasi Puskesmas.</strong> Data siap digabungkan ke laporan bulanan PTM & Posbindu.
                    </div>
                </div>
                <div class="card-footer bg-light border-0 d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-secondary px-4">Reset</button>
                    <button type="submit" class="btn btn-success text-white px-5 fw-bold">
                        <i class="bi bi-save-fill me-2"></i>Simpan Skrining PTM
                    </button>
                </div>
            </form>
        </div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clock-history text-success me-2"></i>Riwayat Skrining & Pemeriksaan</h5>
                <span class="badge bg-success">{{ $riwayat->count() }} Data</span>
            </div>
            <div class="card-body p-0">
                @if($riwayat->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Tanggal</th>
                                <th>Status verifikasi</th>
                                <th>Tekanan Darah</th>
                                <th>Gula Darah</th>
                                <th>Kolesterol</th>
                                <th>Asam Urat</th>
                                <th class="pe-4">Skrining</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riwayat->sortByDesc('tanggal') as $p)
                            <tr>
                                <td class="ps-4"><strong>@php $bln=['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; echo date('d', strtotime($p->tanggal)).' '.$bln[date('n', strtotime($p->tanggal))].' '.date('Y', strtotime($p->tanggal)); @endphp</strong></td>
                                <td><span class="badge {{ $p->verification_status === 'verified' ? 'bg-success' : ($p->verification_status === 'needs_revision' ? 'bg-warning text-dark' : (in_array($p->verification_status, ['pending', 'legacy_review'], true) ? 'bg-primary' : 'bg-secondary')) }}">{{ \App\Support\VerificationStatus::labels()[$p->verification_status] ?? 'Perlu ditinjau' }}</span>@if($p->verification_status === 'needs_revision' && $p->return_reason)<br><small class="text-muted">{{ $p->return_reason }}</small>@endif</td>
                                <td>
                                    @if($p->tekanan_darah_sistolik && $p->tekanan_darah_diastolik)
                                    <span class="@if($p->tekanan_darah_sistolik >= 140)text-danger fw-bold @endif">
                                        {{ $p->tekanan_darah_sistolik }}/{{ $p->tekanan_darah_diastolik }}
                                    </span>
                                    @else-@endif
                                </td>
                                <td>
                                    @if($p->gula_darah_puasa || $p->gula_darah_sewaktu)
                                        @if($p->gula_darah_puasa)
                                        Puasa: <span class="@if($p->gula_darah_puasa >= 126)text-danger fw-bold @endif">{{ $p->gula_darah_puasa }}</span><br>
                                        @endif
                                        @if($p->gula_darah_sewaktu)
                                        Sewaktu: <span class="@if($p->gula_darah_sewaktu >= 200)text-danger fw-bold @endif">{{ $p->gula_darah_sewaktu }}</span>
                                        @endif
                                    @else-@endif
                                </td>
                                <td>
                                    @if($p->kolesterol)
                                    <span class="@if($p->kolesterol >= 200)text-danger fw-bold @endif">{{ $p->kolesterol }}</span>
                                    <br><small>mg/dL</small>
                                    @else-@endif
                                </td>
                                <td>{{ $p->asam_urat ?: '-' }}{{ $p->asam_urat ? ' <small>mg/dL</small>' : '' }}</td>
                                <td class="pe-4 small">
                                    @if($p->skrining_jiwa)<span class="badge bg-secondary">{{ $p->skrining_jiwa }}</span>@endif<br>
                                    <small>Mata: {{ $p->penglihatan ?: '-' }}</small><br>
                                    <small>Telinga: {{ $p->pendengaran ?: '-' }}</small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox" style="font-size: 48px;"></i><br>
                    Belum ada riwayat. Isi form di atas untuk memulai skrining.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
