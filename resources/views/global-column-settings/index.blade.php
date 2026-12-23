@extends('layouts.app')
@section('content')
    <div class="container-fluid py-3">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h4 class="mb-1"><i class="fas fa-sliders-h mr-2"></i>Pengaturan Kolom Index</h4>
                <small class="text-muted">Pengaturan berlaku global untuk seluruh pengguna.</small>
            </div>
            <div class="card-body">
                <div class="row align-items-end mb-3">
                    <div class="col-md-5"><label for="globalModule" class="font-weight-bold">Pilih Menu</label>
                        <select id="globalModule" class="form-control">
                            <option value="">-- Pilih Menu --</option>
                            @foreach ($modules as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">
                        <div class="alert alert-info mb-0 py-2">Kolom didaftarkan otomatis saat halaman Index menu dibuka.
                            Pilih kolom yang ingin ditampilkan.</div>
                    </div>
                </div>
                <div id="columnSettingsArea">
                    <div class="alert alert-secondary">Pilih menu untuk melihat daftar kolom.</div>
                </div>
                <div class="d-flex justify-content-end mt-3">
                    <button type="button" id="showAllColumns" class="btn btn-outline-secondary mr-2" disabled>Tampilkan
                        Semua</button>
                    <button type="button" id="saveGlobalColumns" class="btn btn-primary" disabled><i
                            class="fas fa-save mr-1"></i>Simpan Pengaturan</button>
                </div>
                <div id="columnSaveMessage" class="mt-3"></div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        (function() {
            const select = document.getElementById('globalModule'),
                area = document.getElementById('columnSettingsArea');
            const save = document.getElementById('saveGlobalColumns'),
                all = document.getElementById('showAllColumns');
            let rows = [];
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || @json(csrf_token());
            const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            } [c]));
            async function load() {
                const module = select.value;
                rows = [];
                save.disabled = all.disabled = !module;
                if (!module) {
                    area.innerHTML =
                        '<div class="alert alert-secondary">Pilih menu untuk melihat daftar kolom.</div>';
                    return;
                }
                area.innerHTML =
                    '<div class="text-center py-3"><i class="fas fa-spinner fa-spin"></i> Memuat kolom...</div>';
                try {
                    const r = await fetch(@json(route('global-columns.get')) + '?module=' + encodeURIComponent(module), {
                        credentials: 'same-origin',
                        headers: {
                            Accept: 'application/json'
                        }
                    });
                    const d = await r.json();
                    if (!r.ok) throw new Error(d.message || 'Gagal memuat kolom.');
                    rows = d;
                    if (!rows.length) {
                        area.innerHTML =
                            '<div class="alert alert-warning">Belum ada kolom terdaftar. Buka halaman Index menu ' +
                            esc(select.options[select.selectedIndex].text) +
                            ' satu kali, lalu kembali dan pilih menu ini lagi.</div>';
                        return;
                    }
                    render();
                } catch (e) {
                    area.innerHTML = '<div class="alert alert-danger">' + esc(e.message) + '</div>';
                }
            }

            function render() {
                area.innerHTML =
                    '<div class="table-responsive"><table class="table table-bordered table-sm align-middle"><thead class="thead-light"><tr><th style="width:90px">Tampilkan</th><th>Nama Kolom</th><th style="width:120px">Urutan</th></tr></thead><tbody>' +
                    rows.map((x, i) =>
                        '<tr><td class="text-center"><input type="checkbox" class="form-check-input col-visible" data-i="' +
                        i + '" ' + (Number(x.is_visible) ? 'checked' : '') + '></td><td>' + esc(x.column_label) +
                        '</td><td><input type="number" min="0" class="form-control form-control-sm col-order" data-i="' +
                        i + '" value="' + Number(x.sort_order ?? i) + '"></td></tr>').join('') +
                    '</tbody></table></div>';
                area.querySelectorAll('.col-visible').forEach(el => el.addEventListener('change', () => rows[+el.dataset
                    .i].is_visible = el.checked));
                area.querySelectorAll('.col-order').forEach(el => el.addEventListener('change', () => rows[+el.dataset
                    .i].sort_order = Number(el.value)));
            }
            select.addEventListener('change', load);
            all.addEventListener('click', () => {
                rows.forEach(x => x.is_visible = 1);
                render();
            });
            save.addEventListener('click', async () => {
                try {
                    const r = await fetch(@json(route('global-columns.save')), {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            Accept: 'application/json'
                        },
                        body: JSON.stringify({
                            module: select.value,
                            columns: rows.map((x, i) => ({
                                key: x.column_key,
                                label: x.column_label,
                                visible: !!Number(x.is_visible),
                                position: Number(x.sort_order ?? i)
                            }))
                        })
                    });
                    const d = await r.json();
                    document.getElementById('columnSaveMessage').innerHTML = '<div class="alert alert-' + (r
                            .ok ? 'success' : 'danger') + '">' + esc(d.message || 'Gagal menyimpan.') +
                        '</div>';
                } catch (e) {
                    document.getElementById('columnSaveMessage').innerHTML =
                        '<div class="alert alert-danger">' + esc(e.message) + '</div>';
                }
            });
        })();
    </script>
@endpush
